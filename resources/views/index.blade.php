@extends('layouts.main')

@section('title', 'Professional Car Wash And Detailing | Exppress Car Wash')
@section('meta_description', 'Book professional car wash and car detailing services across India with Exppress Car Wash. Explore cleaning, polishing, ceramic coating and PPF for your car.')
@section('og_image', 'https://www.exppresscarwash.com/assets/images/resources/about-one-img-1.jpg')
   
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/pages/home.css') }}?v={{ filemtime(public_path('assets/css/pages/home.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/pages/home-about.css') }}?v={{ filemtime(public_path('assets/css/pages/home-about.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/pages/home-process.css') }}?v={{ filemtime(public_path('assets/css/pages/home-process.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/pages/home-services.css') }}?v={{ filemtime(public_path('assets/css/pages/home-services.css')) }}">

<link rel="stylesheet" href="{{ asset('assets/css/pages/home-corporate.css') }}?v={{ filemtime(public_path('assets/css/pages/home-corporate.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/pages/home-why.css') }}?v={{ filemtime(public_path('assets/css/pages/home-why.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/pages/home-faq.css') }}?v={{ filemtime(public_path('assets/css/pages/home-faq.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/pages/home-ux.css') }}?v={{ filemtime(public_path('assets/css/pages/home-ux.css')) }}">
@endpush
@push('scripts')
<script src="{{ asset('assets/js/pages/home-corporate.js') }}" defer></script>
<script src="{{ asset('assets/js/pages/home-locator.js') }}?v={{ filemtime(public_path('assets/js/pages/home-locator.js')) }}" defer></script>
<script src="{{ asset('assets/js/pages/home-about.js') }}?v={{ filemtime(public_path('assets/js/pages/home-about.js')) }}" defer></script>
@endpush
@section('content')
<!-- Banner One Start -->
<section class="banner-one ecw-hero-banner" aria-labelledby="hero-title" style="position: relative; z-index: 1;">
  <!-- Background Panels -->
  <div class="background-panel yellow-panel" aria-hidden="true"></div>
  <div class="background-panel dark-panel" aria-hidden="true"></div>

  <h1 id="hero-title" class="ecw-hero-title">Excellence<br><span>in Every </span><strong>Detail</strong></h1>

  <div class="wash" aria-hidden="true"><em>Every</em><span>W</span><span>A</span><span>S</span><span>H</span></div>

  <div class="vehicle hero-vehicle">
    <img class="hero-car" src="{{ asset('assets/images/resources/Opposing Headlight and Taillight Beams113.png') }}" alt="Yellow sports car" fetchpriority="high">
    <img class="lights hero-lights" src="{{ asset('assets/images/resources/Opposing Headlight and Taillight Beams223.png') }}" alt="" aria-hidden="true">
  </div>

  <div class="halo" aria-hidden="true"></div>

  <div class="crew">
    <img src="{{ asset('assets/images/resources/banner-one-designer-ecw.png') }}"
      alt="Three Exppress Car Wash professionals with polishing and detailing equipment" fetchpriority="high"
      width="1065" height="474">
  </div>

  <div class="service-carousel" aria-label="Explore car care services" aria-roledescription="carousel" hidden>
    <div class="service-cards">
      <a class="service-card" href="{{ url('/programs') }}" aria-label="Car Wash / Foam Wash">
        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&amp;fit=crop&amp;w=700&amp;q=85"
          alt="" decoding="async"
          onerror="this.onerror=null;this.src='{{ asset('assets/images/resources/Opposing Headlight and Taillight Beams113.png') }}'">
        <strong>Car Wash / Foam Wash</strong>
      </a>
      <a class="service-card" href="{{ url('/car-detailing') }}" aria-label="Car Detailing">
        <img src="https://images.unsplash.com/photo-1507136566006-cfc505b114fc?auto=format&amp;fit=crop&amp;w=700&amp;q=85"
          alt="" decoding="async"
          onerror="this.onerror=null;this.src='{{ asset('assets/images/resources/Opposing Headlight and Taillight Beams113.png') }}'">
        <strong>Car Detailing</strong>
      </a>
      <a class="service-card" href="{{ url('/ceramic-coating') }}" aria-label="Ceramic Coating">
        <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&amp;fit=crop&amp;w=700&amp;q=85"
          alt="" decoding="async"
          onerror="this.onerror=null;this.src='{{ asset('assets/images/resources/Opposing Headlight and Taillight Beams113.png') }}'">
        <strong>Ceramic Coating</strong>
      </a>
      <a class="service-card" href="{{ url('/paint-protection-film') }}" aria-label="Paint Protection Film">
        <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&amp;fit=crop&amp;w=700&amp;q=85"
          alt="" decoding="async"
          onerror="this.onerror=null;this.src='{{ asset('assets/images/resources/Opposing Headlight and Taillight Beams113.png') }}'">
        <strong>Paint Protection Film</strong>
      </a>
      <a class="service-card" href="{{ url('/programs') }}" aria-label="Premium Wash & Dry Clean">
        <img src="https://images.unsplash.com/photo-1493238792000-8113da705763?auto=format&amp;fit=crop&amp;w=700&amp;q=85"
          alt="" decoding="async"
          onerror="this.onerror=null;this.src='{{ asset('assets/images/resources/Opposing Headlight and Taillight Beams113.png') }}'">
        <strong>Premium Wash &amp; Dry Clean</strong>
      </a>
    </div>
  </div>
</section>
<!--Banner One End -->

<!--Sliding Text Two Start-->
<section class="sliding-text sliding-text-two">
  <div class="sliding-text__inner">
    <ul class="sliding-text__list marquee_mode-1 list-unstyled">
      <li>
        <div class="icon">
          <span class="icon-brake-disc"></span>
        </div>
      </li>
      <li>
        <p>Professional Car Wash</p>
      </li>
      <li>
        <div class="icon">
          <span class="icon-broken-car"></span>
        </div>
      </li>
      <li>
        <p>Car Detailing</p>
      </li>
      <li>
        <div class="icon">
          <span class="icon-wheel-2"></span>
        </div>
      </li>
      <li>
        <p>Ceramic Coating</p>
      </li>
      <li>
        <div class="icon">
          <span class="icon-chassis"></span>
        </div>
      </li>
      <li>
        <p>Paint Protection Film</p>
      </li>
    </ul>
  </div>
</section>
<!--Sliding Text Two End-->



    <!--About One Start -->
<section aria-labelledby="home-about-title" class="about-one home-about" id="home-about">
<div class="container">
<div class="hab-grid">
<div class="hab-copy">
<span class="hab-eyebrow">Backed by Manmachine Group</span>
<h2 class="hab-title" id="home-about-title">Professional Car Wash &amp; <br/>Car Detailing Services<br/><span class="hab-highlight">Across India</span></h2>
<p class="hab-description">Your car works hard every single day. Dust, traffic grime, monsoon slush and harsh sunlight continuously affect its exterior and interior. Exppress Car Wash answers that with a professional car wash service, delivered through trained teams at 220+ outlets across 20+ states in India.</p>
<p class="hab-lead">No guesswork. No roadside bucket wash. Only a defined cleaning process, professional equipment, purpose-specific car-care products and a finish you can see.</p>
<p class="hab-description">Since beginning its journey in 2011, Exppress Car Wash has focused on one simple promise: provide convenient, process-led car care that helps customers keep their vehicles cleaner, fresher and better maintained.</p>
<p class="hab-description">A standard Exppress wash can usually be completed in around 20 minutes, while advanced services such as detailing, polishing, ceramic coating and paint protection film are performed through dedicated multi-stage processes.</p>

<div class="hab-actions mt-3">
<a class="thm-btn ecw-btn" href="{{ route('booking.create') }}"><span class="ecw-btn__label">Book a Car Wash</span><span aria-hidden="true" class="ecw-btn__arrow">↗</span></a>
<a class="thm-btn hab-secondary ecw-btn" href="{{ route('contact') }}"><span class="ecw-btn__label">Ask About Your Nearest Outlet</span><span aria-hidden="true" class="ecw-btn__arrow">↗</span></a>
</div>
</div>
<div class="hab-visual">
<div class="hab-media-frame">
<div class="tvc-wrapper" id="tvcWrapper">
<div class="tvc-thumbnail" id="tvcThumbnail">
<div class="tvc-left"><img alt="Exppress Car Wash detailing studio with vehicles at the entrance" class="tvc-car-img" decoding="async" height="458" loading="lazy" src="{{ asset('assets/images/resources/about-one-img-1.jpg') }}" width="630"/></div>
<button aria-controls="testimonialVideo" aria-label="Play the Exppress Car Wash studio video" class="tvc-play-btn" type="button"><svg aria-hidden="true" fill="currentColor" focusable="false" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg></button>
</div>
<video aria-label="Exppress Car Wash studio video" class="about-one__video-player tvc-video" controls="" height="458" id="testimonialVideo" playsinline="" preload="none" style="display:none;" tabindex="0" width="630">
<source data-src="{{ asset('assets/video/finalreveal.mp4') }}" type="video/mp4"/>
</video>
</div>
</div>
<a class="hab-video-fallback" href="{{ asset('assets/video/finalreveal.mp4') }}">Open studio video</a>
<p aria-live="polite" class="hab-video-status" hidden="" id="aboutVideoStatus" role="status"></p>
</div>
</div>
</div>
</section>
    <!--About One End -->


<!--About Three Start -->
<!--
<section class="about-three" aria-labelledby="about-three-title">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-xl-5 col-lg-5">
        <div class="about-three__left">
          <div class="about-three__img-wrap">
            <div class="about-three__bg-shape-1" aria-hidden="true"></div>
            <div class="about-three__bg-shape-2" aria-hidden="true"></div>
            <div class="about-three__bg-dots" aria-hidden="true"></div>
            <div class="about-three__img"><img src="{{ asset('assets/images/resources/double-image-sectiond2.png') }}" alt="Anil Sethi, Managing Director" loading="lazy" decoding="async"></div>
          </div>
          <div class="about-three__director-left"><div class="about-three__signature" aria-hidden="true">Anil Sethi</div><h5>Anil Sethi</h5><p>Managing Director</p><div class="about-three__director-bar" aria-hidden="true"></div></div>
        </div>
      </div>
      <div class="col-xl-7 col-lg-7">
        <div class="about-three__right">
          <div class="section-title-two text-left sec-title-animation animation-style2">
            <div class="section-title-two__tagline-box"><span class="section-title-two__tagline">About Us</span><div class="section-title-two__tagline-shape-1"></div></div>
            <h2 class="section-title-two__title title-animation" id="about-three-title">Car Care That Follows a Process,<br>Not a Shortcut</h2>
          </div>
          <p class="about-three__text">Anyone can pour water over a bonnet. Professional car care is about understanding how paint, glass, plastics, fabric, leather and other surfaces should be cleaned and maintained. That difference is the reason Exppress Car Wash exists.</p>
          <p class="about-three__text">Studios across the network follow a structured, process-led approach. High-pressure cleaners, steam cleaners, spray extraction units and high-powered vacuums form an important part of the professional setup. Each car wash machine, including equipment from our own brand <a href="https://www.manmachineworks.com/" target="_blank" rel="noopener noreferrer">Manmachine Works</a>, and every detailing tool is operated by trained technicians who understand the correct process and the vehicle surface they are working on.</p>
          <p class="about-three__text">Our teams also work with professional car-care and detailing product lines, including established brands such as <a href="https://detailingessentials.in/" target="_blank" rel="noopener noreferrer">detailingessentials</a>, <a href="https://www.mafraindia.com/" target="_blank" rel="noopener noreferrer">Mafra</a> and <a href="https://www.menzernaindia.com/" target="_blank" rel="noopener noreferrer">Menzerna</a>. Whether you visit an outlet in Noida, Chennai, Patna, Bengaluru or another operational city, the studio follows Exppress service processes and brand standards.</p>
          <div class="about-three__btn-box"><a href="{{ route('about') }}" class="thm-btn ecw-btn"><span class="ecw-btn__label">Get Started</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a></div>
          <div class="about-three__counter"><ul class="list-unstyled about-three__counter-list">
            <li><div class="about-three__counter-single"><div class="about-three__counter-count-box"><span class="odometer" data-count="220">00</span><span>+</span></div><p class="about-three__counter-text">Operational Outlets</p></div></li>
            <li><div class="about-three__counter-single"><div class="about-three__counter-count-box"><span class="odometer" data-count="20">00</span><span>+</span></div><p class="about-three__counter-text">States Across India</p></div></li>
            <li><div class="about-three__counter-single"><div class="about-three__counter-count-box"><span class="odometer" data-count="2011">00</span></div><p class="about-three__counter-text">Established</p></div></li>
          </ul></div>
        </div>
      </div>
    </div>
  </div>
</section>
          -->
<!--About Three End -->

<!-- Professional Process Start -->
<section class="home-process" aria-labelledby="home-process-title">
  <div class="hp-layout">
    <figure class="hp-photo hp-photo--team">
      <div class="hp-dots hp-dots--left" aria-hidden="true"></div>
      <div class="hp-team-image"><img src="{{ asset('assets/images/resources/banner-one-designer-ecw.png') }}" alt="Exppress car care team with professional detailing tools" width="1065" height="474" loading="lazy" decoding="async"></div>
      <div class="hp-chevrons hp-chevrons--left" aria-hidden="true"><i></i><i></i><i></i></div>
    </figure>
    <div class="hp-copy">
      <div class="hp-eyebrow">Professional Process</div>
      <h2 id="home-process-title">Car Care That Follows a Process, &nbsp;<span class="hp-highlight">Not a Shortcut</span></h2>
      <p class="hp-lead">Anyone can pour water over a bonnet. Professional car care is about understanding how paint, glass, plastics, fabric, leather and other surfaces should be cleaned and maintained.</p>
      <p>That difference is the reason Exppress Car Wash exists. Studios across the network follow a structured, process-led approach using high-pressure cleaners, steam cleaners, spray extraction units and high-powered vacuums. Each machine, including equipment from <a href="https://www.manmachineworks.com/" target="_blank" rel="noopener noreferrer">Manmachine Works</a>, and every detailing tool is operated by trained technicians.</p>
      <p>Our teams also work with professional product lines including <a href="https://detailingessentials.in/" target="_blank" rel="noopener noreferrer">detailingessentials</a>, <a href="https://www.mafraindia.com/" target="_blank" rel="noopener noreferrer">Mafra</a> and <a href="https://www.menzernaindia.com/" target="_blank" rel="noopener noreferrer">Menzerna</a>. The goal is consistent service standards across the network. Whether you visit Noida, Chennai, Patna, Bengaluru or another operational city, the studio follows Exppress processes and brand standards; specific services and availability may vary by outlet.</p>
      <div class="hp-director"><img src="{{ asset('assets/images/resources/double-image-sectiond2.png') }}" alt="" width="72" height="72" loading="lazy"><div><span>Managing Director</span><strong>Anil Sethi</strong></div></div>
    </div>
    <figure class="hp-photo hp-photo--studio">
      <div class="hp-dots hp-dots--right" aria-hidden="true"></div>
      <img class="hp-studio-image" src="{{ asset('assets/images/cleaning-process/polishing.webp') }}" alt="Machine polishing a car with professional detailing equipment" width="400" height="267" loading="lazy" decoding="async">
      <span class="hp-photo-tag">Process-led care</span>
      <figcaption><strong>Equipped Studios</strong><span>Professional tools for consistent results</span></figcaption>
      <div class="hp-chevrons hp-chevrons--right" aria-hidden="true"><i></i><i></i><i></i></div>
    </figure>
  </div>
</section>
<!-- Professional Process End -->


  <section class="services-two services-five home-services" aria-labelledby="home-services-title">
    <div class="container">
      <header class="hs-heading wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1000ms">
        <div class="hs-eyebrow">What We Do</div>
        <h2 id="home-services-title">Complete Car Care <span class="hs-title-highlight">Under One Roof</span></h2>
      </header>
      <div class="hs-grid">
        <div class="hs-column">
          <article class="hs-card wow fadeInLeft" data-wow-delay="150ms" data-wow-duration="1000ms">
            <span class="hs-icon"><i class="fas fa-car" aria-hidden="true"></i></span>
            <div><h3><a href="{{ url('/cleaning-process') }}">Car Wash &amp; Cleaning</a></h3><p>Regular professional cleaning for everyday dirt, traffic grime and routine vehicle maintenance.</p></div>
          </article>
          <article class="hs-card wow fadeInLeft" data-wow-delay="300ms" data-wow-duration="1000ms">
            <span class="hs-icon"><i class="fas fa-spray-can" aria-hidden="true"></i></span>
            <div><h3><a href="{{ url('/car-detailing') }}">Car Detailing</a></h3><p>In-depth cleaning and restoration for exterior and interior vehicle surfaces.</p></div>
          </article>
        </div>
        <div class="hs-car" aria-hidden="true"><img src="{{ asset('assets/images/resources/car-22.png') }}" alt="" width="1920" height="1200" loading="lazy" decoding="async"><img class="hs-headlights" src="{{ asset('assets/images/resources/car-light.png') }}" alt="" width="1438" height="410" loading="lazy" decoding="async"></div>
        <div class="hs-column">
          <article class="hs-card wow fadeInRight" data-wow-delay="150ms" data-wow-duration="1000ms">
            <span class="hs-icon"><i class="fas fa-magic" aria-hidden="true"></i></span>
            <div><h3><a href="{{ url('/car-polishing') }}">Car Polishing</a></h3><p>Machine polishing designed to improve gloss, clarity and minor surface imperfections.</p></div>
          </article>
          <article class="hs-card wow fadeInRight" data-wow-delay="300ms" data-wow-duration="1000ms">
            <span class="hs-icon"><i class="fas fa-shield-alt" aria-hidden="true"></i></span>
            <div><h3><a href="{{ url('/ceramic-coating') }}">Ceramic Coating</a></h3><p>Professional protection packages available with 1-year, 2-year and 5-year options.</p></div>
          </article>
        </div>
      </div>
    </div>
  </section>



      <!--Service Gallery Start -->
<section class="ecw-care-section" aria-labelledby="service-gallery-title">
  <div class="container">
    <div class="ecw-care-header">
      <div class="ecw-care-header__copy">
        <div class="ecw-care-accent-bar" aria-hidden="true"></div>
        <h2 class="ecw-care-title" id="service-gallery-title">Explore Our <span class="ecw-care-title-highlight">Car Care Services</span></h2>
        <p class="ecw-care-lead">Cars age differently. A city hatchback that runs 40 kilometres a day needs something different from a weekend SUV.</p>
        <p class="ecw-care-lead">That is why our services are built around different levels of vehicle care, allowing you to choose according to the condition, usage and protection requirements of your car.</p>
      </div>
      <div class="ecw-care-header__action">
        <a href="{{ url('/programs') }}" class="ecw-care-cta ecw-btn"><span class="ecw-btn__label">Explore All Car Care Services</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
      </div>
    </div>

    @php
      $homeServiceCards = [
        [
          'title' => 'Car Wash and Cleaning',
          'image' => 'service-1.webp',
          'width' => 480, 'height' => 572,
          'url'   => url('/cleaning-process'),
          'alt'   => 'Professional vehicle washing and cleaning',
          'tagline' => 'The regular reset your car deserves.',
          'paragraphs' => [
            'A professional car wash service helps remove everyday dust, road grime, dirt and surface contamination from the vehicle exterior while keeping the interior cleaner and fresher.',
            'Regular washing can also make long-term vehicle maintenance easier compared with waiting until heavy dirt has accumulated.',
          ],
          'ideal_for' => 'Regular vehicle maintenance, everyday cars and routine cleaning.',
          'cta_label' => 'Explore Service',
        ],
        [
          'title' => 'Car Detailing',
          'image' => 'service-2.jpg',
          'width' => 480, 'height' => 572,
          'url'   => url('/car-detailing'),
          'alt'   => 'Detailed care for vehicle surfaces',
          'tagline' => null,
          'paragraphs' => [
            'More in-depth, more concentrated clean and restoration of your car\'s interior and exterior.',
            'Professional car detailing involves more than just a wash; it includes aspects like paint detailing, trims, interior surfaces, upholstery, wheels, and hard-to-reach areas. It is particularly useful when a vehicle needs more than routine cleaning.',
          ],
          'ideal_for' => 'Deep cleaning, vehicle refresh, pre-sale preparation and periodic maintenance.',
          'cta_label' => 'Explore Service',
        ],
        [
          'title' => 'Car Polishing',
          'image' => 'service-3.jpg',
          'width' => 480, 'height' => 572,
          'url'   => url('/car-polishing'),
          'alt'   => 'Professional car paint polishing',
          'tagline' => null,
          'paragraphs' => [
            'Paint can become hazy over the time due to swirl marks, light scratches, oxidation and environmental exposure.',
            'Professional car polishing is the process of using machine polishing and appropriate compounds to assist in minimizing minor paint flaws while providing a shine, clarity and depth. If the damage is more severe, such as deeper scratches or paint damage, further correction or repair may be necessary.',
          ],
          'ideal_for' => 'Dull paint, light swirl marks, reduced gloss and paint enhancement.',
          'cta_label' => 'Explore Service',
        ],
        [
          'title' => 'Ceramic Coating',
          'image' => 'service-4.jpg',
          'width' => 480, 'height' => 572,
          'url'   => url('/ceramic-coating'),
          'alt'   => 'Ceramic coating and paint care',
          'tagline' => null,
          'paragraphs' => [
            'Ceramic coating is an additional layer that is applied to the paint on a vehicle to help improve the water behaviour, maintenance and gloss.',
            'Exppress Car Wash has 1 year, 2 year and 5 year ceramic coating options that enable customers to decide on the protection they need based on their usage and maintenance. Even if a vehicle is treated with a ceramic coating, it should be washed regularly, but proper maintenance can help to keep the coating cleaner and more manageable.',
          ],
          'ideal_for' => 'Paint protection, enhanced gloss and easier ongoing maintenance.',
          'cta_label' => 'Explore Service',
        ],
        [
          'title' => 'Paint Protection Film',
          'image' => 'service-5.jpg',
          'width' => 480, 'height' => 572,
          'url'   => url('/paint-protection-film'),
          'alt'   => 'Paint protection film service',
          'tagline' => null,
          'paragraphs' => [
            'Paint Protection Film (PPF) is a transparent protective film designed to help protect vehicle paint against stone chips, light scratches and everyday road impact.',
            'Quality TPU films also include self-healing characteristics for certain minor surface marks when exposed to suitable heat. PPF is especially useful for high-impact areas such as bumpers, bonnet sections, mirrors, doors and other exposed painted panels.',
          ],
          'ideal_for' => 'New vehicles, premium cars and owners looking for additional physical paint protection.',
          'cta_label' => 'Explore Service',
        ],
        [
          'title' => 'Car Care Treatments',
          'image' => 'service-6.jpg',
          'width' => 480, 'height' => 572,
          'url'   => route('booking.create'),
          'alt'   => 'Specialist vehicle care treatments',
          'tagline' => null,
          'paragraphs' => [
            'Depending on outlet availability, Exppress Car Wash also provides specialist services such as:',
          ],
          'list' => [
            'Glass treatment',
            'Engine coating and cleaning',
            'AC treatment',
            'Alloy wheel protection',
            'Headlight restoration',
            'Underbody treatment',
            'Leather cleaning and conditioning',
            'Interior fabric treatment',
            'Exterior protection treatments',
          ],
          'ideal_for' => null,
          'cta_label' => 'Explore Service',
        ],
      ];
    @endphp

    <div class="ecw-care-grid">
      @foreach ($homeServiceCards as $service)
        <x-ui.notched-service-card :service="$service" :number="$loop->iteration" />
      @endforeach
    </div>
  </div>
</section>
<!--Service Gallery End -->

<!--Searching for a Car Wash Near Me Start -->
<section class="ecw-locator-section" aria-labelledby="ecw-locator-title">
  <div class="container">
    <header class="ecw-locator-header wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1000ms">
      <span class="ecw-locator-eyebrow">FIND A CAR WASH NEAR YOU</span>
      <h2 class="ecw-locator-title" id="ecw-locator-title">Searching for a<br><span class="ecw-locator-title-highlight">Car Wash Near Me?</span></h2>
      <p class="ecw-locator-lead">Locate, visit and experience professional car care at your nearest Exppress Car Wash studio.</p>
    </header>
    <div class="ecw-locator-grid">
      <article class="ecw-locator-card wow fadeInUp" data-wow-delay="150ms" data-wow-duration="1000ms">
        <div class="ecw-locator-card-top">
          <span class="ecw-locator-number">01</span><span class="ecw-locator-rule" aria-hidden="true"></span>
          <span class="ecw-locator-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span>
        </div>
        <h3>Find Your Nearest<br>Exppress Outlet</h3>
        <p>Discover Exppress Car Wash studios in your city and nearby locations. Get address, contact details and directions in just a few clicks.</p>
        <a href="{{ route('contact') }}" class="ecw-locator-link ecw-btn"><span class="ecw-btn__label">Locate Nearest Outlet</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
      </article>
      <article class="ecw-locator-card wow fadeInUp" data-wow-delay="250ms" data-wow-duration="1000ms">
        <div class="ecw-locator-card-top">
          <span class="ecw-locator-number">02</span><span class="ecw-locator-rule" aria-hidden="true"></span>
          <span class="ecw-locator-icon"><i class="fas fa-store" aria-hidden="true"></i></span>
        </div>
        <h3>Have a Commercial Property?</h3>
        <p>Own a suitable commercial space? Partner with Exppress Car Wash and set up a professional car care studio in your area. We provide end-to-end support, from evaluation to launch.</p>
        <ul class="ecw-locator-benefits">
          <li><i class="fas fa-check" aria-hidden="true"></i> Site Evaluation</li>
          <li><i class="fas fa-check" aria-hidden="true"></i> Equipment &amp; Training</li>
          <li><i class="fas fa-check" aria-hidden="true"></i> Setup Guidance</li>
          <li><i class="fas fa-check" aria-hidden="true"></i> Operational Support</li>
        </ul>
        <a href="{{ url('/propertyonrent') }}" class="ecw-locator-link ecw-btn"><span class="ecw-btn__label">Submit Your Property</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
      </article>
      <article class="ecw-locator-card ecw-locator-card--yellow wow fadeInUp" data-wow-delay="350ms" data-wow-duration="1000ms">
        <div class="ecw-locator-card-top">
          <span class="ecw-locator-number">03</span><span class="ecw-locator-rule" aria-hidden="true"></span>
          <span class="ecw-locator-icon"><i class="fas fa-car" aria-hidden="true"></i></span>
        </div>
        <span class="ecw-locator-badge">VISIT OUR <span>FLAGSHIP STUDIO</span></span>
        <h3>Visit an Exppress<br>Car Wash Studio</h3>
        <p>Experience our advanced car wash and detailing facility, modern equipment and process-driven service at a nearby Exppress Car Wash studio.</p>
        <div class="ecw-locator-facts">
          <div class="ecw-locator-fact"><i class="far fa-clock" aria-hidden="true"></i><span>Average Time<br><strong>20&ndash;30 Minutes</strong></span></div>
          <div class="ecw-locator-fact"><i class="far fa-star" aria-hidden="true"></i><span><strong>Professional<br>Car Care Services</strong></span></div>
        </div>
        <a href="{{ url('/booking') }}" class="ecw-locator-link ecw-btn ecw-btn--dark"><span class="ecw-btn__label">Book a Service Now</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
      </article>
    </div>
  </div>
</section>
<!--Searching for a Car Wash Near Me End -->


      <!--Why Choose One Start-->
<section class="home-why" aria-labelledby="home-why-title">
  <div class="hw-container">
    <header class="hw-heading wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1000ms"><span class="hw-eyebrow">Why Choose Us</span><h2 id="home-why-title">Professional Car Wash &amp;<br><span class="hw-title-highlight">Detailing Across India</span></h2></header>
    <div class="hw-grid">
      <aside class="hw-network wow fadeInLeft" data-wow-delay="150ms" data-wow-duration="1000ms" aria-label="Our service network">
        <p class="hw-network-label">Professional Car-Care Network Across India</p>
        <div class="hw-avatars" aria-hidden="true">
          @foreach (['m4.jpg','w4.jpg','w5.jpg','m7.jpg'] as $avatar)<img src="{{ asset('assets/images/testimonial/' . $avatar) }}" alt="" width="36" height="36" loading="lazy" decoding="async">@endforeach
        </div>
        <p class="hw-network-states">Outlets Across<br><strong>20+ States</strong></p>
        <strong class="hw-network-count">220<span>+</span></strong><span class="hw-network-caption">Outlet Network</span>
      </aside>
      <div class="hw-media-column">
        <div class="hw-media">
          <div class="hw-poster" id="wcThumb"><img src="{{ asset('assets/n_img/customer-testimonial-thumbnails-1.webp') }}" alt="Exppress Car Wash customer testimonial video thumbnail" width="1280" height="720" loading="lazy" decoding="async"><button class="hw-play" type="button" onclick="playWcVideo()" aria-label="Play the Exppress Car Wash video" aria-controls="wcVideo"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></button></div>
          <video class="hw-video" id="wcVideo" controls playsinline preload="none" width="1280" height="720" tabindex="0" aria-label="Exppress Car Wash video" style="display:none;"><source data-src="{{ asset('assets/n_img/FranchiseBenefitsvideo1.mp4') }}" type="video/mp4"></video>
        </div>
        <p id="hw-video-status" class="hw-video-status" role="status" aria-live="polite" hidden></p>
        <noscript><a href="{{ asset('assets/n_img/FranchiseBenefitsvideo1.mp4') }}">Watch the Exppress Car Wash video</a></noscript>
      </div>
      <ol class="hw-benefits">
        <li class="wow fadeInRight" data-wow-delay="150ms" data-wow-duration="1000ms"><h3>220+ Outlet Network</h3><p>Professional car wash and car detailing access across more than 20 states in India.</p></li>
        <li class="wow fadeInRight" data-wow-delay="250ms" data-wow-duration="1000ms"><h3>Professional Processes &amp; Equipment</h3><p>Trained teams use defined methods, professional tools and products suited to each vehicle surface.</p></li>
        <li class="wow fadeInRight" data-wow-delay="350ms" data-wow-duration="1000ms"><h3>Backed by Manmachine Group</h3><p>Supported by Manmachine Group, a professional cleaning and equipment organisation established in 1987.</p></li>
      </ol>
    </div>
  </div>
</section>
<!--Why Choose One End-->
      
<!--Services One Start-->
      <section class="services-one">
        <div class="services-one__inner">
          <div class="container">
            <div
              class="section-title text-center sec-title-animation animation-style1"
            >
              <div class="section-title__tagline-box">
                <span class="section-title__tagline">Why Choose Us</span>
              </div>
              <h2 class="section-title__title title-animation home-owners-title">
                Why Car Owners Choose<br>
                <span class="home-owners-highlight">Exppress Car Wash</span>
              </h2>
            </div>
            <div class="row">
              <!--Services One Single Start-->
              <div
                class="col-xl-4 col-lg-4 col-md-6 wow fadeInLeft"
                data-wow-delay="100ms"
              >
                <div class="services-one__single">
                  <div class="services-one__icon">
                    <span class="icon-broken-car"></span>
                    <div class="services-one__icon-shape-1"></div>
                    <div class="services-one__icon-shape-2"></div>
                  </div>
                  <h3 class="services-one__title">
                    <a href="/cleaning-process">Around 20-Minute Standard Wash</a>
                  </h3>
                  <p class="services-one__text">
                    A standard Exppress wash can usually be completed in roughly 20 minutes, making professional car cleaning easier to fit into a busy schedule.
                  </p>
                  <div class="services-one__single-shape-1"></div>
                  <div class="services-one__single-shape-2"></div>
                </div>
              </div>
              <!--Services One Single End-->
              <!--Services One Single Start-->
              <div
                class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp"
                data-wow-delay="200ms"
              >
                <div class="services-one__single">
                  <div class="services-one__icon">
                    <span class="icon-brake-disc"></span>
                    <div class="services-one__icon-shape-1"></div>
                    <div class="services-one__icon-shape-2"></div>
                  </div>
                  <h3 class="services-one__title">
                    <a href="/car-detailing">Trained Technicians</a>
                  </h3>
                  <p class="services-one__text">
                    Our teams are trained to work with professional cleaning equipment, detailing tools and products designed for automotive surfaces.
                  </p>
                  <div class="services-one__single-shape-1"></div>
                  <div class="services-one__single-shape-2"></div>
                </div>
              </div>
              <!--Services One Single End-->
              <!--Services One Single Start-->
              <div
                class="col-xl-4 col-lg-4 col-md-6 wow fadeInRight"
                data-wow-delay="300ms"
              >
                <div class="services-one__single">
                  <div class="services-one__icon">
                    <span class="icon-chassis"></span>
                    <div class="services-one__icon-shape-1"></div>
                    <div class="services-one__icon-shape-2"></div>
                  </div>
                  <h3 class="services-one__title">
                    <a href="/cleaning-process">Process-Led Car Care</a>
                  </h3>
                  <p class="services-one__text">
                    Professional equipment, controlled cleaning processes and purpose-specific products help provide a more structured approach than unorganised roadside washing.
                  </p>
                  <div class="services-one__single-shape-1"></div>
                  <div class="services-one__single-shape-2"></div>
                </div>
              </div>
              <!--Services One Single End-->
              <!--Services One Single Start-->
              <div
                class="col-xl-4 col-lg-4 col-md-6 wow fadeInLeft"
                data-wow-delay="400ms"
              >
                <div class="services-one__single">
                  <div class="services-one__icon">
                    <span class="icon-wheel-2"></span>
                    <div class="services-one__icon-shape-1"></div>
                    <div class="services-one__icon-shape-2"></div>
                  </div>
                  <h3 class="services-one__title">
                    <a href="/ceramic-coating">Professional Car-Care Products</a>
                  </h3>
                  <p class="services-one__text">
                    Exppress services use professional-grade cleaning, polishing, protection and detailing products selected according to the surface and treatment being performed.
                  </p>
                  <div class="services-one__single-shape-1"></div>
                  <div class="services-one__single-shape-2"></div>
                </div>
              </div>
              <!--Services One Single End-->
              <!--Services One Single Start-->
              <div
                class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp"
                data-wow-delay="500ms"
              >
                <div class="services-one__single">
                  <div class="services-one__icon">
                    <span class="fas fa-map-marked-alt"></span>
                    <div class="services-one__icon-shape-1"></div>
                    <div class="services-one__icon-shape-2"></div>
                  </div>
                  <h3 class="services-one__title">
                    <a href="/locateouroutlets">220+ Outlet Network</a>
                  </h3>
                  <p class="services-one__text">
                    With 220+ outlets across 20+ states, Exppress Car Wash has developed a broad presence across the Indian professional car-care market.
                  </p>
                  <div class="services-one__single-shape-1"></div>
                  <div class="services-one__single-shape-2"></div>
                </div>
              </div>
              <!--Services One Single End-->
              <!--Services One Single Start-->
              <div
                class="col-xl-4 col-lg-4 col-md-6 wow fadeInRight"
                data-wow-delay="600ms"
              >
                <div class="services-one__single">
                  <div class="services-one__icon">
                    <span class="fas fa-award"></span>
                    <div class="services-one__icon-shape-1"></div>
                    <div class="services-one__icon-shape-2"></div>
                  </div>
                  <h3 class="services-one__title">
                    <a href="/about-manmachine">Backed by Manmachine Group</a>
                  </h3>
                  <p class="services-one__text">
                    Exppress Car Wash is backed by Manmachine Group, established in 1987, bringing decades of experience in professional cleaning equipment, automotive care systems and detailing solutions.
                  </p>
                  <div class="services-one__single-shape-1"></div>
                  <div class="services-one__single-shape-2"></div>
                </div>
              </div>
              <!--Services One Single End-->
            </div>

          </div>
        </div>
      </section>
      <!--Services One End -->


      <!--Franchise Opportunity Start-->
      <section class="ecw-franchise-section" aria-labelledby="franchise-opportunity-title">
        <div class="container">
          <div class="ecw-fbo-hero">
            <div class="ecw-fbo-left wow fadeInLeft" data-wow-delay="100ms" data-wow-duration="1000ms">
              <div class="ecw-fbo-eyebrow">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 15 105 60" fill="none" aria-hidden="true">
                  <path d="M78.4937 61.3448L78.4936 47.7922C78.4936 47.1684 77.9879 46.6627 77.3642 46.6629L72.8468 46.6629C72.5472 46.6627 72.2599 46.7818 72.0482 46.9936C71.8364 47.2054 71.7173 47.4927 71.7174 47.7922L71.7174 61.3449C71.7174 61.6567 71.8438 61.9392 72.0482 62.1436C72.2525 62.3479 72.5349 62.4744 72.8468 62.4743H77.3642C77.6638 62.4744 77.951 62.3554 78.1628 62.1436C78.3746 61.9318 78.4936 61.6444 78.4937 61.3448ZM73.976 48.9215L76.2349 48.9216L76.235 51.1804H73.976L73.976 48.9215ZM73.976 53.4391L76.235 53.4391L76.235 55.698L73.976 55.698L73.976 53.4391ZM73.976 60.2155L73.976 57.9565L76.235 57.9565V60.2155L73.976 60.2155Z" fill="#f4c414" />
                  <path d="M99.6653 61.7718C99.8075 61.4235 99.7669 61.0273 99.5571 60.7151C99.3474 60.4026 98.9959 60.2155 98.6197 60.2154L82.9658 60.2154L82.9658 48.9216L98.6586 48.9216C99.0337 48.9216 99.3842 48.7355 99.5943 48.4249C99.8043 48.1142 99.8466 47.7194 99.7069 47.3715C98.2983 43.8631 95.9039 40.869 92.783 38.7128C89.5859 36.504 85.8346 35.3311 81.9315 35.3209C81.9066 35.3209 81.8817 35.3217 81.8568 35.3218C75.7927 35.322 70.114 38.1729 66.4892 43.0468L57.9135 43.0467L47.1869 32.3201L74.4775 32.3201C78.8181 32.32 82.3494 28.7888 82.3494 24.4481C82.3494 20.1074 78.8181 16.5762 74.4775 16.5762L36.265 16.5762C35.9531 16.5761 35.6707 16.7025 35.4663 16.9069C35.2619 17.1112 35.1355 17.3937 35.1356 17.7056L35.1356 26.7405L15.9255 26.7406C12.8117 26.7405 10.2784 29.2738 10.2785 32.3877V38.4906C4.76479 39.0518 0.449405 43.7198 0.449557 49.3834C0.449709 55.4241 5.36426 60.3387 11.4049 60.3388H23.1642C24.5393 66.1618 29.7829 70.5065 36.0282 70.5067C43.161 70.5066 48.9726 64.8199 49.2108 57.7443H57.9134L66.4894 66.0906C70.1235 70.9647 75.8053 73.8152 81.8819 73.8153C85.792 73.8153 89.5515 72.6462 92.7547 70.4348C95.8806 68.2768 98.2712 65.2816 99.6653 61.7718Z" fill="#f4c414" />
                </svg>
                <span>Franchise Opportunity</span>
              </div>

              <h2 class="ecw-fbo-title" id="franchise-opportunity-title">
                Car Wash Franchise<br><span class="ecw-fbo-title-highlight">Business Opportunity</span>
              </h2>

              <div class="ecw-fbo-pills">
                <div class="ecw-fbo-pill-item">
                  <span class="ecw-fbo-pill-icon" aria-hidden="true">
                    <i class="fas fa-map-marker-alt"></i>
                  </span>
                  <span class="ecw-fbo-pill-text">Location<br>Evaluation</span>
                </div>
                <div class="ecw-fbo-pill-item">
                  <span class="ecw-fbo-pill-icon" aria-hidden="true">
                    <i class="fas fa-tools"></i>
                  </span>
                  <span class="ecw-fbo-pill-text">Studio Setup<br>Guidance</span>
                </div>
                <div class="ecw-fbo-pill-item">
                  <span class="ecw-fbo-pill-icon" aria-hidden="true">
                    <i class="fas fa-users-cog"></i>
                  </span>
                  <span class="ecw-fbo-pill-text">Training<br>&amp; Support</span>
                </div>
              </div>

              <p class="ecw-fbo-desc">
                Professional car washing and detailing are increasingly becoming organised service categories in India as vehicle owners look for convenient, process-driven alternatives to traditional cleaning. Exppress Car Wash offers a structured franchise model backed by an established operational network, training, equipment and ongoing support.
              </p>

              <div class="ecw-fbo-metrics">
                <div class="ecw-fbo-metric-row">
                  <span class="ecw-fbo-metric-icon" aria-hidden="true">
                    <i class="fas fa-expand-arrows-alt"></i>
                  </span>
                  <div class="ecw-fbo-metric-body">
                    <div class="ecw-fbo-metric-top">
                      <span class="ecw-fbo-metric-label">Minimum Space From approximately 1,000 sq. ft.</span>
                      <span class="ecw-fbo-metric-badge" id="fboSpaceBadge">1,000 sq. ft.</span>
                    </div>
                    <div class="ecw-fbo-progress-track">
                      <div class="ecw-fbo-progress-fill" id="fboSpaceBar" style="width: 72%;"></div>
                    </div>
                  </div>
                </div>

                <div class="ecw-fbo-metric-row">
                  <span class="ecw-fbo-metric-icon" aria-hidden="true">
                    <i class="fas fa-coins"></i>
                  </span>
                  <div class="ecw-fbo-metric-body">
                    <div class="ecw-fbo-metric-top">
                      <span class="ecw-fbo-metric-label">Investment Starting from approximately ₹15 lakh</span>
                      <span class="ecw-fbo-metric-badge" id="fboInvestBadge">₹15 lakh</span>
                    </div>
                    <div class="ecw-fbo-progress-track">
                      <div class="ecw-fbo-progress-fill" id="fboInvestBar" style="width: 68%;"></div>
                    </div>
                  </div>
                </div>
              </div>

              <a href="{{ url('/franchise') }}" class="ecw-fbo-cta ecw-btn"><span class="ecw-btn__label"><span>Explore the Franchise Model</span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            </div>

            <div class="ecw-fbo-visual">
              <div class="ecw-fbo-stage-wrap">
                <img
                  src="{{ asset('assets/images/resources/franchise-stage-empty.png') }}"
                  alt="Exppress Car Wash Franchise Studio Podium"
                  class="ecw-fbo-stage-bg"
                  loading="lazy"
                  decoding="async"
                />
                <div id="vehicleImages" class="ecw-fbo-car-layer">
                  <img loading="lazy" decoding="async" src="{{ asset('assets/img/car_c_change/NapoliBlack_1360x575.webp') }}" alt="Napoli Black Jeep" class="car-image img-fluid" id="blackCar">
                  <img loading="lazy" decoding="async" src="{{ asset('assets/img/car_c_change/RedRage_1360x575.webp') }}" alt="Red Rage Jeep" class="car-image img-fluid" id="redCar" hidden>
                  <img loading="lazy" decoding="async" src="{{ asset('assets/img/car_c_change/EverestWhite_1360x575.webp') }}" alt="Everest White Jeep" class="car-image img-fluid" id="blueCar" hidden>
                  <img loading="lazy" decoding="async" src="{{ asset('assets/img/car_c_change/DeepGrey_1360x575.webp') }}" alt="Deep Grey Jeep" class="car-image img-fluid" id="greenCar" hidden>
                </div>
              </div>

              <div class="ecw-fbo-controls">
                <form id="colorForm" class="d-flex" aria-label="Select vehicle color">
                  <div class="radio-button">
                    <input type="radio" id="black" name="color" value="black" checked onchange="syncVehicleColor()">
                    <label for="black" id="swatchLabelBlack" style="background-color: #000000;" title="Color 1"></label>
                  </div>
                  <div class="radio-button">
                    <input type="radio" id="red" name="color" value="red" onchange="syncVehicleColor()">
                    <label for="red" id="swatchLabelRed" style="background-color: #c81010;" title="Color 2"></label>
                  </div>
                  <div class="radio-button">
                    <input type="radio" id="blue" name="color" value="blue" onchange="syncVehicleColor()">
                    <label for="blue" id="swatchLabelBlue" style="background-color: #ffffff;" title="Color 3"></label>
                  </div>
                  <div class="radio-button">
                    <input type="radio" id="green" name="color" value="green" onchange="syncVehicleColor()">
                    <label for="green" id="swatchLabelGreen" style="background-color: #808080;" title="Color 4"></label>
                  </div>
                </form>

                <form id="vehicleForm" class="ecw-fbo-select-wrap" onsubmit="return false;">
                  <select id="vehicleSelect" name="vehicle" class="ecw-fbo-select ignore" aria-label="Select a Vehicle" onchange="changeVehicle()">
                    <option value="jeep" selected>Jeep</option>
                    <option value="suv">SUV</option>
                    <option value="sedan">Sedan</option>
                    <option value="minivan">Minivan</option>
                  </select>
                  <i class="fas fa-chevron-down" aria-hidden="true"></i>
                </form>
              </div>
            </div>
          </div>

          
        </div>
      </section>
      <!--Why Choose One / Franchise Opportunity End-->


     <section class="ecw-franchise-section ecw-franchise-details" aria-labelledby="franchise-partnership-title">
        <div class="container">
        <div class="ecw-franchise-cards">
            <!-- Left Panel: What Partnership Includes + Requirements -->
            <div class="ecw-f-panel wow fadeInUp" data-wow-delay="150ms" data-wow-duration="1000ms">
              <div>
                <p class="ecw-f-detail-eyebrow"><i class="fas fa-tools" aria-hidden="true"></i> Built around your business</p>
                <h2 class="ecw-f-detail-title" id="franchise-partnership-title">Your Franchise.<br><span class="ecw-fbo-title-highlight">Our Partnership.</span></h2>
                <p class="ecw-f-detail-intro">Practical support from location evaluation to opening day and ongoing operations.</p>
                <h3 class="ecw-f-detail-subtitle">What the partnership includes</h3>
                <ul class="ecw-f-checklist">
                  <li>Support for location evaluation and feasibility</li>
                  <li>Studio layout and setup guidance</li>
                  <li>Professional car wash and detailing equipment</li>
                  <li>Equipment installation support</li>
                  <li>Technical and operational training</li>
                  <li>Guidance on car washing, detailing, polishing, ceramic coating and PPF processes</li>
                  <li>Access to professional product lines</li>
                  <li>Pre-opening assistance</li>
                  <li>Marketing support</li>
                  <li>CRM and operational systems</li>
                  <li>Ongoing business guidance</li>
                </ul>

                <h3 class="ecw-f-detail-subtitle">Current Basic Requirements</h3>
                <div class="ecw-req-boxes">
                  <div class="ecw-req-item">
                    <strong>Minimum Space</strong>
                    <span>From approximately 1,000 sq. ft.</span>
                  </div>
                  <div class="ecw-req-item">
                    <strong>Investment</strong>
                    <span>Starting from approximately ₹15 lakh, depending on the selected format, location, equipment and services.</span>
                  </div>
                  <div class="ecw-req-item">
                    <strong>Location</strong>
                    <span>Ground-floor commercial spaces with suitable accessibility, vehicle movement and frontage are generally preferred.</span>
                  </div>
                </div>
               </div>
              <div>
                <a href="{{ url('/franchise') }}" class="ecw-care-cta ecw-btn"><span class="ecw-btn__label"><span>Explore the Car Wash Franchise Model</span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
              </div>
            </div>

            <!-- Right Panel: Have a Commercial Property? -->
            <div class="ecw-f-panel ecw-f-property wow fadeInUp" data-wow-delay="280ms" data-wow-duration="1000ms">
              <div>
                <p class="ecw-f-detail-eyebrow"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Property opportunities</p>
                <h3 class="ecw-f-property-title">Have a <span class="ecw-fbo-title-highlight">Commercial Property?</span></h3>
                <figure class="ecw-f-property-visual">
                  <img src="{{ asset('assets/images/resources/about-five-img-1.jpg') }}" alt="Exppress Car Wash detailing studio with two service bays and vehicles at the entrance" width="506" height="471" loading="lazy" decoding="async">
                  <figcaption><i class="fas fa-map-marker-alt" aria-hidden="true"></i> A space for professional car care</figcaption>
                </figure>
                <p class="ecw-f-detail-intro">Suitable property owners can also connect with Exppress Car Wash if they have a commercial space that may be suitable for an outlet.</p>
                <p class="ecw-f-detail-subtitle">Location feasibility depends on factors such as:</p>
                <ul class="ecw-f-checklist">
                  <li>City and catchment area</li>
                  <li>Road connectivity</li>
                  <li>Vehicle accessibility</li>
                  <li>Commercial surroundings</li>
                  <li>Available space</li>
                  <li>Frontage</li>
                  <li>Parking and vehicle movement</li>
                  <li>Local business potential</li>
                </ul>
                <p class="ecw-f-note">The Exppress team can evaluate suitable property submissions according to current expansion requirements.</p>
              </div>
              <div>
                <a href="{{ url('/propertyonrent') }}" class="ecw-care-cta ecw-btn"><span class="ecw-btn__label"><span>Submit Your Property</span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
              </div>
            </div>
          </div>
          </div>
      </section>

      <!--Corporate Videos Start -->
      <section class="home-corporate" aria-labelledby="corporate-videos-title">
        <div class="container">
          <header class="hcv-heading wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1000ms">
            <div class="hcv-eyebrow"><span>Exppress Car Wash</span></div>
            <h2 id="corporate-videos-title">Our <span>Corporate Videos</span></h2>
            <p>Watch our story, business opportunity, and premium coating application in action.</p>
          </header>
          <div class="hcv-grid">
            @foreach ([['Start Your Own Car Wash Business', 1, 3], ['How Exppress Car Wash Was Established', 2, 1], ['How to Apply Opti-Coat', 3, 2]] as $film)
              <button type="button" class="hcv-card" data-hcv-src="{{ asset('assets/video/corporate/video-'.$film[2].'.webm') }}" data-hcv-title="{{ $film[0] }}" aria-label="Play {{ $film[0] }}" aria-haspopup="dialog">
                <img src="{{ asset('assets/images/corporate/video-'.$film[1].'.webp') }}" alt="" loading="lazy" decoding="async">
                <span class="hcv-play" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor" focusable="false" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></span>
                <span class="hcv-caption">{{ $film[0] }}</span>
              </button>
            @endforeach
          </div>
        </div>
      </section>
      <dialog class="hcv-dialog" aria-labelledby="hcv-dialog-title">
        <div class="hcv-dialog-header"><h2 id="hcv-dialog-title">Corporate video</h2><button type="button" class="hcv-close" aria-label="Close video">Close �</button></div>
        <video controls playsinline preload="none" aria-label="Corporate video player"></video>
        <p class="hcv-error" role="status" hidden>Playback could not start. Please use the video controls or <a href="">open the video directly</a>.</p>
      </dialog>
      <!--Corporate Videos End -->
      



      <!--Faq Two Start -->
        <section class="wptb-faq-one pd-top-more" aria-labelledby="home-faq-title">
            <div class="container">
                <!-- FAQ's -->
                <div class="wptb-faq--inner">
                    <div class="row wptb-faq-main-row">
                        <div class="col-lg-7">
                    <div class="wptb-heading hf-intro">
                                <div class="wptb-item--inner">
                                    <p class="h3 ecw-eyebrow">Car care, made clear</p>
                                    <h2 class="wptb-item--titlee" id="home-faq-title">Your Questions.<br><span class="hf-title-highlight">Our Expert Answers.</span></h2>
                                </div>
                                <p class="wptb-item--description">Learn about service times, wash frequency,
                                    detailing, ceramic coating, PPF, outlet availability and the Exppress Car Wash
                                    franchise model.</p>
                    </div>
                            @php
                                // Single source for the visible FAQ and the FAQPage schema.
                                $homeFaqs = collect([
                                    ['How long does an Exppress car wash service take?', 'A typical Exppress wash takes about 20 minutes. Car detailing, machine polishing, ceramic coating and paint protection film are more advanced services that take more time to perform due to the multiple preparation and application steps.'],
                                    ['How often should I get my car washed?', 'No one size fits all when it comes to schedules. Regularly used vehicles in dusty environments, vehicles exposed to monsoon mud or those parked outside might need washing more often. Many owners opt for professional cleaning every couple of weeks and schedule it based on weather, parking and driving conditions.'],
                                    ['Is car detailing different from a car wash?', 'Yes. A basic car wash is primarily for surface cleansing and everyday dirt. Car detailing is a more in-depth process that involves cleaning, restoring and maintaining several exterior and interior surfaces of a vehicle.'],
                                    ['Does Exppress Car Wash offer ceramic coating?', 'Yes. Exppress Car Wash provides expert ceramic coating with 1-year, 2-year and 5-year protection. Outlets are subject to change, so please check with your local outlet.'],
                                    ['Is PPF available at Exppress Car Wash?', 'Yes. Some Exppress Car Wash studios provide Paint Protection Film (PPF) installation, which helps shield vehicle paint from stone chips, light scratches and everyday road impact. Availability and film packages are subject to change from location to location.'],
                                    ['Can I offer my property for an Exppress Car Wash outlet?', 'Yes. If you own a suitable commercial space, you can submit your location information for consideration. City, accessibility, area, frontage and other commercial factors are required for acceptance.'],
                                ])->map(fn ($faq) => ['question' => $faq[0], 'answer' => $faq[1]])->all();
                            @endphp

                            <div class="wptb-accordion wptb-accordion1">
                                @foreach ($homeFaqs as $faq)
                                    <div class="wptb--item @if($loop->first) active @endif">
                                        <h3 class="wptb-item-title h6">
                                            <button
                                                type="button"
                                                class="wptb-item-trigger"
                                                id="home-faq-question-{{ $loop->iteration }}"
                                                aria-controls="home-faq-answer-{{ $loop->iteration }}"
                                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                onclick="toggleWptbFaq(this)"
                                            >
                                                <span class="wptb-item-question-text">
                                                    <span class="wptb-item--number">Q{{ $loop->iteration }}.</span>
                                                    <span>{{ $faq['question'] }}</span>
                                                </span>
                                                <span class="wptb-item-icon" aria-hidden="true">
                                                    <i class="fas fa-chevron-down"></i>
                                                </span>
                                            </button>
                                        </h3>
                                        <div
                                            class="wptb-item--content"
                                            id="home-faq-answer-{{ $loop->iteration }}"
                                            role="region"
                                            aria-labelledby="home-faq-question-{{ $loop->iteration }}"
                                        >
                                            <p>{{ $faq['answer'] }}</p>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="wptb-item--button">
                                    <a class="thm-btn ecw-btn ecw-faq-all-link" href="{{ route('faq') }}">
                                        <span class="ecw-btn__label">View All FAQs</span>
                                        <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5 mt-5 mt-lg-0">
                            <div class="wptb-appointment-form-one" aria-labelledby="home-appointment-title">
                                <div class="wptb-form--wrapper">
                                    <form class="wptb-form" action="{{ Route::has('appointment_data.store') ? route('appointment_data.store') : route('booking.store') }}" method="post">
                                        @csrf
                                        <div class="wptb-form--inner">
                                            <div class="wptb-heading">
                                                <div class="wptb-item--inner">
                                                    <span class="wptb-form-kicker">Quick Appointment</span>
                                                    <h3 class="wptb-item--titlee text-black" id="home-appointment-title">A Cleaner Car<br>Starts Here.</h3>
                                                    <p class="wptb-form-subtext">Share your vehicle and service preference. Our studio team will confirm your slot.</p>
                                                </div>
                                            </div>

                                            @if (session('status'))
                                                <div class="wptb-form-alert wptb-form-alert--success" role="status">
                                                    {{ session('status') }}
                                                </div>
                                            @endif

                                            @if ($errors->any())
                                                <div class="wptb-form-alert wptb-form-alert--error" role="alert">
                                                    <strong>Please check your booking details:</strong>
                                                    <ul>
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            <div class="row">
                                                <div class="col-md-6 col-lg-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="faq-booking-name" class="text-black">Your Name <span aria-hidden="true">*</span></label>
                                                        <input type="text" id="faq-booking-name" name="name" class="form-control"
                                                            placeholder="Enter your full name" value="{{ old('name') }}" autocomplete="name" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-lg-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="faq-booking-email" class="text-black">Email Address <span aria-hidden="true">*</span></label>
                                                        <input type="email" id="faq-booking-email" name="email" class="form-control"
                                                            placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-lg-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="faq-booking-phone" class="text-black">Phone Number <span aria-hidden="true">*</span></label>
                                                        <input type="tel" id="faq-booking-phone" name="phone" class="form-control"
                                                            placeholder="10-digit mobile number" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-lg-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="faq-booking-address" class="text-black">City / Location</label>
                                                        <input type="text" id="faq-booking-address" name="address" class="form-control"
                                                            placeholder="Enter your city or area" value="{{ old('address') }}" autocomplete="address-level2">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-lg-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="faq-booking-brand" class="text-black">Car Brand</label>
                                                        <select id="faq-booking-brand" name="brand" class="form-control ignore" aria-label="Car Brand">
                                                            @foreach (['Audi', 'BMW', 'Toyota', 'Honda', 'Hyundai', 'Maruti Suzuki', 'Mahindra', 'Tata', 'Other'] as $carBrand)
                                                                <option value="{{ $carBrand }}" @selected(old('brand') === $carBrand)>{{ $carBrand }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-lg-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="faq-booking-carnumber" class="text-black">Car Registration No.</label>
                                                        <input type="text" id="faq-booking-carnumber" name="carnumber" class="form-control"
                                                            placeholder="e.g. DL 01 AB 1234" value="{{ old('carnumber') }}" autocapitalize="characters" spellcheck="false">
                                                    </div>
                                                </div>

                                                <div class="col-md-12 col-lg-12 mb-3">
                                                    <div class="form-group">
                                                        <label for="faq-booking-service" class="text-black">Choose a Service</label>
                                                        <select id="faq-booking-service" name="service" class="form-control ignore" aria-label="Choose a Service">
                                                            @foreach (['Car Wash', 'Car Detailing', 'Car Polishing', 'Ceramic Coating', 'PPF (Paint Protection Film)', 'Specialist Car Care Treatments'] as $svcOption)
                                                                <option value="{{ $svcOption }}" @selected(old('service') === $svcOption)>{{ $svcOption }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 col-lg-12 mt-2">
                                                    <div class="wptb-item--button text-center">
                                                        <button type="submit" class="thm-btn ecw-btn ecw-faq-submit-btn w-100">
                                                            <span class="ecw-btn__label">Submit Appointment</span>
                                                            <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                                                        </button>
                                                    </div>
                                                    <p class="wptb-form-note">Fields marked * are required. Appointment timings are confirmed by your nearest studio.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
<!--Faq Two End -->

<!--Blog Slider Start -->
@php
  $homeBlogPosts = isset($blogs) && count($blogs) ? collect($blogs) : collect([
    (object) [
      'blog_title' => 'How to Start a Successful Car Wash & Detailing Business in India',
      'blog_image' => 'assets/img/blog/1742359468_How-to-Start-an-Car-Wash-Business-in-India.jpg',
      'category'   => 'Franchise Guide',
      'date'       => '2026-09-19',
      'url'        => url('/franchise'),
      'meta_description' => 'Explore location selection, studio layout, high-pressure equipment and training essentials for launching an organised car care studio.',
    ],
    (object) [
      'blog_title' => 'Why a 20-Minute Process-Led Car Wash Protects Your Paint Finish',
      'blog_image' => 'assets/img/blog/benefits-car-wash.jpg',
      'category'   => 'Car Wash Care',
      'date'       => '2026-09-06',
      'url'        => url('/cleaning-process'),
      'meta_description' => 'See how pro-trained and snow foam, high-pressure pre-rinsing and microfiber drying prevent paint marks caused by roadside dust.',
    ],
    (object) [
      'blog_title' => 'Car Detailing Studio Franchise Cost, Space & Equipment Guide',
      'blog_image' => 'assets/img/blog/car-detailing-franchise-cost-in-india.png',
      'category'   => 'Business Insights',
      'date'       => '2026-08-21',
      'url'        => url('/car-detailing-franchise'),
      'meta_description' => 'A practical breakdown of minimum space requirements, investment planning and multi-service revenue streams for studio owners.',
    ],
    (object) [
      'blog_title' => 'Complete Guide to Professional Car Detailing vs. Regular Car Wash',
      'blog_image' => 'assets/img/blog/benefits-car-detailing.jpg',
      'category'   => 'Car Detailing',
      'date'       => '2026-10-14',
      'url'        => url('/car-detailing'),
      'meta_description' => 'Understand how multi-stage interior and exterior detailing restores paint clarity, trims and cabin hygiene beyond routine washing.',
    ],
    (object) [
      'blog_title' => 'Ceramic Coating vs. Paint Protection Film (PPF): Which Does Your Car Need?',
      'blog_image' => 'assets/img/blog/PPF1.png',
      'category'   => 'Paint Protection',
      'date'       => '2026-10-08',
      'url'        => url('/paint-protection-film'),
      'meta_description' => 'Compare hydrophobic ceramic coatings and self-healing TPU paint protection films based on your daily driving and protection goals.',
    ],
    (object) [
      'blog_title' => 'Differences Between Machine Polishing and Waxing Your Car Paint',
      'blog_image' => 'assets/img/blog/1738834286_Differences-Between-Polishing-and-Waxing-Your-Car-blog-image.jpg',
      'category'   => 'Paint Correction',
      'date'       => '2026-09-27',
      'url'        => url('/car-polishing'),
      'meta_description' => 'Learn how machine compounding removes swirl marks and oxidation while protective sealants lock in long-lasting showroom gloss.',
    ],
  ]);
@endphp
<section id="blog" class="blog-slider ecw-blog-slider" aria-labelledby="home-blog-title">
  <div class="container">
    <div class="ecw-blog-header">
      <div>
        <span class="ecw-blog-eyebrow">LATEST NEWS &amp; INSIGHTS</span>
        <h2 class="ecw-blog-heading" id="home-blog-title">Read Latest Blogs <span class="hf-title-highlight">By Car Experts</span></h2>
      </div>
      <div class="ecw-blog-nav-wrap" aria-label="Blog slider controls">
        <button type="button" class="ecw-blog-nav ecw-blog-prev" aria-label="Previous blog posts">
          <i class="fas fa-arrow-left" aria-hidden="true"></i>
        </button>
        <button type="button" class="ecw-blog-nav ecw-blog-next" aria-label="Next blog posts">
          <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <div class="swiper myBlogSwiper ecw-blog-swiper">
      <div class="swiper-wrapper">
        @foreach ($homeBlogPosts as $blog)
          @php
            $blogHref = str_starts_with($blog->url, 'http') || str_starts_with($blog->url, '/') ? $blog->url : url('blog/' . $blog->url);
          @endphp
          <div class="swiper-slide">
            <article class="card blog-card ecw-blog-card h-100 d-flex flex-column">
              <a href="{{ $blogHref }}" class="ecw-blog-image-link" aria-label="Read {{ $blog->blog_title }}">
                <img
                  loading="lazy"
                  decoding="async"
                  src="{{ asset($blog->blog_image) }}"
                  alt="{{ $blog->blog_title }}"
                  class="card-img-top ecw-blog-img"
                  onerror="this.onerror=null;this.src='{{ asset('assets/img/blog/car-detailing.jpg') }}';"
                >
                @if (!empty($blog->category))
                  <span class="ecw-blog-badge">{{ $blog->category }}</span>
                @endif
              </a>

              <div class="card-body ecw-blog-body d-flex flex-column">
                <div class="ecw-blog-date">
                  <i class="far fa-calendar-alt" aria-hidden="true"></i>
                  <span>{{ \Carbon\Carbon::parse($blog->date)->format('F d, Y') }}</span>
                </div>

                <h3 class="card-title ecw-blog-title">
                  <a href="{{ $blogHref }}">{{ $blog->blog_title }}</a>
                </h3>

                <p class="card-text ecw-blog-desc flex-grow-1">
                  {{ \Illuminate\Support\Str::limit(strip_tags($blog->meta_description), 125, '...') }}
                </p>

                <div class="ecw-blog-footer">
                  <a class="thm-btn ecw-btn ecw-blog-btn" href="{{ $blogHref }}" aria-label="Read Full Article: {{ $blog->blog_title }}">
                    <span class="ecw-btn__label">Read Full Article</span>
                    <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                  </a>
                </div>
              </div>
            </article>
          </div>
        @endforeach
      </div>
      <div class="ecw-blog-pagination"></div>
    </div>
  </div>
</section>
<!--Blog Slider End -->

@php
  $homeEntities = [
    '@context' => 'https://schema.org',
    '@graph' => [
      ['@type' => 'Organization', '@id' => 'https://www.exppresscarwash.com/#organization', 'name' => 'Exppress Car Wash', 'url' => 'https://www.exppresscarwash.com'],
      ['@type' => 'WebSite', '@id' => 'https://www.exppresscarwash.com/#website', 'name' => 'Exppress Car Wash', 'url' => 'https://www.exppresscarwash.com', 'publisher' => ['@id' => 'https://www.exppresscarwash.com/#organization']],
      [
        '@type' => 'FAQPage',
        '@id' => 'https://www.exppresscarwash.com/#faq',
        'mainEntity' => collect($homeFaqs)->map(fn ($faq) => [
          '@type' => 'Question',
          'name' => $faq['question'],
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $faq['answer'],
          ],
        ])->all(),
      ],
    ],
  ];
@endphp
<script type="application/ld+json">@json($homeEntities, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endsection

@push('scripts')
<!-- Initialize Swiper after deferred vendor scripts load -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper === 'undefined') return;

    if (document.querySelector(".banner-one .swiper")) {
      new Swiper(".banner-one .swiper", {
        direction: "vertical",
        slidesPerView: 1,
        spaceBetween: 30,
        mousewheel: true,
        effect: "coverflow",
        speed: 2000,
        coverflowEffect: {
          rotate: 50,
          stretch: 0,
          depth: 100,
          modifier: 1,
          slideShadows: true,
        },
        pagination: {
          el: ".banner-one .swiper-pagination",
          clickable: true,
          renderBullet: function (index, className) {
            return '<span class="' + className + '"> <span>' + String(index + 1).padStart(2, '0') + '</span></span>';
          },
        },
      });
    }

    if (document.querySelector(".myBlogSwiper")) {
      new Swiper(".myBlogSwiper", {
        slidesPerView: 3,
        spaceBetween: 28,
        loop: true,
        speed: 650,
        autoplay: {
          delay: 4800,
          disableOnInteraction: false,
        },
        navigation: {
          nextEl: ".ecw-blog-next",
          prevEl: ".ecw-blog-prev",
        },
        pagination: {
          el: ".ecw-blog-pagination",
          clickable: true,
        },
        breakpoints: {
          0: {
            slidesPerView: 1,
            spaceBetween: 18,
          },
          768: {
            slidesPerView: 2,
            spaceBetween: 22,
          },
          1100: {
            slidesPerView: 3,
            spaceBetween: 28,
          },
        },
      });
    }
  });


  function toggleWptbFaq(triggerEl) {
    if (!triggerEl) return;
    var item = triggerEl.closest('.wptb--item');
    var accordion = triggerEl.closest('.wptb-accordion1');
    if (!item || !accordion) return;
    var isActive = item.classList.contains('active');
    accordion.querySelectorAll('.wptb--item').forEach(function (el) {
      el.classList.remove('active');
      var btn = el.querySelector('.wptb-item-trigger');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    });
    if (!isActive) {
      item.classList.add('active');
      triggerEl.setAttribute('aria-expanded', 'true');
    }
  }

  function playWcVideo() {
    var thumb = document.getElementById('wcThumb');
    var video = document.getElementById('wcVideo');
    var status = document.getElementById('hw-video-status');
    if (!thumb || !video) return;
    var source = video.querySelector('source');
    if (source && !source.hasAttribute('src')) {
      source.src = source.dataset.src;
      video.load();
    }
    thumb.style.display = 'none';
    video.style.display = 'block';
    video.focus({ preventScroll: true });
    var showError = function () {
      if (status) {
        status.textContent = 'Use the video controls to start playback. If the video does not load, please try again later.';
        status.hidden = false;
      }
    };
    video.onerror = showError;
    if (source) source.onerror = showError;
    var playback = video.play();
    if (playback && playback.catch) playback.catch(showError);
  }

  var ecwVehicleCatalog = {
    suv: {
      defaultColor: 'red',
      space: '72%',
      invest: '68%',
      variants: {
        black: { src: "{{ asset('assets/img/car_c_change/sedan_white.webp') }}", swatch: '#ffffff' },
        red:   { src: "{{ asset('assets/img/car_c_change/suv-car_nexa-blue.webp') }}", swatch: '#0b2d64' },
        blue:  { src: "{{ asset('assets/img/car_c_change/suv-car_opulent_red.webp') }}", swatch: '#c81010' },
        green: { src: "{{ asset('assets/img/car_c_change/suv-dual_splendid_silver.webp') }}", swatch: '#9ca0a6' }
      }
    },
    sedan: {
      defaultColor: 'black',
      space: '66%',
      invest: '64%',
      variants: {
        black: { src: "{{ asset('assets/img/car_c_change/sedan_black.webp') }}", swatch: '#000000' },
        red:   { src: "{{ asset('assets/img/car_c_change/sedan_blue.webp') }}", swatch: '#254EDB' },
        blue:  { src: "{{ asset('assets/img/car_c_change/sedan_brown.webp') }}", swatch: '#4B3621' },
        green: { src: "{{ asset('assets/img/car_c_change/sedan_grey.webp') }}", swatch: '#808080' }
      }
    },
    jeep: {
      defaultColor: 'black',
      space: '78%',
      invest: '74%',
      variants: {
        black: { src: "{{ asset('assets/img/car_c_change/NapoliBlack_1360x575.webp') }}", swatch: '#000000' },
        red:   { src: "{{ asset('assets/img/car_c_change/RedRage_1360x575.webp') }}", swatch: '#c81010' },
        blue:  { src: "{{ asset('assets/img/car_c_change/EverestWhite_1360x575.webp') }}", swatch: '#ffffff' },
        green: { src: "{{ asset('assets/img/car_c_change/DeepGrey_1360x575.webp') }}", swatch: '#808080' }
      }
    },
    minivan: {
      defaultColor: 'black',
      space: '62%',
      invest: '60%',
      variants: {
        black: { src: "{{ asset('assets/img/car_c_change/Midnight_Black.webp') }}", swatch: '#000000' },
        red:   { src: "{{ asset('assets/img/car_c_change/Nutmeg_Brown.webp') }}", swatch: '#8b4513' },
        blue:  { src: "{{ asset('assets/img/car_c_change/Poolside_Blue.webp') }}", swatch: '#87ceeb' },
        green: { src: "{{ asset('assets/img/car_c_change/Premium_Gallant_Red.webp') }}", swatch: '#c81010' }
      }
    }
  };

  function syncVehicleColor() {
    var checked = document.querySelector('#colorForm input[type="radio"]:checked');
    var cars = document.querySelectorAll('#vehicleImages .car-image');
    if (!checked || !cars.length) return;
    cars.forEach(function (img) {
      img.hidden = (img.id !== checked.value + 'Car');
    });
  }

  function changeVehicle() {
    var select = document.getElementById('vehicleSelect');
    var vehicleKey = (select && select.value) ? select.value : 'jeep';
    var data = ecwVehicleCatalog[vehicleKey] || ecwVehicleCatalog.jeep;

    var keyMap = {
      black: { imgId: 'blackCar', labelId: 'swatchLabelBlack' },
      red:   { imgId: 'redCar',   labelId: 'swatchLabelRed' },
      blue:  { imgId: 'blueCar',  labelId: 'swatchLabelBlue' },
      green: { imgId: 'greenCar', labelId: 'swatchLabelGreen' }
    };

    Object.keys(keyMap).forEach(function (k) {
      var imgEl = document.getElementById(keyMap[k].imgId);
      var lblEl = document.getElementById(keyMap[k].labelId);
      if (imgEl && data.variants[k]) {
        imgEl.src = data.variants[k].src;
      }
      if (lblEl && data.variants[k]) {
        lblEl.style.backgroundColor = data.variants[k].swatch;
      }
    });

    var defaultRadio = document.getElementById(data.defaultColor || 'black');
    if (defaultRadio) {
      defaultRadio.checked = true;
    }

    var spaceBar = document.getElementById('fboSpaceBar');
    var investBar = document.getElementById('fboInvestBar');
    if (spaceBar) spaceBar.style.width = data.space;
    if (investBar) investBar.style.width = data.invest;

    syncVehicleColor();
  }

  // Animated Hero Sequence & Interactive 3D Service Carousel
  (function () {
    var hero = document.querySelector('.ecw-hero-banner');
    if (!hero) return;

    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    var carousel = hero.querySelector('.service-carousel');
    var cards = carousel ? Array.from(carousel.querySelectorAll('.service-card')) : [];
    var dots = carousel ? Array.from(carousel.querySelectorAll('[data-slide]')) : [];
    var cardStage = carousel ? carousel.querySelector('.service-cards') : null;
    var vehicle = hero.querySelector('.vehicle');

    var activeService = 0, carouselHovered = false, lastRoll = 0;
    var rollPosition = 0, rollTarget = 0, rollFrame = 0, previousTime = 0;
    var drag = null, suppressClickUntil = 0;

    function wrapService(value) {
      return ((value % cards.length) + cards.length) % cards.length;
    }

    function renderServices() {
      if (!cards.length) return;
      var spread = window.innerWidth <= 760 ? 96 : 158;
      cards.forEach(function (card, i) {
        var angle = (i - rollPosition) * Math.PI * 2 / cards.length;
        var sinA = Math.sin(angle);
        var depth = (Math.cos(angle) + 1) / 2;
        var prominence = Math.pow(depth, 3);
        card.style.setProperty('--x', (sinA * spread).toFixed(3) + '%');
        card.style.setProperty('--y', ((1 - depth) * 8).toFixed(2) + 'px');
        card.style.setProperty('--angle', (-sinA * 24).toFixed(2) + 'deg');
        card.style.setProperty('--scale', (0.46 + prominence * 0.54).toFixed(4));
        card.style.opacity = (0.55 + prominence * 0.45).toFixed(3);
        card.style.setProperty('--layer', Math.round(depth * 100));
        card.style.setProperty('--brightness', (0.62 + prominence * 0.38).toFixed(3));
        card.classList.toggle('is-active', i === activeService);
        card.tabIndex = i === activeService ? 0 : -1;
      });
      dots.forEach(function (dot, i) {
        dot.setAttribute('aria-current', String(i === activeService));
      });
    }

    function animateRoll(time) {
      var elapsed = Math.min(time - (previousTime || time), 50);
      previousTime = time;
      var paused = document.body.classList.contains('paused');
      if (!paused && !drag) {
        rollPosition += (rollTarget - rollPosition) * (1 - Math.exp(-elapsed / 175));
        if (Math.abs(rollTarget - rollPosition) < 0.0004) rollPosition = rollTarget;
      }
      renderServices();
      var canAutoRoll = !paused && !drag && !reduced.matches && !carouselHovered && !carousel.contains(document.activeElement) && !document.hidden;
      if (!canAutoRoll) lastRoll = time;
      else if (time - lastRoll >= 3200) selectService(rollTarget + 1);
      if (!carousel.hidden) rollFrame = requestAnimationFrame(animateRoll);
      else { rollFrame = 0; previousTime = 0; }
    }

    function selectService(index) {
      rollTarget = index;
      activeService = wrapService(Math.round(index));
      if (reduced.matches) rollPosition = rollTarget;
      renderServices();
      lastRoll = performance.now();
    }

    function showServices() {
      if (!carousel) return;
      carousel.hidden = false;
      hero.classList.add('cards-visible');
      renderServices();
      lastRoll = performance.now();
      if (!rollFrame) rollFrame = requestAnimationFrame(animateRoll);
    }

    if (vehicle) {
      vehicle.addEventListener('animationstart', function (event) {
        if (event.animationName === 'drive-out') {
          var lightsEl = vehicle.querySelector('.lights');
          if (lightsEl) lightsEl.hidden = true;
        }
      });
      vehicle.addEventListener('animationend', function (event) {
        if (event.animationName === 'drive-out') {
          vehicle.hidden = true;
          showServices();
        }
      });
      // Safety fallback in case CSS animation events are throttled in a background tab
      window.setTimeout(function () {
        if (carousel && carousel.hidden) {
          vehicle.hidden = true;
          showServices();
        }
      }, 9200);
    } else {
      showServices();
    }

    if (carousel && cardStage) {
      carousel.addEventListener('click', function (event) {
        if (performance.now() < suppressClickUntil) {
          event.preventDefault();
          return;
        }
        var button = event.target.closest('button');
        if (button && button.hasAttribute('data-slide')) {
          var desired = Number(button.dataset.slide);
          var base = Math.round(rollTarget);
          var delta = wrapService(desired - wrapService(base));
          if (delta > cards.length / 2) delta -= cards.length;
          selectService(base + delta);
        }
        if (button && button.hasAttribute('data-step')) {
          selectService(Math.round(rollTarget) + Number(button.dataset.step));
        }
        var card = event.target.closest('.service-card');
        if (card && cards.indexOf(card) !== activeService) {
          event.preventDefault();
          var cardDelta = wrapService(cards.indexOf(card) - activeService);
          if (cardDelta > cards.length / 2) cardDelta -= cards.length;
          selectService(Math.round(rollTarget) + cardDelta);
        }
      });

      cardStage.addEventListener('dragstart', function (event) {
        event.preventDefault();
      });

      cardStage.addEventListener('pointerdown', function (event) {
        if (!event.isPrimary || event.button !== 0 || document.body.classList.contains('paused')) return;
        drag = { id: event.pointerId, x: event.clientX, y: event.clientY, start: rollPosition, moved: false };
      });

      cardStage.addEventListener('pointermove', function (event) {
        if (!drag || event.pointerId !== drag.id) return;
        var dx = event.clientX - drag.x, dy = event.clientY - drag.y;
        if (!drag.moved && Math.abs(dy) > Math.abs(dx) && Math.abs(dy) > 8) { drag = null; return; }
        if (!drag.moved && Math.abs(dx) < 8) return;
        drag.moved = true;
        cardStage.setPointerCapture(event.pointerId);
        cardStage.classList.add('dragging');
        rollPosition = drag.start - dx / Math.max(100, cardStage.clientWidth * 0.23);
        rollTarget = rollPosition;
        activeService = wrapService(Math.round(rollPosition));
        renderServices();
      });

      function finishDrag(event) {
        if (!drag || event.pointerId !== drag.id) return;
        var moved = drag.moved;
        drag = null;
        cardStage.classList.remove('dragging');
        if (cardStage.hasPointerCapture(event.pointerId)) cardStage.releasePointerCapture(event.pointerId);
        if (moved) {
          suppressClickUntil = performance.now() + 350;
          selectService(Math.round(rollPosition));
        }
      }

      cardStage.addEventListener('pointerup', finishDrag);
      cardStage.addEventListener('pointercancel', finishDrag);
      cardStage.addEventListener('lostpointercapture', finishDrag);
      window.addEventListener('pointerup', finishDrag);

      carousel.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
          event.preventDefault();
          selectService(Math.round(rollTarget) + (event.key === 'ArrowRight' ? 1 : -1));
        }
      });

      carousel.addEventListener('mouseenter', function () { carouselHovered = true; });
      carousel.addEventListener('mouseleave', function () { carouselHovered = false; lastRoll = performance.now(); });
    }

    reduced.addEventListener('change', function () {
      if (reduced.matches) showServices();
    });
    if (reduced.matches) showServices();

    var frame = 0;
    hero.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse' || reduced.matches || document.body.classList.contains('paused')) return;
      cancelAnimationFrame(frame);
      frame = requestAnimationFrame(function () {
        var r = hero.getBoundingClientRect();
        hero.style.setProperty('--mx', (((e.clientX - r.left) / r.width - 0.5) * 12) + 'px');
        hero.style.setProperty('--my', (((e.clientY - r.top) / r.height - 0.5) * 7) + 'px');
      });
    });
    hero.addEventListener('pointerleave', function () {
      cancelAnimationFrame(frame);
      hero.style.setProperty('--mx', '0px');
      hero.style.setProperty('--my', '0px');
    });
  })();
</script>
@endpush
