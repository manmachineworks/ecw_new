@extends('layouts.admin-panel')

@section('title', $isEdit ? 'Edit Page SEO — ' . $seo->page_name : 'Add Page SEO')

@section('admin_panel_content')
<div class="admin-ref__panel">
    <div class="admin-ref__header">
        <div>
            <h1>{{ $isEdit ? 'Edit SEO: ' . $seo->page_name : 'Add Page SEO' }}</h1>
            <p>Configure search engine metadata, Open Graph social preview, Twitter card, canonical URL, robots directive, and optional JSON-LD schema.</p>
        </div>

        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            @if ($isEdit)
                <a href="{{ url($seo->page_path) }}" target="_blank" rel="noreferrer" class="admin-ref__secondary-link">
                    <i class="fas fa-external-link-alt"></i>
                    View Live Page
                </a>
            @endif
            <a href="{{ route('admin.seo.index') }}" class="admin-ref__secondary-link">
                <i class="fas fa-arrow-left"></i>
                Back to SEO Manager
            </a>
        </div>
    </div>

    @if ($errors->any())
        <ul class="admin-ref__errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Live Google SERP Preview --}}
    <div class="admin-ref__table-card" style="padding:20px 22px;margin-bottom:20px;background:#ffffff;">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#64748b;margin-bottom:10px;">
            <i class="fas fa-search"></i> Live Google Search Snippet Preview
        </div>
        <div style="max-width:650px;font-family:Arial,sans-serif;">
            <div id="serpUrl" style="font-size:13px;color:#202124;margin-bottom:3px;word-break:break-all;">
                {{ old('canonical_url', $seo->canonical_url ?: 'https://www.exppresscarwash.com' . ($seo->page_path === '/' ? '' : ($seo->page_path ?: '/example-page'))) }}
            </div>
            <div id="serpTitle" style="font-size:20px;line-height:1.3;color:#1a0dab;font-weight:500;margin-bottom:4px;">
                {{ old('meta_title', $seo->meta_title ?: 'Exppress Car Wash') }}
            </div>
            <div id="serpDesc" style="font-size:14px;line-height:1.55;color:#4d5156;">
                {{ old('meta_description', $seo->meta_description ?: 'Exppress Car Wash offers professional car wash, car detailing, ceramic coating, PPF and polishing services across India.') }}
            </div>
        </div>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.seo.update', $seo) : route('admin.seo.store') }}"
        class="admin-ref__content-stack"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="admin-ref__table-card" style="padding:22px;">
            <h2 style="font-size:16px;font-weight:700;margin:0 0 16px;">1. Page Target &amp; Core Search Metadata</h2>
            <div class="admin-ref__grid">
                <div class="admin-ref__field">
                    <label for="page_name">Page Label *</label>
                    <input id="page_name" type="text" name="page_name" value="{{ old('page_name', $seo->page_name) }}" placeholder="1 Year Ceramic Coating" required>
                    <p class="admin-ref__hint">Friendly name shown inside the admin panel.</p>
                </div>

                <div class="admin-ref__field">
                    <label for="page_path">URL Path *</label>
                    <input id="page_path" type="text" name="page_path" value="{{ old('page_path', $seo->page_path) }}" placeholder="/1-year-ceramic-coating" required>
                    <p class="admin-ref__hint">Start with <code>/</code> (use <code>/</code> for Homepage). Exact path match.</p>
                </div>

                <div class="admin-ref__field admin-ref__field--full">
                    <label for="meta_title" style="display:flex;justify-content:space-between;align-items:center;">
                        <span>Meta Title</span>
                        <span id="metaTitleCount" style="font-size:12px;font-weight:600;color:#64748b;">0 / 60 chars</span>
                    </label>
                    <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $seo->meta_title) }}" maxlength="255" placeholder="1 Year Ceramic Coating for Cars | Exppress Car Wash">
                    <p class="admin-ref__hint">Recommended: 50–60 characters. Leave blank to fall back to Blade view default.</p>
                </div>

                <div class="admin-ref__field admin-ref__field--full">
                    <label for="meta_description" style="display:flex;justify-content:space-between;align-items:center;">
                        <span>Meta Description</span>
                        <span id="metaDescCount" style="font-size:12px;font-weight:600;color:#64748b;">0 / 160 chars</span>
                    </label>
                    <textarea id="meta_description" name="meta_description" class="admin-ref__textarea--compact" maxlength="600" placeholder="Compelling summary shown in Google search results...">{{ old('meta_description', $seo->meta_description) }}</textarea>
                    <p class="admin-ref__hint">Recommended: 120–160 characters.</p>
                </div>

                <div class="admin-ref__field admin-ref__field--full">
                    <label for="meta_keywords">Meta Keywords (Optional)</label>
                    <input id="meta_keywords" type="text" name="meta_keywords" value="{{ old('meta_keywords', $seo->meta_keywords) }}" maxlength="600" placeholder="car wash, ceramic coating, car detailing india">
                </div>

                <div class="admin-ref__field">
                    <label for="canonical_url">Canonical URL</label>
                    <input id="canonical_url" type="url" name="canonical_url" value="{{ old('canonical_url', $seo->canonical_url) }}" maxlength="255" placeholder="https://www.exppresscarwash.com/cleaning-process">
                    <p class="admin-ref__hint">Leave blank to auto-generate canonical from current path.</p>
                </div>

                <div class="admin-ref__field">
                    <label for="meta_robots">Robots Meta Directive</label>
                    <input id="meta_robots" type="text" name="meta_robots" list="robotsPresetsList" value="{{ old('meta_robots', $seo->meta_robots) }}" maxlength="191" placeholder="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
                    <datalist id="robotsPresetsList">
                        @foreach ($robotsPresets as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </datalist>
                    <p class="admin-ref__hint">Type or choose a preset (e.g. <code>noindex, nofollow</code> to de-index).</p>
                </div>
            </div>
        </div>

        <div class="admin-ref__table-card" style="padding:22px;">
            <h2 style="font-size:16px;font-weight:700;margin:0 0 16px;">2. Open Graph &amp; Twitter Social Sharing</h2>
            <div class="admin-ref__grid">
                <div class="admin-ref__field">
                    <label for="og_type">Open Graph Type</label>
                    <select id="og_type" name="og_type">
                        @foreach (['website' => 'website', 'article' => 'article', 'product' => 'product', 'business.business' => 'business.business'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('og_type', $seo->og_type ?: 'website') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-ref__field">
                    <label for="og_image">OG Image URL or Asset Path</label>
                    <input id="og_image" type="text" name="og_image" value="{{ old('og_image', $seo->og_image) }}" maxlength="500" placeholder="https://www.exppresscarwash.com/assets/images/...">
                    <p class="admin-ref__hint">Full URL or relative public path like <code>assets/images/cleaning-process/facility.webp</code>.</p>
                </div>

                <div class="admin-ref__field">
                    <label for="og_title">OG Title (Optional Override)</label>
                    <input id="og_title" type="text" name="og_title" value="{{ old('og_title', $seo->og_title) }}" maxlength="255" placeholder="Defaults to Meta Title">
                </div>

                <div class="admin-ref__field">
                    <label for="twitter_title">Twitter Title (Optional Override)</label>
                    <input id="twitter_title" type="text" name="twitter_title" value="{{ old('twitter_title', $seo->twitter_title) }}" maxlength="255" placeholder="Defaults to OG / Meta Title">
                </div>

                <div class="admin-ref__field">
                    <label for="og_description">OG Description (Optional Override)</label>
                    <textarea id="og_description" name="og_description" class="admin-ref__textarea--compact" maxlength="600" placeholder="Defaults to Meta Description">{{ old('og_description', $seo->og_description) }}</textarea>
                </div>

                <div class="admin-ref__field">
                    <label for="twitter_description">Twitter Description (Optional Override)</label>
                    <textarea id="twitter_description" name="twitter_description" class="admin-ref__textarea--compact" maxlength="600" placeholder="Defaults to OG / Meta Description">{{ old('twitter_description', $seo->twitter_description) }}</textarea>
                </div>

                <div class="admin-ref__field admin-ref__field--full">
                    <label for="twitter_image">Twitter Image URL or Asset Path (Optional Override)</label>
                    <input id="twitter_image" type="text" name="twitter_image" value="{{ old('twitter_image', $seo->twitter_image) }}" maxlength="500" placeholder="Defaults to OG Image">
                </div>
            </div>
        </div>

        <div class="admin-ref__table-card" style="padding:22px;">
            <h2 style="font-size:16px;font-weight:700;margin:0 0 16px;">3. Custom JSON-LD Schema &amp; Activation</h2>
            <div class="admin-ref__grid">
                <div class="admin-ref__field admin-ref__field--full">
                    <label for="schema_json">Custom JSON-LD Structured Data (Optional)</label>
                    <textarea id="schema_json" name="schema_json" rows="6" style="font-family:Consolas,monospace;font-size:12.5px;" placeholder='{"@@context": "https://schema.org", "@@type": "Service", "name": "Exppress Car Wash"}'>{{ old('schema_json', $seo->schema_json) }}</textarea>
                    <p class="admin-ref__hint">Paste pure JSON (without <code>&lt;script&gt;</code> tags). Validated automatically on save.</p>
                </div>

                <div class="admin-ref__field">
                    <label for="route_name">Laravel Route Name (Optional)</label>
                    <input id="route_name" type="text" name="route_name" value="{{ old('route_name', $seo->route_name) }}" maxlength="120" placeholder="services.ceramic.1yr">
                </div>
            </div>

            <label class="admin-ref__toggle" for="is_active" style="margin-top:16px;">
                <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $seo->is_active ?? true))>
                Active — Apply this admin SEO configuration on the live page
            </label>
        </div>

        <div class="admin-ref__form-actions" style="justify-content:space-between;flex-wrap:wrap;">
            <div style="display:flex;gap:12px;align-items:center;">
                <button type="submit" class="admin-ref__add-btn">
                    <i class="fas fa-save"></i>
                    {{ $isEdit ? 'Update SEO Metadata' : 'Save Page SEO' }}
                </button>
                <a href="{{ route('admin.seo.index') }}" class="admin-ref__secondary-link">Cancel</a>
            </div>
        </div>
    </form>

    @if ($isEdit)
        <form method="POST" action="{{ route('admin.seo.destroy', $seo) }}" onsubmit="return confirm('Delete this SEO entry? The page will revert to its Blade template defaults.');" style="margin-top:18px;text-align:right;">
            @csrf
            @method('DELETE')
            <button type="submit" class="admin-ref__secondary-link" style="color:#b91c1c;border-color:#fecaca;cursor:pointer;">
                <i class="fas fa-trash-alt"></i>
                Delete SEO Override
            </button>
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script>
(function () {
    var titleEl = document.getElementById('meta_title');
    var descEl = document.getElementById('meta_description');
    var canonEl = document.getElementById('canonical_url');
    var pathEl = document.getElementById('page_path');

    var serpTitle = document.getElementById('serpTitle');
    var serpDesc = document.getElementById('serpDesc');
    var serpUrl = document.getElementById('serpUrl');
    var titleCount = document.getElementById('metaTitleCount');
    var descCount = document.getElementById('metaDescCount');

    function updatePreview() {
        var t = (titleEl && titleEl.value.trim()) || 'Exppress Car Wash';
        var d = (descEl && descEl.value.trim()) || 'Exppress Car Wash offers professional car wash, car detailing, ceramic coating, PPF and polishing services across India.';
        var path = (pathEl && pathEl.value.trim()) || '/';
        var c = (canonEl && canonEl.value.trim()) || ('https://www.exppresscarwash.com' + (path === '/' ? '' : (path.charAt(0) === '/' ? path : '/' + path)));

        if (serpTitle) serpTitle.textContent = t;
        if (serpDesc) serpDesc.textContent = d;
        if (serpUrl) serpUrl.textContent = c;

        if (titleCount && titleEl) {
            var tl = titleEl.value.length;
            titleCount.textContent = tl + ' / 60 chars';
            titleCount.style.color = tl > 65 ? '#b91c1c' : (tl >= 35 ? '#15803d' : '#64748b');
        }
        if (descCount && descEl) {
            var dl = descEl.value.length;
            descCount.textContent = dl + ' / 160 chars';
            descCount.style.color = dl > 165 ? '#b91c1c' : (dl >= 100 ? '#15803d' : '#64748b');
        }
    }

    [titleEl, descEl, canonEl, pathEl].forEach(function (el) {
        if (el) el.addEventListener('input', updatePreview);
    });
    updatePreview();
})();
</script>
@endpush
