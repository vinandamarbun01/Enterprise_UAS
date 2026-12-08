@extends('layouts.app')

@section('title', 'Asisten Bisnis')
@section('page-title', 'Asisten Bisnis')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1">Tanya Data Usaha</span>
            </div>
            <h4 class="fw-bold mb-1 mt-1">Asisten Bisnis SmartStock</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                Tanyakan informasi stok, penjualan, dan laporan toko dengan bahasa sehari-hari. Jawaban disusun dari data usaha secara aman.
            </p>
        </div>
    </div>

    <!-- Quick Question Suggestions -->
    <div class="card card-custom p-3 mb-4 bg-light border-0">
        <div class="small fw-bold text-secondary mb-2"><i class="bi bi-lightbulb-fill text-warning me-1"></i> Contoh Pertanyaan Populer:</div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-sm btn-white border shadow-sm rounded-pill btn-suggestion" onclick="askPreset('Produk apa yang paling laku?')">
                🔥 Produk paling laku?
            </button>
            <button class="btn btn-sm btn-white border shadow-sm rounded-pill btn-suggestion" onclick="askPreset('Barang apa yang stoknya hampir habis?')">
                ⚠️ Barang stok hampir habis?
            </button>
            <button class="btn btn-sm btn-white border shadow-sm rounded-pill btn-suggestion" onclick="askPreset('Berapa total omset penjualan toko?')">
                💰 Total omset penjualan?
            </button>
            <button class="btn btn-sm btn-white border shadow-sm rounded-pill btn-suggestion" onclick="askPreset('Berapa estimasi keuntungan laba kotor bisnis?')">
                📈 Berapa laba kotor bisnis?
            </button>
            <button class="btn btn-sm btn-white border shadow-sm rounded-pill btn-suggestion" onclick="askPreset('Siapa pelanggan yang paling sering belanja?')">
                👑 Pelanggan paling setia?
            </button>
            <button class="btn btn-sm btn-white border shadow-sm rounded-pill btn-suggestion" onclick="askPreset('Berapa nilai total aset inventori kita sekarang?')">
                📦 Berapa nilai aset barang?
            </button>
        </div>
    </div>

    <!-- Chat Conversation Box -->
    <div class="card card-custom d-flex flex-column" style="height: clamp(380px, 65vh, 620px);">
        <!-- Chat History -->
        <div class="flex-grow-1 p-4 overflow-auto" id="chatMessageArea" style="background: #fafafa;">
            <!-- Welcome Assistant Message -->
            <div class="d-flex gap-3 mb-4">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 42px; height: 42px;">
                    <i class="bi bi-robot fs-5"></i>
                </div>
                <div class="card card-custom p-3 bg-white shadow-sm border-0" style="max-width: 85%;">
                    <div class="fw-bold text-primary mb-1">Asisten SmartStock</div>
                    <p class="mb-2" style="font-size: 0.92rem;">
                        Halo! Tanyakan informasi stok barang, riwayat penjualan, produk terlaris, atau rekomendasi pembelian.
                    </p>
                    <small class="text-muted"><i class="bi bi-shield-check text-success me-1"></i> Informasi ditampilkan dari data usaha tanpa mengubah catatan.</small>
                </div>
            </div>
        </div>

        <!-- Chat Input Form -->
        <div class="p-3 bg-white border-top">
            <form id="chatForm" onsubmit="handleChatSubmit(event)" class="d-flex gap-2">
                <input type="text" id="chatInput" class="form-control form-control-lg fs-6" placeholder="Ketik pertanyaan bisnis Anda di sini... (misal: 'Produk apa yang stoknya sedikit?')" autocomplete="off" required>
                <button type="submit" class="btn btn-primary px-4 fw-bold d-flex align-items-center gap-2" id="btnSend">
                    <span>Kirim</span>
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const chatArea = document.getElementById('chatMessageArea');
    const chatInput = document.getElementById('chatInput');
    const btnSend = document.getElementById('btnSend');

    function askPreset(question) {
        chatInput.value = question;
        chatInput.focus();
        handleChatSubmit(new Event('submit'));
    }

    function appendUserMessage(text) {
        const msgDiv = document.createElement('div');
        msgDiv.className = 'd-flex justify-content-end gap-3 mb-4';
        msgDiv.innerHTML = `
            <div class="card card-custom p-3 bg-primary text-white shadow-sm border-0" style="max-width: 80%;">
                <div class="fw-semibold" style="font-size: 0.92rem;">${escapeHtml(text)}</div>
                <small class="text-white-50 text-end mt-1" style="font-size: 0.7rem;">Anda</small>
            </div>
            <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 42px; height: 42px;">
                <i class="bi bi-person-fill fs-5"></i>
            </div>
        `;
        chatArea.appendChild(msgDiv);
        chatArea.scrollTop = chatArea.scrollHeight;
    }

    function appendLoadingMessage() {
        const loadingId = 'loading-' + Date.now();
        const msgDiv = document.createElement('div');
        msgDiv.id = loadingId;
        msgDiv.className = 'd-flex gap-3 mb-4';
        msgDiv.innerHTML = `
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 42px; height: 42px;">
                <i class="bi bi-robot fs-5"></i>
            </div>
            <div class="card card-custom p-3 bg-white shadow-sm border-0" style="max-width: 80%;">
                <div class="d-flex align-items-center gap-2 text-muted">
                    <span class="spinner-grow spinner-grow-sm text-primary" role="status"></span>
                    <span class="small">Sedang mencari informasi...</span>
                </div>
            </div>
        `;
        chatArea.appendChild(msgDiv);
        chatArea.scrollTop = chatArea.scrollHeight;
        return loadingId;
    }

    function appendAiResponse(data) {
        const msgDiv = document.createElement('div');
        msgDiv.className = 'd-flex gap-3 mb-4';

        let tableHtml = '';
        if (data.data && data.data.length > 0 && data.columns && data.columns.length > 0) {
            let thead = data.columns.map(col => `<th>${escapeHtml(col.replace(/_/g, ' ').toUpperCase())}</th>`).join('');
            let tbody = data.data.map(row => {
                let cells = data.columns.map(col => `<td>${escapeHtml(String(row[col] ?? '-'))}</td>`).join('');
                return `<tr>${cells}</tr>`;
            }).join('');

            tableHtml = `
                <div class="table-responsive my-2 border rounded-2" style="max-height: 220px; overflow-y: auto;">
                    <table class="table table-sm table-striped table-hover mb-0" style="font-size: 0.8rem;">
                        <thead class="table-light"><tr>${thead}</tr></thead>
                        <tbody>${tbody}</tbody>
                    </table>
                </div>
            `;
        }

        const sqlCard = data.sql ? `
            <div class="accordion accordion-flush mt-2 border rounded-2" id="acc-${Date.now()}">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed py-2 px-3 small text-muted" type="button" data-bs-toggle="collapse" data-bs-target="#col-${Date.now()}">
                            <i class="bi bi-code-slash text-primary me-2"></i> Transparansi Query SQL (Read-Only)
                        </button>
                    </h2>
                    <div id="col-${Date.now()}" class="accordion-collapse collapse">
                        <div class="accordion-body p-2 bg-dark text-white rounded-bottom">
                            <code class="text-info font-monospace" style="font-size: 0.75rem;">${escapeHtml(data.sql)}</code>
                        </div>
                    </div>
                </div>
            </div>
        ` : '';

        msgDiv.innerHTML = `
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 42px; height: 42px;">
                <i class="bi bi-robot fs-5"></i>
            </div>
            <div class="card card-custom p-3 bg-white shadow-sm border-0" style="max-width: 88%;">
                <div class="fw-bold text-primary mb-1">Asisten SmartStock</div>
                <div class="text-dark" style="font-size: 0.92rem; line-height: 1.5;">${data.summary ? data.summary.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>') : escapeHtml(data.message)}</div>
                ${tableHtml}
                ${sqlCard}
            </div>
        `;
        chatArea.appendChild(msgDiv);
        chatArea.scrollTop = chatArea.scrollHeight;
    }

    function handleChatSubmit(event) {
        event.preventDefault();
        const prompt = chatInput.value.trim();
        if (!prompt) return;

        appendUserMessage(prompt);
        chatInput.value = '';
        btnSend.disabled = true;

        const loadingId = appendLoadingMessage();

        fetch("{{ route('ai.assistant.ask') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ prompt: prompt })
        })
        .then(res => res.json())
        .then(data => {
            const loadingElem = document.getElementById(loadingId);
            if (loadingElem) loadingElem.remove();
            appendAiResponse(data);
            btnSend.disabled = false;
            chatInput.focus();
        })
        .catch(err => {
            console.error(err);
            const loadingElem = document.getElementById(loadingId);
            if (loadingElem) loadingElem.remove();
            appendAiResponse({ message: 'Terjadi kesalahan saat mencari informasi. Silakan coba lagi.' });
            btnSend.disabled = false;
        });
    }

    function escapeHtml(text) {
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }
</script>
@endpush

