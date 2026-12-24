@extends('layouts.main')

@section('title', 'Professional Car Detailing Services | Exppress Car Wash')
@section('meta_description', 'Restore your car inside and out with Exppress professional detailing. Interior steam cleaning, leather conditioning, engine bay detailing, and AC disinfection.')
@section('meta_keywords', 'car detailing services india, interior steam cleaning car, engine bay detailing, leather seat conditioning, headlight restoration')

@section('content')
  @include('partials.page-header', [
    'title' => 'Car Detailing Services',
    'eyebrow' => 'Precision Deep Restoration',
    'subtitle' => 'Going beyond the surface. Specialized multi-step restoration treatments that bring back your vehicle’s factory-fresh aesthetics, aroma, and hygiene.',
    'breadcrumb' => 'Car Detailing'
  ])

  <section class="py-5">
    <div class="container">
      <div class="section-title text-center mb-5">
        <div class="section-title__tagline-box">
          <span class="section-title__tagline">Comprehensive Care</span>
        </div>
        <h2 class="section-title__title">Our Specialized Detailing Services</h2>
        <p class="text-muted mx-auto" style="max-width: 650px;">Choose individual targeted treatments or combine them into a bespoke full-vehicle detailing package.</p>
      </div>

      <div class="row g-4 mb-5">
        <!-- Service 1 -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-soap"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Interior Steam Sanitization</h3>
            <p class="text-muted small mb-3">High-temperature dry steam extracts embedded stains, spills, bacteria, and allergens from seats, floor carpets, and roof headliners without over-soaking fabric.</p>
            <a href="{{ route('booking.create') }}?service=Interior%20Detailing" class="fw-semibold text-dark text-decoration-none small">Book Service <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>

        <!-- Service 2 -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-couch"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Leather Conditioning & Feeding</h3>
            <p class="text-muted small mb-3">Gentle pH-balanced leather cleaners lift skin oils and grime, followed by nourishing conditioners that restore supple softness and prevent cracking under hot Indian summers.</p>
            <a href="{{ route('booking.create') }}?service=Leather%20Conditioning" class="fw-semibold text-dark text-decoration-none small">Book Service <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>

        <!-- Service 3 -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-cog"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Engine Bay Steam & Dressing</h3>
            <p class="text-muted small mb-3">Safe low-moisture steam degreasing eliminates oil residue, road grime, and dust from the engine compartment, sealed with heat-resistant plastic and rubber dressing.</p>
            <a href="{{ route('booking.create') }}?service=Engine%20Coating" class="fw-semibold text-dark text-decoration-none small">Book Service <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>

        <!-- Service 4 -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-shield-virus"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">AC Evaporator Ozone Treatment</h3>
            <p class="text-muted small mb-3">Ozone gas generation inside closed vehicle cabin eradicates mold, fungal colonies, and cigarette odors within the AC ventilation ducts, ensuring pure breathing air.</p>
            <a href="{{ route('booking.create') }}?service=AC%20Treatment" class="fw-semibold text-dark text-decoration-none small">Book Service <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>

        <!-- Service 5 -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-lightbulb"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Headlight Lens Restoration</h3>
            <p class="text-muted small mb-3">Multi-stage wet sanding removes yellow oxidation and road haze from polycarbonate lenses, sealed with a UV-cured protective coating for night driving clarity.</p>
            <a href="{{ route('booking.create') }}?service=Headlight%20Restoration" class="fw-semibold text-dark text-decoration-none small">Book Service <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>

        <!-- Service 6 -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-car-side"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Underbody Anti-Rust Coating</h3>
            <p class="text-muted small mb-3">Bitumen-based rubberized sealant coats the entire chassis underbelly, dampening road noise and shielding metal components against water rust and flying gravel.</p>
            <a href="{{ route('booking.create') }}?service=Underbody%20Coating" class="fw-semibold text-dark text-decoration-none small">Book Service <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner')
@endsection
