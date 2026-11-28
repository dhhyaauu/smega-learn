<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin' }} | SMEGA Learn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f3f7ff; color: #26364d; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 250px; height: 100vh; position: fixed; top: 0; left: 0;
            background: linear-gradient(160deg, #3478f6, #2147b8);
            padding: 27px 17px; color: white; display: flex; flex-direction: column;
            overflow-y: auto; z-index: 300; transition: transform .3s ease;
        }

        /* Brand (sama seperti sidebar BK) */
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 27px; padding: 0 8px; }
        .brand-icon { background: white; color: #2860d8; width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; font-size: 20px; flex-shrink: 0; }
        .brand h2 { font-size: 18px; margin-bottom: 5px; }
        .brand p { color: #d9e6ff; font-size: 10px; }
        .sb-close {
            margin-left: auto; background: none; border: none; color: rgba(255,255,255,.6);
            font-size: 18px; cursor: pointer; padding: 4px; display: none;
        }

        /* Menu items */
        .sb-body { flex: 1; }
        .menu-title { color: #c5d8ff; font-size: 10px; letter-spacing: 1.4px; margin: 16px 10px 10px; text-transform: uppercase; }
        .menu-title:first-child { margin-top: 0; }
        .menu {
            display: flex; align-items: center; gap: 12px; color: #e1eaff;
            text-decoration: none; padding: 11px 13px; border-radius: 10px;
            font-size: 12px; margin-bottom: 3px; transition: background .15s;
        }
        .menu i { width: 19px; text-align: center; flex-shrink: 0; }
        .menu:hover { background: rgba(255,255,255,.13); }
        .menu.active { background: white; color: #2860d8; font-weight: bold; }

        /* Logout di bawah sidebar */
        .sb-logout {
            padding: 14px 12px;
            border-top: 1px solid rgba(255,255,255,.1);
        }
        .sb-logout-btn {
            width: 100%; display: flex; align-items: center; justify-content: center;
            gap: 8px; padding: 12px; background: #e53e3e; color: white;
            border: none; border-radius: 10px; font-family: inherit; font-size: 13px;
            font-weight: 600; cursor: pointer; transition: background .15s;
        }
        .sb-logout-btn:hover { background: #c53030; }

        /* Catatan bawah sidebar (sama seperti BK) */
        .sidebar-note { margin-top: auto; padding: 13px; border-radius: 12px; background: rgba(255,255,255,.12); font-size: 11px; line-height: 1.7; }

        /* ── OVERLAY ── */
        .sb-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.5); z-index: 299;
        }
        .sb-overlay.show { display: block; }

        /* ── MOBILE TOPBAR ── */
        .mobile-topbar {
            display: none; position: sticky; top: 0; z-index: 200;
            background: white; border-bottom: 1px solid #e5edf8;
            padding: 12px 16px; align-items: center; justify-content: space-between;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .mobile-topbar-left { display: flex; align-items: center; gap: 10px; }
        .hamburger {
            background: none; border: none; cursor: pointer;
            color: #26364d; font-size: 20px; padding: 4px;
        }
        .mobile-topbar-title { font-size: 15px; font-weight: 700; color: #26364d; }

        /* ── MAIN ── */
        .main { margin-left: 250px; padding: 28px; min-height: 100vh; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; flex-wrap: wrap; gap: 10px; }
        .topbar h1 { font-size: 22px; margin-bottom: 4px; }
        .topbar .muted { color: #8492a6; font-size: 12px; }
        .header-actions { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        .profile-box { background: white; padding: 9px 14px; border: 1px solid #e5edf8; border-radius: 10px; font-size: 12px; display: flex; align-items: center; gap: 10px; white-space: nowrap; }
        .logout-btn { background: white; color: #ef4444; text-decoration: none; padding: 9px 14px; border: 1px solid #fee2e2; border-radius: 10px; font-size: 12px; display: flex; align-items: center; gap: 8px; white-space: nowrap; transition: background .2s; cursor: pointer; font-family: inherit; }
        .logout-btn:hover { background: #fef2f2; }

        /* ALERTS */
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 11px 15px; border-radius: 9px; font-size: 12px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 11px 15px; border-radius: 9px; font-size: 12px; margin-bottom: 16px; }

        /* PANELS & STATS */
        .panel { background: white; border: 1px solid #e5edf8; border-radius: 14px; padding: 18px 20px; margin-bottom: 18px; }
        .panel-title { font-size: 13px; font-weight: 600; margin-bottom: 14px; }
        .stat-row { display: grid; gap: 14px; margin-bottom: 20px; }
        .stat-row.cols-4 { grid-template-columns: repeat(4, 1fr); }
        .stat-row.cols-3 { grid-template-columns: repeat(3, 1fr); }
        .stat-card { background: white; border: 1px solid #e5edf8; border-radius: 13px; padding: 17px; display: flex; align-items: center; gap: 13px; }
        .stat-icon { width: 40px; height: 40px; border-radius: 11px; display: grid; place-items: center; font-size: 16px; flex-shrink: 0; }
        .si-purple { background: #ede9fe; color: #7c3aed; }
        .si-blue   { background: #e8f0ff; color: #3478f6; }
        .si-green  { background: #dcfce7; color: #15803d; }
        .si-yellow { background: #fef3c7; color: #b45309; }
        .si-red    { background: #fee2e2; color: #dc2626; }
        .stat-label { font-size: 11px; color: #8492a6; margin-bottom: 3px; }
        .stat-number { font-size: 22px; font-weight: bold; }

        /* FORMS & BUTTONS */
        .form-row { display: flex; gap: 9px; align-items: flex-end; flex-wrap: wrap; }
        .form-row input, .form-row select { font-family: inherit; font-size: 12px; padding: 8px 11px; border: 1px solid #dce5f2; border-radius: 8px; background: white; }
        .form-group { display: flex; flex-direction: column; gap: 4px; }
        .form-group label { font-size: 11px; font-weight: 600; color: #4b5563; }
        .form-group input, .form-group select, .form-group textarea { font-family: inherit; font-size: 12px; padding: 8px 11px; border: 1px solid #dce5f2; border-radius: 8px; background: white; }
        .btn { font-family: inherit; font-size: 12px; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
        .btn-purple { background: #7c3aed; color: white; }
        .btn-purple:hover { background: #6d28d9; }
        .btn-gray { background: #374151; color: white; }
        .btn-gray:hover { background: #1f2937; }
        .btn-red { background: none; border: none; color: #ef4444; cursor: pointer; font-size: 11px; font-weight: 600; font-family: inherit; }
        .btn-green { background: #16a34a; color: white; }
        .btn-green:hover { background: #15803d; }
        .btn-blue { background: #3478f6; color: white; }
        .btn-blue:hover { background: #2563eb; }
        .btn-yellow { background: #d97706; color: white; }
        .btn-sm { padding: 5px 10px; font-size: 11px; }

        /* TABLE & BADGE */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; white-space: nowrap; }
        th { text-align: left; padding: 11px 14px; color: #8492a6; background: #f7f9fd; font-weight: 600; font-size: 11px; text-transform: uppercase; letter-spacing: .4px; }
        td { padding: 13px 14px; border-bottom: 1px solid #edf1f7; line-height: 1.6; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #faf8ff; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 10px; font-weight: 600; }
        .badge-l { background: #dbeafe; color: #1d4ed8; }
        .badge-p { background: #fce7f3; color: #be185d; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger  { background: #fee2e2; color: #991b1b; }
        .badge-purple  { background: #ede9fe; color: #5b21b6; }
        .badge-blue    { background: #e8f0ff; color: #1d4ed8; }
        .info-box { background: #fef3c7; border: 1px solid #fcd34d; color: #92400e; border-radius: 8px; padding: 9px 13px; font-size: 11px; margin-top: 10px; }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .stat-row.cols-4 { grid-template-columns: repeat(2, 1fr); }
            .stat-row.cols-3 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 767px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sb-close { display: block !important; }
            .mobile-topbar { display: flex; }
            .main { margin-left: 0; padding: 12px 14px 20px; overflow-x: hidden; }
            body { overflow-x: hidden; }
            .topbar { display: none; }
            .stat-row.cols-4, .stat-row.cols-3 { grid-template-columns: repeat(2, 1fr); }
            .panel { padding: 14px; }
        }
    </style>
    {{ $styles ?? '' }}
</head>
<body>

{{-- OVERLAY --}}
<div class="sb-overlay" id="sbOverlay" onclick="closeSidebar()"></div>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">

    {{-- Brand --}}
    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <div>
            <h2>SMEGA Learn</h2>
            <p>Learning Management System</p>
        </div>
        <button class="sb-close" onclick="closeSidebar()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    {{-- Menu items --}}
    <div class="sb-body">
        <div class="menu-title">Menu Utama</div>
        <a href="/admin/dashboard"      class="menu {{ request()->is('admin/dashboard') ? 'active' : '' }}"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="/admin/master-data"    class="menu {{ request()->is('admin/master-data*') ? 'active' : '' }}"><i class="fa-solid fa-users"></i> Master Data Siswa</a>
        <a href="/admin/users"          class="menu {{ request()->is('admin/users*') ? 'active' : '' }}"><i class="fa-solid fa-user-gear"></i> Akun Pengguna</a>
        <a href="/admin/leave-requests" class="menu {{ request()->is('admin/leave-requests*') ? 'active' : '' }}"><i class="fa-solid fa-file-medical"></i> Izin & Sakit</a>

        <div class="menu-title">Pengaturan</div>
        <a href="/admin/settings"  class="menu {{ request()->is('admin/settings*') ? 'active' : '' }}"><i class="fa-solid fa-location-dot"></i> Lokasi & Jadwal</a>
        <a href="/admin/calendar"  class="menu {{ request()->is('admin/calendar*') ? 'active' : '' }}"><i class="fa-solid fa-calendar-days"></i> Kalender Sekolah</a>

        <div class="menu-title">Laporan & Konten</div>
        <a href="/admin/reports"        class="menu {{ request()->is('admin/reports*') ? 'active' : '' }}"><i class="fa-solid fa-chart-bar"></i> Rekap Data</a>
        <a href="/admin/announcements"  class="menu {{ request()->is('admin/announcements*') ? 'active' : '' }}"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a>
        <a href="/admin/activities"     class="menu {{ request()->is('admin/activities*') ? 'active' : '' }}"><i class="fa-solid fa-calendar-check"></i> Kegiatan</a>
        <a href="/admin/audit-logs"     class="menu {{ request()->is('admin/audit-logs*') ? 'active' : '' }}"><i class="fa-solid fa-clock-rotate-left"></i> Audit Log</a>

        {{-- Logout di dalam menu agar selalu terlihat --}}
        <div style="margin-top:16px; padding-top:14px; border-top:1px solid rgba(255,255,255,.15);">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;padding:12px;background:#e53e3e;color:white;border:none;border-radius:10px;font-family:inherit;font-size:13px;font-weight:600;cursor:pointer;">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar Sistem
                </button>
            </form>
        </div>
    </div>

    <div class="sidebar-note">
        <i class="fa-solid fa-circle-info"></i>
        <strong> SMEGA Learn</strong><br>
        Pengelolaan data dan pengaturan sistem presensi.
    </div>

</aside>

{{-- MOBILE TOPBAR --}}
<div class="mobile-topbar">
    <div class="mobile-topbar-left">
        <button class="hamburger" onclick="openSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>
        <span class="mobile-topbar-title">{{ $title ?? 'Admin' }}</span>
    </div>
    <div class="profile-box" style="border:none; padding: 0; background: transparent; font-size: 12px; color: #8492a6;">
        <i class="fa-solid fa-user-shield"></i> {{ auth()->user()->name }}
    </div>
</div>

{{-- MAIN --}}
<main class="main">
    <header class="topbar">
        <div>
            <h1>{{ $title ?? 'Admin' }}</h1>
            <p class="muted">{{ $subtitle ?? '' }}</p>
        </div>
        <div class="header-actions">
            <div class="profile-box">
                <i class="fa-solid fa-user-shield"></i>
                {{ auth()->user()->name }}
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </header>

    @if(session('success'))
        <div class="alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}</div>
    @endif

    {{ $slot }}
</main>

<script>
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sbOverlay').classList.add('show');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sbOverlay').classList.remove('show');
    document.body.style.overflow = '';
}
</script>

</body>
</html>