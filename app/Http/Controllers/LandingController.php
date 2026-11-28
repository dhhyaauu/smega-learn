<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\SchoolActivity;
use App\Models\Student;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Statistik kehadiran hari ini
        $today = today();
        $totalStudents = Student::count();
        $todayAttendances = Attendance::whereDate('attendance_date', $today)->get();

        $stats = [
            'total_students'      => $totalStudents,
            'hadir'               => $todayAttendances->where('check_in_status', 'tepat_waktu')->count(),
            'terlambat'           => $todayAttendances->where('check_in_status', 'terlambat')->count(),
            'izin_sakit'          => $todayAttendances->whereIn('check_in_status', ['izin', 'sakit'])->count(),
            'alpha'               => $todayAttendances->where('check_in_status', 'alpa')->count(),
        ];

        // Persentase dibulatkan 1 angka desimal (contoh: 2 dari 1470 siswa = 0.1%),
        // supaya perubahan kecil tetap kelihatan dan tidak langsung 0%.
        $stats['persentase_hadir']       = $totalStudents > 0 ? round((($stats['hadir'] + $stats['terlambat']) / $totalStudents) * 100, 1) : 0;
        $stats['persentase_tepat_waktu'] = $totalStudents > 0 ? round(($stats['hadir'] / $totalStudents) * 100, 1) : 0;
        $stats['persentase_izin']        = $totalStudents > 0 ? round(($stats['izin_sakit'] / $totalStudents) * 100, 1) : 0;

        // Pengumuman aktif (terbaru)
        $announcements = Announcement::where('is_active', true)
            ->orderBy('published_date', 'desc')
            ->take(5)
            ->get();

        // Kegiatan aktif (akan datang & terbaru)
        $activities = SchoolActivity::where('is_active', true)
            ->orderBy('activity_date', 'asc')
            ->take(5)
            ->get();

        return view('welcome', compact('stats', 'announcements', 'activities'));
    }

    // Halaman Panduan Penggunaan (publik)
    public function panduan()
    {
        // Jam diambil dari jadwal aktif (Admin > Lokasi & Jadwal), jadi panduan ikut berubah otomatis
        $schedule = \App\Models\AttendanceSchedule::where('is_active', true)->first();
        $fmt = fn($value, $default) => \Carbon\Carbon::parse($value ?: $default)->format('H.i');

        $jam = [
            'tepat'        => $fmt($schedule?->batas_terlambat,    '07:15:00'),
            'masuk_akhir'  => $fmt($schedule?->batas_masuk_akhir,  '09:00:00'),
            'pulang'       => $fmt($schedule?->jam_pulang,         '15:30:00'),
            'pulang_akhir' => $fmt($schedule?->batas_pulang_akhir, '18:00:00'),
        ];

        return view('panduan', compact('jam'));
    }

    // Detail pengumuman
    public function showPengumuman($id)
    {
        $announcement = Announcement::where('is_active', true)->findOrFail($id);

        return view('pengumuman-show', compact('announcement'));
    }
}