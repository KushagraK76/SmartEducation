<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard with overview stats and user list.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // General stats
        $totalEducators = User::where('role', 'educator')->count();
        $totalStudents = User::where('role', 'student')->count();
        $totalQuizzes = Quiz::count();
        $totalNotices = Notice::count();

        // Get educators list
        $educators = User::where('role', 'educator')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->with('educatorSubjects')
            ->latest()
            ->paginate(10, ['*'], 'educators_page')
            ->appends($request->all());

        // Get students list
        $students = User::where('role', 'student')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->with('studentSubjects')
            ->latest()
            ->paginate(10, ['*'], 'students_page')
            ->appends($request->all());

        return view('admin.dashboard', compact(
            'totalEducators',
            'totalStudents',
            'totalQuizzes',
            'totalNotices',
            'educators',
            'students',
            'search'
        ));
    }

    /**
     * Remove a user (student or educator) from the system.
     */
    public function destroyUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Self-destruction is not permitted. You cannot delete your own administrative account.');
        }

        // Save name for feedback
        $userName = $user->name;
        $userRole = ucfirst($user->role);

        // Delete user (cascading takes care of related details in db)
        $user->delete();

        return redirect()->back()->with('success', "{$userRole} '{$userName}' has been successfully removed from the platform.");
    }
}
