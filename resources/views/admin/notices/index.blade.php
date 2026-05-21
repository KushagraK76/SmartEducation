@extends('layouts.admin')

@section('page-title', 'Announcements')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1" style="letter-spacing: -0.03em;">System Announcements</h2>
            <p class="text-muted mb-0">Create and manage global notices broadcasted to all students and educators.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.notices.create') }}" class="btn btn-primary px-4 py-2 border-0 fw-semibold text-white d-inline-flex align-items-center gap-2" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 0.5rem; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);">
                <i class="bi bi-plus-lg"></i>
                <span>New Announcement</span>
            </a>
        </div>
    </div>

    {{-- Notices Table/List Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 1.25rem; overflow: hidden;">
        <div class="card-header bg-white border-0 py-3 px-4">
            <h5 class="fw-bold text-dark mb-0">Published Announcements</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="min-width: 800px;">
                    <thead class="table-light text-secondary uppercase font-semibold small" style="letter-spacing: 0.05em;">
                        <tr>
                            <th class="ps-4 py-3" style="width: 250px;">Title</th>
                            <th class="py-3">Message Snippet</th>
                            <th class="py-3" style="width: 150px;">Posted Date</th>
                            <th class="pe-4 py-3 text-end" style="width: 120px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($notices as $notice)
                            <tr class="hover-shadow-sm transition-all" style="border-bottom: 1px solid #f1f5f9;">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 p-2 me-3 d-flex align-items-center justify-content-center text-white" style="background: rgba(239, 68, 68, 0.1); color: #ef4444 !important; width: 40px; height: 40px;">
                                            <i class="bi bi-megaphone-fill" style="font-size: 1.2rem;"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.95rem;">{{ $notice->title }}</h6>
                                            <span class="badge bg-danger-light text-danger mt-1 small" style="font-size: 0.65rem; border-radius: 4px; background-color: #fee2e2;">GLOBAL NOTICE</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 text-secondary small" style="max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ Str::limit($notice->message, 90) }}
                                </td>
                                <td class="py-3 text-secondary small">
                                    {{ $notice->created_at->format('M d, Y • h:i A') }}
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <button class="btn btn-outline-danger btn-sm border-0 px-3 py-1.5" style="border-radius: 0.5rem;" data-bs-toggle="modal" data-bs-target="#deleteNoticeModal{{ $notice->id }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>

                            {{-- Delete Notice Confirmation Modal --}}
                            <div class="modal fade" id="deleteNoticeModal{{ $notice->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
                                        <div class="modal-body p-4 text-center">
                                            <div class="d-inline-flex align-items-center justify-content-center bg-danger-light text-danger rounded-circle mb-3" style="width: 64px; height: 64px; font-size: 1.8rem; background: #fee2e2;">
                                                <i class="bi bi-trash"></i>
                                            </div>
                                            <h5 class="fw-bold text-dark mb-2">Delete Announcement?</h5>
                                            <p class="text-secondary small mb-4">Are you sure you want to delete this notice? Students and educators will no longer be able to view it from their dashboards.</p>
                                            <div class="d-flex gap-3 justify-content-center">
                                                <button type="button" class="btn btn-light px-4 py-2 fw-semibold text-secondary" data-bs-dismiss="modal" style="border-radius: 0.5rem;">Cancel</button>
                                                <form method="POST" action="{{ route('admin.notices.destroy', $notice->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger px-4 py-2 fw-semibold text-white border-0" style="background: #dc2626; border-radius: 0.5rem;">Delete Notice</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-megaphone-fill display-4 d-block mb-3 opacity-25" style="color: #ef4444;"></i>
                                    You have not published any system announcements yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($notices->hasPages())
                <div class="card-footer bg-white border-0 py-3 px-4">
                    {{ $notices->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
