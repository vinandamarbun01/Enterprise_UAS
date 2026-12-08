@extends('layouts.app')

@section('title', 'Detail Penjualan')
@section('page-title', 'Rincian Penjualan POS')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <a href="{{ route('pos.history') }}" class="text-decoration-none text-muted mb-2 d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i> Kembali ke Riwayat Transaksi
            </a>
            <h4 class="fw-bold mb-1">Invoice: {{ $sale->invoice_number }}</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Transaksi oleh {{ $sale->user->name ?? 'Kasir' }} pada {{ $sale->sale_date->format('d F Y, H:i:s') }}.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pos.receipt', $sale) }}" target="_blank" class="btn btn-outline-primary btn-custom">
                <i class="bi bi-printer"></i> Cetak Struk Kasir
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card card-custom p-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Item yang Dibeli</h6>

                <div class="table-responsive">
                    <table class="table table-bordered table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th class="text-center">Kuantitas</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->items as $idx => $item)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-bold">{{ $item->product->name ?? 'Item' }}</div>
                                    <small class="text-muted">{{ $item->product->code ?? '-' }}</small>
                                </td>
                                <td class="text-center fw-bold">{{ $item->quantity }} {{ $item->product->unit ?? '' }}</td>
                                <td class="text-end">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end fw-semibold">Subtotal:</td>
                                <td class="text-end">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @if($sale->discount > 0)
                            <tr>
                                <td colspan="4" class="text-end fw-semibold text-warning">Diskon Penjualan:</td>
                                <td class="text-end text-warning">- Rp {{ number_format($sale->discount, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            <tr class="table-light">
                                <td colspan="4" class="text-end fw-bold fs-6">TOTAL TAGIHAN:</td>
                                <td class="text-end fw-bold fs-6 text-primary">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card card-custom p-4 mb-3">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Ringkasan Pembayaran</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Metode:</span>
                    <strong class="text-uppercase">{{ $sale->payment_method }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Tagihan:</span>
                    <strong>Rp {{ number_format($sale->total, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Uang Diterima:</span>
                    <strong>Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between pt-2 border-top">
                    <span class="fw-bold text-success">Kembalian:</span>
                    <strong class="text-success fs-6">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="card card-custom p-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Data Pelanggan</h6>
                <div>
                    <div class="fw-bold">{{ $sale->customer->name ?? 'Pelanggan Umum' }}</div>
                    <small class="text-muted d-block">{{ $sale->customer->phone ?? 'Tanpa nomor telepon' }}</small>
                    <small class="text-muted d-block">{{ $sale->customer->address ?? '' }}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

