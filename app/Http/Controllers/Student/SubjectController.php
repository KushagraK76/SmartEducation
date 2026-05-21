<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    /**
     * Show the subjects selection page for the student.
     */
    public function index()
    {
        $student = Auth::user();
        $subjects = Subject::all();
        $enrolledSubjectIds = $student->studentSubjects()->pluck('subjects.id')->toArray();

        return view('student.subjects.index', compact('subjects', 'enrolledSubjectIds'));
    }

    /**
     * Update the student's selected subjects.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'subjects' => 'required|array',
            'subjects.*' => 'exists:subjects,id',
        ], [
            'subjects.required' => 'Please select at least one subject to proceed.',
        ]);

        $student = Auth::user();
        $student->studentSubjects()->sync($validated['subjects']);

        return redirect()->route('student.subjects.index')
            ->with('success', 'Your subject preferences have been updated successfully!');
    }
}
