
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_schedules', function (Blueprint $table) {
            $table->id();
            $table->time('jam_masuk')->default('07:00:00');
            $table->time('batas_terlambat')->default('07:15:00');
            $table->time('jam_pulang')->default('15:00:00');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->time('batas_masuk_akhir')->default('10:00:00');
            $table->time('batas_pulang_akhir')->default('18:00:00');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_schedules');
    }
};
