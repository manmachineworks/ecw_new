@extends('layouts.main')

@section('title', 'Clear Gloss PPF | Invisible Paint Protection Film | Exppress Car Wash')
@section('meta_description', 'Shield your original factory car paint with Clear Gloss TPU PPF. 100% optical clarity, self-healing elastomeric topcoat, and 5 to 10-year warranty options.')
@section('meta_keywords', 'clear ppf car, transparent paint protection film, tpu clear ppf, stone chip protection car, self healing clear film')

@section('content')
  @include('partials.page-header', [
    'title' => 'Clear Gloss PPF',
    'eyebrow' => 'Invisible Self-Healing Armor',
    'subtitle' => 'The gold standard in automotive preservation: 100% optically clear TPU film providing flawless stone chip immunity without altering your vehicle’s factory color.',
    'breadcrumb' => 'Clear PPF',
    'parent' => 'Paint Protection Film',
    'parentUrl' => route('services.ppf')
  ])

  <section class="py-5">
    <div class="container">
      <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
          <span class="badge bg-warning text-dark rounded-pill px-3 py-1 text-uppercase fw-bold mb-3">Optical Perfection</span>
          <h2 class="fw-bold mb-3" style="font-family: var(--crank-font-two);">High-Gloss Invisible Shield</h2>
          <p class="text-muted" style="line-height: 1.8;">
            Our <strong>Clear Gloss PPF</strong> is made from premium aliphatic thermoplastic polyurethane. Once installed, it is virtually undetectable to the naked eye while adding up to 30% more optical gloss and depth to your original factory paint.
          </p>
          <div class="card border-0 rounded-4 shadow-sm p-4 bg-light mb-4">
            <h4 class="h6 fw-bold mb-3">Key Technical Specifications:</h4>
            <ul class="list-unstyled d-flex flex-column gap-2 small text-muted mb-0">
              <li><i class="fas fa-check-circle text-warning me-2"></i> <strong>Thickness:</strong> 195 microns (7.8 mil) dense multi-layer TPU</li>
              <li><i class="fas fa-check-circle text-warning me-2"></i> <strong>Self-Healing:</strong> Instant reaction to heat above 35°C</li>
              <li><i class="fas fa-check-circle text-warning me-2"></i> <strong>Hydrophobic Top Coat:</strong> Repels water, road oil, and bugs</li>
              <li><i class="fas fa-check-circle text-warning me-2"></i> <strong>UV Stabilizers:</strong> 10-Year anti-yellowing & anti-cracking guarantee</li>
            </ul>
          </div>
          <a href="{{ route('booking.create') }}?service=Clear%20PPF" class="thm-btn ecw-btn"><span class="ecw-btn__label">Request Clear PPF Quote</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
        </div>

        <div class="col-lg-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
            <h3 class="h4 fw-bold mb-4" style="font-family: var(--crank-font-two);">Coverage Packages</h3>
            <div class="d-flex flex-column gap-3">
              <div class="p-3 border rounded-3">
                <h5 class="h6 fw-bold mb-1">Package A: High-Impact Front End</h5>
                <p class="text-muted small mb-0">Covers front bumper, full bonnet hood, front fenders, headlights, and side wing mirror caps.</p>
              </div>
              <div class="p-3 border rounded-3 bg-light">
                <h5 class="h6 fw-bold mb-1">Package B: Full Vehicle Armor</h5>
                <p class="text-muted small mb-0">Complete 360° wrapping of all painted metal and plastic panels, door sills, and rocker panels.</p>
              </div>
              <div class="p-3 border rounded-3">
                <h5 class="h6 fw-bold mb-1">Package C: Wear & Tear Kit</h5>
                <p class="text-muted small mb-0">Targeted coverage on door handle cups, door edges, boot loading lip, and rear bumper step.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner')
@endsection
