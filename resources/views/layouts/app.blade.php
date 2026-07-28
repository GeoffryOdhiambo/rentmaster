@php
    $systemSettings = \App\Support\SystemSettings::get();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', $systemSettings->site_name ?? 'RentalMaster')</title>
        @if ($systemSettings->favicon_url)
            <link rel="icon" type="image/png" href="{{ $systemSettings->favicon_url }}">
        @else
            <link rel="icon" href="{{ asset('favicon.ico') }}">
        @endif
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
        <style>
            :root {
                color-scheme: light;
                --font-sans: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
                --font-display: Sora, Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                background: #f5f7fb;
                color: #0f172a;
                font-family: var(--font-sans);
                font-size: 14px;
                line-height: 1.5;
                -webkit-font-smoothing: antialiased;
                text-rendering: optimizeLegibility;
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
                background: #f5f7fb;
            }

            .sidebar {
                width: 278px;
                background: #ffffff;
                border-right: 1px solid #e2e8f0;
                padding: 1.05rem 1rem;
                display: flex;
                flex-direction: column;
                gap: 1.1rem;
                position: sticky;
                top: 0;
                align-self: flex-start;
                height: 100vh;
                overflow: auto;
                z-index: 40;
            }

            .sidebar::before {
                content: none;
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 0.85rem;
                font-family: var(--font-display);
                font-weight: 800;
                font-size: 1.34rem;
                line-height: 1.15;
                color: #f0b429;
                text-decoration: none;
                min-height: 58px;
                padding: 0.1rem 0.15rem 0.35rem;
            }

            .brand img {
                width: 48px;
                height: 48px;
                border-radius: 6px;
                object-fit: cover;
                display: block;
            }

            .brand-mark {
                width: 48px;
                height: 48px;
                border-radius: 6px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex: 0 0 auto;
                background: #f0b429;
                color: #ffffff;
                font-size: 1.05rem;
                font-weight: 800;
                box-shadow: inset 0 -10px 18px rgba(15, 23, 42, 0.14);
            }

            .brand-info {
                display: flex;
                flex-direction: column;
                gap: 0.1rem;
            }

            .brand-text {
                display: block;
            }

            .brand-mode {
                font-family: var(--font-sans);
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.04em;
                line-height: 1;
            }

            .workspace-card {
                border: 1px solid #e2e8f0;
                border-radius: 7px;
                padding: 0.75rem;
                background: #ffffff;
                box-shadow: none;
                position: relative;
                z-index: 1;
            }

            .workspace-card h2 {
                margin: 0.25rem 0 0.1rem;
                font-size: 0.92rem;
            }

            .workspace-card p {
                margin: 0;
                color: #64748b;
                font-size: 0.8rem;
            }

            .status-pill {
                display: inline-flex;
                align-items: center;
                gap: 0.3rem;
                border-radius: 999px;
                font-size: 0.72rem;
                font-weight: 600;
                padding: 0.22rem 0.55rem;
                margin-top: 0.6rem;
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
                gap: 0.34rem;
                width: 100%;
                position: relative;
                z-index: 1;
            }

            .menu-section {
                display: flex;
                align-items: center;
                gap: 0.55rem;
                margin-top: 0.58rem;
                padding: 0.08rem 0.25rem;
                text-transform: uppercase;
                letter-spacing: 0.09em;
                font-size: 0.68rem;
                line-height: 1;
                font-weight: 600;
                color: #94a3b8;
                position: relative;
            }

            .menu-section::before {
                content: none;
            }

            .menu-section::after {
                content: '';
                height: 1px;
                flex: 1;
                background: #e2e8f0;
            }

            .menu-section:first-of-type {
                margin-top: 0.2rem;
            }

            .menu-item {
                display: flex;
                align-items: center;
                gap: 0.72rem;
                justify-content: flex-start;
                min-height: 44px;
                padding: 0.58rem 0.72rem;
                border-radius: 8px;
                text-decoration: none;
                color: #374151;
                font-size: 0.875rem;
                font-weight: 500;
                line-height: 1.25;
                width: 100%;
                border: 1px solid transparent;
                background: transparent;
                transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
            }

            .menu-item.menu-item--plain {
                justify-content: flex-start;
                gap: 0.72rem;
            }

            .menu-icon {
                width: 22px;
                height: 22px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                color: #475569;
                flex-shrink: 0;
            }

            .menu-icon svg {
                width: 19px;
                height: 19px;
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
                color: #0ea5e9;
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

            .menu-item--plain .menu-count {
                background: transparent;
                color: #64748b;
                min-width: auto;
                padding: 0;
            }

            .sidebar-footer {
                margin-top: auto;
                display: grid;
                gap: 0.4rem;
                font-size: 0.82rem;
                color: #475569;
                border: 1px solid #e2e8f0;
                border-radius: 7px;
                padding: 0.65rem;
                background: #ffffff;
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
                border-radius: 6px;
                padding: 0.6rem 0.9rem;
                font-weight: 600;
                background: #0f172a;
                color: #fff;
                cursor: pointer;
            }

            .main-area {
                flex: 1;
                min-width: 0;
                padding: 0 1.5rem 2rem;
                display: flex;
                flex-direction: column;
                gap: 1.5rem;
            }

            .top-bar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1.25rem;
                flex-wrap: wrap;
                background: #ffffff;
                border: 0;
                border-bottom: 1px solid #e2e8f0;
                border-radius: 0;
                margin: 0 -1.5rem;
                padding: 0.75rem 1.5rem;
                box-shadow: 0 1px 0 #e2e8f0;
                position: sticky;
                top: 0;
                z-index: 35;
            }

            .page-heading {
                min-width: min(100%, 420px);
                flex: 1;
                display: flex;
                flex-direction: column;
                gap: 0.1rem;
            }

            .eyebrow {
                letter-spacing: 0.05em;
                font-size: 0.68rem;
                color: #94a3b8;
                margin: 0;
                font-weight: 500;
                text-transform: uppercase;
            }

            h1,
            h2,
            h3 {
                font-family: var(--font-display);
                color: #07152f;
                letter-spacing: -0.01em;
                line-height: 1.18;
            }

            h1 {
                margin: 0.05rem 0;
                font-size: 1.75rem;
                font-weight: 700;
            }

            h2 {
                font-size: 1rem;
                font-weight: 700;
            }

            h3 {
                font-size: 0.9rem;
                font-weight: 600;
            }

            .muted {
                color: #94a3b8;
                margin: 0;
                font-size: 0.78rem;
                line-height: 1.45;
            }

            .user-pill {
                display: flex;
                align-items: center;
                gap: 0.55rem;
                border: 1px solid #e2e8f0;
                border-radius: 6px;
                padding: 0.3rem 0.7rem 0.3rem 0.36rem;
                background: #ffffff;
                color: #0f172a;
            }

            .user-avatar {
                width: 32px;
                height: 32px;
                border-radius: 999px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: #0f172a;
                color: #ffffff;
                font-size: 0.82rem;
                font-weight: 700;
            }

            .user-status {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                color: #475569;
                font-size: 0.8rem;
                font-weight: 500;
            }

            @keyframes status-ping {
                0%   { transform: scale(1);   opacity: 1; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.8); }
                50%  { transform: scale(1.25); opacity: 1; box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
                100% { transform: scale(1);   opacity: 1; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
            }

            .user-status::before {
                content: '';
                width: 8px;
                height: 8px;
                border-radius: 999px;
                background: #10b981;
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.8);
                animation: status-ping 1.4s ease-in-out infinite;
            }

            .hero {
                background: linear-gradient(135deg, #0ea5e9, #059669);
                border-radius: 10px;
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
                line-height: 1.55;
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
                padding: 0.25rem 0.75rem;
                font-weight: 600;
                font-size: 0.75rem;
                line-height: 1.2;
                color: #0f172a;
            }

            .hero .tag {
                background: rgba(255, 255, 255, 0.16);
                border-color: rgba(255, 255, 255, 0.22);
                color: rgba(255, 255, 255, 0.96);
            }

            .btn {
                border: none;
                border-radius: 6px;
                padding: 0.65rem 1.25rem;
                font-weight: 600;
                font-size: 0.9rem;
                line-height: 1.1;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.4rem;
                min-height: 40px;
                white-space: nowrap;
            }

            .btn-sm {
                padding: 0.5rem 1rem;
                font-size: 0.92rem;
            }

            .btn svg,
            .icon-button svg {
                width: 15px;
                height: 15px;
                stroke: currentColor;
                stroke-width: 2;
                stroke-linecap: round;
                stroke-linejoin: round;
                fill: none;
                flex: 0 0 auto;
            }

            .icon-button {
                width: 30px;
                height: 30px;
                min-width: 30px;
                min-height: 30px;
                border: 1px solid #e2e8f0;
                border-radius: 6px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: #f8fafc;
                color: #334155;
                text-decoration: none;
                cursor: pointer;
                transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
            }

            .icon-button:hover {
                background: #e0f2fe;
                border-color: #7dd3fc;
                color: #0284c7;
                transform: translateY(-1px);
            }

            .icon-button--success:hover {
                background: #dcfce7;
                border-color: #86efac;
                color: #16a34a;
            }

            .row-actions {
                display: inline-flex;
                align-items: center;
                justify-content: flex-end;
                gap: 0.3rem;
                flex-wrap: nowrap;
                white-space: nowrap;
            }

            .row-actions form {
                display: inline-flex;
                margin: 0;
            }

            .sr-only {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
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

            .kpi-grid {
                grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            }

            .panel,
            .kpi-card,
            .card {
                background: #fff;
                border-radius: 8px;
                padding: 1.5rem;
                border: 1px solid #e2e8f0;
                box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
            }

            .kpi-card {
                display: grid;
                align-content: start;
                gap: 0.35rem;
                min-width: 0;
            }

            .kpi-note {
                font-size: 0.7rem;
                font-weight: 600;
                color: #94a3b8;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                margin: 0;
            }

            .kpi-card strong {
                display: block;
                min-width: 0;
                overflow-wrap: anywhere;
                line-height: 1.2;
                font-size: 1.45rem;
                font-family: var(--font-display);
                font-weight: 700;
                color: #0f172a;
            }

            .kpi-card .tag {
                justify-self: start;
                margin-top: 0.2rem;
            }

            .card-header {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                gap: 1rem;
                align-items: center;
            }

            .card-header > div {
                min-width: min(100%, 220px);
            }

            .action-row,
            .form-actions {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 0.75rem;
            }

            .action-row {
                justify-content: flex-start;
            }

            .dashboard-quick-actions {
                display: grid;
                gap: 0.6rem;
            }

            .dashboard-quick-actions .btn {
                width: 100%;
            }

            .occupancy-stack {
                display: grid;
                gap: 0.75rem;
                margin-top: 1.1rem;
            }

            .occupancy-stack .tag {
                justify-self: start;
            }

            .occupancy-meta {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
                align-items: center;
                margin-top: 0;
            }

            .form-actions {
                padding-top: 0.25rem;
                justify-content: flex-end;
            }

            .filter-toggle {
                display: inline-flex;
                flex-direction: row;
                align-items: center;
                gap: 0.5rem;
                min-height: 44px;
                padding: 0 0.4rem 0 0;
                color: #475569;
                font-weight: 600;
            }

            .filter-toggle input {
                width: 18px;
                height: 18px;
                padding: 0;
            }

            .report-card-grid {
                display: grid;
                gap: 1rem;
                grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                margin-top: 1.25rem;
            }

            .report-card {
                display: flex;
                flex-direction: column;
                min-height: 188px;
                text-decoration: none;
                color: inherit;
                border: 1px solid #e2e8f0;
                box-shadow: 0 10px 20px rgba(15, 23, 42, 0.05);
                transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            }

            .report-card:hover {
                transform: translateY(-2px);
                border-color: rgba(14, 165, 233, 0.28);
                box-shadow: 0 16px 30px rgba(15, 23, 42, 0.08);
            }

            .report-card h3 {
                margin: 0.45rem 0 0.55rem;
            }

            .report-card .muted {
                line-height: 1.5;
            }

            .report-card__action {
                margin-top: auto;
                padding-top: 1.25rem;
                display: flex;
                justify-content: flex-start;
            }

            .report-card__action .tag {
                margin: 0;
            }

            .status-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 999px;
                padding: 0.28rem 0.75rem;
                font-size: 0.82rem;
                font-weight: 700;
                line-height: 1.1;
                border: 1px solid transparent;
                white-space: nowrap;
            }

            .status-badge--vacant {
                background: #f0fdf4;
                color: #059669;
                border-color: #bbf7d0;
            }

            .status-badge--occupied {
                background: #f0f9ff;
                color: #0284c7;
                border-color: #bae6fd;
            }

            .status-badge--reserved {
                background: #fffbeb;
                color: #b45309;
                border-color: #fde68a;
            }

            .status-badge--maintenance {
                background: #fef2f2;
                color: #dc2626;
                border-color: #fecaca;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 0.75rem;
            }

            th,
            td {
                padding: 0.45rem 0.75rem;
                border-bottom: 1px solid #f1f5f9;
                text-align: left;
                font-size: 0.84rem;
                line-height: 1.4;
            }

            thead th {
                padding: 0.4rem 0.75rem;
            }

            thead {
                background: #f8fafc;
                text-transform: uppercase;
                letter-spacing: 0.07em;
                font-size: 0.68rem;
                color: #94a3b8;
                font-weight: 700;
            }

            .table-wrapper {
                overflow-x: auto;
            }

            form label {
                display: flex;
                flex-direction: column;
                gap: 0.3rem;
                color: #64748b;
                font-size: 0.82rem;
                font-weight: 400;
                letter-spacing: 0.01em;
            }

            input,
            select,
            textarea {
                border: 1px solid #e2e8f0;
                border-radius: 6px;
                padding: 0.65rem 0.9rem;
                font: inherit;
                font-size: 0.94rem;
                color: #0f172a;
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
                border-radius: 6px;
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
                border-radius: 8px;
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
                border-radius: 6px;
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
                    position: relative;
                    height: auto;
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

                .top-bar {
                    align-items: flex-start;
                }

                .action-row,
                .form-actions {
                    justify-content: flex-start;
                }

                .form-actions .btn,
                .action-row .btn {
                    flex: 1 1 160px;
                }

                .action-row .icon-button,
                .row-actions {
                    flex: 0 0 auto;
                }

                .user-pill {
                    padding-right: 0.4rem;
                }

                .user-status {
                    width: 1px;
                    height: 1px;
                    overflow: hidden;
                    position: absolute;
                    white-space: nowrap;
                    clip: rect(0 0 0 0);
                }
            }
        </style>
        @stack('styles')
    </head>
    <body>
        @include('partials.logout')
        @php
            $navStats = $navStats ?? ['properties' => 0, 'units' => 0, 'residents' => 0, 'charges' => 0, 'invoices' => 0, 'payments' => 0, 'categories' => 0, 'reports' => 0, 'reconciliation' => 0];
            $workspace = $currentBusiness ?? auth()->user()?->business;
            $managementMode = $workspace?->management_mode ?? 'rental';
            $isRental  = $managementMode === 'rental';
            $isEstate  = $managementMode === 'estate';
            $isHybrid  = $managementMode === 'hybrid';
            $isPlatformAdmin = auth()->user()?->role === 'admin' && empty(auth()->user()?->business_id);
            $accountSeed = (string) (auth()->user()?->name ?? auth()->user()?->email ?? 'User');
            $accountInitial = strtoupper(substr(trim($accountSeed) !== '' ? trim($accountSeed) : 'User', 0, 1));
            $hideNavigation = ! $isPlatformAdmin
                && $workspace
                && empty($workspace->onboarding_completed_at)
                && request()->routeIs('onboarding.*');
        @endphp
        <div class="app-shell">
            @unless ($hideNavigation)
            <aside class="sidebar">
                @if (! $isPlatformAdmin)
                @php
                    $modeConfig = match($managementMode) {
                        'rental'  => ['label' => 'Rental Mode', 'color' => '#0ea5e9'],
                        'estate'  => ['label' => 'Estate Mode', 'color' => '#10b981'],
                        default   => ['label' => 'Hybrid Mode', 'color' => '#8b5cf6'],
                    };
                @endphp
                @endif
                <a class="brand" href="{{ route('landing') }}" aria-label="Go to landing page">
                    @if ($systemSettings->logo_url)
                        <img src="{{ $systemSettings->logo_url }}" alt="{{ $systemSettings->site_name }}">
                    @else
                        <span class="brand-mark" aria-hidden="true">{{ strtoupper(substr($systemSettings->site_name ?? 'RentalMaster', 0, 1)) }}</span>
                    @endif
                    <span class="brand-info">
                        <span class="brand-text">{{ $systemSettings->site_name ?? 'RentalMaster' }}</span>
                        @if (! $isPlatformAdmin)
                        <span class="brand-mode" style="color:{{ $modeConfig['color'] }};">{{ $modeConfig['label'] }}</span>
                        @endif
                    </span>
                </a>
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
                        {{-- OVERVIEW --}}
                        <div class="menu-section">Overview</div>
                        <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"></path></svg></span>
                            <span>Dashboard</span>
                        </a>

                        {{-- PROPERTY --}}
                        <div class="menu-section">Property</div>
                        <a href="{{ route('properties.index') }}" class="menu-item {{ request()->routeIs('properties.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 22h18"></path><path d="M6 22V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v18"></path><path d="M9 8h2"></path><path d="M13 8h2"></path><path d="M9 12h2"></path><path d="M13 12h2"></path></svg></span>
                            <span>Properties</span>
                            <span class="menu-count">{{ $navStats['properties'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('units.index') }}" class="menu-item {{ request()->routeIs('units.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21V5a2 2 0 0 1 2-2h8l6 6v12"></path><path d="M14 3v6h6"></path><path d="M9 21v-6h4v6"></path><path d="M8 11h1"></path><path d="M12 11h1"></path></svg></span>
                            <span>Units</span>
                            <span class="menu-count">{{ $navStats['units'] ?? 0 }}</span>
                        </a>
                        @if(! $isRental)
                        <a href="{{ route('occupancy.index') }}" class="menu-item {{ request()->routeIs('occupancy.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span>
                            <span>Occupancy Board</span>
                            @if(($navStats['units'] ?? 0) > 0)
                            <span class="menu-count" style="background:#10b981;color:#fff;">Live</span>
                            @endif
                        </a>
                        <a href="{{ route('parking.index') }}" class="menu-item {{ request()->routeIs('parking.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/></svg></span>
                            <span>Parking</span>
                        </a>
                        @endif

                        {{-- PEOPLE --}}
                        <div class="menu-section">People</div>
                        @if($isHybrid)
                            {{-- Hybrid: show Tenants (block) and Residents (estate) separately --}}
                            <a href="{{ route('residents.index', ['person_type' => 'tenant']) }}"
                               class="menu-item {{ request()->routeIs('residents.*') && request('person_type') === 'tenant' ? 'active' : '' }}">
                                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
                                <span>Tenants</span>
                                <span class="menu-count">{{ $navStats['tenants'] ?? 0 }}</span>
                            </a>
                            <a href="{{ route('residents.index', ['person_type' => 'resident']) }}"
                               class="menu-item {{ request()->routeIs('residents.*') && request('person_type') === 'resident' ? 'active' : '' }}">
                                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
                                <span>Residents</span>
                                <span class="menu-count">{{ $navStats['estate_residents'] ?? 0 }}</span>
                            </a>
                        @else
                            <a href="{{ route('residents.index') }}" class="menu-item {{ request()->routeIs('residents.*') ? 'active' : '' }}">
                                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
                                <span>{{ $isRental ? 'Tenants' : 'Residents' }}</span>
                                <span class="menu-count">{{ $navStats['residents'] ?? 0 }}</span>
                            </a>
                        @endif
                        @if(! $isRental)
                        <a href="{{ route('leases.index') }}" class="menu-item {{ request()->routeIs('leases.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path><path d="M16 13H8"></path><path d="M16 17H8"></path><path d="M10 9H8"></path></svg></span>
                            <span>Leases</span>
                        </a>
                        <a href="{{ route('visitors.index') }}" class="menu-item {{ request()->routeIs('visitors.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path><line x1="20" y1="8" x2="23" y2="8"></line><line x1="21.5" y1="6.5" x2="21.5" y2="9.5"></line></svg></span>
                            <span>Visitors</span>
                        </a>
                        <a href="{{ route('staff.index') }}" class="menu-item {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-4 0v2"/><line x1="12" y1="12" x2="12" y2="16"/><line x1="10" y1="14" x2="14" y2="14"/></svg></span>
                            <span>Staff</span>
                        </a>
                        <a href="{{ route('vendors.index') }}" class="menu-item {{ request()->routeIs('vendors.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg></span>
                            <span>Vendors</span>
                        </a>
                        @endif
                        <a href="{{ route('resident-categories.index') }}" class="menu-item {{ request()->routeIs('resident-categories.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12v7a2 2 0 0 1-2 2h-7l-7-7V5a2 2 0 0 1 2-2h7z"></path><circle cx="7.5" cy="7.5" r="1.5"></circle></svg></span>
                            <span>Categories</span>
                            <span class="menu-count">{{ $navStats['categories'] ?? 0 }}</span>
                        </a>

                        {{-- BILLING --}}
                        <div class="menu-section">Billing</div>
                        @if(! $isEstate)
                        <a href="{{ route('charges.index') }}" class="menu-item {{ request()->routeIs('charges.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14.5a3.5 3.5 0 0 1 0 7H6"></path></svg></span>
                            <span>Service Charges</span>
                            <span class="menu-count">{{ $navStats['charges'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('invoices.index') }}" class="menu-item {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path><path d="M16 13H8"></path><path d="M16 17H8"></path><path d="M10 9H8"></path></svg></span>
                            <span>Invoices</span>
                            <span class="menu-count">{{ $navStats['invoices'] ?? 0 }}</span>
                        </a>
                        @endif
                        <a href="{{ route('utilities.index') }}" class="menu-item {{ request()->routeIs('utilities.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18.364 5.636a9 9 0 1 1-12.728 0"/><line x1="12" y1="2" x2="12" y2="12"/></svg></span>
                            <span>Utilities</span>
                        </a>

                        {{-- COLLECTIONS (rental + hybrid only) --}}
                        @if(! $isEstate)
                        <div class="menu-section">Collections</div>
                        <a href="{{ route('payments.index') }}" class="menu-item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><path d="M2 10h20"></path><path d="M6 15h4"></path></svg></span>
                            <span>Payments</span>
                            <span class="menu-count">{{ $navStats['payments'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('mpesa.transactions.index') }}" class="menu-item {{ request()->routeIs('mpesa.transactions.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92V21a1 1 0 0 1-1.09 1 19.8 19.8 0 0 1-8.63-3.07A19.5 19.5 0 0 1 3.15 10.72 19.8 19.8 0 0 1 .08 2.09 1 1 0 0 1 1 1h4.09a1 1 0 0 1 1 .75c.12.45.27.9.45 1.33a1 1 0 0 1-.23 1.06L5.1 5.91a16 16 0 0 0 6.99 6.99l1.77-1.21a1 1 0 0 1 1.06-.23c.43.18.88.33 1.33.45a1 1 0 0 1 .75 1z"></path></svg></span>
                            <span>M-Pesa</span>
                        </a>
                        <a href="{{ route('reconciliation.index') }}" class="menu-item {{ request()->routeIs('reconciliation.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2v6h-6"></path><path d="M3 12a9 9 0 0 1 15-6.7L21 8"></path><path d="M3 22v-6h6"></path><path d="M21 12a9 9 0 0 1-15 6.7L3 16"></path></svg></span>
                            <span>Reconciliation</span>
                            <span class="menu-count">{{ $navStats['reconciliation'] ?? 0 }}</span>
                        </a>
                        @endif

                        {{-- MAINTENANCE --}}
                        <div class="menu-section">Maintenance</div>
                        <a href="{{ route('maintenance.records.index') }}" class="menu-item {{ request()->routeIs('maintenance.records.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg></span>
                            <span>Maintenance Records</span>
                        </a>
                        <a href="{{ route('maintenance.services.index') }}" class="menu-item {{ request()->routeIs('maintenance.services.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg></span>
                            <span>Scheduled Services</span>
                        </a>
                        @if(! $isRental)
                        <a href="{{ route('assets.index') }}" class="menu-item {{ request()->routeIs('assets.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg></span>
                            <span>Assets</span>
                        </a>
                        @endif

                        {{-- SECURITY (estate + hybrid only) --}}
                        @if(! $isRental)
                        <div class="menu-section">Security</div>
                        <a href="{{ route('security.incidents.index') }}" class="menu-item {{ request()->routeIs('security.incidents.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
                            <span>Incidents</span>
                        </a>
                        <a href="{{ route('security.patrols.index') }}" class="menu-item {{ request()->routeIs('security.patrols.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
                            <span>Patrol Logs</span>
                        </a>
                        @endif

                        {{-- OPERATIONS (estate + hybrid only) --}}
                        @if(! $isRental)
                        <div class="menu-section">Operations</div>
                        <a href="{{ route('complaints.index') }}" class="menu-item {{ request()->routeIs('complaints.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg></span>
                            <span>Complaints</span>
                        </a>
                        <a href="{{ route('communications.index') }}" class="menu-item {{ request()->routeIs('communications.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"></path></svg></span>
                            <span>Communications</span>
                        </a>
                        <a href="{{ route('documents.index') }}" class="menu-item {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg></span>
                            <span>Documents</span>
                        </a>
                        @endif

                        {{-- REAL ESTATE SALES (estate + hybrid only) --}}
                        @if(! $isRental)
                        <div class="menu-section">Real Estate</div>
                        <a href="{{ route('sales.listings.index') }}" class="menu-item {{ request()->routeIs('sales.listings.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg></span>
                            <span>Listings</span>
                        </a>
                        <a href="{{ route('sales.buyers.index') }}" class="menu-item {{ request()->routeIs('sales.buyers.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></span>
                            <span>Buyers / Leads</span>
                        </a>
                        <a href="{{ route('sales.visits.index') }}" class="menu-item {{ request()->routeIs('sales.visits.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><circle cx="12" cy="13" r="3"/></svg></span>
                            <span>Site Visits</span>
                        </a>
                        <a href="{{ route('sales.agreements.index') }}" class="menu-item {{ request()->routeIs('sales.agreements.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 15l2 2 4-4"/></svg></span>
                            <span>Agreements</span>
                        </a>
                        @endif

                        {{-- INSIGHTS --}}
                        <div class="menu-section">Insights</div>
                        <a href="{{ route('analytics.index') }}" class="menu-item {{ request()->routeIs('analytics.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg></span>
                            <span>Analytics</span>
                        </a>
                        <a href="{{ route('reports.index') }}" class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="M7 13v4"></path><path d="M12 9v8"></path><path d="M17 6v11"></path></svg></span>
                            <span>Reports</span>
                        </a>
                        <a href="{{ route('expenses.index') }}" class="menu-item {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 1 0 0 7h5a3.5 3.5 0 1 1 0 7H6"></path></svg></span>
                            <span>Expenses</span>
                        </a>

                        {{-- WORKSPACE --}}
                        <div class="menu-section">Workspace</div>
                        <a href="{{ route('users.index') }}" class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
                            <span>Users</span>
                        </a>
                        <a href="{{ route('settings.index') }}" class="menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c0 .67.26 1.31.73 1.78.47.47 1.11.73 1.78.73H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg></span>
                            <span>Settings</span>
                        </a>
                        <a href="{{ route('billing.index') }}" class="menu-item {{ request()->routeIs('billing.*') ? 'active' : '' }}">
                            <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h12v20l-3-2-3 2-3-2-3 2z"></path><path d="M8 7h8"></path><path d="M8 11h8"></path><path d="M8 15h5"></path></svg></span>
                            <span>Billing</span>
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
                    <div class="page-heading">
                        <p class="eyebrow">@yield('page-breadcrumb', 'Home / Dashboard')</p>
                        <h1>@yield('page-title', 'Overview')</h1>
                        <p class="muted">@yield('page-subtitle', 'Stay ahead of occupancy, inflows, and open balances.')</p>
                    </div>
                    <div class="user-pill" aria-label="Account status">
                        <span class="user-avatar" aria-hidden="true">{{ $accountInitial }}</span>
                        <span class="user-status">Signed in</span>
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

                if (!sidebar) return;

                const sidebarScrollKey = 'rentalmaster:sidebar-scroll';
                const restoreSidebarScroll = () => {
                    const savedScroll = Number(window.sessionStorage.getItem(sidebarScrollKey) || 0);

                    if (Number.isFinite(savedScroll) && savedScroll > 0) {
                        sidebar.scrollTop = savedScroll;
                    }
                };
                const saveSidebarScroll = () => {
                    window.sessionStorage.setItem(sidebarScrollKey, String(sidebar.scrollTop));
                };

                restoreSidebarScroll();
                sidebar.addEventListener('scroll', saveSidebarScroll, { passive: true });
                sidebar.addEventListener('click', (event) => {
                    const target = event.target;
                    if (!(target instanceof Element)) return;
                    if (target.closest('a')) saveSidebarScroll();
                });
                window.addEventListener('beforeunload', saveSidebarScroll);

                if (!overlay || !moreButton) return;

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
