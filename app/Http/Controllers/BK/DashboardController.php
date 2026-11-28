<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $hariIni = today();

        // Statistik hari ini
        $totalSiswa = Student::count();

        // Daftar kelas otomatis dari database
        $daftarKelas = Student::whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        // Kelas yang dipilih pada filter
        $kelasDipilih = $request->query('kelas');

        // Data presensi hari ini
        $presensiHariIni = Attendance::whereDate(
            'attendance_date',
            $hariIni
        );

        $hadir = (clone $presensiHariIni)
            ->where('check_in_status', 'tepat_waktu')
            ->whereNotNull('check_in_at')
            ->distinct('student_id')
            ->count('student_id');

        $terlambat = (clone $presensiHariIni)
            ->where('check_in_status', 'terlambat')
            ->whereNotNull('check_in_at')
            ->distinct('student_id')
            ->count('student_id');

        $sudahPresensi = (clone $presensiHariIni)
            ->whereNotNull('check_in_at')
            ->distinct('student_id')
            ->count('student_id');

        $belumHadir = max(0, $totalSiswa - $sudahPresensi);

        // Query siswa yang terlambat atau belum presensi hari ini
        $siswaQuery = Student::with([
            'attendances' => function ($query) use ($hariIni) {
                $query->whereDate('attendance_date', $hariIni);
            }
        ])
        ->where(function ($query) use ($hariIni) {
            $query->whereDoesntHave('attendances', function ($q) use ($hariIni) {
                $q->whereDate('attendance_date', $hariIni);
            })
            ->orWhereHas('attendances', function ($q) use ($hariIni) {
                $q->whereDate('attendance_date', $hariIni)
                    ->where('check_in_status', 'terlambat')
                    ->whereNotNull('check_in_at');
            });
        });

        // Terapkan filter kelas sebelum limit 10
        if ($kelasDipilih) {
            $siswaQuery->where('kelas', $kelasDipilih);
        }

        // Maksimal 10 siswa sesuai kelas yang dipilih
        $siswaPerluDipantau = $siswaQuery
            ->orderBy('nama_lengkap')
            ->limit(10)
            ->get();

        // Persentase komposisi kehadiran
        $persenHadir = $totalSiswa > 0
            ? round(($hadir / $totalSiswa) * 100)
            : 0;

        $persenTerlambat = $totalSiswa > 0
            ? round(($terlambat / $totalSiswa) * 100)
            : 0;

        $persenBelumHadir = $totalSiswa > 0
            ? round(($belumHadir / $totalSiswa) * 100)
            : 0;

        // Tren presensi selama 5 hari terakhir
        $trenKehadiran = collect();

        for ($i = 4; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);

            $jumlah = Attendance::whereDate('attendance_date', $tanggal)
                ->whereNotNull('check_in_at')
                ->distinct('student_id')
                ->count('student_id');

            $trenKehadiran->push([
                'label' => $tanggal->translatedFormat('D'),
                'tanggal' => $tanggal->format('d/m'),
                'jumlah' => $jumlah,
                'persentase' => $totalSiswa > 0
                    ? round(($jumlah / $totalSiswa) * 100)
                    : 0,
            ]);
        }

        // Aktivitas presensi terbaru
        $aktivitasTerbaru = Attendance::with('student')
            ->whereDate('attendance_date', $hariIni)
            ->where(function ($query) {
                $query->whereNotNull('check_in_at')
                    ->orWhereNotNull('check_out_at');
            })
            ->orderByRaw('CASE
                WHEN check_out_at IS NOT NULL
                    AND (check_in_at IS NULL OR check_out_at >= check_in_at)
                THEN check_out_at
                ELSE check_in_at
            END DESC')
            ->limit(5)
            ->get();

        return view('bk.dashboard', compact(
            'totalSiswa',
            'hadir',
            'terlambat',
            'belumHadir',
            'siswaPerluDipantau',
            'daftarKelas',
            'kelasDipilih',
            'persenHadir',
            'persenTerlambat',
            'persenBelumHadir',
            'trenKehadiran',
            'aktivitasTerbaru'
        ));
    }
}
