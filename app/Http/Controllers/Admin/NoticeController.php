<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\User;
use App\Notifications\NewNotice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    /**
     * List all notices created by the administrator.
     */
    public function index()
    {
        $notices = Notice::where('posted_by', Auth::id())
            ->latest()
            ->paginate(10);

        return view('admin.notices.index', compact('notices'));
    }

    /**
     * Show the form for creating a new general announcement.
     */
    public function create()
    {
        return view('admin.notices.create');
    }

    /**
     * Store a new notice and notify all students and educators.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $notice = Notice::create([
            'title'      => $validated['title'],
            'message'    => $validated['message'],
            'subject_id' => null, // Admin notices are global
            'posted_by'  => Auth::id(),
        ]);

        // Notify all students and educators
        $recipients = User::whereIn('role', ['student', 'educator'])->get();
        
        foreach ($recipients as $recipient) {
            $recipient->notify(new NewNotice($notice));
        }

        return redirect()->route('admin.notices.index')
            ->with('success', 'Announcement published successfully! All students and educators have been notified.');
    }

    /**
     * Delete an announcement.
     */
    public function destroy(Notice $notice)
    {
        // Prevent deleting other users' notices unless they are also null/admin
        abort_unless($notice->posted_by === Auth::id(), 403, 'Unauthorized action.');

        $notice->delete();

        return redirect()->route('admin.notices.index')
            ->with('success', 'Announcement removed successfully.');
    }
}
