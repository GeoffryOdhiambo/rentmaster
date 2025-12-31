<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Subscription required</title>
        <style>
            :root { color-scheme: light; }
            * { box-sizing: border-box; font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif; }
            body { margin: 0; padding: 2rem; min-height: 100vh; background: #0b1220; color: #e2e8f0; display: grid; place-items: center; }
            .card { width: min(760px, 100%); background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(148, 163, 184, 0.25); border-radius: 24px; padding: 2.5rem; box-shadow: 0 20px 80px rgba(0, 0, 0, 0.35); }
            h1 { margin: 0 0 0.5rem; font-size: clamp(1.8rem, 3vw, 2.3rem); color: #fff; }
            p { margin: 0.25rem 0; color: #cbd5e1; line-height: 1.6; }
            .cta-row { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1.75rem; }
            .btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; border-radius: 999px; padding: 0.75rem 1.25rem; font-weight: 700; text-decoration: none; border: 1px solid transparent; }
            .btn-primary { background: #f0b429; color: #111827; }
            .btn-secondary { background: transparent; border-color: rgba(148, 163, 184, 0.35); color: #e2e8f0; }
            .muted { color: #94a3b8; font-size: 0.95rem; }
            code { background: rgba(15, 23, 42, 0.6); padding: 0.15rem 0.35rem; border-radius: 8px; }
        </style>
    </head>
    <body>
        <div class="card">
            <h1>Subscription required</h1>
            <p>Your workspace <strong>{{ $business->name }}</strong> is not currently active.</p>
            <p class="muted">Renew or upgrade to keep billing, statements, and reporting available.</p>
            <div class="cta-row">
                <a class="btn btn-primary" href="{{ rtrim(config('app.url'), '/') }}/pricing">View plans</a>
                <a class="btn btn-secondary" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">Sign out</a>
            </div>
            <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
                @csrf
            </form>
            <p class="muted" style="margin-top:1.5rem;">If you believe this is a mistake, contact support and share your workspace slug: <code>{{ $business->slug }}</code>.</p>
        </div>
    </body>
</html>

