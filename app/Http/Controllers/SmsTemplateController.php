<?php

namespace App\Http\Controllers;

use App\Models\SmsTemplate;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmsTemplateController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $this->ensureDefaults($business->id);

        $templates = SmsTemplate::query()
            ->where('business_id', $business->id)
            ->orderBy('name')
            ->paginate(30);

        return view('communications.templates.index', [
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
            'content' => ['required', 'string', 'max:500'],
        ]);

        $data['business_id'] = $business->id;

        SmsTemplate::updateOrCreate(
            ['business_id' => $business->id, 'key' => $data['key']],
            $data
        );

        return back()->with('status', 'Template saved.');
    }

    public function destroy(SmsTemplate $smsTemplate): RedirectResponse
    {
        $businessId = BusinessContext::get()?->id ?? auth()->user()?->business_id;
        abort_unless($businessId && $smsTemplate->business_id === $businessId, 403);

        $smsTemplate->delete();

        return back()->with('status', 'Template deleted.');
    }

    private function ensureDefaults(int $businessId): void
    {
        $defaults = [
            [
                'key' => 'service_charge_due',
                'name' => 'Service Charge Due',
                'content' => 'Hello {{name}}, your service charge for {{estate}} is due on {{due_date}}. Amount: {{amount}}.',
            ],
            [
                'key' => 'service_charge_overdue',
                'name' => 'Service Charge Overdue',
                'content' => 'Hello {{name}}, your service charge for {{estate}} is overdue. Balance: {{balance}}. Please clear by {{due_date}}.',
            ],
            [
                'key' => 'payment_received',
                'name' => 'Payment Received',
                'content' => 'Hi {{name}}, we received {{amount}} for {{estate}}. Ref: {{reference}}. Thank you.',
            ],
            [
                'key' => 'invoice_created',
                'name' => 'Invoice Created',
                'content' => 'Hello {{name}}, invoice {{invoice_number}} for {{estate}} is ready. Amount: {{amount}}. Due: {{due_date}}.',
            ],
            [
                'key' => 'announcement',
                'name' => 'Announcement',
                'content' => '{{estate}} notice: {{message}}',
            ],
            [
                'key' => 'welcome',
                'name' => 'Welcome',
                'content' => 'Welcome {{name}} to {{estate}}. We are glad to have you.',
            ],
        ];

        foreach ($defaults as $tpl) {
            SmsTemplate::firstOrCreate(
                ['business_id' => $businessId, 'key' => $tpl['key']],
                array_merge($tpl, ['business_id' => $businessId])
            );
        }
    }
}
