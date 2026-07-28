@extends('layouts.app')

@section('title', 'System options - RentalMaster')
@section('page-breadcrumb', 'Admin / System options')
@section('page-title', 'System options')
@section('page-subtitle', 'Manage the global site name, primary logo, and favicon.')

@section('content')
    <section class="panel">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Brand identity</h2>
                <p class="muted">These details are shown on every workspace sidebar and browser tab.</p>
            </div>
        </div>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('system.options.update') }}" enctype="multipart/form-data" style="margin-top:1rem;display:grid;gap:1rem;">
            @csrf
            <label>
                <span>Site name</span>
                <input type="text" name="site_name" value="{{ old('site_name', $settings->site_name) }}" required>
                @error('site_name')
                    <span class="muted" style="color:#dc2626;">{{ $message }}</span>
                @enderror
            </label>

            <div class="grid">
                <div>
                    <label>
                        <span>Logo (PNG/SVG, max 2 MB)</span>
                        <input type="file" name="logo" accept=".png,.svg,.jpg,.jpeg">
                    </label>
                    @error('logo')
                        <span class="muted" style="color:#dc2626;">{{ $message }}</span>
                    @enderror
                    @if ($settings->logo_url)
                        <div style="margin-top:0.8rem;">
                            <p class="muted" style="margin-bottom:0.2rem;">Current logo preview</p>
                            <img src="{{ $settings->logo_url }}" alt="Current logo" style="max-width:200px;height:auto;border:1px solid #e2e8f0;border-radius:6px;padding:0.5rem;background:#fff;">
                        </div>
                    @endif
                </div>
                <div>
                    <label>
                        <span>Favicon (PNG/ICO, max 1 MB)</span>
                        <input type="file" name="favicon" accept=".png,.ico">
                    </label>
                    @error('favicon')
                        <span class="muted" style="color:#dc2626;">{{ $message }}</span>
                    @enderror
                    @if ($settings->favicon_url)
                        <div style="margin-top:0.8rem;display:flex;align-items:center;gap:0.8rem;">
                            <p class="muted" style="margin:0;">Current favicon</p>
                            <img src="{{ $settings->favicon_url }}" alt="Favicon" style="width:32px;height:32px;border-radius:6px;border:1px solid #e2e8f0;">
                        </div>
                    @endif
                </div>
            </div>

            <p class="muted">Logos are stored securely and will override the default "RentalMaster" text logo.</p>

            <div class="modal-actions" style="justify-content:flex-start;">
                <button class="btn btn-primary" type="submit">Save changes</button>
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </section>
@endsection
