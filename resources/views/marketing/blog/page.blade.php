@extends('layouts.marketing')

@section('meta_title', $post['title'])
@section('meta_description', $post['description'])
@section('meta_keywords', $post['keywords'])
@section('canonical_url', route('blog.show', $slug))

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-12 pt-12">
            <div class="flex flex-wrap items-center gap-2 text-sm text-white/60">
                <a class="hover:text-white" href="{{ route('landing') }}">Home</a>
                <span class="text-white/30">/</span>
                <a class="hover:text-white" href="{{ route('blog.index') }}">Blog</a>
            </div>

            <div class="mt-6 grid gap-10 lg:grid-cols-12 lg:items-start">
                <article class="lg:col-span-7">
                    <h1 class="font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">{{ $post['h1'] }}</h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-white/70">{{ $post['lede'] }}</p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                            Get a demo (start free trial)
                        </a>
                        <a href="{{ route('service-charge.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            Service charge pages
                        </a>
                        <a href="{{ route('payments.landing.index') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                            Payments pages
                        </a>
                    </div>

                    <div class="mt-10 space-y-5">
                        @foreach ($post['sections'] as $section)
                            <section class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                <h2 class="font-display text-xl font-semibold text-white">{{ $section['title'] }}</h2>
                                <p class="mt-2 text-sm leading-6 text-white/70">{{ $section['body'] }}</p>
                            </section>
                        @endforeach
                    </div>

                    @if (!empty($post['links']))
                        <div class="mt-10 rounded-3xl border border-white/10 bg-slate-950/30 p-6">
                            <div class="text-sm font-semibold text-white">Related feature pages</div>
                            <div class="mt-4 flex flex-wrap gap-3">
                                @foreach ($post['links'] as $link)
                                    @php
                                        $routeName = $link['href'][0] ?? null;
                                        $routeParam = $link['href'][1] ?? null;
                                        $routeHash = $link['href'][2] ?? null;
                                        $href = $routeName ? route($routeName, $routeParam) : '#';
                                        if ($routeHash) {
                                            $href .= $routeHash;
                                        }
                                    @endphp
                                    <a href="{{ $href }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                                        {{ $link['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </article>

                <aside class="lg:col-span-5">
                    <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-6">
                        <div class="text-sm font-semibold text-white">More guides</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">Read more about arrears, collections, tracking, and automation.</p>
                        <div class="mt-5 grid gap-3">
                            @foreach ($related as $relatedSlug => $relatedPost)
                                <a href="{{ route('blog.show', $relatedSlug) }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                    <div class="text-sm font-semibold text-white">{{ $relatedPost['h1'] }}</div>
                                    <div class="mt-1 text-xs leading-5 text-white/65">{{ $relatedPost['lede'] }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-4 rounded-3xl border border-white/10 bg-white/5 p-6">
                        <div class="text-sm font-semibold text-white">Next step</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">
                            Start a trial and run one real billing cycle to see how invoices, payments, balances, and statements work together.
                        </p>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                                Start free trial
                            </a>
                            <a href="https://wa.me/254725345345?text=Hi%20RentalMaster%20team" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                                Chat on WhatsApp
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>
@endsection

