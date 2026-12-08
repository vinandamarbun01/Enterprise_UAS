<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Laporan Penjualan.
     */
    public function sales(Request $request)
    {
        $filters = $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'export' => 'nullable|in:csv,print',
        ]);
        $dateFrom = $filters['date_from'] ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $dateTo = $filters['date_to'] ?? Carbon::now()->format('Y-m-d');

        $sales = Sale::with(['user', 'customer', 'items.product'])
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->orderBy('sale_date', 'desc')
            ->get();

        $totalOmset = $sales->sum('total');
        $totalDiskon = $sales->sum('discount');
        $totalSubtotal = $sales->sum('subtotal');
        $totalTransaksi = $sales->count();

        // Calculate total cost & net profit
        $totalModal = 0;
        foreach ($sales as $s) {
            foreach ($s->items as $item) {
                $totalModal += ($item->quantity * $item->cost_price);
            }
        }
        $totalLaba = $totalOmset - $totalModal;

        if (($filters['export'] ?? null) === 'csv') {
            return $this->exportSalesCsv($sales, $dateFrom, $dateTo);
        }

        if (($filters['export'] ?? null) === 'print') {
            return view('reports.sales_print', compact('sales', 'dateFrom', 'dateTo', 'totalOmset', 'totalDiskon', 'totalSubtotal', 'totalTransaksi', 'totalModal', 'totalLaba'));
        }

        return view('reports.sales', compact(
            'sales',
            'dateFrom',
            'dateTo',
            'totalOmset',
            'totalDiskon',
            'totalSubtotal',
            'totalTransaksi',
            'totalModal',
            'totalLaba'
        ));
    }

    /**
     * Laporan Inventori & Valuasi Stok.
     */
    public function inventory(Request $request)
    {
        $filters = $request->validate([
            'category_id' => 'nullable|integer|exists:categories,id',
            'export' => 'nullable|in:csv,print',
        ]);
        $categoryId = $filters['category_id'] ?? null;
        $query = Product::with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        $totalUnits = $products->sum('stock');
        $totalCostValuation = $products->sum(fn($p) => $p->stock * $p->cost_price);
        $totalSellingValuation = $products->sum(fn($p) => $p->stock * $p->selling_price);
        $potentialMargin = $totalSellingValuation - $totalCostValuation;

        if (($filters['export'] ?? null) === 'csv') {
            return $this->exportInventoryCsv($products);
        }

        if (($filters['export'] ?? null) === 'print') {
            return view('reports.inventory_print', compact('products', 'totalUnits', 'totalCostValuation', 'totalSellingValuation', 'potentialMargin'));
        }

        return view('reports.inventory', compact(
            'products',
            'categories',
            'totalUnits',
            'totalCostValuation',
            'totalSellingValuation',
            'potentialMargin'
        ));
    }

    /**
     * CSV Export for Sales.
     */
    protected function exportSalesCsv($sales, $dateFrom, $dateTo)
    {
        $filename = "laporan_penjualan_{$dateFrom}_sd_{$dateTo}.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($sales) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['No. Invoice', 'Tanggal & Waktu', 'Kasir', 'Pelanggan', 'Metode Bayar', 'Subtotal (Rp)', 'Diskon (Rp)', 'Total (Rp)']);

            foreach ($sales as $s) {
                fputcsv($handle, [
                    $s->invoice_number,
                    $s->sale_date->format('Y-m-d H:i'),
                    $s->user->name ?? '-',
                    $s->customer->name ?? 'Pelanggan Umum',
                    strtoupper($s->payment_method),
                    $s->subtotal,
                    $s->discount,
                    $s->total,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * CSV Export for Inventory.
     */
    protected function exportInventoryCsv($products)
    {
        $filename = "laporan_inventori_stok_" . date('Ymd') . ".csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($products) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['Kode SKU', 'Nama Produk', 'Kategori', 'Satuan', 'Stok Saat Ini', 'Batas Minimum', 'Harga Beli (Rp)', 'Harga Jual (Rp)', 'Nilai Aset Modal (Rp)']);

            foreach ($products as $p) {
                fputcsv($handle, [
                    $p->code,
                    $p->name,
                    $p->category->name ?? '-',
                    $p->unit,
                    $p->stock,
                    $p->min_stock,
                    $p->cost_price,
                    $p->selling_price,
                    $p->stock * $p->cost_price,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}

