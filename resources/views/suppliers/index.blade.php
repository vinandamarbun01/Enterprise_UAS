@extends('layouts.app')

@section('title', 'Pemasok (Suppliers)')
@section('page-title', 'Master Data Pemasok')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Daftar Pemasok (Suppliers)</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola data kontak distributor dan mitra penyedia pasokan barang.</p>
        </div>
        <button class="btn btn-primary btn-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
            <i class="bi bi-plus-lg"></i> Tambah Pemasok
        </button>
    </div>

    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('suppliers.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama pemasok, kontak person, atau telepon..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search"></i> Cari</button>
            </div>
        </form>
    </div>

    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Pemasok</th>
                        <th>Kontak Person</th>
                        <th>Telepon & Email</th>
                        <th>Alamat</th>
                        <th class="text-center">Riwayat PO</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $sup)
                    <tr>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $sup->code }}</span></td>
                        <td class="fw-bold text-dark">{{ $sup->name }}</td>
                        <td>{{ $sup->contact_person ?? '-' }}</td>
                        <td>
                            <div><i class="bi bi-telephone text-muted me-1"></i>{{ $sup->phone }}</div>
                            @if($sup->email)
                                <small class="text-muted"><i class="bi bi-envelope text-muted me-1"></i>{{ $sup->email }}</small>
                            @endif
                        </td>
                        <td class="text-muted" style="max-width: 220px;">{{ $sup->address ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-info bg-opacity-10 text-info">{{ $sup->purchase_orders_count }} Transaksi</span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $sup->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('suppliers.destroy', $sup) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pemasok ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $sup->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('suppliers.update', $sup) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Ubah Pemasok</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-2">
                                            <div class="col-12 col-md-6 mb-2">
                                                <label class="form-label fw-semibold">Kode Pemasok</label>
                                                <input type="text" name="code" class="form-control" value="{{ $sup->code }}" required>
                                            </div>
                                            <div class="col-12 col-md-6 mb-2">
                                                <label class="form-label fw-semibold">Nama Kontak Person</label>
                                                <input type="text" name="contact_person" class="form-control" value="{{ $sup->contact_person }}">
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label class="form-label fw-semibold">Nama Perusahaan / Toko</label>
                                                <input type="text" name="name" class="form-control" value="{{ $sup->name }}" required>
                                            </div>
                                            <div class="col-12 col-md-6 mb-2">
                                                <label class="form-label fw-semibold">Nomor Telepon / WA</label>
                                                <input type="text" name="phone" class="form-control" value="{{ $sup->phone }}" required>
                                            </div>
                                            <div class="col-12 col-md-6 mb-2">
                                                <label class="form-label fw-semibold">Email</label>
                                                <input type="email" name="email" class="form-control" value="{{ $sup->email }}">
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label class="form-label fw-semibold">Alamat Gudang / Kantor</label>
                                                <textarea name="address" class="form-control" rows="2">{{ $sup->address }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary fw-bold">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="7">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-truck"></i></div>
                            <div class="fw-bold text-dark">Pemasok belum ditemukan</div>
                            <div class="small mb-3">Coba ubah pencarian atau tambahkan pemasok baru.</div>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierModal"><i class="bi bi-plus-lg me-1"></i>Tambah Pemasok</button>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suppliers->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $suppliers->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addSupplierModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Pemasok Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-12 col-md-6 mb-2">
                            <label class="form-label fw-semibold">Kode Pemasok</label>
                            <input type="text" name="code" class="form-control" value="{{ $suggestedCode }}" required>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label class="form-label fw-semibold">Kontak Person</label>
                            <input type="text" name="contact_person" class="form-control" placeholder="Nama PIC">
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label fw-semibold">Nama Perusahaan / Supplier</label>
                            <input type="text" name="name" class="form-control" placeholder="PT / CV / Toko Agen" required>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label class="form-label fw-semibold">No. Telepon / WA</label>
                            <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <label class="form-label fw-semibold">Email (Opsional)</label>
                            <input type="email" name="email" class="form-control" placeholder="sales@perusahaan.com">
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label fw-semibold">Alamat Kantor / Gudang</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Alamat lengkap..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Tambah Pemasok</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

