@extends('layouts.marketing')

@section('meta_title', 'Estate management system (cloud-based)')
@section('meta_description', 'Cloud-based estate management system for gated communities: residents, service charges, invoicing, payments, arrears management, statements, and reporting.')
@section('meta_keywords', 'estate management system, cloud-based estate management system, estate management system features, property management system for estates')
@section('canonical_url', route('core.estate-management-system'))

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="max-w-3xl">
                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Core page</div>
                <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">
                    Estate management system
                </h1>
                <p class="mt-4 text-base leading-7 text-white/70">
                    A <strong class="font-semibold text-white">cloud-based estate management system</strong> built around service charge billing:
                    residents, invoicing, payments, arrears, statements, and reporting—without spreadsheet drift.
                </p>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                    Start free trial
                </a>
                <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                    Pricing
                </a>
                <a href="{{ route('geo.kenya.show', 'estate-management-system') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                    Estate management system Kenya
                </a>
            </div>

            <div class="mt-10 grid gap-4 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-7 space-y-5">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Estate management system features</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Service charges, bulk invoicing, payments, arrears visibility, statements, reporting, exports, and role-based access.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Online billing workflow</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">A repeatable workflow: service charges → invoices → payments → statements → reporting.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Payments & reconciliation</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Apply payments to invoices so balances update automatically and invoices move from pending to closed—reducing reconciliation workload.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Cloud-based operations</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Centralize billing and reporting in one system so teams stop emailing spreadsheets and arguing over mismatched balances.</p>
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-6">
                        <div class="text-sm font-semibold text-white">Core pages</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">Use these for high-intent buyers evaluating your workflow end-to-end.</p>
                        <div class="mt-5 grid gap-3">
                            <a href="{{ route('core.service-charge-management') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Service charge management system</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Billing, arrears, statements, and tracking.</div>
                            </a>
                            <a href="{{ route('core.mpesa-service-charge-collection') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">M-Pesa service charge collection</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Collections messaging + reconciliation workflow.</div>
                            </a>
                            <a href="{{ route('compare.index') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Pricing & comparison pages</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Buyer-intent keywords and decision checklists.</div>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>
@endsection
