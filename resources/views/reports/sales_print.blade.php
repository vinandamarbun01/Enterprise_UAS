<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan ({{ $dateFrom }} s/d {{ $dateTo }})</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; margin: 20px; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; }
        th { background: #f2f2f2; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 6px 12px; cursor: pointer;">Cetak Laporan</button>
        <button onclick="window.close()" style="padding: 6px 12px; cursor: pointer;">Tutup</button>
    </div>

    <div class="text-center">
        <h2>SMARTSTOCK UMKM</h2>
        <h3>LAPORAN PENJUALAN TOKO</h3>
        <p>Periode: {{ $dateFrom }} s/d {{ $dateTo }}</p>
    </div>

    <div style="margin: 15px 0; display: flex; justify-content: space-between;">
        <div>Total Transaksi: <strong>{{ $totalTransaksi }}</strong></div>
        <div>Total Diskon: <strong>Rp {{ number_format($totalDiskon, 0, ',', '.') }}</strong></div>
        <div>Estimasi Laba Kotor: <strong>Rp {{ number_format($totalLaba, 0, ',', '.') }}</strong></div>
        <div>Total Omset: <strong>Rp {{ number_format($totalOmset, 0, ',', '.') }}</strong></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Invoice</th>
                <th>Tanggal & Waktu</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th>Metode Bayar</th>
                <th class="text-end">Subtotal (Rp)</th>
                <th class="text-end">Diskon (Rp)</th>
                <th class="text-end">Total Akhir (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $idx => $s)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>{{ $s->invoice_number }}</td>
                <td>{{ $s->sale_date->format('d/m/Y H:i') }}</td>
                <td>{{ $s->user->name ?? '-' }}</td>
                <td>{{ $s->customer->name ?? 'Umum' }}</td>
                <td>{{ strtoupper($s->payment_method) }}</td>
                <td class="text-end">{{ number_format($s->subtotal, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($s->discount, 0, ',', '.') }}</td>
                <td class="text-end fw-bold">{{ number_format($s->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="fw-bold">
                <td colspan="6" class="text-end">TOTAL KESELURUHAN:</td>
                <td class="text-end">{{ number_format($totalSubtotal, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($totalDiskon, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($totalOmset, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>

