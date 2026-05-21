@extends('layouts.app')

@section('title')
    @yield('page-title', 'Educator')
@endsection

@section('body')
<div x-data="{ notifOpen: false, userMenuOpen: false, unreadCount: 0, notifications: [] }"
     x-init="
        fetch('/notifications/unread-count', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': window.csrfToken }})
            .then(r => r.json()).then(d => unreadCount = d.count || 0).catch(() => {});
     "
     @click.away="notifOpen = false; userMenuOpen = false"
     style="--theme-primary: var(--edu-indigo); --theme-primary-dark: var(--edu-indigo-dark); --theme-primary-light-bg: var(--edu-indigo-light-bg);">

    {{-- Sidebar --}}
    <aside id="sidebar" class="sidebar" style="background: var(--edu-primary);">
        <div class="sidebar-brand">
            <i class="bi bi-mortarboard-fill"></i>
            <h4>EduSmart</h4>
        </div>

        <nav class="nav-section">
            <a href="{{ route('educator.dashboard') }}"
               class="nav-link {{ request()->routeIs('educator.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('educator.quizzes.index') }}"
               class="nav-link {{ request()->routeIs('educator.quizzes.*') ? 'active' : '' }}">
                <i class="bi bi-journal-check"></i>
                <span>Quizzes</span>
            </a>
            <a href="{{ route('educator.classes.index') }}"
               class="nav-link {{ request()->routeIs('educator.classes.*') ? 'active' : '' }}">
                <i class="bi bi-camera-video"></i>
                <span>Online Classes</span>
            </a>
            <a href="{{ route('educator.doubts.index') }}"
               class="nav-link {{ request()->routeIs('educator.doubts.*') ? 'active' : '' }}">
                <i class="bi bi-question-circle"></i>
                <span>Doubts</span>
            </a>
            <a href="{{ route('educator.notices.index') }}"
               class="nav-link {{ request()->routeIs('educator.notices.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone"></i>
                <span>Notices</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar" style="background: #fff; color: var(--edu-primary); box-shadow: 0 8px 18px rgba(var(--edu-primary-rgb), .32);">
                    {{ strtoupper(substr(auth()->user()->name ?? 'E', 0, 1)) }}
                </div>
                <div class="user-info">
                    <div class="name">{{ auth()->user()->name ?? 'Educator' }}</div>
                    <div class="role">Educator</div>
                </div>
            </div>
        </div>
    </aside>

    {{-- Sidebar Overlay (mobile) --}}
    <div class="sidebar-overlay" onclick="closeSidebar()"></div>

    {{-- Topbar --}}
    <header class="topbar">
        <button class="toggle-sidebar" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>

        <div class="search-box position-relative d-none d-md-block">
            <i class="bi bi-search search-icon"></i>
            <input type="text" placeholder="Search anything..." class="form-control">
        </div>

        <div class="topbar-actions">
            {{-- Notifications --}}
            <x-notification-bell />

            {{-- User Menu --}}
            <div class="position-relative">
                <button class="user-dropdown-toggle" @click="userMenuOpen = !userMenuOpen; notifOpen = false">
                    <div class="avatar" style="background: var(--edu-primary); box-shadow: 0 8px 18px rgba(var(--edu-primary-rgb), .30);">
                        {{ strtoupper(substr(auth()->user()->name ?? 'E', 0, 1)) }}
                    </div>
                    <span class="d-none d-md-inline" style="font-size: 0.85rem; font-weight: 500; color: #334155;">
                        {{ auth()->user()->name ?? 'Educator' }}
                    </span>
                    <span class="d-none d-md-inline-flex align-items-center gap-1 role-badge-educator">
                        <i class="bi bi-person-workspace" style="font-size: 0.65rem;"></i> Educator
                    </span>
                    <i class="bi bi-chevron-down" style="font-size: 0.7rem; color: #94A3B8;"></i>
                </button>

                <div class="user-menu" x-show="userMenuOpen" x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 transform -translate-y-1"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     @click.away="userMenuOpen = false">
                    <a href="{{ route('notifications.index') }}">
                        <i class="bi bi-bell"></i> Notifications
                    </a>
                    <hr class="my-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="main-content">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert" style="border-radius: 0.5rem; border: none; background: #F0FDF4; color: #166534;">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert" style="border-radius: 0.5rem; border: none; background: #FEF2F2; color: #991B1B;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>
@endsection
