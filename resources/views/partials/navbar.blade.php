<nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm border-b border-brand-cream">
    <div class="container mx-auto px-6 py-3 flex justify-between items-center">
        
        <!-- LOGO BARU -->
        <a href="/" class="flex items-center">
            <!-- Pastikan file logokantin.png sudah ada di public/img/ -->
            <img src="{{ asset('img/logokantin.png') }}" alt="Zesty Mayo Logo" class="h-14 w-auto object-contain">
        </a>

        <!-- Menu Desktop -->
        <div class="hidden md:flex space-x-8 font-medium text-gray-600 items-center">
            <a href="#" class="hover:text-brand-orange transition">Beranda</a>
            <a href="#menu" class="hover:text-brand-orange transition">Menu Favorit</a>
            <a href="#about" class="hover:text-brand-orange transition">Tentang Kami</a>
        </div>

        <!-- Tombol Login -->
        <div>
            <a href="{{ route('login') }}" class="px-6 py-2 rounded-full border-2 border-brand-green text-brand-green font-bold hover:bg-brand-green hover:text-white transition duration-300">
                Masuk
            </a>
        </div>
    </div>
</nav>