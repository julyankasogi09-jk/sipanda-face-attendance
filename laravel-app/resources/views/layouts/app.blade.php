<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#24489D">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smkn1.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Absensi') — SMKN 1 Trimurjo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">

    @stack('styles')

    <style>
        :root {
            --brand: #24489D;
            --brand-dark: #193475;
            --brand-hover: #1C3A80;
            --brand-soft: #EEF2FB;
            --brand-soft-border: #C5D2EE;
            --gold: #F4C430;
            --canvas: #F3F5F9;
            --surface: #FFFFFF;
            --border: #E2E7F0;
            --border-strong: #CBD3E1;
            --ink: #141B2D;
            --ink-muted: #58647A;
            --ink-subtle: #7E899E;
            --danger: #B42318;
            --danger-soft: #FEF3F2;
            --warn: #B54708;
            --warn-soft: #FFFAEB;
            --info: #175CD3;
            --info-soft: #EFF8FF;
            --ok: #067647;
            --ok-soft: #ECFDF3;
            --sidebar-w: 248px;
            --topbar-h: 56px;
            --bottomnav-h: 64px;
        }

        * {
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--canvas);
            color: var(--ink);
            font-size: 0.9rem;
            line-height: 1.5;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Numeric alignment */
        code, .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.82em;
            background-color: #F0F2F0;
            color: #2B3530;
            padding: 0.14em 0.42em;
            border-radius: 5px;
        }

        /* ===== Desktop Sidebar ===== */
        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .app-sidebar {
            width: var(--sidebar-w);
            background-color: var(--surface);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 62px;
            bottom: 0;
            left: 0;
            z-index: 1020;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            transform: translateX(0);
            transition: transform 0.22s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.2s ease;
        }

        body.sidebar-collapsed .app-sidebar {
            transform: translateX(-100%);
            opacity: 0.4;
            pointer-events: none;
        }

        .btn-sidebar-toggle {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--ink);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
            flex-shrink: 0;
        }

        .btn-sidebar-toggle:hover {
            background: var(--brand-soft);
            border-color: var(--brand-soft-border);
            color: var(--brand);
        }

        .btn-sidebar-toggle:active {
            transform: scale(0.94);
        }

        .sidebar-toggle-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 0.9rem 0.4rem;
            border-bottom: 1px solid #F1F4F8;
        }

        .sidebar-toggle-float {
            position: fixed;
            top: 72px;
            left: 12px;
            z-index: 1019;
            opacity: 0;
            transform: translateX(-8px);
            pointer-events: none;
            box-shadow: 0 4px 12px rgba(20, 27, 45, 0.08);
            transition: opacity 0.2s ease, transform 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body.sidebar-collapsed .sidebar-toggle-float {
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
        }

        body.sidebar-collapsed .app-content {
            padding-left: 3.75rem;
        }

        @media (max-width: 767.98px) {
            .sidebar-toggle-float {
                display: none !important;
            }
            body.sidebar-collapsed .app-content {
                padding-left: 0.9rem;
            }
        }

        .sidebar-brand {
            padding: 1.15rem 1.1rem 1rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--ink);
        }

        .brand-logo {
            width: 34px;
            height: auto;
            object-fit: contain;
            flex-shrink: 0;
            display: block;
        }

        /* ===== Desktop Full-Width Blue Topbar ===== */
        .desktop-topbar {
            display: flex;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 62px;
            background: linear-gradient(90deg, #1E3D88 0%, #24489D 55%, #2B55B5 100%);
            border-bottom: 3px solid var(--gold);
            color: #FFFFFF;
            z-index: 1035;
            padding: 0 1.35rem;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(25, 52, 117, 0.18);
        }

        .desktop-topbar .topbar-brand {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: #FFFFFF;
        }

        .desktop-topbar .topbar-brand-name {
            font-weight: 700;
            font-size: 0.96rem;
            line-height: 1.15;
            color: #FFFFFF;
        }

        .desktop-topbar .topbar-brand-sub {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.2;
        }

        .desktop-topbar .topbar-user {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            color: #FFFFFF;
            text-decoration: none;
            padding: 0.3rem 0.55rem;
            border-radius: 8px;
            transition: background-color 0.14s ease;
        }

        .desktop-topbar .topbar-user:hover {
            background-color: rgba(255, 255, 255, 0.12);
        }

        .desktop-topbar .user-avatar {
            background-color: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.35);
            color: #FFFFFF;
        }

        .brand-name {
            font-weight: 700;
            font-size: 0.9rem;
            line-height: 1.2;
            color: var(--ink);
        }

        .brand-sub {
            font-size: 0.72rem;
            color: var(--ink-subtle);
            line-height: 1.25;
        }

        .sidebar-nav {
            padding: 0.75rem 0.65rem;
            flex: 1;
        }

        .nav-group-label {
            font-size: 0.67rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--ink-subtle);
            padding: 0.85rem 0.65rem 0.3rem;
        }
        .nav-group-label:first-child {
            padding-top: 0.25rem;
        }

        .app-nav .nav-link {
            color: var(--ink-muted);
            font-size: 0.86rem;
            font-weight: 500;
            padding: 0.56rem 0.72rem;
            border-radius: 8px;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: background-color 0.14s ease, color 0.14s ease;
        }

        .app-nav .nav-link i {
            font-size: 1.02rem;
            width: 18px;
            text-align: center;
            color: var(--ink-subtle);
            transition: color 0.14s ease;
        }

        .app-nav .nav-link:hover {
            background-color: #F2F4F2;
            color: var(--ink);
        }

        .app-nav .nav-link:hover i {
            color: var(--ink);
        }

        .app-nav .nav-link.active {
            background-color: var(--brand-soft);
            color: var(--brand);
            font-weight: 600;
            position: relative;
        }

        .app-nav .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 7px;
            bottom: 7px;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background-color: var(--brand);
        }

        .app-nav .nav-link.active i {
            color: var(--brand);
        }

        .sidebar-user {
            border-top: 1px solid var(--border);
            padding: 0.85rem 0.9rem;
            background-color: #FAFBFA;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: var(--brand-soft);
            border: 1px solid var(--brand-soft-border);
            color: var(--brand);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        /* ===== Main Area ===== */
        .app-main {
            flex: 1;
            min-width: 0;
            margin-left: var(--sidebar-w);
            margin-top: 62px;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body.sidebar-collapsed .app-main {
            margin-left: 0;
        }

        body.sidebar-collapsed .app-content {
            max-width: 1440px;
            margin-left: auto;
            margin-right: auto;
        }

        .app-content {
            padding: 1.5rem 1.75rem 2.25rem;
            width: 100%;
            max-width: 1320px;
        }

        /* ===== Mobile Top Bar & Bottom Nav ===== */
        .mobile-topbar {
            display: none;
            position: sticky;
            top: 0;
            z-index: 1030;
            height: var(--topbar-h);
            background: linear-gradient(90deg, #1E3D88 0%, #24489D 100%);
            border-bottom: 2.5px solid var(--gold);
            color: #FFFFFF;
            padding: 0 0.85rem;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(25, 52, 117, 0.18);
        }

        .mobile-bottomnav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            background-color: var(--surface);
            border-top: 1px solid var(--border);
            padding-bottom: env(safe-area-inset-bottom, 0px);
            box-shadow: 0 -2px 10px rgba(15, 23, 20, 0.04);
        }

        .mobile-bottomnav-inner {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            height: var(--bottomnav-h);
        }

        .mobile-bottomnav a,
        .mobile-bottomnav button {
            appearance: none;
            border: 0;
            background: transparent;
            color: var(--ink-subtle);
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            font-size: 0.67rem;
            font-weight: 500;
            padding: 0.35rem 0.2rem;
            position: relative;
        }

        .mobile-bottomnav a i,
        .mobile-bottomnav button i {
            font-size: 1.2rem;
            line-height: 1;
        }

        .mobile-bottomnav a.active {
            color: var(--brand);
            font-weight: 700;
        }

        .mobile-bottomnav a.active::before {
            content: '';
            position: absolute;
            top: 0;
            width: 28px;
            height: 2.5px;
            border-radius: 0 0 4px 4px;
            background-color: var(--brand);
        }

        @media (max-width: 767.98px) {
            .desktop-topbar {
                display: none;
            }
            .app-sidebar {
                display: none;
            }
            .mobile-topbar {
                display: flex;
            }
            .mobile-bottomnav {
                display: block;
            }
            .app-main {
                margin-left: 0;
                margin-top: 0;
            }
            .app-content {
                padding: 1rem 0.9rem calc(var(--bottomnav-h) + env(safe-area-inset-bottom, 0px) + 1.25rem);
            }
            h2 {
                font-size: 1.2rem !important;
            }
            .btn {
                min-height: 40px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.35rem;
            }
            .btn-sm {
                min-height: 34px;
            }
            .form-control, .form-select {
                min-height: 42px;
                font-size: 16px !important; /* Prevent Android/iOS zoom on focus */
            }
            .card-body {
                padding: 0.95rem;
            }
            .table-responsive {
                -webkit-overflow-scrolling: touch;
            }
        }

        /* ===== Typography & Headings ===== */
        h2 {
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--ink);
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }
        h2 > i {
            color: var(--brand);
            font-size: 1.2rem;
        }
        h4, h5 {
            letter-spacing: -0.015em;
            font-weight: 700;
            color: var(--ink);
        }
        .text-muted {
            color: var(--ink-muted) !important;
        }

        /* ===== Cards ===== */
        .card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(20, 27, 45, 0.04), 0 1px 2px rgba(20, 27, 45, 0.02);
        }

        .hero-banner {
            background: linear-gradient(120deg, #1B3678 0%, #24489D 60%, #2F5DC4 100%);
            color: #FFFFFF;
            border-radius: 16px;
            padding: 1.5rem 1.75rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(25, 52, 117, 0.16);
        }
        .hero-banner::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(244, 196, 48, 0.22) 0%, rgba(244, 196, 48, 0) 70%);
            pointer-events: none;
        }
        .hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.38rem;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
            font-size: 0.74rem;
            font-weight: 600;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
        }
        .kpi-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.15rem 1.2rem;
            height: 100%;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }
        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(20, 27, 45, 0.06);
            border-color: var(--brand-soft-border);
        }
        .kpi-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }
        .quick-tile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.8rem 0.95rem;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #FFFFFF;
            color: var(--ink);
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .quick-tile:hover {
            border-color: var(--brand);
            background-color: var(--brand-soft);
            color: var(--brand);
            transform: translateY(-1px);
        }
        .quick-tile i {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--brand-soft);
            color: var(--brand);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .student-initial {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #EEF2FB;
            color: var(--brand);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.78rem;
            flex-shrink: 0;
        }
        @media (max-width: 767.98px) {
            .hero-banner {
                padding: 1.2rem 1.15rem;
            }
            .kpi-card {
                padding: 0.95rem 0.95rem;
            }
        }

        .card-header {
            background-color: var(--surface) !important;
            border-bottom: 1px solid var(--border);
            padding: 0.85rem 1.15rem;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
        }

        .card-header h5 {
            font-size: 0.92rem;
            font-weight: 700;
            margin: 0;
        }

        .stat-card {
            border: 1px solid var(--border);
            border-left: 1px solid var(--border);
            border-radius: 12px;
        }

        .stat-card.border-primary { border-top: 3px solid var(--brand) !important; border-color: var(--border) !important; border-top-color: var(--brand) !important; }
        .stat-card.border-info { border-top: 3px solid var(--info) !important; border-color: var(--border) !important; border-top-color: var(--info) !important; }
        .stat-card.border-success { border-top: 3px solid var(--ok) !important; border-color: var(--border) !important; border-top-color: var(--ok) !important; }
        .stat-card.border-warning { border-top: 3px solid var(--warn) !important; border-color: var(--border) !important; border-top-color: var(--warn) !important; }

        /* ===== Buttons ===== */
        .btn {
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: 8px;
            padding: 0.48rem 0.9rem;
            transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
        }
        .btn-sm {
            font-size: 0.79rem;
            padding: 0.3rem 0.62rem;
            border-radius: 7px;
        }

        .btn-primary {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #FFFFFF;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: var(--brand-hover) !important;
            border-color: var(--brand-hover) !important;
            color: #FFFFFF !important;
        }

        .btn-success {
            background-color: #067647;
            border-color: #067647;
        }
        .btn-success:hover, .btn-success:focus {
            background-color: #05603A;
            border-color: #05603A;
        }

        .btn-outline-primary {
            color: var(--brand);
            border-color: var(--brand-soft-border);
            background-color: #FFFFFF;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus {
            background-color: var(--brand-soft);
            border-color: var(--brand);
            color: var(--brand);
        }

        .btn-outline-secondary {
            color: var(--ink-muted);
            border-color: var(--border-strong);
            background-color: #FFFFFF;
        }
        .btn-outline-secondary:hover {
            background-color: #F2F4F2;
            border-color: var(--border-strong);
            color: var(--ink);
        }

        .btn-warning {
            background-color: var(--warn-soft);
            border-color: #FEDF89;
            color: var(--warn);
        }
        .btn-warning:hover {
            background-color: #FEF0C7;
            border-color: #FEC84B;
            color: #93370D;
        }

        .btn-info {
            background-color: var(--info-soft);
            border-color: #B2DDFF;
            color: var(--info) !important;
        }
        .btn-info:hover {
            background-color: #D1E9FF;
            border-color: #84CAFF;
            color: #1849A9 !important;
        }

        .btn-danger {
            background-color: var(--danger);
            border-color: var(--danger);
        }
        .btn-danger:hover {
            background-color: #912018;
            border-color: #912018;
        }

        .btn-outline-danger {
            color: var(--danger);
            border-color: #FECDCA;
            background-color: #FFFFFF;
        }
        .btn-outline-danger:hover {
            background-color: var(--danger-soft);
            border-color: var(--danger);
            color: var(--danger);
        }

        /* ===== Tables ===== */
        .table {
            margin-bottom: 0;
            font-size: 0.855rem;
            color: var(--ink);
        }
        .table thead th {
            background-color: #F8F9F8;
            color: var(--ink-muted);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--border);
            padding: 0.7rem 0.8rem;
            white-space: nowrap;
        }
        .table tbody td {
            padding: 0.72rem 0.8rem;
            border-color: #EEF1EE;
            vertical-align: middle;
        }
        .table-hover tbody tr:hover td {
            background-color: #F4F7FC;
        }

        /* ===== Badges & Status Pills ===== */
        .badge {
            font-weight: 600;
            font-size: 0.73rem;
            padding: 0.34em 0.65em;
            border-radius: 6px;
            letter-spacing: 0.01em;
        }
        .badge-status-hadir { background-color: var(--ok-soft); color: var(--ok); border: 1px solid #ABEFC6; }
        .badge-status-izin { background-color: var(--warn-soft); color: var(--warn); border: 1px solid #FEDF89; }
        .badge-status-sakit { background-color: var(--info-soft); color: var(--info); border: 1px solid #B2DDFF; }
        .badge-status-tidak-hadir { background-color: var(--danger-soft); color: var(--danger); border: 1px solid #FECDCA; }

        .badge.bg-success { background-color: var(--ok-soft) !important; color: var(--ok) !important; border: 1px solid #ABEFC6; }
        .badge.bg-warning { background-color: var(--warn-soft) !important; color: var(--warn) !important; border: 1px solid #FEDF89; }
        .badge.bg-info { background-color: var(--info-soft) !important; color: var(--info) !important; border: 1px solid #B2DDFF; }
        .badge.bg-danger { background-color: var(--danger-soft) !important; color: var(--danger) !important; border: 1px solid #FECDCA; }
        .badge.bg-primary { background-color: var(--brand-soft) !important; color: var(--brand) !important; border: 1px solid var(--brand-soft-border); }
        .badge.bg-dark { background-color: #F0F2F0 !important; color: #242E28 !important; border: 1px solid var(--border-strong); }
        .badge.bg-secondary { background-color: #F2F4F2 !important; color: var(--ink-muted) !important; border: 1px solid var(--border); }

        /* ===== Forms ===== */
        .form-label {
            font-size: 0.81rem;
            color: #2E3832;
            margin-bottom: 0.35rem;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border-color: var(--border-strong);
            font-size: 0.875rem;
            padding: 0.48rem 0.72rem;
            color: var(--ink);
            background-color: #FFFFFF;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(36, 72, 157, 0.14);
        }

        /* ===== Alerts ===== */
        .alert {
            border-radius: 10px;
            font-size: 0.86rem;
            border: 1px solid transparent;
            padding: 0.75rem 1rem;
        }
        .alert-success { background-color: var(--ok-soft); border-color: #ABEFC6; color: #054F31; }
        .alert-danger { background-color: var(--danger-soft); border-color: #FECDCA; color: #7A271A; }
        .alert-warning { background-color: var(--warn-soft); border-color: #FEDF89; color: #7A2E0E; }
        .alert-info { background-color: var(--info-soft); border-color: #B2DDFF; color: #194185; }

        /* ===== Pagination ===== */
        .pagination {
            margin-bottom: 0;
            gap: 4px;
            flex-wrap: wrap;
        }
        .page-link {
            border-radius: 7px !important;
            border-color: var(--border);
            color: var(--ink-muted);
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.38rem 0.72rem;
        }
        .page-link:hover {
            background-color: #F2F4F2;
            color: var(--ink);
            border-color: var(--border-strong);
        }
        .page-item.active .page-link {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #FFFFFF;
        }

        /* Offcanvas mobile drawer */
        .offcanvas.mobile-drawer {
            max-width: 280px;
            background-color: var(--surface);
        }
    </style>
</head>
<body>
    <!-- Desktop Blue Topbar -->
    <header class="desktop-topbar">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('wali.dashboard') }}" class="topbar-brand">
            <img src="{{ asset('images/logo-smkn1.png') }}" alt="Logo SMKN 1 Trimurjo" class="brand-logo">
            <div>
                <div class="topbar-brand-name">SMK Negeri 1 Trimurjo</div>
                <div class="topbar-brand-sub">Sistem Absensi Siswa Berbasis Scan Wajah</div>
            </div>
        </a>
        <div class="dropdown">
            <a href="#" class="topbar-user dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="user-avatar">{{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}</span>
                <span class="lh-sm text-start">
                    <span class="d-block fw-semibold" style="font-size: 0.82rem;">{{ auth()->user()->nama_lengkap }}</span>
                    <span class="d-block" style="font-size: 0.69rem; opacity: 0.78;">{{ auth()->user()->role->deskripsi }}</span>
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</span></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger small fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <!-- Mobile Top Bar (Android) -->
    <header class="mobile-topbar">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('wali.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white min-width-0">
            <img src="{{ asset('images/logo-smkn1.png') }}" alt="Logo SMKN 1 Trimurjo" class="brand-logo" style="width: 30px;">
            <div class="lh-sm text-truncate">
                <div class="fw-bold text-truncate text-white" style="font-size: 0.88rem;">SMKN 1 Trimurjo</div>
                <div class="text-truncate" style="font-size: 0.69rem; color: rgba(255,255,255,0.8);">@yield('title', 'Absensi Wajah')</div>
            </div>
        </a>
        <button type="button" class="btn btn-sm px-2 text-white border-0" data-bs-toggle="offcanvas" data-bs-target="#mobileMenuDrawer" aria-label="Buka Menu" style="min-height: 36px; background: rgba(255,255,255,0.14);">
            <i class="bi bi-list fs-5 lh-1"></i>
        </button>
    </header>

    <!-- Mobile Offcanvas Drawer -->
    <div class="offcanvas offcanvas-start mobile-drawer" tabindex="-1" id="mobileMenuDrawer" aria-labelledby="mobileMenuLabel">
        <div class="offcanvas-header border-bottom py-3">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-smkn1.png') }}" alt="Logo SMKN 1 Trimurjo" class="brand-logo">
                <div>
                    <div class="brand-name" id="mobileMenuLabel">SMKN 1 Trimurjo</div>
                    <div class="brand-sub">Absensi Scan Wajah</div>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-2">
            <div class="flex-grow-1 app-nav">
                @if(auth()->user()->isAdmin())
                    @include('layouts.partials.admin-menu')
                @else
                    @include('layouts.partials.wali-menu')
                @endif
            </div>
            <div class="border-top mt-3 pt-3 px-2">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="user-avatar">{{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}</span>
                    <div class="min-width-0 lh-sm">
                        <div class="fw-semibold text-truncate" style="font-size: 0.85rem;">{{ auth()->user()->nama_lengkap }}</div>
                        <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ auth()->user()->role->deskripsi }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="app-shell">
        <!-- Floating button to re-open sidebar when collapsed -->
        <button type="button" id="desktopSidebarOpen" class="btn-sidebar-toggle sidebar-toggle-float" aria-label="Tampilkan menu" title="Buka Menu">
            <i class="bi bi-list"></i>
        </button>

        <!-- Desktop Sidebar -->
        <aside class="app-sidebar">
            <div class="sidebar-toggle-bar">
                <span class="small fw-semibold text-muted" style="font-size: 0.72rem; letter-spacing: 0.04em;">MENU NAVIGASI</span>
                <button type="button" id="desktopSidebarToggle" class="btn-sidebar-toggle" style="width: 30px; height: 30px; font-size: 1rem;" aria-label="Sembunyikan menu" title="Sembunyikan Menu">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            <nav class="sidebar-nav app-nav pt-2">
                @if(auth()->user()->isAdmin())
                    @include('layouts.partials.admin-menu')
                @else
                    @include('layouts.partials.wali-menu')
                @endif
            </nav>

            <div class="sidebar-user">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="user-avatar">{{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}</span>
                    <div class="min-width-0 lh-sm flex-grow-1">
                        <div class="fw-semibold text-truncate" style="font-size: 0.82rem;">{{ auth()->user()->nama_lengkap }}</div>
                        <div class="text-muted text-truncate" style="font-size: 0.7rem;">{{ auth()->user()->role->deskripsi }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm w-100 justify-content-center">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="app-main">
            <main class="app-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                        <div class="flex-grow-1">{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                        <div class="flex-grow-1">{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation (Android) -->
    <nav class="mobile-bottomnav" aria-label="Navigasi bawah">
        <div class="mobile-bottomnav-inner">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('admin.dashboard') ? 'bi-house-fill' : 'bi-house' }}"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('admin.kiosk.index') }}" class="{{ request()->routeIs('admin.kiosk.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('admin.kiosk.*') ? 'bi-camera-video-fill' : 'bi-camera-video' }}"></i>
                    <span>Kiosk</span>
                </a>
                <a href="{{ route('admin.siswa.index') }}" class="{{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('admin.siswa.*') ? 'bi-people-fill' : 'bi-people' }}"></i>
                    <span>Siswa</span>
                </a>
                <a href="{{ route('admin.absensi.index') }}" class="{{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('admin.absensi.*') ? 'bi-clipboard-check-fill' : 'bi-clipboard-check' }}"></i>
                    <span>Absensi</span>
                </a>
                <button type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenuDrawer">
                    <i class="bi bi-grid"></i>
                    <span>Menu</span>
                </button>
            @else
                <a href="{{ route('wali.dashboard') }}" class="{{ request()->routeIs('wali.dashboard') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('wali.dashboard') ? 'bi-house-fill' : 'bi-house' }}"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('wali.absensi.index') }}" class="{{ request()->routeIs('wali.absensi.index') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('wali.absensi.index') ? 'bi-calendar-check-fill' : 'bi-calendar-check' }}"></i>
                    <span>Harian</span>
                </a>
                <a href="{{ route('wali.absensi.rekap') }}" class="{{ request()->routeIs('wali.absensi.rekap') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('wali.absensi.rekap') ? 'bi-bar-chart-fill' : 'bi-bar-chart' }}"></i>
                    <span>Rekap</span>
                </a>
                <a href="{{ route('wali.pengajuan-izin.index') }}" class="{{ request()->routeIs('wali.pengajuan-izin.*') ? 'active' : '' }}">
                    <i class="bi {{ request()->routeIs('wali.pengajuan-izin.*') ? 'bi-file-earmark-text-fill' : 'bi-file-earmark-text' }}"></i>
                    <span>Izin</span>
                </a>
                <button type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenuDrawer">
                    <i class="bi bi-person-circle"></i>
                    <span>Akun</span>
                </button>
            @endif
        </div>
    </nav>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
    (function () {
        const key = 'smkn1_sidebar_collapsed';
        const toggleBtn = document.getElementById('desktopSidebarToggle');
        const openBtn = document.getElementById('desktopSidebarOpen');

        if (localStorage.getItem(key) === '1') {
            document.body.classList.add('sidebar-collapsed');
        }

        function toggleSidebar() {
            const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem(key, isCollapsed ? '1' : '0');
        }

        if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
        if (openBtn) openBtn.addEventListener('click', toggleSidebar);
    })();
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form[data-ajax-filter]').forEach(function (form) {
            const targetId = form.getAttribute('data-ajax-filter');
            const targetEl = document.getElementById(targetId);
            if (!targetEl) return;

            let debounceTimer = null;
            let activeController = null;

            async function loadUrl(url) {
                if (activeController) activeController.abort();
                activeController = new AbortController();
                targetEl.style.opacity = '0.55';

                try {
                    const res = await fetch(url, {
                        signal: activeController.signal,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nextTarget = doc.getElementById(targetId);
                    if (nextTarget) {
                        targetEl.innerHTML = nextTarget.innerHTML;
                    }
                    document.querySelectorAll('[data-ajax-sync]').forEach(function (el) {
                        const key = el.getAttribute('data-ajax-sync');
                        const nextEl = doc.querySelector('[data-ajax-sync="' + key + '"]');
                        if (nextEl) {
                            el.outerHTML = nextEl.outerHTML;
                        }
                    });
                    window.history.replaceState({}, '', url);
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        console.error('AJAX filter error:', err);
                    }
                } finally {
                    targetEl.style.opacity = '1';
                }
            }

            function submitAjax() {
                const params = new URLSearchParams(new FormData(form));
                const url = form.action + (params.toString() ? '?' + params.toString() : '');
                loadUrl(url);
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                submitAjax();
            });

            form.querySelectorAll('select, input[type="date"], input[type="month"]').forEach(function (el) {
                el.addEventListener('change', submitAjax);
            });

            form.querySelectorAll('input[type="text"], input[type="search"]').forEach(function (el) {
                el.addEventListener('input', function () {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(submitAjax, 250);
                });
            });

            const resetBtn = form.querySelector('[data-ajax-reset]');
            if (resetBtn) {
                resetBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    form.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
                    form.querySelectorAll('input[type="text"], input[type="search"]').forEach(i => i.value = '');
                    form.querySelectorAll('input[type="date"]').forEach(i => i.value = i.defaultValue || '');
                    form.querySelectorAll('input[type="month"]').forEach(i => i.value = i.defaultValue || '');
                    loadUrl(resetBtn.getAttribute('href'));
                });
            }

            targetEl.addEventListener('click', function (e) {
                const link = e.target.closest('.pagination a');
                if (link && link.href) {
                    e.preventDefault();
                    loadUrl(link.href);
                }
            });
        });
    });
    </script>
    @stack('scripts')
</body>
</html>
