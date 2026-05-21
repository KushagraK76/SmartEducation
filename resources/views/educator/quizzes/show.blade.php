@extends('layouts.educator')

@section('page-title', 'Quiz Details')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Quiz Details: {{ $quiz->title }}</h2>
            <p class="text-secondary small mb-0">Overview of questions and student attempts/scores.</p>
        </div>
        <div>
            <a href="{{ route('educator.quizzes.index') }}" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
            <a href="{{ route('educator.quizzes.edit', $quiz->id) }}" class="btn btn-sm btn-edu-primary" style="border-radius: 0.5rem;">
                <i class="bi bi-pencil me-1"></i> Edit Quiz
            </a>
        </div>
    </div>

    <div class="row">
        {{-- Sidebar: Quiz Information --}}
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 0.75rem;">
                <div class="card-header bg-white border-bottom-0 pt-3 px-3">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Information</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                            <span class="text-secondary fw-medium">Subject</span>
                            <span class="badge bg-light text-edu-indigo border" style="border-color: #CBD5E1 !important;">
                                {{ $quiz->subject ? $quiz->subject->name : 'N/A' }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                            <span class="text-secondary fw-medium">Time Limit</span>
                            <span class="text-dark fw-bold">{{ $quiz->time_limit }} Minutes</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                            <span class="text-secondary fw-medium">Display Mode</span>
                            <span class="text-dark fw-semibold">
                                {{ $quiz->display_mode === 'all' ? 'All at once' : 'One by one' }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                            <span class="text-secondary fw-medium">Deadline</span>
                            <span class="fw-semibold {{ $quiz->deadline->isPast() ? 'text-danger' : 'text-dark' }}">
                                {{ $quiz->deadline->format('M d, Y h:i A') }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                            <span class="text-secondary fw-medium">Total Questions</span>
                            <span class="badge bg-secondary rounded-pill">{{ $quiz->questions->count() }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                            <span class="text-secondary fw-medium">Total Marks Possible</span>
                            <span class="badge bg-success rounded-pill">{{ $quiz->questions->sum('marks') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Main: Questions & Attempts Tabs --}}
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                <div class="card-header bg-white border-bottom-0 pt-3 px-3">
                    <ul class="nav nav-tabs border-bottom-0" id="quizTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold text-secondary border-0" id="questions-tab" data-bs-toggle="tab" data-bs-target="#questions" type="button" role="tab" style="font-size: 0.95rem;">
                                <i class="bi bi-list-ol me-1"></i> Questions
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold text-secondary border-0" id="attempts-tab" data-bs-toggle="tab" data-bs-target="#attempts" type="button" role="tab" style="font-size: 0.95rem;">
                                <i class="bi bi-person-check me-1"></i> Student Attempts ({{ $quiz->attempts->count() }})
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-3">
                    <div class="tab-content" id="quizTabsContent">
                        
                        {{-- Questions Tab --}}
                        <div class="tab-pane fade show active" id="questions" role="tabpanel">
                            <div class="d-flex flex-column gap-3">
                                @forelse($quiz->questions as $index => $question)
                                    <div class="border p-3 rounded-3 bg-light position-relative">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="fw-bold text-dark" style="font-size: 0.9rem;">
                                                Question {{ $index + 1 }}
                                            </span>
                                            <span class="badge bg-secondary-subtle text-secondary border small px-2 py-1">
                                                {{ $question->marks }} {{ Str::plural('Mark', $question->marks) }}
                                            </span>
                                        </div>
                                        <p class="text-dark mb-3 fw-semibold" style="font-size: 0.92rem;">{{ $question->question_text }}</p>
                                        <div class="row g-2 mb-2">
                                            <div class="col-sm-6">
                                                <div class="p-2 rounded border bg-white small {{ $question->correct_option === 'a' ? 'border-success bg-success-subtle fw-bold text-success' : '' }}">
                                                    A. {{ $question->option_a }}
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="p-2 rounded border bg-white small {{ $question->correct_option === 'b' ? 'border-success bg-success-subtle fw-bold text-success' : '' }}">
                                                    B. {{ $question->option_b }}
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="p-2 rounded border bg-white small {{ $question->correct_option === 'c' ? 'border-success bg-success-subtle fw-bold text-success' : '' }}">
                                                    C. {{ $question->option_c }}
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="p-2 rounded border bg-white small {{ $question->correct_option === 'd' ? 'border-success bg-success-subtle fw-bold text-success' : '' }}">
                                                    D. {{ $question->option_d }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4 text-muted small">No questions in this quiz.</div>
                                @endforelse
                            </div>
                        </div>

                        {{-- Attempts Tab --}}
                        <div class="tab-pane fade" id="attempts" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table mb-0 align-middle">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th class="text-center">Score</th>
                                            <th class="text-center">Percentage</th>
                                            <th>Submitted At</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $totalQuizMarks = $quiz->questions->sum('marks'); @endphp
                                        @forelse($quiz->attempts as $attempt)
                                            <tr>
                                                <td class="fw-semibold text-dark">{{ $attempt->student ? $attempt->student->name : 'N/A' }}</td>
                                                <td class="text-center fw-bold">{{ $attempt->score }} / {{ $totalQuizMarks }}</td>
                                                <td class="text-center">
                                                    @php 
                                                        $percentage = $totalQuizMarks > 0 ? round(($attempt->score / $totalQuizMarks) * 100) : 0;
                                                        $badgeColor = $percentage >= 70 ? 'bg-success' : ($percentage >= 40 ? 'bg-warning' : 'bg-danger');
                                                    @endphp
                                                    <span class="badge {{ $badgeColor }}">{{ $percentage }}%</span>
                                                </td>
                                                <td class="text-secondary small">{{ $attempt->submitted_at ? $attempt->submitted_at->format('M d, Y h:i A') : 'N/A' }}</td>
                                                <td class="text-end">
                                                    <a href="{{ route('student.quizzes.result', [$quiz->id, $attempt->id]) }}" class="btn btn-sm btn-light border py-1" style="border-radius: 0.4rem; font-size: 0.8rem;" target="_blank">
                                                        <i class="bi bi-eye"></i> View Paper
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted small">No students have attempted this quiz yet.</td>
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
    </div>
</div>

<style>
    .nav-tabs .nav-link.active {
        color: var(--edu-indigo) !important;
        border-bottom: 2px solid var(--edu-indigo) !important;
        background: transparent !important;
    }
    .bg-success-subtle { background-color: #F0FDF4 !important; }
</style>
@endsection
