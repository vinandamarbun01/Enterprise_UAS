@extends('layouts.app')

@section('title', 'Kasir Penjualan POS')
@section('page-title', 'Point of Sale (POS Kasir)')

@push('styles')
<style>
    @media (min-width: 992px) {
        #posProductGrid {
            max-height: calc(100vh - 220px);
            overflow-y: auto;
        }
        #posCartCard {
            min-height: calc(100vh - 130px);
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <div class="row g-3">
        <!-- Left Column: Product Selection & Catalog -->
        <div class="col-12 col-lg-7 col-xl-8">
            <div class="card card-custom p-3 mb-3">
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="posSearchInput" class="form-control border-start-0" placeholder="Ketik nama produk atau scan barcode..." autofocus>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="d-flex gap-1 overflow-auto pb-1" style="white-space: nowrap;">
                            <button class="btn btn-sm btn-outline-primary active category-pill" data-cat-id="all">Semua Kategori</button>
                            @foreach($categories as $cat)
                                <button class="btn btn-sm btn-outline-secondary category-pill" data-cat-id="{{ $cat->id }}">{{ $cat->name }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="row g-2 g-sm-3" id="posProductGrid">
                @forelse($products as $prod)
                <div class="col-6 col-sm-4 col-md-3 col-xl-3 product-card-col" data-cat="{{ $prod->category_id }}" data-name="{{ strtolower($prod->name) }}" data-code="{{ strtolower($prod->code) }}">
                    <div class="card card-custom h-100 p-2 text-center product-card position-relative" style="cursor: pointer;" role="button" tabindex="0" onclick='addToCart({{ $prod->id }}, @json($prod->name), {{ $prod->selling_price }}, {{ $prod->stock }}, @json($prod->unit))' onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();this.click()}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.65rem;">{{ $prod->code }}</span>
                            <span class="badge {{ $prod->stock <= $prod->min_stock ? 'bg-warning text-dark' : 'bg-success' }}" style="font-size: 0.65rem;">
                                {{ $prod->stock }} {{ $prod->unit }}
                            </span>
                        </div>
                <div class="py-2">
                            <div class="fw-bold text-dark text-truncate small" title="{{ $prod->name }}">{{ $prod->name }}</div>
                            <div class="text-primary fw-bold mt-1" style="font-size: 0.9rem;">Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</div>
                        </div>
                        <button type="button" class="btn btn-sm btn-light border text-primary w-100 fw-semibold mt-auto" style="font-size: 0.78rem;">
                            <i class="bi bi-cart-plus me-1"></i> Tambah
                        </button>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Belum ada produk aktif dengan stok tersedia.
                </div>
                @endforelse
            </div>
        </div>

        <!-- Right Column: Cart & Payment Checkout -->
        <div class="col-12 col-lg-5 col-xl-4">
            <div class="card card-custom p-3 h-100 d-flex flex-column" id="posCartCard">
                <!-- Invoice & Customer Header -->
                <div class="border-bottom pb-2 mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">No. Invoice:</span>
                        <span class="fw-bold font-monospace text-primary" id="currentInvoiceNumber">{{ $suggestedInvoice }}</span>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold mb-1">Pelanggan:</label>
                        <select id="posCustomerId" class="form-select form-select-sm">
                            <option value="">Pelanggan Umum (Non-Member)</option>
                            @foreach($customers as $c)
                                @if($c->code !== 'CUST-001')
                                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone ?? '-' }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Cart Items List -->
                <div class="flex-grow-1 overflow-auto pe-1 my-2" id="cartContainer" style="max-height: 280px;">
                    <div id="cartEmptyState" class="text-center py-5 text-muted">
                        <i class="bi bi-cart-x fs-1 text-secondary opacity-50 d-block mb-2"></i>
                        Keranjang masih kosong.<br>Pilih produk di sebelah kiri untuk memulai transaksi.
                    </div>
                    <table class="table table-sm align-middle d-none" id="cartTable">
                        <tbody id="cartTableBody">
                            <!-- Injected by JavaScript -->
                        </tbody>
                    </table>
                </div>

                <!-- Totals & Payment Controls -->
                <div class="border-top pt-3 mt-auto">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Subtotal:</span>
                        <strong class="text-dark" id="txtSubtotal">Rp 0</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Diskon (Rp):</span>
                        <div style="width: 140px;">
                    <input type="number" id="inputDiscount" class="form-control form-control-sm text-end" min="0" max="1000000000000" step="1" value="0">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light border mb-3">
                        <strong class="fs-6 text-dark">TOTAL TAGIHAN:</strong>
                        <h4 class="fw-bold text-primary mb-0" id="txtTotal">Rp 0</h4>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1">Metode Pembayaran:</label>
                        <div class="row g-1">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="payment_method" id="payCash" value="cash" checked>
                                <label class="btn btn-sm btn-outline-secondary w-100" for="payCash"><i class="bi bi-cash me-1"></i>Tunai</label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="payment_method" id="payQris" value="qris">
                                <label class="btn btn-sm btn-outline-secondary w-100" for="payQris"><i class="bi bi-qr-code me-1"></i>QRIS</label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="payment_method" id="payTransfer" value="transfer">
                                <label class="btn btn-sm btn-outline-secondary w-100" for="payTransfer"><i class="bi bi-bank me-1"></i>Transfer</label>
                            </div>
                        </div>
                    </div>

                    <!-- Action Checkout Button -->
                    <button type="button" class="btn btn-success w-100 py-2 fw-bold fs-6 shadow-sm" id="btnOpenPaymentModal" disabled>
                        <i class="bi bi-cash-coin me-1"></i> Bayar Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pembayaran & Kembalian -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-cash-stack me-1"></i> Pembayaran Kasir</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <small class="text-muted fw-semibold text-uppercase">Total Yang Harus Dibayar</small>
                    <h2 class="fw-bold text-primary mb-0" id="modalPayTotalDisplay">Rp 0</h2>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Uang Pembayaran Diterima (Rp)</label>
                    <input type="number" id="modalPaidAmount" class="form-control form-control-lg text-center fw-bold fs-4" min="0" max="1000000000000" step="1" placeholder="0" autofocus>
                </div>

                <!-- Quick Money Suggestions -->
                <div class="d-flex flex-wrap gap-2 justify-content-center mb-3" id="quickMoneyButtons">
                    <!-- Injected dynamically -->
                </div>

                <div class="p-3 bg-light rounded-3 text-center border">
                    <small class="text-muted fw-semibold text-uppercase">Uang Kembalian</small>
                    <h3 class="fw-bold mb-0 text-success" id="modalChangeDisplay">Rp 0</h3>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success fw-bold px-4" id="btnSubmitCheckout">
                    <i class="bi bi-check-circle me-1"></i> Selesaikan Transaksi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Struk / Cetak Transaksi Berhasil -->
<div class="modal fade" id="receiptModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h6 class="modal-title fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Transaksi Berhasil!</h6>
            </div>
            <div class="modal-body p-0">
                <iframe id="receiptFrame" src="" style="width: 100%; height: 380px; border: none;"></iframe>
            </div>
            <div class="modal-footer d-flex justify-content-between py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise"></i> Transaksi Baru
                </button>
                <button type="button" class="btn btn-primary btn-sm" onclick="printReceiptFrame()">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Struk
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cart = [];

    function addToCart(id, name, price, stock, unit) {
        const existing = cart.find(item => item.id === id);
        if (existing) {
            if (existing.qty + 1 > stock) {
                alert(`Stok tidak mencukupi. Sisa stok barang ini hanya ${stock} ${unit}.`);
                return;
            }
            existing.qty += 1;
        } else {
            if (stock < 1) {
                alert('Stok barang ini telah habis.');
                return;
            }
            cart.push({ id, name, price, stock, unit, qty: 1 });
        }
        renderCart();
    }

    function updateQty(id, delta) {
        const item = cart.find(i => i.id === id);
        if (!item) return;

        const newQty = item.qty + delta;
        if (newQty <= 0) {
            cart = cart.filter(i => i.id !== id);
        } else if (newQty > item.stock) {
            alert(`Maksimal stok tercapai (${item.stock} ${item.unit}).`);
            return;
        } else {
            item.qty = newQty;
        }
        renderCart();
    }

    function removeFromCart(id) {
        cart = cart.filter(i => i.id !== id);
        renderCart();
    }

    function calculateTotals() {
        let subtotal = 0;
        cart.forEach(item => {
            subtotal += item.price * item.qty;
        });

        const discountInput = document.getElementById('inputDiscount');
        const discount = Math.min(subtotal, Math.max(0, parseFloat(discountInput.value) || 0));
        const total = Math.max(0, subtotal - discount);

        return { subtotal, discount, total };
    }

    function renderCart() {
        const cartContainer = document.getElementById('cartContainer');
        const emptyState = document.getElementById('cartEmptyState');
        const cartTable = document.getElementById('cartTable');
        const tbody = document.getElementById('cartTableBody');
        const btnCheckout = document.getElementById('btnOpenPaymentModal');

        if (cart.length === 0) {
            emptyState.classList.remove('d-none');
            cartTable.classList.add('d-none');
            btnCheckout.disabled = true;
        } else {
            emptyState.classList.add('d-none');
            cartTable.classList.remove('d-none');
            btnCheckout.disabled = false;
        }

        tbody.innerHTML = '';
        cart.forEach(item => {
            const lineTotal = item.price * item.qty;
            const tr = document.createElement('tr');
            const nameCell = document.createElement('td');
            const nameElement = document.createElement('div');
            nameElement.className = 'fw-semibold text-dark text-truncate';
            nameElement.style.maxWidth = '140px';
            nameElement.textContent = item.name;
            const priceElement = document.createElement('small');
            priceElement.className = 'text-muted';
            priceElement.textContent = 'Rp ' + item.price.toLocaleString('id-ID');
            nameCell.append(nameElement, priceElement);

            const quantityCell = document.createElement('td');
            quantityCell.style.width = '110px';
            const quantityGroup = document.createElement('div');
            quantityGroup.className = 'input-group input-group-sm';
            const decrease = document.createElement('button');
            decrease.className = 'btn btn-outline-secondary px-2';
            decrease.type = 'button';
            decrease.textContent = '−';
            decrease.setAttribute('aria-label', 'Kurangi ' + item.name);
            decrease.addEventListener('click', () => updateQty(item.id, -1));
            const quantity = document.createElement('input');
            quantity.className = 'form-control text-center p-0';
            quantity.value = item.qty;
            quantity.readOnly = true;
            const increase = document.createElement('button');
            increase.className = 'btn btn-outline-secondary px-2';
            increase.type = 'button';
            increase.textContent = '+';
            increase.setAttribute('aria-label', 'Tambah ' + item.name);
            increase.addEventListener('click', () => updateQty(item.id, 1));
            quantityGroup.append(decrease, quantity, increase);
            quantityCell.appendChild(quantityGroup);

            const totalCell = document.createElement('td');
            totalCell.className = 'text-end fw-bold';
            totalCell.textContent = 'Rp ' + lineTotal.toLocaleString('id-ID');
            const removeCell = document.createElement('td');
            removeCell.style.width = '30px';
            removeCell.className = 'text-end';
            const removeButton = document.createElement('button');
            removeButton.className = 'btn btn-sm text-danger p-0 border-0';
            removeButton.type = 'button';
            removeButton.setAttribute('aria-label', 'Hapus ' + item.name + ' dari keranjang');
            removeButton.innerHTML = '<i class="bi bi-trash" aria-hidden="true"></i>';
            removeButton.addEventListener('click', () => removeFromCart(item.id));
            removeCell.appendChild(removeButton);
            tr.append(nameCell, quantityCell, totalCell, removeCell);
            tbody.appendChild(tr);
        });

        const { subtotal, total } = calculateTotals();
        document.getElementById('txtSubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        document.getElementById('txtTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.getElementById('inputDiscount').addEventListener('input', renderCart);

    // Filter by search & category
    const posSearchInput = document.getElementById('posSearchInput');
    const categoryPills = document.querySelectorAll('.category-pill');

    function filterProducts() {
        const query = posSearchInput.value.toLowerCase().trim();
        const activePill = document.querySelector('.category-pill.active');
        const activeCat = activePill ? activePill.getAttribute('data-cat-id') : 'all';

        document.querySelectorAll('.product-card-col').forEach(col => {
            const name = col.getAttribute('data-name');
            const code = col.getAttribute('data-code');
            const cat = col.getAttribute('data-cat');

            const matchesQuery = !query || name.includes(query) || code.includes(query);
            const matchesCat = activeCat === 'all' || cat === activeCat;

            if (matchesQuery && matchesCat) {
                col.style.display = '';
            } else {
                col.style.display = 'none';
            }
        });
    }

    posSearchInput.addEventListener('input', filterProducts);

    categoryPills.forEach(pill => {
        pill.addEventListener('click', function () {
            categoryPills.forEach(p => p.classList.remove('active', 'btn-outline-primary'));
            categoryPills.forEach(p => p.classList.add('btn-outline-secondary'));
            this.classList.add('active', 'btn-outline-primary');
            this.classList.remove('btn-outline-secondary');
            filterProducts();
        });
    });

    // Payment Modal logic
    const paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
    const modalPaidAmount = document.getElementById('modalPaidAmount');
    const modalChangeDisplay = document.getElementById('modalChangeDisplay');

    document.getElementById('btnOpenPaymentModal').addEventListener('click', function () {
        const { total } = calculateTotals();

        document.getElementById('modalPayTotalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');

        // Populate quick money buttons
        const quickContainer = document.getElementById('quickMoneyButtons');
        quickContainer.innerHTML = '';

        const exactBtn = document.createElement('button');
        exactBtn.className = 'btn btn-sm btn-outline-primary';
        exactBtn.textContent = 'Uang Pas';
        exactBtn.onclick = () => setPaidAmount(total);
        quickContainer.appendChild(exactBtn);

        const standardAmounts = [20000, 50000, 100000, 200000, 500000];
        standardAmounts.forEach(amt => {
            if (amt >= total) {
                const btn = document.createElement('button');
                btn.className = 'btn btn-sm btn-outline-secondary';
                btn.textContent = 'Rp ' + amt.toLocaleString('id-ID');
                btn.onclick = () => setPaidAmount(amt);
                quickContainer.appendChild(btn);
            }
        });

        setPaidAmount(total);
        paymentModal.show();
    });

    function setPaidAmount(amt) {
        modalPaidAmount.value = amt;
        calculateChange();
    }

    function calculateChange() {
        const { total } = calculateTotals();
        const paid = parseFloat(modalPaidAmount.value) || 0;
        const change = paid - total;
        if (change >= 0) {
            modalChangeDisplay.textContent = 'Rp ' + change.toLocaleString('id-ID');
            modalChangeDisplay.className = 'fw-bold mb-0 text-success';
        } else {
            modalChangeDisplay.textContent = 'Kurang: Rp ' + Math.abs(change).toLocaleString('id-ID');
            modalChangeDisplay.className = 'fw-bold mb-0 text-danger';
        }
    }

    modalPaidAmount.addEventListener('input', calculateChange);

    // Submit Checkout POST
    document.getElementById('btnSubmitCheckout').addEventListener('click', function () {
        const { total } = calculateTotals();
        const paid = parseFloat(modalPaidAmount.value) || 0;

        if (paid < total) {
            alert('Jumlah uang pembayaran tidak mencukupi total tagihan.');
            return;
        }

        submitCheckoutRequest(paid, this);
    });

    function submitCheckoutRequest(paid, triggerBtn) {
        const { subtotal, discount, total } = calculateTotals();
        const invoiceNumber = document.getElementById('currentInvoiceNumber').textContent.trim();
        const customerId = document.getElementById('posCustomerId').value || null;
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;

        const itemsPayload = cart.map(i => ({
            product_id: i.id,
            quantity: i.qty
        }));

        const originalHtml = triggerBtn.innerHTML;
        triggerBtn.disabled = true;
        triggerBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';

        fetch("{{ route('pos.checkout') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                invoice_number: invoiceNumber,
                customer_id: customerId,
                items: itemsPayload,
                subtotal: subtotal,
                discount: discount,
                paid_amount: paid,
                payment_method: paymentMethod
            })
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat()[0] || 'Gagal memproses transaksi.');
            return data;
        })
        .then(data => {
            if (data.status === 'success') {
                paymentModal.hide();
                showReceiptModal(data.receipt_url);
            } else {
                alert('Error: ' + (data.message || 'Gagal memproses transaksi.'));
                triggerBtn.disabled = false;
                triggerBtn.innerHTML = originalHtml;
            }
        })
        .catch(err => {
            console.error(err);
            alert(err.message || 'Terjadi kesalahan jaringan.');
            triggerBtn.disabled = false;
            triggerBtn.innerHTML = originalHtml;
        });
    }

    function showReceiptModal(receiptUrl) {
        const frame = document.getElementById('receiptFrame');
        frame.src = receiptUrl;
        const receiptModal = new bootstrap.Modal(document.getElementById('receiptModal'));
        receiptModal.show();
    }

    function printReceiptFrame() {
        const frame = document.getElementById('receiptFrame');
        if (frame.contentWindow) {
            frame.contentWindow.print();
        }
    }
</script>
@endpush

