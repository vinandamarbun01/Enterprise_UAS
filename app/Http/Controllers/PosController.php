<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Services\AiAnomalyService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    protected AiAnomalyService $anomalyService;
    public function __construct(AiAnomalyService $anomalyService)
    {
        $this->anomalyService = $anomalyService;
    }

    /**
     * Point of Sale Interface.
     */
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $nextId = (Sale::max('id') ?? 0) + 1;
        $suggestedInvoice = 'INV-' . date('Ymd') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        return view('pos.index', compact(
            'categories',
            'customers',
            'products',
            'suggestedInvoice'
        ));
    }

    /**
     * Checkout Sale Transaction.
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => 'required|string|max:100|unique:sales,invoice_number',
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1|max:100000',
            'subtotal' => 'required|numeric|min:0|max:1000000000000',
            'discount' => 'nullable|numeric|min:0|max:1000000000000',
            'paid_amount' => 'required|numeric|min:0|max:1000000000000',
            'payment_method' => 'required|in:cash,transfer,qris,debit',
            'notes' => 'nullable|string|max:500',
        ]);

        $sale = null;
        $errorResponse = null;

        DB::transaction(function () use ($validated, &$sale, &$errorResponse) {
            $subtotal = 0;
            $itemsToSave = [];

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    $errorResponse = response()->json([
                        'status' => 'error',
                        'message' => "Stok produk '{$product->name}' tidak mencukupi (Tersisa: {$product->stock}, Diminta: {$item['quantity']}).",
                    ], 422);
                    return;
                }

                $lineTotal = $product->selling_price * $item['quantity'];
                $subtotal += $lineTotal;

                $itemsToSave[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->selling_price,
                    'cost_price' => $product->cost_price,
                    'subtotal' => $lineTotal,
                ];
            }

            $discount = (float)($validated['discount'] ?? 0);
            if ($discount > $subtotal) {
                $errorResponse = response()->json([
                    'status' => 'error',
                    'message' => 'Diskon tidak boleh melebihi subtotal belanja.',
                ], 422);
                return;
            }

            $total = max(0, $subtotal - $discount);
            $paid = (float)$validated['paid_amount'];

            if ($paid < $total) {
                $errorResponse = response()->json([
                    'status' => 'error',
                    'message' => 'Uang pembayaran kurang dari total tagihan (Total: Rp ' . number_format($total, 0, ',', '.') . ').',
                ], 422);
                return;
            }

            $change = $paid - $total;

            $sale = Sale::create([
                'invoice_number' => $validated['invoice_number'],
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => Auth::id(),
                'sale_date' => Carbon::now(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => 0,
                'total' => $total,
                'paid_amount' => $paid,
                'change_amount' => $change,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($itemsToSave as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'cost_price' => $item['cost_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Decrement stock & record stock movement
                $prod = $item['product'];
                $prev = $prod->stock;
                $prod->stock -= $item['quantity'];
                $prod->save();

                StockMovement::create([
                    'product_id' => $prod->id,
                    'user_id' => Auth::id(),
                    'type' => 'sale',
                    'quantity' => -$item['quantity'],
                    'previous_stock' => $prev,
                    'current_stock' => $prod->stock,
                    'reference_number' => $sale->invoice_number,
                    'notes' => 'Penjualan kasir POS',
                ]);
            }
        });

        if ($errorResponse) {
            return $errorResponse;
        }

        // Run real-time AI anomaly inspection on this sale
        if ($sale) {
            $this->anomalyService->inspectSale($sale);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi berhasil diproses!',
            'sale_id' => $sale->id,
            'invoice_number' => $sale->invoice_number,
            'total' => $sale->total,
            'paid' => $sale->paid_amount,
            'change' => $sale->change_amount,
            'receipt_url' => route('pos.receipt', $sale->id),
        ]);
    }

    /**
     * Thermal Receipt Printable View.
     */
    public function receipt(Sale $sale)
    {
        $sale->load(['items.product', 'customer', 'user']);
        return view('pos.receipt', compact('sale'));
    }

    /**
     * Riwayat Transaksi Penjualan.
     */
    public function history(Request $request)
    {
        $query = Sale::with(['user', 'customer', 'items.product']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('invoice_number', 'like', "%{$search}%");
        }

        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }

        $sales = $query->latest('sale_date')->paginate(15)->withQueryString();

        return view('pos.history', compact('sales'));
    }

    public function detail(Sale $sale)
    {
        $sale->load(['items.product', 'customer', 'user']);
        return view('pos.detail', compact('sale'));
    }
}

