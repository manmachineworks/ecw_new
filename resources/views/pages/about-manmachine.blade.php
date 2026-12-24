@extends('layouts.main')

@section('title', 'About Manmachine Group | 37+ Years of Engineering Excellence')
@section('meta_description', 'Discover Manmachine Group, founded in 1987 by Anil Sethi. Learn about our cleaning equipment manufacturing, Mafra India, Menzerna, and the Exppress Car Wash network.')
@section('meta_keywords', 'manmachine group, anil sethi, manmachine works, mafra india, menzerna india, car wash equipment manufacturers')

@push('css')
  <link rel="stylesheet" href="{{ asset('assets/css/pages/about-manmachine.css') }}?v={{ filemtime(public_path('assets/css/pages/about-manmachine.css')) }}">
@endpush

@section('content')
<div class="manmachine-page-wrap">
  @include('partials.page-header', [
    'title' => 'About Manmachine Group',
    'eyebrow' => 'Parent Company Heritage Since 1987',
    'subtitle' => 'The technological backbone and industrial manufacturing force powering Exppress Car Wash across India for nearly four decades.',
    'parent' => 'About Us',
    'parentUrl' => route('about'),
    'breadcrumb' => 'About Manmachine',
    'bg' => 'assets/images/resources/manmachine-engineering.jpg',
  ])

  <!-- Group Story -->
  <section class="manmachine-story-section">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-6">
          <div class="pe-lg-3">
            <span class="manmachine-eyebrow">Our Origins</span>
            <h2 class="manmachine-origins__title">From Industrial Cleaning Pioneers to Consumer Automotive Leaders</h2>
            <p class="manmachine-origins__copy">
              Founded in 1987 by visionary entrepreneurs <strong>Mr. Anil Sethi</strong> and <strong>Mrs. Rupali Sethi</strong>, Manmachine Group started with a bold mission: to introduce automated, mechanized industrial cleaning technology to a rapidly developing India.
            </p>
            <p class="manmachine-origins__copy">
              Over the last 37+ years, Manmachine has grown into India’s most comprehensive automotive detailing ecosystem, manufacturing world-class high-pressure washing machinery, partnering with leading European chemical titans, and building a network of over 220+ retail car care centers.
            </p>
            <div class="manmachine-founders-note">
              <i class="fas fa-award" aria-hidden="true"></i>
              <span>Nearly four decades of mechanized car care engineering across India</span>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="manmachine-glance-card">
            <div class="manmachine-glance-card__media">
              <img
                src="{{ asset('assets/images/resources/manmachine-engineering.jpg') }}"
                alt="Manmachine Group automated mechanized car wash gantry and engineering bay"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="manmachine-glance-card__body">
              <h3 class="manmachine-glance-card__heading">Manmachine At A Glance</h3>
              <div class="row g-3">
                <div class="col-6">
                  <div class="manmachine-stat-tile">
                    <div class="manmachine-stat-tile__value">1987</div>
                    <div class="manmachine-stat-tile__label">Year Established</div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="manmachine-stat-tile">
                    <div class="manmachine-stat-tile__value">220+</div>
                    <div class="manmachine-stat-tile__label">Retail Studios</div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="manmachine-stat-tile">
                    <div class="manmachine-stat-tile__value">50,000+</div>
                    <div class="manmachine-stat-tile__label">Machines Deployed</div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="manmachine-stat-tile">
                    <div class="manmachine-stat-tile__value">PAN India</div>
                    <div class="manmachine-stat-tile__label">Service Support</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Group Ecosystem -->
  <section class="manmachine-ecosystem-section">
    <div class="container">
      <div class="section-title text-center">
        <div class="section-title__tagline-box">
          <span class="section-title__tagline">The Complete Ecosystem</span>
        </div>
        <h2 class="section-title__title">Our Group Companies &amp; Brands</h2>
        <p class="manmachine-section-lead">Vertically integrated manufacturing, European chemical partnerships, and precision polishing systems supporting every Exppress studio.</p>
      </div>

      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <article class="card h-100 manmachine-brand-card">
            <div class="manmachine-brand-card__media">
              <img
                src="{{ asset('assets/images/resources/fp-studio-setup.jpg') }}"
                alt="Commercial high-pressure car wash reels and mechanized studio equipment by Manmachine Works"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="manmachine-brand-card__body">
              <div class="manmachine-brand-card__icon" aria-hidden="true">
                <i class="fas fa-cogs"></i>
              </div>
              <h3 class="manmachine-brand-card__title">Manmachine Works</h3>
              <p class="manmachine-brand-card__text">Designs and manufactures commercial high-pressure pumps, automatic wash gantries, steam jet cleaners, and underbody spray systems.</p>
              <a href="https://www.manmachineworks.com/" target="_blank" rel="noopener noreferrer" class="manmachine-brand-card__link">
                Visit Website <i class="fas fa-external-link-alt" aria-hidden="true"></i>
              </a>
            </div>
          </article>
        </div>

        <div class="col-lg-4 col-md-6">
          <article class="card h-100 manmachine-brand-card">
            <div class="manmachine-brand-card__media">
              <img
                src="{{ asset('assets/images/resources/manmachine-mafra-care.jpg') }}"
                alt="pH-balanced Italian automotive snow-foam wash and car care chemistry"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="manmachine-brand-card__body">
              <div class="manmachine-brand-card__icon" aria-hidden="true">
                <i class="fas fa-spray-can"></i>
              </div>
              <h3 class="manmachine-brand-card__title">Mafra India</h3>
              <p class="manmachine-brand-card__text">Sole importer &amp; distributor of Italy's premier automotive cosmetics brand, offering certified bio-degradable shampoos, interior protectants, and waxes.</p>
              <a href="https://www.mafraindia.com/" target="_blank" rel="noopener noreferrer" class="manmachine-brand-card__link">
                Visit Website <i class="fas fa-external-link-alt" aria-hidden="true"></i>
              </a>
            </div>
          </article>
        </div>

        <div class="col-lg-4 col-md-6">
          <article class="card h-100 manmachine-brand-card">
            <div class="manmachine-brand-card__media">
              <img
                src="{{ asset('assets/images/resources/cdf-hero-polishing.jpg') }}"
                alt="High-gloss dual-action machine polishing and paint correction"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="manmachine-brand-card__body">
              <div class="manmachine-brand-card__icon" aria-hidden="true">
                <i class="fas fa-gem"></i>
              </div>
              <h3 class="manmachine-brand-card__title">Menzerna India</h3>
              <p class="manmachine-brand-card__text">Germany's leading manufacturer of high-gloss polishing pastes, dual-action compounds, and paint correction solutions trusted by luxury automotive OEMs.</p>
              <a href="https://www.menzernaindia.com/" target="_blank" rel="noopener noreferrer" class="manmachine-brand-card__link">
                Visit Website <i class="fas fa-external-link-alt" aria-hidden="true"></i>
              </a>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner', [
    'title' => 'Own a Piece of India’s Largest Detailing Empire',
    'subtitle' => 'Partner with Manmachine Group through the Exppress Car Wash franchise model and build a profitable, technology-backed automotive business.',
    'primaryText' => 'Apply for Franchise',
    'primaryUrl' => route('franchise.page'),
  ])
</div>
@endsection
