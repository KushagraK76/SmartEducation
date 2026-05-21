<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\OnlineClass;
use App\Models\Quiz;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the student dashboard.
     */
    public function index()
    {
        $student = Auth::user();
        $subjectIds = $student->studentSubjects()->pluck('subjects.id');

        // Completed quizzes (attempts)
        $quizzesCompleted = $student->quizAttempts()->count();

        // Attempted quiz IDs
        $attemptedQuizIds = $student->quizAttempts()->pluck('quiz_id')->toArray();

        // Pending quizzes count & list
        $pendingQuizzesQuery = Quiz::whereIn('subject_id', $subjectIds)
            ->whereNotIn('id', $attemptedQuizIds)
            ->where(function ($query) {
                $query->whereNull('deadline')
                      ->orWhere('deadline', '>', now());
            });

        $quizzesPending = $pendingQuizzesQuery->count();
        $pendingQuizzesList = $pendingQuizzesQuery->with(['subject', 'educator'])->latest()->take(5)->get();

        // Upcoming classes count & list
        $upcomingClassesQuery = OnlineClass::whereIn('subject_id', $subjectIds)
            ->where('scheduled_at', '>', now());

        $upcomingClassesCount = $upcomingClassesQuery->count();
        $upcomingClassesList = $upcomingClassesQuery->with(['subject', 'educator'])
            ->orderBy('scheduled_at', 'asc')
            ->take(5)
            ->get();

        // Calculate average score percentage
        $attempts = $student->quizAttempts()->with('quiz.questions')->get();
        $totalScores = 0;
        $totalPossible = 0;

        foreach ($attempts as $attempt) {
            $totalScores += $attempt->score;
            if ($attempt->quiz) {
                $totalPossible += $attempt->quiz->questions->sum('marks');
            }
        }

        $averageScore = 0;
        if ($totalPossible > 0) {
            $averageScore = round(($totalScores / $totalPossible) * 100);
        }

        // Recent notices (global or for student's subjects)
        $notices = Notice::where(function ($query) use ($subjectIds) {
                $query->whereNull('subject_id')
                      ->orWhereIn('subject_id', $subjectIds);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'quizzesCompleted',
            'quizzesPending',
            'pendingQuizzesList',
            'upcomingClassesCount',
            'upcomingClassesList',
            'averageScore',
            'notices'
        ));
    }
}
