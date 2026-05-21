<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    /**
     * Show progress analytics with chart data.
     */
    public function index()
    {
        $student = Auth::user();
        $subjectIds = $student->studentSubjects()->pluck('subjects.id');

        // All quiz attempts by this student
        $attempts = QuizAttempt::where('student_id', $student->id)
            ->with(['quiz.subject'])
            ->orderBy('created_at', 'asc')
            ->get();

        // --- Scores Over Time (line chart) ---
        $scoresOverTime = $attempts->map(function ($attempt) {
            $percentage = $attempt->total_marks > 0
                ? round(($attempt->score / $attempt->total_marks) * 100, 1)
                : 0;

            return [
                'date'       => $attempt->created_at->format('Y-m-d'),
                'score'      => $percentage,
                'quiz_title' => $attempt->quiz->title,
            ];
        })->values()->toArray();

        // --- Subject Averages (bar chart) ---
        $subjectAverages = $attempts
            ->groupBy(function ($attempt) {
                return $attempt->quiz->subject->name ?? 'Unknown';
            })
            ->map(function ($group, $subjectName) {
                $averagePercentage = $group->avg(function ($attempt) {
                    return $attempt->total_marks > 0
                        ? ($attempt->score / $attempt->total_marks) * 100
                        : 0;
                });

                return [
                    'subject' => $subjectName,
                    'average' => round($averagePercentage, 1),
                ];
            })
            ->values()
            ->toArray();

        // --- Attempted vs Pending (pie chart) ---
        $totalQuizzes = Quiz::whereIn('subject_id', $subjectIds)->count();
        $attemptedCount = $attempts->unique('quiz_id')->count();
        $pendingCount = max(0, $totalQuizzes - $attemptedCount);

        $attemptedVsPending = [
            'attempted' => $attemptedCount,
            'pending'   => $pendingCount,
        ];

        // --- Overall Stats ---
        $allPercentages = $attempts->map(function ($attempt) {
            return $attempt->total_marks > 0
                ? round(($attempt->score / $attempt->total_marks) * 100, 1)
                : 0;
        });

        $stats = [
            'bestScore'      => $allPercentages->isNotEmpty() ? $allPercentages->max() : 0,
            'averageScore'   => $allPercentages->isNotEmpty() ? round($allPercentages->avg(), 1) : 0,
            'totalAttempted' => $attemptedCount,
        ];

        $subjects = $student->studentSubjects;

        return view('student.progress', [
            'subjects'          => $subjects,
            'scoresOverTime'    => json_encode($scoresOverTime),
            'subjectAverages'   => json_encode($subjectAverages),
            'attemptedVsPending'=> json_encode($attemptedVsPending),
            'stats'             => $stats,
        ]);
    }
}
