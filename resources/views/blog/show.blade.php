@extends('layouts.main')
@section('title', $post->seo?->meta_title ?: $post->title.' | Exppress Car Wash')
@section('meta_description', $post->seo?->meta_description ?: ($post->excerpt ?? ''))
@section('canonical', $post->seo?->canonical_url ?: route('blog.show', $post->slug))
@section('og_type', 'article')
@section('og_title', $post->seo?->og_title ?: $post->title)
@section('og_description', $post->seo?->og_description ?: ($post->excerpt ?? ''))
@section('og_image', $post->seo?->og_image ?: ($post->image?->url ?? asset('assets/img/og/exppress-car-wash.jpg')))
@section('twitter_title', $post->seo?->twitter_title ?: ($post->seo?->og_title ?: $post->title))
@section('twitter_description', $post->seo?->twitter_description ?: ($post->seo?->og_description ?: ($post->excerpt ?? '')))
@section('twitter_image', $post->seo?->twitter_image ?: ($post->seo?->og_image ?: ($post->image?->url ?? asset('assets/img/og/exppress-car-wash.jpg'))))
@section('meta_robots', ($preview || !($post->seo?->robots_index ?? true) ? 'noindex' : 'index').', '.($preview || !($post->seo?->robots_follow ?? true) ? 'nofollow' : 'follow'))
@push('css')<link rel="stylesheet" href="{{ asset('assets/css/pages/blog.css') }}?v={{ filemtime(public_path('assets/css/pages/blog.css')) }}">@endpush
@section('content')
<main class="ecw-blog"><div class="container">
<nav aria-label="Breadcrumb" class="blog-breadcrumb"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('blog.index') }}">Blog</a> / <span aria-current="page">{{ $post->title }}</span></nav>
@if($preview)<p class="blog-notice" role="status">Private preview — this article may not be published. This link expires after 30 minutes.</p>@endif
<article>
<header class="blog-article-header">
    <div class="blog-kicker">@foreach($post->categories->where('is_active',true) as $category)<a href="{{ route('blog.category', $category->slug) }}">{{ $category->name }}</a> @endforeach</div>
    <h1>{{ $post->title }}</h1><p class="blog-meta">By <a href="{{ route('blog.author', $post->author->slug) }}">{{ $post->author->user->name }}</a> · @if($post->published_at)Published <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->format('d M Y') }}</time>@else Draft @endif · {{ $post->reading_minutes }} min read
    @if($post->published_at && $post->updated_at->gt($post->published_at))<br>Updated <time datetime="{{ $post->updated_at->toAtomString() }}">{{ $post->updated_at->format('d M Y') }}</time>@endif</p>
    @if($post->excerpt)<p class="blog-intro">{{ $post->excerpt }}</p>@endif
</header>
@if($post->image)<figure class="blog-hero-image"><img src="{{ $post->image->url }}" srcset="{{ $post->image->srcset }}" sizes="(max-width: 1040px) 100vw, 1040px" alt="{{ $post->image->alt }}" width="{{ $post->image->width }}" height="{{ $post->image->height }}" fetchpriority="high" decoding="async"></figure>@endif
<div class="blog-reading-layout {{ count($prepared['toc']) ? '' : 'blog-reading-layout--full' }}">
@if(count($prepared['toc']))<aside class="blog-toc"><nav aria-label="Table of contents"><h2>In this article</h2><ol>@foreach($prepared['toc'] as $entry)<li class="{{ $entry['level'] === 'h3' ? 'blog-toc-sub' : '' }}"><a href="#{{ $entry['id'] }}">{{ $entry['title'] }}</a></li>@endforeach</ol></nav></aside>@endif
<div class="blog-prose">{!! $prepared['html'] !!}</div>
</div>
<footer class="blog-article-footer">
    <div class="blog-categories" aria-label="Tags">@foreach($post->tags->where('is_active',true) as $tag)<a href="{{ route('blog.tag',$tag->slug) }}">{{ $tag->name }}</a>@endforeach</div>
    @unless($preview)<nav class="blog-share" aria-label="Share article"><span>Share this article</span><a rel="noopener noreferrer" target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode(route('blog.show',$post->slug)) }}">Facebook</a><a rel="noopener noreferrer" target="_blank" href="https://twitter.com/intent/tweet?url={{ rawurlencode(route('blog.show',$post->slug)) }}&amp;text={{ rawurlencode($post->title) }}">X</a><a href="mailto:?subject={{ rawurlencode($post->title) }}&amp;body={{ rawurlencode(route('blog.show',$post->slug)) }}">Email</a></nav>@endunless
    <section class="blog-author"><h2>About {{ $post->author->user->name }}</h2><p>{{ $post->author->bio }}</p><a href="{{ route('blog.author',$post->author->slug) }}">More articles by this author</a></section>
    @if($policy = \App\Models\BlogSetting::valueFor('editorial_policy'))<p class="blog-editorial">{{ $policy }}</p>@endif
</footer>
</article>
@if($related->isNotEmpty())<section aria-labelledby="related-title"><h2 id="related-title" class="blog-section-title">Related articles</h2><div class="blog-grid">@foreach($related as $article)@include('blog.partials.card')@endforeach</div></section>@endif
</div></main>
@unless($preview)
@php
$schema = ['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>$post->title,'description'=>$post->seo?->meta_description ?: $post->excerpt,'author'=>['@type'=>'Person','name'=>$post->author->user->name,'url'=>route('blog.author',$post->author->slug)],'publisher'=>['@type'=>'Organization','@id'=>url('/').'#organization','name'=>'Exppress Car Wash','url'=>url('/')],'datePublished'=>$post->published_at?->toAtomString(),'dateModified'=>$post->updated_at->toAtomString(),'mainEntityOfPage'=>$post->seo?->canonical_url ?: route('blog.show',$post->slug)];
if($post->image) $schema['image'] = $post->image->url;
$crumbs = ['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>route('home')],['@type'=>'ListItem','position'=>2,'name'=>'Blog','item'=>route('blog.index')],['@type'=>'ListItem','position'=>3,'name'=>$post->title,'item'=>route('blog.show',$post->slug)]]];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($crumbs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
@endunless
@endsection
