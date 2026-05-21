@extends('layouts.educator')

@section('page-title', 'Edit Online Class')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Edit Online Class</h2>
            <p class="text-secondary small mb-0">Modify scheduled details for this class.</p>
        </div>
        <div>
            <a href="{{ route('educator.classes.index') }}" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">
                <i class="bi bi-arrow-left me-1"></i> Back to list
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                <div class="card-body p-4">
                    <form action="{{ route('educator.classes.update', $class->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            {{-- Title --}}
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label small fw-semibold text-secondary">Class Title</label>
                                <input type="text" class="form-control bg-light border-0 @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $class->title) }}" placeholder="e.g., Algebra Basics" required>
                                @error('title')
                                    <div class="invalid-feedback small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Subject --}}
                            <div class="col-md-6 mb-3">
                                <label for="subject_id" class="form-label small fw-semibold text-secondary">Subject</label>
                                <select class="form-select bg-light border-0 @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
                                    <option value="">Select Subject</option>
                                    @foreach($subjects ?? [] as $subject)
                                        <option value="{{ $subject->id }}" {{ old('subject_id', $class->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                                @error('subject_id')
                                    <div class="invalid-feedback small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- Scheduled Date & Time --}}
                            <div class="col-md-6 mb-3">
                                <label for="scheduled_at" class="form-label small fw-semibold text-secondary">Scheduled Date & Time</label>
                                <input type="datetime-local" class="form-control bg-light border-0 @error('scheduled_at') is-invalid @enderror" id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at', $class->scheduled_at->format('Y-m-d\TH:i')) }}" required>
                                @error('scheduled_at')
                                    <div class="invalid-feedback small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Duration --}}
                            <div class="col-md-6 mb-3">
                                <label for="duration_mins" class="form-label small fw-semibold text-secondary">Duration (Minutes)</label>
                                <input type="number" class="form-control bg-light border-0 @error('duration_mins') is-invalid @enderror" id="duration_mins" name="duration_mins" value="{{ old('duration_mins', $class->duration_mins) }}" placeholder="e.g., 60" min="1" required>
                                @error('duration_mins')
                                    <div class="invalid-feedback small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Meeting Link --}}
                        <div class="mb-3">
                            <label for="meeting_link" class="form-label small fw-semibold text-secondary">Meeting Link (Google Meet / Zoom URL)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-secondary"><i class="bi bi-link-45deg"></i></span>
                                <input type="url" class="form-control bg-light border-0 @error('meeting_link') is-invalid @enderror" id="meeting_link" name="meeting_link" value="{{ old('meeting_link', $class->meeting_link) }}" placeholder="https://meet.google.com/..." required>
                            </div>
                            @error('meeting_link')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label small fw-semibold text-secondary">Description / Syllabus</label>
                            <textarea class="form-control bg-light border-0 @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Brief outline of the class topic...">{{ old('description', $class->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-edu-primary px-4 py-2 fw-semibold">
                                <i class="bi bi-save me-1"></i> Update Class
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
