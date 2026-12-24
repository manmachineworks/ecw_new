@extends('layouts.main')

@section('title', 'Panoramic Sunroof PPF (Ultraguard Sunroof PPF) | Exppress Car Wash')
@section('meta_description', 'Protect your panoramic sunroof glass with Ultraguard Sunroof PPF: 8.5 mil self-healing TPU impact shield, up to 88% infrared heat rejection, 99% UV block, and 3-year warranty.')
@section('meta_keywords', 'sunroof ppf, ultraguard sunroof ppf, panoramic sunroof protection film, car roof glass ppf, heat rejection sunroof film india')
@section('og_image', 'https://www.exppresscarwash.com/assets/images/resources/about-hero-studio.jpg')

@push('css')
  <link rel="stylesheet" href="{{ asset('assets/css/pages/ppf-sunroof.css') }}?v={{ filemtime(public_path('assets/css/pages/ppf-sunroof.css')) }}">
@endpush

@section('content')
@php
$filmLayers = [
  ['Surface PET Protective Liner', 'Removable factory transport shield preserving pristine optical clarity before studio installation.'],
  ['High Performance Heat-Healing Clear Coating', 'Elastomeric hydrophobic topcoat that self-heals light wash swirls under sunlight and resists acid rain.'],
  ['Thermoplastic Polyurethane (TPU) Film', '8.5 mil impact-absorbing aliphatic polyurethane core engineered to cushion highway stone strikes.'],
  ['Acrylic Pressure-Sensitive Glue', 'Ashland optically clear adhesive delivering strong adhesion without bubbling or residue upon removal.'],
  ['Bottom PET Release Liner', 'Precision backing liner peeled cleanly during wet studio application over curved panoramic glass.'],
];

$primarySpecs = [
  ['Base Film Type', 'TPU (Aliphatic)'],
  ['Adhesive Type', 'Ashland Glue'],
  ['Film Thickness', '8.5 mil'],
  ['Refractive Index', '1.427 Max'],
  ['Temperature Resistance', '-40°C to 110°C'],
  ['Peel Adhesion', '≥ 18 N / 25 mm'],
  ['Yellowing Resistance', '< 2'],
  ['Anti-Stone Chip Test', 'Pass'],
  ['Anti-Stain', 'No Visible Stain'],
  ['Elongation Rate at Break (Film)', '> 300%'],
  ['Elongation Rate at Break (Top Coating)', '> 120%'],
];

$thermalSpecs = [
  ['Infrared (IR) Heat Rejection', 'Up to 88%'],
  ['UV Radiation Block', '99% UVA & UVB'],
  ['Optical Transparency', '100% Distortion-Free'],
  ['Self-Healing Topcoat', 'Ambient & Solar Heat Activated'],
  ['Surface Finish', 'Crystal-Clear High Gloss'],
  ['Chemical & Stain Defense', 'Bird Droppings, Sap & Hard Water'],
  ['Warranty Coverage', '3 Years Studio Warranty'],
  ['Glue Residue on Removal', 'Zero Marks / Clean Peel'],
];

$benefits = [
  ['01', 'Superior Shatter Protection', 'Reinforced 8.5 mil TPU absorbs stray gravel impacts on highways and helps hold fractured glass safely together in severe strikes.'],
  ['02', 'Heat Rejection', 'Nano-ceramic thermal rejection cuts overhead cabin heat buildup during peak Indian summers, helping your AC cool faster.'],
  ['03', 'UV Defense', 'Blocks 99% of harmful UVA and UVB radiation, protecting occupants and preventing leather and dashboard fading.'],
  ['04', 'Scratch & Swirl Resistance', 'Heat-healing elastomeric topcoat recovers from routine wash swirls, wiper marks, and tree sap stains effortlessly.'],
];

$faqs = [
  ['What is sunroof protection film and how does it work?', 'Ultraguard Sunroof PPF is an optically clear, multi-layer 8.5 mil thermoplastic polyurethane (TPU) film engineered specifically for automotive sunroof glass. Installed externally, it cushions physical stone impacts while rejecting solar infrared heat and 99% of UV rays.'],
  ['Does Sunroof PPF darken or distort my panoramic view?', 'No. With a refractive index up to 1.427 and optically pure Ashland adhesive, the film preserves crystal-clear overhead visibility without haziness, ripples, or interference with your factory glass tint.'],
  ['Why does panoramic glass need dedicated PPF instead of regular window tint?', 'Standard window tint is a thin polyester film applied inside the cabin and provides no external stone-chip protection. Sunroof PPF is applied on the exterior glass surface with thick 8.5 mil TPU to absorb road debris impacts as well as reject solar heat.'],
  ['Can Sunroof PPF be removed cleanly later?', 'Yes. Because it uses automotive-grade Ashland pressure-sensitive acrylic adhesive, trained technicians can safely remove or replace the film years later with zero glue residue or glass etching.'],
  ['How long does installation take at an Exppress Car Wash studio?', 'Most panoramic sunroof PPF installations take 2 to 3 hours including deep glass decontamination, precision wet installation, edge tucking, and final optical inspection.'],
];

$ppfTypes = [
  ['Paint Protection Film (All)', 'services.ppf', false],
  ['Clear Gloss PPF', 'services.ppf.clear', false],
  ['Matte Satin PPF', 'services.ppf.matte', false],
  ['Black Gloss PPF', 'services.ppf.black', false],
  ['Texture & Carbon PPF', 'services.ppf.texture', false],
  ['Custom-Fit PPF', 'services.ppf.custom', false],
  ['Sunroof PPF', 'services.ppf.sunroof', true],
  ['9H Ceramic Coating', 'services.ceramic', false],
];
@endphp

<div class="sp-page-shell">
  @include('partials.page-header', [
    'title' => 'Sunroof PPF',
    'eyebrow' => 'Thermal & Shatter Shield',
    'subtitle' => 'Specialized optical TPU film engineered specifically for large panoramic sunroofs — absorbing stone impacts while cutting cabin solar heat by up to 88%.',
    'parent' => 'Paint Protection Film',
    'parentUrl' => route('services.ppf'),
    'breadcrumb' => 'Sunroof PPF',
    'bg' => 'assets/images/resources/about-hero-studio.jpg',
  ])

  <main class="sp-page">
    <!-- Section 1: Light Split Editorial Hero (Homepage Theme Rhythm) -->
    <section class="sp-hero-section">
      <div class="container">
        <div class="sp-hero-grid">
          <div>
            <span class="sp-eyebrow">Ultraguard Optical TPU Shield</span>
            <h2 class="sp-hero-title">Sunroof Protection Film <span class="sp-mark">(Ultraguard Sunroof PPF)</span></h2>
            <p class="sp-hero-copy">
              Engineered specifically for panoramic and standard glass sunroofs, Ultraguard Sunroof PPF shields expansive overhead glass from highway stone strikes, intense solar heat, and UV damage while keeping your view crystal clear.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a href="{{ route('booking.create') }}?service=Sunroof%20PPF" class="thm-btn ecw-btn">
                <span class="ecw-btn__label">Book Sunroof PPF</span>
                <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
              </a>
              <a href="#sunroof-specs" class="sp-btn-outline">View Tech Specs</a>
            </div>
            <div class="sp-hero-metrics">
              <div class="sp-hero-metric">
                <strong>88%</strong>
                <span>IR Heat Block</span>
              </div>
              <div class="sp-hero-metric">
                <strong>99%</strong>
                <span>UV Defense</span>
              </div>
              <div class="sp-hero-metric">
                <strong>8.5 mil</strong>
                <span>Aliphatic TPU</span>
              </div>
              <div class="sp-hero-metric">
                <strong>3 Years</strong>
                <span>Warranty</span>
              </div>
            </div>
          </div>

          <figure class="sp-hero-media">
            <div class="sp-hero-media__frame">
              <img
                src="{{ asset('assets/images/resources/about-hero-studio.jpg') }}"
                alt="Luxury sedan protected with Ultraguard Panoramic Sunroof PPF"
                fetchpriority="high"
              >
            </div>
            <figcaption class="sp-hero-media__caption">
              <span>PANORAMIC GLASS DEFENSE</span>
              <strong>Crystal Clarity. Zero Heat Buildup.</strong>
            </figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- Section 2: Overview Split (Soft Light Section) -->
    <section class="sp-section sp-section--soft">
      <div class="container">
        <span class="sp-eyebrow">Sunroof Coverage</span>
        <h2 class="sp-overview__title">Protect large glass areas without giving up the <span class="sp-mark">panoramic view</span></h2>

        <div class="sp-overview-grid">
          <div class="sp-overview-item">
            <span class="sp-overview-item__num">01</span>
            <h3>What the coverage is for</h3>
            <p>
              Modern vehicles feature expansive panoramic glass sunroofs that are constantly exposed to airborne highway stones, falling branches, and intense overhead solar radiation. A cracked panoramic glass assembly can cost upwards of ₹1,00,000 to replace — dedicated 8.5 mil TPU cushions impacts before fractures occur.
            </p>
          </div>
          <div class="sp-overview-item">
            <span class="sp-overview-item__num">02</span>
            <h3>Trained studio installation</h3>
            <p>
              Applied externally in a dust-controlled Exppress Car Wash studio bay by certified technicians, our wet-application process guarantees distortion-free clarity, tidy perimeter finishing, and zero interference with rubber weather seals or sliding mechanisms.
            </p>
          </div>
        </div>

        <p class="sp-overview-note">
          Optically clear multi-layer TPU engineered specifically for automotive panoramic and single-pane sunroof glass.
        </p>
      </div>
    </section>

    <!-- Section 3: 5-Layer Film Structure Diagram (Strategic Dark Contrast Band) -->
    <section class="sp-section sp-section--dark" aria-labelledby="sp-layers-heading">
      <div class="container">
        <div class="mb-4">
          <span class="sp-eyebrow">Multi-Layer Architecture</span>
          <h2 id="sp-layers-heading" class="mb-0" style="font-size: clamp(26px, 3vw, 38px);">5-Layer <span class="sp-mark">Optical TPU</span> Construction</h2>
        </div>

        <div class="sp-layers-grid">
          <div class="sp-layers-visual" aria-hidden="true">
            <svg viewBox="0 0 460 360" fill="none" xmlns="http://www.w3.org/2000/svg">
              <defs>
                <linearGradient id="spGoldStroke" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0%" stop-color="#F0CB29"/>
                  <stop offset="100%" stop-color="#9A7E12"/>
                </linearGradient>
                <linearGradient id="spCoreFill" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0%" stop-color="#F0CB29" stop-opacity="0.34"/>
                  <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.12"/>
                </linearGradient>
              </defs>
              <path d="M55 268 L225 224 L405 268 L235 316 Z" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.28)" stroke-width="1.5"/>
              <path d="M55 224 L225 180 L405 224 L235 272 Z" fill="rgba(255,255,255,0.1)" stroke="rgba(255,255,255,0.35)" stroke-width="1.5"/>
              <path d="M55 178 L225 134 L405 178 L235 226 Z" fill="url(#spCoreFill)" stroke="url(#spGoldStroke)" stroke-width="2.2"/>
              <path d="M55 132 L225 88 L405 132 L235 180 Z" fill="rgba(255,255,255,0.13)" stroke="rgba(240,203,41,0.55)" stroke-width="1.5"/>
              <path d="M55 86 L225 42 L405 86 L235 134 Z" fill="rgba(255,255,255,0.08)" stroke="rgba(255,255,255,0.42)" stroke-width="1.5"/>
              <circle cx="405" cy="86" r="5.5" fill="#F0CB29"/>
              <circle cx="405" cy="132" r="5.5" fill="#F0CB29"/>
              <circle cx="405" cy="178" r="6.5" fill="#F0CB29"/>
              <circle cx="405" cy="224" r="5.5" fill="#F0CB29"/>
              <circle cx="405" cy="268" r="5.5" fill="#F0CB29"/>
            </svg>
          </div>

          <ol class="sp-layers-list">
            @foreach($filmLayers as $layer)
              <li>
                <span class="sp-layers-dot">0{{ $loop->iteration }}</span>
                <div>
                  <strong>{{ $layer[0] }}</strong>
                  <span>{{ $layer[1] }}</span>
                </div>
              </li>
            @endforeach
          </ol>
        </div>
      </div>
    </section>

    <!-- Section 4: Why Choose Ultraguard Sunroof PPF (Clean White Section) -->
    <section class="sp-section">
      <div class="container">
        <div class="sp-why-grid">
          <div>
            <span class="sp-eyebrow">Built for Indian Roads &amp; Climate</span>
            <h2 class="sp-why__title">Why choose <span class="sp-mark">Ultraguard</span> Sunroof Protection Film?</h2>
            <p>
              Ordinary sunroof glass lacks impact cushioning and lets significant infrared heat penetrate into the cabin. Ultraguard Sunroof PPF combines physical shatter resistance with thermal comfort in a single invisible layer.
            </p>
            <ul class="sp-why-list">
              <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Absorbs highway pebbles, gravel, and falling debris before they chip or crack panoramic roof glass.</span></li>
              <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Rejects up to 88% solar infrared heat and 99% UV rays for noticeably cooler cabin temperatures.</span></li>
              <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Heat-activated self-healing clear coat automatically removes fine wash swirls and surface scuffs.</span></li>
              <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Optically pure aliphatic TPU resists yellowing and peels away cleanly without adhesive marks.</span></li>
            </ul>
          </div>
          <figure class="sp-why-photo">
            <img
              src="{{ asset('assets/images/ceramic-coating/paint-preparation.webp') }}"
              alt="Glossy dark luxury coupe with yellow LED reflections inside an Exppress detailing bay"
              loading="lazy"
              decoding="async"
            >
          </figure>
        </div>
      </div>
    </section>

    <!-- Section 5 & 6: Technical Specification Panels (Soft Light Section) -->
    <section class="sp-section sp-section--soft" id="sunroof-specs">
      <div class="container">
        <div class="mb-4">
          <span class="sp-eyebrow">Verified Lab Performance</span>
          <h2 class="mb-0" style="font-size: clamp(26px, 3vw, 38px);">Technical <span class="sp-mark">Specifications</span> &amp; Guarantees</h2>
        </div>

        <!-- Panel 1: Sedan Left + Light Spec Table Right -->
        <div class="sp-spec-panel">
          <div class="sp-spec-media">
            <img
              src="{{ asset('assets/images/backgrounds/cta-one-bg.jpg') }}"
              alt="Jet-black luxury sedan in Exppress Car Wash detailing studio"
              loading="lazy"
              decoding="async"
            >
          </div>
          <div class="sp-spec-table-wrap">
            <span class="sp-spec-table-title">Material &amp; Mechanical Specifications</span>
            <table class="sp-spec-table">
              <thead>
                <tr>
                  <th scope="col">Category</th>
                  <th scope="col">Value</th>
                </tr>
              </thead>
              <tbody>
                @foreach($primarySpecs as $spec)
                  <tr>
                    <td>{{ $spec[0] }}</td>
                    <td>{{ $spec[1] }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        <!-- Panel 2: Thermal Specs Left + Guarantee Badges & Car Right -->
        <div class="sp-spec-panel sp-spec-panel--alt">
          <div class="sp-spec-table-wrap">
            <span class="sp-spec-table-title">Thermal, Optical &amp; Warranty Performance</span>
            <table class="sp-spec-table">
              <thead>
                <tr>
                  <th scope="col">Category</th>
                  <th scope="col">Value</th>
                </tr>
              </thead>
              <tbody>
                @foreach($thermalSpecs as $spec)
                  <tr>
                    <td>{{ $spec[0] }}</td>
                    <td>{{ $spec[1] }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="sp-spec-guarantees">
            <div class="sp-guarantee-badges">
              <div class="sp-guarantee-badge">
                <span class="sp-guarantee-badge__icon" aria-hidden="true"><i class="fas fa-eye"></i></span>
                <strong>100% Optical</strong>
                <span>Crystal Clarity</span>
              </div>
              <div class="sp-guarantee-badge">
                <span class="sp-guarantee-badge__icon" aria-hidden="true"><i class="fas fa-shield-halved"></i></span>
                <strong>3 Years</strong>
                <span>Studio Warranty</span>
              </div>
              <div class="sp-guarantee-badge">
                <span class="sp-guarantee-badge__icon" aria-hidden="true"><i class="fas fa-sparkles"></i></span>
                <strong>Zero Marks</strong>
                <span>Clean Glue Peel</span>
              </div>
            </div>
            <figure class="sp-spec-guarantees__photo">
              <img
                src="{{ asset('assets/images/backgrounds/contact-studio-card.jpg') }}"
                alt="Freshly finished black SUV inside Exppress Car Wash detailing studio"
                loading="lazy"
                decoding="async"
              >
            </figure>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 7: Benefits of Ultraguard Sunroof PPF (Strategic Dark Band) -->
    <section class="sp-section sp-section--dark">
      <div class="container">
        <div class="sp-benefits-grid">
          <figure class="sp-benefits-photo">
            <img
              src="{{ asset('assets/images/resources/about-customer-value.jpg') }}"
              alt="Elevated view of a glossy charcoal SUV roof and bonnet protected with optical TPU film"
              loading="lazy"
              decoding="async"
            >
          </figure>
          <div>
            <span class="sp-eyebrow">Everyday Protection</span>
            <h2 class="sp-benefits__title">Benefits of <span class="sp-mark">Ultraguard</span> Sunroof Protection Film</h2>
            <p>
              Designed for daily commuters and highway tourers alike, delivering lasting thermal comfort and physical safety across every season.
            </p>
            <div class="sp-benefits-cards">
              @foreach($benefits as $benefit)
                <article class="sp-benefit-card">
                  <span class="sp-benefit-card__num">{{ $benefit[0] }}</span>
                  <h3>{{ $benefit[1] }}</h3>
                  <p>{{ $benefit[2] }}</p>
                </article>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 8: Studio Finish Gallery Mosaic (Clean White Section) -->
    <section class="sp-section" aria-label="Sunroof PPF & Studio Finish Gallery">
      <div class="container">
        <div class="mb-4">
          <span class="sp-eyebrow">Studio Craftsmanship</span>
          <h2 class="mb-0" style="font-size: clamp(26px, 3vw, 38px);">Precision Finish Inside <span class="sp-mark">Every Exppress Bay</span></h2>
        </div>
        <div class="sp-gallery-grid">
          <figure class="sp-gallery-item sp-gallery-item--wide">
            <img src="{{ asset('assets/images/resources/cdf-franchise-studio.jpg') }}" alt="Multi-bay Exppress Car Wash detailing studio with luxury vehicles" loading="lazy" decoding="async">
          </figure>
          <figure class="sp-gallery-item">
            <img src="{{ asset('assets/images/resources/cdf-hero-polishing.jpg') }}" alt="Precision machine surface preparation before PPF installation" loading="lazy" decoding="async">
          </figure>
          <figure class="sp-gallery-item">
            <img src="{{ asset('assets/images/ceramic-coating/application.webp') }}" alt="Technician finishing paint and glass protection in studio" loading="lazy" decoding="async">
          </figure>
          <figure class="sp-gallery-item">
            <img src="{{ asset('assets/images/resources/fp-studio-setup.jpg') }}" alt="Glossy black SUV inside modern hex-LED detailing bay" loading="lazy" decoding="async">
          </figure>
          <figure class="sp-gallery-item">
            <img src="{{ asset('assets/images/ceramic-coating/paint-preparation.webp') }}" alt="Glossy dark sports coupe under charcoal and yellow studio lighting" loading="lazy" decoding="async">
          </figure>
        </div>
      </div>
    </section>

    <!-- Section 9: Sunroof PPF FAQs (Soft Light Section) -->
    <section class="sp-section sp-section--soft">
      <div class="container">
        <div class="sp-faq-wrap">
          <span class="sp-eyebrow">Common Questions</span>
          <h2 class="sp-faq-title">Sunroof Protection Film <span class="sp-mark">FAQs</span></h2>
          <div class="sp-faq-list">
            @foreach($faqs as $faq)
              <details @if($loop->first) open @endif>
                <summary>{{ $faq[0] }}<span aria-hidden="true">+</span></summary>
                <p>{{ $faq[1] }}</p>
              </details>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    <!-- Section 10: Inline CTA Banner (Clean White Surround) -->
    <section class="sp-section">
      <div class="container">
        <div class="sp-cta-card">
          <div>
            <span class="sp-eyebrow">Book Studio Installation</span>
            <h2>Ask about Sunroof PPF for your car.</h2>
            <p>Share your vehicle model and city to get an exact quote and studio slot for Ultraguard Sunroof PPF installation.</p>
          </div>
          <div class="sp-cta-actions">
            <a href="{{ route('booking.create') }}?service=Sunroof%20PPF" class="thm-btn ecw-btn">
              <span class="ecw-btn__label">Book Sunroof PPF</span>
              <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
            </a>
            <a href="{{ route('contact') }}" class="sp-btn-outline sp-btn-outline--light">Contact Our Team</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 11: Explore Paint Protection Film Types -->
    <section class="sp-explore-section">
      <div class="container">
        <h2 class="sp-explore-title">Explore Paint Protection Film Types</h2>
        <div class="sp-explore-grid">
          @foreach($ppfTypes as $type)
            <a
              href="{{ route($type[1]) }}"
              class="sp-explore-link {{ $type[2] ? 'sp-explore-link--active' : '' }}"
              @if($type[2]) aria-current="page" @endif
            >
              <span>{{ $type[0] }}</span>
              <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
          @endforeach
        </div>
      </div>
    </section>
  </main>
</div>
@endsection
