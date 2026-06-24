@extends('layouts.app')
@section('title', 'Edit Agreement')
@section('page-breadcrumb', 'Real Estate / Agreements')
@section('page-title', 'Edit Agreement')

@section('content')
<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.5rem;max-width:720px;">
    <form method="POST" action="{{ route('sales.agreements.update', $agreement) }}">
        @csrf @method('PUT')
        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:0.75rem 1rem;border-radius:6px;margin-bottom:1rem;">
                <ul style="margin:0;padding-left:1.25rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <div class="grid" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Listing
                <select name="listing_id" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.6rem 0.75rem;font-size:0.875rem;">
                    <option value="">— None —</option>
                    @foreach($listings as $l)<option value="{{ $l->id }}" {{ old('listing_id',$agreement->listing_id)==$l->id?'selected':'' }}>{{ $l->title }}</option>@endforeach
                </select>
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Buyer
                <select name="buyer_id" required style="border:1px solid #e2e8f0;border-radius:6px;padding:0.6rem 0.75rem;font-size:0.875rem;">
                    <option value="">— Select buyer —</option>
                    @foreach($buyers as $b)<option value="{{ $b->id }}" {{ old('buyer_id',$agreement->buyer_id)==$b->id?'selected':'' }}>{{ $b->name }}</option>@endforeach
                </select>
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Agreed Price (KES)
                <input type="number" name="agreed_price" id="agPrice" value="{{ old('agreed_price',$agreement->agreed_price) }}" step="0.01" min="0" required style="border:1px solid #e2e8f0;border-radius:6px;padding:0.6rem 0.75rem;font-size:0.875rem;" oninput="calcComm()">
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Commission Rate (%)
                <input type="number" name="commission_rate" id="commRate" value="{{ old('commission_rate',$agreement->commission_rate) }}" step="0.01" min="0" max="100" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.6rem 0.75rem;font-size:0.875rem;" oninput="calcComm()">
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Commission Amount (KES)
                <input type="text" id="commAmount" readonly value="{{ number_format($agreement->commission_amount,2) }}" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.6rem 0.75rem;font-size:0.875rem;background:#f8fafc;color:#64748b;">
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Status
                <select name="status" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.6rem 0.75rem;font-size:0.875rem;">
                    @foreach(['draft','signed','completed','cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status',$agreement->status)==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Agreement Date
                <input type="date" name="agreement_date" value="{{ old('agreement_date', $agreement->agreement_date) }}" required style="border:1px solid #e2e8f0;border-radius:6px;padding:0.6rem 0.75rem;font-size:0.875rem;">
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Completion Date
                <input type="date" name="completion_date" value="{{ old('completion_date', $agreement->completion_date) }}" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.6rem 0.75rem;font-size:0.875rem;">
            </label>
        </div>
        <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;margin-top:1rem;">
            Notes
            <textarea name="notes" rows="3" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.6rem 0.75rem;font-size:0.875rem;resize:vertical;">{{ old('notes', $agreement->notes) }}</textarea>
        </label>
        <div style="display:flex;gap:0.75rem;margin-top:1.5rem;">
            <button type="submit" class="btn btn-primary" style="background:#0f172a;color:#fff;border:none;padding:0.625rem 1.25rem;border-radius:6px;font-size:0.875rem;font-weight:600;cursor:pointer;">Update Agreement</button>
            <a href="{{ route('sales.agreements.show', $agreement) }}" class="btn btn-secondary" style="background:#f1f5f9;color:#374151;padding:0.625rem 1.25rem;border-radius:6px;font-size:0.875rem;font-weight:600;text-decoration:none;">Cancel</a>
        </div>
    </form>
</section>
<script>
function calcComm() {
    const price = parseFloat(document.getElementById('agPrice')?.value) || 0;
    const rate = parseFloat(document.getElementById('commRate')?.value) || 0;
    document.getElementById('commAmount').value = (price * rate / 100).toLocaleString('en-KE', {minimumFractionDigits:2, maximumFractionDigits:2});
}
</script>
@endsection
