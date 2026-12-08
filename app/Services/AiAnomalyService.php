<?php

namespace App\Services;

use App\Models\AiAnomaly;
use App\Models\Sale;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AiAnomalyService
{
    /**
     * Run scan across recent sales and stock movements to detect anomalies.
     */
    public function runFullScan(): array
    {
        $newAnomaliesCount = 0;

        // 1. Scan Sales for abnormal discounts or unusually high sales
        $sales = Sale::with(['items.product', 'user', 'customer'])
            ->where('sale_date', '>=', Carbon::now()->subDays(30))
            ->get();

        if ($sales->count() > 0) {
            $avgTotal = $sales->avg('total');
            $avgDiscount = $sales->avg('discount');

            foreach ($sales as $sale) {
                // Check if already flagged
                $exists = AiAnomaly::where('reference_type', 'sale')
                    ->where('reference_id', $sale->id)
                    ->exists();

                if ($exists) continue;

                // Anomaly 1: Unusually high discount percentage (> 25% or > Rp 30.000)
                $discountPercent = $sale->subtotal > 0 ? ($sale->discount / $sale->subtotal) * 100 : 0;
                if ($discountPercent >= 25 && $sale->discount > 10000) {
                    AiAnomaly::create([
                        'type' => 'discount_anomaly',
                        'severity' => $discountPercent > 40 ? 'high' : 'medium',
                        'reference_id' => $sale->id,
                        'reference_type' => 'sale',
                        'title' => 'Diskon Tidak Wajar (' . round($discountPercent, 1) . '%)',
                        'description' => "Invoice {$sale->invoice_number} oleh kasir {$sale->user->name} memberikan diskon Rp " . number_format($sale->discount, 0, ',', '.') . " (" . round($discountPercent, 1) . "% dari subtotal Rp " . number_format($sale->subtotal, 0, ',', '.') . ").",
                        'anomaly_score' => min(0.99, round(0.50 + ($discountPercent / 100) * 0.5, 2)),
                        'status' => 'pending',
                    ]);
                    $newAnomaliesCount++;
                }

                // Anomaly 2: High transaction spike (> 3x average sales)
                if ($sale->total > ($avgTotal * 3.5) && $sale->total > 500000) {
                    AiAnomaly::create([
                        'type' => 'unusual_sale_value',
                        'severity' => 'medium',
                        'reference_id' => $sale->id,
                        'reference_type' => 'sale',
                        'title' => 'Lonjakan Nilai Transaksi',
                        'description' => "Invoice {$sale->invoice_number} bernilai Rp " . number_format($sale->total, 0, ',', '.') . " yang jauh melebihi rata-rata harian (Rp " . number_format($avgTotal, 0, ',', '.') . "). Perlu ditinjau kelengkapan pembayaran.",
                        'anomaly_score' => 0.78,
                        'status' => 'pending',
                    ]);
                    $newAnomaliesCount++;
                }
            }
        }

        // 2. Scan Stock Adjustments (Stock Opname) for abnormal discrepancies
        $movements = StockMovement::with(['product', 'user'])
            ->where('type', 'adjustment')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->get();

        foreach ($movements as $m) {
            $exists = AiAnomaly::where('reference_type', 'stock_movement')
                ->where('reference_id', $m->id)
                ->exists();

            if ($exists) continue;

            // Anomaly: Discrepancy > 10 units or loss value > Rp 150.000
            $qtyDiff = abs($m->quantity);
            $lossValue = $qtyDiff * ($m->product->cost_price ?? 0);

            if ($qtyDiff >= 10 || $lossValue >= 150000) {
                AiAnomaly::create([
                    'type' => 'stock_adjustment_anomaly',
                    'severity' => ($qtyDiff >= 20 || $lossValue >= 300000) ? 'high' : 'medium',
                    'reference_id' => $m->id,
                    'reference_type' => 'stock_movement',
                    'title' => 'Selisih Penyesuaian Stok Opname Signifikan',
                    'description' => "Produk {$m->product->name} disesuaikan sebanyak {$m->quantity} {$m->product->unit} (Perkiraan nilai selisih: Rp " . number_format($lossValue, 0, ',', '.') . ") oleh staf " . ($m->user->name ?? 'Gudang') . ". Catatan: " . ($m->notes ?? 'Tanpa keterangan'),
                    'anomaly_score' => min(0.95, round(0.60 + ($qtyDiff / 50) * 0.35, 2)),
                    'status' => 'pending',
                ]);
                $newAnomaliesCount++;
            }
        }

        return [
            'scanned_at' => Carbon::now()->toDateTimeString(),
            'new_anomalies_found' => $newAnomaliesCount,
            'total_pending' => AiAnomaly::where('status', 'pending')->count(),
        ];
    }

    /**
     * Inspect a single new sale transaction immediately during checkout.
     */
    public function inspectSale(Sale $sale): ?AiAnomaly
    {
        $discountPercent = $sale->subtotal > 0 ? ($sale->discount / $sale->subtotal) * 100 : 0;
        if ($discountPercent >= 25 && $sale->discount > 10000) {
            return AiAnomaly::create([
                'type' => 'discount_anomaly',
                'severity' => $discountPercent > 40 ? 'high' : 'medium',
                'reference_id' => $sale->id,
                'reference_type' => 'sale',
                'title' => 'Diskon Tidak Wajar (' . round($discountPercent, 1) . '%)',
                'description' => "Invoice {$sale->invoice_number} mendapatkan diskon Rp " . number_format($sale->discount, 0, ',', '.') . " (" . round($discountPercent, 1) . "%).",
                'anomaly_score' => min(0.99, round(0.50 + ($discountPercent / 100) * 0.5, 2)),
                'status' => 'pending',
            ]);
        }
        return null;
    }

    /**
     * Inspect a stock adjustment immediately.
     */
    public function inspectStockAdjustment(StockMovement $movement): ?AiAnomaly
    {
        $qtyDiff = abs($movement->quantity);
        $lossValue = $qtyDiff * ($movement->product->cost_price ?? 0);

        if ($qtyDiff >= 10 || $lossValue >= 150000) {
            return AiAnomaly::create([
                'type' => 'stock_adjustment_anomaly',
                'severity' => ($qtyDiff >= 20 || $lossValue >= 300000) ? 'high' : 'medium',
                'reference_id' => $movement->id,
                'reference_type' => 'stock_movement',
                'title' => 'Selisih Stok Opname Signifikan',
                'description' => "Produk {$movement->product->name} disesuaikan sebanyak {$movement->quantity} {$movement->product->unit}. Estimasi nilai: Rp " . number_format($lossValue, 0, ',', '.'),
                'anomaly_score' => min(0.95, round(0.60 + ($qtyDiff / 50) * 0.35, 2)),
                'status' => 'pending',
            ]);
        }
        return null;
    }
}

