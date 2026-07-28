@extends('layouts.app')

@section('title', 'Billing - RentalMaster')
@section('page-breadcrumb', 'Billing / Subscription')
@section('page-title', 'Billing')
@section('page-subtitle', 'Manage your plan, invoices, and renewals.')

@section('content')
    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Subscription</p>
                <h2 style="margin:0;">{{ $business->plan?->name ?? 'No plan' }}</h2>
                <p class="muted">
                    Status: <strong>{{ $business->status }}</strong>
                    @if ($business->status === 'trial' && $business->trial_ends_at)
                        &middot; Trial ends {{ $business->trial_ends_at->format('d M Y') }}
                    @endif
                </p>
            </div>
            <div class="tag" style="background:#f1f5f9;color:#0f172a;">
                Units: {{ $currentUnits }} @if($business->maxResidentialUnits()) / {{ $business->maxResidentialUnits() }} @endif
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Plans</p>
                <h3 style="margin:0;">Choose a plan</h3>
                <p class="muted">Upgrade by issuing an invoice, or switch plan immediately if you already have an active subscription.</p>
            </div>
        </div>

        <div class="grid" style="margin-top:1.25rem;gap:1rem;">
            @foreach ($plans as $plan)
                <div class="card" style="padding:1rem;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;">
                        <div>
                            <h4 style="margin:0;">{{ $plan->name }}</h4>
                            <p class="muted" style="margin:0.35rem 0 0;">KES {{ number_format((float) $plan->price_kes, 0) }} / {{ $plan->billing_period }}</p>
                            <p class="muted" style="margin:0.15rem 0 0;">Units: {{ $plan->max_residential_units ?? 'Unlimited' }}</p>
                        </div>
                        @if ($business->plan_id === $plan->id)
                            <span class="tag" style="background:#ecfdf5;color:#047857;">Current</span>
                        @endif
                    </div>

                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:1rem;">
                        <form method="POST" action="{{ route('billing.change-plan') }}">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <button class="btn btn-secondary" type="submit" {{ $business->plan_id === $plan->id ? 'disabled' : '' }}>
                                Switch plan
                            </button>
                        </form>
                        <form method="POST" action="{{ route('billing.issue') }}">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <button class="btn btn-primary" type="submit">
                                Issue invoice
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        @error('plan_id')
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">{{ $message }}</div>
        @enderror
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Invoices</p>
                <h3 style="margin:0;">Subscription invoices</h3>
                <p class="muted">Use STK to settle invoices instantly.</p>
            </div>
        </div>

        @if (! $latestInvoice)
            <p class="muted" style="margin-top:1rem;">No subscription invoices yet.</p>
        @else
            <div class="card" style="padding:1rem;margin-top:1rem;">
                <div style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
                    <div>
                        <strong>{{ $latestInvoice->number }}</strong>
                        <div class="muted">Plan: {{ $latestInvoice->plan?->name }}</div>
                        <div class="muted">Amount: KES {{ number_format((float) $latestInvoice->amount, 2) }} &middot; Balance: KES {{ number_format((float) $latestInvoice->balance, 2) }}</div>
                        <div class="muted">Due: {{ optional($latestInvoice->due_on)->format('d M Y') ?? '-' }}</div>
                    </div>
                    <div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
                        <span class="tag" style="background:#f1f5f9;color:#0f172a;">{{ strtoupper($latestInvoice->status) }}</span>
                        @if ($latestInvoice->status !== 'paid' && (float) $latestInvoice->balance > 0)
                            @if ($latestInvoice->zivo_public_url)
                                <a class="btn btn-secondary" href="{{ $latestInvoice->zivo_public_url }}" target="_blank" rel="noopener">Pay now</a>
                            @endif
                            <button class="btn btn-primary" type="button" id="openSubStkModal" data-action="{{ route('subscription-invoices.stk', $latestInvoice) }}" data-label="Send STK">Pay via STK</button>
                            <button class="btn btn-secondary" type="button" id="openSubLinkModal" data-action="{{ route('subscription-invoices.send-link', $latestInvoice) }}" data-label="Send link">Send payment link</button>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if ($invoices->count() > 1)
            <div class="table-wrapper" style="margin-top:1rem;">
                <table>
                    <thead>
                    <tr>
                        <th>Number</th>
                        <th>Plan</th>
                        <th>Issued</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Balance</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($invoices as $inv)
                        <tr>
                            <td data-label="Number">{{ $inv->number }}</td>
                            <td data-label="Plan">{{ $inv->plan?->name ?? '-' }}</td>
                            <td data-label="Issued">{{ optional($inv->issued_on)->format('d M Y') ?? '-' }}</td>
                            <td data-label="Due">{{ optional($inv->due_on)->format('d M Y') ?? '-' }}</td>
                            <td data-label="Status">{{ strtoupper($inv->status) }}</td>
                            <td data-label="Amount">KES {{ number_format((float) $inv->amount, 2) }}</td>
                            <td data-label="Balance">KES {{ number_format((float) $inv->balance, 2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('modals')
    @if ($latestInvoice)
        <div class="modal" id="subStkModal" aria-hidden="true">
            <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="subStkTitle">
                <button class="modal-close" type="button" data-close-sub-stk aria-label="Close modal">&times;</button>
                <h2 class="modal-title" id="subStkTitle">Pay subscription</h2>
                <p class="muted" style="margin-bottom:1rem;">
                    Invoice <strong>{{ $latestInvoice->number }}</strong> &middot; Amount KES {{ number_format((float) $latestInvoice->balance, 2) }}
                </p>

                @error('stk')
                    <div class="alert" style="border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                        {{ $message }}
                    </div>
                @enderror

                <form method="POST" action="{{ route('subscription-invoices.stk', $latestInvoice) }}" id="subStkForm" style="display:grid;gap:0.8rem;">
                    @csrf
                    <label>
                        <span>Phone number</span>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="2547XXXXXXXX" required>
                        @error('phone') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <div class="modal-actions">
                        <button class="btn btn-secondary" type="button" data-close-sub-stk>Cancel</button>
                        <button class="btn btn-primary" type="submit" id="subStkSubmit">Send STK</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endpush

@push('scripts')
    <script>
        const subStkModal = document.getElementById('subStkModal');
        const subStkForm = document.getElementById('subStkForm');
        const subStkSubmit = document.getElementById('subStkSubmit');
        const openSubStkBtn = document.getElementById('openSubStkModal');
        const openSubLinkBtn = document.getElementById('openSubLinkModal');
        const closeSubStkButtons = subStkModal?.querySelectorAll('[data-close-sub-stk]') ?? [];

        const open = (target) => {
            target?.classList.add('open');
            target?.setAttribute('aria-hidden', 'false');
        };

        const close = (target) => {
            target?.classList.remove('open');
            target?.setAttribute('aria-hidden', 'true');
        };

        const configureAndOpen = (button) => {
            if (subStkForm && button?.dataset.action) {
                subStkForm.action = button.dataset.action;
            }
            if (subStkSubmit && button?.dataset.label) {
                subStkSubmit.textContent = button.dataset.label;
            }
            open(subStkModal);
        };

        openSubStkBtn?.addEventListener('click', () => configureAndOpen(openSubStkBtn));
        openSubLinkBtn?.addEventListener('click', () => configureAndOpen(openSubLinkBtn));
        closeSubStkButtons.forEach((btn) => btn.addEventListener('click', () => close(subStkModal)));

        subStkModal?.addEventListener('click', (event) => {
            if (event.target === subStkModal) close(subStkModal);
        });

        @if ($errors->has('stk') || $errors->has('phone'))
            open(subStkModal);
        @endif
    </script>
@endpush

