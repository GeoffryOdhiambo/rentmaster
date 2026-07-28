@extends('layouts.app')

@section('title', 'Onboarding - RentalMaster')
@section('page-breadcrumb', 'Onboarding / Payment')
@section('page-title', 'Record the first contribution')
@section('page-subtitle', 'Once saved, you can access the full dashboard.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Step 4 of 4</h2>
                <p class="muted">Record one payment to complete setup.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('onboarding.payment.store') }}" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));gap:1rem;">
                <label>
                    <span>Member</span>
                    <select name="resident_id" required>
                        @foreach ($residents as $resident)
                            <option value="{{ $resident->id }}" @selected((string) old('resident_id', $residents->first()?->id) === (string) $resident->id)>
                                {{ $resident->name }} @if($resident->plot_number) ({{ $resident->plot_number }}) @endif
                            </option>
                        @endforeach
                    </select>
                    @error('resident_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Contribution / charge</span>
                    <select name="service_charge_id" id="onboardingCharge" required>
                        @foreach ($charges as $charge)
                            <option value="{{ $charge->id }}" data-amount="{{ $charge->amount }}" @selected((string) old('service_charge_id', $charges->first()?->id) === (string) $charge->id)>
                                {{ $charge->name }} (KES {{ number_format((float) $charge->amount, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('service_charge_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));gap:1rem;">
                <label>
                    <span>Amount (KES)</span>
                    <input type="number" name="amount" id="onboardingAmount" value="{{ old('amount') }}" step="0.01" min="0" required>
                    @error('amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Paid on</span>
                    <input type="date" name="paid_on" value="{{ old('paid_on', now()->toDateString()) }}">
                    @error('paid_on') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));gap:1rem;">
                <label>
                    <span>Method (optional)</span>
                    <input type="text" name="method" value="{{ old('method', 'Cash') }}" placeholder="Cash / Bank / M-Pesa">
                    @error('method') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Reference (optional)</span>
                    <input type="text" name="reference" value="{{ old('reference') }}" placeholder="Receipt / M-Pesa code">
                    @error('reference') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <label>
                <span>Notes (optional)</span>
                <textarea name="notes" rows="3" placeholder="Any notes for this payment">{{ old('notes') }}</textarea>
                @error('notes') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:0.5rem;">
                <button class="btn btn-primary" type="submit">Finish setup</button>
                <a class="btn btn-secondary" href="{{ route('onboarding.member') }}">Back</a>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
    <script>
        const chargeSelect = document.getElementById('onboardingCharge');
        const amountInput = document.getElementById('onboardingAmount');

        function syncAmountFromCharge() {
            if (!chargeSelect || !amountInput) return;
            const option = chargeSelect.selectedOptions[0];
            if (!option) return;
            const amount = option.dataset.amount;
            if (!amount) return;
            if (!amountInput.value) {
                amountInput.value = amount;
            }
        }

        chargeSelect?.addEventListener('change', syncAmountFromCharge);
        syncAmountFromCharge();
    </script>
@endpush

