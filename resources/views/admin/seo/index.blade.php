@extends('layouts.admin-panel')

@section('title', 'SEO & Meta Manager')

@section('admin_panel_content')
<div class="admin-ref__panel">
    <div class="admin-ref__header">
        <div>
            <h1>SEO &amp; Meta Manager</h1>
            <p>Manage page titles, meta descriptions, keywords, robots, canonical URLs, Open Graph, Twitter cards, and JSON-LD schema for every public page.</p>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <form method="POST" action="{{ route('admin.seo.sync') }}" style="margin:0;">
                @csrf
                <button type="submit" class="admin-ref__secondary-link" style="cursor:pointer;">
                    <i class="fas fa-sync-alt"></i>
                    Sync All Site Pages
                </button>
            </form>
            <a href="{{ route('admin.seo.create') }}" class="admin-ref__add-btn">
                <i class="fas fa-plus"></i>
                Add Page SEO
            </a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:20px;">
        <div class="admin-ref__table-card" style="padding:16px 18px;">
            <div style="font-size:12px;color:#64748b;text-transform:uppercase;letter-spacing:.06em;font-weight:600;">Managed Pages</div>
            <div style="font-size:26px;font-weight:800;margin-top:4px;">{{ $stats['total'] }}</div>
        </div>
        <div class="admin-ref__table-card" style="padding:16px 18px;">
            <div style="font-size:12px;color:#64748b;text-transform:uppercase;letter-spacing:.06em;font-weight:600;">Active Overrides</div>
            <div style="font-size:26px;font-weight:800;margin-top:4px;color:#15803d;">{{ $stats['active'] }}</div>
        </div>
        <div class="admin-ref__table-card" style="padding:16px 18px;">
            <div style="font-size:12px;color:#64748b;text-transform:uppercase;letter-spacing:.06em;font-weight:600;">Complete Title + Desc</div>
            <div style="font-size:26px;font-weight:800;margin-top:4px;color:#1d4ed8;">{{ $stats['complete'] }}</div>
        </div>
        <div class="admin-ref__table-card" style="padding:16px 18px;">
            <div style="font-size:12px;color:#64748b;text-transform:uppercase;letter-spacing:.06em;font-weight:600;">Needs Attention</div>
            <div style="font-size:26px;font-weight:800;margin-top:4px;color:{{ $stats['missing'] > 0 ? '#b45309' : '#15803d' }};">{{ $stats['missing'] }}</div>
        </div>
    </div>

    <div class="admin-ref__table-card">
        <div class="admin-ref__table-head" style="flex-wrap:wrap;gap:12px;">
            <h2>All Website Pages ({{ $pages->total() }})</h2>

            <form method="GET" action="{{ route('admin.seo.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Search path, page, or meta title..."
                    style="padding:7px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;min-width:230px;"
                >
                <select name="status" style="padding:7px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;">
                    <option value="">All Status</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Paused (Fallback)</option>
                    <option value="missing" @selected($status === 'missing')>Missing Title/Desc</option>
                </select>
                <button type="submit" class="admin-ref__add-btn" style="padding:7px 14px;font-size:13px;">Filter</button>
                @if($search !== '' || $status !== '')
                    <a href="{{ route('admin.seo.index') }}" class="admin-ref__secondary-link" style="padding:7px 12px;font-size:13px;">Reset</a>
                @endif
            </form>
        </div>

        <div class="admin-ref__table-wrap">
            <table class="admin-ref__table">
                <thead>
                    <tr>
                        <th>Page &amp; URL Path</th>
                        <th>Meta Title &amp; Description</th>
                        <th>Robots</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pages as $item)
                        @php
                            $titleLen = mb_strlen((string) $item->meta_title);
                            $descLen = mb_strlen((string) $item->meta_description);
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $item->page_name }}</strong>
                                <div style="margin-top:3px;">
                                    <code style="font-size:12px;background:#f3f4f6;padding:2px 6px;border-radius:4px;color:#111827;">{{ $item->page_path }}</code>
                                </div>
                            </td>
                            <td style="max-width:420px;">
                                <div style="font-weight:600;color:#111827;">
                                    {{ $item->meta_title ?: '— Using Blade default title —' }}
                                </div>
                                <div style="font-size:12px;color:#4b5563;margin-top:3px;line-height:1.45;">
                                    {{ \Illuminate\Support\Str::limit($item->meta_description ?: 'Using Blade default meta description.', 115) }}
                                </div>
                                <div style="display:flex;gap:10px;margin-top:5px;font-size:11px;color:#6b7280;">
                                    <span>Title: <strong style="color:{{ $titleLen >= 30 && $titleLen <= 65 ? '#15803d' : ($titleLen === 0 ? '#b45309' : '#374151') }}">{{ $titleLen }} chars</strong></span>
                                    <span>Desc: <strong style="color:{{ $descLen >= 100 && $descLen <= 165 ? '#15803d' : ($descLen === 0 ? '#b45309' : '#374151') }}">{{ $descLen }} chars</strong></span>
                                    @if($item->og_image)
                                        <span style="color:#15803d;"><i class="fas fa-image"></i> OG Image</span>
                                    @endif
                                    @if($item->schema_json)
                                        <span style="color:#1d4ed8;"><i class="fas fa-code"></i> JSON-LD</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @php $isNoIndex = str_contains(strtolower((string) $item->meta_robots), 'noindex'); @endphp
                                <span class="admin-ref__badge {{ $isNoIndex ? 'is-draft' : 'is-published' }}">
                                    {{ $isNoIndex ? 'noindex' : 'index' }}
                                </span>
                            </td>
                            <td>
                                <span class="admin-ref__badge {{ $item->is_active ? 'is-published' : 'is-draft' }}">
                                    <i class="fas {{ $item->is_active ? 'fa-check-circle' : 'fa-pause-circle' }}"></i>
                                    {{ $item->is_active ? 'Active' : 'Fallback' }}
                                </span>
                            </td>
                            <td style="white-space:nowrap;">
                                <a href="{{ route('admin.seo.edit', $item) }}" class="admin-ref__slug-link" style="margin-right:10px;">
                                    <i class="fas fa-edit"></i> Edit SEO
                                </a>
                                <a href="{{ url($item->page_path) }}" class="admin-ref__hint" target="_blank" rel="noreferrer" title="Open live page">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="admin-ref__empty">
                                No SEO records found. Click <strong>Sync All Site Pages</strong> above to import all website pages automatically.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pages->hasPages())
            <div style="padding:16px 20px;">
                {{ $pages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
