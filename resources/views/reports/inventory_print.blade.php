<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventori Stok - SmartStock UMKM</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; margin: 20px; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 5px 7px; }
        th { background: #f2f2f2; }
        .summary-row { display: flex; gap: 20px; margin: 12px 0; flex-wrap: wrap; }
        .summary-item { flex: 1; min-width: 180px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .summary-item small { display: block; color: #888; font-size: 10px; }
        .summary-item strong { font-size: 13px; }
        @media print {
            .no-print { display: none; }
            @page { margin: 15mm; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 6px 14px; cursor: pointer; background: #007bff; color: white; border: none; border-radius: 4px;">Cetak Laporan</button>
        <button onclick="window.close()" style="padding: 6px 14px; cursor: pointer; margin-left: 8px;">Tutup</button>
    </div>

    <div class="text-center">
        <h2 style="margin: 0;">SMARTSTOCK UMKM</h2>
        <h3 style="margin: 4px 0;">LAPORAN VALUASI INVENTORI STOK BARANG</h3>
        <p style="margin: 2px 0; color: #666;">Dicetak pada: {{ now()->format('d F Y, H:i:s') }}</p>
    </div>

    <div class="summary-row">
        <div class="summary-item">
            <small>TOTAL UNIT STOK</small>
            <strong>{{ number_format($totalUnits, 0, ',', '.') }} Unit</strong>
        </div>
        <div class="summary-item">
            <small>NILAI ASET MODAL (HPP)</small>
            <strong>Rp {{ number_format($totalCostValuation, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-item">
            <small>POTENSI NILAI JUAL</small>
            <strong>Rp {{ number_format($totalSellingValuation, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-item">
            <small>ESTIMASI MARGIN BARANG</small>
            <strong>Rp {{ number_format($potentialMargin, 0, ',', '.') }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode SKU</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th class="text-center">Stok</th>
                <th class="text-center">Min</th>
                <th class="text-end">H. Modal (Rp)</th>
                <th class="text-end">H. Jual (Rp)</th>
                <th class="text-end">Nilai Aset (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $idx => $p)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>{{ $p->code }}</td>
                <td class="fw-bold">{{ $p->name }}</td>
                <td>{{ $p->category->name ?? '-' }}</td>
                <td class="text-center">{{ $p->unit }}</td>
                <td class="text-center fw-bold">{{ $p->stock }}</td>
                <td class="text-center">{{ $p->min_stock }}</td>
                <td class="text-end">{{ number_format($p->cost_price, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($p->selling_price, 0, ',', '.') }}</td>
                <td class="text-end fw-bold">{{ number_format($p->stock * $p->cost_price, 0, ',', '.') }}</td>
                <td>{{ $p->stock <= 0 ? 'HABIS' : ($p->stock <= $p->min_stock ? 'KRITIS' : 'AMAN') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="fw-bold">
                <td colspan="5" class="text-end">TOTAL KESELURUHAN:</td>
                <td class="text-center">{{ $totalUnits }}</td>
                <td></td>
                <td></td>
                <td></td>
                <td class="text-end">{{ number_format($totalCostValuation, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>

