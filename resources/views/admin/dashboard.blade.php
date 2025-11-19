@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')

@section('content')
    <h2 class="text-3xl font-bold text-brand-green mb-6">Selamat Datang, Admin! 👋</h2>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-brand-orange">
            <p class="text-gray-500 text-sm font-bold uppercase">Total Produk</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ \App\Models\Product::count() }}</p>
            <p class="text-xs text-gray-400 mt-2">Menu tersedia</p>
        </div>
        
        <!-- Card 2 -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-brand-green">
            <p class="text-gray-500 text-sm font-bold uppercase">Total Transaksi</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ \App\Models\Order::count() }}</p>
            <p class="text-xs text-gray-400 mt-2">Seluruh waktu</p>
        </div>
    </div>

    <!-- Recent Activity Placeholder -->
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Aktivitas Terbaru</h3>
        <div class="space-y-4">
            @foreach(\App\Models\ActivityLog::latest()->take(3)->get() as $log)
            <div class="flex items-center gap-4 pb-4 border-b last:border-0">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">LOG</div>
                <div>
                    <p class="text-sm font-bold text-gray-800">{{ $log->action }}</p>
                    <p class="text-xs text-gray-500">{{ $log->description }}</p>
                </div>
                <span class="ml-auto text-xs text-gray-400">{{ $log->created_at->diffForHumans() }}</span>
            </div>
            @endforeach
        </div>
    </div>
@endsection