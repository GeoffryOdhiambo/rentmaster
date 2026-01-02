<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Support\Billing\ServiceChargeInvoiceGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class InvoiceRolloverGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_generating_new_invoice_closes_previous_and_carries_forward_balance(): void
    {
        $business = Business::create([
            'name' => 'Acme Estate',
            'slug' => 'acme-estate',
            'subdomain' => 'acme',
            'contact_name' => 'Acme Admin',
            'email' => 'acme@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
        ]);

        $resident = Resident::create([
            'business_id' => $business->id,
            'name' => 'John Doe',
            'plot_number' => 'A1',
        ]);

        $issueDate = Carbon::today();

        $charge = ServiceCharge::create([
            'business_id' => $business->id,
            'code' => 'SC-001',
            'name' => 'Service Charge',
            'amount' => 1000,
            'next_due_date' => $issueDate->toDateString(),
            'frequency' => 'monthly',
        ]);

        $previousIssueDate = $issueDate->copy()->subMonthNoOverflow();
        $previousInvoice = Invoice::create([
            'business_id' => $business->id,
            'resident_id' => $resident->id,
            'service_charge_id' => $charge->id,
            'number' => 'INV-' . $previousIssueDate->format('Ymd') . '-001',
            'issue_date' => $previousIssueDate,
            'due_date' => $previousIssueDate->copy()->endOfMonth(),
            'total' => 1000,
            'balance' => 400,
            'status' => 'partial',
            'notes' => 'Previous period invoice',
        ]);

        $previousInvoice->items()->create([
            'business_id' => $business->id,
            'service_charge_id' => $charge->id,
            'description' => 'Service Charge - ' . $previousIssueDate->format('F Y'),
            'quantity' => 1,
            'unit_price' => 1000,
            'line_total' => 1000,
        ]);

        Payment::create([
            'business_id' => $business->id,
            'resident_id' => $resident->id,
            'service_charge_id' => $charge->id,
            'amount' => 600,
            'paid_on' => $previousIssueDate->copy()->addDay()->toDateString(),
            'reference' => 'RCPT-001',
            'method' => 'Cash',
            'invoice_id' => $previousInvoice->id,
        ]);

        $created = app(ServiceChargeInvoiceGenerator::class)->generateForCharge($business, $charge);
        $this->assertSame(1, $created);

        $previousInvoice->refresh();
        $this->assertSame('closed', $previousInvoice->status);
        $this->assertSame(0.0, (float) $previousInvoice->balance);
        $this->assertSame(600.0, (float) $previousInvoice->total);

        $carryForwardItem = InvoiceItem::query()
            ->where('invoice_id', $previousInvoice->id)
            ->where('description', 'like', 'Balance carried forward to%')
            ->first();
        $this->assertNotNull($carryForwardItem);
        $this->assertSame(-400.0, (float) $carryForwardItem->line_total);

        $newInvoice = Invoice::query()
            ->where('business_id', $business->id)
            ->where('resident_id', $resident->id)
            ->where('service_charge_id', $charge->id)
            ->whereDate('issue_date', $issueDate->toDateString())
            ->first();

        $this->assertNotNull($newInvoice);
        $this->assertSame('issued', $newInvoice->status);
        $this->assertSame(1400.0, (float) $newInvoice->total);
        $this->assertSame(1400.0, (float) $newInvoice->balance);

        $bfItem = InvoiceItem::query()
            ->where('invoice_id', $newInvoice->id)
            ->where('description', 'Balance brought forward')
            ->first();
        $this->assertNotNull($bfItem);
        $this->assertSame(400.0, (float) $bfItem->line_total);
    }
}

