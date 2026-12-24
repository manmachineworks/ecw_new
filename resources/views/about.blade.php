@extends('layouts.main')

@section('title', 'About Us | Exppress Car Wash')
@section('meta_description', 'Learn about Exppress Car Wash, our car care standards, service experience, and customer-first approach across India.')
@section('meta_keywords', 'about exppress car wash, car wash india, detailing, franchise, vehicle care')

@push('css')
  <link rel="stylesheet" href="{{ asset('assets/css/pages/about.css') }}?v={{ filemtime(public_path('assets/css/pages/about.css')) }}">
@endpush

@section('content')
<div class="about-page">
  @include('partials.page-header', [
    'title' => 'About Us',
    'eyebrow' => 'Powered by Manmachine Group',
    'subtitle' => "India's pioneer in mechanized car wash and detailing studios — delivering consistent quality, transparent care, and modern vehicle protection across 220+ studios.",
    'breadcrumb' => 'About Us',
    'bg' => 'assets/images/resources/about-hero-studio.jpg',
  ])

  <section class="counter-one counter-three">
    <div class="container">
      <div class="counter-one__inner">
        <ul class="list-unstyled counter-one__list">
          <li class="wow fadeInLeft" data-wow-delay="100ms">
            <div class="counter-one__single">
              <div class="counter-one__count-box">
                <h3 class="odometer" data-count="60">60</h3>
                <span>+</span>
              </div>
              <p class="counter-one__text">Trained team members</p>
            </div>
          </li>
          <li class="wow fadeInLeft" data-wow-delay="200ms">
            <div class="counter-one__single">
              <div class="counter-one__count-box">
                <h3 class="odometer" data-count="12">12</h3>
                <span>k+</span>
              </div>
              <p class="counter-one__text">Cars serviced</p>
            </div>
          </li>
          <li class="wow fadeInRight" data-wow-delay="300ms">
            <div class="counter-one__single">
              <div class="counter-one__count-box">
                <h3 class="odometer" data-count="18">18</h3>
                <span>+</span>
              </div>
              <p class="counter-one__text">Cities reached</p>
            </div>
          </li>
          <li class="wow fadeInRight" data-wow-delay="400ms">
            <div class="counter-one__single">
              <div class="counter-one__count-box">
                <h3 class="odometer" data-count="98">98</h3>
                <span>%</span>
              </div>
              <p class="counter-one__text">Customer satisfaction</p>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <section class="about-five">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-xl-6">
          <div class="about-five__left">
            <div class="section-title text-left">
              <div class="section-title__tagline-box">
                <span class="section-title__tagline">About Us</span>
              </div>
              <h2 class="section-title__title">
                Fast, reliable car care with a detail-first mindset
              </h2>
            </div>
            <p class="about-five__text-1">
              Exppress Car Wash was built to make premium car wash and detailing feel consistent, accessible, and trustworthy.
              We combine trained technicians, process-driven service, and customer-friendly booking to keep every vehicle looking its best.
            </p>
            <ul class="list-unstyled about-five__points">
              <li>
                <div class="icon" aria-hidden="true">
                  <span class="icon-double-arrow-right"></span>
                </div>
                <div class="text">
                  <p>Interior, exterior, and detailing services delivered with standard operating procedures.</p>
                </div>
              </li>
              <li>
                <div class="icon" aria-hidden="true">
                  <span class="icon-double-arrow-right"></span>
                </div>
                <div class="text">
                  <p>Convenient booking flow with city, branch, time slot, and service coordination.</p>
                </div>
              </li>
              <li>
                <div class="icon" aria-hidden="true">
                  <span class="icon-double-arrow-right"></span>
                </div>
                <div class="text">
                  <p>Customer-first teams focused on punctuality, transparency, and visible finishing quality.</p>
                </div>
              </li>
              <li>
                <div class="icon" aria-hidden="true">
                  <span class="icon-double-arrow-right"></span>
                </div>
                <div class="text">
                  <p>Franchise-led growth model designed to expand dependable service standards across India.</p>
                </div>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-xl-6">
          <div class="about-five__right">
            <div class="about-five__img-box">
              <div class="about-five__img">
                <img
                  src="{{ asset('assets/images/backgrounds/contact-studio-card.jpg') }}"
                  alt="Technician inspecting a freshly detailed vehicle inside Exppress Car Wash studio"
                  loading="lazy"
                  decoding="async"
                >
              </div>
              <div class="about-five__shope-box">
                <div class="about-five__shope-head">
                  <div class="about-five__shope-icon" aria-hidden="true">
                    <span class="icon-auto-machanic-shop"></span>
                  </div>
                  <h3 class="about-five__shope-title">Built for modern car care</h3>
                </div>
                <p class="about-five__shope-text">
                  From quick wash visits to deep detailing and franchise expansion, the focus stays the same: clean execution and repeatable quality.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="brand-one" aria-label="Manmachine Group Ecosystem">
    <div class="container">
      <div class="brand-one__inner">
        <div class="brand-one__header">
          <span class="brand-one__eyebrow">Backed by the Manmachine Automotive Ecosystem</span>
        </div>
        <div class="brand-ecosystem-grid">
          <div class="brand-ecosystem-item">
            <span class="brand-ecosystem-item__icon" aria-hidden="true"><i class="fas fa-cogs"></i></span>
            <span class="brand-ecosystem-item__name">Manmachine Works</span>
            <span class="brand-ecosystem-item__sub">Industrial Cleaning Tech</span>
          </div>
          <div class="brand-ecosystem-item">
            <span class="brand-ecosystem-item__icon" aria-hidden="true"><i class="fas fa-flask"></i></span>
            <span class="brand-ecosystem-item__name">Mafra India</span>
            <span class="brand-ecosystem-item__sub">Italian Car Care</span>
          </div>
          <div class="brand-ecosystem-item">
            <span class="brand-ecosystem-item__icon" aria-hidden="true"><i class="fas fa-gem"></i></span>
            <span class="brand-ecosystem-item__name">Menzerna India</span>
            <span class="brand-ecosystem-item__sub">German Polishing</span>
          </div>
          <div class="brand-ecosystem-item">
            <span class="brand-ecosystem-item__icon" aria-hidden="true"><i class="fas fa-spray-can-sparkles"></i></span>
            <span class="brand-ecosystem-item__name">Detailing Essentials</span>
            <span class="brand-ecosystem-item__sub">Pro Studio Supplies</span>
          </div>
          <div class="brand-ecosystem-item">
            <span class="brand-ecosystem-item__icon" aria-hidden="true"><i class="fas fa-car-side"></i></span>
            <span class="brand-ecosystem-item__name">Exppress Network</span>
            <span class="brand-ecosystem-item__sub">220+ Studios PAN India</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="services-two services-five">
    <div class="container">
      <div class="section-title text-center">
        <div class="section-title__tagline-box">
          <span class="section-title__tagline">What we do</span>
        </div>
        <h2 class="section-title__title">
          Service quality designed around convenience and vehicle care
        </h2>
      </div>
      <div class="row align-items-center g-4">
        <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="100ms">
          <div class="services-two__single">
            <div class="services-two__single-head">
              <h3 class="services-two__title">Quick wash operations</h3>
              <div class="services-two__icon" aria-hidden="true">
                <span class="icon-gearshift"></span>
              </div>
            </div>
            <p class="services-two__text">
              Efficient high-throughput wash services built for repeat visits without compromising finish quality.
            </p>
          </div>
          <div class="services-two__single">
            <div class="services-two__single-head">
              <h3 class="services-two__title">Premium detailing</h3>
              <div class="services-two__icon" aria-hidden="true">
                <span class="icon-wheels"></span>
              </div>
            </div>
            <p class="services-two__text">
              Paint-safe cleaning, interior restoration, and finish-focused detailing for customers who want more than a standard wash.
            </p>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">
          <div class="services-two__img">
            <img
              src="{{ asset('assets/images/resources/about-focus-center.jpg') }}"
              alt="Exppress Car Wash detailing specialist performing paint-safe snow foam wash"
              loading="lazy"
              decoding="async"
            >
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="300ms">
          <div class="services-two__single">
            <div class="services-two__single-head">
              <h3 class="services-two__title">Managed branch experience</h3>
              <div class="services-two__icon" aria-hidden="true">
                <span class="icon-piston"></span>
              </div>
            </div>
            <p class="services-two__text">
              Structured branch operations help maintain pricing clarity, delivery speed, and consistent customer communication.
            </p>
          </div>
          <div class="services-two__single">
            <div class="services-two__single-head">
              <h3 class="services-two__title">Franchise expansion</h3>
              <div class="services-two__icon" aria-hidden="true">
                <span class="icon-pressure"></span>
              </div>
            </div>
            <p class="services-two__text">
              We support growth-minded operators with a brand model centered on repeatable execution and local market demand.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="testimonial-two">
    <div class="container">
      <div class="testimonial-two__inner">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-xl-6 col-lg-6">
            <div class="testimonial-two__left">
              <span class="testimonial-two__eyebrow">Our Standards</span>
              <h2 class="testimonial-two__title">What customers value</h2>
              <div class="testimonial-two__carousel owl-theme owl-carousel">
                <div class="item">
                  <div class="testimonial-two__single">
                    <div class="testimonial-two__quote" aria-hidden="true">
                      <i class="fas fa-quote-right"></i>
                    </div>
                    <div class="testimonial-two__name-box">
                      <h3 class="testimonial-two__name">Pickup and finish quality</h3>
                      <p class="testimonial-two__sub-title">Operational promise</p>
                    </div>
                    <p class="testimonial-two__text">
                      Customers expect visible cleanliness, predictable timing, and a service team that communicates clearly from booking to delivery.
                    </p>
                  </div>
                </div>
                <div class="item">
                  <div class="testimonial-two__single">
                    <div class="testimonial-two__quote" aria-hidden="true">
                      <i class="fas fa-quote-right"></i>
                    </div>
                    <div class="testimonial-two__name-box">
                      <h3 class="testimonial-two__name">Consistency across branches</h3>
                      <p class="testimonial-two__sub-title">Brand promise</p>
                    </div>
                    <p class="testimonial-two__text">
                      Strong SOPs matter because customers return for a dependable outcome, not just a single good wash.
                    </p>
                  </div>
                </div>
                <div class="item">
                  <div class="testimonial-two__single">
                    <div class="testimonial-two__quote" aria-hidden="true">
                      <i class="fas fa-quote-right"></i>
                    </div>
                    <div class="testimonial-two__name-box">
                      <h3 class="testimonial-two__name">Convenient booking flow</h3>
                      <p class="testimonial-two__sub-title">Customer experience</p>
                    </div>
                    <p class="testimonial-two__text">
                      A modern service brand should make discovery, scheduling, and follow-up feel straightforward on mobile and desktop.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-6 col-lg-6">
            <div class="testimonial-two__right">
              <div class="testimonial-two__img wow fadeInUp" data-wow-delay="100ms">
                <img
                  src="{{ asset('assets/images/resources/about-customer-value.jpg') }}"
                  alt="Customer receiving keys to freshly detailed vehicle at Exppress Car Wash studio"
                  loading="lazy"
                  decoding="async"
                >
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="pricing-three">
    <div class="container">
      <div class="section-title text-center">
        <div class="section-title__tagline-box">
          <span class="section-title__tagline">Get started</span>
        </div>
        <h2 class="section-title__title">
          Choose how you want to connect with us
        </h2>
      </div>
      <div class="pricing-three__inner">
        <div class="row g-4">
          <div class="col-xl-4 col-lg-4">
            <div class="pricing-three__single">
              <div class="pricing-three__title-box">
                <h3 class="pricing-three__title">Book a wash</h3>
                <p class="pricing-three__text">
                  Reserve a slot, choose a service, and let our team handle the rest.
                </p>
              </div>
              <div class="pricing-three__price-and-icon-box">
                <div class="pricing-three__price-box">
                  <p class="pricing-three__price mb-0">Customer <span>service</span></p>
                </div>
              </div>
              <ul class="list-unstyled pricing-three__points">
                <li><div class="icon" aria-hidden="true"><span class="icon-double-arrow-right"></span></div><div class="text"><p>Quick booking flow</p></div></li>
                <li><div class="icon" aria-hidden="true"><span class="icon-double-arrow-right"></span></div><div class="text"><p>Branch and slot selection</p></div></li>
                <li><div class="icon" aria-hidden="true"><span class="icon-double-arrow-right"></span></div><div class="text"><p>Transparent service choice</p></div></li>
              </ul>
              <div class="pricing-three__btn-box">
                <a href="{{ route('booking.create') }}" class="thm-btn ecw-btn"><span class="ecw-btn__label">Book Now</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-4">
            <div class="pricing-three__single">
              <div class="pricing-three__title-box">
                <h3 class="pricing-three__title">Franchise with us</h3>
                <p class="pricing-three__text">
                  Explore expansion opportunities with a service-led operating model.
                </p>
              </div>
              <div class="pricing-three__price-and-icon-box">
                <div class="pricing-three__price-box">
                  <p class="pricing-three__price mb-0">Growth <span>partner</span></p>
                </div>
              </div>
              <ul class="list-unstyled pricing-three__points">
                <li><div class="icon" aria-hidden="true"><span class="icon-double-arrow-right"></span></div><div class="text"><p>PAN India opportunity</p></div></li>
                <li><div class="icon" aria-hidden="true"><span class="icon-double-arrow-right"></span></div><div class="text"><p>Brand-led operating support</p></div></li>
                <li><div class="icon" aria-hidden="true"><span class="icon-double-arrow-right"></span></div><div class="text"><p>Structured lead process</p></div></li>
              </ul>
              <div class="pricing-three__btn-box">
                <a href="{{ route('franchise.create') }}" class="thm-btn ecw-btn"><span class="ecw-btn__label">Apply Now</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-4">
            <div class="pricing-three__single">
              <div class="pricing-three__title-box">
                <h3 class="pricing-three__title">Browse the homepage</h3>
                <p class="pricing-three__text">
                  Return to the main landing page to explore service highlights and latest brand messaging.
                </p>
              </div>
              <div class="pricing-three__price-and-icon-box">
                <div class="pricing-three__price-box">
                  <p class="pricing-three__price mb-0">Brand <span>overview</span></p>
                </div>
              </div>
              <ul class="list-unstyled pricing-three__points">
                <li><div class="icon" aria-hidden="true"><span class="icon-double-arrow-right"></span></div><div class="text"><p>Homepage highlights</p></div></li>
                <li><div class="icon" aria-hidden="true"><span class="icon-double-arrow-right"></span></div><div class="text"><p>Service-focused storytelling</p></div></li>
                <li><div class="icon" aria-hidden="true"><span class="icon-double-arrow-right"></span></div><div class="text"><p>Updated frontend experience</p></div></li>
              </ul>
              <div class="pricing-three__btn-box">
                <a href="{{ url('/') }}" class="thm-btn ecw-btn"><span class="ecw-btn__label">Go Home</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
