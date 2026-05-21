@extends('layouts.educator')

@section('page-title', 'Reply to Doubt')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Doubt Details</h2>
            <p class="text-secondary small mb-0">View student's doubt and write your response.</p>
        </div>
        <div>
            <a href="{{ route('educator.doubts.index') }}" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">
                <i class="bi bi-arrow-left me-1"></i> Back to doubts
            </a>
        </div>
    </div>

    <div class="row">
        {{-- Left: Doubt Content & Replies --}}
        <div class="col-lg-8 mb-4">
            {{-- Doubt Details Card --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 0.75rem;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center fw-bold text-secondary" style="width: 40px; height: 40px; font-size: 1rem; border: 1px solid #E2E8F0;">
                                {{ strtoupper(substr($doubt->student ? $doubt->student->name : 'S', 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">{{ $doubt->student ? $doubt->student->name : 'Student' }}</h6>
                                <span class="text-secondary small" style="font-size: 0.78rem;">Asked on {{ $doubt->created_at->format('M d, Y \a\t h:i A') }}</span>
                            </div>
                        </div>
                        <span class="badge bg-light text-edu-indigo border" style="border-color: #CBD5E1 !important;">
                            {{ $doubt->subject ? $doubt->subject->name : 'N/A' }}
                        </span>
                    </div>

                    {{-- Question Text --}}
                    <div class="p-3 bg-light rounded-3 text-dark mb-3" style="font-size: 0.95rem; white-space: pre-wrap; line-height: 1.6;">{{ $doubt->question }}</div>

                    {{-- Attachment --}}
                    @if($doubt->attachment)
                        <div class="border p-3 rounded-3 mb-3 bg-white">
                            <span class="small fw-semibold text-secondary d-block mb-2"><i class="bi bi-paperclip me-1"></i> Attachment</span>
                            @php
                                $extension = pathinfo($doubt->attachment, PATHINFO_EXTENSION);
                                $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']);
                            @endphp

                            @if($isImage)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $doubt->attachment) }}" alt="Doubt attachment" class="img-fluid rounded border shadow-sm" style="max-height: 300px; object-fit: contain;">
                                </div>
                            @endif

                            <a href="{{ asset('storage/' . $doubt->attachment) }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="border-radius: 0.4rem;">
                                <i class="bi bi-download me-1"></i> Download / View Attachment
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Replies Section --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 0.75rem;">
                <div class="card-header bg-white border-bottom-0 pt-3 px-3">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Discussion History</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        @forelse($doubt->replies as $reply)
                            <div class="p-3 rounded-3 {{ $reply->educator_id === auth()->id() ? 'bg-edu-indigo-light text-dark border border-indigo-subtle' : 'bg-light text-secondary' }}" style="font-size: 0.9rem;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-dark" style="font-size: 0.85rem;">
                                        {{ $reply->educator ? $reply->educator->name : 'Educator' }}
                                        <span class="text-secondary small fw-normal">(Educator)</span>
                                    </span>
                                    <span class="text-secondary small" style="font-size: 0.72rem;">{{ $reply->created_at->format('M d, Y h:i A') }}</span>
                                </div>
                                <div class="white-space-pre-wrap">{{ $reply->reply }}</div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">No replies posted yet. Write a response below.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Reply Form --}}
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                <div class="card-header bg-white border-bottom-0 pt-3 px-3">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Post a Reply</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('educator.doubts.reply', $doubt->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="reply" class="form-label small fw-semibold text-secondary">Your Response</label>
                            <textarea class="form-control bg-light border-0 @error('reply') is-invalid @enderror" id="reply" name="reply" rows="6" placeholder="Write your response here..." required></textarea>
                            @error('reply')
                                <div class="invalid-feedback small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-secondary small mb-3">
                            <i class="bi bi-info-circle me-1"></i> Submitting this response will mark the doubt as <strong>Resolved</strong> and notify the student.
                        </div>

                        <button type="submit" class="btn btn-edu-primary w-100 py-2 fw-semibold" style="border-radius: 0.5rem;">
                            <i class="bi bi-send me-1"></i> Submit Response
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .white-space-pre-wrap { white-space: pre-wrap; }
    .border-indigo-subtle { border-color: #C7D2FE !important; }
</style>
@endsection
