<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kalender Sekolah | SMEGA Learn</title>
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

        /* ── HERO ── */
        .hero { background:linear-gradient(135deg,#3478f6 0%,#2147b8 100%); padding:24px 40px; color:white; }
        .hero-top { display:flex; justify-content:space-between; align-items:center; }
        .hero-title { font-size:15px; font-weight:700; margin-bottom:2px; }
        .hero-sub   { font-size:10px; color:#c5daff; }
        .hero-btn { width:34px; height:34px; border-radius:9px; background:rgba(255,255,255,.2); display:grid; place-items:center; color:white; font-size:14px; border:1px solid rgba(255,255,255,.25); cursor:pointer; }

        /* ── CONTENT ── */
        .content { padding:24px 40px; background:#f3f7ff; }

        /* ── CARDS ── */
        .card { background:white; border-radius:14px; padding:16px; margin-bottom:14px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
        .card-title { font-size:13px; font-weight:700; margin-bottom:12px; padding-bottom:10px; border-bottom:1px solid #f0f4fb; }

        /* ── NAVIGASI BULAN ── */
        .month-nav { display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:14px; }
        .month-title { font-size:15px; font-weight:700; text-align:center; flex:1; }
        .month-btn { width:34px; height:34px; border-radius:9px; background:#f3f7ff; color:#3478f6; display:grid; place-items:center; font-size:13px; flex-shrink:0; border:1px solid #e1eaf8; }
        .month-btn:hover { background:#e7efff; }
        .today-link { display:inline-block; font-size:11px; font-weight:600; color:#3478f6; margin-top:2px; }

        /* ── LEGENDA ── */
        .legend { display:flex; flex-wrap:wrap; gap:6px 12px; margin-bottom:12px; font-size:10px; color:#5b6b82; }
        .legend span { display:inline-flex; align-items:center; gap:5px; }
        .legend i { width:10px; height:10px; border-radius:3px; display:inline-block; }

        /* ── GRID KALENDER ── */
        .cal-head { display:grid; grid-template-columns:repeat(7,1fr); text-align:center; font-size:10px; font-weight:700; color:#8492a6; margin-bottom:6px; text-transform:uppercase; }
        .cal-head .sun { color:#dc2626; }
        .cal-grid { display:grid; grid-template-columns:repeat(7,1fr); gap:4px; }
        .cal-cell { aspect-ratio:1/1; border-radius:9px; background:#f7f9fd; display:flex; flex-direction:column; align-items:center; justify-content:center; font-size:12px; font-weight:600; color:#26364d; }
        .cal-cell.empty { background:transparent; }
        .cal-cell.sun { color:#dc2626; }
        .cal-cell.today { outline:2px solid #3478f6; outline-offset:-2px; }
        .cal-cell.t-libur    { background:#fee2e2; color:#b91c1c; }
        .cal-cell.t-ujian    { background:#ffedd5; color:#c2410c; }
        .cal-cell.t-kegiatan { background:#dbeafe; color:#1d4ed8; }
        .cal-cell.t-daring   { background:#ede9fe; color:#6d28d9; }
        .dots { display:flex; gap:2px; margin-top:3px; height:5px; }
        .dot { width:5px; height:5px; border-radius:50%; }
        .d-libur { background:#dc2626; } .d-ujian { background:#ea580c; } .d-kegiatan { background:#2563eb; } .d-daring { background:#7c3aed; }

        /* ── DAFTAR AGENDA ── */
        .ag-list { display:flex; flex-direction:column; gap:9px; }
        .ag-item { display:flex; align-items:center; gap:12px; background:#f7f9fd; border-radius:11px; padding:10px 12px; }
        .ag-date { width:42px; text-align:center; flex-shrink:0; }
        .ag-date b { display:block; font-size:18px; line-height:1; color:#1e293b; }
        .ag-date span { font-size:10px; color:#8492a6; text-transform:uppercase; }
        .ag-body { flex:1; min-width:0; }
        .ag-title { font-size:12px; font-weight:600; color:#1e293b; line-height:1.4; margin-bottom:3px; word-break:break-word; }
        .badge { display:inline-block; font-size:9px; font-weight:700; padding:2px 8px; border-radius:20px; text-transform:uppercase; }
        .b-libur { background:#fee2e2; color:#b91c1c; } .b-ujian { background:#ffedd5; color:#c2410c; } .b-kegiatan { background:#dbeafe; color:#1d4ed8; } .b-daring { background:#ede9fe; color:#6d28d9; }
        .ag-note { font-size:10px; color:#6d28d9; margin-top:4px; }
        .empty { text-align:center; padding:22px; color:#8492a6; font-size:11px; }
        .empty i { font-size:24px; margin-bottom:7px; opacity:.3; display:block; }

        footer { text-align:center; font-size:10px; color:#8492a6; padding:6px 0 10px; }

        @media (max-width:767px) {
            .sidebar    { display:none !important; }
            .bottom-nav { display:flex !important; }
            .main       { margin-left:0 !important; padding-bottom:72px; }
            .hero { padding:18px 16px; }
            .content { padding:14px 16px; }
        }

        @media (min-width:768px) {
            .cal-layout { display:grid; grid-template-columns:1.3fr 1fr; gap:24px; align-items:start; }
            .cal-layout .card { margin-bottom:0; }
        }
    </style>
</head>
<body>

@php
    $namaBulan  = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $hariSingkat = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
    $jenisLabel = ['libur'=>'Libur', 'kegiatan'=>'Kegiatan', 'ujian'=>'Ujian', 'daring'=>'Daring'];

    $daysInMonth = $first->daysInMonth;
    $offset      = $first->dayOfWeekIso - 1;   // Senin = 0, jadi kolom pertama selalu Senin
    $todayStr    = today()->format('Y-m-d');
    $isThisMonth = $first->isSameMonth(today());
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
    <a href="{{ route('siswa.kalender') }}"       class="sb-menu active"><i class="fa-solid fa-calendar-days"></i> Kalender Sekolah</a>
    <a href="{{ route('siswa.profil') }}"         class="sb-menu"><i class="fa-solid fa-user"></i> Profil Saya</a>
    <div class="sb-footer"><i class="fa-solid fa-circle-info"></i> <strong>SMEGA Learn</strong><br>Pantau kehadiranmu setiap hari.</div>
</aside>

<nav class="bottom-nav">
    <a href="{{ route('siswa.dashboard') }}">      <i class="fa-solid fa-house"></i><span>Beranda</span></a>
    <a href="{{ route('siswa.presensi.index') }}"> <i class="fa-solid fa-camera"></i><span>Presensi</span></a>
    <a href="{{ route('siswa.riwayat') }}">        <i class="fa-solid fa-clock-rotate-left"></i><span>Riwayat</span></a>
    <a href="{{ route('siswa.kalender') }}" class="active"><i class="fa-solid fa-calendar-days"></i><span>Kalender</span></a>
    <a href="{{ route('siswa.profil') }}">         <i class="fa-solid fa-user"></i><span>Profil</span></a>
</nav>

<main class="main">
    <div class="hero">
        <div class="hero-top">
            <div>
                <div class="hero-title">Kalender Sekolah</div>
                <div class="hero-sub">Hari libur, kegiatan, dan ujian</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hero-btn" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></button>
            </form>
        </div>
    </div>

    <div class="content">
        <div class="cal-layout">

            {{-- KALENDER BULANAN --}}
            <div class="card">
                <div class="month-nav">
                    <a class="month-btn" href="{{ route('siswa.kalender', ['bulan'=>$prev->month, 'tahun'=>$prev->year]) }}" title="Bulan sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
                    <div class="month-title">
                        {{ $namaBulan[$first->month] }} {{ $first->year }}
                        @unless($isThisMonth)
                            <br><a class="today-link" href="{{ route('siswa.kalender') }}">Kembali ke bulan ini</a>
                        @endunless
                    </div>
                    <a class="month-btn" href="{{ route('siswa.kalender', ['bulan'=>$next->month, 'tahun'=>$next->year]) }}" title="Bulan berikutnya"><i class="fa-solid fa-chevron-right"></i></a>
                </div>

                <div class="legend">
                    <span><i style="background:#fecaca;"></i> Libur</span>
                    <span><i style="background:#bfdbfe;"></i> Kegiatan</span>
                    <span><i style="background:#fed7aa;"></i> Ujian</span>
                    <span><i style="background:#ddd6fe;"></i> Daring</span>
                    <span><i style="background:#f7f9fd;border:1px solid #dbe4f3;"></i> Hari Sabtu libur</span>
                </div>

                <div class="cal-head">
                    <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div class="sun">Sab</div><div class="sun">Min</div>
                </div>

                <div class="cal-grid">
                    @for($i = 0; $i < $offset; $i++)
                        <div class="cal-cell empty"></div>
                    @endfor

                    @for($d = 1; $d <= $daysInMonth; $d++)
                        @php
                            $date    = $first->copy()->day($d);
                            $key     = $date->format('Y-m-d');
                            $dayEvts = $eventsByDate->get($key, collect());
                            $types   = $dayEvts->pluck('jenis')->unique();

                            // Warna kotak mengikuti jenis terpenting: libur > ujian > kegiatan
                            $tint = $types->contains('libur') ? 't-libur'
                                  : ($types->contains('ujian') ? 't-ujian'
                                  : ($types->contains('daring') ? 't-daring'
                                  : ($types->contains('kegiatan') ? 't-kegiatan' : '')));
                        @endphp
                        <div class="cal-cell {{ $tint }} {{ $date->isSaturday() ? 'sun' : '' }} {{ $key === $todayStr ? 'today' : '' }}">
                            {{ $d }}
                            <div class="dots">
                                @foreach($types as $t)
                                    <span class="dot d-{{ $t }}"></span>
                                @endforeach
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            {{-- DAFTAR AGENDA BULAN INI --}}
            <div class="card">
                <div class="card-title"><i class="fa-solid fa-list-check" style="color:#3478f6; margin-right:5px;"></i>Agenda {{ $namaBulan[$first->month] }} {{ $first->year }}</div>

                @if($events->isEmpty())
                    <div class="empty">
                        <i class="fa-regular fa-calendar-xmark"></i>
                        Tidak ada agenda di bulan ini
                    </div>
                @else
                    <div class="ag-list">
                        @foreach($events as $ev)
                        <div class="ag-item">
                            <div class="ag-date">
                                <b>{{ $ev->tanggal->day }}</b>
                                <span>{{ $hariSingkat[$ev->tanggal->dayOfWeek] }}</span>
                            </div>
                            <div class="ag-body">
                                <div class="ag-title">{{ $ev->keterangan }}</div>
                                <span class="badge b-{{ $ev->jenis }}">{{ $jenisLabel[$ev->jenis] ?? ucfirst($ev->jenis) }}</span>
                                @if($ev->jenis === 'daring')
                                    <div class="ag-note"><i class="fa-solid fa-house-laptop"></i> Absen dari mana saja, selfie tetap wajib</div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        <footer style="margin-top:14px;">© {{ date('Y') }} SMEGA Learn · SMK Negeri 1 Purbalingga</footer>
    </div>
</main>

</body>
</html>