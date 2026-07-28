@extends('layouts.app')

@section('title', 'Communications - RentalMaster')
@section('page-breadcrumb', 'Communications')
@section('page-title', 'Communications')
@section('page-subtitle', 'Send SMS/WhatsApp/Email notices and track delivery logs.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Send a message</h2>
                <p class="muted" style="margin-top:0.25rem;">Use templates for common notices and send quick updates.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('communications.templates.index') }}">SMS templates</a>
                <a class="btn btn-secondary" href="{{ route('communications.whatsapp.index') }}">WhatsApp templates</a>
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

        <form method="POST" action="{{ route('communications.send') }}" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    <span>Channel</span>
                    <select id="commChannel" name="channel">
                        <option value="sms" @selected(old('channel') === 'sms')>SMS</option>
                        <option value="whatsapp" @selected(old('channel') === 'whatsapp')>WhatsApp</option>
                        <option value="email" @selected(old('channel') === 'email')>Email</option>
                    </select>
                </label>
                <label>
                    <span id="commRecipientLabel">Recipient (phone)</span>
                    <input
                        id="commRecipient"
                        type="text"
                        name="recipient"
                        value="{{ old('recipient') }}"
                        placeholder="2547XXXXXXXX"
                        required
                    >
                </label>
                <label class="js-email-field">
                    <span>Email subject</span>
                    <input id="commSubject" type="text" name="subject" value="{{ old('subject') }}" placeholder="Subject line">
                </label>
            </div>

            <div class="grid js-whatsapp-template" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    <span>WhatsApp template key (optional)</span>
                    <input
                        id="commTemplateName"
                        type="text"
                        name="template_name"
                        value="{{ old('template_name', $business->whatsapp_default_template ?? '') }}"
                        placeholder="e.g. service_charge_due"
                    >
                </label>
                <label>
                    <span>Template language</span>
                    <input
                        type="text"
                        name="template_language"
                        value="{{ old('template_language', $business->whatsapp_default_language ?? 'en_US') }}"
                        placeholder="en_US"
                    >
                </label>
            </div>

            <label class="js-whatsapp-template">
                <span>Template parameters (optional)</span>
                <input
                    type="text"
                    name="template_params"
                    value="{{ old('template_params') }}"
                    placeholder="name=John, amount=5000 or John, 5000"
                >
            </label>

            <label>
                <span>Message</span>
                <textarea id="commMessage" name="message" rows="3" placeholder="Type the message">{{ old('message') }}</textarea>
            </label>

            <div>
                <button type="submit" class="btn btn-primary">Send message</button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Recent logs</h2>
                <p class="muted" style="margin-top:0.25rem;">Track the latest messages sent from this workspace.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn {{ ($activeFilter ?? 'all') === 'all' ? 'btn-primary' : 'btn-secondary' }} btn-sm" href="{{ route('communications.index') }}">
                    All logs
                </a>
                <a class="btn {{ ($activeFilter ?? 'all') === 'triggers' ? 'btn-primary' : 'btn-secondary' }} btn-sm" href="{{ route('communications.index', ['filter' => 'triggers']) }}">
                    Automated
                </a>
            </div>
        </div>

        <div class="table-wrapper" style="margin-top:1rem;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Channel</th>
                        <th>Type</th>
                        <th>Recipient</th>
                        <th>Status</th>
                        <th>Message</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td data-label="#"> {{ $log->id }}</td>
                            <td data-label="Channel">{{ strtoupper($log->channel) }}</td>
                            <td data-label="Type">{{ $log->type }}</td>
                            <td data-label="Recipient">{{ $log->recipient }}</td>
                            <td data-label="Status">{{ $log->status }}</td>
                            <td data-label="Message">{{ \Illuminate\Support\Str::limit($log->message, 120) }}</td>
                            <td data-label="Created">{{ optional($log->created_at)->format('M j, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">No logs yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $logs->links() }}
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const channelEl = document.getElementById('commChannel');
            const templateNameEl = document.getElementById('commTemplateName');
            const messageEl = document.getElementById('commMessage');
            const recipientLabelEl = document.getElementById('commRecipientLabel');
            const recipientInputEl = document.getElementById('commRecipient');
            const templateFields = document.querySelectorAll('.js-whatsapp-template');
            const emailFields = document.querySelectorAll('.js-email-field');

            const sync = () => {
                const channel = channelEl?.value ?? 'sms';
                const isWhatsapp = channel === 'whatsapp';
                const isEmail = channel === 'email';
                templateFields.forEach((field) => {
                    field.style.display = isWhatsapp ? '' : 'none';
                    const inputs = field.querySelectorAll('input, select, textarea');
                    inputs.forEach((input) => {
                        input.disabled = !isWhatsapp;
                    });
                });

                emailFields.forEach((field) => {
                    field.style.display = isEmail ? '' : 'none';
                    const inputs = field.querySelectorAll('input, select, textarea');
                    inputs.forEach((input) => {
                        input.disabled = !isEmail;
                    });
                });

                if (recipientLabelEl) {
                    recipientLabelEl.textContent = isEmail ? 'Recipient (email)' : 'Recipient (phone)';
                }
                if (recipientInputEl) {
                    recipientInputEl.placeholder = isEmail ? 'name@example.com' : '2547XXXXXXXX';
                    recipientInputEl.type = isEmail ? 'email' : 'text';
                }

                const wantsTemplate = isWhatsapp && templateNameEl && templateNameEl.value.trim() !== '';
                if (messageEl) {
                    messageEl.required = !isWhatsapp || !wantsTemplate;
                }
            };

            channelEl?.addEventListener('change', sync);
            templateNameEl?.addEventListener('input', sync);
            sync();
        })();
    </script>
@endpush
