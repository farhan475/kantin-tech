<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KantinTech')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Palet Warna dari Gambar Referensi Anda
                        'brand-orange': '#E67E22',  // Oren Utama
                        'brand-green': '#5D8233',   // Hijau Lumut (Secondary)
                        'brand-lime': '#94B468',    // Hijau Muda (Aksen)
                        'brand-cream': '#EAD8B1',   // Krem (Background)
                        'brand-white': '#FDFBF7',   // Putih Gading
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .scroll-smooth { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-brand-white text-gray-800 antialiased scroll-smooth">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>