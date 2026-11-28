<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nis',
        'nisn',
        'nama_lengkap',
        'jenis_kelamin',
        'tingkat',
        'jurusan',
        'kelas',
        'no_telepon',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function todayAttendance()
    {
        return $this->hasOne(Attendance::class)
            ->whereDate('attendance_date', today());
    }

    /**
     * Angkatan siswa dalam bentuk "10", "11", atau "12" (null kalau tidak dikenali).
     * Dibaca dari kolom `tingkat`, lalu `kelas` sebagai cadangan.
     * Format yang dikenali: "10", "10 AKL 1", "10AKL1", "X", "XI TKJ 2", "XII".
     */
    public function getAngkatanAttribute(): ?string
    {
        $romawi = ['X' => '10', 'XI' => '11', 'XII' => '12'];

        foreach ([$this->tingkat, $this->kelas] as $raw) {
            $raw = strtoupper(trim((string) $raw));

            if ($raw === '') {
                continue;
            }

            if (preg_match('/^(10|11|12)(?!\d)/', $raw, $m)) {
                return $m[1];
            }

            if (preg_match('/^(XII|XI|X)(?![A-Z])/', $raw, $m)) {
                return $romawi[$m[1]];
            }
        }

        return null;
    }

    /**
     * Jumlah hari Alfa siswa ini.
     *
     * Alfa = hari kerja yang sudah lewat di mana siswa TIDAK absen masuk, TIDAK absen pulang,
     * dan tidak izin/sakit. Aturannya sama persis dengan tanda "A" di halaman Riwayat:
     *  - Sabtu dan tanggal berjenis "libur" di Kalender Sekolah tidak dihitung.
     *  - Izin/sakit (disetujui maupun masih menunggu) tidak dihitung.
     *  - Siswa yang hanya absen pulang (tanpa absen masuk) tidak dihitung Alfa.
     *  - Hari ini belum dihitung (sama seperti Riwayat), baru kehitung besok.
     *
     * @param Carbon|null $mulai  Awal periode. Default: hari pertama sistem dipakai, yaitu tanggal absen
     *                            paling awal yang pernah tercatat di database (dari siswa mana pun).
     *                            Mau per bulan? hitungAlpha(now()->startOfMonth())
     */
    public function hitungAlpha(?Carbon $mulai = null): int
    {
        // Default: dari hari pertama sistem dipakai. Dipakai tanggal absen paling awal di seluruh tabel
        // (bukan milik siswa ini saja), supaya hari-hari awal yang dilewatkan siswa juga kehitung Alfa.
        if ($mulai === null) {
            $pertama = Attendance::min('attendance_date');
            $mulai   = $pertama ? Carbon::parse($pertama) : today();
        }

        $mulai  = $mulai->copy()->startOfDay();
        $sampai = today()->subDay();   // kemarin; hari ini belum dihitung

        if ($mulai->gt($sampai)) {
            return 0;
        }

        $dari = $mulai->toDateString();
        $ke   = $sampai->toDateString();

        // Data absen per tanggal
        $absen = $this->attendances()
            ->whereBetween('attendance_date', [$dari, $ke])
            ->get(['attendance_date', 'check_in_at', 'check_out_at', 'check_in_status'])
            ->mapWithKeys(fn($a) => [
                $a->attendance_date->format('Y-m-d') => [
                    'masuk'  => (bool) $a->check_in_at,
                    'pulang' => (bool) $a->check_out_at,
                    'status' => $a->check_in_status,
                ],
            ])
            ->all();

        // Tanggal libur dari Kalender Sekolah
        $angkatan = $this->angkatan;
        $libur = SchoolCalendar::where('jenis', 'libur')
            ->whereBetween('tanggal', [$dari, $ke])
            ->get()
            ->filter(fn($e) => $e->appliesTo($angkatan))   // libur khusus angkatan lain tidak dihitung
            ->map(fn($e) => $e->tanggal->format('Y-m-d'))
            ->all();

        // Pengajuan izin/sakit yang mencakup periode ini (disetujui atau menunggu)
        $izin = LeaveRequest::where('student_id', $this->id)
            ->whereIn('status', ['disetujui', 'menunggu'])
            ->where('tanggal_mulai', '<=', $ke)
            ->where('tanggal_selesai', '>=', $dari)
            ->get()
            ->map(fn($l) => [
                Carbon::parse($l->tanggal_mulai)->toDateString(),
                Carbon::parse($l->tanggal_selesai)->toDateString(),
            ])
            ->all();

        return static::hitungHariAlpha($dari, $ke, $absen, $libur, $izin);
    }

    /**
     * Inti hitungan Alfa (murni, tanpa database).
     *
     * @param array<string,array{masuk:bool,pulang:bool,status:?string}> $absen  data absen per tanggal "Y-m-d"
     * @param string[]                                                  $libur  daftar tanggal libur "Y-m-d"
     * @param array<int,array{0:string,1:string}>                       $izin   daftar rentang [mulai, selesai]
     */
    public static function hitungHariAlpha(string $mulai, string $sampai, array $absen, array $libur, array $izin): int
    {
        $libur  = array_flip($libur);
        $alpha  = 0;
        $akhir  = new \DateTimeImmutable($sampai);

        for ($d = new \DateTimeImmutable($mulai); $d <= $akhir; $d = $d->modify('+1 day')) {
            $tgl = $d->format('Y-m-d');

            // Sabtu (6) atau libur kalender: bukan hari sekolah
            if ((int) $d->format('N') === 6 || isset($libur[$tgl])) {
                continue;
            }

            $a = $absen[$tgl] ?? null;
            if ($a) {
                // Hadir (tepat waktu / terlambat)
                if ($a['masuk'] && in_array($a['status'], ['tepat_waktu', 'terlambat'], true)) continue;
                // Izin / sakit tercatat
                if (in_array($a['status'], ['izin', 'sakit'], true)) continue;
                // Hanya absen pulang (tidak absen masuk): bukan Alfa
                if ($a['pulang'] && !$a['masuk']) continue;
            }

            // Ada pengajuan izin/sakit yang mencakup tanggal ini
            foreach ($izin as [$dari, $ke]) {
                if ($tgl >= $dari && $tgl <= $ke) continue 2;
            }

            $alpha++;
        }

        return $alpha;
    }
}