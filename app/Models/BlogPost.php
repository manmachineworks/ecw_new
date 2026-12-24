<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogPost extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'featured_image_id', 'author_id', 'status', 'is_featured', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'is_featured' => 'boolean'];
    }

    public function author()
    {
        return $this->belongsTo(BlogAuthor::class);
    }

    public function image()
    {
        return $this->belongsTo(BlogMedia::class, 'featured_image_id');
    }

    public function seo()
    {
        return $this->hasOne(BlogPostSeo::class);
    }

    public function categories()
    {
        return $this->belongsToMany(BlogCategory::class, 'blog_post_category');
    }

    public function tags()
    {
        return $this->belongsToMany(BlogTag::class, 'blog_post_tag');
    }

    public function scopePublished($query)
    {
        return $query->whereIn('status', ['published', 'scheduled'])->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeDiscoverable($query)
    {
        return $query->published()->whereHas('seo', fn ($q) => $q->where('robots_index', true));
    }

    public function getReadingMinutesAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->content)) / 200));
    }
}
