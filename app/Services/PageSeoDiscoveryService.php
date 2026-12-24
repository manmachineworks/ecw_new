<?php

namespace App\Services;

use App\Models\Page;
use App\Models\PageSeoMeta;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class PageSeoDiscoveryService
{
    /**
     * Discover all static public routes and published CMS pages,
     * inserting missing entries into page_seo_metas without overwriting existing edits.
     *
     * @return array{created: int, existing: int, total: int}
     */
    public function syncAllPages(): array
    {
        $created = 0;
        $existing = 0;

        foreach ($this->discoverPublicRoutes() as $entry) {
            $path = PageSeoMeta::normalizePath($entry['page_path']);
            $record = PageSeoMeta::where('page_path', $path)->first();

            if ($record) {
                if (! $record->route_name && ! empty($entry['route_name'])) {
                    $record->update(['route_name' => $entry['route_name']]);
                }
                $existing++;
                continue;
            }

            PageSeoMeta::create($entry);
            $created++;
        }

        // Also sync published dynamic CMS pages (/pages/{slug})
        if (class_exists(Page::class)) {
            try {
                foreach (Page::query()->where('is_published', true)->get() as $cmsPage) {
                    $path = PageSeoMeta::normalizePath('/pages/' . $cmsPage->slug);
                    if (PageSeoMeta::where('page_path', $path)->exists()) {
                        $existing++;
                        continue;
                    }

                    PageSeoMeta::create([
                        'page_path' => $path,
                        'route_name' => 'pages.show',
                        'page_name' => 'CMS: ' . $cmsPage->title,
                        'meta_title' => $cmsPage->meta_title ?: ($cmsPage->title . ' | Exppress Car Wash'),
                        'meta_description' => $cmsPage->meta_description ?: $cmsPage->excerpt,
                        'meta_keywords' => $cmsPage->meta_keywords,
                        'meta_robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
                        'canonical_url' => 'https://www.exppresscarwash.com' . $path,
                        'og_type' => 'website',
                        'is_active' => true,
                    ]);
                    $created++;
                }
            } catch (\Throwable) {
                // Ignore if pages table is not available.
            }
        }

        PageSeoMeta::clearCache();

        return [
            'created' => $created,
            'existing' => $existing,
            'total' => $created + $existing,
        ];
    }

    /**
     * Inspect registered Laravel GET routes and extract Blade SEO defaults.
     *
     * @return list<array<string, mixed>>
     */
    public function discoverPublicRoutes(): array
    {
        $excludedPrefixes = [
            'admin',
            'api',
            'sanctum',
            'up',
            'login',
            'logout',
            'register',
            'forgot-password',
            'reset-password',
            'verify-email',
            'confirm-password',
            'dashboard',
            'profile',
            'email',
            '_ignition',
            'storage',
        ];

        $excludedExact = [
            '/blog/feed.xml',
            '/blog/sitemap.xml',
            '/blog/search',
        ];

        $entries = [];
        $seen = [];

        foreach (Route::getRoutes()->getRoutes() as $route) {
            if (! in_array('GET', $route->methods(), true)) {
                continue;
            }

            $uri = trim($route->uri(), '/');

            // Skip parameterized routes (handled individually or as custom paths)
            if (str_contains($uri, '{')) {
                continue;
            }

            // Skip redirect routes
            $actionUses = $route->getAction('uses');
            if (is_string($actionUses) && str_contains($actionUses, 'RedirectController')) {
                continue;
            }

            $firstSegment = explode('/', $uri)[0] ?? '';
            if ($firstSegment !== '' && in_array($firstSegment, $excludedPrefixes, true)) {
                continue;
            }

            $path = PageSeoMeta::normalizePath($uri);
            if (in_array($path, $excludedExact, true) || isset($seen[$path])) {
                continue;
            }

            $seen[$path] = true;
            $viewName = $this->resolveViewName($route, $path);
            $extracted = $viewName ? $this->extractBladeMeta($viewName) : [];

            $entries[] = [
                'page_path' => $path,
                'route_name' => $route->getName(),
                'page_name' => $this->friendlyPageName($path, $route->getName()),
                'meta_title' => $extracted['title'] ?? null,
                'meta_description' => $extracted['meta_description'] ?? null,
                'meta_keywords' => $extracted['meta_keywords'] ?? null,
                'meta_robots' => $extracted['meta_robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
                'canonical_url' => $extracted['canonical'] ?? ('https://www.exppresscarwash.com' . ($path === '/' ? '' : $path)),
                'og_type' => $extracted['og_type'] ?? 'website',
                'og_title' => $extracted['og_title'] ?? null,
                'og_description' => $extracted['og_description'] ?? null,
                'og_image' => $extracted['og_image'] ?? null,
                'twitter_title' => $extracted['twitter_title'] ?? null,
                'twitter_description' => $extracted['twitter_description'] ?? null,
                'twitter_image' => $extracted['twitter_image'] ?? null,
                'is_active' => true,
            ];
        }

        usort($entries, fn (array $a, array $b) => strcmp($a['page_path'], $b['page_path']));

        return $entries;
    }

    private function resolveViewName(\Illuminate\Routing\Route $route, string $path): ?string
    {
        if ($path === '/') {
            return 'index';
        }

        $defaults = $route->defaults ?? [];
        if (! empty($defaults['view']) && is_string($defaults['view'])) {
            return $defaults['view'];
        }

        $fallbackMap = [
            '/booking' => 'booking',
            '/franchise-apply' => 'franchise-apply',
            '/blog' => 'blog.index',
        ];

        return $fallbackMap[$path] ?? null;
    }

    /**
     * Parse simple @section('key', 'value') pairs from a Blade file.
     *
     * @return array<string, string>
     */
    private function extractBladeMeta(string $viewName): array
    {
        $relative = str_replace('.', DIRECTORY_SEPARATOR, $viewName) . '.blade.php';
        $fullPath = resource_path('views' . DIRECTORY_SEPARATOR . $relative);

        if (! File::exists($fullPath)) {
            return [];
        }

        $contents = File::get($fullPath);
        $keys = [
            'title',
            'meta_description',
            'meta_keywords',
            'meta_robots',
            'canonical',
            'og_type',
            'og_title',
            'og_description',
            'og_image',
            'twitter_title',
            'twitter_description',
            'twitter_image',
        ];

        $result = [];
        foreach ($keys as $key) {
            $pattern = "/@section\(\s*['\"]" . preg_quote($key, '/') . "['\"]\s*,\s*(['\"])((?:\\\\.|(?!\\1).)*)\\1\s*\)/s";
            if (preg_match($pattern, $contents, $match)) {
                $result[$key] = stripcslashes($match[2]);
            }
        }

        return $result;
    }

    private function friendlyPageName(string $path, ?string $routeName): string
    {
        $known = [
            '/' => 'Home Page',
            '/about' => 'About Us',
            '/contact' => 'Contact Us',
            '/faq' => 'Frequently Asked Questions',
            '/franchise' => 'Franchise Overview',
            '/programs' => 'Car Wash Programs',
            '/cleaning-process' => 'Cleaning Process',
            '/car-polishing' => 'Car Polishing & Waxing',
            '/car-detailing' => 'Car Detailing',
            '/car-detailing-franchise' => 'Car Detailing Franchise',
            '/ceramic-coating' => 'Ceramic Coating Overview',
            '/1-year-ceramic-coating' => '1 Year Ceramic Coating',
            '/2-year-ceramic-coating' => '2 Year Ceramic Coating',
            '/5-year-ceramic-coating' => '5 Year Ceramic Coating',
            '/paint-protection-film' => 'Paint Protection Film (PPF)',
            '/clear-ppf' => 'Clear PPF',
            '/matteppf' => 'Matte PPF',
            '/black-paint-protective-film' => 'Black PPF',
            '/texture-ppf' => 'Texture PPF',
            '/custom-fit-ppf' => 'Custom Fit PPF',
            '/sunroofppf' => 'Sunroof PPF',
            '/ecw-franchise-process' => 'Franchise Process',
            '/propertyonrent' => 'Rent Your Property',
            '/concept' => 'Our Concept',
            '/about-manmachine' => 'About Manmachine',
            '/team' => 'Our Team',
            '/booking' => 'Book a Car Wash',
            '/franchise-apply' => 'Franchise Application Form',
            '/blog' => 'Blog & Insights',
            '/navigation' => 'Navigation / Sitemap',
            '/sitemap' => 'HTML Sitemap',
        ];

        if (isset($known[$path])) {
            return $known[$path];
        }

        $label = $routeName ?: trim($path, '/');

        return Str::headline(str_replace(['.', '/', '-', '_'], ' ', $label));
    }
}
