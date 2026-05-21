@extends('layouts.student')

@section('page-title', 'Doubt Details')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Doubt Discussion</h2>
            <p class="text-secondary small mb-0">View replies and discussion details for your doubt.</p>
        </div>
        <div>
            <a href="{{ route('student.doubts.index') }}" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">
                <i class="bi bi-arrow-left me-1"></i> Back to doubts
            </a>
        </div>
    </div>

    <div class="row">
        {{-- Left: Doubt content & responses --}}
        <div class="col-lg-8 mb-4">
            {{-- Doubt Details Card --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 0.75rem;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-teal-light-bg text-edu-teal border px-2.5 py-1">
                                {{ $doubt->subject ? $doubt->subject->name : 'N/A' }}
                            </span>
                            <span class="text-secondary small" style="font-size: 0.78rem;">Asked on {{ $doubt->created_at->format('M d, Y \a\t h:i A') }}</span>
                        </div>
                        @if($doubt->status === 'resolved')
                            <span class="badge bg-success-subtle text-success border px-2.5 py-1" style="background-color: #F0FDF4 !important;">Resolved</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning border px-2.5 py-1" style="background-color: #FFFBEB !important;">Pending</span>
                        @endif
                    </div>

                    {{-- Question text --}}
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
                            <div class="p-3 rounded-3 {{ $reply->educator_id ? 'bg-indigo-light-bg text-dark border border-indigo-subtle' : 'bg-light text-secondary' }}" style="font-size: 0.9rem; {{ $reply->educator_id ? 'background-color: #EEF2FF !important;' : '' }}">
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
                            <div class="text-center py-4 text-muted small">No responses posted yet. Your educator will get back to you shortly.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column info --}}
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                <div class="card-body p-4 text-center">
                    <div class="rounded-circle bg-edu-teal-light text-edu-teal d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-patch-question fs-3"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Need More Info?</h5>
                    <p class="text-secondary small">If the doubt is not resolved to your satisfaction, or you have follow-up questions, feel free to submit a new doubt or request further details from your subject educator.</p>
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
