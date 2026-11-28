{{--
    Shared navigation partial untuk semua halaman siswa.
    Pakai: @include('siswa._nav', ['active' => 'dashboard'])
    active: 'dashboard' | 'presensi' | 'riwayat' | 'profil'
--}}

{{-- ═══ SIDEBAR DESKTOP ≥768px ═══ --}}
<aside class="siswa-sidebar">
    <div class="sb-brand">
        <div class="sb-brand-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div>
            <div class="sb-brand-name">SMEGA Learn</div>
            <div class="sb-brand-sub">Learning Management System</div>
        </div>
    </div>
    <div class="sb-menu-title">Menu Siswa</div>
    <a href="{{ route('siswa.dashboard') }}"      class="sb-menu {{ ($active??'') === 'dashboard' ? 'active' : '' }}"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a href="{{ route('siswa.presensi.index') }}" class="sb-menu {{ ($active??'') === 'presensi'  ? 'active' : '' }}"><i class="fa-solid fa-camera"></i> Presensi Hari Ini</a>
    <a href="{{ route('siswa.riwayat') }}"        class="sb-menu {{ ($active??'') === 'riwayat'   ? 'active' : '' }}"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Presensi</a>
    <a href="{{ route('siswa.profil') }}"         class="sb-menu {{ ($active??'') === 'profil'    ? 'active' : '' }}"><i class="fa-solid fa-user"></i> Profil Saya</a>
    <div class="sb-footer">
        <i class="fa-solid fa-circle-info"></i> <strong>SMEGA Learn</strong><br>
        Pantau kehadiranmu setiap hari.
    </div>
</aside>

{{-- ═══ BOTTOM NAV MOBILE <768px ═══ --}}
<nav class="siswa-bottom-nav">
    <a href="{{ route('siswa.dashboard') }}"      class="{{ ($active??'') === 'dashboard' ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i><span>Beranda</span>
    </a>
    <a href="{{ route('siswa.presensi.index') }}" class="{{ ($active??'') === 'presensi'  ? 'active' : '' }}">
        <i class="fa-solid fa-camera"></i><span>Presensi</span>
    </a>
    <a href="{{ route('siswa.riwayat') }}"        class="{{ ($active??'') === 'riwayat'   ? 'active' : '' }}">
        <i class="fa-solid fa-clock-rotate-left"></i><span>Riwayat</span>
    </a>
    <a href="{{ route('siswa.profil') }}"         class="{{ ($active??'') === 'profil'    ? 'active' : '' }}">
        <i class="fa-solid fa-user"></i><span>Profil</span>
    </a>
</nav>
