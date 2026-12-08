@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Enterprise')

@section('content')
<div class="container-fluid p-0">

    <!-- Welcome Greeting & Quick Info -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Halo, {{ Auth::user()->name }} 👋</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                Berikut ringkasan performa inventori dan penjualan toko per hari ini, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if(Auth::user()->isAdmin())
            <a href="{{ route('ai.forecasting') }}" class="btn btn-outline-primary btn-custom">
                <i class="bi bi-graph-up-arrow text-primary"></i> Prediksi Kebutuhan Stok
            </a>
            <a href="{{ route('ai.assistant') }}" class="btn btn-primary btn-custom">
                <i class="bi bi-search-heart"></i> Tanya Data Cepat
            </a>
            @elseif(Auth::user()->isGudang())
            <a href="{{ route('inventory.index') }}" class="btn btn-outline-primary btn-custom">
                <i class="bi bi-boxes"></i> Kelola Stok
            </a>
            <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary btn-custom">
                <i class="bi bi-bag-plus"></i> Buat Pesanan Barang
            </a>
            @endif
        </div>
    </div>

    <!-- Alert Notifications for Critical Stocks and Anomalies -->
    @if($lowStockProducts->count() > 0)
    <div class="alert alert-warning border-warning border-opacity-25 d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 rounded-3 shadow-sm mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-warning bg-opacity-25 text-warning-emphasis d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1.3rem;">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div>
                <strong class="d-block text-warning-emphasis">Peringatan: {{ $lowStockProducts->count() }} Produk Menipis di Bawah Batas Minimum!</strong>
                <small class="text-muted">Stok produk tersebut hampir habis dan perlu segera dilakukan Purchase Order (reorder) ke pemasok.</small>
            </div>
        </div>
        <a href="{{ route('inventory.index', ['filter' => 'low_stock']) }}" class="btn btn-warning btn-sm fw-bold">
            Lihat Produk Kritis
        </a>
    </div>
    @endif

    @if($pendingAnomalies->count() > 0 && Auth::user()->isAdmin())
    <div class="alert alert-danger border-danger border-opacity-25 d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 rounded-3 shadow-sm mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-danger bg-opacity-25 text-danger d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1.3rem;">
                <i class="bi bi-shield-exclamation"></i>
            </div>
            <div>
                <strong class="d-block text-danger">Terdapat {{ $pendingAnomalies->count() }} transaksi atau mutasi yang perlu ditinjau.</strong>
                <small class="text-muted">Sistem mendeteksi transaksi diskon besar atau penyesuaian stok opname yang perlu verifikasi admin.</small>
            </div>
        </div>
        <a href="{{ route('ai.anomalies') }}" class="btn btn-danger btn-sm fw-bold">
            Tinjau Transaksi
        </a>
    </div>
    @endif

    <!-- Top KPI Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- Sales Today -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">PENJUALAN HARI INI</div>
                    <h4 class="fw-bold mb-1 text-primary">Rp {{ number_format($salesToday, 0, ',', '.') }}</h4>
                    <small class="text-muted"><i class="bi bi-receipt me-1"></i>{{ $transactionsToday }} transaksi kasir</small>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
        </div>

        <!-- Sales This Month -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">OMSET BULAN INI</div>
                    <h4 class="fw-bold mb-1 text-success">Rp {{ number_format($salesThisMonth, 0, ',', '.') }}</h4>
                    <small class="text-muted"><i class="bi bi-cart-check me-1"></i>{{ $transactionsThisMonth }} total transaksi</small>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-graph-up"></i>
                </div>
            </div>
        </div>

        <!-- Estimated Gross Profit -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">ESTIMASI LABA KOTOR</div>
                    <h4 class="fw-bold mb-1 text-info">Rp {{ number_format($profitThisMonth, 0, ',', '.') }}</h4>
                    <small class="text-muted"><i class="bi bi-pie-chart me-1"></i>Margin keuntungan kotor</small>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
        </div>

        <!-- Inventory Valuation -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">TOTAL ASET INVENTORI</div>
                    <h4 class="fw-bold mb-1 text-dark">Rp {{ number_format($inventoryAssetValue, 0, ',', '.') }}</h4>
                    <small class="text-muted"><i class="bi bi-boxes me-1"></i>{{ $totalStockUnits }} unit ({{ $totalProducts }} SKU)</small>
                </div>
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <!-- 30 Days Sales Trend Chart -->
        <div class="col-12 col-lg-8">
            <div class="card card-custom p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Tren Penjualan 30 Hari Terakhir</h6>
                        <small class="text-muted">Grafik fluktuasi omset penjualan harian</small>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-2 py-1">Chart.js Realtime</span>
                </div>
                <div style="height: 300px;">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Sales by Category Donut Chart -->
        <div class="col-12 col-lg-4">
            <div class="card card-custom p-4 h-100">
                <div class="mb-3">
                    <h6 class="fw-bold mb-0">Komposisi Penjualan per Kategori</h6>
                    <small class="text-muted">Distribusi pendapatan kategori produk</small>
                </div>
                <div style="height: 250px;" class="d-flex align-items-center justify-content-center">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Top Best Sellers & Low Stock Table -->
    <div class="row g-4">
        <!-- Top 5 Products Bar Chart & List -->
        <div class="col-12 col-lg-6">
            <div class="card card-custom p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Top 5 Produk Terlaris</h6>
                        <small class="text-muted">Produk dengan kuantitas penjualan tertinggi</small>
                    </div>
                    <i class="bi bi-trophy-fill text-warning fs-5"></i>
                </div>
                <div style="height: 260px;">
                    <canvas id="topProductsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Low Stock Items Warning Table -->
        <div class="col-12 col-lg-6">
            <div class="card card-custom p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Peringatan Stok Minimum</h6>
                        <small class="text-muted">Barang yang harus segera di-restock</small>
                    </div>
                    <a href="{{ route('purchase-orders.create') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-circle"></i> Buat PO
                    </a>
                </div>

                @if($lowStockProducts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th class="text-center">Sisa</th>
                                <th class="text-center">Batas Min</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockProducts->take(5) as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->name }}</div>
                                    <small class="text-muted">{{ $item->code }}</small>
                                </td>
                                <td><span class="badge bg-light text-secondary border">{{ $item->category->name ?? '-' }}</span></td>
                                <td class="text-center">
                                    <span class="badge {{ $item->stock <= 0 ? 'bg-danger' : 'bg-warning text-dark' }} px-2 py-1">
                                        {{ $item->stock }} {{ $item->unit }}
                                    </span>
                                </td>
                                <td class="text-center text-muted">{{ $item->min_stock }} {{ $item->unit }}</td>
                                <td class="text-end">
                                    <a href="{{ route('ai.forecasting', ['product_id' => $item->id]) }}" class="btn btn-sm btn-outline-info" title="Prediksi Kebutuhan Reorder">
                                        <i class="bi bi-cpu"></i> Prediksi
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-2"></i>
                    Semua stok produk saat ini dalam batas aman!
                </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // 1. Chart Tren Penjualan 30 Hari
        const ctxTrend = document.getElementById('salesTrendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Omset Penjualan (Rp)',
                    data: {!! json_encode($chartSalesData) !!},
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.08)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointBackgroundColor: '#2563eb'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + Number(context.raw).toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + (value / 1000).toLocaleString('id-ID') + 'k';
                            }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // 2. Chart Komposisi Kategori
        const ctxCat = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categoryLabels) !!},
                datasets: [{
                    data: {!! json_encode($categoryData) !!},
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#6366f1'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': Rp ' + Number(context.raw).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // 3. Top 5 Produk Terlaris
        const ctxTop = document.getElementById('topProductsChart').getContext('2d');
        new Chart(ctxTop, {
            type: 'bar',
            data: {
                labels: {!! json_encode($topProductLabels) !!},
                datasets: [{
                    label: 'Unit Terjual',
                    data: {!! json_encode($topProductData) !!},
                    backgroundColor: 'rgba(16, 185, 129, 0.85)',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush

