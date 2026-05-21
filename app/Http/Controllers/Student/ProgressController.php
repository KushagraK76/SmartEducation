<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    public function index()
{
    $student = Auth::user();
    $subjectIds = $student->studentSubjects()->pluck('subjects.id');

    // All quiz attempts - eager load questions for marks calculation
    $attempts = QuizAttempt::where('student_id', $student->id)
        ->with(['quiz.subject', 'quiz.questions'])
        ->orderBy('created_at', 'asc')
        ->get();

    // --- Line Chart: quiz titles as labels, score % as data ---
    $quizNames = $attempts->map(fn($a) => $a->quiz->title ?? 'Quiz')->values()->toArray();

    $quizScores = $attempts->map(function ($attempt) {
        $total = $attempt->quiz->questions->sum('marks');
        return $total > 0 ? round(($attempt->score / $total) * 100, 1) : 0;
    })->values()->toArray();

    // --- Bar Chart: subject names as labels, averages as data ---
    $grouped = $attempts->groupBy(fn($a) => $a->quiz->subject->name ?? 'Unknown');

    $subjectNames = $grouped->keys()->values()->toArray();

    $subjectAverages = $grouped->map(function ($group) {
        $avg = $group->avg(function ($attempt) {
            $total = $attempt->quiz->questions->sum('marks');
            return $total > 0 ? ($attempt->score / $total) * 100 : 0;
        });
        return round($avg, 1);
    })->values()->toArray();

    // --- Stats ---
    $allPercentages = collect($quizScores);
    $stats = [
        'bestScore'      => $allPercentages->isNotEmpty() ? $allPercentages->max() : 0,
        'averageScore'   => $allPercentages->isNotEmpty() ? round($allPercentages->avg(), 1) : 0,
        'totalAttempted' => $attempts->unique('quiz_id')->count(),
    ];

    return view('student.progress', [
        'subjects'       => $student->studentSubjects,
        'attempts'       => $attempts,
        'quizNames'      => $quizNames,
        'quizScores'     => $quizScores,
        'subjectNames'   => $subjectNames,
        'subjectAverages'=> $subjectAverages,
        'stats'          => $stats,
    ]);
}
    
}
