<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SolutionsLandingController extends Controller
{
    public function index(): View
    {
        return view('marketing.solutions.index', [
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

        return view('marketing.solutions.page', [
            'slug' => $slug,
            'page' => $page,
            'related' => $related,
        ]);
    }

    private function pages(): array
    {
        return [
            'estate-managers' => [
                'title' => 'Estate management software for estate managers',
                'description' => 'RentalMaster is estate management software for estate managers: service charges, invoicing, payments, arrears visibility, and reporting in one workflow.',
                'keywords' => 'estate management software for estate managers, estate management system, service charge billing system',
                'h1' => 'Estate management software for estate managers',
                'lede' => 'Run resident operations and service charge billing with clarity: invoices, payments, arrears, and committee-ready reporting.',
                'sections' => [
                    ['title' => 'Daily operations, simplified', 'body' => 'Maintain a clean resident directory and categories, generate invoices, record payments, and keep balances accurate without manual spreadsheets.'],
                    ['title' => 'Confidence for committees', 'body' => 'Provide clear statements and reports that explain billed vs paid, outstanding balances, and trends over time.'],
                    ['title' => 'Workflow you can repeat', 'body' => 'Use consistent steps each billing cycle: service charges → invoices → payments → reporting.'],
                ],
                'cta' => ['label' => 'See service charge billing software', 'href' => ['service-charge.show', 'billing-software']],
            ],
            'management-companies' => [
                'title' => 'Service charge system for management companies',
                'description' => 'A service charge system for management companies: standardize billing, collections, arrears tracking, and reporting across estates.',
                'keywords' => 'service charge system for management companies, service charge management system, service charge collection system',
                'h1' => 'Service charge system for management companies',
                'lede' => 'Standardize service charge billing and collections across estates with repeatable workflows and reliable reporting.',
                'sections' => [
                    ['title' => 'Standardize billing across estates', 'body' => 'Set up service charges per estate, generate invoices in bulk, and keep numbering and due dates consistent.'],
                    ['title' => 'Reduce reconciliation workload', 'body' => 'Attach payments to invoices and let balances update automatically. Keep a clean audit trail for finance teams.'],
                    ['title' => 'Reporting that scales', 'body' => 'Produce monthly invoice and payment summaries and resident statements without rebuilding spreadsheets per estate.'],
                ],
                'cta' => ['label' => 'Explore reconciliation', 'href' => ['service-charge.show', 'reconciliation-system']],
            ],
            'developers' => [
                'title' => 'Property management software for developers',
                'description' => 'Property management software for developers: set up service charges, issue invoices, track payments, and hand over reporting to estate managers and committees.',
                'keywords' => 'property management software for developers, gated community management system, estate accounting software',
                'h1' => 'Property management software for developers',
                'lede' => 'Set up estates for a clean handover: service charges, billing workflows, reporting, and resident categories.',
                'sections' => [
                    ['title' => 'Launch-ready billing', 'body' => 'Create service charges, set due dates, and generate invoices reliably as occupancy ramps up.'],
                    ['title' => 'Transparent collections history', 'body' => 'Track payments against invoices with accurate balances so committees inherit a defensible ledger.'],
                    ['title' => 'Handover-friendly reporting', 'body' => 'Export reports and statements for stakeholders, audits, and management transitions.'],
                ],
                'cta' => ['label' => 'See Kenya pages', 'href' => ['geo.kenya.index']],
            ],
            'committees' => [
                'title' => 'Estate accounting system for committees',
                'description' => 'Estate accounting system for committees: track billed vs paid, arrears, resident statements, and monthly reporting with an audit-friendly ledger.',
                'keywords' => 'estate accounting system for committees, estate accounting software, service charge arrears management',
                'h1' => 'Estate accounting system for committees',
                'lede' => 'Give committees the reports and statements they need—without finance chaos or spreadsheet drift.',
                'sections' => [
                    ['title' => 'Billed vs paid clarity', 'body' => 'Track invoices and payments with a running balance per resident and automatic invoice statuses.'],
                    ['title' => 'Arrears management', 'body' => 'See what is outstanding, what is partially paid, and follow up with clear statements.'],
                    ['title' => 'Committee-ready reports', 'body' => 'Use monthly invoice and payment summaries plus resident statements for meetings and audits.'],
                ],
                'cta' => ['label' => 'Explore arrears management', 'href' => ['service-charge.show', 'arrears-management']],
            ],
            'resident-portal' => [
                'title' => 'Residents service charge portal',
                'description' => 'Residents service charge portal experience: clear invoices, statements, and payment history with consistent balances and professional reporting.',
                'keywords' => 'residents service charge portal, service charge statements software, service charge invoicing system',
                'h1' => 'Residents service charge portal',
                'lede' => 'Give residents clarity with professional invoices and statements that explain billed vs paid and the running balance.',
                'sections' => [
                    ['title' => 'Invoices residents understand', 'body' => 'Issue clean invoices with due dates and consistent numbering so residents can pay with confidence.'],
                    ['title' => 'Statements for transparency', 'body' => 'Provide resident statements that show the running balance over time to reduce disputes and improve collections.'],
                    ['title' => 'Payment history that matches the ledger', 'body' => 'When payments are recorded against invoices, balances remain accurate—no spreadsheet mismatch between teams.'],
                ],
                'cta' => ['label' => 'See statements software', 'href' => ['service-charge.show', 'statements-software']],
            ],
            'hoa-kenya' => [
                'title' => 'HOA management software Kenya',
                'description' => 'HOA management software in Kenya for gated communities: service charge billing, invoicing, collections, arrears tracking, and resident statements.',
                'keywords' => 'HOA management software Kenya, gated community management Kenya, service charge management Kenya',
                'h1' => 'HOA management software Kenya',
                'lede' => 'Manage HOA-style estates in Kenya with service charge billing, collections visibility, and board-ready reporting.',
                'sections' => [
                    ['title' => 'Service charge billing', 'body' => 'Set up charges, generate invoices in bulk, and keep balances accurate through payments and status updates.'],
                    ['title' => 'Arrears visibility', 'body' => 'Track outstanding balances and produce statements for follow-ups and committee reporting.'],
                    ['title' => 'Local reporting needs', 'body' => 'Use monthly invoices and payments summaries plus statement exports for meetings and audits.'],
                ],
                'cta' => ['label' => 'Estate management system Kenya', 'href' => ['geo.kenya.show', 'estate-management-system']],
            ],
        ];
    }
}

