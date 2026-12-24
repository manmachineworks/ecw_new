@extends('layouts.main')

@section('title', 'Custom Fit Pre-Cut PPF Kits | Zero Blade Risk | Exppress Car Wash')
@section('meta_description', 'Digital plotter pre-cut Paint Protection Film templates tailored to your exact car model. Zero knife blades on paint, perfect edge alignment, and wear-and-tear kits.')
@section('meta_keywords', 'custom fit ppf, pre cut ppf kits, computer cut paint protection film, zero blade ppf, door edge ppf kit')

@section('content')
  @include('partials.page-header', [
    'title' => 'Custom-Fit Pre-Cut PPF',
    'eyebrow' => 'Precision Digital Templates',
    'subtitle' => 'Laser-accurate CAD patterns cut via digital plotters to match your vehicle’s exact make, model, sensors, and panel curves — guaranteeing zero blades touch your paint.',
    'breadcrumb' => 'Custom Fit PPF',
    'parent' => 'Paint Protection Film',
    'parentUrl' => route('services.ppf')
  ])

  <section class="py-5">
    <div class="container">
      <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
          <span class="badge bg-warning text-dark rounded-pill px-3 py-1 text-uppercase fw-bold mb-3">Safe & Flawless Installation</span>
          <h2 class="fw-bold mb-3" style="font-family: var(--crank-font-two);">The Danger of Hand-Cut PPF</h2>
          <p class="text-muted" style="line-height: 1.8;">
            In traditional manual PPF installations, technicians stretch bulk film over panels and score it with handheld utility blades. A single slip or millimeter of excessive pressure cuts through the clear coat into the metal, causing irreversible paint damage and rust.
          </p>
          <p class="text-muted" style="line-height: 1.8;">
            With our <strong>Custom-Fit Pre-Cut System</strong>, digital patterns are plotted to 0.1mm tolerance with pre-designed cutouts for parking sensors, emblems, headlamp washers, and body lines. Zero blades ever come near your factory paint.
          </p>
          <a href="{{ route('booking.create') }}?service=Custom%20Fit%20PPF" class="thm-btn ecw-btn"><span class="ecw-btn__label">Order Custom Fit Kit</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
        </div>

        <div class="col-lg-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
            <h3 class="h4 fw-bold mb-4" style="font-family: var(--crank-font-two);">Available Pre-Cut Kits</h3>
            <div class="d-flex flex-column gap-3">
              <div class="p-3 border rounded-3 d-flex align-items-center gap-3">
                <i class="fas fa-hand-holding text-warning fs-3"></i>
                <div>
                  <h5 class="h6 fw-bold mb-1">Door Cup & Edge Kit</h5>
                  <p class="text-muted small mb-0">Protects door handle cups from fingernail scratches and door edges from parking wall nicks.</p>
                </div>
              </div>
              <div class="p-3 border rounded-3 d-flex align-items-center gap-3">
                <i class="fas fa-suitcase text-warning fs-3"></i>
                <div>
                  <h5 class="h6 fw-bold mb-1">Luggage Loading Sill Kit</h5>
                  <p class="text-muted small mb-0">Protects the rear bumper top shelf from heavy trolley bags, luggage, and pet paws.</p>
                </div>
              </div>
              <div class="p-3 border rounded-3 d-flex align-items-center gap-3">
                <i class="fas fa-shield-alt text-warning fs-3"></i>
                <div>
                  <h5 class="h6 fw-bold mb-1">Bumper & Headlamp Armor</h5>
                  <p class="text-muted small mb-0">Full front fascia pre-cut pattern with precision sensor and camera openings.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner')
@endsection
