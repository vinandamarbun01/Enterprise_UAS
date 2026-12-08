@extends('layouts.app')

@section('title', 'Riwayat Mutasi Stok')
@section('page-title', 'Audit Trail Mutasi Stok')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Mutasi Stok (Stock Movements)</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Catatan lengkap historis setiap perubahan kuantitas stok barang masuk, keluar, penjualan, pembelian, dan opname.</p>
        </div>
        <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary btn-custom">
            <i class="bi bi-arrow-left"></i> Kembali ke Stok Barang
        </a>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('inventory.movements') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-3">
                <select name="product_id" class="form-select">
                    <option value="">Semua Produk</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-2">
                <select name="type" class="form-select">
                    <option value="">Semua Jenis Mutasi</option>
                    <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Stok Masuk (IN)</option>
                    <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Stok Keluar (OUT)</option>
                    <option value="sale" {{ request('type') == 'sale' ? 'selected' : '' }}>Penjualan Kasir</option>
                    <option value="purchase" {{ request('type') == 'purchase' ? 'selected' : '' }}>Penerimaan PO</option>
                    <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Stok Opname</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-2">
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" title="Dari Tanggal">
            </div>
            <div class="col-12 col-sm-6 col-md-2">
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" title="Sampai Tanggal">
            </div>
            <div class="col-12 col-sm-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel"></i> Terapkan</button>
                @if(request()->hasAny(['product_id', 'type', 'date_from', 'date_to']))
                    <a href="{{ route('inventory.movements') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Movement Table -->
    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Waktu & Tanggal</th>
                        <th>Produk</th>
                        <th class="text-center">Jenis Mutasi</th>
                        <th class="text-center">Perubahan (Delta)</th>
                        <th class="text-center">Stok Awal &rarr; Akhir</th>
                        <th>Ref / Invoice</th>
                        <th>Keterangan</th>
                        <th>Operator</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $m)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $m->created_at->format('d/m/Y H:i') }}</div>
                            <small class="text-muted">{{ $m->created_at->diffForHumans() }}</small>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $m->product->name ?? 'Produk Dihapus' }}</div>
                            <small class="text-muted">{{ $m->product->code ?? '-' }}</small>
                        </td>
                        <td class="text-center">
                            @switch($m->type)
                                @case('sale')
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">Penjualan POS</span>
                                    @break
                                @case('purchase')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Penerimaan PO</span>
                                    @break
                                @case('in')
                                    <span class="badge bg-success">Stok Masuk</span>
                                    @break
                                @case('out')
                                    <span class="badge bg-danger">Stok Keluar</span>
                                    @break
                                @case('adjustment')
                                    <span class="badge bg-warning text-dark border border-warning">Stok Opname</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary">{{ strtoupper($m->type) }}</span>
                            @endswitch
                        </td>
                        <td class="text-center fw-bold">
                            @if($m->quantity > 0)
                                <span class="text-success">+{{ $m->quantity }}</span>
                            @else
                                <span class="text-danger">{{ $m->quantity }}</span>
                            @endif
                            <small class="text-muted">{{ $m->product->unit ?? '' }}</small>
                        </td>
                        <td class="text-center">
                            <span class="text-muted">{{ $m->previous_stock }}</span>
                            <i class="bi bi-arrow-right mx-1 text-muted"></i>
                            <span class="fw-bold text-dark">{{ $m->current_stock }}</span>
                        </td>
                        <td>
                            @if($m->reference_number)
                                <span class="badge bg-light text-dark border font-monospace">{{ $m->reference_number }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-muted" style="max-width: 250px;">{{ $m->notes ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                <i class="bi bi-person me-1"></i>{{ $m->user->name ?? 'Sistem' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-arrow-left-right"></i></div>
                                <div class="fw-bold text-dark">Belum ada riwayat perubahan stok</div>
                                <div class="small">Catat stok masuk, stok keluar, atau stok opname untuk mulai melihat riwayatnya.</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movements->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $movements->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

