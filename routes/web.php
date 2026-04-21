<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

// Login Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected Routes (requires authentication)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // SiStok Inventory Management System
    Route::prefix('sistok')->name('sistok.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'sistok'])->name('dashboard');
        
        // Products
        Route::resource('products', ProductController::class);
        
        // Categories
        Route::resource('categories', CategoryController::class);
        
        // Stock Management
        Route::prefix('stock')->name('stock.')->group(function () {
            Route::get('/', [StockController::class, 'index'])->name('index');
            Route::get('/transfer', [StockController::class, 'transfer'])->name('transfer');
            // POST route for transfer - keep resource-like name 'transfer.store' so views using that name work
            Route::post('/transfer', [StockController::class, 'doTransfer'])->name('transfer.store');
            Route::get('/logs/{product}/{warehouse}', [StockController::class, 'logs'])->name('logs');
        });
        
        // Purchase Orders
        Route::resource('purchase-orders', PurchaseOrderController::class)->parameter('purchase_order', 'purchaseOrder');
        Route::patch('purchase-orders/{purchaseOrder}/status', [PurchaseOrderController::class, 'updateStatus'])->name('purchase-orders.update-status');
        
        // Sales
        Route::resource('sales', SalesController::class)->parameter('sales', 'invoice');
        Route::patch('sales/{invoice}/payment', [SalesController::class, 'updatePaymentStatus'])->name('sales.update-payment');
        
        // Suppliers
        Route::resource('suppliers', SupplierController::class);
        
        // Customers
        Route::resource('customers', CustomerController::class);
        
        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/stock', [ReportController::class, 'stockReport'])->name('stock');
            Route::get('/sales', [ReportController::class, 'salesReport'])->name('sales');
            Route::get('/profit', [ReportController::class, 'profitAnalysis'])->name('profit');
            Route::get('/top-products', [ReportController::class, 'topProducts'])->name('top-products');
        });
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Root and Welcome route
Route::get('/', function () {
    if (auth()->check()) {
        return view('welcome');
    }
    return redirect()->route('login');
})->name('welcome');
