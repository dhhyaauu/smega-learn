<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class AttendancePhotoController extends Controller
{
    public function show(Request $request, $type, $filename)
    {
        $user = Auth::user();
        
        // Extract attendance ID from filename (format: {id}_timestamp.jpg)
        $attendanceId = (int) explode('_', $filename)[0];
        
        $attendance = Attendance::with('student.user')->find($attendanceId);
        
        if (!$attendance) {
            abort(404, 'Foto tidak ditemukan');
        }
        
        // Authorization: siswa owner, guru_bk, admin
        $isOwner = $user->id === $attendance->student->user_id;
        $isGuruBK = $user->role === 'guru_bk';
        $isAdmin = $user->role === 'admin';
        
        if (!$isOwner && !$isGuruBK && !$isAdmin) {
            abort(403, 'Anda tidak memiliki akses ke foto ini');
        }
        
        // Build path
        $path = "attendance/{$type}/{$filename}";
        
        if (!Storage::disk('private')->exists($path)) {
            abort(404, 'File foto tidak ditemukan');
        }
        
        $file = Storage::disk('private')->get($path);
        $mimeType = Storage::disk('private')->mimeType($path);
        
        return response($file, 200)->header('Content-Type', $mimeType);
    }
}