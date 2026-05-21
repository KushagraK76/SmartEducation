{{-- Notification Bell Component --}}
{{-- Usage: <x-notification-bell /> --}}
{{-- Works for both educator and student layouts --}}

<div class="position-relative" x-data="{
    open: false,
    unreadCount: 0,
    notifications: [],
    loading: false,
    init() {
        this.fetchUnreadCount();
        this.fetchNotifications();
        // Poll every 30 seconds for new notifications
        setInterval(() => { this.fetchUnreadCount(); }, 30000);
    },
    fetchUnreadCount() {
        fetch('/notifications/unread-count', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '' }
        })
        .then(r => r.json())
        .then(d => this.unreadCount = d.count || 0)
        .catch(() => {});
    },
    fetchNotifications() {
        fetch('/notifications', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '' }
        })
        .then(r => r.json())
        .then(d => {
            if (Array.isArray(d)) {
                this.notifications = d.slice(0, 5);
            } else if (d.data && Array.isArray(d.data)) {
                this.notifications = d.data.slice(0, 5);
            }
        })
        .catch(() => {});
    },
    markAllRead() {
        this.loading = true;
        fetch('/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '',
                'Content-Type': 'application/json'
            }
        })
        .then(() => {
            this.unreadCount = 0;
            this.notifications = this.notifications.map(n => ({ ...n, read_at: new Date().toISOString() }));
            this.loading = false;
        })
        .catch(() => { this.loading = false; });
    },
    timeAgo(dateStr) {
        if (!dateStr) return '';
        const seconds = Math.floor((new Date() - new Date(dateStr)) / 1000);
        if (seconds < 60) return 'Just now';
        const minutes = Math.floor(seconds / 60);
        if (minutes < 60) return minutes + 'm ago';
        const hours = Math.floor(minutes / 60);
        if (hours < 24) return hours + 'h ago';
        const days = Math.floor(hours / 24);
        return days + 'd ago';
    }
}">
    {{-- Bell Button --}}
    <button class="btn position-relative border-0 bg-transparent p-2"
            @click="open = !open"
            style="font-size: 1.25rem; color: #64748B; transition: color 0.2s;"
            onmouseover="this.style.color='var(--theme-primary, var(--edu-indigo))'"
            onmouseout="this.style.color='#64748B'"
            aria-label="Notifications">
        <i class="bi bi-bell"></i>

        {{-- Red Unread Badge --}}
        <span x-show="unreadCount > 0" x-cloak
              x-text="unreadCount > 99 ? '99+' : unreadCount"
              class="position-absolute translate-middle badge rounded-pill"
              style="top: 4px; right: -2px; font-size: 0.6rem; min-width: 18px; padding: 2px 5px; background: #EF4444; color: #fff; border: 2px solid #fff; line-height: 1.2;">
        </span>
    </button>

    {{-- Dropdown --}}
    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform -translate-y-2 scale-95"
         x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 transform translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 transform -translate-y-2 scale-95"
         @click.away="open = false"
         class="position-absolute end-0 mt-2 shadow-lg"
         style="width: 340px; border-radius: 0.75rem; background: #fff; border: 1px solid #E2E8F0; z-index: 1050; overflow: hidden;">

        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between px-3 py-2" style="border-bottom: 1px solid #F1F5F9; background: #FAFBFC;">
            <h6 class="mb-0 fw-bold" style="font-size: 0.9rem; color: #1E293B;">
                <i class="bi bi-bell-fill me-1" style="color: var(--theme-primary, var(--edu-indigo));"></i> Notifications
            </h6>
            <button @click="markAllRead()" :disabled="loading || unreadCount === 0"
                    class="btn btn-sm border-0 px-2 py-0"
                    style="font-size: 0.72rem; color: var(--theme-primary, var(--edu-indigo)); background: transparent; opacity: 0.8;"
                    onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">
                <i class="bi bi-check2-all me-1"></i> Mark all read
            </button>
        </div>

        {{-- Notifications List --}}
        <div style="max-height: 320px; overflow-y: auto;">
            <template x-if="notifications.length === 0">
                <div class="text-center py-4" style="color: #94A3B8;">
                    <i class="bi bi-bell-slash d-block mb-2" style="font-size: 1.8rem; opacity: 0.4;"></i>
                    <div style="font-size: 0.85rem;">No notifications yet</div>
                </div>
            </template>

            <template x-for="(notif, index) in notifications" :key="index">
                <a :href="notif.data?.url || '#'"
                   class="d-flex align-items-start gap-2 px-3 py-2 text-decoration-none"
                   :style="(!notif.read_at ? 'background: var(--theme-primary-light-bg, var(--edu-indigo-light-bg));' : '') + 'border-bottom: 1px solid #F8FAFC; transition: background 0.15s;'"
                   onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background=''">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--theme-primary-light-bg, var(--edu-indigo-light-bg)); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="bi bi-info-circle" style="color: var(--theme-primary, var(--edu-indigo)); font-size: 0.9rem;"></i>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div x-text="notif.data?.message || 'New notification'"
                             :style="'font-size: 0.82rem; color: #334155; font-weight: ' + (!notif.read_at ? '600' : '400') + '; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;'">
                        </div>
                        <div x-text="timeAgo(notif.created_at)"
                             style="font-size: 0.7rem; color: #94A3B8; margin-top: 0.15rem;">
                        </div>
                    </div>
                    <span x-show="!notif.read_at" x-cloak
                          style="width: 8px; height: 8px; border-radius: 50%; background: var(--theme-primary, var(--edu-indigo)); flex-shrink: 0; margin-top: 6px;"></span>
                </a>
            </template>
        </div>

        {{-- Footer --}}
        <div class="text-center py-2" style="border-top: 1px solid #F1F5F9; background: #FAFBFC;">
            <a href="/notifications" class="text-decoration-none fw-semibold" style="font-size: 0.8rem; color: var(--theme-primary, var(--edu-indigo));">
                View All Notifications <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
