<?php

namespace App\Http\Requests;

use App\Models\BlogPost;
use App\Models\BlogRedirect;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveBlogPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage', BlogPost::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug($this->input('slug') ?: $this->input('title', ''))]);
    }

    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'title' => 'required|string|max:191',
            'slug' => ['required', 'string', 'max:191', 'alpha_dash', Rule::notIn(['search', 'category', 'tag', 'author', 'preview', 'feed.xml', 'sitemap.xml']), Rule::unique('blog_posts')->ignore($post?->id), function ($attribute, $value, $fail) use ($post) {
                if (BlogRedirect::where('old_slug', $value)->when($post, fn ($q) => $q->where('blog_post_id', '!=', $post->id))->exists()) {
                    $fail('This slug is reserved by an existing redirect.');
                }
            }],
            'excerpt' => 'nullable|string|max:1000', 'content' => 'required|string|max:500000',
            'author_id' => 'required|exists:blog_authors,id', 'status' => ['required', Rule::in(['draft', 'published', 'scheduled'])],
            'published_at' => ['nullable', 'date', 'required_if:status,scheduled'],
            'is_featured' => 'nullable|boolean', 'featured_image_id' => 'nullable|exists:blog_media,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:max_width=8000,max_height=8000',
            'image_alt' => 'nullable|required_with:image|string|max:191',
            'categories' => 'nullable|array', 'categories.*' => 'integer|exists:blog_categories,id',
            'tags' => 'nullable|array', 'tags.*' => 'integer|exists:blog_tags,id',
            'meta_title' => 'nullable|string|max:191', 'meta_description' => 'nullable|string|max:1000',
            'og_title' => 'nullable|string|max:191', 'og_description' => 'nullable|string|max:1000',
            'twitter_title' => 'nullable|string|max:191', 'twitter_description' => 'nullable|string|max:1000',
            'canonical_url' => 'nullable|url:http,https|max:2048', 'og_image' => 'nullable|url:http,https|max:2048',
            'twitter_image' => 'nullable|url:http,https|max:2048', 'robots_index' => 'required|boolean', 'robots_follow' => 'required|boolean',
        ];
    }
}
