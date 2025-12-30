@php
    $systemSettings = \App\Support\SystemSettings::get();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $systemSettings->site_name ?? 'Estate Admin' }} | Pricing</title>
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
            background: transparent;
        }
        .btn:hover { transform: translateY(-1px); }
        main { max-width: 1200px; margin: 0 auto; padding: 32px 24px 70px; }
        .section { padding: 18px 0; }
        small { text-transform: uppercase; letter-spacing: 0.16em; color: var(--muted); font-weight: 700; }
        h1 { margin: 14px 0 8px; font-size: clamp(34px, 4vw, 52px); }
        p { margin: 0; color: var(--muted); line-height: 1.7; }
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
        .pricing-card li { margin: 8px 0; }
        footer {
            max-width: 1200px;
            margin: 0 auto;
            padding: 26px 24px 40px;
            color: var(--muted);
        }
        footer a { color: inherit; }
        @media (max-width: 720px) {
            nav { flex-wrap: wrap; justify-content: center; }
            header { position: static; }
        }
    </style>
</head>
<body>
    <div class="noise"></div>
    <header>
        <nav>
            <div class="brand">
                @if ($systemSettings->logo_url)
                    <img src="{{ $systemSettings->logo_url }}" alt="{{ $systemSettings->site_name ?? 'Estate Admin' }}" class="brand-logo">
                @else
                    <span>{{ $systemSettings->site_name ?? 'Estate Admin' }}</span>
                @endif
            </div>
            <div class="nav-links">
                <a href="{{ route('landing') }}#features">Features</a>
                <a href="{{ route('landing') }}#automation">Automation</a>
                <a href="{{ route('landing') }}#reports">Reports</a>
                <a href="{{ route('pricing') }}">Pricing</a>
                <a href="https://estateadmin.co.ke/docs" target="_blank" rel="noopener">Docs</a>
                @auth
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="btn btn-outline" href="{{ route('login') }}">Log in</a>
                    <a class="btn btn-primary" href="{{ route('landing') }}#trial">Start free trial</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="section">
            <small>Pricing</small>
            <h1>Plans sized for your residential units.</h1>
            <p>Pick a plan based on how many residential units you manage. Upgrade anytime.</p>

            <div class="pricing-grid" style="margin-top:26px;">
                @include('partials.pricing-cards', ['plans' => $plans ?? collect(), 'trialHref' => route('landing') . '#trial'])
            </div>
        </section>
    </main>

    <footer>
        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">
            <span>&copy; {{ date('Y') }} {{ $systemSettings->site_name ?? 'Estate Admin' }}</span>
            <span>
                <a href="{{ route('landing') }}">Home</a>
                &middot;
                <a href="{{ route('landing') }}#trial">Start trial</a>
            </span>
        </div>
    </footer>
</body>
</html>

