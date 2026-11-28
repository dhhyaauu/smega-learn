<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Presensi - Smega Learn</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-blue-50 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4 md:p-8">

    <!-- Card Container -->
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
        
        <!-- Kolom Kiri (Aksen Biru) -->
        <div class="hidden md:flex md:w-1/2 bg-blue-600 p-12 relative flex-col justify-center overflow-hidden">
            <!-- Ornamen Lingkaran -->
            <div class="absolute -top-16 -left-16 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply opacity-50"></div>
            <div class="absolute -bottom-24 -right-12 w-80 h-80 bg-blue-500 rounded-full mix-blend-multiply opacity-50"></div>
            
            <div class="relative z-10">
                <h1 class="text-4xl font-extrabold text-white mb-2 tracking-wide">WELCOME</h1>
                <h2 class="text-lg text-blue-100 font-semibold mb-6 uppercase tracking-wider">Smega Learn</h2>
                <p class="text-blue-100 text-sm leading-relaxed max-w-sm">
                    Sistem Presensi Digital SMK Negeri 1 Purbalingga. Tingkatkan kedisiplinan dengan teknologi presensi geolokasi dan deteksi wajah terkini.
                </p>
            </div>
        </div>

        <!-- Kolom Kanan (Form Login) -->
        <div class="w-full md:w-1/2 p-8 md:p-14 lg:p-16 flex flex-col justify-center bg-white relative">
            
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Sign in</h2>
                <p class="text-sm text-gray-500">Silakan login untuk melanjutkan</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email Input -->
                <div>
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-user absolute left-4 text-gray-400"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                               class="w-full bg-slate-50 border border-slate-200 text-gray-900 text-sm rounded-xl focus:ring-blue-600 focus:border-blue-600 block pl-11 p-3.5 transition outline-none" 
                               placeholder="User Name / Email">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Password Input dengan Toggle SHOW -->
                <div>
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-lock absolute left-4 text-gray-400"></i>
                        <input id="password" type="password" name="password" required autocomplete="current-password" 
                               class="w-full bg-slate-50 border border-slate-200 text-gray-900 text-sm rounded-xl focus:ring-blue-600 focus:border-blue-600 block pl-11 pr-20 p-3.5 transition outline-none" 
                               placeholder="Password">
                        
                        <!-- Tombol Show Password -->
                        <button type="button" onclick="togglePassword()" class="absolute right-4 text-xs font-bold text-blue-600 hover:text-blue-800 tracking-wider">
                            SHOW
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between pt-2">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 w-4 h-4 cursor-pointer" name="remember">
                        <span class="ms-2 text-sm text-gray-600 select-none">Remember me</span>
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full text-white bg-[#1e3a8a] hover:bg-blue-900 focus:ring-4 focus:outline-none focus:ring-blue-300 font-bold rounded-xl text-sm px-5 py-4 text-center mt-4 transition shadow-lg shadow-blue-900/30">
                    Sign in
                </button>
            </form>

            <!-- Kembali ke Beranda -->
            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <a href="{{ url('/') }}" class="text-sm text-gray-500 hover:text-blue-600 transition font-medium inline-flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

    <!-- Script untuk fitur Show/Hide Password -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = event.currentTarget;
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = 'HIDE';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = 'SHOW';
            }
        }
    </script>
</body>
</html>