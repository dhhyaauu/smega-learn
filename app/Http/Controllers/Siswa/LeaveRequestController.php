<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;
        $leaveRequests = LeaveRequest::where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('siswa.izin.index', compact('leaveRequests'));
    }

    public function create()
    {
        return view('siswa.izin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_izin' => 'required|in:izin,sakit',
            'alasan' => 'required|string|min:10',
            'file_pendukung' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $student = Auth::user()->student;
        
        $data = [
            'student_id' => $student->id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jenis_izin' => $request->jenis_izin,
            'alasan' => $request->alasan,
        ];

        if ($request->hasFile('file_pendukung')) {
            $data['file_pendukung'] = $request->file('file_pendukung')
                ->store('leave-requests', 'private');
        }

        LeaveRequest::create($data);

        return redirect()->route('siswa.izin.index')
            ->with('success', 'Pengajuan izin berhasil dikirim. Menunggu persetujuan.');
    }
}