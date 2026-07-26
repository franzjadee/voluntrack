<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    // Display all announcements and the form
    public function index()
    {
        $announcements = Announcement::where('active', 1)
                                     ->orderBy('created_at', 'desc')
                                     ->get();
    
        return view('admin_view.announcement', compact('announcements'));
    }

        public function userIndex()
    {
        $announcements = Announcement::where('active', 1)
                                    ->orderBy('created_at', 'desc')
                                    ->orderBy('id', 'desc') // ensures consistent ordering
                                    ->take(5)
                                    ->get();

        return view('user_view.announcement', compact('announcements'));
    }


    // Store new announcement
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Announcement::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('admin_announcement')->with('success', 'Announcement posted!');
    }

    
    public function show($id)
    {
    $announcement = Announcement::findOrFail($id); // 404 if not found
    return view('announcement_show', compact('announcement'));
    }

    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        return view('admin_view.announcement_edit', compact('announcement'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $announcement = Announcement::findOrFail($id);
        $announcement->title = $request->title;
        $announcement->content = $request->content;
        $announcement->save();

        return redirect()->route('admin_announcement')->with('success', 'Announcement updated successfully!');
    }

    public function archive($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->active = false; // mark as archived
        $announcement->save();

        return redirect()->route('admin_announcement')->with('success', 'Announcement archived!');
    }
    
    public function archived()
{
    $announcements = Announcement::where('active', false)
                                 ->orderBy('created_at', 'desc')
                                 ->get();

    return view('admin_view.announcement_archived', compact('announcements'));
}

}
