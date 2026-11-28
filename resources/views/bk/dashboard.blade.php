<x-bk-layout title="Dashboard Kehadiran" subtitle="Pantau kehadiran dan tindak lanjuti masalah presensi siswa.">
<x-slot name="styles"><style>
:root{--primary:#3478f6;--primary-light:#eaf1ff;--background:#f4f7fc;--text:#26364d;--muted:#8492a6;--border:#e6edf7;}
.welcome{padding:22px 26px;color:white;border-radius:19px;background:linear-gradient(115deg,#3478f6 0%,#4e91fa 55%,#68a5ff 100%);margin-bottom:25px;position:relative;overflow:hidden;}
.welcome-content{position:relative;z-index:2;max-width:700px;}
.welcome-date{display:inline-flex;align-items:center;gap:8px;padding:5px 11px;background:rgba(255,255,255,.18);border-radius:8px;font-size:10px;color:#edf4ff;margin-bottom:14px;}
.welcome h2{font-size:20px;font-weight:700;margin-bottom:8px;}
.welcome p{font-size:11px;line-height:1.9;color:#edf4ff;}
.welcome-decoration{position:absolute;width:220px;height:220px;border:28px solid rgba(255,255,255,.1);border-radius:50%;right:30px;top:-100px;}
.section-title{font-size:16px;font-weight:700;margin-bottom:14px;}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;}
.stat-card{background:white;border:1px solid var(--border);border-radius:14px;padding:18px;display:flex;flex-direction:column;gap:4px;}
.stat-icon{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;font-size:16px;margin-bottom:4px;}
.blue{background:#e8f0ff;color:#3478f6;}.green{background:#dcfce7;color:#15803d;}.yellow{background:#fef3c7;color:#b45309;}.red{background:#fee2e2;color:#dc2626;}
.stat-label{font-size:11px;color:var(--muted);}.stat-number{font-size:24px;font-weight:700;}
.grid-main{display:grid;grid-template-columns:1.6fr 1fr;gap:18px;margin-bottom:18px;}
.bottom-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;}
.filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;}
.filters select,.filters input{font-family:inherit;font-size:11px;padding:8px 10px;border:1px solid #dce5f2;border-radius:8px;background:white;}
.filter-btn{font-family:inherit;font-size:11px;padding:8px 14px;background:#3478f6;color:white;border:none;border-radius:8px;cursor:pointer;display:inline-flex;align-items:center;gap:5px;}
.status{display:inline-block;padding:4px 9px;border-radius:20px;font-size:10px;font-weight:500;}
.status-late{background:#fef3c7;color:#92400e;}.status-absent{background:#fee2e2;color:#b91c1c;}.status-present{background:#dcfce7;color:#166534;}
.chart-row{margin-bottom:18px;}.chart-label{display:flex;justify-content:space-between;font-size:11px;margin-bottom:7px;}
.bar{height:8px;background:#edf2fb;border-radius:20px;overflow:hidden;}.bar-fill{height:100%;border-radius:20px;}
.trend{display:flex;align-items:flex-end;justify-content:space-around;height:130px;gap:10px;padding-top:10px;border-bottom:1px solid var(--border);}
.trend-item{display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;flex:1;gap:7px;font-size:10px;color:var(--muted);}
.trend-bar{width:65%;max-width:30px;background:linear-gradient(#65a4ff,#3478f6);border-radius:5px 5px 0 0;min-height:4px;}
.activity-panel .activity-heading{font-size:14px;margin-bottom:12px;}
.activity-panel .activity-list{display:flex;flex-direction:column;}
.activity-item{display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid #edf1f7;}
.activity-item:last-child{border-bottom:none;}
.activity-icon{width:33px;height:33px;min-width:33px;border-radius:9px;display:grid;place-items:center;background:#e8f0ff;color:#3478f6;font-size:12px;}
.activity-info{min-width:0;}.activity-info h4{font-size:11px;font-weight:600;margin-bottom:2px;}
.activity-info p{font-size:10px;color:var(--muted);margin:0;}
.activity-time{font-size:10px;white-space:nowrap;margin-left:auto;color:var(--muted);}
.actions{display:flex;flex-wrap:wrap;gap:9px;margin-top:14px;}
.btn-outline{display:inline-flex;align-items:center;gap:6px;color:#3478f6;border:1px solid #cbdcff;border-radius:9px;padding:9px 12px;font-size:11px;}
.btn-outline:hover{background:#eaf1ff;}
.note{background:#eef5ff;color:#476181;border-radius:10px;padding:12px;font-size:11px;line-height:1.7;margin-top:14px;}
.footer{text-align:center;font-size:11px;color:var(--muted);padding:18px 0 4px;}
.notice-success{background:#dcfce7;border:1px solid #86efac;color:#166534;padding:10px 14px;border-radius:9px;font-size:12px;margin-bottom:14px;}
.notice-error{background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:10px 14px;border-radius:9px;font-size:12px;margin-bottom:14px;}
@media(max-width:1000px){.stats{grid-template-columns:repeat(2,1fr);}.grid-main,.bottom-grid{grid-template-columns:1fr;}}
@media(max-width:500px){.stats{grid-template-columns:1fr 1fr;}}
</style></x-slot>

@if(session('success'))<div class="notice-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>@endif
@if(session('error'))<div class="notice-error"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>@endif

<section class="welcome">
    <div class="welcome-content">
        <div class="welcome-date">{{ now()->translatedFormat('l, d F Y') }}</div>
        <h2>Halo, Guru BK! 👋</h2>
        <p>Pantau siswa yang belum hadir, identifikasi keterlambatan, dan lihat perkembangan kehadiran siswa dalam satu dashboard.</p>
    </div>
    <div class="welcome-decoration"></div>
</section>

<h2 class="section-title">Ringkasan Kehadiran Hari Ini</h2>
<section class="stats">
    <div class="stat-card"><div class="stat-icon blue"><i class="fa-solid fa-users"></i></div><div class="stat-label">Total Siswa</div><div class="stat-number">{{ $totalSiswa }}</div></div>
    <div class="stat-card"><div class="stat-icon green"><i class="fa-solid fa-user-check"></i></div><div class="stat-label">Hadir</div><div class="stat-number">{{ $hadir }}</div></div>
    <div class="stat-card"><div class="stat-icon yellow"><i class="fa-solid fa-clock"></i></div><div class="stat-label">Terlambat</div><div class="stat-number">{{ $terlambat }}</div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fa-solid fa-user-xmark"></i></div><div class="stat-label">Belum Hadir</div><div class="stat-number">{{ $belumHadir }}</div></div>
</section>

<section class="grid-main">
    <div class="panel">
        <h3 class="panel-title"><i class="fa-solid fa-list-check"></i> Siswa Perlu Dipantau</h3>
        <form class="filters" id="filterForm" method="GET" action="{{ route('bk.dashboard') }}">
            <select id="filterKelas"><option value="">Semua Kelas</option>@foreach($daftarKelas as $kelas)<option value="{{ $kelas }}">{{ $kelas }}</option>@endforeach</select>
            <input type="date" id="filterTanggal">
            <select id="filterStatus"><option value="">Semua Status</option><option value="Terlambat">Terlambat</option><option value="Belum Hadir">Belum Hadir</option></select>
            <button type="submit" class="filter-btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama Siswa</th><th>Kelas</th><th>Waktu</th><th>Status</th></tr></thead>
                <tbody id="studentRows">
                    @forelse($siswaPerluDipantau as $siswa)
                        @php
                            $presensi = $siswa->attendances->first();
                            if (!$presensi || !$presensi->check_in_at) { $status='Belum Hadir'; $statusClass='status-absent'; }
                            elseif ($presensi->check_in_status==='terlambat') { $status='Terlambat'; $statusClass='status-late'; }
                            else { $status='Hadir'; $statusClass='status-present'; }
                        @endphp
                        <tr data-kelas="{{ $siswa->kelas }}" data-status="{{ $status }}" data-tanggal="{{ $presensi?->attendance_date }}">
                            <td>{{ $siswa->nama_lengkap }}</td>
                            <td>{{ $siswa->kelas ?? '-' }}</td>
                            <td>{{ $presensi?->check_in_at ? \Carbon\Carbon::parse($presensi->check_in_at)->format('H:i') : '-' }}</td>
                            <td><span class="status {{ $statusClass }}">{{ $status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;padding:25px;color:#8492a6;">Tidak ada siswa yang perlu dipantau.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="panel">
        <h3 class="panel-title"><i class="fa-solid fa-chart-pie"></i> Komposisi Kehadiran</h3>
        <div class="chart-row"><div class="chart-label"><span>Hadir</span><span>{{ $persenHadir }}%</span></div><div class="bar"><div class="bar-fill" style="width:{{ $persenHadir }}%;background:#22c55e;"></div></div></div>
        <div class="chart-row"><div class="chart-label"><span>Terlambat</span><span>{{ $persenTerlambat }}%</span></div><div class="bar"><div class="bar-fill" style="width:{{ $persenTerlambat }}%;background:#f59e0b;"></div></div></div>
        <div class="chart-row"><div class="chart-label"><span>Belum Hadir</span><span>{{ $persenBelumHadir }}%</span></div><div class="bar"><div class="bar-fill" style="width:{{ $persenBelumHadir }}%;background:#ef4444;"></div></div></div>
        <p style="color:#8492a6;font-size:11px;margin-top:8px;">Komposisi kehadiran berdasarkan data presensi hari ini.</p>
    </div>
</section>

<section class="bottom-grid">
    <div class="panel">
        <h3 class="panel-title"><i class="fa-solid fa-chart-line"></i> Tren Kehadiran Harian</h3>
        <div class="trend">
            @foreach($trenKehadiran as $tren)
                <div class="trend-item">
                    <div class="trend-bar" style="height:{{ $tren['persentase'] }}%;" title="{{ $tren['tanggal'] }}: {{ $tren['persentase'] }}%"></div>
                    <span>{{ $tren['label'] }}</span>
                </div>
            @endforeach
        </div>
        <p style="color:#8492a6;font-size:11px;margin-top:12px;">Persentase kehadiran lima hari terakhir.</p>
    </div>
    <div class="panel activity-panel">
        <h3 class="activity-heading panel-title"><i class="fa-solid fa-bell"></i> Aktivitas Presensi Terbaru</h3>
        <div class="activity-list">
            @forelse($aktivitasTerbaru as $aktivitas)
                @php
                    if($aktivitas->check_out_at){$jenis='Presensi pulang';$waktu=$aktivitas->check_out_at;$ikon='fa-right-from-bracket';}
                    elseif($aktivitas->check_in_at){$jenis='Presensi masuk';$waktu=$aktivitas->check_in_at;$ikon='fa-right-to-bracket';}
                    else{$jenis='Aktivitas presensi';$waktu=$aktivitas->created_at;$ikon='fa-clock';}
                @endphp
                <div class="activity-item">
                    <div class="activity-icon"><i class="fa-solid {{ $ikon }}"></i></div>
                    <div class="activity-info"><h4>{{ $aktivitas->student->nama_lengkap ?? '-' }}</h4><p>{{ $jenis }}</p></div>
                    <div class="activity-time">{{ \Carbon\Carbon::parse($waktu)->format('H:i') }}</div>
                </div>
            @empty
                <div style="text-align:center;padding:20px;font-size:11px;color:#8492a6;">Belum ada aktivitas hari ini.</div>
            @endforelse
        </div>
    </div>
</section>

<div class="panel">
    <h3 class="panel-title"><i class="fa-solid fa-clipboard-pen"></i> Tindak Lanjut dan Laporan</h3>
    <p style="color:#8492a6;font-size:11px;margin-bottom:4px;">Catat pembinaan dan siapkan laporan kehadiran untuk evaluasi.</p>
    <div class="actions">
        <a href="{{ route('bk.riwayat-presensi') }}" class="btn-outline"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Siswa</a>
        <a href="{{ route('bk.tindak-lanjut') }}" class="btn-outline"><i class="fa-solid fa-clipboard-list"></i> Catatan Pembinaan</a>
        <a href="{{ route('bk.laporan') }}" class="btn-outline"><i class="fa-solid fa-file-excel"></i> Laporan Excel</a>
    </div>
</div>

<div class="footer">© {{ date('Y') }} SMEGA Learn · SMK Negeri 1 Purbalingga</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filterForm');
    if (!form) return;
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const kelas = document.getElementById('filterKelas').value;
        const tanggal = document.getElementById('filterTanggal').value;
        const status = document.getElementById('filterStatus').value;
        const rows = document.querySelectorAll('#studentRows tr[data-kelas]');
        let n = 0;
        rows.forEach(function (row) {
            const show = (!kelas||row.dataset.kelas===kelas) && (!tanggal||row.dataset.tanggal===tanggal) && (!status||row.dataset.status===status);
            row.style.display = show ? '' : 'none';
            if(show) n++;
        });
        const emp = document.getElementById('filterEmpty');
        if(n===0 && !emp){
            const tr=document.createElement('tr'); tr.id='filterEmpty';
            tr.innerHTML='<td colspan="4" style="text-align:center;padding:25px;color:#8492a6;">Tidak ada data sesuai filter.</td>';
            document.getElementById('studentRows').appendChild(tr);
        } else if(n>0 && emp) emp.remove();
    });
});
</script>

</x-bk-layout>
