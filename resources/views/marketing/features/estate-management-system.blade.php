@extends('layouts.marketing')

@section('meta_title', 'Estate management system features')
@section('meta_description', 'Estate management system features: service charges, invoicing, payments, arrears management, resident statements, reporting, roles, and exports.')
@section('meta_keywords', 'estate management system features, best estate management system in Kenya, property management software comparison')
@section('canonical_url', route('features.estate-management-system'))

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="flex flex-wrap items-center gap-2 text-sm text-white/60">
                <a class="hover:text-white" href="{{ route('landing') }}">Home</a>
                <span class="text-white/30">/</span>
                <a class="hover:text-white" href="{{ route('compare.index') }}">Compare</a>
            </div>

            <div class="mt-6 grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-7">
                    <h1 class="font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">Estate management system features</h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-white/70">
                        A feature checklist for decision-stage buyers comparing estate management systems and service charge software:
                        billing, payments, arrears, statements, and reporting.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            Pricing
                        </a>
                        <a href="{{ route('compare.index') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                            Comparison pages
                        </a>
                        <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                            Start free trial
                        </a>
                    </div>

                    <div class="mt-10 space-y-5">
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <h2 class="font-display text-xl font-semibold text-white">Service charge management</h2>
                            <p class="mt-2 text-sm leading-6 text-white/70">Define charges, amounts, and due dates; group residents and keep billing consistent across periods.</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <h2 class="font-display text-xl font-semibold text-white">Bulk invoicing</h2>
                            <p class="mt-2 text-sm leading-6 text-white/70">Generate invoices by service charge and period with consistent numbering and due dates.</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <h2 class="font-display text-xl font-semibold text-white">Payments & reconciliation</h2>
                            <p class="mt-2 text-sm leading-6 text-white/70">Apply payments to invoices so balances update automatically and invoices move from pending to closed.</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <h2 class="font-display text-xl font-semibold text-white">Arrears management</h2>
                            <p class="mt-2 text-sm leading-6 text-white/70">Track outstanding balances, follow up with statements, and keep collections workflows clear.</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <h2 class="font-display text-xl font-semibold text-white">Resident statements</h2>
                            <p class="mt-2 text-sm leading-6 text-white/70">Show billed vs paid with a running balance to reduce disputes and improve follow-up.</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <h2 class="font-display text-xl font-semibold text-white">Reporting & exports</h2>
                            <p class="mt-2 text-sm leading-6 text-white/70">Monthly invoices, monthly payments, snapshots, and exports for committee meetings and audits.</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <h2 class="font-display text-xl font-semibold text-white">Roles & access control</h2>
                            <p class="mt-2 text-sm leading-6 text-white/70">Separate duties for admins, accountants, and managers so the ledger stays defensible.</p>
                        </div>
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-6">
                        <div class="text-sm font-semibold text-white">Best next reads</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">Use comparison pages for decision-stage keywords and the pricing page for cost intent.</p>
                        <div class="mt-5 grid gap-3">
                            <a href="{{ route('compare.show', 'best-estate-management-system-kenya') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Best estate management system in Kenya</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Checklist + what to evaluate before buying.</div>
                            </a>
                            <a href="{{ route('compare.show', 'service-charge-software-cost') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Service charge software cost</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">What drives cost and where ROI comes from.</div>
                            </a>
                            <a href="{{ route('pricing') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Estate management system pricing</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Compare plans by residential units.</div>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>
@endsection
