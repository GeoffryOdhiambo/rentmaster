@extends('layouts.marketing')

@section('meta_title', 'Rental management system + tenant billing software')
@section('meta_description', 'RentalMaster is a rental management system for landlords and property managers: tenant & lease tracking, automated rent invoicing, M-Pesa collection, arrears tracking, and reporting.')
@section('meta_keywords', 'rental management system, tenant management software, rent collection system, rent invoicing software, property management system for landlords, rent payment tracking, tenant ledger software, M-Pesa rent collection')

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="grid gap-10 pb-14 pt-14 lg:grid-cols-12 lg:items-start">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-semibold text-white/80">
                    <span class="h-2 w-2 rounded-full bg-cyan-400 shadow-[0_0_0_10px_rgba(34,211,238,0.15)]"></span>
                    Rent collection + tenant management
                </div>

                <h1 class="mt-6 font-display text-4xl font-semibold leading-tight tracking-tight text-white md:text-6xl">
                    A <span class="text-sky-300">rental management system</span> that makes rent collection feel effortless.
                </h1>

                <p class="mt-6 max-w-2xl text-lg leading-7 text-white/75">
                    RentalMaster is your <strong class="font-semibold text-white">tenant & rent billing platform</strong> for
                    apartments, bedsitters, and serviced units: automate rent invoices, track payments, manage leases, and
                    produce landlord-ready reports. Built to replace spreadsheets with a clean workflow.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-cyan-300 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-sky-500/30 hover:shadow-xl hover:shadow-sky-500/40">
                        Start free trial
                    </a>
                    <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                        View pricing
                    </a>
                    <a href="https://rentalmaster.co.ke/docs" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                        Read docs
                    </a>
                </div>

                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="text-sm font-semibold text-white">Rent billing system</div>
                        <div class="mt-1 text-sm text-white/70">Generate rent invoices in bulk, set due dates, send reminders, and track balances.</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="text-sm font-semibold text-white">Tenant ledger &amp; accounting</div>
                        <div class="mt-1 text-sm text-white/70">Per-tenant ledgers, payment history, and reconciliation-ready exports.</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="text-sm font-semibold text-white">Properties &amp; units</div>
                        <div class="mt-1 text-sm text-white/70">Organize apartments, bedsitters, and serviced units under each property.</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="text-sm font-semibold text-white">Lease management</div>
                        <div class="mt-1 text-sm text-white/70">Track lease terms, renewals, deposits, and move-in/move-out dates.</div>
                    </div>
                </div>

                <p class="mt-6 text-sm text-white/60">
                    Also known as <span class="text-white/75">rent collection software</span> or a
                    <span class="text-white/75">tenant management system</span>&mdash;but built with finance-grade controls.
                </p>
            </div>

            <div class="lg:col-span-5">
                <div id="trial" class="rounded-3xl border border-white/10 bg-white/[0.06] p-6 shadow-2xl shadow-black/30">
                    <div class="flex items-start justify-between gap-6">
                        <div>
                            <h2 class="font-display text-xl font-semibold text-white">Start your free trial</h2>
                            <p class="mt-2 text-sm leading-6 text-white/70">Create a workspace, invite your team, and generate rent invoices in minutes.</p>
                        </div>
                        <div class="hidden rounded-2xl border border-white/10 bg-white/5 px-3 py-2 text-xs text-white/70 md:block">
                            No card required
                        </div>
                    </div>

                    @if (session('status'))
                        <div class="mt-5 rounded-2xl border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-100">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-5 rounded-2xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-100">
                            <div class="font-semibold">We could not start your trial</div>
                            <ul class="mt-2 list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('trial.store') }}" class="mt-6 grid gap-4">
                        @csrf
                        <label class="grid gap-2 text-sm text-white/80">
                            <span class="font-medium">Business name</span>
                            <input class="rounded-xl border border-white/10 bg-slate-950/40 px-4 py-3 text-white placeholder:text-white/40 focus:border-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-300/30" name="business_name" type="text" placeholder="Sunrise Apartments" value="{{ old('business_name') }}" required>
                        </label>
                        <label class="grid gap-2 text-sm text-white/80">
                            <span class="font-medium">Admin name</span>
                            <input class="rounded-xl border border-white/10 bg-slate-950/40 px-4 py-3 text-white placeholder:text-white/40 focus:border-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-300/30" name="admin_name" type="text" placeholder="Jane Doe" value="{{ old('admin_name') }}" required>
                        </label>
                        <label class="grid gap-2 text-sm text-white/80">
                            <span class="font-medium">Work email</span>
                            <input class="rounded-xl border border-white/10 bg-slate-950/40 px-4 py-3 text-white placeholder:text-white/40 focus:border-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-300/30" name="email" type="email" placeholder="jane@company.co.ke" value="{{ old('email') }}" required>
                        </label>
                        <label class="grid gap-2 text-sm text-white/80">
                            <span class="font-medium">Phone (optional)</span>
                            <input class="rounded-xl border border-white/10 bg-slate-950/40 px-4 py-3 text-white placeholder:text-white/40 focus:border-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-300/30" name="phone" type="text" placeholder="+254 7XX XXX XXX" value="{{ old('phone') }}">
                        </label>
                        <label class="grid gap-2 text-sm text-white/80">
                            <span class="font-medium">Password</span>
                            <input class="rounded-xl border border-white/10 bg-slate-950/40 px-4 py-3 text-white placeholder:text-white/40 focus:border-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-300/30" name="password" type="password" placeholder="Create a strong password" required>
                        </label>

                        <button class="mt-2 inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-cyan-300 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-sky-500/30 hover:shadow-xl hover:shadow-sky-500/40" type="submit">
                            Start free trial
                        </button>
                        <p class="text-xs text-white/55">
                            Includes owner/admin roles, tenant categories, rent invoice generation, and reporting.
                        </p>
                    </form>
                </div>
            </div>
        </section>

        <section id="features" class="py-14">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-5">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300/80">Core platform</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Everything you need to run rentals end-to-end.</h2>
                    <p class="mt-4 text-base leading-7 text-white/70">
                        From properties to leases to rent invoices to payments—RentalMaster keeps your workflow consistent across
                        units and teams. Designed for landlords, agents, and property managers who need clarity, not complexity.
                    </p>
                </div>
                <div class="lg:col-span-7">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Properties &amp; units</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Organize apartments, bedsitters, and serviced units by property.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Tenants &amp; leases</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Track lease terms, deposits, renewals, and move-in/move-out dates.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Rent invoice generation</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Generate rent invoices in bulk, track balances, and export when needed.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Payment tracking</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Record payments, keep tenant ledgers accurate, and reconcile faster.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Roles &amp; approvals</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Separate duties between Admin, Manager, Accountant, and Viewer roles.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Maintenance requests</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Log tenant maintenance requests and keep a record of what's resolved.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-14">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-8 md:p-10">
                <div class="max-w-2xl">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300/80">Built for</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">
                        Landlords, property managers, and rental agencies
                    </h2>
                    <p class="mt-4 text-base leading-7 text-white/70">
                        One workspace for everyone involved in collecting rent and keeping tenants happy.
                    </p>
                </div>

                <div class="mt-8 grid gap-4 md:grid-cols-2">
                    <div class="rounded-3xl border border-white/10 bg-slate-950/30 p-6">
                        <div class="text-sm font-semibold text-white">Independent landlords</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Bill tenants on time, track arrears, and see every payment in one place.</div>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-950/30 p-6">
                        <div class="text-sm font-semibold text-white">Property managers</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Daily billing workflows, arrears visibility, and owner-ready reporting.</div>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-950/30 p-6">
                        <div class="text-sm font-semibold text-white">Rental agencies</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Standardize billing, reconciliation, and reporting across every managed property.</div>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-950/30 p-6">
                        <div class="text-sm font-semibold text-white">Real estate developers</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Launch-ready billing and handover-friendly reporting for new units.</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="billing" class="py-14">
            <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-white/10 to-white/5 p-8 md:p-10">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-6">
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300/80">Billing automation</div>
                        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">
                            A rent invoicing system that stays accurate month after month.
                        </h2>
                        <p class="mt-4 text-base leading-7 text-white/70">
                            Generate rent invoices on schedule, keep balances correct, and see what's outstanding—without manual
                            spreadsheets. Perfect for landlords, agents, and finance teams that need predictable collections.
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-white/75">
                            <li class="flex gap-3"><span class="mt-0.5 h-5 w-5 rounded-full bg-cyan-400/20 text-cyan-200 grid place-items-center">✓</span> Bulk rent invoice generation per property</li>
                            <li class="flex gap-3"><span class="mt-0.5 h-5 w-5 rounded-full bg-cyan-400/20 text-cyan-200 grid place-items-center">✓</span> Automatic status updates: pending and closed</li>
                            <li class="flex gap-3"><span class="mt-0.5 h-5 w-5 rounded-full bg-cyan-400/20 text-cyan-200 grid place-items-center">✓</span> Tenant statements and arrears visibility</li>
                        </ul>
                    </div>
                    <div class="lg:col-span-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <div class="text-sm font-semibold text-white">Issued invoices</div>
                                <p class="mt-2 text-sm text-white/70">Send rent bills with due dates and consistent numbering.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <div class="text-sm font-semibold text-white">Payments</div>
                                <p class="mt-2 text-sm text-white/70">Capture receipts and keep balances aligned with collections.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <div class="text-sm font-semibold text-white">Arrears</div>
                                <p class="mt-2 text-sm text-white/70">Know which tenant owes what, and by how much, instantly.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <div class="text-sm font-semibold text-white">Exports</div>
                                <p class="mt-2 text-sm text-white/70">Owner reports, CSVs, and statements when you need them.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-14">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-5">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300/80">Payments</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">
                        M-Pesa rent collection &amp; reconciliation
                    </h2>
                    <p class="mt-4 text-base leading-7 text-white/70">
                        Tenants pay rent via Paybill, payments match automatically to invoices, and every transaction is
                        reconciled—no more manually matching M-Pesa statements to tenant accounts.
                    </p>
                </div>
                <div class="lg:col-span-7">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <div class="text-sm font-semibold text-white">M-Pesa rent collection</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Clear invoices, accurate balances, and statement-driven follow-ups.</div>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <div class="text-sm font-semibold text-white">Paybill integration</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Integration-ready workflows backed by clean reconciliation.</div>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <div class="text-sm font-semibold text-white">Rent payment tracking Kenya</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Kenya-focused billing + payment tracking with reporting.</div>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                            <div class="text-sm font-semibold text-white">Payment reconciliation</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Apply payments to invoices and keep balances accurate.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="reports" class="py-14">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-5">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300/80">Reporting</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Make decisions with reporting you can defend.</h2>
                    <p class="mt-4 text-base leading-7 text-white/70">
                        Reports built for landlords, owners, and auditors. Track billed vs paid, outstanding balances, and trends over time.
                    </p>
                </div>
                <div class="lg:col-span-7">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Monthly rent invoices</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">See issuance trends and totals to forecast cash flow.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Monthly payments</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Track collections and compare methods over time.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Tenant statements</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">One place to compare billed vs paid with running balances.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Snapshot exports</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Create owner-ready snapshots for any period.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="pricing" class="py-14">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300/80">Pricing</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Plans for single-unit landlords to large rental portfolios.</h2>
                    <p class="mt-4 text-base leading-7 text-white/70">
                        Start small, scale smoothly. Choose a plan based on residential units.
                    </p>
                </div>
                <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                    Compare plans
                </a>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @include('partials.pricing-cards', ['plans' => $plans ?? collect(), 'trialHref' => '#trial'])
            </div>
        </section>

        <section class="py-14">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-8 md:p-10">
                <div class="grid gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300/80">Proof</div>
                        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Built for teams that take rent collection seriously.</h2>
                        <p class="mt-4 text-base leading-7 text-white/70">A premium workflow for billing and finance, without the enterprise bloat.</p>
                    </div>
                    <div class="lg:col-span-7">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <p class="text-sm leading-6 text-white/75">"We reduced arrears quickly because rent invoices and balances stayed consistent."</p>
                                <div class="mt-4 text-xs font-semibold text-white/85">Finance Lead, Rental Portfolio</div>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <p class="text-sm leading-6 text-white/75">"Reports are owner-ready. No more manual spreadsheets before month-end."</p>
                                <div class="mt-4 text-xs font-semibold text-white/85">Property Manager</div>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <p class="text-sm leading-6 text-white/75">"Rent billing setup is clean and repeatable every month."</p>
                                <div class="mt-4 text-xs font-semibold text-white/85">Admin, Rental Agency</div>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <p class="text-sm leading-6 text-white/75">"Our team uses one system across every property, with clear roles."</p>
                                <div class="mt-4 text-xs font-semibold text-white/85">Operations, Property Management Firm</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-14">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300/80">FAQ</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Questions from landlords and property managers</h2>
                    <p class="mt-4 text-base leading-7 text-white/70">Clear answers before you migrate from spreadsheets.</p>
                </div>
                <div class="lg:col-span-5">
                    <div class="space-y-4">
                        <details class="group rounded-2xl border border-white/10 bg-white/5 p-5">
                            <summary class="cursor-pointer list-none font-semibold text-white">Is this only for apartments?</summary>
                            <p class="mt-2 text-sm leading-6 text-white/70">No—RentalMaster works for apartments, bedsitters, and serviced units managed by landlords, agents, or property firms.</p>
                        </details>
                        <details class="group rounded-2xl border border-white/10 bg-white/5 p-5">
                            <summary class="cursor-pointer list-none font-semibold text-white">Can we track partial rent payments?</summary>
                            <p class="mt-2 text-sm leading-6 text-white/70">Yes. Invoices automatically reflect draft/issued/partial/paid status based on payments recorded.</p>
                        </details>
                        <details class="group rounded-2xl border border-white/10 bg-white/5 p-5">
                            <summary class="cursor-pointer list-none font-semibold text-white">Do we get exports for reporting?</summary>
                            <p class="mt-2 text-sm leading-6 text-white/70">Yes—reports and exports cover rent invoices, payments, and tenant statements for owners and audits.</p>
                        </details>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <a href="https://wa.me/254725345345?text=Hi%20RentalMaster%20team" class="fixed bottom-6 right-6 z-50 inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-3 text-sm font-semibold text-white shadow-2xl shadow-sky-500/20 hover:bg-sky-400" target="_blank" rel="noopener">
        <span class="grid h-7 w-7 place-items-center rounded-full bg-white/15">
            <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
                <path d="M10 0C4.48 0 0 4.33 0 9.67c0 1.7.45 3.36 1.31 4.85L0 20l5.36-1.27a10.64 10.64 0 0 0 4.64 1.02c5.52 0 10-4.33 10-9.68C20 4.33 15.52 0 10 0zm0 18.15a8.54 8.54 0 0 1-4.1-1.03L3.2 17l.99-2.86A7.48 7.48 0 1 1 17.5 9.6c0 4.36-3.37 7.9-7.5 7.9zm4.15-5.56c-.23-.12-1.38-.74-1.59-.82-.21-.08-.37-.12-.53.12-.16.23-.61.82-.74.99-.13.17-.27.17-.5.06-.23-.12-.97-.35-1.85-1.12-.68-.6-1.14-1.34-1.27-1.57-.13-.23-.01-.35.11-.47.12-.12.23-.24.35-.36.12-.12.16-.23.23-.38.07-.15.04-.28-.02-.4-.06-.12-.53-1.26-.73-1.72-.19-.46-.39-.4-.53-.4-.13 0-.29-.02-.44-.02-.15 0-.4.06-.62.29-.22.23-.84.82-.84 2s.86 2.32.97 2.48c.12.15 1.69 2.55 4.1 3.45.57.22 1.02.35 1.37.45.57.18 1.09.16 1.5.1.46-.07 1.38-.56 1.58-1.1.2-.54.2-1 .14-1.1-.06-.1-.21-.16-.44-.28z"/>
            </svg>
        </span>
        Chat on WhatsApp
    </a>
@endsection
