<?php

namespace App\Http\Controllers\GuruBK;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index()
    {
        // 'menunggu' harus tampil paling atas (orderBy status asc biasa salah,
        // karena alfabetis: disetujui, ditolak, menunggu)
        $leaveRequests = LeaveRequest::with('student')
            ->orderByRaw("CASE status WHEN 'menunggu' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return view('bk.leave-requests', compact('leaveRequests'));
    }

    public function approve($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        $leaveRequest->update([
            'status'        => 'disetujui',
            'diproses_pada' => now(),
        ]);

        // Auto-create attendance records dengan status izin/sakit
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

        return redirect()->back()->with('success', 'Pengajuan izin disetujui dan presensi otomatis diperbarui.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|min:5',
        ]);

        $leaveRequest = LeaveRequest::findOrFail($id);

        $leaveRequest->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
            'diproses_pada' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengajuan izin ditolak.');
    }
}