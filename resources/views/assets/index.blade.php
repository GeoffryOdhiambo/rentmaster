@extends('layouts.app')

@section('title', 'Assets')
@section('page-title', 'Assets')
@section('page-subtitle', 'Manage property assets and equipment')
@section('page-breadcrumb', 'Assets')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;margin-bottom:1.5rem;padding:1.25rem 1.5rem;">
    <form method="GET" action="{{ route('assets.index') }}" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;">
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:180px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Category</span>
            <select name="category" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;">
                <option value="">All Categories</option>
                @foreach(\App\Models\Asset::CATEGORIES ?? ['electrical','plumbing','hvac','security','furniture','vehicle','other'] as $cat)
                    <option value="{{ $cat }}" {{ request('category')==$cat?'selected':'' }}>{{ ucwords(str_replace('_',' ',$cat)) }}</option>
                @endforeach
            </select>
        </label>
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:160px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Condition</span>
            <select name="condition" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;">
                <option value="">All Conditions</option>
                <option value="good" {{ request('condition')=='good'?'selected':'' }}>Good</option>
                <option value="fair" {{ request('condition')=='fair'?'selected':'' }}>Fair</option>
                <option value="poor" {{ request('condition')=='poor'?'selected':'' }}>Poor</option>
                <option value="out_of_service" {{ request('condition')=='out_of_service'?'selected':'' }}>Out of Service</option>
            </select>
        </label>
        <div style="display:flex;gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('assets.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</section>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:600;color:#0f172a;margin:0;">All Assets</h2>
        <a href="{{ route('assets.create') }}" class="btn btn-primary" style="display:flex;align-items:center;gap:0.5rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Asset
        </a>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Name</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Category</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Property</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Condition</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Next Service</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Purchase Cost</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assets as $asset)
                @php
                    $conditionColors = [
                        'good'           => ['bg'=>'#d1fae5','color'=>'#065f46'],
                        'fair'           => ['bg'=>'#fef3c7','color'=>'#92400e'],
                        'poor'           => ['bg'=>'#ffedd5','color'=>'#9a3412'],
                        'out_of_service' => ['bg'=>'#fee2e2','color'=>'#991b1b'],
                    ];
                    $cc = $conditionColors[$asset->condition] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
                    $isOverdue = $asset->next_service_date && \Carbon\Carbon::parse($asset->next_service_date)->isPast();
                @endphp
                <tr style="border-bottom:1px solid #f1f5f9;{{ $isOverdue ? 'background:#fff7ed;' : '' }}">
                    <td data-label="Name" style="padding:0.9rem 1rem;color:#0f172a;font-weight:500;">
                        {{ $asset->name }}
                        @if($isOverdue)
                            <span style="background:#fee2e2;color:#991b1b;font-size:0.72rem;padding:0.15rem 0.5rem;border-radius:999px;margin-left:0.4rem;font-weight:600;">Service Overdue</span>
                        @endif
                    </td>
                    <td data-label="Category" style="padding:0.9rem 1rem;color:#334155;text-transform:capitalize;">{{ ucwords(str_replace('_',' ',$asset->category)) }}</td>
                    <td data-label="Property" style="padding:0.9rem 1rem;color:#334155;">{{ $asset->property->name ?? '—' }}</td>
                    <td data-label="Condition" style="padding:0.9rem 1rem;">
                        <span style="background:{{ $cc['bg'] }};color:{{ $cc['color'] }};padding:0.25rem 0.65rem;border-radius:999px;font-size:0.78rem;font-weight:600;text-transform:capitalize;">{{ str_replace('_',' ',$asset->condition) }}</span>
                    </td>
                    <td data-label="Next Service" style="padding:0.9rem 1rem;color:{{ $isOverdue ? '#dc2626' : '#334155' }};font-weight:{{ $isOverdue ? '600' : 'normal' }};">
                        {{ $asset->next_service_date ? \Carbon\Carbon::parse($asset->next_service_date)->format('d M Y') : '—' }}
                    </td>
                    <td data-label="Purchase Cost" style="padding:0.9rem 1rem;color:#334155;">{{ $asset->purchase_cost ? 'KES '.number_format($asset->purchase_cost,2) : '—' }}</td>
                    <td data-label="Actions" style="padding:0.9rem 1rem;">
                        <div style="display:flex;gap:0.4rem;">
                            <a href="{{ route('assets.show', $asset) }}" class="icon-button" title="View" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </a>
                            <a href="{{ route('assets.edit', $asset) }}" class="icon-button" title="Edit" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                            </a>
                            <form method="POST" action="{{ route('assets.destroy', $asset) }}" style="display:inline;" onsubmit="return confirm('Delete this asset?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-button" title="Delete" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #fecaca;background:#fff;color:#dc2626;cursor:pointer;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4h6v2"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding:2.5rem;text-align:center;color:#64748b;">No assets found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
</section>

@endsection
