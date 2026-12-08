@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('page-title', 'Manajemen Pengguna (RBAC)')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Pengguna Sistem</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola akun pengguna dan atur hak akses (Role-Based Access Control) untuk Admin, Staf Gudang, dan Kasir.</p>
        </div>
        <button class="btn btn-primary btn-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-person-plus-fill"></i> Tambah Pengguna Baru
        </button>
    </div>

    <!-- Role Info Card -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card card-custom p-3 border-danger border-opacity-25 h-100">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; font-size: 1.1rem;">
                        <i class="bi bi-shield-fill-check"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-danger">Admin / Pemilik Toko</div>
                        <small class="text-muted">Akses penuh ke seluruh sistem</small>
                    </div>
                </div>
                <ul class="list-unstyled small text-muted mb-0 ps-2">
                    <li><i class="bi bi-check2 text-success me-1"></i>Dashboard, Laporan & Ekspor</li>
                    <li><i class="bi bi-check2 text-success me-1"></i>Analisis stok, transaksi & pencarian data</li>
                    <li><i class="bi bi-check2 text-success me-1"></i>Master Data, Inventori & POS</li>
                    <li><i class="bi bi-check2 text-success me-1"></i>Kelola Pengguna (User Management)</li>
                </ul>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card card-custom p-3 border-warning border-opacity-25 h-100">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; font-size: 1.1rem;">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold" style="color: #d97706;">Staf Gudang</div>
                        <small class="text-muted">Akses manajemen inventori</small>
                    </div>
                </div>
                <ul class="list-unstyled small text-muted mb-0 ps-2">
                    <li><i class="bi bi-check2 text-success me-1"></i>Stok Masuk, Keluar & Stok Opname</li>
                    <li><i class="bi bi-check2 text-success me-1"></i>Riwayat Mutasi Stok (Audit Trail)</li>
                    <li><i class="bi bi-check2 text-success me-1"></i>Kelola Purchase Order (PO)</li>
                    <li><i class="bi bi-check2 text-success me-1"></i>Master Data Produk & Pemasok</li>
                </ul>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card card-custom p-3 border-success border-opacity-25 h-100">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; font-size: 1.1rem;">
                        <i class="bi bi-cash-register"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-success">Kasir Penjualan</div>
                        <small class="text-muted">Akses modul penjualan POS</small>
                    </div>
                </div>
                <ul class="list-unstyled small text-muted mb-0 ps-2">
                    <li><i class="bi bi-check2 text-success me-1"></i>Kasir POS & Proses Transaksi</li>
                    <li><i class="bi bi-check2 text-success me-1"></i>Cetak Struk Termal</li>
                    <li><i class="bi bi-check2 text-success me-1"></i>Lihat Riwayat Transaksi Kasir</li>
                    <li><i class="bi bi-x text-danger me-1"></i>Tidak dapat mengakses analisis & laporan</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th class="text-center">Role / Peran</th>
                        <th>Bergabung Sejak</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 38px; height: 38px;">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div class="fw-bold text-dark">{{ $u->name }}</div>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $u->username }}</span></td>
                        <td class="text-muted">{{ $u->email }}</td>
                        <td>{{ $u->phone ?? '-' }}</td>
                        <td class="text-center">
                            @if($u->role === 'admin')
                                <span class="badge bg-danger px-2 py-1">Admin</span>
                            @elseif($u->role === 'gudang')
                                <span class="badge bg-warning text-dark px-2 py-1">Gudang</span>
                            @else
                                <span class="badge bg-success px-2 py-1">Kasir</span>
                            @endif
                        </td>
                        <td class="text-muted" style="font-size: 0.85rem;">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="text-end">
                            @if($u->id !== Auth::id())
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $u->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun pengguna {{ $u->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @else
                            <span class="badge bg-info bg-opacity-10 text-info border"><i class="bi bi-person-check me-1"></i>Akun Aktif Anda</span>
                            @endif
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $u->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('users.update', $u) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Ubah Data Pengguna</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                                <input type="text" name="name" class="form-control" value="{{ $u->name }}" required>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label fw-semibold">Username</label>
                                                <input type="text" name="username" class="form-control" value="{{ $u->username }}" required>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label fw-semibold">Email</label>
                                                <input type="email" name="email" class="form-control" value="{{ $u->email }}" required>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label fw-semibold">Role / Peran</label>
                                                <select name="role" class="form-select" required>
                                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin / Pemilik Toko</option>
                                                    <option value="gudang" {{ $u->role === 'gudang' ? 'selected' : '' }}>Staf Gudang</option>
                                                    <option value="kasir" {{ $u->role === 'kasir' ? 'selected' : '' }}>Kasir Penjualan</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label fw-semibold">No. Telepon</label>
                                                <input type="text" name="phone" class="form-control" value="{{ $u->phone }}">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak diubah)</span></label>
                                                <input type="password" name="password" class="form-control" placeholder="••••••••  (min. 6 karakter)">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary fw-bold">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada pengguna terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Nama lengkap pengguna" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" placeholder="Username login" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="email@domain.com" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Role / Peran <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                <option value="">-- Pilih Peran --</option>
                                <option value="admin">Admin / Pemilik Toko</option>
                                <option value="gudang">Staf Gudang</option>
                                <option value="kasir">Kasir Penjualan</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Tambah Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

