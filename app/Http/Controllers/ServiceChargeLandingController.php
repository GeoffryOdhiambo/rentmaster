<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceChargeLandingController extends Controller
{
    public function index(): View
    {
        return view('marketing.service-charge.index', [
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

        return view('marketing.service-charge.page', [
            'slug' => $slug,
            'page' => $page,
            'related' => $related,
        ]);
    }

    private function pages(): array
    {
        return [
            'collection-system' => [
                'title' => 'Service charge collection system for gated communities',
                'description' => 'Improve collections with a service charge collection system built for estates: invoices, receipts, arrears visibility, and board-ready reporting.',
                'keywords' => 'service charge collection system, service charge management for gated communities, estate management system',
                'h1' => 'Service charge collection system for estates',
                'lede' => 'Collect faster with clear invoices, accurate balances, and arrears visibility built for gated community operations.',
                'sections' => [
                    [
                        'title' => 'What it replaces',
                        'body' => 'Stop chasing spreadsheets, WhatsApp screenshots, and manual reconciliations. Centralize invoices, payments, and resident balances in one workflow.',
                    ],
                    [
                        'title' => 'Collections workflow',
                        'body' => 'Generate invoices per service charge, record payments, and let balances and statuses update automatically (draft, issued, partial, paid).',
                    ],
                    [
                        'title' => 'Collections visibility',
                        'body' => 'See who owes what, generate statements, and export monthly snapshots for committees and auditors.',
                    ],
                ],
            ],
            'billing-software' => [
                'title' => 'Service charge billing software for estates',
                'description' => 'Automate recurring billing with service charge billing software: bulk invoice generation, due dates, arrears tracking, and accurate balances.',
                'keywords' => 'service charge billing software, service charge billing system, estate service charge software',
                'h1' => 'Service charge billing software',
                'lede' => 'Automate service charge billing with repeatable invoice generation, due dates, and arrears tracking for gated communities.',
                'sections' => [
                    [
                        'title' => 'Recurring billing without spreadsheets',
                        'body' => 'Set up service charges, pick a period, and generate invoices for every resident in minutes. Keep billing consistent month after month.',
                    ],
                    [
                        'title' => 'Accurate balances by design',
                        'body' => 'Payments update invoice balances and status automatically, so your ledger stays trustworthy without manual math.',
                    ],
                    [
                        'title' => 'Ready for reporting',
                        'body' => 'Export invoices, payments, and summaries for committee meetings and audits.',
                    ],
                ],
            ],
            'invoicing-system' => [
                'title' => 'Service charge invoicing system for gated communities',
                'description' => 'A service charge invoicing system that generates invoices in bulk, tracks balances, and supports partial payments with clear statuses.',
                'keywords' => 'service charge invoicing system, service charge billing system, property service charge system',
                'h1' => 'Service charge invoicing system',
                'lede' => 'Generate, issue, and track service charge invoices with clear statuses and resident-level balances.',
                'sections' => [
                    [
                        'title' => 'Bulk invoice generation',
                        'body' => 'Create invoices per service charge and period, with consistent numbering and due dates.',
                    ],
                    [
                        'title' => 'Statuses that match reality',
                        'body' => 'Track draft, issued, partial, and paid invoices automatically as payments come in.',
                    ],
                    [
                        'title' => 'Print and share',
                        'body' => 'Keep invoices readable for residents and reliable for finance teams.',
                    ],
                ],
            ],
            'arrears-management' => [
                'title' => 'Service charge arrears management for estates',
                'description' => 'Reduce arrears with service charge arrears management: visibility into outstanding balances, resident statements, and monthly reporting.',
                'keywords' => 'service charge arrears management, service charge management for gated communities, estate accounting software',
                'h1' => 'Service charge arrears management',
                'lede' => 'Spot arrears early, communicate clearly, and keep balances accurate across residents and periods.',
                'sections' => [
                    [
                        'title' => 'Outstanding balances at a glance',
                        'body' => 'Track invoice balances per resident and across the estate. Know what is overdue and what is partially paid.',
                    ],
                    [
                        'title' => 'Statements that residents understand',
                        'body' => 'Generate resident statements that show billed vs paid with a running balance.',
                    ],
                    [
                        'title' => 'Board-ready summaries',
                        'body' => 'Produce monthly invoice and payment reports to support decisions and follow-ups.',
                    ],
                ],
            ],
            'reconciliation-system' => [
                'title' => 'Service charge reconciliation system for payments',
                'description' => 'A service charge reconciliation system that keeps invoices and payments aligned with accurate balances, exports, and audit-friendly history.',
                'keywords' => 'service charge reconciliation system, estate accounting software, service charge collection system',
                'h1' => 'Service charge reconciliation system',
                'lede' => 'Reconcile payments to invoices cleanly, keep balances correct, and export finance-ready reports.',
                'sections' => [
                    [
                        'title' => 'Attach payments to invoices',
                        'body' => 'Log payments and apply them to invoices. The system recalculates balances automatically and updates invoice status.',
                    ],
                    [
                        'title' => 'Reduce reconciliation errors',
                        'body' => 'Avoid duplicate entries and mismatched balances by keeping the ledger in one source of truth.',
                    ],
                    [
                        'title' => 'Export and audit',
                        'body' => 'Produce exports for reporting, reconciliations, and audits with consistent data fields.',
                    ],
                ],
            ],
            'statements-software' => [
                'title' => 'Service charge statements software for residents',
                'description' => 'Generate clear resident statements with service charge statements software: billed vs paid, balances, and reporting for committees.',
                'keywords' => 'service charge statements software, service charge arrears management, service charge invoicing system',
                'h1' => 'Service charge statements software',
                'lede' => 'Give residents and committees a clear statement of account with billed vs paid and a running balance.',
                'sections' => [
                    [
                        'title' => 'Resident statements',
                        'body' => 'Provide a consistent statement format that lists invoices, payments, and the running balance.',
                    ],
                    [
                        'title' => 'Support follow-ups',
                        'body' => 'Use statements to clarify arrears and reduce disputes with transparent records.',
                    ],
                    [
                        'title' => 'Exports',
                        'body' => 'Generate reports for board packs and finance teams without reworking spreadsheets.',
                    ],
                ],
            ],
            'automation-for-estates' => [
                'title' => 'Service charge automation for estates',
                'description' => 'Service charge automation for estates: recurring billing, invoice generation, status updates, and reporting in one estate management system.',
                'keywords' => 'service charge automation for estates, service charge billing software, estate management system',
                'h1' => 'Service charge automation for estates',
                'lede' => 'Automate the repetitive parts of billing—invoice generation, status updates, and reporting—so your team focuses on operations.',
                'sections' => [
                    [
                        'title' => 'Automate monthly cycles',
                        'body' => 'Schedule billing workflows so invoices are generated consistently and due dates are applied correctly.',
                    ],
                    [
                        'title' => 'Automatic status updates',
                        'body' => 'As payments are recorded, invoice balances and statuses update automatically.',
                    ],
                    [
                        'title' => 'Reliable reporting',
                        'body' => 'Produce monthly invoice and payment summaries to understand performance and arrears.',
                    ],
                ],
            ],
            'gated-community-management' => [
                'title' => 'Service charge management for gated communities',
                'description' => 'Service charge management for gated communities: service charges, invoices, collections, arrears, and statements in one estate management system.',
                'keywords' => 'service charge management for gated communities, gated community management system, property management system for estates',
                'h1' => 'Service charge management for gated communities',
                'lede' => 'A gated community management system focused on service charge billing, collections, arrears visibility, and reporting.',
                'sections' => [
                    [
                        'title' => 'Built for estate operations',
                        'body' => 'Manage residents, categories, service charges, invoices, and payments with finance-grade controls.',
                    ],
                    [
                        'title' => 'Collections and arrears',
                        'body' => 'Track balances, apply payments, and generate statements for clear communication.',
                    ],
                    [
                        'title' => 'Reporting for committees',
                        'body' => 'Run monthly reports to support decisions and keep stakeholders aligned.',
                    ],
                ],
            ],
        ];
    }
}

