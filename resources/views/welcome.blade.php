
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Presensi Digital - SMK Negeri 1 Purbalingga</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'Inter', sans-serif;
            padding-top: 72px;
        }

        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }

        section, footer, nav {
            max-width: 100vw;
        }

        #kontak {
            scroll-margin-top: 72px;
        }

        /* Animasi navbar */
        #mainNavbar {
            transition: padding 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
        }

        #mainNavbar.scrolled {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    @php
        $fmtPersen = fn($p) => rtrim(rtrim(number_format((float) $p, 1, ',', '.'), '0'), ',');
    @endphp

    <!-- Navbar -->
    <nav id="mainNavbar" class="fixed top-0 left-0 right-0 w-full bg-white border-b border-gray-100 px-6 lg:px-12 py-4 flex items-center justify-between z-50 shadow-sm">

        <div class="flex items-center gap-2">
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
            </svg>
            <span class="text-xl font-bold text-gray-900">Smega Learn</span>
        </div>

        <!-- Menu Desktop -->
        <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
            <a href="#" class="hover:text-blue-600 transition">Beranda</a>
            <a href="#profil" class="hover:text-blue-600 transition">Profil</a>
            <a href="#kehadiran" class="hover:text-blue-600 transition">Info Kehadiran</a>
            <a href="#informasi" class="hover:text-blue-600 transition">Informasi</a>
            <a href="#kontak" class="hover:text-blue-600 transition">Kontak</a>
        </div>

        <div class="flex items-center gap-3">
            <a href="/login" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full text-sm font-medium flex items-center gap-2 transition shadow-sm">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                <span class="hidden sm:inline">Login Presensi</span>
                <span class="sm:hidden">Login</span>
            </a>

            <!-- Hamburger -->
            <button id="navToggle" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition" onclick="toggleMobileNav()">
                <i class="fa-solid fa-bars text-lg" id="navIcon"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Nav Drawer -->
    <div id="mobileNav" class="hidden md:hidden fixed inset-0 z-40" onclick="closeMobileNav()">
        <div class="absolute inset-0 bg-black/50"></div>

        <div class="absolute top-0 right-0 w-72 h-full bg-white shadow-xl flex flex-col" onclick="event.stopPropagation()">

            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    </svg>
                    <span class="font-bold text-gray-900">Smega Learn</span>
                </div>

                <button onclick="closeMobileNav()" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <nav class="flex flex-col p-4 gap-1">
                <a href="#" onclick="closeMobileNav()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium text-sm">
                    <i class="fa-solid fa-house w-5 text-blue-500"></i> Beranda
                </a>

                <a href="#profil" onclick="closeMobileNav()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium text-sm">
                    <i class="fa-solid fa-school w-5 text-blue-500"></i> Profil Sekolah
                </a>

                <a href="#kehadiran" onclick="closeMobileNav()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium text-sm">
                    <i class="fa-solid fa-chart-bar w-5 text-blue-500"></i> Info Kehadiran
                </a>

                <a href="#informasi" onclick="closeMobileNav()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium text-sm">
                    <i class="fa-solid fa-bullhorn w-5 text-blue-500"></i> Informasi
                </a>

                <a href="#kontak" onclick="closeMobileNav()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium text-sm">
                    <i class="fa-solid fa-phone w-5 text-blue-500"></i> Kontak
                </a>
            </nav>

            <div class="mt-auto p-4 border-t border-gray-100">
                <a href="/login" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-xl font-medium flex items-center justify-center gap-2 transition text-sm">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Login Presensi
                </a>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

        <div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 leading-tight mb-4">
                Sistem Presensi Digital <br>
                <span class="text-blue-600">SMK Negeri 1<br>Purbalingga</span>
            </h1>

            <p class="text-base lg:text-lg text-gray-600 mb-8 max-w-lg leading-relaxed">
                Tingkatkan kedisiplinan dengan teknologi geolokasi dan deteksi wajah. Hadir tepat waktu, wujudkan masa depan yang gemilang.
            </p>

            <div class="flex flex-wrap items-center gap-4">
                <a href="/login" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full font-medium transition shadow-md">
                    Mulai Presensi
                </a>

                <a href="#profil" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-3 rounded-full font-medium transition shadow-sm">
                    Lihat Profil Sekolah
                </a>
            </div>
        </div>

        <div class="relative w-full h-[260px] sm:h-[400px] rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            <img src="{{ asset('images/hero.jpg') }}" alt="Sistem Presensi Digital SMEGA Learn"
                 class="w-full h-full object-cover" style="object-position: 20% center;">
        </div>
    </section>

    <!-- Ringkasan Kehadiran Publik -->
    <section id="kehadiran" class="bg-blue-600 py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">

            <div class="text-center mb-12">
                <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4">Ringkasan Kehadiran Hari Ini</h2>
                <p class="text-blue-100">
                    Transparansi kedisiplinan siswa SMK Negeri 1 Purbalingga - {{ \Carbon\Carbon::today()->format('d F Y') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">

                <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/20">
                    <i class="fa-solid fa-users text-3xl text-white mb-4"></i>
                    <h3 class="text-3xl sm:text-4xl font-bold text-white mb-2">
                        {{ $fmtPersen($stats['persentase_hadir'] ?? 0) }}%
                    </h3>
                    <p class="text-blue-100 font-medium">Siswa Hadir</p>
                    <p class="text-xs text-blue-200 mt-1">
                        {{ ($stats['hadir'] ?? 0) + ($stats['terlambat'] ?? 0) }} dari {{ $stats['total_students'] ?? 0 }} siswa
                    </p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/20">
                    <i class="fa-solid fa-clock text-3xl text-white mb-4"></i>
                    <h3 class="text-3xl sm:text-4xl font-bold text-white mb-2">
                        {{ $fmtPersen($stats['persentase_tepat_waktu'] ?? 0) }}%
                    </h3>
                    <p class="text-blue-100 font-medium">Hadir Tepat Waktu</p>
                    <p class="text-xs text-blue-200 mt-1">{{ $stats['hadir'] ?? 0 }} siswa</p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/20">
                    <i class="fa-solid fa-envelope-open-text text-3xl text-white mb-4"></i>
                    <h3 class="text-3xl sm:text-4xl font-bold text-white mb-2">
                        {{ $fmtPersen($stats['persentase_izin'] ?? 0) }}%
                    </h3>
                    <p class="text-blue-100 font-medium">Siswa Izin / Sakit</p>
                    <p class="text-xs text-blue-200 mt-1">{{ $stats['izin_sakit'] ?? 0 }} siswa</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Profil Sekolah -->
    <section id="profil" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

            <div class="w-full h-[260px] sm:h-[350px] rounded-2xl shadow-inner overflow-hidden">
                <img src="{{ asset('images/school.jpeg') }}" alt="Profil SMK Negeri 1 Purbalingga"
                     class="w-full h-full object-cover object-center">
            </div>

            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6">
                    Profil SMK Negeri 1 Purbalingga
                </h2>

                <p class="text-gray-600 leading-relaxed mb-6">
                    SMK Negeri 1 Purbalingga adalah lembaga pendidikan kejuruan terdepan yang berkomitmen mencetak lulusan kompeten, disiplin, dan siap kerja. Melalui inovasi teknologi seperti sistem presensi geolokasi ini, kami terus berupaya meningkatkan kualitas manajemen pendidikan.
                </p>

                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-check text-blue-600"></i> Akreditasi A
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-check text-blue-600"></i> Fasilitas Praktik Modern
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-check text-blue-600"></i> Terkoneksi dengan Industri
                    </li>
                </ul>
            </div>

        </div>
    </section>

    <!-- Informasi & Pengumuman -->
    <section id="informasi" class="bg-white py-20 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">

            <div class="text-center mb-16">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">
                    Informasi & Pengumuman
                </h2>
                <div class="w-16 h-1 bg-blue-600 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

                <!-- Informasi Kegiatan -->
                <div class="bg-slate-50 p-8 rounded-2xl border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                        <i class="fa-solid fa-calendar-days text-blue-600 text-2xl"></i>
                        Informasi Kegiatan
                    </h3>

                    <div class="space-y-4">
                        @forelse($activities ?? [] as $activity)

                        <div class="border-b border-gray-200 pb-4 group">
                            <button type="button"
                                onclick="openModal(this)"
                                data-title="{{ $activity->title }}"
                                data-date="{{ \Carbon\Carbon::parse($activity->activity_date)->format('d M Y') }}"
                                data-content="{{ $activity->content ?? $activity->description }}"
                                class="block w-full text-left hover:bg-white p-4 -mx-4 rounded-xl transition-all duration-200 hover:shadow-sm">

                                <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded">
                                    {{ \Carbon\Carbon::parse($activity->activity_date)->format('d M Y') }}
                                </span>

                                <h4 class="font-semibold text-gray-800 mt-3 group-hover:text-blue-600 transition-colors">
                                    {{ $activity->title }}
                                </h4>

                                <p class="text-sm text-gray-500 mt-2">
                                    {{ Str::limit($activity->content ?? $activity->description, 120) }}
                                </p>

                                <div class="mt-3 text-blue-600 text-sm font-medium flex items-center gap-1 group-hover:gap-2 transition-all">
                                    Lihat detail <i class="fa-solid fa-arrow-right text-xs"></i>
                                </div>
                            </button>
                        </div>

                        @empty
                        <p class="text-gray-500 text-sm italic">Belum ada informasi kegiatan.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Pengumuman -->
                <div class="bg-slate-50 p-8 rounded-2xl border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                        <i class="fa-solid fa-bullhorn text-blue-600 text-2xl"></i>
                        Pengumuman Sekolah
                    </h3>

                    <div class="space-y-4">
                        @forelse($announcements ?? [] as $announcement)

                        <div class="border-b border-gray-200 pb-4 last:border-0 last:pb-0 group">
                            <button type="button"
                                onclick="openModal(this)"
                                data-title="{{ $announcement->title }}"
                                data-date="{{ \Carbon\Carbon::parse($announcement->published_date)->format('d M Y') }}"
                                data-content="{{ $announcement->content }}"
                                class="block w-full text-left hover:bg-white p-4 -mx-4 rounded-xl transition-all duration-200 hover:shadow-sm">

                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">
                                        {{ $announcement->title }}
                                    </h4>

                                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded whitespace-nowrap ml-4">
                                        {{ \Carbon\Carbon::parse($announcement->published_date)->format('d M Y') }}
                                    </span>
                                </div>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ Str::limit($announcement->content, 120) }}
                                </p>

                                <div class="mt-3 text-blue-600 text-sm font-medium flex items-center gap-1 group-hover:gap-2 transition-all">
                                    Lihat detail <i class="fa-solid fa-arrow-right text-xs"></i>
                                </div>
                            </button>
                        </div>

                        @empty
                        <p class="text-gray-500 text-sm italic">Belum ada pengumuman.</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer / Kontak -->
    <footer id="kontak" class="bg-slate-900 text-gray-300 w-full">

        <!-- Main Footer Content -->
        <div class="w-full bg-gradient-to-br from-slate-800 to-slate-900 py-16">
            <div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 md:grid-cols-3 gap-12">

                <!-- Kolom 1 -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-blue-600 p-2 rounded-lg">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-xl font-bold text-white">Smega Learn</h3>
                            <p class="text-blue-400 text-xs">Sistem Presensi Digital</p>
                        </div>
                    </div>

                    <p class="text-gray-400 text-sm leading-relaxed mb-6">
                        Platform presensi siswa berbasis teknologi GPS dan selfie untuk SMK Negeri 1 Purbalingga. Meningkatkan kedisiplinan dan transparansi kehadiran dengan fitur real-time monitoring.
                    </p>
                </div>

                <!-- Kolom 2 -->
                <div>
                    <h4 class="text-white font-bold text-base mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-building text-blue-400"></i> Kontak Sekolah
                    </h4>

                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot mt-1 w-5 text-blue-400 flex-shrink-0"></i>
                            <span>Jl. Letjen S. Parman No.3, Purbalingga Lor, Purbalingga, Jawa Tengah 53312</span>
                        </li>

                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone w-5 text-blue-400 flex-shrink-0"></i>
                            <span>(0281) 891456</span>
                        </li>

                        <li class="flex items-center gap-3">
                            <i class="fa-regular fa-envelope w-5 text-blue-400 flex-shrink-0"></i>
                            <span>info@smkn1purbalingga.sch.id</span>
                        </li>

                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-globe w-5 text-blue-400 flex-shrink-0"></i>
                            <a href="#" class="hover:text-blue-400 transition">smkn1purbalingga.sch.id</a>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 3 -->
                <div>
                    <h4 class="text-white font-bold text-base mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-link text-blue-400"></i> Akses Cepat
                    </h4>

                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="/login" class="text-gray-400 hover:text-blue-400 transition flex items-center gap-3">
                                <i class="fa-solid fa-arrow-right-to-bracket w-5 text-blue-400"></i>
                                <span>Portal Presensi Siswa</span>
                            </a>
                        </li>

                        <li class="pt-3 border-t border-slate-700">
                            <a href="{{ route('panduan') }}" class="text-gray-400 hover:text-blue-400 transition flex items-center gap-3">
                                <i class="fa-solid fa-book w-5 text-blue-400"></i>
                                <span>Panduan Penggunaan</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="w-full bg-slate-950 border-t border-slate-800 py-6">
            <div class="max-w-7xl mx-auto px-6 lg:px-12">
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <p class="flex items-center gap-2">
                        <i class="fa-regular fa-copyright"></i>
                        <span>
                            {{ date('Y') }}
                            <strong class="text-gray-400">SMK Negeri 1 Purbalingga</strong>.
                            All rights reserved.
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modal Pengumuman & Kegiatan -->
    <div id="pengumumanModal" class="fixed inset-0 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300">

        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal()"></div>

        <div class="relative bg-white w-full max-w-2xl mx-4 rounded-2xl shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300" id="modalContent">

            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-slate-50">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-blue-600"></i>
                    Detail Informasi
                </h3>

                <button onclick="closeModal()" class="text-gray-400 hover:text-red-500 transition-colors p-2 rounded-lg hover:bg-red-50">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="p-6 md:p-8 max-h-[70vh] overflow-y-auto">
                <div class="mb-4">
                    <span id="modalDate" class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded">
                        Tanggal
                    </span>

                    <h2 id="modalTitle" class="text-2xl font-bold text-gray-900 mt-3 mb-4">
                        Judul
                    </h2>
                </div>

                <div id="modalBody" class="text-gray-600 leading-relaxed space-y-4 whitespace-pre-wrap">
                    <!-- Konten masuk sini -->
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-slate-50 flex justify-end">
                <button onclick="closeModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full text-sm font-medium transition shadow-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Script Modal -->
    <script>
        const modal = document.getElementById('pengumumanModal');
        const modalContentBox = document.getElementById('modalContent');
        const mTitle = document.getElementById('modalTitle');
        const mDate = document.getElementById('modalDate');
        const mBody = document.getElementById('modalBody');

        function openModal(element) {
            const title = element.getAttribute('data-title');
            const date = element.getAttribute('data-date');
            const content = element.getAttribute('data-content');

            mTitle.innerText = title;
            mDate.innerText = date;
            mBody.innerText = content;

            modal.classList.remove('hidden');

            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalContentBox.classList.remove('scale-95');
                modalContentBox.classList.add('scale-100');
            }, 10);

            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('opacity-0');
            modalContentBox.classList.remove('scale-100');
            modalContentBox.classList.add('scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }, 300);
        }
    </script>

    <!-- Script Navbar -->
    <script>
        function toggleMobileNav() {
            const nav = document.getElementById('mobileNav');
            const icon = document.getElementById('navIcon');

            if (nav.classList.contains('hidden')) {
                nav.classList.remove('hidden');
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-xmark');
                document.body.style.overflow = 'hidden';
            } else {
                closeMobileNav();
            }
        }

        function closeMobileNav() {
            const nav = document.getElementById('mobileNav');
            const icon = document.getElementById('navIcon');

            nav.classList.add('hidden');
            icon.classList.remove('fa-xmark');
            icon.classList.add('fa-bars');
            document.body.style.overflow = '';
        }

        // Tutup menu mobile saat layar berubah ke desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                closeMobileNav();
            }
        });

        // Efek navbar saat halaman di-scroll
        const mainNavbar = document.getElementById('mainNavbar');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                mainNavbar.classList.add('scrolled');
            } else {
                mainNavbar.classList.remove('scrolled');
            }
        });

        // Perbaikan navigasi tombol Kontak
        document.querySelectorAll('a[href="#kontak"]').forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault();

                closeMobileNav();

                const target = document.getElementById('kontak');

                if (target) {
                    history.pushState(null, '', '#kontak');

                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>

</body>
</html>
