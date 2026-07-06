@extends('layouts.app')

@section('title', 'Workspace settings - EstateAdmin')
@section('page-breadcrumb', 'Workspace / Settings')
@section('page-title', 'Workspace settings')
@section('page-subtitle', 'Keep your workspace profile and ownership details up to date.')

@section('content')
    @php
        $workspace = $currentBusiness ?? auth()->user()?->business;
        $owner = auth()->user();
        $currentMode = $workspace?->management_mode ?? 'hybrid';
    @endphp

    @if (session('status'))
        <div class="alert">
            {{ session('status') }}
        </div>
    @endif
    @if (session('mode_status'))
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:0.875rem 1.25rem;border-radius:6px;margin-bottom:1.5rem;font-size:0.9rem;display:flex;align-items:center;gap:0.625rem;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('mode_status') }}
        </div>
    @endif
    @error('generate_invoices')
        <div class="alert" style="border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
            {{ $message }}
        </div>
    @enderror

    {{-- MANAGEMENT MODE SELECTOR --}}
    <section class="panel" id="mode" style="scroll-margin-top:2rem;">
        <div class="card-header">
            <div>
                <p class="eyebrow">Platform Mode</p>
                <h2 style="margin:0;">Management Mode</h2>
                <p class="muted">Choose what this workspace primarily manages. The sidebar navigation adapts instantly — your data is never affected.</p>
            </div>
            @php
                $modeBadges = ['rental'=>['#0ea5e9','#e0f2fe','Rental'],'estate'=>['#10b981','#d1fae5','Estate'],'hybrid'=>['#8b5cf6','#ede9fe','Hybrid']];
                $cb = $modeBadges[$currentMode] ?? $modeBadges['hybrid'];
            @endphp
            <span style="background:{{ $cb[1] }};color:{{ $cb[0] }};padding:0.35rem 1rem;border-radius:99px;font-size:0.8rem;font-weight:700;">{{ $cb[2] }} Mode Active</span>
        </div>

        <form method="POST" action="{{ route('settings.management-mode.update') }}" style="margin-top:1.5rem;">
            @csrf
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem;">

                {{-- RENTAL --}}
                <label style="cursor:pointer;display:block;">
                    <input type="radio" name="management_mode" value="rental" {{ $currentMode === 'rental' ? 'checked' : '' }} style="position:absolute;opacity:0;width:0;height:0;" onchange="this.form.submit()">
                    <div style="border:2px solid {{ $currentMode==='rental' ? '#0ea5e9' : '#e2e8f0' }};border-radius:8px;padding:1.25rem;background:{{ $currentMode==='rental' ? '#f0f9ff' : '#fff' }};transition:all .15s;position:relative;height:100%;box-sizing:border-box;">
                        @if($currentMode === 'rental')
                        <div style="position:absolute;top:0.75rem;right:0.75rem;width:20px;height:20px;background:#0ea5e9;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </div>
                        @endif
                        <div style="width:38px;height:38px;background:{{ $currentMode==='rental' ? '#0ea5e9' : '#f1f5f9' }};border-radius:6px;display:flex;align-items:center;justify-content:center;margin-bottom:0.875rem;">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="{{ $currentMode==='rental' ? '#fff' : '#64748b' }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/><path d="M6 15h4"/></svg>
                        </div>
                        <div style="font-family:'Sora',sans-serif;font-size:0.95rem;font-weight:700;color:{{ $currentMode==='rental' ? '#0ea5e9' : '#0f172a' }};margin-bottom:0.35rem;">Rental Management</div>
                        <div style="font-size:0.78rem;color:#64748b;line-height:1.5;margin-bottom:0.75rem;">For apartments, bedsitters &amp; serviced properties focused on rent collection.</div>
                        <div style="display:flex;flex-direction:column;gap:0.3rem;">
                            @foreach(['Properties & Units','Tenants','Service Charges &amp; Invoices','M-Pesa &amp; Reconciliation','Maintenance'] as $feat)
                            <div style="display:flex;align-items:center;gap:0.4rem;font-size:0.76rem;color:#475569;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                {!! $feat !!}
                            </div>
                            @endforeach
                        </div>
                    </div>
                </label>

                {{-- ESTATE --}}
                <label style="cursor:pointer;display:block;">
                    <input type="radio" name="management_mode" value="estate" {{ $currentMode === 'estate' ? 'checked' : '' }} style="position:absolute;opacity:0;width:0;height:0;" onchange="this.form.submit()">
                    <div style="border:2px solid {{ $currentMode==='estate' ? '#10b981' : '#e2e8f0' }};border-radius:8px;padding:1.25rem;background:{{ $currentMode==='estate' ? '#f0fdf4' : '#fff' }};transition:all .15s;position:relative;height:100%;box-sizing:border-box;">
                        @if($currentMode === 'estate')
                        <div style="position:absolute;top:0.75rem;right:0.75rem;width:20px;height:20px;background:#10b981;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </div>
                        @endif
                        <div style="width:38px;height:38px;background:{{ $currentMode==='estate' ? '#10b981' : '#f1f5f9' }};border-radius:6px;display:flex;align-items:center;justify-content:center;margin-bottom:0.875rem;">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="{{ $currentMode==='estate' ? '#fff' : '#64748b' }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                        </div>
                        <div style="font-family:'Sora',sans-serif;font-size:0.95rem;font-weight:700;color:{{ $currentMode==='estate' ? '#10b981' : '#0f172a' }};margin-bottom:0.35rem;">Estate Management</div>
                        <div style="font-size:0.78rem;color:#64748b;line-height:1.5;margin-bottom:0.75rem;">For gated communities &amp; compounds focused on occupancy &amp; community management.</div>
                        <div style="display:flex;flex-direction:column;gap:0.3rem;">
                            @foreach(['Occupancy Board &amp; Parking','Residents, Leases &amp; Visitors','Security &amp; Patrols','Assets &amp; Operations','Real Estate Sales'] as $feat)
                            <div style="display:flex;align-items:center;gap:0.4rem;font-size:0.76rem;color:#475569;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                {!! $feat !!}
                            </div>
                            @endforeach
                        </div>
                    </div>
                </label>

                {{-- HYBRID --}}
                <label style="cursor:pointer;display:block;">
                    <input type="radio" name="management_mode" value="hybrid" {{ $currentMode === 'hybrid' ? 'checked' : '' }} style="position:absolute;opacity:0;width:0;height:0;" onchange="this.form.submit()">
                    <div style="border:2px solid {{ $currentMode==='hybrid' ? '#8b5cf6' : '#e2e8f0' }};border-radius:8px;padding:1.25rem;background:{{ $currentMode==='hybrid' ? '#f5f3ff' : '#fff' }};transition:all .15s;position:relative;height:100%;box-sizing:border-box;">
                        @if($currentMode === 'hybrid')
                        <div style="position:absolute;top:0.75rem;right:0.75rem;width:20px;height:20px;background:#8b5cf6;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </div>
                        @endif
                        <div style="width:38px;height:38px;background:{{ $currentMode==='hybrid' ? '#8b5cf6' : '#f1f5f9' }};border-radius:6px;display:flex;align-items:center;justify-content:center;margin-bottom:0.875rem;">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="{{ $currentMode==='hybrid' ? '#fff' : '#64748b' }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        </div>
                        <div style="font-family:'Sora',sans-serif;font-size:0.95rem;font-weight:700;color:{{ $currentMode==='hybrid' ? '#8b5cf6' : '#0f172a' }};margin-bottom:0.35rem;">Hybrid (Full Platform)</div>
                        <div style="font-size:0.78rem;color:#64748b;line-height:1.5;margin-bottom:0.75rem;">Everything visible. Best for property managers handling both rental units and estate homes.</div>
                        <div style="display:flex;flex-direction:column;gap:0.3rem;">
                            @foreach(['All rental features','All estate features','Full sidebar navigation','Switch mode anytime'] as $feat)
                            <div style="display:flex;align-items:center;gap:0.4rem;font-size:0.76rem;color:#475569;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#8b5cf6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                {{ $feat }}
                            </div>
                            @endforeach
                        </div>
                    </div>
                </label>

            </div>
            <p style="font-size:0.8rem;color:#94a3b8;margin:0;">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:middle;margin-right:0.25rem;"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                Switching mode never deletes data. Routes remain active — only the sidebar navigation changes.
            </p>
        </form>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Help</p>
                <h2 style="margin: 0;">User guide (PDF)</h2>
                <p class="muted">Download the step-by-step user guide for the secretary and committee.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('guides.mra-secretary') }}">Download PDF</a>
        </div>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Workspace profile</p>
                <h2 style="margin: 0;">{{ $workspace->name ?? 'Workspace not set' }}</h2>
                <p class="muted">Review the public details that appear on invoices, notices, and invites.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to dashboard</a>
        </div>
        <div class="grid" style="margin-top: 1.5rem;">
            <div>
                <label>
                    Workspace name
                    <input type="text" value="{{ $workspace->name ?? 'Not provided' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Workspace slug
                    <input type="text" value="{{ $workspace->slug ?? 'Not generated yet' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Contact email
                    <input type="text" value="{{ $owner->email ?? 'N/A' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Billing phone
                    <input type="text" value="{{ $owner->phone ?? 'Add a phone when editing profile' }}" disabled>
                </label>
            </div>
        </div>
        <p class="muted" style="margin-top: 1rem;">
            Editing from the UI is coming soon. Reach out to support to update ownership or billing contacts.
        </p>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Ownership</p>
                <h3 style="margin: 0;">Account owner</h3>
                <p class="muted">These credentials have access to every estate inside this workspace.</p>
            </div>
            <span class="status-pill status-pill--success">Primary</span>
        </div>
        <div class="grid" style="margin-top: 1.2rem;">
            <div>
                <label>
                    Admin name
                    <input type="text" value="{{ $owner->name ?? 'Not set' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Admin email
                    <input type="text" value="{{ $owner->email ?? 'N/A' }}" disabled>
                </label>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Billing automation</p>
                <h3 style="margin:0;">Generate monthly invoices</h3>
                <p class="muted">Create invoices for every resident based on a service charge.</p>
            </div>
            <button class="btn btn-primary" type="button" id="openInvoiceModal" {{ $serviceCharges->isEmpty() ? 'disabled' : '' }}>
                Generate invoices
            </button>
        </div>
        @if ($serviceCharges->isEmpty())
            <p class="muted" style="margin-top:1rem;">Add a service charge first to enable batch invoicing.</p>
        @else
            <p class="muted" style="margin-top:1rem;">Each service charge tracks its own next due date. Use the modal to bill everyone and roll the schedule forward automatically.</p>
        @endif
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Payments</p>
                <h3 style="margin:0;">M-Pesa integration</h3>
                <p class="muted">Configure Safaricom Daraja credentials and default charge mapping for webhooks and STK.</p>
            </div>
        </div>

        @php
            $callbackUrl = route('mpesa.stk.callback');
            $c2bValidationUrl = route('mpesa.validation');
            $c2bConfirmationUrl = route('mpesa.confirmation');
        @endphp

        <div class="muted" style="margin-top: 1rem;">
            Webhook endpoints for this tenant:
            <div><strong>Validation:</strong> {{ $c2bValidationUrl }}</div>
            <div><strong>Confirmation:</strong> {{ $c2bConfirmationUrl }}</div>
            <div><strong>STK callback:</strong> {{ $callbackUrl }}</div>
        </div>

        <form method="POST" action="{{ route('settings.mpesa.update') }}" style="display:grid;gap:1rem;margin-top:1.5rem;">
            @csrf
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    M-Pesa Base URL
                    <input type="text" name="mpesa_base_url" value="{{ old('mpesa_base_url', $workspace->mpesa_base_url ?? '') }}" placeholder="https://sandbox.safaricom.co.ke">
                    @error('mpesa_base_url') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Paybill number (optional)
                    <input type="text" name="mpesa_paybill_number" value="{{ old('mpesa_paybill_number', $workspace->mpesa_paybill_number ?? '') }}" placeholder="e.g. 522522">
                    @error('mpesa_paybill_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Short code
                    <input type="text" name="mpesa_short_code" value="{{ old('mpesa_short_code', $workspace->mpesa_short_code ?? '') }}" placeholder="e.g. 174379">
                    @error('mpesa_short_code') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    Payment account format
                    @php $accountFormat = old('payment_account_format', $workspace->payment_account_format ?? 'bank_account_unit'); @endphp
                    <select name="payment_account_format" id="paymentAccountFormat">
                        <option value="bank_account_unit" @selected($accountFormat === 'bank_account_unit')>Bank account # + plot number</option>
                        <option value="phone_number" @selected($accountFormat === 'phone_number')>Phone number</option>
                        <option value="id_number" @selected($accountFormat === 'id_number')>ID number</option>
                        <option value="custom" @selected($accountFormat === 'custom')>Custom account</option>
                    </select>
                    @error('payment_account_format') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label id="paymentAccountNumberWrap">
                    Account number / prefix
                    <input
                        type="text"
                        id="paymentAccountNumber"
                        name="payment_account_number"
                        value="{{ old('payment_account_number', $workspace->payment_account_number ?? '') }}"
                        placeholder="e.g. 012345 or custom account"
                    >
                    @error('payment_account_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>
            <p class="muted" style="margin-top:0.5rem;">
                Account format controls what residents enter as the account number when paying via Paybill.
            </p>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    Passkey
                    <input type="text" name="mpesa_passkey" value="{{ old('mpesa_passkey', $workspace->mpesa_passkey ?? '') }}">
                    @error('mpesa_passkey') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Consumer Key
                    <input type="text" name="mpesa_consumer_key" value="{{ old('mpesa_consumer_key', $workspace->mpesa_consumer_key ?? '') }}">
                    @error('mpesa_consumer_key') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Consumer Secret
                    <input type="text" name="mpesa_consumer_secret" value="{{ old('mpesa_consumer_secret', $workspace->mpesa_consumer_secret ?? '') }}">
                    @error('mpesa_consumer_secret') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    STK Callback URL (optional override)
                    <input type="text" name="mpesa_stk_callback_url" value="{{ old('mpesa_stk_callback_url', $workspace->mpesa_stk_callback_url ?? '') }}" placeholder="{{ $callbackUrl }}">
                    @error('mpesa_stk_callback_url') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Default service charge for M-Pesa / reconciliation
                    <select name="mpesa_default_service_charge_id">
                        <option value="">None (require explicit mapping)</option>
                        @foreach ($serviceCharges as $charge)
                            <option value="{{ $charge->id }}" @selected((string) old('mpesa_default_service_charge_id', $workspace->mpesa_default_service_charge_id ?? '') === (string) $charge->id)>
                                {{ $charge->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('mpesa_default_service_charge_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">Save M-Pesa settings</button>
                <a href="{{ route('payments.index') }}" class="btn btn-secondary">Open payments</a>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Communications</p>
                <h3 style="margin:0;">SMS & WhatsApp channels</h3>
                <p class="muted">Connect Africa's Talking, TextSMS, or WhatsApp Cloud API for resident alerts.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('settings.communications.update') }}" style="display:grid;gap:1rem;margin-top:1.5rem;">
            @csrf
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    Enable SMS
                    <select name="enable_sms">
                        @php $smsEnabled = old('enable_sms', $workspace->enable_sms ?? false); @endphp
                        <option value="0" @selected(! $smsEnabled)>Disabled</option>
                        <option value="1" @selected($smsEnabled)>Enabled</option>
                    </select>
                    @error('enable_sms') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    SMS provider
                    @php $smsProvider = old('sms_provider', $workspace->sms_provider ?? ''); @endphp
                    <select name="sms_provider">
                        <option value="">Select provider</option>
                        <option value="africastalking" @selected($smsProvider === 'africastalking')>Africa's Talking</option>
                        <option value="textsms" @selected($smsProvider === 'textsms')>TextSMS</option>
                    </select>
                    @error('sms_provider') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    SMS username / Partner ID
                    <input type="text" name="sms_username" value="{{ old('sms_username', $workspace->sms_username ?? '') }}" placeholder="Africa's Talking username or TextSMS partnerID">
                    @error('sms_username') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    SMS API key
                    <input type="text" name="sms_api_key" value="{{ old('sms_api_key', $workspace->sms_api_key ?? '') }}" placeholder="API key">
                    @error('sms_api_key') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    SMS sender ID / shortcode
                    <input type="text" name="sms_sender_id" value="{{ old('sms_sender_id', $workspace->sms_sender_id ?? '') }}" placeholder="e.g. ESTATE or 12345">
                    @error('sms_sender_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    Enable WhatsApp
                    @php $whatsappEnabled = old('enable_whatsapp', $workspace->enable_whatsapp ?? false); @endphp
                    <select name="enable_whatsapp">
                        <option value="0" @selected(! $whatsappEnabled)>Disabled</option>
                        <option value="1" @selected($whatsappEnabled)>Enabled</option>
                    </select>
                    @error('enable_whatsapp') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    WhatsApp provider
                    <input type="text" name="whatsapp_provider" value="{{ old('whatsapp_provider', $workspace->whatsapp_provider ?? '') }}" placeholder="meta">
                    @error('whatsapp_provider') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    WhatsApp token
                    <input type="text" name="whatsapp_token" value="{{ old('whatsapp_token', $workspace->whatsapp_token ?? '') }}" placeholder="Permanent access token">
                    @error('whatsapp_token') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    WhatsApp phone number ID
                    <input type="text" name="whatsapp_phone_number" value="{{ old('whatsapp_phone_number', $workspace->whatsapp_phone_number ?? '') }}" placeholder="Phone number ID from Meta">
                    @error('whatsapp_phone_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Default WhatsApp template
                    <input type="text" name="whatsapp_default_template" value="{{ old('whatsapp_default_template', $workspace->whatsapp_default_template ?? '') }}" placeholder="e.g. service_charge_due">
                    @error('whatsapp_default_template') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    WhatsApp template language
                    <input type="text" name="whatsapp_default_language" value="{{ old('whatsapp_default_language', $workspace->whatsapp_default_language ?? 'en_US') }}" placeholder="en_US">
                    @error('whatsapp_default_language') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Default channel
                    @php $channelDefault = old('message_channel', $workspace->message_channel ?? 'sms'); @endphp
                    <select name="message_channel">
                        <option value="sms" @selected($channelDefault === 'sms')>SMS</option>
                        <option value="whatsapp" @selected($channelDefault === 'whatsapp')>WhatsApp</option>
                        <option value="email" @selected($channelDefault === 'email')>Email</option>
                        <option value="both" @selected($channelDefault === 'both')>Both</option>
                    </select>
                    @error('message_channel') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">Save communications settings</button>
                <a href="{{ route('communications.index') }}" class="btn btn-secondary">Open communications</a>
            </div>
        </form>
    </section>

    {{-- TAX & INVOICE SETTINGS --}}
    <section class="panel" id="tax">
        <div class="card-header">
            <div>
                <p class="eyebrow">Billing</p>
                <h2 style="margin:0;">Tax & Invoice Settings</h2>
                <p class="muted">Configure tax, currency, and invoice footer for your invoices.</p>
            </div>
        </div>

        @if(session('tax_status'))
            <div class="alert" style="margin-top:1rem;">{{ session('tax_status') }}</div>
        @endif

        <form method="POST" action="{{ route('settings.tax.update') }}" style="display:grid;gap:1rem;margin-top:1.5rem;">
            @csrf

            <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
                <label>
                    Enable Tax on Invoices
                    <select name="tax_enabled">
                        <option value="0" {{ old('tax_enabled', $workspace->tax_enabled ?? false) ? '' : 'selected' }}>Disabled</option>
                        <option value="1" {{ old('tax_enabled', $workspace->tax_enabled ?? false) ? 'selected' : '' }}>Enabled</option>
                    </select>
                </label>
                <label>
                    Tax Name
                    <input type="text" name="tax_name" value="{{ old('tax_name', $workspace->tax_name ?? 'VAT') }}" placeholder="VAT / GST / Levy">
                </label>
                <label>
                    Tax Rate (%)
                    <input type="number" name="tax_rate" value="{{ old('tax_rate', $workspace->tax_rate ?? 0) }}" min="0" max="100" step="0.01" placeholder="16.00">
                </label>
                <label>
                    Tax / KRA Number
                    <input type="text" name="tax_number" value="{{ old('tax_number', $workspace->tax_number ?? '') }}" placeholder="P051234567X">
                </label>
                <label>
                    Currency Code
                    <input type="text" name="currency" value="{{ old('currency', $workspace->currency ?? 'KES') }}" placeholder="KES" maxlength="10">
                </label>
            </div>

            <label>
                Invoice Footer Text
                <textarea name="invoice_footer_text" rows="2" placeholder="Thank you for your business. Payment is due within 30 days.">{{ old('invoice_footer_text', $workspace->invoice_footer_text ?? '') }}</textarea>
            </label>

            <div>
                <button type="submit" class="btn btn-primary">Save tax settings</button>
            </div>
        </form>
    </section>

    <section class="panel" style="border-color: #fee2e2; background: #fff7f7;">
        <div class="card-header">
            <div>
                <p class="eyebrow" style="color: #f87171;">Danger zone</p>
                <h3 style="margin: 0;">Close workspace</h3>
                <p class="muted">Temporarily disable resident access while keeping billing data intact.</p>
            </div>
            <button class="btn btn-primary" style="background: #ef4444; border: none;" disabled>Disable workspace</button>
        </div>
        <p class="muted" style="margin-top: 1rem;">
            Contact EstateAdmin support for permanent deletions. This safeguard protects invoice and payment history tied to
            your residents.
        </p>
    </section>
@endsection

@push('modals')
    <div class="modal" id="generateInvoicesModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <button class="modal-close" type="button" data-close-generate aria-label="Close">&times;</button>
            <h2 class="modal-title">Generate invoices</h2>
            <p class="muted" style="margin-bottom:1rem;">Select the target period and the service charge to bill every resident.</p>
            <form method="POST" action="{{ route('invoices.generate') }}" style="display:grid;gap:1rem;">
                @csrf
                <label>
                    <span>Service charge</span>
                    <select name="service_charge_id" id="invoiceChargeSelect" required>
                        <option value="">Select charge</option>
                        @forelse ($serviceCharges as $charge)
                            <option
                                value="{{ $charge->id }}"
                                data-due="{{ optional($charge->next_due_date)->format('Y-m-d') }}"
                                @selected((int) old('service_charge_id') === $charge->id)
                            >
                                {{ $charge->name }} (KES {{ number_format((float) $charge->amount, 2) }})
                            </option>
                        @empty
                            <option value="" disabled selected>No service charges available</option>
                        @endforelse
                    </select>
                    @error('service_charge_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <p class="muted" id="nextDueDatePreview">Select a charge to view its next invoice date.</p>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-generate>Cancel</button>
                    <button class="btn btn-primary" type="submit" {{ $serviceCharges->isEmpty() ? 'disabled' : '' }}>Generate</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const invoiceModal = document.getElementById('generateInvoicesModal');
        const invoiceOpenBtn = document.getElementById('openInvoiceModal');
        const invoiceCloseBtns = invoiceModal?.querySelectorAll('[data-close-generate]') ?? [];
        const chargeSelect = document.getElementById('invoiceChargeSelect');
        const duePreview = document.getElementById('nextDueDatePreview');
        const paymentAccountFormatEl = document.getElementById('paymentAccountFormat');
        const paymentAccountNumberWrap = document.getElementById('paymentAccountNumberWrap');
        const paymentAccountNumberInput = document.getElementById('paymentAccountNumber');

        const openInvoiceModal = () => {
            invoiceModal?.classList.add('open');
            invoiceModal?.setAttribute('aria-hidden', 'false');
        };

        const closeInvoiceModal = () => {
            invoiceModal?.classList.remove('open');
            invoiceModal?.setAttribute('aria-hidden', 'true');
        };

        invoiceOpenBtn?.addEventListener('click', openInvoiceModal);
        invoiceCloseBtns.forEach((btn) => btn.addEventListener('click', closeInvoiceModal));
        invoiceModal?.addEventListener('click', (event) => {
            if (event.target === invoiceModal) {
                closeInvoiceModal();
            }
        });

        const updateDuePreview = () => {
            if (!chargeSelect || !duePreview) return;
            const selected = chargeSelect.selectedOptions[0];
            if (selected?.dataset.due) {
                duePreview.textContent = `Next invoice date: ${selected.dataset.due}`;
            } else {
                duePreview.textContent = 'No next due date set for this charge.';
            }
        };

        chargeSelect?.addEventListener('change', updateDuePreview);
        updateDuePreview();

        const syncPaymentAccountFields = () => {
            if (!paymentAccountFormatEl) return;
            const value = paymentAccountFormatEl.value || 'bank_account_unit';
            const needsAccount = ['bank_account_unit', 'custom'].includes(value);
            if (paymentAccountNumberWrap) {
                paymentAccountNumberWrap.style.display = needsAccount ? '' : 'none';
            }
            if (paymentAccountNumberInput) {
                paymentAccountNumberInput.disabled = !needsAccount;
            }
        };

        paymentAccountFormatEl?.addEventListener('change', syncPaymentAccountFields);
        syncPaymentAccountFields();

        @if ($errors->has('generate_invoices') || $errors->has('service_charge_id'))
            openInvoiceModal();
        @endif
    </script>
@endpush
