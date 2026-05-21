@extends('layouts.educator')

@section('page-title', 'Manage Quizzes')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Quizzes</h2>
            <p class="text-secondary small mb-0">Create, edit, and view quiz submissions and stats.</p>
        </div>
        <div>
            <a href="{{ route('educator.quizzes.create') }}" class="btn btn-edu-primary">
                <i class="bi bi-plus-lg me-1"></i> Create New Quiz
            </a>
        </div>
    </div>

    {{-- Quizzes Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Title</th>
                            <th class="py-3">Subject</th>
                            <th class="py-3 text-center">Questions</th>
                            <th class="py-3 text-center">Time Limit</th>
                            <th class="py-3">Deadline</th>
                            <th class="py-3 text-center">Attempts</th>
                            <th class="px-4 py-3 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quizzes as $quiz)
                            <tr>
                                <td class="px-4 fw-semibold text-dark">{{ $quiz->title }}</td>
                                <td>
                                    <span class="badge bg-edu-indigo-light border" style="border-color: rgba(124, 58, 237, 0.15) !important;">
                                        {{ $quiz->subject ? $quiz->subject->name : 'N/A' }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $quiz->questions_count }}</td>
                                <td class="text-center">{{ $quiz->time_limit }} mins</td>
                                <td>
                                    <span class="small {{ $quiz->deadline->isPast() ? 'text-danger fw-semibold' : 'text-secondary' }}">
                                        {{ $quiz->deadline->format('M d, Y h:i A') }}
                                        @if($quiz->deadline->isPast())
                                            (Expired)
                                        @endif
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-edu-indigo-light px-2.5 py-1.5">
                                        {{ $quiz->attempts_count }}
                                    </span>
                                </td>
                                <td class="px-4 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('educator.quizzes.show', $quiz->id) }}" class="btn btn-sm btn-light border" style="border-radius: 0.4rem;" title="View Details / Attempts">
                                            <i class="bi bi-eye text-secondary"></i>
                                        </a>
                                        <a href="{{ route('educator.quizzes.edit', $quiz->id) }}" class="btn btn-sm btn-light border" style="border-radius: 0.4rem;" title="Edit Quiz">
                                            <i class="bi bi-pencil text-secondary"></i>
                                        </a>
                                        <form action="{{ route('educator.quizzes.destroy', $quiz->id) }}" method="POST" id="delete-form-{{ $quiz->id }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete('delete-form-{{ $quiz->id }}', '{{ $quiz->title }}')" class="btn btn-sm btn-light border" style="border-radius: 0.4rem;" title="Delete Quiz">
                                                <i class="bi bi-trash text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-journal-x"></i>
                                        <h5>No Quizzes Created</h5>
                                        <p class="text-secondary small">Get started by creating your first quiz for your enrolled subjects.</p>
                                        <a href="{{ route('educator.quizzes.create') }}" class="btn btn-sm btn-edu-primary mt-2">Create Quiz</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
