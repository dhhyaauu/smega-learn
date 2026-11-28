<?php

namespace App\Events;

use App\Models\Attendance;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AttendanceRecorded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $attendance;

    public function __construct(Attendance $attendance)
    {
        $this->attendance = $attendance->load('student');
    }

    public function broadcastOn(): Channel
    {
        return new Channel('attendance-dashboard');
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->attendance->id,
            'student_name' => $this->attendance->student->nama_lengkap,
            'student_nis' => $this->attendance->student->nis,
            'student_kelas' => $this->attendance->student->kelas,
            'check_in_at' => $this->attendance->check_in_at?->format('H:i'),
            'check_out_at' => $this->attendance->check_out_at?->format('H:i'),
            'check_in_status' => $this->attendance->check_in_status,
            'check_out_status' => $this->attendance->check_out_status,
            'date' => $this->attendance->attendance_date,
        ];
    }
}
