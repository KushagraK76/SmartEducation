<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\OnlineClass;
use Illuminate\Support\Facades\Auth;

class OnlineClassController extends Controller
{
    /**
     * List online classes for the student's enrolled subjects,
     * separated into upcoming and past.
     */
    public function index()
    {
        $student = Auth::user();
        $subjectIds = $student->studentSubjects()->pluck('subjects.id');

        $upcomingClasses = OnlineClass::whereIn('subject_id', $subjectIds)
            ->where('scheduled_at', '>', now())
            ->with(['subject', 'educator'])
            ->orderBy('scheduled_at', 'asc')
            ->get();

        $pastClasses = OnlineClass::whereIn('subject_id', $subjectIds)
            ->where('scheduled_at', '<=', now())
            ->with(['subject', 'educator'])
            ->orderBy('scheduled_at', 'desc')
            ->get();

        $classes = $upcomingClasses->merge($pastClasses);
        return view('student.classes.index', compact('classes', 'upcomingClasses', 'pastClasses'));
    }
}
