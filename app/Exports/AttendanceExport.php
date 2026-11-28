<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceExport implements FromQuery, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;
    protected $kelas;

    public function __construct($startDate = null, $endDate = null, $kelas = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->kelas = $kelas;
    }

    public function query()
    {
        $query = Attendance::query()->with('student');

        if ($this->startDate) {
            $query->whereDate('attendance_date', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('attendance_date', '<=', $this->endDate);
        }

        if ($this->kelas) {
            $query->whereHas('student', function($q) {
                $q->where('kelas', $this->kelas);
            });
        }

        return $query->orderBy('attendance_date', 'desc');
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Check In',
            'Check Out',
            'Status',
            'Jarak (m)',
        ];
    }

    public function map($attendance): array
    {
        return [
            $attendance->attendance_date,
            $attendance->student->nis,
            $attendance->student->nama_lengkap,
            $attendance->student->kelas ?? '-',
            $attendance->check_in_at ? $attendance->check_in_at->format('H:i:s') : '-',
            $attendance->check_out_at ? $attendance->check_out_at->format('H:i:s') : '-',
            ucfirst(str_replace('_', ' ', $attendance->check_in_status ?? '-')),
            round($attendance->check_in_distance ?? 0),
        ];
    }
}