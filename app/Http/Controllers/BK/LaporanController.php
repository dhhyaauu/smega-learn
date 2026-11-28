<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $dataPresensi = Attendance::with('student')
            ->whereNotNull('student_id')
            ->orderByDesc('attendance_date')
            ->orderBy('student_id')
            ->get()
            ->map(function ($attendance) {
                $status = match ($attendance->check_in_status) {
                    'tepat_waktu' => 'Hadir',
                    'terlambat' => 'Terlambat',
                    'izin' => 'Izin',
                    'sakit' => 'Sakit',
                    'alpa' => 'Alpha',
                    default => 'Belum Ada Status',
                };

                return [
                    'nama' => $attendance->student?->nama_lengkap ?? '-',
                    'nis' => $attendance->student?->nis ?? '-',
                    'kelas' => $attendance->student?->kelas ?? '-',
                    'tanggal' => $attendance->attendance_date?->format('Y-m-d'),
                    'status' => $status,
                ];
            })
            ->values();

        return view('bk.laporan', compact('dataPresensi'));
    }
}
