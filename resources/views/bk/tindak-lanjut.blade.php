<x-bk-layout
    title="Tindak Lanjut Siswa"
    subtitle="Kelola catatan penanganan dan pendampingan siswa."
>
    <x-slot:styles>
        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e5edf8;
            border-radius: 14px;
            padding: 19px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .stat-card p {
            font-size: 11px;
            color: #8492a6;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .stat-card h2 {
            font-size: 24px;
            color: #26364d;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 11px;
            font-size: 16px;
        }

        .icon-blue {
            background: #e8f0ff;
            color: #3478f6;
        }

        .icon-orange {
            background: #fff0dd;
            color: #ed922d;
        }

        .icon-green {
            background: #dcfce7;
            color: #16a34a;
        }

        /* PANEL */
        .panel {
            background: white;
            border: 1px solid #e5edf8;
            border-radius: 15px;
            padding: 20px;
            min-width: 0;
            margin-bottom: 20px;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 18px;
        }

        .panel-heading h2 {
            color: #26364d;
            font-size: 14px;
            font-weight: 700;
        }

        .panel-heading p {
            color: #8492a6;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.7;
        }

        /* FILTER */
        .filter-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1.3fr auto auto;
            align-items: end;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label,
        .filter-grid label {
            display: block;
            font-size: 11px;
            font-weight: bold;
            color: #50617d;
            margin-bottom: 8px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #dce5f2;
            border-radius: 8px;
            outline: none;
            color: #334155;
            background: white;
            font-family: inherit;
            font-size: 11px;
            min-width: 0;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #3478f6;
            box-shadow: 0 0 0 3px #3478f618;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
            line-height: 1.6;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            font-family: inherit;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-primary {
            background: #3478f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2860d8;
        }

        .btn-light {
            background: #eef4ff;
            color: #41649d;
        }

        .btn-light:hover {
            background: #dfeaff;
        }

        .btn-small {
            padding: 8px 10px;
            font-size: 11px;
        }

        /* TABEL */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        thead {
            background: #f4f7ff;
        }

        th {
            text-align: left;
            padding: 14px 12px;
            color: #7384a1;
            font-size: 10px;
            letter-spacing: .3px;
            white-space: nowrap;
            border-bottom: 1px solid #e7edf7;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf1f8;
            color: #566781;
            font-size: 12px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f9fbff;
        }

        .student-name {
            color: #263b62;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .student-nis {
            color: #99a6bb;
            font-size: 10px;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-belum {
            color: #c26a14;
            background: #fff0dc;
        }

        .status-proses {
            color: #245ec8;
            background: #e3edff;
        }

        .status-selesai {
            color: #168044;
            background: #dcfce7;
        }

        .table-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .table-footer {
            padding-top: 16px;
            font-size: 11px;
            color: #8492a6;
        }

        .empty-state {
            text-align: center;
            padding: 32px 10px;
            color: #8492a6;
        }

        .empty-state i {
            font-size: 28px;
            margin-bottom: 12px;
            color: #b8c9e6;
        }

        .empty-state p {
            font-size: 12px;
        }

        /* ALUR TINDAK LANJUT */
        .workflow {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .workflow-item {
            border: 1px solid #e5edf8;
            background: #f7f9fd;
            border-radius: 11px;
            padding: 15px;
        }

        .workflow-number {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            color: #3478f6;
            background: #e8f0ff;
            border-radius: 9px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .workflow-item h3 {
            color: #263b62;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .workflow-item p {
            color: #8492a6;
            font-size: 11px;
            line-height: 1.7;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 100;
            background: #14213d80;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            width: 100%;
            max-width: 540px;
            max-height: 90vh;
            overflow-y: auto;
            background: white;
            padding: 20px;
            border-radius: 15px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            color: #26364d;
            font-size: 16px;
        }

        .modal-close {
            width: 33px;
            height: 33px;
            flex-shrink: 0;
            border: none;
            border-radius: 9px;
            color: #63738d;
            background: #edf3ff;
            cursor: pointer;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
        }

        .detail-item {
            padding: 14px;
            background: #f5f8ff;
            border-radius: 10px;
            overflow-wrap: anywhere;
        }

        .detail-item small {
            display: block;
            color: #8492a6;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .detail-item strong {
            display: block;
            color: #334766;
            font-size: 12px;
            white-space: pre-wrap;
            line-height: 1.6;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .workflow {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .stats,
            .filter-grid,
            .workflow,
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .table-wrap {
                width: 100%;
            }
        }
    </x-slot:styles>

    @php
        $catatanPerSiswa = $catatan->sortByDesc('created_at')->groupBy('student_id');
        $totalKasus = $catatan->count();
        $belumDitangani = $catatan->where('status', 'Belum Ditangani')->count();
        $selesaiDitangani = $catatan->where('status', 'Selesai')->count();
    @endphp

    {{-- NOTIFIKASI --}}
    {{-- Notif sukses (session('success')) sudah ditampilkan oleh <x-bk-layout>,
         jadi tidak ditulis lagi di sini supaya tidak muncul dobel. --}}
    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Data belum berhasil disimpan:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <section class="stats">
        <div class="stat-card">
            <div>
                <p>Total Catatan Penanganan</p>
                <h2>{{ $totalKasus }}</h2>
            </div>
            <div class="stat-icon icon-blue">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p>Belum Ditangani</p>
                <h2>{{ $belumDitangani }}</h2>
            </div>
            <div class="stat-icon icon-orange">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p>Selesai Ditangani</p>
                <h2>{{ $selesaiDitangani }}</h2>
            </div>
            <div class="stat-icon icon-green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </section>

    {{-- FILTER DATA SISWA --}}
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>
                    <i class="fa-solid fa-filter" style="color:#3478f6;margin-right:8px;"></i>
                    Filter Data Siswa
                </h2>
                <p>Cari siswa berdasarkan kelas, tindakan, atau nama.</p>
            </div>
        </div>

        <form id="filterForm">
            <div class="filter-grid">
                <div>
                    <label for="filterKelas">Kelas</label>
                    <select id="filterKelas">
                        <option value="">Semua kelas</option>
                        @foreach ($semuaSiswa->pluck('kelas')->filter()->unique()->sort() as $kelas)
                            <option value="{{ $kelas }}">{{ $kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filterMasalah">Jenis Tindakan</label>
                    <select id="filterMasalah">
                        <option value="">Semua tindakan</option>
                        <option value="Pemanggilan siswa">Pemanggilan siswa</option>
                        <option value="Konseling individu">Konseling individu</option>
                        <option value="Koordinasi wali kelas">Koordinasi wali kelas</option>
                        <option value="Komunikasi dengan orang tua">Komunikasi dengan orang tua</option>
                        <option value="Pemantauan lanjutan">Pemantauan lanjutan</option>
                    </select>
                </div>

                <div>
                    <label for="cariSiswa">Nama Siswa / NIS</label>
                    <input type="text" id="cariSiswa" placeholder="Cari nama atau NIS...">
                </div>

                <button class="btn btn-primary" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i> Cari
                </button>

                <button class="btn btn-light" type="button" id="resetFilter">
                    Reset
                </button>
            </div>
        </form>
    </section>

    {{-- DAFTAR TINDAK LANJUT --}}
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Daftar Tindak Lanjut</h2>
                <p>Catatan penanganan yang tersimpan di database.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>SISWA</th>
                        <th>KELAS</th>
                        <th>JENIS TINDAKAN</th>
                        <th>TANGGAL</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody id="studentRows">
                    @forelse ($dataSiswa as $siswa)
                        @php
                            $catatanTerbaru = $catatanPerSiswa->get($siswa->id)?->first();
                            $status = $catatanTerbaru->status ?? 'Belum Ditangani';

                            $statusClass = match ($status) {
                                'Selesai' => 'status-selesai',
                                'Dalam Proses' => 'status-proses',
                                default => 'status-belum',
                            };
                        @endphp

                        <tr
                            data-kelas="{{ $siswa->kelas }}"
                            data-nama="{{ $siswa->nama_lengkap }}"
                            data-nis="{{ $siswa->nis }}"
                            data-masalah="{{ $catatanTerbaru->problem_type ?? '' }}"
                        >
                            <td>
                                <div class="student-name">{{ $siswa->nama_lengkap }}</div>
                                <div class="student-nis">NIS: {{ $siswa->nis ?? '-' }}</div>
                            </td>

                            <td>{{ $siswa->kelas ?? '-' }}</td>
                            <td>{{ $catatanTerbaru->problem_type ?? 'Belum ada catatan' }}</td>
                            <td>{{ $catatanTerbaru?->follow_up_date?->format('d/m/Y') ?? '-' }}</td>

                            <td>
                                <span class="badge-status {{ $statusClass }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <td>
                                <div class="table-actions">
                                    <button
                                        type="button"
                                        class="btn btn-light btn-small"
                                        onclick="lihatDetail(this)"
                                        data-nama="{{ $siswa->nama_lengkap }}"
                                        data-nis="{{ $siswa->nis }}"
                                        data-kelas="{{ $siswa->kelas }}"
                                        data-tindakan="{{ $catatanTerbaru->problem_type ?? '-' }}"
                                        data-tanggal="{{ $catatanTerbaru?->follow_up_date?->format('d/m/Y') ?? '-' }}"
                                        data-status="{{ $status }}"
                                        data-catatan="{{ $catatanTerbaru->note ?? 'Belum ada catatan penanganan.' }}"
                                        aria-label="Lihat detail"
                                    >
                                        <i class="fa-regular fa-eye"></i>
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-primary btn-small"
                                        onclick="bukaCatatan(this)"
                                        data-id="{{ $siswa->id }}"
                                        data-nama="{{ $siswa->nama_lengkap }}"
                                    >
                                        <i class="fa-solid fa-pen"></i> Catat
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fa-solid fa-users"></i>
                                    <p>Belum ada data siswa di database.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer" id="filterInfo">
            Menampilkan {{ $dataSiswa->count() }} siswa
        </div>
    </section>

    {{-- ALUR TINDAK LANJUT --}}
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Alur Tindak Lanjut</h2>
                <p>Tahapan pendampingan siswa oleh Guru BK.</p>
            </div>
        </div>

        <div class="workflow">
            <div class="workflow-item">
                <div class="workflow-number">1</div>
                <h3>Identifikasi Masalah</h3>
                <p>Kenali kondisi siswa dan tentukan jenis tindak lanjut yang dibutuhkan.</p>
            </div>

            <div class="workflow-item">
                <div class="workflow-number">2</div>
                <h3>Catat Penanganan</h3>
                <p>Simpan tindakan, tanggal, catatan, dan status penanganan siswa.</p>
            </div>

            <div class="workflow-item">
                <div class="workflow-number">3</div>
                <h3>Pantau Perkembangan</h3>
                <p>Perbarui catatan sesuai perkembangan dan hasil pendampingan.</p>
            </div>
        </div>
    </section>

    {{-- MODAL DETAIL --}}
    <div class="modal" id="modalDetail">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detail Tindak Lanjut</h2>
                <button type="button" class="modal-close" onclick="tutupModal('modalDetail')">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div id="detailContent"></div>

            <div class="modal-actions">
                <button type="button" class="btn btn-light"
                    onclick="tutupModal('modalDetail')">Tutup</button>
            </div>
        </div>
    </div>

    {{-- MODAL CATATAN --}}
    <div class="modal" id="modalCatatan">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Tambah Catatan Penanganan</h2>
                <button type="button" class="modal-close" onclick="tutupModal('modalCatatan')">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="formCatatan" method="POST" action="{{ route('bk.tindak-lanjut.simpan') }}">
                @csrf

                <input type="hidden" id="idSiswa" name="student_id">

                <div class="form-group">
                    <label for="namaSiswa">Nama Siswa</label>
                    <input type="text" id="namaSiswa" readonly>
                </div>

                <div class="form-group">
                    <label for="tanggalPenanganan">Tanggal Penanganan</label>
                    <input type="date" id="tanggalPenanganan" name="follow_up_date" required>
                </div>

                <div class="form-group">
                    <label for="jenisTindakan">Tindakan yang Dilakukan</label>
                    <select id="jenisTindakan" name="problem_type" required>
                        <option value="">Pilih tindakan</option>
                        <option value="Pemanggilan siswa">Pemanggilan siswa</option>
                        <option value="Konseling individu">Konseling individu</option>
                        <option value="Koordinasi wali kelas">Koordinasi wali kelas</option>
                        <option value="Komunikasi dengan orang tua">Komunikasi dengan orang tua</option>
                        <option value="Pemantauan lanjutan">Pemantauan lanjutan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="catatanPenanganan">Catatan Penanganan</label>
                    <textarea id="catatanPenanganan" name="note"
                        placeholder="Tuliskan ringkasan tindakan atau hasil penanganan..."
                        required></textarea>
                </div>

                <div class="form-group">
                    <label for="statusPenanganan">Status Penanganan</label>
                    <select id="statusPenanganan" name="status" required>
                        <option value="Belum Ditangani">Belum Ditangani</option>
                        <option value="Dalam Proses">Dalam Proses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-light"
                        onclick="tutupModal('modalCatatan')">Batal</button>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- JAVASCRIPT --}}
    <script>
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        function bukaModal(id) {
            document.getElementById(id).classList.add('show');
        }

        function tutupModal(id) {
            document.getElementById(id).classList.remove('show');
        }

        function lihatDetail(button) {
            const data = button.dataset;

            document.getElementById('detailContent').innerHTML = `
                <div class="detail-grid">
                    <div class="detail-item">
                        <small>Nama Siswa</small>
                        <strong>${escapeHTML(data.nama)}</strong>
                    </div>
                    <div class="detail-item">
                        <small>NIS</small>
                        <strong>${escapeHTML(data.nis || '-')}</strong>
                    </div>
                    <div class="detail-item">
                        <small>Kelas</small>
                        <strong>${escapeHTML(data.kelas || '-')}</strong>
                    </div>
                    <div class="detail-item">
                        <small>Tindakan</small>
                        <strong>${escapeHTML(data.tindakan)}</strong>
                    </div>
                    <div class="detail-item">
                        <small>Tanggal Penanganan</small>
                        <strong>${escapeHTML(data.tanggal)}</strong>
                    </div>
                    <div class="detail-item">
                        <small>Status</small>
                        <strong>${escapeHTML(data.status)}</strong>
                    </div>
                    <div class="detail-item" style="grid-column:1/-1;">
                        <small>Catatan Penanganan Terakhir</small>
                        <strong>${escapeHTML(data.catatan)}</strong>
                    </div>
                </div>
            `;

            bukaModal('modalDetail');
        }

        function bukaCatatan(button) {
            document.getElementById('formCatatan').reset();
            document.getElementById('idSiswa').value = button.dataset.id;
            document.getElementById('namaSiswa').value = button.dataset.nama;

            const sekarang = new Date();
            const tanggalLokal = new Date(
                sekarang.getTime() - sekarang.getTimezoneOffset() * 60000
            ).toISOString().slice(0, 10);

            document.getElementById('tanggalPenanganan').value = tanggalLokal;
            document.getElementById('statusPenanganan').value = 'Belum Ditangani';

            bukaModal('modalCatatan');
        }

        document.getElementById('filterForm').addEventListener('submit', function (event) {
            event.preventDefault();
            terapkanFilter();
        });

        document.getElementById('resetFilter').addEventListener('click', function () {
            document.getElementById('filterKelas').value = '';
            document.getElementById('filterMasalah').value = '';
            document.getElementById('cariSiswa').value = '';
            terapkanFilter();
        });

        document.getElementById('filterKelas').addEventListener('change', terapkanFilter);
        document.getElementById('filterMasalah').addEventListener('change', terapkanFilter);
        document.getElementById('cariSiswa').addEventListener('input', terapkanFilter);

        function terapkanFilter() {
            const kelas = document.getElementById('filterKelas').value.toLowerCase();
            const masalah = document.getElementById('filterMasalah').value.toLowerCase();
            const cari = document.getElementById('cariSiswa').value.toLowerCase().trim();

            const rows = [...document.querySelectorAll('#studentRows tr[data-nama]')];
            let jumlah = 0;

            rows.forEach(row => {
                const cocokKelas =
                    !kelas || (row.dataset.kelas || '').toLowerCase() === kelas;

                const cocokMasalah =
                    !masalah || (row.dataset.masalah || '').toLowerCase() === masalah;

                const cocokCari =
                    !cari ||
                    (row.dataset.nama || '').toLowerCase().includes(cari) ||
                    (row.dataset.nis || '').toLowerCase().includes(cari);

                const tampil = cocokKelas && cocokMasalah && cocokCari;
                row.style.display = tampil ? '' : 'none';

                if (tampil) jumlah++;
            });

            document.getElementById('filterInfo').textContent =
                `Menampilkan ${jumlah} dari ${rows.length} siswa`;
        }

        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    modal.classList.remove('show');
                }
            });
        });
    </script>
</x-bk-layout>