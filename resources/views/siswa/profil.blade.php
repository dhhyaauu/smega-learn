<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | SMEGA Learn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        html { overflow-y: scroll; }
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

        /* ── HERO (DISAMAKAN PLEK) ── */
        .hero { background:linear-gradient(135deg,#3478f6 0%,#2147b8 100%); padding:24px 40px; color:white; }
        .hero-top { display:flex; justify-content:space-between; align-items:center; }
        .hero-title { font-size:15px; font-weight:700; margin-bottom:2px; }
        .hero-sub   { font-size:10px; color:#c5daff; }
        .hero-btn { width:34px; height:34px; border-radius:9px; background:rgba(255,255,255,.2); display:grid; place-items:center; color:white; font-size:14px; border:1px solid rgba(255,255,255,.25); cursor:pointer; }

        /* ── CONTENT WRAP ── */
        .content { padding:24px 40px 20px; background:#f3f7ff; }

        /* ── PROFILE CARD ── */
        .profile-card { background:white; border-radius:16px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,.07); }
        .profile-header { padding:20px 16px; display:flex; align-items:center; gap:14px; border-bottom:1px solid #f0f4fb; }
        .profile-avatar { width:56px; height:56px; border-radius:16px; background:#dbeafe; color:#1d4ed8; display:grid; place-items:center; font-size:20px; font-weight:700; flex-shrink:0; }
        .profile-name  { font-size:15px; font-weight:700; margin-bottom:3px; }
        .profile-email { font-size:11px; color:#64748b; margin-bottom:6px; }
        .profile-badge { display:inline-block; background:#eff6ff; color:#3478f6; border-radius:20px; padding:3px 10px; font-size:10px; font-weight:600; }

        /* ── INFO LIST ── */
        .info-section { padding:16px; }
        .info-title   { font-size:12px; font-weight:700; color:#26364d; margin-bottom:4px; }
        .info-sub     { font-size:10px; color:#8492a6; margin-bottom:14px; }
        .info-grid    { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .info-item    { background:#f7f9fd; border-radius:10px; padding:12px; }
        .info-item.full { grid-column:1/-1; }
        .info-lbl  { font-size:10px; color:#8492a6; margin-bottom:5px; }
        .info-val  { font-size:13px; font-weight:600; color:#1e293b; word-break:break-word; }

        footer { text-align:center; font-size:10px; color:#8492a6; padding:16px 0 6px; }

        @media (max-width:767px) {
            .sidebar    { display:none !important; }
            .bottom-nav { display:flex !important; }
            .main       { margin-left:0 !important; padding-bottom:72px; }
            .hero { padding: 18px 16px; }
            .content { padding: 14px 16px; }
        }
    </style>
</head>
<body>

@php
    $user    = auth()->user();
    $student = $student ?? $user->student;
    $nama    = $student->nama_lengkap ?? $user->name;
@endphp

<aside class="sidebar">
    <div class="sb-brand">
        <div class="sb-brand-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div><div class="sb-brand-name">SMEGA Learn</div><div class="sb-brand-sub">Learning Management System</div></div>
    </div>
    <div class="sb-menu-title">Menu Siswa</div>
    <a href="{{ route('siswa.dashboard') }}"      class="sb-menu"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a href="{{ route('siswa.presensi.index') }}" class="sb-menu"><i class="fa-solid fa-camera"></i> Presensi Hari Ini</a>
    <a href="{{ route('siswa.riwayat') }}"        class="sb-menu"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Presensi</a>
    <a href="{{ route('siswa.kalender') }}"       class="sb-menu"><i class="fa-solid fa-calendar-days"></i> Kalender Sekolah</a>
    <a href="{{ route('siswa.profil') }}"         class="sb-menu active"><i class="fa-solid fa-user"></i> Profil Saya</a>
    <div class="sb-footer"><i class="fa-solid fa-circle-info"></i> <strong>SMEGA Learn</strong><br>Pantau kehadiranmu setiap hari.</div>
</aside>

<nav class="bottom-nav">
    <a href="{{ route('siswa.dashboard') }}">      <i class="fa-solid fa-house"></i><span>Beranda</span></a>
    <a href="{{ route('siswa.presensi.index') }}"> <i class="fa-solid fa-camera"></i><span>Presensi</span></a>
    <a href="{{ route('siswa.riwayat') }}">        <i class="fa-solid fa-clock-rotate-left"></i><span>Riwayat</span></a>
    <a href="{{ route('siswa.kalender') }}">       <i class="fa-solid fa-calendar-days"></i><span>Kalender</span></a>
    <a href="{{ route('siswa.profil') }}" class="active"><i class="fa-solid fa-user"></i><span>Profil</span></a>
</nav>

<main class="main">
    <div class="hero">
        <div class="hero-top">
            <div>
                <div class="hero-title">Profil Saya</div>
                <div class="hero-sub">Informasi identitas akun dan data siswa</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hero-btn" title="Logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="content">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">{{ strtoupper(substr($nama, 0, 1)) }}</div>
                <div>
                    <div class="profile-name">{{ $nama }}</div>
                    <div class="profile-email">{{ $user->email }}</div>
                    <span class="profile-badge">Akun Siswa</span>
                </div>
            </div>

            <div class="info-section">
                <div class="info-title">Informasi Siswa</div>
                <div class="info-sub">Data dari akun dan relasi siswa yang tersedia</div>

                <div class="info-grid">
                    <div class="info-item full">
                        <div class="info-lbl">Nama Lengkap</div>
                        <div class="info-val">{{ $nama }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-lbl">NIS</div>
                        <div class="info-val">{{ $student->nis ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-lbl">NISN</div>
                        <div class="info-val">{{ $student->nisn ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-lbl">Kelas</div>
                        <div class="info-val">{{ $student->kelas ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-lbl">Jenis Kelamin</div>
                        <div class="info-val">{{ $student->jenis_kelamin ?? '-' }}</div>
                    </div>
                    <div class="info-item full">
                        <div class="info-lbl">Jurusan</div>
                        <div class="info-val">{{ $student->jurusan ?? '-' }}</div>
                    </div>
                    <div class="info-item full">
                        <div class="info-lbl">Nomor Telepon</div>
                        <div class="info-val">{{ $student->no_telepon ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <footer>© {{ date('Y') }} SMEGA Learn · SMK Negeri 1 Purbalingga</footer>
    </div>
</main>
</body>
</html>