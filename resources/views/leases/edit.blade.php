@extends('layouts.app')

@section('title', 'Edit Lease - EstateAdmin')
@section('page-title', 'Edit Lease')
@section('page-subtitle', 'Update lease agreement details.')
@section('page-breadcrumb', 'Leases / Edit')

@section('content')

@if(session('status'))
    <div class="alert">{{ session('status') }}</div>
@endif

@php
    $currentProperty = $lease->unit?->property;
    $currentType     = old('_property_type_ui', $currentProperty?->property_type ?? 'block');
    $currentPropId   = old('_property_id_ui', $currentProperty?->id ?? '');
    $isEstate        = $currentType === 'estate';
@endphp

<section class="card">
    <div class="card-header">
        <div>
            <h2 style="margin:0;">Edit lease — {{ $lease->unit?->unit_number ?? '—' }}</h2>
            <p class="muted">{{ $currentProperty?->name ?? 'No property' }} &bull; {{ $lease->resident?->name ?? '—' }}</p>
        </div>
        <div style="display:flex;gap:0.5rem;">
            <a href="{{ route('leases.show', $lease) }}" class="btn btn-secondary">View lease</a>
            <a href="{{ route('leases.index') }}" class="btn btn-secondary">Back to leases</a>
        </div>
    </div>

    <form method="POST" action="{{ route('leases.update', $lease) }}" style="display:grid;gap:1.25rem;margin-top:1.25rem;">
        @csrf
        @method('PUT')

        {{-- Property type cards --}}
        <div>
            <span style="display:block;font-size:0.72rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.6rem;">Property type</span>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                <label style="cursor:pointer;">
                    <input type="radio" name="_property_type_ui" value="block" class="lease-type-radio" style="display:none;" {{ $currentType === 'block' ? 'checked' : '' }}>
                    <div class="lease-type-card {{ $currentType === 'block' ? 'selected' : '' }}">
                        <div style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.3rem;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                            <strong style="font-size:0.85rem;">Rental Block / Apartment</strong>
                        </div>
                        <p style="margin:0;font-size:0.75rem;color:#64748b;line-height:1.4;">Units &bull; Tenant</p>
                    </div>
                </label>
                <label style="cursor:pointer;">
                    <input type="radio" name="_property_type_ui" value="estate" class="lease-type-radio" style="display:none;" {{ $currentType === 'estate' ? 'checked' : '' }}>
                    <div class="lease-type-card {{ $currentType === 'estate' ? 'selected' : '' }}">
                        <div style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.3rem;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            <strong style="font-size:0.85rem;">Gated Estate / Subdivision</strong>
                        </div>
                        <p style="margin:0;font-size:0.75rem;color:#64748b;line-height:1.4;">Plots &bull; Resident</p>
                    </div>
                </label>
            </div>
        </div>

        {{-- Property + unit cascade --}}
        <div style="border-top:1px solid #f1f5f9;padding-top:1.1rem;">
            <span style="display:block;font-size:0.72rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.75rem;">Property, <span id="unit-plot-label">{{ $isEstate ? 'plot' : 'unit' }}</span> &amp; person</span>
            <div class="grid">
                <label>
                    <span>Property</span>
                    <select id="lease-property-select" name="_property_id_ui">
                        <option value="">— Select property —</option>
                        @foreach($properties as $property)
                            @if($property->property_type === $currentType)
                                <option value="{{ $property->id }}" data-type="{{ $property->property_type }}"
                                    {{ (string)$property->id === (string)$currentPropId ? 'selected' : '' }}>
                                    {{ $property->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </label>

                <label>
                    <span id="unit-select-label">{{ $isEstate ? 'Plot' : 'Unit' }} <span style="color:#dc2626;">*</span></span>
                    <select id="lease-unit-select" name="unit_id">
                        {{-- Pre-populated by JS on load --}}
                        @if($lease->unit)
                            <option value="{{ $lease->unit->id }}" selected>{{ $lease->unit->unit_number }} — current</option>
                        @else
                            <option value="">— Select property first —</option>
                        @endif
                    </select>
                    @error('unit_id')<span class="muted" style="color:#b91c1c;">{{ $message }}</span>@enderror
                </label>

                {{-- Person field with + button --}}
                <div>
                    <input type="hidden" name="resident_mode" id="resident-mode" value="{{ old('resident_mode','existing') }}">
                    <input type="hidden" name="new_resident_name"      id="h-name"   value="{{ old('new_resident_name') }}">
                    <input type="hidden" name="new_resident_phone"     id="h-phone"  value="{{ old('new_resident_phone') }}">
                    <input type="hidden" name="new_resident_email"     id="h-email"  value="{{ old('new_resident_email') }}">
                    <input type="hidden" name="new_resident_id_number" id="h-idnum"  value="{{ old('new_resident_id_number') }}">
                    <input type="hidden" name="new_resident_move_in"   id="h-movein" value="{{ old('new_resident_move_in') }}">

                    <span id="person-label" style="display:block;font-size:0.875rem;font-weight:500;color:#374151;margin-bottom:0.35rem;">{{ $isEstate ? 'Resident' : 'Tenant' }} <span style="color:#dc2626;">*</span></span>
                    <div style="display:flex;gap:0.5rem;align-items:center;">
                        <select name="resident_id" id="resident-select" style="flex:1;" required>
                            <option value="">— Select person —</option>
                            @foreach($residents as $r)
                                <option value="{{ $r->id }}" {{ old('resident_id', $lease->resident_id)==$r->id?'selected':'' }}>{{ $r->name }}</option>
                            @endforeach
                            @if(old('resident_mode')==='new' && old('new_resident_name'))
                                <option value="__new__" selected>{{ old('new_resident_name') }} (new)</option>
                            @endif
                        </select>
                        <button type="button" onclick="openResidentModal()" class="add-inline-btn" title="Add new person">+</button>
                    </div>
                    @error('resident_id')<span class="muted" style="color:#b91c1c;">{{ $message }}</span>@enderror
                    @error('new_resident_name')<span class="muted" style="color:#b91c1c;">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- Lease terms --}}
        <div style="border-top:1px solid #f1f5f9;padding-top:1.1rem;">
            <span style="display:block;font-size:0.72rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.75rem;">Lease terms</span>
            <div class="grid">
                <label>
                    <span>Start Date <span style="color:#dc2626;">*</span></span>
                    <input type="date" name="start_date" value="{{ old('start_date', $lease->start_date?->format('Y-m-d')) }}" required>
                    @error('start_date')<span class="muted" style="color:#b91c1c;">{{ $message }}</span>@enderror
                </label>
                <label>
                    <span>End Date <span style="color:#dc2626;">*</span></span>
                    <input type="date" name="end_date" value="{{ old('end_date', $lease->end_date?->format('Y-m-d')) }}" required>
                    @error('end_date')<span class="muted" style="color:#b91c1c;">{{ $message }}</span>@enderror
                </label>
                <label>
                    <span id="rent-label">{{ $isEstate ? 'Monthly Service Charge (KES)' : 'Monthly Rent (KES)' }} <span style="color:#dc2626;">*</span></span>
                    <input type="number" id="rent-amount-input" name="rent_amount" value="{{ old('rent_amount', $lease->rent_amount) }}" min="0" step="0.01" required>
                    @error('rent_amount')<span class="muted" style="color:#b91c1c;">{{ $message }}</span>@enderror
                </label>
                <label>
                    <span>Security Deposit (KES)</span>
                    <input type="number" name="deposit_amount" value="{{ old('deposit_amount', $lease->deposit_amount) }}" min="0" step="0.01">
                </label>
                <label>
                    <span>Renewal Notice (days)</span>
                    <input type="number" name="renewal_notice_days" value="{{ old('renewal_notice_days', $lease->renewal_notice_days ?? 30) }}" min="0">
                </label>
                <label>
                    <span>Status</span>
                    <select name="status">
                        <option value="active"     {{ old('status', $lease->status)==='active'     ?'selected':'' }}>Active</option>
                        <option value="expired"    {{ old('status', $lease->status)==='expired'    ?'selected':'' }}>Expired</option>
                        <option value="terminated" {{ old('status', $lease->status)==='terminated' ?'selected':'' }}>Terminated</option>
                        <option value="renewed"    {{ old('status', $lease->status)==='renewed'    ?'selected':'' }}>Renewed</option>
                    </select>
                </label>
                <label style="display:flex;flex-direction:row;align-items:center;gap:0.6rem;padding-top:1.4rem;">
                    <input type="checkbox" name="deposit_paid" value="1" {{ old('deposit_paid', $lease->deposit_paid)?'checked':'' }} style="width:15px;height:15px;accent-color:#0ea5e9;">
                    <span>Deposit collected</span>
                </label>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1rem;">
                <label>
                    <span>Terms &amp; Conditions</span>
                    <textarea name="terms" rows="3">{{ old('terms', $lease->terms) }}</textarea>
                </label>
                <label>
                    <span>Notes</span>
                    <textarea name="notes" rows="3">{{ old('notes', $lease->notes) }}</textarea>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('leases.show', $lease) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary" id="lease-submit-btn">Save changes</button>
        </div>
    </form>
</section>

@endsection

@push('styles')
<style>
    .lease-type-card {
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.85rem 1rem;
        background: #fff;
        transition: border-color 0.15s, background 0.15s;
    }
    .lease-type-card:hover  { border-color: #94a3b8; background: #f8fafc; }
    .lease-type-card.selected { border-color: #0ea5e9; background: #f0f9ff; }
    .lease-type-card.selected strong { color: #0284c7; }
    .lease-type-card.selected svg { stroke: #0284c7; }

    .add-inline-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border: 1.5px solid #10b981;
        border-radius: 6px;
        background: #f0fdf4;
        color: #10b981;
        font-size: 1.2rem;
        font-weight: 700;
        line-height: 1;
        cursor: pointer;
        transition: background 0.12s, color 0.12s;
    }
    .add-inline-btn:hover { background: #10b981; color: #fff; }

    .resident-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15,23,42,0.45);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }
    .resident-modal-backdrop.open { display: flex; }
    .resident-modal {
        background: #fff;
        border-radius: 12px;
        width: min(480px, 95vw);
        box-shadow: 0 20px 60px rgba(0,0,0,0.18);
        overflow: hidden;
    }
    .resident-modal__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .resident-modal__body  { padding: 1.25rem; display: grid; gap: 0.75rem; }
    .resident-modal__footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        padding: 1rem 1.25rem;
        border-top: 1px solid #f1f5f9;
    }
</style>
@endpush

{{-- Add new person modal --}}
<div class="resident-modal-backdrop" id="resident-modal-backdrop" onclick="backdropClose(event)">
    <div class="resident-modal" role="dialog" aria-modal="true">
        <div class="resident-modal__header">
            <h3 id="modal-title" style="margin:0;font-size:0.95rem;font-weight:700;color:#0f172a;">Add new tenant</h3>
            <button type="button" onclick="closeResidentModal()" style="background:none;border:none;cursor:pointer;color:#94a3b8;font-size:1.3rem;line-height:1;padding:0.1rem 0.3rem;" aria-label="Close">&times;</button>
        </div>
        <div class="resident-modal__body">
            <label>
                <span>Full name <span style="color:#dc2626;">*</span></span>
                <input type="text" id="modal-name" placeholder="e.g. John Kamau" autocomplete="off">
                <span id="modal-name-error" style="display:none;font-size:0.78rem;color:#b91c1c;margin-top:0.2rem;">Name is required.</span>
            </label>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <label>
                    <span>Phone number</span>
                    <input type="text" id="modal-phone" placeholder="e.g. 0712345678">
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" id="modal-email" placeholder="optional">
                </label>
                <label>
                    <span>ID / Passport No.</span>
                    <input type="text" id="modal-idnum" placeholder="optional">
                </label>
                <label>
                    <span>Move-in date</span>
                    <input type="date" id="modal-movein">
                </label>
            </div>
        </div>
        <div class="resident-modal__footer">
            <button type="button" onclick="closeResidentModal()" class="btn btn-secondary">Cancel</button>
            <button type="button" onclick="confirmNewResident()" class="btn btn-primary">Add person</button>
        </div>
    </div>
</div>


@push('scripts')
<script>
const allProperties  = @json($propertiesJson);

const currentUnitId  = {{ $lease->unit_id ?? 'null' }};
const typeRadios     = document.querySelectorAll('.lease-type-radio');
const propertySelect = document.getElementById('lease-property-select');
const unitSelect     = document.getElementById('lease-unit-select');
const personLabel    = document.getElementById('person-label');
const unitPlotLabel  = document.getElementById('unit-plot-label');
const unitSelectLabel= document.getElementById('unit-select-label');
const rentLabel      = document.getElementById('rent-label');

const STATUS_LABELS = { vacant:'✓ Vacant', occupied:'● Occupied', reserved:'◦ Reserved', maintenance:'⚠ Maintenance' };

function selectedType() { return document.querySelector('.lease-type-radio:checked')?.value ?? 'block'; }

function updateTypeLabels() {
    const isEstate = selectedType() === 'estate';
    personLabel.innerHTML     = (isEstate ? 'Resident' : 'Tenant') + ' <span style="color:#dc2626;">*</span>';
    unitPlotLabel.textContent = isEstate ? 'plot' : 'unit';
    unitSelectLabel.innerHTML = (isEstate ? 'Plot' : 'Unit') + ' <span style="color:#dc2626;">*</span>';
    rentLabel.innerHTML       = (isEstate ? 'Monthly Service Charge (KES)' : 'Monthly Rent (KES)') + ' <span style="color:#dc2626;">*</span>';
    populateProperties();
}

function populateProperties() {
    const type    = selectedType();
    const current = propertySelect.value;
    propertySelect.innerHTML = '<option value="">— Select property —</option>';
    allProperties.filter(p => p.type === type).forEach(p => {
        const opt = document.createElement('option');
        opt.value = p.id;
        opt.textContent = p.name;
        if (String(p.id) === String(current)) opt.selected = true;
        propertySelect.appendChild(opt);
    });
    populateUnits();
}

function populateUnits() {
    const propertyId = propertySelect.value;
    const isEstate   = selectedType() === 'estate';
    const property   = allProperties.find(p => String(p.id) === String(propertyId));
    unitSelect.innerHTML = '';

    if (!property) {
        unitSelect.innerHTML = '<option value="">— Select property first —</option>';
        return;
    }

    const ph = document.createElement('option');
    ph.value = '';
    ph.textContent = isEstate ? '— Choose a plot —' : '— Choose a unit —';
    unitSelect.appendChild(ph);

    const sorted = [...property.units].sort((a, b) => {
        if (a.leased && !b.leased) return 1;
        if (!a.leased && b.leased) return -1;
        if (a.status === 'vacant' && b.status !== 'vacant') return -1;
        if (a.status !== 'vacant' && b.status === 'vacant') return 1;
        return a.number.localeCompare(b.number, undefined, { numeric: true });
    });

    sorted.forEach(u => {
        const opt = document.createElement('option');
        opt.value = u.id;
        opt.dataset.rent = u.rent;

        if (u.leased) {
            opt.textContent = `${u.number}  —  Leased`;
            opt.disabled    = true;
            opt.style.color = '#cbd5e1';
        } else {
            const statusTxt = STATUS_LABELS[u.status] ?? u.status;
            opt.textContent = `${u.number}  —  ${statusTxt}  (KES ${u.rent.toLocaleString()}/mo)`;
            if (u.status !== 'vacant') opt.style.color = '#94a3b8';
        }
        if (String(u.id) === String(currentUnitId)) opt.selected = true;
        unitSelect.appendChild(opt);
    });
}

typeRadios.forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.lease-type-card').forEach(c => c.classList.remove('selected'));
        radio.closest('label').querySelector('.lease-type-card').classList.add('selected');
        updateTypeLabels();
    });
});

propertySelect.addEventListener('change', populateUnits);

// --- Add new resident modal ---
const residentModeInput = document.getElementById('resident-mode');
const residentSelect    = document.getElementById('resident-select');
const backdrop          = document.getElementById('resident-modal-backdrop');
const modalTitle        = document.getElementById('modal-title');
const modalName         = document.getElementById('modal-name');
const modalPhone        = document.getElementById('modal-phone');
const modalEmail        = document.getElementById('modal-email');
const modalIdnum        = document.getElementById('modal-idnum');
const modalMovein       = document.getElementById('modal-movein');
const modalNameError    = document.getElementById('modal-name-error');

function openResidentModal() {
    const isEstate = selectedType() === 'estate';
    modalTitle.textContent = isEstate ? 'Add new resident' : 'Add new tenant';
    backdrop.classList.add('open');
    modalName.focus();
}
function closeResidentModal() {
    backdrop.classList.remove('open');
    modalNameError.style.display = 'none';
}
function backdropClose(e) { if (e.target === backdrop) closeResidentModal(); }

function confirmNewResident() {
    const name = modalName.value.trim();
    if (!name) { modalNameError.style.display = ''; modalName.focus(); return; }
    modalNameError.style.display = 'none';
    document.getElementById('h-name').value   = name;
    document.getElementById('h-phone').value  = modalPhone.value.trim();
    document.getElementById('h-email').value  = modalEmail.value.trim();
    document.getElementById('h-idnum').value  = modalIdnum.value.trim();
    document.getElementById('h-movein').value = modalMovein.value;
    residentModeInput.value = 'new';
    let opt = residentSelect.querySelector('option[value="__new__"]');
    if (!opt) { opt = document.createElement('option'); opt.value = '__new__'; residentSelect.appendChild(opt); }
    opt.textContent = name + ' (new)';
    residentSelect.value = '__new__';
    residentSelect.disabled = true;
    closeResidentModal();
}

residentSelect.addEventListener('mousedown', function () {
    if (residentSelect.disabled) {
        residentModeInput.value = 'existing';
        residentSelect.disabled = false;
        ['h-name','h-phone','h-email','h-idnum','h-movein'].forEach(id => document.getElementById(id).value = '');
        const opt = residentSelect.querySelector('option[value="__new__"]');
        if (opt) opt.remove();
    }
});

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeResidentModal(); });

if (residentModeInput.value === 'new' && document.getElementById('h-name').value) {
    const name = document.getElementById('h-name').value;
    let opt = residentSelect.querySelector('option[value="__new__"]');
    if (!opt) { opt = document.createElement('option'); opt.value = '__new__'; residentSelect.appendChild(opt); }
    opt.textContent = name + ' (new)';
    residentSelect.value = '__new__';
    residentSelect.disabled = true;
    modalName.value  = name;
    modalPhone.value = document.getElementById('h-phone').value;
    modalEmail.value = document.getElementById('h-email').value;
    modalIdnum.value = document.getElementById('h-idnum').value;
    modalMovein.value= document.getElementById('h-movein').value;
}

// Init — force-populate units for the already-selected property
populateUnits();
</script>
@endpush
