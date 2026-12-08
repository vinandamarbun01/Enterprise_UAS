@extends('layouts.app')

@section('title', 'Purchase Orders')
@section('page-title', 'Pembelian (Purchase Orders)')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Purchase Orders (Pengadaan Barang)</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola pesanan pembelian barang ke pemasok, monitoring status pengiriman, dan validasi penerimaan barang ke gudang.</p>
        </div>
        <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary btn-custom shadow-sm">
            <i class="bi bi-plus-lg"></i> Buat Purchase Order Baru
        </a>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('purchase-orders.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <select name="supplier_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Pemasok (Suppliers)</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}" {{ request('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status PO</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Penerimaan (Pending)</option>
                    <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>Sudah Diterima (Received)</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel"></i> Terapkan</button>
                @if(request()->hasAny(['supplier_id', 'status']))
                    <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Purchase Orders Table -->
    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Purchase Order</th>
                        <th>Tanggal Pesan</th>
                        <th>Pemasok (Supplier)</th>
                        <th>Jumlah Item</th>
                        <th>Total Biaya</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchaseOrders as $po)
                    <tr>
                        <td>
                            <a href="{{ route('purchase-orders.show', $po) }}" class="fw-bold text-primary text-decoration-none font-monospace">
                                {{ $po->po_number }}
                            </a>
                        </td>
                        <td>{{ $po->order_date->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $po->supplier->name ?? '-' }}</div>
                            <small class="text-muted">{{ $po->supplier->phone ?? '' }}</small>
                        </td>
                        <td>{{ $po->items->count() }} macam item</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($po->status === 'received')
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Diterima</span>
                            @elseif($po->status === 'pending')
                                <span class="badge bg-warning text-dark"><i class="bi bi-clock-history me-1"></i>Menunggu</span>
                            @else
                                <span class="badge bg-danger">Dibatalkan</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('purchase-orders.show', $po) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-bag"></i></div>
                                <div class="fw-bold text-dark">Belum ada pesanan pembelian</div>
                                <div class="small mb-3">Buat pesanan untuk mencatat pengadaan barang dari pemasok.</div>
                                <a href="{{ route('purchase-orders.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat Pesanan</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($purchaseOrders->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $purchaseOrders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

