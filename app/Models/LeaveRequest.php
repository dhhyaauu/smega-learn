<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = [
        'student_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'jenis_izin',
        'alasan',
        'file_pendukung',
        'status',
        'catatan_admin',
        'diproses_pada',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'diproses_pada'   => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}