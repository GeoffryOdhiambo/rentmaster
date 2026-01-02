<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IntegrationsLandingController extends Controller
{
    public function index(): View
    {
        return view('marketing.integrations.index', [
            'pages' => $this->pages(),
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        if ($slug === 'mpesa-service-charge-collection') {
            return redirect()->route('core.mpesa-service-charge-collection');
        }

        $pages = $this->pages();
        abort_unless(isset($pages[$slug]), 404);

        $page = $pages[$slug];

        $related = collect($pages)
            ->reject(fn ($_, $key) => $key === $slug)
            ->take(6)
            ->all();

        return view('marketing.integrations.page', [
            'slug' => $slug,
            'page' => $page,
            'related' => $related,
        ]);
    }

    private function pages(): array
    {
        return [
            'mpesa-service-charge-collection' => [
                'title' => 'M-Pesa service charge collection',
                'description' => 'Collect service charges with M-Pesa-ready workflows: invoice generation, payment recording, accurate balances, arrears visibility, and reporting.',
                'keywords' => 'M-Pesa service charge collection, estate billing with M-Pesa, service charge payment system Kenya',
                'h1' => 'M-Pesa service charge collection',
                'lede' => 'A practical path to M-Pesa collections for estates: keep invoices clear, record receipts reliably, and maintain accurate balances and statements.',
                'sections' => [
                    ['title' => 'What “M-Pesa ready” means', 'body' => 'Even before deep integrations, you can run M-Pesa collections by pairing clean invoices with consistent payment recording and reconciliation workflows.'],
                    ['title' => 'Reduce arrears with clarity', 'body' => 'Accurate balances and statement history reduce disputes and improve collections follow-up.'],
                    ['title' => 'Reporting for committees', 'body' => 'Generate monthly invoice and payment summaries to support decisions and enforcement.'],
                ],
            ],
            'estate-billing-with-mpesa' => [
                'title' => 'Estate billing with M-Pesa',
                'description' => 'Run estate billing with M-Pesa collections: service charges, bulk invoicing, payment tracking, arrears management, and reporting.',
                'keywords' => 'estate billing with M-Pesa, M-Pesa service charge collection, service charge billing software',
                'h1' => 'Estate billing with M-Pesa',
                'lede' => 'Bill residents consistently, collect via M-Pesa, and keep balances accurate with invoice statuses and a clear ledger.',
                'sections' => [
                    ['title' => 'Billing cycle you can repeat', 'body' => 'Set up service charges, generate invoices for each period, and keep due dates consistent across residents.'],
                    ['title' => 'Payment tracking', 'body' => 'Record M-Pesa payments and apply them to invoices so balances stay accurate and invoices move from pending to closed.'],
                    ['title' => 'Statements and transparency', 'body' => 'Provide resident statements showing billed vs paid with a running balance to reduce disputes.'],
                ],
            ],
            'service-charge-paybill-integration' => [
                'title' => 'Service charge Paybill integration',
                'description' => 'Service charge Paybill integration path for estates: payment workflows, reconciliation, accurate balances, and audit-friendly reporting.',
                'keywords' => 'service charge Paybill integration, service charge payment system Kenya, estate payment reconciliation system',
                'h1' => 'Service charge Paybill integration',
                'lede' => 'A Paybill integration works best when the billing and ledger foundation is clean: invoices, payments, balances, and statements.',
                'sections' => [
                    ['title' => 'Start with strong billing data', 'body' => 'Generate invoices with consistent numbering and due dates so payments can be mapped reliably.'],
                    ['title' => 'Reconciliation workflow', 'body' => 'Apply payments to invoices and let balances update automatically—reducing manual reconciliation workload.'],
                    ['title' => 'Audit-friendly reporting', 'body' => 'Keep a defensible transaction history and export summaries for committees and accountants.'],
                ],
            ],
        ];
    }
}
