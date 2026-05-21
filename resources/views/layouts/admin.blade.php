@extends('layouts.app')

@section('title')
    @yield('page-title', 'Admin Portal')
@endsection

@section('body')
<div x-data="{ notifOpen: false, userMenuOpen: false, unreadCount: 0, notifications: [] }"
     @click.away="notifOpen = false; userMenuOpen = false"
     style="--theme-primary: #1e293b; --theme-primary-dark: #0f172a; --theme-primary-light-bg: #f1f5f9;">

    {{-- Sidebar --}}
    <aside id="sidebar" class="sidebar shadow" style="background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%); border-right: 1px solid rgba(255,255,255,0.05);">
        <div class="sidebar-brand">
            <i class="bi bi-shield-lock-fill text-danger"></i>
            <h4 class="text-white">EduSmart Admin</h4>
        </div>

        <nav class="nav-section">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" style="color: rgba(255,255,255,0.7); font-weight: 500;">
                <i class="bi bi-speedometer2 text-danger"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.notices.index') }}"
               class="nav-link {{ request()->routeIs('admin.notices.*') ? 'active' : '' }}" style="color: rgba(255,255,255,0.7); font-weight: 500;">
                <i class="bi bi-megaphone text-danger"></i>
                <span>Notices</span>
            </a>
        </nav>

        <div class="sidebar-footer" style="border-top: 1px solid rgba(255,255,255,0.05); background: rgba(0,0,0,0.2);">
            <div class="user-card">
                <div class="user-avatar text-white" style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); box-shadow: 0 8px 18px rgba(239, 68, 68, .25);">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="user-info">
                    <div class="name text-white">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="role text-danger-emphasis small fw-semibold">Administrator</div>
                </div>
            </div>
        </div>
    </aside>

    {{-- Sidebar Overlay (mobile) --}}
    <div class="sidebar-overlay" onclick="closeSidebar()"></div>

    {{-- Topbar --}}
    <header class="topbar border-bottom" style="background: rgba(255,255,255,0.85); backdrop-filter: blur(12px);">
        <button class="toggle-sidebar" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>

        <div class="search-box position-relative d-none d-md-block">
            <i class="bi bi-search search-icon"></i>
            <input type="text" placeholder="Search system logs or users..." class="form-control bg-light border-0" disabled>
        </div>

        <div class="topbar-actions">
            {{-- User Menu --}}
            <div class="position-relative">
                <button class="user-dropdown-toggle" @click="userMenuOpen = !userMenuOpen; notifOpen = false">
                    <div class="avatar text-white" style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); box-shadow: 0 8px 18px rgba(239, 68, 68, .20);">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <span class="d-none d-md-inline" style="font-size: 0.85rem; font-weight: 500; color: #334155;">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>
                    <span class="d-none d-md-inline-flex align-items-center gap-1 role-badge-admin">
                        <i class="bi bi-shield-check" style="font-size: 0.65rem;"></i> Admin
                    </span>
                    <i class="bi bi-chevron-down" style="font-size: 0.7rem; color: #94A3B8;"></i>
                </button>

                <div class="user-menu" x-show="userMenuOpen" x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 transform -translate-y-1"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     @click.away="userMenuOpen = false">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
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

<style>
    /* Styling active nav-link for admin */
    .sidebar .nav-link.active {
        background: rgba(239, 68, 68, 0.1) !important;
        border-left: 4px solid #ef4444 !important;
        color: #fff !important;
    }
    .sidebar .nav-link:hover {
        background: rgba(255, 255, 255, 0.05);
        color: #fff !important;
    }
</style>
@endsection
