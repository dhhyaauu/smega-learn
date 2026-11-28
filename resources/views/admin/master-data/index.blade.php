<x-admin-layout title="Master Data Siswa" subtitle="Kelola data siswa, import Excel, dan akun login siswa.">

    {{-- Statistik --}}
    <div class="stat-row cols-3">
        <div class="stat-card">
            <div class="stat-icon si-blue"><i class="fa-solid fa-users"></i></div>
            <div><div class="stat-label">Total Siswa</div><div class="stat-number">{{ $totalSiswa }}</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-blue"><i class="fa-solid fa-filter"></i></div>
            <div><div class="stat-label">Hasil Filter</div><div class="stat-number">{{ $students->total() }}</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-green"><i class="fa-solid fa-chalkboard"></i></div>
            <div><div class="stat-label">Jumlah Kelas</div><div class="stat-number">{{ $kelasList->count() }}</div></div>
        </div>
    </div>



    {{-- Import Siswa --}}
    <div class="panel">
        <div class="panel-title"><i class="fa-solid fa-file-import"></i> Import Data Siswa dari Excel</div>
        <form action="{{ route('admin.import-excel') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <input type="file" name="file" accept=".xlsx,.xls" required style="flex:1;min-width:200px;">
                <button type="submit" class="btn" style="background-color: #3478f6; color: white;">
                    <i class="fa-solid fa-upload"></i> Upload & Import Siswa
                </button>
            </div>
        </form>
        <div class="info-box"><i class="fa-solid fa-circle-info"></i> Password default setiap siswa = NIS masing-masing.</div>
    </div>

    {{-- Filter --}}
    <div class="panel">
        <div class="panel-title"><i class="fa-solid fa-filter"></i> Cari & Filter</div>
        <form method="GET" action="{{ route('admin.master-data') }}">
            <div class="form-row">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama atau NIS..." style="flex:2;min-width:180px;">
                <select name="tingkat" style="flex:1;min-width:130px;">
                    <option value="">Semua Tingkat</option>
                    <option value="Kelas 10" {{ request('tingkat') == 'Kelas 10' ? 'selected' : '' }}>Kelas 10</option>
                    <option value="Kelas 11" {{ request('tingkat') == 'Kelas 11' ? 'selected' : '' }}>Kelas 11</option>
                    <option value="Kelas 12" {{ request('tingkat') == 'Kelas 12' ? 'selected' : '' }}>Kelas 12</option>
                </select>
                <select name="kelas" style="flex:1.5;min-width:140px;">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                    <option value="{{ $k }}" {{ request('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-gray">
                    <i class="fa-solid fa-magnifying-glass"></i> Cari
                </button>
                <a href="{{ route('admin.master-data') }}"
                   style="font-size:12px;color:#8492a6;text-decoration:none;padding:8px 4px;">Reset</a>
            </div>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="panel" style="padding:0;overflow:hidden;">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left:16px;width:50px;">No</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>L/P</th>
                        <th>Email</th>
                        <th style="text-align:center;width:80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $i => $student)
                    <tr>
                        <td style="padding-left:16px;color:#8492a6;">{{ $students->firstItem() + $i }}</td>
                        <td style="font-family:monospace;font-size:11px;">{{ $student->nis }}</td>
                        <td style="font-weight:600;">{{ $student->nama_lengkap }}</td>
                        <td>{{ $student->kelas }}</td>
                        <td>
                            <span class="badge {{ $student->jenis_kelamin == 'L' ? 'badge-l' : 'badge-p' }}">
                                {{ $student->jenis_kelamin }}
                            </span>
                        </td>
                        <td style="color:#8492a6;font-size:11px;">{{ $student->user->email ?? '-' }}</td>
                        <td style="text-align:center;">
                            <form action="{{ route('admin.students.destroy', $student) }}" method="POST"
                                  onsubmit="return confirm('Hapus siswa ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-red">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px;color:#8492a6;">
                            <i class="fa-solid fa-inbox" style="font-size:24px;display:block;margin-bottom:8px;"></i>
                            Tidak ada data siswa
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (session('skip_reasons'))
    <div class="mt-3 rounded-lg border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
        <p class="mb-2 font-semibold">Alasan data dilewati:</p>

        <ul class="list-inside list-disc space-y-1">
            @foreach (session('skip_reasons') as $reason)
                <li>{{ $reason }}</li>
            @endforeach
        </ul>
    </div>
@endif

  <div style="padding:12px 16px;border-top:1px solid #edf1f7;display:flex;align-items:center;justify-content:space-between;font-size:12px;color:#8492a6;flex-wrap:wrap;gap:8px;">
    <span>Menampilkan {{ $students->firstItem() }}–{{ $students->lastItem() }} dari {{ $students->total() }} siswa</span>
    <div style="display:flex;gap:4px;align-items:center;flex-wrap:wrap;">

        {{-- Tombol First --}}
        @if($students->onFirstPage())
            <span style="padding:5px 10px;border:1px solid #e5edf8;border-radius:6px;color:#d1d5db;font-size:11px;">« First</span>
        @else
            <a href="{{ $students->url(1) }}" style="padding:5px 10px;border:1px solid #e5edf8;border-radius:6px;color:#3478f6;text-decoration:none;font-size:11px;">« First</a>
        @endif

        {{-- Tombol Prev --}}
        @if($students->onFirstPage())
            <span style="padding:5px 10px;border:1px solid #e5edf8;border-radius:6px;color:#d1d5db;font-size:11px;">← Prev</span>
        @else
            <a href="{{ $students->previousPageUrl() }}" style="padding:5px 10px;border:1px solid #e5edf8;border-radius:6px;color:#3478f6;text-decoration:none;font-size:11px;">← Prev</a>
        @endif

        {{-- Nomor halaman sekitar current --}}
        @php
            $start = max(1, $students->currentPage() - 2);
            $end   = min($students->lastPage(), $students->currentPage() + 2);
        @endphp

        @if($start > 1)
            <span style="padding:5px 8px;font-size:11px;color:#8492a6;">...</span>
        @endif

        @for($p = $start; $p <= $end; $p++)
            @if($p == $students->currentPage())
                <span style="padding:5px 10px;background:#3478f6;color:white;border-radius:6px;font-size:11px;">{{ $p }}</span>
            @else
                <a href="{{ $students->url($p) }}" style="padding:5px 10px;border:1px solid #e5edf8;border-radius:6px;color:#3478f6;text-decoration:none;font-size:11px;">{{ $p }}</a>
            @endif
        @endfor

        @if($end < $students->lastPage())
            <span style="padding:5px 8px;font-size:11px;color:#8492a6;">...</span>
        @endif

        {{-- Tombol Next --}}
        @if($students->hasMorePages())
            <a href="{{ $students->nextPageUrl() }}" style="padding:5px 10px;border:1px solid #e5edf8;border-radius:6px;color:#3478f6;text-decoration:none;font-size:11px;">Next →</a>
        @else
            <span style="padding:5px 10px;border:1px solid #e5edf8;border-radius:6px;color:#d1d5db;font-size:11px;">Next →</span>
        @endif

        {{-- Tombol Last --}}
        @if($students->currentPage() == $students->lastPage())
            <span style="padding:5px 10px;border:1px solid #e5edf8;border-radius:6px;color:#d1d5db;font-size:11px;">Last »</span>
        @else
            <a href="{{ $students->url($students->lastPage()) }}" style="padding:5px 10px;border:1px solid #e5edf8;border-radius:6px;color:#3478f6;text-decoration:none;font-size:11px;">Last »</a>
        @endif

    </div>
</div>

    </div>

</x-admin-layout>