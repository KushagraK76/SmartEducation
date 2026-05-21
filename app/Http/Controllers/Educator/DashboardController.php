<?php

namespace App\Http\Controllers\Educator;

use App\Http\Controllers\Controller;
use App\Models\Doubt;
use App\Models\Notice;
use App\Models\OnlineClass;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the educator dashboard with key metrics.
     */
    public function index()
    {
        $educator = Auth::user();
        $subjectIds = $educator->educatorSubjects()->pluck('subjects.id');

        // Count unique students enrolled in the educator's subjects
        $totalStudents = User::where('role', 'student')
            ->whereHas('studentSubjects', function ($query) use ($subjectIds) {
                $query->whereIn('subjects.id', $subjectIds);
            })
            ->distinct()
            ->count();

        // Count educator's quizzes
        $totalQuizzes = Quiz::where('educator_id', $educator->id)->count();

        // Count educator's online classes
        $totalClasses = OnlineClass::where('educator_id', $educator->id)->count();

        // Count pending doubts in educator's subjects
        $pendingDoubts = Doubt::whereIn('subject_id', $subjectIds)
            ->where('status', 'pending')
            ->count();

        // Latest 5 quizzes by this educator
        $recentQuizzes = Quiz::where('educator_id', $educator->id)
            ->with('subject')
            ->withCount(['attempts', 'questions'])
            ->latest()
            ->take(5)
            ->get();

        // Next 5 upcoming classes
        $upcomingClasses = OnlineClass::where('educator_id', $educator->id)
            ->where('scheduled_at', '>', now())
            ->with('subject')
            ->orderBy('scheduled_at', 'asc')
            ->take(5)
            ->get();

        // Recent notices (global or for educator's subjects)
        $notices = Notice::where(function ($query) use ($subjectIds) {
                $query->whereNull('subject_id')
                      ->orWhereIn('subject_id', $subjectIds);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('educator.dashboard', compact(
            'totalStudents',
            'totalQuizzes',
            'totalClasses',
            'pendingDoubts',
            'recentQuizzes',
            'upcomingClasses',
            'notices'
        ));
    }
}
