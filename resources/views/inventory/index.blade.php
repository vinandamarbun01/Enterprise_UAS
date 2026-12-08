@extends('layouts.app')

@section('title', 'Manajemen Stok')
@section('page-title', 'Inventori & Kontrol Stok')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Inventori & Stok</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Pantau stok fisik gudang, catat mutasi masuk/keluar, dan lakukan stok opname berkala.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-success btn-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#stockInModal">
                <i class="bi bi-box-arrow-in-down"></i> Stok Masuk
            </button>
            <button class="btn btn-warning btn-custom shadow-sm text-dark" data-bs-toggle="modal" data-bs-target="#stockOutModal">
                <i class="bi bi-box-arrow-up"></i> Stok Keluar
            </button>
            <button class="btn btn-primary btn-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#stockOpnameModal">
                <i class="bi bi-check2-all"></i> Stok Opname
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-4">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">TOTAL UNIT TERSEDIA</div>
                    <h4 class="fw-bold mb-0 text-primary">{{ number_format($totalUnits, 0, ',', '.') }} Unit</h4>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">PRODUK MENIPIS (KRITIS)</div>
                    <h4 class="fw-bold mb-0 text-warning">{{ $lowStockCount }} Item</h4>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">STOK KOSONG / HABIS</div>
                    <h4 class="fw-bold mb-0 text-danger">{{ $outOfStockCount }} Item</h4>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-x-octagon-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('inventory.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama produk atau SKU..." value="{{ request('search') }}">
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
                    <option value="">Semua Status</option>
                    <option value="low_stock" {{ request('filter') == 'low_stock' ? 'selected' : '' }}>Menipis (&le; Min)</option>
                    <option value="out_of_stock" {{ request('filter') == 'out_of_stock' ? 'selected' : '' }}>Stok Habis (0)</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel"></i> Filter</button>
                @if(request()->hasAny(['search', 'category_id', 'filter']))
                    <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Inventory Table -->
    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th class="text-center">Stok Sistem</th>
                        <th class="text-center">Batas Min</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $p->code }}</span></td>
                        <td>
                            <div class="fw-bold text-dark">{{ $p->name }}</div>
                            <small class="text-muted">Harga: Rp {{ number_format($p->selling_price, 0, ',', '.') }}</small>
                        </td>
                        <td><span class="badge bg-light text-primary border">{{ $p->category->name ?? '-' }}</span></td>
                        <td>{{ $p->unit }}</td>
                        <td class="text-center">
                            <span class="fw-bold fs-6 {{ $p->stock <= $p->min_stock ? 'text-danger' : 'text-dark' }}">{{ $p->stock }}</span>
                        </td>
                        <td class="text-center text-muted">{{ $p->min_stock }}</td>
                        <td class="text-center">
                            @if($p->stock <= 0)
                                <span class="badge bg-danger">Habis</span>
                            @elseif($p->stock <= $p->min_stock)
                                <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle me-1"></i>Kritis</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-success" onclick="openStockInModal({{ $p->id }}, '{{ addslashes($p->name) }}', '{{ $p->unit }}')" title="Tambah Stok">
                                    <i class="bi bi-plus"></i> Masuk
                                </button>
                                <button type="button" class="btn btn-outline-primary" onclick="openOpnameModal({{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->stock }}, '{{ $p->unit }}')" title="Stok Opname">
                                    <i class="bi bi-check2"></i> Opname
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-boxes"></i></div>
                            <div class="fw-bold text-dark">Produk tidak ditemukan</div>
                            <div class="small">Coba ubah kata kunci atau filter stok/kategori.</div>
                        </div>
                    </td></tr>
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

<!-- Modal 1: Stock In (Stok Masuk) -->
<div class="modal fade" id="stockInModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('inventory.stock-in') }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-box-arrow-in-down me-1"></i> Catat Stok Masuk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Produk</label>
                        <select name="product_id" id="modalStockInProductId" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->code }} - {{ $prod->name }} (Stok: {{ $prod->stock }} {{ $prod->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Kuantitas Masuk</label>
                        <input type="number" name="quantity" class="form-control" min="1" placeholder="10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan / Keterangan</label>
                        <input type="text" name="notes" class="form-control" placeholder="Contoh: Penerimaan restock darurat dari toko sebelah">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold">Simpan Stok Masuk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Stock Out (Stok Keluar) -->
<div class="modal fade" id="stockOutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('inventory.stock-out') }}" method="POST">
                @csrf
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold"><i class="bi bi-box-arrow-up me-1"></i> Catat Stok Keluar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Produk</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->code }} - {{ $prod->name }} (Tersedia: {{ $prod->stock }} {{ $prod->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Kuantitas Dikeluarkan</label>
                        <input type="number" name="quantity" class="form-control" min="1" placeholder="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alasan / Catatan Keluar <span class="text-danger">*</span></label>
                        <input type="text" name="notes" class="form-control" placeholder="Contoh: Rusak kemasan bocor / expired" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold">Simpan Stok Keluar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 3: Stock Opname (Penyesuaian Fisik) -->
<div class="modal fade" id="stockOpnameModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('inventory.adjustment') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-check2-all me-1"></i> Penyesuaian Stok (Stok Opname)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Produk</label>
                        <select name="product_id" id="modalOpnameProductId" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->code }} - {{ $prod->name }} (Sistem: {{ $prod->stock }} {{ $prod->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Stok Fisik Sebenarnya di Gudang</label>
                        <input type="number" name="physical_stock" id="modalOpnamePhysicalStock" class="form-control" min="0" placeholder="0" required>
                        <small class="text-muted">Masukkan jumlah fisik hasil hitung nyata di rak/gudang.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan / Berita Acara <span class="text-danger">*</span></label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Alasan penyesuaian (misal: Hasil opname mingguan...)" required></textarea>
                    </div>
                    <div class="alert alert-info py-2 small mb-0">
                        <i class="bi bi-info-circle me-1"></i> Sistem AI Anomaly Detection akan otomatis menganalisis jika terdapat selisih mencurigakan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Simpan Hasil Opname</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openStockInModal(id, name, unit) {
        const select = document.getElementById('modalStockInProductId');
        if (select) {
            select.value = id;
        }
        const modal = new bootstrap.Modal(document.getElementById('stockInModal'));
        modal.show();
    }

    function openOpnameModal(id, name, currentStock, unit) {
        const select = document.getElementById('modalOpnameProductId');
        const input = document.getElementById('modalOpnamePhysicalStock');
        if (select) select.value = id;
        if (input) input.value = currentStock;
        const modal = new bootstrap.Modal(document.getElementById('stockOpnameModal'));
        modal.show();
    }
</script>
@endpush

