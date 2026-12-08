<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\AiAnomalyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    protected AiAnomalyService $anomalyService;

    public function __construct(AiAnomalyService $anomalyService)
    {
        $this->anomalyService = $anomalyService;
    }

    /**
     * Inventory overview: stock levels, status, minimum alerts.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filter === 'low_stock') {
            $query->whereColumn('stock', '<=', 'min_stock');
        } elseif ($request->filter === 'out_of_stock') {
            $query->where('stock', '<=', 0);
        }

        $products = $query->orderBy('stock', 'asc')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $totalUnits = Product::sum('stock');
        $lowStockCount = Product::whereColumn('stock', '<=', 'min_stock')->count();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();

        return view('inventory.index', compact(
            'products',
            'categories',
            'totalUnits',
            'lowStockCount',
            'outOfStockCount'
        ));
    }

    /**
     * Stock In (Restock).
     */
    public function stockIn(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:1000000',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $prevStock = $product->stock;
            $product->stock += $validated['quantity'];
            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $validated['quantity'],
                'previous_stock' => $prevStock,
                'current_stock' => $product->stock,
                'reference_number' => 'IN-' . date('YmdHis'),
                'notes' => $validated['notes'] ?? 'Penerimaan stok manual',
            ]);
        });

        return back()->with('success', 'Stok masuk berhasil dicatat.');
    }

    /**
     * Stock Out (Damaged / Expired / Internal use).
     */
    public function stockOut(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:1000000',
            'notes' => 'required|string|max:500',
        ]);

        $insufficientStock = null;
        DB::transaction(function () use ($validated, &$insufficientStock) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            if ($product->stock < $validated['quantity']) {
                $insufficientStock = $product->stock;
                return;
            }
            $prevStock = $product->stock;
            $product->stock -= $validated['quantity'];
            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'out',
                'quantity' => -$validated['quantity'],
                'previous_stock' => $prevStock,
                'current_stock' => $product->stock,
                'reference_number' => 'OUT-' . date('YmdHis'),
                'notes' => $validated['notes'],
            ]);
        });

        if ($insufficientStock !== null) {
            return back()->with('error', "Gagal: Stok tersedia ({$insufficientStock}) tidak mencukupi untuk dikeluarkan ({$validated['quantity']}).");
        }

        return back()->with('success', 'Stok keluar berhasil dicatat.');
    }

    /**
     * Stock Opname / Penyesuaian Stok Fisik.
     */
    public function stockAdjustment(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'physical_stock' => 'required|integer|min:0|max:1000000',
            'notes' => 'required|string|max:500',
        ]);

        $physicalStock = $validated['physical_stock'];
        $movement = null;
        DB::transaction(function () use ($validated, $physicalStock, &$movement) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $prevStock = $product->stock;
            $diff = $physicalStock - $prevStock;
            if ($diff === 0) {
                return;
            }
            $product->stock = $physicalStock;
            $product->save();

            $movement = StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'adjustment',
                'quantity' => $diff,
                'previous_stock' => $prevStock,
                'current_stock' => $physicalStock,
                'reference_number' => 'OPNAME-' . date('YmdHis'),
                'notes' => $validated['notes'] . " (Selisih: " . ($diff > 0 ? "+{$diff}" : "{$diff}") . ")",
            ]);
        });

        if (!$movement) {
            return back()->with('info', 'Stok fisik sama dengan stok sistem. Tidak ada perubahan.');
        }

        $this->anomalyService->inspectStockAdjustment($movement);

        return back()->with('success', "Penyesuaian stok (stok opname) berhasil disimpan. Stok fisik kini: {$physicalStock} unit.");
    }

    /**
     * Riwayat Mutasi Stok (Stock Movement Audit Trail).
     */
    public function movements(Request $request)
    {
        $query = StockMovement::with(['product.category', 'user']);

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $movements = $query->latest()->paginate(15)->withQueryString();
        $products = Product::orderBy('name')->get();

        return view('inventory.movements', compact('movements', 'products'));
    }
}

