<?php

namespace App\Http\Controllers;

use App\Models\CommunicationLog;
use App\Models\SmsTemplate;
use App\Models\WhatsAppTemplate;
use App\Support\BusinessContext;
use App\Support\CommunicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunicationsController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $filter = strtolower((string) $request->query('filter', 'all'));

        $logsQuery = CommunicationLog::query()
            ->where('business_id', $business->id)
            ->orderByDesc('created_at');

        if ($filter === 'triggers') {
            $logsQuery->where('type', 'trigger');
        }

        $logs = $logsQuery->paginate(30)->withQueryString();

        return view('communications.index', [
            'business' => $business,
            'logs' => $logs,
            'templates' => SmsTemplate::query()
                ->where('business_id', $business->id)
                ->orderBy('name')
                ->get(),
            'whatsappTemplates' => WhatsAppTemplate::query()
                ->where('business_id', $business->id)
                ->orderBy('name')
                ->get(),
            'activeFilter' => $filter,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $errorBag = trim((string) $request->input('error_bag', ''));
        $bagName = $errorBag !== '' ? $errorBag : 'default';

        $rules = [
            'channel' => ['required', 'in:sms,whatsapp,email'],
            'recipient' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:500'],
            'type' => ['nullable', 'string', 'max:50'],
            'template_name' => ['nullable', 'string', 'max:100'],
            'template_language' => ['nullable', 'string', 'max:20'],
            'template_params' => ['nullable', 'string', 'max:500'],
            'invoice_id' => ['nullable', 'integer'],
            'redirect_to' => ['nullable', 'string', 'max:2048'],
        ];

        $data = $errorBag !== ''
            ? $request->validateWithBag($bagName, $rules)
            : $request->validate($rules);

        $channel = $data['channel'];
        $message = trim((string) ($data['message'] ?? ''));
        $subject = trim((string) ($data['subject'] ?? ''));
        $templateName = trim((string) ($data['template_name'] ?? ''));
        $templateParamsRaw = trim((string) ($data['template_params'] ?? ''));
        $redirectTo = isset($data['redirect_to']) ? trim((string) $data['redirect_to']) : '';
        $defaultTemplate = trim((string) ($business->whatsapp_default_template ?? ''));
        $defaultLanguage = trim((string) ($business->whatsapp_default_language ?? ''));

        if ($channel === 'email') {
            if (! filter_var($data['recipient'], FILTER_VALIDATE_EMAIL)) {
                return back()->withErrors(['recipient' => 'A valid email address is required.'], $bagName)->withInput();
            }
            if ($message === '') {
                return back()->withErrors(['message' => 'Message is required for email.'], $bagName)->withInput();
            }
        }

        if ($channel === 'sms' && $message === '') {
            return back()->withErrors(['message' => 'Message is required for SMS.'], $bagName)->withInput();
        }

        if ($channel === 'whatsapp' && $templateName === '' && $defaultTemplate !== '') {
            $templateName = $defaultTemplate;
        }

        if ($channel === 'whatsapp' && $templateName === '' && $message === '') {
            return back()->withErrors(['message' => 'Message or WhatsApp template name is required.'], $bagName)->withInput();
        }

        if ($message === '' && $templateName !== '') {
            $message = 'template:' . $templateName;
        }

        $meta = [];
        if ($templateName !== '') {
            $paramData = $this->parseTemplateParams($templateParamsRaw);
            $meta = $paramData['named'];
            if (!empty($paramData['ordered'])) {
                $meta['template_params'] = $paramData['ordered'];
            }

            $meta['template_name'] = $templateName;
            $meta['template_key'] = $templateName;

            if ($message !== '') {
                $meta['message'] = $message;
            }

            $templateLanguage = trim((string) ($data['template_language'] ?? ''));
            if ($templateLanguage === '' && $defaultLanguage !== '') {
                $templateLanguage = $defaultLanguage;
            }
            if ($templateLanguage !== '') {
                $meta['template_language'] = $templateLanguage;
            }
        }
        if ($subject !== '') {
            $meta['subject'] = $subject;
        }

        if (!empty($data['invoice_id'])) {
            $meta['invoice_id'] = (int) $data['invoice_id'];
        }

        $type = $data['type'] ?? 'single';
        if ($channel === 'whatsapp' && $templateName !== '') {
            $type = 'template';
        }

        $service = new CommunicationService();
        $log = $service->send($business, $channel, $data['recipient'], $message, $type, $meta);

        if ($log->status !== 'sent') {
            return back()->withErrors(['message' => $log->response ?: 'Message could not be sent.'], $bagName)->withInput();
        }

        if ($redirectTo !== '') {
            $requestHost = $request->getHost();
            $redirectHost = parse_url($redirectTo, PHP_URL_HOST);

            if ($redirectHost === null && str_starts_with($redirectTo, '/')) {
                return redirect($redirectTo)->with('status', 'Message sent and logged.');
            }

            if ($redirectHost !== null && $requestHost !== '' && strcasecmp($redirectHost, $requestHost) === 0) {
                return redirect()->to($redirectTo)->with('status', 'Message sent and logged.');
            }
        }

        return redirect()
            ->route('communications.index')
            ->with('status', 'Message sent and logged.');
    }

    private function parseTemplateParams(string $raw): array
    {
        $raw = trim($raw);
        if ($raw === '') {
            return ['named' => [], 'ordered' => []];
        }

        $parts = array_values(array_filter(array_map('trim', explode(',', $raw)), fn ($v) => $v !== ''));
        $named = [];
        $ordered = [];

        foreach ($parts as $part) {
            if (str_contains($part, '=')) {
                [$key, $value] = array_map('trim', explode('=', $part, 2));
                if ($key !== '' && $value !== '') {
                    $named[$key] = $value;
                }
                continue;
            }

            if (str_contains($part, ':')) {
                [$key, $value] = array_map('trim', explode(':', $part, 2));
                if ($key !== '' && $value !== '') {
                    $named[$key] = $value;
                }
                continue;
            }

            $ordered[] = $part;
        }

        return ['named' => $named, 'ordered' => $ordered];
    }
}
