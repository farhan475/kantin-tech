<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Zesty Mayo</title>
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
<body class="bg-brand-cream h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden mx-4 border-4 border-white">
        <!-- Header Hijau -->
        <div class="bg-white p-8 text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full bg-brand-orange/10"></div>
            <!-- Logo -->
            <img src="{{ asset('img/logokantin.png') }}" alt="Logo" class="h-16 mx-auto relative z-10 drop-shadow-md">
            <p class="text-gray-600 mt-2 relative z-10 text-sm">Silakan masuk untuk mengelola Zesty Mayo</p>
        </div>

        <!-- Form -->
        <div class="p-8">
            <form action="{{ url('/login') }}" method="POST">
                @csrf
                
                <!-- Email -->
                <div class="mb-5">
                    <label class="block text-gray-600 text-sm font-bold mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-brand-orange focus:ring-2 focus:ring-orange-200 outline-none transition" placeholder="admin@zestymayo.com" required autofocus>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label class="block text-gray-600 text-sm font-bold mb-2">Password</label>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-brand-orange focus:ring-2 focus:ring-orange-200 outline-none transition" placeholder="••••••••" required>
                </div>

                <!-- Button -->
                <button type="submit" class="w-full bg-brand-orange text-white font-bold py-3 rounded-xl hover:bg-orange-600 transition duration-300 shadow-lg shadow-orange-500/30 transform hover:-translate-y-1">
                    Masuk Dashboard
                </button>
            </form>
        </div>
        
        <div class="bg-gray-50 p-4 text-center text-xs text-gray-400">
            &copy; 2024 Zesty Mayo System
        </div>
    </div>

</body>
</html>