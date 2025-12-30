@extends('layouts.marketing')

@section('meta_title', 'M-Pesa service charge collection')
@section('meta_description', 'M-Pesa service charge collection for estates: billing workflow, payment tracking, Paybill-ready reconciliation, arrears visibility, statements, and reporting.')
@section('meta_keywords', 'M-Pesa service charge collection, estate billing with M-Pesa, service charge payment system Kenya, service charge Paybill integration, automated service charge collection, estate payment reconciliation system')
@section('canonical_url', route('core.mpesa-service-charge-collection'))

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="pb-14 pt-14">
            <div class="max-w-3xl">
                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Core page</div>
                <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-white md:text-5xl">
                    M-Pesa service charge collection
                </h1>
                <p class="mt-4 text-base leading-7 text-white/70">
                    Run <strong class="font-semibold text-white">estate billing with M-Pesa</strong> using a clean workflow:
                    invoices, payments, reconciliation, statements, and arrears reporting—so your balances stay trustworthy.
                </p>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('landing') }}#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                    Start free trial
                </a>
                <a href="{{ route('payments.landing.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                    Payments pages
                </a>
                <a href="{{ route('integrations.index') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                    Integrations pages
                </a>
            </div>

            <div class="mt-10 grid gap-4 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-7 space-y-5">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Service charge payment system Kenya</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Pair consistent invoicing with reliable payment recording so balances and statements remain accurate for follow-up and reporting.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Service charge Paybill integration readiness</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Paybill integrations succeed when invoices are consistent and reconciliation is clean: payments applied to invoices with automatic balance updates.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Automated service charge collection</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Automate bulk invoicing and keep invoice statuses (issued/partial/paid) updated as payments are recorded.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <h2 class="font-display text-xl font-semibold text-white">Estate payment reconciliation system</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">Attach payments to invoices so reconciliation is fast and your reporting is defensible for committees and auditors.</p>
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-6">
                        <div class="text-sm font-semibold text-white">Related pages</div>
                        <p class="mt-2 text-sm leading-6 text-white/70">Go deeper on automated collections, reconciliation, and Paybill messaging.</p>
                        <div class="mt-5 grid gap-3">
                            <a href="{{ route('payments.landing.show', 'automated-service-charge-collection') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Automated service charge collection</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Bulk invoicing + automatic statuses.</div>
                            </a>
                            <a href="{{ route('payments.landing.show', 'estate-payment-reconciliation-system') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Estate payment reconciliation system</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Apply payments to invoices, keep balances accurate.</div>
                            </a>
                            <a href="{{ route('integrations.show', 'service-charge-paybill-integration') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Service charge Paybill integration</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Integration messaging + workflow readiness.</div>
                            </a>
                            <a href="{{ route('service-charge.show', 'arrears-management') }}" class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10">
                                <div class="text-sm font-semibold text-white">Service charge arrears management</div>
                                <div class="mt-1 text-xs leading-5 text-white/65">Outstanding balances + statements.</div>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>
@endsection

