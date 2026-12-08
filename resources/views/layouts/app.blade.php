<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartStock UMKM') - SmartStock</title>
    
    <!-- PWA Web App Meta & Manifest for Android -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#2563eb">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SmartStock">
    <link rel="apple-touch-icon" href="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
    
    <!-- Bootstrap 5 & Bootstrap Icons CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-light: #eef2ff;
            --primary-subtle: rgba(79, 70, 229, 0.08);
            --sidebar-width: 270px;
            --sidebar-bg: #0b1120;
            --sidebar-hover: rgba(255, 255, 255, 0.06);
            --sidebar-active: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            --body-bg: #f8fafc;
            --surface: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            
            /* Modern Soft Glow Shadows (Sedo Mewah & Menarik) */
            --shadow-sm: 0 1px 2px 0 rgba(15, 23, 42, 0.05);
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.06), 0 2px 6px -1px rgba(15, 23, 42, 0.03);
            --shadow-card-hover: 0 12px 28px -4px rgba(79, 70, 229, 0.12), 0 8px 16px -2px rgba(15, 23, 42, 0.06);
            --shadow-button: 0 4px 14px 0 rgba(79, 70, 229, 0.35);
            --shadow-glow-primary: 0 0 24px rgba(79, 70, 229, 0.22);
            --shadow-glow-success: 0 4px 14px rgba(16, 185, 129, 0.3);
            --shadow-glow-warning: 0 4px 14px rgba(245, 158, 11, 0.28);
            --shadow-glow-danger: 0 4px 14px rgba(239, 68, 68, 0.3);
        }

        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--body-bg);
            color: var(--text-main);
            min-height: 100vh;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
        }

        #sidebar::-webkit-scrollbar {
            width: 4px;
        }
        #sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 4px;
        }

        #sidebar .brand {
            padding: 1.4rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            color: #ffffff;
            font-weight: 800;
            font-size: 1.18rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            text-decoration: none;
            letter-spacing: -0.02em;
        }

        #sidebar .brand .brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: white;
            box-shadow: 0 4px 16px rgba(79, 70, 229, 0.45);
        }

        .nav-section-title {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            padding: .8rem .85rem .55rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #475569;
            font-weight: 800;
            border: 0;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }

        .nav-section-title:hover, .nav-section-title:focus-visible { color: #cbd5e1; }
        .nav-section-title i { transition: transform .2s ease; }
        .nav-section-title[aria-expanded="true"] i { transform: rotate(180deg); }
        .nav-section-items { list-style: none; padding: 0; margin: 0; }
        .nav-section-items[hidden] { display: none; }
        .nav-section-items .nav-link { padding-top: .68rem; padding-bottom: .68rem; }
        .nav-section-items .nav-item { margin-bottom: .2rem; }
        .sidebar-menu > .nav-item { margin-bottom: .35rem; }

        @media (prefers-reduced-motion: reduce) {
            .nav-section-title i { transition: none; }
        }

        .sidebar-menu {
            list-style: none;
            padding: 0 0.85rem;
            margin: 0;
        }

        .sidebar-menu .nav-item {
            margin-bottom: 0.3rem;
        }

        .sidebar-menu .nav-link {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.75rem 1rem;
            color: #94a3b8;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.88rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            position: relative;
        }

        .sidebar-menu .nav-link i {
            font-size: 1.15rem;
            width: 22px;
            text-align: center;
            transition: transform 0.2s;
        }

        .sidebar-menu .nav-link:hover {
            color: #f8fafc;
            background: var(--sidebar-hover);
        }
        .sidebar-menu .nav-link:focus-visible { color: #fff; }

        .sidebar-menu .nav-link.active {
            color: #ffffff;
            background: var(--sidebar-active);
            box-shadow: 0 4px 16px rgba(79, 70, 229, 0.45);
            font-weight: 700;
        }

        .sidebar-menu .badge-ai {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(4px);
            color: #e2e8f0;
            font-size: 0.65rem;
            padding: 0.2rem 0.5rem;
            border-radius: 6px;
            margin-left: auto;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        /* Main Content Wrapper */
        #content-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            min-width: 0;
            max-width: 100%;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        /* Top Navbar */
        .top-navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            height: 72px;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .role-badge {
            font-size: 0.72rem;
            padding: 0.3rem 0.75rem;
            border-radius: 50px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        .role-admin { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .role-gudang { background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .role-kasir { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }

        .main-content {
            padding: 2.2rem 2.2rem;
            flex: 1;
        }

        /* Card Modern Styling with Soft Elegant Shadows */
        .card-custom {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            box-shadow: var(--shadow-card);
            transition: box-shadow 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-custom:hover {
            box-shadow: var(--shadow-card-hover);
        }
        @media (hover: none) { .card-custom:hover, .stat-card:hover { box-shadow: var(--shadow-card); transform: none; } }

        .stat-card {
            padding: 1.6rem;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow-card);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
            opacity: 0;
            transition: opacity 0.2s;
        }
        .stat-card:hover {
            box-shadow: var(--shadow-card-hover);
        }
        .stat-card:hover::after {
            opacity: 1;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
        }

        /* Modern Aesthetic Buttons with Glow Shadows */
        .btn {
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            border: none;
            box-shadow: var(--shadow-button);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca 0%, #2563eb 100%);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.45);
        }
        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            box-shadow: var(--shadow-glow-success);
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.45);
        }
        .btn-warning {
            box-shadow: var(--shadow-glow-warning);
        }
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            border: none;
            box-shadow: var(--shadow-glow-danger);
        }
        .btn-custom {
            padding: 0.6rem 1.15rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        /* Form Controls */
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid var(--border-color);
            padding: 0.6rem 0.95rem;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }
        .form-control.is-invalid, .form-select.is-invalid { border-color: #dc3545; }
        .invalid-feedback { font-size: .8rem; }
        :focus-visible { outline: 3px solid rgba(79, 70, 229, .55); outline-offset: 2px; }
        .table-responsive { border-radius: 12px; }
        .main-content > .container-fluid > .d-flex.flex-wrap.justify-content-between.align-items-center.mb-4 {
            padding: 1.1rem 1.25rem;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            background: linear-gradient(120deg, #fff 0%, #f8faff 100%);
            box-shadow: var(--shadow-sm);
        }
        .main-content .card-custom { border-color: #e8edf5; }
        .main-content .card-custom > .table-responsive { border-radius: 12px; }
        .main-content .table-custom tbody tr:last-child td { border-bottom: 0; }
        .main-content .btn:not(.btn-sm) { min-height: 42px; }
        .main-content .input-group-text { border-color: var(--border-color); border-radius: 10px 0 0 10px; }
        .main-content .input-group .form-control { border-radius: 0 10px 10px 0; }
        .main-content .badge { font-weight: 700; letter-spacing: .01em; }
        .empty-state { padding: 2rem 1rem; color: var(--text-muted); text-align: center; }
        .empty-state .empty-state-icon {
            display: grid; place-items: center; width: 54px; height: 54px; margin: 0 auto .75rem;
            border-radius: 16px; color: #6366f1; background: #eef2ff; font-size: 1.45rem;
        }
        .filter-card { border: 1px solid #e8edf5; background: #fff; }
        .filter-card form { row-gap: .65rem; }
        .filter-card .form-control, .filter-card .form-select, .filter-card .btn { min-height: 42px; }

        /* Table Styling */
        .table-custom {
            margin-bottom: 0;
        }
        .table-custom thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.2rem;
        }

        .table-custom tbody td {
            padding: 1rem 1.2rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }
        .table-custom tbody tr {
            transition: background-color 0.15s ease;
        }
        .table-custom tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Sidebar Backdrop for Mobile */
        #sidebarBackdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(2px);
            z-index: 999;
        }
        #sidebarBackdrop.show {
            display: block;
        }

        /* Ensure tables & cards never force horizontal page scroll */
        .table-responsive {
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .main-content img, .main-content canvas, .main-content iframe { max-width: 100%; }
        .main-content .row > * { min-width: 0; }
        .main-content .card, .main-content .card-custom { min-width: 0; }
        .main-content pre, .main-content code { overflow-wrap: anywhere; }
        .stat-card > div:first-child {
            min-width: 0;
        }
        .stat-card h4, .stat-card h5 {
            word-break: break-word;
        }

            .main-content > .container-fluid > .d-flex.flex-wrap.justify-content-between.align-items-center.mb-4 {
                padding: 1rem;
                align-items: flex-start !important;
            }
            .main-content > .container-fluid > .d-flex.flex-wrap.justify-content-between.align-items-center.mb-4 > .d-flex {
                width: 100%;
            }
            .main-content > .container-fluid > .d-flex.flex-wrap.justify-content-between.align-items-center.mb-4 > .d-flex .btn {
                flex: 1 1 auto;
                justify-content: center;
            }
            .table-custom thead th, .table-custom tbody td { padding: .75rem .85rem; }
        @media (max-width: 992px) {
            #sidebar {
                transform: translateX(-100%);
                margin-left: 0;
            }
            #sidebar.active {
                transform: translateX(0);
            }
            #content-wrapper {
                margin-left: 0;
                width: 100%;
            }
            .top-navbar {
                padding: 0 1rem;
                height: 62px;
            }
            .main-content {
                padding: 1rem;
            }
            .stat-card {
                padding: 1.15rem;
                gap: 0.75rem;
            }
            .stat-icon {
                width: 46px;
                height: 46px;
                font-size: 1.3rem;
                flex-shrink: 0;
            }
        }
        @media (max-width: 576px) {
            .top-navbar { gap: .5rem; padding-inline: .75rem; }
            .top-navbar > .d-flex:last-child { gap: .35rem !important; }
            .main-content { padding: .85rem; }
            .card-custom { border-radius: 12px; }
            .stat-card { padding: .9rem; }
            .table-custom thead th, .table-custom tbody td { padding: .7rem .8rem; }
            .btn-custom { justify-content: center; }
            .modal-dialog { margin: .5rem; }
            .modal-body { max-height: calc(100dvh - 150px); overflow-y: auto; }
            .pagination { flex-wrap: wrap; gap: .15rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop"></div>

    <!-- Sidebar -->
    <aside id="sidebar">
        <div class="d-flex align-items-center justify-content-between pe-3 border-bottom" style="border-color: rgba(255, 255, 255, 0.06) !important;">
            <a href="{{ route('dashboard') }}" class="brand border-bottom-0 flex-grow-1">
                <div class="brand-icon">
                    <i class="bi bi-cpu-fill"></i>
                </div>
                <div>
                    <div class="lh-1">SmartStock</div>
                    <small class="text-secondary fw-normal" style="font-size: 0.7rem;">Sistem Manajemen Toko · Inventori & Penjualan</small>
                </div>
            </a>
            <button type="button" class="btn btn-sm text-white-50 d-lg-none" id="sidebarClose" aria-label="Tutup Menu">
                <i class="bi bi-x-lg fs-5"></i>
            </button>
        </div>

        <!-- Current User Role Card in Sidebar -->
        <div class="p-3 mx-2 my-2 rounded-3" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06);">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 34px; height: 34px; font-size: 0.85rem;">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-white text-truncate fw-semibold" style="font-size: 0.85rem;">{{ Auth::user()->name }}</div>
                    <span class="role-badge role-{{ Auth::user()->role }}" style="font-size: 0.65rem; padding: 0.15rem 0.5rem;">
                        {{ Auth::user()->role }}
                    </span>
                </div>
            </div>
        </div>

        <ul class="sidebar-menu">
            @if(Auth::user()->isAdmin() || Auth::user()->isGudang())
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            @endif

            <!-- 1. Penjualan & POS (Kasir & Admin) -->
            @if(Auth::user()->isAdmin() || Auth::user()->isKasir())
            <button type="button" class="nav-section-title" aria-expanded="true" aria-controls="menu-sales">
                <span>Penjualan & Kasir</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
            </button>
            <ul class="nav-section-items" id="menu-sales">
            <li class="nav-item">
                <a href="{{ route('pos.index') }}" class="nav-link {{ request()->routeIs('pos.index') ? 'active' : '' }}">
                    <i class="bi bi-cart-check-fill"></i>
                    <span>Kasir POS</span>
                    <span class="badge bg-success ms-auto" style="font-size: 0.65rem;">POS</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pos.history') }}" class="nav-link {{ request()->routeIs('pos.history*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    <span>Riwayat Transaksi</span>
                </a>
            </li>
            </ul>
            @endif

            <!-- 2. Inventori & Pembelian (Gudang & Admin) -->
            @if(Auth::user()->isAdmin() || Auth::user()->isGudang())
            <button type="button" class="nav-section-title" aria-expanded="true" aria-controls="menu-inventory">
                <span>Inventori & Gudang</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
            </button>
            <ul class="nav-section-items" id="menu-inventory">
            <li class="nav-item">
                <a href="{{ route('inventory.index') }}" class="nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}">
                    <i class="bi bi-boxes"></i>
                    <span>Stok Barang</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('inventory.movements') }}" class="nav-link {{ request()->routeIs('inventory.movements') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Riwayat Mutasi</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('purchase-orders.index') }}" class="nav-link {{ request()->routeIs('purchase-orders*') ? 'active' : '' }}">
                    <i class="bi bi-bag-plus-fill"></i>
                    <span>Purchase Orders (PO)</span>
                </a>
            </li>
            </ul>

            <button type="button" class="nav-section-title" aria-expanded="true" aria-controls="menu-master">
                <span>Master Data</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
            </button>
            <ul class="nav-section-items" id="menu-master">
            <li class="nav-item">
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Katalog Produk</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories*') ? 'active' : '' }}">
                    <i class="bi bi-tags-fill"></i>
                    <span>Kategori</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i>
                    <span>Pemasok (Supplier)</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Pelanggan</span>
                </a>
            </li>
            </ul>
            @endif

            <!-- 3. Analitik Cerdas & Prediksi (Admin Only) -->
            @if(Auth::user()->isAdmin())
            <button type="button" class="nav-section-title" aria-expanded="true" aria-controls="menu-insights">
                <span>Analisis & Perencanaan Stok</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
            </button>
            <ul class="nav-section-items" id="menu-insights">
            <li class="nav-item">
                <a href="{{ route('ai.forecasting') }}" class="nav-link {{ request()->routeIs('ai.forecasting*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow text-primary"></i>
                    <span>Prediksi Kebutuhan Stok</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('ai.assistant') }}" class="nav-link {{ request()->routeIs('ai.assistant*') ? 'active' : '' }}">
                    <i class="bi bi-search-heart text-warning"></i>
                    <span>Pencarian Cerdas Data</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('ai.anomalies') }}" class="nav-link {{ request()->routeIs('ai.anomalies*') ? 'active' : '' }}">
                    <i class="bi bi-shield-check text-danger"></i>
                    <span>Pemeriksaan Anomali</span>
                    <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 0.65rem;">
                        {{ \App\Models\AiAnomaly::where('status', 'pending')->count() }}
                    </span>
                </a>
            </li>

            </ul>
            <button type="button" class="nav-section-title" aria-expanded="true" aria-controls="menu-reports">
                <span>Laporan & Pengaturan</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
            </button>
            <ul class="nav-section-items" id="menu-reports">
            <li class="nav-item">
                <a href="{{ route('reports.sales') }}" class="nav-link {{ request()->routeIs('reports.sales*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Laporan Penjualan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports.inventory') }}" class="nav-link {{ request()->routeIs('reports.inventory*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                    <span>Laporan Inventori</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>Kelola Pengguna</span>
                </a>
            </li>
            </ul>
            @endif
        </ul>

        <div class="p-3 mt-4 text-center text-muted border-top border-secondary border-opacity-10" style="font-size: 0.72rem;">
            <div>SmartStock UMKM v1.0</div>
            <div>Tugas UTS Enterprise System UTM</div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div id="content-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-2 gap-sm-3 min-width-0" style="min-width: 0;">
                <button class="btn btn-sm btn-light border d-lg-none flex-shrink-0" id="sidebarToggle" aria-label="Buka Menu" aria-controls="sidebar" aria-expanded="false">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0 fw-bold text-truncate fs-6 fs-md-5">@yield('page-title', 'Dashboard')</h5>
            </div>

            <!-- User Profile Dropdown -->
            <div class="d-flex align-items-center gap-2">
                <div class="dropdown">
                    <button class="btn btn-light d-flex align-items-center gap-2 border px-2" type="button" data-bs-toggle="dropdown" aria-label="Menu akun">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.85rem;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span class="fw-semibold d-none d-md-inline">{{ Auth::user()->name }}</span>
                        <i class="bi bi-chevron-down text-muted" style="font-size: 0.8rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 220px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold">{{ Auth::user()->name }}</div>
                            <small class="text-muted">{{ Auth::user()->email }}</small>
                            <div class="mt-1">
                                <span class="role-badge role-{{ Auth::user()->role }}">{{ Auth::user()->role }}</span>
                            </div>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2">
                                    <i class="bi bi-box-arrow-right"></i> Keluar (Logout)
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="main-content">
            <!-- Flash Message Alerts -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                <i class="bi bi-info-circle-fill fs-5"></i>
                <div>{{ session('info') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <div class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-1"></i> Terdapat beberapa kesalahan pengisian form:</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if ($errors->any())
                <div class="visually-hidden" role="status" aria-live="polite">Form memiliki {{ $errors->count() }} kesalahan. Periksa kembali kolom yang ditandai.</div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle & backdrop for mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');
        const sidebar = document.getElementById('sidebar');

        function closeSidebar() {
            if (sidebar) sidebar.classList.remove('active');
            if (sidebarBackdrop) sidebarBackdrop.classList.remove('show');
            if (sidebarToggle) sidebarToggle.setAttribute('aria-expanded', 'false');
        }

        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                if (sidebarBackdrop) sidebarBackdrop.classList.toggle('show');
                sidebarToggle.setAttribute('aria-expanded', sidebar.classList.contains('active') ? 'true' : 'false');
            });
        }
        if (sidebarClose) sidebarClose.addEventListener('click', closeSidebar);
        if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', closeSidebar);
        document.addEventListener('keydown', event => { if (event.key === 'Escape') closeSidebar(); });

        document.querySelectorAll('.nav-section-title[aria-controls]').forEach(button => {
            const section = document.getElementById(button.getAttribute('aria-controls'));
            if (!section) return;
            const hasActiveLink = section.querySelector('.nav-link.active');
            button.setAttribute('aria-expanded', hasActiveLink ? 'true' : 'false');
            section.hidden = !hasActiveLink;
            button.addEventListener('click', () => {
                const expanded = button.getAttribute('aria-expanded') === 'true';
                button.setAttribute('aria-expanded', String(!expanded));
                section.hidden = expanded;
            });
        });
    </script>
    @stack('scripts')
</body>
</html>

