@extends('layouts.educator')

@section('page-title', 'Educator Dashboard')

@section('content')
<div class="container-fluid">
    {{-- Notice Ticker --}}
    <div class="mb-4">
        <x-notice-ticker :notices="$notices" />
    </div>

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Welcome back, {{ auth()->user()->name }}!</h2>
            <p class="text-secondary small mb-0">Here is what is happening with your classes and students today.</p>
        </div>
        <div>
            <a href="{{ route('educator.classes.create') }}" class="btn btn-edu-primary">
                <i class="bi bi-camera-video me-1"></i> Schedule Class
            </a>
            <a href="{{ route('educator.quizzes.create') }}" class="btn btn-edu-outline">
                <i class="bi bi-journal-plus me-1"></i> Create Quiz
            </a>
        </div>
    </div>

    {{-- Stats Cards Row --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <x-stats-card icon="bi-people" label="Total Students" :value="$totalStudents" color="indigo" />
        </div>
        <div class="col-sm-6 col-lg-3">
            <x-stats-card icon="bi-journal-check" label="Quizzes Created" :value="$totalQuizzes" color="teal" />
        </div>
        <div class="col-sm-6 col-lg-3">
            <x-stats-card icon="bi-camera-video" label="Classes Scheduled" :value="$totalClasses" color="violet" />
        </div>
        <div class="col-sm-6 col-lg-3">
            <x-stats-card icon="bi-question-circle" label="Doubts Pending" :value="$pendingDoubts" color="red" />
        </div>
    </div>

    {{-- Recent Quizzes and Upcoming Classes --}}
    <div class="row g-4">
        {{-- Recent Quizzes --}}
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">My Quizzes</h5>
                    <a href="{{ route('educator.quizzes.index') }}" class="text-decoration-none small text-edu-indigo fw-semibold">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th class="px-3 border-0">Title</th>
                                    <th class="border-0">Subject</th>
                                    <th class="border-0 text-center">Questions</th>
                                    <th class="border-0 text-center">Attempts</th>
                                    <th class="px-3 border-0 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentQuizzes as $quiz)
                                    <tr>
                                        <td class="px-3 fw-semibold text-dark">{{ $quiz->title }}</td>
                                        <td>
                                            <span class="badge bg-edu-indigo-light border" style="border-color: rgba(124, 58, 237, 0.15) !important;">
                                                {{ $quiz->subject ? $quiz->subject->name : 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="text-center">{{ $quiz->questions_count }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-edu-indigo-light px-2 py-1">
                                                {{ $quiz->attempts_count }}
                                            </span>
                                        </td>
                                        <td class="px-3 text-end">
                                            <a href="{{ route('educator.quizzes.show', $quiz->id) }}" class="btn btn-sm btn-light border py-1" style="border-radius: 0.4rem; font-size: 0.8rem;">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted small">No quizzes created yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Upcoming Classes --}}
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Upcoming Classes</h5>
                    <a href="{{ route('educator.classes.index') }}" class="text-decoration-none small text-edu-indigo fw-semibold">View All</a>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex flex-column gap-3">
                        @forelse($upcomingClasses as $class)
                            <div class="d-flex align-items-start gap-3 p-2 rounded-3 border bg-light shadow-sm" style="font-size: 0.85rem; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                                <div class="flex-shrink-0 bg-primary text-white rounded-3 d-flex flex-column align-items-center justify-content-center" style="width: 50px; height: 50px; background: var(--edu-primary) !important;">
                                    <span class="fw-bold fs-6">{{ $class->scheduled_at->format('d') }}</span>
                                    <span style="font-size: 0.65rem; text-transform: uppercase;">{{ $class->scheduled_at->format('M') }}</span>
                                </div>
                                <div class="flex-grow-1 min-width-0">
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 0.9rem;">{{ $class->title }}</h6>
                                    <p class="text-secondary mb-1" style="font-size: 0.78rem;">
                                        <i class="bi bi-clock me-1"></i> {{ $class->scheduled_at->format('h:i A') }} ({{ $class->duration_mins }}m)
                                    </p>
                                    <span class="badge bg-white text-secondary border">{{ $class->subject ? $class->subject->name : 'N/A' }}</span>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="{{ $class->meeting_link }}" target="_blank" class="btn btn-sm btn-edu-primary rounded-3 text-white border-0" title="Join Class">
                                        <i class="bi bi-camera-video-fill"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">No upcoming classes scheduled.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
