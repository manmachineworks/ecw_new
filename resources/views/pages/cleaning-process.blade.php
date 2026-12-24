@extends('layouts.main')

@section('title', 'Professional Car Wash & Cleaning Process | Exppress Car Wash')
@section('meta_description', 'Explore the structured 6-stage Exppress Car Wash cleaning process, from pre-rinse and snow foam washing to wheel care, interior vacuuming, steam sanitisation and final inspection.')
@section('canonical', 'https://www.exppresscarwash.com/cleaning-process')
@section('og_image', 'https://www.exppresscarwash.com/assets/images/cleaning-process/foam-wash.webp')
@section('twitter_image', 'https://www.exppresscarwash.com/assets/images/cleaning-process/foam-wash.webp')

@push('css')
<link rel="preload" as="image" href="{{ asset('assets/images/cleaning-process/foam-wash.webp') }}">
<link rel="stylesheet" href="{{ asset('assets/css/cleaning-process.css') }}?v={{ filemtime(public_path('assets/css/cleaning-process.css')) }}">
@endpush

@section('content')
@php
$heroStats = [
  ['20 Mins', 'Standard Wash'],
  ['6 Stages', 'Structured Process'],
  ['Professional', 'Vehicle Care'],
  ['220+', 'Pan-India Outlets'],
];

$homeRisks = [
  'The same tools may be used across wheels and body panels, transferring severe abrasive brake dust directly onto soft clear coat.',
  'Interior cleaning may be limited to a basic wipe-down with wet cloths, driving moisture and allergens deeper into seat foam.',
  'Improper drying materials can leave streaks, calcified mineral water spots, or micro-marring swirl marks across the paintwork.',
  'Without a defined sequence, high-grime areas may be missed or cleaned out of order, immediately re-contaminating freshly wiped panels.',
];

$ecwStandards = [
  'Wheels and underbody are treated separately from painted body panels using dedicated heavy-degreasing chemical stages.',
  'Interior vacuuming and dry cleaning form a dedicated cleaning stage before any high-pressure liquid equipment approaches the cabin.',
  'Professional equipment and purpose-specific tools are calibrated according to the surface: wash mitts, steam generators, and extractor units.',
  'The process follows a defined sequence from pre-rinse through drying and finishing to guarantee consistent outcomes across every visit.',
];

$stages = [
  [
    'num' => '01',
    'icon' => 'fa-droplet',
    'eyebrow' => 'Pre-Rinse',
    'title' => 'High-Pressure Rinse',
    'desc' => 'A high-pressure rinse helps loosen dust, mud and surface grime before contact washing begins. Removing loose contamination first reduces the amount of dirt sitting on the paint when the next cleaning stage starts.',
    'meta_label' => 'Target Area',
    'meta_value' => 'Exterior Clear Coat',
  ],
  [
    'num' => '02',
    'icon' => 'fa-soap',
    'eyebrow' => 'Foam & Hand Wash',
    'title' => 'Foam Wash',
    'desc' => 'A professional foam cleaner is applied across the vehicle panels and worked with suitable wash mitts to loosen road film and grime before being rinsed away. The objective is to clean the painted surfaces methodically.',
    'meta_label' => 'Action Type',
    'meta_value' => 'pH-Neutral Active Foam',
  ],
  [
    'num' => '03',
    'icon' => 'fa-car-burst',
    'eyebrow' => 'Wheels & Underbody',
    'title' => 'Wheel, Tyre and Underbody Wash',
    'desc' => 'Wheels, wheel arches and the underbody carry heavier road grime than painted body panels. These areas are therefore treated separately as their own dedicated stage of the cleaning process.',
    'meta_label' => 'Degreaser',
    'meta_value' => 'Specialised Iron Dissolver',
  ],
  [
    'num' => '04',
    'icon' => 'fa-broom',
    'eyebrow' => 'Interior',
    'title' => 'Interior Vacuum and Dry Cleaning',
    'desc' => 'Seats, mats and carpets are vacuumed and dry-cleaned to remove loose dust, dirt and surface stains without soaking the cabin. Customers seeking deeper restoration can explore our Car Detailing services.',
    'meta_label' => 'Equipment',
    'meta_value' => 'High-Suction Extractors',
  ],
  [
    'num' => '05',
    'icon' => 'fa-temperature-high',
    'eyebrow' => 'Deep Sanitisation',
    'title' => 'Steam Cleaning',
    'desc' => 'Steam reaches vents, joints and other tight areas that are difficult to clean with cloths alone. It neutralises odour and surface grime while conserving water compared with conventional methods.',
    'meta_label' => 'Temp Rating',
    'meta_value' => '140°C Sanitising Steam',
  ],
  [
    'num' => '06',
    'icon' => 'fa-clipboard-check',
    'eyebrow' => 'Finishing',
    'title' => 'Drying, Finishing and Final Check',
    'desc' => 'The vehicle is dried with ultra-dense microfiber materials, followed by precision glass and dashboard detailing. A final multi-point handover inspection confirms every standard is met.',
    'meta_label' => 'Handover',
    'meta_value' => 'Manager Sign-Off Checklist',
  ],
];

$pillars = [
  ['fa-user-gear', 'Trained Technicians', 'Technicians work with professional vehicle-cleaning equipment and structured service processes rather than relying on improvised wash methods.', 'Rigorous SOP Training'],
  ['fa-flask', 'Purpose-Specific Chemistry', 'Cleaning products are selected according to the surface and cleaning stage rather than treating paint, interior materials, wheels and glass with universal formulas.', 'Surface-Safe Solutions'],
  ['fa-gears', 'Professional Equipment', 'High-pressure cleaners, steam equipment, vacuums and extraction tools calibrated specifically for high-throughput automotive care.', 'Manmachine Hardware'],
  ['fa-sliders', 'Adaptive Detailing Tiers', 'Not every car needs the same care. Routine washing addresses surface grime, while deeper paint correction, ceramic coating or PPF protect long-term finish.', 'Custom Service Scope'],
];

$gallery = [
  ['facility', 'An Exppress Studio', 'Exppress Car Wash detailing studio exterior and service bays'],
  ['foam-wash', 'The Wash Process', 'Snow foam wash applied across vehicle panels in a wash bay'],
  ['interior', 'Interior Attention', 'Technician detailing vehicle dashboard and interior surfaces'],
  ['polishing', 'Specialist Paint Care', 'Machine polishing dark vehicle paint beside the headlight'],
];

$faqs = [
  [
    'Are the products used safe for my car’s paint and interior?',
    'Exppress uses purpose-specific automotive cleaning products and processes according to the surfaces being treated. If your vehicle has a specialist finish such as ceramic coating, PPF or another protection treatment, tell the outlet team before the service so the appropriate cleaning method can be confirmed.',
  ],
  [
    'How often should I get a professional car wash?',
    'There is no single wash interval suitable for every vehicle. Cars driven frequently in dusty conditions, parked outdoors or exposed to monsoon mud may need cleaning more often than vehicles kept in covered parking. Choose the washing interval according to driving conditions and dirt build-up.',
  ],
  [
    'Do I need to book before visiting?',
    'Service availability and waiting times vary by outlet. Use the Exppress Car Wash Outlet Locator to find your nearest location and check with that outlet before travelling, particularly if you require a specialised detailing package.',
  ],
  [
    'What should I do if I have a concern about the wash?',
    'Speak with the outlet manager or supervisor before leaving so they can review your vehicle immediately and advise on the appropriate rectification or touch-up.',
  ],
  [
    'Is a professional car wash the same as car detailing?',
    'No. A professional car wash is designed for routine cleaning and maintenance. Car Detailing is a comprehensive interior and exterior restoration that includes multi-stage paint correction, ceramic coatings, and deep interior disinfection.',
  ],
];

$franchisePillars = [
  ['01', 'Setup & Infrastructure', 'Site evaluation, bay layout planning, civil design specifications, and automated wash equipment guidance provided according to approved format.'],
  ['02', 'Technical Training', 'Owner and technician certifications covering 6-stage washing procedures, paint correction, steam sanitisation, and specialised coating applications.'],
  ['03', 'Ongoing Support', 'Continuous operational backing including bulk chemistry supply pipeline, machine preventive maintenance, national brand marketing, and ERP updates.'],
];
@endphp

<main class="cp-page">

  {{-- SECTION 1: HERO SECTION — STRUCTURED CAR WASH PROCESS --}}
  <section class="cp-hero cp-hero--reference" aria-labelledby="cp-hero-title">
    <div class="container">
      <nav class="cp-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Cleaning Process</span>
      </nav>

      <div class="cp-hero-grid">
        <div class="cp-hero-copy">
          <div class="cp-status-pill">
            <i class="fa-solid fa-car" aria-hidden="true"></i>
            <span>THE SCIENCE OF CAR CARE</span>
          </div>

          <h1 id="cp-hero-title">Every Car Follows a Structured Car Wash Process – <mark><span>Start to Finish</span></mark></h1>

          <p class="cp-lead">No shortcuts, no guesswork. Exppress Car Wash follows a structured professional car wash process designed to provide consistent cleaning standards across its network, from the first rinse to the final finishing check.</p>

          <div class="cp-actions">
            <a class="thm-btn ecw-btn" href="{{ route('outlets.index') }}">
              <span class="ecw-btn__label">Find Your Nearest Outlet</span>
              <span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span>
            </a>
            <a class="ecw-btn cp-btn-outline" href="#franchise-integration">
              <span class="ecw-btn__label">Explore Franchise Model</span>
              <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
            </a>
          </div>
        </div>

        <div class="cp-hero-visual">
          <div class="cp-wash-image">
            <img src="{{ asset('assets/images/cleaning-process/foam-wash.webp') }}" width="800" height="533" fetchpriority="high" alt="Technician applying snow foam to a car in a professional wash bay">
          </div>
          <div class="cp-wash-badge">
            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
            <span>06-STAGE<br>WASH PROCESS</span>
          </div>
          <div class="cp-wash-progress">
            <i class="fa-solid fa-cloud" aria-hidden="true"></i>
            <div><span>02 / 06</span><strong>Snow Foam Treatment</strong></div>
            <div class="cp-wash-dots" aria-label="Stage 2 of 6">
              <span class="is-complete" aria-hidden="true">&#10003;</span><span class="is-current" aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span>
            </div>
          </div>
        </div>
      </div>
      <div class="cp-hero-stats" aria-label="Process highlights">
        @foreach($heroStats as $stat)
        <div class="cp-stat-tile">
          <i class="fa-solid {{ ['fa-stopwatch', 'fa-layer-group', 'fa-shield-halved', 'fa-location-dot'][$loop->index] }}" aria-hidden="true"></i>
          <div><strong>{{ $stat[0] }}</strong><span>{{ $stat[1] }}</span></div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- SECTION 2: WHY THE ORDER MATTERS (SIDE-BY-SIDE MATRIX) --}}
  <section class="cp-section cp-section--soft" aria-labelledby="cp-order-title">
    <div class="container">
      <div class="cp-heading">
        <div>
          <span class="cp-eyebrow">SYSTEMATIC CARE VS IMPROVISED WASHING</span>
          <h2 id="cp-order-title">Why the Order of a Car Wash Process <mark><span>Actually Matters</span></mark></h2>
        </div>
        <p>A bucket, a sponge and some soap will get a car wet. It won’t necessarily clean it the way a structured professional process does. Doing the stages in a fixed order helps remove loose grit before contact washing, keeps heavier wheel and underbody grime separate from painted surfaces, and makes sure each area receives targeted care.</p>
      </div>

      <div class="cp-compare-grid">
        <article class="cp-compare-card cp-compare-card--risk">
          <div>
            <div class="cp-compare-head">
              <div>
                <span class="cp-tag cp-tag--danger">Unregulated Method</span>
                <h3>A Quick Wash at Home</h3>
              </div>
              <span class="cp-circle-badge cp-circle-badge--danger" aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
            </div>

            <ul class="cp-compare-list cp-compare-list--danger">
              @foreach($homeRisks as $risk)
              <li><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i><span>{{ $risk }}</span></li>
              @endforeach
            </ul>
          </div>

          <div class="cp-compare-foot cp-compare-foot--danger">
            <strong>Risk Factor</strong>
            <span>Rapid loss of paint gloss, irreversible circular swirls, and lingering interior dampness.</span>
          </div>
        </article>

        <article class="cp-compare-card cp-compare-card--pro">
          <div>
            <div class="cp-compare-head">
              <div>
                <span class="cp-tag cp-tag--yellow">Engineered Protocol</span>
                <h3>The Exppress Car Wash Process</h3>
              </div>
              <span class="cp-circle-badge cp-circle-badge--yellow" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
            </div>

            <ul class="cp-compare-list cp-compare-list--pro">
              @foreach($ecwStandards as $point)
              <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>{{ $point }}</span></li>
              @endforeach
            </ul>
          </div>

          <div class="cp-compare-foot cp-compare-foot--pro">
            <strong>Standard Output</strong>
            <span>Paint preservation, streak-free optical clarity, and sanitised interior surfaces.</span>
          </div>
        </article>
      </div>

      <div class="cp-verified-strip">
        <div class="cp-verified-strip__copy">
          <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
          <p>The current Exppress process separates pre-rinse, foam washing, wheel/underbody cleaning, interior cleaning, steam cleaning and final drying into distinct stages.</p>
        </div>
        <a class="cp-jump-link" href="#six-stages-protocol">
          <span>Read Phase Details</span>
          <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </section>

  {{-- SECTION 3: THE 6-STAGE PROFESSIONAL CAR WASH PROCESS --}}
  <section class="cp-section cp-section--dark" id="six-stages-protocol" aria-labelledby="cp-stages-title">
    <div class="container">
      <div class="cp-heading cp-heading--stack">
        <span class="cp-eyebrow cp-eyebrow--yellow">STEP-BY-STEP OPERATIONAL PROTOCOL</span>
        <h2 id="cp-stages-title">The Professional Car Wash Process at <mark><span>Exppress Car Wash</span></mark></h2>
        <p>This is the structured car wash process used to move a vehicle from initial cleaning through final finishing.</p>
      </div>

      <aside class="cp-sop-zero">
        <div class="cp-sop-zero__left">
          <span class="cp-sop-zero__icon" aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>
          <div>
            <span class="cp-tag cp-tag--yellow">Before Washing: Initial Vehicle Check</span>
            <h3>Comprehensive Pre-Wash Visual Inspection</h3>
            <p>Before the main wash begins, the vehicle is visually inspected to understand its condition, surfaces and service requirements. This helps identify high-risk areas before water or chemicals touch the paint.</p>
          </div>
        </div>
        <div class="cp-sop-zero__right">
          <span class="cp-sop-zero__label">Standard Checkpoint:</span>
          <span class="cp-sop-pill">SOP 00</span>
        </div>
      </aside>

      <div class="cp-stages-grid">
        @foreach($stages as $stage)
        <article class="cp-stage-card">
          <div>
            <div class="cp-stage-card__top">
              <span class="cp-stage-num">{{ $stage['num'] }}</span>
              <span class="cp-stage-icon" aria-hidden="true"><i class="fa-solid {{ $stage['icon'] }}"></i></span>
            </div>
            <span class="cp-tag cp-tag--yellow">{{ $stage['eyebrow'] }}</span>
            <h3>{{ $stage['title'] }}</h3>
            <p>{{ $stage['desc'] }}</p>
          </div>
          <div class="cp-stage-card__meta">
            <span>{{ $stage['meta_label'] }}</span>
            <strong>{{ $stage['meta_value'] }}</strong>
          </div>
        </article>
        @endforeach
      </div>

      <div class="cp-protocol-bar">
        <div>
          <i class="fa-solid fa-list-check" aria-hidden="true"></i>
          <span>These six numbered stages align with the current live Exppress cleaning-process protocol.</span>
        </div>
        <strong>Certified SOP Protocol</strong>
      </div>
    </div>
  </section>

  {{-- SECTION 4: WHAT ACTUALLY MAKES IT A PROFESSIONAL PROCESS --}}
  <section class="cp-section cp-section--white" aria-labelledby="cp-pillars-title">
    <div class="container">
      <div class="cp-heading cp-heading--stack">
        <span class="cp-eyebrow">BEYOND THE WORKFLOW</span>
        <h2 id="cp-pillars-title">What Actually Makes It a <mark><span>Professional Process</span></mark></h2>
        <p>The steps are only half of it. The equipment, chemistry, and certified technicians behind the process ensure repeatable excellence.</p>
      </div>

      <div class="cp-pillars-grid">
        @foreach($pillars as $pillar)
        <article class="cp-pillar-card">
          <div>
            <span class="cp-pillar-icon" aria-hidden="true"><i class="fa-solid {{ $pillar[0] }}"></i></span>
            <h3>{{ $pillar[1] }}</h3>
            <p>{{ $pillar[2] }}</p>
          </div>
          <div class="cp-pillar-foot">
            <span>{{ $pillar[3] }}</span>
          </div>
        </article>
        @endforeach
      </div>

      <div class="cp-related-services">
        <span>Looking beyond routine washing? Explore specialist studio treatments:</span>
        <div>
          <a href="{{ route('services.detailing') }}">Car Detailing <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
          <a href="{{ route('services.ceramic') }}">Ceramic Coating <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
          <a href="{{ route('services.ppf') }}">Paint Protection Film (PPF) <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
  </section>

  {{-- SECTION 5: SEE THE PROCESS FOR YOURSELF (YELLOW HIGH-IMPACT CALLOUT) --}}
  <section class="cp-callout-band" id="outlets-locator" aria-labelledby="cp-callout-title">
    <div class="container">
      <div class="cp-callout-box">
        <div class="cp-callout-copy">
          <div class="cp-bay-badge">
            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
            <span>220+ Locations Nationwide</span>
          </div>
          <h2 id="cp-callout-title">See the Process for Yourself</h2>
          <p>Bring your vehicle to any authorised Exppress Car Wash studio and witness the systematic multi-stage wash sequence first-hand.</p>
        </div>
        <div class="cp-callout-action">
          <a class="thm-btn ecw-btn cp-btn-light-hover" href="{{ route('outlets.index') }}">
            <span class="ecw-btn__label">Locate Your Nearest Studio</span>
            <span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  {{-- SECTION 6: STUDIOS. EQUIPMENT. EVERYDAY CAR CARE. --}}
  <section class="cp-section cp-section--soft" id="studios-gallery" aria-labelledby="cp-gallery-title">
    <div class="container">
      <div class="cp-heading">
        <div>
          <span class="cp-eyebrow">LOOK AT THE WORK BEHIND THE BRAND</span>
          <h2 id="cp-gallery-title">Studios. Equipment.<br><mark><span>Everyday Car Care.</span></mark></h2>
        </div>
        <p>Explore the studio environment, wash process and attention to detail behind professional car care.</p>
      </div>

      <div class="cp-gallery-grid">
        @foreach($gallery as $photo)
        <figure class="cp-gallery-card">
          <img src="{{ asset('assets/images/cleaning-process/'.$photo[0].'.webp') }}" width="800" height="533" loading="lazy" decoding="async" alt="{{ $photo[2] }}">
          <figcaption>{{ $photo[1] }}</figcaption>
        </figure>
        @endforeach
      </div>

      <div class="cp-gallery-bar">
        <div>
          <span class="cp-eyebrow">BOOK YOUR STUDIO VISIT</span>
          <h3>Experience process-led care at an outlet near you.</h3>
          <p>Book a routine wash or ask our team about interior detailing, polishing, ceramic coating and PPF availability.</p>
        </div>
        <a class="thm-btn ecw-btn" href="{{ route('booking.create') }}">
          <span class="ecw-btn__label">Book a Car Wash</span>
          <span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span>
        </a>
      </div>
    </div>
  </section>

  {{-- SECTION 7: FREQUENTLY ASKED QUESTIONS (DARK SPLIT ACCORDION) --}}
  <section class="cp-section cp-section--dark" id="cleaning-faq" aria-labelledby="cp-faq-title">
    <div class="container">
      <div class="cp-faq-grid">
        <div class="cp-faq-left">
          <span class="cp-eyebrow cp-eyebrow--yellow">CLARITY &amp; PROCESS INTEGRITY</span>
          <h2 id="cp-faq-title">Frequently Asked <mark><span>Questions</span></mark></h2>
          <p>Everything you need to know about our automotive SOP, chemical safety, equipment compatibility, and studio appointments.</p>

          <aside class="cp-support-box">
            <span class="cp-tag cp-tag--yellow">Direct Technical Support</span>
            <p>Have specific queries regarding PPF care, ceramic maintenance, or matte paints?</p>
            <a class="cp-support-phone" href="tel:18001021234">
              <i class="fa-solid fa-phone" aria-hidden="true"></i>
              <span>1800 102 1234</span>
            </a>
            <small>Mon – Sun: 8:00 AM – 9:00 PM</small>
          </aside>
        </div>

        <div class="cp-faq-list" id="cleaningFaqAccordion">
          @foreach($faqs as $faq)
          <details class="cp-faq-item" @if($loop->first) open @endif>
            <summary class="cp-faq-summary">
              <div class="cp-faq-q">
                <span class="cp-faq-qbadge" aria-hidden="true">Q</span>
                <span class="cp-faq-qtext">{{ $faq[0] }}</span>
              </div>
              <i class="fa-solid fa-chevron-down cp-faq-chevron" aria-hidden="true"></i>
            </summary>
            <div class="cp-faq-answer">
              <p>{{ $faq[1] }}</p>
            </div>
          </details>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- SECTION 8: FRANCHISE INTEGRATION --}}
  <section class="cp-section cp-section--dark cp-franchise-section" id="franchise-integration" aria-labelledby="cp-franchise-title">
    <div class="container">
      <div class="cp-heading cp-heading--stack">
        <span class="cp-eyebrow cp-eyebrow--yellow">TURNKEY BUSINESS OPPORTUNITY</span>
        <h2 id="cp-franchise-title">Bring This Car Wash Process to Your City as a <mark><span>Franchise Owner</span></mark></h2>
        <p>The cleaning process is also relevant to entrepreneurs evaluating a professional car-care business. The Exppress Car Wash Franchise model includes structured operating processes, setup guidance, equipment planning and technical training designed to help franchise partners maintain service standards from day one.</p>
      </div>

      <div class="cp-franchise-grid">
        @foreach($franchisePillars as $item)
        <article class="cp-franchise-card">
          <span class="cp-franchise-num">{{ $item[0] }}</span>
          <h3>{{ $item[1] }}</h3>
          <p>{{ $item[2] }}</p>
        </article>
        @endforeach
      </div>

      <div class="cp-franchise-cta-bar">
        <div>
          <span class="cp-tag cp-tag--yellow">Clear Path Forward</span>
          <p>For the complete enquiry-to-launch journey, review the Exppress Car Wash Franchise Roadmap covering site review, commercials, agreement, and grand opening.</p>
        </div>
        <div class="cp-actions cp-actions--compact">
          <a class="thm-btn ecw-btn cp-btn-light-hover" href="{{ route('franchise.page') }}">
            <span class="ecw-btn__label">Explore Car Wash Franchise</span>
            <span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span>
          </a>
          <a class="ecw-btn cp-btn-dark-border" href="{{ route('franchise.process') }}">
            <span class="ecw-btn__label">View Franchise Process</span>
            <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
          </a>
        </div>
      </div>
    </div>
  </section>

</main>
@endsection

@push('scripts')
<script>
(function () {
  var accordion = document.getElementById('cleaningFaqAccordion');
  if (!accordion) return;
  var items = accordion.querySelectorAll('details.cp-faq-item');
  items.forEach(function (item) {
    item.addEventListener('toggle', function () {
      if (!item.open) return;
      items.forEach(function (other) {
        if (other !== item && other.open) other.open = false;
      });
    });
  });
})();
</script>
@endpush
