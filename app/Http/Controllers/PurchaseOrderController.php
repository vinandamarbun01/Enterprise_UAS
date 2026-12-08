<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseOrder::with(['supplier', 'user', 'items.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $purchaseOrders = $query->latest('order_date')->paginate(10)->withQueryString();
        $suppliers = Supplier::orderBy('name')->get();

        return view('purchase_orders.index', compact('purchaseOrders', 'suppliers'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        $nextId = (PurchaseOrder::max('id') ?? 0) + 1;
        $suggestedPoNumber = 'PO-' . date('Ymd') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        return view('purchase_orders.create', compact('suppliers', 'products', 'suggestedPoNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'po_number' => 'required|string|max:50|unique:purchase_orders,po_number',
            'supplier_id' => 'required|exists:suppliers,id',
            'order_date' => 'required|date',
            'items' => 'required|array|min:1|max:100',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1|max:1000000',
            'items.*.unit_cost' => 'required|numeric|min:0|max:1000000000000',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated) {
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['unit_cost'];
            }

            $po = PurchaseOrder::create([
                'po_number' => $validated['po_number'],
                'supplier_id' => $validated['supplier_id'],
                'user_id' => Auth::id(),
                'order_date' => $validated['order_date'],
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'subtotal' => $item['quantity'] * $item['unit_cost'],
                ]);
            }
        });

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order berhasil dibuat.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'user', 'items.product']);
        return view('purchase_orders.show', compact('purchaseOrder'));
    }

    /**
     * Receive goods from PO: updates product stock and logs stock movement.
     */
    public function receive(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'received') {
            return back()->with('info', 'Purchase Order ini sudah diterima sebelumnya.');
        }

        if ($purchaseOrder->status === 'cancelled') {
            return back()->with('error', 'Purchase Order yang sudah dibatalkan tidak dapat diterima.');
        }

        DB::transaction(function () use ($purchaseOrder) {
            $purchaseOrder->status = 'received';
            $purchaseOrder->received_date = Carbon::now();
            $purchaseOrder->save();

            foreach ($purchaseOrder->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if ($product) {
                    $prev = $product->stock;
                    $product->stock += $item->quantity;
                    // Optional update product cost price with latest PO cost
                    if ($item->unit_cost > 0) {
                        $product->cost_price = $item->unit_cost;
                    }
                    $product->save();

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id(),
                        'type' => 'purchase',
                        'quantity' => $item->quantity,
                        'previous_stock' => $prev,
                        'current_stock' => $product->stock,
                        'reference_number' => $purchaseOrder->po_number,
                        'notes' => 'Penerimaan barang PO ' . $purchaseOrder->po_number,
                    ]);
                }
            }
        });

        return redirect()->route('purchase-orders.show', $purchaseOrder)->with('success', 'Barang berhasil diterima! Stok inventori telah diperbarui secara otomatis.');
    }

    public function cancel(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'received') {
            return back()->with('error', 'PO yang sudah berstatus Diterima tidak dapat dibatalkan.');
        }

        $purchaseOrder->status = 'cancelled';
        $purchaseOrder->save();

        return back()->with('success', 'Purchase order dibatalkan.');
    }
}

