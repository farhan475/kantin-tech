@extends('layouts.dashboard')

@section('title', 'Laporan Transaksi Lengkap')

@section('content')
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-brand-green flex items-center gap-2">
                <span>📊</span> Laporan Transaksi
            </h2>
            <p class="text-gray-500 text-sm mt-1">Rekap semua riwayat penjualan Zesty Mayo.</p>
        </div>
        
        <!-- Tombol Download PDF -->
        <a href="{{ route('kasir.report.pdf') }}" class="bg-red-100 text-red-600 px-6 py-3 rounded-xl font-bold hover:bg-red-200 transition flex items-center gap-2 shadow-sm">
            <span>📄</span> Download PDF (Hari Ini)
        </a>
    </div>

    <!-- Statistik Ringkas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-gray-500 text-xs font-bold uppercase">Total Transaksi</p>
            <p class="text-3xl font-bold text-brand-green mt-1">{{ $allOrders->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-gray-500 text-xs font-bold uppercase">Total Pemasukan (Paid)</p>
            <p class="text-3xl font-bold text-brand-orange mt-1">
                Rp {{ number_format($allOrders->where('status', 'paid')->sum('total_price')) }}
            </p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-gray-500 text-xs font-bold uppercase">Menunggu Pembayaran</p>
            <p class="text-3xl font-bold text-yellow-500 mt-1">
                {{ $allOrders->where('status', 'unpaid')->count() }}
            </p>
        </div>
    </div>

    <!-- Tabel Data Lengkap -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-brand-cream/40 text-brand-green uppercase text-xs tracking-wider">
                    <tr>
                        <th class="p-4 font-bold border-b">ID & Waktu</th>
                        <th class="p-4 font-bold border-b">Nama Pelanggan</th>
                        <th class="p-4 font-bold border-b">Menu</th>
                        <th class="p-4 font-bold border-b">Total</th>
                        <th class="p-4 font-bold border-b">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($allOrders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4">
                            <span class="font-mono font-bold text-gray-600">#{{ $order->id }}</span>
                            <div class="text-xs text-gray-400 mt-1">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </div>
                        </td>
                        <td class="p-4 font-bold text-gray-800">
                            {{ $order->customer_name }}
                        </td>
                        <td class="p-4 text-sm text-gray-600">
                            <ul class="list-disc list-inside">
                                @foreach($order->items as $item)
                                    <li>{{ $item->product->name }} (x{{ $item->quantity }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="p-4 font-bold text-brand-orange">
                            Rp {{ number_format($order->total_price) }}
                        </td>
                        <td class="p-4">
                            @if($order->status == 'paid')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">LUNAS</span>
                            @elseif($order->status == 'cancelled')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">BATAL</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">UNPAID</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-gray-400">
                            Belum ada data transaksi sama sekali.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection