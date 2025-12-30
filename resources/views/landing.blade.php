@extends('layouts.marketing')

@section('meta_title', 'Estate management system + service charge billing software')
@section('meta_description', 'EstateAdmin is an estate management system for gated communities: service charge management, automated billing, invoicing, payments, arrears tracking, and reporting.')
@section('meta_keywords', 'estate management system, service charge management system, estate service charge software, property service charge system, service charge billing system, estate accounting software, gated community management system, property management system for estates')

@section('content')
    <main class="mx-auto max-w-6xl px-6">
        <section class="grid gap-10 pb-14 pt-14 lg:grid-cols-12 lg:items-start">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-semibold text-white/80">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_0_10px_rgba(16,185,129,0.15)]"></span>
                    Gated community billing + reporting
                </div>

                <h1 class="mt-6 font-display text-4xl font-semibold leading-tight tracking-tight text-white md:text-6xl">
                    An <span class="text-amber-200">estate management system</span> that makes service charge billing feel effortless.
                </h1>

                <p class="mt-6 max-w-2xl text-lg leading-7 text-white/75">
                    EstateAdmin is your <strong class="font-semibold text-white">service charge management system</strong> for gated communities:
                    automate invoices, track payments, reduce arrears, and produce board-ready reports. Built to replace spreadsheets with a clean workflow.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#trial" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40">
                        Start free trial
                    </a>
                    <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                        View pricing
                    </a>
                    <a href="https://estateadmin.co.ke/docs" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                        Read docs
                    </a>
                </div>

                <div class="mt-5 flex flex-wrap gap-2 text-xs text-white/60">
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1">Core pages:</span>
                    <a href="{{ route('core.service-charge-management') }}" class="rounded-full border border-white/10 bg-white/5 px-3 py-1 hover:bg-white/10">/service-charge-management</a>
                    <a href="{{ route('core.estate-management-system') }}" class="rounded-full border border-white/10 bg-white/5 px-3 py-1 hover:bg-white/10">/estate-management-system</a>
                    <a href="{{ route('core.mpesa-service-charge-collection') }}" class="rounded-full border border-white/10 bg-white/5 px-3 py-1 hover:bg-white/10">/mpesa-service-charge-collection</a>
                </div>

                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="text-sm font-semibold text-white">Service charge billing system</div>
                        <div class="mt-1 text-sm text-white/70">Generate invoices in bulk, due dates, reminders, and balances.</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="text-sm font-semibold text-white">Estate accounting software</div>
                        <div class="mt-1 text-sm text-white/70">Resident ledgers, payment tracking, and reconciliation-ready exports.</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="text-sm font-semibold text-white">Property service charge system</div>
                        <div class="mt-1 text-sm text-white/70">Charge libraries per estate, categories, and reliable reporting.</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="text-sm font-semibold text-white">Property management system for estates</div>
                        <div class="mt-1 text-sm text-white/70">Residents, categories, invoices, payments, and operational visibility.</div>
                    </div>
                </div>

                <p class="mt-6 text-sm text-white/60">
                    Also known as <span class="text-white/75">estate service charge software</span> or a
                    <span class="text-white/75">gated community management system</span>&mdash;but built with finance-grade controls.
                </p>
            </div>

            <div class="lg:col-span-5">
                <div id="trial" class="rounded-3xl border border-white/10 bg-white/[0.06] p-6 shadow-2xl shadow-black/30">
                    <div class="flex items-start justify-between gap-6">
                        <div>
                            <h2 class="font-display text-xl font-semibold text-white">Start your free trial</h2>
                            <p class="mt-2 text-sm leading-6 text-white/70">Create a workspace, invite your team, and generate invoices in minutes.</p>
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
                            <input class="rounded-xl border border-white/10 bg-slate-950/40 px-4 py-3 text-white placeholder:text-white/40 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-300/30" name="business_name" type="text" placeholder="Migaa Golf Estate" value="{{ old('business_name') }}" required>
                        </label>
                        <label class="grid gap-2 text-sm text-white/80">
                            <span class="font-medium">Admin name</span>
                            <input class="rounded-xl border border-white/10 bg-slate-950/40 px-4 py-3 text-white placeholder:text-white/40 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-300/30" name="admin_name" type="text" placeholder="Jane Doe" value="{{ old('admin_name') }}" required>
                        </label>
                        <label class="grid gap-2 text-sm text-white/80">
                            <span class="font-medium">Work email</span>
                            <input class="rounded-xl border border-white/10 bg-slate-950/40 px-4 py-3 text-white placeholder:text-white/40 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-300/30" name="email" type="email" placeholder="jane@company.co.ke" value="{{ old('email') }}" required>
                        </label>
                        <label class="grid gap-2 text-sm text-white/80">
                            <span class="font-medium">Phone (optional)</span>
                            <input class="rounded-xl border border-white/10 bg-slate-950/40 px-4 py-3 text-white placeholder:text-white/40 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-300/30" name="phone" type="text" placeholder="+254 7XX XXX XXX" value="{{ old('phone') }}">
                        </label>
                        <label class="grid gap-2 text-sm text-white/80">
                            <span class="font-medium">Password</span>
                            <input class="rounded-xl border border-white/10 bg-slate-950/40 px-4 py-3 text-white placeholder:text-white/40 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-300/30" name="password" type="password" placeholder="Create a strong password" required>
                        </label>

                        <button class="mt-2 inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40" type="submit">
                            Start free trial
                        </button>
                        <p class="text-xs text-white/55">
                            Includes owner/admin roles, resident categories, invoice generation, and reporting.
                        </p>
                    </form>
                </div>
            </div>
        </section>

        <section id="features" class="py-14">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-5">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Core platform</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Everything you need to run service charges end-to-end.</h2>
                    <p class="mt-4 text-base leading-7 text-white/70">
                        From charges to invoices to payments—EstateAdmin keeps your workflow consistent across estates and teams.
                        Designed for managers, accountants, and admins who need clarity, not complexity.
                    </p>
                </div>
                <div class="lg:col-span-7">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Service charges</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Set up recurring charges, due dates, and amounts per estate or category.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Invoice generation</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Generate invoices in bulk, track balances, and export when needed.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Payment tracking</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Record payments, keep resident ledgers accurate, and reconcile faster.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Roles & approvals</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Separate duties between Admin, Manager, Accountant, and Viewer roles.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Resident categories</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Group households for reporting, billing rules, or notices.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Audit-ready history</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Know what changed, when, and by whom—built for accountability.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-14">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-8 md:p-10">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Solutions</div>
                        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">
                            Built for estate managers, committees, and developers
                        </h2>
                        <p class="mt-4 text-base leading-7 text-white/70">
                            Role-based pages for decision makers evaluating service charge billing, estate accounting, and reporting.
                        </p>
                    </div>
                    <a href="{{ route('solutions.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                        Browse solutions
                    </a>
                </div>

                <div class="mt-8 grid gap-4 md:grid-cols-2">
                    <a href="{{ route('solutions.show', 'estate-managers') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Estate management software for estate managers</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Daily billing workflows, arrears visibility, and committee-ready reporting.</div>
                    </a>
                    <a href="{{ route('solutions.show', 'committees') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Estate accounting system for committees</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Billed vs paid clarity, statements, and monthly reporting for meetings.</div>
                    </a>
                    <a href="{{ route('solutions.show', 'management-companies') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Service charge system for management companies</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Standardize billing, reconciliation, and reporting across estates.</div>
                    </a>
                    <a href="{{ route('solutions.show', 'developers') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Property management software for developers</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Launch-ready billing and handover-friendly reporting for new estates.</div>
                    </a>
                </div>
            </div>
        </section>

        <section id="billing" class="py-14">
            <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-white/10 to-white/5 p-8 md:p-10">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-6">
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Billing automation</div>
                        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">
                            A service charge billing system that stays accurate month after month.
                        </h2>
                        <p class="mt-4 text-base leading-7 text-white/70">
                            Generate invoices on schedule, keep balances correct, and see what’s outstanding—without manual spreadsheets.
                            Perfect for estates, property firms, and finance teams that need predictable collections.
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-white/75">
                            <li class="flex gap-3"><span class="mt-0.5 h-5 w-5 rounded-full bg-emerald-400/20 text-emerald-200 grid place-items-center">✓</span> Bulk invoice generation per service charge</li>
                            <li class="flex gap-3"><span class="mt-0.5 h-5 w-5 rounded-full bg-emerald-400/20 text-emerald-200 grid place-items-center">✓</span> Automatic status updates: draft, issued, partial, paid</li>
                            <li class="flex gap-3"><span class="mt-0.5 h-5 w-5 rounded-full bg-emerald-400/20 text-emerald-200 grid place-items-center">✓</span> Resident statements and arrears visibility</li>
                        </ul>
                    </div>
                    <div class="lg:col-span-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <div class="text-sm font-semibold text-white">Issued invoices</div>
                                <p class="mt-2 text-sm text-white/70">Send bills with due dates and consistent numbering.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <div class="text-sm font-semibold text-white">Payments</div>
                                <p class="mt-2 text-sm text-white/70">Capture receipts and keep balances aligned with collections.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <div class="text-sm font-semibold text-white">Arrears</div>
                                <p class="mt-2 text-sm text-white/70">Know who owes what, and by how much, instantly.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <div class="text-sm font-semibold text-white">Exports</div>
                                <p class="mt-2 text-sm text-white/70">Board packs, CSVs, and reports when you need them.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-14">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-5">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Payments</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">
                        M-Pesa service charge collection & reconciliation
                    </h2>
                    <p class="mt-4 text-base leading-7 text-white/70">
                        Pages built for payment and collections intent: automated service charge collection, service charge payment system Kenya,
                        estate billing with M-Pesa, Paybill integration messaging, and reconciliation workflows.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('payments.landing.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            Payments pages
                        </a>
                        <a href="{{ route('integrations.index') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                            Integrations pages
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <a href="{{ route('core.mpesa-service-charge-collection') }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                            <div class="text-sm font-semibold text-white">M-Pesa service charge collection</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Clear invoices, accurate balances, and statement-driven follow-ups.</div>
                        </a>
                        <a href="{{ route('integrations.show', 'service-charge-paybill-integration') }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                            <div class="text-sm font-semibold text-white">Service charge Paybill integration</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Integration-ready workflows backed by clean reconciliation.</div>
                        </a>
                        <a href="{{ route('payments.landing.show', 'service-charge-payment-system-kenya') }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                            <div class="text-sm font-semibold text-white">Service charge payment system Kenya</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Kenya-focused billing + payment tracking with reporting.</div>
                        </a>
                        <a href="{{ route('payments.landing.show', 'estate-payment-reconciliation-system') }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                            <div class="text-sm font-semibold text-white">Estate payment reconciliation system</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Apply payments to invoices and keep balances accurate.</div>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-14">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-8 md:p-10">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Blog</div>
                        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">
                            Guides to reduce arrears and improve collections
                        </h2>
                        <p class="mt-4 text-base leading-7 text-white/70">
                            Educational posts for estate teams: how to manage service charges effectively, reduce arrears,
                            and move from manual spreadsheets to automated billing and reconciliation.
                        </p>
                    </div>
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                        Read the blog
                    </a>
                </div>

                <div class="mt-8 grid gap-4 md:grid-cols-2">
                    <a href="{{ route('blog.show', 'how-to-reduce-service-charge-arrears') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">How to reduce service charge arrears</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Practical steps: consistent billing, accurate balances, and statements.</div>
                    </a>
                    <a href="{{ route('blog.show', 'why-automated-service-charge-billing-is-better') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Why automated service charge billing is better</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Consistency, accurate balances, and faster reconciliation.</div>
                    </a>
                    <a href="{{ route('blog.show', 'service-charge-collection-challenges') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Service charge collection challenges</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Fix workflow issues that block collections and follow-up.</div>
                    </a>
                    <a href="{{ route('blog.show', 'best-service-charge-management-system-in-kenya') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Best service charge management system in Kenya</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Decision-stage checklist: billing, payments, statements, and pricing.</div>
                    </a>
                </div>
            </div>
        </section>

        <section class="py-14">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-8 md:p-10">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Service charge pages</div>
                        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">
                            Deep dives for service charge teams
                        </h2>
                        <p class="mt-4 text-base leading-7 text-white/70">
                            Explore dedicated pages on service charge billing software, invoicing systems, arrears management,
                            reconciliation, statements, and automation for estates.
                        </p>
                    </div>
                    <a href="{{ route('service-charge.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                        Browse all pages
                    </a>
                </div>

                <div class="mt-8 grid gap-4 md:grid-cols-2">
                    <a href="{{ route('service-charge.show', 'billing-software') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Service charge billing software</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Recurring billing, bulk invoice generation, due dates, and accurate balances.</div>
                    </a>
                    <a href="{{ route('service-charge.show', 'arrears-management') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Service charge arrears management</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Visibility into outstanding balances, statements, and committee reporting.</div>
                    </a>
                    <a href="{{ route('service-charge.show', 'reconciliation-system') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Service charge reconciliation system</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Attach payments to invoices, keep balances correct, export finance-ready data.</div>
                    </a>
                    <a href="{{ route('service-charge.show', 'statements-software') }}" class="rounded-3xl border border-white/10 bg-slate-950/30 p-6 hover:bg-white/10">
                        <div class="text-sm font-semibold text-white">Service charge statements software</div>
                        <div class="mt-2 text-sm leading-6 text-white/70">Resident statements with billed vs paid and a running balance.</div>
                    </a>
                </div>
            </div>
        </section>

        <section class="py-14">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-5">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Local SEO</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">
                        Kenya & Nairobi pages for high-intent search
                    </h2>
                    <p class="mt-4 text-base leading-7 text-white/70">
                        Dedicated pages with geo-targeted H1s and meta titles for Kenya and Nairobi queries.
                    </p>
                </div>
                <div class="lg:col-span-7">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <a href="{{ route('geo.kenya.show', 'estate-management-system') }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                            <div class="text-sm font-semibold text-white">Estate management system Kenya</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">For estates and gated communities in Kenya.</div>
                        </a>
                        <a href="{{ route('geo.kenya.show', 'service-charge-management') }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                            <div class="text-sm font-semibold text-white">Service charge management Kenya</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Charges, invoicing, collections, arrears, and statements.</div>
                        </a>
                        <a href="{{ route('geo.nairobi.show', 'estate-service-charge-software') }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                            <div class="text-sm font-semibold text-white">Estate service charge software Nairobi</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Billing and reporting workflows for Nairobi estates.</div>
                        </a>
                        <a href="{{ route('geo.nairobi.show', 'property-management-system') }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10">
                            <div class="text-sm font-semibold text-white">Property management system Nairobi</div>
                            <div class="mt-2 text-sm leading-6 text-white/70">Residents, billing, payments, and reporting in one system.</div>
                        </a>
                    </div>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('geo.kenya.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                            Browse Kenya pages
                        </a>
                        <a href="{{ route('geo.nairobi.index') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                            Browse Nairobi pages
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="reports" class="py-14">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-5">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Reporting</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Make decisions with reporting you can defend.</h2>
                    <p class="mt-4 text-base leading-7 text-white/70">
                        Reports built for committees, boards, and auditors. Track billed vs paid, outstanding balances, and trends over time.
                    </p>
                </div>
                <div class="lg:col-span-7">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Monthly invoices</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">See issuance trends and totals to forecast cash flow.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Monthly payments</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Track collections and compare methods over time.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Resident statements</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">One place to compare billed vs paid with running balances.</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="font-semibold text-white">Snapshot exports</div>
                            <p class="mt-2 text-sm leading-6 text-white/70">Create board-ready snapshots for any period.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="pricing" class="py-14">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Pricing</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Plans for small estates to large property firms.</h2>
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

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('compare.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10">
                    Pricing & comparison pages
                </a>
                <a href="{{ route('compare.show', 'best-estate-management-system-kenya') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                    Best estate management system in Kenya
                </a>
                <a href="{{ route('compare.show', 'best-service-charge-software') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white/70 hover:text-white">
                    Best service charge software
                </a>
            </div>
        </section>

        <section class="py-14">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-8 md:p-10">
                <div class="grid gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">Proof</div>
                        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Built for teams that take collections seriously.</h2>
                        <p class="mt-4 text-base leading-7 text-white/70">A premium workflow for billing and finance, without the enterprise bloat.</p>
                    </div>
                    <div class="lg:col-span-7">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <p class="text-sm leading-6 text-white/75">“We reduced arrears quickly because invoices and balances stayed consistent.”</p>
                                <div class="mt-4 text-xs font-semibold text-white/85">Finance Lead, Residential Estate</div>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <p class="text-sm leading-6 text-white/75">“Reports are board-ready. No more manual spreadsheets before meetings.”</p>
                                <div class="mt-4 text-xs font-semibold text-white/85">Estate Manager, Gated Community</div>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <p class="text-sm leading-6 text-white/75">“Service charge setup is clean and billing is repeatable every month.”</p>
                                <div class="mt-4 text-xs font-semibold text-white/85">Admin, Property Firm</div>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-5">
                                <p class="text-sm leading-6 text-white/75">“Our team uses one system across estates, with clear roles.”</p>
                                <div class="mt-4 text-xs font-semibold text-white/85">Operations, Management Company</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-14">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <div class="text-xs font-semibold uppercase tracking-[0.18em] text-white/55">FAQ</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white md:text-4xl">Questions from estate committees and finance teams</h2>
                    <p class="mt-4 text-base leading-7 text-white/70">Clear answers before you migrate from spreadsheets.</p>
                </div>
                <div class="lg:col-span-5">
                    <div class="space-y-4">
                        <details class="group rounded-2xl border border-white/10 bg-white/5 p-5">
                            <summary class="cursor-pointer list-none font-semibold text-white">Is this only for apartments?</summary>
                            <p class="mt-2 text-sm leading-6 text-white/70">No—EstateAdmin works for gated communities, estates, and property firms managing any type of residential unit.</p>
                        </details>
                        <details class="group rounded-2xl border border-white/10 bg-white/5 p-5">
                            <summary class="cursor-pointer list-none font-semibold text-white">Can we track partial payments?</summary>
                            <p class="mt-2 text-sm leading-6 text-white/70">Yes. Invoices automatically reflect draft/issued/partial/paid status based on payments recorded.</p>
                        </details>
                        <details class="group rounded-2xl border border-white/10 bg-white/5 p-5">
                            <summary class="cursor-pointer list-none font-semibold text-white">Do we get exports for reporting?</summary>
                            <p class="mt-2 text-sm leading-6 text-white/70">Yes—reports and exports cover invoices, payments, and resident statements for board packs and audits.</p>
                        </details>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <a href="https://wa.me/254725345345?text=Hi%20EstateAdmin%20team" class="fixed bottom-6 right-6 z-50 inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-3 text-sm font-semibold text-white shadow-2xl shadow-emerald-500/20 hover:bg-emerald-400" target="_blank" rel="noopener">
        <span class="grid h-7 w-7 place-items-center rounded-full bg-white/15">
            <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
                <path d="M10 0C4.48 0 0 4.33 0 9.67c0 1.7.45 3.36 1.31 4.85L0 20l5.36-1.27a10.64 10.64 0 0 0 4.64 1.02c5.52 0 10-4.33 10-9.68C20 4.33 15.52 0 10 0zm0 18.15a8.54 8.54 0 0 1-4.1-1.03L3.2 17l.99-2.86A7.48 7.48 0 1 1 17.5 9.6c0 4.36-3.37 7.9-7.5 7.9zm4.15-5.56c-.23-.12-1.38-.74-1.59-.82-.21-.08-.37-.12-.53.12-.16.23-.61.82-.74.99-.13.17-.27.17-.5.06-.23-.12-.97-.35-1.85-1.12-.68-.6-1.14-1.34-1.27-1.57-.13-.23-.01-.35.11-.47.12-.12.23-.24.35-.36.12-.12.16-.23.23-.38.07-.15.04-.28-.02-.4-.06-.12-.53-1.26-.73-1.72-.19-.46-.39-.4-.53-.4-.13 0-.29-.02-.44-.02-.15 0-.4.06-.62.29-.22.23-.84.82-.84 2s.86 2.32.97 2.48c.12.15 1.69 2.55 4.1 3.45.57.22 1.02.35 1.37.45.57.18 1.09.16 1.5.1.46-.07 1.38-.56 1.58-1.1.2-.54.2-1 .14-1.1-.06-.1-.21-.16-.44-.28z"/>
            </svg>
        </span>
        Chat on WhatsApp
    </a>
@endsection
