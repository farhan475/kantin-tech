<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Import Library PDF
use Carbon\Carbon;

class CashierController extends Controller
{
    // Halaman Dashboard Kasir
    public function index()
    {
        // Ambil Transaksi Hari Ini
        $todaysOrders = Order::with('items.product') // Load relasi agar hemat query
            ->whereDate('created_at', Carbon::today())
            ->latest()
            ->get();

        // Hitung Total Pendapatan Hari Ini (Hanya yang sudah paid)
        $todayIncome = $todaysOrders->where('status', 'paid')->sum('total_price');

        return view('kasir.dashboard', compact('todaysOrders', 'todayIncome'));
    }

    // Fitur Download PDF
    public function downloadPdf()
    {
        // Ambil data hari ini
        $orders = Order::whereDate('created_at', Carbon::today())->get();
        $date = Carbon::now()->format('d F Y');

        // Load View khusus PDF
        $pdf = Pdf::loadView('kasir.report_pdf', compact('orders', 'date'));

        // Download file
        return $pdf->download('Laporan-Transaksi-' . $date . '.pdf');
    }

    // Fitur Update Status Manual (Opsional jika tidak pakai Midtrans callback)
    public function markAsPaid($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'paid']);
        return back()->with('success', 'Status berhasil diubah jadi Lunas.');
    }

    // Tambahkan function ini di dalam class CashierController

    public function viewReports()
    {
        // Ambil SEMUA data transaksi, urutkan dari yang terbaru
        $allOrders = Order::with('items.product')->latest()->get();

        // Tampilkan halaman laporan
        return view('kasir.reports', compact('allOrders'));
    }
}
