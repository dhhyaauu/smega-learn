<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Presensi | SMEGA Learn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f3f7ff; color: #26364d; }
        
        .sidebar {
            width: 250px; height: 100vh; position: fixed;
            background: linear-gradient(160deg, #3478f6, #2147b8);
            padding: 27px 17px; color: white; overflow-y: auto;
        }
        
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 35px; padding: 0 8px; }
        .brand-icon {
            background: white; color: #2860d8; width: 42px; height: 42px;
            border-radius: 12px; display: grid; place-items: center; font-size: 20px;
        }
        .brand h2 { font-size: 18px; margin-bottom: 5px; }
        .brand p { color: #d9e6ff; font-size: 10px; }
        
        .menu {
            display: flex; align-items: center; gap: 12px; color: #e1eaff;
            text-decoration: none; padding: 13px; border-radius: 10px;
            font-size: 12px; margin-bottom: 6px;
        }
        .menu:hover { background: rgba(255,255,255,.13); }
        
        .main { margin-left: 250px; padding: 28px; }
        
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            gap: 15px; margin-bottom: 25px;
        }
        
        h1 { font-size: 24px; margin-bottom: 7px; }
        .muted { color: #8492a6; font-size: 12px; }
        
        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 16px; background: white; color: #3478f6;
            border: 1px solid #cbdcff; border-radius: 8px;
            text-decoration: none; font-size: 12px; margin-bottom: 20px;
        }
        .btn-back:hover { background: #f0f6ff; }
        
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        .panel {
            background: white; border: 1px solid #e5edf8; border-radius: 15px;
            padding: 25px;
        }
        
        .panel h2 {
            font-size: 16px; margin-bottom: 20px; padding-bottom: 15px;
            border-bottom: 2px solid #f0f4fa; color: #3478f6;
        }
        
        .info-row {
            display: flex; justify-content: space-between; align-items: start;
            padding: 12px 0; border-bottom: 1px solid #f0f4fa;
        }
        .info-row:last-child { border-bottom: none; }
        
        .info-label {
            font-size: 12px; color: #8492a6; font-weight: 600;
        }
        
        .info-value {
            font-size: 13px; color: #26364d; font-weight: 600; text-align: right;
        }
        
        .status {
            display: inline-block; padding: 6px 12px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
        }
        
        .status-present { background: #dcfce7; color: #166534; }
        .status-late { background: #fef3c7; color: #92400e; }
        
        .photo-container {
            border-radius: 12px; overflow: hidden; border: 2px solid #e5edf8;
            margin-top: 15px; background: #f9fbff;
        }
        
        .photo-container img {
            width: 100%; height: auto; display: block;
        }
        
        .map-container {
            width: 100%; height: 300px; border-radius: 12px;
            overflow: hidden; border: 2px solid #e5edf8; margin-top: 15px;
        }
        
        .badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 10px; border-radius: 6px; font-size: 11px; font-weight: 600;
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        
        @media (max-width: 900px) {
            .grid { grid-template-columns: 1fr; }
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; padding: 18px; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div>
            <h2>SMEGA Learn</h2>
            <p>Learning Management System</p>
        </div>
    </div>
    <a href="{{ route('bk.dashboard') }}" class="menu">
        <i class="fa-solid fa-house"></i> Dashboard
    </a>
    <a href="{{ route('bk.attendance') }}" class="menu">
        <i class="fa-solid fa-clipboard-list"></i> Data Presensi
    </a>
</aside>

<main class="main">
    <a href="{{ route('bk.attendance') }}" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
    </a>

    <header class="topbar">
        <div>
            <h1>Detail Presensi</h1>
            <p class="muted">{{ \Carbon\Carbon::parse($attendance->attendance_date)->format('l, d F Y') }}</p>
        </div>
    </header>

    <div class="grid">
        <!-- Data Siswa -->
        <div class="panel">
            <h2><i class="fa-solid fa-user"></i> Data Siswa</h2>
            
            <div class="info-row">
                <span class="info-label">Nama Lengkap</span>
                <span class="info-value">{{ $attendance->student->nama_lengkap }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">NIS</span>
                <span class="info-value">{{ $attendance->student->nis }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Kelas</span>
                <span class="info-value">{{ $attendance->student->kelas ?? '-' }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Jurusan</span>
                <span class="info-value">{{ $attendance->student->jurusan ?? '-' }}</span>
            </div>
        </div>

        <!-- Check In -->
        <div class="panel">
            <h2><i class="fa-solid fa-right-to-bracket"></i> Presensi Masuk</h2>
            
            <div class="info-row">
                <span class="info-label">Waktu Check In</span>
                <span class="info-value">
                    @if($attendance->check_in_at)
                        {{ \Carbon\Carbon::parse($attendance->check_in_at)->format('H:i:s') }}
                    @else
                        <span class="muted">Belum check in</span>
                    @endif
                </span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    @php
                        $statusClass = match($attendance->check_in_status) {
                            'tepat_waktu' => 'status-present',
                            'terlambat' => 'status-late',
                            default => '',
                        };
                        $statusLabel = match($attendance->check_in_status) {
                            'tepat_waktu' => 'Tepat Waktu',
                            'terlambat' => 'Terlambat',
                            'izin' => 'Izin',
                            'sakit' => 'Sakit',
                            default => '-',
                        };
                    @endphp
                    <span class="status {{ $statusClass }}">{{ $statusLabel }}</span>
                </span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Jarak dari Sekolah</span>
                <span class="info-value">
                    @if($attendance->check_in_distance)
                        <span class="badge {{ $attendance->check_in_distance <= 100 ? 'badge-success' : 'badge-warning' }}">
                            <i class="fa-solid fa-location-dot"></i>
                            {{ round($attendance->check_in_distance) }} meter
                        </span>
                    @else
                        -
                    @endif
                </span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Akurasi GPS</span>
                <span class="info-value">
                    @if($attendance->check_in_accuracy)
                        <span class="badge {{ $attendance->check_in_accuracy <= 50 ? 'badge-success' : 'badge-warning' }}">
                            <i class="fa-solid fa-satellite-dish"></i>
                            {{ round($attendance->check_in_accuracy) }} meter
                        </span>
                    @else
                        -
                    @endif
                </span>
            </div>
            
            @if($attendance->check_in_photo_path)
                <div class="photo-container">
                    <img src="{{ asset('storage/' . $attendance->check_in_photo_path) }}" 
                         alt="Foto Check In">
                </div>
            @endif
        </div>

        <!-- Check Out -->
        <div class="panel">
            <h2><i class="fa-solid fa-right-from-bracket"></i> Presensi Pulang</h2>
            
            <div class="info-row">
                <span class="info-label">Waktu Check Out</span>
                <span class="info-value">
                    @if($attendance->check_out_at)
                        {{ \Carbon\Carbon::parse($attendance->check_out_at)->format('H:i:s') }}
                    @else
                        <span class="muted">Belum check out</span>
                    @endif
                </span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Status Pulang</span>
                <span class="info-value">
                    @if($attendance->check_out_status == 'sudah_pulang')
                        <span class="badge badge-success">
                            <i class="fa-solid fa-check"></i> Sudah Pulang
                        </span>
                    @else
                        <span class="badge badge-warning">
                            <i class="fa-solid fa-clock"></i> Belum Pulang
                        </span>
                    @endif
                </span>
            </div>
            
            @if($attendance->check_out_at)
                <div class="info-row">
                    <span class="info-label">Jarak dari Sekolah</span>
                    <span class="info-value">
                        @if($attendance->check_out_distance)
                            <span class="badge {{ $attendance->check_out_distance <= 100 ? 'badge-success' : 'badge-warning' }}">
                                <i class="fa-solid fa-location-dot"></i>
                                {{ round($attendance->check_out_distance) }} meter
                            </span>
                        @else
                            -
                        @endif
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Akurasi GPS</span>
                    <span class="info-value">
                        @if($attendance->check_out_accuracy)
                            <span class="badge {{ $attendance->check_out_accuracy <= 50 ? 'badge-success' : 'badge-warning' }}">
                                <i class="fa-solid fa-satellite-dish"></i>
                                {{ round($attendance->check_out_accuracy) }} meter
                            </span>
                        @else
                            -
                        @endif
                    </span>
                </div>
            @endif
            
            @if($attendance->check_out_photo_path)
                <div class="photo-container">
                    <img src="{{ asset('storage/' . $attendance->check_out_photo_path) }}" 
                         alt="Foto Check Out">
                </div>
            @endif
        </div>

        <!-- Peta Lokasi -->
        <div class="panel">
            <h2><i class="fa-solid fa-map-marked-alt"></i> Lokasi GPS</h2>
            
            <div class="info-row">
                <span class="info-label">Koordinat Check In</span>
                <span class="info-value" style="font-size: 11px;">
                    @if($attendance->check_in_latitude && $attendance->check_in_longitude)
                        {{ $attendance->check_in_latitude }}, {{ $attendance->check_in_longitude }}
                    @else
                        -
                    @endif
                </span>
            </div>
            
            @if($attendance->check_out_latitude && $attendance->check_out_longitude)
                <div class="info-row">
                    <span class="info-label">Koordinat Check Out</span>
                    <span class="info-value" style="font-size: 11px;">
                        {{ $attendance->check_out_latitude }}, {{ $attendance->check_out_longitude }}
                    </span>
                </div>
            @endif
            
            @if($attendance->check_in_latitude && $attendance->check_in_longitude)
                <div class="map-container" id="map"></div>
            @endif
        </div>
    </div>
</main>

@if($attendance->check_in_latitude && $attendance->check_in_longitude)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script>
    const map = L.map('map').setView([{{ $attendance->check_in_latitude }}, {{ $attendance->check_in_longitude }}], 16);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    
    // Marker Check In
    L.marker([{{ $attendance->check_in_latitude }}, {{ $attendance->check_in_longitude }}])
        .addTo(map)
        .bindPopup('<b>Check In</b><br>{{ \Carbon\Carbon::parse($attendance->check_in_at)->format("H:i") }}')
        .openPopup();
    
    @if($attendance->check_out_latitude && $attendance->check_out_longitude)
        // Marker Check Out
        L.marker([{{ $attendance->check_out_latitude }}, {{ $attendance->check_out_longitude }}])
            .addTo(map)
            .bindPopup('<b>Check Out</b><br>{{ \Carbon\Carbon::parse($attendance->check_out_at)->format("H:i") }}');
    @endif
</script>
@endif

</body>
</html>