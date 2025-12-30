@extends('layouts.marketing')

@section('meta_title', $page['title'])
@section('meta_description', $page['description'])
@section('meta_keywords', $page['keywords'])
@section('canonical_url', route('solutions.show', $slug))

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-12 pt-12">
            <div class="flex flex-wrap items-center gap-2 text-sm text-white/60">
                <a class="hover:text-white" href="{{ route('landing') }}">Home</a>
                <span class="text-white/30">/</span>
                <a class="hover:text-white" href="{{ route('solutions.index') }}">Solutions</a>
            </div>

            <div class="mt-6 grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-7">
                    <h1 class="font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">{{ $page['h1'] }}</h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-white/70">{{ $page['lede'] }}</p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                            Start free trial
                        </a>
                        <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            Pricing
                        </a>
                        <a href="{{ route('service-charge.index') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                            Service charge hub
                        </a>
                    </div>

                    <div class="mt-10 space-y-5">
                        @foreach ($page['sections'] as $section)
                            <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                <h2 class="font-display text-xl font-semibold text-white">{{ $section['title'] }}</h2>
                                <p class="mt-2 text-sm leading-6 text-white/70">{{ $section['body'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-10 rounded-3xl border border-white/10 bg-slate-950/30 p-6">
                        <div class="text-sm font-semibold text-white">Compare next</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">
                            Browse more role-based pages or go deeper on service charge billing software, invoicing systems, arrears management, and reconciliation.
                        </p>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('solutions.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                                All solutions
                            </a>
                            <a href="{{ route('service-charge.index') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                                Service charge pages
                            </a>
                            <a href="{{ route('geo.kenya.index') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                                Kenya pages
                            </a>
                        </div>
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-6">
                        <div class="text-sm font-semibold text-white">Related pages</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">Keep reading to compare options for different stakeholders.</p>

                        <div class="mt-5 grid gap-3">
                            @foreach ($related as $relatedSlug => $relatedPage)
                                <a href="{{ route('solutions.show', $relatedSlug) }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                    <div class="text-sm font-semibold text-white">{{ $relatedPage['h1'] }}</div>
                                    <div class="mt-1 text-xs leading-5 text-white/65">{{ $relatedPage['lede'] }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-4 rounded-3xl border border-white/10 bg-white/5 p-6">
                        <div class="text-sm font-semibold text-white">Suggested next read</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">Go deeper into service charge workflows and local Kenya/Nairobi pages.</p>
                        <div class="mt-5 flex flex-wrap gap-3">
                            @php
                                $cta = $page['cta'] ?? null;
                                $ctaHref = $cta && isset($cta['href'][0])
                                    ? route($cta['href'][0], $cta['href'][1] ?? null)
                                    : route('service-charge.index');
                                $ctaLabel = $cta['label'] ?? 'Service charge pages';
                            @endphp
                            <a href="{{ $ctaHref }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                                {{ $ctaLabel }}
                            </a>
                            <a href="{{ route('geo.nairobi.index') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                                Nairobi pages
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>
@endsection

