<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\BlogPostSeo;
use App\Models\BlogRedirect;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BlogService
{
    public function save(BlogPost $post, array $data): BlogPost
    {
        return DB::transaction(function () use ($post, $data) {
            $old = $post->slug;
            $wasPublic = $post->exists && $post->status !== 'draft';
            $data['content'] = app(BlogContent::class)->prepare($data['content'])['html'];
            if (trim(strip_tags($data['content'])) === '' && ! str_contains($data['content'], '<img') && ! str_contains($data['content'], '<iframe')) {
                throw ValidationException::withMessages(['content' => 'Add article text or media before saving.']);
            }
            if (empty($data['excerpt'])) {
                $data['excerpt'] = Str::limit(trim(html_entity_decode(strip_tags($data['content']), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 220);
            }
            if ($data['status'] === 'published' && empty($data['published_at'])) {
                $data['published_at'] = now();
            }
            $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
            $post->fill(Arr::only($data, $post->getFillable()))->save();
            $post->categories()->sync($data['categories'] ?? []);
            $post->tags()->sync($data['tags'] ?? []);
            $post->seo()->updateOrCreate([], Arr::only($data, (new BlogPostSeo)->getFillable()));
            BlogRedirect::where('old_slug', $post->slug)->where('blog_post_id', $post->id)->delete();
            if ($wasPublic && $old !== $post->slug) {
                BlogRedirect::updateOrCreate(['old_slug' => $old], ['blog_post_id' => $post->id]);
            }

            return $post;
        });
    }
}
