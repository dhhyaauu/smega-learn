<x-admin-layout title="Kalender Sekolah" subtitle="Kelola hari libur, kegiatan, dan jadwal khusus.">

    <style>
        /* Semua gaya form ini dibatasi ke .cal-form supaya tidak mengganggu halaman lain */
        .cal-form .cf-grid { display:grid; grid-template-columns:160px 160px 150px minmax(200px,1fr) auto; gap:14px 16px; align-items:end; }
        .cal-form .cf-field { min-width:0; }
        .cal-form .cf-label { display:block; margin:0 0 6px; font-size:12px; font-weight:600; color:#475569; }
        .cal-form .cf-label small { font-weight:400; color:#8492a6; }
        .cal-form .cf-input { display:block; width:100%; height:44px; padding:0 12px; box-sizing:border-box; font-family:inherit; font-size:13px; color:#26364d; background:#fff; border:1.5px solid #dce5f2; border-radius:10px; }
        .cal-form .cf-input:focus { outline:none; border-color:#3478f6; box-shadow:0 0 0 3px rgba(52,120,246,.15); }
        .cal-form .cf-submit { height:44px; padding:0 22px; display:inline-flex; align-items:center; justify-content:center; gap:7px; white-space:nowrap; background:#3478f6; color:#fff; border:none; border-radius:10px; font-family:inherit; font-size:13px; font-weight:600; cursor:pointer; }
        .cal-form .cf-submit:hover { background:#2563eb; }

        /* Kotak opsi tambahan (angkatan daring / lewati akhir pekan), hanya muncul saat dibutuhkan */
        .cal-form .cf-options { display:none; flex-wrap:wrap; align-items:center; gap:12px 28px; margin-top:16px; padding:12px 14px; background:#f7f9fd; border:1px solid #e5edf8; border-radius:12px; }
        .cal-form .cf-group { display:none; align-items:center; flex-wrap:wrap; gap:8px 10px; }
        .cal-form .cf-group-title { font-size:12px; font-weight:700; color:#475569; margin-right:2px; }
        .cal-form .cf-chip { display:inline-flex; align-items:center; gap:7px; margin:0; padding:6px 13px; font-size:12px; font-weight:600; color:#475569; background:#fff; border:1.5px solid #dce5f2; border-radius:999px; cursor:pointer; user-select:none; }
        .cal-form .cf-chip input { width:auto; height:auto; margin:0; accent-color:#3478f6; }
        .cal-form .cf-chip:has(input:checked) { color:#1d4ed8; background:#eff5ff; border-color:#3478f6; }

        /* Catatan kecil di bawah form */
        .cal-form .cf-note { display:none; align-items:flex-start; gap:8px; margin-top:12px; padding:9px 12px; font-size:12px; line-height:1.5; border-radius:10px; }
        .cal-form .cf-note i { margin-top:2px; }
        .cal-form .cf-note-daring { color:#5b21b6; background:#f5f3ff; border:1px solid #ddd6fe; }
        .cal-form .cf-note-range  { color:#64748b; background:#f7f9fd; border:1px solid #e5edf8; }

        .cal-list-head { display:flex; justify-content:space-between; align-items:center; padding:14px 16px; border-bottom:1px solid #edf1f7; }
        .cal-list-head strong { font-size:13px; }
        .cal-list-head span { font-size:12px; color:#8492a6; }
        .cal-past { opacity:.55; }

        @media (max-width:1100px) { .cal-form .cf-grid { grid-template-columns:repeat(3,1fr); } .cal-form .cf-field-wide, .cal-form .cf-submit { grid-column:1 / -1; } .cal-form .cf-submit { width:100%; } }
        @media (max-width:640px)  { .cal-form .cf-grid { grid-template-columns:1fr 1fr; } .cal-form .cf-field:nth-child(3) { grid-column:1 / -1; } }
        @media (max-width:420px)  { .cal-form .cf-grid { grid-template-columns:1fr; } }
    </style>

    <div class="panel cal-form">
        <div class="panel-title"><i class="fa-solid fa-calendar-plus"></i> Tambah Event</div>

        {{-- Pesan kalau input ditolak (mis. event daring tanpa angkatan) --}}
        @if($errors->any())
        <div style="background:#fee2e2; border:1px solid #fecaca; color:#b91c1c; border-radius:10px; padding:10px 14px; font-size:12px; margin-bottom:14px;">
            <ul style="margin:0 0 0 16px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.calendar.store') }}" method="POST">
            @csrf

            {{-- Baris isian utama --}}
            <div class="cf-grid">
                <div class="cf-field">
                    <label class="cf-label" for="tanggal-mulai">Tanggal / Mulai</label>
                    <input class="cf-input" type="date" name="tanggal" id="tanggal-mulai" value="{{ old('tanggal') }}" required>
                </div>
                <div class="cf-field">
                    <label class="cf-label" for="tanggal-selesai">Sampai Tanggal <small>(opsional)</small></label>
                    <input class="cf-input" type="date" name="tanggal_selesai" id="tanggal-selesai" value="{{ old('tanggal_selesai') }}">
                </div>
                <div class="cf-field">
                    <label class="cf-label" for="jenis-select">Jenis</label>
                    <select class="cf-input" name="jenis" id="jenis-select">
                        <option value="libur"    {{ old('jenis') === 'libur'    ? 'selected' : '' }}>Hari Libur</option>
                        <option value="kegiatan" {{ old('jenis') === 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="ujian"    {{ old('jenis') === 'ujian'    ? 'selected' : '' }}>Ujian</option>
                        <option value="daring"   {{ old('jenis') === 'daring'   ? 'selected' : '' }}>Daring</option>
                    </select>
                </div>
                <div class="cf-field cf-field-wide">
                    <label class="cf-label" for="keterangan">Keterangan</label>
                    <input class="cf-input" type="text" name="keterangan" id="keterangan" value="{{ old('keterangan') }}"
                           placeholder="Contoh: Hari Raya Idul Fitri" required>
                </div>
                <button type="submit" class="cf-submit">
                    <i class="fa-solid fa-plus"></i> Tambah
                </button>
            </div>

            {{-- Opsi tambahan: pilihan angkatan selalu tampil; "Lewati Sabtu" hanya kalau "Sampai Tanggal" diisi --}}
            <div class="cf-options" id="cf-options">
                <div class="cf-group" id="tingkat-wrap">
                    <span class="cf-group-title">Berlaku untuk angkatan:</span>
                    @foreach(['10', '11', '12'] as $t)
                    <label class="cf-chip">
                        <input type="checkbox" name="tingkat[]" value="{{ $t }}"
                               {{ in_array($t, old('tingkat', ['10', '11', '12'])) ? 'checked' : '' }}>
                        Kelas {{ $t }}
                    </label>
                    @endforeach
                </div>

                <div class="cf-group" id="range-opt">
                    <label class="cf-chip">
                        <input type="checkbox" name="lewati_akhir_pekan" value="1"
                               {{ old('tanggal') ? (old('lewati_akhir_pekan') ? 'checked' : '') : 'checked' }}>
                        Lewati hari Sabtu
                    </label>
                </div>
            </div>

            <div class="cf-note cf-note-range" id="range-hint">
                <i class="fa-solid fa-circle-info"></i>
                <span>Satu event dibuat untuk tiap tanggal di rentang ini.</span>
            </div>
            <div class="cf-note cf-note-range" id="angkatan-hint">
                <i class="fa-solid fa-circle-info"></i>
                <span>Centang angkatan yang terkena event ini. Semua dicentang = berlaku untuk seluruh sekolah. Contoh: libur khusus kelas 12 saat mereka ujian.</span>
            </div>
            <div class="cf-note cf-note-daring" id="daring-hint">
                <i class="fa-solid fa-circle-info"></i>
                <span>Angkatan yang dicentang tidak dibatasi radius sekolah pada tanggal ini (selfie tetap wajib). Angkatan lain tetap absen di sekolah seperti biasa.</span>
            </div>
        </form>
    </div>

    <div class="panel" style="padding:0;overflow:hidden;">
        <div class="cal-list-head">
            <strong>Daftar Event</strong>
            <span>{{ $events->total() }} event</span>
        </div>
        <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th style="padding-left:16px;">Tanggal</th>
                    <th>Keterangan</th>
                    <th>Jenis</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                <tr class="{{ $event->tanggal->lt(today()) ? 'cal-past' : '' }}">
                    <td style="padding-left:16px; white-space:nowrap;">{{ $event->tanggal->translatedFormat('D, d M Y') }}</td>
                    <td style="font-weight:600;">
                        {{ $event->keterangan }}
                        @if($event->jenis === 'daring' || !empty($event->target_tingkat))
                            <div style="font-size:11px; font-weight:400; color:#8492a6;">Berlaku untuk: {{ $event->targetLabel() }}</div>
                        @endif
                    </td>
                    <td>
                        @if($event->jenis === 'daring')
                            <span class="badge" style="background:#ede9fe; color:#6d28d9;">Daring</span>
                        @else
                            @php $w = match($event->jenis) { 'libur'=>'badge-danger','kegiatan'=>'badge-blue','ujian'=>'badge-warning',default=>'badge-blue' }; @endphp
                            <span class="badge {{ $w }}">{{ ucfirst($event->jenis) }}</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <form action="{{ route('admin.calendar.destroy', $event) }}" method="POST"
                              onsubmit="return confirm('Hapus event ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-red"><i class="fa-solid fa-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; padding:44px 16px; color:#8492a6;">
                        <i class="fa-regular fa-calendar-xmark" style="font-size:26px; opacity:.35; display:block; margin-bottom:8px;"></i>
                        Belum ada event
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        @if($events->hasPages())
        <div style="padding:12px 16px;border-top:1px solid #edf1f7;">{{ $events->links() }}</div>
        @endif
    </div>

    <script>
        (function () {
            const select     = document.getElementById('jenis-select');
            const mulai      = document.getElementById('tanggal-mulai');
            const selesai    = document.getElementById('tanggal-selesai');
            const options    = document.getElementById('cf-options');
            const tingkat    = document.getElementById('tingkat-wrap');
            const rangeOpt   = document.getElementById('range-opt');
            const daringNote = document.getElementById('daring-hint');
            const rangeNote  = document.getElementById('range-hint');
            const angkNote   = document.getElementById('angkatan-hint');

            // Tampilkan opsi sesuai pilihan: angkatan hanya untuk Daring,
            // "Lewati Sabtu & Minggu" hanya kalau "Sampai Tanggal" diisi
            function sync() {
                const daring     = select.value === 'daring';
                const adaRentang = !!selesai.value;

                selesai.min = mulai.value || '';   // tanggal selesai tidak boleh sebelum mulai

                tingkat.style.display    = 'flex';   // pilihan angkatan selalu tampil untuk semua jenis
                rangeOpt.style.display   = adaRentang ? 'flex' : 'none';
                options.style.display    = 'flex';
                daringNote.style.display = daring ? 'flex' : 'none';
                angkNote.style.display   = daring ? 'none' : 'flex';
                rangeNote.style.display  = adaRentang ? 'flex' : 'none';
            }

            [select, mulai, selesai].forEach(el => el.addEventListener('change', sync));
            sync();
        })();
    </script>

</x-admin-layout>