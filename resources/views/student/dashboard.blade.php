@extends('layouts.student')

@section('page-title', 'Student Dashboard')

@section('styles')
<style>
    .welcome-banner {
        background: linear-gradient(135deg, #1E1B4B 0%, #4338CA 50%, #6366F1 100%);
        border-radius: 1.25rem;
        padding: 2rem 2.5rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(30, 27, 75, 0.25);
    }
    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: 10%;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
        border-radius: 50%;
    }
    .welcome-banner h2 {
        font-size: 1.6rem;
        font-weight: 800;
        margin-bottom: 0.35rem;
        letter-spacing: -0.02em;
    }
    .welcome-banner p {
        opacity: 0.85;
        font-size: 0.92rem;
        margin: 0;
    }
    .welcome-banner .btn {
        position: relative;
        z-index: 1;
    }

    /* Staggered fade-in animation */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-in {
        animation: fadeInUp 0.5s ease forwards;
        opacity: 0;
    }
    .animate-in:nth-child(1) { animation-delay: 0.05s; }
    .animate-in:nth-child(2) { animation-delay: 0.12s; }
    .animate-in:nth-child(3) { animation-delay: 0.19s; }
    .animate-in:nth-child(4) { animation-delay: 0.26s; }

    .section-card .card-header {
        background: #fff;
        border-bottom: 1px solid #F1F5F9;
        position: relative;
        padding-left: 1.75rem;
    }
    .section-card .card-header::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 55%;
        border-radius: 0 4px 4px 0;
        background: linear-gradient(180deg, #6366F1, #4F46E5);
    }

    .class-item {
        border: 1px solid #E2E8F0 !important;
        background: #fff !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }
    .class-item:hover {
        border-color: #C7D2FE !important;
        box-shadow: 0 8px 24px rgba(99, 102, 241, 0.1) !important;
        transform: translateY(-3px) !important;
    }

    .date-badge {
        background: linear-gradient(135deg, #6366F1, #4F46E5) !important;
        border-radius: 0.75rem !important;
    }

    .empty-illustration {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        opacity: 0.4;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    {{-- Notice Ticker --}}
    <div class="mb-4 animate-in">
        <x-notice-ticker :notices="$notices" />
    </div>

    {{-- Welcome Banner --}}
    <div class="welcome-banner mb-4 animate-in">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3" style="position: relative; z-index: 1;">
            <div>
                <h2>👋 Hello, {{ auth()->user()->name }}!</h2>
                <p>Grade: {{ auth()->user()->grade ?? 'N/A' }} &bull; Keep up the great progress!</p>
            </div>
            <a href="{{ route('student.doubts.create') }}" class="btn btn-light fw-semibold px-4 py-2" style="border-radius: 0.75rem; color: #4F46E5; box-shadow: 0 4px 14px rgba(0,0,0,0.1);">
                <i class="bi bi-question-circle me-1"></i> Ask a Doubt
            </a>
        </div>
    </div>

    {{-- Stats Cards Row --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3 animate-in">
            <x-stats-card icon="bi-journal-check" label="Completed Quizzes" :value="$quizzesCompleted" color="teal" />
        </div>
        <div class="col-sm-6 col-lg-3 animate-in">
            <x-stats-card icon="bi-journal-text" label="Pending Quizzes" :value="$quizzesPending" color="amber" />
        </div>
        <div class="col-sm-6 col-lg-3 animate-in">
            <x-stats-card icon="bi-camera-video" label="Upcoming Classes" :value="$upcomingClassesCount" color="violet" />
        </div>
        <div class="col-sm-6 col-lg-3 animate-in">
            <x-stats-card icon="bi-percent" label="Average Score" :value="$averageScore . '%'" color="green" />
        </div>
    </div>

    {{-- Main Sections --}}
    <div class="row g-4">
        {{-- Pending Quizzes --}}
        <div class="col-lg-7 animate-in">
            <div class="card section-card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">📝 Pending Quizzes</h5>
                    <a href="{{ route('student.quizzes.index') }}" class="text-decoration-none small fw-semibold" style="color: #6366F1;">View All <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th class="px-3 border-0">Title</th>
                                    <th class="border-0">Subject</th>
                                    <th class="border-0 text-center">Time Limit</th>
                                    <th class="border-0">Deadline</th>
                                    <th class="px-3 border-0 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingQuizzesList as $quiz)
                                    <tr>
                                        <td class="px-3 fw-semibold text-dark">{{ $quiz->title }}</td>
                                        <td>
                                            <span class="badge" style="background: rgba(99, 102, 241, 0.1); color: #4F46E5; font-weight: 600;">
                                                {{ $quiz->subject ? $quiz->subject->name : 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-muted"><i class="bi bi-clock me-1" style="font-size: 0.75rem;"></i>{{ $quiz->time_limit }}m</span>
                                        </td>
                                        <td>
                                            <span class="small text-secondary fw-semibold">
                                                {{ $quiz->deadline->format('M d, h:i A') }}
                                            </span>
                                        </td>
                                        <td class="px-3 text-end">
                                            <a href="{{ route('student.quizzes.show', $quiz->id) }}" class="btn btn-sm py-1 fw-semibold" style="font-size: 0.8rem; background: linear-gradient(135deg, #6366F1, #4F46E5); color: #fff; border-radius: 0.5rem; box-shadow: 0 4px 12px rgba(99,102,241,0.25);">
                                                <i class="bi bi-play-fill me-1"></i>Start
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="empty-illustration">🎉</div>
                                            <p class="text-muted small mb-0">Yay! No pending quizzes.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Live Classes --}}
        <div class="col-lg-5 animate-in">
            <div class="card section-card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">📹 Upcoming Live Classes</h5>
                    <a href="{{ route('student.classes.index') }}" class="text-decoration-none small fw-semibold" style="color: #6366F1;">View All <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex flex-column gap-3">
                        @forelse($upcomingClassesList as $class)
                            <div class="class-item d-flex align-items-start gap-3 p-3 rounded-3" style="font-size: 0.85rem;">
                                <div class="date-badge flex-shrink-0 text-white d-flex flex-column align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                    <span class="fw-bold fs-6">{{ $class->scheduled_at->format('d') }}</span>
                                    <span style="font-size: 0.65rem; text-transform: uppercase; opacity: 0.85;">{{ $class->scheduled_at->format('M') }}</span>
                                </div>
                                <div class="flex-grow-1 min-width-0">
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 0.9rem;">{{ $class->title }}</h6>
                                    <p class="text-secondary mb-1" style="font-size: 0.78rem;">
                                        <i class="bi bi-clock me-1"></i> {{ $class->scheduled_at->format('h:i A') }} ({{ $class->duration_mins }}m)
                                    </p>
                                    <span class="badge" style="background: #F1F5F9; color: #64748B; font-weight: 600;">{{ $class->subject ? $class->subject->name : 'N/A' }}</span>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="{{ $class->meeting_link }}" target="_blank" class="btn btn-sm rounded-3 text-white border-0" style="background: linear-gradient(135deg, #6366F1, #4F46E5); box-shadow: 0 4px 12px rgba(99,102,241,0.3);" title="Join Class">
                                        <i class="bi bi-camera-video-fill"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <div class="empty-illustration">📅</div>
                                <p class="text-muted small mb-0">No live classes scheduled for your subjects.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

