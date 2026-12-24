@extends('layouts.main')
@section('title', 'Car Wash Franchise in India | Cost & Opportunities | Exppress Car Wash')
@section('meta_description', 'Explore Exppress Car Wash franchise opportunities in India. Compare investment formats, space requirements, training, studio setup and application steps.')
@section('canonical', 'https://www.exppresscarwash.com/franchise')
@section('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')
@section('og_image', 'https://www.exppresscarwash.com/assets/images/cleaning-process/facility.webp')
@section('twitter_image', 'https://www.exppresscarwash.com/assets/images/cleaning-process/facility.webp')
@push('css')
<link rel="preload" as="image" href="{{ asset('assets/images/cleaning-process/facility.webp') }}" fetchpriority="high">
<link rel="stylesheet" href="{{ asset('assets/css/franchise-redesign.css') }}?v={{ filemtime(public_path('assets/css/franchise-redesign.css')) }}">
@endpush
@push('scripts')
<script src="{{ asset('assets/js/franchise-redesign.js') }}?v={{ filemtime(public_path('assets/js/franchise-redesign.js')) }}" defer></script>
@endpush
@section('content')
@php
$formats = [
  ['name'=>'Car Wash Outlet Franchise','space'=>'1,000 sq. ft.','services'=>'Steam wash, interior detailing and polishing','image'=>'pre-rinse','alt'=>'Pressure washing a blue vehicle','featured'=>false],
  ['name'=>'Car Wash & Detailing Studio Franchise','space'=>'1,500 sq. ft.','services'=>'Steam wash, full detailing and ceramic coating','image'=>'polishing','alt'=>'Machine polishing vehicle paint','featured'=>true],
  ['name'=>'Car Spa & Protection Franchise','space'=>'2,000+ sq. ft.','services'=>'Full detailing, PPF, ceramic coating and car spa','image'=>'facility','alt'=>'Exppress Car Wash detailing studio','featured'=>false],
];
$support = [
  ['Technical & operational training','Discuss training for the approved services, equipment use, customer handling and daily workflow.'],
  ['Site planning & setup guidance','Review layout, equipment positioning, service zones and branding for the approved format.'],
  ['Marketing & launch guidance','Agree on launch planning and local marketing guidance. Support does not guarantee enquiries or sales.'],
  ['Approved ERP / CRM features','Confirm available booking, customer-record and operational features, software charges and access terms.'],
  ['Equipment & product access','Discuss the pressure-cleaning, vacuum, steam and polishing equipment relevant to your service mix.'],
  ['Service & process updates','Ask how updates to approved services, equipment, products and working methods are shared.'],
];
$faqs = [
  ['What is the investment required to open a franchise?','Total investment generally ranges between ₹20 Lakhs to ₹50 Lakhs depending on location, unit footprint (Express vs. Premium Studio), and custom detailing bay equipment chosen.'],
  ['What space is needed for an Exppress Car Wash outlet?','A minimum area of 1,000 to 1,800 sq. ft. is required with proper water intake, drainage systems, and customer lounge space, ideally along primary arterial commercial roads or malls.'],
  ['Do you provide equipment and installation support?','Yes, our engineering team handles full turnkey equipment delivery, professional bay layout planning, automated high-pressure installation, and certified testing.'],
  ['Will I get training and operational support?','Comprehensive training covers staff onboarding, vehicle detailing techniques, chemical ratio balancing, store POS billing, and on-ground audits.'],
  ['How long does it take to set up an outlet?','Typically between 30 to 45 business days from lease agreement sign-off and civil works readiness to initial customer launch.'],
  ['Is there ongoing marketing and brand support?','Yes, franchisees receive nationwide digital brand campaigns, hyper-local marketing kits, launch collaterals, and customer loyalty retention strategies.'],
  ['Can I open a franchise in my city or region?','We are rapidly expanding across Tier 1, Tier 2, and high-potential Tier 3 cities across India. Share your city in the lead form to verify territory availability.'],
];
$territories = [
  ['region' => 'North & NCR', 'status' => 'High-Demand Zones Open', 'cities' => 'Delhi NCR, Chandigarh, Jaipur, Lucknow, Dehradun, Ludhiana & Tier-2 Highway Hubs'],
  ['region' => 'West & Central', 'status' => 'Priority Allocations', 'cities' => 'Mumbai MMR, Pune, Ahmedabad, Surat, Nagpur, Indore, Bhopal & Vadodara'],
  ['region' => 'South India', 'status' => 'Studio & PPF Formats Open', 'cities' => 'Bengaluru, Hyderabad, Chennai, Kochi, Coimbatore, Visakhapatnam & Mysuru'],
  ['region' => 'East & North-East', 'status' => 'Expanding Network', 'cities' => 'Kolkata, Patna, Bhubaneswar, Ranchi, Guwahati, Siliguri & Jamshedpur'],
];
@endphp
<main class="ecw-fr-page">

{{-- SECTION 1: FRANCHISE HERO & LEAD CAPTURE --}}
<section class="ecw-fr-hero ecw-fr-hero--studio" aria-labelledby="franchise-title">
  <div class="container">
    <div class="ecw-fr-hero-grid">
      <div>
        <nav class="ecw-fr-breadcrumb" aria-label="Breadcrumb">
          <a href="{{ route('home') }}">Home</a>
          <span>/</span>
          <span aria-current="page">Franchise</span>
        </nav>
        <span class="ecw-fr-eyebrow">EXPPRESS CAR WASH FRANCHISE NETWORK</span>
        <h1 id="franchise-title">Start an Exppress<br class="ecw-fr-desktop-break"> Car Wash Franchise <em>in India.</em></h1>
        <p class="ecw-fr-lead">Explore a car wash and detailing business with technical guidance, equipment planning, training and operational support. Start with your city, your plans and a conversation.</p>
        <div class="ecw-fr-actions">
          <a class="thm-btn ecw-btn" href="#franchise-enquiry" data-fr-focus><span class="ecw-btn__label">GET FRANCHISE DETAILS</span><span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span></a>
          <a class="ecw-fr-link ecw-btn" href="#franchise-formats"><span class="ecw-btn__label">COMPARE FRANCHISE OPTIONS</span><span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span></a>
        </div>
        <ul class="ecw-fr-hero-benefits">
          <li><i class="fa-solid fa-store" aria-hidden="true"></i><span>Established<br>network</span></li>
          <li><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span>Setup<br>guidance</span></li>
          <li><i class="fa-solid fa-handshake" aria-hidden="true"></i><span>Operational<br>support</span></li>
          <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>Pan India<br>presence</span></li>
        </ul>
        <p class="ecw-fr-disclosure">Investment, service availability and territory approval depend on the selected format and location.</p>
      </div>
      <aside class="ecw-fr-lead-card ecw-fr-hero-card">
        <div class="ecw-fr-hero-card-heading">
          <span class="ecw-fr-store-icon"><i class="fa-solid fa-store" aria-hidden="true"></i></span>
          <div>
            <h2>Get Franchise Details</h2>
            <p>Share your details and our franchise team will get in touch with you.</p>
          </div>
        </div>
        @include('partials.franchise.hero-form')
      </aside>
    </div>
  </div>
</section>

{{-- KEY METRICS STRIP (Desktop 4-Col & Mobile Swipeable Cluster) --}}
<section class="ecw-fr-evidence" aria-label="Published brand reference">
  <div class="container">
    <div class="ecw-fr-metrics">
      @foreach([
        ['220+','Published outlet network'],
        ['20+','States with presence'],
        ['Since 1987','Manmachine Group heritage'],
        ['Pan India','Enquiries, subject to territory availability']
      ] as $metric)
      <div>
        <i class="fa-solid {{ ['fa-store','fa-users','fa-award','fa-location-dot'][$loop->index] }}" aria-hidden="true"></i>
        <div>
          <strong>{{ $metric[0] }}</strong>
          <span>{{ $metric[1] }}</span>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- SECTION 2: THE BUSINESS OPPORTUNITY --}}
<section class="ecw-fr-section ecw-fr-opportunity" aria-labelledby="franchise-opportunity-heading">
  <div class="container">
    <div class="ecw-fr-market">
      <div class="ecw-fr-market-copy">
        <span class="ecw-fr-eyebrow">THE BUSINESS OPPORTUNITY</span>
        <h2 id="franchise-opportunity-heading">Build a professional<br>car care business<br>for a <mark>growing market.</mark></h2>
        <p>Explore organised car care around the needs of your local customers. A studio can bring different services together, subject to the approved format and local demand.</p>
        <ul class="ecw-fr-checks">
          <li>Routine washing and interior care</li>
          <li>Detailing and paint polishing</li>
          <li>Coating and PPF where approved</li>
        </ul>
        <div class="ecw-fr-market-actions">
          <a class="thm-btn ecw-btn" href="{{ route('franchise.detailing') }}"><span class="ecw-btn__label">EXPLORE THE DETAILING STUDIO MODEL</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
          <a class="ecw-fr-market-secondary ecw-btn" href="#franchise-enquiry" data-fr-focus><span class="ecw-btn__label">GET FRANCHISE DETAILS</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
        </div>
      </div>
      <div class="ecw-fr-market-visual">
        <figure class="ecw-fr-market-photo">
          <img src="{{ asset('assets/images/cleaning-process/foam-wash.webp') }}" width="614" height="614" loading="lazy" decoding="async" alt="Technician applying snow foam to a sports car in an Exppress Car Wash studio bay">
          <figcaption>
            <span class="ecw-fr-market-badge-icon" aria-hidden="true"><i class="fa-solid fa-store"></i></span>
            <span>Service planning starts with<br>your proposed location.</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

{{-- SECTION 4: INTERACTIVE ROI & REVENUE MODEL ESTIMATOR --}}
<section class="ecw-fr-section ecw-fr-roi-section" id="roi-calculator" aria-labelledby="franchise-roi-heading">
  <div class="container">
    <div class="ecw-fr-heading">
      <div>
        <span class="ecw-fr-eyebrow">UNIT ECONOMICS ESTIMATOR</span>
        <h2 id="franchise-roi-heading">Interactive <span>ROI &amp; Revenue</span> Model.</h2>
      </div>
      <p>Simulate gross revenues, service volume assumptions, and payback periods based on operational benchmarks from 220+ studios.</p>
    </div>

    <div class="ecw-fr-roi-box">
      <div class="ecw-fr-roi-controls">
        <div>
          <span class="ecw-fr-roi-step-label">1. Select Studio Format</span>
          <div class="ecw-fr-roi-format-grid" role="group" aria-label="Select studio format">
            <button type="button" class="ecw-fr-roi-format-btn" data-format="wash" aria-pressed="false">
              <strong>Car Wash Outlet</strong>
              <span>Est. Inv: ₹18 Lakhs</span>
              <small>1,000 sq. ft.</small>
            </button>
            <button type="button" class="ecw-fr-roi-format-btn is-active" data-format="studio" aria-pressed="true">
              <strong>Detailing Studio</strong>
              <span>Est. Inv: ₹28 Lakhs</span>
              <small class="ecw-fr-roi-star">&#9733; Most Chosen</small>
            </button>
            <button type="button" class="ecw-fr-roi-format-btn" data-format="spa" aria-pressed="false">
              <strong>Car Spa &amp; PPF</strong>
              <span>Est. Inv: ₹42 Lakhs</span>
              <small>2,000+ sq. ft.</small>
            </button>
          </div>
        </div>

        <div class="ecw-fr-roi-slider-block">
          <div class="ecw-fr-roi-slider-head">
            <label class="ecw-fr-roi-step-label" for="carsRangeSlider">2. Daily Vehicle Throughput</label>
            <strong id="carsValueDisplay">~28 Cars / Day</strong>
          </div>
          <input type="range" id="carsRangeSlider" min="12" max="50" value="28" aria-label="Daily vehicle throughput">
          <div class="ecw-fr-roi-presets">
            <button type="button" class="ecw-fr-roi-preset-btn" data-val="12">12 Cars (Moderate)</button>
            <button type="button" class="ecw-fr-roi-preset-btn is-active" data-val="28">28 Cars (Target Studio)</button>
            <button type="button" class="ecw-fr-roi-preset-btn" data-val="50">50+ Cars (High Density)</button>
          </div>
        </div>

        <div class="ecw-fr-roi-disclaimer">
          <div><i class="fa-solid fa-circle-info" aria-hidden="true"></i><strong>Transparent Unit Economics</strong></div>
          <p>Figures are illustrative estimates calculated from average network basket size (Foam Washes, Ceramic Boosters &amp; Interior Detailing combos). Variable costs include chemicals, manpower, rent and bay utilities; actual results vary by location.</p>
        </div>
      </div>

      <div class="ecw-fr-roi-output" aria-live="polite">
        <div class="ecw-fr-roi-metrics">
          <div class="ecw-fr-roi-metric-row">
            <span>Monthly Revenue (Est.)</span>
            <strong class="ecw-fr-roi-accent" id="roiRevDisplay">₹6,16,000 - ₹8,13,000</strong>
          </div>
          <div class="ecw-fr-roi-metric-row">
            <span>Gross Service Margin</span>
            <strong id="roiMarginDisplay">68% - 74%</strong>
          </div>
          <div class="ecw-fr-roi-metric-row">
            <span>Target Break-Even Period</span>
            <strong class="ecw-fr-roi-accent" id="roiBreakevenDisplay">7 - 10 Months</strong>
          </div>
          <div class="ecw-fr-roi-metric-row">
            <span>Recurring Franchise Royalty</span>
            <strong>Fixed Nominal / Zero Royalty Tier</strong>
          </div>
        </div>
        <div class="ecw-fr-roi-cta-wrap">
          <a class="thm-btn ecw-btn" href="#franchise-enquiry" data-fr-format="Detailed P&L Report Request" data-fr-focus>
            <span class="ecw-btn__label">DOWNLOAD DETAILED P&amp;L REPORT</span>
            <span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span>
          </a>
          <small>Benchmarked across 220+ operational units nationwide</small>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- SECTION 3: THREE FORMATS COMPARISON --}}
<section class="ecw-fr-section ecw-fr-format-section" id="franchise-formats" aria-labelledby="franchise-formats-heading">
  <div class="container">
    <div class="ecw-fr-heading">
      <div>
        <span class="ecw-fr-eyebrow">COMPARE THE STARTING POINTS</span>
        <h2 id="franchise-formats-heading">Three formats.<br>A plan for <span>your location.</span></h2>
      </div>
      <p>Find a starting point for your space and service plans. Request current commercial details for your preferred format.</p>
    </div>
    <div class="ecw-fr-formats">
      @foreach($formats as $format)
      <article class="{{ !empty($format['featured']) ? 'ecw-fr-format-card--featured' : '' }}">
        @if(!empty($format['featured']))
        <div class="ecw-fr-format-featured-banner">
          <i class="fa-solid fa-star" aria-hidden="true"></i>
          <span>MOST POPULAR / HIGH ROI FORMAT</span>
        </div>
        @endif
        <div class="ecw-fr-format-photo">
          <img src="{{ asset('assets/images/cleaning-process/'.$format['image'].'.webp') }}" width="800" height="500" loading="lazy" alt="{{ $format['alt'] }}">
          <span class="ecw-fr-format-number {{ !empty($format['featured']) ? 'ecw-fr-format-number--dark' : '' }}">FORMAT 0{{ $loop->iteration }}</span>
        </div>
        <div class="ecw-fr-format-body">
          <h3>{{ $format['name'] }}</h3>
          <div class="ecw-fr-format-space">
            <div>
              <span>MINIMUM SPACE</span>
              <strong>{{ $format['space'] }}</strong>
            </div>
          </div>
          <dl>
            <dt>SERVICE CATEGORIES</dt>
            <dd>{{ $format['services'] }}</dd>
          </dl>
          <div class="ecw-fr-format-investment">
            <span>INVESTMENT</span>
            <p>Request current investment details</p>
          </div>
          <a class="thm-btn ecw-btn" href="#franchise-enquiry" data-fr-format="{{ $format['name'] }}" data-fr-focus><span class="ecw-btn__label">REQUEST FORMAT DETAILS</span><span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span></a>
        </div>
      </article>
      @endforeach
    </div>
  </div>
</section>

{{-- SECTION 5: WHY CHOOSE EXPPRESS? --}}
<section class="ecw-fr-section ecw-fr-ownership" id="why-exppress" aria-labelledby="franchise-ownership-heading">
  <div class="container">
    <div class="ecw-fr-dark">
      <div class="ecw-fr-heading">
        <div>
          <span class="ecw-fr-eyebrow">WHY CHOOSE EXPPRESS?</span>
          <h2 id="franchise-ownership-heading">Bring your ownership.<br><span>Build with Exppress.</span></h2>
        </div>
        <p>For applicants ready to manage a team, run daily operations and work to an agreed service standard.</p>
      </div>
      <div class="ecw-fr-advantages">
        @foreach([
          ['fa-building','Manmachine Group backing','Professional cleaning and car-care knowledge. Group heritage is distinct from the Exppress network’s history.'],
          ['fa-location-dot','Existing outlet network','Review operating studios while evaluating the franchise model and your proposed location.'],
          ['fa-layer-group','Multi-service opportunity','Plan a service mix around your approved studio format, equipment and market.'],
          ['fa-gears','Equipment & product access','Discuss the professional tools and products supplied or recommended in your proposal.'],
          ['fa-users','Technical & operational training','Prepare the team for selected services, equipment use and customer handling.'],
          ['fa-laptop','Systems & marketing guidance','Confirm current ERP/CRM features and marketing support available to your format.']
        ] as $benefit)
        <article>
          <div class="ecw-fr-benefit-top">
            <div class="ecw-fr-benefit-icon"><i class="fa-solid {{ $benefit[0] }}" aria-hidden="true"></i></div>
            <span class="ecw-fr-benefit-num" aria-hidden="true">0{{ $loop->iteration }}</span>
          </div>
          <div class="ecw-fr-benefit-copy">
            <h3>{{ $benefit[1] }}</h3>
            <p>{{ $benefit[2] }}</p>
          </div>
        </article>
        @endforeach
      </div>
      <div class="ecw-fr-center">
        <a class="thm-btn ecw-btn" href="#franchise-enquiry" data-fr-focus><span class="ecw-btn__label">GET THE FRANCHISE MODEL</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
      </div>
    </div>
  </div>
</section>

{{-- SECTION 6: UNDERSTAND THE FULL PROPOSAL --}}
<section class="ecw-fr-section ecw-fr-soft ecw-fr-proposal-section" aria-labelledby="franchise-proposal-heading">
  <div class="container">
    <div class="ecw-fr-heading">
      <div>
        <span class="ecw-fr-eyebrow">UNDERSTAND THE FULL PROPOSAL</span>
        <h2 id="franchise-proposal-heading">What’s Included?<br>What <span>Changes the Cost?</span></h2>
      </div>
      <p>Items considered in planning are not automatically included in the agreement. Ask for a line-item proposal showing additions and recurring charges.</p>
    </div>
    <div class="ecw-fr-costs">
      <article>
        <span>REVIEW POTENTIAL INCLUSIONS</span>
        <h3>Read the scope carefully.</h3>
        <ul>
          <li>Franchise / onboarding charges</li>
          <li>Equipment, fit-out and branding</li>
          <li>Initial products and training</li>
          <li>Approved software, where applicable</li>
          <li>Working capital only where explicitly included</li>
        </ul>
      </article>
      <article>
        <span>PLAN FOR LOCAL COST DRIVERS</span>
        <h3>Every property is different.</h3>
        <ul>
          <li>Rent, city and studio size</li>
          <li>Property condition and civil work</li>
          <li>Utilities, drainage and permissions</li>
          <li>Equipment and service selection</li>
          <li>Local fit-out and operating expenses</li>
        </ul>
      </article>
    </div>
    <a class="ecw-fr-link ecw-btn ecw-fr-proposal-cta" href="#franchise-enquiry" data-fr-focus><span class="ecw-btn__label">REQUEST A LINE-ITEM DISCUSSION</span><span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span></a>
  </div>
</section>

{{-- SECTION 7: THE RIGHT SITE MATTERS --}}
<section class="ecw-fr-section ecw-fr-site-section" aria-labelledby="franchise-site-heading">
  <div class="container">
    <div class="ecw-fr-site">
      <div>
        <div class="ecw-fr-ticker-pill">
          <span class="ecw-fr-ticker-dot" aria-hidden="true"></span>
          <span><strong>2025 Tier 2 &amp; Tier 3 Franchise Applications Open</strong> &bull; 20+ States &bull; Direct Manmachine Group Backing</span>
          <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </div>
        <span class="ecw-fr-eyebrow">THE RIGHT SITE MATTERS</span>
        <h2 id="franchise-site-heading">Put Your Property<br>in <span>the Picture</span></h2>
        <p>Published references below require review against the current format and equipment plan.</p>
        <div class="ecw-fr-site-cards">
          @foreach([['1,000 sq. ft.','Qualifying basic-format reference'],['Around 30 ft.','Published front-fascia reference'],['Around 12 ft.','Published clear-height reference'],['New to car care?','Prior experience not required; active ownership still matters.']] as $site)
          <article><strong>{{ $site[0] }}</strong><p>{{ $site[1] }}</p></article>
          @endforeach
        </div>
        <a class="thm-btn ecw-btn ecw-fr-site-cta" href="#franchise-enquiry" data-fr-format="Property suitability review" data-fr-focus><span class="ecw-btn__label">CHECK MY PROPERTY</span><span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span></a>
      </div>
      <aside>
        <img src="{{ asset('assets/images/cleaning-process/facility.webp') }}" width="630" height="458" loading="lazy" alt="Ground-floor Exppress studio with vehicle service bays">
        <div>
          <h3>Our Site Review Checks</h3>
          <ul class="ecw-fr-checks">
            <li>Entry, exit and visibility</li>
            <li>Water, drainage and electricity</li>
            <li>Parking and vehicle movement</li>
            <li>Catchment, competition and rent</li>
            <li>Operating permissions and local requirements</li>
          </ul>
        </div>
      </aside>
    </div>
  </div>
</section>

{{-- SECTION 8: REALISTIC BUSINESS PLANNING --}}
<section class="ecw-fr-section ecw-fr-soft ecw-fr-planning-section" aria-labelledby="franchise-planning-heading">
  <div class="container">
    <div class="ecw-fr-heading">
      <div>
        <span class="ecw-fr-eyebrow">REALISTIC BUSINESS PLANNING</span>
        <h2 id="franchise-planning-heading">Understand the operation,<br><span>not just the opportunity.</span></h2>
      </div>
      <p>Sales, margins, ROI and payback vary. Review assumptions and costs for your location; there is no fixed earnings or break-even promise.</p>
    </div>
    <div class="ecw-fr-business">
      @foreach([
        ['fa-gear','Revenue opportunities','Washes, detailing, coatings and protection services, as applicable to the approved studio.'],
        ['fa-layer-group','Operational levers','Staff productivity, appointments, repeat customers, service quality and local pricing.'],
        ['fa-headset','Owner responsibilities','Hiring, daily management, property, expenses, compliance and service execution.']
      ] as $business)
      <article>
        <span aria-hidden="true"><i class="fa-solid {{ $business[0] }}"></i></span>
        <h3>{{ $business[1] }}</h3>
        <p>{{ $business[2] }}</p>
      </article>
      @endforeach
    </div>
  </div>
</section>

{{-- SECTION 9: THE SUPPORT ECOSYSTEM --}}
<section class="ecw-fr-section ecw-fr-support-section" id="support-ecosystem" aria-labelledby="franchise-support-heading">
  <div class="container ecw-fr-support">
    <div>
      <span class="ecw-fr-eyebrow">THE SUPPORT ECOSYSTEM</span>
      <h2 id="franchise-support-heading">Plan the Support<br><span>Around Your Studio.</span></h2>
      <p>Confirm deliverables, access and ongoing charges in the signed proposal and agreement.</p>
      <figure>
        <img src="{{ asset('assets/images/cleaning-process/polishing.webp') }}" width="400" height="266" loading="lazy" alt="Polishing equipment in use during vehicle care">
      </figure>
    </div>
    <div class="ecw-fr-accordion">
      @foreach($support as $item)
      <details @if($loop->first) open @endif>
        <summary>{{ $item[0] }}<span aria-hidden="true"></span></summary>
        <p>{{ $item[1] }}</p>
      </details>
      @endforeach
    </div>
  </div>
</section>

{{-- SECTION 10: APPLICATION TO LAUNCH --}}
<section class="ecw-fr-section ecw-fr-soft ecw-fr-journey-section" id="franchise-roadmap" aria-labelledby="franchise-journey-heading">
  <div class="container">
    <div class="ecw-fr-heading">
      <div>
        <span class="ecw-fr-eyebrow">APPLICATION TO LAUNCH</span>
        <h2 id="franchise-journey-heading">A Considered <span>Path Forward.</span></h2>
      </div>
      <p>Timing depends on evaluation, agreement, property readiness, equipment and training.</p>
    </div>
    <ol class="ecw-fr-timeline">
      @foreach([
        ['Apply','Share your city, budget and property status.'],
        ['Eligibility discussion','Discuss your plans and the initial fit.'],
        ['Site review & commercials','Review suitability, scope and terms.'],
        ['Agreement & fit-out','Prepare the approved studio and team.'],
        ['Launch & support','Begin operations with the agreed support.']
      ] as $step)
      <li>
        <span>0{{ $loop->iteration }}</span>
        <h3>{{ $step[0] }}</h3>
        <p>{{ $step[1] }}</p>
      </li>
      @endforeach
    </ol>
    <div class="ecw-fr-actions">
      <a class="thm-btn ecw-btn ecw-fr-journey-primary" href="#franchise-enquiry" data-fr-focus><span class="ecw-btn__label">APPLY FOR FRANCHISE</span><span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span></a>
      <a class="ecw-fr-link ecw-btn ecw-fr-journey-secondary" href="#franchise-formats"><span class="ecw-btn__label">VIEW ALL FORMATS</span><span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span></a>
    </div>
  </div>
</section>

{{-- SECTION 11: STUDIOS GALLERY --}}
<section class="ecw-fr-section ecw-fr-gallery-section" id="studios-gallery" aria-labelledby="franchise-gallery-heading">
  <div class="container">
    <div class="ecw-fr-heading">
      <div>
        <span class="ecw-fr-eyebrow">LOOK AT THE WORK BEHIND THE BRAND</span>
        <h2 id="franchise-gallery-heading">Studios. Equipment.<br><span>Everyday Car Care.</span></h2>
      </div>
      <p>Explore the studio environment, wash process and attention to detail behind professional car care.</p>
    </div>
    <div class="ecw-fr-gallery">
      @foreach([
        ['facility','An Exppress Studio','Exppress studio exterior with vehicle bays'],
        ['foam-wash','The Wash Process','Foam application in a wash bay'],
        ['interior','Interior Attention','Technician cleaning dashboard details'],
        ['polishing','Specialist Paint Care','Polishing machine on vehicle paint']
      ] as $photo)
      <figure>
        <img src="{{ asset('assets/images/cleaning-process/'.$photo[0].'.webp') }}" width="800" height="600" loading="lazy" alt="{{ $photo[2] }}">
        <figcaption>{{ $photo[1] }}</figcaption>
      </figure>
      @endforeach
    </div>
    <div class="ecw-fr-review">
      <div>
        <span class="ecw-fr-eyebrow">MAKE YOUR OWN ASSESSMENT</span>
        <h3>See the model. Ask practical questions.</h3>
        <p>Ask the franchise team about visiting an operating studio and speaking with an existing partner as part of your evaluation.</p>
      </div>
      <a class="thm-btn ecw-btn ecw-fr-gallery-cta" href="#franchise-enquiry" data-fr-focus><span class="ecw-btn__label">ARRANGE A DISCUSSION</span><span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span></a>
    </div>
  </div>
</section>

{{-- SECTION 12: PAN-INDIA TERRITORY AVAILABILITY & ALLOCATIONS --}}
<section class="ecw-fr-section ecw-fr-territory-section" id="territory-expansion" aria-labelledby="franchise-territory-heading">
  <div class="container">
    <div class="ecw-fr-heading">
      <div>
        <span class="ecw-fr-eyebrow">NATIONAL EXPANSION BLUEPRINT</span>
        <h2 id="franchise-territory-heading">Pan-India Territory<br><span>Availability &amp; Allocations.</span></h2>
      </div>
      <p>Applications are evaluated on catchment vehicle density, pin-code exclusivity and studio format suitability across Tier 1, Tier 2 and Tier 3 cities.</p>
    </div>
    <div class="ecw-fr-territory-grid">
      @foreach($territories as $zone)
      <article class="ecw-fr-territory-card">
        <div class="ecw-fr-territory-head">
          <span class="ecw-fr-territory-badge"><i class="fa-solid fa-location-dot" aria-hidden="true"></i>{{ $zone['status'] }}</span>
          <h3>{{ $zone['region'] }}</h3>
        </div>
        <p>{{ $zone['cities'] }}</p>
        <a class="ecw-fr-territory-link" href="#franchise-enquiry" data-fr-format="Territory Check: {{ $zone['region'] }}" data-fr-focus>
          <span>Check Pin-Code Availability</span>
          <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
      </article>
      @endforeach
    </div>
  </div>
</section>

{{-- SECTION 13: FAQ & BOTTOM LEAD CAPTURE --}}
<section class="ecw-fr-section ecw-fr-faq-section" id="franchise-faq-section" aria-labelledby="franchise-faq-heading">
  <div aria-hidden="true" class="ecw-fr-road-lines"></div>
  <div aria-hidden="true" class="ecw-fr-car-glow"></div>
  <div class="container">
    <div class="ecw-fr-faq-panel">
      <div class="ecw-fr-faq-left">
        <span class="ecw-fr-eyebrow">FRANCHISE FAQ</span>
        <h2 id="franchise-faq-heading">Franchise questions,<br><span>answered.</span></h2>
        <p class="ecw-fr-faq-intro">Get clear answers to common questions about investment, setup, operations and support before you apply.</p>
        <div class="ecw-fr-faq-list" id="faq-accordion-list">
          @foreach($faqs as $faq)
          <details class="ecw-fr-faq-item">
            <summary class="ecw-fr-faq-summary">
              <div class="ecw-fr-faq-q">
                <strong class="ecw-fr-faq-qnum">Q{{ $loop->iteration }}.</strong>
                <div class="ecw-fr-faq-qtext">{{ $faq[0] }}</div>
              </div>
              <i class="fa-solid fa-plus ecw-fr-faq-icon" aria-hidden="true"></i>
            </summary>
            <div class="ecw-fr-faq-answer">
              <p>{{ $faq[1] }}</p>
            </div>
          </details>
          @endforeach
        </div>
        <div class="ecw-fr-faq-cta">
          <a class="thm-btn ecw-btn" href="#franchise-enquiry-bottom" data-fr-focus><span class="ecw-btn__label">CONTACT THE EXPPRESS TEAM</span><span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span></a>
        </div>
      </div>
      <aside class="ecw-fr-lead-card ecw-fr-bottom-lead-card" id="lead-card">
        <div class="ecw-fr-bottom-lead-head">
          <span class="ecw-fr-bottom-lead-icon" aria-hidden="true"><i class="fa-solid fa-shop"></i></span>
          <div>
            <span class="ecw-fr-bottom-eyebrow">OWN A FRANCHISE</span>
            <h3>Start the conversation.</h3>
          </div>
        </div>
        <p class="ecw-fr-bottom-lead-sub">Share your details and our franchise team will get in touch with more information, investment plan and next steps.</p>
        @include('partials.franchise.lead-form', ['formId'=>'franchise-enquiry-bottom'])
      </aside>
    </div>
  </div>
</section>

{{-- MOBILE BOTTOM STICKY TAB BAR (Matches Mobile Screen 2) --}}
<nav class="ecw-fr-mobile-tabnav" aria-label="Franchise quick navigation">
  <a href="#franchise-title" class="is-active">
    <i class="fa-solid fa-table-cells-large" aria-hidden="true"></i>
    <span>Franchise</span>
  </a>
  <a href="#franchise-formats">
    <i class="fa-solid fa-car-on" aria-hidden="true"></i>
    <span>Formats</span>
  </a>
  <a href="#roi-calculator">
    <i class="fa-solid fa-calculator" aria-hidden="true"></i>
    <span>ROI Calc</span>
  </a>
  <a href="#support-ecosystem">
    <i class="fa-solid fa-headset" aria-hidden="true"></i>
    <span>Support</span>
  </a>
  <a href="#franchise-enquiry" data-fr-focus>
    <i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>
    <span>Apply</span>
  </a>
</nav>

</main>
@endsection
