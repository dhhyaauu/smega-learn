<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $tanggal = today();

        $totalSiswa = Student::count();

        $hadir = Attendance::whereDate('attendance_date', $tanggal)
            ->where('check_in_status', 'tepat_waktu')
            ->count();

        $terlambat = Attendance::whereDate('attendance_date', $tanggal)
            ->where('check_in_status', 'terlambat')
            ->count();

        $belumHadir = max(0, $totalSiswa - $hadir - $terlambat);

        return view('bk.dashboard', compact(
            'totalSiswa',
            'hadir',
            'terlambat',
            'belumHadir'
        ));
    }
}
