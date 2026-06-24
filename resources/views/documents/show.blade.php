@extends('layouts.app')

@section('title', 'Document Details')
@section('page-title', 'Document Details')
@section('page-subtitle', 'View document metadata')
@section('page-breadcrumb', 'Documents / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('documents.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('documents.download', $document) }}" class="btn btn-primary" style="display:flex;align-items:center;gap:0.5rem;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
        Download
    </a>
    <form method="POST" action="{{ route('documents.destroy', $document) }}" style="display:inline;" onsubmit="return confirm('Delete this document?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete Document</button>
    </form>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <div style="width:48px;height:48px;border-radius:6px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
        </div>
        <div>
            <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.2rem;">{{ $document->title }}</h2>
            <div style="color:#64748b;font-size:0.88rem;">{{ ucwords($document->document_type) }}</div>
        </div>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:200px;font-size:0.9rem;">Document Type</td>
                <td style="padding:0.85rem 0;color:#0f172a;text-transform:capitalize;">{{ ucwords($document->document_type) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">File Name</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $document->file_name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">File Size</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $document->file_size ? number_format($document->file_size/1024, 1).' KB' : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Linked Property</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $document->property->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Linked Unit</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $document->unit->unit_number ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Linked Resident</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $document->resident->full_name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Uploaded</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $document->created_at ? $document->created_at->format('d M Y H:i') : '—' }}</td>
            </tr>
            <tr>
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Description</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $document->description ?? '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>

@endsection
