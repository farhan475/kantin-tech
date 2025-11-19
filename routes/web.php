<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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
    });

    // Dashboard Kasir
    Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', function () {
            return view('kasir.dashboard');
        })->name('dashboard');
        // Nanti tambah route transaksi disini
    });

});
