@extends('layouts.main')
@section('title', $title)
@section('meta_description', $description)
@section('canonical', $canonical)
@section('meta_robots', $kind === 'search' ? 'noindex, follow' : 'index, follow')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/pages/blog.css') }}?v={{ filemtime(public_path('assets/css/pages/blog.css')) }}">
<link rel="alternate" type="application/rss+xml" title="Exppress Car Wash Blog" href="{{ route('blog.feed') }}">
@endpush
@section('content')
<main class="ecw-blog">
<div class="container">
    <nav aria-label="Breadcrumb" class="blog-breadcrumb"><a href="{{ route('home') }}">Home</a> / @if($kind !== 'index')<a href="{{ route('blog.index') }}">Blog</a> / @endif<span aria-current="page">{{ $kind === 'index' ? 'Blog' : $heading }}</span></nav>
    <header class="blog-header">
        <div><span class="blog-kicker">Exppress journal</span><h1>{{ $heading }}</h1><p>{{ $description }}</p>@if($kind === 'author')<p>{{ $archive->bio }}</p>@endif</div>
        <form action="{{ route('blog.search') }}" method="get" role="search" class="blog-search"><label for="blog-search">Search articles</label><div><input type="search" id="blog-search" name="q" value="{{ $term }}" maxlength="150" placeholder="Search car care advice"><button type="submit">Search</button></div></form>
    </header>
    <nav aria-label="Blog categories" class="blog-categories"><a href="{{ route('blog.index') }}" @if($kind === 'index') aria-current="page" @endif>All articles</a>@foreach($categories as $category)<a href="{{ route('blog.category', $category->slug) }}" @if($kind === 'category' && $archive->id === $category->id) aria-current="page" @endif>{{ $category->name }}</a>@endforeach</nav>
    @if($featured)
    <section class="blog-featured" aria-labelledby="featured-title">
        @if($featured->image)<a href="{{ route('blog.show', $featured->slug) }}" tabindex="-1" aria-hidden="true"><img src="{{ $featured->image->url }}" srcset="{{ $featured->image->srcset }}" sizes="(max-width: 767px) 100vw, 650px" alt="{{ $featured->image->alt }}" width="{{ $featured->image->width }}" height="{{ $featured->image->height }}" fetchpriority="high"></a>@endif
        <div><span class="blog-kicker">Featured · {{ $featured->categories->first()?->name }}</span><h2 id="featured-title"><a href="{{ route('blog.show', $featured->slug) }}">{{ $featured->title }}</a></h2><p>{{ $featured->excerpt }}</p><p class="blog-meta">{{ $featured->author->user->name }} · {{ $featured->published_at->format('d M Y') }} · {{ $featured->reading_minutes }} min read</p><a class="blog-read" href="{{ route('blog.show', $featured->slug) }}">Read article ↗</a></div>
    </section>
    @endif
    <section aria-labelledby="latest-title"><h2 id="latest-title" class="blog-section-title">{{ $kind === 'search' ? 'Results for “'.$term.'”' : 'Latest articles' }}</h2>
    <div class="blog-grid">@forelse($posts as $article)@include('blog.partials.card')@empty<p class="blog-empty">No articles found. Try another search or <a href="{{ route('blog.index') }}">browse all articles</a>.</p>@endforelse</div>
    <div class="blog-pagination">{{ $posts->links() }}</div></section>
</div>
</main>
@php
$listSchema = ['@context'=>'https://schema.org','@type'=>'CollectionPage','name'=>$heading,'description'=>$description,'url'=>$canonical];
$crumbSchema = ['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>route('home')],['@type'=>'ListItem','position'=>2,'name'=>'Blog','item'=>route('blog.index')]]];
if ($kind !== 'index') $crumbSchema['itemListElement'][] = ['@type'=>'ListItem','position'=>3,'name'=>$heading,'item'=>$canonical];
@endphp
<script type="application/ld+json">{!! json_encode($listSchema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($crumbSchema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
