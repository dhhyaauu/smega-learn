<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Presensi | SMEGA Learn</title>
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
        
        .menu-title {
            color: #c5d8ff; font-size: 10px; letter-spacing: 1.4px; margin: 0 10px 13px;
        }
        
        .menu {
            display: flex; align-items: center; gap: 12px; color: #e1eaff;
            text-decoration: none; padding: 13px; border-radius: 10px;
            font-size: 12px; margin-bottom: 6px;
        }
        .menu i { width: 19px; text-align: center; }
        .menu:hover { background: rgba(255,255,255,.13); }
        .menu.active { background: white; color: #2860d8; font-weight: bold; }
        
        .main { margin-left: 250px; padding: 28px; }
        
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            gap: 15px; margin-bottom: 25px;
        }
        
        h1 { font-size: 24px; margin-bottom: 7px; }
        .muted { color: #8492a6; font-size: 12px; line-height: 1.7; }
        
        .profile-area { display: flex; align-items: center; gap: 10px; }
        .profile {
            background: white; padding: 11px 15px; border: 1px solid #e5edf8;
            border-radius: 12px; font-size: 12px;
        }
        
        .logout-btn {
            display: inline-flex; align-items: center; gap: 8px; padding: 12px 15px;
            background: white; color: #dc2626; border: 1px solid #fecaca;
            border-radius: 12px; font-size: 12px; cursor: pointer; transition: .2s;
        }
        .logout-btn:hover { background: #fef2f2; }
        
        .panel {
            background: white; border: 1px solid #e5edf8; border-radius: 15px;
            padding: 25px; margin-bottom: 20px;
        }
        
        .filters {
            display: grid; grid-template-columns: repeat(4, 1fr) auto;
            gap: 10px; margin-bottom: 20px;
        }
        
        select, input, button {
            font-family: inherit; font-size: 12px; padding: 11px;
            border: 1px solid #dce5f2; border-radius: 8px; background: white;
        }
        
        button {
            border: none; color: white; background: #3478f6; cursor: pointer;
            padding: 11px 20px; font-weight: 600;
        }
        button:hover { background: #2860d8; }
        
        .btn-secondary {
            background: #6b7280; margin-left: 8px;
        }
        .btn-secondary:hover { background: #4b5563; }
        
        table {
            width: 100%; border-collapse: collapse; font-size: 12px;
        }
        
        th {
            text-align: left; padding: 13px 10px; color: #8492a6;
            background: #f7f9fd; font-weight: 600; border-bottom: 2px solid #e5edf8;
        }
        
        td {
            padding: 14px 10px; border-bottom: 1px solid #edf1f7;
        }
        
        tr:hover { background: #f9fbff; }
        
        .status {
            display: inline-block; padding: 5px 10px; border-radius: 20px;
            font-size: 10px; font-weight: 600;
        }
        
        .status-present { background: #dcfce7; color: #166534; }
        .status-late { background: #fef3c7; color: #92400e; }
        .status-absent { background: #fee2e2; color: #b91c1c; }
        .status-izin { background: #dbeafe; color: #1e40af; }
        .status-sakit { background: #e0e7ff; color: #4338ca; }
        
        .btn-detail {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 7px 12px; background: #3478f6; color: white;
            border-radius: 6px; text-decoration: none; font-size: 11px;
        }
        .btn-detail:hover { background: #2860d8; }
        
        .pagination {
            display: flex; justify-content: center; gap: 8px; margin-top: 20px;
        }
        
        .pagination a, .pagination span {
            padding: 8px 12px; border: 1px solid #dce5f2; border-radius: 6px;
            font-size: 11px; text-decoration: none; color: #3478f6;
        }
        
        .pagination .active { background: #3478f6; color: white; border-color: #3478f6; }
        
        @media (max-width: 1100px) {
            .filters { grid-template-columns: 1fr 1fr; }
        }
        
        @media (max-width: 700px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; padding: 18px; }
            .topbar { flex-direction: column; align-items: flex-start; }
            .filters { grid-template-columns: 1fr; }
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

    <div class="menu-title">MENU BK</div>
    <a href="{{ route('bk.dashboard') }}" class="menu">
        <i class="fa-solid fa-house"></i> Dashboard
    </a>
    <a href="{{ route('bk.attendance') }}" class="menu active">
        <i class="fa-solid fa-clipboard-list"></i> Data Presensi
    </a>
    <a href="{{ route('bk.statistics') }}" class="menu">
        <i class="fa-solid fa-chart-line"></i> Statistik
    </a>
    <a href="{{ route('bk.kehadiran') }}" class="menu">
        <i class="fa-solid fa-calendar-check"></i> Kehadiran
    </a>
    <a href="{{ route('bk.data-siswa') }}" class="menu">
        <i class="fa-solid fa-users"></i> Data Siswa
    </a>
</aside>

<main class="main">
    <header class="topbar">
        <div>
            <h1>Data Presensi Siswa</h1>
            <p class="muted">Lihat dan filter data presensi lengkap dengan foto dan lokasi GPS</p>
        </div>
        
        <div class="profile-area">
            <div class="profile"><i class="fa-solid fa-user-tie"></i> Guru BK</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </header>

    <div class="panel">
        <h2 style="font-size: 18px; margin-bottom: 20px;">
            <i class="fa-solid fa-filter"></i> Filter Data Presensi
        </h2>
        
        <form method="GET" action="{{ route('bk.attendance') }}" class="filters">
            <input type="date" name="start_date" placeholder="Tanggal Mulai" 
                   value="{{ request('start_date') }}">
            
            <input type="date" name="end_date" placeholder="Tanggal Akhir" 
                   value="{{ request('end_date') }}">
            
            <select name="kelas">
                <option value="">Semua Kelas</option>
                @foreach($classrooms as $classroom)
                    <option value="{{ $classroom->nama_kelas }}" 
                        {{ request('kelas') == $classroom->nama_kelas ? 'selected' : '' }}>
                        {{ $classroom->nama_kelas }}
                    </option>
                @endforeach
            </select>
            
            <select name="status">
                <option value="">Semua Status</option>
                <option value="tepat_waktu" {{ request('status') == 'tepat_waktu' ? 'selected' : '' }}>
                    Tepat Waktu
                </option>
                <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>
                    Terlambat
                </option>
                <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>
                    Izin
                </option>
                <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>
                    Sakit
                </option>
            </select>
            
            <div style="display: flex; gap: 8px;">
                <button type="submit">
                    <i class="fa-solid fa-search"></i> Filter
                </button>
                <a href="{{ route('bk.attendance') }}" class="btn-secondary" 
                   style="text-decoration: none; display: inline-flex; align-items: center; 
                          justify-content: center; padding: 11px 15px; border-radius: 8px; 
                          color: white; font-size: 12px;">
                    <i class="fa-solid fa-rotate-right"></i> Reset
                </a>
            </div>
        </form>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                        <th>Jarak (m)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                        @php
                            $statusClass = match($attendance->check_in_status) {
                                'tepat_waktu' => 'status-present',
                                'terlambat' => 'status-late',
                                'izin' => 'status-izin',
                                'sakit' => 'status-sakit',
                                default => 'status-absent',
                            };
                            
                            $statusLabel = match($attendance->check_in_status) {
                                'tepat_waktu' => 'Tepat Waktu',
                                'terlambat' => 'Terlambat',
                                'izin' => 'Izin',
                                'sakit' => 'Sakit',
                                'alpa' => 'Alpa',
                                default => '-',
                            };
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d/m/Y') }}</td>
                            <td>
                                <strong>{{ $attendance->student->nama_lengkap }}</strong><br>
                                <span class="muted">NIS: {{ $attendance->student->nis }}</span>
                            </td>
                            <td>{{ $attendance->student->kelas ?? '-' }}</td>
                            <td>
                                @if($attendance->check_in_at)
                                    {{ \Carbon\Carbon::parse($attendance->check_in_at)->format('H:i') }}
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($attendance->check_out_at)
                                    {{ \Carbon\Carbon::parse($attendance->check_out_at)->format('H:i') }}
                                @else
                                    <span class="muted">Belum</span>
                                @endif
                            </td>
                            <td>
                                <span class="status {{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td>{{ round($attendance->check_in_distance ?? 0) }}</td>
                            <td>
                                <a href="{{ route('bk.attendance.detail', $attendance->id) }}" 
                                   class="btn-detail">
                                    <i class="fa-solid fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px; color: #8492a6;">
                                <i class="fa-solid fa-inbox" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                                Tidak ada data presensi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $attendances->links() }}
        </div>
    </div>
</main>

</body>
</html>