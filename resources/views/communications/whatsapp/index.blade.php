@extends('layouts.app')

@section('title', 'WhatsApp Templates - RentalMaster')
@section('page-breadcrumb', 'Communications / WhatsApp templates')
@section('page-title', 'WhatsApp Templates')
@section('page-subtitle', 'Configure approved templates for WhatsApp delivery.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Create template</h2>
                <p class="muted" style="margin-top:0.25rem;">Use variables like {{ '{' }}{{ 'name' }}{{ '}' }} or {{ '{' }}{{ 'amount' }}{{ '}' }}.</p>
            </div>
            <div>
                <a class="btn btn-secondary" href="{{ route('communications.index') }}">Back to communications</a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert" style="margin-top:1rem;">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                @foreach ($errors->all() as $message)
                    <div>{{ $message }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('communications.whatsapp.store') }}" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    <span>Key</span>
                    <input type="text" name="key" value="{{ old('key') }}" placeholder="e.g. service_charge_due" required>
                </label>
                <label>
                    <span>Name</span>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </label>
            </div>
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    <span>Header (optional)</span>
                    <input type="text" name="header" value="{{ old('header') }}">
                </label>
                <label>
                    <span>Footer (optional)</span>
                    <input type="text" name="footer" value="{{ old('footer') }}">
                </label>
            </div>
            <label>
                <span>Body</span>
                <textarea name="body" rows="4" placeholder="Hello {{ '{' }}{{ 'name' }}{{ '}' }}, your service charge is due." required>{{ old('body') }}</textarea>
            </label>
            <div>
                <button type="submit" class="btn btn-primary">Save template</button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Existing templates</h2>
                <p class="muted" style="margin-top:0.25rem;">Edit by re-saving with the same key.</p>
            </div>
        </div>

        <div class="table-wrapper" style="margin-top:1rem;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Key</th>
                        <th>Name</th>
                        <th>Preview</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $template)
                        <tr>
                            <td data-label="#">{{ $template->id }}</td>
                            <td data-label="Key">{{ $template->key }}</td>
                            <td data-label="Name">{{ $template->name }}</td>
                            <td data-label="Preview">
                                {{ \Illuminate\Support\Str::limit(trim(($template->header ? $template->header . ' - ' : '') . $template->body), 140) }}
                            </td>
                            <td data-label="Actions">
                                <div class="row-actions">
                                    <form method="POST" action="{{ route('communications.whatsapp.destroy', $template) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-button" title="Delete template" aria-label="Delete {{ $template->name }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v5"></path><path d="M14 11v5"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">No templates found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $templates->links() }}
    </section>
@endsection
