<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\SchoolCalendar;
use App\Models\LeaveRequest;
use App\Models\SchoolSetting;
use App\Models\AttendanceSchedule;

class DashboardController extends Controller
{
    public function index() {
        $totalSiswa        = Student::count();
        $totalGuruBK       = User::where('role','guru_bk')->count();
        $totalEvent        = SchoolCalendar::count();
        $totalIzinMenunggu = LeaveRequest::where('status','menunggu')->count();
        $setting           = SchoolSetting::first();
        $schedule          = AttendanceSchedule::where('is_active',true)->first();
        return view('admin.dashboard.index', compact('totalSiswa','totalGuruBK','totalEvent','totalIzinMenunggu','setting','schedule'));
    }
}
