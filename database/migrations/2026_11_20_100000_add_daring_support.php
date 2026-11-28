<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dukungan hari daring:
 *  - school_calendar.jenis boleh bernilai 'daring' (jadi string supaya fleksibel)
 *  - school_calendar.target_tingkat: angkatan yang daring, mis. ["10","11"] (kosong = semua angkatan)
 *  - attendances.is_daring: penanda absen yang dilakukan saat hari daring
 * Aman dijalankan walau sebagian kolom sudah ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('school_calendar')) {
            if (Schema::hasColumn('school_calendar', 'jenis')) {
                Schema::table('school_calendar', function (Blueprint $table) {
                    $table->string('jenis', 20)->change();
                });
            }

            if (!Schema::hasColumn('school_calendar', 'target_tingkat')) {
                Schema::table('school_calendar', function (Blueprint $table) {
                    $table->json('target_tingkat')->nullable();
                });
            }
        }

        if (!Schema::hasColumn('attendances', 'is_daring')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->boolean('is_daring')->default(false);
            });
        }
    }

    public function down(): void
    {
        // Sengaja kosong: mengembalikan tipe kolom bisa menghapus data event/absen yang sudah tersimpan.
    }
};