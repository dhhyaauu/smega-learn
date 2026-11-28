<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        // Catatan: Laravel mengubah string kosong dari form menjadi null,
        // dan default di input() tidak dipakai kalau nilainya null.
        // Jadi semua input dipaksa menjadi string / diberi fallback dengan ?:
        $tanggal = $request->input('tanggal') ?: today()->toDateString();
        $kelas = (string) $request->input('kelas', '');
        $status = (string) $request->input('status', '');
        $nama = trim((string) $request->input('nama', ''));

        // Query utama: siswa dan presensi pada tanggal terpilih.
        $baseQuery = Student::query()->with([
            'attendances' => function ($q) use ($tanggal) {
                $q->whereDate('attendance_date', $tanggal);
            }
        ]);

        // Filter kelas.
        if ($kelas !== '') {
            $baseQuery->where('kelas', $kelas);
        }

        // Filter nama atau NIS.
        if ($nama !== '') {
            $baseQuery->where(function ($q) use ($nama) {
                $q->where('nama_lengkap', 'like', "%{$nama}%")
                    ->orWhere('nis', 'like', "%{$nama}%");
            });
        }

        // =====================================
        // STATISTIK CARD
        // =====================================

        // Total siswa sesuai filter kelas dan pencarian.
        $totalData = (clone $baseQuery)->count();

        // Hadir tepat waktu.
        $totalHadir = (clone $baseQuery)->whereHas(
            'attendances',
            function ($q) use ($tanggal) {
                $q->whereDate('attendance_date', $tanggal)
                    ->where('check_in_status', 'tepat_waktu')
                    ->whereNotNull('check_in_at');
            }
        )->count();

        // Perlu dipantau: terlambat, alpa, atau belum melakukan presensi.
        $totalPantau = (clone $baseQuery)->where(function ($q) use ($tanggal) {

            $q->whereHas('attendances', function ($sub) use ($tanggal) {
                $sub->whereDate('attendance_date', $tanggal)
                    ->whereIn('check_in_status', ['terlambat', 'alpa']);

            })->orWhereDoesntHave('attendances', function ($sub) use ($tanggal) {
                $sub->whereDate('attendance_date', $tanggal);

            })->orWhereHas('attendances', function ($sub) use ($tanggal) {
                $sub->whereDate('attendance_date', $tanggal)
                    ->whereNull('check_in_at')
                    ->where(function ($statusQuery) {
                        $statusQuery->whereNull('check_in_status')
                            ->orWhereNotIn('check_in_status', [
                                'izin',
                                'sakit',
                                'alpa'
                            ]);
                    });
            });

        })->count();

        // =====================================
        // FILTER TABEL
        // =====================================

        // Clone query agar statistik tidak ikut berubah.
        $query = clone $baseQuery;

        if ($status === 'Hadir') {

            $query->whereHas('attendances', function ($q) use ($tanggal) {
                $q->whereDate('attendance_date', $tanggal)
                    ->where('check_in_status', 'tepat_waktu')
                    ->whereNotNull('check_in_at');
            });

        } elseif ($status === 'Terlambat') {

            $query->whereHas('attendances', function ($q) use ($tanggal) {
                $q->whereDate('attendance_date', $tanggal)
                    ->where('check_in_status', 'terlambat')
                    ->whereNotNull('check_in_at');
            });

        } elseif (in_array($status, ['Izin', 'Sakit', 'Alpa'])) {

            $statusDatabase = strtolower($status);

            $query->whereHas('attendances', function ($q) use ($tanggal, $statusDatabase) {
                $q->whereDate('attendance_date', $tanggal)
                    ->where('check_in_status', $statusDatabase);
            });

        } elseif ($status === 'Belum Hadir') {

            $query->where(function ($q) use ($tanggal) {

                $q->whereDoesntHave('attendances', function ($sub) use ($tanggal) {
                    $sub->whereDate('attendance_date', $tanggal);

                })->orWhereHas('attendances', function ($sub) use ($tanggal) {
                    $sub->whereDate('attendance_date', $tanggal)
                        ->whereNull('check_in_at')
                        ->where(function ($statusQuery) {
                            $statusQuery->whereNull('check_in_status')
                                ->orWhereNotIn('check_in_status', [
                                    'izin',
                                    'sakit',
                                    'alpa'
                                ]);
                        });
                });

            });
        }

        // Daftar kelas untuk dropdown.
        $daftarKelas = Student::whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        // Data tabel.
        $kehadiran = $query
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        return view('bk.kehadiran', compact(
            'kehadiran',
            'totalData',
            'totalHadir',
            'totalPantau',
            'daftarKelas',
            'tanggal',
            'kelas',
            'status',
            'nama'
        ));
    }
}