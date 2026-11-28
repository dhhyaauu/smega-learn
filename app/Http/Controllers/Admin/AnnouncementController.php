<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published_date' => 'nullable|date',
        ]);

        Announcement::create([
            'title'          => $request->title,
            'content'        => $request->content,
            'published_date' => $request->published_date ?? now()->toDateString(),
            'is_active'      => $request->has('is_active') ? 1 : 0,
        ]);

        AuditLog::record('create', 'Admin membuat pengumuman: "' . $request->title . '"', 'Announcement');

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dibuat dan akan muncul di landing page.');
    }

    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published_date' => 'nullable|date',
        ]);

        $announcement = Announcement::findOrFail($id);
        $announcement->update([
            'title'          => $request->title,
            'content'        => $request->content,
            'published_date' => $request->published_date ?? now()->toDateString(),
            'is_active'      => $request->has('is_active') ? 1 : 0,
        ]);

        AuditLog::record('update', 'Admin mengupdate pengumuman: "' . $request->title . '"', 'Announcement', $announcement->id);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diupdate');
    }

    public function destroy($id)
    {
        Announcement::findOrFail($id)->delete();
        AuditLog::record('delete', 'Admin menghapus pengumuman ID: ' . $id, 'Announcement', $id);
        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus');
    }
}