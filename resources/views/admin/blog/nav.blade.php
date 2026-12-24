<nav class="blog-admin-nav" aria-label="Blog management">
    <a @if(request()->routeIs('admin.blog.dashboard')) aria-current="page" @endif href="{{ route('admin.blog.dashboard') }}">Dashboard</a><a @if(request()->routeIs('admin.blog.posts.index') && !request('status')) aria-current="page" @endif href="{{ route('admin.blog.posts.index') }}">All posts</a>
    @foreach(['published','draft','scheduled'] as $state)<a @if(request()->routeIs('admin.blog.posts.index') && request('status') === $state) aria-current="page" @endif href="{{ route('admin.blog.posts.index',['status'=>$state]) }}">{{ ucfirst($state) }}</a>@endforeach
    <a @if(request()->routeIs('admin.blog.posts.create')) aria-current="page" @endif href="{{ route('admin.blog.posts.create') }}">Add post</a>
    @foreach(['categories','tags','authors','media','settings'] as $section)<a @if(request()->routeIs('admin.blog.library') && request()->route('kind') === $section) aria-current="page" @endif href="{{ route('admin.blog.library',$section) }}">{{ ucfirst($section) }}</a>@endforeach
</nav>
