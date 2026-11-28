<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class StudentsImport implements ToModel, WithHeadingRow, SkipsOnError, WithBatchInserts, WithChunkReading
{
    use SkipsErrors;

    public int $importedCount = 0;
    public int $skippedCount  = 0;

    public function batchSize(): int
    {
        return 100;
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function model(array $row): \Illuminate\Database\Eloquent\Model|array|null
    {
        // Normalisasi keys - handle berbagai format header
        $normalized = [];
        foreach ($row as $key => $value) {
            // Convert ke lowercase, replace spasi/titik jadi underscore
            $cleanKey = strtolower(str_replace([' ', '.'], '_', trim($key)));
            $normalized[$cleanKey] = $value;
        }

        // Ambil data dari normalized array
        $nis = $normalized['nis'] ?? null;
        $email = $normalized['email'] ?? null;

        // Skip baris kosong
        if (empty($nis) || empty($email)) {
            return null;
        }

        // Ambil no telepon dengan berbagai kemungkinan key
        $noTelepon = $normalized['no__telepon'] 
            ?? $normalized['no_telepon'] 
            ?? $normalized['notelepon']
            ?? null;

        // Skip duplikat
        if (User::where('email', $email)->exists()) {
            $this->skippedCount++;
            return null;
        }
        if (Student::where('nis', (string) $nis)->exists()) {
            $this->skippedCount++;
            return null;
        }

        // Buat akun user - password = NIS (auto-hashed by model)
        $user = User::create([
            'name'      => $normalized['nama_lengkap'] ?? '',
            'email'     => $email,
            'password'  => (string) $nis,
            'role'      => 'siswa',
            'is_active' => true,
        ]);

        $this->importedCount++;

        return new Student([
            'user_id'       => $user->id,
            'nis'           => (string) $nis,
            'nisn'          => (string) ($normalized['nisn'] ?? ''),
            'nama_lengkap'  => $normalized['nama_lengkap'] ?? '',
            'jenis_kelamin' => $normalized['jenis_kelamin'] ?? '',
            'tingkat'       => $normalized['tingkat'] ?? '',
            'jurusan'       => $normalized['jurusan'] ?? '',
            'kelas'         => $normalized['kelas'] ?? '',
            'no_telepon'    => $noTelepon ? (string) $noTelepon : null,
        ]);
    }
}