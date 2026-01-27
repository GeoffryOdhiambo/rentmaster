<?php

namespace App\Http\Controllers;

use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingsCommunicationsController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $validated = $request->validate([
            'enable_sms' => ['nullable', 'boolean'],
            'sms_provider' => ['nullable', 'string', 'max:50'],
            'sms_api_key' => ['nullable', 'string', 'max:255'],
            'sms_username' => ['nullable', 'string', 'max:255'],
            'sms_sender_id' => ['nullable', 'string', 'max:255'],
            'enable_whatsapp' => ['nullable', 'boolean'],
            'whatsapp_provider' => ['nullable', 'string', 'max:50'],
            'whatsapp_token' => ['nullable', 'string', 'max:1024'],
            'whatsapp_phone_number' => ['nullable', 'string', 'max:255'],
            'whatsapp_default_template' => ['nullable', 'string', 'max:100'],
            'whatsapp_default_language' => ['nullable', 'string', 'max:20'],
            'message_channel' => ['nullable', Rule::in(['sms', 'whatsapp', 'email', 'both'])],
        ]);

        $business->update([
            'enable_sms' => $request->boolean('enable_sms'),
            'sms_provider' => $validated['sms_provider'] ?? null,
            'sms_api_key' => $validated['sms_api_key'] ?? null,
            'sms_username' => $validated['sms_username'] ?? null,
            'sms_sender_id' => $validated['sms_sender_id'] ?? null,
            'enable_whatsapp' => $request->boolean('enable_whatsapp'),
            'whatsapp_provider' => $validated['whatsapp_provider'] ?? null,
            'whatsapp_token' => $validated['whatsapp_token'] ?? null,
            'whatsapp_phone_number' => $validated['whatsapp_phone_number'] ?? null,
            'whatsapp_default_template' => $validated['whatsapp_default_template'] ?? null,
            'whatsapp_default_language' => $validated['whatsapp_default_language'] ?? null,
            'message_channel' => $validated['message_channel'] ?? null,
        ]);

        return redirect()
            ->route('settings.index')
            ->with('status', 'Communications settings updated.');
    }
}
