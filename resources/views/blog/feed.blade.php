{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0"><channel><title>Exppress Car Wash Blog</title><link>{{ route('blog.index') }}</link><description>Car care advice and insights.</description><language>en-IN</language>
@foreach($posts as $post)<item><title>{{ $post->title }}</title><link>{{ route('blog.show',$post->slug) }}</link><guid>{{ route('blog.show',$post->slug) }}</guid><description>{{ $post->excerpt }}</description><pubDate>{{ $post->published_at->toRssString() }}</pubDate></item>@endforeach
</channel></rss>
