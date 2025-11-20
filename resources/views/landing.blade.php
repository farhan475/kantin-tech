@extends('layouts.app')

@section('title', 'Seger & Nikmat - KantinTech')

@section('content')
@if(session('success_payment'))
    <script>alert("{{ session('success_payment') }}");</script>
@endif

<!-- Atau pakai Alert Cantik -->
@if(isset($success_payment))
    <div class="bg-green-500 text-white text-center py-4 font-bold fixed top-20 w-full z-50">
        {{ $success_payment }}
    </div>
@endif
    <!-- ================= HERO SECTION (ES JERUK) ================= -->
    <!-- Background Krem sesuai referensi -->
    <section class="pt-32 pb-20 bg-gradient-to-b from-brand-cream to-brand-white relative overflow-hidden">
        
        <!-- Hiasan Bulatan Belakang (Aksen Hijau & Oren) -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-brand-lime/30 rounded-full blur-3xl -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-brand-orange/20 rounded-full blur-3xl -ml-20 -mb-20"></div>

        <div class="container mx-auto px-6 flex flex-col-reverse md:flex-row items-center gap-12 relative z-10">
            
            <!-- Text Side -->
            <div class="md:w-1/2 space-y-6 text-center md:text-left">
                <span class="bg-brand-lime/20 text-brand-green px-4 py-1 rounded-full text-sm font-bold tracking-wide uppercase border border-brand-green/20">
                    Fresh & Homemade
                </span>
                <h1 class="text-5xl md:text-6xl font-bold text-brand-green leading-tight">
                    Segernya <br>
                    <span class="text-brand-orange">Es Jeruk Asli!</span>
                </h1>
                <p class="text-gray-600 text-lg leading-relaxed">
                    Hilangkan dahaga setelah jam pelajaran dengan kesegaran jeruk peras asli dan aneka jajanan pasar yang bikin nagih.
                </p>
                <div class="flex gap-4 pt-4 justify-center md:justify-start">
                    <a href="#menu" class="px-8 py-4 bg-brand-orange text-white rounded-full font-bold shadow-lg shadow-orange-500/30 hover:bg-orange-600 transition transform hover:-translate-y-1">
                        Pesan Sekarang 🥤
                    </a>
                </div>
            </div>

            <!-- Image Side (Es Jeruk) -->
            <div class="md:w-1/2 relative flex justify-center">
                <!-- Lingkaran Putih di belakang produk agar kontras -->
                <div class="absolute inset-0 bg-white/60 rounded-full blur-xl transform scale-90"></div>

                <!-- Ganti src dengan lokasi file esjeruk.png Anda -->
                <img src="{{ asset('img/esjeruk.png') }}" 
                     alt="Es Jeruk Segar" 
                     class="relative w-64 md:w-80 drop-shadow-2xl animate-float z-10">
            </div>
        </div>
    </section>

    <!-- ================= FEATURES ================= -->
    <section class="py-10 bg-brand-white border-b border-brand-cream">
        <div class="container mx-auto px-6 flex flex-wrap justify-center gap-8 text-center">
            <div class="flex items-center gap-2 text-brand-green font-bold">
                <span class="text-2xl">🍊</span> 100% Buah Asli
            </div>
            <div class="flex items-center gap-2 text-brand-green font-bold">
                <span class="text-2xl">🥟</span> Tanpa Pengawet
            </div>
            <div class="flex items-center gap-2 text-brand-green font-bold">
                <span class="text-2xl">⚡</span> Siap Cepat
            </div>
        </div>
    </section>

    <!-- ================= MENU SECTION (2 CARD TENGAH) ================= -->
    <!-- ================= MENU SECTION (DINAMIS) ================= -->
    <section id="menu" class="py-20 bg-brand-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green mb-4">Menu Andalan</h2>
                <p class="text-gray-500">Kombinasi terbaik untuk istirahatmu.</p>
            </div>

            <!-- Wrapper Grid -->
            <div class="max-w-6xl mx-auto">
                <!-- Grid Otomatis -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 justify-center">
                    
                    <!-- LOOPING DATA DARI DATABASE -->
                    @forelse($products as $product)
                    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 overflow-hidden group border border-brand-cream hover:border-brand-orange transition duration-300 flex flex-col">
                        
                        <!-- Gambar Produk -->
                        <div class="relative h-64 overflow-hidden bg-gray-50 flex items-center justify-center">
                            @if($product->image)
                                <img src="{{ asset('img/' . $product->image) }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @else
                                <span class="text-gray-400">Tidak ada gambar</span>
                            @endif

                            <!-- Label Stok -->
                            <span class="absolute top-4 left-4 bg-brand-cream text-brand-green font-bold px-3 py-1 rounded-full text-sm shadow">
                                Stok: {{ $product->stock }}
                            </span>
                        </div>

                        <!-- Detail Produk -->
                        <div class="p-6 text-center flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $product->name }}</h3>
                                <p class="text-gray-500 mb-4 text-sm line-clamp-2">
                                    {{ $product->description ?? 'Rasa mantap khas kantin sekolah.' }}
                                </p>
                            </div>

                            <!-- Harga & Form Beli -->
                            <div class="mt-4">
                                <div class="text-2xl font-bold text-brand-orange mb-4">
                                    Rp {{ number_format($product->price) }}
                                </div>

                                <!-- FORM BELI LANGSUNG -->
                                <form action="{{ route('checkout') }}" method="POST">
                                    @csrf
                                    <!-- ID Produk Dinamis dari Database -->
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    
                                    <div class="space-y-3">
                                        <input type="text" name="customer_name" placeholder="Nama Pemesan..." required 
                                            class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-brand-orange outline-none text-center bg-gray-50">
                                        
                                        <button type="submit" class="w-full bg-brand-green text-white font-bold py-3 rounded-xl hover:bg-brand-orange transition shadow-lg flex justify-center items-center gap-2">
                                            <span>🛒</span> Pesan Sekarang
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <!-- Tampilan Jika Database Kosong -->
                    <div class="col-span-full text-center py-10">
                        <p class="text-gray-500 text-lg">Belum ada menu yang tersedia saat ini.</p>
                    </div>
                    @endforelse

                </div>
            </div>
            
        </div>
    </section>
    <!-- ================= PROMO SECTION ================= -->
    <section class="py-20 bg-brand-green text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-6">Paket Hemat Istirahat</h2>
            <div class="inline-block bg-white text-brand-green px-8 py-4 rounded-2xl shadow-2xl transform rotate-1 hover:rotate-0 transition">
                <span class="block text-sm uppercase tracking-widest mb-1 text-brand-orange font-bold">Combo Deal</span>
                <div class="text-2xl font-bold">2 Risoles + 1 Es Jeruk</div>
                <div class="text-4xl font-bold text-brand-orange mt-2">Hanya Rp 10.000</div>
            </div>
            <div class="mt-8">
                <button class="underline hover:text-brand-lime transition">Lihat Promo Lainnya</button>
            </div>
        </div>
    </section>

@endsection