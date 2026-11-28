<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SchoolSettingController;
use App\Http\Controllers\Admin\LeaveRequestController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\AttendanceController;
use App\Http\Controllers\Siswa\CalendarController;
use App\Http\Controllers\GuruBK\DashboardController as GuruBKDashboardController;
use App\Http\Controllers\AttendancePhotoController;
use App\Http\Controllers\BK\KehadiranController;


// Landing page
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/pengumuman/{id}', [LandingController::class, 'showPengumuman'])->name('pengumuman.show');

// Halaman Panduan Penggunaan (publik)
Route::get('/panduan', [LandingController::class, 'panduan'])->name('panduan');


// ============================================
// ROUTE ADMIN
// ============================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');

        Route::get('/master-data', [
            MasterDataController::class,
            'index'
        ])->name('master-data');

        Route::get('/users', [
            \App\Http\Controllers\Admin\UserController::class,
            'index'
        ])->name('users');

        Route::post('/users', [
            \App\Http\Controllers\Admin\UserController::class,
            'store'
        ])->name('users.store');

        Route::patch('/users/{user}/toggle', [
            \App\Http\Controllers\Admin\UserController::class,
            'toggleActive'
        ])->name('users.toggle');

        Route::delete('/users/{user}', [
            \App\Http\Controllers\Admin\UserController::class,
            'destroy'
        ])->name('users.destroy');

        Route::get('/calendar', [
            \App\Http\Controllers\Admin\SchoolCalendarController::class,
            'index'
        ])->name('calendar');

        Route::post('/calendar', [
            \App\Http\Controllers\Admin\SchoolCalendarController::class,
            'store'
        ])->name('calendar.store');

        Route::delete('/calendar/{calendar}', [
            \App\Http\Controllers\Admin\SchoolCalendarController::class,
            'destroy'
        ])->name('calendar.destroy');

        // Import data siswa
        Route::post('/import-excel', [
            MasterDataController::class,
            'importExcel'
        ])->name('import-excel');

        Route::get('/import-excel', function () {
            return redirect()->route('admin.master-data');
        })->name('import-excel.get');

        // Import data guru BK
        Route::post('/import-guru-bk', [
            MasterDataController::class,
            'importGuruBK'
        ])->name('import-guru-bk');

        // Hapus data siswa
        Route::delete('/students/{student}', [
            MasterDataController::class,
            'destroyStudent'
        ])->name('students.destroy');

        // Pengaturan sekolah
        Route::get('/settings', [
            SchoolSettingController::class,
            'index'
        ])->name('settings');

        Route::post('/settings/location', [
            SchoolSettingController::class,
            'updateLocation'
        ])->name('settings.location');

        Route::post('/settings/schedule', [
            SchoolSettingController::class,
            'updateSchedule'
        ])->name('settings.schedule');

        // Permintaan izin siswa
        Route::get('/leave-requests', [
            LeaveRequestController::class,
            'index'
        ])->name('leave-requests');

        Route::patch('/leave-requests/{leaveRequest}/approve', [
            LeaveRequestController::class,
            'approve'
        ])->name('leave-requests.approve');

        Route::patch('/leave-requests/{leaveRequest}/reject', [
            LeaveRequestController::class,
            'reject'
        ])->name('leave-requests.reject');

        // Rekap Data & Laporan
        Route::get('/reports', [
            \App\Http\Controllers\Admin\ReportController::class,
            'index'
        ])->name('reports');

        Route::get('/reports/export', [
            \App\Http\Controllers\Admin\ReportController::class,
            'export'
        ])->name('reports.export');

        // Kelola Pengumuman
        Route::resource('announcements', \App\Http\Controllers\Admin\AnnouncementController::class);

        // Kelola Kegiatan
        Route::resource('activities', \App\Http\Controllers\Admin\ActivityController::class)->only(['index', 'store', 'update', 'destroy']);

        // Audit Logs
        Route::get('/audit-logs', [
            \App\Http\Controllers\Admin\AuditLogController::class,
            'index'
        ])->name('audit-logs');
    });

// ============================================
// ROUTE GURU BK
// ============================================
Route::middleware(['auth', 'role:guru_bk'])
    ->prefix('bk')
    ->name('bk.')
    ->group(function () {
        
        Route::get('/dashboard', [
            GuruBKDashboardController::class,
            'index'
        ])->name('dashboard');        
        // Data presensi lengkap dengan filter
        Route::get('/attendance', [
            GuruBKDashboardController::class,
            'attendance'
        ])->name('attendance');
        
        // Detail presensi siswa  
        Route::get('/attendance/{id}', [
            GuruBKDashboardController::class,
            'detail'
        ])->name('attendance.detail');
        
        // Statistik & grafik
        Route::get('/statistics', [
            GuruBKDashboardController::class,
            'statistics'
        ])->name('statistics');
        // Leave Requests Management
        Route::get('/leave-requests', [
            \App\Http\Controllers\GuruBK\LeaveRequestController::class,
            'index'
        ])->name('leave-requests');
        
        Route::post('/leave-requests/{id}/approve', [
            \App\Http\Controllers\GuruBK\LeaveRequestController::class,
            'approve'
        ])->name('leave-requests.approve');
        
        Route::post('/leave-requests/{id}/reject', [
            \App\Http\Controllers\GuruBK\LeaveRequestController::class,
            'reject'
        ])->name('leave-requests.reject');

        Route::get('/kehadiran', [
            \App\Http\Controllers\BK\KehadiranController::class,
            'index'
        ])->name('kehadiran');

        Route::get('/data-siswa', [
            \App\Http\Controllers\BK\DataSiswaController::class,
            'index'
        ])->name('data-siswa');

        Route::get('/riwayat-presensi', [
            \App\Http\Controllers\BK\RiwayatPresensiController::class,
            'index'
        ])->name('riwayat-presensi');

        Route::get('/tren-kehadiran', [
            \App\Http\Controllers\BK\TrenKehadiranController::class,
            'index'
        ])->name('tren-kehadiran');

        Route::get('/tindak-lanjut', [
            \App\Http\Controllers\BK\TindakLanjutController::class,
            'index'
        ])->name('tindak-lanjut');

        Route::post('/tindak-lanjut', [
            \App\Http\Controllers\BK\TindakLanjutController::class,
            'simpanCatatan'
        ])->name('tindak-lanjut.simpan');
     
        Route::put('/tindak-lanjut/{catatan}', [
            \App\Http\Controllers\BK\TindakLanjutController::class,
            'update'
        ])->name('tindak-lanjut.update');

        Route::get('/laporan', [
            \App\Http\Controllers\BK\LaporanController::class,
            'index'
        ])->name('laporan');

    });

// ============================================
// ROUTE SISWA
// ============================================
Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        Route::get('/dashboard', [
            SiswaDashboardController::class,
            'index'
        ])->name('dashboard');

        Route::get('/presensi', [
            AttendanceController::class,
            'index'
        ])->name('presensi.index');

        Route::post('/presensi/checkin', [
            AttendanceController::class,
            'checkIn'
        ])->name('presensi.checkin');

        Route::post('/presensi/checkout', [
            AttendanceController::class,
            'checkOut'
        ])->name('presensi.checkout');

        Route::get('/presensi/status', [
            AttendanceController::class,
            'status'
        ])->name('presensi.status');

        // Halaman Riwayat Absen
        Route::get('/riwayat', [
            AttendanceController::class,
            'history'
        ])->name('riwayat');

        // Halaman Kalender Sekolah (hanya lihat)
        Route::get('/kalender', [
            CalendarController::class,
            'index'
        ])->name('kalender');

        // Halaman Profil Siswa
        Route::get('/profil', [
            SiswaDashboardController::class,
            'profil'
        ])->name('profil');

        // Route Izin/Sakit
        Route::post('/izin', [
            AttendanceController::class,
            'izinStore'
        ])->name('izin.store');

        Route::get('/izin', [
            AttendanceController::class,
            'izinIndex'
        ])->name('izin.index');
    });  

// ============================================
// LOGIN
// ============================================
Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthenticatedSessionController::class,
        'create'
    ])->name('login');

    Route::post('/login', [
        AuthenticatedSessionController::class,
        'store'
    ]);
});


// ============================================
// AUTHENTICATED PHOTO ACCESS
// ============================================
Route::middleware('auth')->get('/attendance/photos/{type}/{filename}', [
    AttendancePhotoController::class,
    'show'
])->name('attendance.photo')->where(['type' => 'check-in|check-out']);
// ============================================
// LOGOUT
// ============================================
Route::middleware('auth')->group(function () {

    Route::post('/logout', [
        AuthenticatedSessionController::class,
        'destroy'
    ])->name('logout');
});

// Logout paksa
Route::get('/logout-paksa', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
});

require __DIR__ . '/auth.php';