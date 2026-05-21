<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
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
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home redirect
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

// Authenticated Logout Route
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Educator Routes Group
Route::middleware(['auth', 'role:educator'])->prefix('educator')->name('educator.')->group(function () {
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
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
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
});

// Common Authenticated Routes (Notifications)
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
});
