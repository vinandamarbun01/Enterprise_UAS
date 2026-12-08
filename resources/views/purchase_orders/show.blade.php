@extends('layouts.app')

@section('title', 'Detail Purchase Order')
@section('page-title', 'Dokumen Purchase Order')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <a href="{{ route('purchase-orders.index') }}" class="text-decoration-none text-muted mb-2 d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar PO
            </a>
            <h4 class="fw-bold mb-1">Purchase Order: {{ $purchaseOrder->po_number }}</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Dibuat oleh {{ $purchaseOrder->user->name ?? 'Admin' }} pada {{ $purchaseOrder->order_date->format('d F Y') }}.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary btn-custom" onclick="window.print()">
                <i class="bi bi-printer"></i> Cetak Dokumen PO
            </button>
            @if($purchaseOrder->status === 'pending')
                <form action="{{ route('purchase-orders.receive', $purchaseOrder) }}" method="POST" onsubmit="return confirm('Apakah seluruh barang pesanan ini sudah benar-benar tiba di gudang? Stok fisik akan otomatis bertambah.')">
                    @csrf
                    <button type="submit" class="btn btn-success btn-custom shadow-sm">
                        <i class="bi bi-box-seam-fill"></i> Terima Barang (Update Stok Otomatis)
                    </button>
                </form>
                <form action="{{ route('purchase-orders.cancel', $purchaseOrder) }}" method="POST" onsubmit="return confirm('Batalkan purchase order ini?')">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-custom">
                        <i class="bi bi-x-circle"></i> Batalkan PO
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Document Details -->
        <div class="col-12 col-lg-8">
            <div class="card card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                    <div>
                        <h5 class="fw-bold text-primary mb-1">SMARTSTOCK UMKM</h5>
                        <p class="text-muted small mb-0">Divisi Pengadaan & Logistik Gudang</p>
                    </div>
                    <div class="text-end">
                        <span class="badge {{ $purchaseOrder->status === 'received' ? 'bg-success' : ($purchaseOrder->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }} fs-6 px-3 py-2">
                            Status: {{ strtoupper($purchaseOrder->status) }}
                        </span>
                        @if($purchaseOrder->received_date)
                            <small class="d-block text-success mt-1 fw-semibold">Diterima: {{ $purchaseOrder->received_date->format('d/m/Y') }}</small>
                        @endif
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode & Nama Produk</th>
                                <th class="text-center">Kuantitas</th>
                                <th class="text-end">Harga Satuan (Rp)</th>
                                <th class="text-end">Subtotal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchaseOrder->items as $idx => $item)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-bold">{{ $item->product->name ?? 'Produk Dihapus' }}</div>
                                    <small class="text-muted">{{ $item->product->code ?? '-' }} &bull; {{ $item->product->unit ?? 'pcs' }}</small>
                                </td>
                                <td class="text-center fw-bold">{{ $item->quantity }} {{ $item->product->unit ?? '' }}</td>
                                <td class="text-end">Rp {{ number_format($item->unit_cost, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="4" class="text-end fw-bold">TOTAL BIAYA PENGADAAN</td>
                                <td class="text-end fw-bold fs-6 text-primary">Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($purchaseOrder->notes)
                <div class="mt-4 p-3 bg-light rounded-3">
                    <strong class="d-block small text-muted mb-1">Catatan Tambahan:</strong>
                    <div class="text-dark">{{ $purchaseOrder->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        <!-- Supplier & Delivery Meta -->
        <div class="col-12 col-lg-4">
            <div class="card card-custom p-4 mb-3">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Tujuan Pemasok (Supplier)</h6>
                <div class="mb-2">
                    <div class="text-muted small">Perusahaan / Toko:</div>
                    <div class="fw-bold fs-6">{{ $purchaseOrder->supplier->name ?? '-' }}</div>
                </div>
                <div class="mb-2">
                    <div class="text-muted small">Kontak PIC:</div>
                    <div class="fw-semibold">{{ $purchaseOrder->supplier->contact_person ?? '-' }}</div>
                </div>
                <div class="mb-2">
                    <div class="text-muted small">Nomor Telepon:</div>
                    <div class="text-dark">{{ $purchaseOrder->supplier->phone ?? '-' }}</div>
                </div>
                @if($purchaseOrder->supplier->email)
                <div class="mb-2">
                    <div class="text-muted small">Email:</div>
                    <div>{{ $purchaseOrder->supplier->email }}</div>
                </div>
                @endif
                <div>
                    <div class="text-muted small">Alamat:</div>
                    <div class="text-dark small">{{ $purchaseOrder->supplier->address ?? '-' }}</div>
                </div>
            </div>

            @if($purchaseOrder->status === 'received')
            <div class="card card-custom p-3 bg-success bg-opacity-10 border-success border-opacity-25 text-success">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                    <div>
                        <strong class="d-block">Barang Telah Masuk Gudang</strong>
                        <small>Kuantitas inventori telah ditambahkan dan tercatat pada buku besar mutasi stok.</small>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

