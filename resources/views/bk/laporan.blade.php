
<x-bk-layout title="Laporan Kehadiran" subtitle="Rekap dan cetak laporan presensi siswa.">

    <x-slot name="styles">
        .summary {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            gap: 16px;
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
            padding: 20px;
        }

        .summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 18px;
        }

        .summary-top p {
            color: #7a899e;
            font-size: 12px;
        }

        .summary-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: #e8efff;
            color: #3478f6;
        }

        .summary-card h2 {
            font-size: 27px;
            margin-bottom: 6px;
        }

        .summary-card small {
            color: #8996a9;
            font-size: 11px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .panel-heading h2 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .panel-heading p {
            color: #8996a9;
            font-size: 12px;
        }

        .print-title {
            display: none;
        }

        .filters {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 14px;
            margin-bottom: 17px;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .field input,
        .field select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dce5f2;
            border-radius: 9px;
            outline: none;
            background: white;
            color: #26364d;
            font-size: 12px;
            font-family: inherit;
        }

        .field input:focus,
        .field select:focus {
            border-color: #3478f6;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .action-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .button {
            border: none;
            padding: 11px 15px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: inherit;
        }

        .button-primary {
            background: #3478f6;
            color: white;
        }

        .button-primary:hover {
            background: #245fd0;
        }

        .button-light {
            background: #edf3ff;
            color: #2860d8;
        }

        .button-light:hover {
            background: #dce8ff;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .hadir {
            background: #dcfce7;
            color: #15803d;
        }

        .terlambat {
            background: #ffedd5;
            color: #c2410c;
        }

        .izin {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .sakit {
            background: #fef3c7;
            color: #92400e;
        }

        .alpha {
            background: #fee2e2;
            color: #b91c1c;
        }

        .belum-ada-status {
            background: #e5e7eb;
            color: #374151;
        }

        .report-footer {
            color: #8996a9;
            font-size: 11px;
            text-align: right;
            margin-top: 16px;
        }

        @media (max-width: 700px) {
            .summary {
                flex-wrap: wrap !important;
            }

            .summary-card {
                flex: 1 1 calc(50% - 16px) !important;
                width: calc(50% - 16px) !important;
            }

            .filters {
                grid-template-columns: 1fr;
            }
        }

        .notice {
            font-size: 11px !important;
            font-weight: 400 !important;
            line-height: 1.6;
            padding: 12px 15px;
        }

        .notice i {
            font-size: 12px;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 15mm;
            }

            body {
                background: white !important;
                color: black !important;
            }

            .sidebar,
            .profile-area,
            .notice,
            .summary,
            .filters,
            .actions,
            .report-footer,
            .no-print {
                display: none !important;
            }

            .main {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            .panel {
                display: block !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                background: white !important;
            }

            .panel-heading {
                display: block !important;
                margin-bottom: 18px !important;
            }

            .panel-heading > div:first-child {
                display: none !important;
            }

            .print-title {
                display: block !important;
                margin-bottom: 18px !important;
            }

            .print-title h2 {
                font-size: 18px !important;
                color: black !important;
                margin-bottom: 5px !important;
            }

            .print-title p {
                font-size: 11px !important;
                color: #555 !important;
            }

            .table-wrap {
                width: 100% !important;
                overflow: visible !important;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 10px !important;
            }

            th,
            td {
                border: 1px solid #ccc !important;
                padding: 8px !important;
                color: black !important;
                background: white !important;
            }

            th {
                background: #eee !important;
                font-weight: bold !important;
            }

            tr {
                break-inside: avoid !important;
            }

            .status {
                display: inline !important;
                padding: 0 !important;
                margin: 0 !important;
                border: none !important;
                border-radius: 0 !important;
                background: transparent !important;
                color: black !important;
                font-size: 10px !important;
                font-weight: 400 !important;
                box-shadow: none !important;
            }
        }
    </x-slot>

    <div class="notice">
        <i class="fa-solid fa-circle-info"></i>
        Laporan menampilkan data presensi yang tersimpan di database. Gunakan filter untuk melihat data tertentu.
    </div>

    <section class="summary">
        <div class="summary-card">
            <div class="summary-top">
                <p>Total Data Presensi</p>
                <div class="summary-icon">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
            </div>
            <h2 id="totalData">0</h2>
            <small>Data sesuai filter</small>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <p>Hadir</p>
                <div class="summary-icon" style="background:#dcfce7;color:#15803d;">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>
            <h2 id="totalHadir">0</h2>
            <small>Presensi tepat waktu</small>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <p>Izin dan Sakit</p>
                <div class="summary-icon" style="background:#fef3c7;color:#92400e;">
                    <i class="fa-solid fa-envelope"></i>
                </div>
            </div>
            <h2 id="totalIzinSakit">0</h2>
            <small>Presensi dengan keterangan</small>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <p>Tanpa Keterangan</p>
                <div class="summary-icon" style="background:#fee2e2;color:#b91c1c;">
                    <i class="fa-solid fa-user-xmark"></i>
                </div>
            </div>
            <h2 id="totalAlpha">0</h2>
            <small>Presensi berstatus alpha</small>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>
                    <i class="fa-solid fa-filter" style="color:#3478f6;"></i>
                    Filter Laporan
                </h2>
                <p>Atur data berdasarkan kelas, status, dan tanggal.</p>
            </div>
        </div>

        <div class="print-title">
            <h2>Laporan Presensi Siswa</h2>
            <p>SMKN 1 Purbalingga - SMEGA Learn</p>
        </div>

        <div class="filters">
            <div class="field">
                <label for="filterKelas">Kelas</label>
                <select id="filterKelas">
                    <option value="">Semua Kelas</option>
                    @foreach (collect($dataPresensi)->pluck('kelas')->filter()->unique()->sort() as $kelas)
                        <option value="{{ $kelas }}">{{ $kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="filterStatus">Status Kehadiran</label>
                <select id="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="Hadir">Hadir</option>
                    <option value="Terlambat">Terlambat</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpha">Alpha</option>
                    <option value="Belum Ada Status">Belum Ada Status</option>
                </select>
            </div>

            <div class="field">
                <label for="filterTanggal">Tanggal Presensi</label>
                <input type="date" id="filterTanggal">
            </div>
        </div>

        <div class="actions">
            <button type="button" class="button button-light" onclick="resetFilter()">
                <i class="fa-solid fa-rotate-left"></i>
                Reset Filter
            </button>

            <div class="action-group">
                <button type="button" class="button button-light" onclick="cetakLaporan()">
                    <i class="fa-solid fa-print"></i>
                    Cetak Laporan
                </button>

                <button type="button" class="button button-primary" onclick="eksporExcel()">
                    <i class="fa-solid fa-file-excel"></i>
                    Ekspor Excel
                </button>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="tabelLaporan"></tbody>
            </table>
        </div>

        <div class="report-footer">
            Menampilkan <span id="jumlahTampil">0</span> data presensi
        </div>
    </section>

    <script>
        const dataPresensi = @json($dataPresensi);
        const tabel = document.getElementById("tabelLaporan");

        function ambilDataFilter() {
            const kelas = document.getElementById("filterKelas").value;
            const status = document.getElementById("filterStatus").value;
            const tanggal = document.getElementById("filterTanggal").value;

            return dataPresensi.filter(function(data) {
                return (!kelas || data.kelas === kelas) &&
                       (!status || data.status === status) &&
                       (!tanggal || data.tanggal === tanggal);
            });
        }

        function formatTanggal(tanggal) {
            if (!tanggal) return "-";

            const bagian = tanggal.split("-");
            return bagian.length === 3
                ? bagian[2] + "-" + bagian[1] + "-" + bagian[0]
                : tanggal;
        }

        function tampilkanLaporan() {
            const hasil = ambilDataFilter();
            tabel.innerHTML = "";

            if (hasil.length === 0) {
                tabel.innerHTML = `
                    <tr>
                        <td colspan="6" class="empty">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <p style="margin-top:8px;">Data presensi tidak ditemukan.</p>
                        </td>
                    </tr>
                `;
            } else {
                hasil.forEach(function(data, index) {
                    const kelasStatus = String(data.status || "Belum Ada Status")
                        .toLowerCase()
                        .replace(/\s+/g, "-");

                    const baris = document.createElement("tr");

                    const nilai = [
                        index + 1,
                        data.nama || "-",
                        data.nis || "-",
                        data.kelas || "-",
                        formatTanggal(data.tanggal),
                        data.status || "Belum Ada Status"
                    ];

                    nilai.forEach(function(teks, kolom) {
                        const td = document.createElement("td");

                        if (kolom === 1) {
                            const strong = document.createElement("strong");
                            strong.textContent = teks;
                            td.appendChild(strong);
                        } else if (kolom === 5) {
                            const span = document.createElement("span");
                            span.className = "status " + kelasStatus;
                            span.textContent = teks;
                            td.appendChild(span);
                        } else {
                            td.textContent = teks;
                        }

                        baris.appendChild(td);
                    });

                    tabel.appendChild(baris);
                });
            }

            document.getElementById("jumlahTampil").textContent = hasil.length;
            document.getElementById("totalData").textContent = hasil.length;

            document.getElementById("totalHadir").textContent =
                hasil.filter(data => data.status === "Hadir").length;

            document.getElementById("totalIzinSakit").textContent =
                hasil.filter(data => ["Izin", "Sakit"].includes(data.status)).length;

            document.getElementById("totalAlpha").textContent =
                hasil.filter(data => data.status === "Alpha").length;
        }

        function resetFilter() {
            document.getElementById("filterKelas").value = "";
            document.getElementById("filterStatus").value = "";
            document.getElementById("filterTanggal").value = "";
            tampilkanLaporan();
        }

        function eksporExcel() {
            const hasil = ambilDataFilter();

            if (hasil.length === 0) {
                alert("Tidak ada data presensi untuk diekspor.");
                return;
            }

            const kolom = [
                "No.",
                "Nama Siswa",
                "NIS",
                "Kelas",
                "Tanggal",
                "Status"
            ];

            const baris = hasil.map(function(data, index) {
                return [
                    index + 1,
                    data.nama || "-",
                    data.nis || "-",
                    data.kelas || "-",
                    formatTanggal(data.tanggal),
                    data.status || "Belum Ada Status"
                ];
            });

            function escapeCSV(nilai) {
                return '"' + String(nilai).replace(/"/g, '""') + '"';
            }

            const isiCSV = [kolom, ...baris]
                .map(baris => baris.map(escapeCSV).join(";"))
                .join("\r\n");

            const file = new Blob(
                ["\uFEFF" + isiCSV],
                { type: "text/csv;charset=utf-8;" }
            );

            const url = URL.createObjectURL(file);
            const link = document.createElement("a");

            link.href = url;
            link.download = "laporan-presensi-smega-learn.csv";

            document.body.appendChild(link);
            link.click();
            link.remove();

            URL.revokeObjectURL(url);
        }

        function cetakLaporan() {
            window.print();
        }

        document.getElementById("filterKelas")
            .addEventListener("change", tampilkanLaporan);

        document.getElementById("filterStatus")
            .addEventListener("change", tampilkanLaporan);

        document.getElementById("filterTanggal")
            .addEventListener("change", tampilkanLaporan);

        tampilkanLaporan();
    </script>

</x-bk-layout>
