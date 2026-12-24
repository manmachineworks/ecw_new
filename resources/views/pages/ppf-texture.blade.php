@extends('layouts.main')

@section('title', 'Texture & Carbon Fiber PPF | 3D TPU Protection | Exppress Car Wash')
@section('meta_description', 'Elevate your vehicle styling with authentic 3D and 4D Carbon Fiber TPU PPF. High-durability scratch resistance for hoods, spoilers, and interior accents.')
@section('meta_keywords', 'carbon fiber ppf, texture ppf car, carbon wrap tpu, 3d carbon ppf, bonnet carbon wrap')

@section('content')
  @include('partials.page-header', [
    'title' => 'Texture & Carbon PPF',
    'eyebrow' => 'Motorsport Aesthetic Armor',
    'subtitle' => 'High-definition 3D & 4D textured carbon fiber patterns crafted in durable elastomeric TPU to deliver aggressive race-inspired styling with genuine impact defense.',
    'breadcrumb' => 'Texture PPF',
    'parent' => 'Paint Protection Film',
    'parentUrl' => route('services.ppf')
  ])

  <section class="py-5">
    <div class="container">
      <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
          <span class="badge bg-warning text-dark rounded-pill px-3 py-1 text-uppercase fw-bold mb-3">Authentic Weave Realism</span>
          <h2 class="fw-bold mb-3" style="font-family: var(--crank-font-two);">Real Carbon Look, Real TPU Armor</h2>
          <p class="text-muted" style="line-height: 1.8;">
            Unlike cheap printed vinyl stickers that feel paper-thin and peel under sunlight, <strong>Textured Carbon PPF</strong> is manufactured from structural TPU with a high-definition twill weave embedded under a protective clear self-healing coat.
          </p>
          <p class="text-muted" style="line-height: 1.8;">
            It handles stone impacts, resists high exhaust heat, and provides a genuine dry or gloss carbon look on bonnets, wing spoilers, side skirts, and high-wear interior center consoles.
          </p>
          <a href="{{ route('booking.create') }}?service=Texture%20PPF" class="thm-btn ecw-btn"><span class="ecw-btn__label">Request Texture PPF Quote</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
        </div>

        <div class="col-lg-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #171717 0%, #2b271d 100%);">
            <h3 class="h4 fw-bold text-warning mb-4" style="font-family: var(--crank-font-two);">Where to Apply Texture PPF</h3>
            <div class="d-flex flex-column gap-3 small text-white-50">
              <div class="p-3 bg-white bg-opacity-10 rounded-3">
                <strong class="text-white d-block mb-1"><i class="fas fa-check text-warning me-2"></i> Engine Hood & Bonnets:</strong>
                Aggressive race styling that withstands engine heat and highway gravel.
              </div>
              <div class="p-3 bg-white bg-opacity-10 rounded-3">
                <strong class="text-white d-block mb-1"><i class="fas fa-check text-warning me-2"></i> Boot Spoilers & Splitters:</strong>
                Accentuates aerodynamic lips and diffuser surfaces.
              </div>
              <div class="p-3 bg-white bg-opacity-10 rounded-3">
                <strong class="text-white d-block mb-1"><i class="fas fa-check text-warning me-2"></i> Interior Dashboard & Door Trims:</strong>
                Shields piano-black interior consoles from fingernail scratches and keys.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner')
@endsection
