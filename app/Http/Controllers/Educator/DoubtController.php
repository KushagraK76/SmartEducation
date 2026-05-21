<?php

namespace App\Http\Controllers\Educator;

use App\Http\Controllers\Controller;
use App\Models\Doubt;
use App\Models\DoubtReply;
use App\Notifications\DoubtAnswered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoubtController extends Controller
{
    /**
     * List doubts for the educator's subjects, filterable by subject_id.
     */
    public function index(Request $request)
    {
        $educator = Auth::user();
        $subjectIds = $educator->educatorSubjects()->pluck('subjects.id');

        $doubts = Doubt::whereIn('subject_id', $subjectIds)
            ->with(['student', 'subject'])
            ->when($request->query('subject_id'), function ($query, $subjectId) {
                $query->where('subject_id', $subjectId);
            })
            ->latest()
            ->paginate(15);

        $subjects = $educator->educatorSubjects;

        return view('educator.doubts.index', compact('doubts', 'subjects'));
    }

    /**
     * Show a specific doubt with its replies.
     */
    public function show(Doubt $doubt)
    {
        $educator = Auth::user();
        $subjectIds = $educator->educatorSubjects()->pluck('subjects.id');

        abort_unless($subjectIds->contains($doubt->subject_id), 403, 'Unauthorized access.');

        $doubt->load([
            'student',
            'subject',
            'replies' => function ($query) {
                $query->with('educator')->oldest();
            },
        ]);

        return view('educator.doubts.show', compact('doubt'));
    }

    /**
     * Reply to a doubt and mark it as resolved.
     */
    public function reply(Request $request, Doubt $doubt)
    {
        $educator = Auth::user();
        $subjectIds = $educator->educatorSubjects()->pluck('subjects.id');

        abort_unless($subjectIds->contains($doubt->subject_id), 403, 'Unauthorized access.');

        $validated = $request->validate([
            'reply' => 'required|string',
        ]);

        DoubtReply::create([
            'doubt_id'    => $doubt->id,
            'educator_id' => $educator->id,
            'reply'       => $validated['reply'],
        ]);

        $doubt->update(['status' => 'resolved']);

        // Notify the student who asked the doubt
        $doubt->student->notify(new DoubtAnswered($doubt));

        return redirect()->back()
            ->with('success', 'Reply posted and doubt marked as resolved.');
    }
}
