<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>EduSmart - @yield('title', 'Smart Education Platform')</title>

    {{-- Google Font: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- SweetAlert2 --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root {
            --edu-primary: #1E1B4B;
            --edu-primary-rgb: 30, 27, 75;
            --edu-primary-dark: #111033;
            --edu-primary-light: #4338CA;
            --edu-primary-light-bg: #EDE9FE;
            --edu-indigo: var(--edu-primary);
            --edu-indigo-rgb: var(--edu-primary-rgb);
            --edu-indigo-dark: var(--edu-primary-dark);
            --edu-indigo-light: var(--edu-primary-light);
            --edu-indigo-light-bg: var(--edu-primary-light-bg);
            --edu-teal: var(--edu-primary);
            --edu-teal-rgb: var(--edu-primary-rgb);
            --edu-teal-dark: var(--edu-primary-dark);
            --edu-teal-light: var(--edu-primary-light);
            --edu-teal-light-bg: var(--edu-primary-light-bg);
            --edu-ink: #0F172A;
            --edu-bg: #F1F5F9;
            --sidebar-width: 260px;
            --topbar-height: 65px;
            --card-shadow: 0 12px 32px rgba(15,23,42,.08), 0 1px 2px rgba(15,23,42,.05);
            --card-shadow-hover: 0 20px 44px rgba(15,23,42,.14), 0 8px 18px rgba(79,70,229,.10);
            --card-shadow-active: 0 24px 54px rgba(15,23,42,.18), 0 10px 24px rgba(8,145,178,.12);
            --transition-fast: 0.18s cubic-bezier(.4,0,.2,1);
            --transition-smooth: 0.3s cubic-bezier(.4,0,.2,1);
            --transition-spring: 0.45s cubic-bezier(.34,1.56,.64,1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--edu-bg);
            color: var(--edu-ink);
            overflow-x: hidden;
            letter-spacing: 0;
        }

        /* ─── Sidebar ─── */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            z-index: 1050;
            transition: transform var(--transition-smooth);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            box-shadow: 12px 0 34px rgba(15, 23, 42, 0.20);
            background: linear-gradient(180deg, #1E1B4B 0%, #1a1740 40%, #151231 100%) !important;
        }

        .sidebar .sidebar-brand {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
        }

        .sidebar .sidebar-brand h4 {
            color: #fff;
            font-weight: 800;
            margin: 0;
            font-size: 1.4rem;
            letter-spacing: -0.03em;
        }

        .sidebar .sidebar-brand i {
            font-size: 1.6rem;
            color: #fff;
            background: rgba(255,255,255,.18);
            padding: 0.4rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar .nav-section {
            padding: 1.25rem 0;
            flex: 1;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.75rem 1rem;
            margin: 0.25rem 0.75rem;
            color: rgba(255, 255, 255, 0.82);
            font-size: 0.92rem;
            font-weight: 500;
            border-radius: 0.6rem;
            transition: all var(--transition-smooth);
            text-decoration: none;
            position: relative;
            letter-spacing: 0.01em;
        }

        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.16);
            transform: translateX(4px);
            box-shadow: 0 8px 18px rgba(0,0,0,.12);
        }

        .sidebar .nav-link.active {
            color: #0F172A;
            background: #FFFFFF;
            font-weight: 600;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6), 0 12px 24px rgba(0, 0, 0, 0.16);
            backdrop-filter: blur(4px);
        }

        .sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: -0.75rem;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            border-radius: 0 4px 4px 0;
            background: linear-gradient(180deg, #818CF8, #6366F1);
            box-shadow: 0 0 12px rgba(99, 102, 241, 0.5);
        }

        .sidebar .nav-link i {
            font-size: 1.2rem;
            width: 1.5rem;
            text-align: center;
            transition: transform 0.2s;
        }

        .sidebar .nav-link:hover i {
            transform: scale(1.1);
        }

        .sidebar .sidebar-footer {
            padding: 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar .user-card {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem;
            border-radius: 0.5rem;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .sidebar .user-card .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .sidebar .user-card .user-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar .user-card .user-info .name {
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar .user-card .user-info .role {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.72rem;
            text-transform: capitalize;
            font-weight: 500;
        }

        /* ─── Topbar ─── */
        .topbar {
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            height: var(--topbar-height);
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            z-index: 1000;
            border-bottom: 1px solid rgba(148, 163, 184, 0.32);
            box-shadow: 0 10px 30px rgba(15,23,42,.07);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            transition: left var(--transition-smooth);
        }

        .topbar .toggle-sidebar {
            display: none;
            background: none;
            border: none;
            font-size: 1.4rem;
            color: #64748B;
            cursor: pointer;
            padding: 0.25rem;
            margin-right: 0.75rem;
            transition: color 0.2s;
        }

        .topbar .toggle-sidebar:hover {
            color: #1E293B;
        }

        .topbar .search-box {
            flex: 1;
            max-width: 360px;
        }

        .topbar .search-box input {
            background: var(--edu-primary-light-bg);
            border: 1px solid transparent;
            border-radius: 0.5rem;
            padding: 0.5rem 1rem 0.5rem 2.5rem;
            font-size: 0.88rem;
            width: 100%;
            transition: all 0.2s ease;
            color: #1E293B;
        }

        .topbar .search-box input:focus {
            outline: none;
            background: #fff;
            border-color: var(--theme-primary, var(--edu-indigo));
            box-shadow: 0 0 0 4px rgba(var(--edu-primary-rgb), 0.16);
        }

        .topbar .search-box .search-icon {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            font-size: 0.95rem;
        }

        .topbar .topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: auto;
        }

        .topbar .topbar-actions .btn-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: none;
            background: var(--edu-primary-light-bg);
            color: var(--edu-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
        }

        .topbar .topbar-actions .btn-icon:hover {
            background: var(--edu-primary);
            color: #fff;
            transform: translateY(-1px);
        }

        .topbar .topbar-actions .btn-icon .badge-dot {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #EF4444;
            border: 2px solid #fff;
        }

        .topbar .notification-dropdown {
            position: absolute;
            top: calc(100% + 0.5rem);
            right: 0;
            width: 340px;
            background: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
            z-index: 1060;
            overflow: hidden;
        }

        .topbar .notification-dropdown .dropdown-header {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar .notification-dropdown .dropdown-header h6 {
            font-weight: 600;
            margin: 0;
            font-size: 0.9rem;
        }

        .topbar .notification-item {
            display: flex;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #F8FAFC;
            transition: background 0.15s;
            text-decoration: none;
            color: inherit;
        }

        .topbar .notification-item:hover {
            background: #F8FAFC;
        }

        .topbar .notification-item.unread {
            background: #F0F9FF;
        }

        .topbar .user-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            padding: 0.25rem 0.5rem;
            border-radius: 0.5rem;
            transition: background 0.15s;
            border: none;
            background: none;
        }

        .topbar .user-dropdown-toggle:hover {
            background: var(--edu-bg);
        }

        .topbar .user-dropdown-toggle .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .topbar .user-menu {
            position: absolute;
            top: calc(100% + 0.5rem);
            right: 0;
            width: 200px;
            background: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
            z-index: 1060;
            overflow: hidden;
            padding: 0.35rem 0;
        }

        .topbar .user-menu a,
        .topbar .user-menu button {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            width: 100%;
            padding: 0.55rem 1rem;
            font-size: 0.85rem;
            color: #475569;
            text-decoration: none;
            border: none;
            background: none;
            cursor: pointer;
            transition: background 0.15s;
        }

        .topbar .user-menu a:hover,
        .topbar .user-menu button:hover {
            background: #F8FAFC;
            color: #1E293B;
        }

        /* ─── Main Content ─── */
        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: calc(var(--topbar-height) + 1.5rem);
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            padding-bottom: 2rem;
            min-height: 100vh;
            transition: margin-left var(--transition-smooth);
        }

        /* ─── Stats Cards ─── */
        .stats-card {
            background: #fff;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: all var(--transition-spring);
            border: 1px solid rgba(148,163,184,.25);
            border-top: 4px solid var(--card-accent, var(--theme-primary, var(--edu-indigo)));
            position: relative;
        }

        .stats-card:hover {
            transform: translateY(-5px) scale(1.015);
            box-shadow: var(--card-shadow-hover);
            border-color: rgba(226,232,240,.4);
        }

        .stats-card .stats-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.14);
            transition: all 0.3s;
        }

        .stats-card:hover .stats-icon {
            transform: scale(1.1) rotate(3deg);
        }

        .stats-card .stats-value {
            font-size: 1.85rem;
            font-weight: 800;
            color: #0F172A;
            line-height: 1;
            letter-spacing: -0.03em;
        }

        .stats-card .stats-label {
            font-size: 0.82rem;
            color: #64748B;
            font-weight: 600;
            margin-top: 0.35rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* ─── Cards ─── */
        .card {
            border: 1px solid rgba(148,163,184,.24);
            box-shadow: var(--card-shadow);
            border-radius: 1rem;
            transition: all var(--transition-smooth);
            background: rgba(255,255,255,.98);
            overflow: hidden;
        }

        .card:hover {
            box-shadow: var(--card-shadow-hover);
            border-color: rgba(226,232,240,.5);
            transform: translateY(-2px);
        }

        .card-header {
            background: rgba(var(--edu-primary-rgb), .08);
            border-bottom: 1px solid rgba(148,163,184,.18);
            font-weight: 700;
            padding: 1.25rem 1.5rem;
            color: #0F172A;
            letter-spacing: -0.02em;
        }

        /* ─── Notice Ticker ─── */
        .notice-ticker {
            background: linear-gradient(135deg, #1E1B4B 0%, #312E81 50%, #4338CA 100%);
            color: #fff;
            padding: 0.65rem 0;
            overflow: hidden;
            position: relative;
            border-radius: 0.75rem;
            box-shadow: 0 12px 28px rgba(30, 27, 75, 0.25);
        }

        .notice-ticker::before {
            content: '📢';
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            z-index: 2;
        }

        .notice-ticker .ticker-content {
            display: inline-block;
            white-space: nowrap;
            animation: tickerScroll 30s linear infinite;
            padding-left: 2rem;
        }

        @keyframes tickerScroll {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        .notice-ticker .ticker-content span {
            margin-right: 4rem;
            font-size: 0.88rem;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        /* ─── Custom Scrollbar (Slate) ─── */
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(148,163,184,.08);
        }

        ::-webkit-scrollbar-thumb {
            background: #94A3B8;
            border-radius: 99px;
            transition: background var(--transition-fast);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #64748B;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.15);
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.3);
        }

        /* ─── Overlay ─── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 1040;
        }

        /* ─── Table ─── */
        .table th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748B;
            font-weight: 600;
            border-bottom-width: 1px;
        }

        .table td {
            vertical-align: middle;
            font-size: 0.88rem;
            color: #334155;
        }

        /* ─── Badge ─── */
        .badge-status {
            padding: 0.3rem 0.7rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        /* ─── Table Row Hover ─── */
        .table tbody tr {
            transition: background var(--transition-fast);
        }

        .table tbody tr:hover {
            background: rgba(248,250,252,.85);
        }

        /* ─── Smooth Badge ─── */
        .badge {
            transition: all var(--transition-fast);
        }

        /* ─── Page Header ─── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .page-header h2 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--edu-ink);
            margin: 0;
        }

        /* ─── Empty State ─── */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #94A3B8;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state h5 {
            font-weight: 600;
            color: #64748B;
        }

        /* ─── Responsive ─── */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar.show + .sidebar-overlay {
                display: block;
            }

            .topbar {
                left: 0;
            }

            .topbar .toggle-sidebar {
                display: block;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar .search-box {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        /* ─── Premium Visual Helper Classes ─── */
        /* Educator (Royal Amethyst) Helpers */
        .btn-edu-primary {
            background: var(--edu-primary) !important;
            border: none !important;
            color: #fff !important;
            font-weight: 600;
            border-radius: 0.5rem !important;
            padding: 0.55rem 1.25rem;
            box-shadow: 0 10px 24px rgba(var(--edu-primary-rgb), 0.28) !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        .btn-edu-primary:hover {
            transform: translateY(-2px) !important;
            background: var(--edu-primary-dark) !important;
            box-shadow: 0 14px 30px rgba(var(--edu-primary-rgb), 0.36) !important;
            color: #fff !important;
        }
        .btn-edu-outline {
            border: 1.5px solid var(--edu-primary) !important;
            color: var(--edu-primary) !important;
            background: rgba(var(--edu-primary-rgb), .08) !important;
            font-weight: 600;
            border-radius: 0.5rem !important;
            padding: 0.55rem 1.25rem;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        .btn-edu-outline:hover {
            background: var(--edu-primary) !important;
            color: #fff !important;
            transform: translateY(-2px) !important;
        }
        .text-edu-indigo {
            color: var(--edu-primary) !important;
        }
        .bg-edu-indigo-light {
            background-color: var(--edu-indigo-light-bg) !important;
            color: var(--edu-indigo) !important;
        }

        .bg-indigo-light-bg {
            background-color: var(--edu-indigo-light-bg) !important;
        }

        .border-indigo {
            border-color: rgba(var(--edu-indigo-rgb), .42) !important;
        }

        .border-indigo-subtle {
            border-color: rgba(var(--edu-indigo-rgb), .24) !important;
        }

        /* Student (Seafoam Teal) Helpers */
        .btn-student-primary {
            background: var(--edu-primary) !important;
            border: none !important;
            color: #fff !important;
            font-weight: 600;
            border-radius: 0.5rem !important;
            padding: 0.55rem 1.25rem;
            box-shadow: 0 10px 24px rgba(var(--edu-primary-rgb), 0.28) !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        .btn-student-primary:hover {
            transform: translateY(-2px) !important;
            background: var(--edu-primary-dark) !important;
            box-shadow: 0 14px 30px rgba(var(--edu-primary-rgb), 0.36) !important;
            color: #fff !important;
        }
        .btn-student-outline {
            border: 1.5px solid var(--edu-primary) !important;
            color: var(--edu-primary) !important;
            background: rgba(var(--edu-primary-rgb), .08) !important;
            font-weight: 600;
            border-radius: 0.5rem !important;
            padding: 0.55rem 1.25rem;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        .btn-student-outline:hover {
            background: var(--edu-primary) !important;
            color: #fff !important;
            transform: translateY(-2px) !important;
        }
        .text-edu-teal {
            color: var(--edu-primary) !important;
        }
        .bg-edu-teal-light {
            background-color: var(--edu-teal-light-bg) !important;
            color: var(--edu-teal) !important;
        }

        .border-teal-subtle {
            border-color: rgba(var(--edu-teal-rgb), .24) !important;
        }

        .badge.bg-edu-indigo-light,
        .badge.bg-indigo-light-bg,
        .badge.bg-edu-teal-light {
            font-weight: 700;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.55);
        }

        .bg-light {
            background-color: #EFF6FF !important;
        }

        .btn-light {
            background: #EFF6FF !important;
            border-color: rgba(var(--edu-primary-rgb), .18) !important;
            color: #1E3A8A !important;
            font-weight: 600;
        }

        .btn-light:hover {
            background: #DBEAFE !important;
            color: #172554 !important;
        }

        .form-control.bg-light,
        .form-select.bg-light,
        .input-group-text.bg-light {
            background-color: var(--edu-primary-light-bg) !important;
        }

        /* ─── Topbar Role Badges ─── */
        .role-badge-educator {
            font-size: 0.68rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            box-shadow: 0 2px 8px rgba(124, 58, 237, 0.3);
            white-space: nowrap;
        }

        .role-badge-student {
            font-size: 0.68rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
            white-space: nowrap;
        }

        .role-badge-admin {
            font-size: 0.68rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
            white-space: nowrap;
        }
    </style>

    @yield('styles')
</head>
<body>
    @yield('body')

    {{-- Bootstrap 5.3 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        /* CSRF setup for fetch */
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        /* Global delete confirmation */
        function confirmDelete(formId, itemName = 'this item') {
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete ${itemName}. This cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#64748B',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                customClass: { popup: 'rounded-3' }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        /* Sidebar toggle */
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('show');
        }
    </script>

    @yield('scripts')
</body>
</html>
