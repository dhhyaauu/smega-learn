<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class DataSiswaController extends Controller
{
    public function index(Request $request)
    {
        $kelas = $request->query('kelas', '');
        $jurusan = $request->query('jurusan', '');
        $cari = trim($request->query('cari', ''));

        $query = Student::query();

        if ($kelas !== '') {
            $query->where('kelas', $kelas);
        }

        if ($jurusan !== '') {
            $query->where('jurusan', $jurusan);
        }

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                    ->orWhere('nis', 'like', "%{$cari}%");
            });
        }

        $totalSiswa = (clone $query)->count();

        $totalKelas = (clone $query)
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->count('kelas');

        $totalJurusan = (clone $query)
            ->whereNotNull('jurusan')
            ->where('jurusan', '!=', '')
            ->distinct()
            ->count('jurusan');

        $daftarKelas = Student::query()
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $daftarJurusan = Student::query()
            ->whereNotNull('jurusan')
            ->where('jurusan', '!=', '')
            ->distinct()
            ->orderBy('jurusan')
            ->pluck('jurusan');

        $siswa = $query
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        return view('bk.data-siswa', compact(
            'siswa',
            'totalSiswa',
            'totalKelas',
            'totalJurusan',
            'daftarKelas',
            'daftarJurusan',
            'kelas',
            'jurusan',
            'cari'
        ));
    }
}
