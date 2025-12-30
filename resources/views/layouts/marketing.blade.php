@php
    /** @var \App\Support\SystemSettings $systemSettings */
    $systemSettings = \App\Support\SystemSettings::get();
    $siteName = $systemSettings->site_name ?? 'EstateAdmin';
    $defaultTitle = $siteName . ' — Estate management system';
    $title = trim((string) ($siteName ? $siteName . ' — ' : '') . trim((string) $__env->yieldContent('meta_title')));
    if ($title === ($siteName ? $siteName . ' — ' : '')) {
        $title = $defaultTitle;
    }

    $description = trim((string) $__env->yieldContent('meta_description'));
    if ($description === '') {
        $description = 'EstateAdmin is an estate management system for gated communities: service charge management, billing, invoicing, payments, and reporting in one workspace.';
    }

    $keywords = trim((string) $__env->yieldContent('meta_keywords'));
    if ($keywords === '') {
        $keywords = 'estate management system, service charge management system, estate service charge software, property service charge system, service charge billing system, estate accounting software, gated community management system, property management system for estates';
    }

    $canonicalUrl = trim((string) $__env->yieldContent('canonical_url')) ?: url()->current();
    $ogImage = trim((string) $__env->yieldContent('og_image')) ?: ($systemSettings->logo_url ?: asset('favicon.ico'));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    @if ($systemSettings->favicon_url)
        <link rel="icon" type="image/png" href="{{ $systemSettings->favicon_url }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta name="description" content="{{ $description }}">
    <meta name="keywords" content="{{ $keywords }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji'; }
        .font-display { font-family: Sora, Inter, ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans'; }
    </style>
    @stack('head')
</head>
<body class="min-h-screen bg-slate-950 text-white antialiased">
<div class="pointer-events-none fixed inset-0 -z-10">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_10%,rgba(255,192,34,0.22),transparent_55%),radial-gradient(circle_at_75%_0%,rgba(99,102,241,0.22),transparent_45%),radial-gradient(circle_at_50%_80%,rgba(16,185,129,0.18),transparent_55%)]"></div>
    <div class="absolute inset-0 opacity-20 [background-image:radial-gradient(rgba(255,255,255,0.25)_1px,transparent_1px)] [background-size:28px_28px]"></div>
</div>

<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/70 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-4">
        <a href="{{ route('landing') }}" class="flex items-center gap-3">
            @if ($systemSettings->logo_url)
                <img src="{{ $systemSettings->logo_url }}" alt="{{ $siteName }}" class="h-9 w-auto">
            @else
                <span class="font-display text-lg font-semibold tracking-tight">{{ $siteName }}</span>
            @endif
        </a>
        <nav class="hidden items-center gap-1 md:flex">
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('landing') }}#features">Features</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('solutions.index') }}">Solutions</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('service-charge.index') }}">Service charge</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('payments.landing.index') }}">Payments</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('integrations.index') }}">Integrations</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('blog.index') }}">Blog</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('compare.index') }}">Compare</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('landing') }}#billing">Billing</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('landing') }}#reports">Reports</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('pricing') }}">Pricing</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="{{ route('geo.kenya.index') }}">Kenya</a>
            <a class="rounded-full px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5" href="https://estateadmin.co.ke/docs" target="_blank" rel="noopener">Docs</a>
        </nav>
        <div class="flex items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-white/10 px-4 py-2 text-sm font-semibold text-white hover:bg-white/15">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden rounded-xl px-4 py-2 text-sm font-semibold text-white/80 hover:text-white hover:bg-white/10 sm:inline-flex">
                    Log in
                </a>
                <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-4 py-2 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                    Start free trial
                </a>
            @endauth
        </div>
    </div>
</header>

@yield('content')

<footer class="border-t border-white/10 bg-slate-950/60">
    <div class="mx-auto grid max-w-6xl gap-10 px-6 py-14 md:grid-cols-5">
        <div class="md:col-span-2">
            <div class="flex items-center gap-3">
                @if ($systemSettings->logo_url)
                    <img src="{{ $systemSettings->logo_url }}" alt="{{ $siteName }}" class="h-9 w-auto">
                @else
                    <span class="font-display text-lg font-semibold tracking-tight">{{ $siteName }}</span>
                @endif
            </div>
            <p class="mt-4 max-w-lg text-sm leading-6 text-white/70">
                Premium estate management system for gated communities: service charge management, billing, invoicing, payments, and reporting.
            </p>
            <div class="mt-6 flex flex-wrap gap-2 text-xs text-white/60">
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1">Service charge billing system</span>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1">Estate accounting software</span>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1">Multi-workspace</span>
            </div>
            <div class="mt-6 flex flex-wrap gap-2">
                <a href="{{ route('core.service-charge-management') }}" class="text-xs font-semibold text-amber-200 hover:text-amber-100">/service-charge-management</a>
                <span class="text-white/30">·</span>
                <a href="{{ route('core.estate-management-system') }}" class="text-xs font-semibold text-amber-200 hover:text-amber-100">/estate-management-system</a>
                <span class="text-white/30">·</span>
                <a href="{{ route('core.mpesa-service-charge-collection') }}" class="text-xs font-semibold text-amber-200 hover:text-amber-100">/mpesa-service-charge-collection</a>
            </div>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-white">Product</h3>
            <ul class="mt-3 space-y-2 text-sm text-white/70">
                <li><a class="hover:text-white" href="{{ route('landing') }}#features">Features</a></li>
                <li><a class="hover:text-white" href="{{ route('solutions.index') }}">Solutions</a></li>
                <li><a class="hover:text-white" href="{{ route('service-charge.index') }}">Service charge pages</a></li>
                <li><a class="hover:text-white" href="{{ route('payments.landing.index') }}">Payments pages</a></li>
                <li><a class="hover:text-white" href="{{ route('integrations.index') }}">Integrations pages</a></li>
                <li><a class="hover:text-white" href="{{ route('blog.index') }}">Blog</a></li>
                <li><a class="hover:text-white" href="{{ route('compare.index') }}">Comparison pages</a></li>
                <li><a class="hover:text-white" href="{{ route('core.estate-management-system') }}">Estate management system</a></li>
                <li><a class="hover:text-white" href="{{ route('core.service-charge-management') }}">Service charge management system</a></li>
                <li><a class="hover:text-white" href="{{ route('core.mpesa-service-charge-collection') }}">M-Pesa service charge collection</a></li>
                <li><a class="hover:text-white" href="{{ route('service-charge.show', 'billing-software') }}">Billing software</a></li>
                <li><a class="hover:text-white" href="{{ route('service-charge.show', 'arrears-management') }}">Arrears management</a></li>
                <li><a class="hover:text-white" href="{{ route('service-charge.show', 'statements-software') }}">Statements</a></li>
                <li><a class="hover:text-white" href="{{ route('landing') }}#reports">Reports</a></li>
                <li><a class="hover:text-white" href="{{ route('pricing') }}">Pricing</a></li>
            </ul>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-white">Support</h3>
            <ul class="mt-3 space-y-2 text-sm text-white/70">
                <li><a class="hover:text-white" href="https://estateadmin.co.ke/docs" target="_blank" rel="noopener">Docs</a></li>
                <li><a class="hover:text-white" href="mailto:hello@estateadmin.test">hello@estateadmin.test</a></li>
                <li><a class="hover:text-white" href="tel:+254725345345">+254 725 345 345</a></li>
                <li><a class="hover:text-white" href="{{ route('landing') }}#trial">Start trial</a></li>
            </ul>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-white">Kenya</h3>
            <ul class="mt-3 space-y-2 text-sm text-white/70">
                <li><a class="hover:text-white" href="{{ route('geo.kenya.show', 'estate-management-system') }}">Estate management system Kenya</a></li>
                <li><a class="hover:text-white" href="{{ route('geo.kenya.show', 'service-charge-management') }}">Service charge management Kenya</a></li>
                <li><a class="hover:text-white" href="{{ route('geo.kenya.show', 'property-management-software') }}">Property management software Kenya</a></li>
                <li><a class="hover:text-white" href="{{ route('geo.nairobi.show', 'estate-service-charge-software') }}">Estate service charge software Nairobi</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-6 py-6 text-xs text-white/60">
            <span>&copy; {{ date('Y') }} {{ $siteName }}. Built for estates, property firms, and gated communities.</span>
            <span class="flex items-center gap-2">
                <a class="hover:text-white" href="{{ route('landing') }}">Home</a>
                <span class="text-white/30">&middot;</span>
                <a class="hover:text-white" href="{{ route('service-charge.index') }}">Service charge</a>
                <span class="text-white/30">&middot;</span>
                <a class="hover:text-white" href="{{ route('pricing') }}">Pricing</a>
            </span>
        </div>
    </div>
</footer>

@stack('modals')
@stack('scripts')
</body>
</html>
