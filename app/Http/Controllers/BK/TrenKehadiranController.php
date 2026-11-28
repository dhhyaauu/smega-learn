<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TrenKehadiranController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->query('periode', 'mingguan');

        if (!in_array($periode, ['mingguan', 'bulanan', 'semester'])) {
            $periode = 'mingguan';
        }

        $kelas = $request->query('kelas', '');

        $akhir = Carbon::today();

        if ($periode === 'mingguan') {
            $mulai = $akhir->copy()->subDays(6);
        } elseif ($periode === 'bulanan') {
            $mulai = $akhir->copy()->subDays(29);
        } else {
            $mulai = $akhir->copy()->subMonths(5)->startOfMonth();
        }

        $query = Attendance::with('student')
            ->whereDate('attendance_date', '>=', $mulai->toDateString())
            ->whereDate('attendance_date', '<=', $akhir->toDateString());

        if ($kelas !== '') {
            $query->whereHas('student', function ($q) use ($kelas) {
                $q->where('kelas', $kelas);
            });
        }

        $presensi = $query->get();

        $jumlahHadir = $presensi->where('check_in_status', 'tepat_waktu')->count();
        $jumlahTerlambat = $presensi->where('check_in_status', 'terlambat')->count();
        $jumlahIzinSakit = $presensi->whereIn('check_in_status', ['izin', 'sakit'])->count();
        $jumlahAlpa = $presensi->where('check_in_status', 'alpa')->count();

        $totalPresensi = $presensi->count();
        $totalHadir = $jumlahHadir + $jumlahTerlambat;

        $persentaseHadir = $totalPresensi > 0
            ? round(($totalHadir / $totalPresensi) * 100)
            : 0;

        $labelGrafik = [];
        $dataGrafik = [];

        if ($periode === 'semester') {
            $jumlahBulan = 6;

            for ($i = 0; $i < $jumlahBulan; $i++) {
                $bulan = $mulai->copy()->addMonths($i);
                $labelGrafik[] = $bulan->translatedFormat('M');

                $dataBulan = $presensi->filter(function ($item) use ($bulan) {
                    return Carbon::parse($item->attendance_date)->format('Y-m')
                        === $bulan->format('Y-m');
                });

                $total = $dataBulan->count();
                $hadir = $dataBulan->whereIn('check_in_status', [
                    'tepat_waktu', 'terlambat'
                ])->count();

                $dataGrafik[] = $total > 0
                    ? round(($hadir / $total) * 100)
                    : 0;
            }
        } else {
            $jumlahHari = $periode === 'mingguan' ? 7 : 30;

            for ($i = 0; $i < $jumlahHari; $i++) {
                $tanggal = $mulai->copy()->addDays($i);

                $labelGrafik[] = $periode === 'mingguan'
                    ? $tanggal->translatedFormat('D')
                    : $tanggal->format('d M');

                $dataTanggal = $presensi->filter(function ($item) use ($tanggal) {
                    return Carbon::parse($item->attendance_date)->toDateString()
                        === $tanggal->toDateString();
                });

                $total = $dataTanggal->count();
                $hadir = $dataTanggal->whereIn('check_in_status', [
                    'tepat_waktu', 'terlambat'
                ])->count();

                $dataGrafik[] = $total > 0
                    ? round(($hadir / $total) * 100)
                    : 0;
            }
        }

        $daftarKelas = Student::query()
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('bk.tren-kehadiran', compact(
            'periode',
            'kelas',
            'daftarKelas',
            'persentaseHadir',
            'jumlahHadir',
            'jumlahTerlambat',
            'jumlahIzinSakit',
            'jumlahAlpa',
            'labelGrafik',
            'dataGrafik'
        ));
    }
}
