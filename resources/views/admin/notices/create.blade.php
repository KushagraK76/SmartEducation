@extends('layouts.admin')

@section('page-title', 'Publish Announcement')

@section('content')
<div class="container py-4">

    {{-- Back Link --}}
    <div class="mb-4">
        <a href="{{ route('admin.notices.index') }}" class="text-decoration-none small fw-bold text-secondary hover-text-dark transition-colors">
            <i class="bi bi-arrow-left me-1"></i> Back to Announcements
        </a>
    </div>

    {{-- Form Card --}}
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 1.25rem; overflow: hidden;">
                <div class="card-header bg-white border-0 py-4 px-4">
                    <h4 class="fw-bold text-dark mb-1">Create System Announcement</h4>
                    <p class="text-muted small mb-0">Provide details for the global announcement. A notification will automatically be dispatched to all students and educators.</p>
                </div>

                <div class="card-body p-4 pt-0">
                    <form method="POST" action="{{ route('admin.notices.store') }}">
                        @csrf

                        {{-- Title --}}
                        <div class="mb-4">
                            <label for="title" class="form-label small fw-semibold text-secondary">Announcement Title</label>
                            <input type="text" class="form-control bg-light border-0 @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Scheduled System Maintenance or Summer Term Registration Open" style="border-radius: 0.5rem; font-size: 0.95rem; padding: 0.65rem 1rem;" required autofocus>
                            @error('title')
                                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Message --}}
                        <div class="mb-4">
                            <label for="message" class="form-label small fw-semibold text-secondary">Message Content</label>
                            <textarea class="form-control bg-light border-0 @error('message') is-invalid @enderror" id="message" name="message" rows="8" placeholder="Type the announcement message details here..." style="border-radius: 0.5rem; font-size: 0.95rem; padding: 0.75rem 1rem;" required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Footer Actions --}}
                        <div class="d-flex align-items-center justify-content-end gap-3 pt-2">
                            <a href="{{ route('admin.notices.index') }}" class="btn btn-light px-4 py-2 fw-semibold text-secondary" style="border-radius: 0.5rem;">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4 py-2 border-0 fw-semibold text-white d-inline-flex align-items-center gap-2" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 0.5rem; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);">
                                <i class="bi bi-send-fill"></i>
                                <span>Publish and Broadcast</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    /* Premium Input Styling */
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.2) !important;
        border-color: transparent !important;
    }
</style>
@endsection
