@extends(auth()->user()->role === 'educator' ? 'layouts.educator' : 'layouts.student')

@section('page-title', 'Notifications')

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <h2>Notifications</h2>
        @if(auth()->user()->unreadNotifications->count() > 0)
            <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-light border" style="border-radius: 0.5rem;">
                    <i class="bi bi-check-all me-1"></i> Mark all as read
                </button>
            </form>
        @endif
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($notifications as $notification)
                            <div class="list-group-item p-3 d-flex align-items-start justify-content-between gap-3 border-0 border-bottom {{ $notification->read_at ? '' : 'bg-light' }}">
                                <div class="d-flex gap-3 align-items-start">
                                    <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 42px; height: 42px; background-color: var(--edu-primary-light-bg);">
                                        <i class="bi bi-bell-fill fs-5" style="color: var(--edu-primary);"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.92rem;">
                                            {{ $notification->data['message'] ?? 'New Notification' }}
                                        </h6>
                                        <p class="text-muted small mb-0">{{ $notification->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    @if(isset($notification->data['url']))
                                        <a href="{{ $notification->data['url'] }}" class="btn btn-sm btn-outline-primary py-1" style="border-radius: 0.5rem; font-size: 0.75rem; border-color: var(--edu-primary); color: var(--edu-primary);">
                                            Go to view
                                        </a>
                                    @endif
                                    @if(!$notification->read_at)
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-light py-1 text-secondary" style="border-radius: 0.5rem; font-size: 0.75rem;" title="Mark as Read">
                                                <i class="bi bi-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="empty-state py-5">
                                <i class="bi bi-bell-slash text-muted" style="font-size: 2.5rem; opacity: 0.4;"></i>
                                <h5 class="mt-3">No notifications</h5>
                                <p class="text-muted small">You are all caught up!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="mt-3">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
