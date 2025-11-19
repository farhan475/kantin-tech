@extends('layouts.dashboard')

@section('title', 'Kelola Produk')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-brand-green">Daftar Menu 🍟</h2>
    <a href="{{ route('products.create') }}" class="bg-brand-orange text-white px-4 py-2 rounded-lg font-bold hover:bg-orange-600 transition shadow-lg">
        + Tambah Menu
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left border-collapse">
        <thead class="bg-brand-cream/50 text-brand-green uppercase text-sm">
            <tr>
                <th class="p-4 font-bold">Gambar</th>
                <th class="p-4 font-bold">Nama Menu</th>
                <th class="p-4 font-bold">Harga</th>
                <th class="p-4 font-bold">Stok</th>
                <th class="p-4 font-bold text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50 transition">
                <td class="p-4">
                    @if($product->image)
                        <img src="{{ asset('img/'.$product->image) }}" class="w-16 h-16 object-cover rounded-lg shadow-sm">
                    @else
                        <span class="text-gray-300 italic">No Image</span>
                    @endif
                </td>
                <td class="p-4 font-bold text-gray-800">{{ $product->name }}</td>
                <td class="p-4 text-brand-orange font-bold">Rp {{ number_format($product->price) }}</td>
                <td class="p-4">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $product->stock > 5 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $product->stock }} Porsi
                    </span>
                </td>
                <td class="p-4 text-center">
                    <form onsubmit="return confirm('Hapus menu ini?');" action="{{ route('products.destroy', $product->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:text-red-700 font-bold text-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-8 text-center text-gray-400">Belum ada menu. Silakan tambah!</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection