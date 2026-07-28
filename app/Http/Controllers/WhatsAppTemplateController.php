<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppTemplate;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WhatsAppTemplateController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $this->ensureDefaults($business->id);

        $templates = WhatsAppTemplate::query()
            ->where('business_id', $business->id)
            ->orderBy('name')
            ->paginate(30);

        return view('communications.whatsapp.index', [
            'templates' => $templates,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'key' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:191'],
            'header' => ['nullable', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:1024'],
            'footer' => ['nullable', 'string', 'max:200'],
        ]);

        $data['business_id'] = $business->id;

        WhatsAppTemplate::updateOrCreate(
            ['business_id' => $business->id, 'key' => $data['key']],
            $data
        );

        return back()->with('status', 'WhatsApp template saved.');
    }

    public function destroy(WhatsAppTemplate $whatsAppTemplate): RedirectResponse
    {
        $businessId = BusinessContext::get()?->id ?? auth()->user()?->business_id;
        abort_unless($businessId && $whatsAppTemplate->business_id === $businessId, 403);

        $whatsAppTemplate->delete();

        return back()->with('status', 'WhatsApp template deleted.');
    }

    private function ensureDefaults(int $businessId): void
    {
        $defaults = [
            [
                'key' => 'service_charge_due',
                'name' => 'Service Charge Due',
                'header' => 'Service charge due',
                'body' => 'Hello {{name}}, your service charge for {{estate}} is due on {{due_date}}. Amount: {{amount}}.',
                'footer' => 'RentalMaster',
            ],
            [
                'key' => 'service_charge_overdue',
                'name' => 'Service Charge Overdue',
                'header' => 'Service charge overdue',
                'body' => 'Hello {{name}}, your service charge for {{estate}} is overdue. Balance: {{balance}}. Please clear by {{due_date}}.',
                'footer' => 'RentalMaster',
            ],
            [
                'key' => 'payment_received',
                'name' => 'Payment Received',
                'header' => 'Payment received',
                'body' => 'Hi {{name}}, we received {{amount}} for {{estate}}. Ref: {{reference}}. Thank you.',
                'footer' => 'RentalMaster',
            ],
            [
                'key' => 'invoice_created',
                'name' => 'Invoice Created',
                'header' => 'Invoice ready',
                'body' => 'Hello {{name}}, invoice {{invoice_number}} for {{estate}} is ready. Amount: {{amount}}. Due: {{due_date}}.',
                'footer' => 'RentalMaster',
            ],
            [
                'key' => 'announcement',
                'name' => 'Announcement',
                'header' => 'Estate notice',
                'body' => '{{estate}} notice: {{message}}',
                'footer' => 'RentalMaster',
            ],
            [
                'key' => 'welcome',
                'name' => 'Welcome',
                'header' => 'Welcome',
                'body' => 'Welcome {{name}} to {{estate}}. We are glad to have you.',
                'footer' => 'RentalMaster',
            ],
        ];

        foreach ($defaults as $tpl) {
            WhatsAppTemplate::firstOrCreate(
                ['business_id' => $businessId, 'key' => $tpl['key']],
                array_merge($tpl, ['business_id' => $businessId])
            );
        }
    }
}
