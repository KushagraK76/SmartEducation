<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Doubt;
use App\Models\User;
use App\Notifications\DoubtReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoubtController extends Controller
{
    /**
     * List the student's own doubts, filterable by subject.
     */
    public function index(Request $request)
    {
        $student = Auth::user();

        $doubts = Doubt::where('student_id', $student->id)
            ->with(['subject'])
            ->when($request->query('subject_id'), function ($query, $subjectId) {
                $query->where('subject_id', $subjectId);
            })
            ->latest()
            ->paginate(15);

        $subjects = $student->studentSubjects;

        return view('student.doubts.index', compact('doubts', 'subjects'));
    }

    /**
     * Show form to create a new doubt.
     */
    public function create()
    {
        $subjects = Auth::user()->studentSubjects;

        return view('student.doubts.create', compact('subjects'));
    }

    /**
     * Store a new doubt.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'question'   => 'required|string',
            'attachment' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf',
        ]);

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('doubts', 'public');
        }

        $doubt = Doubt::create([
            'student_id'  => Auth::id(),
            'subject_id'  => $validated['subject_id'],
            'question'    => $validated['question'],
            'attachment'   => $attachmentPath,
            'status'      => 'pending',
        ]);

        // Notify all educators who teach this subject
        $educators = User::where('role', 'educator')
            ->whereHas('educatorSubjects', function ($query) use ($validated) {
                $query->where('subjects.id', $validated['subject_id']);
            })
            ->get();

        foreach ($educators as $educator) {
            $educator->notify(new DoubtReceived($doubt));
        }

        return redirect()->route('student.doubts.index')
            ->with('success', 'Your doubt has been submitted. Educators have been notified.');
    }

    /**
     * Show a specific doubt with its replies.
     */
    public function show(Doubt $doubt)
    {
        abort_unless($doubt->student_id === Auth::id(), 403, 'Unauthorized access.');

        $doubt->load([
            'subject',
            'replies' => function ($query) {
                $query->with('educator')->oldest();
            },
        ]);

        return view('student.doubts.show', compact('doubt'));
    }
}
