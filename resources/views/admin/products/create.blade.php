@extends('layouts.dashboard')

@section('title', 'Tambah Menu Baru')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-brand-green flex items-center gap-2">
            <span>🥘</span> Tambah Menu Baru
        </h2>
        <p class="text-sm text-gray-500">Pastikan gambar menarik agar pembeli tergiur!</p>
    </div>

    <!-- Menampilkan Error Validasi (Jika ada input salah) -->
    @if ($errors->any())
        <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm border border-red-100">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Input -->
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Nama Menu -->
        <div class="mb-5">
            <label class="block text-gray-700 font-bold mb-2 text-sm">Nama Menu</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Risoles Mayo Spesial" 
                   class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-brand-orange focus:border-brand-orange outline-none transition" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
            <!-- Harga -->
            <div>
                <label class="block text-gray-700 font-bold mb-2 text-sm">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" placeholder="3000" 
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-brand-orange focus:border-brand-orange outline-none transition" required>
            </div>
            <!-- Stok -->
            <div>
                <label class="block text-gray-700 font-bold mb-2 text-sm">Stok Awal</label>
                <input type="number" name="stock" value="{{ old('stock') }}" placeholder="50" 
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-brand-orange focus:border-brand-orange outline-none transition" required>
            </div>
        </div>

        <!-- Gambar (Wajib) -->
        <div class="mb-5">
            <label class="block text-gray-700 font-bold mb-2 text-sm">Foto Menu</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full border border-gray-300 rounded-xl p-2 bg-gray-50 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-brand-green file:text-white hover:file:bg-green-700" required>
            <p class="text-xs text-gray-400 mt-2">*Format JPG/PNG. Maksimal 2MB.</p>
        </div>

        <!-- Deskripsi -->
        <div class="mb-8">
            <label class="block text-gray-700 font-bold mb-2 text-sm">Deskripsi Singkat</label>
            <textarea name="description" rows="3" placeholder="Jelaskan rasa dan bahan utamanya..." 
                      class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-brand-orange focus:border-brand-orange outline-none transition">{{ old('description') }}</textarea>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex gap-3 pt-4 border-t border-gray-100">
            <button type="submit" class="bg-brand-green text-white px-8 py-3 rounded-xl font-bold hover:bg-green-800 transition shadow-lg shadow-green-900/20 transform hover:-translate-y-1">
                Simpan Menu
            </button>
            <a href="{{ route('products.index') }}" class="bg-gray-100 text-gray-600 px-6 py-3 rounded-xl font-bold hover:bg-gray-200 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection