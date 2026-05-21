<?php

namespace App\Http\Controllers\Educator;

use App\Http\Controllers\Controller;
use App\Models\OnlineClass;
use App\Models\User;
use App\Notifications\ClassScheduled;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnlineClassController extends Controller
{
    /**
     * List all online classes by this educator.
     */
    public function index()
    {
        $classes = OnlineClass::where('educator_id', Auth::id())
            ->with('subject')
            ->orderBy('scheduled_at', 'desc')
            ->get();

        return view('educator.classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new online class.
     */
    public function create()
    {
        $subjects = Auth::user()->educatorSubjects;

        return view('educator.classes.create', compact('subjects'));
    }

    /**
     * Store a newly created online class.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'subject_id'    => 'required|exists:subjects,id',
            'scheduled_at'  => 'required|date|after:now',
            'duration_mins' => 'required|integer|min:1',
            'meeting_link'  => 'required|url|max:500',
            'description'   => 'nullable|string',
        ]);

        $onlineClass = OnlineClass::create([
            'title'         => $validated['title'],
            'subject_id'    => $validated['subject_id'],
            'educator_id'   => Auth::id(),
            'scheduled_at'  => $validated['scheduled_at'],
            'duration_mins' => $validated['duration_mins'],
            'meeting_link'  => $validated['meeting_link'],
            'description'   => $validated['description'] ?? null,
        ]);

        // Notify students enrolled in this subject
        $students = User::where('role', 'student')
            ->whereHas('studentSubjects', function ($query) use ($validated) {
                $query->where('subjects.id', $validated['subject_id']);
            })
            ->get();

        foreach ($students as $student) {
            $student->notify(new ClassScheduled($onlineClass));
        }

        return redirect()->route('educator.classes.index')
            ->with('success', 'Online class scheduled successfully and students have been notified.');
    }

    /**
     * Show the form for editing an online class.
     */
    public function edit(OnlineClass $class)
    {
        abort_unless($class->educator_id === Auth::id(), 403, 'Unauthorized access.');

        $subjects = Auth::user()->educatorSubjects;

        return view('educator.classes.edit', compact('class', 'subjects'));
    }

    /**
     * Update an online class.
     */
    public function update(Request $request, OnlineClass $class)
    {
        abort_unless($class->educator_id === Auth::id(), 403, 'Unauthorized access.');

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'subject_id'    => 'required|exists:subjects,id',
            'scheduled_at'  => 'required|date|after:now',
            'duration_mins' => 'required|integer|min:1',
            'meeting_link'  => 'required|url|max:500',
            'description'   => 'nullable|string',
        ]);

        $class->update([
            'title'         => $validated['title'],
            'subject_id'    => $validated['subject_id'],
            'scheduled_at'  => $validated['scheduled_at'],
            'duration_mins' => $validated['duration_mins'],
            'meeting_link'  => $validated['meeting_link'],
            'description'   => $validated['description'] ?? null,
        ]);

        return redirect()->route('educator.classes.index')
            ->with('success', 'Online class updated successfully.');
    }

    /**
     * Delete an online class.
     */
    public function destroy(OnlineClass $class)
    {
        abort_unless($class->educator_id === Auth::id(), 403, 'Unauthorized access.');

        $class->delete();

        return redirect()->route('educator.classes.index')
            ->with('success', 'Online class deleted successfully.');
    }
}
