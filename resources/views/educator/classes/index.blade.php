@extends('layouts.educator')

@section('page-title', 'Manage Online Classes')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Online Classes</h2>
            <p class="text-secondary small mb-0">Schedule and manage live classes with meeting links.</p>
        </div>
        <div>
            <a href="{{ route('educator.classes.create') }}" class="btn btn-edu-primary" style="border-radius: 0.5rem;">
                <i class="bi bi-plus-lg me-1"></i> Schedule Class
            </a>
        </div>
    </div>

    {{-- Classes Tabs Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
        <div class="card-header bg-white border-bottom-0 pt-3 px-3">
            <ul class="nav nav-tabs border-bottom-0" id="classTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold text-secondary border-0" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button" role="tab" style="font-size: 0.95rem;">
                        <i class="bi bi-calendar-event me-1"></i> Upcoming Classes
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold text-secondary border-0" id="past-tab" data-bs-toggle="tab" data-bs-target="#past" type="button" role="tab" style="font-size: 0.95rem;">
                        <i class="bi bi-calendar-check me-1"></i> Past / Completed Classes
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-3">
            <div class="tab-content" id="classTabsContent">
                
                {{-- Upcoming Classes Tab --}}
                <div class="tab-pane fade show active" id="upcoming" role="tabpanel">
                    <div class="row g-3">
                        @forelse($classes->where('scheduled_at', '>', now()) as $class)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border shadow-none bg-light" style="border-radius: 0.5rem;">
                                    <div class="card-body d-flex flex-column justify-content-between p-3">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="badge bg-indigo-light-bg text-edu-indigo border">
                                                    {{ $class->subject ? $class->subject->name : 'N/A' }}
                                                </span>
                                                <span class="small text-secondary fw-semibold">
                                                    <i class="bi bi-hourglass-split me-0.5"></i> {{ $class->duration_mins }}m
                                                </span>
                                            </div>
                                            <h5 class="fw-bold text-dark mb-1" style="font-size: 1.05rem;">{{ $class->title }}</h5>
                                            <p class="text-secondary small mb-3 text-truncate-2">{{ $class->description ?? 'No description provided.' }}</p>
                                        </div>
                                        <div>
                                            <div class="border-top pt-2 mt-2">
                                                <p class="mb-1 text-dark small fw-semibold">
                                                    <i class="bi bi-calendar4-week me-1.5 text-secondary"></i> {{ $class->scheduled_at->format('M d, Y') }}
                                                </p>
                                                <p class="mb-3 text-dark small fw-semibold">
                                                    <i class="bi bi-clock me-1.5 text-secondary"></i> {{ $class->scheduled_at->format('h:i A') }}
                                                </p>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <a href="{{ $class->meeting_link }}" target="_blank" class="btn btn-sm btn-edu-primary flex-fill" style="border-radius: 0.4rem;">
                                                    <i class="bi bi-camera-video me-1"></i> Start Class
                                                </a>
                                                <a href="{{ route('educator.classes.edit', $class->id) }}" class="btn btn-sm btn-light border" style="border-radius: 0.4rem;" title="Edit Class">
                                                    <i class="bi bi-pencil text-secondary"></i>
                                                </a>
                                                <form action="{{ route('educator.classes.destroy', $class->id) }}" method="POST" id="delete-class-{{ $class->id }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmDelete('delete-class-{{ $class->id }}', '{{ $class->title }}')" class="btn btn-sm btn-light border" style="border-radius: 0.4rem;" title="Delete Class">
                                                        <i class="bi bi-trash text-danger"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 py-4 text-center text-muted small">No upcoming classes scheduled.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Past Classes Tab --}}
                <div class="tab-pane fade" id="past" role="tabpanel">
                    <div class="row g-3">
                        @forelse($classes->where('scheduled_at', '<=', now()) as $class)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border shadow-none bg-light" style="border-radius: 0.5rem; opacity: 0.85;">
                                    <div class="card-body d-flex flex-column justify-content-between p-3">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="badge bg-secondary text-white">
                                                    {{ $class->subject ? $class->subject->name : 'N/A' }}
                                                </span>
                                                <span class="badge bg-success-subtle text-success border small" style="background-color: #F0FDF4 !important;">Completed</span>
                                            </div>
                                            <h5 class="fw-bold text-secondary mb-1" style="font-size: 1.05rem;">{{ $class->title }}</h5>
                                            <p class="text-secondary small mb-3 text-truncate-2">{{ $class->description ?? 'No description provided.' }}</p>
                                        </div>
                                        <div>
                                            <div class="border-top pt-2 mt-2">
                                                <p class="mb-1 text-secondary small">
                                                    <i class="bi bi-calendar4-week me-1.5"></i> {{ $class->scheduled_at->format('M d, Y') }}
                                                </p>
                                                <p class="mb-3 text-secondary small">
                                                    <i class="bi bi-clock me-1.5"></i> {{ $class->scheduled_at->format('h:i A') }} ({{ $class->duration_mins }}m)
                                                </p>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('educator.classes.edit', $class->id) }}" class="btn btn-sm btn-light border flex-fill" style="border-radius: 0.4rem;">
                                                    <i class="bi bi-pencil me-1 text-secondary"></i> Edit Details
                                                </a>
                                                <form action="{{ route('educator.classes.destroy', $class->id) }}" method="POST" id="delete-pastclass-{{ $class->id }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmDelete('delete-pastclass-{{ $class->id }}', '{{ $class->title }}')" class="btn btn-sm btn-light border" style="border-radius: 0.4rem;" title="Delete Class Record">
                                                        <i class="bi bi-trash text-danger"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 py-4 text-center text-muted small">No past classes found.</div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .nav-tabs .nav-link.active {
        color: var(--edu-indigo) !important;
        border-bottom: 2px solid var(--edu-indigo) !important;
        background: transparent !important;
    }
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
