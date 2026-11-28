
<x-admin-layout title="Dashboard" subtitle="Selamat datang di panel admin SMEGA Learn.">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

        .admin-dashboard {
            font-family: 'Poppins', sans-serif;
            color: #26364d;
        }

        .admin-dashboard * {
            box-sizing: border-box;
        }

        /* WELCOME */
        .admin-welcome {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            margin-bottom: 25px;
            color: white;
            border-radius: 17px;
            background: linear-gradient(115deg, #2563eb, #60a5fa);
        }

        .admin-welcome-content {
            position: relative;
            z-index: 2;
        }

        .admin-welcome h2 {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .admin-welcome p {
            max-width: 620px;
            font-size: 12px;
            line-height: 1.9;
            color: #eff6ff;
        }

        .admin-welcome-decoration {
            position: absolute;
            width: 190px;
            height: 190px;
            border: 25px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -35px;
            top: -75px;
        }

        /* SECTION */
        .admin-section-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #26364d;
        }

        /* STATISTIK */
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .admin-stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
            padding: 20px;
            background: white;
            border: 1px solid #e8eef8;
            border-radius: 14px;
            transition: .2s ease;
        }

        .admin-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(37, 99, 235, .07);
        }

        .admin-stat-icon {
            display: grid;
            place-items: center;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            border-radius: 12px;
            font-size: 17px;
        }

        .admin-stat-label {
            margin-bottom: 5px;
            color: #8492a6;
            font-size: 11px;
            font-weight: 500;
        }

        .admin-stat-number {
            color: #26364d;
            font-size: 25px;
            font-weight: 700;
            line-height: 1.3;
        }

        .stat-blue {
            color: #3478f6;
            background: #e8f0ff;
        }

        .stat-green {
            color: #15803d;
            background: #dcfce7;
        }

        .stat-yellow {
            color: #b45309;
            background: #fef3c7;
        }

        /* GRID */
        .admin-main-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(280px, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .admin-panel {
            min-width: 0;
            padding: 22px;
            background: white;
            border: 1px solid #e8eef8;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(30, 64, 175, .025);
        }

        .admin-panel-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 18px;
            color: #26364d;
            font-size: 14px;
            font-weight: 700;
        }

        .admin-panel-title i {
            color: #3478f6;
            font-size: 15px;
        }

        /* MENU CEPAT */
        .admin-quick-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .admin-quick-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 14px;
            text-decoration: none;
            color: #26364d;
            background: white;
            border: 1px solid #e8eef8;
            border-radius: 12px;
            transition: .2s ease;
        }

        .admin-quick-link:hover {
            border-color: #b8d0ff;
            background: #f8faff;
            transform: translateY(-2px);
        }

        .admin-quick-icon {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 11px;
            font-size: 15px;
        }

        .quick-blue {
            color: #3478f6;
            background: #e8f0ff;
        }

        .quick-green {
            color: #15803d;
            background: #dcfce7;
        }

        .quick-yellow {
            color: #b45309;
            background: #fef3c7;
        }

        .quick-red {
            color: #dc2626;
            background: #fee2e2;
        }

        .admin-quick-info {
            min-width: 0;
        }

        .admin-quick-info h4 {
            margin-bottom: 4px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.5;
        }

        .admin-quick-info p {
            color: #8492a6;
            font-size: 10px;
            line-height: 1.5;
        }

        .admin-quick-arrow {
            margin-left: auto;
            color: #a3afc2;
            font-size: 11px;
        }

        /* KONFIGURASI */
        .config-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .config-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 11px;
            line-height: 1.7;
        }

        .config-icon {
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            color: #3478f6;
            background: #e8f0ff;
            border-radius: 9px;
        }

        .config-label {
            display: block;
            margin-bottom: 2px;
            color: #8492a6;
            font-size: 10px;
        }

        .config-value {
            color: #26364d;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .config-divider {
            height: 1px;
            margin: 17px 0;
            background: #edf1f7;
        }

        .config-notice {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 18px;
            padding: 12px;
            color: #1e40af;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            font-size: 10px;
            line-height: 1.8;
        }

        /* FOOTER */
        .admin-footer {
            padding: 18px 0 5px;
            color: #8492a6;
            text-align: center;
            font-size: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .admin-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-main-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .admin-welcome {
                padding: 22px;
            }

            .admin-welcome h2 {
                font-size: 18px;
            }

            .admin-welcome p {
                font-size: 11px;
            }

            .admin-stats {
                gap: 10px;
            }

            .admin-stat-card {
                gap: 10px;
                padding: 13px;
            }

            .admin-stat-icon {
                width: 36px;
                height: 36px;
                font-size: 14px;
            }

            .admin-stat-label {
                font-size: 9px;
            }

            .admin-stat-number {
                font-size: 21px;
            }

            .admin-panel {
                padding: 16px;
            }

            .admin-quick-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 360px) {
            .admin-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="admin-dashboard">

        {{-- WELCOME --}}
        <section class="admin-welcome">
            <div class="admin-welcome-content">
                <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
                <p>
                    Selamat datang di panel administrasi SMEGA Learn.
                    Kelola data siswa, konfigurasi lokasi GPS, jadwal presensi,
                    dan pantau aktivitas sistem sekolah dari satu tempat.
                </p>
            </div>
            <div class="admin-welcome-decoration"></div>
        </section>

        {{-- STATISTIK --}}
        <h2 class="admin-section-title">Ringkasan Sistem</h2>

        <section class="admin-stats">

            <div class="admin-stat-card">
                <div class="admin-stat-icon stat-blue">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <div class="admin-stat-label">Total Siswa</div>
                    <div class="admin-stat-number">{{ $totalSiswa }}</div>
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-icon stat-blue">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <div>
                    <div class="admin-stat-label">Guru BK</div>
                    <div class="admin-stat-number">{{ $totalGuruBK }}</div>
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-icon stat-green">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <div>
                    <div class="admin-stat-label">Event Kalender</div>
                    <div class="admin-stat-number">{{ $totalEvent }}</div>
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-icon stat-yellow">
                    <i class="fa-solid fa-file-medical"></i>
                </div>
                <div>
                    <div class="admin-stat-label">Izin Menunggu</div>
                    <div class="admin-stat-number">{{ $totalIzinMenunggu }}</div>
                </div>
            </div>

        </section>

        {{-- GRID UTAMA --}}
        <section class="admin-main-grid">

            {{-- MENU CEPAT --}}
            <div class="admin-panel">
                <div class="admin-panel-title">
                    <i class="fa-solid fa-grid-2"></i>
                    Menu Cepat
                </div>

                <div class="admin-quick-grid">

                    <a href="/admin/master-data" class="admin-quick-link">
                        <div class="admin-quick-icon quick-blue">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div class="admin-quick-info">
                            <h4>Master Data Siswa</h4>
                            <p>{{ $totalSiswa }} siswa terdaftar</p>
                        </div>
                        <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
                    </a>

                    <a href="/admin/users" class="admin-quick-link">
                        <div class="admin-quick-icon quick-blue">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <div class="admin-quick-info">
                            <h4>Akun Pengguna</h4>
                            <p>Kelola akun admin dan guru BK</p>
                        </div>
                        <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
                    </a>

                    <a href="/admin/settings" class="admin-quick-link">
                        <div class="admin-quick-icon quick-green">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="admin-quick-info">
                            <h4>Lokasi & Jadwal</h4>
                            <p>Koordinat GPS dan jam presensi</p>
                        </div>
                        <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
                    </a>

                    <a href="/admin/calendar" class="admin-quick-link">
                        <div class="admin-quick-icon quick-yellow">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <div class="admin-quick-info">
                            <h4>Kalender Sekolah</h4>
                            <p>{{ $totalEvent }} event terdaftar</p>
                        </div>
                        <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
                    </a>

                    <a href="/admin/leave-requests" class="admin-quick-link">
                        <div class="admin-quick-icon quick-red">
                            <i class="fa-solid fa-file-medical"></i>
                        </div>
                        <div class="admin-quick-info">
                            <h4>Izin & Sakit</h4>
                            <p>{{ $totalIzinMenunggu }} menunggu persetujuan</p>
                        </div>
                        <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
                    </a>

                    <a href="/admin/master-data" class="admin-quick-link">
                        <div class="admin-quick-icon quick-green">
                            <i class="fa-solid fa-file-excel"></i>
                        </div>
                        <div class="admin-quick-info">
                            <h4>Import Excel</h4>
                            <p>Upload data siswa secara massal</p>
                        </div>
                        <i class="fa-solid fa-chevron-right admin-quick-arrow"></i>
                    </a>

                </div>
            </div>

            {{-- INFORMASI KONFIGURASI --}}
            <div class="admin-panel">

                <div class="admin-panel-title">
                    <i class="fa-solid fa-sliders"></i>
                    Info Konfigurasi
                </div>

                @if($setting)

                    <div class="config-list">

                        <div class="config-item">
                            <div class="config-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <span class="config-label">Latitude Sekolah</span>
                                <span class="config-value">{{ $setting->school_latitude }}</span>
                            </div>
                        </div>

                        <div class="config-item">
                            <div class="config-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <span class="config-label">Longitude Sekolah</span>
                                <span class="config-value">{{ $setting->school_longitude }}</span>
                            </div>
                        </div>

                        <div class="config-item">
                            <div class="config-icon">
                                <i class="fa-solid fa-circle-dot"></i>
                            </div>
                            <div>
                                <span class="config-label">Radius GPS</span>
                                <span class="config-value">{{ $setting->radius_meter }} meter</span>
                            </div>
                        </div>

                        <div class="config-item">
                            <div class="config-icon">
                                <i class="fa-solid fa-crosshairs"></i>
                            </div>
                            <div>
                                <span class="config-label">Akurasi Maksimal GPS</span>
                                <span class="config-value">{{ $setting->max_accuracy }} meter</span>
                            </div>
                        </div>

                    </div>

                @else
                    <p style="font-size:11px;color:#8492a6;">
                        Konfigurasi lokasi sekolah belum tersedia.
                    </p>
                @endif

                @if($schedule)

                    <div class="config-divider"></div>

                    <div class="config-list">

                        <div class="config-item">
                            <div class="config-icon">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div>
                                <span class="config-label">Jam Masuk</span>
                                <span class="config-value">
                                    {{ substr($schedule->jam_masuk, 0, 5) }}
                                </span>
                            </div>
                        </div>

                        <div class="config-item">
                            <div class="config-icon">
                                <i class="fa-solid fa-hourglass-half"></i>
                            </div>
                            <div>
                                <span class="config-label">Batas Terlambat</span>
                                <span class="config-value">
                                    {{ substr($schedule->batas_terlambat, 0, 5) }}
                                </span>
                            </div>
                        </div>

                        <div class="config-item">
                            <div class="config-icon">
                                <i class="fa-solid fa-door-closed"></i>
                            </div>
                            <div>
                                <span class="config-label">Jam Pulang</span>
                                <span class="config-value">
                                    {{ substr($schedule->jam_pulang, 0, 5) }}
                                </span>
                            </div>
                        </div>

                    </div>

                @endif

                <div class="config-notice">
                    <i class="fa-solid fa-circle-check" style="margin-top:3px;"></i>
                    <span>
                        Pastikan koordinat lokasi sekolah dan jadwal presensi
                        sudah sesuai sebelum siswa melakukan presensi.
                    </span>
                </div>

            </div>

        </section>

        <footer class="admin-footer">
            © {{ date('Y') }} SMEGA Learn · SMK Negeri 1 Purbalingga
        </footer>

    </div>

</x-admin-layout>
