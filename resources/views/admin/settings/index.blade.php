<x-admin-layout title="Lokasi & Jadwal" subtitle="Atur koordinat GPS sekolah dan jadwal presensi.">

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;" class="settings-grid">

        <style>
        @media(max-width:767px) {
            .settings-grid { grid-template-columns:1fr !important; }
            .schedule-3col { grid-template-columns:1fr !important; }
            .schedule-2col { grid-template-columns:1fr !important; }
        }
        </style>

        <div class="panel">
            <div class="panel-title"><i class="fa-solid fa-location-dot"></i> Lokasi & Radius GPS</div>
            <form action="{{ route('admin.settings.location') }}" method="POST">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
                    <div class="form-group">
                        <label>Latitude Sekolah</label>
                        <input type="number" name="school_latitude" step="0.000001" value="{{ $setting->school_latitude }}" required>
                        @error('school_latitude')<p style="color:#ef4444;font-size:10px;">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-group">
                        <label>Longitude Sekolah</label>
                        <input type="number" name="school_longitude" step="0.000001" value="{{ $setting->school_longitude }}" required>
                        @error('school_longitude')<p style="color:#ef4444;font-size:10px;">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-group">
                        <label>Radius Presensi (meter)</label>
                        <input type="number" name="radius_meter" min="10" max="1000" value="{{ $setting->radius_meter }}" required>
                    </div>
                    <div class="form-group">
                        <label>Akurasi GPS Maks (meter)</label>
                        <input type="number" name="max_accuracy" min="5" max="100" value="{{ $setting->max_accuracy }}" required>
                    </div>
                </div>
                <button type="submit" class="btn" style="background-color: #3478f6; color: white;">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Lokasi
                </button>
            </form>
        </div>

        <div class="panel">
            <div class="panel-title"><i class="fa-solid fa-clock"></i> Jadwal Presensi</div>

            @php
                $jadwalFields = ['jam_masuk', 'batas_terlambat', 'batas_masuk_akhir', 'jam_pulang', 'batas_pulang_akhir'];

                // Jam untuk teks "Alur status" (format HH:MM)
                $tTerlambat  = substr($schedule->batas_terlambat, 0, 5);
                $tMasukAkhir = substr($schedule->batas_masuk_akhir ?? '09:00:00', 0, 5);
                $tPulang     = substr($schedule->jam_pulang, 0, 5);
                $tPulangAkhir = substr($schedule->batas_pulang_akhir ?? '18:00:00', 0, 5);
            @endphp

            {{-- Pesan kalau jadwal ditolak (mis. jam pulang lebih awal dari batas masuk akhir) --}}
            @if($errors->hasAny($jadwalFields))
            <div style="background:#fee2e2; border:1px solid #fecaca; color:#b91c1c; border-radius:8px; padding:10px 12px; font-size:11px; margin-bottom:12px;">
                <strong><i class="fas fa-exclamation-circle"></i> Jadwal gagal disimpan:</strong>
                <ul style="margin:6px 0 0 18px;">
                    @foreach($jadwalFields as $field)
                        @foreach($errors->get($field) as $msg)
                            <li>{{ $msg }}</li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.settings.schedule') }}" method="POST">
                @csrf
                <div style="display:grid;gap:12px;margin-bottom:14px;">

                    <div style="background:#f0f9ff; border:1px solid #bae6fd; border-radius:8px; padding:12px;">
                        <div style="font-size:11px; font-weight:700; color:#0369a1; margin-bottom:10px; text-transform:uppercase; letter-spacing:.5px;">
                            <i class="fas fa-sign-in-alt"></i> Absen Masuk
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px;" class="schedule-3col">
                            <div class="form-group">
                                <label>Jam Masuk</label>
                                <input type="time" name="jam_masuk" value="{{ old('jam_masuk', substr($schedule->jam_masuk, 0, 5)) }}" required>
                                <small style="color:#8492a6;">Tepat waktu sebelum jam ini</small>
                            </div>
                            <div class="form-group">
                                <label>Batas Terlambat</label>
                                <input type="time" name="batas_terlambat" value="{{ old('batas_terlambat', substr($schedule->batas_terlambat, 0, 5)) }}" required>
                                <small style="color:#8492a6;">Lewat ini = terlambat</small>
                            </div>
                            <div class="form-group">
                                <label style="color:#dc2626;">Batas Masuk Akhir</label>
                                <input type="time" name="batas_masuk_akhir" value="{{ old('batas_masuk_akhir', substr($schedule->batas_masuk_akhir ?? '09:00', 0, 5)) }}" required>
                                <small style="color:#dc2626;">Lewat ini = <strong>Tidak absen masuk</strong></small>
                            </div>
                        </div>
                    </div>

                    <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:12px;">
                        <div style="font-size:11px; font-weight:700; color:#15803d; margin-bottom:10px; text-transform:uppercase; letter-spacing:.5px;">
                            <i class="fas fa-sign-out-alt"></i> Absen Pulang
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;" class="schedule-2col">
                            <div class="form-group">
                                <label>Jam Pulang</label>
                                <input type="time" name="jam_pulang" value="{{ old('jam_pulang', substr($schedule->jam_pulang, 0, 5)) }}" required>
                                <small style="color:#8492a6;">Mulai bisa absen pulang</small>
                            </div>
                            <div class="form-group">
                                <label style="color:#dc2626;">Batas Pulang Akhir</label>
                                <input type="time" name="batas_pulang_akhir" value="{{ old('batas_pulang_akhir', substr($schedule->batas_pulang_akhir ?? '18:00', 0, 5)) }}" required>
                                <small style="color:#dc2626;">Lewat ini = <strong>Presensi ditutup</strong></small>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="info-box" style="margin-bottom:14px; line-height:1.7;">
                    <i class="fas fa-info-circle"></i>
                    <strong>Alur status presensi harian:</strong><br>
                    <strong>Masuk:</strong>
                    sampai {{ $tTerlambat }} = Tepat Waktu &nbsp;|&nbsp;
                    {{ $tTerlambat }}–{{ $tMasukAkhir }} = Terlambat &nbsp;|&nbsp;
                    lewat {{ $tMasukAkhir }} = <strong>Tidak absen masuk</strong><br>
                    <strong>Pulang:</strong>
                    mulai {{ $tPulang }} tombol jadi Absen Pulang &nbsp;|&nbsp;
                    lewat {{ $tPulangAkhir }} = <strong>Tidak absen pulang</strong> (kalau sudah absen masuk)<br>
                    Tidak absen masuk <em>dan</em> tidak absen pulang = <strong>Alpa</strong>
                </div>

                <button type="submit" class="btn btn-blue">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Jadwal
                </button>
            </form>
        </div>

    </div>

</x-admin-layout>