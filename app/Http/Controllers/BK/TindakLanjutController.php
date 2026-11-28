<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\CounselingNote;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TindakLanjutController extends Controller
{
    /** Batas jumlah terlambat / alpa sebelum siswa muncul di daftar tindak lanjut */
    private const BATAS_KASUS = 3;

    /** Jam setelah itu hari ini dianggap lewat (alpa), sesuai aturan: alpa lewat 18.00 */
    private const JAM_ALPA = 18;

    /**
     * Daftar hari sekolah yang sudah lewat.
     *
     * "Alpa" tidak disimpan di database, jadi dihitung dari sini:
     * hari sekolah = tanggal yang punya data presensi (minimal 1 siswa),
     * bukan hari Minggu, dan sudah lewat (hari ini baru dihitung setelah 18.00).
     * Hari libur (tidak ada siswa yang absen sama sekali) otomatis tidak ikut dihitung.
     *
     * @return array<int,string> daftar tanggal Y-m-d
     */
    private function hariSekolah(): array
    {
        $hariIni = today();
        $hariIniSelesai = now()->hour >= self::JAM_ALPA;

        return Attendance::query()
            ->distinct()
            ->pluck('attendance_date')
            ->map(fn ($tgl) => Carbon::parse($tgl))
            ->filter(function (Carbon $tgl) use ($hariIni, $hariIniSelesai) {
                if ($tgl->isSunday()) {
                    return false;
                }
                if ($tgl->isSameDay($hariIni)) {
                    return $hariIniSelesai;
                }
                return $tgl->lt($hariIni);
            })
            ->map(fn (Carbon $tgl) => $tgl->format('Y-m-d'))
            ->unique()
            ->values()
            ->all();
    }

    public function index()
    {
        // Semua siswa beserta data presensinya
        $semuaSiswa = Student::with('attendances')
            ->orderBy('nama_lengkap')
            ->get();

        // Siswa yang sudah pernah punya catatan tetap ditampilkan,
        // supaya penanganannya tidak hilang dari daftar.
        $siswaPunyaCatatan = CounselingNote::pluck('student_id')->unique()->flip();

        $hariSekolah = $this->hariSekolah();

        // Tampilkan siswa yang terlambat minimal 3 kali
        // ATAU alpa minimal 3 kali (alpa = hari sekolah tanpa presensi/izin/sakit)
        $dataSiswa = $semuaSiswa->filter(function ($siswa) use ($hariSekolah, $siswaPunyaCatatan) {
            $jumlahTerlambat = $siswa->attendances
                ->where('check_in_status', 'terlambat')
                ->count();

            // Tanggal yang "tertutup": hadir (tepat waktu/terlambat), izin, atau sakit
            $tanggalTertutup = $siswa->attendances
                ->filter(fn ($a) => $a->check_in_status && $a->check_in_status !== 'alpa')
                ->map(fn ($a) => Carbon::parse($a->attendance_date)->format('Y-m-d'))
                ->unique()
                ->all();

            $jumlahAlpha = count(array_diff($hariSekolah, $tanggalTertutup));

            return $jumlahTerlambat >= self::BATAS_KASUS
                || $jumlahAlpha >= self::BATAS_KASUS
                || $siswaPunyaCatatan->has($siswa->id);
        })->values();

        // Catatan BK
        $catatan = CounselingNote::with(['student', 'teacher'])
            ->latest()
            ->get();

        $guru = Teacher::where('user_id', Auth::id())->first();

        return view('bk.tindak-lanjut', compact(
            'dataSiswa',
            'semuaSiswa',
            'catatan',
            'guru'
        ));
    }

    public function simpanCatatan(Request $request)
    {
        $validated = $request->validate([
            'student_id'     => ['required', 'exists:students,id'],
            'problem_type'   => ['required', 'string', 'max:100'],
            'note'           => ['required', 'string'],
            'status'         => ['required', 'in:Belum Ditangani,Dalam Proses,Selesai'],
            'follow_up_date' => ['nullable', 'date'],
        ]);

        $guru = Teacher::where('user_id', Auth::id())->first();

        CounselingNote::create([
            'student_id'     => $validated['student_id'],
            'teacher_id'     => $guru?->id,
            'problem_type'   => $validated['problem_type'],
            'note'           => $validated['note'],
            'status'         => $validated['status'],
            'follow_up_date' => $validated['follow_up_date'] ?? null,
        ]);

        return redirect()
            ->route('bk.tindak-lanjut')
            ->with('success', 'Catatan tindak lanjut berhasil disimpan!');
    }

    /**
     * Perbarui catatan yang sudah ada (dipakai route PUT /bk/tindak-lanjut/{catatan}).
     */
    public function update(Request $request, CounselingNote $catatan)
    {
        $validated = $request->validate([
            'problem_type'   => ['required', 'string', 'max:100'],
            'note'           => ['required', 'string'],
            'status'         => ['required', 'in:Belum Ditangani,Dalam Proses,Selesai'],
            'follow_up_date' => ['nullable', 'date'],
        ]);

        $catatan->update($validated);

        return redirect()
            ->route('bk.tindak-lanjut')
            ->with('success', 'Catatan tindak lanjut berhasil diperbarui!');
    }
}