@extends('layouts.admin.app')

@section('title', 'SEO Settings | Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="mb-1">SEO Settings</h2>
        <p class="text-muted mb-0">Manage the default SEO metadata used across the website.</p>
    </div>

    <div class="admin-card">
        <form id="seoForm">
            @csrf

            <div class="row g-4">
                <div class="col-12">
                    <label for="siteTitle" class="form-label">Site Title</label>
                    <input type="text" id="siteTitle" name="site_title" class="form-control" maxlength="255" value="{{ old('site_title', $seo->get('site_title', 'Purusham Gold')) }}" required>
                </div>

                <div class="col-12">
                    <label for="siteMetaDescription" class="form-label">Meta Description</label>
                    <textarea id="siteMetaDescription" name="site_meta_description" class="form-control" rows="3" maxlength="500">{{ old('site_meta_description', $seo->get('site_meta_description')) }}</textarea>
                </div>

                <div class="col-12">
                    <label for="siteMetaKeywords" class="form-label">Meta Keywords</label>
                    <input type="text" id="siteMetaKeywords" name="site_meta_keywords" class="form-control" maxlength="1000" value="{{ old('site_meta_keywords', $seo->get('site_meta_keywords')) }}" placeholder="ayurvedic wellness, men's vitality, purusham gold">
                </div>

                <div class="col-12 col-md-6">
                    <label for="siteOgTitle" class="form-label">OG Title</label>
                    <input type="text" id="siteOgTitle" name="site_og_title" class="form-control" maxlength="255" value="{{ old('site_og_title', $seo->get('site_og_title')) }}">
                </div>

                <div class="col-12 col-md-6">
                    <label for="siteOgImage" class="form-label">OG Image URL</label>
                    <input type="url" id="siteOgImage" name="site_og_image" class="form-control" maxlength="500" value="{{ old('site_og_image', $seo->get('site_og_image')) }}" placeholder="https://example.com/images/og-image.jpg">
                </div>

                <div class="col-12">
                    <label for="siteOgDescription" class="form-label">OG Description</label>
                    <textarea id="siteOgDescription" name="site_og_description" class="form-control" rows="3" maxlength="500">{{ old('site_og_description', $seo->get('site_og_description')) }}</textarea>
                </div>

                <div class="col-12 col-md-6">
                    <label for="siteCanonicalUrl" class="form-label">Canonical URL</label>
                    <input type="url" id="siteCanonicalUrl" name="site_canonical_url" class="form-control" maxlength="500" value="{{ old('site_canonical_url', $seo->get('site_canonical_url')) }}" placeholder="https://example.com">
                </div>

                <div class="col-12 col-md-6">
                    <label for="siteRobots" class="form-label">Robots</label>
                    <select id="siteRobots" name="site_robots" class="form-select" required>
                        @foreach(['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'] as $robots)
                            <option value="{{ $robots }}" @selected(old('site_robots', $seo->get('site_robots', 'index,follow')) === $robots)>{{ $robots }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-gold" id="saveSeoBtn">
                    <i class="bi bi-check2"></i> Save SEO Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#seoForm').on('submit', function (event) {
    event.preventDefault();

    const button = $('#saveSeoBtn');
    button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Saving...');

    $.ajax({
        url: "{{ route('admin.seo.update') }}",
        type: 'POST',
        data: $(this).serialize(),
        success: function (response) {
            showToast(response.success ? 'success' : 'error', response.message);
        },
        error: function (xhr) {
            showToast('error', xhr.responseJSON?.message || 'Unable to save SEO settings.');
        },
        complete: function () {
            button.prop('disabled', false).html('<i class="bi bi-check2"></i> Save SEO Settings');
        }
    });
});
</script>
@endpush
