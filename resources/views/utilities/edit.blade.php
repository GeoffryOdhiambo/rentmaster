@extends('layouts.app')

@section('title', 'Edit Utility Reading')
@section('page-title', 'Edit Utility Reading')
@section('page-subtitle', 'Update meter reading details')
@section('page-breadcrumb', 'Utilities / Edit')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <form method="POST" action="{{ route('utilities.update', $reading) }}">
        @csrf
        @method('PUT')

        <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Unit <span style="color:#dc2626;">*</span></span>
                <select name="unit_id" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Select Unit —</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ old('unit_id', $reading->unit_id)==$unit->id?'selected':'' }}>{{ $unit->unit_number }} — {{ $unit->property->name ?? '' }}</option>
                    @endforeach
                </select>
                @error('unit_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Utility Type <span style="color:#dc2626;">*</span></span>
                <select name="utility_type" id="utility_type" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="water" {{ old('utility_type', $reading->utility_type)=='water'?'selected':'' }}>Water</option>
                    <option value="electricity" {{ old('utility_type', $reading->utility_type)=='electricity'?'selected':'' }}>Electricity</option>
                    <option value="gas" {{ old('utility_type', $reading->utility_type)=='gas'?'selected':'' }}>Gas</option>
                </select>
                @error('utility_type')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Previous Reading <span style="color:#dc2626;">*</span></span>
                <input type="number" name="previous_reading" id="previous_reading" value="{{ old('previous_reading', $reading->previous_reading) }}" min="0" step="0.01" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('previous_reading')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Current Reading <span style="color:#dc2626;">*</span></span>
                <input type="number" name="current_reading" id="current_reading" value="{{ old('current_reading', $reading->current_reading) }}" min="0" step="0.01" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('current_reading')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Reading Date <span style="color:#dc2626;">*</span></span>
                <input type="date" name="reading_date" value="{{ old('reading_date', $reading->reading_date) }}" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('reading_date')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Rate Per Unit (KES) <span style="color:#dc2626;">*</span></span>
                <input type="number" name="rate_per_unit" id="rate_per_unit" value="{{ old('rate_per_unit', $reading->rate_per_unit) }}" min="0" step="0.01" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('rate_per_unit')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div style="margin-top:1.25rem;background:#f8fafc;border-radius:6px;padding:1.25rem;border:1px solid #e2e8f0;">
            <div style="font-size:0.85rem;font-weight:600;color:#374151;margin-bottom:0.75rem;">Live Calculation</div>
            <div style="display:flex;gap:2rem;">
                <div>
                    <div style="font-size:0.78rem;color:#64748b;margin-bottom:0.2rem;">Consumed Units</div>
                    <div id="calc_consumed" style="font-family:'Sora',sans-serif;font-size:1.4rem;font-weight:700;color:#0f172a;">0</div>
                </div>
                <div>
                    <div style="font-size:0.78rem;color:#64748b;margin-bottom:0.2rem;">Total Amount</div>
                    <div id="calc_amount" style="font-family:'Sora',sans-serif;font-size:1.4rem;font-weight:700;color:#0ea5e9;">KES 0.00</div>
                </div>
            </div>
        </div>

        <div style="margin-top:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Notes</span>
                <textarea name="notes" rows="3" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;resize:vertical;color:#0f172a;">{{ old('notes', $reading->notes) }}</textarea>
                @error('notes')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div class="action-row" style="display:flex;gap:0.75rem;margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn btn-primary">Update Reading</button>
            <a href="{{ route('utilities.show', $reading) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>

<script>
function recalculate() {
    var prev = parseFloat(document.getElementById('previous_reading').value) || 0;
    var curr = parseFloat(document.getElementById('current_reading').value) || 0;
    var rate = parseFloat(document.getElementById('rate_per_unit').value) || 0;
    var consumed = Math.max(0, curr - prev);
    var amount = consumed * rate;
    document.getElementById('calc_consumed').textContent = consumed.toFixed(2);
    document.getElementById('calc_amount').textContent = 'KES ' + amount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}
document.getElementById('previous_reading').addEventListener('input', recalculate);
document.getElementById('current_reading').addEventListener('input', recalculate);
document.getElementById('rate_per_unit').addEventListener('input', recalculate);
recalculate();
</script>

@endsection
