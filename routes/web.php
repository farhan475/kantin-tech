<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CashierController; // <--- Jangan lupa import ini
use App\Models\ActivityLog;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// --- PUBLIC ---
Route::get('/', function () {
    // Ambil semua produk dari database
    $products = Product::all();
    return view('landing', compact('products'));
});

// --- AUTH ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// --- CHECKOUT MIDTRANS ---
Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/midtrans/callback', [OrderController::class, 'callback']);
// 1. Proses Checkout (Dari tombol Beli)
Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');

// 2. Callback / Notifikasi (Ditembak oleh Midtrans)
// Ganti dari '/midtrans/callback' menjadi:
Route::post('/midtrans/notifikasi', [OrderController::class, 'callback']);

// 3. Redirect Halaman (Setelah Bayar)
Route::get('/pembayaran/sukses', [OrderController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/pembayaran/gagal', [OrderController::class, 'paymentFailed'])->name('payment.failed');


// --- DASHBOARD (HARUS LOGIN) ---
Route::middleware('auth')->group(function () {

    // === ADMIN ===
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Dashboard Admin
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Log Aktivitas
        Route::get('/logs', function () {
            $logs = ActivityLog::with('user')->latest()->get();
            return view('admin.logs', compact('logs'));
        })->name('logs');
    });

    // Resource Produk (Bisa diakses admin, taruh diluar group prefix agar namanya tetap products.index)
    Route::middleware('role:admin')->resource('products', ProductController::class);


    // === KASIR ===
    Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
        // Dashboard Kasir
        Route::get('/dashboard', [CashierController::class, 'index'])->name('dashboard');

        Route::get('/laporan', [CashierController::class, 'viewReports'])->name('reports');

        // Download PDF
        Route::get('/report/pdf', [CashierController::class, 'downloadPdf'])->name('report.pdf');

        // Manual Update Status (Opsional)
        Route::patch('/order/{id}/pay', [CashierController::class, 'markAsPaid'])->name('markPaid');
    });
});
