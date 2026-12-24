@extends('layouts.admin-panel')

@section('title', 'Create Page')

@section('admin_panel_content')
<div class="admin-ref__panel">
    <div class="admin-ref__header">
        <div>
            <h1>Create Page</h1>
            <p>Add a new content page and optionally publish it immediately.</p>
        </div>

        <a href="{{ route('admin.pages.index') }}" class="admin-ref__secondary-link">
            <i class="fas fa-arrow-left"></i>
            Back to Pages
        </a>
    </div>

    @if ($errors->any())
        <ul class="admin-ref__errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.pages.store') }}" class="admin-ref__content-stack">
        @csrf

        <div class="admin-ref__grid">
            <div class="admin-ref__field">
                <label for="title">Page Title</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="About Us" required>
            </div>

            <div class="admin-ref__field">
                <label for="slug">Slug</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug') }}" placeholder="about-us">
                <p class="admin-ref__hint">Leave blank to generate the slug from the title.</p>
            </div>

            <div class="admin-ref__field admin-ref__field--full">
                <label for="excerpt">Short Description</label>
                <input id="excerpt" type="text" name="excerpt" value="{{ old('excerpt') }}" placeholder="Shown in the pages listing and useful for summaries.">
            </div>

            <div class="admin-ref__field admin-ref__field--full">
                <label for="content">Page Content</label>
                <textarea id="content" name="content" placeholder="Write the page content here..." required>{{ old('content') }}</textarea>
                <p class="admin-ref__hint">Basic text content is supported now. If you need a richer editor later, that can be added on top of this structure.</p>
            </div>

            <div class="admin-ref__field">
                <label for="meta_title">Meta Title</label>
                <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title') }}" placeholder="About Us | Exppress Car Wash">
            </div>

            <div class="admin-ref__field">
                <label for="meta_keywords">Meta Keywords</label>
                <input id="meta_keywords" type="text" name="meta_keywords" value="{{ old('meta_keywords') }}" placeholder="car wash, detailing, about us">
            </div>

            <div class="admin-ref__field admin-ref__field--full">
                <label for="meta_description">Meta Description</label>
                <textarea id="meta_description" name="meta_description" class="admin-ref__textarea--compact" placeholder="Short search-engine description for this page.">{{ old('meta_description') }}</textarea>
                <p class="admin-ref__hint">Used for the page head metadata. Leave blank to fall back to the excerpt.</p>
            </div>
        </div>

        <label class="admin-ref__toggle" for="is_published">
            <input id="is_published" type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}>
            Publish immediately
        </label>

        <div class="admin-ref__form-actions">
            <button type="submit" class="admin-ref__add-btn">
                <i class="fas fa-save"></i>
                Save Page
            </button>

            <a href="{{ route('admin.pages.index') }}" class="admin-ref__secondary-link">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
