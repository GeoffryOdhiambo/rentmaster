@extends('layouts.app')

@section('title', 'Edit Buyer')
@section('page-title', 'Edit Buyer')
@section('page-subtitle', 'Update buyer / lead details')
@section('page-breadcrumb', 'Sales / Buyers / Edit')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <form method="POST" action="{{ route('sales.buyers.update', $buyer) }}">
        @csrf
        @method('PUT')

        <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Name <span style="color:#dc2626;">*</span></span>
                <input type="text" name="name" value="{{ old('name', $buyer->name) }}" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('name')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Type <span style="color:#dc2626;">*</span></span>
                <select name="type" id="buyer_type" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="individual" {{ old('type', $buyer->type)=='individual'?'selected':'' }}>Individual</option>
                    <option value="company" {{ old('type', $buyer->type)=='company'?'selected':'' }}>Company</option>
                </select>
                @error('type')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label id="company_name_field" style="display:{{ (old('type', $buyer->type)=='company') ? 'flex' : 'none' }};flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Company Name</span>
                <input type="text" name="company_name" value="{{ old('company_name', $buyer->company_name) }}" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('company_name')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Phone</span>
                <input type="text" name="phone" value="{{ old('phone', $buyer->phone) }}" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('phone')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Email</span>
                <input type="email" name="email" value="{{ old('email', $buyer->email) }}" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('email')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">ID Number</span>
                <input type="text" name="id_number" value="{{ old('id_number', $buyer->id_number) }}" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('id_number')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Source</span>
                <select name="source" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Select Source —</option>
                    <option value="referral" {{ old('source', $buyer->source)=='referral'?'selected':'' }}>Referral</option>
                    <option value="website" {{ old('source', $buyer->source)=='website'?'selected':'' }}>Website</option>
                    <option value="social_media" {{ old('source', $buyer->source)=='social_media'?'selected':'' }}>Social Media</option>
                    <option value="walk_in" {{ old('source', $buyer->source)=='walk_in'?'selected':'' }}>Walk-in</option>
                    <option value="agent" {{ old('source', $buyer->source)=='agent'?'selected':'' }}>Agent</option>
                    <option value="other" {{ old('source', $buyer->source)=='other'?'selected':'' }}>Other</option>
                </select>
                @error('source')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div style="margin-top:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Notes</span>
                <textarea name="notes" rows="3" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;resize:vertical;color:#0f172a;">{{ old('notes', $buyer->notes) }}</textarea>
                @error('notes')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div class="action-row" style="display:flex;gap:0.75rem;margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn btn-primary">Update Buyer</button>
            <a href="{{ route('sales.buyers.show', $buyer) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>

<script>
document.getElementById('buyer_type').addEventListener('change', function() {
    document.getElementById('company_name_field').style.display = this.value === 'company' ? 'flex' : 'none';
});
</script>

@endsection
