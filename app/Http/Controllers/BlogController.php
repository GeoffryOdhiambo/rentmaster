<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('marketing.blog.index', [
            'posts' => $this->posts(),
        ]);
    }

    public function show(string $slug): View
    {
        $posts = $this->posts();
        abort_unless(isset($posts[$slug]), 404);

        $post = $posts[$slug];

        $related = collect($posts)
            ->reject(fn ($_, $key) => $key === $slug)
            ->take(6)
            ->all();

        return view('marketing.blog.page', [
            'slug' => $slug,
            'post' => $post,
            'related' => $related,
        ]);
    }

    private function posts(): array
    {
        return [
            'how-to-manage-service-charge-effectively' => [
                'title' => 'How to manage service charge effectively (estate workflow)',
                'description' => 'A practical guide on how to manage service charge effectively: charge setup, invoicing, payments, arrears follow-up, and reporting for gated communities.',
                'keywords' => 'how to manage service charge effectively, service charge tracking for estates, managing estate finances digitally',
                'h1' => 'How to manage service charge effectively',
                'lede' => 'A simple, repeatable workflow for estates: service charges → invoices → payments → arrears → reporting.',
                'sections' => [
                    ['title' => '1) Standardize your service charges', 'body' => 'Define charges with clear names, amounts, and due dates. Keep one “source of truth” so billing stays consistent across residents and months.'],
                    ['title' => '2) Generate invoices in bulk', 'body' => 'Bill residents on a schedule (monthly/quarterly) using consistent invoice numbering and due dates. Avoid manual spreadsheet edits that cause drift.'],
                    ['title' => '3) Record payments against invoices', 'body' => 'Attach each payment to the right invoice so balances stay accurate and invoice status reflects reality (issued, partial, paid).'],
                    ['title' => '4) Track arrears with statements', 'body' => 'Use resident statements to show billed vs paid with a running balance. This reduces disputes and improves follow-up effectiveness.'],
                    ['title' => '5) Report to committees consistently', 'body' => 'Produce monthly invoice and payment summaries so committees can make decisions based on the same numbers every time.'],
                ],
                'links' => [
                    ['label' => 'Service charge billing software', 'href' => ['service-charge.show', 'billing-software']],
                    ['label' => 'Service charge reconciliation system', 'href' => ['service-charge.show', 'reconciliation-system']],
                    ['label' => 'Service charge statements software', 'href' => ['service-charge.show', 'statements-software']],
                ],
            ],
            'service-charge-collection-challenges' => [
                'title' => 'Service charge collection challenges (and how to fix them)',
                'description' => 'Common service charge collection challenges in estates: inconsistent billing, unclear balances, reconciliation issues, and how to solve them with better workflows.',
                'keywords' => 'service charge collection challenges, automated service charge collection, service charge collection system',
                'h1' => 'Service charge collection challenges',
                'lede' => 'Most collection problems aren’t “resident behavior”—they’re clarity and workflow problems. Fix the workflow and collections follow.',
                'sections' => [
                    ['title' => 'Challenge: Invoices are inconsistent', 'body' => 'If invoices change formats, dates, or amounts, residents lose trust. Standardize invoice generation and numbering.'],
                    ['title' => 'Challenge: Balances don’t match', 'body' => 'Spreadsheet edits and duplicated entries cause balance drift. Always apply payments to invoices and recalculate automatically.'],
                    ['title' => 'Challenge: Reconciliation takes too long', 'body' => 'Finance teams waste hours matching receipts to residents. Use a payment reconciliation workflow that ties receipts to invoices.'],
                    ['title' => 'Challenge: Arrears follow-up is unclear', 'body' => 'Follow-up improves when you can share a statement that shows billed vs paid and the running balance.'],
                ],
                'links' => [
                    ['label' => 'Automated service charge collection', 'href' => ['payments.landing.show', 'automated-service-charge-collection']],
                    ['label' => 'Estate payment reconciliation system', 'href' => ['payments.landing.show', 'estate-payment-reconciliation-system']],
                    ['label' => 'M-Pesa service charge collection', 'href' => ['integrations.show', 'mpesa-service-charge-collection']],
                ],
            ],
            'how-to-reduce-service-charge-arrears' => [
                'title' => 'How to reduce service charge arrears (practical steps for estates)',
                'description' => 'How to reduce service charge arrears: consistent billing, accurate balances, clear statements, and targeted follow-ups for gated communities.',
                'keywords' => 'how to reduce service charge arrears, service charge arrears management, service charge statements software',
                'h1' => 'How to reduce service charge arrears',
                'lede' => 'Arrears go down when residents trust the numbers and follow-up is consistent. Start with accurate billing and statements.',
                'sections' => [
                    ['title' => '1) Bill on a predictable schedule', 'body' => 'Inconsistent billing creates confusion and excuses. Generate invoices on the same day each period with clear due dates.'],
                    ['title' => '2) Make balances indisputable', 'body' => 'Apply payments to invoices and let balances update automatically to avoid disputes caused by spreadsheet drift.'],
                    ['title' => '3) Use statements for follow-up', 'body' => 'Statements show billed vs paid and a running balance—ideal for follow-ups and committee enforcement.'],
                    ['title' => '4) Track partial payments properly', 'body' => 'Recognize partial payments with “partial” status to keep residents engaged while keeping arrears visibility accurate.'],
                    ['title' => '5) Report monthly to the committee', 'body' => 'Monthly invoice and payment summaries keep the committee aligned on arrears action.'],
                ],
                'links' => [
                    ['label' => 'Service charge arrears management', 'href' => ['service-charge.show', 'arrears-management']],
                    ['label' => 'Service charge statements software', 'href' => ['service-charge.show', 'statements-software']],
                    ['label' => 'Service charge payment system Kenya', 'href' => ['payments.landing.show', 'service-charge-payment-system-kenya']],
                ],
            ],
            'service-charge-tracking-for-estates' => [
                'title' => 'Service charge tracking for estates (what to track monthly)',
                'description' => 'A guide to service charge tracking for estates: billed vs paid, balances, arrears, invoice status, and reporting for committees.',
                'keywords' => 'service charge tracking for estates, managing estate finances digitally, estate accounting system for committees',
                'h1' => 'Service charge tracking for estates',
                'lede' => 'Track a small set of metrics consistently: invoices issued, collections, outstanding balances, and arrears trends.',
                'sections' => [
                    ['title' => 'Track invoices issued', 'body' => 'Total invoices and amount billed per period help you forecast collections and spot billing issues early.'],
                    ['title' => 'Track payments received', 'body' => 'Measure collections by date range and method. Use reconciliation to keep totals accurate.'],
                    ['title' => 'Track outstanding balances', 'body' => 'Outstanding balance by resident and in total is the simplest arrears indicator.'],
                    ['title' => 'Track invoice statuses', 'body' => 'Draft vs issued vs partial vs paid tells you where follow-up should focus.'],
                    ['title' => 'Track statements and disputes', 'body' => 'Statements reduce disputes; track how often statements are requested and which residents dispute balances.'],
                ],
                'links' => [
                    ['label' => 'Estate accounting system for committees', 'href' => ['solutions.show', 'committees']],
                    ['label' => 'Service charge reconciliation system', 'href' => ['service-charge.show', 'reconciliation-system']],
                    ['label' => 'Reports overview', 'href' => ['landing', null, '#reports']],
                ],
            ],
            'managing-estate-finances-digitally' => [
                'title' => 'Managing estate finances digitally (from spreadsheets to a system)',
                'description' => 'Managing estate finances digitally: how estates move from spreadsheets to consistent billing, payment tracking, arrears management, and reporting.',
                'keywords' => 'managing estate finances digitally, estate accounting software, estate management system Kenya',
                'h1' => 'Managing estate finances digitally',
                'lede' => 'The fastest upgrade is not “more spreadsheets”—it’s a consistent workflow with invoices, payments, balances, and reporting in one place.',
                'sections' => [
                    ['title' => 'Step 1: Centralize resident data', 'body' => 'Keep the resident directory and categories in one system so billing and reporting are reliable.'],
                    ['title' => 'Step 2: Move billing out of spreadsheets', 'body' => 'Use bulk invoice generation per service charge to stop manual copying and errors.'],
                    ['title' => 'Step 3: Reconcile payments properly', 'body' => 'Attach payments to invoices so balances stay accurate and committee reporting is defensible.'],
                    ['title' => 'Step 4: Use statements for transparency', 'body' => 'Statements show billed vs paid and reduce disputes—critical when arrears are high.'],
                ],
                'links' => [
                    ['label' => 'Estate management system Kenya', 'href' => ['geo.kenya.show', 'estate-management-system']],
                    ['label' => 'Payments pages', 'href' => ['payments.landing.index']],
                    ['label' => 'Integrations pages', 'href' => ['integrations.index']],
                ],
            ],
            'manual-vs-automated-service-charge-billing' => [
                'title' => 'Manual vs automated service charge billing (which one wins?)',
                'description' => 'Manual vs automated service charge billing: cost, accuracy, arrears impact, and why automated invoicing + reconciliation improves collections.',
                'keywords' => 'manual vs automated service charge billing, automated service charge collection, service charge billing software',
                'h1' => 'Manual vs automated service charge billing',
                'lede' => 'Manual billing feels cheaper—until arrears, disputes, and reconciliation time become your real cost.',
                'sections' => [
                    ['title' => 'Manual billing: hidden costs', 'body' => 'Spreadsheet drift, inconsistent invoices, and duplicated entries create disputes and slow collections.'],
                    ['title' => 'Automated billing: predictable outputs', 'body' => 'Bulk invoice generation with consistent numbering and due dates improves trust and follow-up.'],
                    ['title' => 'Reconciliation is the difference maker', 'body' => 'Automated recalculation when payments are applied to invoices keeps balances accurate and reduces finance workload.'],
                    ['title' => 'What to automate first', 'body' => 'Start with service charge setup + invoice generation + payment application. Add M-Pesa messaging and integrations after the ledger is stable.'],
                ],
                'links' => [
                    ['label' => 'Service charge billing software', 'href' => ['service-charge.show', 'billing-software']],
                    ['label' => 'Automated service charge collection', 'href' => ['payments.landing.show', 'automated-service-charge-collection']],
                    ['label' => 'Service charge Paybill integration', 'href' => ['integrations.show', 'service-charge-paybill-integration']],
                ],
            ],
        ];
    }
}

