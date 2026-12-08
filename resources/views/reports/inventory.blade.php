@extends('layouts.app')

@section('title', 'Laporan Inventori Stok')
@section('page-title', 'Laporan Valuasi Inventori Stok')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Laporan Valuasi Inventori & Stok Barang</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Rekapitulasi nilai aset barang berdasarkan harga modal (HPP) dan potensi penjualan seluruh inventori gudang.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reports.inventory', array_merge(request()->all(), ['export' => 'csv'])) }}" class="btn btn-outline-success btn-custom shadow-sm">
                <i class="bi bi-file-earmark-excel"></i> Ekspor CSV / Excel
            </a>
            <a href="{{ route('reports.inventory', array_merge(request()->all(), ['export' => 'print'])) }}" target="_blank" class="btn btn-outline-secondary btn-custom">
                <i class="bi bi-printer"></i> Cetak / PDF
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('reports.inventory') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-8">
                <select name="category_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori Produk</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="bi bi-funnel"></i> Filter Kategori</button>
                @if(request('category_id'))
                    <a href="{{ route('reports.inventory') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Summary Valuation Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">TOTAL UNIT STOK</div>
                    <h4 class="fw-bold mb-1 text-primary">{{ number_format($totalUnits, 0, ',', '.') }} Unit</h4>
                    <small class="text-muted">Dari {{ $products->count() }} SKU produk</small>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">NILAI ASET MODAL (HPP)</div>
                    <h4 class="fw-bold mb-1 text-dark">Rp {{ number_format($totalCostValuation, 0, ',', '.') }}</h4>
                    <small class="text-muted">Nilai buku inventori</small>
                </div>
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">POTENSI NILAI JUAL</div>
                    <h4 class="fw-bold mb-1 text-success">Rp {{ number_format($totalSellingValuation, 0, ',', '.') }}</h4>
                    <small class="text-muted">Jika terjual semua</small>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">ESTIMASI MARGIN BARANG</div>
                    <h4 class="fw-bold mb-1 text-info">Rp {{ number_format($potentialMargin, 0, ',', '.') }}</h4>
                    <small class="text-muted">
                        {{ $totalCostValuation > 0 ? round(($potentialMargin / $totalCostValuation) * 100, 1) : 0 }}% dari HPP
                    </small>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-percent"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Valuation Table -->
    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th class="text-center">Stok Fisik</th>
                        <th class="text-center">Min Stok</th>
                        <th class="text-end">Harga Modal (Rp)</th>
                        <th class="text-end">Harga Jual (Rp)</th>
                        <th class="text-end">Nilai Aset Modal (Rp)</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $p->code }}</span></td>
                        <td class="fw-bold text-dark">{{ $p->name }}</td>
                        <td><span class="badge bg-light text-primary border">{{ $p->category->name ?? '-' }}</span></td>
                        <td>{{ $p->unit }}</td>
                        <td class="text-center fw-bold {{ $p->stock <= $p->min_stock ? 'text-danger' : 'text-dark' }}">{{ $p->stock }}</td>
                        <td class="text-center text-muted">{{ $p->min_stock }}</td>
                        <td class="text-end">{{ number_format($p->cost_price, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($p->selling_price, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold text-dark">Rp {{ number_format($p->stock * $p->cost_price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($p->stock <= 0)
                                <span class="badge bg-danger">Habis</span>
                            @elseif($p->stock <= $p->min_stock)
                                <span class="badge bg-warning text-dark">Kritis</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">Tidak ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="4" class="text-end">TOTAL ({{ $products->count() }} SKU):</td>
                        <td class="text-center">{{ $totalUnits }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="text-end text-primary">Rp {{ number_format($totalCostValuation, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

