<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckAdmin; 

// --- 1. ROUTES KHÁCH (GUEST) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- 2. ROUTES ADMIN (BẢO MẬT) ---
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // --- KHU VỰC QUẢN LÝ NHÂN SỰ (ĐÃ SỬA) ---
    
    // 1. MỞ CỔNG: Ai cũng vào được (Xem & Sửa). 
    // Logic: Admin thấy tất cả, Staff chỉ thấy Profile mình (xử lý ở Controller).
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');

    // 2. KHÓA CỔNG: Chỉ Admin mới được Thêm mới & Xóa.
    Route::middleware(CheckAdmin::class)->group(function () {
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });
    // --------------------------------------------------

    // Đơn hàng
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/print', [OrderController::class, 'printOrder'])->name('orders.print');
    Route::get('/orders/{id}/pdf', [OrderController::class, 'exportPdf'])->name('orders.pdf');
    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{id}', [OrderController::class, 'update'])->name('orders.update'); 
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{id}/approve', [OrderController::class, 'approve'])->name('orders.approve');
    Route::post('/orders/{id}/export', [OrderController::class, 'export'])->name('orders.export');

    // Sản phẩm
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products/{id}/update', [ProductController::class, 'update'])->name('products.update'); 
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/quick-store', [ProductController::class, 'quickStore'])->name('products.quick_store');

    // Khách hàng
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::post('/customers/{id}/update', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::post('/customers/quick-store', [CustomerController::class, 'quickStore'])->name('customers.quick_store');


    Route::post('/products/{id}/update-stock', [ProductController::class, 'updateStock'])->name('products.update_stock');
});

// --- 3. ROUTE GỐC ---
Route::get('/', function () {
    return redirect()->route('login');
});