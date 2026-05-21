@extends('layouts.student')

@section('page-title', 'Quiz Details')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Quiz Overview</h2>
            <p class="text-secondary small mb-0">Please read the instructions carefully before starting the quiz.</p>
        </div>
        <div>
            <a href="{{ route('student.quizzes.index') }}" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    {{-- Details Card --}}
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <span class="badge bg-teal-light-bg text-teal border px-3 py-1.5 mb-2" style="font-size: 0.85rem; color: var(--edu-primary);">
                            {{ $quiz->subject ? $quiz->subject->name : 'General' }}
                        </span>
                        <h3 class="fw-bold text-dark mb-1">{{ $quiz->title }}</h3>
                        <p class="text-secondary small">Created by {{ $quiz->educator ? $quiz->educator->name : 'Educator' }}</p>
                    </div>

                    <div class="border p-3 rounded-3 bg-light mb-4">
                        <div class="row text-center g-2">
                            <div class="col-4">
                                <span class="text-secondary small d-block mb-1">Questions</span>
                                <span class="fw-bold text-dark fs-5">{{ $quiz->questions->count() }}</span>
                            </div>
                            <div class="col-4 border-start border-end">
                                <span class="text-secondary small d-block mb-1">Duration</span>
                                <span class="fw-bold text-dark fs-5">{{ $quiz->time_limit }} mins</span>
                            </div>
                            <div class="col-4">
                                <span class="text-secondary small d-block mb-1">Total Marks</span>
                                <span class="fw-bold text-dark fs-5">{{ $quiz->questions->sum('marks') }}</span>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-teal me-1" style="color: var(--edu-primary);"></i> Important Instructions:</h6>
                    <ul class="text-secondary small mb-4 lh-lg ps-3">
                        <li>Once you click <strong>Start Quiz</strong>, the timer will begin.</li>
                        <li>You cannot pause the timer or close the window; doing so will not stop your time.</li>
                        <li>If the time runs out, the quiz will be <strong>submitted automatically</strong> with your current answers.</li>
                        <li>Ensure you have a stable internet connection before beginning.</li>
                        <li>This quiz has a display mode set to <strong>"{{ $quiz->display_mode === 'all' ? 'All Questions at once' : 'One Question at a time' }}"</strong>.</li>
                    </ul>

                    <div class="text-center">
                        <a href="{{ route('student.quizzes.attempt', $quiz->id) }}" class="btn btn-primary px-5 py-2 border-0 fw-semibold text-white w-100" style="background: var(--edu-primary); border-radius: 0.5rem; box-shadow: 0 4px 12px rgba(var(--edu-primary-rgb), 0.25);">
                            Start Quiz <i class="bi bi-arrow-right-short ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
