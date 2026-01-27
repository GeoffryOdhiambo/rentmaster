@php
    $systemSettings = \App\Support\SystemSettings::get();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', $systemSettings->site_name ?? 'EstateAdmin')</title>
        @if ($systemSettings->favicon_url)
            <link rel="icon" type="image/png" href="{{ $systemSettings->favicon_url }}">
        @else
            <link rel="icon" href="{{ asset('favicon.ico') }}">
        @endif
        <style>
            :root {
                color-scheme: light;
            }

            * {
                box-sizing: border-box;
                font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            }

            body {
                margin: 0;
                background: #f5f7fb;
                color: #0f172a;
            }

            body.body--sidebar-open {
                overflow: hidden;
            }

            a {
                color: inherit;
            }

            .app-shell {
                display: flex;
                min-height: 100vh;
            }

            .sidebar {
                width: 280px;
                background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
                border-right: 1px solid #e2e8f0;
                padding: 1.5rem;
                display: flex;
                flex-direction: column;
                gap: 1.2rem;
                position: relative;
                overflow: hidden;
            }

            .sidebar::before {
                content: '';
                position: absolute;
                top: -220px;
                right: -200px;
                width: 360px;
                height: 360px;
                background: radial-gradient(circle at 30% 30%, rgba(14, 165, 233, 0.16), transparent 70%);
                pointer-events: none;
            }

            .brand {
                font-weight: 700;
                font-size: 1.4rem;
                color: #f0b429;
                text-decoration: none;
            }

            .brand img {
                max-height: 36px;
                width: auto;
                display: block;
            }

            .workspace-card {
                border: 1px solid #e2e8f0;
                border-radius: 18px;
                padding: 1.2rem;
                background: #fefefe;
                box-shadow: 0 18px 32px rgba(15, 23, 42, 0.06);
                position: relative;
                z-index: 1;
            }

            .workspace-card h2 {
                margin: 0.3rem 0 0.1rem;
                font-size: 1.1rem;
            }

            .workspace-card p {
                margin: 0;
                color: #94a3b8;
                font-size: 0.9rem;
            }

            .status-pill {
                display: inline-flex;
                align-items: center;
                gap: 0.3rem;
                border-radius: 999px;
                font-size: 0.8rem;
                font-weight: 600;
                padding: 0.25rem 0.75rem;
                margin-top: 0.9rem;
            }

            .status-pill--success {
                background: #ecfdf5;
                color: #047857;
            }

            .status-pill--warning {
                background: #fffbeb;
                color: #b45309;
            }

            .menu {
                display: grid;
                gap: 0.4rem;
                width: 100%;
                position: relative;
                z-index: 1;
            }

            .menu-section {
                margin-top: 0.9rem;
                padding: 0.2rem 0.4rem 0.2rem 0.9rem;
                text-transform: uppercase;
                letter-spacing: 0.18em;
                font-size: 0.7rem;
                font-weight: 700;
                color: #94a3b8;
                position: relative;
            }

            .menu-section::before {
                content: '';
                position: absolute;
                left: 0.4rem;
                top: 50%;
                width: 6px;
                height: 6px;
                border-radius: 999px;
                background: #cbd5f5;
                transform: translateY(-50%);
            }

            .menu-section:first-of-type {
                margin-top: 0.2rem;
            }

            .menu-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.65rem 0.9rem;
                border-radius: 14px;
                text-decoration: none;
                color: #0f172a;
                font-weight: 600;
                width: 100%;
                border: 1px solid transparent;
                background: transparent;
                transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
            }

            .menu-item.menu-item--plain {
                justify-content: flex-start;
                gap: 0.5rem;
            }

            .menu-icon {
                width: 20px;
                height: 20px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                color: #64748b;
                flex-shrink: 0;
            }

            .menu-icon svg {
                width: 20px;
                height: 20px;
                stroke: currentColor;
            }

            .menu-item.active,
            .menu-item:hover {
                background: #ffffff;
                border-color: rgba(15, 23, 42, 0.08);
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
            }

            .menu-item.active {
                background: linear-gradient(90deg, rgba(14, 165, 233, 0.16), rgba(255, 255, 255, 0.95));
                color: #0f172a;
                border-color: rgba(14, 165, 233, 0.25);
                box-shadow: inset 3px 0 0 #0ea5e9, 0 12px 24px rgba(15, 23, 42, 0.08);
            }

            .menu-item:hover {
                transform: translateX(2px);
            }

            .menu-item:hover .menu-icon {
                color: #0ea5e9;
            }

            .menu-item.active .menu-icon {
                color: #0ea5e9;
            }

            .menu-count {
                font-size: 0.85rem;
                color: #64748b;
                margin-left: auto;
                white-space: nowrap;
                min-width: 2.2ch;
                text-align: right;
                background: #f1f5f9;
                padding: 0.2rem 0.6rem;
                border-radius: 999px;
                font-weight: 600;
            }

            .sidebar-footer {
                margin-top: auto;
                display: grid;
                gap: 0.4rem;
                font-size: 0.9rem;
                color: #94a3b8;
            }

            .sidebar-footer a {
                text-decoration: none;
                color: inherit;
                font-weight: 600;
            }

            .sidebar-footer a:hover,
            .sidebar-footer a.active {
                color: #0ea5e9;
            }

            .sidebar form button {
                width: 100%;
                margin-top: 0.8rem;
                border: none;
                border-radius: 12px;
                padding: 0.6rem 0.9rem;
                font-weight: 600;
                background: #0f172a;
                color: #fff;
                cursor: pointer;
            }

            .main-area {
                flex: 1;
                padding: 2rem 2.5rem;
                display: flex;
                flex-direction: column;
                gap: 1.5rem;
            }

            .top-bar {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .eyebrow {
                text-transform: uppercase;
                letter-spacing: 0.08em;
                font-size: 0.78rem;
                color: #64748b;
                margin: 0;
            }

            h1 {
                margin: 0.2rem 0;
                font-size: clamp(1.8rem, 3vw, 2.5rem);
            }

            .muted {
                color: #64748b;
                margin: 0;
            }

            .user-pill {
                display: flex;
                flex-direction: column;
                gap: 0.3rem;
                align-items: flex-end;
            }

            .user-chip {
                border: 1px solid #e2e8f0;
                border-radius: 999px;
                padding: 0.4rem 0.9rem;
                font-size: 0.9rem;
                background: #fff;
            }

            .workspace-switch {
                font-weight: 600;
            }

            .hero {
                background: linear-gradient(135deg, #0ea5e9, #059669);
                border-radius: 30px;
                padding: 2rem;
                color: #f8fafc;
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 1.5rem;
                box-shadow: 0 30px 60px rgba(15, 23, 42, 0.15);
            }

            .hero .eyebrow {
                color: rgba(255, 255, 255, 0.82);
            }

            .hero p {
                color: rgba(255, 255, 255, 0.92);
            }

            .hero h2,
            .hero h3 {
                text-shadow: 0 1px 2px rgba(15, 23, 42, 0.25);
            }

            .hero-tags {
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
                margin: 0.8rem 0;
            }

            .tag {
                background: #f1f5f9;
                border: 1px solid #e2e8f0;
                border-radius: 999px;
                padding: 0.3rem 0.9rem;
                font-weight: 600;
                color: #0f172a;
            }

            .hero .tag {
                background: rgba(255, 255, 255, 0.16);
                border-color: rgba(255, 255, 255, 0.22);
                color: rgba(255, 255, 255, 0.96);
            }

            .btn {
                border: none;
                border-radius: 999px;
                padding: 0.75rem 1.4rem;
                font-weight: 600;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.4rem;
            }

            .btn-sm {
                padding: 0.5rem 1rem;
                font-size: 0.92rem;
            }

            .btn-primary {
                background: #0f172a;
                color: #fff;
            }

            .btn-secondary {
                background: #f1f5f9;
                color: #0f172a;
            }

            .kpi-grid,
            .insights-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                gap: 1rem;
            }

            .panel,
            .kpi-card,
            .card {
                background: #fff;
                border-radius: 18px;
                padding: 1.5rem;
                border: 1px solid #e2e8f0;
                box-shadow: 0 15px 35px rgba(15, 23, 42, 0.05);
            }

            .card-header {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                gap: 1rem;
                align-items: center;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 1.2rem;
            }

            th,
            td {
                padding: 0.85rem 0.9rem;
                border-bottom: 1px solid #edf2f7;
                text-align: left;
                font-size: 0.95rem;
            }

            thead {
                background: #f8fafc;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                font-size: 0.8rem;
                color: #64748b;
            }

            .table-wrapper {
                overflow-x: auto;
            }

            form label {
                display: flex;
                flex-direction: column;
                gap: 0.3rem;
            }

            input,
            select,
            textarea {
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 0.65rem 0.9rem;
                font-size: 1rem;
            }

            textarea {
                min-height: 100px;
            }

            .grid {
                display: grid;
                gap: 1rem;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            }

            .alert {
                padding: 0.85rem 1rem;
                border-radius: 12px;
                margin: 1rem 0;
                border-left: 4px solid #10b981;
                background: #ecfdf5;
                color: #065f46;
            }

            .empty-state {
                text-align: center;
                color: #64748b;
                padding: 2rem;
                margin: 0;
            }

            .modal {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.6);
                display: none;
                align-items: center;
                justify-content: center;
                padding: 1rem;
                z-index: 200;
            }

            .modal.open {
                display: flex;
            }

            .modal-panel {
                background: #fff;
                border-radius: 20px;
                padding: 2rem;
                width: min(480px, 100%);
                position: relative;
            }

            .modal-close {
                position: absolute;
                top: 1rem;
                right: 1rem;
                border: none;
                background: transparent;
                font-size: 1.4rem;
                cursor: pointer;
            }

            .modal-actions {
                display: flex;
                justify-content: flex-end;
                gap: 0.7rem;
                margin-top: 1.5rem;
            }

            .bottom-nav {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(255, 255, 255, 0.98);
                border-top: 1px solid #e2e8f0;
                padding: 0.35rem 0.6rem calc(0.35rem + env(safe-area-inset-bottom));
                display: none;
                z-index: 150;
            }

            .bottom-nav__items {
                display: grid;
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 0.4rem;
            }

            .bottom-nav__item {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.2rem;
                padding: 0.55rem 0.35rem;
                border-radius: 14px;
                text-decoration: none;
                color: #64748b;
                font-size: 0.72rem;
                font-weight: 700;
                line-height: 1.1;
            }

            button.bottom-nav__item {
                background: transparent;
                border: none;
                font: inherit;
                cursor: pointer;
            }

            .bottom-nav__item svg {
                width: 20px;
                height: 20px;
            }

            .bottom-nav__item.active {
                background: #f1f5f9;
                color: #0f172a;
            }

            @media (max-width: 1080px) {
                .app-shell {
                    flex-direction: column;
                }

                .sidebar {
                    width: 100%;
                    border-right: none;
                    border-bottom: 1px solid #e2e8f0;
                    flex-direction: column;
                    align-items: stretch;
                    gap: 1rem;
                }

                .sidebar-footer {
                    margin-top: 0;
                }

                .menu {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 0.6rem;
                }

                .main-area {
                    padding: 1.5rem;
                }
            }

            @media (max-width: 640px) {
                .menu {
                    grid-template-columns: 1fr;
                }

                .main-area {
                    padding-bottom: calc(1.5rem + 88px);
                }

                .bottom-nav {
                    display: block;
                }

                .sidebar {
                    position: fixed;
                    inset: 0 auto 0 0;
                    height: 100vh;
                    width: min(360px, 88vw);
                    border-right: 1px solid #e2e8f0;
                    border-bottom: none;
                    box-shadow: 0 30px 60px rgba(15, 23, 42, 0.18);
                    transform: translateX(-110%);
                    transition: transform 0.2s ease;
                    z-index: 160;
                    overflow: auto;
                }

                .sidebar.sidebar--open {
                    transform: translateX(0);
                }

                .mobile-sidebar-overlay {
                    position: fixed;
                    inset: 0;
                    background: rgba(15, 23, 42, 0.55);
                    opacity: 0;
                    pointer-events: none;
                    transition: opacity 0.2s ease;
                    z-index: 145;
                }

                .mobile-sidebar-overlay.mobile-sidebar-overlay--open {
                    opacity: 1;
                    pointer-events: auto;
                }

                table thead {
                    display: none;
                }

                table tbody tr {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 0.5rem 1rem;
                    padding: 0.8rem 0;
                }

                table tbody td {
                    border: none;
                    padding: 0;
                }

                table tbody td::before {
                    content: attr(data-label);
                    display: block;
                    text-transform: uppercase;
                    font-size: 0.72rem;
                    color: #94a3b8;
                    margin-bottom: 0.15rem;
                }
            }
        </style>
        @stack('styles')
    </head>
    <body>
        @include('partials.logout')
        @php
            $navStats = $navStats ?? ['residents' => 0, 'charges' => 0, 'invoices' => 0, 'payments' => 0, 'categories' => 0, 'reports' => 0, 'reconciliation' => 0];
            $workspace = $currentBusiness ?? auth()->user()?->business;
            $isPlatformAdmin = auth()->user()?->role === 'admin' && empty(auth()->user()?->business_id);
            $hideNavigation = ! $isPlatformAdmin
                && $workspace
                && empty($workspace->onboarding_completed_at)
                && request()->routeIs('onboarding.*');
        @endphp
        <div class="app-shell">
            @unless ($hideNavigation)
            <aside class="sidebar">
                <a class="brand" href="{{ route('landing') }}" aria-label="Go to landing page">
                    @if ($systemSettings->logo_url)
                        <img src="{{ $systemSettings->logo_url }}" alt="{{ $systemSettings->site_name }}">
                    @else
                        {{ $systemSettings->site_name ?? 'EstateAdmin' }}
                    @endif
                </a>
                <div class="workspace-card">
                    <p>WORKSPACE</p>
                    <h2>{{ $workspace->name ?? ($isPlatformAdmin ? 'No workspace selected' : 'No workspace linked') }}</h2>
                    <p>Slug: {{ $workspace->slug ?? '--' }}</p>
                    <span class="status-pill {{ $workspace ? 'status-pill--success' : 'status-pill--warning' }}">
                        @if ($workspace)
                            Signed in
                        @elseif ($isPlatformAdmin)
                            Select workspace
                        @else
                            Connect estate
                        @endif
                    </span>
                    @if ($isPlatformAdmin && ! $workspace)
                        <p class="muted" style="margin-top:0.6rem;">Choose a workspace from the Businesses menu.</p>
                    @endif
                </div>
                <nav class="menu">
                    @if ($isPlatformAdmin)
                        <div class="menu-section">Platform</div>
                        <a href="{{ route('businesses.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('businesses.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 22h18"></path>
                                    <path d="M6 22V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v18"></path>
                                    <path d="M10 8h4"></path>
                                    <path d="M10 12h4"></path>
                                    <path d="M10 16h4"></path>
                                </svg>
                            </span>
                            <span>Businesses</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <a href="{{ route('system.options.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('system.options.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 21v-7"></path>
                                    <path d="M4 10V3"></path>
                                    <path d="M12 21v-9"></path>
                                    <path d="M12 8V3"></path>
                                    <path d="M20 21v-5"></path>
                                    <path d="M20 12V3"></path>
                                    <circle cx="4" cy="12" r="2"></circle>
                                    <circle cx="12" cy="9" r="2"></circle>
                                    <circle cx="20" cy="13" r="2"></circle>
                                </svg>
                            </span>
                            <span>System options</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <a href="{{ route('system.plans.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('system.plans.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2 2 7l10 5 10-5-10-5z"></path>
                                    <path d="M2 17l10 5 10-5"></path>
                                    <path d="M2 12l10 5 10-5"></path>
                                </svg>
                            </span>
                            <span>Plans</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <div class="menu-section">Commercial</div>
                        <a href="{{ route('billing.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('billing.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 2h12v20l-3-2-3 2-3-2-3 2z"></path>
                                    <path d="M8 7h8"></path>
                                    <path d="M8 11h8"></path>
                                    <path d="M8 15h5"></path>
                                </svg>
                            </span>
                            <span>Billing</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                    @endif
                    @if (! $isPlatformAdmin)
                        <div class="menu-section">Overview</div>
                        <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"></path>
                                </svg>
                            </span>
                            <span>Dashboard</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <div class="menu-section">Residents</div>
                        <a href="{{ route('residents.index') }}" class="menu-item {{ request()->routeIs('residents.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </span>
                            <span>Residents</span>
                            <span class="menu-count">{{ $navStats['residents'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('resident-categories.index') }}" class="menu-item {{ request()->routeIs('resident-categories.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 12v7a2 2 0 0 1-2 2h-7l-7-7V5a2 2 0 0 1 2-2h7z"></path>
                                    <circle cx="7.5" cy="7.5" r="1.5"></circle>
                                </svg>
                            </span>
                            <span>Categories</span>
                            <span class="menu-count">{{ $navStats['categories'] ?? 0 }}</span>
                        </a>
                        <div class="menu-section">Billing</div>
                        <a href="{{ route('charges.index') }}" class="menu-item {{ request()->routeIs('charges.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 1v22"></path>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14.5a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                            </span>
                            <span>Service charges</span>
                            <span class="menu-count">{{ $navStats['charges'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('invoices.index') }}" class="menu-item {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <path d="M14 2v6h6"></path>
                                    <path d="M16 13H8"></path>
                                    <path d="M16 17H8"></path>
                                    <path d="M10 9H8"></path>
                                </svg>
                            </span>
                            <span>Invoices</span>
                            <span class="menu-count">{{ $navStats['invoices'] ?? 0 }}</span>
                        </a>
                        <div class="menu-section">Collections</div>
                        <a href="{{ route('payments.index') }}" class="menu-item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                    <path d="M2 10h20"></path>
                                    <path d="M6 15h4"></path>
                                </svg>
                            </span>
                            <span>Payments</span>
                            <span class="menu-count">{{ $navStats['payments'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('communications.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('communications.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"></path>
                                </svg>
                            </span>
                            <span>Communications</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <a href="{{ route('mpesa.transactions.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('mpesa.transactions.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92V21a1 1 0 0 1-1.09 1 19.8 19.8 0 0 1-8.63-3.07A19.5 19.5 0 0 1 3.15 10.72 19.8 19.8 0 0 1 .08 2.09 1 1 0 0 1 1 1h4.09a1 1 0 0 1 1 .75c.12.45.27.9.45 1.33a1 1 0 0 1-.23 1.06L5.1 5.91a16 16 0 0 0 6.99 6.99l1.77-1.21a1 1 0 0 1 1.06-.23c.43.18.88.33 1.33.45a1 1 0 0 1 .75 1z"></path>
                                </svg>
                            </span>
                            <span>M-Pesa</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <a href="{{ route('reconciliation.index') }}" class="menu-item {{ request()->routeIs('reconciliation.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 2v6h-6"></path>
                                    <path d="M3 12a9 9 0 0 1 15-6.7L21 8"></path>
                                    <path d="M3 22v-6h6"></path>
                                    <path d="M21 12a9 9 0 0 1-15 6.7L3 16"></path>
                                </svg>
                            </span>
                            <span>Reconciliation</span>
                            <span class="menu-count">{{ $navStats['reconciliation'] ?? 0 }}</span>
                        </a>
                        <div class="menu-section">Insights</div>
                        <a href="{{ route('reports.index') }}" class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3v18h18"></path>
                                    <path d="M7 13v4"></path>
                                    <path d="M12 9v8"></path>
                                    <path d="M17 6v11"></path>
                                </svg>
                            </span>
                            <span>Reports</span>
                            <span class="menu-count">{{ $navStats['reports'] ?? 0 }}</span>
                        </a>
                        <div class="menu-section">Workspace</div>
                        <a href="{{ route('users.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </span>
                            <span>Users</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <a href="{{ route('settings.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c0 .67.26 1.31.73 1.78.47.47 1.11.73 1.78.73H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                </svg>
                            </span>
                            <span>Settings</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <a href="{{ route('billing.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('billing.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 2h12v20l-3-2-3 2-3-2-3 2z"></path>
                                    <path d="M8 7h8"></path>
                                    <path d="M8 11h8"></path>
                                    <path d="M8 15h5"></path>
                                </svg>
                            </span>
                            <span>Billing</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                    @endif
                </nav>
                <div class="sidebar-footer">
                    @if (! $isPlatformAdmin)
                        <a href="{{ route('docs.index') }}" class="{{ request()->routeIs('docs.*') ? 'active' : '' }}">Docs</a>
                    @endif
                    <span>Profile settings</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Log out</button>
                    </form>
                </div>
            </aside>
            @endunless
            <main class="main-area">
                <header class="top-bar">
                    <div>
                        <p class="eyebrow">@yield('page-breadcrumb', 'Home / Dashboard')</p>
                        <h1>@yield('page-title', 'Overview')</h1>
                        <p class="muted">@yield('page-subtitle', 'Stay ahead of occupancy, inflows, and open balances.')</p>
                    </div>
                    <div class="user-pill">
                        <div class="user-chip">{{ auth()->user()->email ?? 'admin@example.com' }}</div>
                        <div class="workspace-switch">{{ $workspace->name ?? 'No workspace' }}</div>
                    </div>
                </header>

                @yield('hero')

                @yield('content')
            </main>
        </div>
        <div class="mobile-sidebar-overlay" id="mobileSidebarOverlay" aria-hidden="true"></div>
        @if (! $isPlatformAdmin && ! $hideNavigation)
            <nav class="bottom-nav" aria-label="Primary">
                <div class="bottom-nav__items">
                    <a href="{{ route('dashboard') }}" class="bottom-nav__item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z" />
                        </svg>
                        <span>Home</span>
                    </a>
                    <a href="{{ route('residents.index') }}" class="bottom-nav__item {{ request()->routeIs('residents.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        <span>Residents</span>
                    </a>
                    <a href="{{ route('charges.index') }}" class="bottom-nav__item {{ request()->routeIs('charges.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 1v22" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14.5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                        <span>Charges</span>
                    </a>
                    <a href="{{ route('invoices.index') }}" class="bottom-nav__item {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M6 2h10l4 4v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" />
                            <path d="M14 2v6h6" />
                            <path d="M8 13h8" />
                            <path d="M8 17h8" />
                        </svg>
                        <span>Invoices</span>
                    </a>
                    <a href="{{ route('payments.index') }}" class="bottom-nav__item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="2" y="5" width="20" height="14" rx="2" />
                            <path d="M2 10h20" />
                        </svg>
                        <span>Payments</span>
                    </a>
                    <button type="button" class="bottom-nav__item" id="bottomNavMore" aria-label="More" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="1" />
                            <circle cx="19" cy="12" r="1" />
                            <circle cx="5" cy="12" r="1" />
                        </svg>
                        <span>More</span>
                    </button>
                </div>
            </nav>
        @endif
        @stack('modals')
        @stack('scripts')
        <script>
            (function () {
                const sidebar = document.querySelector('.sidebar');
                const overlay = document.getElementById('mobileSidebarOverlay');
                const moreButton = document.getElementById('bottomNavMore');

                if (!sidebar || !overlay || !moreButton) return;

                const isMobile = () => window.matchMedia('(max-width: 640px)').matches;

                const openSidebar = () => {
                    if (!isMobile()) return;
                    sidebar.classList.add('sidebar--open');
                    overlay.classList.add('mobile-sidebar-overlay--open');
                    overlay.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('body--sidebar-open');
                    moreButton.classList.add('active');
                    moreButton.setAttribute('aria-expanded', 'true');
                };

                const closeSidebar = () => {
                    sidebar.classList.remove('sidebar--open');
                    overlay.classList.remove('mobile-sidebar-overlay--open');
                    overlay.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('body--sidebar-open');
                    moreButton.classList.remove('active');
                    moreButton.setAttribute('aria-expanded', 'false');
                };

                const toggleSidebar = () => {
                    if (sidebar.classList.contains('sidebar--open')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                };

                moreButton.addEventListener('click', toggleSidebar);
                overlay.addEventListener('click', closeSidebar);

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') closeSidebar();
                });

                sidebar.addEventListener('click', (event) => {
                    const target = event.target;
                    if (!(target instanceof Element)) return;
                    if (target.closest('a')) closeSidebar();
                });

                window.addEventListener('resize', () => {
                    if (!isMobile()) closeSidebar();
                });
            })();
        </script>
    </body>
</html>



