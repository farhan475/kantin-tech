@extends('layouts.app')

@section('title', 'Seger & Nikmat - KantinTech')

@section('content')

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
    <section id="menu" class="py-20 bg-brand-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green mb-4">Menu Andalan</h2>
                <p class="text-gray-500">Kombinasi terbaik untuk istirahatmu.</p>
            </div>

            <!-- Wrapper untuk menengahkan Card -->
            <div class="max-w-4xl mx-auto">
                <!-- Grid 2 Kolom -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    
                    <!-- CARD 1: RISOLES -->
                    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 overflow-hidden group border border-brand-cream hover:border-brand-orange transition duration-300">
                        <div class="relative h-64 overflow-hidden">
                            <!-- Ganti src dengan lokasi risoles.png -->
                            <img src="{{ asset('img/risoles.png') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <span class="absolute top-4 left-4 bg-brand-cream text-brand-green font-bold px-3 py-1 rounded-full text-sm">
                                Best Seller
                            </span>
                        </div>
                        <div class="p-8 text-center">
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Risoles Mayo</h3>
                            <p class="text-gray-500 mb-4">Kulit renyah dengan isian smoked beef, telur, dan mayonaise lumer.</p>
                            <div class="flex justify-center items-center gap-4">
                                <span class="text-2xl font-bold text-brand-orange">Rp 3.000</span>
                                <button class="w-10 h-10 bg-brand-green text-white rounded-full flex items-center justify-center hover:bg-brand-orange transition shadow-lg">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 2: ES JERUK -->
                    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 overflow-hidden group border border-brand-cream hover:border-brand-orange transition duration-300">
                        <div class="relative h-64 overflow-hidden bg-orange-50 flex justify-center items-center">
                            <!-- Ganti src dengan lokasi es-jeruk.png -->
                            <!-- Menggunakan object-contain agar gelas terlihat utuh -->
                            <img src="{{ asset('img/esjeruk.png') }}" class="w-auto h-56 object-contain group-hover:scale-110 transition duration-500 drop-shadow-md">
                        </div>
                        <div class="p-8 text-center">
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Es Jeruk Peras</h3>
                            <p class="text-gray-500 mb-4">Jeruk murni pilihan dengan es batu kristal. Segar maksimal!</p>
                            <div class="flex justify-center items-center gap-4">
                                <span class="text-2xl font-bold text-brand-orange">Rp 5.000</span>
                                <button class="w-10 h-10 bg-brand-green text-white rounded-full flex items-center justify-center hover:bg-brand-orange transition shadow-lg">
                                    +
                                </button>
                                <form action="{{ route('checkout') }}" method="POST" class="mt-4">
           @csrf
           <!-- ID Produk Es Jeruk (Sesuaikan dengan database) -->
           <input type="hidden" name="product_id" value="2"> 
           <input type="hidden" name="quantity" value="1">
           
           <!-- Input Nama (Wajib sesuai spek "Beli tanpa Login") -->
           <input type="text" name="customer_name" placeholder="Nama Kamu..." required 
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-3 text-sm focus:ring-2 focus:ring-orange-400 outline-none">

           <button type="submit" class="w-full bg-brand-green text-white font-bold py-2 rounded-lg hover:bg-brand-orange transition">
               Beli Sekarang
           </button>
       </form>
                            </div>
                        </div>
                    </div>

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