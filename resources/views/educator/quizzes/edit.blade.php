@extends('layouts.educator')

@section('page-title', 'Edit Quiz')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Edit Quiz</h2>
            <p class="text-secondary small mb-0">Modify details or update questions for your quiz.</p>
        </div>
        <div>
            <a href="{{ route('educator.quizzes.index') }}" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">
                <i class="bi bi-arrow-left me-1"></i> Back to list
            </a>
        </div>
    </div>

    {{-- Form --}}
    <form action="{{ route('educator.quizzes.update', $quiz->id) }}" method="POST" x-data="{
        questions: @js($quiz->questions),
        addQuestion() {
            this.questions.push({ question_text: '', option_a: '', option_b: '', option_c: '', option_d: '', correct_option: 'a', marks: 2 });
        },
        removeQuestion(index) {
            if (this.questions.length > 1) {
                this.questions.splice(index, 1);
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Requirement',
                    text: 'A quiz must contain at least one question.',
                    confirmButtonColor: '#1E1B4B',
                    customClass: { popup: 'rounded-3' }
                });
            }
        }
    }">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- Quiz Configuration Card --}}
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 0.75rem;">
                    <div class="card-header bg-white border-bottom-0 pt-3 px-3">
                        <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Quiz Configuration</h5>
                    </div>
                    <div class="card-body">
                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label small fw-semibold text-secondary">Quiz Title</label>
                            <input type="text" class="form-control bg-light border-0 @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $quiz->title) }}" placeholder="e.g., Math Quiz 1" required>
                            @error('title')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Subject --}}
                        <div class="mb-3">
                            <label for="subject_id" class="form-label small fw-semibold text-secondary">Subject</label>
                            <select class="form-select bg-light border-0 @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
                                <option value="">Select Subject</option>
                                @foreach($subjects ?? [] as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id', $quiz->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            @error('subject_id')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Time Limit --}}
                        <div class="mb-3">
                            <label for="time_limit" class="form-label small fw-semibold text-secondary">Time Limit (Minutes)</label>
                            <input type="number" class="form-control bg-light border-0 @error('time_limit') is-invalid @enderror" id="time_limit" name="time_limit" value="{{ old('time_limit', $quiz->time_limit) }}" placeholder="e.g., 30" min="1" required>
                            @error('time_limit')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Deadline --}}
                        <div class="mb-3">
                            <label for="deadline" class="form-label small fw-semibold text-secondary">Submission Deadline</label>
                            <input type="datetime-local" class="form-control bg-light border-0 @error('deadline') is-invalid @enderror" id="deadline" name="deadline" value="{{ old('deadline', $quiz->deadline->format('Y-m-d\TH:i')) }}" required>
                            @error('deadline')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Display Mode --}}
                        <div class="mb-3">
                            <label for="display_mode" class="form-label small fw-semibold text-secondary">Display Mode</label>
                            <select class="form-select bg-light border-0 @error('display_mode') is-invalid @enderror" id="display_mode" name="display_mode" required>
                                <option value="all" {{ old('display_mode', $quiz->display_mode) == 'all' ? 'selected' : '' }}>Show All at Once</option>
                                <option value="single" {{ old('display_mode', $quiz->display_mode) == 'single' ? 'selected' : '' }}>One Question at a Time</option>
                            </select>
                            @error('display_mode')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Questions Card --}}
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                    <div class="card-header bg-white border-bottom-0 pt-3 px-3 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Questions</h5>
                        <button type="button" @click="addQuestion()" class="btn btn-sm btn-outline-primary text-edu-indigo" style="border-radius: 0.5rem; border-color: var(--edu-indigo);">
                            <i class="bi bi-plus-lg me-1"></i> Add Question
                        </button>
                    </div>
                    <div class="card-body p-3">
                        <template x-for="(question, index) in questions" :key="index">
                            <div class="border p-3 rounded-3 mb-3 bg-light position-relative">
                                {{-- Remove Question Button --}}
                                <button type="button" @click="removeQuestion(index)" class="btn btn-sm btn-light border position-absolute" style="top: 10px; right: 10px; border-radius: 0.4rem;" title="Remove Question">
                                    <i class="bi bi-trash text-danger"></i>
                                </button>

                                <div class="fw-bold text-dark mb-3" style="font-size: 0.9rem;" x-text="'Question ' + (index + 1)"></div>

                                {{-- Question Text --}}
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-secondary">Question Text</label>
                                    <textarea :name="'questions['+index+'][question_text]'" class="form-control border-0 bg-white" rows="2" placeholder="Write question here..." required x-model="question.question_text"></textarea>
                                </div>

                                {{-- Options Row --}}
                                <div class="row g-2 mb-3">
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-semibold text-secondary">Option A</label>
                                        <input type="text" :name="'questions['+index+'][option_a]'" class="form-control border-0 bg-white" placeholder="Option A" required x-model="question.option_a">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-semibold text-secondary">Option B</label>
                                        <input type="text" :name="'questions['+index+'][option_b]'" class="form-control border-0 bg-white" placeholder="Option B" required x-model="question.option_b">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-semibold text-secondary">Option C</label>
                                        <input type="text" :name="'questions['+index+'][option_c]'" class="form-control border-0 bg-white" placeholder="Option C" required x-model="question.option_c">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-semibold text-secondary">Option D</label>
                                        <input type="text" :name="'questions['+index+'][option_d]'" class="form-control border-0 bg-white" placeholder="Option D" required x-model="question.option_d">
                                    </div>
                                </div>

                                {{-- Correct Answer & Marks --}}
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-semibold text-secondary">Correct Answer</label>
                                        <select :name="'questions['+index+'][correct_option]'" class="form-select border-0 bg-white" x-model="question.correct_option" required>
                                            <option value="a">Option A</option>
                                            <option value="b">Option B</option>
                                            <option value="c">Option C</option>
                                            <option value="d">Option D</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-semibold text-secondary">Marks</label>
                                        <input type="number" :name="'questions['+index+'][marks]'" class="form-control border-0 bg-white" min="1" placeholder="Marks" required x-model="question.marks">
                                    </div>
                                </div>
                            </div>
                        </template>

                        <div class="text-end">
                            <button type="submit" class="btn btn-edu-primary" style="border-radius: 0.5rem;">
                                <i class="bi bi-save me-1"></i> Update Quiz
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
