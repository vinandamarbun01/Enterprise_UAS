@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan & Rekapitulasi Penjualan')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Laporan Penjualan & Margin Keuntungan</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Analisis omset penjualan, perputaran kasir, potongan harga, dan margin laba bersih toko.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reports.sales', array_merge(request()->all(), ['export' => 'csv'])) }}" class="btn btn-outline-success btn-custom shadow-sm">
                <i class="bi bi-file-earmark-excel"></i> Ekspor CSV / Excel
            </a>
            <a href="{{ route('reports.sales', array_merge(request()->all(), ['export' => 'print'])) }}" target="_blank" class="btn btn-outline-secondary btn-custom">
                <i class="bi bi-printer"></i> Cetak / PDF
            </a>
        </div>
    </div>

    <!-- Date Filter Card -->
    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('reports.sales') }}" class="row g-2 align-items-center">
            <div class="col-12 col-sm-4">
                <label class="form-label small fw-semibold mb-1">Dari Tanggal:</label>
                <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
            </div>
            <div class="col-12 col-sm-4">
                <label class="form-label small fw-semibold mb-1">Sampai Tanggal:</label>
                <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
            </div>
            <div class="col-12 col-sm-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 fw-bold mt-sm-auto"><i class="bi bi-funnel"></i> Tampilkan Laporan</button>
            </div>
        </form>
    </div>

    <!-- Financial KPI Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">TOTAL OMSET PENJUALAN</div>
                    <h4 class="fw-bold mb-1 text-primary">Rp {{ number_format($totalOmset, 0, ',', '.') }}</h4>
                    <small class="text-muted"><i class="bi bi-receipt me-1"></i>{{ $totalTransaksi }} transaksi</small>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">TOTAL MODAL BARANG (HPP)</div>
                    <h4 class="fw-bold mb-1 text-secondary">Rp {{ number_format($totalModal, 0, ',', '.') }}</h4>
                    <small class="text-muted">Biaya modal pokok produk</small>
                </div>
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-tag"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">ESTIMASI LABA KOTOR</div>
                    <h4 class="fw-bold mb-1 text-success">Rp {{ number_format($totalLaba, 0, ',', '.') }}</h4>
                    <small class="text-success fw-semibold">
                        Margin: {{ $totalOmset > 0 ? round(($totalLaba / $totalOmset) * 100, 1) : 0 }}%
                    </small>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">TOTAL DISKON DIBERIKAN</div>
                    <h4 class="fw-bold mb-1 text-warning">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</h4>
                    <small class="text-muted">Potongan promosi</small>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-percent"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Report Table -->
    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Waktu Transaksi</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th>Metode Bayar</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Diskon</th>
                        <th class="text-end">Total Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $s)
                    <tr>
                        <td>
                            <a href="{{ route('pos.detail', $s) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                                {{ $s->invoice_number }}
                            </a>
                        </td>
                        <td>{{ $s->sale_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $s->user->name ?? '-' }}</td>
                        <td>{{ $s->customer->name ?? 'Pelanggan Umum' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ strtoupper($s->payment_method) }}</span></td>
                        <td class="text-end">Rp {{ number_format($s->subtotal, 0, ',', '.') }}</td>
                        <td class="text-end text-warning">
                            {{ $s->discount > 0 ? '- Rp ' . number_format($s->discount, 0, ',', '.') : '-' }}
                        </td>
                        <td class="text-end fw-bold text-dark">Rp {{ number_format($s->total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Tidak ada data transaksi pada rentang tanggal tersebut.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="5" class="text-end">TOTAL KESELURUHAN ({{ $sales->count() }} Transaksi):</td>
                        <td class="text-end">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</td>
                        <td class="text-end text-warning">- Rp {{ number_format($totalDiskon, 0, ',', '.') }}</td>
                        <td class="text-end text-primary fs-6">Rp {{ number_format($totalOmset, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

