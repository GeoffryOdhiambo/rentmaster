@extends('layouts.app')

@section('title', 'Reconciliation Import Mapping - RentalMaster')
@section('page-breadcrumb', 'Reconciliation / Import Mapping')
@section('page-title', 'Import mapping')
@section('page-subtitle', 'Map your statement columns (date, amount, reference, name, plot) before importing.')

@php
    $fields = [
        'date' => 'Date (optional)',
        'amount' => 'Amount (required)',
        'reference' => 'Reference / Description (optional)',
        'name' => 'Payer name (optional)',
        'plot_number' => 'Plot / Unit (optional)',
    ];
@endphp

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Load statement columns</h2>
                <p class="muted">Upload a file to see its headers, then map them to the fields RentalMaster understands.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('reconciliation.index') }}">Back</a>
                <a class="btn btn-secondary" href="{{ route('reconciliation.import.template') }}">Download template</a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @error('file')
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                {{ $message }}
            </div>
        @enderror

        <div class="grid" style="margin-top:1.25rem;gap:1.25rem;">
            <div class="panel">
                <h3 style="margin-top:0;">1) Upload statement</h3>
                <form method="POST" action="{{ route('reconciliation.import-mapping.preview') }}" enctype="multipart/form-data" style="display:grid;gap:0.8rem;">
                    @csrf
                    <input type="hidden" name="existing_temp_file" value="{{ $storedPath ?? '' }}">
                    <label>
                        <span>Excel/CSV file</span>
                        <input type="file" name="file" accept=".xlsx,.xls,.csv,.txt" required>
                    </label>
                    <button class="btn btn-primary" type="submit">Load columns</button>
                </form>

                @if ($loadedFileName)
                    <p class="muted" style="margin-top:0.8rem;">Loaded: {{ $loadedFileName }}</p>
                @endif
            </div>

            <div class="panel">
                <h3 style="margin-top:0;">2) Map & import</h3>
                @if (empty($headers))
                    <p class="muted">Upload a file first to load its column headers.</p>
                @else
                    <form method="POST" action="{{ route('reconciliation.import') }}" style="display:grid;gap:0.9rem;">
                        @csrf
                        <input type="hidden" name="temp_file" value="{{ $storedPath }}">
                        <label>
                            <span>Source</span>
                            <input type="text" name="source" value="{{ old('source', 'bank') }}" placeholder="bank or mpesa">
                        </label>

                        <div class="grid">
                            @foreach ($fields as $key => $label)
                                <label>
                                    <span>{{ $label }}</span>
                                    <select name="mapping[{{ $key }}]" {{ $key === 'amount' ? 'required' : '' }}>
                                        <option value="">-- none --</option>
                                        @foreach ($headers as $header)
                                            <option value="{{ $header }}" @selected(old('mapping.' . $key) === $header)>{{ $header }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            @endforeach
                        </div>

                        @error('import_file')
                            <div class="alert" style="border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                                {{ $message }}
                            </div>
                        @enderror

                        <div style="display:flex;justify-content:flex-end;">
                            <button class="btn btn-primary" type="submit">Import statement</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>
@endsection

