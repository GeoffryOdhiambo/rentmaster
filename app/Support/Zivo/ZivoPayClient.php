<?php

namespace App\Support\Zivo;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZivoPayClient
{
    private static function resolveConfig(array $config = []): array
    {
        return [
            'base_url' => rtrim((string) ($config['base_url'] ?? env('ZIVOPAY_BASE_URL', 'https://zivo.co.ke')), '/'),
            'partner_id' => $config['partner_id'] ?? env('ZIVOPAY_PARTNER_ID'),
            'api_key' => $config['api_key'] ?? env('ZIVOPAY_API_KEY'),
            'workspace_id' => $config['workspace_id'] ?? env('ZIVOPAY_WORKSPACE_ID'),
        ];
    }

    private static function errorMessage(array $body, int $status): string
    {
        return $body['message'] ?? $body['error'] ?? ('ZivoPay request failed with status ' . $status . '.');
    }

    public static function createInvoice(string $customerName, string $phone, array $items, ?string $externalId = null, array $config = []): array
    {
        $cfg = self::resolveConfig($config);

        if (! $cfg['partner_id'] || ! $cfg['api_key']) {
            return ['status' => 'error', 'message' => 'Missing ZivoPay partner ID or API key.'];
        }

        $payload = array_filter([
            'partnerID' => $cfg['partner_id'],
            'workspace_id' => $cfg['workspace_id'],
            'customer_name' => $customerName,
            'phone' => $phone,
            'external_id' => $externalId,
            'items' => $items,
        ], fn ($value) => $value !== null && $value !== '');

        try {
            $response = Http::withToken($cfg['api_key'])
                ->post($cfg['base_url'] . '/api/zivo/zivopay/invoices', $payload);

            $body = $response->json() ?? [];

            if ($response->successful() && ($body['ok'] ?? false)) {
                return ['status' => 'success', 'data' => $body['invoice'] ?? $body];
            }

            Log::error('ZivoPay create invoice failed', ['status' => $response->status(), 'body' => $body]);
            return ['status' => 'error', 'message' => self::errorMessage($body, $response->status()), 'data' => $body];
        } catch (Exception $e) {
            Log::error('ZivoPay create invoice exception', ['error' => $e->getMessage()]);
            return ['status' => 'error', 'message' => 'ZivoPay create invoice failed: ' . $e->getMessage()];
        }
    }

    public static function listInvoices(array $filters = [], array $config = []): array
    {
        $cfg = self::resolveConfig($config);

        if (! $cfg['partner_id'] || ! $cfg['api_key']) {
            return ['status' => 'error', 'message' => 'Missing ZivoPay partner ID or API key.'];
        }

        $query = array_filter(array_merge([
            'partnerID' => $cfg['partner_id'],
            'workspace_id' => $cfg['workspace_id'],
        ], $filters), fn ($value) => $value !== null && $value !== '');

        try {
            $response = Http::withToken($cfg['api_key'])
                ->get($cfg['base_url'] . '/api/zivo/zivopay/invoices', $query);

            $body = $response->json() ?? [];

            if ($response->successful() && ($body['ok'] ?? false)) {
                return ['status' => 'success', 'data' => $body['invoices'] ?? $body];
            }

            Log::error('ZivoPay list invoices failed', ['status' => $response->status(), 'body' => $body]);
            return ['status' => 'error', 'message' => self::errorMessage($body, $response->status()), 'data' => $body];
        } catch (Exception $e) {
            Log::error('ZivoPay list invoices exception', ['error' => $e->getMessage()]);
            return ['status' => 'error', 'message' => 'ZivoPay list invoices failed: ' . $e->getMessage()];
        }
    }

    public static function sendPaymentLink(string $invoiceNumber, string $phone, array $config = []): array
    {
        $cfg = self::resolveConfig($config);

        if (! $cfg['partner_id'] || ! $cfg['api_key']) {
            return ['status' => 'error', 'message' => 'Missing ZivoPay partner ID or API key.'];
        }

        $payload = array_filter([
            'partnerID' => $cfg['partner_id'],
            'workspace_id' => $cfg['workspace_id'],
            'phone' => $phone,
        ], fn ($value) => $value !== null && $value !== '');

        try {
            $response = Http::withToken($cfg['api_key'])
                ->post($cfg['base_url'] . '/api/zivo/zivopay/invoices/' . rawurlencode($invoiceNumber) . '/send', $payload);

            $body = $response->json() ?? [];

            if ($response->successful() && ($body['ok'] ?? false)) {
                return ['status' => 'success', 'data' => $body];
            }

            Log::error('ZivoPay send payment link failed', ['status' => $response->status(), 'body' => $body]);
            return ['status' => 'error', 'message' => self::errorMessage($body, $response->status()), 'data' => $body];
        } catch (Exception $e) {
            Log::error('ZivoPay send payment link exception', ['error' => $e->getMessage()]);
            return ['status' => 'error', 'message' => 'ZivoPay send payment link failed: ' . $e->getMessage()];
        }
    }

    public static function triggerStkPush(string $invoiceNumber, float $amount, string $phone, array $config = []): array
    {
        $cfg = self::resolveConfig($config);

        if (! $cfg['partner_id'] || ! $cfg['api_key']) {
            return ['status' => 'error', 'message' => 'Missing ZivoPay partner ID or API key.'];
        }

        $payload = array_filter([
            'partnerID' => $cfg['partner_id'],
            'workspace_id' => $cfg['workspace_id'],
            'amount' => $amount,
            'phone' => $phone,
        ], fn ($value) => $value !== null && $value !== '');

        try {
            $response = Http::withToken($cfg['api_key'])
                ->post($cfg['base_url'] . '/api/zivo/zivopay/invoices/' . rawurlencode($invoiceNumber) . '/stk-push', $payload);

            $body = $response->json() ?? [];

            if ($response->successful() && ($body['ok'] ?? false)) {
                return ['status' => 'success', 'data' => $body];
            }

            Log::error('ZivoPay STK push failed', ['status' => $response->status(), 'body' => $body]);
            return ['status' => 'error', 'message' => self::errorMessage($body, $response->status()), 'data' => $body];
        } catch (Exception $e) {
            Log::error('ZivoPay STK push exception', ['error' => $e->getMessage()]);
            return ['status' => 'error', 'message' => 'ZivoPay STK push failed: ' . $e->getMessage()];
        }
    }

    public static function getInvoiceStatus(string $invoiceNumber, array $config = []): array
    {
        $cfg = self::resolveConfig($config);

        if (! $cfg['partner_id'] || ! $cfg['api_key']) {
            return ['status' => 'error', 'message' => 'Missing ZivoPay partner ID or API key.'];
        }

        $query = array_filter([
            'partnerID' => $cfg['partner_id'],
            'workspace_id' => $cfg['workspace_id'],
        ], fn ($value) => $value !== null && $value !== '');

        try {
            $response = Http::withToken($cfg['api_key'])
                ->get($cfg['base_url'] . '/api/zivo/zivopay/invoices/' . rawurlencode($invoiceNumber), $query);

            $body = $response->json() ?? [];

            if ($response->successful() && ($body['ok'] ?? false)) {
                return ['status' => 'success', 'data' => $body['invoice'] ?? $body];
            }

            Log::error('ZivoPay invoice status failed', ['status' => $response->status(), 'body' => $body]);
            return ['status' => 'error', 'message' => self::errorMessage($body, $response->status()), 'data' => $body];
        } catch (Exception $e) {
            Log::error('ZivoPay invoice status exception', ['error' => $e->getMessage()]);
            return ['status' => 'error', 'message' => 'ZivoPay invoice status failed: ' . $e->getMessage()];
        }
    }

    public static function getPaymentStatus(string $paymentReference, array $config = []): array
    {
        $cfg = self::resolveConfig($config);

        if (! $cfg['partner_id'] || ! $cfg['api_key']) {
            return ['status' => 'error', 'message' => 'Missing ZivoPay partner ID or API key.'];
        }

        $query = array_filter([
            'partnerID' => $cfg['partner_id'],
            'workspace_id' => $cfg['workspace_id'],
        ], fn ($value) => $value !== null && $value !== '');

        try {
            $response = Http::withToken($cfg['api_key'])
                ->get($cfg['base_url'] . '/api/zivo/zivopay/payments/' . rawurlencode($paymentReference), $query);

            $body = $response->json() ?? [];

            if ($response->successful() && ($body['ok'] ?? false)) {
                return ['status' => 'success', 'data' => $body['payment'] ?? $body];
            }

            Log::error('ZivoPay payment status failed', ['status' => $response->status(), 'body' => $body]);
            return ['status' => 'error', 'message' => self::errorMessage($body, $response->status()), 'data' => $body];
        } catch (Exception $e) {
            Log::error('ZivoPay payment status exception', ['error' => $e->getMessage()]);
            return ['status' => 'error', 'message' => 'ZivoPay payment status failed: ' . $e->getMessage()];
        }
    }
}
