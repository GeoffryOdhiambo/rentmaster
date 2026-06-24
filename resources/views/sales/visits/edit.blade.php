@extends('layouts.app')
@section('title', 'Edit Site Visit')
@section('page-breadcrumb', 'Sales / Visits')
@section('page-title', 'Edit Site Visit')

@section('content')
<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;max-width:720px;">
    <form method="POST" action="{{ route('sales.visits.update', $visit) }}">
        @csrf @method('PUT')
        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:0.75rem 1rem;border-radius:6px;margin-bottom:1rem;">
                <ul style="margin:0;padding-left:1.25rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Listing
                <select name="listing_id" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.875rem;">
                    <option value="">— None —</option>
                    @foreach($listings as $l)<option value="{{ $l->id }}" {{ old('listing_id',$visit->listing_id)==$l->id?'selected':'' }}>{{ $l->title }}</option>@endforeach
                </select>
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Buyer
                <select name="buyer_id" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.875rem;">
                    <option value="">— None —</option>
                    @foreach($buyers as $b)<option value="{{ $b->id }}" {{ old('buyer_id',$visit->buyer_id)==$b->id?'selected':'' }}>{{ $b->name }}</option>@endforeach
                </select>
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Visitor Name *
                <input type="text" name="visitor_name" value="{{ old('visitor_name',$visit->visitor_name) }}" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.875rem;">
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Phone
                <input type="text" name="phone" value="{{ old('phone',$visit->phone) }}" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.875rem;">
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Email
                <input type="email" name="email" value="{{ old('email',$visit->email) }}" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.875rem;">
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Visit Date & Time *
                <input type="datetime-local" name="visit_date" value="{{ old('visit_date', $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('Y-m-d\TH:i') : '') }}" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.875rem;">
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Status
                <select name="status" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.875rem;">
                    @foreach(['scheduled','completed','cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status',$visit->status)==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </label>
            <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;">
                Feedback
                <textarea name="feedback" rows="2" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.875rem;resize:vertical;">{{ old('feedback',$visit->feedback) }}</textarea>
            </label>
        </div>
        <label style="display:flex;flex-direction:column;gap:0.3rem;font-size:0.875rem;font-weight:500;color:#374151;margin-top:1rem;">
            Notes
            <textarea name="notes" rows="3" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.875rem;resize:vertical;">{{ old('notes',$visit->notes) }}</textarea>
        </label>
        <div style="display:flex;gap:0.75rem;margin-top:1.5rem;">
            <button type="submit" class="btn btn-primary" style="background:#0f172a;color:#fff;border:none;padding:0.625rem 1.25rem;border-radius:6px;font-size:0.875rem;font-weight:600;cursor:pointer;">Update Visit</button>
            <a href="{{ route('sales.visits.show', $visit) }}" style="background:#f1f5f9;color:#374151;padding:0.625rem 1.25rem;border-radius:6px;font-size:0.875rem;font-weight:600;text-decoration:none;">Cancel</a>
        </div>
    </form>
</section>
@endsection
