@extends('layouts.student')

@section('page-title', 'My Doubts')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>My Doubts</h2>
            <p class="text-secondary small mb-0">Ask questions and view feedback/replies from educators.</p>
        </div>
        <div>
            <a href="{{ route('student.doubts.create') }}" class="btn btn-student-primary">
                <i class="bi bi-plus-lg me-1"></i> Ask a Doubt
            </a>
        </div>
    </div>

    {{-- Doubts Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Subject</th>
                            <th class="py-3">Question Preview</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3">Attachment</th>
                            <th class="py-3">Asked On</th>
                            <th class="px-4 py-3 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doubts as $doubt)
                            <tr>
                                <td class="px-4">
                                    <span class="badge bg-teal-light-bg text-edu-teal border">
                                        {{ $doubt->subject ? $doubt->subject->name : 'N/A' }}
                                    </span>
                                </td>
                                <td style="max-width: 350px;" class="text-truncate text-secondary">
                                    {{ $doubt->question }}
                                </td>
                                <td class="text-center">
                                    @if($doubt->status === 'resolved')
                                        <span class="badge bg-success-subtle text-success border px-2.5 py-1" style="background-color: #F0FDF4 !important;">Resolved</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning border px-2.5 py-1" style="background-color: #FFFBEB !important;">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($doubt->attachment)
                                        <span class="text-secondary small"><i class="bi bi-paperclip me-0.5"></i> Attached</span>
                                    @else
                                        <span class="text-muted small">None</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ $doubt->created_at->format('M d, Y') }}</td>
                                <td class="px-4 text-end">
                                    <a href="{{ route('student.doubts.show', $doubt->id) }}" class="btn btn-sm btn-light border py-1.5" style="border-radius: 0.4rem;">
                                        <i class="bi bi-eye me-1"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-chat-right-quote"></i>
                                        <h5>No Doubts Raised Yet</h5>
                                        <p class="text-secondary small">Stuck on a problem? Ask your educators for help by raising your first doubt.</p>
                                        <a href="{{ route('student.doubts.create') }}" class="btn btn-sm btn-student-primary mt-2">Ask a Doubt</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $doubts->links() }}
    </div>
</div>
@endsection
