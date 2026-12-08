@extends('layouts.app')

@section('title', 'Prediksi Kebutuhan Stok')
@section('page-title', 'Prediksi Kebutuhan Stok')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1">Analisis Penjualan</span>
            </div>
            <h4 class="fw-bold mb-1 mt-1">Prediksi Permintaan & Rekomendasi Reorder</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                Perkiraan kebutuhan stok berdasarkan riwayat penjualan untuk membantu mencegah kehabisan atau penumpukan barang.
            </p>
        </div>
    </div>

    <!-- Parameter Filter Card -->
    <div class="card card-custom p-4 mb-4">
        <form method="GET" action="{{ route('ai.forecasting') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label fw-semibold">Pilih Produk Yang Dianalisis</label>
                <select name="product_id" class="form-select" onchange="this.form.submit()">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ $selectedProductId == $p->id ? 'selected' : '' }}>
                            {{ $p->code }} - {{ $p->name }} (Stok Saat Ini: {{ $p->stock }} {{ $p->unit }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label fw-semibold">Horizon Prediksi (Hari ke Depan)</label>
                <select name="days" class="form-select" onchange="this.form.submit()">
                    <option value="7" {{ $forecastDays == 7 ? 'selected' : '' }}>7 Hari ke Depan (1 Minggu)</option>
                    <option value="14" {{ $forecastDays == 14 ? 'selected' : '' }}>14 Hari ke Depan (2 Minggu)</option>
                    <option value="30" {{ $forecastDays == 30 ? 'selected' : '' }}>30 Hari ke Depan (1 Bulan)</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-2">
                <label class="form-label fw-semibold">Lead Time Supplier</label>
                <select name="lead_time" class="form-select" onchange="this.form.submit()">
                    <option value="2" {{ $leadTimeDays == 2 ? 'selected' : '' }}>2 Hari</option>
                    <option value="3" {{ $leadTimeDays == 3 ? 'selected' : '' }}>3 Hari (Standar)</option>
                    <option value="5" {{ $leadTimeDays == 5 ? 'selected' : '' }}>5 Hari</option>
                    <option value="7" {{ $leadTimeDays == 7 ? 'selected' : '' }}>7 Hari</option>
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="bi bi-arrow-repeat me-1"></i> Hitung Ulang
                </button>
            </div>
        </form>
    </div>

    @if($forecast)
    <!-- Key AI Metrics Cards -->
    <div class="row g-3 mb-4">
        <!-- Reorder Decision Card -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card border-{{ $forecast['needs_reorder'] ? 'danger' : 'success' }} border-2">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">STATUS KEBUTUHAN REORDER</div>
                    @if($forecast['needs_reorder'])
                        <h4 class="fw-bold mb-1 text-danger">PERLU REORDER</h4>
                        <small class="text-danger fw-semibold"><i class="bi bi-exclamation-triangle-fill me-1"></i>Stok &le; Titik ROP ({{ $forecast['reorder_point'] }} {{ $forecast['product']->unit }})</small>
                    @else
                        <h4 class="fw-bold mb-1 text-success">STOK AMAN</h4>
                        <small class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Stok di atas titik kritis</small>
                    @endif
                </div>
                <div class="stat-icon bg-{{ $forecast['needs_reorder'] ? 'danger' : 'success' }} bg-opacity-10 text-{{ $forecast['needs_reorder'] ? 'danger' : 'success' }}">
                    <i class="bi bi-{{ $forecast['needs_reorder'] ? 'bell-fill' : 'shield-check' }}"></i>
                </div>
            </div>
        </div>

        <!-- Recommended Reorder Qty -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">REKOMENDASI KUANTITAS PO</div>
                    <h4 class="fw-bold mb-1 text-primary">{{ $forecast['recommended_order_qty'] }} {{ $forecast['product']->unit }}</h4>
                    <small class="text-muted">Untuk periode {{ $forecast['forecast_days'] }} hari ke depan</small>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-cart-plus-fill"></i>
                </div>
            </div>
        </div>

        <!-- Reorder Point & Safety Stock -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">TITIK PESAN ULANG (ROP)</div>
                    <h4 class="fw-bold mb-1 text-warning-emphasis">{{ $forecast['reorder_point'] }} {{ $forecast['product']->unit }}</h4>
                    <small class="text-muted">Termasuk Safety Stock: {{ $forecast['safety_stock'] }} {{ $forecast['product']->unit }}</small>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-bullseye"></i>
                </div>
            </div>
        </div>

        <!-- Model Evaluation -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">UKURAN SELISIH PERKIRAAN</div>
                    <h5 class="fw-bold mb-1 text-dark">MAPE: {{ $forecast['metrics']['mape'] }}</h5>
                    <small class="text-muted">RMSE: {{ $forecast['metrics']['rmse'] }} &bull; Tren: {{ $forecast['trend_direction'] }}</small>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-activity"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart: Historical Sales vs Forecast -->
    <div class="card card-custom p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-0">Visualisasi Prediksi Permintaan: {{ $forecast['product']->name }}</h5>
                <small class="text-muted">Perbandingan penjualan harian dan perkiraan kebutuhan mendatang</small>
            </div>
            <div class="d-flex gap-2">
                <span class="badge bg-primary px-2 py-1"><i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> Riwayat 14 Hari</span>
                <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> Perkiraan {{ $forecast['forecast_days'] }} Hari</span>
            </div>
        </div>
        <div style="height: 340px;">
            <canvas id="forecastChart"></canvas>
        </div>
        <div class="mt-3 p-3 bg-light rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="small text-muted">
                <i class="bi bi-info-circle text-primary me-1"></i>
                <strong>Metode:</strong> {{ $forecast['metrics']['model'] }}. Rumus ROP: <code>(D_avg &times; LeadTime) + SafetyStock</code>.
            </div>
            @if($forecast['needs_reorder'])
            <a href="{{ route('purchase-orders.create') }}" class="btn btn-sm btn-primary fw-bold">
                <i class="bi bi-bag-plus-fill me-1"></i> Buat PO Pengadaan Sekarang
            </a>
            @endif
        </div>
    </div>
    @endif

    <!-- Global Inventory Reorder Table -->
    <div class="card card-custom p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-0">Matriks Rekomendasi Reorder Seluruh Produk</h5>
                <small class="text-muted">Ringkasan rekomendasi pemesanan ulang untuk seluruh stok toko</small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="text-center">Stok Fisik</th>
                        <th class="text-center">Titik ROP</th>
                        <th class="text-center">Rata-rata/Hari</th>
                        <th class="text-center">Rekomendasi PO</th>
                        <th class="text-center">Status Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allSummaries as $item)
                    <tr class="{{ $item['needs_reorder'] ? 'table-warning bg-opacity-25' : '' }}">
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $item['code'] }}</span></td>
                        <td class="fw-bold text-dark">{{ $item['name'] }}</td>
                        <td><span class="badge bg-light text-secondary border">{{ $item['category'] }}</span></td>
                        <td class="text-center fw-bold">{{ $item['current_stock'] }} {{ $item['unit'] }}</td>
                        <td class="text-center text-muted">{{ $item['reorder_point'] }} {{ $item['unit'] }}</td>
                        <td class="text-center">{{ $item['avg_daily_sales'] }} {{ $item['unit'] }}</td>
                        <td class="text-center fw-bold text-primary">
                            {{ $item['recommended_order_qty'] > 0 ? $item['recommended_order_qty'] . ' ' . $item['unit'] : '-' }}
                        </td>
                        <td class="text-center">
                            @if($item['needs_reorder'])
                                <span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Reorder Segera</span>
                            @else
                                <span class="badge bg-success">Stok Cukup</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('ai.forecasting', ['product_id' => $item['product_id']]) }}" class="btn btn-sm btn-outline-info" title="Lihat Grafik Detail">
                                <i class="bi bi-graph-up"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($forecast)
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const histLabels = {!! json_encode($forecast['chart']['historical_labels']) !!};
        const histData = {!! json_encode($forecast['chart']['historical_data']) !!};
        const foreLabels = {!! json_encode($forecast['chart']['forecast_labels']) !!};
        const foreData = {!! json_encode($forecast['chart']['forecast_data']) !!};

        // Combine labels
        const allLabels = [...histLabels, ...foreLabels];

        // Pad historical dataset with nulls for future days
        const fullHistDataset = [...histData, ...Array(foreLabels.length).fill(null)];

        // Pad forecast dataset with nulls for past days (bridge last historical point)
        const lastHistPoint = histData[histData.length - 1];
        const leadingNulls = Array(histLabels.length - 1).fill(null);
        const fullForeDataset = [...leadingNulls, lastHistPoint, ...foreData];

        const ctx = document.getElementById('forecastChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: allLabels,
                datasets: [
                    {
                        label: 'Penjualan Riil (Historis)',
                        data: fullHistDataset,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.08)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.2,
                        pointRadius: 4,
                        pointBackgroundColor: '#2563eb'
                    },
                    {
                        label: 'Prediksi Permintaan AI (Forecast)',
                        data: fullForeDataset,
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        borderWidth: 2.5,
                        borderDash: [6, 4],
                        fill: true,
                        tension: 0.2,
                        pointRadius: 4,
                        pointBackgroundColor: '#f59e0b'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 14 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.raw + ' {{ $forecast["product"]->unit }}';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Kuantitas Permintaan ({{ $forecast["product"]->unit }})' },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { color: '#f8fafc' }
                    }
                }
            }
        });
    });
</script>
@endif
@endpush

