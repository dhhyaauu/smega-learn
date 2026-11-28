<x-bk-layout title="Riwayat Presensi" subtitle="Lihat catatan kehadiran siswa berdasarkan tanggal dan status presensi.">

<x-slot name="styles">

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
    width: 25% !important;
    min-width: 0;
    background: white;
    border: 1px solid #e5edf8;
    border-radius: 14px;
    padding: 19px;
}

.summary-icon {
    width: 38px;
    height: 38px;
    display: grid;
    place-items: center;
    background: #e8f0ff;
    color: #3478f6;
    border-radius: 11px;
    margin-bottom: 13px;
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
    grid-template-columns: 1fr 1fr 1fr 1.5fr auto auto;
    gap: 10px;
    margin-bottom: 18px;
}

.filters select,
.filters input {
    font-family: inherit;
    font-size: 11px;
    padding: 11px;
    border: 1px solid #dce5f2;
    border-radius: 8px;
    background: white;
    min-width: 0;
}

.filters button {
    font-family: inherit;
    font-size: 11px;
    padding: 11px;
    border: none;
    color: white;
    background: #3478f6;
    cursor: pointer;
    border-radius: 8px;
}

.student-name {
    font-weight: bold;
    margin-bottom: 4px;
}

.class-badge {
    background: #e8f0ff;
    color: #2860d8;
    padding: 4px 8px;
    border-radius: 7px;
    font-size: 10px;
}

.hadir {
    background: #e4f8ec;
    color: #18864b;
}

.terlambat {
    background: #fff3d8;
    color: #a86c00;
}

.izin {
    background: #e8f0ff;
    color: #2860d8;
}

.alpha {
    background: #ffe7e7;
    color: #d33b3b;
}

.belum-hadir {
    background: #f1f5f9;
    color: #64748b;
}

.status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: bold;
}

.detail-btn {
    color: #3478f6;
    background: #eef4ff;
    padding: 7px 10px;
    border-radius: 7px;
    font-size: 10px;
    border: none;
    cursor: pointer;
    font-family: inherit;
}

.note {
    background: #eef5ff;
    color: #476181;
    border-radius: 10px;
    padding: 12px;
    font-size: 11px;
    line-height: 1.7;
    margin-top: 14px;
}

.detail-panel {
    background: white;
    border: 1px solid #e5edf8;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 18px;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
    flex-wrap: wrap;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}

.detail-field {
    padding: 14px;
    background: #f7f9fd;
    border: 1px solid #e5edf8;
    border-radius: 10px;
}

.detail-field label {
    display: block;
    color: #8492a6;
    font-size: 11px;
    margin-bottom: 7px;
}

.detail-field p {
    font-size: 13px;
    font-weight: bold;
}

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 14px;
    border-radius: 8px;
    background: #eef4ff;
    color: #3478f6;
    font-size: 11px;
    text-decoration: none;
}

.pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    gap: 12px;
    margin-top: 18px;
    flex-wrap: wrap;
}

.pagination > span {
    background: transparent;
    color: #8492a6;
    padding: 0;
    font-size: 11px;
}

.pagination a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 7px;
    background: white;
    border: 1px solid #e2e8f0;
    color: #64748b;
    text-decoration: none;
    font-size: 10px;
    margin-left: 3px;
}

@media(max-width:1000px) {
    .filters {
        grid-template-columns: repeat(2, 1fr);
    }

    .detail-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:600px) {
    .summary {
        flex-wrap: wrap !important;
    }

    .summary-card {
        flex: 1 1 calc(50% - 14px) !important;
        width: calc(50% - 14px) !important;
    }

    .filters {
        grid-template-columns: 1fr;
    }
}

</x-slot>

{{-- REKAP PRESENSI --}}
<section class="summary">

    <div class="summary-card">
        <div class="summary-icon">
            <i class="fa-solid fa-clipboard-list"></i>
        </div>
        <div class="summary-label">Total Siswa</div>
        <div class="summary-number">{{ $totalCatatan }}</div>
    </div>

    <div class="summary-card">
        <div class="summary-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="summary-label">Hadir</div>
        <div class="summary-number">{{ $totalHadir }}</div>
    </div>

    <div class="summary-card">
        <div class="summary-icon">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div class="summary-label">Terlambat</div>
        <div class="summary-number">{{ $totalTerlambat }}</div>
    </div>

    <div class="summary-card">
        <div class="summary-icon">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>
        <div class="summary-label">{{ $labelStatusAkhir }}</div>
        <div class="summary-number">{{ $totalTidakHadir }}</div>
    </div>

</section>

{{-- DETAIL PRESENSI --}}
<section class="detail-panel" id="detailPresensi" hidden>

    <div class="detail-header">
        <div>
            <h3 class="panel-title">
                <i class="fa-solid fa-clipboard-check"></i>
                Detail Absensi
            </h3>
            <p style="color:#8492a6;font-size:11px;">
                Informasi lengkap catatan presensi siswa.
            </p>
        </div>

        <a href="#" class="back-btn" onclick="kembaliKeRiwayat();return false;">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Riwayat
        </a>
    </div>

    <div class="detail-grid">

        <div class="detail-field">
            <label>Nama Siswa</label>
            <p id="detailNama">-</p>
        </div>

        <div class="detail-field">
            <label>NIS</label>
            <p id="detailNis">-</p>
        </div>

        <div class="detail-field">
            <label>Kelas</label>
            <p id="detailKelas">-</p>
        </div>

        <div class="detail-field">
            <label>Tanggal Presensi</label>
            <p id="detailTanggal">-</p>
        </div>

        <div class="detail-field">
            <label>Jam Masuk</label>
            <p id="detailMasuk">-</p>
        </div>

        <div class="detail-field">
            <label>Jam Pulang</label>
            <p id="detailPulang">-</p>
        </div>

        <div class="detail-field">
            <label>Status Kehadiran</label>
            <p id="detailStatus">-</p>
        </div>

        <div class="detail-field">
            <label>Keterangan</label>
            <p id="detailKeterangan">-</p>
        </div>

    </div>

</section>

{{-- TABEL RIWAYAT --}}
<div class="panel" id="mainPanel">

    <h3 class="panel-title">
        <i class="fa-solid fa-filter"></i>
        Cari dan Filter Riwayat
    </h3>

    <form class="filters" method="GET" action="{{ route('bk.riwayat-presensi') }}">

        <input
            type="date"
            name="tanggal"
            value="{{ $tanggal }}"
        >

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
            <option value="tepat_waktu" {{ $status == 'tepat_waktu' ? 'selected' : '' }}>
                Hadir
            </option>
            <option value="terlambat" {{ $status == 'terlambat' ? 'selected' : '' }}>
                Terlambat
            </option>
            <option value="izin" {{ $status == 'izin' ? 'selected' : '' }}>
                Izin
            </option>
            <option value="sakit" {{ $status == 'sakit' ? 'selected' : '' }}>
                Sakit
            </option>
            <option value="alpa" {{ $status == 'alpa' ? 'selected' : '' }}>
                Alpha
            </option>
            <option value="belum_hadir" {{ $status == 'belum_hadir' ? 'selected' : '' }}>
                Belum Hadir
            </option>
        </select>

        <input
            type="search"
            name="cari"
            value="{{ $cari }}"
            placeholder="Cari nama atau NIS..."
        >

        <button type="submit">
            <i class="fa-solid fa-magnifying-glass"></i>
            Cari
        </button>

        <a href="{{ route('bk.riwayat-presensi') }}"
           style="display:flex;align-items:center;justify-content:center;padding:11px;background:#eef4ff;color:#3478f6;border:1px solid #dce7ff;border-radius:8px;font-size:11px;">
            Reset
        </a>

    </form>

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>

            <tbody>

                @forelse($riwayat as $index => $data)

                    @php
                        $lbl = [
                            'tepat_waktu' => 'Hadir',
                            'terlambat' => 'Terlambat',
                            'izin' => 'Izin',
                            'sakit' => 'Sakit',
                            'alpa' => 'Alpha'
                        ][$data->check_in_status] ?? 'Belum Hadir';

                        $cls = [
                            'tepat_waktu' => 'hadir',
                            'terlambat' => 'terlambat',
                            'izin' => 'izin',
                            'sakit' => 'izin',
                            'alpa' => 'alpha'
                        ][$data->check_in_status] ?? 'belum-hadir';

                        $ket = match($data->check_in_status) {
                            'terlambat' => 'Siswa datang melewati waktu masuk.',
                            'izin' => 'Siswa tercatat izin.',
                            'sakit' => 'Siswa tercatat sakit.',
                            'alpa' => 'Tidak hadir tanpa keterangan.',
                            'tepat_waktu' => 'Hadir tepat waktu.',
                            default => 'Siswa belum melakukan presensi.'
                        };
                    @endphp

                    <tr>
                        <td>{{ $riwayat->firstItem() + $index }}</td>

                        <td>
                            {{ $data->attendance_date?->translatedFormat('d M Y') ?? '-' }}
                        </td>

                        <td>{{ $data->student->nis ?? '-' }}</td>

                        <td>
                            <div class="student-name">
                                {{ $data->student->nama_lengkap ?? '-' }}
                            </div>
                        </td>

                        <td>
                            <span class="class-badge">
                                {{ $data->student->kelas ?? '-' }}
                            </span>
                        </td>

                        <td>{{ $data->check_in_at?->format('H:i') ?? '-' }}</td>

                        <td>{{ $data->check_out_at?->format('H:i') ?? '-' }}</td>

                        <td>
                            <span class="status {{ $cls }}">
                                {{ $lbl }}
                            </span>
                        </td>

                        <td>
                            <button
                                type="button"
                                class="detail-btn"
                                onclick="lihatDetail(this)"
                                data-nama="{{ $data->student->nama_lengkap ?? '' }}"
                                data-nis="{{ $data->student->nis ?? '' }}"
                                data-kelas="{{ $data->student->kelas ?? '' }}"
                                data-tanggal="{{ $data->attendance_date?->translatedFormat('d M Y') }}"
                                data-masuk="{{ $data->check_in_at?->format('H:i') ?? '-' }}"
                                data-pulang="{{ $data->check_out_at?->format('H:i') ?? '-' }}"
                                data-status="{{ $lbl }}"
                                data-keterangan="{{ $ket }}"
                            >
                                Lihat
                            </button>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9" style="text-align:center;padding:25px;color:#8492a6;">
                            Belum ada data siswa.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <div class="pagination">

        <span>
            @if($riwayat->total() > 0)
                Menampilkan {{ $riwayat->firstItem() }}–{{ $riwayat->lastItem() }}
                dari {{ $riwayat->total() }} siswa
            @else
                Tidak ada data
            @endif
        </span>

        <div>

            @if($riwayat->onFirstPage())
                <span style="background:#edf1f7;color:#8492a6;display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:7px;font-size:10px;">
                    <i class="fa-solid fa-chevron-left"></i>
                </span>
            @else
                <a href="{{ $riwayat->previousPageUrl() }}">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
            @endif

            @if($riwayat->hasMorePages())
                <a href="{{ $riwayat->nextPageUrl() }}">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            @else
                <span style="background:#edf1f7;color:#8492a6;display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:7px;font-size:10px;">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>
            @endif

        </div>

    </div>

    <div class="note">
        <i class="fa-solid fa-circle-info"></i>
        Gunakan filter untuk menemukan catatan berdasarkan tanggal, kelas, atau status siswa.
        Siswa yang belum melakukan presensi tetap ditampilkan dengan status Belum Hadir.
    </div>

</div>

<script>
function lihatDetail(btn) {

    const f = (id, v) => {
        document.getElementById(id).textContent = v || '-';
    };

    f('detailNama', btn.dataset.nama);
    f('detailNis', btn.dataset.nis);
    f('detailKelas', btn.dataset.kelas);
    f('detailTanggal', btn.dataset.tanggal);
    f('detailMasuk', btn.dataset.masuk);
    f('detailPulang', btn.dataset.pulang);
    f('detailStatus', btn.dataset.status);
    f('detailKeterangan', btn.dataset.keterangan);

    document.getElementById('detailPresensi').hidden = false;
    document.getElementById('mainPanel').hidden = true;

    document.getElementById('detailPresensi').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}

function kembaliKeRiwayat() {

    document.getElementById('detailPresensi').hidden = true;
    document.getElementById('mainPanel').hidden = false;
}
</script>

</x-bk-layout>
