@extends('layouts.educator')

@section('page-title', 'Post Announcement')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Post Notice</h2>
            <p class="text-secondary small mb-0">Create announcements that will be shown on the student dashboard/notice board.</p>
        </div>
        <div>
            <a href="{{ route('educator.notices.index') }}" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">
                <i class="bi bi-arrow-left me-1"></i> Back to board
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                <div class="card-body p-4">
                    <form action="{{ route('educator.notices.store') }}" method="POST">
                        @csrf

                        {{-- Subject --}}
                        <div class="mb-3">
                            <label for="subject_id" class="form-label small fw-semibold text-secondary">Subject (Select 'Global Announcement' to notify all students)</label>
                            <select class="form-select bg-light border-0 @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id">
                                <option value="">Global Announcement (General)</option>
                                @foreach($subjects ?? [] as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            @error('subject_id')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label small fw-semibold text-secondary">Notice Title</label>
                            <input type="text" class="form-control bg-light border-0 @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="e.g., Math Exam Schedule" required>
                            @error('title')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Message --}}
                        <div class="mb-4">
                            <label for="message" class="form-label small fw-semibold text-secondary">Announcement Message</label>
                            <textarea class="form-control bg-light border-0 @error('message') is-invalid @enderror" id="message" name="message" rows="6" placeholder="Enter notice details..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-edu-primary px-4 py-2 fw-semibold" style="border-radius: 0.5rem; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);">
                                <i class="bi bi-megaphone me-1"></i> Post Announcement
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
