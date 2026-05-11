<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $pageTitle ?? 'Patient Portal' }} — MediTrack</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            :root {
                --sidebar-bg: #1565C0;
                --sidebar-hover: #1976D2;
                --sidebar-active: #0D47A1;
                --content-bg: #E3F2FD;
                --topbar-bg: #FFFFFF;
                --card-bg: #FFFFFF;
                --primary: #1565C0;
                --primary-hover: #0D47A1;
                --danger: #D32F2F;
                --success: #2E7D32;
                --warning: #F57F17;
                --pending: #E65100;
                --text-main: #1A237E;
                --text-muted: #546E7A;
                --border: #BBDEFB;
            }

            * { box-sizing: border-box; margin: 0; padding: 0; }

            body.meditrack-shell {
                font-family: 'Instrument Sans', sans-serif;
                background: var(--content-bg);
                min-height: 100vh;
                display: flex;
            }

            /* ─── SIDEBAR ─── */
            .mt-sidebar {
                width: 260px;
                min-height: 100vh;
                background: var(--sidebar-bg);
                display: flex;
                flex-direction: column;
                flex-shrink: 0;
                position: fixed;
                left: 0; top: 0; bottom: 0;
                z-index: 100;
                overflow-y: auto;
            }

            .mt-brand {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 20px 20px 10px;
                color: #fff;
            }

            .mt-brand-icon {
                width: 48px;
                height: 48px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .mt-brand-icon img {
                width: 42px;
                height: 42px;
                object-fit: contain;
                display: block;
            }

            .mt-brand strong {
                font-size: 18px;
                font-weight: 700;
                letter-spacing: -0.3px;
                color: #fff;
            }

            .mt-nav-section {
                padding: 16px 14px 0;
            }

            .mt-nav-section > p {
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: rgba(255,255,255,0.5);
                padding: 0 8px 8px;
            }

            .mt-nav a {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 10px 12px;
                border-radius: 8px;
                color: rgba(255,255,255,0.85);
                text-decoration: none;
                font-size: 14px;
                font-weight: 500;
                transition: background 0.15s, color 0.15s;
                margin-bottom: 2px;
            }

            .mt-nav a:hover { background: var(--sidebar-hover); color: #fff; }

            .mt-nav a.is-active {
                background: #fff;
                color: var(--primary);
                font-weight: 600;
            }

            .mt-nav a .nav-icon {
                width: 20px;
                height: 20px;
                opacity: 0.85;
                flex-shrink: 0;
            }

            .mt-nav a.is-active .nav-icon { opacity: 1; }

            .mt-logout {
                margin-top: auto;
                padding: 16px 14px 24px;
            }

            .mt-logout-btn {
                display: flex;
                align-items: center;
                gap: 10px;
                width: 100%;
                padding: 10px 12px;
                border-radius: 8px;
                background: transparent;
                border: none;
                color: rgba(255,255,255,0.75);
                font-size: 14px;
                font-weight: 500;
                cursor: pointer;
                text-align: left;
                font-family: inherit;
                transition: background 0.15s;
            }

            .mt-logout-btn:hover { background: rgba(255,255,255,0.1); color: #fff; }

            /* ─── MAIN AREA ─── */
            .mt-main {
                margin-left: 260px;
                flex: 1;
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }

            /* ─── TOPBAR ─── */
            .mt-topbar {
                background: var(--topbar-bg);
                border-bottom: 1px solid #E3F2FD;
                padding: 12px 28px;
                display: flex;
                align-items: center;
                justify-content: flex-end;
                gap: 16px;
                position: sticky;
                top: 0;
                z-index: 50;
            }

            .mt-menu-toggle {
                display: none;
                width: 40px;
                height: 40px;
                border-radius: 10px;
                border: 1px solid #BBDEFB;
                background: #F8FBFF;
                color: #1565C0;
                align-items: center;
                justify-content: center;
                cursor: pointer;
            }

            .mt-menu-toggle svg {
                width: 22px;
                height: 22px;
            }

            .mt-sidebar-overlay {
                display: none;
            }

            .mt-avatar,
            .mt-avatar-lg {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                border-radius: 50%;
                background: var(--primary);
                color: #fff;
                flex-shrink: 0;
                position: relative;
            }

            .mt-avatar {
                width: 36px;
                height: 36px;
                font-size: 13px;
                font-weight: 700;
            }

            .mt-avatar-lg {
                width: 80px;
                height: 80px;
                font-size: 26px;
                font-weight: 700;
            }

            .mt-avatar img,
            .mt-avatar-lg img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .mt-topbar-user {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .mt-topbar-user strong {
                font-size: 14px;
                font-weight: 600;
                color: #1A237E;
                display: block;
            }

            .mt-topbar-user span {
                font-size: 12px;
                color: var(--text-muted);
            }

            /* ─── CONTENT ─── */
            .mt-content {
                flex: 1;
                padding: 24px 28px;
                background: var(--content-bg);
                overflow-x: hidden;
            }

            /* ─── FLASH ─── */
            .mt-flash {
                background: #E8F5E9;
                color: #1B5E20;
                border: 1px solid #A5D6A7;
                border-radius: 8px;
                padding: 12px 16px;
                margin-bottom: 16px;
                font-size: 14px;
                font-weight: 500;
            }

            /* ─── CARDS ─── */
            .mt-card {
                background: var(--card-bg);
                border-radius: 20px;
                border: 1px solid rgba(221, 238, 255, 0.9);
                box-shadow: 0 18px 40px rgba(21,101,192,0.12), 0 6px 18px rgba(21,101,192,0.08);
                padding: 24px;
                transition: transform 0.25s ease, box-shadow 0.25s ease;
            }

            .mt-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 26px 60px rgba(21,101,192,0.18), 0 10px 24px rgba(21,101,192,0.10);
            }

            /* ─── TABLES ─── */
            .mt-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }

            .mt-table-wrap.is-scroll-5 {
                max-height: calc(52px + (5 * 86px));
                overflow-y: auto;
                overscroll-behavior: contain;
            }

            .mt-table-wrap.is-scroll-5 .mt-table thead th {
                position: sticky;
                top: 0;
                z-index: 2;
                background: #fff;
            }

            .mt-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 14px;
            }

            .mt-table th {
                text-align: left;
                padding: 10px 14px;
                font-size: 12px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: var(--text-muted);
                border-bottom: 2px solid #E3F2FD;
                white-space: nowrap;
            }

            .mt-table td {
                padding: 12px 14px;
                color: #1A237E;
                border-bottom: 1px solid #F0F7FF;
                vertical-align: middle;
            }

            .mt-table tbody tr:last-child td { border-bottom: none; }
            .mt-table tbody tr:hover td { background: #F8FBFF; }

            .mt-pagination-wrap {
                margin-top: 14px;
                display: flex;
                justify-content: flex-end;
            }

            .mt-pagination {
                display: flex;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
            }

            .mt-page-link {
                min-width: 36px;
                height: 36px;
                padding: 0 12px;
                border-radius: 10px;
                border: 1px solid #BBDEFB;
                background: #fff;
                color: #1565C0;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                font-size: 13px;
                font-weight: 600;
            }

            .mt-page-link:hover { background: #E3F2FD; }
            .mt-page-link.is-active { background: #1565C0; color: #fff; border-color: #1565C0; }
            .mt-page-link.is-disabled {
                background: #F5F9FF;
                color: #90A4AE;
                border-color: #E3F2FD;
                pointer-events: none;
            }

            /* ─── STATUS BADGES ─── */
            .mt-badge {
                display: inline-flex;
                align-items: center;
                padding: 3px 10px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
                white-space: nowrap;
            }

            .mt-badge.is-pending    { background: #FFF3E0; color: #E65100; border: 1px solid #FFB74D; }
            .mt-badge.is-approved   { background: #E0F2F1; color: #00695C; border: 1px solid #4DB6AC; }
            .mt-badge.is-completed  { background: #E8F5E9; color: #2E7D32; border: 1px solid #81C784; }
            .mt-badge.is-cancelled  { background: #FFEBEE; color: #C62828; border: 1px solid #EF9A9A; }
            .mt-badge.is-active     { background: #E8F5E9; color: #2E7D32; border: 1px solid #81C784; }
            .mt-badge.is-inactive   { background: #F5F5F5; color: #616161; border: 1px solid #BDBDBD; }

            /* ─── BUTTONS ─── */
            .mt-btn-primary, .mt-btn-secondary, .mt-btn-outline, .mt-btn-danger, .mt-btn-sm {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 12px 20px;
                border-radius: 12px;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                text-decoration: none;
                font-family: inherit;
                transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
                white-space: nowrap;
                box-shadow: 0 12px 28px rgba(21,101,192,0.10);
            }

            .mt-btn-primary {
                background: var(--primary);
                color: #fff;
                border: none;
            }

            .mt-btn-primary:hover {
                background: var(--primary-hover);
                transform: translateY(-1px);
                box-shadow: 0 18px 36px rgba(21,101,192,0.20);
            }

            .mt-btn-secondary {
                background: #fff;
                color: var(--primary);
                border: 1.5px solid var(--primary);
            }

            .mt-btn-secondary:hover {
                background: #E3F2FD;
                transform: translateY(-1px);
                box-shadow: 0 15px 30px rgba(21,101,192,0.12);
            }

            .mt-btn-outline {
                background: #E3F2FD;
                color: var(--primary);
                border: 1.5px solid #BBDEFB;
            }

            .mt-btn-outline:hover {
                background: #BBDEFB;
                transform: translateY(-1px);
                box-shadow: 0 15px 30px rgba(21,101,192,0.10);
            }

            .mt-btn-danger {
                background: #FFEBEE;
                color: #C62828;
                border: 1.5px solid #EF9A9A;
            }

            .mt-btn-danger:hover {
                background: #FFCDD2;
                transform: translateY(-1px);
                box-shadow: 0 15px 30px rgba(216, 67, 21, 0.12);
            }

            .mt-btn-sm {
                padding: 10px 16px;
                font-size: 12px;
                border-radius: 10px;
            }

            .mt-button-row {
                display: inline-flex;
                flex-wrap: wrap;
                gap: 12px;
                margin-top: 18px;
            }

            .mt-button-row > * { margin-top: 0; }

            .mt-btn-outline:hover { background: #BBDEFB; }

            /* ─── FILTER CHIPS ─── */
            .mt-chips {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }

            .mt-chip {
                padding: 6px 16px;
                border-radius: 20px;
                font-size: 13px;
                font-weight: 500;
                text-decoration: none;
                background: #fff;
                color: var(--text-muted);
                border: 1.5px solid #BBDEFB;
                transition: all 0.15s;
            }

            .mt-chip:hover { border-color: var(--primary); color: var(--primary); }

            .mt-chip.is-active {
                background: var(--primary);
                color: #fff;
                border-color: var(--primary);
            }

            .mt-chip.is-pending  { border-color: #FFB74D; color: #E65100; }
            .mt-chip.is-pending.is-active  { background: #E65100; color:#fff; border-color:#E65100; }
            .mt-chip.is-approved { border-color: #4DB6AC; color: #00695C; }
            .mt-chip.is-approved.is-active { background: #00695C; color:#fff; border-color:#00695C; }
            .mt-chip.is-completed{ border-color: #81C784; color: #2E7D32; }
            .mt-chip.is-completed.is-active{ background:#2E7D32; color:#fff; border-color:#2E7D32; }
            .mt-chip.is-cancelled{ border-color: #EF9A9A; color: #C62828; }
            .mt-chip.is-cancelled.is-active{ background:#C62828; color:#fff; border-color:#C62828; }

            /* ─── TOOLBAR ─── */
            .mt-toolbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-bottom: 16px;
                flex-wrap: wrap;
            }

            /* ─── MODAL ─── */
            .mt-modal-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(13,71,161,0.35);
                backdrop-filter: blur(2px);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 200;
                padding: 20px;
            }

            .mt-modal {
                background: #fff;
                border-radius: 16px;
                width: 100%;
                max-width: 520px;
                max-height: 90vh;
                overflow-y: auto;
                box-shadow: 0 20px 60px rgba(13,71,161,0.2);
            }

            .mt-modal-wide { max-width: 680px; }

            .mt-modal-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 20px 24px 0;
            }

            .mt-modal-header h2 {
                font-size: 18px;
                font-weight: 700;
                color: #1A237E;
            }

            .mt-modal-close {
                width: 32px;
                height: 32px;
                border-radius: 50%;
                background: #F0F7FF;
                border: none;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                color: var(--text-muted);
                text-decoration: none;
                transition: background 0.15s;
            }

            .mt-modal-close:hover { background: #BBDEFB; }

            .mt-modal-body { padding: 16px 24px 24px; }

            .mt-form-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 14px;
            }

            .mt-form-field {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            .mt-form-field.full { grid-column: 1 / -1; }

            .mt-form-field span, .mt-form-field label {
                font-size: 13px;
                font-weight: 600;
                color: #37474F;
            }

            .mt-form-field input,
            .mt-form-field select,
            .mt-form-field textarea {
                padding: 9px 12px;
                border: 1.5px solid #BBDEFB;
                border-radius: 8px;
                font-size: 14px;
                font-family: inherit;
                color: #1A237E;
                background: #F8FBFF;
                outline: none;
                transition: border-color 0.15s;
            }

            .mt-form-field input:focus,
            .mt-form-field select:focus,
            .mt-form-field textarea:focus { border-color: var(--primary); background: #fff; }

            .mt-select-no-arrow {
                appearance: none;
                -webkit-appearance: none;
                -moz-appearance: none;
                background-image: none;
                padding-right: 12px;
            }

            .mt-select-no-arrow::-ms-expand { display: none; }

            .mt-form-field textarea { resize: vertical; }

            .mt-modal-actions {
                display: flex;
                gap: 10px;
                justify-content: flex-end;
                margin-top: 20px;
            }

            /* ─── DETAIL GRID ─── */
            .mt-detail-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                margin: 16px 0;
            }

            .mt-detail-grid > div {
                display: flex;
                flex-direction: column;
                gap: 2px;
            }

            .mt-detail-grid > div.full { grid-column: 1 / -1; }

            .mt-detail-grid span {
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: var(--text-muted);
            }

            .mt-detail-grid strong {
                font-size: 14px;
                font-weight: 600;
                color: #1A237E;
            }

            /* ─── ACTION PILLS ─── */
            .mt-actions { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
            .mt-main,
            .mt-content,
            .mt-card {
                min-width: 0;
            }

            .mt-responsive-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                flex-wrap: wrap;
            }

            .mt-responsive-stack {
                display: grid;
                gap: 16px;
                min-width: 0;
            }

            .mt-responsive-grid-main {
                display: grid;
                grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr);
                gap: 16px;
                margin-bottom: 20px;
                min-width: 0;
            }

            .mt-responsive-grid-main-compact {
                display: grid;
                grid-template-columns: minmax(0, 1.3fr) minmax(280px, 0.7fr);
                gap: 16px;
                margin-bottom: 20px;
                min-width: 0;
            }

            .mt-responsive-grid-stats-3 {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }

            .mt-responsive-grid-aside-320 {
                display: grid;
                grid-template-columns: minmax(0, 1fr) 320px;
                gap: 16px;
                min-width: 0;
            }

            .mt-responsive-grid-aside-340 {
                display: grid;
                grid-template-columns: minmax(0, 1fr) 340px;
                gap: 16px;
                min-width: 0;
            }

            .mt-responsive-grid-aside-420 {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(320px, 420px);
                gap: 16px;
                min-width: 0;
            }

            @media (max-width: 1024px) {
                .mt-sidebar {
                    width: min(82vw, 320px);
                    min-height: 100vh;
                    z-index: 220;
                    transform: translateX(-105%);
                    transition: transform 0.25s ease;
                }

                .mt-sidebar.is-open {
                    transform: translateX(0);
                }

                .mt-sidebar-overlay {
                    display: block;
                    position: fixed;
                    inset: 0;
                    z-index: 210;
                    background: rgba(13, 71, 161, 0.36);
                    border: none;
                    opacity: 0;
                    pointer-events: none;
                    transition: opacity 0.2s ease;
                }

                .mt-sidebar-overlay.is-open {
                    opacity: 1;
                    pointer-events: auto;
                }

                .mt-menu-toggle {
                    display: inline-flex;
                }

                body.mt-nav-open {
                    overflow: hidden;
                }

                .mt-main {
                    margin-left: 0;
                    min-height: 0;
                }

                .mt-topbar {
                    padding: 12px 16px;
                    justify-content: space-between;
                }

                .mt-content {
                    padding: 16px;
                }

                .mt-table {
                    min-width: 720px;
                }

                .mt-responsive-grid-main,
                .mt-responsive-grid-main-compact,
                .mt-responsive-grid-aside-320,
                .mt-responsive-grid-aside-340,
                .mt-responsive-grid-aside-420 {
                    grid-template-columns: 1fr;
                }

                .mt-responsive-grid-stats-3 {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .mt-detail-grid,
                .mt-form-grid {
                    grid-template-columns: 1fr;
                }

                .mt-modal-backdrop {
                    padding: 12px;
                }

                .mt-modal,
                .mt-modal-wide {
                    max-width: 100%;
                }

                .mt-modal-header {
                    padding: 16px 16px 0;
                }

                .mt-modal-body,
                .mt-modal-actions {
                    padding-left: 16px;
                    padding-right: 16px;
                }

                [style*="grid-template-columns"] {
                    grid-template-columns: 1fr !important;
                }

                [style*="display:flex"][style*="justify-content:space-between"] {
                    flex-wrap: wrap;
                }
            }

            @media (max-width: 640px) {
                .mt-topbar-user strong,
                .mt-topbar-user span {
                    display: none;
                }

                .mt-content {
                    padding: 12px;
                }

                .mt-responsive-grid-stats-3 {
                    grid-template-columns: 1fr;
                }

                .mt-button-row,
                .mt-actions {
                    width: 100%;
                }

                .mt-button-row > *,
                .mt-actions > * {
                    width: 100%;
                    justify-content: center;
                }
            }

            @media (max-width: 768px) and (min-width: 641px) {
                .mt-content {
                    padding: 14px;
                }

                .mt-card {
                    padding: 18px;
                    border-radius: 16px;
                }

                .mt-table th,
                .mt-table td {
                    padding: 10px 10px;
                }

                .mt-badge {
                    font-size: 11px;
                    padding: 3px 8px;
                }

                .mt-btn-primary,
                .mt-btn-secondary,
                .mt-btn-outline,
                .mt-btn-danger {
                    padding: 10px 14px;
                    font-size: 12px;
                    gap: 8px;
                }

                .mt-modal-header h2 {
                    font-size: 16px;
                }
            }
        </style>
    </head>
    <body class="meditrack-shell">
        @php
            $initials = collect(preg_split('/\s+/', trim($patient->user->name)))
                ->filter()
                ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
                ->take(2)
                ->implode('');
        @endphp

        <button type="button" class="mt-sidebar-overlay" data-sidebar-overlay aria-label="Close menu"></button>

        {{-- SIDEBAR --}}
        <aside class="mt-sidebar" data-sidebar>
            <div class="mt-brand">
                <div class="mt-brand-icon">
                    <img src="{{ asset('images/logo(asset).png') }}" alt="MediTrack Logo">
                </div>
                <strong>MediTrack</strong>
            </div>

            <div class="mt-nav-section">
                <p>My Health</p>
                <nav class="mt-nav">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                        <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('patient.appointments') }}" class="{{ request()->routeIs('patient.appointments') ? 'is-active' : '' }}">
                        <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
                        Appointments
                    </a>
                    <a href="{{ route('patient.prescriptions') }}" class="{{ request()->routeIs('patient.prescriptions') ? 'is-active' : '' }}">
                        <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M18.5 2h-13A2.5 2.5 0 0 0 3 4.5v15A2.5 2.5 0 0 0 5.5 22h13a2.5 2.5 0 0 0 2.5-2.5v-15A2.5 2.5 0 0 0 18.5 2zM7 7h10v2H7V7zm0 4h10v2H7v-2zm0 4h7v2H7v-2z"/></svg>
                        Prescription
                    </a>
                    <a href="{{ route('patient.medical-records') }}" class="{{ request()->routeIs('patient.medical-records') ? 'is-active' : '' }}">
                        <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM8 17h8v-1.5H8V17zm0-3h8v-1.5H8V14zm0-3h5v-1.5H8V11z"/></svg>
                        Medical Records
                    </a>
                </nav>
            </div>

            <div class="mt-nav-section" style="margin-top:8px;">
                <p>Account</p>
                <nav class="mt-nav">
                    <a href="{{ route('patient.profile') }}" class="{{ request()->routeIs('patient.profile') ? 'is-active' : '' }}">
                        <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v2h20v-2c0-3.3-6.7-5-10-5z"/></svg>
                        My Profile
                    </a>
                </nav>
            </div>

            <div class="mt-logout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="mt-logout-btn">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h8v-2H4V5z"/></svg>
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        <div class="mt-main">

            <header class="mt-topbar">
                <button type="button" class="mt-menu-toggle" data-sidebar-toggle aria-label="Open menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="4" y1="7" x2="20" y2="7"></line>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <line x1="4" y1="17" x2="20" y2="17"></line>
                    </svg>
                </button>
                <div class="mt-topbar-user">
                    <div class="mt-avatar">
                        @if (!empty($patient->user->profile_photo))
                            <img src="{{ asset($patient->user->profile_photo) }}" alt="{{ $patient->user->name }}">
                        @else
                            {{ $initials }}
                        @endif
                    </div>
                    <div>
                        <strong>{{ $patient->user->name }}</strong>
                        <span>Patient</span>
                    </div>
                </div>
            </header>

            <div class="mt-content">
                @if (session('success'))
                    <div class="mt-flash">{{ session('success') }}</div>
                @endif

                @yield('content')
            </div>
        </div>

        @yield('modal')
        <script>
            (() => {
                const sidebar = document.querySelector('[data-sidebar]');
                const overlay = document.querySelector('[data-sidebar-overlay]');
                const toggles = document.querySelectorAll('[data-sidebar-toggle]');
                const mobileQuery = window.matchMedia('(max-width: 1024px)');

                if (!sidebar || !overlay || toggles.length === 0) {
                    return;
                }

                const setOpen = (isOpen) => {
                    sidebar.classList.toggle('is-open', isOpen);
                    overlay.classList.toggle('is-open', isOpen);
                    document.body.classList.toggle('mt-nav-open', isOpen && mobileQuery.matches);
                };

                const toggleMenu = () => setOpen(!sidebar.classList.contains('is-open'));
                const closeMenu = () => setOpen(false);

                toggles.forEach((button) => button.addEventListener('click', toggleMenu));
                overlay.addEventListener('click', closeMenu);
                sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));

                window.addEventListener('resize', () => {
                    if (!mobileQuery.matches) {
                        closeMenu();
                    }
                });
            })();
        </script>
    </body>
</html>
