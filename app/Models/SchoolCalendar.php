<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class SchoolCalendar extends Model
{
    protected $table = 'school_calendar';

    protected $fillable = [
        'tanggal',
        'keterangan',
        'jenis',
        'target_tingkat',   // angkatan yang terkena, mis. ["10","11"]; kosong = semua angkatan (berlaku untuk semua jenis event)
    ];

    protected $casts = [
        'tanggal'        => 'date',
        'target_tingkat' => 'array',
    ];

    /**
     * Apakah event ini berlaku untuk angkatan tertentu ("10", "11", "12")?
     * Target kosong = semua angkatan. Angkatan siswa tidak dikenali = hanya kena kalau targetnya semua angkatan.
     */
    public function appliesTo(?string $angkatan): bool
    {
        $target = $this->target_tingkat;

        if (empty($target)) {
            return true;
        }

        return $angkatan !== null
            && in_array($angkatan, array_map('strval', $target), true);
    }

    /**
     * Event daring pada tanggal tertentu yang berlaku untuk siswa ini (null kalau tidak ada).
     */
    public static function daringFor(?Student $student, $date = null): ?self
    {
        if (!$student) {
            return null;
        }

        $date     = $date ? Carbon::parse($date) : today();
        $angkatan = $student->angkatan;

        return static::whereDate('tanggal', $date->toDateString())
            ->where('jenis', 'daring')
            ->get()
            ->first(fn($event) => $event->appliesTo($angkatan));
    }

    /**
     * Event libur pada tanggal tertentu yang berlaku untuk siswa ini (null kalau tidak ada).
     * Libur bisa khusus angkatan tertentu, mis. kelas 12 libur karena ujian.
     */
    public static function liburFor(?Student $student, $date = null): ?self
    {
        $date     = $date ? Carbon::parse($date) : today();
        $angkatan = $student?->angkatan;

        return static::whereDate('tanggal', $date->toDateString())
            ->where('jenis', 'libur')
            ->get()
            ->first(fn($event) => $event->appliesTo($angkatan));
    }

    /**
     * Teks ringkas target angkatan, mis. "Semua angkatan" atau "Kelas 10, 11".
     */
    public function targetLabel(): string
    {
        $target = $this->target_tingkat;

        if (empty($target)) {
            return 'Semua angkatan';
        }

        $target = array_map('strval', $target);
        sort($target);

        return 'Kelas ' . implode(', ', $target);
    }
}