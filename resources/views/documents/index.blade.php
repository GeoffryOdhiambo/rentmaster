@extends('layouts.app')

@section('title', 'Documents')
@section('page-title', 'Documents')
@section('page-subtitle', 'Manage uploaded documents and files')
@section('page-breadcrumb', 'Documents')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;margin-bottom:1.5rem;padding:1.25rem 1.5rem;">
    <form method="GET" action="{{ route('documents.index') }}" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;">
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:200px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Document Type</span>
            <select name="document_type" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;">
                <option value="">All Types</option>
                @foreach(['lease','invoice','receipt','contract','notice','certificate','other'] as $type)
                    <option value="{{ $type }}" {{ request('document_type')==$type?'selected':'' }}>{{ ucwords($type) }}</option>
                @endforeach
            </select>
        </label>
        <div style="display:flex;gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('documents.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</section>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:600;color:#0f172a;margin:0;">All Documents</h2>
        <a href="{{ route('documents.create') }}" class="btn btn-primary" style="display:flex;align-items:center;gap:0.5rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Document
        </a>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Title</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Type</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Linked To</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">File Name</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Size</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Upload Date</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $document)
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td data-label="Title" style="padding:0.9rem 1rem;color:#0f172a;font-weight:500;">{{ $document->title }}</td>
                    <td data-label="Type" style="padding:0.9rem 1rem;color:#334155;text-transform:capitalize;">{{ ucwords($document->document_type) }}</td>
                    <td data-label="Linked To" style="padding:0.9rem 1rem;color:#334155;">
                        @if($document->property)
                            <div style="font-size:0.8rem;color:#64748b;">Property</div>{{ $document->property->name }}
                        @elseif($document->resident)
                            <div style="font-size:0.8rem;color:#64748b;">Resident</div>{{ $document->resident->full_name }}
                        @elseif($document->unit)
                            <div style="font-size:0.8rem;color:#64748b;">Unit</div>{{ $document->unit->unit_number }}
                        @else
                            —
                        @endif
                    </td>
                    <td data-label="File Name" style="padding:0.9rem 1rem;color:#334155;font-size:0.88rem;">{{ $document->file_name ?? '—' }}</td>
                    <td data-label="Size" style="padding:0.9rem 1rem;color:#334155;font-size:0.88rem;">{{ $document->file_size ? number_format($document->file_size/1024, 1).' KB' : '—' }}</td>
                    <td data-label="Upload Date" style="padding:0.9rem 1rem;color:#334155;font-size:0.88rem;">{{ $document->created_at ? $document->created_at->format('d M Y') : '—' }}</td>
                    <td data-label="Actions" style="padding:0.9rem 1rem;">
                        <div style="display:flex;gap:0.4rem;">
                            <a href="{{ route('documents.download', $document) }}" class="icon-button" title="Download" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            </a>
                            <a href="{{ route('documents.show', $document) }}" class="icon-button" title="View" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </a>
                            <form method="POST" action="{{ route('documents.destroy', $document) }}" style="display:inline;" onsubmit="return confirm('Delete this document?')">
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
                    <td colspan="7" style="padding:2.5rem;text-align:center;color:#64748b;">No documents found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
</section>

@endsection
