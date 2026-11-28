<?php

namespace App\Http\Controllers\GuruBK;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\AttendanceSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = today()->format('Y-m-d');
        
        // Total siswa
        $totalSiswa = Student::count();
        $totalStudents = $totalSiswa;
        
        // Kehadiran hari ini
        $todayAttendance = Attendance::whereDate('attendance_date', $today)->get();
        
        $hadir = $todayAttendance->whereIn('check_in_status', ['tepat_waktu', 'terlambat'])->count();
        $terlambat = $todayAttendance->where('check_in_status', 'terlambat')->count();
        $izin = $todayAttendance->where('check_in_status', 'izin')->count();
        $sakit = $todayAttendance->where('check_in_status', 'sakit')->count();
        $alpa = $totalSiswa - ($hadir + $terlambat + $izin + $sakit);
        $belumHadir = $alpa;
        
        // Persentase
        $persenHadir = $totalSiswa > 0 ? round(($hadir / $totalSiswa) * 100, 1) : 0;
        $persenTerlambat = $totalSiswa > 0 ? round(($terlambat / $totalSiswa) * 100, 1) : 0;
        $persenBelumHadir = $totalSiswa > 0 ? round(($belumHadir / $totalSiswa) * 100, 1) : 0;
        
        // Siswa perlu dipantau (terlambat + belum hadir) - removed classroom eager loading
        $siswaPerluDipantau = Student::with(['attendances' => function($query) use ($today) {
            $query->whereDate('attendance_date', $today);
        }])
        ->get()
        ->filter(function($student) {
            $attendance = $student->attendances->first();
            return !$attendance || !$attendance->check_in_at || $attendance->check_in_status === 'terlambat';
        })
        ->take(50);
        
        // Daftar kelas untuk filter
        $daftarKelas = Student::select('kelas')
            ->distinct()
            ->whereNotNull('kelas')
            ->orderBy('kelas')
            ->pluck('kelas')
            ->toArray();
        
        // Tren kehadiran 5 hari terakhir
        $trenKehadiran = [];
        for ($i = 4; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $totalPresent = Attendance::whereDate('attendance_date', $date)
                ->whereIn('check_in_status', ['tepat_waktu', 'terlambat'])
                ->count();
            
            $persentase = $totalSiswa > 0 ? round(($totalPresent / $totalSiswa) * 100) : 0;
            
            $trenKehadiran[] = [
                'tanggal' => $date->format('Y-m-d'),
                'label' => $date->format('d/m'),
                'persentase' => $persentase,
            ];
        }
        
        // Aktivitas terbaru (10 terakhir hari ini)
        $aktivitasTerbaru = Attendance::with('student')
            ->whereDate('attendance_date', $today)
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('bk.dashboard', compact(
            'totalSiswa',
            'totalStudents',
            'hadir',
            'terlambat',
            'izin',
            'sakit',
            'alpa',
            'belumHadir',
            'persenHadir',
            'persenTerlambat',
            'persenBelumHadir',
            'siswaPerluDipantau',
            'daftarKelas',
            'trenKehadiran',
            'aktivitasTerbaru'
        ));
    }
    
    public function attendance(Request $request)
    {
        // Removed classroom eager loading - Student model doesn't have classroom relationship
        $query = Attendance::with(['student'])
            ->orderBy('attendance_date', 'desc')
            ->orderBy('check_in_at', 'desc');
        
        // Filter tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('attendance_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('attendance_date', '<=', $request->end_date);
        }
        
        // Filter kelas - using kelas string field directly
        if ($request->filled('kelas')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('kelas', $request->kelas);
            });
        }
        
        // Filter status
        if ($request->filled('status')) {
            $query->where('check_in_status', $request->status);
        }
        
        $attendances = $query->paginate(50);
        
        // Get classrooms list for filter - using distinct kelas values from students
        $classrooms = Student::select('kelas as nama_kelas', DB::raw('kelas as id'))
            ->distinct()
            ->whereNotNull('kelas')
            ->orderBy('kelas')
            ->get();
        
        return view('bk.attendance', compact('attendances', 'classrooms'));
    }
    
    public function detail($id)
    {
        // Removed classroom eager loading
        $attendance = Attendance::with(['student'])->findOrFail($id);
        
        return view('bk.attendance-detail', compact('attendance'));
    }
    
    public function statistics(Request $request)
    {
        // Data 7 hari terakhir untuk grafik
        $lastWeek = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $totalAttendance = Attendance::whereDate('attendance_date', $date)->count();
            $totalStudents = Student::count();
            
            $lastWeek[] = [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('d M'),
                'hadir' => Attendance::whereDate('attendance_date', $date)
                    ->whereIn('check_in_status', ['tepat_waktu', 'terlambat'])
                    ->count(),
                'tidak_hadir' => $totalStudents - $totalAttendance,
            ];
        }
        
        // Data bulanan
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = today()->subMonths($i);
            $totalStudents = Student::count();
            $daysInMonth = $month->daysInMonth;
            
            $totalAttendance = Attendance::whereYear('attendance_date', $month->year)
                ->whereMonth('attendance_date', $month->month)
                ->count();
            
            $monthlyData[] = [
                'month' => $month->format('M Y'),
                'percentage' => $totalStudents > 0 ? round(($totalAttendance / ($totalStudents * $daysInMonth)) * 100, 2) : 0,
            ];
        }
        
        return view('bk.statistics', compact('lastWeek', 'monthlyData'));
    }
    public function export(Request $request)
    {
        $filename = 'attendance_' . now()->format('Y-m-d_His') . '.xlsx';
        
        return Excel::download(
            new AttendanceExport($request->start_date, $request->end_date, $request->kelas),
            $filename
        );
    }

}