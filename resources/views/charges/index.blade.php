@extends('layouts.app')

@section('title', 'Service charges - EstateAdmin')
@section('page-breadcrumb', 'Service charges / Update')
@section('page-title', 'Set your estate fees')
@section('page-subtitle', 'These values appear on sign-up, invoices, and reminders. Keep them in sync with the noticeboard.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Charge library</h2>
                <p class="muted">Existing fees that apply to residents and invoices.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="button" id="openNewCharge">+ Add service charge</button>
                <button class="btn btn-secondary" type="button" id="openModal">Edit defaults</button>
                <a class="btn btn-secondary" href="{{ route('residents.index') }}">&larr; Back to residents</a>
            </div>
        </div>

        @if (session('status'))
            <div style="margin-top:0.75rem;padding:0.85rem 1rem;border-radius:12px;background:#ecfdf5;color:#065f46;border-left:4px solid #34d399;">
                {{ session('status') }}
            </div>
        @endif

        <table style="width:100%;border-collapse:collapse;margin-top:1rem;">
            <thead style="background:#f8fafc;text-transform:uppercase;font-size:0.8rem;letter-spacing:0.05em;color:#94a3b8;">
                <tr>
                    <th style="padding:0.75rem;text-align:left;">Name</th>
                    <th style="padding:0.75rem;text-align:left;">Amount</th>
                    <th style="padding:0.75rem;text-align:left;">Frequency</th>
                    <th style="padding:0.75rem;text-align:left;">Notes</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($charges as $charge)
                    <tr>
                        <td style="padding:0.75rem;border-bottom:1px solid #eef1f6;">{{ $charge->name }}</td>
                        <td style="padding:0.75rem;border-bottom:1px solid #eef1f6;">KES {{ number_format((float) $charge->amount, 2) }}</td>
                        <td style="padding:0.75rem;border-bottom:1px solid #eef1f6;">{{ $charge->frequency ?? '—' }}</td>
                        <td style="padding:0.75rem;border-bottom:1px solid #eef1f6;" class="muted">{{ $charge->description ?? 'No notes yet.' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:1rem;text-align:center;color:#94a3b8;">No charges have been set up yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection

@push('modals')
    <div class="modal" id="modal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <div class="card-header" style="padding:0;margin-bottom:1rem;">
                <h3 style="margin:0;">Update default charges</h3>
                <button type="button" class="btn btn-secondary" data-close-modal>Close</button>
            </div>
            <form method="POST" action="{{ route('charges.update') }}" style="display:grid;gap:1rem;">
                @csrf
                @foreach ($definitions as $code => $definition)
                    @php $charge = $defaultCharges->get($code); @endphp
                    <div class="panel" style="background:#f8fafc;border-radius:14px;border:1px solid #e2e8f0;">
                        <strong>{{ $definition['label'] }}</strong>
                        <label style="margin-top:0.6rem;">
                            <span>Amount (KES)</span>
                            <input type="number" min="0" step="0.01" name="charges[{{ $code }}][amount]" value="{{ old("charges.$code.amount", $charge->amount ?? $definition['amount']) }}">
                            @error("charges.$code.amount") <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span>Frequency</span>
                            <input type="text" name="charges[{{ $code }}][frequency]" value="{{ old("charges.$code.frequency", $charge->frequency ?? $definition['frequency']) }}">
                            @error("charges.$code.frequency") <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span>Description</span>
                            <textarea name="charges[{{ $code }}][description]">{{ old("charges.$code.description", $charge->description ?? $definition['description']) }}</textarea>
                            @error("charges.$code.description") <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                        </label>
                    </div>
                @endforeach
                <div style="text-align:right;">
                    <button class="btn btn-primary" type="submit">Save</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal" id="newChargeModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <div class="card-header" style="padding:0;margin-bottom:1rem;">
                <h3 style="margin:0;">Add custom service charge</h3>
                <button type="button" class="btn btn-secondary" data-close-modal>Close</button>
            </div>
            <form method="POST" action="{{ route('charges.store') }}" style="display:grid;gap:1rem;">
                @csrf
                <label>
                    <span>Name</span>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Internal code (optional)</span>
                    <input type="text" name="code" value="{{ old('code') }}">
                    @error('code') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Amount (KES)</span>
                    <input type="number" min="0" step="0.01" name="amount" value="{{ old('amount') }}" required>
                    @error('amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Frequency</span>
                    <input type="text" name="frequency" value="{{ old('frequency') }}" placeholder="e.g. Monthly">
                    @error('frequency') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Description</span>
                    <textarea name="description" placeholder="Add public guidance or accounting notes">{{ old('description') }}</textarea>
                    @error('description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <div style="text-align:right;">
                    <button class="btn btn-primary" type="submit">Create charge</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const modal = document.getElementById('modal');
        const newChargeModal = document.getElementById('newChargeModal');
        const openModalBtn = document.getElementById('openModal');
        const openNewChargeBtn = document.getElementById('openNewCharge');
        const closeButtons = document.querySelectorAll('[data-close-modal]');

        const open = (target) => target?.classList.add('open');
        const close = (target) => target?.classList.remove('open');

        openModalBtn?.addEventListener('click', () => open(modal));
        openNewChargeBtn?.addEventListener('click', () => open(newChargeModal));

        closeButtons.forEach((btn) => btn.addEventListener('click', () => {
            close(modal);
            close(newChargeModal);
        }));

        [modal, newChargeModal].forEach((panel) => {
            panel?.addEventListener('click', (event) => {
                if (event.target === panel) {
                    close(panel);
                }
            });
        });

        @if ($errors->any())
            @if ($errors->has('name') || $errors->has('amount') || $errors->has('code'))
                open(newChargeModal);
            @else
                open(modal);
            @endif
        @elseif (session('status'))
            open(modal);
        @endif
    </script>
@endpush
