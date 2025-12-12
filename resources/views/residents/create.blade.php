@extends('layouts.app')

@section('title', 'Add resident - EstateAdmin')
@section('page-breadcrumb', 'Residents / Add member')
@section('page-title', 'Add resident')
@section('page-subtitle', 'Capture the member details, receipt number, and contact info.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Become a member</h2>
                <p class="muted">Complete the form below to register a household.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('residents.index') }}">Back to register</a>
        </div>

        <form action="{{ route('residents.store') }}" method="POST" style="display:grid;gap:1rem;margin-top:1.5rem;">
            @csrf
            <label>
                <span>Full name *</span>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <div class="grid">
                <label>
                    <span>Plot number / house</span>
                    <input type="text" name="plot_number" value="{{ old('plot_number') }}">
                    @error('plot_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Mobile number</span>
                    <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" placeholder="07...">
                    @error('mobile_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid">
                <label>
                    <span>Email address</span>
                    <input type="email" name="email" value="{{ old('email') }}">
                    @error('email') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Receipt number</span>
                    <input type="text" name="receipt_number" value="{{ old('receipt_number') }}">
                    @error('receipt_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <label>
                <span>Default amount (optional)</span>
                <input type="number" name="amount" step="0.01" min="0" value="{{ old('amount') }}" placeholder="KES 0.00">
                @error('amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <label>
                <span>Resident category</span>
                <select name="resident_category_id">
                    <option value="">Uncategorized</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('resident_category_id') === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <small class="muted">Need a new category? <a href="{{ route('resident-categories.index') }}">Create one</a>.</small>
                @error('resident_category_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <label>
                <span>Notes</span>
                <textarea name="notes" placeholder="Add internal notes if necessary">{{ old('notes') }}</textarea>
                @error('notes') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <div>
                <p style="font-weight:600;margin-bottom:0.5rem;">Linked charges</p>
                <div style="display:grid;gap:0.6rem;">
                    @forelse ($charges as $charge)
                        <div class="panel" style="padding:1rem;border-radius:14px;">
                            <strong>{{ $charge->name }}</strong>
                            <p class="muted" style="margin:0.2rem 0 0;">{{ $charge->frequency }} · KES {{ number_format((float) $charge->amount, 2) }}</p>
                            <p class="muted" style="margin:0.2rem 0 0;">{{ $charge->description }}</p>
                        </div>
                    @empty
                        <p class="muted">No service charges defined yet.</p>
                    @endforelse
                </div>
            </div>

            <div style="display:flex;gap:0.8rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="submit">Save resident</button>
                <a class="btn btn-secondary" href="{{ route('payments.index') }}">Log payment</a>
            </div>
        </form>
    </section>
@endsection
