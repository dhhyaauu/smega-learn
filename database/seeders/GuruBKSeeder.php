<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class GuruBKSeeder extends Seeder
{
    public function run(): void
    {
        $guruBK = [
            [
                'nama_lengkap' => 'Rina Wulandari, S.Pd.',
                'email' => 'rina.wulandari@smegalearn.sch.id',
                'nip' => '197805121999032001',
                'jenis_kelamin' => 'P',
                'no_telepon' => '081234567890',
            ],
            [
                'nama_lengkap' => 'Bambang Suryanto, M.Pd.',
                'email' => 'bambang.suryanto@smegalearn.sch.id',
                'nip' => '198302152005011003',
                'jenis_kelamin' => 'L',
                'no_telepon' => '081234567891',
            ],
            [
                'nama_lengkap' => 'Siti Nurhaliza, S.Pd.',
                'email' => 'siti.nurhaliza@smegalearn.sch.id',
                'nip' => '199001102010012002',
                'jenis_kelamin' => 'P',
                'no_telepon' => '081234567892',
            ],
            [
                'nama_lengkap' => 'Ahmad Fauzi, S.Pd.',
                'email' => 'ahmad.fauzi@smegalearn.sch.id',
                'nip' => '198709252011011004',
                'jenis_kelamin' => 'L',
                'no_telepon' => '081234567893',
            ],
            [
                'nama_lengkap' => 'Dewi Lestari, M.Pd.',
                'email' => 'dewi.lestari@smegalearn.sch.id',
                'nip' => '199207182015032003',
                'jenis_kelamin' => 'P',
                'no_telepon' => '081234567894',
            ],
            [
                'nama_lengkap' => 'Hendra Wijaya, S.Pd.',
                'email' => 'hendra.wijaya@smegalearn.sch.id',
                'nip' => '198505082007011005',
                'jenis_kelamin' => 'L',
                'no_telepon' => '081234567895',
            ],
        ];

        foreach ($guruBK as $guru) {
            // Buat user account - password auto-hashed by model
            $user = User::firstOrCreate(
                ['email' => $guru['email']],
                [
                    'name'      => $guru['nama_lengkap'],
                    'password'  => 'GantiPassword123!',
                    'role'      => 'guru_bk',
                    'is_active' => true,
                ]
            );

            // Buat teacher record
            Teacher::firstOrCreate(
                ['nip' => $guru['nip']],
                [
                    'user_id'       => $user->id,
                    'nip'           => $guru['nip'],
                    'nama_lengkap'  => $guru['nama_lengkap'],
                    'jenis_kelamin' => $guru['jenis_kelamin'],
                    'no_telepon'    => $guru['no_telepon'],
                ]
            );
        }
    }
}