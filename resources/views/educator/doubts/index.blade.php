@extends('layouts.educator')

@section('page-title', 'Manage Doubts')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Pending Doubts</h2>
            <p class="text-secondary small mb-0">Review questions raised by students in your subjects and reply directly.</p>
        </div>
        <div>
            <form action="{{ route('educator.doubts.index') }}" method="GET" class="d-flex gap-2">
                <select name="subject_id" class="form-select form-select-sm border-0 shadow-sm" style="border-radius: 0.5rem;" onchange="this.form.submit()">
                    <option value="">All Subjects</option>
                    @foreach(auth()->user()->educatorSubjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
                @if(request('subject_id'))
                    <a href="{{ route('educator.doubts.index') }}" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Doubts List Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Student</th>
                            <th class="py-3">Subject</th>
                            <th class="py-3">Question Preview</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3">Date Asked</th>
                            <th class="px-4 py-3 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doubts as $doubt)
                            <tr>
                                <td class="px-4 fw-semibold text-dark">{{ $doubt->student ? $doubt->student->name : 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-light text-edu-indigo border" style="border-color: #CBD5E1 !important;">
                                        {{ $doubt->subject ? $doubt->subject->name : 'N/A' }}
                                    </span>
                                </td>
                                <td style="max-width: 300px;" class="text-truncate text-secondary">
                                    {{ $doubt->question }}
                                </td>
                                <td class="text-center">
                                    @if($doubt->status === 'resolved')
                                        <span class="badge bg-success-subtle text-success border px-2.5 py-1" style="background-color: #F0FDF4 !important;">Resolved</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border px-2.5 py-1" style="background-color: #FEF2F2 !important;">Pending</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ $doubt->created_at->format('M d, Y h:i A') }}</td>
                                <td class="px-4 text-end">
                                    <a href="{{ route('educator.doubts.show', $doubt->id) }}" class="btn btn-sm btn-edu-primary" style="border-radius: 0.4rem;">
                                        <i class="bi bi-chat-left-text me-1"></i>
                                        {{ $doubt->status === 'resolved' ? 'View' : 'Reply' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-question-circle"></i>
                                        <h5>No Doubts Found</h5>
                                        <p class="text-secondary small">Students in your subjects haven't raised any doubts yet or your filters returned no results.</p>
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
