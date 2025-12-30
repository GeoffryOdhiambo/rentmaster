@extends('layouts.marketing')

@section('meta_title', 'Service charge billing guides (arrears, tracking, automation)')
@section('meta_description', 'Educational guides for estates: managing service charges effectively, reducing arrears, tracking billing, and moving from manual spreadsheets to automated workflows.')
@section('meta_keywords', 'how to manage service charge effectively, service charge collection challenges, how to reduce service charge arrears, service charge tracking for estates, managing estate finances digitally, manual vs automated service charge billing')

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="max-w-3xl">
                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Blog</div>
                <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">
                    Service charge guides for estates
                </h1>
                <p class="mt-4 text-base leading-7 text-white/70">
                    Educational posts targeting real pain points: arrears, collections, reconciliation, and moving from manual spreadsheets to automated billing workflows.
                </p>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-2">
                @foreach ($posts as $slug => $post)
                    <a href="{{ route('blog.show', $slug) }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/50">Guide</div>
                        <div class="mt-2 text-lg font-semibold text-white">{{ $post['h1'] }}</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">{{ $post['lede'] }}</div>
                        <div class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-amber-200">
                            Read article <span class="text-white/40">→</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-12 rounded-3xl border border-white/10 bg-white/5 p-8">
                <div class="grid gap-6 md:grid-cols-2 md:items-center">
                    <div>
                        <div class="text-sm font-semibold text-white">Want a demo after reading?</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">
                            Start a free trial and run one billing cycle: create a service charge, generate invoices, record a payment, and view the updated balances.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 md:justify-end">
                        <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                            Start free trial
                        </a>
                        <a href="{{ route('service-charge.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            Service charge pages
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

