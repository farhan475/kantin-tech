@extends('layouts.dashboard')

@section('title', 'Tambah Menu Baru')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm">
    <h2 class="text-2xl font-bold text-brand-green mb-6">Tambah Menu Baru 🥘</h2>

    <!-- Tampilkan Error Validasi -->
    @if ($errors->any())
        <div class="bg-red-100 text-red-600 p-4 rounded-lg mb-6">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Nama Menu -->
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nama Menu</label>
            <input type="text" name="name" class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-brand-orange outline-none" required>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <!-- Harga -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">Harga (Rp)</label>
                <input type="number" name="price" class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-brand-orange outline-none" required>
            </div>
            <!-- Stok -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">Stok Awal</label>
                <input type="number" name="stock" class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-brand-orange outline-none" required>
            </div>
        </div>

        <!-- Gambar -->
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Foto Menu</label>
            <input type="file" name="image" class="w-full border rounded-lg p-2 bg-gray-50" required accept="image/*">
            <p class="text-xs text-gray-400 mt-1">*Format JPG/PNG, Maks 2MB</p>
        </div>

        <!-- Deskripsi -->
        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Deskripsi Singkat</label>
            <textarea name="description" rows="3" class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-brand-orange outline-none"></textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-brand-green text-white px-6 py-3 rounded-xl font-bold hover:bg-green-700 transition shadow-lg">
                Simpan Menu
            </button>
            <a href="{{ route('products.index') }}" class="bg-gray-200 text-gray-600 px-6 py-3 rounded-xl font-bold hover:bg-gray-300 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection