@extends('layouts.main')

@section('title', 'The Exppress Concept | Revolutionary Car Care in India')
@section('meta_description', 'Discover the Exppress Car Wash concept: 20-minute mechanized car washing, 95% water recycling, Italian biodegradable chemicals, and premium customer lounge experience.')
@section('meta_keywords', 'car wash concept, mechanized car wash, express car cleaning, water recycling car wash, green car care india')

@push('css')
  <link rel="stylesheet" href="{{ asset('assets/css/pages/concept.css') }}?v={{ filemtime(public_path('assets/css/pages/concept.css')) }}">
@endpush

@section('content')
<div class="concept-page-wrap">
  @include('partials.page-header', [
    'title' => 'The Exppress Concept',
    'eyebrow' => 'Redefining Vehicle Care',
    'subtitle' => 'How Exppress Car Wash engineered speed, precision, environmental stewardship, and customer convenience into India’s premier mechanized automotive care network.',
    'parent' => 'About Us',
    'parentUrl' => route('about'),
    'breadcrumb' => 'Our Concept',
    'bg' => 'assets/images/resources/fp-studio-setup.jpg',
  ])

  <!-- Core Pillars Section -->
  <section class="concept-pillars">
    <div class="container">
      <div class="section-title text-center">
        <div class="section-title__tagline-box">
          <span class="section-title__tagline">The 4 Foundation Pillars</span>
        </div>
        <h2 class="section-title__title">Engineering a Smarter Way to Wash</h2>
        <p class="section-title__lead">We eliminated the long waits, harsh bucket-and-rag scratching, and heavy water wastage of traditional car washes.</p>
      </div>

      <div class="row g-4">
        <div class="col-lg-3 col-md-6">
          <article class="card h-100 concept-pillar-card">
            <div class="concept-pillar-card__media">
              <img
                src="{{ asset('assets/images/resources/fp-studio-setup.jpg') }}"
                alt="Mechanized high-speed Exppress Car Wash bay with wall-mounted pressure reels"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="concept-pillar-card__body">
              <div class="concept-pillar-card__icon" aria-hidden="true">
                <i class="fas fa-stopwatch"></i>
              </div>
              <h3 class="concept-pillar-card__title">20-Minute Speed</h3>
              <p class="concept-pillar-card__text">Synchronized workflow across exterior high-pressure rinse, foam bath, and cabin vacuuming delivers showroom finish in just 20 minutes.</p>
            </div>
          </article>
        </div>

        <div class="col-lg-3 col-md-6">
          <article class="card h-100 concept-pillar-card">
            <div class="concept-pillar-card__media">
              <img
                src="{{ asset('assets/images/resources/concept-water-recycling.jpg') }}"
                alt="Eco high-pressure rinse bay with stainless drainage and closed-loop water recycling"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="concept-pillar-card__body">
              <div class="concept-pillar-card__icon" aria-hidden="true">
                <i class="fas fa-recycle"></i>
              </div>
              <h3 class="concept-pillar-card__title">95% Water Recycled</h3>
              <p class="concept-pillar-card__text">Closed-loop multi-stage effluent treatment plants reclaim up to 95% of wash water, conserving millions of liters of fresh water every year.</p>
            </div>
          </article>
        </div>

        <div class="col-lg-3 col-md-6">
          <article class="card h-100 concept-pillar-card">
            <div class="concept-pillar-card__media">
              <img
                src="{{ asset('assets/images/resources/about-focus-center.jpg') }}"
                alt="Detailing technician applying pH-balanced Italian snow foam to a dark SUV"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="concept-pillar-card__body">
              <div class="concept-pillar-card__icon" aria-hidden="true">
                <i class="fas fa-flask"></i>
              </div>
              <h3 class="concept-pillar-card__title">Italian Chemistry</h3>
              <p class="concept-pillar-card__text">Exclusive partnership with Mafra Italy brings bio-degradable, pH-balanced shampoos and coatings that safely preserve modern clear coats.</p>
            </div>
          </article>
        </div>

        <div class="col-lg-3 col-md-6">
          <article class="card h-100 concept-pillar-card">
            <div class="concept-pillar-card__media">
              <img
                src="{{ asset('assets/images/resources/concept-customer-lounge.jpg') }}"
                alt="Air-conditioned glass-walled customer lounge overlooking a live Exppress wash bay"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="concept-pillar-card__body">
              <div class="concept-pillar-card__icon" aria-hidden="true">
                <i class="fas fa-couch"></i>
              </div>
              <h3 class="concept-pillar-card__title">Lounge Comfort</h3>
              <p class="concept-pillar-card__text">Relax in air-conditioned comfort with complimentary high-speed Wi-Fi and direct observation glass overlooking the live wash bay.</p>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- Comparison Section -->
  <section class="concept-comparison">
    <div class="container">
      <div class="section-title text-center">
        <div class="section-title__tagline-box">
          <span class="section-title__tagline">The Difference</span>
        </div>
        <h2 class="section-title__title">Conventional Washing vs. Exppress Care</h2>
        <p class="section-title__lead">See how mechanized studio precision compares to traditional roadside washing across time, paint safety, and water conservation.</p>
      </div>

      <div class="concept-table-card">
        <div class="table-responsive">
          <table class="table table-bordered concept-table">
            <thead>
              <tr>
                <th scope="col">Aspect</th>
                <th scope="col">Traditional / Roadside Washing</th>
                <th scope="col" class="concept-table__col-exppress">
                  <i class="fas fa-star me-2" aria-hidden="true"></i>The Exppress Standard
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="concept-table__aspect">Turnaround Time</td>
                <td class="concept-table__traditional">
                  <div class="concept-table__cell-flex">
                    <i class="fas fa-times-circle concept-table__icon-bad" aria-hidden="true"></i>
                    <span>60 – 120 minutes of unpredictable queueing</span>
                  </div>
                </td>
                <td class="concept-table__exppress">
                  <div class="concept-table__cell-flex">
                    <i class="fas fa-check-circle concept-table__icon-good" aria-hidden="true"></i>
                    <span>15 – 25 minutes guaranteed express cycle</span>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="concept-table__aspect">Paint Safety</td>
                <td class="concept-table__traditional">
                  <div class="concept-table__cell-flex">
                    <i class="fas fa-times-circle concept-table__icon-bad" aria-hidden="true"></i>
                    <span>Dirty rags, gritty buckets creating swirl marks</span>
                  </div>
                </td>
                <td class="concept-table__exppress">
                  <div class="concept-table__cell-flex">
                    <i class="fas fa-check-circle concept-table__icon-good" aria-hidden="true"></i>
                    <span>Touchless pressure pre-rinse &amp; plush microfiber mitts</span>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="concept-table__aspect">Chemicals Used</td>
                <td class="concept-table__traditional">
                  <div class="concept-table__cell-flex">
                    <i class="fas fa-times-circle concept-table__icon-bad" aria-hidden="true"></i>
                    <span>Harsh caustic detergents that strip clear coats</span>
                  </div>
                </td>
                <td class="concept-table__exppress">
                  <div class="concept-table__cell-flex">
                    <i class="fas fa-check-circle concept-table__icon-good" aria-hidden="true"></i>
                    <span>pH-neutral Italian Mafra biodegradable foaming agents</span>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="concept-table__aspect">Water Consumption</td>
                <td class="concept-table__traditional">
                  <div class="concept-table__cell-flex">
                    <i class="fas fa-times-circle concept-table__icon-bad" aria-hidden="true"></i>
                    <span>200–300 liters of potable water wasted per car</span>
                  </div>
                </td>
                <td class="concept-table__exppress">
                  <div class="concept-table__cell-flex">
                    <i class="fas fa-check-circle concept-table__icon-good" aria-hidden="true"></i>
                    <span>Under 50 liters fresh water net (95% recycled)</span>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="concept-table__aspect">Underbody Cleaning</td>
                <td class="concept-table__traditional">
                  <div class="concept-table__cell-flex">
                    <i class="fas fa-times-circle concept-table__icon-bad" aria-hidden="true"></i>
                    <span>Rarely done or manual splashing with muddy water</span>
                  </div>
                </td>
                <td class="concept-table__exppress">
                  <div class="concept-table__cell-flex">
                    <i class="fas fa-check-circle concept-table__icon-good" aria-hidden="true"></i>
                    <span>High-pressure mechanized chassis wash ramp</span>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner')
</div>
@endsection
