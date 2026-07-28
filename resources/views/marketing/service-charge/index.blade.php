@extends('layouts.marketing')

@section('meta_title', 'Service charge billing software + arrears management')
@section('meta_description', 'Explore service charge pages for estates: billing software, invoicing, collections, arrears management, reconciliation, statements, and automation.')
@section('meta_keywords', 'service charge billing software, service charge invoicing system, service charge arrears management, service charge reconciliation system, service charge statements software, service charge automation for estates')

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="max-w-3xl">
                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Service charge</div>
                <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">
                    Service charge pages for gated community billing
                </h1>
                <p class="mt-4 text-base leading-7 text-white/70">
                    Dedicated pages for teams evaluating service charge billing software, invoicing systems, arrears management,
                    reconciliation, statements, and automation for estates.
                </p>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-2">
                @foreach ($pages as $slug => $page)
                    <a href="{{ route('service-charge.show', $slug) }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white group-hover:text-white">{{ $page['h1'] }}</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">{{ $page['lede'] }}</div>
                        <div class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-amber-200">
                            Read page
                            <span class="text-white/40">→</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-12 rounded-3xl border border-white/10 bg-white/5 p-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-sm font-semibold text-white">Want a demo for your estate?</div>
                        <div class="mt-1 text-sm text-white/70">Start a trial or chat on WhatsApp and we’ll help you set up service charges.</div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                            Start free trial
                        </a>
                        <a href="https://wa.me/254725345345?text=Hi%20RentalMaster%20team" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            Chat on WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

