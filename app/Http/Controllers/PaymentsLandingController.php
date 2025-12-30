<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PaymentsLandingController extends Controller
{
    public function index(): View
    {
        return view('marketing.payments.index', [
            'pages' => $this->pages(),
        ]);
    }

    public function show(string $slug): View
    {
        $pages = $this->pages();
        abort_unless(isset($pages[$slug]), 404);

        $page = $pages[$slug];

        $related = collect($pages)
            ->reject(fn ($_, $key) => $key === $slug)
            ->take(6)
            ->all();

        return view('marketing.payments.page', [
            'slug' => $slug,
            'page' => $page,
            'related' => $related,
        ]);
    }

    private function pages(): array
    {
        return [
            'automated-service-charge-collection' => [
                'title' => 'Automated service charge collection',
                'description' => 'Automated service charge collection for estates: bulk invoicing, payment tracking, automatic status updates, arrears visibility, and reporting.',
                'keywords' => 'automated service charge collection, service charge collection system, service charge arrears management',
                'h1' => 'Automated service charge collection',
                'lede' => 'Automate the repetitive parts of collections: consistent billing, accurate balances, and clear arrears visibility.',
                'sections' => [
                    ['title' => 'Automate the billing cycle', 'body' => 'Generate invoices by service charge and period so billing happens consistently every month.'],
                    ['title' => 'Automatic status updates', 'body' => 'As payments are recorded, invoices move between issued, partial, and paid with balances recalculated.'],
                    ['title' => 'Arrears visibility', 'body' => 'Track what is outstanding and provide statements for follow-up and dispute reduction.'],
                ],
            ],
            'service-charge-payment-system-kenya' => [
                'title' => 'Service charge payment system Kenya',
                'description' => 'A service charge payment system in Kenya: invoice generation, M-Pesa-ready payment tracking, arrears visibility, and reporting for gated communities.',
                'keywords' => 'service charge payment system Kenya, M-Pesa service charge collection, estate management system Kenya',
                'h1' => 'Service charge payment system Kenya',
                'lede' => 'A Kenya-focused payments workflow for estates: bill consistently, record payments reliably, and maintain an accurate running balance.',
                'sections' => [
                    ['title' => 'Collect via M-Pesa workflows', 'body' => 'Pair clear invoices with consistent payment recording so balances and statements remain trustworthy.'],
                    ['title' => 'Reduce reconciliation work', 'body' => 'Apply payments to invoices and let balances update automatically to avoid spreadsheet mismatch.'],
                    ['title' => 'Reporting for committees', 'body' => 'Export monthly summaries and resident statements for meetings and audits.'],
                ],
            ],
            'estate-payment-reconciliation-system' => [
                'title' => 'Estate payment reconciliation system',
                'description' => 'Estate payment reconciliation system for service charges: apply payments to invoices, keep balances accurate, and export audit-friendly reports.',
                'keywords' => 'estate payment reconciliation system, service charge reconciliation system, service charge Paybill integration',
                'h1' => 'Estate payment reconciliation system',
                'lede' => 'Reconcile service charge payments to invoices cleanly so finance teams can trust the ledger.',
                'sections' => [
                    ['title' => 'Attach payments to invoices', 'body' => 'Record payments and apply them to invoices to maintain a single source of truth for balances.'],
                    ['title' => 'Prevent balance drift', 'body' => 'Automatic recalculation reduces errors and keeps invoice statuses aligned with payments received.'],
                    ['title' => 'Exports and audit', 'body' => 'Produce monthly payment summaries and statements without rebuilding spreadsheets.'],
                ],
            ],
        ];
    }
}

