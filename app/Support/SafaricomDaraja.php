<?php

namespace App\Support;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SafaricomDaraja
{
    private static function formatUrl(string $url): string
    {
        if ($url === '') {
            return $url;
        }

        return preg_match('/^https?:\\/\\//i', $url) ? $url : 'https://' . ltrim($url, '/');
    }

    private static function resolveConfig(array $config = []): array
    {
        return [
            'base_url' => rtrim((string) ($config['base_url'] ?? env('MPESA_BASE_URL')), '/'),
            'consumer_key' => $config['consumer_key'] ?? env('MPESA_CONSUMER_KEY'),
            'consumer_secret' => $config['consumer_secret'] ?? env('MPESA_CONSUMER_SECRET'),
            'short_code' => $config['short_code'] ?? $config['paybill'] ?? env('MPESA_SHORTCODE'),
            'passkey' => $config['passkey'] ?? env('MPESA_PASSKEY'),
            'callback_url' => self::formatUrl((string) ($config['callback_url'] ?? env('MPESA_STK_CALLBACK_URL'))),
        ];
    }

    public static function getAccessToken(array $config = []): ?string
    {
        $cfg = self::resolveConfig($config);
        $consumerKey = $cfg['consumer_key'];
        $consumerSecret = $cfg['consumer_secret'];
        $baseUrl = $cfg['base_url'];

        if (! $consumerKey || ! $consumerSecret || ! $baseUrl) {
            Log::error('M-PESA: missing consumer credentials or base url.');
            return null;
        }

        $url = $baseUrl . '/oauth/v1/generate?grant_type=client_credentials';

        try {
            $response = Http::withBasicAuth($consumerKey, $consumerSecret)->get($url)->json();
            if (! empty($response['access_token'])) {
                return $response['access_token'];
            }
        } catch (Exception $e) {
            Log::error('M-PESA: failed to obtain access token', ['error' => $e->getMessage()]);
        }

        Log::error('M-PESA: token response invalid', ['response' => $response ?? null]);

        return null;
    }

    public static function stkPushRequest(string $phoneNumber, float $amount, string $reference, string $description = 'Payment', array $config = []): array
    {
        $cfg = self::resolveConfig($config);
        $accessToken = self::getAccessToken($cfg);
        if (! $accessToken) {
            return ['status' => 'error', 'message' => 'Failed to retrieve access token.'];
        }

        $baseUrl = $cfg['base_url'];
        $shortCode = $cfg['short_code'];
        $passKey = $cfg['passkey'];
        $callbackUrl = $cfg['callback_url'];

        if (! $shortCode || ! $passKey || ! $callbackUrl) {
            return ['status' => 'error', 'message' => 'Missing shortcode, passkey, or callback URL.'];
        }

        $timestamp = now()->format('YmdHis');
        $password = base64_encode($shortCode . $passKey . $timestamp);

        $payload = [
            'BusinessShortCode' => $shortCode,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'TransactionType' => 'CustomerPayBillOnline',
            'Amount' => $amount,
            'PartyA' => $phoneNumber,
            'PartyB' => $shortCode,
            'PhoneNumber' => $phoneNumber,
            'CallBackURL' => $callbackUrl,
            'AccountReference' => $reference,
            'TransactionDesc' => $description,
        ];

        try {
            $response = Http::withToken($accessToken)->post($baseUrl . '/mpesa/stkpush/v1/processrequest', $payload);
            $body = $response->json();
            $responseCode = $body['ResponseCode'] ?? null;
            $responseDescription = strtolower(trim($body['ResponseDescription'] ?? $body['CustomerMessage'] ?? ''));
            $processedMessage = 'the service request is processed successfully.';

            if ($response->successful() && (string) $responseCode === '0') {
                return ['status' => 'success', 'data' => $body];
            }

            if ($responseDescription === $processedMessage) {
                Log::info('M-PESA STK push marked success by message', ['body' => $body]);
                return ['status' => 'success', 'data' => $body];
            }

            Log::error('M-PESA STK push failed', ['body' => $body]);
            return ['status' => 'error', 'message' => $body['errorMessage'] ?? 'STK push failed.', 'data' => $body];
        } catch (Exception $e) {
            Log::error('M-PESA STK push exception', ['error' => $e->getMessage()]);
            return ['status' => 'error', 'message' => 'STK push failed: ' . $e->getMessage()];
        }
    }

    public static function validateStkTransaction(string $checkoutRequestId, array $config = []): array
    {
        $cfg = self::resolveConfig($config);
        $accessToken = self::getAccessToken($cfg);
        if (! $accessToken) {
            return ['status' => 'error', 'message' => 'Failed to retrieve access token.'];
        }

        $shortCode = $cfg['short_code'];
        $passKey = $cfg['passkey'];
        $timestamp = now()->format('YmdHis');
        $password = base64_encode($shortCode . $passKey . $timestamp);
        $url = $cfg['base_url'] . '/mpesa/stkpushquery/v1/query';

        try {
            $response = Http::withToken($accessToken)->post($url, [
                'BusinessShortCode' => $shortCode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'CheckoutRequestID' => $checkoutRequestId,
            ]);

            $body = $response->json();
            Log::info('M-PESA STK query response', ['body' => $body]);

            if ($response->successful() && isset($body['ResultCode'])) {
                $code = (string) $body['ResultCode'];
                return [
                    'status' => $code === '0' ? 'success' : 'error',
                    'resultCode' => $body['ResultCode'],
                    'message' => $body['ResultDesc'] ?? null,
                    'data' => $body,
                ];
            }

            if (isset($body['errorMessage'])) {
                return ['status' => 'error', 'message' => $body['errorMessage'], 'data' => $body];
            }

            return ['status' => 'error', 'message' => 'STK validation response unexpected.', 'data' => $body];
        } catch (Exception $e) {
            Log::error('M-PESA STK query exception', ['error' => $e->getMessage()]);
            return ['status' => 'error', 'message' => 'STK validation failed: ' . $e->getMessage()];
        }
    }
}

