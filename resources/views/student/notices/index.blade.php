@extends('layouts.student')

@section('page-title', 'Announcements Notice Board')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Notice Board</h2>
            <p class="text-secondary small mb-0">Stay updated with general notifications and subject-specific announcements.</p>
        </div>
    </div>

    {{-- Announcements List --}}
    <div class="row g-3">
        @forelse($notices as $notice)
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 0.75rem;">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge {{ $notice->subject ? 'bg-teal-light-bg text-edu-teal border' : 'bg-light text-secondary border' }}">
                                    {{ $notice->subject ? $notice->subject->name : 'Global Announcement' }}
                                </span>
                                <span class="small text-secondary fw-semibold">
                                    {{ $notice->created_at->format('M d, Y') }}
                                </span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2" style="font-size: 1.1rem;">{{ $notice->title }}</h5>
                            <p class="text-secondary small mb-4" style="line-height: 1.6; white-space: pre-wrap;">{{ $notice->message }}</p>
                        </div>
                        <div class="border-top pt-2 mt-auto">
                            <span class="small text-secondary">
                                <i class="bi bi-person me-1"></i> Posted by {{ $notice->author ? $notice->author->name : 'Educator' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm py-5 shadow-sm" style="border-radius: 0.75rem;">
                    <div class="card-body text-center py-5">
                        <div class="empty-state">
                            <i class="bi bi-megaphone"></i>
                            <h5>Notice Board Empty</h5>
                            <p class="text-secondary small">No announcements have been posted for your subjects yet.</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $notices->links() }}
    </div>
</div>
@endsection
