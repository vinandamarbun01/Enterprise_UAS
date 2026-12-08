<?php

namespace App\Http\Controllers;

use App\Models\AiAnomaly;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Kasir role can be quickly redirected to POS or shown POS-focused dashboard
        if ($user->role === 'kasir') {
            return redirect()->route('pos.index');
        }

        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // 1. KPIs
        $salesToday = Sale::whereDate('sale_date', $today)->sum('total');
        $transactionsToday = Sale::whereDate('sale_date', $today)->count();

        $salesThisMonth = Sale::where('sale_date', '>=', $startOfMonth)->sum('total');
        $transactionsThisMonth = Sale::where('sale_date', '>=', $startOfMonth)->count();

        // Total Inventory & Value
        $totalProducts = Product::count();
        $totalStockUnits = Product::sum('stock');
        $inventoryAssetValue = Product::selectRaw('SUM(stock * cost_price) as asset_val')->value('asset_val') ?? 0;
        $inventoryPotentialValue = Product::selectRaw('SUM(stock * selling_price) as sell_val')->value('sell_val') ?? 0;

        // Estimated Gross Profit this month
        $profitThisMonth = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.sale_date', '>=', $startOfMonth)
            ->selectRaw('SUM(sale_items.subtotal - (sale_items.quantity * sale_items.cost_price)) as profit')
            ->value('profit') ?? 0;

        // Low stock products count & list
        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock', 'asc')
            ->get();

        // Pending AI anomalies count & list
        $pendingAnomalies = AiAnomaly::where('status', 'pending')
            ->orderBy('severity', 'desc')
            ->latest()
            ->take(5)
            ->get();

        // Recent 5 sales
        $recentSales = Sale::with(['user', 'customer', 'items.product'])
            ->latest('sale_date')
            ->take(5)
            ->get();

        // 2. Chart Data: Last 30 Days Sales Trend
        $thirtyDaysAgo = Carbon::now()->subDays(29)->startOfDay();
        $dailySalesRaw = Sale::where('sale_date', '>=', $thirtyDaysAgo)
            ->select(DB::raw('DATE(sale_date) as date'), DB::raw('SUM(total) as daily_total'), DB::raw('COUNT(*) as daily_count'))
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->orderBy('date', 'asc')
            ->pluck('daily_total', 'date')
            ->toArray();

        $chartLabels = [];
        $chartSalesData = [];
        $current = $thirtyDaysAgo->copy();

        while ($current->lte(Carbon::now())) {
            $dateStr = $current->format('Y-m-d');
            $chartLabels[] = $current->format('d M');
            $chartSalesData[] = isset($dailySalesRaw[$dateStr]) ? (float)$dailySalesRaw[$dateStr] : 0;
            $current->addDay();
        }

        // 3. Top 5 Best Selling Products (Quantity)
        $topProducts = SaleItem::join('products', 'sale_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $topProductLabels = $topProducts->pluck('name')->toArray();
        $topProductData = $topProducts->pluck('total_sold')->toArray();

        // 4. Sales by Category
        $salesByCategory = SaleItem::join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(sale_items.subtotal) as total_sales'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_sales')
            ->get();

        $categoryLabels = $salesByCategory->pluck('name')->toArray();
        $categoryData = $salesByCategory->pluck('total_sales')->toArray();

        return view('dashboard.index', compact(
            'salesToday',
            'transactionsToday',
            'salesThisMonth',
            'transactionsThisMonth',
            'totalProducts',
            'totalStockUnits',
            'inventoryAssetValue',
            'inventoryPotentialValue',
            'profitThisMonth',
            'lowStockProducts',
            'pendingAnomalies',
            'recentSales',
            'chartLabels',
            'chartSalesData',
            'topProductLabels',
            'topProductData',
            'categoryLabels',
            'categoryData'
        ));
    }
}

