<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $requests = LeaveRequest::with('student')
            ->orderByRaw("CASE status WHEN 'menunggu' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.leave-requests.index', compact('requests'));
    }

    public function approve(LeaveRequest $leaveRequest)
    {
        $leaveRequest->update([
            'status'        => 'disetujui',
            'diproses_pada' => now(),
        ]);

        // Samakan dengan Guru BK: otomatis catat presensi izin/sakit
        $date = Carbon::parse($leaveRequest->tanggal_mulai);
        $end  = Carbon::parse($leaveRequest->tanggal_selesai);

        while ($date->lte($end)) {
            Attendance::updateOrCreate(
                [
                    'student_id'      => $leaveRequest->student_id,
                    'attendance_date' => $date->format('Y-m-d'),
                ],
                [
                    'check_in_status' => $leaveRequest->jenis_izin,
                ]
            );
            $date->addDay();
        }

        AuditLog::record(
            'approve',
            'Izin siswa ' . ($leaveRequest->student->nama_lengkap ?? '-') . ' disetujui oleh ' . auth()->user()->name,
            'LeaveRequest',
            $leaveRequest->id
        );

        return redirect()->route('admin.leave-requests')->with('success', 'Izin disetujui.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        $leaveRequest->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin ?? 'Ditolak oleh admin',
            'diproses_pada' => now(),
        ]);

        AuditLog::record(
            'reject',
            'Izin siswa ' . ($leaveRequest->student->nama_lengkap ?? '-') . ' ditolak oleh ' . auth()->user()->name,
            'LeaveRequest',
            $leaveRequest->id
        );

        return redirect()->route('admin.leave-requests')->with('success', 'Izin ditolak.');
    }
}