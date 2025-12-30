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
            'service-charge-system-for-gated-estates' => [
                'title' => 'Service charge system for gated estates',
                'description' => 'Service charge system for gated estates: charges, bulk invoicing, payment tracking, arrears management, statements, and reporting.',
                'keywords' => 'service charge system for gated estates, service charge management for gated communities, service charge billing software',
                'h1' => 'Service charge system for gated estates',
                'lede' => 'A repeatable service charge workflow for gated estates: invoice generation, payment tracking, arrears visibility, and statements.',
                'sections' => [
                    ['title' => 'Consistent billing cycles', 'body' => 'Generate invoices per service charge and period with consistent numbering and due dates.'],
                    ['title' => 'Payments and balances', 'body' => 'Record payments against invoices so balances stay accurate and statuses update automatically.'],
                    ['title' => 'Arrears and statements', 'body' => 'Use statements for follow-up and committee reporting to reduce disputes and improve collections.'],
                ],
            ],
            'estate-service-charge-tracking-software' => [
                'title' => 'Estate service charge tracking software',
                'description' => 'Estate service charge tracking software: track billed vs paid, outstanding balances, invoice statuses, and monthly reporting for committees.',
                'keywords' => 'estate service charge tracking software, service charge tracking for estates, service charge arrears management',
                'h1' => 'Estate service charge tracking software',
                'lede' => 'Track invoices, payments, balances, and arrears with a clean workflow and committee-ready reporting.',
                'sections' => [
                    ['title' => 'Track billed vs paid', 'body' => 'Measure invoices issued and payments received per period to forecast cash flow and spot problems early.'],
                    ['title' => 'Track invoice statuses', 'body' => 'Use draft/issued/partial/paid status to focus follow-up where it matters.'],
                    ['title' => 'Track outstanding balances', 'body' => 'Outstanding balances by resident and in total is the simplest arrears indicator.'],
                ],
            ],
            'online-service-charge-management-system' => [
                'title' => 'Online service charge management system',
                'description' => 'Online service charge management system for estates: service charges, invoices, payments, arrears tracking, reconciliation, and statements.',
                'keywords' => 'online service charge management system, service charge management system, service charge billing system',
                'h1' => 'Online service charge management system',
                'lede' => 'Move service charge billing and records online to reduce spreadsheet drift and keep balances accurate.',
                'sections' => [
                    ['title' => 'Centralize billing', 'body' => 'Keep service charges, invoices, and payments in one workflow instead of multiple spreadsheets.'],
                    ['title' => 'Reduce reconciliation workload', 'body' => 'Apply payments to invoices and let balances update automatically.'],
                    ['title' => 'Statements and reporting', 'body' => 'Generate statements and monthly summaries for committees and auditors.'],
                ],
            ],
            'cloud-based-estate-management-system' => [
                'title' => 'Cloud-based estate management system',
                'description' => 'Cloud-based estate management system: run service charge billing, payments, arrears, statements, and reporting with consistent data.',
                'keywords' => 'cloud-based estate management system, estate management system, managing estate finances digitally',
                'h1' => 'Cloud-based estate management system',
                'lede' => 'A cloud-based workflow helps estates stop emailing spreadsheets and arguing over mismatched balances.',
                'sections' => [
                    ['title' => 'One source of truth', 'body' => 'Centralize residents, service charges, invoices, and payments so reporting stays consistent.'],
                    ['title' => 'Billing accuracy', 'body' => 'Automate invoice generation and status updates to prevent balance drift.'],
                    ['title' => 'Reporting and exports', 'body' => 'Create monthly reporting and exports for committees and accountants.'],
                ],
            ],
            'service-charge-system-for-apartments' => [
                'title' => 'Service charge system for apartments',
                'description' => 'Service charge system for apartments: recurring billing, payment tracking, arrears management, statements, and reporting.',
                'keywords' => 'service charge system for apartments, service charge billing software, service charge arrears management',
                'h1' => 'Service charge system for apartments',
                'lede' => 'Bill apartments consistently, track partial payments, and keep statements clear for residents and committees.',
                'sections' => [
                    ['title' => 'Recurring billing', 'body' => 'Generate monthly invoices with consistent due dates and numbering.'],
                    ['title' => 'Partial payments', 'body' => 'Track partial payments with accurate balances and invoice status updates.'],
                    ['title' => 'Statements for transparency', 'body' => 'Provide billed vs paid statements to reduce disputes and improve follow-ups.'],
                ],
            ],
            'estate-billing-system-with-statements' => [
                'title' => 'Estate billing system with statements',
                'description' => 'Estate billing system with statements: invoice generation, payments, arrears visibility, resident statements, and reporting.',
                'keywords' => 'estate billing system with statements, service charge statements software, service charge billing system',
                'h1' => 'Estate billing system with statements',
                'lede' => 'Statements make billing defensible: show billed vs paid with a running balance to reduce disputes and increase collections.',
                'sections' => [
                    ['title' => 'Invoice generation', 'body' => 'Generate invoices by service charge and period so billing stays consistent.'],
                    ['title' => 'Payments and balances', 'body' => 'Apply payments to invoices so balances and statuses update automatically.'],
                    ['title' => 'Resident statements', 'body' => 'Share statements that show billed vs paid and the running balance over time.'],
                ],
            ],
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
