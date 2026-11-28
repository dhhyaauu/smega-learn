<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Presensi Hari Ini | SMEGA Learn</title>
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

        /* ── CARDS ── */
        .card { background:white; border-radius:14px; padding:16px; margin-bottom:14px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
        .card-title { font-size:13px; font-weight:700; margin-bottom:12px; padding-bottom:10px; border-bottom:1px solid #f0f4fb; }

        /* ── STATUS BARIS ── */
        .status-row { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:14px; }
        .status-box { background:#f7f9fd; border-radius:10px; padding:10px 12px; }
        .status-lbl { font-size:10px; color:#8492a6; margin-bottom:4px; }
        .status-val { font-size:14px; font-weight:700; }

        /* ── KAMERA ── */
        .cam-wrap { background:#111; border-radius:10px; overflow:hidden; position:relative; margin-bottom:10px; aspect-ratio:4/3; display:flex; align-items:center; justify-content:center; }
        .cam-wrap video, .cam-wrap img { width:100%; height:100%; object-fit:cover; }
        .cam-wrap video { transform:scaleX(-1); }
        .gps-row { display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:12px; }
        #gps-status { font-size:11px; }
        #btn-refresh-gps { font-size:11px; color:#3478f6; background:none; border:none; cursor:pointer; white-space:nowrap; font-family:inherit; }

        /* ── BUTTONS ── */
        .btn-row { display:flex; gap:8px; }
        .btn { font-family:inherit; font-size:12px; font-weight:600; padding:10px 14px; border-radius:9px; border:none; cursor:pointer; flex:1; display:flex; align-items:center; justify-content:center; gap:6px; transition:.15s; }
        .btn-primary { background:#3478f6; color:white; }
        .btn-primary:hover { background:#2563eb; }
        .btn-gray    { background:#6b7280; color:white; }
        .btn-green   { background:#16a34a; color:white; }
        .btn-green:hover { background:#15803d; }
        .btn-green:disabled,.btn-green.disabled { background:#9ca3af; cursor:not-allowed; }

        /* ── NOTICE ── */
        .notice { padding:10px 13px; border-radius:9px; font-size:11px; margin-bottom:12px; }
        .notice-success { background:#dcfce7; color:#166534; }
        .notice-error   { background:#fee2e2; color:#b91c1c; }
        .notice-warn    { background:#fef9c3; color:#92400e; display:flex; align-items:flex-start; gap:7px; }

        .notice-daring  { background:#ede9fe; color:#5b21b6; display:flex; align-items:flex-start; gap:7px; line-height:1.5; }

        /* ── FORM IZIN ── */
        .form-group { margin-bottom:12px; }
        .form-label { font-size:11px; font-weight:600; color:#374151; display:block; margin-bottom:5px; }
        .form-control { width:100%; font-family:inherit; font-size:12px; padding:9px 11px; border:1.5px solid #dce5f2; border-radius:9px; background:white; color:#26364d; }
        .form-control:focus { outline:none; border-color:#3478f6; }
        .form-control:disabled { background:#f3f4f6; color:#9ca3af; }
        .btn-submit-izin { width:100%; font-family:inherit; font-size:12px; font-weight:700; padding:11px; border-radius:9px; border:none; background:#3478f6; color:white; cursor:pointer; }
        .btn-submit-izin:disabled { background:#9ca3af; cursor:not-allowed; }

        footer { text-align:center; font-size:10px; color:#8492a6; padding:6px 0 10px; }

        @media (max-width:767px) {
            .sidebar    { display:none !important; }
            .bottom-nav { display:flex !important; }
            .main       { margin-left:0 !important; padding-bottom:72px; }
            .hero { padding: 18px 16px; }
            .content { padding: 14px 16px; }
        }

        @media (min-width: 768px) {
            .two-col { display:grid; grid-template-columns:1fr 1fr; gap:24px; }
            .two-col .card { margin-bottom:0; }
        }
    </style>
</head>
<body>

@php
    $user    = auth()->user();
    $student = $student ?? $user->student;

    // Hari libur (Sabtu atau libur kalender). Nilai ini dikirim dari controller, fallback ke pengecekan langsung.
    $isHoliday = $isHoliday ?? now()->isSaturday();

    // Event daring hari ini untuk angkatan siswa ini (dikirim controller). Kalau ada, radius sekolah tidak dicek.
    $daring = $daring ?? null;

    $studentRecord   = $student;
    $alreadyCheckedIn = false;
    if ($studentRecord) {
        $alreadyCheckedIn = \App\Models\Attendance::where('student_id', $studentRecord->id)
            ->whereDate('attendance_date', today()->format('Y-m-d'))
            ->whereNotNull('check_in_at')
            ->exists();
    }
@endphp

<aside class="sidebar">
    <div class="sb-brand">
        <div class="sb-brand-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div><div class="sb-brand-name">SMEGA Learn</div><div class="sb-brand-sub">Learning Management System</div></div>
    </div>
    <div class="sb-menu-title">Menu Siswa</div>
    <a href="{{ route('siswa.dashboard') }}"      class="sb-menu"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a href="{{ route('siswa.presensi.index') }}" class="sb-menu active"><i class="fa-solid fa-camera"></i> Presensi Hari Ini</a>
    <a href="{{ route('siswa.riwayat') }}"        class="sb-menu"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Presensi</a>
    <a href="{{ route('siswa.kalender') }}"       class="sb-menu"><i class="fa-solid fa-calendar-days"></i> Kalender Sekolah</a>
    <a href="{{ route('siswa.profil') }}"         class="sb-menu"><i class="fa-solid fa-user"></i> Profil Saya</a>
    <div class="sb-footer"><i class="fa-solid fa-circle-info"></i> <strong>SMEGA Learn</strong><br>Pantau kehadiranmu setiap hari.</div>
</aside>

<nav class="bottom-nav">
    <a href="{{ route('siswa.dashboard') }}">      <i class="fa-solid fa-house"></i><span>Beranda</span></a>
    <a href="{{ route('siswa.presensi.index') }}" class="active"><i class="fa-solid fa-camera"></i><span>Presensi</span></a>
    <a href="{{ route('siswa.riwayat') }}">        <i class="fa-solid fa-clock-rotate-left"></i><span>Riwayat</span></a>
    <a href="{{ route('siswa.kalender') }}">       <i class="fa-solid fa-calendar-days"></i><span>Kalender</span></a>
    <a href="{{ route('siswa.profil') }}">         <i class="fa-solid fa-user"></i><span>Profil</span></a>
</nav>

<main class="main">
    <div class="hero">
        <div class="hero-top">
            <div>
                <div class="hero-title">Presensi Hari Ini</div>
                <div class="hero-sub">{{ now()->translatedFormat('l, d F Y') }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hero-btn" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></button>
            </form>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
        <div class="notice notice-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="notice notice-error"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
        <div class="notice notice-error">
            <i class="fa-solid fa-circle-exclamation"></i> <strong>Pengajuan gagal dikirim:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        @if($isHoliday)
        <div class="notice notice-warn">
            <i class="fa-solid fa-umbrella-beach" style="margin-top:1px; flex-shrink:0;"></i>
            <span>Hari ini libur. Presensi tidak dibuka.</span>
        </div>
        @endif

        @if($daring && !$isHoliday)
        <div class="notice notice-daring">
            <i class="fa-solid fa-house-laptop" style="margin-top:2px; flex-shrink:0;"></i>
            <span><strong>Hari ini daring:</strong> {{ $daring->keterangan }}. Absen bisa dari mana saja, lokasi tidak dibatasi. Selfie tetap wajib.</span>
        </div>
        @endif

        <div class="two-col">
            <div class="card">
                <div class="card-title"><i class="fa-solid fa-camera" style="color:#3478f6; margin-right:5px;"></i>Absen Hadir</div>

                <div class="status-row">
                    <div class="status-box">
                        <div class="status-lbl">Absen Masuk</div>
                        <div class="status-val" id="status-in">Memuat...</div>
                    </div>
                    <div class="status-box">
                        <div class="status-lbl">Absen Pulang</div>
                        <div class="status-val" id="status-out">Memuat...</div>
                    </div>
                </div>

                {{-- Pesan fase waktu dari server (mis. "Absen masuk sudah ditutup...") --}}
                <div id="phase-box" class="notice notice-warn" style="display:none;">
                    <i class="fa-solid fa-clock" style="margin-top:1px; flex-shrink:0;"></i>
                    <span id="phase-text"></span>
                </div>

                <div class="cam-wrap">
                    <video id="camera-stream" autoplay playsinline muted></video>
                    <canvas id="photo-canvas" style="display:none;"></canvas>
                    <img id="photo-preview" style="display:none;" alt="Preview selfie">
                </div>

                <div class="gps-row">
                    <span id="gps-status" style="color:#3478f6;">Mencari lokasi GPS...</span>
                    <button type="button" id="btn-refresh-gps"><i class="fa-solid fa-rotate"></i> Refresh</button>
                </div>

                <div id="result-box" class="notice" style="display:none;"></div>

                <div class="btn-row">
                    <button type="button" id="btn-capture" class="btn btn-primary"><i class="fa-solid fa-camera"></i> Ambil Foto</button>
                    <button type="button" id="btn-retake"  class="btn btn-gray"    style="display:none;">Ulangi</button>
                    <button type="button" id="btn-submit"  class="btn btn-green disabled" disabled>Kirim Presensi</button>
                </div>
            </div>

            <div class="card">
                <div class="card-title"><i class="fa-solid fa-file-medical" style="color:#d97706; margin-right:5px;"></i>Pengajuan Izin / Sakit</div>

                @if($alreadyCheckedIn)
                <div class="notice notice-warn">
                    <i class="fa-solid fa-triangle-exclamation" style="margin-top:1px; flex-shrink:0;"></i>
                    <span>Anda sudah absen hari ini, form izin dikunci.</span>
                </div>
                @endif

                <form action="{{ route('siswa.izin.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Status <span style="color:#ef4444;">*</span></label>
                        <select name="jenis_izin" class="form-control" {{ $alreadyCheckedIn ? 'disabled' : 'required' }}>
                            <option value="">-- Pilih Status --</option>
                            <option value="sakit" {{ old('jenis_izin') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="izin"  {{ old('jenis_izin') === 'izin'  ? 'selected' : '' }}>Izin</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai <span style="color:#ef4444;">*</span></label>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="form-control" {{ $alreadyCheckedIn ? 'disabled' : 'required' }}>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai <span style="color:#ef4444;">*</span></label>
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="form-control" {{ $alreadyCheckedIn ? 'disabled' : 'required' }}>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alasan Lengkap <span style="color:#ef4444;">*</span></label>
                        <textarea name="alasan" rows="3" class="form-control" placeholder="Tuliskan alasanmu..." {{ $alreadyCheckedIn ? 'disabled' : 'required' }}>{{ old('alasan') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Bukti (Foto/PDF)</label>
                        <input type="file" name="file_pendukung" class="form-control" accept="image/*,.pdf" {{ $alreadyCheckedIn ? 'disabled' : '' }}>
                    </div>

                    <button type="submit" class="btn-submit-izin" {{ $alreadyCheckedIn ? 'disabled' : '' }}>
                        <i class="fa-solid fa-paper-plane"></i> Kirim Pengajuan
                    </button>
                </form>
            </div>
        </div>

        <footer>© {{ date('Y') }} SMEGA Learn · SMK Negeri 1 Purbalingga</footer>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const URL_STATUS   = @json(route('siswa.presensi.status'));
    const URL_CHECKIN  = @json(route('siswa.presensi.checkin'));
    const URL_CHECKOUT = @json(route('siswa.presensi.checkout'));
    const IS_HOLIDAY   = @json((bool) $isHoliday);
    let isDaring       = @json((bool) $daring);   // hari daring: lokasi tidak wajib (dikonfirmasi ulang oleh status dari server)
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;

    const video      = document.getElementById('camera-stream');
    const canvas     = document.getElementById('photo-canvas');
    const preview    = document.getElementById('photo-preview');
    const gpsStatus  = document.getElementById('gps-status');
    const btnCapture = document.getElementById('btn-capture');
    const btnRetake  = document.getElementById('btn-retake');
    const btnSubmit  = document.getElementById('btn-submit');
    const btnGps     = document.getElementById('btn-refresh-gps');
    const statusIn   = document.getElementById('status-in');
    const statusOut  = document.getElementById('status-out');
    const resultBox  = document.getElementById('result-box');
    const phaseBox   = document.getElementById('phase-box');
    const phaseText  = document.getElementById('phase-text');

    // mode: 'checkin' | 'checkout' | null (ditentukan SERVER dari jam), 'holiday' saat Minggu
    let photoBlob = null, coords = null, mode = null;
    let gpsWatchId = null;
    let submitting = false;
    let statusLoaded = false;

    // Teks tombol utama untuk tiap fase dari server
    const PHASE_LABEL = {
        masuk:           'Absen Masuk',
        pulang:          'Absen Pulang',
        menunggu_pulang: 'Menunggu jam pulang',
        masuk_ditutup:   'Absen masuk ditutup',
        ditutup:         'Presensi ditutup',
        selesai:         '✓ Selesai',
        izin:            'Izin / Sakit',
    };

    function showResult(msg, ok) {
        resultBox.textContent = msg;
        resultBox.className = 'notice ' + (ok ? 'notice-success' : 'notice-error');
        resultBox.style.display = 'block';
    }

    function setPhaseMessage(msg) {
        if (msg) { phaseText.textContent = msg; phaseBox.style.display = 'flex'; }
        else     { phaseBox.style.display = 'none'; }
    }

    function setCaptureEnabled(on) {
        btnCapture.disabled = !on;
        btnCapture.style.opacity = on ? '' : '.5';
        btnCapture.style.cursor  = on ? '' : 'not-allowed';
    }

    // Hari libur: kunci semua tombol presensi
    function lockForHoliday() {
        mode = 'holiday';
        statusIn.textContent  = 'Libur';
        statusOut.textContent = 'Libur';
        btnSubmit.textContent = 'Libur';
        setCaptureEnabled(false);
        btnGps.disabled = true;
        btnGps.style.opacity = '.5';
        gpsStatus.style.color = '#8492a6';
        gpsStatus.textContent = 'Presensi tidak dibuka hari ini.';
        checkReady();
    }

    // Terapkan status dari server ke tampilan
    function applyStatus(d) {
        const phase = d.phase;
        mode = d.mode; // 'checkin' | 'checkout' | null
        isDaring = !!d.is_daring;

        // Kotak Absen Masuk
        if (d.checked_in)            statusIn.textContent = d.check_in_time + (d.status === 'terlambat' ? ' ⚠' : ' ✓');
        else if (phase === 'izin')   statusIn.textContent = 'Izin / Sakit';
        else if (phase === 'masuk')  statusIn.textContent = 'Belum absen';
        else                         statusIn.textContent = 'Tidak absen masuk';

        // Kotak Absen Pulang
        if (d.checked_out)           statusOut.textContent = d.check_out_time + ' ✓';
        else if (phase === 'izin')   statusOut.textContent = 'Izin / Sakit';
        else if (phase === 'ditutup') statusOut.textContent = 'Tidak absen pulang';
        else                         statusOut.textContent = 'Belum absen';

        // Tombol utama
        if (!submitting) {
            btnSubmit.textContent = PHASE_LABEL[phase] || 'Kirim Presensi';
        }
        setCaptureEnabled(mode === 'checkin' || mode === 'checkout');
        setPhaseMessage(d.message);
    }

    async function loadStatus() {
        if (IS_HOLIDAY) { lockForHoliday(); return; }
        try {
            const res  = await fetch(URL_STATUS, { headers: { 'Accept': 'application/json' } });
            const json = await res.json();
            const d    = json.data;

            if (d.is_holiday) { lockForHoliday(); return; }

            applyStatus(d);
            statusLoaded = true;
        } catch(e) {
            // Saat pemuatan pertama gagal, tampilkan tanda strip. Saat refresh otomatis gagal, biarkan tampilan lama.
            if (!statusLoaded) {
                statusIn.textContent = '-'; statusOut.textContent = '-';
                mode = null;
                setPhaseMessage('Gagal memuat status presensi. Muat ulang halaman.');
            }
        }
        checkReady();
    }

    async function startCamera() {
        try {
            const s = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
            video.srcObject = s;
        } catch(err) {
            showResult('Akses kamera ditolak atau tidak ditemukan.', false);
        }
    }

    // GPS: ambil beberapa pembacaan lalu pakai yang paling akurat.
    // Pembacaan pertama biasanya masih kasar (hasil tebakan Wi-Fi/IP), akurasi membaik setelah beberapa detik.
    function getLocation() {
        if (gpsWatchId !== null) { navigator.geolocation.clearWatch(gpsWatchId); gpsWatchId = null; }
        coords = null;
        gpsStatus.style.color = '#3478f6';
        gpsStatus.textContent = 'Mencari lokasi GPS...';
        checkReady();
        if (!navigator.geolocation) { gpsStatus.textContent = '❌ Browser tidak mendukung GPS.'; return; }

        const TARGET_ACCURACY = 30;   // meter, berhenti kalau sudah sebagus ini
        const MAX_WAIT = 15000;       // ms, batas waktu menunggu
        let best = null;
        let timer = null;

        const finish = () => {
            clearTimeout(timer);
            if (gpsWatchId !== null) { navigator.geolocation.clearWatch(gpsWatchId); gpsWatchId = null; }
            if (!best) {
                gpsStatus.style.color = '#dc2626';
                gpsStatus.textContent = isDaring ? 'Lokasi tidak didapat (tidak wajib saat daring).' : '❌ Gagal dapat lokasi.'; checkReady();
                return;
            }
            coords = { latitude: best.latitude, longitude: best.longitude, accuracy: best.accuracy };
            gpsStatus.style.color = '#16a34a';
            gpsStatus.textContent = '✅ Lokasi didapat (±' + best.accuracy.toFixed(0) + 'm)';
            checkReady();
        };

        timer = setTimeout(finish, MAX_WAIT);

        gpsWatchId = navigator.geolocation.watchPosition(
            pos => {
                if (!best || pos.coords.accuracy < best.accuracy) {
                    best = {
                        latitude: pos.coords.latitude,
                        longitude: pos.coords.longitude,
                        accuracy: pos.coords.accuracy,
                    };
                }
                gpsStatus.textContent = 'Memperbaiki akurasi... (±' + pos.coords.accuracy.toFixed(0) + 'm)';
                if (pos.coords.accuracy <= TARGET_ACCURACY) finish();
            },
            () => {
                if (best) { finish(); return; }
                clearTimeout(timer);
                gpsStatus.style.color = '#dc2626';
                gpsStatus.textContent = isDaring ? 'Lokasi tidak didapat (tidak wajib saat daring).' : '❌ Gagal dapat lokasi.'; checkReady();
            },
            { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 }
        );
    }

    btnCapture.addEventListener('click', () => {
        if (IS_HOLIDAY || btnCapture.disabled) return;
        if (!video.videoWidth) { showResult('Kamera belum siap.', false); return; }
        const scale = Math.min(1, 800 / video.videoWidth);
        canvas.width  = Math.round(video.videoWidth  * scale);
        canvas.height = Math.round(video.videoHeight * scale);
        const ctx = canvas.getContext('2d');
        ctx.translate(canvas.width, 0); ctx.scale(-1, 1);
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        ctx.setTransform(1, 0, 0, 1, 0, 0);
        canvas.toBlob(blob => {
            photoBlob = blob;
            preview.src = URL.createObjectURL(blob);
            video.style.display = 'none'; preview.style.display = 'block';
            btnCapture.style.display = 'none'; btnRetake.style.display = 'flex';
            checkReady();
        }, 'image/jpeg', 0.8);
    });

    btnRetake.addEventListener('click', () => {
        photoBlob = null;
        video.style.display = 'block'; preview.style.display = 'none';
        btnCapture.style.display = 'flex'; btnRetake.style.display = 'none';
        checkReady();
    });

    btnGps.addEventListener('click', getLocation);

    function checkReady() {
        // Hari daring: lokasi tidak wajib, cukup selfie
        const ready = photoBlob && (coords || isDaring) && (mode === 'checkin' || mode === 'checkout');
        btnSubmit.disabled = !ready;
        btnSubmit.className = 'btn btn-green' + (ready ? '' : ' disabled');
    }

    btnSubmit.addEventListener('click', async () => {
        if (btnSubmit.disabled) return;
        const url = mode === 'checkout' ? URL_CHECKOUT : URL_CHECKIN;
        const fd = new FormData();
        if (coords) { fd.append('latitude', coords.latitude); fd.append('longitude', coords.longitude); fd.append('accuracy', coords.accuracy); }
        fd.append('photo', photoBlob, 'selfie.jpg');
        const oldText = btnSubmit.textContent;
        submitting = true;
        btnSubmit.disabled = true; btnSubmit.textContent = 'Mengirim...';
        try {
            const res  = await fetch(url, { method:'POST', headers:{ 'X-CSRF-TOKEN': CSRF, 'Accept':'application/json' }, body: fd });
            const json = await res.json().catch(() => ({}));
            if (res.ok && json.success) {
                showResult(json.message + ' (' + json.data.time + (json.data.daring ? ', daring' : ', jarak ' + json.data.distance) + ')', true);
                photoBlob = null;
                video.style.display = 'block'; preview.style.display = 'none';
                btnCapture.style.display = 'flex'; btnRetake.style.display = 'none';
                submitting = false;
                await loadStatus();
                setTimeout(() => location.reload(), 1500);
            } else {
                let msg = json.message || 'Terjadi kesalahan.';
                if (json.errors) msg = Object.values(json.errors).flat().join(' ');
                showResult(msg, false);
                submitting = false;
                btnSubmit.textContent = oldText;
                // Server bisa menolak karena fase waktu sudah berganti: sinkronkan ulang tombolnya
                await loadStatus();
                checkReady();
            }
        } catch(e) {
            showResult('Gagal terhubung ke server.', false);
            submitting = false;
            btnSubmit.textContent = oldText;
            checkReady();
        }
    });

    // Hari libur: kamera dan GPS tidak perlu dinyalakan
    if (!IS_HOLIDAY) { startCamera(); getLocation(); }
    loadStatus();

    // Sinkronkan fase tiap 30 detik, supaya tombol otomatis berganti
    // (mis. jadi "Absen Pulang" tepat jam pulang) tanpa harus muat ulang halaman.
    setInterval(() => { if (!submitting && !IS_HOLIDAY) loadStatus(); }, 30000);
});
</script>
</body>
</html>