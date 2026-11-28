<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceSchedule;
use App\Models\LeaveRequest;
use App\Models\SchoolCalendar;
use App\Models\SchoolSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\AttendanceRecorded;

class AttendanceController extends Controller
{
    /**
     * Hari libur sekolah: hari Sabtu + tanggal berjenis "libur" di Kalender Sekolah (admin).
     * Kalau nanti mau nambah aturan libur lain, cukup ubah di sini.
     */
    private function isHoliday($date = null): bool
    {
        $date = $date ? Carbon::parse($date) : now();
        if ($date->isSaturday()) return true;   // Sabtu saja (Minggu masuk, mis. untuk presentasi)

        // Libur dari Kalender Sekolah (admin) yang berlaku untuk angkatan siswa ini
        // (libur bisa khusus angkatan tertentu, mis. kelas 12 saat ujian)
        return SchoolCalendar::liburFor(Auth::user()?->student, $date) !== null;
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000;
        $latFrom = deg2rad($lat1); $lonFrom = deg2rad($lon1);
        $latTo   = deg2rad($lat2); $lonTo   = deg2rad($lon2);
        $latDelta = $latTo - $latFrom; $lonDelta = $lonTo - $lonFrom;
        $a = sin($latDelta/2)*sin($latDelta/2) +
             cos($latFrom)*cos($latTo)*sin($lonDelta/2)*sin($lonDelta/2);
        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1-$a));
    }

    private function fail(string $message, int $code = 400, array $extra = [])
    {
        return response()->json(array_merge(['success'=>false,'message'=>$message], $extra), $code);
    }

    /**
     * Aturan validasi presensi. Saat hari daring, lokasi tidak wajib
     * (tetap dicatat kalau ada), tetapi selfie tetap wajib.
     */
    private function presensiRules(bool $daring): array
    {
        $lokasi = $daring ? 'nullable|numeric' : 'required|numeric';

        return [
            'latitude'  => $lokasi,
            'longitude' => $lokasi,
            'accuracy'  => $lokasi,
            'photo'     => 'required|image|max:2048',
        ];
    }

    /**
     * Cek lokasi siswa. Hari biasa: akurasi GPS dan radius sekolah wajib terpenuhi.
     * Hari daring: tidak ada penolakan, lokasi hanya dicatat kalau tersedia.
     *
     * @return array{0:?\Illuminate\Http\JsonResponse, 1:?float}  [respons error atau null, jarak ke sekolah atau null]
     */
    private function verifyLocation(Request $request, SchoolSetting $settings, bool $daring, string $akurasiMsg): array
    {
        $hasCoords = $request->filled('latitude') && $request->filled('longitude');

        $distance = $hasCoords
            ? $this->calculateDistance(
                $request->latitude, $request->longitude,
                $settings->school_latitude, $settings->school_longitude
              )
            : null;

        if ($daring) {
            return [null, $distance];
        }

        if ($request->accuracy > ($settings->max_accuracy + 20)) {
            return [$this->fail($akurasiMsg), null];
        }

        if ($distance > $settings->radius_meter) {
            return [
                $this->fail('Anda berada di luar area sekolah. Jarak: '.round($distance).' meter.', 400, ['distance'=>round($distance)]),
                $distance,
            ];
        }

        return [null, $distance];
    }

    /**
     * Ambil semua jam jadwal dalam format H:i:s (dengan nilai cadangan kalau kolom kosong).
     */
    private function scheduleTimes(?AttendanceSchedule $schedule): array
    {
        $t = fn($value, $default) => $value ? Carbon::parse($value)->format('H:i:s') : $default;

        return [
            'jam_masuk'          => $t($schedule?->jam_masuk,          '07:00:00'),
            'batas_terlambat'    => $t($schedule?->batas_terlambat,    '07:15:00'),
            'batas_masuk_akhir'  => $t($schedule?->batas_masuk_akhir,  '09:00:00'),
            'jam_pulang'         => $t($schedule?->jam_pulang,         '15:30:00'),
            'batas_pulang_akhir' => $t($schedule?->batas_pulang_akhir, '18:00:00'),
        ];
    }

    /**
     * Tentukan "fase" presensi saat ini. Ini satu-satunya tempat aturan jam ditulis,
     * dipakai oleh checkIn, checkOut, dan status supaya hasilnya selalu konsisten.
     *
     * Aturan:
     *  - Mulai jam_pulang, presensi SELALU berarti absen pulang (walau belum absen masuk).
     *  - Sebelum jam_pulang: absen masuk dibuka sampai batas_masuk_akhir.
     *    Lewat batas itu, tidak bisa absen masuk lagi (status: tidak absen masuk).
     *  - Absen pulang dibuka dari jam_pulang sampai batas_pulang_akhir.
     *  - Alpa = tidak absen masuk DAN tidak absen pulang sampai presensi ditutup.
     *
     * @return array{phase:string, mode:?string, message:?string}
     */
    private function resolvePhase(?Attendance $attendance, array $t, Carbon $now): array
    {
        $time = $now->format('H:i:s');
        $hm   = fn(string $v) => substr($v, 0, 5);

        if ($attendance && in_array($attendance->check_in_status, ['izin', 'sakit'], true)) {
            return ['phase'=>'izin', 'mode'=>null,
                'message'=>'Hari ini kamu tercatat '.$attendance->check_in_status.'. Presensi tidak diperlukan.'];
        }

        $in  = (bool) $attendance?->check_in_at;
        $out = (bool) $attendance?->check_out_at;

        if ($out) {
            return ['phase'=>'selesai', 'mode'=>null, 'message'=>'Presensi hari ini sudah selesai.'];
        }

        // Sebelum jam pulang
        if ($time < $t['jam_pulang']) {
            if ($in) {
                return ['phase'=>'menunggu_pulang', 'mode'=>null,
                    'message'=>'Absen masuk sudah tercatat. Absen pulang dibuka pukul '.$hm($t['jam_pulang']).'.'];
            }
            if ($time <= $t['batas_masuk_akhir']) {
                return ['phase'=>'masuk', 'mode'=>'checkin', 'message'=>null];
            }
            return ['phase'=>'masuk_ditutup', 'mode'=>null,
                'message'=>'Absen masuk sudah ditutup (batas pukul '.$hm($t['batas_masuk_akhir']).'). '
                    .'Kamu tercatat tidak absen masuk, tetapi tetap bisa absen pulang mulai pukul '.$hm($t['jam_pulang']).'.'];
        }

        // Sudah jam pulang atau lebih
        if ($time <= $t['batas_pulang_akhir']) {
            return ['phase'=>'pulang', 'mode'=>'checkout',
                'message'=> $in ? null : 'Kamu belum absen masuk hari ini (tercatat tidak absen masuk), tetapi masih bisa absen pulang.'];
        }

        return ['phase'=>'ditutup', 'mode'=>null,
            'message'=> $in
                ? 'Absen pulang sudah ditutup (batas pukul '.$hm($t['batas_pulang_akhir']).'). Status hari ini: tidak absen pulang.'
                : 'Presensi hari ini sudah ditutup. Status hari ini: Alpa (tidak absen masuk dan tidak absen pulang).'];
    }

    public function create()
    {
        return view('siswa.presensi');
    }

    public function history(Request $request)
    {
        $student = Auth::user()->student;
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $endDate   = $startDate->copy()->endOfMonth();

        $attendances = $student
            ? Attendance::where('student_id', $student->id)
                ->whereBetween('attendance_date', [$startDate, $endDate])
                ->get()
                ->keyBy(fn($a) => $a->attendance_date->format('Y-m-d'))
            : collect();

        // Ambil pengajuan izin/sakit yang mencakup bulan ini
        $leaveRequests = $student
            ? \App\Models\LeaveRequest::where('student_id', $student->id)
                ->where('tanggal_mulai', '<=', $endDate)
                ->where('tanggal_selesai', '>=', $startDate)
                ->whereIn('status', ['disetujui', 'menunggu'])
                ->get()
            : collect();

        $days = [];
        $current = $startDate->copy();
        while ($current <= $endDate) {
            $days[] = $current->copy();
            $current->addDay();
        }

        // Tanggal libur dari Kalender Sekolah (jenis "libur") di bulan ini,
        // supaya tidak ditampilkan sebagai Alpha di riwayat
        $angkatan = Auth::user()->student?->angkatan;
        $holidays = SchoolCalendar::where('jenis', 'libur')
            ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
            ->get()
            ->filter(fn($h) => $h->appliesTo($angkatan))   // hanya libur yang berlaku untuk angkatan siswa ini
            ->keyBy(fn($h) => $h->tanggal->format('Y-m-d'));

        return view('siswa.riwayat', compact('days', 'attendances', 'bulan', 'tahun', 'leaveRequests', 'holidays'));
    }

    public function index()
    {
        $student  = Auth::user()->student;
        $today    = today()->format('Y-m-d');
        $attendance = Attendance::where('student_id', $student->id)
            ->whereDate('attendance_date', $today)->first();
        $settings = SchoolSetting::first();
        $schedule = AttendanceSchedule::where('is_active', true)->first();
        $isHoliday = $this->isHoliday();
        $daring    = SchoolCalendar::daringFor($student);   // event daring hari ini untuk angkatan siswa ini (atau null)
        return view('siswa.presensi', compact('attendance', 'settings', 'schedule', 'isHoliday', 'daring'));
    }

    public function checkIn(Request $request)
    {
        // Hari libur: presensi tidak dibuka
        if ($this->isHoliday())
            return $this->fail('Hari ini libur, presensi tidak dibuka.', 403, ['status'=>'libur']);

        $student = Auth::user()->student;
        if (!$student) return $this->fail('Data siswa tidak ditemukan.');

        // Hari daring untuk angkatan siswa ini? Kalau ya, radius sekolah tidak dicek
        $daring   = SchoolCalendar::daringFor($student);
        $isDaring = $daring !== null;

        $request->validate($this->presensiRules($isDaring));

        $settings = SchoolSetting::first();
        if (!$settings) return $this->fail('Pengaturan sekolah belum dikonfigurasi.');

        $schedule = AttendanceSchedule::where('is_active', true)->first();
        if (!$schedule) return $this->fail('Jadwal presensi belum dikonfigurasi.');

        $today    = today()->format('Y-m-d');
        $existing = Attendance::where('student_id', $student->id)->whereDate('attendance_date', $today)->first();
        if ($existing && $existing->check_in_at)
            return $this->fail('Anda sudah melakukan absen masuk hari ini.');

        // Cek fase waktu: absen masuk hanya boleh di fase "masuk"
        $t     = $this->scheduleTimes($schedule);
        $now   = now();
        $phase = $this->resolvePhase($existing, $t, $now);

        if ($phase['mode'] !== 'checkin') {
            $msg = $phase['phase'] === 'pulang'
                ? 'Sudah masuk waktu pulang (mulai pukul '.substr($t['jam_pulang'],0,5).'). Silakan absen pulang.'
                : ($phase['message'] ?? 'Absen masuk tidak dibuka saat ini.');
            return $this->fail($msg, 400, ['status'=>$phase['phase']]);
        }

        [$locError, $distance] = $this->verifyLocation(
            $request, $settings, $isDaring,
            'Akurasi GPS terlalu rendah. Mohon aktifkan GPS dan coba lagi.'
        );
        if ($locError) return $locError;

        $photoPath = $request->file('photo')->store('attendance/check-in', 'public');
        $status    = $now->format('H:i:s') <= $t['batas_terlambat'] ? 'tepat_waktu' : 'terlambat';

        $attendance = Attendance::updateOrCreate(
            ['student_id'=>$student->id, 'attendance_date'=>$today],
            [
                'check_in_at'=>$now, 'check_in_latitude'=>$request->latitude,
                'check_in_longitude'=>$request->longitude, 'check_in_accuracy'=>$request->accuracy,
                'check_in_distance'=>$distance !== null ? round($distance,2) : null,
                'check_in_photo_path'=>$photoPath,
                'check_in_status'=>$status,
                'is_daring'=>$isDaring,
            ]
        );

        event(new AttendanceRecorded($attendance));

        return response()->json(['success'=>true,'message'=>'Absen masuk berhasil!','data'=>[
            'status'=>$status,
            'time'=>$now->format('H:i:s'),
            'distance'=>$distance !== null ? round($distance).' meter' : '-',
            'daring'=>$isDaring,
        ]]);
    }

    public function checkOut(Request $request)
    {
        // Hari libur: presensi tidak dibuka
        if ($this->isHoliday())
            return $this->fail('Hari ini libur, presensi tidak dibuka.', 403, ['status'=>'libur']);

        $student = Auth::user()->student;
        if (!$student) return $this->fail('Data siswa tidak ditemukan.');

        // Hari daring untuk angkatan siswa ini? Kalau ya, radius sekolah tidak dicek
        $daring   = SchoolCalendar::daringFor($student);
        $isDaring = $daring !== null;

        $request->validate($this->presensiRules($isDaring));

        $settings = SchoolSetting::first();
        if (!$settings) return $this->fail('Pengaturan sekolah belum dikonfigurasi.');

        $schedule = AttendanceSchedule::where('is_active', true)->first();
        if (!$schedule) return $this->fail('Jadwal presensi belum dikonfigurasi.');

        $today      = today()->format('Y-m-d');
        $attendance = Attendance::where('student_id', $student->id)->whereDate('attendance_date', $today)->first();

        if ($attendance && $attendance->check_out_at)
            return $this->fail('Anda sudah melakukan absen pulang hari ini.');

        // Cek fase waktu: absen pulang hanya boleh di fase "pulang"
        // (boleh walau belum absen masuk; statusnya jadi "tidak absen masuk")
        $t     = $this->scheduleTimes($schedule);
        $now   = now();
        $phase = $this->resolvePhase($attendance, $t, $now);

        if ($phase['mode'] !== 'checkout') {
            $msg = $phase['phase'] === 'masuk'
                ? 'Absen pulang baru dibuka pukul '.substr($t['jam_pulang'],0,5).'.'
                : ($phase['message'] ?? 'Absen pulang tidak dibuka saat ini.');
            return $this->fail($msg, 400, ['status'=>$phase['phase']]);
        }

        [$locError, $distance] = $this->verifyLocation($request, $settings, $isDaring, 'Akurasi GPS terlalu rendah.');
        if ($locError) return $locError;

        $photoPath = $request->file('photo')->store('attendance/check-out', 'public');

        $attendance = $attendance ?: new Attendance([
            'student_id'      => $student->id,
            'attendance_date' => $today,
        ]);

        // Belum absen masuk sama sekali: catat sebagai "tidak absen masuk"
        if (!$attendance->check_in_at && !$attendance->check_in_status) {
            $attendance->check_in_status = 'tidak_absen_masuk';
        }

        // Tandai hari daring (jangan menimpa penanda dari absen masuk)
        if ($isDaring) {
            $attendance->is_daring = true;
        }

        $attendance->fill([
            'check_out_at'=>$now, 'check_out_latitude'=>$request->latitude,
            'check_out_longitude'=>$request->longitude, 'check_out_accuracy'=>$request->accuracy,
            'check_out_distance'=>$distance !== null ? round($distance,2) : null,
            'check_out_photo_path'=>$photoPath,
            'check_out_status'=>'sudah_pulang',
        ])->save();

        event(new AttendanceRecorded($attendance));

        return response()->json(['success'=>true,'message'=>'Absen pulang berhasil!','data'=>[
            'time'=>$now->format('H:i:s'),
            'distance'=>$distance !== null ? round($distance).' meter' : '-',
            'daring'=>$isDaring,
        ]]);
    }

    public function status()
    {
        $student = Auth::user()->student;
        if (!$student) return $this->fail('Data siswa tidak ditemukan.');

        $attendance = Attendance::where('student_id', $student->id)
            ->whereDate('attendance_date', today()->format('Y-m-d'))->first();
        $schedule = AttendanceSchedule::where('is_active', true)->first();
        $daring   = SchoolCalendar::daringFor($student);

        $t     = $this->scheduleTimes($schedule);
        $phase = $this->resolvePhase($attendance, $t, now());

        return response()->json(['success'=>true,'data'=>[
            'is_holiday'     => $this->isHoliday(),
            'is_daring'      => $daring !== null,
            'daring_note'    => $daring?->keterangan,
            'checked_in'     => $attendance ? (bool)$attendance->check_in_at  : false,
            'checked_out'    => $attendance ? (bool)$attendance->check_out_at : false,
            'check_in_time'  => $attendance?->check_in_at?->format('H:i:s'),
            'check_out_time' => $attendance?->check_out_at?->format('H:i:s'),
            'status'         => $attendance?->check_in_status,

            // Fase dari server (acuan tunggal untuk tombol di halaman presensi)
            'phase'          => $phase['phase'],
            'mode'           => $phase['mode'],      // 'checkin' | 'checkout' | null
            'message'        => $phase['message'],

            'schedule'       => [
                'jam_masuk'          => $t['jam_masuk'],
                'batas_terlambat'    => $t['batas_terlambat'],
                'batas_masuk_akhir'  => $t['batas_masuk_akhir'],
                'jam_pulang'         => $t['jam_pulang'],
                'batas_pulang_akhir' => $t['batas_pulang_akhir'],
            ],
        ]]);
    }

    public function izinStore(Request $request)
    {
        $request->validate([
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_izin'      => 'required|in:izin,sakit',
            'alasan'          => 'required|string|min:5',
            'file_pendukung'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'jenis_izin.required'            => 'Pilih status izin atau sakit.',
            'tanggal_mulai.required'         => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required'       => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'alasan.required'                => 'Alasan wajib diisi.',
            'alasan.min'                     => 'Alasan minimal 5 karakter.',
            'file_pendukung.mimes'           => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'file_pendukung.max'             => 'Ukuran bukti maksimal 2 MB.',
        ]);

        $student = Auth::user()->student;
        if (!$student) return back()->with('error', 'Data siswa tidak ditemukan.');

        $data = [
            'student_id'      => $student->id,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jenis_izin'      => $request->jenis_izin,
            'alasan'          => $request->alasan,
            'status'          => 'menunggu',
        ];

        if ($request->hasFile('file_pendukung'))
            $data['file_pendukung'] = $request->file('file_pendukung')->store('leave-requests', 'local');

        LeaveRequest::create($data);

        return redirect()->route('siswa.presensi.index')
            ->with('success', 'Pengajuan izin berhasil dikirim. Menunggu persetujuan Guru BK.');
    }

    public function izinIndex()
    {
        return redirect()->route('siswa.presensi.index');
    }
}