<x-admin-layout>
    <x-slot name="title">Rekap Data Kehadiran</x-slot>

<div class="panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 class="panel-title">Rekap Data Kehadiran Siswa</h2>
        <button type="button" class="btn btn-purple btn-sm" onclick="document.getElementById('filterModal').style.display='block'">
            <i class="fas fa-filter"></i> Filter
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="stat-row cols-4" style="margin-bottom: 25px;">
        <div class="stat-card">
            <div class="stat-icon si-green"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="stat-label">Hadir (Tepat Waktu + Terlambat)</div>
                <div class="stat-number">{{ $summary['hadir'] }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-yellow"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <div class="stat-label">Terlambat</div>
                <div class="stat-number">{{ $summary['terlambat'] }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-blue"><i class="fas fa-file-alt"></i></div>
            <div>
                <div class="stat-label">Izin/Sakit</div>
                <div class="stat-number">{{ $summary['izin'] }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-red"><i class="fas fa-times-circle"></i></div>
            <div>
                <div class="stat-label">Alpha</div>
                <div class="stat-number">{{ $summary['alpha'] }}</div>
            </div>
        </div>
    </div>

    <!-- Summary Cards tambahan: tidak absen masuk & daring -->
    <div class="stat-row cols-4" style="margin-bottom: 25px;">
        <div class="stat-card">
            <div class="stat-icon" style="background:#ffedd5;color:#c2410c;"><i class="fas fa-door-closed"></i></div>
            <div>
                <div class="stat-label">Tidak Absen Masuk</div>
                <div class="stat-number">{{ $summary['tidak_absen_masuk'] ?? 0 }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#ede9fe;color:#6d28d9;"><i class="fas fa-laptop-house"></i></div>
            <div>
                <div class="stat-label">Absen Saat Daring</div>
                <div class="stat-number">{{ $summary['daring'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <!-- Export Button -->
    <div style="margin-bottom: 15px;">
        <form action="{{ route('admin.reports.export') }}" method="GET" style="display: inline;">
            <input type="hidden" name="start_date" value="{{ request('start_date') }}">
            <input type="hidden" name="end_date" value="{{ request('end_date') }}">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <button type="submit" class="btn btn-green">
                <i class="fas fa-file-excel"></i> Export ke Excel
            </button>
        </form>
    </div>

    <!-- Data Table -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Jarak (m)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d/m/Y') }}</td>
                    <td>{{ $attendance->student->nis }}</td>
                    <td>{{ $attendance->student->nama_lengkap }}</td>
                    <td>{{ $attendance->student->kelas }}</td>
                    <td>
                        @if($attendance->check_in_status === 'tepat_waktu')
                            <span class="badge badge-success">Tepat Waktu</span>
                        @elseif($attendance->check_in_status === 'terlambat')
                            <span class="badge badge-warning">Terlambat</span>
                        @elseif($attendance->check_in_status === 'izin')
                            <span class="badge badge-blue">Izin</span>
                        @elseif($attendance->check_in_status === 'sakit')
                            <span class="badge badge-purple">Sakit</span>
                        @elseif($attendance->check_in_status === 'tidak_absen_masuk')
                            <span class="badge badge-warning" style="background:#ffedd5;color:#c2410c;">Tidak Absen Masuk</span>
                        @else
                            <span class="badge badge-danger">Alpha</span>
                        @endif
                        @if($attendance->is_daring)
                            <span class="badge" style="background:#ede9fe;color:#6d28d9;">Daring</span>
                        @endif
                    </td>
                    <td>{{ $attendance->check_in_at ? \Carbon\Carbon::parse($attendance->check_in_at)->format('H:i') : '-' }}</td>
                    <td>{{ $attendance->check_out_at ? \Carbon\Carbon::parse($attendance->check_out_at)->format('H:i') : '-' }}</td>
                    <td>
                        @if($attendance->is_daring)
                            <span style="color:#6d28d9;font-weight:600;">Daring</span>
                        @else
                            {{ $attendance->check_in_distance ? number_format($attendance->check_in_distance, 0) : '-' }}
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: #8492a6;">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 20px;">
        {{ $attendances->links() }}
    </div>
</div>

<!-- Filter Modal -->
<div id="filterModal" style="display:none; position:fixed; z-index:200; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.5);" onclick="if(event.target===this) this.style.display='none'">
    <div style="background:white; margin:10% auto; padding:25px; width:90%; max-width:500px; border-radius:12px;">
        <h3 style="margin-bottom:20px;">Filter Data</h3>
        <form action="{{ route('admin.reports') }}" method="GET">
            <div class="form-group" style="margin-bottom:15px;">
                <label>Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="form-group" style="margin-bottom:15px;">
                <label>Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}">
            </div>
            <div class="form-group" style="margin-bottom:20px;">
                <label>Status</label>
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="tepat_waktu" {{ request('status') === 'tepat_waktu' ? 'selected' : '' }}>Tepat Waktu</option>
                    <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="izin" {{ request('status') === 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ request('status') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="tidak_absen_masuk" {{ request('status') === 'tidak_absen_masuk' ? 'selected' : '' }}>Tidak Absen Masuk</option>
                    <option value="alpa" {{ request('status') === 'alpa' ? 'selected' : '' }}>Alpha</option>
                </select>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="button" class="btn btn-gray" onclick="document.getElementById('filterModal').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-purple">Terapkan Filter</button>
            </div>
        </form>
    </div>
</div>

</x-admin-layout>