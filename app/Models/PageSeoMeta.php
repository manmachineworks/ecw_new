<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class PageSeoMeta extends Model
{
    public const CACHE_KEY = 'ecw_page_seo_metas_map_v1';

    protected $table = 'page_seo_metas';

    protected $fillable = [
        'page_path',
        'route_name',
        'page_name',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_robots',
        'canonical_url',
        'og_type',
        'og_title',
        'og_description',
        'og_image',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'schema_json',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model): void {
            $model->page_path = self::normalizePath($model->page_path);
        });

        static::saved(fn () => self::clearCache());
        static::deleted(fn () => self::clearCache());
    }

    public static function normalizePath(?string $path): string
    {
        $raw = trim((string) $path);
        if ($raw === '' || $raw === '/') {
            return '/';
        }

        if (preg_match('#^https?://#i', $raw)) {
            $raw = (string) parse_url($raw, PHP_URL_PATH);
        }

        $raw = explode('?', $raw, 2)[0];
        $raw = '/' . trim($raw, '/');

        return $raw === '' ? '/' : $raw;
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Load all active SEO records keyed by normalized path.
     *
     * @return array<string, self>
     */
    public static function activeMap(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function (): array {
                if (! Schema::hasTable('page_seo_metas')) {
                    return [];
                }

                return self::query()
                    ->where('is_active', true)
                    ->get()
                    ->keyBy('page_path')
                    ->all();
            });
        } catch (\Throwable) {
            return [];
        }
    }

    public static function forRequest(?Request $request = null): ?self
    {
        $request ??= request();
        if (! $request) {
            return null;
        }

        $path = self::normalizePath($request->getPathInfo());
        $map = self::activeMap();

        if (isset($map[$path])) {
            return $map[$path];
        }

        $routeName = $request->route()?->getName();
        if ($routeName) {
            foreach ($map as $record) {
                if ($record->route_name === $routeName) {
                    return $record;
                }
            }
        }

        return null;
    }

    public function resolvedImageUrl(?string $image): ?string
    {
        $image = trim((string) $image);
        if ($image === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $image)) {
            return $image;
        }

        return asset(ltrim($image, '/'));
    }
}
