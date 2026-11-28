
<x-bk-layout
    title="Tren Kehadiran"
    subtitle="Pantau perkembangan kehadiran siswa berdasarkan periode dan kelas."
>
    <x-slot:styles>
        .panel {
            background: white;
            border: 1px solid #e5edf8;
            border-radius: 15px;
            padding: 20px;
            min-width: 0;
            margin-bottom: 20px;
        }

        .panel h3 {
            font-size: 14px;
            margin-bottom: 8px;
        }

        .filters {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 10px;
            margin-top: 18px;
        }

        .panel select,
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

        .summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: white;
            border: 1px solid #e5edf8;
            border-radius: 14px;
            padding: 19px;
            min-width: 0;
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

        .summary-description {
            font-size: 10px;
            color: #8492a6;
            margin-top: 7px;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .chart-box {
            position: relative;
            height: 290px;
            margin-top: 20px;
        }

        .chart-box.small {
            height: 260px;
        }

        .chart-title {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
        }

        .chart-title h3 {
            margin-bottom: 7px;
        }

        .chart-label {
            display: inline-block;
            background: #eef4ff;
            color: #3478f6;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 10px;
            white-space: nowrap;
        }

        .insight-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .insight-item {
            background: #f7f9fd;
            border: 1px solid #edf1f7;
            border-radius: 11px;
            padding: 15px;
        }

        .insight-item i {
            color: #3478f6;
            margin-bottom: 10px;
        }

        .insight-item h4 {
            font-size: 12px;
            margin-bottom: 7px;
        }

        .insight-item p {
            color: #8492a6;
            font-size: 11px;
            line-height: 1.7;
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

        @media (max-width: 1200px) {
            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .chart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .filters,
            .insight-list {
                grid-template-columns: 1fr;
            }

            .chart-box {
                height: 250px;
            }
        }
    </x-slot:styles>

    {{-- FILTER TREN KEHADIRAN --}}
    <section class="panel">
        <h3><i class="fa-solid fa-filter"></i> Filter Tren Kehadiran</h3>
        <p class="muted">
            Pilih periode dan kelas untuk melihat ringkasan data kehadiran.
        </p>

        <form class="filters" id="filterForm" method="GET"
            action="{{ route('bk.tren-kehadiran') }}">

            <select id="filterPeriode" name="periode" aria-label="Pilih periode">
                <option value="mingguan" {{ $periode === 'mingguan' ? 'selected' : '' }}>
                    7 Hari Terakhir
                </option>
                <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>
                    30 Hari Terakhir
                </option>
                <option value="semester" {{ $periode === 'semester' ? 'selected' : '' }}>
                    Semester
                </option>
            </select>

            <select id="filterKelas" name="kelas" aria-label="Pilih kelas">
                <option value="">Semua Kelas</option>
                @foreach ($daftarKelas as $namaKelas)
                    <option value="{{ $namaKelas }}"
                        {{ $kelas === $namaKelas ? 'selected' : '' }}>
                        {{ $namaKelas }}
                    </option>
                @endforeach
            </select>

            <button type="submit">
                <i class="fa-solid fa-chart-column"></i> Terapkan
            </button>
        </form>
    </section>

    {{-- RINGKASAN KEHADIRAN --}}
    <section class="summary">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div class="summary-label">Persentase Kehadiran</div>
            <div class="summary-number">{{ $persentaseHadir }}%</div>
            <div class="summary-description">Hadir dan terlambat</div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div class="summary-label">Hadir</div>
            <div class="summary-number">{{ $jumlahHadir }}</div>
            <div class="summary-description">Catatan hadir tepat waktu</div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="summary-label">Terlambat</div>
            <div class="summary-number">{{ $jumlahTerlambat }}</div>
            <div class="summary-description">Catatan keterlambatan</div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa-solid fa-user-xmark"></i>
            </div>
            <div class="summary-label">Tidak Hadir</div>
            <div class="summary-number">{{ $jumlahIzinSakit + $jumlahAlpa }}</div>
            <div class="summary-description">Izin, sakit, atau alpa</div>
        </div>
    </section>

    {{-- GRAFIK KEHADIRAN --}}
    <section class="chart-grid">
        <div class="panel">
            <div class="chart-title">
                <div>
                    <h3>Grafik Tren Kehadiran</h3>
                    <p class="muted">
                        Perubahan persentase kehadiran dari waktu ke waktu.
                    </p>
                </div>

                <span class="chart-label" id="labelPeriode">
                    {{ $periode === 'mingguan' ? 'Mingguan' : ($periode === 'bulanan' ? 'Bulanan' : 'Semester') }}
                </span>
            </div>

            <div class="chart-box">
                <canvas id="trenChart"></canvas>
            </div>
        </div>

        <div class="panel">
            <div class="chart-title">
                <div>
                    <h3>Komposisi Presensi</h3>
                    <p class="muted">
                        Perbandingan status kehadiran pada periode terpilih.
                    </p>
                </div>
            </div>

            <div class="chart-box small">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </section>

    {{-- RINGKASAN PEMANTAUAN --}}
    <section class="panel">
        <h3><i class="fa-solid fa-lightbulb"></i> Ringkasan Pemantauan</h3>
        <p class="muted">
            Informasi singkat untuk membantu Guru BK memantau kehadiran siswa.
        </p>

        <div class="insight-list">
            <div class="insight-item">
                <i class="fa-solid fa-arrow-trend-up"></i>
                <h4>Perkembangan Kehadiran</h4>
                <p id="insightHadir">
                    Persentase kehadiran pada periode ini adalah {{ $persentaseHadir }}%.
                </p>
            </div>

            <div class="insight-item">
                <i class="fa-solid fa-clock"></i>
                <h4>Perhatian Keterlambatan</h4>
                <p id="insightTerlambat">
                    Terdapat {{ $jumlahTerlambat }} catatan keterlambatan pada periode ini.
                </p>
            </div>

            <div class="insight-item">
                <i class="fa-solid fa-clipboard-check"></i>
                <h4>Tindak Lanjut</h4>
                <p>
                    Periksa riwayat presensi siswa yang sering terlambat atau tidak hadir
                    untuk menentukan tindak lanjut yang sesuai.
                </p>
            </div>
        </div>

        <div class="note">
            <i class="fa-solid fa-circle-info"></i>
            Grafik dan ringkasan menggunakan catatan presensi yang tersimpan di database
            sesuai periode dan kelas yang dipilih.
        </div>
    </section>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const labelGrafik = {{ Illuminate\Support\Js::from($labelGrafik) }};
                const dataGrafik = {{ Illuminate\Support\Js::from($dataGrafik) }};

                const dataStatus = {{ Illuminate\Support\Js::from([
                    $jumlahHadir,
                    $jumlahTerlambat,
                    $jumlahIzinSakit,
                    $jumlahAlpa
                ]) }};

                // Grafik Tren Kehadiran
                new Chart(document.getElementById('trenChart'), {
                    type: 'line',
                    data: {
                        labels: labelGrafik,
                        datasets: [{
                            label: 'Kehadiran (%)',
                            data: dataGrafik,
                            borderColor: '#3478f6',
                            backgroundColor: 'rgba(52,120,246,0.12)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 3,
                            pointRadius: 4,
                            pointBackgroundColor: '#3478f6'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                min: 0,
                                max: 100,
                                ticks: {
                                    callback: value => value + '%'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });

                // Grafik Komposisi Presensi
                new Chart(document.getElementById('statusChart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Hadir', 'Terlambat', 'Izin/Sakit', 'Alpa'],
                        datasets: [{
                            data: dataStatus,
                            backgroundColor: [
                                '#3478f6',
                                '#f59e0b',
                                '#10b981',
                                '#ef4444'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });

            });
        </script>
    @endpush

</x-bk-layout>
