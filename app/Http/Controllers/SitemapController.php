<?php

namespace App\Http\Controllers;

use App\Models\PageSeoMeta;
use App\Services\PageSeoDiscoveryService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(PageSeoDiscoveryService $discovery): Response
    {
        if (PageSeoMeta::count() === 0) {
            $discovery->syncAllPages();
        }

        $pages = PageSeoMeta::query()
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereNull('meta_robots')
                    ->orWhere('meta_robots', 'not like', '%noindex%');
            })
            ->orderByRaw("CASE WHEN page_path = '/' THEN 0 ELSE 1 END")
            ->orderBy('page_path')
            ->get();

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($pages as $page) {
            $loc = $page->canonical_url ?: ('https://www.exppresscarwash.com' . ($page->page_path === '/' ? '' : $page->page_path));
            $lastmod = optional($page->updated_at)->toAtomString() ?? now()->toAtomString();
            $priority = match (true) {
                $page->page_path === '/' => '1.0',
                in_array($page->page_path, ['/franchise', '/programs', '/cleaning-process', '/ceramic-coating', '/paint-protection-film', '/car-detailing'], true) => '0.9',
                default => '0.8',
            };
            $changefreq = $page->page_path === '/' ? 'weekly' : 'monthly';

            $xml[] = '  <url>';
            $xml[] = '    <loc>' . e($loc) . '</loc>';
            $xml[] = '    <lastmod>' . e($lastmod) . '</lastmod>';
            $xml[] = '    <changefreq>' . $changefreq . '</changefreq>';
            $xml[] = '    <priority>' . $priority . '</priority>';
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
