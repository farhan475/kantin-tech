<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Zesty Mayo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-orange': '#E67E22',
                        'brand-green': '#5D8233',
                        'brand-cream': '#EAD8B1',
                    },
                    fontFamily: { sans: ['Poppins', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-cream/30 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR -->
        <aside class="w-64 bg-brand-green text-white flex flex-col shadow-xl relative z-20">
            <div class="p-6 flex items-center justify-center border-b border-brand-cream/20">
                <img src="{{ asset('img/logokantin.png') }}" class="h-10 bg-white rounded px-2 py-1">
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">
                <!-- Menu Umum -->
                <p class="text-xs uppercase text-brand-cream/60 font-bold px-4 mb-2">Menu Utama</p>
                
                @if(auth()->user()->role == 'admin')
                    <!-- MENU ADMIN -->
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'bg-brand-orange text-white shadow-lg' : 'text-brand-cream hover:bg-white/10' }} flex items-center px-4 py-3 rounded-xl transition">
                        <span class="mr-3">🏠</span> Dashboard
                    </a>
                    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'bg-brand-orange text-white shadow-lg' : 'text-brand-cream hover:bg-white/10' }} flex items-center px-4 py-3 rounded-xl transition">
                        <span class="mr-3">🍟</span> Kelola Produk
                    </a>
                    <a href="{{ route('admin.logs') }}" class="text-brand-cream hover:bg-white/10 flex items-center px-4 py-3 rounded-xl transition">
                        <span class="mr-3">📜</span> Log Aktivitas
                    </a>
                @endif

                @if(auth()->user()->role == 'kasir')
                    <!-- MENU KASIR -->
                    <a href="{{ route('kasir.dashboard') }}" class="{{ request()->routeIs('kasir.dashboard') ? 'bg-brand-orange text-white shadow-lg' : 'text-brand-cream hover:bg-white/10' }} flex items-center px-4 py-3 rounded-xl transition">
                        <span class="mr-3">📟</span> Kasir / Transaksi
                    </a>
                    <!-- MENU KASIR -->
                    <a href="{{ route('kasir.reports') }}" class="{{ request()->routeIs('kasir.reports') ? 'bg-brand-orange text-white shadow-lg' : 'text-brand-cream hover:bg-white/10' }} flex items-center px-4 py-3 rounded-xl transition">
                        <span class="mr-3">📊</span> Laporan
                    </a>
                @endif
            </nav>

            <!-- User Profile Bottom -->
            <div class="p-4 border-t border-brand-cream/20 bg-black/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-brand-orange flex items-center justify-center font-bold text-white">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-brand-cream/70 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button class="w-full text-xs text-center bg-white/10 hover:bg-red-500 hover:text-white py-2 rounded transition">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>

    </div>

</body>
</html>