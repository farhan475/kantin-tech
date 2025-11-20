<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:50',
            'quantity' => 'required|numeric|min:1',
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::find($request->product_id);

        // Hitung Total
        $totalPrice = $product->price * $request->quantity;

        // --- PENCEGAHAN ERROR MIDTRANS ---
        // 1. Pastikan harga tidak di bawah 1000 (Aturan Sandbox)
        if ($totalPrice < 1000) {
            return back()->with('error', 'Total pembayaran minimal Rp 1.000 agar bisa diproses Midtrans.');
        }

        // 2. Buat Order di Database
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'total_price' => $totalPrice,
            'status' => 'unpaid',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'price_at_purchase' => $product->price,
        ]);

        // 3. SETTING PARAMETER MIDTRANS (YANG DIPERBAIKI)
        $params = [
            'transaction_details' => [
                'order_id' => $order->id,
                // Wajib di-cast ke (int) agar tidak dianggap string/float
                'gross_amount' => (int) $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $request->customer_name,
            ],
            // SEMENTARA KITA HAPUS 'item_details' AGAR TIDAK ERROR PERHITUNGAN
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);

            return view('checkout-success', compact('snapToken', 'order'));
        } catch (\Exception $e) {
            return back()->with('error', 'Midtrans Error: ' . $e->getMessage());
        }
    }

    // --- LOGIC CALLBACK (NOTIFIKASI) ---
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key') ?? env('MIDTRANS_SERVER_KEY');

        // Ambil data notifikasi
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            $order = Order::find($request->order_id);
            if (!$order) return response()->json(['message' => 'Order not found'], 404);

            if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                $order->update(['status' => 'paid']);
            } elseif ($request->transaction_status == 'expire' || $request->transaction_status == 'cancel' || $request->transaction_status == 'deny') {
                $order->update(['status' => 'cancelled']);
            }
        }
        return response()->json(['status' => 'success']);
    }

    // --- HALAMAN SUKSES / GAGAL (REDIRECT DARI MIDTRANS) ---
    public function paymentSuccess()
    {
        return view('landing')->with('success_payment', 'Pembayaran Berhasil! Silakan ambil pesanan Anda.');
    }

    public function paymentFailed()
    {
        return view('landing')->with('error', 'Pembayaran Gagal atau Dibatalkan.');
    }
}
