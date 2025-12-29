<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController; 

Route::prefix('admin')->group(function () {
    
    // --- 0. DASHBOARD ---
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // --- 1. QUẢN LÝ ĐƠN HÀNG (GIỮ NGUYÊN PUT NHƯ ĐÃ LÀM) ---
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/print', [OrderController::class, 'printOrder'])->name('orders.print');
    Route::get('/orders/{id}/pdf', [OrderController::class, 'exportPdf'])->name('orders.pdf');
    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    
    // Route này dùng PUT để khớp với Javascript Edit Modal của Order
    Route::put('/orders/{id}', [OrderController::class, 'update'])->name('orders.update'); 
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{id}/approve', [OrderController::class, 'approve'])->name('orders.approve');
    Route::post('/orders/{id}/export', [OrderController::class, 'export'])->name('orders.export');
    

    // --- 2. QUẢN LÝ SẢN PHẨM (KHÔI PHỤC VỀ POST ĐỂ KHÔNG LỖI CODE CŨ) ---
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    
    // Quay về POST và thêm /update vào đuôi như cũ
    Route::post('/products/{id}/update', [ProductController::class, 'update'])->name('products.update'); 
    
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');


    // --- 3. QUẢN LÝ KHÁCH HÀNG (KHÔI PHỤC VỀ POST) ---
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    
    // Quay về POST
    Route::post('/customers/{id}/update', [CustomerController::class, 'update'])->name('customers.update');
    
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
});

// Các route AJAX hỗ trợ
Route::post('/customers/quick-store', [CustomerController::class, 'quickStore'])->name('customers.quick_store');
Route::post('/products/quick-store', [ProductController::class, 'quickStore'])->name('products.quick_store');

Route::get('/', function () {
    return view('welcome');
});