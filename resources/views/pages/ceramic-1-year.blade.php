@extends('layouts.main')

@section('title', '1 Year Ceramic Coating for Cars | Exppress Car Wash')
@section('meta_description', 'Explore 1 year ceramic coating for cars at Exppress Car Wash. Learn the benefits, 5-stage studio application SOP, before-and-after paint correction, aftercare tips and request a quote.')
@section('canonical', 'https://www.exppresscarwash.com/1-year-ceramic-coating')
@section('og_image', 'https://www.exppresscarwash.com/assets/images/ceramic-coating/application.webp')
@section('twitter_image', 'https://www.exppresscarwash.com/assets/images/ceramic-coating/application.webp')

@push('css')
<link rel="preload" as="image" href="{{ asset('assets/images/ceramic-coating/application.webp') }}">
<link rel="stylesheet" href="{{ asset('assets/css/pages/one-year-ceramic-coating.css') }}?v={{ filemtime(public_path('assets/css/pages/one-year-ceramic-coating.css')) }}">
@endpush

@section('content')
@php
  $heroMetrics = [
    ['12M', 'Protection'],
    ['>110°', 'Hydrophobic'],
    ['100%', 'Paint Prep'],
    ['220+', 'Studios'],
  ];

  $ceramicPros = [
    'Chemical cross-link bond',
    'Up to 12 months durability',
    'High heat & UV stability',
    'Hydrophobic self-cleaning',
    'Deep, glassy mirror sheen',
  ];

  $waxCons = [
    'Surface-level adhesion only',
    'Lasts merely 4 to 8 weeks',
    'Melts under high engine heat',
    'Frequent reapplication needed',
    'Attracts static dust particles',
  ];

  $benefits = [
    ['fa-wand-magic-sparkles', 'Deep, Reflective Gloss', 'Proper paint preparation followed by ceramic coating can enhance paint depth, clarity and gloss, giving the vehicle a cleaner, freshly detailed appearance.'],
    ['fa-droplet', 'Hydrophobic Water Behaviour', 'Water beads and moves away more easily from the coated surface, helping reduce water retention and making routine washing and drying easier. Proper drying is still important to help reduce water spots.'],
    ['fa-sun', 'UV and Oxidation Resistance', 'The coating adds an additional protective barrier that helps reduce the effects of UV exposure, which can contribute to paint fading and oxidation over time.'],
    ['fa-gauge-high', 'Faster, Easier Washing', 'Because dirt and grime generally do not bond as firmly to the coated surface, routine washing can become easier and require less aggressive cleaning.'],
    ['fa-shield-halved', 'Light Chemical Resistance', 'The coating creates an additional barrier between the clear coat and contaminants such as bird droppings, tree sap and road grime. These contaminants should still be removed as soon as practical.'],
    ['fa-piggy-bank', 'Budget-Friendly Entry Point', 'You get professional ceramic protection with a lower initial commitment than 2 Year Ceramic Coating or 5 Year Ceramic Coating packages, making it a practical option for first-time users.'],
  ];

  $sopSteps = [
    ['01', 'fa-car-on', 'Wash & Decontamination', 'The car is washed thoroughly and treated to strip off embedded contaminants, tar and old wax so the surface is completely clean.'],
    ['02', 'fa-magnifying-glass', 'Paint Inspection & Correction', 'Our detailers check the paint for swirl marks or light imperfections and carry out correction where needed, since the coating locks in whatever condition the paint is in.'],
    ['03', 'fa-spray-can-sparkles', 'Surface Prep', 'A panel wipe removes any remaining oils or residue, giving the ceramic formula a clean surface to bond with.'],
    ['04', 'fa-layer-group', 'Coating Application', 'The ceramic coating is applied carefully panel by panel under suitable application conditions and allowed to flash and level according to the coating system being used.'],
    ['05', 'fa-circle-check', 'Curing & Inspection', 'Once the initial curing stage is complete, the coated surfaces are inspected for finish and consistency before vehicle handover.'],
  ];

  $suitabilityItems = [
    'You upgrade or change cars every year or two.',
    'You want to experience ceramic coating before choosing a longer-term package.',
    'Your car is relatively new and you want to maintain that fresh-paint look through its first year.',
    'You are working with a tighter detailing budget but still want real protection, not just a wax job.',
  ];

  $aftercareTips = [
    ['fa-soap', 'pH-Neutral Shampoos', 'Stick to pH-neutral automotive shampoos and avoid harsh degreasers.'],
    ['fa-hand-sparkles', 'Safe Washing Methods', 'Use safe washing methods and avoid aggressive brushes or harsh cleaning products that may affect the coating or paint finish.'],
    ['fa-rug', 'Clean Microfibers', 'Dry with clean, plush microfiber towels to avoid marring the coated surface.'],
    ['fa-clock', 'Prompt Contaminant Rinse', 'Rinse off bird droppings, tree sap and bug splatter as soon as you reasonably can.'],
  ];

  $faqs = [
    ['How long does the 1 year ceramic coating application take?', 'Application time depends on the vehicle size, paint condition, preparation or correction required and the coating system being used. Your nearest Exppress Car Wash outlet can confirm the expected service and curing time after inspecting the vehicle.'],
    ['Can a 1 year ceramic coating be applied to a used car, or only new ones?', 'It can be applied to both. For used cars, our team first inspects the paint and carries out any needed correction so the coating bonds to a clean, even surface rather than sealing in existing swirl marks or contamination.'],
    ['How is a 1 year ceramic coating different from wax or a spray sealant?', 'Wax and spray sealants generally provide shorter-term surface protection and require more frequent reapplication. Ceramic coatings are designed for a longer protection cycle and stronger hydrophobic performance when correctly applied and maintained.'],
    ['Does the price of a 1 year ceramic coating change based on car size or type?', 'Yes, pricing is generally based on the vehicle segment, paint condition, preparation requirements and selected coating package since larger cars and SUVs have more surface area to prep and coat. Visit or call your nearest outlet for a quote specific to your car.'],
    ['Does a 1 year ceramic coating prevent scratches?', 'No. Ceramic coating does not make automotive paint scratch-proof and cannot prevent deep scratches, stone chips or physical impact. Its main benefits are enhanced gloss, hydrophobic behaviour, easier maintenance and additional resistance to everyday environmental contamination. For stronger physical paint protection, consider Paint Protection Film (PPF).'],
  ];
@endphp

<main class="yc-page" id="main-content">

  {{-- SECTION 1: DARK HERO SECTION --}}
  <section class="yc-hero" aria-labelledby="yc-hero-title">
    <div class="container">
      <nav class="yc-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('services.programs') }}">Services</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('services.ceramic') }}">Ceramic Coating</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">1 Year Ceramic Coating</span>
      </nav>

      <div class="yc-hero-grid">
        <div class="yc-hero-copy">
          <span class="yc-eyebrow yc-eyebrow--yellow">SURFACE-BONDED PAINT PROTECTION &amp; GLOSS</span>
          <h1 id="yc-hero-title">
            1 Year <mark><span>Ceramic Coating</span></mark> for Cars
          </h1>
          <p class="yc-lead">
            Your car’s paint faces sun, dust, rain and road grime every single day, and over time that takes a visible toll on the shine. A 1 year ceramic coating gives your paint a durable, transparent layer of protection that fights back against all of that, while making the car noticeably easier to keep clean. At Exppress Car Wash, our 1 year ceramic coating for cars is applied by trained detailers using a proper paint prep process, so the coating bonds correctly and delivers its intended protection when properly maintained.
          </p>

          <div class="yc-hero-metrics" aria-label="Service highlights">
            @foreach($heroMetrics as $metric)
            <div class="yc-metric-box">
              <strong>{{ $metric[0] }}</strong>
              <span>{{ $metric[1] }}</span>
            </div>
            @endforeach
          </div>

          <div class="yc-actions">
            <a class="thm-btn ecw-btn yc-btn-light-hover" href="#booking-inquiry">
              <span class="ecw-btn__label">Book Ceramic Coating</span>
              <span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span>
            </a>
            <a class="ecw-btn yc-btn-ghost" href="{{ route('outlets.index') }}">
              <span class="ecw-btn__label">Find Your Nearest Studio</span>
              <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
            </a>
          </div>
        </div>

        <div class="yc-hero-visual">
          <div class="yc-studio-card">
            <figure class="yc-studio-photo">
              <img src="{{ asset('assets/images/ceramic-coating/application.webp') }}" width="1000" height="667" alt="Exppress Car Wash technician applying 1 year ceramic coating to a prepared vehicle clear coat">
              <span class="yc-certified-badge"><i class="fa-solid fa-certificate" aria-hidden="true"></i> Studio Certified</span>
              <figcaption class="yc-telemetry-bar">
                <div>
                  <span>Bonding Type</span>
                  <strong>Cross-Link</strong>
                </div>
                <div>
                  <span>Hydrophobic</span>
                  <strong class="is-yellow">&gt;110° Contact</strong>
                </div>
                <div>
                  <span>Curing Time</span>
                  <strong>12–24h Initial</strong>
                </div>
              </figcaption>
            </figure>
            <div class="yc-studio-foot">
              <span><i class="yc-dot" aria-hidden="true"></i> Inspection Lab Grade 9H Standard</span>
              <span>ISO 9001:2015 Approved SOP</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- SECTION 2: WHAT IS A 1 YEAR CERAMIC COATING? --}}
  <section class="yc-section yc-section--white" id="what-is-ceramic" aria-labelledby="yc-what-title">
    <div class="container">
      <div class="yc-split-grid">
        <div class="yc-what-copy">
          <span class="yc-eyebrow">TECHNOLOGY EXPLAINED</span>
          <h2 id="yc-what-title">What Is a 1 Year Ceramic Coating?</h2>
          <p>
            A 1 year ceramic coating is a liquid polymer formula that chemically bonds to your car’s clear coat instead of just sitting on top of it, the way wax or a spray sealant does. Once cured, it forms a transparent protective layer that improves water repellency and helps reduce the effects of everyday dirt, environmental contamination and UV exposure. It is the entry point into ceramic protection, built for owners who want the gloss and low-maintenance benefits of ceramic coating without committing to a multi-year package right away.
          </p>

          <aside class="yc-science-box">
            <span class="yc-science-icon" aria-hidden="true"><i class="fa-solid fa-flask"></i></span>
            <div>
              <h3>Molecular Clear Coat Fusion</h3>
              <p>Unlike organic carnauba waxes that melt under intense sunlight, polymer ceramic formulas form semi-permanent cross-links directly with car paint lacquer for uninterrupted durability.</p>
            </div>
          </aside>
        </div>

        <div class="yc-breakdown-card">
          <div class="yc-breakdown-head">
            <h3>Engineering Breakdown</h3>
            <span class="yc-pill-badge">Lab Comparison</span>
          </div>

          <div class="yc-breakdown-cols">
            <div class="yc-breakdown-col yc-breakdown-col--ceramic">
              <div class="yc-col-title">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <h4>1 Year Ceramic</h4>
              </div>
              <ul>
                @foreach($ceramicPros as $item)
                <li>{{ $item }}</li>
                @endforeach
              </ul>
            </div>

            <div class="yc-breakdown-col yc-breakdown-col--wax">
              <div class="yc-col-title">
                <i class="fa-solid fa-ban" aria-hidden="true"></i>
                <h4>Wax / Sealants</h4>
              </div>
              <ul>
                @foreach($waxCons as $item)
                <li>{{ $item }}</li>
                @endforeach
              </ul>
            </div>
          </div>

          <p class="yc-breakdown-note">Exppress Car Wash standard laboratory-tested polymer formula</p>
        </div>
      </div>
    </div>
  </section>

  {{-- SECTION 3: BENEFITS OF A 1 YEAR CERAMIC COATING (6-CARD GRID) --}}
  <section class="yc-section yc-section--soft" id="benefits" aria-labelledby="yc-benefits-title">
    <div class="container">
      <div class="yc-center-head">
        <span class="yc-eyebrow yc-eyebrow--center">SYSTEM ADVANTAGES</span>
        <h2 id="yc-benefits-title">Benefits of a 1 Year Ceramic Coating</h2>
        <p>Engineered to elevate vehicle aesthetics while reducing weekly car washing effort.</p>
      </div>

      <div class="yc-benefits-grid">
        @foreach($benefits as $benefit)
        <article class="yc-benefit-card">
          <span class="yc-benefit-icon" aria-hidden="true"><i class="fa-solid {{ $benefit[0] }}"></i></span>
          <h3>{{ $benefit[1] }}</h3>
          <p>{{ $benefit[2] }}</p>
        </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- SECTION 4: 5-STAGE STUDIO APPLICATION SOP --}}
  <section class="yc-section yc-section--dark" id="application-process" aria-labelledby="yc-sop-title">
    <div class="container">
      <div class="yc-heading-split">
        <div>
          <span class="yc-eyebrow yc-eyebrow--yellow">5-STAGE STUDIO APPLICATION SOP</span>
          <h2 id="yc-sop-title">How We Apply Your <mark><span>1 Year Ceramic Coating</span></mark></h2>
        </div>
        <p>Every Exppress Car Wash center adheres strictly to standardised mechanised decontamination and controlled ambient application protocols.</p>
      </div>

      <ol class="yc-sop-grid">
        @foreach($sopSteps as $step)
        <li class="yc-sop-card">
          <div class="yc-sop-card__top">
            <span class="yc-sop-num">{{ $step[0] }}</span>
            <i class="fa-solid {{ $step[1] }}" aria-hidden="true"></i>
          </div>
          <h3>{{ $step[2] }}</h3>
          <p>{{ $step[3] }}</p>
        </li>
        @endforeach
      </ol>

      <div class="yc-env-bar">
        <div>
          <i class="fa-solid fa-temperature-half" aria-hidden="true"></i>
          <span>Climate-controlled bays maintain strict humidity and temperature thresholds for flawless molecular cross-linking.</span>
        </div>
        <strong>Controlled Environment</strong>
      </div>
    </div>
  </section>

  {{-- SECTION 5: INTERACTIVE BEFORE / AFTER PAINT CORRECTION SLIDER --}}
  <section class="yc-section yc-section--soft" id="see-the-difference" aria-labelledby="yc-slider-title">
    <div class="container">
      <div class="yc-center-head">
        <span class="yc-eyebrow yc-eyebrow--center">SURFACE RESTORATION &amp; TRANSFORMATION</span>
        <h2 id="yc-slider-title">See the Difference: <mark><span>Paint Correction</span></mark> &amp; Ceramic Coating</h2>
        <p>Slide across to inspect how our multi-stage paint prep eliminates swirl marks, scratches, and oxidation before locking in mirror-like ceramic protection.</p>
      </div>

      <div class="yc-compare-wrap">
        <div class="yc-compare-viewer" id="ycComparisonViewer">
          <img class="yc-compare-after" src="{{ asset('assets/images/shapes/after-img-2.jpg') }}" width="1200" height="675" loading="lazy" decoding="async" alt="After multi-stage paint correction and 1 year ceramic coating showing deep glossy finish">

          <div class="yc-compare-before-mask" id="ycBeforeLayer" style="width: 50%;">
            <img class="yc-compare-before" id="ycBeforeImg" src="{{ asset('assets/images/shapes/before-img-2.jpg') }}" width="1200" height="675" loading="lazy" decoding="async" alt="Before paint correction showing dull surface, road haze and swirl marks">
          </div>

          <span class="yc-compare-tag yc-compare-tag--left"><i class="yc-dot yc-dot--red" aria-hidden="true"></i> BEFORE (Swirl Marks &amp; Oxidation)</span>
          <span class="yc-compare-tag yc-compare-tag--right"><i class="yc-dot" aria-hidden="true"></i> AFTER (Multi-Stage Polish + Ceramic)</span>

          <div class="yc-compare-divider" id="ycSliderHandle" style="left: 50%;" aria-hidden="true">
            <span class="yc-compare-knob"><i class="fa-solid fa-left-right"></i></span>
            <span class="yc-compare-hint">DRAG TO COMPARE</span>
          </div>

          <input type="range" id="ycComparisonSlider" class="yc-compare-range" min="0" max="100" value="50" aria-label="Before and after paint correction comparison slider" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50">
        </div>

        <div class="yc-compare-highlights">
          <article>
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            <div>
              <h3>90%+ Swirl Reduction</h3>
              <p>Dual-action machine compounding removes micro-marring without burning clear coat.</p>
            </div>
          </article>
          <article>
            <i class="fa-solid fa-lightbulb" aria-hidden="true"></i>
            <div>
              <h3>Optical Clarity Restored</h3>
              <p>True paint clarity unlocked under 5000K daylight LED inspection lamps.</p>
            </div>
          </article>
          <article>
            <i class="fa-solid fa-lock" aria-hidden="true"></i>
            <div>
              <h3>Permanent Cross-Link Lock</h3>
              <p>1 Year SiO2 liquid crystal coating seals the perfected finish.</p>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  {{-- SECTION 6: SUITABILITY CHECKLIST & TRANSPARENCY ADVISORY (PPF) --}}
  <section class="yc-section yc-section--white" id="suitability" aria-labelledby="yc-suitability-title">
    <div class="container">
      <div class="yc-suitability-grid">
        <div class="yc-suitability-left">
          <span class="yc-eyebrow">SUITABILITY CHECKLIST</span>
          <h2 id="yc-suitability-title">Is a 1 Year Ceramic Coating Right for Your Car?</h2>
          <p class="yc-subcopy">A 1 year ceramic package is ideal if any of the following apply to your vehicle profile:</p>

          <ul class="yc-check-cards">
            @foreach($suitabilityItems as $item)
            <li>
              <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
              <span>{{ $item }}</span>
            </li>
            @endforeach
          </ul>

          <div class="yc-tier-callout">
            <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
            <div>
              <p>If you plan to keep the same car for several years and want a longer protection cycle, compare our longer-term ceramic tiers:</p>
              <div class="yc-tier-links">
                <a href="{{ route('services.ceramic.2yr') }}">Compare 2 Year Ceramic &#8599;</a>
                <a href="{{ route('services.ceramic.5yr') }}">Compare 5 Year Ceramic &#8599;</a>
              </div>
            </div>
          </div>
        </div>

        <aside class="yc-advisory-col" aria-labelledby="yc-ppf-advisory-title">
          <div class="yc-transparency-card">
            <span class="yc-transparency-icon" aria-hidden="true"><i class="fa-solid fa-scale-balanced"></i></span>
            <span class="yc-tag-yellow">Clear Transparency Policy</span>
            <h3 id="yc-ppf-advisory-title">What a 1 Year Ceramic Coating Does Not Protect Against</h3>
            <p>
              A ceramic coating improves gloss, hydrophobic behaviour and resistance to everyday environmental contamination, but it does not make vehicle paint scratch-proof. It cannot prevent deep scratches, dents or stone-chip damage. If physical impact protection is your main priority, Paint Protection Film (PPF) may be a more suitable option.
            </p>
            <a class="thm-btn ecw-btn yc-btn-light-hover" href="{{ route('services.ppf') }}">
              <span class="ecw-btn__label">Explore PPF Options</span>
              <span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span>
            </a>
          </div>

          <figure class="yc-hydro-photo">
            <img src="{{ asset('assets/images/ceramic-coating/finish.webp') }}" width="800" height="533" loading="lazy" decoding="async" alt="Glossy ceramic coated car paint showing deep reflection and hydrophobic finish">
            <figcaption>Hydrophobic Contact Angle &gt; 110°</figcaption>
          </figure>
        </aside>
      </div>
    </div>
  </section>

  {{-- SECTION 7: MAINTENANCE BEST PRACTICES & WHY EXPPRESS CAR WASH --}}
  <section class="yc-section yc-section--soft" id="aftercare" aria-labelledby="yc-aftercare-title">
    <div class="container">
      <div class="yc-center-head">
        <span class="yc-eyebrow yc-eyebrow--center">LONGEVITY GUIDELINES</span>
        <h2 id="yc-aftercare-title">Getting the Most Out of Your Coating</h2>
        <p>Four simple habits to preserve peak hydrophobic tension and mirror-like gloss across all 12 months.</p>
      </div>

      <div class="yc-care-grid">
        @foreach($aftercareTips as $tip)
        <article class="yc-care-card">
          <span class="yc-care-icon" aria-hidden="true"><i class="fa-solid {{ $tip[0] }}"></i></span>
          <h3>{{ $tip[1] }}</h3>
          <p>{{ $tip[2] }}</p>
        </article>
        @endforeach
      </div>

      <div class="yc-advantage-card">
        <figure class="yc-advantage-photo">
          <img src="{{ asset('assets/images/cleaning-process/polishing.webp') }}" width="800" height="533" loading="lazy" decoding="async" alt="Certified Exppress Car Wash detailer machine polishing paintwork inside a detailing bay">
        </figure>
        <div class="yc-advantage-copy">
          <span class="yc-eyebrow">THE EXPPRESS ADVANTAGE</span>
          <h2>Why Get Your 1 Year Ceramic Coating at Exppress Car Wash</h2>
          <p>
            Professional ceramic protection starts with proper surface preparation. At Exppress Car Wash, the process includes vehicle washing, paint inspection, surface preparation, coating application and curing according to the coating system being used. Our trained teams can also guide you on maintenance and help you compare 1 year, 2 year and 5 year ceramic coating options according to your vehicle and usage.
          </p>
          <ul class="yc-advantage-badges">
            <li><i class="fa-solid fa-id-badge" aria-hidden="true"></i><span>Certified Detailers</span></li>
            <li><i class="fa-solid fa-gears" aria-hidden="true"></i><span>Industrial-Grade Equipment</span></li>
            <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>220+ Studios Nationwide</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  {{-- SECTION 8: FAQ ACCORDION & LIVE CONSULTATION BOOKING --}}
  <section class="yc-section yc-section--white" id="booking-inquiry" aria-labelledby="yc-faq-title">
    <div class="container">
      <div class="yc-faq-booking-grid">
        <div class="yc-faq-col">
          <span class="yc-eyebrow">CLEAR ANSWERS</span>
          <h2 id="yc-faq-title">Frequently Asked Questions</h2>
          <p class="yc-subcopy">Everything you need to know about our entry-level ceramic protection service before booking your studio slot.</p>

          <div class="yc-faq-list" id="ycFaqAccordion">
            @foreach($faqs as $faq)
            <details class="yc-faq-item" @if($loop->first) open @endif>
              <summary class="yc-faq-summary">
                <span>{{ $faq[0] }}</span>
                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
              </summary>
              <div class="yc-faq-answer">
                <p>{{ $faq[1] }}</p>
              </div>
            </details>
            @endforeach
          </div>
        </div>

        <aside class="yc-form-card" id="get-coating-quote">
          <div class="yc-form-card__head">
            <span class="yc-form-icon" aria-hidden="true"><i class="fa-solid fa-calendar-check"></i></span>
            <div>
              <span class="yc-eyebrow yc-eyebrow--compact">1 YEAR CERAMIC CONSULTATION</span>
              <h3>Book Your Paint Assessment</h3>
            </div>
          </div>
          <p class="yc-form-intro">Request an outlet-specific quote and studio slot. Our detailing specialist will inspect your paint condition and confirm inclusions.</p>
          @include('partials.one-year-ceramic-booking-form')
        </aside>
      </div>
    </div>
  </section>

  {{-- SECTION 9: SIGNATURE YELLOW CONVERSION BANNER --}}
  <section class="yc-yellow-cta" aria-labelledby="yc-book-banner-title">
    <div class="container">
      <div class="yc-yellow-cta__box">
        <div>
          <span class="yc-yellow-cta__tag"><i class="fa-solid fa-calendar-day" aria-hidden="true"></i> GET YOUR PAINT INSPECTED</span>
          <h2 id="yc-book-banner-title">Book Your 1 Year Ceramic Coating Today</h2>
          <p>Give your car’s paint a fresh, protected finish that’s easier to live with every day. Visit your nearest Exppress Car Wash outlet to get your paint inspected and book your 1 year ceramic coating.</p>
        </div>
        <div class="yc-yellow-cta__action">
          <a class="ecw-btn yc-btn-dark" href="{{ route('outlets.index') }}">
            <span class="ecw-btn__label">Locate Your Nearest Outlet</span>
            <span class="ecw-btn__arrow" aria-hidden="true">&#8594;</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  {{-- SECTION 10: FRANCHISE EXPANSION BANNER --}}
  <section class="yc-section yc-section--dark yc-franchise-band" aria-labelledby="yc-franchise-title">
    <div class="container">
      <div class="yc-franchise-box">
        <div class="yc-franchise-copy">
          <span class="yc-eyebrow yc-eyebrow--yellow">BUSINESS EXPANSION INVITATION</span>
          <h2 id="yc-franchise-title">Interested in Offering Ceramic Coating Franchise Services?</h2>
          <p>
            Ceramic coating is an important premium service within professional car detailing and forms part of the wider Exppress Car Wash service model. Franchise partners can access support for car washing, detailing, polishing, ceramic coating and other professional car-care services through an established operational system. If you are exploring a Car Wash Franchise or Ceramic Coating Franchise opportunity, learn more about current investment, space requirements, training and operational support.
          </p>
        </div>
        <div class="yc-franchise-action">
          <a class="thm-btn ecw-btn yc-btn-light-hover" href="{{ route('franchise.page') }}">
            <span class="ecw-btn__label">Explore Car Wash Franchise</span>
            <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
          </a>
          <small>Backed by Manmachine Group</small>
        </div>
      </div>
    </div>
  </section>

  {{-- MOBILE STICKY DUAL-ACTION BOTTOM BAR (Matches Mobile Screen) --}}
  <nav class="yc-mobile-bar" aria-label="Quick booking actions">
    <a class="yc-mobile-bar__dark" href="{{ route('outlets.index') }}">
      <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
      <span>Locate Studio</span>
    </a>
    <a class="yc-mobile-bar__yellow" href="#booking-inquiry">
      <i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
      <span>Book Coating</span>
    </a>
  </nav>

</main>
@endsection

@push('scripts')
<script>
(function () {
  // 1. Before / After Paint Correction Comparison Slider
  var slider = document.getElementById('ycComparisonSlider');
  var layer = document.getElementById('ycBeforeLayer');
  var handle = document.getElementById('ycSliderHandle');
  var viewer = document.getElementById('ycComparisonViewer');
  var beforeImg = document.getElementById('ycBeforeImg');

  if (slider && layer && handle && viewer && beforeImg) {
    function syncBeforeWidth() {
      beforeImg.style.width = viewer.offsetWidth + 'px';
    }
    function updateSlider(val) {
      layer.style.width = val + '%';
      handle.style.left = val + '%';
      slider.setAttribute('aria-valuenow', val);
    }
    slider.addEventListener('input', function (e) {
      updateSlider(e.target.value);
    });
    window.addEventListener('resize', syncBeforeWidth);
    window.addEventListener('load', syncBeforeWidth);
    syncBeforeWidth();
  }

  // 2. Exclusive FAQ Accordion
  var faqWrap = document.getElementById('ycFaqAccordion');
  if (faqWrap) {
    var faqItems = faqWrap.querySelectorAll('details.yc-faq-item');
    faqItems.forEach(function (det) {
      det.addEventListener('toggle', function () {
        if (!det.open) return;
        faqItems.forEach(function (other) {
          if (other !== det && other.open) other.open = false;
        });
      });
    });
  }
})();
</script>
@endpush
