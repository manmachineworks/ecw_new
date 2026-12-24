<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSeoMeta;
use App\Services\PageSeoDiscoveryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $query = PageSeoMeta::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('page_name', 'like', "%{$search}%")
                    ->orWhere('page_path', 'like', "%{$search}%")
                    ->orWhere('meta_title', 'like', "%{$search}%")
                    ->orWhere('meta_description', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'missing') {
            $query->where(function ($q): void {
                $q->whereNull('meta_title')
                    ->orWhere('meta_title', '')
                    ->orWhereNull('meta_description')
                    ->orWhere('meta_description', '');
            });
        }

        $pages = $query
            ->orderByRaw("CASE WHEN page_path = '/' THEN 0 ELSE 1 END")
            ->orderBy('page_path')
            ->paginate(25)
            ->withQueryString();

        $stats = [
            'total' => PageSeoMeta::count(),
            'active' => PageSeoMeta::where('is_active', true)->count(),
            'complete' => PageSeoMeta::whereNotNull('meta_title')
                ->where('meta_title', '!=', '')
                ->whereNotNull('meta_description')
                ->where('meta_description', '!=', '')
                ->count(),
            'missing' => PageSeoMeta::where(function ($q): void {
                $q->whereNull('meta_title')
                    ->orWhere('meta_title', '')
                    ->orWhereNull('meta_description')
                    ->orWhere('meta_description', '');
            })->count(),
        ];

        return view('admin.seo.index', [
            'pages' => $pages,
            'stats' => $stats,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function sync(PageSeoDiscoveryService $discovery): RedirectResponse
    {
        $summary = $discovery->syncAllPages();

        return redirect()
            ->route('admin.seo.index')
            ->with('status', "Synced site pages: {$summary['created']} new page(s) imported, {$summary['existing']} existing entry(s) preserved.");
    }

    public function create(): View
    {
        return view('admin.seo.form', [
            'seo' => new PageSeoMeta([
                'og_type' => 'website',
                'meta_robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
                'is_active' => true,
            ]),
            'isEdit' => false,
            'robotsPresets' => $this->robotsPresets(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePayload($request);
        $seo = PageSeoMeta::create($data);

        return redirect()
            ->route('admin.seo.edit', $seo)
            ->with('status', "SEO metadata for \"{$seo->page_name}\" ({$seo->page_path}) created successfully.");
    }

    public function edit(PageSeoMeta $seo): View
    {
        return view('admin.seo.form', [
            'seo' => $seo,
            'isEdit' => true,
            'robotsPresets' => $this->robotsPresets(),
        ]);
    }

    public function update(Request $request, PageSeoMeta $seo): RedirectResponse
    {
        $data = $this->validatePayload($request, $seo);
        $seo->update($data);

        return redirect()
            ->route('admin.seo.edit', $seo)
            ->with('status', "SEO metadata for \"{$seo->page_name}\" ({$seo->page_path}) updated and cache refreshed.");
    }

    public function destroy(PageSeoMeta $seo): RedirectResponse
    {
        $label = "{$seo->page_name} ({$seo->page_path})";
        $seo->delete();

        return redirect()
            ->route('admin.seo.index')
            ->with('status', "Deleted SEO metadata entry for {$label}. The page will now use its Blade defaults.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, ?PageSeoMeta $existing = null): array
    {
        $normalizedPath = PageSeoMeta::normalizePath($request->input('page_path'));
        $request->merge(['page_path' => $normalizedPath]);

        $validated = $request->validate([
            'page_name' => ['required', 'string', 'max:160'],
            'page_path' => [
                'required',
                'string',
                'max:191',
                Rule::unique('page_seo_metas', 'page_path')->ignore($existing?->id),
            ],
            'route_name' => ['nullable', 'string', 'max:120'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:600'],
            'meta_keywords' => ['nullable', 'string', 'max:600'],
            'meta_robots' => ['nullable', 'string', 'max:191'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'og_type' => ['nullable', 'string', 'max:60'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:600'],
            'og_image' => ['nullable', 'string', 'max:500'],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string', 'max:600'],
            'twitter_image' => ['nullable', 'string', 'max:500'],
            'schema_json' => [
                'nullable',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $trimmed = trim((string) $value);
                    if ($trimmed === '') {
                        return;
                    }
                    json_decode($trimmed);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $fail('The JSON-LD Schema must be valid JSON (' . json_last_error_msg() . ').');
                    }
                },
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['og_type'] = $validated['og_type'] ?: 'website';
        if (isset($validated['schema_json'])) {
            $trimmedSchema = trim((string) $validated['schema_json']);
            $validated['schema_json'] = $trimmedSchema !== '' ? $trimmedSchema : null;
        }

        return $validated;
    }

    /**
     * @return array<string, string>
     */
    private function robotsPresets(): array
    {
        return [
            'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' => 'Index, Follow (Recommended Default)',
            'index, follow' => 'Index, Follow (Standard)',
            'noindex, follow' => 'Noindex, Follow',
            'noindex, nofollow' => 'Noindex, Nofollow (Hide from Search)',
        ];
    }
}
