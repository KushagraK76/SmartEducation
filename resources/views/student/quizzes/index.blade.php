@extends('layouts.student')

@section('page-title', 'My Quizzes')

@section('styles')
<style>
    .quiz-page-header {
        background: linear-gradient(135deg, #1E1B4B 0%, #4338CA 50%, #6366F1 100%);
        border-radius: 1.25rem;
        padding: 1.75rem 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 16px 36px rgba(30, 27, 75, 0.25);
        margin-bottom: 1.5rem;
    }
    .quiz-page-header::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -15%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .quiz-page-header h2 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 0.25rem;
        letter-spacing: -0.02em;
    }
    .quiz-page-header p {
        opacity: 0.8;
        font-size: 0.9rem;
        margin: 0;
    }

    .quiz-card {
        border: 1px solid #E2E8F0 !important;
        border-radius: 0.75rem !important;
        background: #fff !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }
    .quiz-card:hover {
        border-color: #C7D2FE !important;
        box-shadow: 0 12px 28px rgba(99, 102, 241, 0.12) !important;
        transform: translateY(-4px) !important;
    }

    .quiz-tabs .nav-link {
        border-radius: 0.5rem 0.5rem 0 0 !important;
        padding: 0.6rem 1.25rem;
        transition: all 0.2s;
    }
    .quiz-tabs .nav-link.active {
        color: #4F46E5 !important;
        border-bottom: 3px solid #4F46E5 !important;
        background: rgba(99, 102, 241, 0.04) !important;
    }
    .quiz-tabs .nav-link:not(.active):hover {
        background: rgba(99, 102, 241, 0.04);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-in {
        animation: fadeInUp 0.45s ease forwards;
        opacity: 0;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="quiz-page-header animate-in">
        <div style="position: relative; z-index: 1;">
            <h2>📝 Quizzes</h2>
            <p>Attempt pending quizzes and review your performance history.</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="card border-0 shadow-sm animate-in" style="border-radius: 1rem;">
        <div class="card-header bg-white border-bottom-0 pt-3 px-3">
            <ul class="nav nav-tabs quiz-tabs border-bottom-0" id="quizTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold text-secondary border-0" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab" style="font-size: 0.95rem;">
                        <i class="bi bi-clock-history me-1"></i> Pending ({{ $quizzes->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold text-secondary border-0" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab" style="font-size: 0.95rem;">
                        <i class="bi bi-patch-check me-1"></i> History ({{ $attempts->count() }})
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
                                <div class="card quiz-card h-100 border shadow-none">
                                    <div class="card-body d-flex flex-column justify-content-between p-3">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="badge" style="background: rgba(99, 102, 241, 0.1); color: #4F46E5; font-weight: 600;">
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
                                                <button class="btn btn-sm btn-secondary w-100" style="border-radius: 0.5rem;" disabled>
                                                    <i class="bi bi-lock me-1"></i> Closed / Expired
                                                </button>
                                            @else
                                                <a href="{{ route('student.quizzes.show', $quiz->id) }}" class="btn btn-sm w-100 fw-semibold text-white" style="background: linear-gradient(135deg, #6366F1, #4F46E5); border-radius: 0.5rem; box-shadow: 0 4px 12px rgba(99,102,241,0.25);">
                                                    <i class="bi bi-play-fill me-1"></i> Start Quiz
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 py-5 text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 0.5rem; opacity: 0.4;">🎉</div>
                                <p class="text-muted small mb-0">No pending quizzes assigned to your subjects.</p>
                            </div>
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
        color: #4F46E5 !important;
        border-bottom: 3px solid #4F46E5 !important;
        background: transparent !important;
    }
</style>
@endsection
