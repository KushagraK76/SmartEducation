@extends(auth()->user()->role === 'educator' ? 'layouts.educator' : 'layouts.student')

@section('page-title', 'Quiz Result')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Quiz Results</h2>
            <p class="text-secondary small mb-0">Detailed review of your attempt for <strong>{{ $quiz->title }}</strong>.</p>
        </div>
        <div>
            <a href="{{ auth()->user()->role === 'educator' ? route('educator.quizzes.show', $quiz->id) : route('student.quizzes.index') }}" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    {{-- Results Summary Card --}}
    @php
        $totalMarks = $quiz->questions->sum('marks');
        $percentage = $totalMarks > 0 ? round(($attempt->score / $totalMarks) * 100) : 0;
        $passed = $percentage >= 40;
    @endphp
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 0.75rem;">
        <div class="card-body p-4">
            <div class="row align-items-center g-4">
                {{-- Left Side: Large Score Circle --}}
                <div class="col-md-4 text-center border-end-md">
                    <div class="d-inline-flex flex-column align-items-center justify-content-center rounded-circle border border-5 p-4 mb-2" 
                         style="width: 140px; height: 140px; border-color: {{ $passed ? '#10B981' : '#EF4444' }} !important;">
                        <span class="fs-2 fw-bold text-dark mb-0">{{ $attempt->score }}</span>
                        <span class="text-secondary small">out of {{ $totalMarks }}</span>
                    </div>
                    <h5 class="fw-bold text-dark mt-2 mb-0">{{ $percentage }}% Score</h5>
                </div>

                {{-- Right Side: Stats Detail --}}
                <div class="col-md-8">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <span class="text-secondary small d-block">Student</span>
                            <span class="fw-semibold text-dark">{{ $attempt->student ? $attempt->student->name : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-secondary small d-block">Submitted At</span>
                            <span class="fw-semibold text-dark">{{ $attempt->submitted_at ? $attempt->submitted_at->format('M d, Y h:i A') : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-secondary small d-block">Subject</span>
                            <span class="badge bg-light text-secondary border">{{ $quiz->subject ? $quiz->subject->name : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-secondary small d-block">Status</span>
                            <span class="badge {{ $passed ? 'bg-success' : 'bg-danger' }}">
                                {{ $passed ? 'Passed' : 'Needs Review' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Questions Review Section --}}
    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-list-check text-teal me-1" style="color: #0d9488;"></i> Paper Review</h5>
    <div class="d-flex flex-column gap-3">
        @foreach($quiz->questions as $index => $question)
            @php
                // Find student answer for this question
                $answer = $attempt->answers->where('question_id', $question->id)->first();
                $selectedOption = $answer ? $answer->selected_option : null;
                $isCorrect = $selectedOption === $question->correct_option;
            @endphp
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="fw-bold text-dark">Question {{ $index + 1 }}</span>
                            @if($selectedOption === null)
                                <span class="badge bg-warning text-dark border ms-2 small">Not Attempted</span>
                            @elseif($isCorrect)
                                <span class="badge bg-success-subtle text-success border ms-2 small" style="background-color: #F0FDF4 !important;">Correct</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border ms-2 small" style="background-color: #FEF2F2 !important;">Incorrect</span>
                            @endif
                        </div>
                        <span class="badge bg-secondary-subtle text-secondary border small">
                            {{ $question->marks }} {{ Str::plural('Mark', $question->marks) }}
                        </span>
                    </div>

                    <p class="text-dark fw-semibold mb-4">{{ $question->question_text }}</p>

                    {{-- Options List --}}
                    <div class="row g-2">
                        @foreach(['a', 'b', 'c', 'd'] as $opt)
                            @php 
                                $optField = 'option_' . $opt;
                                $isCorrectOpt = $question->correct_option === $opt;
                                $isSelectedOpt = $selectedOption === $opt;
                                
                                $bgClass = 'bg-white';
                                $borderClass = 'border';
                                $textColor = 'text-dark';
                                $icon = '';

                                if ($isCorrectOpt) {
                                    $bgClass = 'bg-success-subtle';
                                    $borderClass = 'border-success';
                                    $textColor = 'text-success fw-bold';
                                    $icon = '<i class="bi bi-check-circle-fill me-2"></i>';
                                } elseif ($isSelectedOpt && !$isCorrect) {
                                    $bgClass = 'bg-danger-subtle';
                                    $borderClass = 'border-danger';
                                    $textColor = 'text-danger fw-bold';
                                    $icon = '<i class="bi bi-x-circle-fill me-2"></i>';
                                }
                            @endphp
                            <div class="col-sm-6">
                                <div class="p-3 border rounded-3 d-flex align-items-center justify-content-between {{ $bgClass }} {{ $borderClass }} {{ $textColor }}" 
                                     style="{{ $isCorrectOpt ? 'background-color: #F0FDF4 !important;' : ($isSelectedOpt && !$isCorrect ? 'background-color: #FEF2F2 !important;' : '') }}">
                                    <span class="small">{{ strtoupper($opt) }}. {{ $question->$optField }}</span>
                                    <span>{!! $icon !!}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    @media (min-width: 768px) {
        .border-end-md {
            border-right: 1px solid #E2E8F0 !important;
        }
    }
</style>
@endsection
