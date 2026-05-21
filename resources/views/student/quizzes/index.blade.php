@extends('layouts.student')

@section('page-title', 'My Quizzes')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Quizzes</h2>
            <p class="text-secondary small mb-0">Attempt pending quizzes and review your performance history.</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
        <div class="card-header bg-white border-bottom-0 pt-3 px-3">
            <ul class="nav nav-tabs border-bottom-0" id="quizTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold text-secondary border-0" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab" style="font-size: 0.95rem;">
                        <i class="bi bi-clock-history me-1"></i> Pending Quizzes ({{ $quizzes->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold text-secondary border-0" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab" style="font-size: 0.95rem;">
                        <i class="bi bi-patch-check me-1"></i> Attempt History ({{ $attempts->count() }})
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-3">
            <div class="tab-content" id="quizTabsContent">
                
                {{-- Pending Quizzes Tab --}}
                <div class="tab-pane fade show active" id="pending" role="tabpanel">
                    <div class="row g-3">
                        @forelse($quizzes as $quiz)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border shadow-none bg-light" style="border-radius: 0.5rem;">
                                    <div class="card-body d-flex flex-column justify-content-between p-3">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="badge bg-edu-teal-light border">
                                                    {{ $quiz->subject ? $quiz->subject->name : 'N/A' }}
                                                </span>
                                                <span class="small text-secondary fw-semibold">
                                                    <i class="bi bi-clock me-0.5"></i> {{ $quiz->time_limit }} mins
                                                </span>
                                            </div>
                                            <h5 class="fw-bold text-dark mb-1" style="font-size: 1.05rem;">{{ $quiz->title }}</h5>
                                            <p class="text-secondary small mb-3">Posted by: {{ $quiz->educator ? $quiz->educator->name : 'Educator' }}</p>
                                        </div>
                                        <div>
                                            <div class="border-top pt-2 mt-2 mb-3">
                                                <span class="small text-secondary d-block">Deadline:</span>
                                                <span class="small fw-semibold {{ $quiz->deadline->isPast() ? 'text-danger' : 'text-dark' }}">
                                                    {{ $quiz->deadline->format('M d, Y h:i A') }}
                                                    @if($quiz->deadline->isPast())
                                                        (Expired)
                                                    @endif
                                                </span>
                                            </div>
                                            @if($quiz->deadline->isPast())
                                                <button class="btn btn-sm btn-secondary w-100" style="border-radius: 0.4rem;" disabled>
                                                    Closed / Expired
                                                </button>
                                            @else
                                                <a href="{{ route('student.quizzes.show', $quiz->id) }}" class="btn btn-sm btn-student-primary w-100">
                                                    <i class="bi bi-play-fill me-0.5"></i> Start Quiz
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 py-4 text-center text-muted small">No pending quizzes assigned to your subjects.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Attempt History Tab --}}
                <div class="tab-pane fade" id="completed" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Quiz Title</th>
                                    <th>Subject</th>
                                    <th class="text-center">Score obtained</th>
                                    <th class="text-center">Percentage</th>
                                    <th>Submitted At</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attempts as $attempt)
                                    @php
                                        $totalMarks = $attempt->quiz->questions->sum('marks');
                                        $pct = $totalMarks > 0 ? round(($attempt->score / $totalMarks) * 100) : 0;
                                        $badgeColor = $pct >= 70 ? 'bg-success' : ($pct >= 40 ? 'bg-warning' : 'bg-danger');
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $attempt->quiz->title }}</td>
                                        <td>
                                            <span class="badge bg-light text-secondary border">
                                                {{ $attempt->quiz->subject ? $attempt->quiz->subject->name : 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="text-center fw-bold">{{ $attempt->score }} / {{ $totalMarks }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $badgeColor }}">{{ $pct }}%</span>
                                        </td>
                                        <td class="text-secondary small">{{ $attempt->submitted_at->format('M d, Y h:i A') }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('student.quizzes.result', [$attempt->quiz_id, $attempt->id]) }}" class="btn btn-sm btn-light border py-1" style="border-radius: 0.4rem; font-size: 0.8rem;">
                                                <i class="bi bi-eye me-1"></i> Review Paper
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted small">You haven't completed any quizzes yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .nav-tabs .nav-link.active {
        color: var(--edu-teal) !important;
        border-bottom: 2px solid var(--edu-teal) !important;
        background: transparent !important;
    }
</style>
@endsection
