<?php

namespace App\Http\Controllers;

use App\Models\BlogAuthor;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogRedirect;
use App\Models\BlogSetting;
use App\Models\BlogTag;
use App\Services\BlogContent;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    private function query()
    {
        return BlogPost::discoverable()->with(['author.user', 'image', 'categories', 'tags', 'seo']);
    }

    public function index(Request $request)
    {
        return $this->listing($request);
    }

    public function search(Request $request)
    {
        $request->validate(['q' => 'nullable|string|max:150']);

        return $this->listing($request, 'Search results', 'search');
    }

    public function category(Request $request, string $slug)
    {
        $category = BlogCategory::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return $this->listing($request, $category->name, 'category', $category);
    }

    public function tag(Request $request, string $slug)
    {
        $tag = BlogTag::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return $this->listing($request, $tag->name, 'tag', $tag);
    }

    public function author(Request $request, string $slug)
    {
        $author = BlogAuthor::with('user')->where('slug', $slug)->firstOrFail();

        return $this->listing($request, $author->user->name, 'author', $author);
    }

    private function listing(Request $request, string $heading = 'Blog & Insights', string $kind = 'index', $archive = null)
    {
        $request->validate(['page' => 'nullable|integer|min:1|max:10000']);
        $query = $this->query();
        if ($kind === 'category') {
            $query->whereHas('categories', fn ($q) => $q->whereKey($archive->id));
        }
        if ($kind === 'tag') {
            $query->whereHas('tags', fn ($q) => $q->whereKey($archive->id));
        }
        if ($kind === 'author') {
            $query->where('author_id', $archive->id);
        }
        $term = $kind === 'search' ? trim($request->query('q', '')) : '';
        if ($term !== '') {
            $query->where(fn ($q) => $q->where('title', 'like', '%'.$term.'%')->orWhere('excerpt', 'like', '%'.$term.'%'));
        }
        $posts = $query->orderByDesc('published_at')->orderByDesc('id')->paginate(9)->withQueryString();
        abort_if($posts->currentPage() > $posts->lastPage() && $posts->currentPage() > 1, 404);
        $featured = $kind === 'index' && $posts->currentPage() === 1 ? $this->query()->where('is_featured', true)->latest('published_at')->first() : null;
        $description = $archive?->meta_description ?? $archive?->description ?? BlogSetting::valueFor('description', 'Practical car wash, detailing and vehicle-care advice from Exppress Car Wash.');
        $canonical = $request->url().($posts->currentPage() > 1 ? '?page='.$posts->currentPage() : '');
        $title = ($archive?->meta_title ?: $heading).($posts->currentPage() > 1 ? ' — Page '.$posts->currentPage() : '').' | Exppress Car Wash';

        return view('blog.index', compact('posts', 'heading', 'description', 'title', 'canonical', 'kind', 'term', 'featured', 'archive') + [
            'categories' => BlogCategory::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function show(string $slug)
    {
        $post = BlogPost::published()->with(['author.user', 'categories', 'tags', 'image', 'seo'])->where('slug', $slug)->first();
        if (! $post) {
            $redirect = BlogRedirect::where('old_slug', $slug)->whereHas('post', fn ($q) => $q->published())->with('post')->first();
            if ($redirect) {
                return redirect()->route('blog.show', $redirect->post->slug, 301);
            }
            abort(404);
        }

        return $this->article($post);
    }

    public function preview(BlogPost $post)
    {
        return $this->article($post->load(['author.user', 'categories', 'tags', 'image', 'seo']), true);
    }

    private function article(BlogPost $post, bool $preview = false)
    {
        $prepared = app(BlogContent::class)->prepare($post->content);
        $related = $this->query()->whereKeyNot($post->id)->where(function ($q) use ($post) {
            $q->whereHas('categories', fn ($q) => $q->whereIn('blog_categories.id', $post->categories->modelKeys()))
                ->orWhereHas('tags', fn ($q) => $q->whereIn('blog_tags.id', $post->tags->modelKeys()));
        })->latest('published_at')->limit(3)->get();

        return response()->view('blog.show', compact('post', 'preview', 'prepared', 'related'))
            ->header('X-Robots-Tag', $preview ? 'noindex, nofollow' : (($post->seo?->robots_index ?? true) ? 'index' : 'noindex'))
            ->header('Cache-Control', $preview ? 'private, no-store' : 'no-cache');
    }

    public function sitemap()
    {
        return response()->stream(function () {
            echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            foreach ($this->query()->orderBy('id')->lazyById(200) as $post) {
                if ($post->seo?->canonical_url && $post->seo->canonical_url !== route('blog.show', $post->slug)) {
                    continue;
                }
                echo '<url><loc>'.htmlspecialchars(route('blog.show', $post->slug), ENT_XML1).'</loc><lastmod>'.$post->updated_at->toAtomString().'</lastmod></url>';
            }
            echo '</urlset>';
        }, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function feed()
    {
        return response()->view('blog.feed', ['posts' => $this->query()->latest('published_at')->limit(30)->get()])->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
