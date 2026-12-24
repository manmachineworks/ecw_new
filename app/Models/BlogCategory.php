<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'meta_title', 'meta_description', 'is_active', 'sort_order'];

    public function posts()
    {
        return $this->belongsToMany(BlogPost::class, 'blog_post_category');
    }
}
