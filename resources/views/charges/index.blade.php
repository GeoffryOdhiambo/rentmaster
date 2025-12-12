@extends('layouts.app')

@section('title', 'Service charges - EstateAdmin')
@section('page-breadcrumb', 'Service charges / Update')
@section('page-title', 'Service charges')
@section('page-subtitle', 'Update the registration, annual renewal, and war chest fees.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Charge configuration</h2>
                <p class="muted">Adjust the resident-facing names, frequencies, and guidance.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('residents.index') }}">Residents</a>
        </div>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('charges.update') }}" style="display:grid;gap:1.25rem;margin-top:1rem;">
            @csrf
            @foreach ($definitions as $code => $definition)
                @php $charge = $charges->get($code); @endphp
                <fieldset style="border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;background:#fafafa;">
                    <legend style="font-weight:600;padding:0 0.5rem;">{{ $definition['label'] }}</legend>
                    <label>
                        <span>Display name</span>
                        <input
                            type="text"
                            name="charges[{{ $code }}][name]"
                            value="{{ old("charges.$code.name", $charge->name ?? $definition['label']) }}"
                            required
                        >
                        @error("charges.$code.name")
                            <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                        @enderror
                    </label>
                    <label>
                        <span>Amount (KES)</span>
                        <input
                            type="number"
                            name="charges[{{ $code }}][amount]"
                            value="{{ old("charges.$code.amount", $charge->amount ?? 0) }}"
                            step="0.01"
                            min="0"
                            required
                        >
                        @error("charges.$code.amount")
                            <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                        @enderror
                    </label>
                    <label>
                        <span>Frequency</span>
                        <input
                            type="text"
                            name="charges[{{ $code }}][frequency]"
                            value="{{ old("charges.$code.frequency", $charge->frequency ?? $definition['frequency']) }}"
                            placeholder="e.g. Monthly, Annually"
                        >
                        @error("charges.$code.frequency")
                            <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                        @enderror
                    </label>
                    <label>
                        <span>Description or notes</span>
                        <textarea
                            name="charges[{{ $code }}][description]"
                            placeholder="Add public instructions or notes for this fee."
                        >{{ old("charges.$code.description", $charge->description ?? null) }}</textarea>
                        @error("charges.$code.description")
                            <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                        @enderror
                    </label>
                </fieldset>
            @endforeach

            <div style="text-align:right;">
                <button class="btn btn-primary" type="submit">Save charges</button>
            </div>
        </form>
    </section>
@endsection
