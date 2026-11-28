<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Beranda | SMEGA Learn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',Arial,sans-serif; background:#f3f7ff; color:#26364d; }
        a { text-decoration:none; }

        /* ── SIDEBAR DESKTOP ── */
        .sidebar { width:240px; height:100vh; position:fixed; top:0; left:0; background:linear-gradient(160deg,#3478f6,#2147b8); padding:24px 14px; color:white; display:flex; flex-direction:column; overflow-y:auto; z-index:100; }
        .sb-brand { display:flex; align-items:center; gap:11px; margin-bottom:28px; padding:0 6px; }
        .sb-brand-icon { background:white; color:#2860d8; width:38px; height:38px; border-radius:10px; display:grid; place-items:center; font-size:17px; flex-shrink:0; }
        .sb-brand-name { font-size:14px; font-weight:700; margin-bottom:2px; }
        .sb-brand-sub  { color:#d9e6ff; font-size:10px; }
        .sb-menu-title { color:#c5d8ff; font-size:10px; letter-spacing:1.4px; margin:0 8px 10px; text-transform:uppercase; }
        .sb-menu { display:flex; align-items:center; gap:10px; color:#e1eaff; padding:11px 12px; border-radius:9px; font-size:12px; margin-bottom:4px; transition:.15s; }
        .sb-menu i { width:16px; text-align:center; }
        .sb-menu:hover { background:rgba(255,255,255,.13); }
        .sb-menu.active { background:white; color:#2860d8; font-weight:700; }
        .sb-footer { margin-top:auto; padding:12px; border-radius:10px; background:rgba(255,255,255,.12); font-size:11px; line-height:1.7; }

        /* ── BOTTOM NAV MOBILE ── */
        .bottom-nav { display:none; position:fixed; bottom:0; left:0; right:0; z-index:200; background:white; border-top:1px solid #e5edf8; box-shadow:0 -2px 10px rgba(0,0,0,.08); height:60px; }
        .bottom-nav a { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:3px; color:#8492a6; font-size:10px; padding:6px 0; transition:color .15s; }
        .bottom-nav a i { font-size:18px; }
        .bottom-nav a.active { color:#3478f6; }

        /* ── MAIN ── */
        .main { margin-left:240px; min-height:100vh; }

        /* ── HERO ── */
        .hero { background:linear-gradient(135deg,#3478f6 0%,#2147b8 100%); padding:18px 16px 16px; color:white; }
        .hero-top { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px; }
        .hero-left { display:flex; align-items:center; gap:11px; }
        .hero-avatar { width:42px; height:42px; border-radius:12px; background:rgba(255,255,255,.25); display:grid; place-items:center; font-size:15px; font-weight:700; flex-shrink:0; }
        .hero-greeting { font-size:10px; color:#c5daff; margin-bottom:2px; text-transform:uppercase; letter-spacing:.5px; }
        .hero-name { font-size:15px; font-weight:700; line-height:1.2; }
        .hero-info { font-size:10px; color:#c5daff; margin-top:2px; }
        .hero-btn { width:34px; height:34px; border-radius:9px; background:rgba(255,255,255,.2); display:grid; place-items:center; color:white; font-size:14px; border:1px solid rgba(255,255,255,.25); cursor:pointer; }
        .hero-meta { display:flex; align-items:center; flex-wrap:wrap; gap:6px; }
        .hero-tag { display:inline-flex; align-items:center; gap:4px; background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.2); border-radius:6px; padding:4px 9px; font-size:10px; color:white; }
        .hero-kelas { background:#fbbf24; color:#1f2937; border-radius:6px; padding:4px 10px; font-size:10px; font-weight:700; }

        /* ── CONTENT ── */
        .content { padding:14px 16px; background:#f3f7ff; }

        /* ── TATA LETAK: satu kolom di HP, dua kolom di layar lebar ──
           Kolom kiri  : aksi & status pribadi (presensi, statistik, menu cepat)
           Kolom kanan : informasi (agenda, pengumuman) */
        .dash-grid { display:grid; grid-template-columns:minmax(0,1fr); gap:14px; }
        .dash-col  { display:flex; flex-direction:column; gap:14px; min-width:0; }

        /* ── BANNER (libur / daring) ── */
        .banner { border-radius:11px; padding:11px 13px; font-size:11px; margin-bottom:14px; display:flex; gap:8px; align-items:flex-start; line-height:1.5; }
        .banner i { margin-top:2px; flex-shrink:0; }
        .banner-libur  { background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; }
        .banner-daring { background:#ede9fe; color:#5b21b6; border:1px solid #ddd6fe; }

        /* ── PRESENSI HARI INI (+ tombol aksi) ── */
        .today-card { background:white; border-radius:14px; padding:16px; box-shadow:0 2px 10px rgba(0,0,0,.06); }
        .today-head { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:4px 10px; margin-bottom:12px; }
        .today-title { font-size:13px; font-weight:700; }
        .today-date  { font-size:11px; color:#8492a6; }
        .today-row  { display:flex; gap:10px; }
        .today-item { flex:1; background:#f7f9fd; border-radius:10px; padding:12px 10px; text-align:center; }
        .today-lbl  { font-size:10px; color:#8492a6; margin-bottom:4px; }
        .today-val  { font-size:18px; font-weight:700; }
        .today-st   { font-size:10px; margin-top:3px; }
        .st-ok   { color:#16a34a; }
        .st-late { color:#d97706; }
        .st-no   { color:#94a3b8; }
        .cta { display:flex; align-items:center; justify-content:center; gap:8px; margin-top:12px; padding:12px 14px; border-radius:11px; font-size:13px; font-weight:700; }
        .cta-go   { background:#3478f6; color:#fff; box-shadow:0 4px 12px rgba(52,120,246,.28); transition:.15s; }
        .cta-go:hover { background:#2563eb; }
        .cta-done { background:#dcfce7; color:#166534; }
        .cta-off  { background:#f1f5f9; color:#64748b; font-weight:600; font-size:12px; }

        /* ── STATISTIK ── */
        .stat-cards { background:white; border-radius:14px; padding:14px 8px; display:grid; grid-template-columns:repeat(4,1fr); box-shadow:0 2px 10px rgba(0,0,0,.06); }
        .stat-item { text-align:center; padding:4px 6px; }
        .stat-item:not(:last-child) { border-right:1px solid #f0f4fb; }
        .stat-num { font-size:22px; font-weight:700; line-height:1; margin-bottom:4px; }
        .stat-label { font-size:9px; color:#8492a6; font-weight:600; text-transform:uppercase; }
        .c-yellow { color:#d97706; }
        .c-blue   { color:#3478f6; }
        .c-purple { color:#7c3aed; }
        .c-red    { color:#dc2626; }

        /* ── JUDUL BAGIAN ── */
        .sec-title { font-size:11px; font-weight:700; color:#8492a6; text-transform:uppercase; letter-spacing:.7px; margin-bottom:9px; }

        /* ── MENU CEPAT (kecil) ── */
        .qa-row { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; }
        .qa { background:white; border-radius:12px; padding:13px 8px; display:flex; flex-direction:column; align-items:center; gap:8px; text-align:center; box-shadow:0 1px 6px rgba(0,0,0,.05); transition:.15s; }
        .qa:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(0,0,0,.08); }
        .qa-ic { width:38px; height:38px; border-radius:11px; display:grid; place-items:center; font-size:16px; }
        .i-green  { background:#dcfce7; color:#16a34a; }
        .i-blue   { background:#dbeafe; color:#2563eb; }
        .i-purple { background:#ede9fe; color:#7c3aed; }
        .qa-title { font-size:11px; font-weight:700; color:#1e293b; }

        /* ── KARTU DAFTAR (agenda & pengumuman) ── */
        .card { background:white; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,.06); overflow:hidden; }
        .card-head { display:flex; justify-content:space-between; align-items:center; padding:13px 16px; border-bottom:1px solid #f0f4fb; }
        .card-title { font-size:13px; font-weight:700; color:#1e293b; display:flex; align-items:center; gap:7px; }
        .card-link { font-size:11px; font-weight:600; color:#3478f6; white-space:nowrap; }
        .row-item { display:flex; align-items:center; gap:12px; padding:11px 16px; }
        .row-item + .row-item { border-top:1px solid #f0f4fb; }

        .agenda-date { width:40px; height:44px; border-radius:10px; display:flex; flex-direction:column; align-items:center; justify-content:center; flex-shrink:0; }
        .agenda-date b { font-size:16px; line-height:1; }
        .agenda-date span { font-size:9px; text-transform:uppercase; margin-top:2px; font-weight:600; }
        .ad-libur    { background:#fee2e2; color:#b91c1c; }
        .ad-ujian    { background:#ffedd5; color:#c2410c; }
        .ad-daring   { background:#ede9fe; color:#6d28d9; }
        .ad-kegiatan { background:#dbeafe; color:#1d4ed8; }
        .row-body { flex:1; min-width:0; }
        .row-title { font-size:12px; font-weight:600; color:#1e293b; line-height:1.4; margin-bottom:3px; word-break:break-word; }
        .row-meta { display:flex; align-items:center; gap:7px; flex-wrap:wrap; }
        .badge { display:inline-block; font-size:9px; font-weight:700; padding:2px 8px; border-radius:20px; text-transform:uppercase; }
        .b-libur { background:#fee2e2; color:#b91c1c; } .b-ujian { background:#ffedd5; color:#c2410c; } .b-kegiatan { background:#dbeafe; color:#1d4ed8; } .b-daring { background:#ede9fe; color:#6d28d9; }
        .row-when { font-size:10px; color:#8492a6; }

        .ann-ic    { width:36px; height:36px; border-radius:10px; background:#fef3c7; display:grid; place-items:center; font-size:15px; flex-shrink:0; align-self:flex-start; }
        .ann-badge { font-size:9px; font-weight:700; color:#d97706; text-transform:uppercase; margin-bottom:2px; }
        .ann-date  { font-size:10px; color:#8492a6; }
        .empty { text-align:center; padding:24px 16px; color:#8492a6; font-size:11px; }
        .empty i { font-size:24px; margin-bottom:7px; opacity:.3; display:block; }

        footer { text-align:center; font-size:10px; color:#8492a6; padding:14px 0 12px; }

        /* ── LAYAR LEBAR: dua kolom ── */
        @media (min-width:1024px) {
            .hero    { padding:22px 28px 20px; }
            .content { padding:20px 28px; }
            .dash-grid { grid-template-columns:minmax(0,1.05fr) minmax(0,1fr); gap:18px; align-items:start; }
            .dash-col  { gap:18px; }
        }

        /* ── HP ── */
        @media (max-width:767px) {
            .sidebar    { display:none !important; }
            .bottom-nav { display:flex !important; }
            .main       { margin-left:0 !important; padding-bottom:72px; }
        }
    </style>
</head>
<body>

@php
    $user    = auth()->user();
    $student = $user->student;
    $nama    = $student->nama_lengkap ?? $user->name;
    $inisial = strtoupper(substr($nama, 0, 2));
    $greet   = match(true) {
        now()->hour < 11 => 'Selamat Pagi',
        now()->hour < 15 => 'Selamat Siang',
        now()->hour < 18 => 'Selamat Sore',
        default          => 'Selamat Malam',
    };
    $todayIn  = $todayAttendance?->check_in_at;
    $todayOut = $todayAttendance?->check_out_at;
    $todaySt  = $todayAttendance?->check_in_status;

    // Agenda terdekat dari Kalender Sekolah (3 berikutnya, mulai hari ini)
    // Event daring hanya ditampilkan kalau berlaku untuk angkatan siswa ini
    $angkatan     = $student?->angkatan;
    $agenda       = \App\Models\SchoolCalendar::whereDate('tanggal', '>=', today()->toDateString())
                        ->orderBy('tanggal')->take(30)->get()
                        ->filter(fn($e) => $e->appliesTo($angkatan))
                        ->take(3)->values();
    $bulanSingkat = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $jenisLabel   = ['libur'=>'Libur', 'kegiatan'=>'Kegiatan', 'ujian'=>'Ujian', 'daring'=>'Daring'];
    $liburHariIni = \App\Models\SchoolCalendar::liburFor($student);

    // Hari ini daring untuk angkatan siswa ini? (null kalau tidak)
    $daringHariIni = \App\Models\SchoolCalendar::daringFor($student);

    // Status tombol aksi di kartu Presensi Hari Ini
    $hariLibur       = $liburHariIni || now()->isSaturday();
    $izinHariIni     = in_array($todaySt, ['izin', 'sakit'], true);
    $presensiSelesai = $todayIn && $todayOut;
@endphp

{{-- SIDEBAR DESKTOP --}}
<aside class="sidebar">
    <div class="sb-brand">
        <div class="sb-brand-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div><div class="sb-brand-name">SMEGA Learn</div><div class="sb-brand-sub">Learning Management System</div></div>
    </div>
    <div class="sb-menu-title">Menu Siswa</div>
    <a href="{{ route('siswa.dashboard') }}"      class="sb-menu active"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a href="{{ route('siswa.presensi.index') }}" class="sb-menu"><i class="fa-solid fa-camera"></i> Presensi Hari Ini</a>
    <a href="{{ route('siswa.riwayat') }}"        class="sb-menu"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Presensi</a>
    <a href="{{ route('siswa.kalender') }}"       class="sb-menu"><i class="fa-solid fa-calendar-days"></i> Kalender Sekolah</a>
    <a href="{{ route('siswa.profil') }}"         class="sb-menu"><i class="fa-solid fa-user"></i> Profil Saya</a>
    <div class="sb-footer"><i class="fa-solid fa-circle-info"></i> <strong>SMEGA Learn</strong><br>Pantau kehadiranmu setiap hari.</div>
</aside>

{{-- BOTTOM NAV MOBILE --}}
<nav class="bottom-nav">
    <a href="{{ route('siswa.dashboard') }}"      class="active"><i class="fa-solid fa-house"></i><span>Beranda</span></a>
    <a href="{{ route('siswa.presensi.index') }}"><i class="fa-solid fa-camera"></i><span>Presensi</span></a>
    <a href="{{ route('siswa.riwayat') }}">       <i class="fa-solid fa-clock-rotate-left"></i><span>Riwayat</span></a>
    <a href="{{ route('siswa.kalender') }}">      <i class="fa-solid fa-calendar-days"></i><span>Kalender</span></a>
    <a href="{{ route('siswa.profil') }}">        <i class="fa-solid fa-user"></i><span>Profil</span></a>
</nav>

<main class="main">

    {{-- HERO --}}
    <div class="hero">
        <div class="hero-top">
            <div class="hero-left">
                <div class="hero-avatar">{{ $inisial }}</div>
                <div>
                    <div class="hero-greeting">{{ $greet }},</div>
                    <div class="hero-name">{{ $nama }}</div>
                    <div class="hero-info">
                        {{ $student->nis ?? '-' }}
                        @if($student?->no_telepon) &nbsp;|&nbsp; {{ $student->no_telepon }} @endif
                    </div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hero-btn" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></button>
            </form>
        </div>
        <div class="hero-meta">
            <div class="hero-tag"><i class="fa-regular fa-calendar" style="font-size:9px;"></i> TA: {{ date('Y') }}/{{ date('Y')+1 }}</div>
            @if($student?->kelas)   <div class="hero-kelas">{{ $student->kelas }}</div> @endif
            @if($student?->jurusan) <div class="hero-tag">{{ $student->jurusan }}</div> @endif
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="content">

        @if(session('success'))
        <div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:9px 13px;border-radius:9px;font-size:11px;margin-bottom:14px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
        @endif

        {{-- 1. BANNER: libur / daring hari ini (info yang paling menentukan, jadi paling atas) --}}
        @if($liburHariIni)
        <div class="banner banner-libur">
            <i class="fa-solid fa-umbrella-beach"></i>
            <span><strong>Hari ini libur:</strong> {{ $liburHariIni->keterangan }}. Presensi tidak dibuka.</span>
        </div>
        @endif

        @if($daringHariIni && !$liburHariIni)
        <div class="banner banner-daring">
            <i class="fa-solid fa-house-laptop"></i>
            <span><strong>Hari ini daring:</strong> {{ $daringHariIni->keterangan }}. Absen bisa dari mana saja, lokasi tidak dibatasi. Selfie tetap wajib.</span>
        </div>
        @endif

        <div class="dash-grid">

            {{-- ════ KOLOM KIRI: aksi & status pribadi ════ --}}
            <div class="dash-col">

                {{-- 2. STATISTIK (paling atas) --}}
                <div class="stat-cards">
                    <div class="stat-item">
                        <div class="stat-num c-yellow">{{ $totalTerlambat }}</div>
                        <div class="stat-label">Telat</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num c-blue">{{ $totalIzin }}</div>
                        <div class="stat-label">Izin</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num c-purple">{{ $totalSakit }}</div>
                        <div class="stat-label">Sakit</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num c-red">{{ $totalAlpha }}</div>
                        <div class="stat-label">Alfa</div>
                    </div>
                </div>

                {{-- 3. PRESENSI HARI INI + tombol aksi --}}
                <div class="today-card">
                    <div class="today-head">
                        <div class="today-title"><i class="fa-regular fa-calendar-check" style="color:#3478f6;margin-right:5px;"></i>Presensi Hari Ini</div>
                        <div class="today-date">{{ now()->translatedFormat('d F Y') }}</div>
                    </div>
                    <div class="today-row">
                        <div class="today-item">
                            <div class="today-lbl">Absen Masuk</div>
                            <div class="today-val">{{ $todayIn ? $todayIn->format('H:i') : '--:--' }}</div>
                            <div class="today-st
                                @if($todaySt==='tepat_waktu') st-ok
                                @elseif($todaySt==='terlambat') st-late
                                @else st-no @endif">
                                @if($todaySt==='tepat_waktu') ✓ Tepat Waktu
                                @elseif($todaySt==='terlambat') ⚠ Terlambat
                                @elseif($todaySt==='izin') Izin
                                @elseif($todaySt==='sakit') Sakit
                                @elseif($todaySt==='tidak_absen_masuk') Tidak Absen Masuk
                                @elseif($todayIn) Hadir
                                @else Belum Absen @endif
                            </div>
                        </div>
                        <div class="today-item">
                            <div class="today-lbl">Absen Pulang</div>
                            <div class="today-val">{{ $todayOut ? $todayOut->format('H:i') : '--:--' }}</div>
                            <div class="today-st {{ $todayOut ? 'st-ok' : 'st-no' }}">
                                {{ $todayOut ? '✓ Sudah Pulang' : 'Belum Absen' }}
                            </div>
                        </div>
                    </div>

                    @if($hariLibur)
                        <div class="cta cta-off"><i class="fa-solid fa-umbrella-beach"></i> Hari libur, presensi tidak dibuka</div>
                    @elseif($izinHariIni)
                        <div class="cta cta-off"><i class="fa-solid fa-file-circle-check"></i> Hari ini tercatat {{ $todaySt }}</div>
                    @elseif($presensiSelesai)
                        <div class="cta cta-done"><i class="fa-solid fa-circle-check"></i> Presensi hari ini sudah selesai</div>
                    @else
                        <a href="{{ route('siswa.presensi.index') }}" class="cta cta-go">
                            <i class="fa-solid fa-fingerprint"></i> Absen Sekarang
                        </a>
                    @endif
                </div>

                {{-- 4. MENU CEPAT (Presensi sudah punya tombol sendiri di atas) --}}
                <div>
                    <div class="sec-title">Menu Cepat</div>
                    <div class="qa-row">
                        <a href="{{ route('siswa.riwayat') }}" class="qa">
                            <div class="qa-ic i-green"><i class="fa-solid fa-clock-rotate-left"></i></div>
                            <div class="qa-title">Riwayat</div>
                        </a>
                        <a href="{{ route('siswa.kalender') }}" class="qa">
                            <div class="qa-ic i-blue"><i class="fa-solid fa-calendar-days"></i></div>
                            <div class="qa-title">Kalender</div>
                        </a>
                        <a href="{{ route('siswa.profil') }}" class="qa">
                            <div class="qa-ic i-purple"><i class="fa-solid fa-user"></i></div>
                            <div class="qa-title">Profil</div>
                        </a>
                    </div>
                </div>

            </div>

            {{-- ════ KOLOM KANAN: informasi ════ --}}
            <div class="dash-col">

                {{-- 5. AGENDA TERDEKAT (dipadatkan) --}}
                <div class="card">
                    <div class="card-head">
                        <div class="card-title"><i class="fa-regular fa-calendar" style="color:#3478f6;"></i> Agenda Terdekat</div>
                        <a href="{{ route('siswa.kalender') }}" class="card-link">Lihat kalender <i class="fa-solid fa-arrow-right" style="font-size:9px;"></i></a>
                    </div>
                    @forelse($agenda as $ev)
                    @php
                        $selisih = (int) today()->diffInDays($ev->tanggal);
                        $kapan   = $selisih === 0 ? 'Hari ini' : ($selisih === 1 ? 'Besok' : $selisih . ' hari lagi');
                    @endphp
                    <div class="row-item">
                        <div class="agenda-date ad-{{ $ev->jenis }}">
                            <b>{{ $ev->tanggal->day }}</b>
                            <span>{{ $bulanSingkat[$ev->tanggal->month] }}</span>
                        </div>
                        <div class="row-body">
                            <div class="row-title">{{ $ev->keterangan }}</div>
                            <div class="row-meta">
                                <span class="badge b-{{ $ev->jenis }}">{{ $jenisLabel[$ev->jenis] ?? ucfirst($ev->jenis) }}</span>
                                <span class="row-when">{{ $kapan }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="empty">
                        <i class="fa-regular fa-calendar-xmark"></i>
                        Belum ada agenda mendatang
                    </div>
                    @endforelse
                </div>

                {{-- 6. WARTA & PENGUMUMAN --}}
                <div class="card">
                    <div class="card-head">
                        <div class="card-title"><i class="fa-solid fa-bullhorn" style="color:#d97706;"></i> Warta &amp; Pengumuman</div>
                    </div>
                    @forelse($announcements as $ann)
                    <div class="row-item">
                        <div class="ann-ic">📢</div>
                        <div class="row-body">
                            <div class="ann-badge">Info Penting</div>
                            <div class="row-title" style="margin-bottom:2px;">{{ $ann->title }}</div>
                            <div class="ann-date">{{ \Carbon\Carbon::parse($ann->published_date)->translatedFormat('d F Y') }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="empty">
                        <i class="fa-solid fa-bell-slash"></i>
                        Belum ada pengumuman terbaru
                    </div>
                    @endforelse
                </div>

            </div>
        </div>

        <footer>© {{ date('Y') }} SMEGA Learn · SMK Negeri 1 Purbalingga</footer>
    </div>

</main>
</body>
</html>