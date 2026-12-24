<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveBlogPostRequest;
use App\Models\BlogAuthor;
use App\Models\BlogCategory;
use App\Models\BlogMedia;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Services\BlogMediaService;
use App\Services\BlogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['q' => 'nullable|string|max:150', 'status' => 'nullable|in:draft,published,scheduled', 'sort' => 'nullable|in:newest,oldest,title']);
        $posts = BlogPost::with(['author.user', 'categories'])->when($request->query('q'), fn ($q, $s) => $q->where('title', 'like', '%'.$s.'%'))
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s));
        match ($request->query('sort')) {
            'oldest' => $posts->oldest(), 'title' => $posts->orderBy('title'), default => $posts->latest()
        };

        return view('admin.blog.index', ['posts' => $posts->paginate(20)->withQueryString()]);
    }

    public function dashboard()
    {
        return view('admin.blog.dashboard', ['counts' => BlogPost::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'), 'due' => BlogPost::published()->count()]);
    }

    private function form(BlogPost $post)
    {
        return view('admin.blog.form', compact('post') + ['categories' => BlogCategory::orderBy('name')->get(), 'tags' => BlogTag::orderBy('name')->get(), 'authors' => BlogAuthor::with('user')->get(), 'media' => BlogMedia::latest()->limit(100)->get(), 'previewUrl' => $post->exists ? URL::temporarySignedRoute('blog.preview', now()->addMinutes(30), ['post' => $post->id]) : null]);
    }

    public function create()
    {
        return $this->form(new BlogPost(['status' => 'draft']));
    }

    public function edit(BlogPost $post)
    {
        return $this->form($post->load(['seo', 'categories', 'tags']));
    }

    public function store(SaveBlogPostRequest $request, BlogService $service)
    {
        return $this->persist($request, new BlogPost, $service);
    }

    public function update(SaveBlogPostRequest $request, BlogPost $post, BlogService $service)
    {
        return $this->persist($request, $post, $service);
    }

    private function persist(SaveBlogPostRequest $request, BlogPost $post, BlogService $service)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['featured_image_id'] = app(BlogMediaService::class)->store($request->file('image'), $data['image_alt'])->id;
        }
        $post = $service->save($post, $data);

        return redirect()->route('admin.blog.posts.edit', $post)->with('status', 'Article saved.');
    }

    public function destroy(BlogPost $post)
    {
        $post->delete();

        return redirect()->route('admin.blog.posts.index')->with('status', 'Article deleted.');
    }
}
