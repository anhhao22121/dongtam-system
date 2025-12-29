<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController; // <--- QUAN TRỌNG: Nhớ dòng này

// Group Admin
Route::prefix('admin')->group(function () {
    
    // --- 0. DASHBOARD (Đây là dòng bị thiếu trước đó) ---
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // --- 1. QUẢN LÝ ĐƠN HÀNG ---
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::post('/orders/{id}/update', [OrderController::class, 'update'])->name('orders.update');
    Route::post('/orders/{id}/approve', [OrderController::class, 'approve'])->name('orders.approve');
    Route::post('/orders/{id}/export', [OrderController::class, 'export'])->name('orders.export');

    // --- 2. QUẢN LÝ SẢN PHẨM ---
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/products/{id}/update', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // --- 3. QUẢN LÝ KHÁCH HÀNG ---
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::post('/customers/{id}/update', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
});

// Các route AJAX hỗ trợ
Route::post('/customers/quick-store', [CustomerController::class, 'quickStore'])->name('customers.quick_store');
Route::post('/products/quick-store', [ProductController::class, 'quickStore'])->name('products.quick_store');

Route::get('/', function () {
    return view('welcome');
});