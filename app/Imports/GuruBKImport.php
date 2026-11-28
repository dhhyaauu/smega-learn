<?php

namespace App\Imports;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;

class GuruBKImport implements ToCollection
{
    public int $importedCount = 0;
    public int $skippedCount = 0;

    public array $skipReasons = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows->skip(1) as $index => $row) {
            $excelRow = $index + 2;

            $nip = trim((string) ($row[1] ?? ''));
            $name = trim((string) ($row[2] ?? ''));
            $gender = trim((string) ($row[3] ?? ''));
            $phone = trim((string) ($row[4] ?? ''));
            $email = strtolower(trim((string) ($row[5] ?? '')));
            $password = trim((string) ($row[7] ?? ''));

            if ($nip === '' && $name === '' && $email === '') {
                continue;
            }

            $reason = null;

            if ($nip === '') {
                $reason = 'NIP kosong';
            } elseif ($name === '') {
                $reason = 'Nama kosong';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $reason = 'Email kosong atau tidak valid';
            } elseif ($password === '') {
                $reason = 'Password default kosong';
            }

            if ($reason !== null) {
                $this->skip($excelRow, $reason);
                continue;
            }

            try {
                $result = DB::transaction(function () use (
                    $nip, $name, $gender, $phone, $email, $password
                ) {
                    if (Teacher::where('nip', $nip)->exists()) {
                        return 'NIP sudah terdaftar';
                    }

                    if (Teacher::where('email', $email)->exists()) {
                        return 'Email sudah terdaftar sebagai guru';
                    }

                    if (User::where('email', $email)->exists()) {
                        return 'Email sudah digunakan akun lain';
                    }

                    $user = User::create([
                        'name' => $name,
                        'email' => $email,
                        'password' => Hash::make($password),
                        'role' => 'guru_bk',
                        'is_active' => true,
                    ]);

                    Teacher::create([
                        'user_id' => $user->id,
                        'nip' => $nip,
                        'name' => $name,
                        'gender' => $gender !== '' ? $gender : null,
                        'phone' => $phone !== '' ? $phone : null,
                        'email' => $email,
                        'status' => 'aktif',
                    ]);

                    return 'imported';
                });

                if ($result === 'imported') {
                    $this->importedCount++;
                } else {
                    $this->skip($excelRow, $result);
                }
            } catch (\Throwable $e) {
                Log::error('Import Guru BK gagal', [
                    'baris_excel' => $excelRow,
                    'nip' => $nip,
                    'email' => $email,
                    'error' => $e->getMessage(),
                ]);

                $this->skip(
                    $excelRow,
                    'Kesalahan database: ' . $e->getMessage()
                );
            }
        }
    }

    private function skip(int $row, string $reason): void
    {
        $this->skippedCount++;

        $this->skipReasons[] = "Baris Excel {$row}: {$reason}";

        Log::warning('Baris import Guru BK dilewati', [
            'baris_excel' => $row,
            'alasan' => $reason,
        ]);
    }
}
