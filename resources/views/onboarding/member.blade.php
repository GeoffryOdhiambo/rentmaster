@extends('layouts.app')

@section('title', 'Onboarding - RentalMaster')
@section('page-breadcrumb', 'Onboarding / Member')
@section('page-title', 'Add your first member')
@section('page-subtitle', 'Register one household to start recording payments.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Step 3 of 4</h2>
                <p class="muted">You can import or add more members later.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('onboarding.member.store') }}" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));gap:1rem;">
                <label>
                    <span>Member name</span>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Unit / plot (optional)</span>
                    <input type="text" name="plot_number" value="{{ old('plot_number') }}" placeholder="e.g. E14">
                    @error('plot_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));gap:1rem;">
                <label>
                    <span>Phone (optional)</span>
                    <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" placeholder="e.g. 0712 345 678">
                    @error('mobile_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Alternative phone (optional)</span>
                    <input type="text" name="alternative_phone" value="{{ old('alternative_phone') }}" placeholder="e.g. 0700 123 456">
                    @error('alternative_phone') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Email (optional)</span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="e.g. member@example.com">
                    @error('email') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:0.5rem;">
                <button class="btn btn-primary" type="submit">Continue</button>
                <a class="btn btn-secondary" href="{{ route('onboarding.service-charge') }}">Back</a>
            </div>
        </form>
    </section>
@endsection
