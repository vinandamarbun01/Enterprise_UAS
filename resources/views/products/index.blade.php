@extends('layouts.app')

@section('title', 'Katalog Produk')
@section('page-title', 'Master Data Produk')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Daftar Produk & Inventori</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola seluruh item barang dagangan, harga beli/jual, dan batas stok minimum.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary btn-custom shadow-sm">
            <i class="bi bi-plus-lg"></i> Tambah Produk Baru
        </a>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama produk atau barcode / SKU..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <select name="category_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-2">
                <select name="filter" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status Stok</option>
                    <option value="low_stock" {{ request('filter') == 'low_stock' ? 'selected' : '' }}>Stok Menipis (Kritis)</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel"></i> Filter</button>
                @if(request()->hasAny(['search', 'category_id', 'filter']))
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode / SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Modal</th>
                        <th>Harga Jual</th>
                        <th class="text-center">Stok Fisik</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace">{{ $p->code }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $p->name }}</div>
                            <small class="text-muted">{{ $p->unit }} &bull; Margin: {{ round($p->margin, 1) }}%</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-primary border">{{ $p->category->name ?? '-' }}</span>
                        </td>
                        <td>Rp {{ number_format($p->cost_price, 0, ',', '.') }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($p->selling_price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="fw-bold fs-6">{{ $p->stock }}</span>
                            <small class="text-muted d-block" style="font-size: 0.72rem;">Min: {{ $p->min_stock }}</small>
                        </td>
                        <td class="text-center">
                            @if($p->stock <= 0)
                                <span class="badge bg-danger">Habis</span>
                            @elseif($p->isLowStock())
                                <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle me-1"></i>Menipis</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('ai.forecasting', ['product_id' => $p->id]) }}" class="btn btn-outline-info" title="Lihat Perkiraan Kebutuhan Stok">
                                    <i class="bi bi-cpu"></i>
                                </a>
                                <a href="{{ route('products.edit', $p) }}" class="btn btn-outline-primary" title="Ubah Data">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus Produk">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-box-seam"></i></div>
                                <div class="fw-bold text-dark">Produk belum ditemukan</div>
                                <div class="small mb-3">Coba ubah kata kunci atau filter, atau tambahkan produk baru.</div>
                                <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

