@extends('layouts.app')

@section('title', 'Plans - RentalMaster')
@section('page-breadcrumb', 'Admin / Plans')
@section('page-title', 'Manage plans')
@section('page-subtitle', 'Create and update your subscription tiers.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Pricing plans</h2>
                <p class="muted">{{ $plans->count() }} plan{{ $plans->count() === 1 ? '' : 's' }} configured</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="button" id="openNewPlan">+ Add plan</button>
                <a class="btn btn-secondary" href="{{ route('dashboard') }}">Back to dashboard</a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert" style="margin-top:0.75rem;">{{ session('status') }}</div>
        @endif

        <div class="table-wrapper" style="margin-top:1rem;">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Price</th>
                        <th>Units</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($plans as $plan)
                        @php
                            $planPayload = $plan->only(['id', 'name', 'slug', 'price_kes', 'max_residential_units', 'is_active', 'sort_order']);
                        @endphp
                        <tr>
                            <td data-label="Name">{{ $plan->name }}</td>
                            <td data-label="Slug" class="muted">{{ $plan->slug }}</td>
                            <td data-label="Price">KES {{ number_format($plan->price_kes) }} / {{ $plan->billing_period }}</td>
                            <td data-label="Units">
                                @if ($plan->max_residential_units)
                                    Up to {{ number_format($plan->max_residential_units) }}
                                @else
                                    Unlimited
                                @endif
                            </td>
                            <td data-label="Status">
                                @if ($plan->is_active)
                                    <span class="status-pill status-pill--success">Active</span>
                                @else
                                    <span class="status-pill status-pill--warning">Inactive</span>
                                @endif
                            </td>
                            <td data-label="Order">{{ $plan->sort_order }}</td>
                            <td data-label="Actions">
                                <button
                                    type="button"
                                    class="icon-button edit-plan"
                                    data-action="{{ route('system.plans.update', $plan) }}"
                                    data-destroy="{{ route('system.plans.destroy', $plan) }}"
                                    data-plan="{{ e(json_encode($planPayload)) }}"
                                    title="Edit plan"
                                    aria-label="Edit {{ $plan->name }}"
                                >
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">No plans configured yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('modals')
    <div class="modal" id="newPlanModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <div class="card-header" style="padding:0;margin-bottom:1rem;">
                <h3 style="margin:0;">Add pricing plan</h3>
                <button type="button" class="btn btn-secondary" data-close-new>Close</button>
            </div>

            <form method="POST" action="{{ route('system.plans.store') }}" style="display:grid;gap:1rem;">
                @csrf

                <label>
                    <span>Name</span>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span>Slug (optional)</span>
                    <input type="text" name="slug" value="{{ old('slug') }}" placeholder="starter">
                    @error('slug') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span>Price (KES / month)</span>
                    <input type="number" min="0" step="1" name="price_kes" value="{{ old('price_kes') }}" required>
                    @error('price_kes') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span>Max residential units (blank = unlimited)</span>
                    <input type="number" min="1" step="1" name="max_residential_units" value="{{ old('max_residential_units') }}" placeholder="100">
                    @error('max_residential_units') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span>Sort order</span>
                    <input type="number" min="0" step="1" name="sort_order" value="{{ old('sort_order', 0) }}">
                    @error('sort_order') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label style="display:flex;align-items:center;gap:0.6rem;">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                    <span>Active</span>
                </label>
                @error('is_active') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror

                <div style="text-align:right;">
                    <button class="btn btn-primary" type="submit">Create plan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal" id="editPlanModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <div class="card-header" style="padding:0;margin-bottom:1rem;">
                <h3 style="margin:0;">Edit plan</h3>
                <button type="button" class="btn btn-secondary" data-close-edit>Close</button>
            </div>

            <form method="POST" id="editPlanForm" style="display:grid;gap:1rem;">
                @csrf
                @method('PUT')

                <label>
                    <span>Name</span>
                    <input type="text" name="name" required>
                </label>

                <label>
                    <span>Slug</span>
                    <input type="text" name="slug">
                </label>

                <label>
                    <span>Price (KES / month)</span>
                    <input type="number" min="0" step="1" name="price_kes" required>
                </label>

                <label>
                    <span>Max residential units (blank = unlimited)</span>
                    <input type="number" min="1" step="1" name="max_residential_units" placeholder="100">
                </label>

                <label>
                    <span>Sort order</span>
                    <input type="number" min="0" step="1" name="sort_order">
                </label>

                <label style="display:flex;align-items:center;gap:0.6rem;">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1">
                    <span>Active</span>
                </label>

                <div style="text-align:right;">
                    <button class="btn btn-primary" type="submit">Save changes</button>
                </div>
            </form>
            <form method="POST" id="deletePlanForm" onsubmit="return confirm('Delete this plan?');" style="margin-top:0.75rem;display:flex;justify-content:flex-start;">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Delete</button>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const newPlanModal = document.getElementById('newPlanModal');
        const editPlanModal = document.getElementById('editPlanModal');
        const openNewPlanBtn = document.getElementById('openNewPlan');
        const editPlanForm = document.getElementById('editPlanForm');
        const deletePlanForm = document.getElementById('deletePlanForm');

        const open = (target) => target?.classList.add('open');
        const close = (target) => target?.classList.remove('open');

        openNewPlanBtn?.addEventListener('click', () => open(newPlanModal));

        document.querySelectorAll('[data-close-new]').forEach((btn) => {
            btn.addEventListener('click', () => close(newPlanModal));
        });

        document.querySelectorAll('[data-close-edit]').forEach((btn) => {
            btn.addEventListener('click', () => close(editPlanModal));
        });

        newPlanModal?.addEventListener('click', (event) => {
            if (event.target === newPlanModal) {
                close(newPlanModal);
            }
        });

        editPlanModal?.addEventListener('click', (event) => {
            if (event.target === editPlanModal) {
                close(editPlanModal);
            }
        });

        const field = (form, name) => form?.elements?.namedItem?.(name) ?? form?.querySelector?.(`[name="${name}"]`);

        const openEditModal = (button) => {
            if (!button || !editPlanModal || !editPlanForm) return;

            const payload = JSON.parse(button.dataset.plan || '{}');

            editPlanForm.action = button.dataset.action;
            deletePlanForm.action = button.dataset.destroy;

            const nameInput = field(editPlanForm, 'name');
            const slugInput = field(editPlanForm, 'slug');
            const priceInput = field(editPlanForm, 'price_kes');
            const maxUnitsInput = field(editPlanForm, 'max_residential_units');
            const sortOrderInput = field(editPlanForm, 'sort_order');
            const activeInput = field(editPlanForm, 'is_active');

            if (nameInput) nameInput.value = payload.name || '';
            if (slugInput) slugInput.value = payload.slug || '';
            if (priceInput) priceInput.value = payload.price_kes ?? '';
            if (maxUnitsInput) maxUnitsInput.value = payload.max_residential_units ?? '';
            if (sortOrderInput) sortOrderInput.value = payload.sort_order ?? 0;
            if (activeInput) activeInput.checked = !!payload.is_active;

            open(editPlanModal);
        };

        document.querySelectorAll('.edit-plan').forEach((button) => {
            button.addEventListener('click', () => openEditModal(button));
        });

        @if ($errors->any())
            open(newPlanModal);
        @endif
    </script>
@endpush


