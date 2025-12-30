<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $now = Carbon::now()->toAtomString();

        $urls = [];

        $add = function (string $loc) use (&$urls, $now): void {
            $urls[$loc] = $now;
        };

        // Core public pages
        $add(route('landing'));
        $add(route('pricing'));
        $add(route('login'));

        // Core SEO structure
        $add(route('core.service-charge-management'));
        $add(route('core.estate-management-system'));
        $add(route('core.mpesa-service-charge-collection'));

        // Hubs
        $add(route('service-charge.index'));
        $add(route('solutions.index'));
        $add(route('payments.landing.index'));
        $add(route('integrations.index'));
        $add(route('blog.index'));
        $add(route('compare.index'));
        $add(route('geo.kenya.index'));
        $add(route('geo.nairobi.index'));

        // Service charge pages (keyword + long-tail)
        $serviceChargeSlugs = [
            'service-charge-system-for-gated-estates',
            'estate-service-charge-tracking-software',
            'online-service-charge-management-system',
            'cloud-based-estate-management-system',
            'service-charge-system-for-apartments',
            'estate-billing-system-with-statements',
            'collection-system',
            'billing-software',
            'invoicing-system',
            'arrears-management',
            'reconciliation-system',
            'statements-software',
            'automation-for-estates',
            'gated-community-management',
        ];
        foreach ($serviceChargeSlugs as $slug) {
            $add(route('service-charge.show', $slug));
        }

        // Solutions (role-based)
        $solutionsSlugs = [
            'estate-managers',
            'management-companies',
            'developers',
            'committees',
            'resident-portal',
            'hoa-kenya',
        ];
        foreach ($solutionsSlugs as $slug) {
            $add(route('solutions.show', $slug));
        }

        // Payments pages
        $paymentsSlugs = [
            'automated-service-charge-collection',
            'service-charge-payment-system-kenya',
            'estate-payment-reconciliation-system',
        ];
        foreach ($paymentsSlugs as $slug) {
            $add(route('payments.landing.show', $slug));
        }

        // Integrations pages (M-Pesa/Paybill)
        $integrationSlugs = [
            'estate-billing-with-mpesa',
            'service-charge-paybill-integration',
        ];
        foreach ($integrationSlugs as $slug) {
            $add(route('integrations.show', $slug));
        }

        // Blog posts
        $blogSlugs = [
            'how-to-manage-service-charge-effectively',
            'service-charge-collection-challenges',
            'how-to-reduce-service-charge-arrears',
            'why-automated-service-charge-billing-is-better',
            'best-service-charge-management-system-in-kenya',
            'service-charge-tracking-for-estates',
            'managing-estate-finances-digitally',
            'manual-vs-automated-service-charge-billing',
        ];
        foreach ($blogSlugs as $slug) {
            $add(route('blog.show', $slug));
        }

        // Comparison pages
        $compareSlugs = [
            'best-estate-management-system-kenya',
            'best-service-charge-software',
            'estate-management-system-pricing',
            'service-charge-software-cost',
            'property-management-software-comparison',
        ];
        foreach ($compareSlugs as $slug) {
            $add(route('compare.show', $slug));
        }

        // Geo pages (Kenya)
        $kenyaSlugs = [
            'estate-management-system',
            'service-charge-management',
            'property-management-software',
            'gated-community-management',
            'service-charge-collection',
        ];
        foreach ($kenyaSlugs as $slug) {
            $add(route('geo.kenya.show', $slug));
        }

        // Geo pages (Nairobi)
        $nairobiSlugs = [
            'estate-service-charge-software',
            'property-management-system',
        ];
        foreach ($nairobiSlugs as $slug) {
            $add(route('geo.nairobi.show', $slug));
        }

        // Legacy alias routes (still public)
        $add(route('features.estate-management-system'));

        $xml = $this->renderSitemap($urls);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * @param array<string, string> $urls loc => lastmod (ATOM)
     */
    private function renderSitemap(array $urls): string
    {
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $urlset = $dom->createElement('urlset');
        $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $dom->appendChild($urlset);

        foreach ($urls as $loc => $lastmod) {
            $url = $dom->createElement('url');
            $urlset->appendChild($url);

            $locNode = $dom->createElement('loc');
            $locNode->appendChild($dom->createTextNode($loc));
            $url->appendChild($locNode);

            $lastmodNode = $dom->createElement('lastmod');
            $lastmodNode->appendChild($dom->createTextNode($lastmod));
            $url->appendChild($lastmodNode);
        }

        return $dom->saveXML() ?: '';
    }
}

