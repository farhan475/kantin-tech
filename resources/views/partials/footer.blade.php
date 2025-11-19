<footer class="bg-brand-green text-white pt-16 pb-8 border-t-8 border-brand-lime">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12 text-center md:text-left">
            
            <!-- Brand & Logo Footer -->
            <div class="flex flex-col items-center md:items-start">
                <!-- Container Putih agar logo terlihat jelas di background hijau -->
                <div class="bg-white p-3 rounded-xl inline-block mb-4 shadow-lg">
                    <img src="{{ asset('img/logokantin.png') }}" alt="Zesty Mayo Logo" class="h-16 w-auto">
                </div>
                
                <p class="text-brand-white/80 leading-relaxed mt-2">
                    Sensasi Risol Mayo lumer & <br>
                    Kesegaran Es Jeruk asli.
                </p>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="font-bold text-lg mb-4 text-brand-lime">Lokasi Kedai</h3>
                <p class="text-brand-white/80">Kantin SMKN 64 Jakarta</p>
                <p class="text-brand-white/80">Buka: 07.00 - 15.00 WIB</p>
            </div>

            <!-- Social -->
            <div>
                <h3 class="font-bold text-lg mb-4 text-brand-lime">Pesan Sekarang</h3>
                <div class="flex justify-center md:justify-start gap-4">
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-brand-orange transition">WA</a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-brand-orange transition">IG</a>
                </div>
            </div>
        </div>
        
        <div class="border-t border-brand-white/20 pt-8 text-center text-brand-white/60 text-sm">
            &copy; {{ date('Y') }} Zesty Mayo. All rights reserved.
        </div>
    </div>
</footer>