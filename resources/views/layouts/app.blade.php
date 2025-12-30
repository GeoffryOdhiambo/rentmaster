@php
    $systemSettings = \App\Support\SystemSettings::get();
@endphp
ï»¿<!DOCTYPE html>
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

            a {
                color: inherit;
            }

            .app-shell {
                display: flex;
                min-height: 100vh;
            }

            .sidebar {
                width: 280px;
                background: #ffffff;
                border-right: 1px solid #e2e8f0;
                padding: 1.5rem;
                display: flex;
                flex-direction: column;
                gap: 1.2rem;
            }

            .brand {
                font-weight: 700;
                font-size: 1.4rem;
                color: #f0b429;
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
                gap: 0.3rem;
            }

            .menu-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.65rem 0.9rem;
                border-radius: 12px;
                text-decoration: none;
                color: #0f172a;
                font-weight: 600;
            }

            .menu-item.menu-item--plain {
                justify-content: flex-start;
                gap: 0.5rem;
            }

            .menu-item.active,
            .menu-item:hover {
                background: #f1f5f9;
            }

            .menu-count {
                font-size: 0.85rem;
                color: #94a3b8;
            }

            .sidebar-footer {
                margin-top: auto;
                display: grid;
                gap: 0.4rem;
                font-size: 0.9rem;
                color: #94a3b8;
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

            .topbar-search {
                flex: 1;
                min-width: min(420px, 100%);
                max-width: 560px;
                display: flex;
                gap: 0.6rem;
                align-items: center;
                justify-content: center;
            }

            .topbar-search input {
                width: 100%;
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

            @media (max-width: 1080px) {
                .app-shell {
                    flex-direction: column;
                }

                .sidebar {
                    width: 100%;
                    border-right: none;
                    border-bottom: 1px solid #e2e8f0;
                    flex-direction: row;
                    flex-wrap: wrap;
                    justify-content: space-between;
                }

                .sidebar footer,
                .workspace-card {
                    flex: 1 1 240px;
                }

                .main-area {
                    padding: 1.5rem;
                }
            }

            @media (max-width: 640px) {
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
            $navStats = $navStats ?? ['residents' => 0, 'charges' => 0, 'invoices' => 0, 'payments' => 0, 'categories' => 0, 'reports' => 0];
            $workspace = $currentBusiness ?? auth()->user()?->business;
            $isPlatformAdmin = auth()->user()?->role === 'admin';
        @endphp
        <div class="app-shell">
            <aside class="sidebar">
                <div class="brand">
                    @if ($systemSettings->logo_url)
                        <img src="{{ $systemSettings->logo_url }}" alt="{{ $systemSettings->site_name }}">
                    @else
                        {{ $systemSettings->site_name ?? 'EstateAdmin' }}
                    @endif
                </div>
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
                        <a href="{{ route('businesses.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('businesses.*') ? 'active' : '' }}">
                            <span>Businesses</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <a href="{{ route('system.options.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('system.options.*') ? 'active' : '' }}">
                            <span>System options</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <a href="{{ route('system.plans.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('system.plans.*') ? 'active' : '' }}">
                            <span>Plans</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                    @endif
                    @if (! $isPlatformAdmin)
                        <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <span>Dashboard</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <a href="{{ route('residents.index') }}" class="menu-item {{ request()->routeIs('residents.*') ? 'active' : '' }}">
                            <span>Residents</span>
                            <span class="menu-count">{{ $navStats['residents'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('resident-categories.index') }}" class="menu-item {{ request()->routeIs('resident-categories.*') ? 'active' : '' }}">
                            <span>Categories</span>
                            <span class="menu-count">{{ $navStats['categories'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('charges.index') }}" class="menu-item {{ request()->routeIs('charges.*') ? 'active' : '' }}">
                            <span>Service charges</span>
                            <span class="menu-count">{{ $navStats['charges'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('reports.index') }}" class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <span>Reports</span>
                            <span class="menu-count">{{ $navStats['reports'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('invoices.index') }}" class="menu-item {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                            <span>Invoices</span>
                            <span class="menu-count">{{ $navStats['invoices'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('payments.index') }}" class="menu-item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                            <span>Payments</span>
                            <span class="menu-count">{{ $navStats['payments'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('users.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <span>Users</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                        <a href="{{ route('settings.index') }}" class="menu-item menu-item--plain {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <span>Settings</span>
                            <span class="menu-count">&gt;</span>
                        </a>
                    @endif
                </nav>
                <div class="sidebar-footer">
                    <span>Docs</span>
                    <span>Profile settings</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Log out</button>
                    </form>
                </div>
            </aside>
            <main class="main-area">
                <header class="top-bar">
                    <div>
                        <p class="eyebrow">@yield('page-breadcrumb', 'Home / Dashboard')</p>
                        <h1>@yield('page-title', 'Overview')</h1>
                        <p class="muted">@yield('page-subtitle', 'Stay ahead of occupancy, inflows, and open balances.')</p>
                    </div>
                    @hasSection('topbar')
                        @yield('topbar')
                    @endif
                    <div class="user-pill">
                        <div class="user-chip">{{ auth()->user()->email ?? 'admin@example.com' }}</div>
                        <div class="workspace-switch">{{ $workspace->name ?? 'No workspace' }}</div>
                    </div>
                </header>

                @yield('hero')

                @yield('content')
            </main>
        </div>
        @stack('modals')
        @stack('scripts')
    </body>
</html>



