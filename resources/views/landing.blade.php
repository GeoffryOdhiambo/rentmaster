@php
    $systemSettings = \App\Support\SystemSettings::get();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $systemSettings->site_name ?? 'Estate Admin' }} | Estate SaaS</title>
    @if ($systemSettings->favicon_url)
        <link rel="icon" type="image/png" href="{{ $systemSettings->favicon_url }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f7f8fc;
            --bg-soft: #eef2ff;
            --card: #ffffff;
            --stroke: rgba(15, 23, 42, 0.08);
            --text: #0f172a;
            --muted: #5b6178;
            --accent: #f9b042;
            --accent-2: #5c7cfa;
            --accent-3: #0d9488;
            --radius: 20px;
            --shadow: 0 30px 70px rgba(15, 23, 42, 0.12);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Sora', 'Inter', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: radial-gradient(circle at 15% 20%, rgba(92, 124, 250, 0.14), transparent 45%),
                        radial-gradient(circle at 80% 0%, rgba(249, 176, 66, 0.18), transparent 45%),
                        var(--bg);
            color: var(--text);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        .noise {
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200' viewBox='0 0 200 200'%3E%3Crect width='200' height='200' fill='%23ffffff'/%3E%3Cpath d='M0 1h1v1H0z' fill='rgba(15,23,42,0.05)'/%3E%3C/svg%3E");
            opacity: 0.35;
        }
        header {
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid var(--stroke);
        }
        nav {
            max-width: 1200px;
            margin: 0 auto;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: var(--text);
        }
        .brand-logo {
            max-height: 60px;
            width: auto;
            object-fit: contain;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .nav-links a {
            text-decoration: none;
            font-size: 15px;
            color: var(--muted);
            padding: 6px 12px;
            border-radius: 999px;
            transition: color 0.2s ease, background 0.2s ease;
        }
        .nav-links a:hover {
            color: var(--text);
            background: rgba(92, 124, 250, 0.15);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            font-size: 15px;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #ffd580);
            color: #1c1917;
            box-shadow: 0 18px 40px rgba(249, 176, 66, 0.35);
        }
        .btn-outline {
            border: 1px solid rgba(92, 124, 250, 0.3);
            color: var(--accent-2);
            background: rgba(92, 124, 250, 0.08);
        }
        .btn:hover { transform: translateY(-1px); }
        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 24px 100px;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 36px;
            align-items: stretch;
        }
        .hero-copy h1 {
            font-size: clamp(40px, 5vw, 64px);
            line-height: 1.05;
            margin: 16px 0;
            color: var(--text);
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(92, 124, 250, 0.1);
            border-radius: 999px;
            padding: 8px 14px;
            font-size: 14px;
            color: var(--accent-2);
        }
        .eyebrow span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--accent-3);
            box-shadow: 0 0 0 10px rgba(13, 148, 136, 0.2);
        }
        .lede {
            font-size: 18px;
            line-height: 1.6;
            color: var(--muted);
            margin-bottom: 24px;
            max-width: 640px;
        }
        .hero-actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .hero-meta {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            font-size: 14px;
            color: var(--muted);
        }
        .tag {
            background: rgba(92, 124, 250, 0.08);
            border: 1px solid rgba(92, 124, 250, 0.25);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 13px;
            color: var(--accent-2);
        }
        .hero-card {
            background: var(--card);
            border: 1px solid var(--stroke);
            border-radius: var(--radius);
            padding: 32px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }
        .hero-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 20% 15%, rgba(92, 124, 250, 0.12), transparent 45%);
            pointer-events: none;
        }
        .hero-card h3 { margin: 0 0 8px; color: var(--text); }
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin-top: 30px;
        }
        .stat {
            padding: 18px;
            border-radius: 16px;
            background: linear-gradient(145deg, rgba(92, 124, 250, 0.08), rgba(249, 176, 66, 0.12));
            border: 1px solid var(--stroke);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }
        .stat h4 { margin: 0; font-size: 24px; color: var(--text); }
        .stat p { margin: 6px 0 0; color: var(--muted); font-size: 14px; }
        .section { margin-top: 90px; }
        .section small {
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--muted);
            font-size: 13px;
        }
        .section h2 {
            margin: 12px 0;
            font-size: clamp(28px, 4vw, 40px);
            color: var(--text);
        }
        .section > p {
            max-width: 650px;
            color: var(--muted);
            line-height: 1.6;
        }
        .feature-grid {
            margin-top: 32px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .feature-card {
            background: var(--card);
            border: 1px solid var(--stroke);
            border-radius: 18px;
            padding: 20px;
            min-height: 180px;
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.05);
        }
        .feature-card h4 { margin: 0 0 8px; color: var(--text); }
        .feature-card p { margin: 0; color: var(--muted); font-size: 14px; }
        .timeline {
            margin-top: 32px;
            display: grid;
            gap: 16px;
        }
        .timeline-item {
            display: flex;
            gap: 20px;
            background: var(--card);
            border-radius: 16px;
            padding: 18px 22px;
            border: 1px solid var(--stroke);
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.05);
        }
        .timeline-item strong { min-width: 140px; color: var(--text); }
        .timeline-item p { margin: 0; color: var(--muted); }
        .report-grid {
            margin-top: 32px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }
        .report-card {
            padding: 24px;
            border-radius: 18px;
            border: 1px solid var(--stroke);
            background: var(--card);
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.04);
        }
        .report-card ul {
            padding-left: 18px;
            margin: 8px 0 0;
            color: var(--muted);
        }
        .pricing-grid {
            margin-top: 32px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }
        .pricing-card {
            padding: 28px;
            border-radius: 22px;
            border: 1px solid var(--stroke);
            background: var(--card);
            position: relative;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        }
        .pricing-card.highlight {
            border-color: rgba(249, 176, 66, 0.6);
            box-shadow: 0 30px 60px rgba(249, 176, 66, 0.25);
        }
        .pricing-card h3 { margin: 0 0 12px; color: var(--text); }
        .pricing-card .price { font-size: 32px; margin: 0 0 12px; color: var(--text); }
        .pricing-card ul {
            list-style: none;
            padding: 0;
            margin: 0 0 18px;
            color: var(--muted);
            line-height: 1.6;
        }
        .testimonial-grid {
            margin-top: 34px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .testimonial {
            padding: 22px;
            background: var(--card);
            border-radius: 18px;
            border: 1px solid var(--stroke);
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.05);
        }
        .testimonial p { margin: 0 0 12px; color: var(--muted); }
        .testimonial strong { font-size: 14px; color: var(--text); }
        form {
            display: grid;
            gap: 14px;
            margin-top: 18px;
        }
        label {
            font-size: 13px;
            color: var(--muted);
        }
        input, button { font-family: inherit; }
        input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(148, 163, 184, 0.6);
            background: #f9fafb;
            color: var(--text);
        }
        input::placeholder {
            color: rgba(15, 23, 42, 0.5);
        }
        input:focus {
            outline: 2px solid rgba(92, 124, 250, 0.35);
            outline-offset: 1px;
        }
        footer {
            margin-top: 90px;
            padding: 60px 0 40px;
            background: #fff;
            border-top: 1px solid var(--stroke);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px 30px;
        }
        .footer-column h4 {
            margin: 0 0 12px;
            font-size: 16px;
            color: var(--text);
        }
        .footer-column p,
        .footer-column li,
        .footer-column a {
            color: var(--muted);
            font-size: 14px;
            text-decoration: none;
        }
        .footer-column ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 8px;
        }
        .footer-column a:hover {
            color: var(--accent-2);
        }
        .footer-brand strong {
            font-size: 18px;
            color: var(--text);
        }
        .footer-bottom {
            border-top: 1px solid var(--stroke);
            margin-top: 20px;
            padding: 20px 24px 0;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }
        .whatsapp-widget {
            position: fixed;
            right: 24px;
            bottom: 24px;
            background: linear-gradient(135deg, #25d366, #1fac4d);
            color: #fff;
            border-radius: 999px;
            padding: 12px 18px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 18px 40px rgba(37, 211, 102, 0.4);
            z-index: 25;
        }
        .whatsapp-widget svg {
            width: 20px;
            height: 20px;
        }
        @media (max-width: 720px) {
            nav { flex-wrap: wrap; justify-content: center; }
            header { position: static; }
            .timeline-item { flex-direction: column; }
            .whatsapp-widget {
                right: 16px;
                bottom: 16px;
                padding: 10px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="noise"></div>
    <header>
        <nav>
            <div class="brand">
                <img src="https://estateadmin.co.ke/storage/branding/ai5RUe1D6KoOQLTSMLARlE9GCiaYNgXzk9rCl7S6.png" alt="Estate Admin" class="brand-logo">
            </div>
            <div class="nav-links">
                <a href="#features">Features</a>
                <a href="#automation">Automation</a>
                <a href="#reports">Reports</a>
                <a href="#pricing">Pricing</a>
                <a href="https://estateadmin.co.ke/docs" target="_blank" rel="noopener">Docs</a>
                @auth
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="btn btn-outline" href="{{ route('login') }}">Log in</a>
                    <a class="btn btn-primary" href="#trial">Start free trial</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="hero-grid">
            <div class="hero-copy">
                <div class="eyebrow"><span></span>Multi-business estate platform</div>
                <h1>Premium-grade property ops for every business you onboard.</h1>
                <p class="lede">
                    Launch a dedicated workspace for each estate company with airtight tenant isolation,
                    live billing, payments, and occupancy signals that your finance and operations teams trust.
                </p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#trial">Start 14-day trial</a>
                    <a class="btn btn-outline" href="https://estateadmin.co.ke/docs" target="_blank" rel="noopener">View product docs</a>
                </div>
                <div class="hero-meta">
                    <span class="tag">Fine-grained roles per business</span>
                    <span class="tag">Scheduler-ready billing jobs</span>
                    <span class="tag">Single database, scoped queries</span>
                </div>
                <div class="stat-grid">
                    <div class="stat">
                        <h4>+21%</h4>
                        <p>Average boost in collections after automated reminders go live.</p>
                    </div>
                    <div class="stat">
                        <h4>5 minutes</h4>
                        <p>Create a business, import estates, and invite managers.</p>
                    </div>
                    <div class="stat">
                        <h4>Zero leaks</h4>
                        <p>Every query scoped via middleware and global scopes.</p>
                    </div>
                </div>
            </div>
            <div class="hero-card" id="trial">
                <h3>Launch a workspace in minutes</h3>
                <p style="color:var(--muted); margin:0;">Owner user plus key roles auto-created. No card required.</p>
                @if (session('status'))
                    <div style="margin-bottom:12px;padding:10px 14px;border-radius:12px;background:#ecfdf5;color:#065f46;border:1px solid rgba(16,185,129,0.4);">
                        {{ session('status') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div style="margin-bottom:12px;padding:10px 14px;border-radius:12px;background:#fef2f2;color:#b91c1c;border:1px solid rgba(248,113,113,0.4);">
                        <strong>We could not start your trial:</strong>
                        <ul style="margin:8px 0 0 16px;padding:0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('trial.store') }}">
                    @csrf
                    <div>
                        <label for="business_name">Business name</label>
                        <input id="business_name" name="business_name" type="text" placeholder="Zama Estate Managers" value="{{ old('business_name') }}" required>
                    </div>
                    <div>
                        <label for="admin_name">Admin name</label>
                        <input id="admin_name" name="admin_name" type="text" placeholder="Jane Doe" value="{{ old('admin_name') }}" required>
                    </div>
                    <div>
                        <label for="email">Work email</label>
                        <input id="email" name="email" type="email" placeholder="jane@zama.africa" value="{{ old('email') }}" required>
                    </div>
                    <div>
                        <label for="phone">Phone</label>
                        <input id="phone" name="phone" type="text" placeholder="+254 7XX XXX XXX" value="{{ old('phone') }}">
                    </div>
                    <div>
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" placeholder="Create a strong password" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Start free trial</button>
                </form>
                <div style="margin-top:16px; display:flex; flex-wrap:wrap; gap:10px; position:relative; z-index:1;">
                    <span class="tag">Owner + Admin + Manager + Accountant roles</span>
                    <span class="tag">Resident + house import templates</span>
                </div>
            </div>
        </section>

        <section class="section" id="features">
            <small>Platform</small>
            <h2>Everything operations needs, finished for enterprise property teams.</h2>
            <p>
                Estate Admin is designed for agencies, SACCOs, and developer groups running dozens of estates.
                Each workspace inherits consistent best practices so you can scale service without scaling headcount.
            </p>
            <div class="feature-grid">
                <div class="feature-card">
                    <h4>Estate hierarchy</h4>
                    <p>Import estates and houses with CSV templates or API hooks. Occupancy updates when residents move.</p>
                </div>
                <div class="feature-card">
                    <h4>Resident ledger</h4>
                    <p>Every resident maintains a running balance that recalculates after each invoice and payment.</p>
                </div>
                <div class="feature-card">
                    <h4>Service charge library</h4>
                    <p>Build estate-specific charge sets that drive automated billing cycles and arrears calculations.</p>
                </div>
                <div class="feature-card">
                    <h4>Payments + MPesa ready</h4>
                    <p>Capture confirmations manually or wire up a webhook slot for mobile money receipts.</p>
                </div>
                <div class="feature-card">
                    <h4>Roles and approvals</h4>
                    <p>Owner, Admin, Manager, Accountant, and Viewer roles keep finance in control without slowing ops.</p>
                </div>
                <div class="feature-card">
                    <h4>Subdomain or prefix</h4>
                    <p>Serve each business via subdomain or /b/{slug}. Middleware locks the active workspace.</p>
                </div>
            </div>
        </section>

        <section class="section" id="automation">
            <small>Automation</small>
            <h2>The billing engine runs every day without spreadsheets.</h2>
            <p>
                Built-in scheduler commands keep invoices flowing, reminders nudging, and balances always current.
                Hook into the queue or run via cron with zero custom scripts.
            </p>
            <div class="timeline">
                <div class="timeline-item">
                    <strong>Monthly billing</strong>
                    <p>Command billing:run maps every occupied house to the right charges, builds invoices, and stamps due dates.</p>
                </div>
                <div class="timeline-item">
                    <strong>Smart totals</strong>
                    <p>Payments recalculate totals automatically and flip invoice status to draft, partial, or paid with no manual math.</p>
                </div>
                <div class="timeline-item">
                    <strong>Automated nudges</strong>
                    <p>billing:reminders tags overdue accounts, personalizes templates, and logs every chase.</p>
                </div>
                <div class="timeline-item">
                    <strong>Audit friendly</strong>
                    <p>Every action is scoped by business, recorded with timestamps, and ready for review.</p>
                </div>
            </div>
        </section>

        <section class="section" id="reports">
            <small>Insight</small>
            <h2>Reporting that board members, auditors, and lenders all trust.</h2>
            <p>
                Rich dashboards and exports keep leadership on the same page. Every KPI is filterable per business,
                per estate, and over any date range.
            </p>
            <div class="report-grid">
                <div class="report-card">
                    <h4>Arrears cockpit</h4>
                    <ul>
                        <li>Aging buckets (0-30, 31-60, 60+)</li>
                        <li>Trends by estate and resident cohorts</li>
                        <li>Export ready CSV and PDF slots</li>
                    </ul>
                </div>
                <div class="report-card">
                    <h4>Collections intel</h4>
                    <ul>
                        <li>Compare MPesa, bank, and cash methods</li>
                        <li>Spot dips with rolling averages</li>
                        <li>Tag exceptions for follow up</li>
                    </ul>
                </div>
                <div class="report-card">
                    <h4>Occupancy and health</h4>
                    <ul>
                        <li>Planned vs actual units per estate</li>
                        <li>Vacancy alerts when a resident exits</li>
                        <li>Resident statements with running balance</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="section" id="pricing">
            <small>Pricing</small>
            <h2>Simple plans. Upgrade a business the moment it is ready.</h2>
            <div class="pricing-grid">
                @php
                    $planFeatures = [
                        'starter' => [
                            'Up to 100 residential units',
                            'Residents, invoices, and payments',
                            'Core dashboards and exports',
                        ],
                        'standard' => [
                            'Up to 500 residential units',
                            'Automation commands enabled',
                            'Role-based approvals',
                        ],
                        'pro' => [
                            'Unlimited residential units',
                            'Priority support and onboarding',
                            'Advanced integrations',
                        ],
                    ];
                @endphp

                @forelse (($plans ?? collect()) as $plan)
                    @php
                        $isHighlight = $plan->slug === 'standard';
                        $priceLabel = $plan->price_kes % 1000 === 0
                            ? 'Ksh ' . (int) ($plan->price_kes / 1000) . 'k'
                            : 'Ksh ' . number_format($plan->price_kes);
                        $unitLabel = $plan->max_residential_units
                            ? 'Up to ' . number_format($plan->max_residential_units) . ' residential units'
                            : 'Unlimited residential units';
                        $features = $planFeatures[$plan->slug] ?? [$unitLabel, 'Dashboard, invoicing, and reporting', 'Support included'];
                        $ctaLabel = $plan->max_residential_units ? 'Start trial' : 'Talk to sales';
                        $ctaClass = $plan->max_residential_units ? 'btn-outline' : 'btn-primary';
                    @endphp

                    <div class="pricing-card {{ $isHighlight ? 'highlight' : '' }}">
                        <h3>{{ $plan->name }}</h3>
                        <p class="price">{{ $priceLabel }} / month</p>
                        <p style="margin: 0 0 18px; color: var(--muted);">{{ $unitLabel }}</p>
                        <ul>
                            @foreach ($features as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                        <a class="btn {{ $ctaClass }}" href="#trial">{{ $ctaLabel }}</a>
                    </div>
                @empty
                    <div class="pricing-card">
                        <h3>Starter</h3>
                        <p class="price">Ksh 5k / month</p>
                        <ul>
                            <li>Up to 100 residential units</li>
                            <li>Residents, invoices, and payments</li>
                            <li>Core dashboards and exports</li>
                        </ul>
                        <a class="btn btn-outline" href="#trial">Start trial</a>
                    </div>
                    <div class="pricing-card highlight">
                        <h3>Standard</h3>
                        <p class="price">Ksh 10k / month</p>
                        <ul>
                            <li>Up to 500 residential units</li>
                            <li>Automation commands enabled</li>
                            <li>Role-based approvals</li>
                        </ul>
                        <a class="btn btn-primary" href="#trial">Start trial</a>
                    </div>
                    <div class="pricing-card">
                        <h3>Pro</h3>
                        <p class="price">Ksh 20k / month</p>
                        <ul>
                            <li>Unlimited residential units</li>
                            <li>Priority support and onboarding</li>
                            <li>Advanced integrations</li>
                        </ul>
                        <a class="btn btn-primary" href="#trial">Talk to sales</a>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="section">
            <small>Proof</small>
            <h2>Teams already moving arrears down and occupancy up.</h2>
            <div class="testimonial-grid">
                <div class="testimonial">
                    <p>"We migrated three SACCOs in two weeks. Having every business in one dashboard with clean separation is a dream."</p>
                    <strong>Joan, Director at Umoja Property</strong>
                </div>
                <div class="testimonial">
                    <p>"Billing jobs plus reminders dropped our arrears by 24 percent without growing the finance team. Ops finally breathes."</p>
                    <strong>Daniel, COO at Lynk Estates</strong>
                </div>
                <div class="testimonial">
                    <p>"Role templates mean onboarding a new business owner is fast, and our auditors get the logs they need instantly."</p>
                    <strong>Ashley, Finance Lead at Terranova</strong>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="pricing-card" style="display:flex; flex-direction:column; align-items:flex-start; gap:16px;">
                <small>Next step</small>
                <h2 style="margin:0;">Ready to onboard your estate businesses?</h2>
                <p style="margin:0; color:var(--muted);">
                    Spin up a workspace, migrate data, and run billing the same day. Estate Admin ships with docs,
                    import templates, and cron ready commands so you can focus on growth.
                </p>
                <div style="display:flex; gap:16px; flex-wrap:wrap;">
                    <a class="btn btn-primary" href="#trial">Start free trial</a>
                    <a class="btn btn-outline" href="https://estateadmin.co.ke/docs" target="_blank" rel="noopener">See implementation guide</a>
                </div>
            </div>
        </section>

        <footer>
            <div class="footer-grid">
                <div class="footer-column footer-brand">
                    <img src="https://estateadmin.co.ke/storage/branding/ai5RUe1D6KoOQLTSMLARlE9GCiaYNgXzk9rCl7S6.png" alt="Estate Admin" class="brand-logo" style="max-height:50px;">
                    <p>Enterprise software for estate managers, agencies, SACCOs, and property teams.</p>
                </div>
                <div class="footer-column">
                    <h4>Platform</h4>
                    <ul>
                        <li><a href="#features">Features overview</a></li>
                        <li><a href="#automation">Automation engine</a></li>
                        <li><a href="#reports">Reporting</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="https://estateadmin.co.ke/docs" target="_blank" rel="noopener">Product docs</a></li>
                        <li><a href="{{ route('login') }}">Log in</a></li>
                        <li><a href="#trial">Start a trial</a></li>
                        <li><a href="#pricing">Compare plans</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="mailto:hello@estateadmin.test">hello@estateadmin.test</a></li>
                        <li><a href="tel:+254725345345">+254 725 345 345</a></li>
                        <li><a href="#reports">Schedule a demo</a></li>
                        <li><a href="#trial">Implementation help</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                 {{ date('Y') }} Estate Admin - Built to deploy, migrate, and run billing jobs safely.
            </div>
        </footer>
        <a href="https://wa.me/254725345345?text=Hi%20Estate%20Admin%20team" class="whatsapp-widget" target="_blank" rel="noopener">
            <svg viewBox="0 0 20 20" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M10 0C4.48 0 0 4.33 0 9.67c0 1.7.45 3.36 1.31 4.85L0 20l5.36-1.27a10.64 10.64 0 0 0 4.64 1.02c5.52 0 10-4.33 10-9.68C20 4.33 15.52 0 10 0zm0 18.15a8.54 8.54 0 0 1-4.1-1.03L3.2 17l.99-2.86A7.48 7.48 0 1 1 17.5 9.6c0 4.36-3.37 7.9-7.5 7.9zm4.15-5.56c-.23-.12-1.38-.74-1.59-.82-.21-.08-.37-.12-.53.12-.16.23-.61.82-.74.99-.13.17-.27.17-.5.06-.23-.12-.97-.35-1.85-1.12-.68-.6-1.14-1.34-1.27-1.57-.13-.23-.01-.35.11-.47.12-.12.23-.24.35-.36.12-.12.16-.23.23-.38.07-.15.04-.28-.02-.4-.06-.12-.53-1.26-.73-1.72-.19-.46-.39-.4-.53-.4-.13 0-.29-.02-.44-.02-.15 0-.4.06-.62.29-.22.23-.84.82-.84 2s.86 2.32.97 2.48c.12.15 1.69 2.55 4.1 3.45.57.22 1.02.35 1.37.45.57.18 1.09.16 1.5.1.46-.07 1.38-.56 1.58-1.1.2-.54.2-1 .14-1.1-.06-.1-.21-.16-.44-.28z"/>
            </svg>
            <span>Chat on WhatsApp</span>
        </a>
    </main>
</body>
</html>
