@extends('layouts.app')

@section('title', 'Onboarding - RentalMaster')
@section('page-breadcrumb', 'Onboarding / Charges')
@section('page-title', 'Create your first service charge')
@section('page-subtitle', 'This is the contribution members pay (e.g. maintenance).')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Step 2 of 4</h2>
                <p class="muted">You can add more charges later.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('onboarding.service-charge.store') }}" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));gap:1rem;">
                <label>
                    <span>Name</span>
                    <input type="text" name="name" value="{{ old('name', 'Service charge') }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Amount (KES)</span>
                    <input type="number" name="amount" value="{{ old('amount') }}" step="0.01" min="0" required>
                    @error('amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));gap:1rem;">
                <label>
                    <span>Frequency</span>
                    <select name="frequency" required>
                        @foreach (\App\Models\ServiceCharge::FREQUENCY_OPTIONS as $key => $label)
                            <option value="{{ $key }}" @selected(old('frequency', 'monthly') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('frequency') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Next due date</span>
                    <input type="date" name="next_due_date" value="{{ old('next_due_date', now()->toDateString()) }}" required>
                    @error('next_due_date') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <label>
                <span>Description (optional)</span>
                <textarea name="description" rows="3" placeholder="e.g. Maintenance, security, waste">{{ old('description') }}</textarea>
                @error('description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:0.5rem;">
                <button class="btn btn-primary" type="submit">Continue</button>
                <a class="btn btn-secondary" href="{{ route('onboarding.start') }}">Back</a>
            </div>
        </form>
    </section>
@endsection

