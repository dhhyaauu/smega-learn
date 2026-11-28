<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\StudentsImport;
use App\Imports\GuruBKImport;
use App\Models\AuditLog;
use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class MasterDataController extends Controller
{
    public function index(Request $request)
    {
        $totalSiswa = Student::count();

        $query = Student::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                    ->orWhere('nis', 'like', '%' . $request->search . '%')
                    ->orWhere('nisn', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        $students = $query->with('user')
            ->orderBy('kelas')
            ->orderBy('nama_lengkap')
            ->paginate(20)
            ->withQueryString();

        $kelasList = Student::distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view(
            'admin.master-data.index',
            compact('totalSiswa', 'students', 'kelasList')
        );
    }

    
public function importExcel(Request $request)
{
    set_time_limit(600);
    ini_set('memory_limit', '512M');

    $request->validate([
        'file' => 'required|file|mimes:xlsx,xls|max:20480',
    ]);

    try {
        $import = new StudentsImport();

        Excel::import($import, $request->file('file'));

        $message = "Impor selesai. Berhasil: {$import->importedCount}, dilewati: {$import->skippedCount}.";

        AuditLog::record('import', 'Admin mengimport data siswa: ' . $import->importedCount . ' berhasil, ' . $import->skippedCount . ' dilewati', 'Student');

        Log::info('Hasil impor siswa', [
            'imported' => $import->importedCount,
            'skipped' => $import->skippedCount,
            'errors' => $import->errors()->all(),
        ]);

        $redirect = redirect()
            ->route('admin.master-data')
            ->with('success', $message);

        if ($import->errors()->isNotEmpty()) {
            $redirect->with(
                'import_errors',
                array_slice($import->errors()->all(), 0, 20)
            );
        }

        return $redirect;

    } catch (\Throwable $e) {
        Log::error('Import siswa gagal', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return redirect()
            ->route('admin.master-data')
            ->with('error', 'Import gagal: ' . $e->getMessage());
    }
}

    public function destroyStudent(Student $student)
    {
        $student->user()->delete();
        $student->delete();

        return redirect()
            ->route('admin.master-data')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    public function importGuruBK(Request $request)
    {
        $request->validate([
            'file_guru_bk' => 'required|file|mimes:xlsx,xls|max:20480',
        ]);

        try {
            $import = new GuruBKImport();

            Excel::import(
                $import,
                $request->file('file_guru_bk')
            );

            $message = "Import guru BK selesai. Berhasil: {$import->importedCount}, dilewati: {$import->skippedCount}.";

            AuditLog::record('import', 'Admin mengimport data guru BK: ' . $import->importedCount . ' berhasil', 'Teacher');

            return redirect()
                ->route('admin.users')
                ->with('success', $message);

        } catch (\Throwable $e) {
            Log::error('Import guru BK gagal', [
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.users')
                ->with(
                    'error',
                    'Import gagal. Periksa format Excel dan log aplikasi.'
                );
        }
    }
}
?>