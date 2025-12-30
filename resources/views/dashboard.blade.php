@extends('layouts.app')

@section('title', 'EstateAdmin - Dashboard')
@section('page-breadcrumb', 'Home / Dashboard')
@section('page-title', ($currentBusiness->name ?? 'Estate') . ' overview')
@section('page-subtitle', 'Stay ahead of occupancy, inflows, and open balances.')

@section('topbar')
    <form class="topbar-search" action="{{ route('residents.index') }}" method="GET" role="search">
        <input
            type="search"
            name="search"
            placeholder="Search residents by name, phone, email, or plot…"
            aria-label="Search residents"
        >
        <button class="btn btn-secondary" type="submit">Search</button>
    </form>
@endsection

@section('hero')
    <section class="hero">
        <div>
            <p class="eyebrow">MTD view ({{ now()->startOfMonth()->format('M d') }} - {{ now()->format('M d') }})</p>
            <h2 style="margin:0;font-size:2rem;">{{ $currentBusiness->name ?? 'Estate' }} overview</h2>
            <p>Use quick actions to nudge collections or onboard a new resident.</p>
            <div class="hero-tags">
                <span class="tag">Occupancy {{ $stats['occupancyRate'] }}%</span>
                <span class="tag">{{ $stats['residents'] }} units</span>
                <span class="tag">{{ $stats['charges'] }} charges</span>
            </div>
        </div>
        <div class="hero-actions" style="display:grid;gap:1rem;">
            <div style="background:rgba(15,23,42,0.15);padding:1rem;border-radius:18px;">
                <p class="eyebrow" style="color:#d1fae5;">Portfolio pulse</p>
                <h3 style="margin:0;font-size:1.8rem;">KES {{ number_format($stats['collections'], 2) }}</h3>
                <p style="margin:0.3rem 0 1rem;color:#e2e8f0;">Net inflow - Healthy</p>
                <div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
                    <a href="{{ route('payments.index') }}" class="btn btn-secondary">Record payment</a>
                    <a href="{{ route('invoices.create') }}" class="btn btn-primary">Issue invoice</a>
                </div>
            </div>
            <div style="display:grid;gap:0.6rem;">
                <a class="btn btn-secondary" href="{{ route('residents.create') }}">+ Add resident</a>
                <button class="btn btn-secondary" type="button" id="openImportModal">Import from Excel</button>
                <a class="btn btn-secondary" href="{{ route('residents.index') }}">Open directory</a>
            </div>
        </div>
    </section>
@endsection

@section('content')
    <section class="kpi-grid">
        <article class="kpi-card">
            <div class="kpi-note">Collections (MTD)</div>
            <strong>KES {{ number_format($stats['collections'], 2) }}</strong>
            <span class="tag" style="background:#e0f2fe;color:#0369a1;">Inflow</span>
        </article>
        <article class="kpi-card">
            <div class="kpi-note">Arrears outstanding</div>
            <strong>KES {{ number_format(max($stats['arrears'], 0), 2) }}</strong>
            <span class="tag" style="background:#fee2e2;color:#b91c1c;">Follow up</span>
        </article>
        <article class="kpi-card">
            <div class="kpi-note">Net flow</div>
            <strong>KES {{ number_format($stats['netFlow'], 2) }}</strong>
            <span class="tag" style="background:#dcfce7;color:#15803d;">{{ $stats['netFlow'] >= 0 ? 'Positive' : 'Negative' }}</span>
        </article>
        <article class="kpi-card">
            <div class="kpi-note">Occupied units</div>
            <strong>{{ $stats['occupied'] }}</strong>
            <span class="tag" style="background:#fef9c3;color:#a16207;">Vacant {{ $stats['vacant'] }}</span>
        </article>
    </section>

    <section class="insights-grid">
        <div class="panel">
            <div class="card-header" style="padding:0;">
                <div>
                    <h3 style="margin:0;">Occupancy & capacity</h3>
                    <p class="muted">Monitor filled units and keep a pulse on vacancies.</p>
                </div>
                <span class="tag" style="background:#f1f5f9;color:#475569;">{{ $stats['occupancyRate'] }}% occupied</span>
            </div>
            <div class="progress-bar">
                <span style="display:block;height:10px;width: {{ $stats['occupancyRate'] }}%;background: linear-gradient(90deg,#34d399,#10b981);"></span>
            </div>
            <p class="muted" style="display:flex;gap:1rem;flex-wrap:wrap;">
                <span>Total units {{ $stats['residents'] }}</span>
                <span>Occupied {{ $stats['occupied'] }}</span>
                <span>Vacant {{ $stats['vacant'] }}</span>
            </p>
        </div>
        <div class="panel">
            <div class="card-header" style="padding:0;">
                <div>
                    <h3 style="margin:0;">Collections vs arrears</h3>
                    <p class="muted">Progress toward clearing outstanding balances.</p>
                </div>
                <span class="tag" style="background:#f1f5f9;color:#475569;">Live</span>
            </div>
            <p style="font-weight:600;">Collections</p>
            <p style="margin-top:-0.3rem;">KES {{ number_format($stats['collections'], 2) }}</p>
            <p style="font-weight:600;">Arrears</p>
            <p style="margin-top:-0.3rem;">KES {{ number_format(max($stats['arrears'], 0), 2) }}</p>
        </div>
    </section>
@endsection

@push('modals')
    <div class="modal" id="importModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="importTitle">
            <button class="modal-close" type="button" data-close-modal aria-label="Close import modal">&times;</button>
            <h2 class="modal-title" id="importTitle">Import residents</h2>
            <p class="muted" style="margin-bottom:1.5rem;">Upload .xlsx, .xls, or .csv files that use headers such as Name, Plot Number, Mobile No., Email, and Receipt No.</p>
            <form method="POST" action="{{ route('residents.import') }}" enctype="multipart/form-data">
                @csrf
                <label class="field" style="display:grid;gap:0.3rem;margin-bottom:1rem;">
                    <span>Excel file</span>
                    <input type="file" name="import_file" accept=".xlsx,.xls,.csv" required>
                </label>
                <label class="checkbox" style="display:flex;gap:0.5rem;align-items:center;">
                    <input type="checkbox" name="clear_existing" value="1" {{ old('clear_existing') ? 'checked' : '' }}>
                    Replace existing residents before importing
                </label>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-modal>Cancel</button>
                    <button class="btn btn-primary" type="submit">Upload</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const modal = document.getElementById('importModal');
        const openBtn = document.getElementById('openImportModal');
        const closeButtons = modal?.querySelectorAll('[data-close-modal]') ?? [];

        function openModal() {
            modal?.classList.add('open');
            modal?.setAttribute('aria-hidden', 'false');
        }

        function closeModal() {
            modal?.classList.remove('open');
            modal?.setAttribute('aria-hidden', 'true');
        }

        openBtn?.addEventListener('click', openModal);
        closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));
        modal?.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        @if ($errors->has('import_file'))
            openModal();
        @endif
    </script>
@endpush
