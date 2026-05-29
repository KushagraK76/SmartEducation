<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Educator\DashboardController as EducatorDashboardController;
use App\Http\Controllers\Educator\QuizController as EducatorQuizController;
use App\Http\Controllers\Educator\OnlineClassController as EducatorOnlineClassController;
use App\Http\Controllers\Educator\DoubtController as EducatorDoubtController;
use App\Http\Controllers\Educator\NoticeController as EducatorNoticeController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;
use App\Http\Controllers\Student\OnlineClassController as StudentOnlineClassController;
use App\Http\Controllers\Student\DoubtController as StudentDoubtController;
use App\Http\Controllers\Student\ProgressController as StudentProgressController;
use App\Http\Controllers\Student\NoticeController as StudentNoticeController;
use App\Http\Controllers\Student\SubjectController as StudentSubjectController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\NoticeController as AdminNoticeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home / Landing Page
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'educator'
            ? redirect()->route('educator.dashboard')
            : redirect()->route('student.dashboard');
    }
    return view('home');
})->name('home');

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/admin/login', [AdminLoginController::class, 'showForm'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
});

// Authenticated Logout Route
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes Group
Route::middleware(['auth', 'nocache', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');
    Route::resource('/notices', AdminNoticeController::class)->except(['show', 'edit', 'update']);
});

// Educator Routes Group
Route::middleware(['auth', 'nocache', 'role:educator'])->prefix('educator')->name('educator.')->group(function () {
    Route::get('/dashboard', [EducatorDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/quizzes', EducatorQuizController::class);
    Route::resource('/classes', EducatorOnlineClassController::class);
    
    // Doubt management
    Route::get('/doubts', [EducatorDoubtController::class, 'index'])->name('doubts.index');
    Route::get('/doubts/{doubt}', [EducatorDoubtController::class, 'show'])->name('doubts.show');
    Route::post('/doubts/{doubt}/reply', [EducatorDoubtController::class, 'reply'])->name('doubts.reply');
    
    Route::resource('/notices', EducatorNoticeController::class);
});

// Student Routes Group
Route::middleware(['auth', 'nocache', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    
    // Quizzes
    Route::get('/quizzes', [StudentQuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}', [StudentQuizController::class, 'show'])->name('quizzes.show');
    Route::get('/quizzes/{quiz}/attempt', [StudentQuizController::class, 'attempt'])->name('quizzes.attempt');
    Route::post('/quizzes/{quiz}/submit', [StudentQuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{quiz}/result/{attempt}', [StudentQuizController::class, 'result'])->name('quizzes.result');
    
    // Classes
    Route::get('/classes', [StudentOnlineClassController::class, 'index'])->name('classes.index');
    
    // Doubts
    Route::get('/doubts', [StudentDoubtController::class, 'index'])->name('doubts.index');
    Route::get('/doubts/create', [StudentDoubtController::class, 'create'])->name('doubts.create');
    Route::post('/doubts', [StudentDoubtController::class, 'store'])->name('doubts.store');
    Route::get('/doubts/{doubt}', [StudentDoubtController::class, 'show'])->name('doubts.show');
    
    // Progress & Notices
    Route::get('/progress', [StudentProgressController::class, 'index'])->name('progress');
    Route::get('/notices', [StudentNoticeController::class, 'index'])->name('notices.index');

    // Subjects management
    Route::get('/subjects', [StudentSubjectController::class, 'index'])->name('subjects.index');
    Route::post('/subjects', [StudentSubjectController::class, 'update'])->name('subjects.update');
});

// Common Authenticated Routes (Notifications)
Route::middleware(['auth', 'nocache'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
});
