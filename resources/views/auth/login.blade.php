<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sign in - RentalMaster</title>
        <style>
            :root { color-scheme: light; }
            * { box-sizing: border-box; font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif; }
            body { margin: 0; padding: 2rem; min-height: 100vh; background: #f5f5f4; color: #111; display: flex; align-items: center; justify-content: center; }
            .card { width: min(460px, 100%); background: #fff; padding: 2.5rem; border-radius: 24px; box-shadow: 0 30px 60px rgba(15, 23, 42, 0.12); border: 1px solid rgba(17, 17, 17, 0.06); }
            h1 { margin: 0 0 0.35rem; font-size: clamp(1.8rem, 3vw, 2.4rem); }
            .muted { color: #6b7280; margin-bottom: 1.5rem; }
            form { display: grid; gap: 1rem; }
            label { display: flex; flex-direction: column; gap: 0.35rem; font-size: 0.95rem; color: #374151; }
            input[type="email"], input[type="password"] { border: 1px solid #d1d5db; border-radius: 12px; padding: 0.65rem 0.95rem; font-size: 1rem; background: #fff; }
            input[type="email"]:focus, input[type="password"]:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15); }
            .btn { border: none; border-radius: 999px; padding: 0.75rem 1.5rem; font-weight: 600; cursor: pointer; font-size: 1rem; }
            .btn-primary { background: #111827; color: #fff; }
            .error { color: #b91c1c; font-size: 0.85rem; }
            .remember { display: flex; align-items: center; gap: 0.45rem; font-size: 0.95rem; }
        </style>
    </head>
    <body>
        @php
            $tenantBusiness = \App\Support\BusinessContext::get();
            $notice = request('notice');
        @endphp
        <div class="card">
            <h1>Sign in</h1>
            @if ($tenantBusiness)
                <p class="muted">Sign in to <strong>{{ $tenantBusiness->name }}</strong>.</p>
            @else
                <p class="muted">Platform sign-in (system administrators). Tenant users must sign in on their workspace subdomain.</p>
            @endif

            @if ($notice === 'tenant')
                <p class="muted" style="margin-top:-0.75rem;color:#b45309;">
                    This account belongs to a workspace. You are being redirected to the correct subdomain login.
                </p>
            @elseif ($notice === 'platform')
                <p class="muted" style="margin-top:-0.75rem;color:#b45309;">
                    This is a platform admin account. Please sign in on the main domain.
                </p>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <label>
                    <span>Email address</span>
                    <input type="email" name="email" value="{{ old('email', request('email')) }}" autocomplete="username" required>
                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </label>
                <label>
                    <span>Password</span>
                    <input type="password" name="password" autocomplete="current-password" required>
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </label>
                <label class="remember">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Remember me
                </label>
                <button type="submit" class="btn btn-primary">Access dashboard</button>
            </form>
        </div>
    </body>
</html>
