@extends('layouts.app')

@section('title', 'Pelanggan')
@section('page-title', 'Master Data Pelanggan')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Daftar Pelanggan</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola data pelanggan toko, warung mitra, dan langganan grosir/ritel.</p>
        </div>
        <button class="btn btn-primary btn-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
            <i class="bi bi-plus-lg"></i> Tambah Pelanggan
        </button>
    </div>

    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('customers.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama pelanggan, nomor telepon, atau kode..." value="{{ request('search') }}">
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
                        <th>Nama Pelanggan</th>
                        <th>Telepon & WA</th>
                        <th>Alamat</th>
                        <th class="text-center">Total Transaksi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $cust)
                    <tr>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $cust->code }}</span></td>
                        <td class="fw-bold text-dark">{{ $cust->name }}</td>
                        <td>{{ $cust->phone ?? '-' }}</td>
                        <td class="text-muted">{{ $cust->address ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-success bg-opacity-10 text-success">{{ $cust->sales_count }} Belanja</span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $cust->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            @if($cust->code !== 'CUST-001')
                            <form action="{{ route('customers.destroy', $cust) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $cust->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('customers.update', $cust) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Ubah Pelanggan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Kode Pelanggan</label>
                                            <input type="text" name="code" class="form-control" value="{{ $cust->code }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Nama Pelanggan</label>
                                            <input type="text" name="name" class="form-control" value="{{ $cust->name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">No. Telepon</label>
                                            <input type="text" name="phone" class="form-control" value="{{ $cust->phone }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Alamat</label>
                                            <textarea name="address" class="form-control" rows="2">{{ $cust->address }}</textarea>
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
                    <tr><td colspan="6">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                            <div class="fw-bold text-dark">Pelanggan belum ditemukan</div>
                            <div class="small mb-3">Coba ubah pencarian atau tambahkan pelanggan baru.</div>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal"><i class="bi bi-plus-lg me-1"></i>Tambah Pelanggan</button>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $customers->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Pelanggan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Pelanggan</label>
                        <input type="text" name="code" class="form-control" value="{{ $suggestedCode }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Pelanggan</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Toko Maju Jaya" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Alamat pengiriman / domisili..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Tambah Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

