<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Supaya kolom check_in_status bisa nerima nilai 'izin' dan 'sakit'
 * (dipakai saat Guru BK / Admin menyetujui pengajuan izin).
 *
 * Kolom diubah jadi VARCHAR, jadi nilai lama (tepat_waktu, terlambat, dst)
 * tetap aman dan nggak perlu ubah enum lagi tiap nambah status.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('attendances', 'check_in_status')) {
            return;
        }

        $driver = DB::getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE attendances MODIFY check_in_status VARCHAR(30) NULL");
        } elseif ($driver === 'pgsql') {
            DB::statement("ALTER TABLE attendances ALTER COLUMN check_in_status TYPE VARCHAR(30)");
            DB::statement("ALTER TABLE attendances ALTER COLUMN check_in_status DROP NOT NULL");
        }
        // SQLite: enum di Laravel sudah berupa VARCHAR + CHECK, lihat catatan di balasan.
    }

    public function down(): void
    {
        // Sengaja dikosongkan: mengembalikan ke enum bisa gagal kalau sudah ada data 'izin'/'sakit'.
    }
};