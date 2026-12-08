<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $sale->invoice_number }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Courier New', Courier, monospace;
        }
        body {
            background-color: #fff;
            color: #000;
            padding: 12px;
            width: 100%;
            max-width: 320px;
            margin: 0 auto;
            font-size: 12px;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        td {
            padding: 3px 0;
            vertical-align: top;
        }
        @media print {
            body {
                width: 100%;
                padding: 0;
            }
            @page {
                margin: 0;
                size: auto;
            }
        }
    </style>
</head>
<body>
    <div class="text-center">
        <h3 class="fw-bold" style="font-size: 16px;">SMARTSTOCK UMKM</h3>
        <p style="font-size: 10px;">Manajemen Inventori & Kasir Ritel Modern</p>
        <p style="font-size: 10px;">Jl. Raya Telang No. 1, Kamal, Bangkalan</p>
        <p style="font-size: 10px;">Telp: 0812-3456-7890</p>
    </div>

    <div class="divider"></div>

    <div>
        <div>No. Inv : {{ $sale->invoice_number }}</div>
        <div>Tgl     : {{ $sale->sale_date->format('d/m/Y H:i:s') }}</div>
        <div>Kasir   : {{ $sale->user->name ?? 'Kasir' }}</div>
        <div>Cust    : {{ $sale->customer->name ?? 'Pelanggan Umum' }}</div>
    </div>

    <div class="divider"></div>

    <table>
        @foreach($sale->items as $item)
        <tr>
            <td colspan="2" class="fw-bold">{{ $item->product->name ?? 'Item' }}</td>
        </tr>
        <tr>
            <td style="padding-left: 8px;">
                {{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', '.') }}
            </td>
            <td class="text-end">
                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
            </td>
        </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td>Subtotal</td>
            <td class="text-end">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($sale->discount > 0)
        <tr>
            <td>Diskon</td>
            <td class="text-end">- Rp {{ number_format($sale->discount, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr class="fw-bold" style="font-size: 13px;">
            <td>TOTAL</td>
            <td class="text-end">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Bayar ({{ strtoupper($sale->payment_method) }})</td>
            <td class="text-end">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="text-end">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="text-center" style="font-size: 10px; margin-top: 8px;">
        <p>*** TERIMA KASIH ***</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar kembali.</p>
        <p style="margin-top: 4px; font-size: 9px;">Enterprise System UTM 2026</p>
    </div>
</body>
</html>

