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
        // Konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    // 1. PROSES CHECKOUT (Dipanggil saat klik Beli)
    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:50',
            'quantity' => 'required|numeric|min:1',
            'product_id' => 'required|exists:products,id',
        ]);

        // Ambil Data Produk
        $product = Product::find($request->product_id);
        $totalPrice = $product->price * $request->quantity;

        // Simpan ke Database (Status: Unpaid)
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'total_price' => $totalPrice,
            'status' => 'unpaid',
        ]);

        // Simpan Detail Item
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'price_at_purchase' => $product->price,
        ]);

        // Siapkan Parameter Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $order->id,
                'gross_amount' => (int) $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $request->customer_name,
            ],
            'item_details' => [
                [
                    'id' => $product->id,
                    'price' => (int) $product->price,
                    'quantity' => (int) $request->quantity,
                    'name' => substr($product->name, 0, 50), // Max 50 chars
                ]
            ]
        ];

        try {
            // Minta Snap Token dari Midtrans
            $snapToken = Snap::getSnapToken($params);
            
            // Simpan Token ke Database (Opsional, buat jaga-jaga)
            $order->update(['snap_token' => $snapToken]);

            // Kirim Token ke View
            return view('checkout-success', compact('snapToken', 'order'));

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // 2. CALLBACK (Webhooks) - Ditembak oleh Server Midtrans
    public function callback(Request $request)
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            $order = Order::find($request->order_id);
            if (!$order) return response()->json(['message' => 'Order not found'], 404);

            if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                $order->update(['status' => 'paid']);
            } elseif ($request->transaction_status == 'expire' || $request->transaction_status == 'cancel') {
                $order->update(['status' => 'cancelled']);
            }
        }
        return response()->json(['message' => 'Success']);
    }
}