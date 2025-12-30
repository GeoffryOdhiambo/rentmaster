@extends('layouts.marketing')

@section('meta_title', 'Service charge management system')
@section('meta_description', 'Service charge management system for estates and gated communities: online billing, invoicing, payments, arrears tracking, reconciliation, statements, and reporting.')
@section('meta_keywords', 'service charge management system, online service charge management system, service charge system for gated estates, service charge system for apartments, estate billing system with statements, estate service charge tracking software')
@section('canonical_url', route('core.service-charge-management'))

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="max-w-3xl">
                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Core page</div>
                <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">
                    Service charge management system
                </h1>
                <p class="mt-4 text-base leading-7 text-white/70">
                    An <strong class="font-semibold text-white">online service charge management system</strong> for estates:
                    set up charges, generate invoices, track payments, reduce arrears, and issue statements with an accurate running balance.
                </p>
            </div>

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

            <div class="mt-10 grid gap-4 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-7 space-y-5">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Service charge system for gated estates</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Run recurring billing cycles with consistent invoices, accurate balances, and arrears visibility for committee follow-up.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Service charge system for apartments</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Group households, standardize billing, and track partial payments so your statement history stays clear.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Estate service charge tracking software</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Track invoices issued, payments received, and outstanding balances with statuses (draft, issued, partial, paid).</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Estate billing system with statements</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Provide resident statements that show billed vs paid with a running balance to reduce disputes and improve collections.</p>
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-6">
                        <div class="text-sm font-semibold text-white">Recommended next reads</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">Deep-dive pages for buyers evaluating billing, arrears, reconciliation, and statements.</p>
                        <div class="mt-5 grid gap-3">
                            <a href="{{ route('service-charge.show', 'billing-software') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Service charge billing software</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Bulk invoicing + predictable billing cycles.</div>
                            </a>
                            <a href="{{ route('service-charge.show', 'arrears-management') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Service charge arrears management</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Outstanding balances + statement-led follow-up.</div>
                            </a>
                            <a href="{{ route('service-charge.show', 'reconciliation-system') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Service charge reconciliation system</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Apply payments to invoices, keep balances accurate.</div>
                            </a>
                            <a href="{{ route('service-charge.show', 'statements-software') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Service charge statements software</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Billed vs paid with a running balance.</div>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>
@endsection

