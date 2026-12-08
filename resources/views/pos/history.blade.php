@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi Kasir')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Transaksi Penjualan</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Daftar seluruh nota penjualan kasir POS, diskon, dan status pembayaran.</p>
        </div>
        <a href="{{ route('pos.index') }}" class="btn btn-primary btn-custom shadow-sm">
            <i class="bi bi-cart-plus"></i> Buka Kasir POS
        </a>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('pos.history') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nomor invoice..." value="{{ request('search') }}">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" title="Dari Tanggal">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" title="Sampai Tanggal">
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel"></i> Filter</button>
                @if(request()->hasAny(['search', 'date_from', 'date_to']))
                    <a href="{{ route('pos.history') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Sales Table -->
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
                        <th>Diskon</th>
                        <th>Total Belanja</th>
                        <th class="text-end">Aksi</th>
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
                        <td>
                            <div>{{ $s->sale_date->format('d/m/Y H:i') }}</div>
                            <small class="text-muted">{{ $s->sale_date->diffForHumans() }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                <i class="bi bi-person me-1"></i>{{ $s->user->name ?? 'Kasir' }}
                            </span>
                        </td>
                        <td>{{ $s->customer->name ?? 'Pelanggan Umum' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ strtoupper($s->payment_method) }}</span></td>
                        <td>
                            @if($s->discount > 0)
                                <span class="badge bg-warning text-dark">- Rp {{ number_format($s->discount, 0, ',', '.') }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-bold text-dark fs-6">Rp {{ number_format($s->total, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('pos.detail', $s) }}" class="btn btn-outline-primary" title="Lihat Rincian Item">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('pos.receipt', $s) }}" target="_blank" class="btn btn-outline-secondary" title="Cetak Ulang Struk">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-receipt"></i></div>
                                <div class="fw-bold text-dark">Transaksi belum tersedia</div>
                                <div class="small mb-3">Transaksi yang selesai diproses akan tampil di sini.</div>
                                <a href="{{ route('pos.index') }}" class="btn btn-sm btn-primary"><i class="bi bi-cart-plus me-1"></i>Buka Kasir</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $sales->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

