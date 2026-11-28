<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RiwayatPresensiController extends Controller
{
    public function index(Request $request)
    {
        // Catatan: Laravel mengubah string kosong dari form menjadi null,
        // dan default di query() tidak dipakai kalau nilainya null.
        // Jadi semua input dipaksa menjadi string / diberi fallback dengan ?:
        $tanggal = $request->query('tanggal') ?: today()->toDateString();
        $kelas   = (string) $request->query('kelas', '');
        $status  = (string) $request->query('status', '');
        $cari    = trim((string) $request->query('cari', ''));

        // BATAS WAKTU PERCOBAAN: 15.30 WIB
        $batasWaktu = Carbon::parse($tanggal . ' 15:30:00');

        // Cek apakah batas waktu tanggal tersebut sudah terlewati
        $batasTerlewati = Carbon::parse($tanggal)->lt(today())
            || (
                Carbon::parse($tanggal)->isSameDay(today())
                && now()->greaterThanOrEqualTo($batasWaktu)
            );

        // Status yang dianggap sudah memiliki keterangan presensi
        $statusTercatat = [
            'tepat_waktu',
            'terlambat',
            'izin',
            'sakit',
            'alpa'
        ];

        // =====================================
        // CARD STATISTIK
        // Mengikuti tanggal yang dipilih
        // =====================================

        $totalCatatan = Student::count();

        $rekap = Attendance::whereDate('attendance_date', $tanggal);

        $totalHadir = (clone $rekap)
            ->where('check_in_status', 'tepat_waktu')
            ->distinct('student_id')
            ->count('student_id');

        $totalTerlambat = (clone $rekap)
            ->where('check_in_status', 'terlambat')
            ->distinct('student_id')
            ->count('student_id');

        $totalIzinSakitAlpa = (clone $rekap)
            ->whereIn('check_in_status', ['izin', 'sakit', 'alpa'])
            ->distinct('student_id')
            ->count('student_id');

        // Siswa yang belum memiliki status presensi
        $totalBelumHadir = Student::whereDoesntHave(
            'attendances',
            function ($q) use ($tanggal, $statusTercatat) {
                $q->whereDate('attendance_date', $tanggal)
                  ->whereIn('check_in_status', $statusTercatat);
            }
        )->count();

        // Sebelum batas: Belum Hadir
        // Setelah batas: Izin + Sakit + Alpha + yang belum tercatat
        if ($batasTerlewati) {
            $totalTidakHadir = $totalIzinSakitAlpa + $totalBelumHadir;
            $labelStatusAkhir = 'Tidak Hadir';
        } else {
            $totalTidakHadir = $totalBelumHadir;
            $labelStatusAkhir = 'Belum Hadir';
        }

        // =====================================
        // TABEL RIWAYAT PRESENSI
        // =====================================

        $query = Student::with([
            'attendances' => function ($q) use ($tanggal) {
                $q->whereDate('attendance_date', $tanggal);
            }
        ]);

        // Filter kelas
        if ($kelas !== '') {
            $query->where('kelas', $kelas);
        }

        // Filter pencarian
        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                  ->orWhere('nis', 'like', "%{$cari}%");
            });
        }

        // Filter status
        if ($status === 'belum_hadir') {
            if ($batasTerlewati) {
                // Setelah batas waktu, tidak ada lagi status Belum Hadir
                $query->whereRaw('1 = 0');
            } else {
                $query->whereDoesntHave(
                    'attendances',
                    function ($q) use ($tanggal, $statusTercatat) {
                        $q->whereDate('attendance_date', $tanggal)
                          ->whereIn('check_in_status', $statusTercatat);
                    }
                );
            }
        } elseif ($status === 'alpa' && $batasTerlewati) {
            // Alpha: status alpa yang sudah tersimpan
            // ditambah siswa yang belum punya status presensi
            $query->where(function ($q) use ($tanggal, $statusTercatat) {
                $q->whereHas('attendances', function ($sub) use ($tanggal) {
                    $sub->whereDate('attendance_date', $tanggal)
                        ->where('check_in_status', 'alpa');
                })->orWhereDoesntHave('attendances', function ($sub) use ($tanggal, $statusTercatat) {
                    $sub->whereDate('attendance_date', $tanggal)
                        ->whereIn('check_in_status', $statusTercatat);
                });
            });
        } elseif ($status !== '') {
            $query->whereHas('attendances', function ($q) use ($tanggal, $status) {
                $q->whereDate('attendance_date', $tanggal)
                  ->where('check_in_status', $status);
            });
        }

        $riwayat = $query
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        // Menyesuaikan data agar tetap bisa dibaca oleh Blade
        $riwayat->getCollection()->transform(function ($student) use ($tanggal, $batasTerlewati) {
            $presensi = $student->attendances->first();

            $statusPresensi = $presensi?->check_in_status;

            if (!$statusPresensi) {
                $statusPresensi = $batasTerlewati
                    ? 'alpa'
                    : 'belum_hadir';
            }

            return (object) [
                'id' => $presensi?->id,
                'student' => $student,
                'attendance_date' => Carbon::parse($tanggal),
                'check_in_at' => $presensi?->check_in_at,
                'check_out_at' => $presensi?->check_out_at,
                'check_in_status' => $statusPresensi,
            ];
        });

        $daftarKelas = Student::whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('bk.riwayat-presensi', compact(
            'riwayat',
            'totalCatatan',
            'totalHadir',
            'totalTerlambat',
            'totalTidakHadir',
            'labelStatusAkhir',
            'daftarKelas',
            'tanggal',
            'kelas',
            'status',
            'cari'
        ));
    }
}