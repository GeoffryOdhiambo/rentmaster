@extends('layouts.marketing')

@section('meta_title', 'Pricing for estate service charge software')
@section('meta_description', 'Pricing for EstateAdmin: an estate management system and service charge billing system for gated communities, estates, and property firms.')
@section('meta_keywords', 'estate management system, service charge management system, service charge billing system, estate accounting software, gated community management system')

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Pricing</div>
                    <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">
                        Plans sized for your residential units.
                    </h1>
                    <p class="mt-4 text-base leading-7 text-white/70">
                        Start with what you manage today. Upgrade anytime as your estate grows.
                    </p>
                </div>
                <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                    Start free trial
                </a>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-3">
                @include('partials.pricing-cards', ['plans' => $plans ?? collect(), 'trialHref' => route('landing') . '#trial'])
            </div>

            <div class="mt-12 rounded-3xl border border-white/10 bg-white/5 p-8">
                <div class="grid gap-6 md:grid-cols-2 md:items-center">
                    <div>
                        <h2 class="font-display text-2xl font-semibold text-white">Need help migrating?</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">
                            We can assist with setup, resident imports, and service charge configuration so you go live fast.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 md:justify-end">
                        <a href="https://wa.me/254725345345?text=Hi%20EstateAdmin%20team" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            WhatsApp us
                        </a>
                        <a href="{{ route('landing') }}#features" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                            Explore features
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
