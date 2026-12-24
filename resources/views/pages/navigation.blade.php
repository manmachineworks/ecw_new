@extends('layouts.main')

@section('title', 'Navigation Hierarchy & Sitemap | Exppress Car Wash')
@section('meta_description', 'Official navigation hierarchy and site structure for Exppress Car Wash.')

@section('content')
  @include('partials.page-header', [
    'title' => 'Navigation Hierarchy',
    'eyebrow' => 'Site Architecture',
    'subtitle' => 'Unified navigation and page mapping blueprint for Exppress Car Wash.',
    'breadcrumb' => 'Navigation'
  ])

  <section class="py-5" style="background: #f8fafc;">
    <div class="container py-4">
      <div class="text-center mb-4">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 11px;">
          Approved Site Blueprint
        </span>
        <h2 class="h3 fw-bold mt-2 mb-1" style="font-family: var(--crank-font-two, 'Archivo', sans-serif);">
          Website Navigation Structure
        </h2>
        <p class="text-muted small">
          Direct interactive preview of the 6-pillar site hierarchy and active routes.
        </p>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-12">
          @include('partials.navigation-hierarchy')
        </div>
      </div>
    </div>
  </section>
@endsection
