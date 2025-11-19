<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;

// Halaman Landing (Public)
Route::get('/', function () {
    return view('landing');
});

// Group Guest (Hanya yang belum login boleh akses)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Group Auth (Harus Login)
Route::middleware('auth')->group(function () {

    // Dashboard Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
        // Nanti tambah route produk disini
        Route::resource('products', ProductController::class);
    });

    // Dashboard Kasir
    Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', [CashierController::class, 'index'])->name('dashboard');

        // Download PDF
        Route::get('/report/pdf', [CashierController::class, 'downloadPdf'])->name('report.pdf');

        // Manual Update Status (Opsional)
        Route::patch('/order/{id}/pay', [CashierController::class, 'markAsPaid'])->name('markPaid');
    });

    // Route Checkout (Dari Landing Page)
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');

    // Route Callback (Khusus Midtrans)
    Route::post('/midtrans/callback', [OrderController::class, 'callback']);
});
