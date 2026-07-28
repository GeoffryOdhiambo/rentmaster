<?php

namespace App\Support;

use App\Models\Business;
use App\Models\CommunicationLog;
use App\Models\WhatsAppTemplate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CommunicationService
{
    public function send(
        Business $business,
        string $channel,
        string $recipient,
        string $message,
        string $type = 'single',
        array $meta = []
    ): CommunicationLog {
        $channel = strtolower(trim($channel));

        $log = CommunicationLog::create([
            'business_id' => $business->id,
            'user_id' => Auth::id(),
            'channel' => $channel,
            'type' => $type,
            'recipient' => $recipient,
            'message' => $message,
            'status' => 'pending',
            'meta' => $meta ?: null,
        ]);

        try {
            if ($channel === 'sms') {
                if ($business->enable_sms !== null && ! $business->enable_sms) {
                    return $this->markFailed($log, 'SMS disabled for this workspace.');
                }

                [$sent, $response] = $this->sendSms($business, $recipient, $message);

                return $sent
                    ? $this->markSent($log, $response)
                    : $this->markFailed($log, $response ?: 'SMS send failed.');
            }

            if ($channel === 'whatsapp') {
                if ($business->enable_whatsapp !== null && ! $business->enable_whatsapp) {
                    return $this->markFailed($log, 'WhatsApp disabled for this workspace.');
                }

                [$sent, $response, $providerMeta] = $this->sendWhatsApp($business, $recipient, $message, $type, $meta);
                if (! empty($providerMeta)) {
                    $log->meta = array_merge($log->meta ?? [], $providerMeta);
                }

                return $sent
                    ? $this->markSent($log, $response)
                    : $this->markFailed($log, $response ?: 'WhatsApp send failed.');
            }

            if ($channel === 'email') {
                [$sent, $response] = $this->sendEmail($business, $recipient, $message, $meta);

                return $sent
                    ? $this->markSent($log, $response)
                    : $this->markFailed($log, $response ?: 'Email send failed.');
            }

            return $this->markFailed($log, 'Unsupported channel.');
        } catch (\Throwable $e) {
            Log::warning('Communication send failed', [
                'business_id' => $business->id,
                'channel' => $channel,
                'error' => $e->getMessage(),
            ]);

            return $this->markFailed($log, $e->getMessage());
        }
    }

    private function sendSms(Business $business, ?string $phone, string $message): array
    {
        $phone = self::normalizePhone($phone);
        if (! $phone) {
            return [false, 'Invalid phone number.'];
        }

        $provider = strtolower((string) ($business->sms_provider ?: env('SMS_PROVIDER', 'africastalking')));

        if ($provider === 'africastalking') {
            return $this->sendAfricasTalking($business, $phone, $message);
        }

        if ($provider === 'textsms') {
            return $this->sendTextSms($business, $phone, $message);
        }

        return [false, "SMS provider '{$provider}' not supported."];
    }

    private function sendAfricasTalking(Business $business, string $phone, string $message): array
    {
        $username = $business->sms_username ?: env('AFRICASTALKING_USERNAME');
        $apiKey = $business->sms_api_key ?: env('AFRICASTALKING_API_KEY');
        $from = $business->sms_sender_id ?: env('AFRICASTALKING_FROM');
        $url = env('AFRICASTALKING_SMS_URL', 'https://api.africastalking.com/version1/messaging');

        if (! $username || ! $apiKey) {
            return [false, 'Africa\'s Talking credentials missing.'];
        }

        try {
            $resp = Http::withHeaders([
                'apiKey' => $apiKey,
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])->asForm()->post($url, [
                'username' => $username,
                'to' => $phone,
                'message' => $message,
                'from' => $from,
            ]);

            if (! $resp->successful()) {
                return [false, (string) ($resp->body() ?: 'Africa\'s Talking send failed.')];
            }

            return [true, 'sent'];
        } catch (\Throwable $e) {
            Log::warning('Africa\'s Talking send failed', ['error' => $e->getMessage()]);
            return [false, 'Africa\'s Talking send failed.'];
        }
    }

    private function sendTextSms(Business $business, string $phone, string $message): array
    {
        $apiKey = $business->sms_api_key ?: env('TEXTSMS_API_KEY');
        $partnerId = $business->sms_username ?: env('TEXTSMS_PARTNER_ID');
        $shortcode = $business->sms_sender_id ?: env('TEXTSMS_SHORTCODE');
        $url = env('TEXTSMS_SMS_URL', 'https://sms.textsms.co.ke/api/services/sendsms/');

        if (! $apiKey || ! $partnerId || ! $shortcode) {
            return [false, 'TextSMS credentials missing.'];
        }

        try {
            $resp = Http::asJson()->post($url, [
                'apikey' => $apiKey,
                'partnerID' => $partnerId,
                'message' => $message,
                'shortcode' => $shortcode,
                'mobile' => $phone,
            ]);

            if (! $resp->successful()) {
                return [false, (string) ($resp->body() ?: 'TextSMS send failed.')];
            }

            return [true, 'sent'];
        } catch (\Throwable $e) {
            Log::warning('TextSMS send failed', ['error' => $e->getMessage()]);
            return [false, 'TextSMS send failed.'];
        }
    }

    private function sendWhatsApp(
        Business $business,
        ?string $phone,
        string $message,
        string $type = 'single',
        array $meta = []
    ): array {
        $phone = self::normalizePhone($phone);
        if (! $phone) {
            return [false, 'Invalid phone number.', null];
        }

        $provider = strtolower(trim((string) ($business->whatsapp_provider ?? '')));
        if (! $provider || ! $business->whatsapp_token || ! $business->whatsapp_phone_number) {
            return [false, 'WhatsApp provider not configured.', null];
        }

        $providerKey = str_replace(' ', '', $provider);
        if (in_array($providerKey, ['meta', 'whatsapp', 'facebook', 'cloud'], true)) {
            return $this->sendWhatsAppMeta($business, $phone, $message, $type, $meta);
        }

        return [false, "WhatsApp provider '{$provider}' not supported.", null];
    }

    private function sendEmail(Business $business, ?string $email, string $message, array $meta = []): array
    {
        $email = trim((string) $email);
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [false, 'Invalid email address.'];
        }

        $subject = trim((string) ($meta['subject'] ?? ''));
        if ($subject === '') {
            $subject = trim((string) ($business->name ?? config('app.name', 'RentalMaster'))) . ' notice';
        }

        try {
            Mail::raw($message, function ($mail) use ($business, $email, $subject) {
                $mail->to($email)->subject($subject);

                $replyTo = trim((string) ($business->email ?? ''));
                if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                    $mail->replyTo($replyTo);
                }
            });

            return [true, 'sent'];
        } catch (\Throwable $e) {
            Log::warning('Email send failed', [
                'business_id' => $business->id,
                'error' => $e->getMessage(),
            ]);

            return [false, 'Email send failed.'];
        }
    }

    private function sendWhatsAppMeta(Business $business, string $phone, string $message, string $type, array $meta): array
    {
        $token = trim((string) $business->whatsapp_token);
        $phoneNumberId = trim((string) $business->whatsapp_phone_number);
        if ($token === '' || $phoneNumberId === '') {
            return [false, 'WhatsApp provider not configured.', null];
        }

        $baseUrl = rtrim((string) env('WHATSAPP_GRAPH_URL', 'https://graph.facebook.com'), '/');
        $version = trim((string) env('WHATSAPP_GRAPH_VERSION', 'v22.0'), '/');
        $url = $baseUrl . '/' . $version . '/' . $phoneNumberId . '/messages';

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $phone,
        ];

        $templateName = trim((string) ($meta['template_name'] ?? $meta['template'] ?? $meta['template_key'] ?? $meta['key'] ?? ''));
        $messageTemplateName = '';
        if ($templateName === '' && preg_match('/^template\\s*:\\s*([a-zA-Z0-9_\\-\\.]+)/', $message, $matches)) {
            $messageTemplateName = $matches[1] ?? '';
        }
        $useTemplate = $type === 'template' || $templateName !== '' || $messageTemplateName !== '';

        if ($useTemplate) {
            if ($templateName === '') {
                $templateName = $messageTemplateName !== '' ? $messageTemplateName : trim($message);
            }
            if ($templateName === '') {
                return [false, 'WhatsApp template name missing.', null];
            }

            $language = trim((string) ($meta['template_language'] ?? $meta['language'] ?? $business->whatsapp_default_language ?? env('WHATSAPP_TEMPLATE_LANGUAGE', 'en_US')));
            if ($language === '') {
                $language = 'en_US';
            }

            $template = [
                'name' => $templateName,
                'language' => ['code' => $language],
            ];

            $components = null;
            $templateKey = trim((string) ($meta['template_key'] ?? $meta['key'] ?? $templateName));
            $templateModel = null;

            if ($templateKey !== '') {
                $templateModel = WhatsAppTemplate::query()
                    ->where('business_id', $business->id)
                    ->where('key', $templateKey)
                    ->first();
            }

            if (isset($meta['template_components']) && is_array($meta['template_components'])) {
                $components = $meta['template_components'];
            } elseif ($templateModel) {
                $components = $this->buildTemplateComponentsFromModel($templateModel, $meta);
            } elseif (isset($meta['template_params']) && is_array($meta['template_params'])) {
                $components = $this->buildTemplateParams((array) $meta['template_params']);
            }

            if ($components) {
                if ($templateModel && $this->templateComponentsHaveEmptyText($components)) {
                    return [false, 'Template parameters are missing or empty.', null];
                }
                $template['components'] = $components;
            }

            $payload['type'] = 'template';
            $payload['template'] = $template;
        } else {
            $payload['type'] = 'text';
            $payload['text'] = [
                'body' => $message,
            ];
        }

        try {
            $resp = Http::withToken($token)
                ->acceptJson()
                ->post($url, $payload);

            if (! $resp->successful()) {
                $body = $resp->json();
                return [false, $this->formatWhatsAppError((array) $body), null];
            }

            $body = $resp->json();
            $providerMessageId = $body['messages'][0]['id'] ?? null;

            $metaOut = $providerMessageId ? ['provider_message_id' => $providerMessageId] : null;
            $response = $providerMessageId ?: 'sent';

            return [true, $response, $metaOut];
        } catch (\Throwable $e) {
            Log::warning('WhatsApp send failed', [
                'business_id' => $business->id,
                'error' => $e->getMessage(),
            ]);
            return [false, 'WhatsApp send failed.', null];
        }
    }

    private function buildTemplateParams(array $params): ?array
    {
        $values = array_values($params);
        $values = array_filter($values, fn ($value) => $value !== null && $value !== '');
        if ($values === []) {
            return null;
        }

        $parameters = array_map(fn ($value) => [
            'type' => 'text',
            'text' => (string) $value,
        ], $values);

        return [[
            'type' => 'body',
            'parameters' => $parameters,
        ]];
    }

    private function buildTemplateComponentsFromModel(WhatsAppTemplate $template, array $meta): ?array
    {
        $components = [];

        $headerKeys = $this->extractTemplateKeys((string) ($template->header ?? ''));
        if ($headerKeys !== []) {
            $components[] = [
                'type' => 'header',
                'parameters' => $this->buildTemplateParametersFromKeys($headerKeys, $meta),
            ];
        }

        $bodyKeys = $this->extractTemplateKeys((string) ($template->body ?? ''));
        if ($bodyKeys !== []) {
            $components[] = [
                'type' => 'body',
                'parameters' => $this->buildTemplateParametersFromKeys($bodyKeys, $meta),
            ];
        }

        return $components === [] ? null : $components;
    }

    private function buildTemplateParametersFromKeys(array $keys, array $meta): array
    {
        $parameters = [];
        $ordered = [];
        if (isset($meta['template_params']) && is_array($meta['template_params'])) {
            $ordered = array_values($meta['template_params']);
        }

        $fallbackMessage = isset($meta['message']) ? trim((string) $meta['message']) : '';
        $fallbackUsed = false;

        foreach ($keys as $key) {
            $value = null;
            if (array_key_exists($key, $meta) && $meta[$key] !== null && $meta[$key] !== '') {
                $value = (string) $meta[$key];
            } elseif (ctype_digit((string) $key)) {
                $index = (int) $key - 1;
                if ($index >= 0 && $index < count($ordered) && $ordered[$index] !== '') {
                    $value = (string) $ordered[$index];
                } elseif ($fallbackMessage !== '' && ! $fallbackUsed) {
                    $value = $fallbackMessage;
                    $fallbackUsed = true;
                }
            } elseif ($key === 'message' && $fallbackMessage !== '') {
                $value = $fallbackMessage;
                $fallbackUsed = true;
            } elseif ($fallbackMessage !== '' && ! $fallbackUsed && count($keys) === 1) {
                $value = $fallbackMessage;
                $fallbackUsed = true;
            }

            if ($value === null) {
                $value = '';
            }
            $parameters[] = [
                'type' => 'text',
                'text' => $value,
            ];
        }

        return $parameters;
    }

    private function templateComponentsHaveEmptyText(array $components): bool
    {
        foreach ($components as $component) {
            if (! is_array($component)) {
                continue;
            }
            $parameters = $component['parameters'] ?? null;
            if (! is_array($parameters)) {
                continue;
            }
            foreach ($parameters as $parameter) {
                if (! is_array($parameter)) {
                    continue;
                }
                if (($parameter['type'] ?? '') !== 'text') {
                    continue;
                }
                if (trim((string) ($parameter['text'] ?? '')) === '') {
                    return true;
                }
            }
        }

        return false;
    }

    private function formatWhatsAppError(array $body): string
    {
        $error = is_array($body['error'] ?? null) ? $body['error'] : [];
        $message = trim((string) ($error['error_user_msg'] ?? $error['message'] ?? 'WhatsApp send failed.'));
        $details = trim((string) ($error['error_data']['details'] ?? $error['error_data']['message'] ?? ''));
        $code = $error['code'] ?? null;
        $subcode = $error['error_subcode'] ?? null;

        $parts = array_filter([$message, $details], fn ($part) => $part !== '');
        if ($code !== null && $code !== '') {
            $suffix = '(code ' . $code;
            if ($subcode !== null && $subcode !== '') {
                $suffix .= ', subcode ' . $subcode;
            }
            $suffix .= ')';
            $parts[] = $suffix;
        }

        return implode(' ', $parts);
    }

    private function extractTemplateKeys(string $template): array
    {
        if ($template === '') {
            return [];
        }

        if (! preg_match_all('/{{\\s*([a-zA-Z0-9_]+)\\s*}}/', $template, $matches)) {
            return [];
        }

        return $matches[1] ?? [];
    }

    private function markSent(CommunicationLog $log, ?string $response = null): CommunicationLog
    {
        $log->status = 'sent';
        $log->response = $response;
        $log->save();

        return $log;
    }

    private function markFailed(CommunicationLog $log, ?string $response = null): CommunicationLog
    {
        $log->status = 'failed';
        $log->response = $response;
        $log->save();

        return $log;
    }

    private static function normalizePhone(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }
        $digits = preg_replace('/\\D+/', '', $phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '254' . substr($digits, 1);
        } elseif (str_starts_with($digits, '7')) {
            $digits = '254' . $digits;
        }

        return $digits;
    }
}
