<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2563eb">
    <title>Panduan Penggunaan - Smega Learn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: clip; -webkit-text-size-adjust: 100%; }
        .no-scrollbar { scrollbar-width: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        .toc-link.is-active { color: #2563eb; background: #eff6ff; font-weight: 600; }
        @media (prefers-reduced-motion: reduce) { html.scroll-smooth { scroll-behavior: auto; } }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Navbar (tinggi tetap 64px supaya menu bagian bisa menempel pas di bawahnya) -->
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 min-w-0">
                <svg class="w-7 h-7 sm:w-8 sm:h-8 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                <span class="text-lg sm:text-xl font-bold text-gray-900 truncate">Smega Learn</span>
            </a>
            <div class="flex items-center gap-3 sm:gap-4 flex-shrink-0">
                <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition flex items-center gap-2" aria-label="Kembali ke beranda">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span class="hidden sm:inline">Beranda</span>
                </a>
                <a href="/login" class="bg-blue-600 hover:bg-blue-700 text-white px-3.5 sm:px-4 py-2 rounded-full text-sm font-medium flex items-center gap-2 transition shadow-sm whitespace-nowrap">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <span class="hidden sm:inline">Login Presensi</span>
                    <span class="sm:hidden">Login</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <header class="bg-blue-600 relative overflow-hidden">
        <div class="absolute -right-24 -top-24 w-80 h-80 rounded-full bg-blue-500/40"></div>
        <div class="absolute -left-16 -bottom-32 w-72 h-72 rounded-full bg-blue-700/40"></div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 pt-10 sm:pt-14 pb-24 sm:pb-28">
            <p class="text-blue-200 text-xs sm:text-sm font-medium mb-3">Smega Learn &middot; SMK Negeri 1 Purbalingga</p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-4 break-words">Panduan Penggunaan</h1>
            <p class="text-blue-100 text-sm sm:text-lg max-w-2xl leading-relaxed">
                Cara presensi lewat HP, aturan jam masuk dan pulang, serta cara mengajukan izin atau sakit.
            </p>
        </div>
    </header>

    <!-- Ringkasan jam (menumpuk di atas hero) -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 -mt-14 sm:-mt-16 relative z-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-5">
                <div class="flex items-center gap-1.5 sm:gap-2 text-green-600 text-xs sm:text-sm font-semibold mb-2"><i class="fa-solid fa-circle-check flex-shrink-0"></i> <span>Tepat waktu</span></div>
                <p class="text-2xl sm:text-3xl font-extrabold text-gray-900">{{ $jam["tepat"] }}</p>
                <p class="text-xs text-gray-500 mt-1">Absen masuk sebelum jam ini</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-5">
                <div class="flex items-center gap-1.5 sm:gap-2 text-orange-600 text-xs sm:text-sm font-semibold mb-2"><i class="fa-solid fa-door-closed flex-shrink-0"></i> <span>Batas masuk</span></div>
                <p class="text-2xl sm:text-3xl font-extrabold text-gray-900">{{ $jam["masuk_akhir"] }}</p>
                <p class="text-xs text-gray-500 mt-1">Lewat ini tidak bisa absen masuk</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-5">
                <div class="flex items-center gap-1.5 sm:gap-2 text-blue-600 text-xs sm:text-sm font-semibold mb-2"><i class="fa-solid fa-right-from-bracket flex-shrink-0"></i> <span>Absen pulang</span></div>
                <p class="text-2xl sm:text-3xl font-extrabold text-gray-900">{{ $jam["pulang"] }}</p>
                <p class="text-xs text-gray-500 mt-1">Mulai dibuka</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-5">
                <div class="flex items-center gap-1.5 sm:gap-2 text-slate-600 text-xs sm:text-sm font-semibold mb-2"><i class="fa-solid fa-hourglass-end flex-shrink-0"></i> <span>Batas pulang</span></div>
                <p class="text-2xl sm:text-3xl font-extrabold text-gray-900">{{ $jam["pulang_akhir"] }}</p>
                <p class="text-xs text-gray-500 mt-1">Absen pulang ditutup</p>
            </div>
        </div>
    </div>

    <!-- Menu bagian (menempel di bawah navbar) -->
    <div class="sticky top-16 z-40 bg-slate-50/95 backdrop-blur border-b border-gray-200 mt-8 sm:mt-10">
        <nav id="toc" class="relative max-w-5xl mx-auto px-4 sm:px-6 py-2 flex gap-1 overflow-x-auto no-scrollbar text-sm" aria-label="Daftar isi">
            <a href="#persiapan" class="toc-link whitespace-nowrap px-3.5 sm:px-4 py-2 rounded-full text-gray-600 hover:bg-white transition">Sebelum mulai</a>
            <a href="#presensi" class="toc-link whitespace-nowrap px-3.5 sm:px-4 py-2 rounded-full text-gray-600 hover:bg-white transition">Cara presensi</a>
            <a href="#aturan" class="toc-link whitespace-nowrap px-3.5 sm:px-4 py-2 rounded-full text-gray-600 hover:bg-white transition">Aturan jam</a>
            <a href="#izin" class="toc-link whitespace-nowrap px-3.5 sm:px-4 py-2 rounded-full text-gray-600 hover:bg-white transition">Izin dan sakit</a>
            <a href="#faq" class="toc-link whitespace-nowrap px-3.5 sm:px-4 py-2 rounded-full text-gray-600 hover:bg-white transition">Kendala umum</a>
            <a href="#bantuan" class="toc-link whitespace-nowrap px-3.5 sm:px-4 py-2 rounded-full text-gray-600 hover:bg-white transition">Bantuan</a>
        </nav>
    </div>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 pt-10 sm:pt-12 pb-16 sm:pb-20 space-y-14 sm:space-y-20">

        <!-- Sebelum mulai -->
        <section id="persiapan" class="scroll-mt-32">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Sebelum mulai</h2>
            <p class="text-sm sm:text-base text-gray-600 mb-5 sm:mb-6">Pastikan empat hal ini siap supaya presensi tidak gagal.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-5 flex gap-4">
                    <div class="bg-blue-50 text-blue-600 w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-mobile-screen-button text-lg"></i></div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-900">HP dengan internet</h3>
                        <p class="text-sm text-gray-500 mt-1 leading-relaxed">Buka Smega Learn lewat browser HP dan login dengan akun siswa.</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-5 flex gap-4">
                    <div class="bg-blue-50 text-blue-600 w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-location-crosshairs text-lg"></i></div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-900">GPS aktif</h3>
                        <p class="text-sm text-gray-500 mt-1 leading-relaxed">Nyalakan lokasi dengan akurasi tinggi dan izinkan browser membacanya.</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-5 flex gap-4">
                    <div class="bg-blue-50 text-blue-600 w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-camera text-lg"></i></div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-900">Kamera diizinkan</h3>
                        <p class="text-sm text-gray-500 mt-1 leading-relaxed">Presensi memakai foto selfie, jadi izinkan akses kamera.</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-5 flex gap-4">
                    <div class="bg-blue-50 text-blue-600 w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-school text-lg"></i></div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-900">Berada di sekolah</h3>
                        <p class="text-sm text-gray-500 mt-1 leading-relaxed">Presensi hanya bisa dilakukan di area sekolah. Hari Sabtu libur.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cara presensi -->
        <section id="presensi" class="scroll-mt-32">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Cara presensi</h2>
            <p class="text-sm sm:text-base text-gray-600 mb-5 sm:mb-6">Presensi dilakukan dua kali sehari: saat datang dan saat pulang.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                <!-- Masuk -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                    <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-3">
                        <span class="bg-green-50 text-green-600 w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-right-to-bracket"></i></span>
                        Absen masuk
                    </h3>
                    <ol class="relative border-l-2 border-blue-100 ml-4 space-y-6">
                        <li class="pl-7 sm:pl-8 relative">
                            <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white">1</span>
                            <p class="font-semibold text-gray-900 text-sm">Login</p>
                            <p class="text-sm text-gray-500 mt-0.5">Tekan Login Presensi, masuk dengan akun siswa.</p>
                        </li>
                        <li class="pl-7 sm:pl-8 relative">
                            <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white">2</span>
                            <p class="font-semibold text-gray-900 text-sm">Buka menu Presensi</p>
                            <p class="text-sm text-gray-500 mt-0.5">Izinkan akses lokasi dan kamera jika diminta.</p>
                        </li>
                        <li class="pl-7 sm:pl-8 relative">
                            <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white">3</span>
                            <p class="font-semibold text-gray-900 text-sm">Tunggu lokasi terdeteksi</p>
                            <p class="text-sm text-gray-500 mt-0.5">Pastikan kamu terbaca berada di area sekolah.</p>
                        </li>
                        <li class="pl-7 sm:pl-8 relative">
                            <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white">4</span>
                            <p class="font-semibold text-gray-900 text-sm">Ambil selfie</p>
                            <p class="text-sm text-gray-500 mt-0.5">Wajah terlihat jelas, tidak tertutup masker atau topi.</p>
                        </li>
                        <li class="pl-7 sm:pl-8 relative">
                            <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-green-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white"><i class="fa-solid fa-check text-xs"></i></span>
                            <p class="font-semibold text-gray-900 text-sm">Kirim absen masuk</p>
                            <p class="text-sm text-gray-500 mt-0.5">Status tepat waktu atau terlambat langsung muncul.</p>
                        </li>
                    </ol>
                    <div class="mt-6 bg-amber-50 text-amber-800 text-xs sm:text-sm rounded-xl p-3 leading-relaxed flex gap-2">
                        <i class="fa-solid fa-circle-info mt-0.5 flex-shrink-0"></i>
                        <span>Absen masuk dibuka sampai pukul {{ $jam["masuk_akhir"] }}. Lewat jam itu kamu tidak bisa absen masuk lagi.</span>
                    </div>
                </div>

                <!-- Pulang -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                    <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-3">
                        <span class="bg-blue-50 text-blue-600 w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-right-from-bracket"></i></span>
                        Absen pulang
                    </h3>
                    <ol class="relative border-l-2 border-blue-100 ml-4 space-y-6">
                        <li class="pl-7 sm:pl-8 relative">
                            <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white">1</span>
                            <p class="font-semibold text-gray-900 text-sm">Tunggu pukul {{ $jam["pulang"] }}</p>
                            <p class="text-sm text-gray-500 mt-0.5">Absen pulang baru dibuka mulai jam ini.</p>
                        </li>
                        <li class="pl-7 sm:pl-8 relative">
                            <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white">2</span>
                            <p class="font-semibold text-gray-900 text-sm">Buka menu Presensi</p>
                            <p class="text-sm text-gray-500 mt-0.5">GPS aktif dan kamu masih di area sekolah.</p>
                        </li>
                        <li class="pl-7 sm:pl-8 relative">
                            <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white">3</span>
                            <p class="font-semibold text-gray-900 text-sm">Ambil selfie</p>
                            <p class="text-sm text-gray-500 mt-0.5">Sama seperti saat absen masuk.</p>
                        </li>
                        <li class="pl-7 sm:pl-8 relative">
                            <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-green-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white"><i class="fa-solid fa-check text-xs"></i></span>
                            <p class="font-semibold text-gray-900 text-sm">Kirim absen pulang</p>
                            <p class="text-sm text-gray-500 mt-0.5">Lakukan sebelum pukul {{ $jam["pulang_akhir"] }}.</p>
                        </li>
                    </ol>
                    <div class="mt-6 bg-blue-50 text-blue-800 text-xs sm:text-sm rounded-xl p-3 leading-relaxed flex gap-2">
                        <i class="fa-solid fa-circle-info mt-0.5 flex-shrink-0"></i>
                        <span>Mulai pukul {{ $jam["pulang"] }} tombol presensi otomatis menjadi Absen Pulang, termasuk kalau kamu belum absen masuk.</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Aturan jam -->
        <section id="aturan" class="scroll-mt-32">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Aturan jam presensi</h2>
            <p class="text-sm sm:text-base text-gray-600 mb-6 sm:mb-8">Status kehadiranmu ditentukan dari jam saat kamu menekan tombol absen.</p>

            <!-- Garis waktu satu hari -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-8 mb-5 sm:mb-6">
                <ol class="relative border-l-2 border-gray-200 ml-2 sm:ml-3 space-y-7 sm:space-y-8">
                    <li class="pl-6 sm:pl-8 relative">
                        <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-green-500 ring-4 ring-white"></span>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="font-bold text-gray-900">Sebelum {{ $jam["tepat"] }}</span>
                            <span class="bg-green-50 text-green-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">Tepat waktu</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Absen masuk sebelum atau tepat pukul {{ $jam["tepat"] }} dihitung hadir tepat waktu.</p>
                    </li>
                    <li class="pl-6 sm:pl-8 relative">
                        <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-amber-500 ring-4 ring-white"></span>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="font-bold text-gray-900">{{ $jam["tepat"] }} sampai {{ $jam["masuk_akhir"] }}</span>
                            <span class="bg-amber-50 text-amber-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">Terlambat</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Kamu masih bisa absen masuk sampai pukul {{ $jam["masuk_akhir"] }}, tetapi statusnya tercatat terlambat.</p>
                    </li>
                    <li class="pl-6 sm:pl-8 relative">
                        <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-orange-500 ring-4 ring-white"></span>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="font-bold text-gray-900">Lewat {{ $jam["masuk_akhir"] }}</span>
                            <span class="bg-orange-50 text-orange-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">Tidak absen masuk</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Absen masuk ditutup. Kamu tercatat tidak absen masuk, tetapi masih bisa absen pulang mulai pukul {{ $jam["pulang"] }}.</p>
                    </li>
                    <li class="pl-6 sm:pl-8 relative">
                        <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-blue-500 ring-4 ring-white"></span>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="font-bold text-gray-900">{{ $jam["pulang"] }}</span>
                            <span class="bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">Absen pulang dibuka</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Mulai jam ini tombol presensi menjadi Absen Pulang, termasuk untuk yang belum absen masuk.</p>
                    </li>
                    <li class="pl-6 sm:pl-8 relative">
                        <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-slate-500 ring-4 ring-white"></span>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="font-bold text-gray-900">{{ $jam["pulang_akhir"] }}</span>
                            <span class="bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">Batas absen pulang</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Lewat jam ini presensi ditutup. Yang sudah absen masuk tetapi tidak absen pulang tercatat tidak absen pulang.</p>
                    </li>
                    <li class="pl-6 sm:pl-8 relative">
                        <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-red-500 ring-4 ring-white"></span>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="font-bold text-gray-900">Lewat {{ $jam["pulang_akhir"] }}</span>
                            <span class="bg-red-50 text-red-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">Alpa</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Tidak absen masuk dan tidak absen pulang, serta tidak ada izin, dihitung alpa.</p>
                    </li>
                </ol>
            </div>

            <!-- Tabel ringkas: di HP tiap baris menjadi kartu bertumpuk, di layar lebar jadi tabel biasa -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <table class="block sm:table w-full text-sm text-left">
                    <thead class="hidden sm:table-header-group bg-slate-50 text-gray-700">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Ketentuan</th>
                        </tr>
                    </thead>
                    <tbody class="block sm:table-row-group divide-y divide-gray-100 text-gray-600">
                        <tr class="flex flex-col gap-1.5 sm:table-row p-4 sm:p-0">
                            <td class="block sm:table-cell sm:px-5 sm:py-4"><span class="inline-block bg-green-50 text-green-700 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap">Tepat waktu</span></td>
                            <td class="block sm:table-cell sm:px-5 sm:py-4">Absen masuk sebelum atau tepat pukul {{ $jam["tepat"] }}</td>
                        </tr>
                        <tr class="flex flex-col gap-1.5 sm:table-row p-4 sm:p-0">
                            <td class="block sm:table-cell sm:px-5 sm:py-4"><span class="inline-block bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap">Terlambat</span></td>
                            <td class="block sm:table-cell sm:px-5 sm:py-4">Absen masuk setelah pukul {{ $jam["tepat"] }} sampai pukul {{ $jam["masuk_akhir"] }}</td>
                        </tr>
                        <tr class="flex flex-col gap-1.5 sm:table-row p-4 sm:p-0">
                            <td class="block sm:table-cell sm:px-5 sm:py-4"><span class="inline-block bg-orange-50 text-orange-700 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap">Tidak absen masuk</span></td>
                            <td class="block sm:table-cell sm:px-5 sm:py-4">Belum absen masuk sampai lewat pukul {{ $jam["masuk_akhir"] }}</td>
                        </tr>
                        <tr class="flex flex-col gap-1.5 sm:table-row p-4 sm:p-0">
                            <td class="block sm:table-cell sm:px-5 sm:py-4"><span class="inline-block bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap">Sudah pulang</span></td>
                            <td class="block sm:table-cell sm:px-5 sm:py-4">Absen pulang antara pukul {{ $jam["pulang"] }} dan {{ $jam["pulang_akhir"] }}</td>
                        </tr>
                        <tr class="flex flex-col gap-1.5 sm:table-row p-4 sm:p-0">
                            <td class="block sm:table-cell sm:px-5 sm:py-4"><span class="inline-block bg-slate-100 text-slate-700 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap">Tidak absen pulang</span></td>
                            <td class="block sm:table-cell sm:px-5 sm:py-4">Sudah absen masuk, tetapi tidak absen pulang sampai lewat pukul {{ $jam["pulang_akhir"] }}</td>
                        </tr>
                        <tr class="flex flex-col gap-1.5 sm:table-row p-4 sm:p-0">
                            <td class="block sm:table-cell sm:px-5 sm:py-4"><span class="inline-block bg-red-50 text-red-700 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap">Alpa</span></td>
                            <td class="block sm:table-cell sm:px-5 sm:py-4">Tidak absen masuk dan tidak absen pulang, serta tidak mengajukan izin</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Izin & sakit -->
        <section id="izin" class="scroll-mt-32">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Izin dan sakit</h2>
            <p class="text-sm sm:text-base text-gray-600 mb-5 sm:mb-6">Kalau tidak bisa masuk, ajukan izin lewat aplikasi supaya tidak dihitung alpa.</p>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                <ol class="relative border-l-2 border-blue-100 ml-4 space-y-6">
                    <li class="pl-7 sm:pl-8 relative">
                        <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white">1</span>
                        <p class="font-semibold text-gray-900 text-sm">Buka form izin di menu Presensi</p>
                        <p class="text-sm text-gray-500 mt-0.5">Pilih jenis pengajuan: izin atau sakit.</p>
                    </li>
                    <li class="pl-7 sm:pl-8 relative">
                        <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white">2</span>
                        <p class="font-semibold text-gray-900 text-sm">Isi tanggal dan alasan</p>
                        <p class="text-sm text-gray-500 mt-0.5">Tanggal mulai, tanggal selesai, dan alasan minimal 5 karakter.</p>
                    </li>
                    <li class="pl-7 sm:pl-8 relative">
                        <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white">3</span>
                        <p class="font-semibold text-gray-900 text-sm">Lampirkan bukti</p>
                        <p class="text-sm text-gray-500 mt-0.5">Surat dokter atau surat orang tua. Format JPG, PNG, atau PDF, maksimal 2 MB.</p>
                    </li>
                    <li class="pl-7 sm:pl-8 relative">
                        <span class="absolute -left-[17px] top-0 w-8 h-8 rounded-full bg-green-600 text-white text-sm font-bold flex items-center justify-center ring-4 ring-white"><i class="fa-solid fa-check text-xs"></i></span>
                        <p class="font-semibold text-gray-900 text-sm">Kirim dan tunggu persetujuan</p>
                        <p class="text-sm text-gray-500 mt-0.5">Guru BK akan menyetujui atau menolak. Statusnya bisa dilihat di menu Riwayat.</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- FAQ -->
        <section id="faq" class="scroll-mt-32">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-5 sm:mb-6">Kendala umum</h2>
            <div class="space-y-3">
                <details class="bg-white rounded-xl border border-gray-100 shadow-sm group">
                    <summary class="p-4 sm:p-5 text-sm sm:text-base font-medium text-gray-800 cursor-pointer flex justify-between items-center gap-4">
                        <span>Muncul pesan "Akurasi GPS terlalu rendah"</span>
                        <i class="fa-solid fa-chevron-down text-xs text-gray-400 flex-shrink-0 group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-gray-600 leading-relaxed">Aktifkan GPS dengan mode akurasi tinggi, pindah ke tempat terbuka atau dekat jendela, tunggu beberapa detik, lalu coba lagi.</p>
                </details>
                <details class="bg-white rounded-xl border border-gray-100 shadow-sm group">
                    <summary class="p-4 sm:p-5 text-sm sm:text-base font-medium text-gray-800 cursor-pointer flex justify-between items-center gap-4">
                        <span>Muncul pesan "Anda berada di luar area sekolah"</span>
                        <i class="fa-solid fa-chevron-down text-xs text-gray-400 flex-shrink-0 group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-gray-600 leading-relaxed">Presensi hanya bisa dilakukan di lingkungan sekolah. Pastikan kamu sudah di dalam area sekolah, muat ulang halaman, lalu coba lagi.</p>
                </details>
                <details class="bg-white rounded-xl border border-gray-100 shadow-sm group">
                    <summary class="p-4 sm:p-5 text-sm sm:text-base font-medium text-gray-800 cursor-pointer flex justify-between items-center gap-4">
                        <span>Kamera tidak mau menyala</span>
                        <i class="fa-solid fa-chevron-down text-xs text-gray-400 flex-shrink-0 group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-gray-600 leading-relaxed">Buka pengaturan browser, izinkan akses kamera untuk situs ini, lalu muat ulang halaman.</p>
                </details>
                <details class="bg-white rounded-xl border border-gray-100 shadow-sm group">
                    <summary class="p-4 sm:p-5 text-sm sm:text-base font-medium text-gray-800 cursor-pointer flex justify-between items-center gap-4">
                        <span>Saya datang lewat pukul {{ $jam["masuk_akhir"] }}, apakah masih bisa absen masuk?</span>
                        <i class="fa-solid fa-chevron-down text-xs text-gray-400 flex-shrink-0 group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-gray-600 leading-relaxed">Tidak. Absen masuk ditutup pukul {{ $jam["masuk_akhir"] }} dan statusmu tercatat tidak absen masuk. Kamu tetap bisa absen pulang mulai pukul {{ $jam["pulang"] }} supaya tidak dihitung alpa. Kalau ada alasan khusus, hubungi Guru BK.</p>
                </details>
                <details class="bg-white rounded-xl border border-gray-100 shadow-sm group">
                    <summary class="p-4 sm:p-5 text-sm sm:text-base font-medium text-gray-800 cursor-pointer flex justify-between items-center gap-4">
                        <span>Kenapa tombolnya langsung berubah jadi Absen Pulang?</span>
                        <i class="fa-solid fa-chevron-down text-xs text-gray-400 flex-shrink-0 group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-gray-600 leading-relaxed">Mulai pukul {{ $jam["pulang"] }}, presensi otomatis menjadi Absen Pulang. Tombol akan berganti sendiri tanpa perlu memuat ulang halaman.</p>
                </details>
                <details class="bg-white rounded-xl border border-gray-100 shadow-sm group">
                    <summary class="p-4 sm:p-5 text-sm sm:text-base font-medium text-gray-800 cursor-pointer flex justify-between items-center gap-4">
                        <span>Saya lupa absen pulang</span>
                        <i class="fa-solid fa-chevron-down text-xs text-gray-400 flex-shrink-0 group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-gray-600 leading-relaxed">Absen pulang ditutup pukul {{ $jam["pulang_akhir"] }}. Setelah itu statusmu tercatat tidak absen pulang. Hubungi Guru BK jika ada alasan khusus.</p>
                </details>
                <details class="bg-white rounded-xl border border-gray-100 shadow-sm group">
                    <summary class="p-4 sm:p-5 text-sm sm:text-base font-medium text-gray-800 cursor-pointer flex justify-between items-center gap-4">
                        <span>Saya sudah absen tapi statusnya terlambat</span>
                        <i class="fa-solid fa-chevron-down text-xs text-gray-400 flex-shrink-0 group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-gray-600 leading-relaxed">Status ditentukan dari jam saat tombol ditekan. Absen setelah pukul {{ $jam["tepat"] }} otomatis tercatat terlambat, meskipun kamu sudah berada di sekolah sebelumnya.</p>
                </details>
            </div>
        </section>

        <!-- Bantuan -->
        <section id="bantuan" class="scroll-mt-32">
            <div class="bg-blue-600 rounded-2xl p-6 sm:p-10 relative overflow-hidden">
                <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-blue-500/40"></div>
                <div class="relative">
                    <h2 class="text-xl sm:text-2xl font-bold text-white mb-2">Masih ada kendala?</h2>
                    <p class="text-sm sm:text-base text-blue-100 mb-6 max-w-lg">Hubungi Guru BK atau tata usaha sekolah, atau kirim pertanyaanmu lewat kontak berikut.</p>
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-6 text-sm text-white">
                        <span class="flex items-center gap-2"><i class="fa-solid fa-phone flex-shrink-0"></i> (0281) 891456</span>
                        <span class="flex items-center gap-2 min-w-0"><i class="fa-regular fa-envelope flex-shrink-0"></i> <span class="break-all">info@smkn1purbalingga.sch.id</span></span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Tandai item daftar isi sesuai bagian yang sedang dibaca,
        // lalu geser menu horizontal supaya item aktif selalu kelihatan di HP
        const toc = document.getElementById('toc');
        const tocLinks = document.querySelectorAll('.toc-link');
        const sections = [...tocLinks].map(a => document.querySelector(a.getAttribute('href'))).filter(Boolean);

        const spy = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                tocLinks.forEach(a => {
                    const active = a.getAttribute('href') === '#' + entry.target.id;
                    a.classList.toggle('is-active', active);
                    if (active) {
                        const left = a.offsetLeft - (toc.clientWidth - a.offsetWidth) / 2;
                        toc.scrollTo({ left: Math.max(0, left), behavior: 'smooth' });
                    }
                });
            });
        }, { rootMargin: '-30% 0px -60% 0px' });

        sections.forEach(s => spy.observe(s));
    </script>
</body>
</html>