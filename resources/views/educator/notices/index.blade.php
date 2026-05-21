@extends('layouts.educator')

@section('page-title', 'Manage Announcements')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Announcements</h2>
            <p class="text-secondary small mb-0">Post announcements and notices for classes and subjects.</p>
        </div>
        <div>
            <a href="{{ route('educator.notices.create') }}" class="btn btn-edu-primary" style="border-radius: 0.5rem;">
                <i class="bi bi-plus-lg me-1"></i> New Notice
            </a>
        </div>
    </div>

    {{-- Notices Board --}}
    <div class="row g-3">
        @forelse($notices as $notice)
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 0.75rem;">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge {{ $notice->subject ? 'bg-indigo-light-bg text-edu-indigo border' : 'bg-light text-secondary border' }}">
                                    {{ $notice->subject ? $notice->subject->name : 'Global Announcement' }}
                                </span>
                                <span class="small text-secondary fw-semibold">
                                    {{ $notice->created_at->format('M d, Y') }}
                                </span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2" style="font-size: 1.1rem;">{{ $notice->title }}</h5>
                            <p class="text-secondary small mb-4" style="line-height: 1.6; white-space: pre-wrap;">{{ $notice->message }}</p>
                        </div>
                        <div class="border-top pt-2 mt-auto d-flex align-items-center justify-content-between">
                            <span class="small text-secondary">
                                <i class="bi bi-person me-1"></i> Posted by {{ $notice->author ? $notice->author->name : 'Educator' }}
                            </span>
                            <div>
                                <form action="{{ route('educator.notices.destroy', $notice->id) }}" method="POST" id="delete-notice-{{ $notice->id }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('delete-notice-{{ $notice->id }}', '{{ $notice->title }}')" class="btn btn-sm btn-light border" style="border-radius: 0.4rem;">
                                        <i class="bi bi-trash text-danger"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm py-5" style="border-radius: 0.75rem;">
                    <div class="card-body text-center">
                        <div class="empty-state">
                            <i class="bi bi-journal-text"></i>
                            <h5>No Notices Posted</h5>
                            <p class="text-secondary small">Post your first notice on the board to share updates with your students.</p>
                            <a href="{{ route('educator.notices.create') }}" class="btn btn-sm btn-edu-primary mt-2" style="border-radius: 0.5rem;">New Notice</a>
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
