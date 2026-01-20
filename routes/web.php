<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;

// Halaman utama
Route::get('/', function () {
    return view('home');
});

// Menu
Route::get('/menu', function () {
    return view('menu');
});

// Tentang
Route::get('/tentang', function () {
    return view('tentang');
});

// Kontak
Route::get('/kontak', function () {
    return view('kontak');
});

// Customer Order Routes
Route::get('/order', [OrderController::class, 'index']);
Route::post('/order', [OrderController::class, 'store']);
Route::get('/order/track/{orderNumber}', [OrderController::class, 'track']);

// Customer Auth Routes (register, login, logout)
Route::prefix('customer')->group(function () {
    // Public routes
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
    Route::post('/register', [CustomerAuthController::class, 'register']);
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
    Route::post('/login', [CustomerAuthController::class, 'login']);
    
    // Protected routes - check session
    Route::middleware('customer.auth')->group(function () {
        Route::get('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');
        Route::get('/profile', [CustomerProfileController::class, 'show'])->name('customer.profile');
        Route::get('/edit-profile', [CustomerProfileController::class, 'edit'])->name('customer.edit-profile');
        Route::put('/profile/update', [CustomerProfileController::class, 'update'])->name('customer.profile.update');
        Route::get('/change-password', [CustomerProfileController::class, 'showChangePassword'])->name('customer.change-password');
        Route::put('/change-password', [CustomerProfileController::class, 'changePassword'])->name('customer.password.update');
        Route::get('/order-history', [CustomerProfileController::class, 'orderHistory'])->name('customer.order-history');
        Route::get('/order/{id}', [CustomerProfileController::class, 'orderDetail'])->name('customer.order-detail');
    });
});

// Admin Routes
Route::prefix('admin')->group(function () {
    // Login routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Protected routes - check session
    Route::middleware('custom.auth')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/analytics', [DashboardController::class, 'analytics'])->name('admin.analytics');

        // Menu Management
        Route::get('/menu', [MenuController::class, 'index'])->name('admin.menu.index');
        Route::get('/menu/create', [MenuController::class, 'create'])->name('admin.menu.create');
        Route::post('/menu', [MenuController::class, 'store'])->name('admin.menu.store');
        Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('admin.menu.edit');
        Route::put('/menu/{id}', [MenuController::class, 'update'])->name('admin.menu.update');
        Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('admin.menu.destroy');
        Route::post('/menu/{id}/update-stok', [MenuController::class, 'updateStok'])->name('admin.menu.updateStok');

        // Order Management
        Route::get('/order', [AdminOrderController::class, 'index'])->name('admin.order.index');
        Route::get('/order/{id}', [AdminOrderController::class, 'show'])->name('admin.order.show');
        Route::post('/order/{id}/update-status', [AdminOrderController::class, 'updateStatus'])->name('admin.order.updateStatus');
        Route::delete('/order/{id}', [AdminOrderController::class, 'destroy'])->name('admin.order.destroy');
    });
});
