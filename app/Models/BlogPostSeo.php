<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPostSeo extends Model
{
    protected $table = 'blog_post_seo';

    protected $fillable = ['meta_title', 'meta_description', 'canonical_url', 'og_title', 'og_description', 'og_image', 'twitter_title', 'twitter_description', 'twitter_image', 'robots_index', 'robots_follow'];

    protected function casts(): array
    {
        return ['robots_index' => 'boolean', 'robots_follow' => 'boolean'];
    }
}
