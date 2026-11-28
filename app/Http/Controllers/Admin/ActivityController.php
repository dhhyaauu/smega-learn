<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SchoolActivity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = SchoolActivity::orderBy('activity_date', 'desc')->paginate(20);
        return view('admin.activities.index', compact('activities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'activity_date' => 'required|date',
            'start_time'    => 'nullable|date_format:H:i',
            'end_time'      => 'nullable|date_format:H:i',
            'location'      => 'nullable|string|max:255',
            'participants'  => 'nullable|string|max:255',
        ]);

        SchoolActivity::create([
            'title'         => $request->title,
            'description'   => $request->description,
            'activity_date' => $request->activity_date,
            'start_time'    => $request->start_time,
            'end_time'      => $request->end_time,
            'location'      => $request->location,
            'participants'  => $request->participants,
            'is_active'     => $request->has('is_active') ? 1 : 0,
        ]);

        AuditLog::record('create', 'Admin membuat kegiatan: "' . $request->title . '" pada ' . $request->activity_date, 'SchoolActivity');

        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil ditambahkan dan akan muncul di landing page.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'activity_date' => 'required|date',
            'start_time'    => 'nullable|date_format:H:i',
            'end_time'      => 'nullable|date_format:H:i',
            'location'      => 'nullable|string|max:255',
            'participants'  => 'nullable|string|max:255',
        ]);

        $activity = SchoolActivity::findOrFail($id);
        $activity->update([
            'title'         => $request->title,
            'description'   => $request->description,
            'activity_date' => $request->activity_date,
            'start_time'    => $request->start_time,
            'end_time'      => $request->end_time,
            'location'      => $request->location,
            'participants'  => $request->participants,
            'is_active'     => $request->has('is_active') ? 1 : 0,
        ]);

        AuditLog::record('update', 'Admin mengupdate kegiatan: "' . $request->title . '"', 'SchoolActivity', $activity->id);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil diupdate.');
    }

    public function destroy($id)
    {
        SchoolActivity::findOrFail($id)->delete();
        AuditLog::record('delete', 'Admin menghapus kegiatan ID: ' . $id, 'SchoolActivity', $id);
        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }
}
