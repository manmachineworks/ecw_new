@extends('layouts.admin-panel')
@section('title','Blog '.ucfirst($kind))
@section('admin_panel_content')
<div class="admin-ref__panel"><h1>Blog {{ $kind }}</h1>@include('admin.blog.nav')
@if($errors->any())<ul role="alert" class="admin-ref__errors">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
<h2>{{ $editing ? 'Edit entry' : ($kind === 'settings' ? 'Editorial settings' : 'Add entry') }}</h2>
<form method="post" action="{{ route('admin.blog.library.save',$kind) }}" enctype="multipart/form-data" class="admin-ref__content-stack mb-5">@csrf
@if($editing)<input type="hidden" name="id" value="{{ $editing->id }}">@endif
<div class="admin-ref__grid">
@if($kind === 'settings')
@foreach(['description'=>'Blog introduction','editorial_policy'=>'Editorial policy / content standards'] as $key=>$label)<div class="admin-ref__field admin-ref__field--full"><label for="{{ $key }}">{{ $label }}</label><textarea id="{{ $key }}" name="{{ $key }}">{{ old($key,\App\Models\BlogSetting::valueFor($key)) }}</textarea></div>@endforeach
@elseif($kind === 'media')
<div class="admin-ref__field"><label for="image">Image (JPEG, PNG, WebP; maximum 5 MB)</label><input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" required></div><div class="admin-ref__field"><label for="alt">Image description / alt text</label><input id="alt" name="alt" value="{{ old('alt') }}" required maxlength="191"></div>
@else
@if($kind === 'authors')<div class="admin-ref__field"><label for="user_id">Existing user</label><select id="user_id" name="user_id" required>@foreach($users as $user)<option value="{{ $user->id }}" @selected(old('user_id',$editing?->user_id) == $user->id)>{{ $user->name }}</option>@endforeach</select></div>@else<div class="admin-ref__field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name',$editing?->name) }}" required maxlength="191"></div>@endif
<div class="admin-ref__field"><label for="slug">URL slug</label><input id="slug" name="slug" value="{{ old('slug',$editing?->slug) }}" maxlength="191" @required($kind === 'authors')><small>Use a stable slug; archive slug changes do not create post redirects.</small></div>
@if($kind === 'authors')<div class="admin-ref__field admin-ref__field--full"><label for="bio">Author biography</label><textarea id="bio" name="bio">{{ old('bio',$editing?->bio) }}</textarea></div>@else
@foreach(['description','meta_title','meta_description'] as $field)<div class="admin-ref__field"><label for="{{ $field }}">{{ ucfirst(str_replace('_',' ',$field)) }}</label><textarea id="{{ $field }}" name="{{ $field }}">{{ old($field,$editing?->$field) }}</textarea></div>@endforeach
<div class="admin-ref__field"><label for="is_active">Active</label><select id="is_active" name="is_active"><option value="1">Yes</option><option value="0" @selected(!old('is_active',$editing?->is_active ?? true))>No</option></select></div><div class="admin-ref__field"><label for="sort_order">Sort order</label><input type="number" min="0" id="sort_order" name="sort_order" value="{{ old('sort_order',$editing?->sort_order ?? 0) }}"></div>
@endif
@endif
</div><div class="blog-admin-actions"><button class="admin-ref__add-btn" type="submit">Save {{ $kind === 'settings' ? 'settings' : 'entry' }}</button>@if($editing)<a href="{{ route('admin.blog.library',$kind) }}">Cancel editing</a>@endif</div></form>
@if($kind === 'media')<div class="blog-admin-media">@foreach($items as $item)<figure><img src="{{ $item->url }}" alt="{{ $item->alt }}" width="{{ $item->width }}" height="{{ $item->height }}" loading="lazy"><figcaption>{{ $item->alt }}</figcaption><label for="media-url-{{ $item->id }}">Image URL</label><input class="form-control" id="media-url-{{ $item->id }}" readonly value="{{ $item->url }}" onclick="this.select()"></figure>@endforeach</div>
@elseif($kind !== 'settings')<div class="table-responsive"><table class="table"><thead><tr><th>Name / slug</th><th>Actions</th></tr></thead><tbody>@foreach($items as $item)<tr><td>{{ $item->name ?? $item->slug }}<br><small>{{ $item->slug }}</small></td><td><div class="blog-admin-actions"><a href="{{ route('admin.blog.library',[$kind,'edit'=>$item->id]) }}">Edit</a><form action="{{ route('admin.blog.library.destroy',[$kind,$item->id]) }}" method="post" onsubmit="return confirm('Delete this entry?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></div></td></tr>@endforeach</tbody></table></div>@endif
{{ $items->links() }}</div>
@endsection
