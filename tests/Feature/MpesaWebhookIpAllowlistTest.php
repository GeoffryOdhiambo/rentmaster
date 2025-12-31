<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MpesaWebhookIpAllowlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_blocks_mpesa_webhooks_from_unknown_ips_when_allowlist_is_set(): void
    {
        $previous = getenv('MPESA_IP_ALLOWLIST');

        putenv('MPESA_IP_ALLOWLIST=1.2.3.4');
        $_ENV['MPESA_IP_ALLOWLIST'] = '1.2.3.4';

        try {
            $this->withServerVariables(['REMOTE_ADDR' => '5.5.5.5'])
                ->postJson('/mpesa/confirmation', [
                    'TransID' => 'QKH12345X',
                    'TransAmount' => '100',
                    'BusinessShortCode' => '000000',
                ])
                ->assertStatus(403);
        } finally {
            if ($previous === false || $previous === null) {
                putenv('MPESA_IP_ALLOWLIST');
                unset($_ENV['MPESA_IP_ALLOWLIST']);
            } else {
                putenv('MPESA_IP_ALLOWLIST=' . $previous);
                $_ENV['MPESA_IP_ALLOWLIST'] = $previous;
            }
        }
    }
}

