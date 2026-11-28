<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolCalendar;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SchoolCalendarController extends Controller
{
    /** Batas rentang tanggal sekali input (hari), supaya tidak tidak sengaja bikin ratusan event. */
    private const MAX_RENTANG_HARI = 92;

    public function index()
    {
        $events = SchoolCalendar::orderBy('tanggal')->paginate(20);
        return view('admin.calendar.index', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'         => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal',
            'keterangan'      => 'required|string|max:255',
            'jenis'           => 'required|in:libur,kegiatan,ujian,daring',
            'tingkat'         => 'required_if:jenis,daring|nullable|array',
            'tingkat.*'       => 'in:10,11,12',
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'tingkat.required_if'            => 'Pilih minimal satu angkatan untuk event daring.',
            'tingkat.*.in'                   => 'Angkatan harus 10, 11, atau 12.',
        ]);

        $start = Carbon::parse($request->tanggal)->startOfDay();
        $end   = $request->filled('tanggal_selesai')
            ? Carbon::parse($request->tanggal_selesai)->startOfDay()
            : $start->copy();

        if ($start->diffInDays($end) > self::MAX_RENTANG_HARI) {
            return back()->withInput()->withErrors([
                'tanggal_selesai' => 'Rentang tanggal maksimal ' . self::MAX_RENTANG_HARI . ' hari sekali input.',
            ]);
        }

        // Angkatan yang terkena (berlaku untuk semua jenis event).
        // Kosong atau dicentang semua (untuk selain daring) = semua angkatan -> disimpan null.
        $target = array_values(array_unique($request->input('tingkat', [])));
        if ($request->jenis !== 'daring' && (count($target) === 0 || count($target) === 3)) {
            $target = null;
        }

        // Sabtu & Minggu hanya dilewati untuk rentang (kalau 1 tanggal, dianggap sengaja dipilih admin)
        $lewatiAkhirPekan = $end->gt($start) && $request->boolean('lewati_akhir_pekan');

        $ditambah = 0; $sudahAda = 0; $dilewati = 0;

        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            if ($lewatiAkhirPekan && $d->isSaturday()) {
                $dilewati++;
                continue;
            }

            // Jangan bikin dobel kalau event yang sama persis sudah ada di tanggal itu
            $ada = SchoolCalendar::whereDate('tanggal', $d->toDateString())
                ->where('jenis', $request->jenis)
                ->where('keterangan', $request->keterangan)
                ->exists();

            if ($ada) {
                $sudahAda++;
                continue;
            }

            SchoolCalendar::create([
                'tanggal'        => $d->toDateString(),
                'keterangan'     => $request->keterangan,
                'jenis'          => $request->jenis,
                'target_tingkat' => $target,
            ]);
            $ditambah++;
        }

        $pesan = $ditambah . ' event berhasil ditambahkan!';
        if ($dilewati) $pesan .= ' (' . $dilewati . ' hari Sabtu dilewati)';
        if ($sudahAda) $pesan .= ' (' . $sudahAda . ' sudah ada, tidak dibuat dobel)';

        return redirect()->route('admin.calendar')->with('success', $pesan);
    }

    public function destroy(SchoolCalendar $calendar)
    {
        $calendar->delete();
        return redirect()->route('admin.calendar')->with('success', 'Event berhasil dihapus.');
    }
}