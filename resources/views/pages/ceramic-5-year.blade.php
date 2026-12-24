@extends('layouts.main')

@section('title', '5-Year Diamond 10H Ceramic Coating | Flagship Car Armor | Exppress Car Wash')
@section('meta_description', 'Experience the pinnacle of automotive nano protection. 5-year 10H diamond ceramic coating with multi-layer paint, wheel barrel, glass, and interior protection.')
@section('meta_keywords', '5 year ceramic coating, 10h ceramic coating, luxury car detailing, diamond ceramic coating india, best ceramic coating')

@section('content')
  @include('partials.page-header', [
    'title' => '5-Year Diamond 10H Ceramic',
    'eyebrow' => 'Flagship Automotive Armor',
    'subtitle' => 'Our supreme multi-layer 10H ceramic shield offering uncompromised deep liquid gloss, rock-hard scratch resistance, and full-vehicle surface coverage.',
    'breadcrumb' => '5-Year Diamond Ceramic',
    'parent' => 'Ceramic Coating',
    'parentUrl' => route('services.ceramic')
  ])

  <section class="py-5">
    <div class="container">
      <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
          <span class="badge bg-warning text-dark rounded-pill px-3 py-1 text-uppercase fw-bold mb-3">The Flagship Experience</span>
          <h2 class="fw-bold mb-3" style="font-family: var(--crank-font-two);">Diamond 10H Hardness & 3-Layer Matrix</h2>
          <p class="text-muted" style="line-height: 1.8;">
            Engineered exclusively for luxury sedans, premium SUVs, and passionate car enthusiasts, our <strong>5-Year Diamond Ceramic Coating</strong> provides a multi-layer 10H crystalline network.
          </p>
          <p class="text-muted" style="line-height: 1.8;">
            Before application, your vehicle undergoes our exhaustive 3-stage Menzerna paint correction protocol, eliminating 95%+ of surface swirls, buffer marks, and orange-peel haze. We then apply two dense base layers of 10H ceramic followed by an ultra-slick hydrophobic top coat, cured with infrared heat lamps.
          </p>
          <div class="card border-0 rounded-4 shadow-sm p-4 bg-light mb-4">
            <h4 class="h6 fw-bold mb-3">Comprehensive Package Inclusions:</h4>
            <ul class="list-unstyled d-flex flex-column gap-2 small text-muted mb-0">
              <li><i class="fas fa-check-circle text-warning me-2"></i> 3-stage mirror paint correction & IPA solvent panel wipe</li>
              <li><i class="fas fa-check-circle text-warning me-2"></i> 3-layer 10H Diamond Nano Ceramic paint armor</li>
              <li><i class="fas fa-check-circle text-warning me-2"></i> Infrared thermal lamp curing for molecular crystallization</li>
              <li><i class="fas fa-check-circle text-warning me-2"></i> Wheels-off rim barrel, face & brake caliper ceramic coating</li>
              <li><i class="fas fa-check-circle text-warning me-2"></i> Complete exterior glass repellent & wiper blade conditioning</li>
              <li><i class="fas fa-check-circle text-warning me-2"></i> Exterior plastic & rubber trim ceramic restoration</li>
              <li><i class="fas fa-check-circle text-warning me-2"></i> Interior leather & fabric hydrophobic spill-proofing</li>
              <li><i class="fas fa-check-circle text-warning me-2"></i> 5-Year official nationwide warranty card + free annual booster top-ups</li>
            </ul>
          </div>
          <a href="{{ route('booking.create') }}?service=5-Year%20Ceramic%20Coating" class="thm-btn ecw-btn"><span class="ecw-btn__label">Book 5-Year Diamond Package</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
        </div>

        <div class="col-lg-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #171717 0%, #2b271d 100%);">
            <h3 class="h4 fw-bold text-warning mb-4" style="font-family: var(--crank-font-two);">Why Settle For Ordinary?</h3>
            <div class="d-flex flex-column gap-4">
              <div class="d-flex gap-3 align-items-start">
                <div class="badge bg-warning text-dark rounded-circle p-3 flex-shrink-0"><i class="fas fa-gem"></i></div>
                <div>
                  <h4 class="h6 fw-bold text-white mb-1">True 10H Hardness</h4>
                  <p class="text-white-50 small mb-0">Certified scratch-resistance tested against industrial abrasive wear and weathering.</p>
                </div>
              </div>
              <div class="d-flex gap-3 align-items-start">
                <div class="badge bg-warning text-dark rounded-circle p-3 flex-shrink-0"><i class="fas fa-car"></i></div>
                <div>
                  <h4 class="h6 fw-bold text-white mb-1">Total Vehicle Protection</h4>
                  <p class="text-white-50 small mb-0">Covers not just paint, but wheels, calipers, plastics, glass, and interior leather.</p>
                </div>
              </div>
              <div class="d-flex gap-3 align-items-start">
                <div class="badge bg-warning text-dark rounded-circle p-3 flex-shrink-0"><i class="fas fa-infinity"></i></div>
                <div>
                  <h4 class="h6 fw-bold text-white mb-1">Resale Value Preservation</h4>
                  <p class="text-white-50 small mb-0">Keeps original factory paint pristine, commanding premium resale appreciation.</p>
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
