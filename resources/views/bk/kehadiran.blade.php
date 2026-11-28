
<x-bk-layout title="Data Kehadiran Siswa" subtitle="Lihat dan saring data presensi siswa berdasarkan tanggal, kelas, dan status.">

    <x-slot:styles>
        .summary {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            gap: 14px;
            width: 100%;
            margin-bottom: 22px;
        }

        .summary-card {
            flex: 1 1 0 !important;
            width: 33.333% !important;
            min-width: 0;
            background: white;
            border: 1px solid #e5edf8;
            border-radius: 14px;
            padding: 19px;
        }

        .summary-label {
            color: #8492a6;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .summary-number {
            font-size: 24px;
            font-weight: bold;
        }

        .filters {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr 1.2fr auto auto;
            gap: 10px;
            margin-bottom: 18px;
        }

        .filters select,
        .filters input,
        .filters button {
            font-family: inherit;
            font-size: 11px;
            padding: 11px;
            border: 1px solid #dce5f2;
            border-radius: 8px;
            background: white;
            min-width: 0;
        }

        .filters button {
            border: none;
            color: white;
            background: #3478f6;
            cursor: pointer;
        }

        .filters button:hover {
            background: #2860d8;
        }

        .reset-link {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 11px;
            border-radius: 8px;
            background: #eef4ff;
            color: #3478f6;
            border: 1px solid #dce7ff;
            font-size: 11px;
            text-decoration: none;
        }

        .hadir {
            background: #dcfce7;
            color: #166534;
        }

        .terlambat {
            background: #fef3c7;
            color: #92400e;
        }

        .izin,
        .sakit {
            background: #e8f0ff;
            color: #1d4ed8;
        }

        .alpa,
        .belum {
            background: #fee2e2;
            color: #b91c1c;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #8492a6;
        }

        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
            font-size: 12px;
            color: #8492a6;
        }

        .pagination-wrap a {
            background: #eef4ff;
            color: #3478f6;
            padding: 7px 10px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
        }

        .pagination-wrap span {
            background: #3478f6;
            color: white;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 11px;
        }

        @media(max-width: 1000px) {
            .filters {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .summary {
                flex-wrap: wrap !important;
            }

            .summary-card {
                flex: 1 1 calc(50% - 7px) !important;
                width: calc(50% - 7px) !important;
            }

            .filters {
                grid-template-columns: 1fr;
            }
        }
    </x-slot:styles>

    <section class="summary">
        <div class="summary-card">
            <div class="summary-label">Total Data Siswa</div>
            <div class="summary-number">{{ $totalData }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Hadir Tepat Waktu</div>
            <div class="summary-number">{{ $totalHadir }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Perlu Dipantau</div>
            <div class="summary-number">{{ $totalPantau }}</div>
        </div>
    </section>

    <div class="panel">
        <h3 class="panel-title">
            <i class="fa-solid fa-filter"></i> Filter Kehadiran
        </h3>

        <form class="filters" method="GET" action="{{ route('bk.kehadiran') }}">
            <input type="date" name="tanggal" value="{{ $tanggal }}">

            <select name="kelas">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k }}" {{ $kelas == $k ? 'selected' : '' }}>
                        {{ $k }}
                    </option>
                @endforeach
            </select>

            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa', 'Belum Hadir'] as $s)
                    <option value="{{ $s }}" {{ $status == $s ? 'selected' : '' }}>
                        {{ $s }}
                    </option>
                @endforeach
            </select>

            <input type="search" name="nama" value="{{ $nama }}" placeholder="Cari nama atau NIS...">

            <button type="submit">
                <i class="fa-solid fa-magnifying-glass"></i> Cari
            </button>

            <a href="{{ route('bk.kehadiran') }}" class="reset-link">Reset</a>
        </form>

        <p style="color:#8492a6;font-size:11px;margin-bottom:14px;">
            Data presensi untuk tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }}.
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kehadiran as $siswa)
                        @php
                            $presensi = $siswa->attendances->first();

                            if (!$presensi) {
                                $lbl = 'Belum Hadir';
                                $cls = 'belum';
                            } elseif ($presensi->check_in_status === 'tepat_waktu' && $presensi->check_in_at) {
                                $lbl = 'Hadir';
                                $cls = 'hadir';
                            } elseif ($presensi->check_in_status === 'terlambat' && $presensi->check_in_at) {
                                $lbl = 'Terlambat';
                                $cls = 'terlambat';
                            } elseif ($presensi->check_in_status === 'izin') {
                                $lbl = 'Izin';
                                $cls = 'izin';
                            } elseif ($presensi->check_in_status === 'sakit') {
                                $lbl = 'Sakit';
                                $cls = 'sakit';
                            } elseif ($presensi->check_in_status === 'alpa') {
                                $lbl = 'Alpa';
                                $cls = 'alpa';
                            } else {
                                $lbl = 'Belum Hadir';
                                $cls = 'belum';
                            }
                        @endphp

                        <tr>
                            <td>{{ $kehadiran->firstItem() + $loop->index }}</td>
                            <td>{{ $siswa->nis ?: '-' }}</td>
                            <td>{{ $siswa->nama_lengkap }}</td>
                            <td>{{ $siswa->kelas ?: '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }}</td>
                            <td>
                                {{ $presensi?->check_in_at ? $presensi->check_in_at->format('H:i') : '—' }}
                            </td>
                            <td>
                                {{ $presensi?->check_out_at ? $presensi->check_out_at->format('H:i') : '—' }}
                            </td>
                            <td>
                                <span class="status {{ $cls }}">{{ $lbl }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                <i class="fa-solid fa-magnifying-glass" style="font-size:22px;display:block;margin-bottom:8px;"></i>
                                Tidak ada data sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            <span style="background:transparent;color:#8492a6;padding:0;">
                @if($kehadiran->total() > 0)
                    Menampilkan {{ $kehadiran->firstItem() }}–{{ $kehadiran->lastItem() }} dari {{ $kehadiran->total() }} siswa
                @endif
            </span>

            <div>
                @if($kehadiran->onFirstPage())
                    <span style="background:#edf1f7;color:#8492a6;">
                        <i class="fa-solid fa-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $kehadiran->previousPageUrl() }}">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                @endif

                @if($kehadiran->hasMorePages())
                    <a href="{{ $kehadiran->nextPageUrl() }}">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                @else
                    <span style="background:#edf1f7;color:#8492a6;">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>
                @endif
            </div>
        </div>
    </div>

</x-bk-layout>
