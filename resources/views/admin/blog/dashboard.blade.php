@extends('layouts.admin-panel')
@section('title','Blog management')
@section('admin_panel_content')
<div class="admin-ref__panel blog-workspace">
    <div class="admin-ref__header">
        <div><span class="blog-eyebrow">EXPPRESS CAR WASH / CONTENT STUDIO</span><h1>Blog overview</h1><p>A home for your ideas, expert advice, and latest stories.</p></div>
        <a href="{{ route('admin.blog.posts.create') }}" class="admin-ref__add-btn"><span aria-hidden="true">+</span> Create article</a>
    </div>
    @include('admin.blog.nav')
    <div class="blog-stats">
        @foreach(['draft'=>['Drafts','Stories in the making','fa-pen'], 'published'=>['Published','Articles marked as published','fa-check'], 'scheduled'=>['Scheduled','Planned for your readers','fa-calendar-alt']] as $key=>$item)
        <a class="blog-stat blog-stat--{{ $key }}" href="{{ route('admin.blog.posts.index',['status'=>$key]) }}">
            <div class="blog-stat-top"><span>{{ $item[0] }}</span><i class="fas {{ $item[2] }}" aria-hidden="true"></i></div>
            <strong>{{ $counts[$key] ?? 0 }}</strong><div class="blog-stat-bottom"><span>{{ $item[1] }}</span><span aria-hidden="true">?</span></div>
        </a>
        @endforeach
    </div>
    <div class="blog-dashboard-grid">
        <section class="blog-start"><span class="blog-eyebrow">YOUR NEXT GREAT STORY</span><h2>Good car care starts<br>with good advice.</h2><p>Turn your team's expertise into helpful articles for every car owner.</p><a class="admin-ref__add-btn" href="{{ route('admin.blog.posts.create') }}">Write an article <span aria-hidden="true">?</span></a></section>
        <section class="blog-section"><div class="blog-section-heading"><span><i class="fas fa-globe" aria-hidden="true"></i></span><div><h2>Live on your blog</h2><p><strong>{{ $due }}</strong> {{ $due == 1 ? 'article is' : 'articles are' }} currently available to readers.</p></div></div><p class="admin-ref__hint">Scheduled articles become public automatically when their publication time arrives.</p><a class="blog-text-link" href="{{ route('blog.index') }}" target="_blank" rel="noopener">Visit the public blog ?</a><div class="blog-resource-links"><a href="{{ route('admin.blog.posts.index') }}">Manage all articles <span aria-hidden="true">?</span></a><a href="{{ route('admin.blog.library','media') }}">Manage media <span aria-hidden="true">?</span></a><a href="{{ route('admin.blog.library','authors') }}">Manage authors <span aria-hidden="true">?</span></a></div></section>
    </div>
</div>
@endsection
