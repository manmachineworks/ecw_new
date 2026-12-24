<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class BlogMedia extends Model
{
    protected $table = 'blog_media';

    protected $fillable = ['path', 'alt', 'width', 'height'];

    public function getUrlAttribute()
    {
        return Storage::disk('public')->url($this->path);
    }

    public function getSrcsetAttribute(): string
    {
        $variants = [];
        foreach ([480, 960] as $width) {
            if ($width < $this->width) {
                $variants[] = Storage::disk('public')->url(str_replace('.webp', '-'.$width.'.webp', $this->path)).' '.$width.'w';
            }
        }
        $variants[] = $this->url.' '.$this->width.'w';

        return implode(', ', $variants);
    }
}
