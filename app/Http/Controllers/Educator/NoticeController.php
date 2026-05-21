<?php

namespace App\Http\Controllers\Educator;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\User;
use App\Notifications\NewNotice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    /**
     * List all notices posted by this educator.
     */
    public function index()
    {
        $notices = Notice::where('posted_by', Auth::id())
            ->with('subject')
            ->latest()
            ->paginate(10);

        return view('educator.notices.index', compact('notices'));
    }

    /**
     * Show the form for creating a new notice.
     */
    public function create()
    {
        $subjects = Auth::user()->educatorSubjects;

        return view('educator.notices.create', compact('subjects'));
    }

    /**
     * Store a new notice and notify relevant students.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'message'    => 'required|string',
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        $notice = Notice::create([
            'title'      => $validated['title'],
            'message'    => $validated['message'],
            'subject_id' => $validated['subject_id'] ?? null,
            'posted_by'  => Auth::id(),
        ]);

        // Determine which students to notify
        if ($notice->subject_id) {
            // Notify only students enrolled in the specific subject
            $students = User::where('role', 'student')
                ->whereHas('studentSubjects', function ($query) use ($notice) {
                    $query->where('subjects.id', $notice->subject_id);
                })
                ->get();
        } else {
            // Global notice — notify all students
            $students = User::where('role', 'student')->get();
        }

        foreach ($students as $student) {
            $student->notify(new NewNotice($notice));
        }

        return redirect()->route('educator.notices.index')
            ->with('success', 'Notice posted successfully and students have been notified.');
    }

    /**
     * Delete a notice.
     */
    public function destroy(Notice $notice)
    {
        abort_unless($notice->posted_by === Auth::id(), 403, 'Unauthorized access.');

        $notice->delete();

        return redirect()->route('educator.notices.index')
            ->with('success', 'Notice deleted successfully.');
    }
}
