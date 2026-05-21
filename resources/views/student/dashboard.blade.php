@extends('layouts.student')

@section('page-title', 'Student Dashboard')

@section('content')
<div class="container-fluid">
    {{-- Notice Ticker --}}
    <div class="mb-4">
        <x-notice-ticker :notices="$notices" />
    </div>

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Hello, {{ auth()->user()->name }}!</h2>
            <p class="text-secondary small mb-0">Grade: {{ auth()->user()->grade ?? 'N/A' }} | Keep up the great progress!</p>
        </div>
        <div>
            <a href="{{ route('student.doubts.create') }}" class="btn btn-student-primary">
                <i class="bi bi-question-circle me-1"></i> Ask a Doubt
            </a>
        </div>
    </div>

    {{-- Stats Cards Row --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <x-stats-card icon="bi-journal-check" label="Completed Quizzes" :value="$quizzesCompleted" color="teal" />
        </div>
        <div class="col-sm-6 col-lg-3">
            <x-stats-card icon="bi-journal-text" label="Pending Quizzes" :value="$quizzesPending" color="amber" />
        </div>
        <div class="col-sm-6 col-lg-3">
            <x-stats-card icon="bi-camera-video" label="Upcoming Classes" :value="$upcomingClassesCount" color="violet" />
        </div>
        <div class="col-sm-6 col-lg-3">
            <x-stats-card icon="bi-percent" label="Average Score" :value="$averageScore . '%'" color="green" />
        </div>
    </div>

    {{-- Main Sections --}}
    <div class="row g-4">
        {{-- Pending Quizzes --}}
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Pending Quizzes</h5>
                    <a href="{{ route('student.quizzes.index') }}" class="text-decoration-none small text-edu-teal fw-semibold">View All</a>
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
                                            <span class="badge bg-edu-teal-light border" style="border-color: rgba(13, 148, 136, 0.15) !important;">
                                                {{ $quiz->subject ? $quiz->subject->name : 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="text-center">{{ $quiz->time_limit }}m</td>
                                        <td>
                                            <span class="small text-secondary fw-semibold">
                                                {{ $quiz->deadline->format('M d, h:i A') }}
                                            </span>
                                        </td>
                                        <td class="px-3 text-end">
                                            <a href="{{ route('student.quizzes.show', $quiz->id) }}" class="btn btn-sm btn-student-primary py-1" style="font-size: 0.8rem;">
                                                Start
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted small">Yay! No pending quizzes.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Live Classes --}}
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Upcoming Live Classes</h5>
                    <a href="{{ route('student.classes.index') }}" class="text-decoration-none small text-edu-teal fw-semibold">View All</a>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex flex-column gap-3">
                        @forelse($upcomingClassesList as $class)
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
                                    <a href="{{ $class->meeting_link }}" target="_blank" class="btn btn-sm btn-student-primary rounded-3 text-white border-0" title="Join Class">
                                        <i class="bi bi-camera-video-fill"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">No live classes scheduled for your subjects.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
