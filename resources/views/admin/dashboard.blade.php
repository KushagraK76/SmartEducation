@extends('layouts.admin')

@section('page-title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4">

    {{-- Welcome header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1" style="letter-spacing: -0.03em;">Administrator Control Center</h2>
            <p class="text-muted mb-0">System metrics overview, active user records, and announcement management.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.notices.create') }}" class="btn btn-primary px-4 py-2 border-0 fw-semibold text-white d-inline-flex align-items-center gap-2" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 0.5rem; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);">
                <i class="bi bi-megaphone-fill"></i>
                <span>Publish Announcement</span>
            </a>
        </div>
    </div>

    {{-- Stats Cards Row --}}
    <div class="row g-4 mb-4">
        {{-- Educators --}}
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem; overflow: hidden; background: #fff;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3 d-flex align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #a78bfa 0%, #7c3aed 100%); width: 56px; height: 56px; box-shadow: 0 8px 16px rgba(124, 58, 237, 0.15);">
                        <i class="bi bi-person-workspace" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium d-block mb-1">Total Educators</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalEducators }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Students --}}
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem; overflow: hidden; background: #fff;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3 d-flex align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #818cf8 0%, #4f46e5 100%); width: 56px; height: 56px; box-shadow: 0 8px 16px rgba(79, 70, 229, 0.15);">
                        <i class="bi bi-mortarboard-fill" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium d-block mb-1">Total Students</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalStudents }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quizzes --}}
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem; overflow: hidden; background: #fff;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3 d-flex align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #34d399 0%, #059669 100%); width: 56px; height: 56px; box-shadow: 0 8px 16px rgba(5, 150, 105, 0.15);">
                        <i class="bi bi-journal-check" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium d-block mb-1">Active Quizzes</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalQuizzes }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Notices --}}
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem; overflow: hidden; background: #fff;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="rounded-3 p-3 me-3 d-flex align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #f472b6 0%, #db2777 100%); width: 56px; height: 56px; box-shadow: 0 8px 16px rgba(219, 39, 119, 0.15);">
                        <i class="bi bi-megaphone" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium d-block mb-1">Notices Posted</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalNotices }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Filter and User Tables Card --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 1.25rem; overflow: hidden;">
        <div class="card-header bg-white border-0 py-4 px-4">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-12 col-md-5">
                    {{-- Nav Tabs --}}
                    <ul class="nav nav-pills gap-2" id="adminUserTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active px-4 py-2 border-0 fw-semibold" id="teachers-tab" data-bs-toggle="tab" data-bs-target="#teachers" type="button" role="tab" style="border-radius: 0.5rem;">
                                <i class="bi bi-person-workspace me-2"></i>Educators ({{ $educators->total() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link px-4 py-2 border-0 fw-semibold" id="students-tab" data-bs-toggle="tab" data-bs-target="#students" type="button" role="tab" style="border-radius: 0.5rem;">
                                <i class="bi bi-mortarboard-fill me-2"></i>Students ({{ $students->total() }})
                            </button>
                        </li>
                    </ul>
                </div>

                {{-- Search Box --}}
                <div class="col-12 col-md-4">
                    <form method="GET" action="{{ route('admin.dashboard') }}">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control border-0 bg-light" placeholder="Search by name or email..." value="{{ $search }}" style="border-radius: 0.5rem 0 0 0.5rem; font-size: 0.9rem; padding: 0.6rem 1rem;">
                            <button class="btn btn-primary px-3 border-0" type="submit" style="background: #475569; border-radius: 0 0.5rem 0.5rem 0;"><i class="bi bi-search"></i></button>
                            @if($search)
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary px-3 border-0 d-flex align-items-center justify-content-center bg-light" style="border-radius: 0 0.5rem 0.5rem 0;"><i class="bi bi-x-lg text-dark"></i></a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="tab-content" id="adminUserTabsContent">
                
                {{-- Educators Tab --}}
                <div class="tab-pane fade show active" id="teachers" role="tabpanel" aria-labelledby="teachers-tab">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="min-width: 800px;">
                            <thead class="table-light text-secondary uppercase font-semibold small" style="letter-spacing: 0.05em;">
                                <tr>
                                    <th class="ps-4 py-3" style="width: 280px;">Educator</th>
                                    <th class="py-3" style="width: 250px;">Email</th>
                                    <th class="py-3">Subjects Taught</th>
                                    <th class="py-3" style="width: 150px;">Joined Date</th>
                                    <th class="pe-4 py-3 text-end" style="width: 120px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($educators as $educator)
                                    <tr class="hover-shadow-sm transition-all" style="border-bottom: 1px solid #f1f5f9;">
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold me-3 text-white" style="background: linear-gradient(135deg, #a78bfa 0%, #7c3aed 100%); width: 42px; height: 42px; font-size: 1rem;">
                                                    {{ strtoupper(substr($educator->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-dark">{{ $educator->name }}</h6>
                                                    <span class="badge bg-light text-secondary mt-1 border" style="font-size: 0.7rem; border-radius: 4px;">ID: #{{ $educator->id }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 text-secondary small fw-medium">
                                            {{ $educator->email }}
                                        </td>
                                        <td class="py-3">
                                            <div class="d-flex flex-wrap gap-1">
                                                @forelse($educator->educatorSubjects as $subject)
                                                    <span class="badge bg-indigo-light text-indigo border-indigo-subtle px-2 py-1" style="font-size: 0.75rem; border-radius: 6px;">{{ $subject->name }}</span>
                                                @empty
                                                    <span class="text-muted small">No Subjects Assigned</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="py-3 text-secondary small">
                                            {{ $educator->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <button class="btn btn-outline-danger btn-sm border-0 px-3 py-1.5" style="border-radius: 0.5rem;" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $educator->id }}">
                                                <i class="bi bi-trash-fill me-1"></i> Remove
                                            </button>
                                        </td>
                                    </tr>

                                    {{-- Delete Confirmation Modal --}}
                                    <div class="modal fade" id="deleteUserModal{{ $educator->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
                                                <div class="modal-body p-4 text-center">
                                                    <div class="d-inline-flex align-items-center justify-content-center bg-danger-light text-danger rounded-circle mb-3" style="width: 64px; height: 64px; font-size: 1.8rem; background: #fee2e2;">
                                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                                    </div>
                                                    <h5 class="fw-bold text-dark mb-2">Remove Educator?</h5>
                                                    <p class="text-secondary small mb-4">Are you absolutely sure you want to remove <strong>{{ $educator->name }}</strong>? This will permanently delete their account and cascade-remove all their posted quizzes, lessons, and replies.</p>
                                                    <div class="d-flex gap-3 justify-content-center">
                                                        <button type="button" class="btn btn-light px-4 py-2 fw-semibold text-secondary" data-bs-dismiss="modal" style="border-radius: 0.5rem;">Cancel</button>
                                                        <form method="POST" action="{{ route('admin.users.destroy', $educator->id) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger px-4 py-2 fw-semibold text-white border-0" style="background: #dc2626; border-radius: 0.5rem;">Yes, Remove User</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="bi bi-people-fill display-4 d-block mb-3 opacity-25"></i>
                                            No educators found matching your search.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($educators->hasPages())
                        <div class="card-footer bg-white border-0 py-3 px-4">
                            {{ $educators->links() }}
                        </div>
                    @endif
                </div>

                {{-- Students Tab --}}
                <div class="tab-pane fade" id="students" role="tabpanel" aria-labelledby="students-tab">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="min-width: 800px;">
                            <thead class="table-light text-secondary uppercase font-semibold small" style="letter-spacing: 0.05em;">
                                <tr>
                                    <th class="ps-4 py-3" style="width: 280px;">Student</th>
                                    <th class="py-3" style="width: 220px;">Email</th>
                                    <th class="py-3" style="width: 120px;">Grade</th>
                                    <th class="py-3">Enrolled Subjects</th>
                                    <th class="py-3" style="width: 150px;">Joined Date</th>
                                    <th class="pe-4 py-3 text-end" style="width: 120px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $student)
                                    <tr class="hover-shadow-sm transition-all" style="border-bottom: 1px solid #f1f5f9;">
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold me-3 text-white" style="background: linear-gradient(135deg, #818cf8 0%, #4f46e5 100%); width: 42px; height: 42px; font-size: 1rem;">
                                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-dark">{{ $student->name }}</h6>
                                                    <span class="badge bg-light text-secondary mt-1 border" style="font-size: 0.7rem; border-radius: 4px;">ID: #{{ $student->id }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 text-secondary small fw-medium">
                                            {{ $student->email }}
                                        </td>
                                        <td class="py-3">
                                            <span class="badge bg-light text-dark px-2.5 py-1.5 border small fw-semibold" style="border-radius: 6px;">{{ $student->grade ?? 'N/A' }}</span>
                                        </td>
                                        <td class="py-3">
                                            <div class="d-flex flex-wrap gap-1">
                                                @forelse($student->studentSubjects as $subject)
                                                    <span class="badge bg-indigo-light text-indigo border-indigo-subtle px-2 py-1" style="font-size: 0.75rem; border-radius: 6px;">{{ $subject->name }}</span>
                                                @empty
                                                    <span class="text-muted small">Not Enrolled</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="py-3 text-secondary small">
                                            {{ $student->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <button class="btn btn-outline-danger btn-sm border-0 px-3 py-1.5" style="border-radius: 0.5rem;" data-bs-toggle="modal" data-bs-target="#deleteStudentModal{{ $student->id }}">
                                                <i class="bi bi-trash-fill me-1"></i> Remove
                                            </button>
                                        </td>
                                    </tr>

                                    {{-- Delete Student Confirmation Modal --}}
                                    <div class="modal fade" id="deleteStudentModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
                                                <div class="modal-body p-4 text-center">
                                                    <div class="d-inline-flex align-items-center justify-content-center bg-danger-light text-danger rounded-circle mb-3" style="width: 64px; height: 64px; font-size: 1.8rem; background: #fee2e2;">
                                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                                    </div>
                                                    <h5 class="fw-bold text-dark mb-2">Remove Student?</h5>
                                                    <p class="text-secondary small mb-4">Are you absolutely sure you want to remove <strong>{{ $student->name }}</strong>? This will permanently delete their student account and cascade-remove all their attempts, quiz results, and queries.</p>
                                                    <div class="d-flex gap-3 justify-content-center">
                                                        <button type="button" class="btn btn-light px-4 py-2 fw-semibold text-secondary" data-bs-dismiss="modal" style="border-radius: 0.5rem;">Cancel</button>
                                                        <form method="POST" action="{{ route('admin.users.destroy', $student->id) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger px-4 py-2 fw-semibold text-white border-0" style="background: #dc2626; border-radius: 0.5rem;">Yes, Remove User</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-people-fill display-4 d-block mb-3 opacity-25"></i>
                                            No students found matching your search.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($students->hasPages())
                        <div class="card-footer bg-white border-0 py-3 px-4">
                            {{ $students->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

</div>

<style>
    /* Styling Nav Pills for Admin tab switcher */
    #adminUserTabs .nav-link {
        color: #64748b;
        background: transparent;
        transition: all 0.2s ease-in-out;
    }
    #adminUserTabs .nav-link.active {
        color: #fff !important;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.15) !important;
    }
    #adminUserTabs .nav-link:hover:not(.active) {
        background: #f1f5f9;
        color: #334155;
    }
    .bg-indigo-subtle {
        background-color: #e0e7ff;
    }
    .text-indigo {
        color: #4338ca;
    }
    .border-indigo-subtle {
        border: 1px solid #c7d2fe !important;
    }
    .bg-indigo-light {
        background-color: rgba(99, 102, 241, 0.08);
    }
</style>
@endsection
