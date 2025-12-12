@extends('layouts.app')

@section('title', 'Service charges - EstateAdmin')
@section('page-breadcrumb', 'Service charges / Configure')
@section('page-title', 'Service charges')
@section('page-subtitle', 'Keep registration, annual dues, and war-chest fees consistent for everyone.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Current fees</h2>
                <p class="muted">These values appear during member signup, invoices, and reminders.</p>
            </div>
            <div class="actions" style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="button" id="openChargesModal">Edit charges</button>
                <a class="btn btn-secondary" href="{{ route('residents.index') }}">Back to residents</a>
            </div>
        </div>
        <div style="overflow:auto;margin-top:1rem;">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Amount</th>
                        <th>Frequency</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ( as  => )
                        @php  = ->get(); @endphp
                        <tr>
                            <td>{{ ->name ?? ['label'] }}</td>
                            <td>KES {{ number_format((float) (->amount ?? 0), 2) }}</td>
                            <td>{{ ->frequency ?? ['default_frequency'] }}</td>
                            <td class="muted">{{ ->description ?? 'No notes yet.' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('modals')
    <div class="modal" id="chargesModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <div class="modal-header">
                <h3>Update charges</h3>
                <button type="button" data-close-charges>×</button>
            </div>

            @if (session('status'))
                <p class="alert alert-success">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('charges.update') }}" style="display:grid;gap:1rem;">
                @csrf
                @foreach ( as  => )
                    @php  = ->get(); @endphp
                    <label>
                        <span>Display name</span>
                        <input type="text" name="charges[{{  }}][name]" value="{{ old("charges..name", ->name ?? ['label']) }}">
                        @error("charges..name")<span class="error">{{  }}</span>@enderror
                    </label>
                    <label>
                        <span>{{ ['label'] }} amount (KES)</span>
                        <input type="number" min="0" step="0.01" name="charges[{{  }}][amount]" value="{{ old("charges..amount", ->amount ?? 0) }}">
                        @error("charges..amount")<span class="error">{{  }}</span>@enderror
                    </label>
                    <label>
                        <span>Frequency</span>
                        <input type="text" name="charges[{{  }}][frequency]" value="{{ old("charges..frequency", ->frequency ?? ['default_frequency']) }}">
                        @error("charges..frequency")<span class="error">{{  }}</span>@enderror
                    </label>
                    <label>
                        <span>Description</span>
                        <textarea name="charges[{{  }}][description]">{{ old("charges..description", ->description ?? '') }}</textarea>
                        @error("charges..description")<span class="error">{{  }}</span>@enderror
                    </label>
                    <hr>
                @endforeach
                <div style="text-align:right;">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const modal = document.getElementById('chargesModal');
        const openBtn = document.getElementById('openChargesModal');
        const closeButtons = modal.querySelectorAll('[data-close-charges]');

        function openModal() {
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
        }

        function closeModal() {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
        }

        openBtn?.addEventListener('click', openModal);
        closeButtons.forEach(btn => btn.addEventListener('click', closeModal));
        modal.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });

        @if (->any() || session('status'))
            openModal();
        @endif
    </script>
@endpush
