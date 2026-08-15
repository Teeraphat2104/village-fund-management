<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('poster')
            ->latest()
            ->paginate(20);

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
            'is_active' => 'boolean',
        ]);

        $announcement = Announcement::create([
            'title' => $request->title,
            'content' => $request->content,
            'posted_by' => auth()->id(),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($announcement->is_active) {
            User::where('role', 'member')->where('status', 'active')->each(function ($user) use ($announcement) {
                $user->notifications()->create([
                    'title' => 'ประกาศใหม่: '.$announcement->title,
                    'message' => $announcement->content,
                    'type' => 'announcement',
                ]);
            });
        }

        return redirect()->route('admin.announcements.index')
            ->with('success', 'สร้างประกาศสำเร็จ');
    }

    public function show(Announcement $announcement)
    {
        $announcement->load('poster');

        return view('admin.announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $announcement->update([
            'title' => $request->title,
            'content' => $request->content,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'อัปเดตประกาศสำเร็จ');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'ลบประกาศสำเร็จ');
    }
}
