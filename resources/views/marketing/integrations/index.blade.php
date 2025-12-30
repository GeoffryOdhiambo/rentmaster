@extends('layouts.marketing')

@section('meta_title', 'Service charge Paybill integration + estate billing with M-Pesa')
@section('meta_description', 'Integration-focused pages for M-Pesa service charge collection, estate billing with M-Pesa, and service charge Paybill integration workflows.')
@section('meta_keywords', 'M-Pesa service charge collection, estate billing with M-Pesa, service charge Paybill integration, service charge payment system Kenya')

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="max-w-3xl">
                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Integrations</div>
                <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">
                    M-Pesa & Paybill integration pages
                </h1>
                <p class="mt-4 text-base leading-7 text-white/70">
                    Pages focused on payment intent: M-Pesa service charge collection, estate billing with M-Pesa, and Paybill integration workflows.
                </p>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-2">
                @foreach ($pages as $slug => $page)
                    @php
                        $href = $slug === 'mpesa-service-charge-collection'
                            ? route('core.mpesa-service-charge-collection')
                            : route('integrations.show', $slug);
                    @endphp
                    <a href="{{ $href }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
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
                        <div class="text-sm font-semibold text-white">Also explore payments & reconciliation</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">
                            For automated collections and reconciliation, use the payments hub and service charge reconciliation pages.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 md:justify-end">
                        <a href="{{ route('payments.landing.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            Payments pages
                        </a>
                        <a href="{{ route('service-charge.show', 'reconciliation-system') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                            Reconciliation system
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
