@extends('layouts.app')

@section('title', 'Ubah Produk')
@section('page-title', 'Ubah Data Produk')

@section('content')
<div class="container-fluid p-0">
    <div class="mb-4">
        <a href="{{ route('products.index') }}" class="text-decoration-none text-muted mb-2 d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Produk
        </a>
        <h4 class="fw-bold mb-1">Ubah Produk: {{ $product->name }}</h4>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">Perbarui rincian informasi dan batas minimum stok.</p>
    </div>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card card-custom p-4">
                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Kode SKU / Barcode <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $product->code) }}" required>
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Satuan Unit <span class="text-danger">*</span></label>
                            <input type="text" name="unit" class="form-control" value="{{ old('unit', $product->unit) }}" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Harga Modal / Beli (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="cost_price" class="form-control" value="{{ old('cost_price', (int)$product->cost_price) }}" min="0" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Harga Jual Kasir (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="selling_price" class="form-control" value="{{ old('selling_price', (int)$product->selling_price) }}" min="0" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Stok Fisik Saat Ini</label>
                            <input type="text" class="form-control bg-light" value="{{ $product->stock }} {{ $product->unit }}" disabled>
                            <small class="text-muted">Untuk mengubah stok, gunakan fitur <a href="{{ route('inventory.index') }}">Penyesuaian Stok (Opname)</a> di modul Inventori agar tercatat di audit trail.</small>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Batas Minimum Peringatan (Min Stock) <span class="text-danger">*</span></label>
                            <input type="number" name="min_stock" class="form-control" value="{{ old('min_stock', $product->min_stock) }}" min="0" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi / Catatan Tambahan</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="col-12 mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary fw-bold px-4">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

