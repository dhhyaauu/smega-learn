<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Riwayat Presensi | SMEGA Learn</title>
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

        /* ── CONTENT ── */
        .content { padding:24px 40px; background:#f3f7ff; }

        /* ── FILTER ── */
        .filter-wrap { display:flex; gap:10px; margin-bottom:16px; }
        .filter-wrap select { font-family:inherit; font-size:13px; font-weight:600; padding:8px 32px 8px 12px; border:1.5px solid #dce5f2; border-radius:10px; background:white; color:#26364d; cursor:pointer; appearance:none; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238492a6' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 10px center; }
        .filter-wrap select:focus { outline:none; border-color:#3478f6; }

        /* ── CARD & TABLE ── */
        .card { background:white; border-radius:14px; border:1px solid #e5edf8; box-shadow:0 1px 4px rgba(0,0,0,.04); overflow:hidden; }
        .legend { padding:14px 20px; border-bottom:1px solid #f0f4fb; background:#fafbff; }
        .legend-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; }
        .leg { display:flex; align-items:center; gap:7px; font-size:12px; color:#374151; }
        .lb { width:26px; height:26px; border-radius:50%; display:grid; place-items:center; font-size:10px; font-weight:700; flex-shrink:0; }
        .lb-rect { border-radius:7px; width:30px; height:26px; font-size:8px; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; font-size:13px; min-width:380px; }
        thead tr { background:#f7f9fd; }
        th { padding:10px 16px; text-align:left; font-size:11px; font-weight:700; color:#8492a6; text-transform:uppercase; letter-spacing:.4px; white-space:nowrap; }
        td { padding:11px 16px; border-bottom:1px solid #f0f4fb; vertical-align:middle; }
        tr:last-child td { border-bottom:none; }
        tbody tr:hover td { background:#fafbff; }
        .sb { width:28px; height:28px; border-radius:50%; display:grid; place-items:center; font-size:10px; font-weight:700; }
        .sb-rect { border-radius:7px; width:34px; height:26px; font-size:8px; }
        .s-h   { background:#dcfce7; color:#15803d; } .s-t   { background:#fef9c3; color:#a16207; }
        .s-tap { background:#ffedd5; color:#c2410c; } .s-tam { background:#fee2e2; color:#991b1b; }
        .s-s   { background:#f3e8ff; color:#7e22ce; } .s-i   { background:#e0f2fe; color:#0369a1; }
        .s-a   { background:#fee2e2; color:#dc2626; } .s-off { background:#f1f5f9; color:#94a3b8; }
        .s-m   { background:#fef3c7; color:#92400e; }
        .dash  { color:#cbd5e1; }
        .libur-note { font-size:10px; color:#94a3b8; font-weight:400; margin-top:1px; }
        .daring-note { font-size:10px; color:#6d28d9; font-weight:600; margin-top:1px; }

        footer { text-align:center; font-size:10px; color:#8492a6; padding:16px 0 24px; }

        @media (max-width:767px) {
            .sidebar    { display:none !important; }
            .bottom-nav { display:flex !important; }
            .main       { margin-left:0 !important; padding-bottom:72px; }
            .filter-wrap { width:100%; } .filter-wrap select { flex:1; }
            .hero { padding: 18px 16px; }
            .content { padding: 14px 16px; }
        }

        @media (max-width: 900px) { .legend-grid { grid-template-columns:repeat(2,1fr); } }
    </style>
</head>
<body>

@php
    $bulanNames = [
        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
        5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
        9=>'September',10=>'Oktober',11=>'November',12=>'Desember',
    ];

    // Tanggal libur dari Kalender Sekolah (dikirim controller). Kosong kalau tidak ada.
    $holidays = $holidays ?? collect();

    // Cari pengajuan izin/sakit yang mencakup tanggal tertentu.
    // Kalau ada beberapa, yang 'disetujui' diprioritaskan daripada 'menunggu'.
    $findLeave = function ($day) use ($leaveRequests) {
        $matches = $leaveRequests->filter(function ($l) use ($day) {
            return $day->between(
                $l->tanggal_mulai->copy()->startOfDay(),
                $l->tanggal_selesai->copy()->endOfDay()
            );
        });
        return $matches->firstWhere('status', 'disetujui') ?? $matches->firstWhere('status', 'menunggu');
    };
@endphp

<aside class="sidebar">
    <div class="sb-brand">
        <div class="sb-brand-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div><div class="sb-brand-name">SMEGA Learn</div><div class="sb-brand-sub">Learning Management System</div></div>
    </div>
    <div class="sb-menu-title">Menu Siswa</div>
    <a href="{{ route('siswa.dashboard') }}"      class="sb-menu"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a href="{{ route('siswa.presensi.index') }}" class="sb-menu"><i class="fa-solid fa-camera"></i> Presensi Hari Ini</a>
    <a href="{{ route('siswa.riwayat') }}"        class="sb-menu active"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Presensi</a>
    <a href="{{ route('siswa.kalender') }}"       class="sb-menu"><i class="fa-solid fa-calendar-days"></i> Kalender Sekolah</a>
    <a href="{{ route('siswa.profil') }}"         class="sb-menu"><i class="fa-solid fa-user"></i> Profil Saya</a>
    <div class="sb-footer"><i class="fa-solid fa-circle-info"></i> <strong>SMEGA Learn</strong><br>Pantau kehadiranmu setiap hari.</div>
</aside>

<nav class="bottom-nav">
    <a href="{{ route('siswa.dashboard') }}">     <i class="fa-solid fa-house"></i><span>Beranda</span></a>
    <a href="{{ route('siswa.presensi.index') }}"><i class="fa-solid fa-camera"></i><span>Presensi</span></a>
    <a href="{{ route('siswa.riwayat') }}" class="active"><i class="fa-solid fa-clock-rotate-left"></i><span>Riwayat</span></a>
    <a href="{{ route('siswa.kalender') }}">      <i class="fa-solid fa-calendar-days"></i><span>Kalender</span></a>
    <a href="{{ route('siswa.profil') }}">        <i class="fa-solid fa-user"></i><span>Profil</span></a>
</nav>

<main class="main">
    <div class="hero">
        <div class="hero-top">
            <div>
                <div class="hero-title">Riwayat Presensi</div>
                <div class="hero-sub">Seluruh rekaman presensi harian ada di sini</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hero-btn" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></button>
            </form>
        </div>
    </div>

    <div class="content">
        <form method="GET" action="{{ route('siswa.riwayat') }}" class="filter-wrap">
            <select name="bulan" onchange="this.form.submit()">
                @foreach($bulanNames as $num => $nb)
                    <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>{{ $nb }}</option>
                @endforeach
            </select>
            <select name="tahun" onchange="this.form.submit()">
                @for($y = now()->year; $y >= now()->year - 2; $y--)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>

        <div class="card">
            <div class="legend">
                <div class="legend-grid">
                    <div class="leg"><div class="lb s-h">H</div> Hadir</div>
                    <div class="leg"><div class="lb s-t">H*</div> Hadir (Terlambat)</div>
                    <div class="leg"><div class="lb lb-rect s-tap">TAP</div> Tdk Absen Pulang</div>
                    <div class="leg"><div class="lb lb-rect s-tam">TAM</div> Tdk Absen Masuk</div>
                    <div class="leg"><div class="lb s-s">S</div> Sakit</div>
                    <div class="leg"><div class="lb s-i">I</div> Izin</div>
                    <div class="leg"><div class="lb s-m">M</div> Menunggu Persetujuan</div>
                    <div class="leg"><div class="lb s-a">A</div> Alpha</div>
                    <div class="leg"><div class="lb s-off">OFF</div> Libur (Sabtu / Kalender)</div>
                </div>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:44px;">NO</th>
                            <th><i class="fa-regular fa-calendar" style="margin-right:4px;"></i>TANGGAL</th>
                            <th>MASUK</th>
                            <th>PULANG</th>
                            <th style="width:70px;">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($days as $i => $day)
                        @php
                            $key       = $day->format('Y-m-d');
                            $att       = $attendances->get($key);
                            $holiday   = $holidays->get($key);                    // libur dari Kalender Sekolah (kalau ada)
                            $isLibur   = $day->isSaturday() || $holiday !== null;   // Sabtu atau libur kalender
                            $isFuture  = $day->gt(now()->endOfDay());
                            $isToday   = $day->isToday();
                            $status    = $att?->check_in_status;
                            $leave     = $findLeave($day);

                            // Default: kosong (tanggal yang belum lewat)
                            $bc = ''; $bt = ''; $rect = false;

                            if ($isLibur && !($att && ($att->check_in_at || $att->check_out_at))) {
                                // Hari libur (kecuali kalau ternyata ada data absen di hari itu)
                                $bc = 's-off'; $bt = 'OFF';

                            } elseif ($att && $att->check_in_at && in_array($status, ['tepat_waktu','terlambat'])) {
                                // Siswa benar-benar absen
                                if (!$att->check_out_at && !$isToday) { $bc = 's-tap'; $bt = 'TAP'; $rect = true; }
                                elseif ($status === 'terlambat')       { $bc = 's-t';   $bt = 'H*'; }
                                else                                   { $bc = 's-h';   $bt = 'H'; }

                            } elseif ($status === 'izin') {
                                $bc = 's-i'; $bt = 'I';
                            } elseif ($status === 'sakit') {
                                $bc = 's-s'; $bt = 'S';

                            } elseif ($att && $att->check_out_at && !$att->check_in_at) {
                                // Langsung absen pulang tanpa absen masuk
                                $bc = 's-tam'; $bt = 'TAM'; $rect = true;

                            } elseif ($leave && $leave->status === 'disetujui') {
                                // Disetujui tapi baris attendances belum ada
                                if ($leave->jenis_izin === 'sakit') { $bc = 's-s'; $bt = 'S'; }
                                else                                { $bc = 's-i'; $bt = 'I'; }

                            } elseif ($leave && $leave->status === 'menunggu') {
                                $bc = 's-m'; $bt = 'M';

                            } elseif ($isFuture || $isToday) {
                                // belum lewat -> kosong
                            } else {
                                $bc = 's-a'; $bt = 'A';
                            }
                        @endphp
                        <tr>
                            <td style="color:#94a3b8; font-size:12px;">{{ $i + 1 }}</td>
                            <td style="font-weight:{{ $isLibur ? '400' : '600' }}; font-size:13px; {{ $isLibur ? 'color:#94a3b8;' : '' }}">
                                {{ $day->format('d') }} {{ $bulanNames[(int)$bulan] }}
                                @if($holiday)
                                    <div class="libur-note">{{ $holiday->keterangan }}</div>
                                @endif
                                @if($att?->is_daring)
                                    <div class="daring-note"><i class="fa-solid fa-house-laptop"></i> Daring</div>
                                @endif
                            </td>
                            <td style="font-size:13px;">
                                @if($att?->check_in_at)
                                    <strong>{{ $att->check_in_at->format('H:i') }}</strong>
                                @else
                                    <span class="dash">—</span>
                                @endif
                            </td>
                            <td style="font-size:13px;">
                                @if($att?->check_out_at)
                                    <strong>{{ $att->check_out_at->format('H:i') }}</strong>
                                @else
                                    <span class="dash">—</span>
                                @endif
                            </td>
                            <td>
                                @if($bt === '')
                                    <span class="dash">—</span>
                                @else
                                    <div class="sb {{ $rect ? 'sb-rect' : '' }} {{ $bc }}">{{ $bt }}</div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <footer>© {{ date('Y') }} SMEGA Learn · SMK Negeri 1 Purbalingga</footer>
    </div>
</main>
</body>
</html>