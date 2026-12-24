@extends('layouts.main')

@section('title', 'Leadership & Team | Exppress Car Wash')
@section('meta_description', 'Meet the leadership team behind Exppress Car Wash, founded by Anil Sethi and Rupali Sethi, steering India’s largest car care franchise network.')
@section('meta_keywords', 'exppress car wash team, anil sethi, rupali sethi, car wash management, manmachine leadership')

@section('content')
  @include('partials.page-header', [
    'title' => 'Leadership & Team',
    'eyebrow' => 'The People Behind the Standard',
    'subtitle' => 'Meet the founders, technical trainers, and operations leaders driving automotive care excellence across 220+ studios in India.',
    'breadcrumb' => 'Our Team'
  ])

  <!-- Founders Section -->
  <section class="py-5">
    <div class="container">
      <div class="section-title text-center mb-5">
        <div class="section-title__tagline-box">
          <span class="section-title__tagline">Our Founders</span>
        </div>
        <h2 class="section-title__title">Visionary Leadership Since 1987</h2>
      </div>

      <div class="row g-4 justify-content-center mb-5">
        <div class="col-lg-5 col-md-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 text-center h-100" style="background: #fffdf7;">
            <div class="rounded-circle overflow-hidden mx-auto mb-3 bg-dark d-flex align-items-center justify-content-center" style="width: 140px; height: 140px;">
              <i class="fas fa-user-tie text-warning fs-1"></i>
            </div>
            <h3 class="h4 fw-bold mb-1" style="font-family: var(--crank-font-two);">Mr. Anil Sethi</h3>
            <p class="text-warning fw-semibold small text-uppercase mb-3" style="letter-spacing: 0.1em;">Founder, Chairman & Managing Director</p>
            <p class="text-muted small" style="line-height: 1.8;">
              A pioneer in India’s automotive and cleaning equipment sector with over 37 years of experience. Anil Sethi revolutionized mechanized cleaning in India and conceptualized Exppress Car Wash to bring organized, high-standard car care to everyday vehicle owners.
            </p>
          </div>
        </div>

        <div class="col-lg-5 col-md-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 text-center h-100" style="background: #fffdf7;">
            <div class="rounded-circle overflow-hidden mx-auto mb-3 bg-dark d-flex align-items-center justify-content-center" style="width: 140px; height: 140px;">
              <i class="fas fa-user-shield text-warning fs-1"></i>
            </div>
            <h3 class="h4 fw-bold mb-1" style="font-family: var(--crank-font-two);">Mrs. Rupali Sethi</h3>
            <p class="text-warning fw-semibold small text-uppercase mb-3" style="letter-spacing: 0.1em;">Co-Founder & Director</p>
            <p class="text-muted small" style="line-height: 1.8;">
              Co-founder of Manmachine Group and champion of franchise operational standardization, brand experience, and workforce empowerment. She leads the group’s corporate social initiatives and customer satisfaction metrics nationwide.
            </p>
          </div>
        </div>
      </div>

      <!-- Functional Leaders -->
      <div class="section-title text-center mb-5">
        <div class="section-title__tagline-box">
          <span class="section-title__tagline">Operations & Training</span>
        </div>
        <h2 class="section-title__title">Key Department Leads</h2>
      </div>

      <div class="row g-4">
        <div class="col-lg-3 col-md-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 text-center h-100 bg-white">
            <div class="rounded-circle bg-light mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
              <i class="fas fa-tools text-dark fs-3"></i>
            </div>
            <h4 class="h6 fw-bold mb-1">Technical Training Division</h4>
            <p class="text-muted small mb-0">Oversees the 14-day training protocol at Manmachine Academy, certifying technicians on dual-action polishers, steam extractors, and ceramic application.</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 text-center h-100 bg-white">
            <div class="rounded-circle bg-light mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
              <i class="fas fa-store text-dark fs-3"></i>
            </div>
            <h4 class="h6 fw-bold mb-1">Franchise Operations</h4>
            <p class="text-muted small mb-0">Assists new partners with site selection, civil layouts, plumbing layouts, electrical load audits, and turnkey studio launches.</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 text-center h-100 bg-white">
            <div class="rounded-circle bg-light mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
              <i class="fas fa-truck text-dark fs-3"></i>
            </div>
            <h4 class="h6 fw-bold mb-1">Chemical & Spares Supply</h4>
            <p class="text-muted small mb-0">Manages automated inventory replenishment for genuine Italian Mafra chemicals, German Menzerna pastes, and replacement pump parts.</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 text-center h-100 bg-white">
            <div class="rounded-circle bg-light mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
              <i class="fas fa-headset text-dark fs-3"></i>
            </div>
            <h4 class="h6 fw-bold mb-1">Customer Experience</h4>
            <p class="text-muted small mb-0">Monitors central booking workflows, customer reviews, warranty registrations, and quality audits across all 220+ studios.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner')
@endsection
