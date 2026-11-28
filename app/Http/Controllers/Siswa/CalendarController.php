<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\SchoolCalendar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    /**
     * Kalender sekolah (hanya lihat) untuk siswa.
     * Bulan bisa diganti lewat ?bulan=11&tahun=2026
     */
    public function index(Request $request)
    {
        $year  = (int) $request->query('tahun', now()->year);
        $month = (int) $request->query('bulan', now()->month);

        if ($month < 1 || $month > 12)   $month = now()->month;
        if ($year < 2000 || $year > 2100) $year = now()->year;

        $first = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $last  = $first->copy()->endOfMonth();

        $angkatan = Auth::user()->student?->angkatan;

        $events = SchoolCalendar::whereBetween('tanggal', [$first->toDateString(), $last->toDateString()])
            ->orderBy('tanggal')
            ->get()
            // Event hanya ditampilkan kalau berlaku untuk angkatan siswa ini
            ->filter(fn($e) => $e->appliesTo($angkatan))
            ->values();

        // Kelompokkan per tanggal supaya gampang dicek di tiap kotak kalender
        $eventsByDate = $events->groupBy(fn($e) => $e->tanggal->format('Y-m-d'));

        $prev = $first->copy()->subMonth();
        $next = $first->copy()->addMonth();

        return view('siswa.kalender', compact('first', 'events', 'eventsByDate', 'prev', 'next'));
    }
}