@extends('layouts.dashboard')

@section('title', 'Log Aktivitas')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-brand-green">Riwayat Aktivitas 📜</h2>
    <p class="text-gray-500">Memantau tindakan yang dilakukan oleh pengguna sistem.</p>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left border-collapse">
        <thead class="bg-brand-cream/50 text-brand-green uppercase text-sm">
            <tr>
                <th class="p-4 font-bold">Waktu</th>
                <th class="p-4 font-bold">Pengguna (Role)</th>
                <th class="p-4 font-bold">Aksi</th>
                <th class="p-4 font-bold">Deskripsi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($logs as $log)
            <tr class="hover:bg-gray-50 transition">
                <td class="p-4 text-sm text-gray-500">
                    {{ $log->created_at->format('d M Y, H:i') }} <br>
                    <span class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }}</span>
                </td>
                <td class="p-4">
                    <div class="font-bold text-gray-800">{{ $log->user->name ?? 'Unknown' }}</div>
                    <span class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-500 uppercase">
                        {{ $log->user->role ?? '-' }}
                    </span>
                </td>
                <td class="p-4">
                    @if($log->action == 'TAMBAH MENU')
                        <span class="text-green-600 font-bold bg-green-100 px-2 py-1 rounded text-xs">TAMBAH</span>
                    @elseif($log->action == 'HAPUS MENU')
                        <span class="text-red-600 font-bold bg-red-100 px-2 py-1 rounded text-xs">HAPUS</span>
                    @else
                        <span class="text-blue-600 font-bold bg-blue-100 px-2 py-1 rounded text-xs">{{ $log->action }}</span>
                    @endif
                </td>
                <td class="p-4 text-gray-600">{{ $log->description }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-8 text-center text-gray-400">Belum ada aktivitas tercatat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection