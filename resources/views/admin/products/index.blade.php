@extends('layouts.dashboard')

@section('title', 'Kelola Daftar Menu')

@section('content')

    <!-- Header & Tombol Tambah -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-brand-green flex items-center gap-2">
                <span>📋</span> Daftar Menu Kantin
            </h2>
            <p class="text-gray-500 text-sm mt-1">Kelola makanan dan minuman yang tampil di halaman depan.</p>
        </div>
        
        <a href="{{ route('products.create') }}" class="bg-brand-orange text-white px-6 py-3 rounded-xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-500/20 flex items-center gap-2 transform hover:-translate-y-1">
            <span class="text-xl">+</span> Tambah Menu Baru
        </a>
    </div>

    <!-- Notifikasi (Alert) -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r shadow-sm flex items-center justify-between" role="alert">
            <div>
                <p class="font-bold">Berhasil!</p>
                <p class="text-sm">{{ session('success') }}</p>
            </div>
            <span onclick="this.parentElement.style.display='none'" class="cursor-pointer text-2xl">&times;</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r shadow-sm flex items-center justify-between" role="alert">
            <div>
                <p class="font-bold">Gagal!</p>
                <p class="text-sm">{{ session('error') }}</p>
            </div>
            <span onclick="this.parentElement.style.display='none'" class="cursor-pointer text-2xl">&times;</span>
        </div>
    @endif

    <!-- Tabel Data -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-brand-cream/40 text-brand-green uppercase text-xs tracking-wider">
                    <tr>
                        <th class="p-5 font-bold border-b border-gray-100">Gambar</th>
                        <th class="p-5 font-bold border-b border-gray-100">Info Produk</th>
                        <th class="p-5 font-bold border-b border-gray-100">Harga</th>
                        <th class="p-5 font-bold border-b border-gray-100">Stok</th>
                        <th class="p-5 font-bold border-b border-gray-100 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($products as $product)
                    <tr class="hover:bg-orange-50/50 transition duration-150">
                        <!-- Kolom Gambar -->
                        <td class="p-4 w-24">
                            @if($product->image)
                                <div class="w-20 h-20 rounded-xl overflow-hidden shadow-sm border border-gray-200">
                                    <img src="{{ asset('img/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-xs text-gray-400 border border-gray-200">
                                    No IMG
                                </div>
                            @endif
                        </td>

                        <!-- Kolom Info -->
                        <td class="p-4">
                            <h3 class="font-bold text-gray-800 text-lg">{{ $product->name }}</h3>
                            <p class="text-xs text-gray-500 mt-1 w-full md:w-64 line-clamp-2">
                                {{ $product->description ?? 'Tidak ada deskripsi.' }}
                            </p>
                        </td>

                        <!-- Kolom Harga -->
                        <td class="p-4 text-brand-orange font-bold text-lg whitespace-nowrap">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <!-- Kolom Stok -->
                        <td class="p-4">
                            @if($product->stock > 10)
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                    Aman ({{ $product->stock }})
                                </span>
                            @elseif($product->stock > 0)
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700 border border-yellow-200">
                                    Menipis ({{ $product->stock }})
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                    Habis
                                </span>
                            @endif
                        </td>

                        <!-- Kolom Aksi -->
                        <td class="p-4 text-center">
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" 
                                  onsubmit="return confirm('⚠️ PERINGATAN!\n\nMenghapus menu ini mungkin akan menghapus riwayat transaksi yang terkait.\n\nYakin ingin melanjutkan?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 bg-red-50 hover:bg-red-600 hover:text-white px-4 py-2 rounded-lg font-bold text-sm transition flex items-center justify-center gap-2 mx-auto border border-red-100">
                                    <span>🗑</span> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <!-- Tampilan Kosong -->
                    <tr>
                        <td colspan="5" class="p-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <div class="bg-gray-100 p-4 rounded-full mb-3">
                                    <span class="text-4xl">🍽</span>
                                </div>
                                <p class="text-lg font-medium text-gray-600">Belum ada menu.</p>
                                <p class="text-sm mb-4">Silakan tambahkan menu makanan/minuman baru.</p>
                                <a href="{{ route('products.create') }}" class="text-brand-orange hover:underline font-bold text-sm">
                                    + Tambah Menu Sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-4 text-right text-xs text-gray-400">
        Total Menu: {{ $products->count() }} Item
    </div>

@endsection