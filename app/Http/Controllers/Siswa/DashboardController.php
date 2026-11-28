<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\CounselingNote;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $student = $user->student;

        $todayAttendance = null;
        $totalTerlambat  = 0;
        $totalIzin       = 0;
        $totalSakit      = 0;
        $totalAlpha      = 0;

        if ($student) {
            $attendances = $student->attendances();

            $todayAttendance = (clone $attendances)
                ->whereDate('attendance_date', today())->first();

            $totalTerlambat = (clone $attendances)
                ->where('check_in_status', 'terlambat')->count();

            $totalIzin = (clone $attendances)
                ->where('check_in_status', 'izin')->count();

            $totalSakit = (clone $attendances)
                ->where('check_in_status', 'sakit')->count();

            // Alfa = hari kerja yang sudah lewat tanpa absen masuk, tanpa absen pulang, dan tanpa izin/sakit.
            // Termasuk hari yang sama sekali tidak punya baris absen (aturannya sama dengan tanda "A" di Riwayat).
            // Mau dihitung per bulan saja? ganti jadi: $student->hitungAlpha(now()->startOfMonth())
            $totalAlpha = $student->hitungAlpha();
        }

        $announcements = Announcement::where('is_active', true)
            ->orderBy('published_date', 'desc')
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact(
            'user', 'student', 'todayAttendance',
            'totalTerlambat', 'totalIzin', 'totalSakit', 'totalAlpha',
            'announcements'
        ));
    }

    public function profil()
    {
        $user    = Auth::user();
        $student = $user->student;
        return view('siswa.profil', compact('user', 'student'));
    }

    /**
     * Daftar tindak lanjut Guru BK untuk siswa yang sedang login.
     *
     * Hanya kolom yang aman ditampilkan yang diambil dari database.
     * Isi "note" (catatan internal Guru BK) sengaja TIDAK diambil,
     * supaya tidak bisa bocor ke halaman siswa.
     */
    public function tindakLanjut()
    {
        $user    = Auth::user();
        $student = $user->student;

        $catatan = $student
            ? CounselingNote::where('student_id', $student->id)
                ->select('id', 'student_id', 'problem_type', 'status', 'follow_up_date', 'created_at')
                ->orderByDesc('follow_up_date')
                ->orderByDesc('id')
                ->get()
            : collect();

        return view('siswa.tindak-lanjut', compact('user', 'student', 'catatan'));
    }
}