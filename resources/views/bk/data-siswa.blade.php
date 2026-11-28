
<x-bk-layout
    title="Data Siswa"
    subtitle="Lihat informasi siswa untuk membantu pemantauan dan pembinaan."
>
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

        .detail-panel {
            background: white;
            border: 1px solid #e5edf8;
            border-radius: 15px;
            padding: 24px;
            margin-bottom: 20px;
            min-width: 0;
        }

        .panel {
            background: white;
            border: 1px solid #e5edf8;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            min-width: 0;
        }

        .panel h3 {
            font-size: 14px;
            margin-bottom: 17px;
        }

        .filters {
            display: grid;
            grid-template-columns: 1fr 1fr 1.5fr auto auto;
            gap: 10px;
            margin-bottom: 18px;
        }

        .panel select,
        .panel input,
        .panel button {
            font-family: inherit;
            font-size: 11px;
            padding: 11px;
            border: 1px solid #dce5f2;
            border-radius: 8px;
            background: white;
            min-width: 0;
        }

        .panel button {
            border: none;
            color: white;
            background: #3478f6;
            cursor: pointer;
        }

        .panel button:hover {
            background: #2860d8;
        }

        .reset-btn {
            background: #eef4ff;
            color: #3478f6;
            border: 1px solid #dce7ff;
        }

        .reset-btn:hover {
            background: #dce7ff;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .panel table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
            font-size: 11px;
        }

        .panel th {
            text-align: left;
            padding: 13px 10px;
            color: #8492a6;
            background: #f7f9fd;
            font-weight: 600;
        }

        .panel td {
            padding: 14px 10px;
            border-bottom: 1px solid #edf1f7;
        }

        .student-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .class-badge {
            background: #e8f0ff;
            color: #2860d8;
            padding: 5px 8px;
            border-radius: 7px;
            font-size: 10px;
        }

        .detail-btn {
            color: #3478f6 !important;
            background: #eef4ff !important;
            padding: 8px 10px !important;
            border-radius: 7px !important;
            font-size: 10px !important;
        }

        .detail-btn:hover {
            background: #dce7ff !important;
        }

        .empty {
            text-align: center;
            padding: 25px !important;
            color: #8492a6;
        }

        .note {
            background: #eef5ff;
            color: #476181;
            border-radius: 10px;
            padding: 13px;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 16px;
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .detail-header h3 {
            font-size: 17px;
            margin-bottom: 6px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .detail-field {
            padding: 15px;
            background: #f7f9fd;
            border: 1px solid #e5edf8;
            border-radius: 10px;
        }

        .detail-field label {
            display: block;
            color: #8492a6;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .detail-field p {
            font-size: 13px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 15px;
            border-radius: 8px;
            background: #eef4ff;
            color: #3478f6;
            font-size: 11px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .back-btn:hover {
            background: #dce7ff;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            margin-top: 20px;
            gap: 12px;
        }

        .pagination > span {
            color: #8492a6;
            padding: 0;
            font-size: 11px;
            white-space: nowrap;
        }

        .pagination > div {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .pagination > div a,
        .pagination > div span {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 8px;
            background: #fff;
            border: 1px solid #e2e8f0;
            color: #64748b;
            text-decoration: none;
            font-size: 10px;
        }

        .pagination > div a:hover {
            background: #f1f5f9;
        }

        .pagination > div span[aria-disabled="true"] {
            background: #edf1f7 !important;
            color: #8492a6 !important;
        }

        @media (max-width: 1100px) {
            .filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .summary {
                flex-wrap: wrap !important;
            }

            .summary-card {
                flex: 1 1 calc(50% - 7px) !important;
                width: calc(50% - 7px) !important;
            }

            .filters,
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </x-slot:styles>

    {{-- Ringkasan Data Siswa --}}
    <section class="summary">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="summary-label">Total Siswa</div>
            <div class="summary-number">{{ $totalSiswa }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa-solid fa-school"></i>
            </div>
            <div class="summary-label">Jumlah Kelas</div>
            <div class="summary-number">{{ $totalKelas }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa-solid fa-code"></i>
            </div>
            <div class="summary-label">Jumlah Jurusan</div>
            <div class="summary-number">{{ $totalJurusan }}</div>
        </div>
    </section>

    {{-- Detail Siswa --}}
    <section class="detail-panel" id="detailSiswa" hidden>
        <div class="detail-header">
            <div>
                <h3>
                    <i class="fa-solid fa-user-graduate"></i>
                    Detail Siswa
                </h3>
                <p class="muted">Informasi siswa dari database.</p>
            </div>

            <button type="button" class="back-btn" onclick="kembaliKeDataSiswa()">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Data Siswa
            </button>
        </div>

        <div class="detail-grid">
            <div class="detail-field">
                <label>Nama Siswa</label>
                <p id="detailNama">-</p>
            </div>

            <div class="detail-field">
                <label>Nomor Induk Siswa (NIS)</label>
                <p id="detailNis">-</p>
            </div>

            <div class="detail-field">
                <label>Kelas</label>
                <p id="detailKelas">-</p>
            </div>

            <div class="detail-field">
                <label>Jurusan</label>
                <p id="detailJurusan">-</p>
            </div>

            <div class="detail-field">
                <label>Jenis Kelamin</label>
                <p id="detailGender">-</p>
            </div>

            <div class="detail-field">
                <label>Nomor Telepon</label>
                <p id="detailTelepon">-</p>
            </div>
        </div>
    </section>

    {{-- Tabel dan Filter Siswa --}}
    <section class="panel">
        <h3>
            <i class="fa-solid fa-filter"></i>
            Cari dan Filter Siswa
        </h3>

        <form class="filters" id="filterForm"
            action="{{ route('bk.data-siswa') }}" method="GET">

            <select name="kelas" id="filterKelas" aria-label="Filter kelas">
                <option value="">Semua Kelas</option>
                @foreach ($daftarKelas as $namaKelas)
                    <option value="{{ $namaKelas }}"
                        {{ $kelas === $namaKelas ? 'selected' : '' }}>
                        {{ $namaKelas }}
                    </option>
                @endforeach
            </select>

            <select name="jurusan" id="filterJurusan" aria-label="Filter jurusan">
                <option value="">Semua Jurusan</option>
                @foreach ($daftarJurusan as $namaJurusan)
                    <option value="{{ $namaJurusan }}"
                        {{ $jurusan === $namaJurusan ? 'selected' : '' }}>
                        {{ $namaJurusan }}
                    </option>
                @endforeach
            </select>

            <input type="search" name="cari" id="filterNama"
                value="{{ $cari }}"
                placeholder="Cari nama atau NIS siswa..."
                aria-label="Cari nama atau NIS">

            <button type="submit">
                <i class="fa-solid fa-magnifying-glass"></i>
                Cari
            </button>

            <a href="{{ route('bk.data-siswa') }}"
                class="back-btn reset-btn"
                style="justify-content:center;">
                Reset
            </a>
        </form>

        <p class="muted" style="margin-bottom:15px;">
            Menampilkan {{ $siswa->count() }} data pada halaman ini
            dari {{ $totalSiswa }} siswa sesuai filter.
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($siswa as $index => $dataSiswa)
                        @php
                            $gender = $dataSiswa->jenis_kelamin ?? '-';

                            if (strtolower($gender) === 'l') {
                                $gender = 'Laki-laki';
                            } elseif (strtolower($gender) === 'p') {
                                $gender = 'Perempuan';
                            }
                        @endphp

                        <tr>
                            <td>{{ $siswa->firstItem() + $index }}</td>
                            <td>{{ $dataSiswa->nis ?: '-' }}</td>
                            <td>
                                <div class="student-name">
                                    {{ $dataSiswa->nama_lengkap }}
                                </div>
                            </td>
                            <td>
                                <span class="class-badge">
                                    {{ $dataSiswa->kelas ?: '-' }}
                                </span>
                            </td>
                            <td>{{ $dataSiswa->jurusan ?: '-' }}</td>
                            <td>{{ $gender }}</td>
                            <td>
                                <button type="button"
                                    class="detail-btn"
                                    data-nama="{{ $dataSiswa->nama_lengkap }}"
                                    data-nis="{{ $dataSiswa->nis }}"
                                    data-kelas="{{ $dataSiswa->kelas }}"
                                    data-jurusan="{{ $dataSiswa->jurusan }}"
                                    data-gender="{{ $gender }}"
                                    data-telepon="{{ $dataSiswa->no_telepon }}">
                                    Lihat
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                <i class="fa-solid fa-user-slash"></i>
                                <br><br>
                                Data siswa tidak ditemukan.
                                <br>
                                Coba ubah kata pencarian atau filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="pagination">
            <span>
                @if ($siswa->total() > 0)
                    Menampilkan {{ $siswa->firstItem() }}–{{ $siswa->lastItem() }}
                    dari {{ $siswa->total() }} siswa
                @else
                    Tidak ada data yang ditampilkan
                @endif
            </span>

            <div>
                @if ($siswa->onFirstPage())
                    <span aria-disabled="true">
                        <i class="fa-solid fa-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $siswa->previousPageUrl() }}"
                        aria-label="Halaman sebelumnya">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                @endif

                @if ($siswa->hasMorePages())
                    <a href="{{ $siswa->nextPageUrl() }}"
                        aria-label="Halaman berikutnya">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                @else
                    <span aria-disabled="true">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>
                @endif
            </div>
        </div>

        <div class="note">
            <i class="fa-solid fa-circle-info"></i>
            Data siswa ditampilkan berdasarkan informasi yang tersimpan
            di database SMEGA Learn.
        </div>
    </section>

    {{-- JavaScript Detail Siswa --}}
    <script>
        document.querySelectorAll('.detail-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('detailNama').textContent =
                    button.dataset.nama || '-';

                document.getElementById('detailNis').textContent =
                    button.dataset.nis || '-';

                document.getElementById('detailKelas').textContent =
                    button.dataset.kelas || '-';

                document.getElementById('detailJurusan').textContent =
                    button.dataset.jurusan || '-';

                document.getElementById('detailGender').textContent =
                    button.dataset.gender || '-';

                document.getElementById('detailTelepon').textContent =
                    button.dataset.telepon || '-';

                document.getElementById('detailSiswa').hidden = false;

                document.getElementById('detailSiswa').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });

        function kembaliKeDataSiswa() {
            document.getElementById('detailSiswa').hidden = true;
        }
    </script>

</x-bk-layout>
