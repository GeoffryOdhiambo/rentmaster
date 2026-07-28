<?php

namespace Tests\Unit;

use App\Support\Zivo\ZivoPayClient;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ZivoPayClientTest extends TestCase
{
    public function test_create_invoice_returns_success_shape(): void
    {
        Http::fake([
            'https://zivo.test/api/zivo/zivopay/invoices' => Http::response([
                'ok' => true,
                'invoice' => [
                    'invoice_number' => 'ZV-12-260715-AB123',
                    'amount' => 12500,
                    'paid_amount' => 0,
                    'balance' => 12500,
                    'status' => 'pending',
                    'public_url' => 'https://zivo.test/zchat/pay/abc',
                ],
            ], 200),
        ]);

        $response = ZivoPayClient::createInvoice('Solomon', '254742097330', [
            ['description' => 'Subscription - Starter', 'quantity' => 1, 'unit_price' => 12500],
        ], 'BIZ1-SUB-202607-0001');

        $this->assertSame('success', $response['status']);
        $this->assertSame('ZV-12-260715-AB123', $response['data']['invoice_number']);
        $this->assertSame('pending', $response['data']['status']);
    }

    public function test_create_invoice_returns_error_on_401(): void
    {
        Http::fake([
            'https://zivo.test/api/zivo/zivopay/invoices' => Http::response([
                'message' => 'Invalid credentials',
            ], 401),
        ]);

        $response = ZivoPayClient::createInvoice('Solomon', '254742097330', [
            ['description' => 'Subscription - Starter', 'quantity' => 1, 'unit_price' => 12500],
        ]);

        $this->assertSame('error', $response['status']);
        $this->assertSame('Invalid credentials', $response['message']);
    }

    public function test_create_invoice_returns_error_on_423_billing_paused(): void
    {
        Http::fake([
            'https://zivo.test/api/zivo/zivopay/invoices' => Http::response([
                'message' => 'Billing paused',
            ], 423),
        ]);

        $response = ZivoPayClient::createInvoice('Solomon', '254742097330', [
            ['description' => 'Subscription - Starter', 'quantity' => 1, 'unit_price' => 12500],
        ]);

        $this->assertSame('error', $response['status']);
        $this->assertSame('Billing paused', $response['message']);
    }

    public function test_get_invoice_status_returns_success_shape(): void
    {
        Http::fake([
            'https://zivo.test/api/zivo/zivopay/invoices/*' => Http::response([
                'ok' => true,
                'invoice' => [
                    'invoice_number' => 'ZV-12-260715-AB123',
                    'amount' => 12500,
                    'paid_amount' => 12500,
                    'balance' => 0,
                    'status' => 'paid',
                ],
            ], 200),
        ]);

        $response = ZivoPayClient::getInvoiceStatus('ZV-12-260715-AB123');

        $this->assertSame('success', $response['status']);
        $this->assertSame('paid', $response['data']['status']);
        $this->assertSame(12500, $response['data']['paid_amount']);
    }

    public function test_trigger_stk_push_returns_error_on_422_validation(): void
    {
        Http::fake([
            'https://zivo.test/api/zivo/zivopay/invoices/*' => Http::response([
                'message' => 'Validation failed',
            ], 422),
        ]);

        $response = ZivoPayClient::triggerStkPush('ZV-12-260715-AB123', 12500, '254742097330');

        $this->assertSame('error', $response['status']);
        $this->assertSame('Validation failed', $response['message']);
    }
}
