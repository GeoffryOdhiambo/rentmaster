@extends('layouts.app')

@section('title', 'Staff Details')
@section('page-title', 'Staff Details')
@section('page-subtitle', 'View staff member information')
@section('page-breadcrumb', 'Staff / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('staff.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('staff.edit', $member) }}" class="btn btn-primary">Edit Staff Member</a>
    <form method="POST" action="{{ route('staff.destroy', $member) }}" style="display:inline;" onsubmit="return confirm('Delete this staff member?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete</button>
    </form>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <div>
            <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.3rem;">{{ $member->name }}</h2>
            <div style="color:#64748b;font-size:0.9rem;">{{ ucwords(str_replace('_',' ',$member->role)) }} · {{ $member->property->name ?? '' }}</div>
        </div>
        <span style="background:{{ $member->status=='active' ? '#d1fae5' : '#fee2e2' }};color:{{ $member->status=='active' ? '#065f46' : '#991b1b' }};padding:0.35rem 0.9rem;border-radius:999px;font-size:0.85rem;font-weight:600;text-transform:capitalize;">{{ $member->status }}</span>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:200px;font-size:0.9rem;">Phone</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $member->phone ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Email</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $member->email ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">ID Number</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $member->id_number ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Employment Type</td>
                <td style="padding:0.85rem 0;color:#0f172a;text-transform:capitalize;">{{ ucwords(str_replace('_',' ',$member->employment_type ?? '')) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Hire Date</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $member->hire_date ? \Carbon\Carbon::parse($member->hire_date)->format('d M Y') : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Salary</td>
                <td style="padding:0.85rem 0;color:#0f172a;font-weight:600;">{{ $member->salary ? 'KES '.number_format($member->salary,2) : '—' }}</td>
            </tr>
            @if($member->termination_date)
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Termination Date</td>
                <td style="padding:0.85rem 0;color:#dc2626;">{{ \Carbon\Carbon::parse($member->termination_date)->format('d M Y') }}</td>
            </tr>
            @endif
            <tr>
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Notes</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $member->notes ?? '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>

@endsection
