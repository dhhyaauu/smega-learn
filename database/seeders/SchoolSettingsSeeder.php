<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchoolSettingsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('school_settings')->insertOrIgnore([
            'school_latitude'  => -7.40386100,
            'school_longitude' => 109.34694400,
            'radius_meter'     => 100,
            'max_accuracy'     => 30,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
    }
}