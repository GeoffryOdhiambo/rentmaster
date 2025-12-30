@extends('layouts.app')

@section('title', 'Residents - EstateAdmin')
@section('page-breadcrumb', 'Residents / Register')
@section('page-title', 'Residents register')
@section('page-subtitle', 'Search, filter, and import households in bulk.')

@php
    $count = $residents->count();
    $hasSearch = $search !== '';
    $hasCategoryFilter = !empty($selectedCategoryId);
@endphp

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Resident directory</h2>
                <p class="muted">{{ $count }} record{{ $count === 1 ? '' : 's' }}</p>
            </div>
            <div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('residents.create') }}">+ Add member</a>
                <button class="btn btn-secondary" type="button" id="openImportModal">Import from Excel</button>
            </div>
        </div>

        <form class="search" action="{{ route('residents.index') }}" method="GET" style="display:flex;gap:0.6rem;flex-wrap:wrap;align-items:flex-end;">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Search by name, phone, plot, email"
            >
            <label style="display:grid;gap:0.25rem;">
                <span class="muted" style="font-size:0.85rem;">Category</span>
                <select name="resident_category_id" onchange="this.form.submit()" style="min-width:12rem;">
                    <option value="">All categories</option>
                    <option value="uncategorized" @selected($selectedCategoryId === 'uncategorized')>Uncategorized</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $selectedCategoryId === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('resident_category_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>
            <button class="btn btn-secondary" type="submit">Search</button>
            @if ($hasSearch || $hasCategoryFilter)
                <a href="{{ route('residents.index') }}" class="btn btn-primary" style="background:#0f172a;color:#fff;">Clear</a>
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
                @if ($hasSearch || $hasCategoryFilter)
                    No residents match your filters. Try adjusting the search or category.
                @else
                    No residents have been added yet.
                @endif
            </p>
        @else
            <div class="table-wrapper" style="margin-top:1rem;">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Category</th>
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
                                <td data-label="Plot Number">{{ $resident->plot_number ?? 'N/A' }}</td>
                                <td data-label="Mobile">{{ $resident->mobile_number ?? 'N/A' }}</td>
                                <td data-label="Email">{{ $resident->email ?? 'N/A' }}</td>
                                <td>
                                    @php
                                        $residentPayload = $resident->only(['name', 'plot_number', 'mobile_number', 'email', 'resident_category_id']);
                                    @endphp
                                    <div style="display:flex;gap:0.5rem;justify-content:flex-end;flex-wrap:wrap;">
                                        <a class="btn btn-secondary" href="{{ route('residents.show', $resident) }}">View</a>
                                        <button
                                            type="button"
                                            class="btn btn-secondary edit-resident"
                                            data-action="{{ route('residents.update', $resident) }}"
                                            data-resident='@json($residentPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)'
                                        >
                                            Edit
                                        </button>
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
    <div class="modal" id="editResidentModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <button class="modal-close" type="button" data-close-edit aria-label="Close edit modal">&times;</button>
            <h2 class="modal-title">Edit resident</h2>
            <form method="POST" id="editResidentForm" style="display:grid;gap:0.8rem;">
                @csrf
                @method('PUT')
                <label>
                    <span>Name</span>
                    <input type="text" name="name" required>
                </label>
                <label>
                    <span>Plot number</span>
                    <input type="text" name="plot_number">
                </label>
                <label>
                    <span>Mobile</span>
                    <input type="text" name="mobile_number">
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email">
                </label>
                <label>
                    <span>Category</span>
                    <select name="resident_category_id">
                        <option value="">Uncategorized</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-edit>Cancel</button>
                    <button class="btn btn-primary" type="submit">Save changes</button>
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
        const editModal = document.getElementById('editResidentModal');
        const editForm = document.getElementById('editResidentForm');
        const editCloseButtons = editModal?.querySelectorAll('[data-close-edit]') ?? [];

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

        const field = (form, name) => form?.elements?.namedItem?.(name) ?? form?.querySelector?.(`[name="${name}"]`);

        function openEditModal(button) {
            const data = JSON.parse(button.dataset.resident || '{}');
            editForm.action = button.dataset.action;
            const nameInput = field(editForm, 'name');
            const plotInput = field(editForm, 'plot_number');
            const mobileInput = field(editForm, 'mobile_number');
            const emailInput = field(editForm, 'email');
            const categorySelect = field(editForm, 'resident_category_id');

            if (nameInput) nameInput.value = data.name || '';
            if (plotInput) plotInput.value = data.plot_number || '';
            if (mobileInput) mobileInput.value = data.mobile_number || '';
            if (emailInput) emailInput.value = data.email || '';
            if (categorySelect) categorySelect.value = data.resident_category_id ?? '';
            editModal?.classList.add('open');
            editModal?.setAttribute('aria-hidden', 'false');
        }

        function closeEditModal() {
            editModal?.classList.remove('open');
            editModal?.setAttribute('aria-hidden', 'true');
        }

        document.querySelectorAll('.edit-resident').forEach((button) => {
            button.addEventListener('click', () => openEditModal(button));
        });

        editCloseButtons.forEach((button) => button.addEventListener('click', closeEditModal));
        editModal?.addEventListener('click', (event) => {
            if (event.target === editModal) {
                closeEditModal();
            }
        });

        @if ($errors->has('import_file'))
            openModal();
        @endif
    </script>
@endpush
