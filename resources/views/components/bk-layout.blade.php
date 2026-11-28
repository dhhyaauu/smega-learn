
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Guru BK' }} | SMEGA Learn</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f7ff;
            color: #26364d;
        }

        a {
            text-decoration: none;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(160deg, #3478f6, #2147b8);
            padding: 27px 17px;
            color: white;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 300;
            transition: transform .3s ease;
        }

        /* BRAND */

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 27px;
            padding: 0 8px;
        }

        .brand-icon {
            background: white;
            color: #2860d8;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .brand h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .brand p {
            color: #d9e6ff;
            font-size: 10px;
        }

        .sb-close {
            margin-left: auto;
            background: none;
            border: none;
            color: rgba(255,255,255,.7);
            font-size: 18px;
            cursor: pointer;
            padding: 4px;
            display: none;
        }

        /* MENU SIDEBAR */

        .sb-body {
            flex: 1;
        }

        .menu-title {
            color: #c5d8ff;
            font-size: 10px;
            letter-spacing: 1.4px;
            margin: 0 10px 13px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e1eaff;
            padding: 11px 13px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 3px;
            transition: background .15s;
        }

        .menu i {
            width: 19px;
            text-align: center;
            flex-shrink: 0;
        }

        .menu:hover {
            background: rgba(255,255,255,.13);
        }

        .menu.active {
            background: white;
            color: #2860d8;
            font-weight: bold;
        }

        /* SIDEBAR NOTE */

        .sidebar-note {
            margin-top: auto;
            padding: 13px;
            border-radius: 12px;
            background: rgba(255,255,255,.12);
            font-size: 11px;
            line-height: 1.7;
        }

        /* OVERLAY */

        .sb-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 299;
        }

        .sb-overlay.show {
            display: block;
        }

        /* ================= MOBILE TOPBAR ================= */

        .mobile-topbar {
            display: none;
            position: sticky;
            top: 0;
            z-index: 200;
            background: white;
            border-bottom: 1px solid #e5edf8;
            padding: 12px 16px;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }

        .mobile-topbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hamburger {
            background: none;
            border: none;
            cursor: pointer;
            color: #26364d;
            font-size: 20px;
            padding: 4px;
        }

        .mobile-topbar-title {
            font-size: 15px;
            font-weight: 700;
            color: #26364d;
        }

        /* ================= MAIN ================= */

        .main {
            margin-left: 250px;
            padding: 28px;
            min-height: 100vh;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .topbar-left h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .topbar-left p {
            color: #8492a6;
            font-size: 12px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .profile-box {
            background: white;
            padding: 9px 14px;
            border: 1px solid #e5edf8;
            border-radius: 10px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 9px;
            white-space: nowrap;
        }

        .logout-btn {
            background: white;
            color: #ef4444;
            padding: 9px 14px;
            border: 1px solid #fee2e2;
            border-radius: 10px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
            transition: .15s;
            cursor: pointer;
            font-family: inherit;
        }

        .logout-btn:hover {
            background: #fef2f2;
        }

        /* ALERTS */

        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 14px;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 14px;
        }

        /* PANELS */

        .panel {
            background: white;
            border: 1px solid #e5edf8;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 18px;
            min-width: 0;
        }

        .panel-title {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .muted {
            color: #8492a6;
            font-size: 12px;
        }

        /* STAT CARDS */

        .stat-row {
            display: grid;
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-row.cols-4 {
            grid-template-columns: repeat(4, 1fr);
        }

        .stat-row.cols-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .stat-card {
            background: white;
            border: 1px solid #e5edf8;
            border-radius: 13px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .si-blue {
            background: #e8f0ff;
            color: #3478f6;
        }

        .si-green {
            background: #dcfce7;
            color: #15803d;
        }

        .si-yellow {
            background: #fef3c7;
            color: #b45309;
        }

        .si-red {
            background: #fee2e2;
            color: #dc2626;
        }

        .si-purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .stat-label {
            font-size: 11px;
            color: #8492a6;
            margin-bottom: 3px;
        }

        .stat-number {
            font-size: 22px;
            font-weight: 700;
        }

        /* BUTTONS */

        .btn {
            font-family: inherit;
            font-size: 12px;
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .btn-blue {
            background: #3478f6;
            color: white;
        }

        .btn-blue:hover {
            background: #2563eb;
        }

        .btn-green {
            background: #16a34a;
            color: white;
        }

        .btn-yellow {
            background: #d97706;
            color: white;
        }

        .btn-gray {
            background: #374151;
            color: white;
        }

        .btn-red {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
            font-family: inherit;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 11px;
        }

        /* FORM */

        .form-row {
            display: flex;
            gap: 9px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .form-group label {
            font-size: 11px;
            font-weight: 600;
            color: #4b5563;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            font-family: inherit;
            font-size: 12px;
            padding: 8px 11px;
            border: 1px solid #dce5f2;
            border-radius: 8px;
            background: white;
        }

        /* TABLE */

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            white-space: nowrap;
        }

        th {
            text-align: left;
            padding: 11px 14px;
            color: #8492a6;
            background: #f7f9fd;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid #edf1f7;
            line-height: 1.6;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #fafbff;
        }

        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-blue {
            background: #e8f0ff;
            color: #1d4ed8;
        }

        .badge-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .info-box {
            background: #fef3c7;
            border: 1px solid #fcd34d;
            color: #92400e;
            border-radius: 8px;
            padding: 9px 13px;
            font-size: 11px;
            margin-top: 10px;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .stat-row.cols-4 {
                grid-template-columns: repeat(2, 1fr);
            }

            .stat-row.cols-3 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 767px) {
            .sidebar {
                width: 250px;
                height: 100vh;
                position: fixed;
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sb-close {
                display: block;
            }

            .mobile-topbar {
                display: flex;
            }

            .main {
                margin-left: 0;
                padding: 12px 14px 20px;
                overflow-x: hidden;
            }

            body {
                overflow-x: hidden;
            }

            .topbar {
                display: none;
            }

            .stat-row.cols-4,
            .stat-row.cols-3 {
                grid-template-columns: repeat(2, 1fr);
            }

            .panel {
                padding: 14px;
            }
        }

        /* CSS KHUSUS HALAMAN */
        {!! $styles ?? '' !!}
    </style>
</head>

<body>

{{-- OVERLAY --}}
<div class="sb-overlay" id="sbOverlay" onclick="closeSidebar()"></div>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">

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

    <div class="sb-body">

        <div class="menu-title">MENU BK</div>

        <a href="{{ route('bk.dashboard') }}"
            class="menu {{ request()->is('bk/dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            Dashboard
        </a>

        <a href="{{ route('bk.kehadiran') }}"
            class="menu {{ request()->is('bk/kehadiran*') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i>
            Kehadiran
        </a>

        <a href="{{ route('bk.data-siswa') }}"
            class="menu {{ request()->is('bk/data-siswa*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i>
            Data Siswa
        </a>

        <a href="{{ route('bk.riwayat-presensi') }}"
            class="menu {{ request()->is('bk/riwayat-presensi*') ? 'active' : '' }}">
            <i class="fa-solid fa-clock-rotate-left"></i>
            Riwayat Presensi
        </a>

        <a href="{{ route('bk.tren-kehadiran') }}"
            class="menu {{ request()->is('bk/tren-kehadiran*') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line"></i>
            Tren Kehadiran
        </a>

        <a href="{{ route('bk.tindak-lanjut') }}"
            class="menu {{ request()->is('bk/tindak-lanjut*') ? 'active' : '' }}">
            <i class="fa-solid fa-clipboard-list"></i>
            Tindak Lanjut
        </a>

        <a href="{{ route('bk.leave-requests') }}"
            class="menu {{ request()->is('bk/leave-requests*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-medical"></i>
            Izin & Sakit
        </a>

        <a href="{{ route('bk.laporan') }}"
            class="menu {{ request()->is('bk/laporan*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-export"></i>
            Laporan
        </a>

        {{-- Logout langsung di dalam menu --}}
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
        Pemantauan kehadiran dan pembinaan siswa.
    </div>

</aside>

{{-- MOBILE TOPBAR --}}
<div class="mobile-topbar">

    <div class="mobile-topbar-left">
        <button class="hamburger" onclick="openSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>

        <span class="mobile-topbar-title">
            {{ $title ?? 'Guru BK' }}
        </span>
    </div>

    <div style="font-size:12px; color:#8492a6; display:flex; align-items:center; gap:7px;">
        <i class="fa-solid fa-user-tie"></i>
        {{ auth()->user()->name }}
    </div>

</div>

{{-- MAIN --}}
<main class="main">

    <header class="topbar">

        <div class="topbar-left">
            <h1>{{ $title ?? 'Dashboard' }}</h1>
            <p>{{ $subtitle ?? '' }}</p>
        </div>

        <div class="topbar-right">

            <div class="profile-box">
                <i class="fa-solid fa-user-tie"></i>
                {{ auth()->user()->name }}
            </div>

            <button onclick="document.getElementById('logout-bk').submit();"
                class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                Keluar
            </button>

            <form id="logout-bk" action="{{ route('logout') }}"
                method="POST" style="display:none;">
                @csrf
            </form>

        </div>

    </header>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="alert-error">
            <i class="fa-solid fa-circle-xmark"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- CONTENT --}}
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

@stack('scripts')

</body>
</html>
