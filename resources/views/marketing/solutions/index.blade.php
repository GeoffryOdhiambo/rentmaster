@extends('layouts.marketing')

@section('meta_title', 'Estate management software for managers, committees & developers')
@section('meta_description', 'Role-based pages for decision makers: estate managers, management companies, developers, and committees evaluating service charge billing, accounting, and reporting.')
@section('meta_keywords', 'estate management software for estate managers, service charge system for management companies, property management software for developers, estate accounting system for committees, residents service charge portal, HOA management software Kenya')

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="max-w-3xl">
                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Solutions</div>
                <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">
                    Role-based pages for decision makers
                </h1>
                <p class="mt-4 text-base leading-7 text-white/70">
                    Sales and comparison-focused pages for estate managers, committees, developers, and management companies evaluating
                    service charge billing, collections, arrears, and reporting.
                </p>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-2">
                @foreach ($pages as $slug => $page)
                    <a href="{{ route('solutions.show', $slug) }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">{{ $page['h1'] }}</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">{{ $page['lede'] }}</div>
                        <div class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-amber-200">
                            Read page <span class="text-white/40">→</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-12 rounded-3xl border border-white/10 bg-white/5 p-8">
                <div class="grid gap-6 md:grid-cols-2 md:items-center">
                    <div>
                        <div class="text-sm font-semibold text-white">Looking for service charge specifics?</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">
                            Use the dedicated service charge hub for billing software, invoicing, arrears management, reconciliation, statements, and automation.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 md:justify-end">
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

