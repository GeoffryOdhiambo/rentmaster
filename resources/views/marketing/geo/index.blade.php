@extends('layouts.marketing')

@section('meta_title', ($location ?? 'Kenya') . ' — estate management system')
@section('meta_description', 'Local pages for ' . ($location ?? 'Kenya') . ': estate management system, service charge management, property management software, and gated community management.')
@section('meta_keywords', 'estate management system Kenya, service charge management Kenya, property management software Kenya, gated community management Kenya, estate service charge software Nairobi, property management system Nairobi, service charge collection Kenya')

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="max-w-3xl">
                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Local</div>
                <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">
                    {{ $location }} estate & service charge pages
                </h1>
                <p class="mt-4 text-base leading-7 text-white/70">
                    Geo-targeted pages for {{ $location }} with exact-match keywords in H1s and meta titles—useful for local search and high-intent buyers.
                </p>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-2">
                @foreach ($pages as $slug => $page)
                    @php
                        $route = strcasecmp($location, 'Nairobi') === 0
                            ? route('geo.nairobi.show', $slug)
                            : route('geo.kenya.show', $slug);
                    @endphp
                    <a href="{{ $route }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">{{ $page['h1'] }}</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">{{ $page['lede'] }}</div>
                        <div class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-amber-200">
                            Read page <span class="text-white/40">→</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-12 rounded-3xl border border-white/10 bg-white/5 p-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-sm font-semibold text-white">Looking for service charge billing?</div>
                        <div class="mt-1 text-sm text-white/70">Explore dedicated service charge pages for invoicing, arrears, reconciliation, and statements.</div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('service-charge.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            Service charge pages
                        </a>
                        <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                            Start free trial
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

