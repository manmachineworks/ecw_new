<?php

namespace App\Services;

use App\Models\PageSeoMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageSeoSchemaService
{
    public const SITE_URL = 'https://www.exppresscarwash.com';

    /**
     * Build server-rendered Schema.org @graph JSON-LD for any public page.
     *
     * @return array<string, mixed>
     */
    public function buildGraph(
        Request $request,
        string $title,
        string $description,
        string $canonicalUrl,
        string $ogImage,
        ?PageSeoMeta $seoRecord = null,
        bool $includeBreadcrumb = true
    ): array {
        $path = PageSeoMeta::normalizePath($request->getPathInfo());
        $orgId = self::SITE_URL . '/#organization';
        $siteId = self::SITE_URL . '/#website';
        $pageId = $canonicalUrl . '#webpage';
        $breadcrumbId = $canonicalUrl . '#breadcrumb';

        $graph = [
            [
                '@type' => 'Organization',
                '@id' => $orgId,
                'name' => 'Exppress Car Wash',
                'url' => self::SITE_URL,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => self::SITE_URL . '/assets/images/ecw-website-header.png',
                    'width' => 200,
                    'height' => 55,
                ],
                'contactPoint' => [
                    [
                        '@type' => 'ContactPoint',
                        'telephone' => '+91-80-100-44-000',
                        'contactType' => 'customer service',
                        'areaServed' => 'IN',
                        'availableLanguage' => ['English', 'Hindi'],
                    ],
                ],
                'sameAs' => [
                    'https://www.facebook.com/Exppresscarwashservice',
                    'https://x.com/Exppressoffical',
                    'https://www.instagram.com/exppresscarwashofficial/',
                    'https://www.linkedin.com/company/exppress-car-wash/',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $siteId,
                'url' => self::SITE_URL,
                'name' => 'Exppress Car Wash',
                'inLanguage' => 'en-IN',
                'publisher' => ['@id' => $orgId],
            ],
        ];

        $webPage = [
            '@type' => $this->resolveWebPageType($path),
            '@id' => $pageId,
            'url' => $canonicalUrl,
            'name' => $title,
            'description' => $description,
            'inLanguage' => 'en-IN',
            'isPartOf' => ['@id' => $siteId],
            'about' => ['@id' => $orgId],
            'primaryImageOfPage' => [
                '@type' => 'ImageObject',
                'url' => $ogImage,
            ],
        ];

        if ($includeBreadcrumb && ! str_starts_with($path, '/blog')) {
            $trail = $this->breadcrumbTrailForPath($path, $seoRecord?->page_name ?: $title);
            if (count($trail) >= 1) {
                $webPage['breadcrumb'] = ['@id' => $breadcrumbId];
                $graph[] = $webPage;
                $graph[] = [
                    '@type' => 'BreadcrumbList',
                    '@id' => $breadcrumbId,
                    'itemListElement' => $this->formatBreadcrumbItems($trail),
                ];

                return [
                    '@context' => 'https://schema.org',
                    '@graph' => $graph,
                ];
            }
        }

        $graph[] = $webPage;

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    /**
     * Hierarchical breadcrumbs for all public routes.
     *
     * @return list<array{name: string, url: string}>
     */
    public function breadcrumbTrailForPath(string $path, ?string $fallbackName = null): array
    {
        $home = ['name' => 'Home', 'url' => self::SITE_URL];

        if ($path === '/') {
            return [$home];
        }

        $services = ['name' => 'Services', 'url' => self::SITE_URL . '/programs'];
        $ceramic = ['name' => 'Ceramic Coating', 'url' => self::SITE_URL . '/ceramic-coating'];
        $ppf = ['name' => 'Paint Protection Film', 'url' => self::SITE_URL . '/paint-protection-film'];
        $franchise = ['name' => 'Franchise', 'url' => self::SITE_URL . '/franchise'];
        $about = ['name' => 'About Us', 'url' => self::SITE_URL . '/about'];

        $map = [
            '/about' => [$home, $about],
            '/contact' => [$home, ['name' => 'Contact Us', 'url' => self::SITE_URL . '/contact']],
            '/faq' => [$home, ['name' => 'FAQ', 'url' => self::SITE_URL . '/faq']],
            '/booking' => [$home, ['name' => 'Book a Car Wash', 'url' => self::SITE_URL . '/booking']],
            '/navigation' => [$home, ['name' => 'Sitemap', 'url' => self::SITE_URL . '/navigation']],
            '/sitemap' => [$home, ['name' => 'Sitemap', 'url' => self::SITE_URL . '/sitemap']],

            // Car Wash & Detailing Services
            '/programs' => [$home, ['name' => 'Car Wash Programs', 'url' => self::SITE_URL . '/programs']],
            '/cleaning-process' => [$home, $services, ['name' => 'Cleaning Process', 'url' => self::SITE_URL . '/cleaning-process']],
            '/car-polishing' => [$home, $services, ['name' => 'Car Polishing & Waxing', 'url' => self::SITE_URL . '/car-polishing']],
            '/car-detailing' => [$home, $services, ['name' => 'Car Detailing', 'url' => self::SITE_URL . '/car-detailing']],

            // Ceramic Coating Cluster
            '/ceramic-coating' => [$home, $services, $ceramic],
            '/1-year-ceramic-coating' => [$home, $services, $ceramic, ['name' => '1 Year Ceramic Coating', 'url' => self::SITE_URL . '/1-year-ceramic-coating']],
            '/2-year-ceramic-coating' => [$home, $services, $ceramic, ['name' => '2 Year Ceramic Coating', 'url' => self::SITE_URL . '/2-year-ceramic-coating']],
            '/5-year-ceramic-coating' => [$home, $services, $ceramic, ['name' => '5 Year Ceramic Coating', 'url' => self::SITE_URL . '/5-year-ceramic-coating']],

            // PPF Cluster
            '/paint-protection-film' => [$home, $services, $ppf],
            '/clear-ppf' => [$home, $services, $ppf, ['name' => 'Clear PPF', 'url' => self::SITE_URL . '/clear-ppf']],
            '/matteppf' => [$home, $services, $ppf, ['name' => 'Matte PPF', 'url' => self::SITE_URL . '/matteppf']],
            '/black-paint-protective-film' => [$home, $services, $ppf, ['name' => 'Black PPF', 'url' => self::SITE_URL . '/black-paint-protective-film']],
            '/texture-ppf' => [$home, $services, $ppf, ['name' => 'Texture PPF', 'url' => self::SITE_URL . '/texture-ppf']],
            '/custom-fit-ppf' => [$home, $services, $ppf, ['name' => 'Custom Fit PPF', 'url' => self::SITE_URL . '/custom-fit-ppf']],
            '/sunroofppf' => [$home, $services, $ppf, ['name' => 'Sunroof PPF', 'url' => self::SITE_URL . '/sunroofppf']],

            // Franchise Cluster
            '/franchise' => [$home, $franchise],
            '/car-detailing-franchise' => [$home, $franchise, ['name' => 'Car Detailing Franchise', 'url' => self::SITE_URL . '/car-detailing-franchise']],
            '/ecw-franchise-process' => [$home, $franchise, ['name' => 'Franchise Process', 'url' => self::SITE_URL . '/ecw-franchise-process']],
            '/propertyonrent' => [$home, $franchise, ['name' => 'Rent Your Property', 'url' => self::SITE_URL . '/propertyonrent']],
            '/franchise-apply' => [$home, $franchise, ['name' => 'Franchise Application', 'url' => self::SITE_URL . '/franchise-apply']],

            // About Cluster
            '/concept' => [$home, $about, ['name' => 'Our Concept', 'url' => self::SITE_URL . '/concept']],
            '/about-manmachine' => [$home, $about, ['name' => 'About Manmachine', 'url' => self::SITE_URL . '/about-manmachine']],
            '/team' => [$home, $about, ['name' => 'Our Team', 'url' => self::SITE_URL . '/team']],
        ];

        if (isset($map[$path])) {
            return $map[$path];
        }

        $cleanName = $fallbackName
            ? trim(explode('|', $fallbackName)[0])
            : Str::headline(trim($path, '/'));

        return [
            $home,
            ['name' => $cleanName ?: 'Page', 'url' => self::SITE_URL . $path],
        ];
    }

    /**
     * @param  list<array{name: string, url: string}>  $trail
     * @return list<array<string, mixed>>
     */
    private function formatBreadcrumbItems(array $trail): array
    {
        $items = [];
        foreach ($trail as $idx => $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ];
        }

        return $items;
    }

    private function resolveWebPageType(string $path): string
    {
        return match ($path) {
            '/about', '/about-manmachine', '/concept', '/team' => 'AboutPage',
            '/contact' => 'ContactPage',
            '/faq' => 'FAQPage',
            default => 'WebPage',
        };
    }
}
