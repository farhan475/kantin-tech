<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk
     */
    public function index()
    {
        // Ambil semua data produk dari database
        $products = Product::all();

        // Tampilkan view index
        return view('admin.products.index', compact('products'));
    }

    /**
     * Menampilkan form tambah produk
     */
    public function create()
    {
        // Tampilkan view create (Form Input)
        return view('admin.products.create');
    }

    /**
     * Menyimpan produk baru ke database
     */
    public function store(Request $request)
    {
        // 1. ATURAN KHUSUS: Cek Jumlah Produk
        // Jika produk sudah ada 2 atau lebih, tolak inputan baru.
        $jumlahProduk = Product::count();

        if ($jumlahProduk >= 2) {
            return redirect()->route('products.index')
                ->with('error', 'Gagal! Maksimal menu hanya boleh 2 (Aturan Saya).');
        }

        // 2. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Wajib gambar, maks 2MB
        ]);

        // 3. Proses Upload Gambar
        $imageName = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            // Nama file unik: waktu_namaasli.jpg
            $imageName = time() . '_' . $file->getClientOriginalName();
            // Pindahkan ke folder public/img
            $file->move(public_path('img'), $imageName);
        }

        // 4. Simpan ke Database Produk
        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        // 5. CATAT LOG AKTIVITAS (Activity Log)
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'TAMBAH MENU',
            'description' => 'Admin menambahkan menu baru: ' . $product->name,
        ]);

        return redirect()->route('products.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    /**
     * Menghapus produk
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        // --- TAMBAHAN: CEK RIWAYAT TRANSAKSI ---
        // Jika produk ini sudah pernah dibeli (ada di order_items), tolak penghapusan

        // ---------------------------------------

        // Hapus File Gambar
        if ($product->image && File::exists(public_path('img/' . $product->image))) {
            File::delete(public_path('img/' . $product->image));
        }

        $productName = $product->name;
        $product->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'HAPUS MENU',
            'description' => 'Admin menghapus menu: ' . $productName,
        ]);

        return redirect()->route('products.index')->with('success', 'Menu berhasil dihapus.');
    }
}
