@extends('layouts.app')

@section('title', 'Attempting Quiz: ' . $quiz->title)

@section('body')
<div class="min-vh-100 bg-light py-4" x-data="{
    currentStep: 0,
    totalQuestions: {{ $quiz->questions->count() }},
    timeLeft: {{ $quiz->time_limit * 60 }},
    timerString: '',
    init() {
        this.updateTimerString();
        let timer = setInterval(() => {
            if (this.timeLeft <= 0) {
                clearInterval(timer);
                this.autoSubmit();
            } else {
                this.timeLeft--;
                this.updateTimerString();
            }
        }, 1000);
    },
    updateTimerString() {
        let minutes = Math.floor(this.timeLeft / 60);
        let seconds = this.timeLeft % 60;
        this.timerString = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
    },
    autoSubmit() {
        Swal.fire({
            icon: 'info',
            title: 'Time\'s Up!',
            text: 'Your time has expired. Submitting your quiz automatically...',
            showConfirmButton: false,
            allowOutsideClick: false,
            timer: 3000,
            didOpen: () => {
                Swal.showLoading();
            }
        }).then(() => {
            document.getElementById('quizForm').submit();
        });
    },
    confirmSubmit() {
        Swal.fire({
            title: 'Submit Quiz?',
            text: 'Are you sure you want to submit your answers?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1E1B4B',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Yes, Submit',
            customClass: { popup: 'rounded-3' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('quizForm').submit();
            }
        });
    }
}">
    {{-- Header Bar --}}
    <div class="sticky-top bg-white border-bottom py-3 px-4 shadow-sm">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-0">{{ $quiz->title }}</h4>
                <span class="text-secondary small">{{ $quiz->subject ? $quiz->subject->name : 'N/A' }} | Marks: {{ $quiz->questions->sum('marks') }}</span>
            </div>
            {{-- Timer --}}
            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 border" :class="timeLeft < 60 ? 'bg-danger-subtle text-danger border-danger' : 'bg-light text-dark'">
                <i class="bi bi-stopwatch fs-5"></i>
                <span class="fw-bold fs-5" x-text="timerString">00:00</span>
            </div>
        </div>
    </div>

    {{-- Main content --}}
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form action="{{ route('student.quizzes.submit', $quiz->id) }}" method="POST" id="quizForm">
                    @csrf

                    @if($quiz->display_mode === 'all')
                        {{-- Show all questions at once --}}
                        <div class="d-flex flex-column gap-4">
                            @foreach($quiz->questions as $index => $question)
                                <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <span class="fw-bold text-dark fs-5">Question {{ $index + 1 }}</span>
                                            <span class="badge bg-secondary-subtle text-secondary border small px-2.5 py-1">
                                                {{ $question->marks }} {{ Str::plural('Mark', $question->marks) }}
                                            </span>
                                        </div>
                                        <p class="text-dark fw-semibold mb-4" style="font-size: 1.05rem;">{{ $question->question_text }}</p>

                                        {{-- Options List --}}
                                        <div class="d-flex flex-column gap-2">
                                            @foreach(['a', 'b', 'c', 'd'] as $opt)
                                                @php $optField = 'option_' . $opt; @endphp
                                                <label class="d-flex align-items-center gap-3 p-3 border rounded-3 cursor-pointer option-item bg-white" style="transition: all 0.2s;">
                                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $opt }}" class="form-check-input flex-shrink-0" style="width: 1.15rem; height: 1.15rem;">
                                                    <span class="text-dark small">{{ strtoupper($opt) }}. {{ $question->$optField }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            {{-- Final Submit Section --}}
                            <div class="text-center py-3">
                                <button type="button" @click="confirmSubmit()" class="btn btn-student-primary px-5 py-2.5">
                                    Submit Quiz Answers
                                </button>
                            </div>
                        </div>

                    @else
                        {{-- Show one question at a time --}}
                        @foreach($quiz->questions as $index => $question)
                            <div class="card border-0 shadow-sm mb-4" x-show="currentStep === {{ $index }}" x-cloak style="border-radius: 0.75rem;">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <span class="fw-bold text-dark fs-5">Question {{ $index + 1 }}</span>
                                            <span class="text-secondary small d-block">of {{ $quiz->questions->count() }} questions</span>
                                        </div>
                                        <span class="badge bg-secondary-subtle text-secondary border small px-2.5 py-1">
                                            {{ $question->marks }} {{ Str::plural('Mark', $question->marks) }}
                                        </span>
                                    </div>
                                    <p class="text-dark fw-semibold mb-4" style="font-size: 1.05rem;">{{ $question->question_text }}</p>

                                    {{-- Options List --}}
                                    <div class="d-flex flex-column gap-2">
                                        @foreach(['a', 'b', 'c', 'd'] as $opt)
                                            @php $optField = 'option_' . $opt; @endphp
                                            <label class="d-flex align-items-center gap-3 p-3 border rounded-3 cursor-pointer option-item bg-white" style="transition: all 0.2s;">
                                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $opt }}" class="form-check-input flex-shrink-0" style="width: 1.15rem; height: 1.15rem;">
                                                <span class="text-dark small">{{ strtoupper($opt) }}. {{ $question->$optField }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- Steps Navigation --}}
                        <div class="d-flex justify-content-between align-items-center py-2">
                            <button type="button" class="btn btn-light border" style="border-radius: 0.5rem;" @click="currentStep--" :disabled="currentStep === 0">
                                <i class="bi bi-chevron-left me-1"></i> Previous
                            </button>

                            <button type="button" class="btn btn-student-primary" @click="currentStep++" x-show="currentStep < totalQuestions - 1">
                                Next <i class="bi bi-chevron-right ms-1"></i>
                            </button>

            <button type="button" class="btn btn-success" style="background-color: var(--edu-primary); border: none; border-radius: 0.5rem;" @click="confirmSubmit()" x-show="currentStep === totalQuestions - 1">
                                Submit Quiz <i class="bi bi-check-lg ms-1"></i>
                            </button>
                        </div>
                    @endif

                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .bg-danger-subtle { background-color: #FEE2E2 !important; }
    .option-item:hover {
        background-color: #F8FAFC !important;
        border-color: #CBD5E1 !important;
    }
    /* Highlight selected radio option card */
    .option-item input:checked + span {
        font-weight: bold;
    }
    .option-item:has(input:checked) {
        border-color: var(--edu-teal) !important;
        background-color: var(--edu-teal-light-bg) !important;
    }
    [x-cloak] { display: none !important; }
</style>
@endsection
