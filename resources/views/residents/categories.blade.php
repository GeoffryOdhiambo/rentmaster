@extends('layouts.app')

@section('title', 'Resident categories - RentalMaster')
@section('page-breadcrumb', 'Residents / Categories')
@section('page-title', 'Resident categories')
@section('page-subtitle', 'Group households for reporting, billing, or notices.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Charge groups</h2>
                <p class="muted">Organize residents by status, location, or ownership.</p>
            </div>
        </div>
        <div class="grid" style="margin-top:1.5rem;">
            <div class="panel">
                <form method="POST" action="{{ route('resident-categories.store') }}" style="display:grid;gap:1rem;">
                    @csrf
                    <label>
                        <span>Name</span>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                        @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Description</span>
                        <textarea name="description" placeholder="Optional short note">{{ old('description') }}</textarea>
                        @error('description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Color tag</span>
                        <input type="text" name="color" value="{{ old('color') }}" placeholder="#10b981 or blue">
                        @error('color') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <button class="btn btn-primary" type="submit">Create category</button>
                </form>
            </div>
            <div class="panel">
                <h3 style="margin-top:0;">Existing categories</h3>
                @if (session('status'))
                    <div class="alert">{{ session('status') }}</div>
                @endif
                @if ($categories->isEmpty())
                    <p class="muted">No categories yet. Create your first one to get started.</p>
                @else
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Color</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td data-label="Name">{{ $category->name }}</td>
                                        <td data-label="Description">{{ $category->description ?? '—' }}</td>
                                        <td data-label="Color">
                                            @if ($category->color)
                                                <span class="status-pill" style="background: {{ $category->color }}20; color: {{ $category->color }};">
                                                    {{ $category->color }}
                                                </span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td data-label="Actions" style="text-align:right;">
                                            @php
                                                $categoryPayload = $category->only(['id', 'name', 'description', 'color']);
                                            @endphp
                                            <button
                                                type="button"
                                                class="icon-button edit-category"
                                                data-action="{{ route('resident-categories.update', $category) }}"
                                                data-category='@json($categoryPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)'
                                                title="Edit category"
                                                aria-label="Edit {{ $category->name }}"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection

@push('modals')
    <div class="modal" id="editCategoryModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="editCategoryTitle">
            <button class="modal-close" type="button" data-close-edit-category aria-label="Close edit modal">&times;</button>
            <h2 class="modal-title" id="editCategoryTitle">Edit category</h2>
            <form method="POST" id="editCategoryForm" style="display:grid;gap:0.8rem;">
                @csrf
                @method('PUT')
                <input type="hidden" name="category_id" value="{{ old('category_id', '') }}">
                <label>
                    <span>Name</span>
                    <input type="text" name="edit_name" value="{{ old('edit_name', '') }}" required>
                    @error('edit_name', 'editCategory') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Description</span>
                    <textarea name="edit_description" placeholder="Optional short note">{{ old('edit_description', '') }}</textarea>
                    @error('edit_description', 'editCategory') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Color tag</span>
                    <input type="text" name="edit_color" value="{{ old('edit_color', '') }}" placeholder="#10b981 or blue">
                    @error('edit_color', 'editCategory') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-edit-category>Cancel</button>
                    <button class="btn btn-primary" type="submit">Save changes</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const editCategoryModal = document.getElementById('editCategoryModal');
        const editCategoryForm = document.getElementById('editCategoryForm');
        const closeEditCategoryButtons = editCategoryModal?.querySelectorAll('[data-close-edit-category]') ?? [];
        const editCategoryActionTemplate = @json(route('resident-categories.update', ['category' => '__CATEGORY__']));

        const field = (form, name) => form?.elements?.namedItem?.(name) ?? form?.querySelector?.(`[name="${name}"]`);

        function openEditCategoryModal(button) {
            const data = JSON.parse(button.dataset.category || '{}');
            editCategoryForm.action = button.dataset.action;

            const idInput = field(editCategoryForm, 'category_id');
            const nameInput = field(editCategoryForm, 'edit_name');
            const descriptionInput = field(editCategoryForm, 'edit_description');
            const colorInput = field(editCategoryForm, 'edit_color');

            if (idInput) idInput.value = data.id ?? '';
            if (nameInput) nameInput.value = data.name || '';
            if (descriptionInput) descriptionInput.value = data.description || '';
            if (colorInput) colorInput.value = data.color || '';

            editCategoryModal?.classList.add('open');
            editCategoryModal?.setAttribute('aria-hidden', 'false');
        }

        function closeEditCategoryModal() {
            editCategoryModal?.classList.remove('open');
            editCategoryModal?.setAttribute('aria-hidden', 'true');
        }

        document.querySelectorAll('.edit-category').forEach((button) => {
            button.addEventListener('click', () => openEditCategoryModal(button));
        });

        closeEditCategoryButtons.forEach((button) => button.addEventListener('click', closeEditCategoryModal));
        editCategoryModal?.addEventListener('click', (event) => {
            if (event.target === editCategoryModal) {
                closeEditCategoryModal();
            }
        });

        @if ($errors->hasBag('editCategory'))
            const categoryId = field(editCategoryForm, 'category_id')?.value;
            if (categoryId) {
                editCategoryForm.action = editCategoryActionTemplate.replace('__CATEGORY__', categoryId);
            }
            editCategoryModal?.classList.add('open');
            editCategoryModal?.setAttribute('aria-hidden', 'false');
        @endif
    </script>
@endpush
