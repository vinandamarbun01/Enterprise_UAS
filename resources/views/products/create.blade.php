@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Baru')

@section('content')
<div class="container-fluid p-0">
    <div class="mb-4">
        <a href="{{ route('products.index') }}" class="text-decoration-none text-muted mb-2 d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Produk
        </a>
        <h4 class="fw-bold mb-1">Tambah Produk Baru</h4>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">Daftarkan item barang dagangan baru ke dalam sistem enterprise.</p>
    </div>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card card-custom p-4">
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Kode SKU / Barcode <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $suggestedCode) }}" required>
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Minyak Goreng Bimoli 2L" value="{{ old('name') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Satuan Unit <span class="text-danger">*</span></label>
                            <input type="text" name="unit" class="form-control" placeholder="Pcs, Box, Kg, Botol..." value="{{ old('unit', 'Pcs') }}" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Harga Modal / Beli (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="cost_price" class="form-control" placeholder="0" value="{{ old('cost_price', 0) }}" min="0" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Harga Jual Kasir (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="selling_price" class="form-control" placeholder="0" value="{{ old('selling_price', 0) }}" min="0" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Stok Awal Fisik <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control" placeholder="0" value="{{ old('stock', 0) }}" min="0" required>
                            <small class="text-muted">Akan otomatis tercatat di mutasi riwayat stok awal.</small>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Batas Minimum Peringatan (Min Stock) <span class="text-danger">*</span></label>
                            <input type="number" name="min_stock" class="form-control" placeholder="5" value="{{ old('min_stock', 5) }}" min="0" required>
                            <small class="text-muted">Sistem akan memberi alert ketika stok &le; angka ini.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi / Catatan Tambahan</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Keterangan opsional produk...">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-12 mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary fw-bold px-4">
                                <i class="bi bi-save me-1"></i> Simpan Produk
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card card-custom p-4 bg-light border-0">
                <h6 class="fw-bold text-primary mb-2"><i class="bi bi-info-circle me-1"></i> Tips Pengelolaan Produk</h6>
                <p class="text-muted small mb-3">
                    Pastikan SKU / Barcode unik untuk mempermudah pencarian pada modul kasir POS.
                </p>
                <h6 class="fw-bold text-dark mb-1 small">Batas Stok Minimum:</h6>
                <p class="text-muted small mb-0">
                    Batas stok minimum mengaktifkan pemberitahuan pada dashboard dan membantu menentukan rekomendasi pembelian.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

