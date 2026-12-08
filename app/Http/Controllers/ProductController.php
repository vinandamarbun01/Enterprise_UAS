<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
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
        }

        $products = $query->orderBy('name')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        // Generate recommendation code
        $nextId = (Product::max('id') ?? 0) + 1;
        $suggestedCode = 'PRD-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        return view('products.create', compact('categories', 'suggestedCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'code' => 'required|string|max:50|unique:products,code',
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'cost_price' => 'required|numeric|min:0|max:1000000000000',
            'selling_price' => 'required|numeric|min:0|max:1000000000000|gte:cost_price',
            'stock' => 'required|integer|min:0|max:1000000',
            'min_stock' => 'required|integer|min:0|max:1000000',
            'description' => 'nullable|string|max:2000',
        ]);

        $product = Product::create($validated);

        // Record initial stock if > 0
        if ($product->stock > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $product->stock,
                'previous_stock' => 0,
                'current_stock' => $product->stock,
                'reference_number' => 'INITIAL',
                'notes' => 'Stok awal saat penambahan produk baru',
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Produk "' . $product->name . '" berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'code' => 'required|string|max:50|unique:products,code,' . $product->id,
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'cost_price' => 'required|numeric|min:0|max:1000000000000',
            'selling_price' => 'required|numeric|min:0|max:1000000000000|gte:cost_price',
            'min_stock' => 'required|integer|min:0|max:1000000',
            'description' => 'nullable|string|max:2000',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Produk "' . $product->name . '" berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->saleItems()->exists() || $product->purchaseOrderItems()->exists() || $product->stockMovements()->exists()) {
            return back()->with('error', 'Produk memiliki riwayat transaksi atau mutasi dan tidak dapat dihapus.');
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk "' . $name . '" berhasil dihapus.');
    }

    /**
     * AJAX search endpoint for POS and fast modals.
     */
    public function searchApi(Request $request)
    {
        $validated = $request->validate(['q' => 'nullable|string|max:100']);
        $q = $validated['q'] ?? '';
        $products = Product::where('name', 'like', "%{$q}%")
            ->orWhere('code', 'like', "%{$q}%")
            ->limit(15)
            ->get();

        return response()->json($products);
    }
}

