@extends('layouts.main')

@section('title', 'Black Gloss PPF | Piano Black TPU Roof & Accent Wraps | Exppress Car Wash')
@section('meta_description', 'Get ultra-deep piano black gloss with Black TPU PPF. Perfect for dual-tone roof wraps, wing mirrors, and spoilers with real self-healing stone chip defense.')
@section('meta_keywords', 'black ppf car, piano black roof wrap, black tpu film, dual tone car roof ppf, black gloss paint protection film')

@section('content')
  @include('partials.page-header', [
    'title' => 'Black Gloss PPF',
    'eyebrow' => 'Ultra-Deep Piano Black Finish',
    'subtitle' => 'Achieve an immaculate glass-like dual-tone contrast roof, black wing mirrors, or hood styling with genuine self-healing TPU protection.',
    'breadcrumb' => 'Black PPF',
    'parent' => 'Paint Protection Film',
    'parentUrl' => route('services.ppf')
  ])

  <section class="py-5">
    <div class="container">
      <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
          <span class="badge bg-warning text-dark rounded-pill px-3 py-1 text-uppercase fw-bold mb-3">Superior to Vinyl Wraps</span>
          <h2 class="fw-bold mb-3" style="font-family: var(--crank-font-two);">Why Choose Black PPF Over Black Vinyl?</h2>
          <p class="text-muted" style="line-height: 1.8;">
            Standard black PVC vinyl wraps look orange-peeled, scratch easily, fade under the Indian sun, and offer virtually zero stone chip protection.
          </p>
          <p class="text-muted" style="line-height: 1.8;">
            <strong>Black Gloss TPU PPF</strong> has an optical mirror surface with zero texture or haze. Because it is genuine 195-micron TPU, it self-heals swirl marks, shields against flying gravel, and maintains its mirror-black finish for years.
          </p>
          <a href="{{ route('booking.create') }}?service=Black%20PPF" class="thm-btn ecw-btn"><span class="ecw-btn__label">Request Black PPF Quote</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
        </div>

        <div class="col-lg-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
            <h3 class="h4 fw-bold mb-3" style="font-family: var(--crank-font-two);">Popular Styling Applications</h3>
            <ul class="list-unstyled d-flex flex-column gap-3 small text-muted mb-0">
              <li class="p-3 border rounded-3 d-flex align-items-center gap-3">
                <i class="fas fa-car-side text-warning fs-4"></i>
                <div><strong>Dual-Tone Contrast Roof:</strong> Gives any SUV or sedan a floating panoramic roof look.</div>
              </li>
              <li class="p-3 border rounded-3 d-flex align-items-center gap-3">
                <i class="fas fa-compress-arrows-alt text-warning fs-4"></i>
                <div><strong>Wing Mirrors & Pillars:</strong> Accents A/B/C pillars and side mirrors in piano black.</div>
              </li>
              <li class="p-3 border rounded-3 d-flex align-items-center gap-3">
                <i class="fas fa-shield-alt text-warning fs-4"></i>
                <div><strong>Front Grille & Chrome Deletes:</strong> Black out chrome trims for a sporty dark aesthetic.</div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner')
@endsection
