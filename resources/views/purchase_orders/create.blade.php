@extends('layouts.app')

@section('title', 'Buat Purchase Order')
@section('page-title', 'Form Pengadaan Barang (PO)')

@section('content')
<div class="container-fluid p-0">
    <div class="mb-4">
        <a href="{{ route('purchase-orders.index') }}" class="text-decoration-none text-muted mb-2 d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar PO
        </a>
        <h4 class="fw-bold mb-1">Buat Purchase Order Baru</h4>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">Susun pesanan pengadaan barang ke supplier.</p>
    </div>

    <form action="{{ route('purchase-orders.store') }}" method="POST" id="poForm">
        @csrf
        <div class="row g-4">
            <div class="col-12 col-lg-4">
                <div class="card card-custom p-4 mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Informasi Purchase Order</h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor PO <span class="text-danger">*</span></label>
                        <input type="text" name="po_number" class="form-control font-monospace" value="{{ old('po_number', $suggestedPoNumber) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pemasok (Supplier) <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Pilih Pemasok --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->name }} ({{ $sup->phone }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Order <span class="text-danger">*</span></label>
                        <input type="date" name="order_date" class="form-control" value="{{ old('order_date', date('Y-m-d')) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Pengadaan</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Instruksi pengiriman atau termin pembayaran...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="card card-custom p-4 bg-primary bg-opacity-10 border-primary border-opacity-25">
                    <div class="text-muted small fw-semibold">ESTIMASI TOTAL BIAYA PO</div>
                    <h3 class="fw-bold text-primary mt-1 mb-0" id="grandTotalDisplay">Rp 0</h3>
                </div>
            </div>

            <div class="col-12 col-lg-8">
                <div class="card card-custom p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Rincian Item Barang yang Dipesan</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddItem">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Baris Item
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="itemsTable">
                            <thead class="bg-light">
                                <tr>
                                    <th style="min-width: 250px;">Produk</th>
                                    <th style="width: 120px;">Kuantitas</th>
                                    <th style="width: 160px;">Harga Beli (Rp)</th>
                                    <th style="width: 170px;">Subtotal (Rp)</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                <!-- Dynamic item row -->
                                <tr class="item-row" data-index="0">
                                    <td>
                                        <select name="items[0][product_id]" class="form-select product-select" required>
                                            <option value="">-- Pilih Produk --</option>
                                            @foreach($products as $prod)
                                                <option value="{{ $prod->id }}" data-cost="{{ (int)$prod->cost_price }}" data-unit="{{ $prod->unit }}">
                                                    {{ $prod->name }} ({{ $prod->unit }}) - Sisa Stok: {{ $prod->stock }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][quantity]" class="form-control qty-input" min="1" value="10" required>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][unit_cost]" class="form-control cost-input" min="0" value="0" required>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control bg-light line-total" value="0" readonly>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Hapus Baris">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4">
                            <i class="bi bi-send-check me-1"></i> Simpan & Terbitkan PO
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let rowIndex = 1;
        const itemsBody = document.getElementById('itemsBody');
        const btnAddItem = document.getElementById('btnAddItem');
        const grandTotalDisplay = document.getElementById('grandTotalDisplay');

        // Products json template
        const productsOptions = `
            <option value="">-- Pilih Produk --</option>
            @foreach($products as $prod)
                <option value="{{ $prod->id }}" data-cost="{{ (int)$prod->cost_price }}" data-unit="{{ $prod->unit }}">
                    {{ $prod->name }} ({{ $prod->unit }}) - Sisa Stok: {{ $prod->stock }}
                </option>
            @endforeach
        `;

        function recalculate() {
            let grand = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                const cost = parseFloat(row.querySelector('.cost-input').value) || 0;
                const lineTotal = qty * cost;
                row.querySelector('.line-total').value = 'Rp ' + lineTotal.toLocaleString('id-ID');
                grand += lineTotal;
            });
            grandTotalDisplay.textContent = 'Rp ' + grand.toLocaleString('id-ID');
        }

        // Attach change listeners to select
        function attachRowEvents(row) {
            const select = row.querySelector('.product-select');
            const costInput = row.querySelector('.cost-input');
            const qtyInput = row.querySelector('.qty-input');
            const btnRemove = row.querySelector('.btn-remove-row');

            select.addEventListener('change', function () {
                const selectedOpt = this.options[this.selectedIndex];
                const defaultCost = selectedOpt.getAttribute('data-cost');
                if (defaultCost) {
                    costInput.value = defaultCost;
                }
                recalculate();
            });

            costInput.addEventListener('input', recalculate);
            qtyInput.addEventListener('input', recalculate);

            btnRemove.addEventListener('click', function () {
                if (document.querySelectorAll('.item-row').length > 1) {
                    row.remove();
                    recalculate();
                } else {
                    alert('Minimal satu produk harus diikutsertakan dalam purchase order.');
                }
            });
        }

        // Init first row
        attachRowEvents(document.querySelector('.item-row'));
        recalculate();

        // Add item row
        btnAddItem.addEventListener('click', function () {
            const newRow = document.createElement('tr');
            newRow.classList.add('item-row');
            newRow.setAttribute('data-index', rowIndex);
            newRow.innerHTML = `
                <td>
                    <select name="items[${rowIndex}][product_id]" class="form-select product-select" required>
                        ${productsOptions}
                    </select>
                </td>
                <td>
                    <input type="number" name="items[${rowIndex}][quantity]" class="form-control qty-input" min="1" value="10" required>
                </td>
                <td>
                    <input type="number" name="items[${rowIndex}][unit_cost]" class="form-control cost-input" min="0" value="0" required>
                </td>
                <td>
                    <input type="text" class="form-control bg-light line-total" value="0" readonly>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Hapus Baris">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </td>
            `;
            itemsBody.appendChild(newRow);
            attachRowEvents(newRow);
            rowIndex++;
        });
    });
</script>
@endpush

