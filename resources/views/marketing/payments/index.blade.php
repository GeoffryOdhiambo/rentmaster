@extends('layouts.marketing')

@section('meta_title', 'Service charge payment system Kenya + automated collections')
@section('meta_description', 'Payments pages for estates: automated service charge collection, service charge payment system in Kenya, and estate payment reconciliation workflows.')
@section('meta_keywords', 'service charge payment system Kenya, automated service charge collection, estate payment reconciliation system, M-Pesa service charge collection')

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="max-w-3xl">
                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Payments</div>
                <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">
                    Payments & collection pages for estates
                </h1>
                <p class="mt-4 text-base leading-7 text-white/70">
                    Pages targeting payment and collection intent: automated service charge collection, service charge payment system Kenya,
                    and estate payment reconciliation system workflows.
                </p>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-2">
                @foreach ($pages as $slug => $page)
                    <a href="{{ route('payments.landing.show', $slug) }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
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
                        <div class="text-sm font-semibold text-white">Need M-Pesa/Paybill angles?</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">
                            Use the integrations hub for M-Pesa service charge collection, estate billing with M-Pesa, and Paybill integration readiness.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 md:justify-end">
                        <a href="{{ route('integrations.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            Integrations pages
                        </a>
                        <a href="{{ route('integrations.show', 'mpesa-service-charge-collection') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                            M-Pesa service charge collection
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

