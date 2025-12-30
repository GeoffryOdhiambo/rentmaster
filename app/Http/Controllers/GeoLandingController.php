<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class GeoLandingController extends Controller
{
    public function kenyaIndex(): View
    {
        return view('marketing.geo.index', [
            'location' => 'Kenya',
            'pages' => $this->kenyaPages(),
        ]);
    }

    public function kenyaShow(string $slug): View
    {
        $pages = $this->kenyaPages();
        abort_unless(isset($pages[$slug]), 404);

        return view('marketing.geo.page', [
            'location' => 'Kenya',
            'slug' => $slug,
            'page' => $pages[$slug],
            'hubRoute' => route('geo.kenya.index'),
            'hubLabel' => 'Kenya',
        ]);
    }

    public function nairobiIndex(): View
    {
        return view('marketing.geo.index', [
            'location' => 'Nairobi',
            'pages' => $this->nairobiPages(),
        ]);
    }

    public function nairobiShow(string $slug): View
    {
        $pages = $this->nairobiPages();
        abort_unless(isset($pages[$slug]), 404);

        return view('marketing.geo.page', [
            'location' => 'Nairobi',
            'slug' => $slug,
            'page' => $pages[$slug],
            'hubRoute' => route('geo.nairobi.index'),
            'hubLabel' => 'Nairobi',
        ]);
    }

    private function kenyaPages(): array
    {
        return [
            'estate-management-system' => [
                'title' => 'Estate management system Kenya',
                'description' => 'EstateAdmin is an estate management system in Kenya for gated communities: residents, service charges, invoicing, payments, arrears, and reporting.',
                'keywords' => 'estate management system Kenya, property management software Kenya, gated community management Kenya',
                'h1' => 'Estate management system Kenya',
                'lede' => 'Premium estate management software for Kenya: automate service charge billing, track payments, reduce arrears, and generate board-ready reports.',
                'sections' => [
                    ['title' => 'Built for Kenyan estates', 'body' => 'Run service charge billing, collections, and reporting with clear workflows that replace spreadsheets and manual reconciliation.'],
                    ['title' => 'Finance-grade billing', 'body' => 'Generate invoices in bulk and keep balances accurate with automatic status updates (draft, issued, partial, paid).'],
                    ['title' => 'Reporting for committees', 'body' => 'Produce monthly invoice and payment summaries, plus resident statements, for meetings and audits.'],
                ],
            ],
            'service-charge-management' => [
                'title' => 'Service charge management Kenya',
                'description' => 'Service charge management in Kenya: charges, invoicing, collections, arrears tracking, and statements for gated communities and estates.',
                'keywords' => 'service charge management Kenya, service charge collection Kenya, service charge billing software',
                'h1' => 'Service charge management Kenya',
                'lede' => 'A service charge management system for Kenya that helps estates bill consistently, collect faster, and keep records defensible.',
                'sections' => [
                    ['title' => 'Charges → invoices → payments', 'body' => 'Set up service charges, generate invoices for every resident, and record payments with an accurate running balance.'],
                    ['title' => 'Arrears visibility', 'body' => 'See what is outstanding, track partial payments, and produce statements that reduce disputes.'],
                    ['title' => 'Exports and reporting', 'body' => 'Export invoices and payments and generate monthly reporting for your committee and accountant.'],
                ],
            ],
            'property-management-software' => [
                'title' => 'Property management software Kenya',
                'description' => 'Property management software in Kenya for estates and gated communities: residents, service charges, billing, payments, arrears, and reporting.',
                'keywords' => 'property management software Kenya, estate management system Kenya, gated community management Kenya',
                'h1' => 'Property management software Kenya',
                'lede' => 'Manage residents, billing, payments, and reports in one estate-focused property management system for Kenya.',
                'sections' => [
                    ['title' => 'Resident directory', 'body' => 'Keep resident details organized and group households with categories for reporting and billing rules.'],
                    ['title' => 'Billing and collections', 'body' => 'Generate invoices, track payments, and keep balances accurate without manual spreadsheets.'],
                    ['title' => 'Reports for decision makers', 'body' => 'Create snapshots and statements for board meetings, audits, and arrears follow-up.'],
                ],
            ],
            'gated-community-management' => [
                'title' => 'Gated community management Kenya',
                'description' => 'Gated community management in Kenya with service charge billing, collections, arrears tracking, resident statements, and reporting.',
                'keywords' => 'gated community management Kenya, service charge management Kenya, estate management system Kenya',
                'h1' => 'Gated community management Kenya',
                'lede' => 'A gated community management system for Kenya focused on service charge billing, collections visibility, and reporting.',
                'sections' => [
                    ['title' => 'Designed for estates', 'body' => 'Run billing and finance operations with simple, repeatable workflows built for gated communities.'],
                    ['title' => 'Track payments and arrears', 'body' => 'Apply payments to invoices and keep a reliable balance and statement history per resident.'],
                    ['title' => 'Professional reporting', 'body' => 'Generate monthly summaries and statements that help committees make informed decisions.'],
                ],
            ],
            'service-charge-collection' => [
                'title' => 'Service charge collection Kenya',
                'description' => 'Improve service charge collection in Kenya: invoice generation, payment tracking, arrears visibility, and resident statements.',
                'keywords' => 'service charge collection Kenya, service charge billing software, service charge arrears management',
                'h1' => 'Service charge collection Kenya',
                'lede' => 'Collect service charges faster in Kenya with clear invoices, accurate balances, and arrears visibility.',
                'sections' => [
                    ['title' => 'Bill consistently', 'body' => 'Generate invoices in bulk per service charge and period to keep billing consistent across residents.'],
                    ['title' => 'Reduce arrears', 'body' => 'Track what is outstanding, what is partially paid, and what is settled—without manual calculations.'],
                    ['title' => 'Clear statements', 'body' => 'Provide resident statements to support follow-ups and reduce billing disputes.'],
                ],
            ],
        ];
    }

    private function nairobiPages(): array
    {
        return [
            'estate-service-charge-software' => [
                'title' => 'Estate service charge software Nairobi',
                'description' => 'Estate service charge software in Nairobi: service charges, bulk invoicing, payment tracking, arrears management, and reporting for gated communities.',
                'keywords' => 'estate service charge software Nairobi, service charge billing software, service charge management Kenya',
                'h1' => 'Estate service charge software Nairobi',
                'lede' => 'Service charge billing and reporting software for Nairobi estates that want accurate balances and professional workflows.',
                'sections' => [
                    ['title' => 'Billing that scales', 'body' => 'Set up service charges and generate invoices in bulk for residents with consistent numbering and due dates.'],
                    ['title' => 'Payments and statuses', 'body' => 'Record payments and let the system update invoice balances and statuses automatically.'],
                    ['title' => 'Reports for committees', 'body' => 'Generate monthly summaries and resident statements for board meetings and audits.'],
                ],
            ],
            'property-management-system' => [
                'title' => 'Property management system Nairobi',
                'description' => 'A property management system in Nairobi for estates and gated communities: residents, service charges, billing, payments, and reporting.',
                'keywords' => 'property management system Nairobi, property management software Kenya, gated community management Kenya',
                'h1' => 'Property management system Nairobi',
                'lede' => 'A Nairobi-focused property management system for estates that need service charge billing, collections tracking, and reporting.',
                'sections' => [
                    ['title' => 'Manage residents', 'body' => 'Keep resident data organized and group households for reporting and billing policies.'],
                    ['title' => 'Service charge billing', 'body' => 'Generate invoices for service charges and track payments with accurate balances.'],
                    ['title' => 'Reporting', 'body' => 'Export invoices and payments and produce monthly reporting to support decision making.'],
                ],
            ],
        ];
    }
}

