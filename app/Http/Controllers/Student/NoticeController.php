<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    /**
     * List notices that are global or for the student's enrolled subjects.
     */
    public function index()
    {
        $student = Auth::user();
        $subjectIds = $student->studentSubjects()->pluck('subjects.id');

        $notices = Notice::where(function ($query) use ($subjectIds) {
                $query->whereNull('subject_id')
                      ->orWhereIn('subject_id', $subjectIds);
            })
            ->with(['subject', 'postedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('student.notices.index', compact('notices'));
    }
}
