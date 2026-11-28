<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('student');

        // Filter by date range
        if ($request->start_date) {
            $query->whereDate('attendance_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('attendance_date', '<=', $request->end_date);
        }

        // Filter by status
        if ($request->status) {
            $query->where('check_in_status', $request->status);
        }

        $attendances = $query->latest('attendance_date')->paginate(50);

        // Summary statistics
        $summaryQuery = Attendance::query();
        if ($request->start_date) {
            $summaryQuery->whereDate('attendance_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $summaryQuery->whereDate('attendance_date', '<=', $request->end_date);
        }

        $summary = [
            'hadir' => (clone $summaryQuery)->whereIn('check_in_status', ['tepat_waktu', 'terlambat'])->count(),
            'terlambat' => (clone $summaryQuery)->where('check_in_status', 'terlambat')->count(),
            'izin' => (clone $summaryQuery)->whereIn('check_in_status', ['izin', 'sakit'])->count(),
            'alpha' => (clone $summaryQuery)->where('check_in_status', 'alpa')->count(),
        ];

        return view('admin.reports.index', compact('attendances', 'summary'));
    }

    public function export(Request $request)
    {
        return Excel::download(
            new AttendanceExport($request->start_date, $request->end_date, $request->status),
            'rekap_kehadiran_' . now()->format('Y-m-d_His') . '.xlsx'
        );
    }
}
