@extends('layouts.dashboard')

@section('title', 'Kasir Area')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold text-brand-green">Kasir Dashboard 📟</h2>
            <p class="text-gray-500">Memantau transaksi harian Zesty Mayo.</p>
        </div>
        <div class="text-right">
            <div class="bg-brand-orange text-white px-4 py-2 rounded-lg font-bold shadow">
                {{ date('d F Y') }}
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card Pesanan -->
        <div class="bg-brand-green text-white p-6 rounded-2xl shadow-lg relative overflow-hidden">
            <div class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
            <p class="text-brand-cream font-bold">Total Pesanan</p>
            <p class="text-4xl font-bold mt-2">{{ $todaysOrders->count() }}</p>
            <p class="text-xs text-brand-cream/80 mt-1">Hari ini</p>
        </div>
        <!-- Card Pendapatan -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-brand-cream">
            <p class="text-gray-500 font-bold">Pendapatan Bersih</p>
            <p class="text-4xl font-bold text-brand-orange mt-2">
                Rp {{ number_format($todayIncome) }}
            </p>
            <p class="text-xs text-green-600 mt-1">Status: Paid</p>
        </div>
        <!-- Card Action -->
        <div class="bg-white p-6 rounded-2xl shadow-sm flex flex-col justify-center items-center border border-brand-cream">
            <a href="{{ route('kasir.report.pdf') }}" class="w-full bg-red-100 text-red-600 hover:bg-red-200 py-3 rounded-xl font-bold transition text-center mb-2">
                📄 Download Laporan PDF
            </a>
            <p class="text-xs text-gray-400">Laporan Harian</p>
        </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Transaksi Masuk Hari Ini</h3>
        </div>
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="p-4">ID Order</th>
                    <th class="p-4">Pelanggan</th>
                    <th class="p-4">Menu Dipesan</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Waktu</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($todaysOrders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 font-mono text-gray-500">#{{ $order->id }}</td>
                    <td class="p-4 font-bold text-gray-800">{{ $order->customer_name }}</td>
                    <td class="p-4 text-gray-600">
                        @foreach($order->items as $item)
                            <div>{{ $item->product->name }} (x{{ $item->quantity }})</div>
                        @endforeach
                    </td>
                    <td class="p-4 font-bold">Rp {{ number_format($order->total_price) }}</td>
                    <td class="p-4">
                        @if($order->status == 'paid')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-bold">LUNAS</span>
                        @elseif($order->status == 'cancelled')
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-bold">BATAL</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-bold">BELUM BAYAR</span>
                        @endif
                    </td>
                    <td class="p-4 text-gray-500">{{ $order->created_at->format('H:i') }}</td>
                    <td class="p-4">
                        @if($order->status == 'unpaid')
                        <form action="{{ route('kasir.markPaid', $order->id) }}" method="POST" onsubmit="return confirm('Tandai sudah bayar manual (Cash)?')">
                            @csrf @method('PATCH')
                            <button class="text-blue-600 hover:underline text-xs font-bold">Terima Cash</button>
                        </form>
                        @else
                        <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-400">Belum ada transaksi hari ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection