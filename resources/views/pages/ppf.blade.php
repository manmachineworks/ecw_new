@extends('layouts.main')

@section('title', 'Paint Protection Film (PPF) for Cars in India | Exppress Car Wash')
@section('meta_description', 'Shield your vehicle with high-grade self-healing TPU Paint Protection Film (PPF). Stone chip defense, optical clarity, non-yellowing, up to 10-year warranty.')
@section('meta_keywords', 'ppf car india, paint protection film cost, self healing ppf, clear ppf car, matte ppf car, tpu ppf film')

@section('content')
  @include('partials.page-header', [
    'title' => 'Paint Protection Film (PPF)',
    'eyebrow' => 'Ultimate Self-Healing Armor',
    'subtitle' => 'High-grade thermoplastic polyurethane (TPU) shields that physically absorb highway rock chips, parking scrapes, and scratches, keeping your factory paint 100% brand new.',
    'breadcrumb' => 'Paint Protection Film'
  ])

  <section class="py-5">
    <div class="container">
      <!-- What is PPF -->
      <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
          <span class="badge bg-warning text-dark rounded-pill px-3 py-1 text-uppercase fw-bold mb-3">Physical Shield Technology</span>
          <h2 class="fw-bold mb-3" style="font-family: var(--crank-font-two); font-size: clamp(28px, 4vw, 40px);">Why Ceramic Coating Alone Isn't Enough</h2>
          <p class="text-muted" style="line-height: 1.8;">
            While ceramic coatings protect against chemicals and UV rays, only <strong>Paint Protection Film (PPF)</strong> provides a real physical barrier capable of stopping stone chips, highway gravel projectiles, key scratches, and parking bumper scrapes.
          </p>
          <p class="text-muted" style="line-height: 1.8;">
            Our films are crafted from 180 to 200-micron premium aliphatic TPU with an elastomeric topcoat. Minor swirls and scratches automatically self-heal within seconds when exposed to sunlight, warm water, or engine heat.
          </p>
        </div>
        <div class="col-lg-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #171717 0%, #2b271d 100%);">
            <h3 class="h4 fw-bold text-warning mb-4" style="font-family: var(--crank-font-two);">Key TPU Properties</h3>
            <ul class="list-unstyled d-flex flex-column gap-3 small text-white-50 mb-0">
              <li class="d-flex align-items-start gap-2">
                <i class="fas fa-magic text-warning mt-1"></i>
                <div><strong class="text-white">Instant Self-Healing:</strong> Swirls, branch scrapes, and wash marks heal under natural ambient heat.</div>
              </li>
              <li class="d-flex align-items-start gap-2">
                <i class="fas fa-shield-alt text-warning mt-1"></i>
                <div><strong class="text-white">Stone Chip Barrier:</strong> Dense polyurethane layer absorbs impacts from high-speed gravel.</div>
              </li>
              <li class="d-flex align-items-start gap-2">
                <i class="fas fa-sun text-warning mt-1"></i>
                <div><strong class="text-white">Anti-Yellowing UV Tech:</strong> Aliphatic polymers guarantee crystal clarity without yellowing or cracking.</div>
              </li>
              <li class="d-flex align-items-start gap-2">
                <i class="fas fa-cut text-warning mt-1"></i>
                <div><strong class="text-white">Computer Pre-Cut:</strong> Digital plotter software templates mean zero blades ever touch your paint.</div>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <!-- PPF Product Variants -->
      <div class="section-title text-center mb-5">
        <div class="section-title__tagline-box">
          <span class="section-title__tagline">Our Film Portfolio</span>
        </div>
        <h2 class="section-title__title">Explore Exppress PPF Solutions</h2>
      </div>

      <div class="row g-4 mb-5">
        <!-- Clear PPF -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-eye"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Clear Gloss PPF</h3>
            <p class="text-muted small mb-3">100% invisible shield with ultra-gloss enhancement. Preserves factory color with rock-solid impact defense.</p>
            <a href="{{ route('services.ppf.clear') }}" class="fw-semibold text-dark text-decoration-none small">Explore Clear PPF <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>

        <!-- Matte PPF -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-brush"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Matte Satin PPF</h3>
            <p class="text-muted small mb-3">Transforms standard gloss paint into a rich, frozen satin finish while providing identical self-healing protection.</p>
            <a href="{{ route('services.ppf.matte') }}" class="fw-semibold text-dark text-decoration-none small">Explore Matte PPF <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>

        <!-- Black PPF -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-moon"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Black Gloss PPF</h3>
            <p class="text-muted small mb-3">High-depth piano black TPU with zero orange-peel. Ideal for dual-tone panoramic roof styling and mirrors.</p>
            <a href="{{ route('services.ppf.black') }}" class="fw-semibold text-dark text-decoration-none small">Explore Black PPF <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>

        <!-- Texture PPF -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-chess-board"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Texture & Carbon PPF</h3>
            <p class="text-muted small mb-3">Authentic 3D/4D carbon fiber twill patterns providing genuine TPU protection on bonnets, spoilers, and mirrors.</p>
            <a href="{{ route('services.ppf.texture') }}" class="fw-semibold text-dark text-decoration-none small">Explore Texture PPF <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>

        <!-- Sunroof PPF -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-umbrella"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Sunroof PPF</h3>
            <p class="text-muted small mb-3">Panoramic glass impact defense with 99% UV rejection and up to 88% infrared heat reduction inside cabin.</p>
            <a href="{{ route('services.ppf.sunroof') }}" class="fw-semibold text-dark text-decoration-none small">Explore Sunroof PPF <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>

        <!-- Custom Fit & Color PPF -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 rounded-4 shadow-sm p-4 bg-white">
            <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3" style="width: 56px; height: 56px; font-size: 22px;">
              <i class="fas fa-palette"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Custom-Fit & Color PPF</h3>
            <p class="text-muted small mb-3">Pre-cut edge protection kits for door edges, cups, and bumpers, alongside full exotic color change TPU films.</p>
            <a href="{{ route('services.ppf.color') }}" class="fw-semibold text-dark text-decoration-none small">Explore Color PPF <i class="fas fa-arrow-right text-warning ms-1"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner', [
    'title' => 'Protect Your Car With Self-Healing Armor',
    'subtitle' => 'Get a customized quote for full-body PPF or front-end high impact protection kits today.',
    'primaryText' => 'Request PPF Estimate',
    'primaryUrl' => route('booking.create') . '?service=PPF'
  ])
@endsection
