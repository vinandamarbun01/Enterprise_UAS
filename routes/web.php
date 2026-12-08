<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SMARTSTOCK UMKM (Enterprise System)
|--------------------------------------------------------------------------
*/

// Authentication
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Root redirect
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // Main Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // API search product for quick POS & stock modal
    Route::get('/api/products/search', [ProductController::class, 'searchApi'])->name('api.products.search');

    // ==========================================
    // 1. MASTER DATA (Admin & Gudang)
    // ==========================================
    Route::middleware(['role:admin,gudang'])->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('suppliers', SupplierController::class)->except(['create', 'show', 'edit']);
        Route::resource('customers', CustomerController::class)->except(['create', 'show', 'edit']);

        // ==========================================
        // 2. INVENTORY & GUDANG (Admin & Gudang)
        // ==========================================
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory/stock-in', [InventoryController::class, 'stockIn'])->name('inventory.stock-in');
        Route::post('/inventory/stock-out', [InventoryController::class, 'stockOut'])->name('inventory.stock-out');
        Route::post('/inventory/adjustment', [InventoryController::class, 'stockAdjustment'])->name('inventory.adjustment');
        Route::get('/inventory/movements', [InventoryController::class, 'movements'])->name('inventory.movements');

        // ==========================================
        // 3. PURCHASE ORDERS / PEMBELIAN (Admin & Gudang)
        // ==========================================
        Route::resource('purchase-orders', PurchaseOrderController::class)->except(['edit', 'update', 'destroy']);
        Route::post('/purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');
        Route::post('/purchase-orders/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->name('purchase-orders.cancel');
    });

    // ==========================================
    // 4. PENJUALAN / POS (Admin & Kasir)
    // ==========================================
    Route::middleware(['role:admin,kasir'])->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
        Route::get('/pos/receipt/{sale}', [PosController::class, 'receipt'])->name('pos.receipt');
        Route::get('/pos/history', [PosController::class, 'history'])->name('pos.history');
        Route::get('/pos/history/{sale}', [PosController::class, 'detail'])->name('pos.detail');
    });

    // ==========================================
    // 5. FITUR AI, LAPORAN & USER MANAGEMENT (Admin/Pemilik)
    // ==========================================
    Route::middleware(['role:admin'])->group(function () {
        // AI Demand Forecasting
        Route::get('/ai/forecasting', [AiController::class, 'forecasting'])->name('ai.forecasting');

        // AI Business Assistant (NL-to-SQL LLM)
        Route::get('/ai/assistant', [AiController::class, 'assistant'])->name('ai.assistant');
        Route::post('/ai/assistant/ask', [AiController::class, 'askAssistant'])->name('ai.assistant.ask');

        // AI Anomaly Detection
        Route::get('/ai/anomalies', [AiController::class, 'anomalies'])->name('ai.anomalies');
        Route::post('/ai/anomalies/scan', [AiController::class, 'runAnomalyScan'])->name('ai.anomalies.scan');
        Route::post('/ai/anomalies/{anomaly}/resolve', [AiController::class, 'resolveAnomaly'])->name('ai.anomalies.resolve');

        // Laporan & Ekspor (PDF/Print, Excel/CSV)
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');

        // User Management (RBAC)
        Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
    });
});
