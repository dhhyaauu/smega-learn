<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');           // Nama kegiatan
            $table->text('description');       // Deskripsi kegiatan
            $table->date('activity_date');     // Tanggal kegiatan
            $table->time('start_time')->nullable();  // Waktu mulai
            $table->time('end_time')->nullable();    // Waktu selesai
            $table->string('location')->nullable();  // Lokasi kegiatan
            $table->string('participants')->nullable(); // Peserta (contoh: "Kelas XII", "Semua siswa")
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_activities');
    }
};
