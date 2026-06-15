@extends('layouts.app')

@section('title', 'Residents - EstateAdmin')
@section('page-breadcrumb', 'Residents / Register')
@section('page-title', 'Residents register')
@section('page-subtitle', 'Search, filter, and import households in bulk.')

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
                <p class="resident-directory__kicker">Resident directory</p>
                <h2 class="resident-directory__title">Resident directory</h2>
                <div class="resident-directory__meta">
                    <span class="resident-count">{{ $count }} record{{ $count === 1 ? '' : 's' }}</span>
                    <span class="resident-directory__hint">Search, filter, and manage households with clarity.</span>
                </div>
            </div>
            <div class="resident-directory__actions">
                <a class="btn btn-secondary resident-action-btn" href="{{ route('residents.create') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                    Add member
                </a>
                <button class="btn btn-secondary resident-action-btn" type="button" id="openImportModal">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="M17 8l-5-5-5 5"></path><path d="M12 3v12"></path></svg>
                    Import
                </button>
            </div>
        </div>

        <form class="resident-filters" action="{{ route('residents.index') }}" method="GET">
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
                    placeholder="Search by name, phone, plot, email, or ID"
                    aria-label="Search residents"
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
                <span>Unit</span>
                <select name="property_unit_id" data-resident-unit-filter onchange="this.form.submit()">
                    <option value="">All units</option>
                    @foreach (($units ?? collect()) as $unit)
                        <option
                            value="{{ $unit->id }}"
                            data-property-id="{{ $unit->property_id }}"
                            @selected((string) $selectedUnitId === (string) $unit->id)
                        >
                            {{ $unit->property?->name }} - {{ $unit->unit_number }}
                        </option>
                    @endforeach
                </select>
                @error('property_unit_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            @if ($hasSearch || $hasCategoryFilter || $hasPropertyFilter || $hasUnitFilter)
                <a href="{{ route('residents.index') }}" class="btn btn-primary resident-clear">Clear</a>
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
                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Property</th>
                            <th>Unit</th>
                            <th>Plot Number</th>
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
                                </td>
                                <td data-label="Category">
                                    @if ($resident->category)
                                        <span class="status-pill" style="background:#eef2ff;color:#312e81;">{{ $resident->category->name }}</span>
                                    @else
                                        <span class="muted">Uncategorized</span>
                                    @endif
                                </td>
                                <td data-label="Property">{{ $resident->unit?->property?->name ?? 'N/A' }}</td>
                                <td data-label="Unit">{{ $resident->unit?->unit_number ?? 'N/A' }}</td>
                                <td data-label="Plot Number">{{ $resident->plot_number ?? 'N/A' }}</td>
                                <td data-label="Mobile">{{ $resident->mobile_number ?? 'N/A' }}</td>
                                <td data-label="Email">{{ $resident->email ?? 'N/A' }}</td>
                                <td data-label="Actions">
                                    <div class="row-actions resident-actions">
                                        <a class="icon-button" href="{{ route('residents.show', $resident) }}" title="View resident" aria-label="View {{ $resident->name }}">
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
            position: relative;
            overflow: hidden;
            padding: 0;
        }

        .resident-directory {
            border-radius: 26px;
            border: 1px solid #e2e8f0;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            box-shadow: 0 28px 60px rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
        }

        .resident-directory::before {
            content: '';
            position: absolute;
            right: -120px;
            top: -140px;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle at 30% 30%, rgba(14, 165, 233, 0.2), transparent 70%);
            pointer-events: none;
        }

        .resident-directory::after {
            content: '';
            position: absolute;
            left: -160px;
            bottom: -180px;
            width: 360px;
            height: 360px;
            background: radial-gradient(circle at 70% 40%, rgba(16, 185, 129, 0.18), transparent 70%);
            pointer-events: none;
        }

        .resident-directory__header {
            padding: 1.8rem 1.8rem 1.2rem;
            position: relative;
            z-index: 1;
        }

        .resident-directory__kicker {
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            font-size: 0.75rem;
            color: #0f172a;
            opacity: 0.5;
        }

        .resident-directory__title {
            margin: 0.3rem 0 0.4rem;
            font-size: clamp(1.5rem, 2.4vw, 2.1rem);
        }

        .resident-directory__meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            align-items: center;
        }

        .resident-count {
            background: #0f172a;
            color: #fff;
            padding: 0.3rem 0.85rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .resident-directory__hint {
            color: #475569;
            font-size: 0.95rem;
        }

        .resident-directory__actions {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .resident-action-btn {
            border-radius: 999px;
            box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.08);
        }

        .resident-filters {
            margin: 0 1.8rem 1.2rem;
            display: grid;
            grid-template-columns: minmax(200px, 1.6fr) minmax(160px, 0.8fr) auto auto;
            gap: 0.8rem;
            align-items: end;
            position: relative;
            z-index: 1;
        }

        .resident-search {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.2rem 0.6rem;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            background: #fff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        }

        .resident-search__icon {
            width: 20px;
            height: 20px;
            color: #64748b;
            display: inline-flex;
        }

        .resident-search__icon svg {
            width: 20px;
            height: 20px;
        }

        .resident-search input {
            border: none;
            padding: 0.6rem 0.4rem;
            outline: none;
            width: 100%;
            font-size: 0.95rem;
            background: transparent;
        }

        .resident-filter {
            display: grid;
            gap: 0.35rem;
            font-size: 0.9rem;
            color: #475569;
        }

        .resident-filter select {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 0.6rem 0.8rem;
            font-weight: 600;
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
            margin: 0 1.2rem 1.4rem;
            background: #fff;
            border-radius: 18px;
            padding: 0.6rem 0.8rem;
            border: 1px solid #e2e8f0;
            position: relative;
            z-index: 1;
        }

        .resident-table table {
            margin-top: 0.4rem;
        }

        .resident-table thead {
            background: transparent;
        }

        .resident-table th {
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            color: #64748b;
        }

        .resident-table tbody tr {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .resident-table tbody tr:hover {
            background: #f8fafc;
            box-shadow: inset 0 0 0 1px rgba(14, 165, 233, 0.15);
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

            .resident-directory__header,
            .resident-filters,
            .resident-table {
                margin-left: 1.2rem;
                margin-right: 1.2rem;
            }
        }

        @media (max-width: 640px) {
            .resident-directory__header {
                padding: 1.4rem;
            }

            .resident-count {
                width: fit-content;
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
