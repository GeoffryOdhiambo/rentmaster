@extends('layouts.app')

@section('title', 'Buyer Details')
@section('page-title', 'Buyer Details')
@section('page-subtitle', 'View buyer / lead information')
@section('page-breadcrumb', 'Sales / Buyers / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('sales.buyers.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('sales.buyers.edit', $buyer) }}" class="btn btn-primary">Edit Buyer</a>
    <form method="POST" action="{{ route('sales.buyers.destroy', $buyer) }}" style="display:inline;" onsubmit="return confirm('Delete this buyer?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete</button>
    </form>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;margin-bottom:1.5rem;">
    <div style="margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.3rem;">{{ $buyer->name }}</h2>
        <div style="color:#64748b;font-size:0.9rem;text-transform:capitalize;">{{ ucfirst($buyer->type) }}@if($buyer->company_name) · {{ $buyer->company_name }}@endif</div>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:200px;font-size:0.9rem;">Phone</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $buyer->phone ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Email</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $buyer->email ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">ID Number</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $buyer->id_number ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Source</td>
                <td style="padding:0.85rem 0;color:#0f172a;text-transform:capitalize;">{{ ucwords(str_replace('_',' ',$buyer->source ?? '')) ?: '—' }}</td>
            </tr>
            <tr>
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Notes</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $buyer->notes ?? '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>

@if(isset($buyer->siteVisits) && $buyer->siteVisits->count() > 0)
<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.5rem;margin-bottom:1.5rem;">
    <h3 style="font-family:'Sora',sans-serif;font-size:1rem;font-weight:600;color:#0f172a;margin:0 0 1rem;">Site Visits</h3>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f8fafc;">
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Listing</th>
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Date</th>
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buyer->siteVisits as $visit)
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:0.7rem 0.75rem;color:#334155;">{{ $visit->listing->title ?? '—' }}</td>
                <td style="padding:0.7rem 0.75rem;color:#334155;font-size:0.88rem;">{{ $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('d M Y H:i') : '—' }}</td>
                <td style="padding:0.7rem 0.75rem;color:#334155;text-transform:capitalize;">{{ $visit->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endif

@if(isset($buyer->salesAgreements) && $buyer->salesAgreements->count() > 0)
<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.5rem;">
    <h3 style="font-family:'Sora',sans-serif;font-size:1rem;font-weight:600;color:#0f172a;margin:0 0 1rem;">Sales Agreements</h3>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f8fafc;">
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Listing</th>
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Amount</th>
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buyer->salesAgreements as $agreement)
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:0.7rem 0.75rem;color:#334155;">{{ $agreement->listing->title ?? '—' }}</td>
                <td style="padding:0.7rem 0.75rem;color:#334155;">KES {{ number_format($agreement->amount ?? 0, 2) }}</td>
                <td style="padding:0.7rem 0.75rem;color:#334155;font-size:0.88rem;">{{ $agreement->created_at ? $agreement->created_at->format('d M Y') : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endif

@endsection
