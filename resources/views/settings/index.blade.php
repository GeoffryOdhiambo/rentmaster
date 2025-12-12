@extends('layouts.app')

@section('title', 'Workspace settings - EstateAdmin')
@section('page-breadcrumb', 'Workspace / Settings')
@section('page-title', 'Workspace settings')
@section('page-subtitle', 'Keep your workspace profile and ownership details up to date.')

@section('content')
    @php
        $workspace = $currentBusiness ?? auth()->user()?->business;
        $owner = auth()->user();
        $months = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];
        $currentYear = (int) now()->year;
    @endphp

    @if (session('status'))
        <div class="alert">
            {{ session('status') }}
        </div>
    @endif
    @error('generate_invoices')
        <div class="alert" style="border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
            {{ $message }}
        </div>
    @enderror

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Workspace profile</p>
                <h2 style="margin: 0;">{{ $workspace->name ?? 'Workspace not set' }}</h2>
                <p class="muted">Review the public details that appear on invoices, notices, and invites.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to dashboard</a>
        </div>
        <div class="grid" style="margin-top: 1.5rem;">
            <div>
                <label>
                    Workspace name
                    <input type="text" value="{{ $workspace->name ?? 'Not provided' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Workspace slug
                    <input type="text" value="{{ $workspace->slug ?? 'Not generated yet' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Contact email
                    <input type="text" value="{{ $owner->email ?? 'N/A' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Billing phone
                    <input type="text" value="{{ $owner->phone ?? 'Add a phone when editing profile' }}" disabled>
                </label>
            </div>
        </div>
        <p class="muted" style="margin-top: 1rem;">
            Editing from the UI is coming soon. Reach out to support to update ownership or billing contacts.
        </p>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Ownership</p>
                <h3 style="margin: 0;">Account owner</h3>
                <p class="muted">These credentials have access to every estate inside this workspace.</p>
            </div>
            <span class="status-pill status-pill--success">Primary</span>
        </div>
        <div class="grid" style="margin-top: 1.2rem;">
            <div>
                <label>
                    Admin name
                    <input type="text" value="{{ $owner->name ?? 'Not set' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Admin email
                    <input type="text" value="{{ $owner->email ?? 'N/A' }}" disabled>
                </label>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Billing automation</p>
                <h3 style="margin:0;">Generate monthly invoices</h3>
                <p class="muted">Create invoices for every resident based on a service charge.</p>
            </div>
            <button class="btn btn-primary" type="button" id="openInvoiceModal">
                Generate invoices
            </button>
        </div>
        @if ($serviceCharges->isEmpty())
            <p class="muted" style="margin-top:1rem;">Add a service charge first to enable batch invoicing.</p>
        @else
            <p class="muted" style="margin-top:1rem;">Pick the period and charge in the modal to issue invoices for all residents in this workspace.</p>
        @endif
    </section>

    <section class="panel" style="border-color: #fee2e2; background: #fff7f7;">
        <div class="card-header">
            <div>
                <p class="eyebrow" style="color: #f87171;">Danger zone</p>
                <h3 style="margin: 0;">Close workspace</h3>
                <p class="muted">Temporarily disable resident access while keeping billing data intact.</p>
            </div>
            <button class="btn btn-primary" style="background: #ef4444; border: none;" disabled>Disable workspace</button>
        </div>
        <p class="muted" style="margin-top: 1rem;">
            Contact EstateAdmin support for permanent deletions. This safeguard protects invoice and payment history tied to
            your residents.
        </p>
    </section>
@endsection

@push('modals')
    <div class="modal" id="generateInvoicesModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <button class="modal-close" type="button" data-close-generate aria-label="Close">&times;</button>
            <h2 class="modal-title">Generate invoices</h2>
            <p class="muted" style="margin-bottom:1rem;">Select the target period and the service charge to bill every resident.</p>
            <form method="POST" action="{{ route('invoices.generate') }}" style="display:grid;gap:1rem;">
                @csrf
                <label>
                    <span>Month</span>
                    <select name="month" required>
                        @foreach ($months as $value => $label)
                            <option value="{{ $value }}" @selected((int) old('month', now()->month) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span>Year</span>
                    <select name="year" required>
                        @for ($year = $currentYear - 1; $year <= $currentYear + 1; $year++)
                            <option value="{{ $year }}" @selected((int) old('year', $currentYear) === $year)>{{ $year }}</option>
                        @endfor
                    </select>
                </label>
                <label>
                    <span>Service charge</span>
                    <select name="service_charge_id" required>
                        <option value="">Select charge</option>
                        @foreach ($serviceCharges as $charge)
                        @forelse ($serviceCharges as $charge)
                            <option value="{{ $charge->id }}" @selected((int) old('service_charge_id') === $charge->id)>
                                {{ $charge->name }} (KES {{ number_format((float) $charge->amount, 2) }})
                            </option>
                        @empty
                            <option value="" disabled selected>No service charges available</option>
                        @endforelse
                    </select>
                </label>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-generate>Cancel</button>
                    <button class="btn btn-primary" type="submit" {{ $serviceCharges->isEmpty() ? 'disabled' : '' }}>Generate</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const invoiceModal = document.getElementById('generateInvoicesModal');
        const invoiceOpenBtn = document.getElementById('openInvoiceModal');
        const invoiceCloseBtns = invoiceModal?.querySelectorAll('[data-close-generate]') ?? [];

        const openInvoiceModal = () => {
            invoiceModal?.classList.add('open');
            invoiceModal?.setAttribute('aria-hidden', 'false');
        };

        const closeInvoiceModal = () => {
            invoiceModal?.classList.remove('open');
            invoiceModal?.setAttribute('aria-hidden', 'true');
        };

        invoiceOpenBtn?.addEventListener('click', openInvoiceModal);
        invoiceCloseBtns.forEach((btn) => btn.addEventListener('click', closeInvoiceModal));
        invoiceModal?.addEventListener('click', (event) => {
            if (event.target === invoiceModal) {
                closeInvoiceModal();
            }
        });

        @if ($errors->has('generate_invoices') || $errors->has('year') || $errors->has('month') || $errors->has('service_charge_id'))
            openInvoiceModal();
        @endif
    </script>
@endpush
