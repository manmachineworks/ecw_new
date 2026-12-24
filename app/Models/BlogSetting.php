<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class BlogSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function valueFor(string $key, string $default = ''): string
    {
        return (string) (Cache::remember('blog.setting.'.$key, 300, fn () => static::where('key', $key)->value('value')) ?? $default);
    }
}
