@extends('layouts.student')

@section('page-title', 'Raise a Doubt')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Ask a Doubt</h2>
            <p class="text-secondary small mb-0">Describe your problem and upload any screenshots or documents for clarification.</p>
        </div>
        <div>
            <a href="{{ route('student.doubts.index') }}" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">
                <i class="bi bi-arrow-left me-1"></i> Back to doubts
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                <div class="card-body p-4">
                    <form action="{{ route('student.doubts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Subject --}}
                        <div class="mb-3">
                            <label for="subject_id" class="form-label small fw-semibold text-secondary">Subject</label>
                            <select class="form-select bg-light border-0 @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
                                <option value="">Select Subject</option>
                                @foreach($subjects ?? [] as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            @error('subject_id')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Question --}}
                        <div class="mb-3">
                            <label for="question" class="form-label small fw-semibold text-secondary">Describe your doubt / question</label>
                            <textarea class="form-control bg-light border-0 @error('question') is-invalid @enderror" id="question" name="question" rows="6" placeholder="Type your question in detail here. Mention what you tried..." required>{{ old('question') }}</textarea>
                            @error('question')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- File Upload --}}
                        <div class="mb-4">
                            <label for="attachment" class="form-label small fw-semibold text-secondary">Attach File (optional)</label>
                            <input type="file" class="form-control bg-light border-0 @error('attachment') is-invalid @enderror" id="attachment" name="attachment" accept="image/*,.pdf">
                            <div class="form-text small text-muted">Accepted formats: JPG, PNG, GIF, PDF. Max file size: 5MB.</div>
                            @error('attachment')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-student-primary px-4 py-2 fw-semibold">
                                <i class="bi bi-question-circle me-1"></i> Submit Doubt
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
