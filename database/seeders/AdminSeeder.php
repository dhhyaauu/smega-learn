<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin utama
        User::firstOrCreate(
            ['email' => 'admin@smegalearn.sch.id'],
            [
                'name'      => 'Administrator',
                'password'  => 'admin123',
                'role'      => 'admin',
                'is_active' => true,
            ]
        );
    }
}