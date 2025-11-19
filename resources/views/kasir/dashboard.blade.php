@extends('layouts.dashboard')

@section('title', 'Kasir Area')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-brand-green">Area Kasir 📟</h2>
        <div class="bg-brand-orange text-white px-4 py-2 rounded-lg font-bold shadow">
            {{ date('d F Y') }}
        </div>
    </div>

    <!-- Stats Hari Ini -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-brand-green text-white p-6 rounded-2xl shadow-lg relative overflow-hidden">
            <div class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
            <p class="text-brand-cream font-bold">Pesanan Hari Ini</p>
            <p class="text-4xl font-bold mt-2">{{ \App\Models\Order::whereDate('created_at', today())->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-brand-cream">
            <p class="text-gray-500 font-bold">Omset Hari Ini</p>
            <p class="text-4xl font-bold text-brand-orange mt-2">
                Rp {{ number_format(\App\Models\Order::whereDate('created_at', today())->where('status', 'paid')->sum('total_price')) }}
            </p>
        </div>
    </div>

    <!-- Tombol Cepat -->
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Menu Cepat</h3>
        <div class="flex gap-4">
            <a href="{{ route('kasir.report.pdf') }}" class="bg-red-100 text-red-600 hover:bg-red-200 px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
                📄 Cetak PDF Hari Ini
            </a>
            <button class="bg-green-100 text-green-600 hover:bg-green-200 px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
                🔄 Refresh Data
            </button>
        </div>
    </div>
@endsection