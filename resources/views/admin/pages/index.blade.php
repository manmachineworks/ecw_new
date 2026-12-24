@extends('layouts.admin-panel')

@section('title', 'Manage Pages')

@section('admin_panel_content')
<div class="admin-ref__panel">
    <div class="admin-ref__header">
        <div>
            <h1>Pages</h1>
            <p>Create and manage content pages for the public website.</p>
        </div>

        <a href="{{ route('admin.pages.create') }}" class="admin-ref__add-btn">
            <i class="fas fa-plus"></i>
            Create Page
        </a>
    </div>

    <div class="admin-ref__table-card">
        <div class="admin-ref__table-head">
            <h2>All Pages</h2>
            <a href="{{ route('admin.pages.create') }}">Add New</a>
        </div>

        <div class="admin-ref__table-wrap">
            <table class="admin-ref__table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Link</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pages as $page)
                        <tr>
                            <td>
                                <strong>{{ $page->title }}</strong>
                                @if ($page->excerpt)
                                    <div>{{ $page->excerpt }}</div>
                                @endif
                            </td>
                            <td>{{ $page->slug }}</td>
                            <td>
                                <span class="admin-ref__badge {{ $page->is_published ? 'is-published' : 'is-draft' }}">
                                    <i class="fas {{ $page->is_published ? 'fa-check-circle' : 'fa-pen' }}"></i>
                                    {{ $page->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td>{{ $page->updated_at->format('d M Y, h:i A') }}</td>
                            <td>
                                @if ($page->is_published)
                                    <a href="{{ route('pages.show', $page) }}" class="admin-ref__slug-link" target="_blank" rel="noreferrer">
                                        Open page
                                    </a>
                                @else
                                    <span class="admin-ref__hint">Not public</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="admin-ref__empty">No pages created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
