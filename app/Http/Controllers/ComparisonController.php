<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ComparisonController extends Controller
{
    public function index(): View
    {
        return view('marketing.compare.index', [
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

        return view('marketing.compare.page', [
            'slug' => $slug,
            'page' => $page,
            'related' => $related,
        ]);
    }

    private function pages(): array
    {
        return [
            'best-estate-management-system-kenya' => [
                'title' => 'Best estate management system in Kenya',
                'description' => 'How to choose the best estate management system in Kenya: features checklist, service charge billing, payments/reconciliation, reporting, and pricing considerations.',
                'keywords' => 'best estate management system in Kenya, estate management system Kenya, property management software Kenya',
                'h1' => 'Best estate management system in Kenya',
                'lede' => 'A decision-stage checklist for committees and estate managers comparing systems for billing, collections, arrears, and reporting in Kenya.',
                'sections' => [
                    ['title' => 'What “best” should mean', 'body' => 'The best system is the one that keeps billing consistent, balances accurate, and reporting defensible—without spreadsheet drift or reconciliation chaos.'],
                    ['title' => 'Must-have features in Kenya', 'body' => 'Service charges, bulk invoicing, payment tracking, arrears visibility, resident statements, exports, and role-based access.'],
                    ['title' => 'Why clarity beats complexity', 'body' => 'A simple workflow (charges → invoices → payments → statements → reporting) typically outperforms complex tools that teams don’t adopt.'],
                ],
                'cta' => ['label' => 'Estate management system Kenya', 'href' => ['geo.kenya.show', 'estate-management-system']],
            ],
            'best-service-charge-software' => [
                'title' => 'Best service charge software',
                'description' => 'Best service charge software checklist: billing automation, invoicing, arrears management, statements, reconciliation, and reporting.',
                'keywords' => 'best service charge software, service charge billing software, service charge arrears management',
                'h1' => 'Best service charge software',
                'lede' => 'Compare service charge systems by outcomes: faster collections, fewer disputes, and accurate reporting.',
                'sections' => [
                    ['title' => 'Billing automation', 'body' => 'Can it generate invoices in bulk per service charge and period with consistent numbering and due dates?'],
                    ['title' => 'Reconciliation and accuracy', 'body' => 'Can payments be applied to invoices so balances update automatically and invoices move from pending to closed?'],
                    ['title' => 'Arrears and statements', 'body' => 'Does it provide statement-ready history that explains billed vs paid with a running balance?'],
                ],
                'cta' => ['label' => 'Service charge billing software', 'href' => ['service-charge.show', 'billing-software']],
            ],
            'estate-management-system-pricing' => [
                'title' => 'Estate management system pricing',
                'description' => 'Estate management system pricing guide: what affects cost, what to watch for, and how to compare plans for billing, collections, and reporting.',
                'keywords' => 'estate management system pricing, estate management system pricing Kenya, property management software comparison',
                'h1' => 'Estate management system pricing',
                'lede' => 'A practical pricing guide: what impacts cost, what you should get in each plan, and how to avoid paying for features you won’t use.',
                'sections' => [
                    ['title' => 'What drives pricing', 'body' => 'Most pricing is driven by number of residential units, number of estates/workspaces, and reporting/export needs.'],
                    ['title' => 'What to look for in a plan', 'body' => 'Bulk invoicing, payments, reconciliation, arrears visibility, statements, and role-based access.'],
                    ['title' => 'How to compare vendors', 'body' => 'Compare the full workflow cost: billing time saved, reconciliation time saved, dispute reduction, and reporting speed.'],
                ],
                'cta' => ['label' => 'View pricing', 'href' => ['pricing']],
            ],
            'service-charge-software-cost' => [
                'title' => 'Service charge software cost',
                'description' => 'Service charge software cost explained: what you pay for, what to avoid, and how to estimate ROI from improved collections and reduced reconciliation workload.',
                'keywords' => 'service charge software cost, service charge billing software cost, automated service charge collection',
                'h1' => 'Service charge software cost',
                'lede' => 'Cost is not just the subscription—include billing time, reconciliation time, and dispute resolution time.',
                'sections' => [
                    ['title' => 'Direct costs', 'body' => 'Monthly subscription and onboarding. Prefer transparent pricing based on residential units.'],
                    ['title' => 'Hidden costs of manual billing', 'body' => 'Spreadsheet drift creates disputes and slows collections; reconciliation becomes an ongoing overhead.'],
                    ['title' => 'ROI checklist', 'body' => 'Look for bulk invoicing, automatic status updates, statement generation, and export-ready reporting.'],
                ],
                'cta' => ['label' => 'Automated service charge collection', 'href' => ['payments.landing.show', 'automated-service-charge-collection']],
            ],
            'property-management-software-comparison' => [
                'title' => 'Property management software comparison',
                'description' => 'Property management software comparison for estates: billing, payments, arrears, statements, roles, and reporting—what to evaluate before buying.',
                'keywords' => 'property management software comparison, estate management system features, property management system for estates',
                'h1' => 'Property management software comparison',
                'lede' => 'A buyer-intent comparison framework for estate teams: choose a system that keeps billing and reporting accurate.',
                'sections' => [
                    ['title' => 'Core workflow fit', 'body' => 'Does it support service charges, bulk invoicing, payment tracking, statements, and reporting without workarounds?'],
                    ['title' => 'Adoption and usability', 'body' => 'A system only works if managers and accountants use it consistently. Prefer simple, repeatable flows.'],
                    ['title' => 'Data integrity and roles', 'body' => 'Look for role-based access and audit-friendly history so committees can trust the numbers.'],
                ],
                'cta' => ['label' => 'Estate management system features', 'href' => ['core.estate-management-system']],
            ],
        ];
    }
}
