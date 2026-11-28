<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Perbaikan error:
 *   SQLSTATE[23000] CHECK constraint failed: check_in_status
 *
 * Di SQLite, kolom enum dibuat dengan CHECK (... in ('tepat_waktu','terlambat',...)).
 * Mengubah kolom ke string TIDAK menghapus CHECK itu, jadi nilai baru seperti
 * 'tidak_absen_masuk' ditolak. Migration ini membangun ulang tabel attendances
 * tanpa CHECK pada check_in_status / check_out_status. Data tetap utuh.
 * Aman dijalankan ulang (kalau CHECK-nya sudah tidak ada, tidak melakukan apa-apa).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        $table = DB::selectOne("select sql from sqlite_master where type = 'table' and name = 'attendances'");
        if (!$table || !$table->sql) {
            return;
        }

        // Hapus CHECK (...) milik kolom check_in_status & check_out_status saja
        $pattern = '/\s*check\s*\(\s*["`\[]?(check_in_status|check_out_status)["`\]]?\s+in\s*\([^)]*\)\s*\)/i';
        $newSql  = preg_replace($pattern, '', $table->sql);

        if ($newSql === $table->sql) {
            return; // tidak ada CHECK yang perlu dihapus
        }

        // Simpan definisi index supaya bisa dibuat ulang
        $indexes = DB::select(
            "select sql from sqlite_master where type = 'index' and tbl_name = 'attendances' and sql is not null"
        );

        DB::statement('PRAGMA foreign_keys = OFF');
        DB::beginTransaction();
        try {
            DB::statement('ALTER TABLE "attendances" RENAME TO "attendances_old"');
            DB::unprepared($newSql);
            DB::statement('INSERT INTO "attendances" SELECT * FROM "attendances_old"');
            DB::statement('DROP TABLE "attendances_old"');

            foreach ($indexes as $index) {
                DB::unprepared($index->sql);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            DB::statement('PRAGMA foreign_keys = ON');
            throw $e;
        }
        DB::statement('PRAGMA foreign_keys = ON');
    }

    public function down(): void
    {
        // Sengaja kosong.
    }
};