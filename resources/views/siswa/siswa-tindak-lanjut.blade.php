<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tindak Lanjut | SMEGA Learn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        html { overflow-y: scroll; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',Arial,sans-serif; background:#f3f7ff; color:#26364d; }
        a { text-decoration:none; }

        /* ── HERO ── */
        .hero { background:linear-gradient(135deg,#3478f6 0%,#2147b8 100%); padding:24px 40px; color:white; }
        .hero-top { display:flex; justify-content:space-between; align-items:center; }
        .hero-title { font-size:15px; font-weight:700; margin-bottom:2px; }
        .hero-sub   { font-size:10px; color:#c5daff; }
        .hero-btn { width:34px; height:34px; border-radius:9px; background:rgba(255,255,255,.2); display:grid; place-items:center; color:white; font-size:14px; border:1px solid rgba(255,255,255,.25); cursor:pointer; }

        /* ── CONTENT ── */
        .content { padding:24px 40px; background:#f3f7ff; }

        /* ── RINGKASAN ── */
        .summary { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin-bottom:16px; }
        .sum-card { background:white; border:1px solid #e5edf8; border-radius:14px; padding:16px; text-align:center; box-shadow:0 1px 4px rgba(0,0,0,.04); }
        .sum-num { font-size:24px; font-weight:800; margin-bottom:4px; }
        .sum-label { font-size:11px; color:#8492a6; }
        .c-blue { color:#3478f6; } .c-orange { color:#d97706; } .c-green { color:#16a34a; }

        /* ── INFO ── */
        .info { display:flex; gap:12px; align-items:flex-start; background:#eaf2ff; border:1px solid #d3e3ff; border-radius:14px; padding:14px 16px; margin-bottom:20px; font-size:12px; line-height:1.7; color:#2f4a7d; }
        .info i { margin-top:3px; color:#3478f6; }

        /* ── DAFTAR ── */
        .section-title { font-size:12px; font-weight:700; color:#8492a6; letter-spacing:.6px; text-transform:uppercase; margin-bottom:12px; }
        .list { display:flex; flex-direction:column; gap:12px; }
        .item { display:flex; align-items:center; gap:14px; background:white; border:1px solid #e5edf8; border-radius:14px; padding:16px; box-shadow:0 1px 4px rgba(0,0,0,.04); }
        .item-icon { width:42px; height:42px; flex-shrink:0; display:grid; place-items:center; border-radius:12px; background:#e8f0ff; color:#3478f6; font-size:16px; }
        .item-body { flex:1; min-width:0; }
        .item-title { font-size:14px; font-weight:700; margin-bottom:4px; }
        .item-date { font-size:12px; color:#8492a6; }
        .item-date i { margin-right:5px; }
        .badge { display:inline-block; padding:6px 11px; border-radius:20px; font-size:11px; font-weight:700; white-space:nowrap; }
        .st-belum { color:#c26a14; background:#fff0dc; }
        .st-proses { color:#245ec8; background:#e3edff; }
        .st-selesai { color:#168044; background:#dcfce7; }

        /* ── KOSONG ── */
        .empty { background:white; border:1px solid #e5edf8; border-radius:14px; padding:44px 20px; text-align:center; box-shadow:0 1px 4px rgba(0,0,0,.04); }
        .empty i { font-size:34px; color:#86efac; margin-bottom:14px; }
        .empty h3 { font-size:14px; margin-bottom:6px; }
        .empty p { font-size:12px; color:#8492a6; line-height:1.7; }

        footer { text-align:center; font-size:10px; color:#8492a6; padding:20px 0 24px; }

        @media (max-width:767px) {
            .hero { padding:18px 16px; }
            .content { padding:14px 16px; }
            .item { align-items:flex-start; flex-wrap:wrap; }
            .item .badge { margin-left:56px; }
        }
        @media (max-width:520px) { .summary { grid-template-columns:1fr; } }
    </style>
</head>
<body>

@php
    $namaBulan = [
        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
        7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember',
    ];

    $total   = $catatan->count();
    $proses  = $catatan->whereIn('status', ['Belum Ditangani', 'Dalam Proses'])->count();
    $selesai = $catatan->where('status', 'Selesai')->count();
@endphp

@include('siswa._nav', ['active' => 'tindaklanjut'])

<main class="siswa-main">
    <div class="hero">
        <div class="hero-top">
            <div>
                <div class="hero-title">Tindak Lanjut</div>
                <div class="hero-sub">Pendampingan dari Guru BK untukmu</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hero-btn" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></button>
            </form>
        </div>
    </div>

    <div class="content">

        <section class="summary">
            <div class="sum-card">
                <div class="sum-num c-blue">{{ $total }}</div>
                <div class="sum-label">Total Tindak Lanjut</div>
            </div>
            <div class="sum-card">
                <div class="sum-num c-orange">{{ $proses }}</div>
                <div class="sum-label">Sedang Berjalan</div>
            </div>
            <div class="sum-card">
                <div class="sum-num c-green">{{ $selesai }}</div>
                <div class="sum-label">Selesai</div>
            </div>
        </section>

        <div class="info">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                Tindak lanjut adalah pendampingan dari Guru BK supaya kamu bisa kembali nyaman dan disiplin di sekolah.
                Rincian pembahasannya disampaikan langsung oleh Guru BK, jadi temui beliau kalau ada yang ingin ditanyakan.
            </div>
        </div>

        <div class="section-title">Daftar Tindak Lanjut</div>

        @forelse($catatan as $c)
            @php
                $icon = match ($c->problem_type) {
                    'Pemanggilan siswa'           => 'fa-user-check',
                    'Konseling individu'          => 'fa-comments',
                    'Koordinasi wali kelas'       => 'fa-people-roof',
                    'Komunikasi dengan orang tua' => 'fa-phone',
                    'Pemantauan lanjutan'         => 'fa-eye',
                    default                       => 'fa-clipboard-list',
                };

                $statusClass = match ($c->status) {
                    'Selesai'      => 'st-selesai',
                    'Dalam Proses' => 'st-proses',
                    default        => 'st-belum',
                };

                $tgl = $c->follow_up_date ?? $c->created_at;
            @endphp

            @if($loop->first)<div class="list">@endif

            <div class="item">
                <div class="item-icon"><i class="fa-solid {{ $icon }}"></i></div>
                <div class="item-body">
                    <div class="item-title">{{ $c->problem_type }}</div>
                    <div class="item-date">
                        <i class="fa-regular fa-calendar"></i>{{ $tgl->format('d') }} {{ $namaBulan[$tgl->month] }} {{ $tgl->year }}
                    </div>
                </div>
                <span class="badge {{ $statusClass }}">{{ $c->status }}</span>
            </div>

            @if($loop->last)</div>@endif
        @empty
            <div class="empty">
                <i class="fa-solid fa-circle-check"></i>
                <h3>Belum ada tindak lanjut</h3>
                <p>Kamu belum memiliki catatan pendampingan dari Guru BK.<br>Pertahankan kehadiranmu ya!</p>
            </div>
        @endforelse

        <footer>© {{ date('Y') }} SMEGA Learn · SMK Negeri 1 Purbalingga</footer>
    </div>
</main>
</body>
</html>