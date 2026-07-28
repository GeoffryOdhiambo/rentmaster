@extends('layouts.app')

@section('title', ($pageLabel ?? 'Residents') . ' - RentalMaster')
@section('page-breadcrumb', ($pageLabel ?? 'Residents') . ' / Register')
@section('page-title', ($pageLabel ?? 'Residents') . ' register')
@section('page-subtitle', 'Search, filter, and manage ' . strtolower($pageLabel ?? 'residents') . '.')

@php
    $count = $residents->count();
    $hasSearch = $search !== '';
    $hasCategoryFilter = !empty($selectedCategoryId);
    $hasPropertyFilter = !empty($selectedPropertyId);
    $hasUnitFilter = !empty($selectedUnitId);
@endphp

@section('content')
    <section class="card resident-directory residents-page">
        <div class="resident-directory__header card-header">
            <div>
                <p class="resident-directory__kicker">{{ $pageLabel ?? 'Resident' }} directory</p>
                <h2 class="resident-directory__title">{{ $pageLabel ?? 'Resident' }} directory</h2>
                <div class="resident-directory__meta">
                    <span class="resident-count">{{ $count }} record{{ $count === 1 ? '' : 's' }}</span>
                    <span class="resident-directory__hint">Search, filter, and manage {{ strtolower($pageLabel ?? 'residents') }}.</span>
                </div>
            </div>
            <div class="resident-directory__actions">
                <a class="btn btn-secondary resident-action-btn" href="{{ route('residents.create', ($personType ?? null) ? ['person_type' => $personType] : []) }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                    Add member
                </a>
                <button class="btn btn-secondary resident-action-btn" type="button" id="openImportModal">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="M17 8l-5-5-5 5"></path><path d="M12 3v12"></path></svg>
                    Import
                </button>
            </div>
        </div>

        @if(($unlinkedResidentsCount ?? 0) > 0)
        <div style="margin:0.75rem 0 0;padding:0.85rem 1.1rem;border-radius:6px;background:#fffbeb;border-left:4px solid #f59e0b;display:flex;gap:0.75rem;align-items:flex-start;">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            <div style="font-size:0.83rem;color:#92400e;">
                <strong>{{ $unlinkedResidentsCount }} {{ $unlinkedResidentsCount === 1 ? 'resident has' : 'residents have' }} no unit or active lease assigned.</strong>
                They will still receive any service charge invoices that have no property filter.
                Use the search or filter below to find them, then assign them to a unit or create a lease.
            </div>
        </div>
        @endif

        @php
            $isResidentView = ($personType ?? null) === 'resident' || ($managementMode ?? 'hybrid') === 'estate';
            $isTenantView   = ($personType ?? null) === 'tenant'   || ($managementMode ?? 'hybrid') === 'rental';
            $unitFilterLabel     = $isResidentView ? 'Plot' : 'Unit';
            $unitFilterAllLabel  = $isResidentView ? 'All plots' : 'All units';
            $searchPlaceholder   = $isTenantView
                ? 'Search by name, phone, unit, email, or ID'
                : 'Search by name, phone, plot, email, or ID';
            $clearUrl = route('residents.index', ($personType ?? null) ? ['person_type' => $personType] : []);
        @endphp
        <form class="resident-filters" action="{{ route('residents.index') }}" method="GET">
            @if($personType ?? null)
                <input type="hidden" name="person_type" value="{{ $personType }}">
            @endif
            <div class="resident-search">
                <span class="resident-search__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" role="img" focusable="false">
                        <path d="M15.5 14h-.79l-.28-.27a6 6 0 1 0-.71.71l.27.28v.79L20 20.5 21.5 19l-6-5zM10 15a5 5 0 1 1 0-10 5 5 0 0 1 0 10z" fill="currentColor"/>
                    </svg>
                </span>
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="{{ $searchPlaceholder }}"
                    aria-label="Search {{ strtolower($pageLabel ?? 'residents') }}"
                >
            </div>

            <label class="resident-filter">
                <span>Category</span>
                <select name="resident_category_id" onchange="this.form.submit()">
                    <option value="">All categories</option>
                    <option value="uncategorized" @selected($selectedCategoryId === 'uncategorized')>Uncategorized</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $selectedCategoryId === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('resident_category_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <button class="btn btn-secondary resident-search__button" type="submit">Search</button>

            <label class="resident-filter">
                <span>Property</span>
                <select name="property_id" data-resident-property-filter>
                    <option value="">All properties</option>
                    @foreach (($properties ?? collect()) as $property)
                        <option value="{{ $property->id }}" @selected((string) $selectedPropertyId === (string) $property->id)>{{ $property->name }}</option>
                    @endforeach
                </select>
                @error('property_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <label class="resident-filter">
                <span>{{ $unitFilterLabel }}</span>
                <select name="property_unit_id" data-resident-unit-filter onchange="this.form.submit()">
                    <option value="">{{ $unitFilterAllLabel }}</option>
                    @foreach (($units ?? collect()) as $unit)
                        <option
                            value="{{ $unit->id }}"
                            data-property-id="{{ $unit->property_id }}"
                            @selected((string) $selectedUnitId === (string) $unit->id)
                        >
                            {{ $unit->property?->name }} — {{ $unit->unit_number }}
                        </option>
                    @endforeach
                </select>
                @error('property_unit_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            @if ($hasSearch || $hasCategoryFilter || $hasPropertyFilter || $hasUnitFilter)
                <a href="{{ $clearUrl }}" class="btn btn-primary resident-clear">Clear</a>
            @endif
        </form>

        @if (session('status'))
            <div class="alert" style="margin-top:1rem;">{{ session('status') }}</div>
        @endif

        @error('import_file')
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                {{ $message }}
            </div>
        @enderror

        @if ($residents->isEmpty())
            <p class="empty-state" style="margin-top:1rem;">
                @if ($hasSearch || $hasCategoryFilter || $hasPropertyFilter || $hasUnitFilter)
                    No residents match your filters. Try adjusting the search, category, property, or unit.
                @else
                    No residents have been added yet.
                @endif
            </p>
        @else
            <div class="table-wrapper resident-table">
                <table>
                    <thead>
                        @php
                            $isTenantView   = ($personType ?? null) === 'tenant'   || ($managementMode ?? 'hybrid') === 'rental';
                            $isResidentView = ($personType ?? null) === 'resident'  || ($managementMode ?? 'hybrid') === 'estate';
                            $showUnit = ! $isResidentView;
                            $showPlot = ! $isTenantView;
                        @endphp
                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Property</th>
                            @if($showUnit) <th>Unit</th> @endif
                            @if($showPlot) <th>Plot No.</th> @endif
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($residents as $resident)
                            <tr>
                                <td data-label="No.">{{ $loop->iteration }}</td>
                                <td data-label="Name">
                                    <a href="{{ route('residents.show', $resident) }}" style="text-decoration:none;color:#0f172a;font-weight:600;">
                                        {{ $resident->name }}
                                    </a>
                                    @if(($resident->status ?? 'active') === 'blacklisted')
                                        <span style="background:#fee2e2;color:#991b1b;padding:0.1rem 0.4rem;border-radius:999px;font-size:0.65rem;font-weight:700;margin-left:0.3rem;">BLACKLISTED</span>
                                    @elseif(($resident->status ?? 'active') === 'vacated')
                                        <span style="background:#f1f5f9;color:#475569;padding:0.1rem 0.4rem;border-radius:999px;font-size:0.65rem;font-weight:700;margin-left:0.3rem;">VACATED</span>
                                    @endif
                                </td>
                                <td data-label="Category">
                                    @if ($resident->category)
                                        <span class="status-pill" style="background:#eef2ff;color:#312e81;">{{ $resident->category->name }}</span>
                                    @else
                                        <span class="muted">Uncategorized</span>
                                    @endif
                                </td>
                                <td data-label="Property">{{ $resident->unit?->property?->name ?? '—' }}</td>
                                @if($showUnit)
                                    <td data-label="Unit">{{ $resident->unit?->unit_number ?? '—' }}</td>
                                @endif
                                @if($showPlot)
                                    <td data-label="Plot No.">{{ $resident->plot_number ?? '—' }}</td>
                                @endif
                                <td data-label="Mobile">{{ $resident->mobile_number ?? '—' }}</td>
                                <td data-label="Email">{{ $resident->email ?? '—' }}</td>
                                <td data-label="Actions">
                                    <div class="row-actions resident-actions">
                                        <a class="icon-button" href="{{ route('residents.show', $resident) }}" title="View" aria-label="View {{ $resident->name }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('styles')
    <style>
        .residents-page {
            padding: 0;
            overflow: hidden;
        }

        .resident-directory {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #fff;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }

        .resident-directory__header {
            padding: 1.25rem 1.5rem 1rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .resident-directory__kicker {
            margin: 0;
            font-size: 0.7rem;
            font-weight: 500;
            color: #94a3b8;
            letter-spacing: 0.04em;
        }

        .resident-directory__title {
            margin: 0.15rem 0 0.5rem;
            font-size: clamp(1rem, 1.15vw, 1.2rem);
            font-weight: 700;
        }

        .resident-directory__meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            align-items: center;
        }

        .resident-count {
            background: #0f172a;
            color: #fff;
            padding: 0.2rem 0.7rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .resident-directory__hint {
            color: #94a3b8;
            font-size: 0.82rem;
        }

        .resident-directory__actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .resident-action-btn {
            border-radius: 6px;
        }

        .resident-filters {
            padding: 1rem 1.5rem;
            display: grid;
            grid-template-columns: minmax(200px, 1.6fr) minmax(160px, 0.8fr) auto auto;
            gap: 0.75rem;
            align-items: end;
            border-bottom: 1px solid #f1f5f9;
        }

        .resident-search {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0 0.75rem;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            background: #fff;
        }

        .resident-search__icon {
            width: 16px;
            height: 16px;
            color: #94a3b8;
            display: inline-flex;
            flex-shrink: 0;
        }

        .resident-search__icon svg {
            width: 16px;
            height: 16px;
        }

        .resident-search input {
            border: none;
            padding: 0.6rem 0.25rem;
            outline: none;
            width: 100%;
            font-size: 0.875rem;
            background: transparent;
        }

        .resident-filter {
            display: grid;
            gap: 0.3rem;
            font-size: 0.82rem;
            font-weight: 500;
            color: #64748b;
        }

        .resident-filter select {
            background: #fff;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            padding: 0.55rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #0f172a;
        }

        .resident-search__button,
        .resident-clear {
            justify-self: start;
            align-self: end;
        }

        .resident-clear {
            background: #0f172a;
            color: #fff;
        }

        .resident-table {
            margin: 0;
            padding: 0 1.5rem 1.25rem;
        }

        .resident-table table {
            margin-top: 0.25rem;
        }

        .resident-table thead {
            background: transparent;
        }

        .resident-table th {
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            color: #94a3b8;
            font-weight: 600;
        }

        .resident-table tbody tr:hover {
            background: #f8fafc;
        }

        .resident-table th:last-child,
        .resident-table td:last-child {
            text-align: right;
        }

        .resident-actions {
            display: flex;
            justify-content: flex-end;
        }

        @media (max-width: 1024px) {
            .resident-filters {
                grid-template-columns: 1fr;
                align-items: stretch;
            }

            .resident-search__button,
            .resident-clear {
                width: 100%;
            }
        }
    </style>
@endpush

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

        (() => {
            const propertyFilter = document.querySelector('[data-resident-property-filter]');
            const unitFilter = document.querySelector('[data-resident-unit-filter]');

            if (!propertyFilter || !unitFilter) return;

            const syncUnitFilter = () => {
                const propertyId = propertyFilter.value;
                let selectedOptionIsVisible = true;

                Array.from(unitFilter.options).forEach((option) => {
                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }

                    const isVisible = propertyId === '' || option.dataset.propertyId === propertyId;
                    option.hidden = !isVisible;
                    if (option.selected && !isVisible) selectedOptionIsVisible = false;
                });

                if (!selectedOptionIsVisible) {
                    unitFilter.value = '';
                }
            };

            syncUnitFilter();
            propertyFilter.addEventListener('change', () => {
                syncUnitFilter();
                propertyFilter.form?.submit();
            });
        })();
    </script>
@endpush
