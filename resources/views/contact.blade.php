@extends('layouts.main')

@section('title', 'Contact Us | Exppress Car Wash')
@section('meta_description', 'Get in touch with Exppress Car Wash for car care appointments, franchise inquiries, customer support, or feedback.')
@section('meta_keywords', 'contact exppress car wash, car detailing support, car wash customer care, noida car wash, franchise inquiry')

@push('css')
  <link rel="stylesheet" href="{{ asset('assets/css/pages/contact.css') }}?v={{ filemtime(public_path('assets/css/pages/contact.css')) }}">
@endpush

@section('content')
<div class="contact-page-wrap">
  @include('partials.page-header', [
    'title' => 'Contact Us',
    'eyebrow' => 'We Are Here For You',
    'subtitle' => 'Have questions about our car wash packages, detailing, ceramic coating, or franchise opportunities? Our support team is ready to assist you.',
    'breadcrumb' => 'Contact Us',
    'bg' => 'assets/images/resources/car-detailing-plastic-care-2024-12-13-06-56-27-utc.jpg'
  ])

  <section class="contact-page">
    <div class="container">
      <!-- Contact Info Cards -->
      <div class="row g-4 mb-5">
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 contact-info-card">
            <div class="contact-info-card__icon" aria-hidden="true">
              <i class="fas fa-phone-alt"></i>
            </div>
            <h2 class="contact-info-card__title">Call Us Anytime</h2>
            <p class="contact-info-card__desc">Toll-free customer support &amp; booking helpline across PAN India</p>
            <div class="contact-info-card__action">
              <a href="tel:+918010044000" class="contact-info-card__link">
                +91 80-100-44-000
              </a>
              <span class="contact-info-card__hint">Tap to speak with our support desk</span>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="card h-100 contact-info-card">
            <div class="contact-info-card__icon" aria-hidden="true">
              <i class="fas fa-envelope-open-text"></i>
            </div>
            <h2 class="contact-info-card__title">Email Us</h2>
            <p class="contact-info-card__desc">Send your feedback, service queries, or commercial proposals</p>
            <div class="contact-info-card__action">
              <a href="mailto:info@exppresscarwash.com" class="contact-info-card__link">
                info@exppresscarwash.com
              </a>
              <span class="contact-info-card__hint">We reply within 24 business hours</span>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-12">
          <div class="card h-100 contact-info-card">
            <div class="contact-info-card__icon" aria-hidden="true">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <h2 class="contact-info-card__title">Headquarters</h2>
            <p class="contact-info-card__desc">D-120, Sector-63, Noida – 201301, Uttar Pradesh, India</p>
            <div class="contact-info-card__action">
              <span class="contact-info-card__hours">
                <i class="far fa-clock" aria-hidden="true"></i>
                Mon – Sun: 9:00 AM – 7:00 PM
              </span>
              <span class="contact-info-card__hint">Open all 7 days of the week</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Form & Studio / Map Row -->
      <div class="row g-4 align-items-stretch" id="contact-form">
        <div class="col-lg-7">
          <div class="card contact-form-card h-100">
            <div class="contact-form-card__header">
              <span class="contact-form-card__eyebrow">Get In Touch</span>
              <h2 class="contact-form-card__title">Send Us A Message</h2>
              <p class="contact-form-card__subtitle">Fill in your details and our customer care team will get back to you within 24 hours.</p>
            </div>

            @if(session('contact_status'))
              <div class="contact-alert-success" role="status">
                <i class="fas fa-check-circle" aria-hidden="true"></i>
                <div>{{ session('contact_status') }}</div>
              </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" novalidate id="ecwContactForm">
              @csrf
              <div class="contact-form-honeypot" aria-hidden="true">
                <label for="contact-website">Leave this field empty</label>
                <input type="text" id="contact-website" name="website" tabindex="-1" autocomplete="off">
              </div>

              <div class="row g-3 g-md-4">
                <div class="col-md-6">
                  <label for="name" class="form-label">Your Name <span class="required-star" aria-hidden="true">*</span></label>
                  <input
                    type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. Rahul Sharma"
                    autocomplete="name"
                    required
                  >
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label for="phone" class="form-label">Phone Number <span class="required-star" aria-hidden="true">*</span></label>
                  <input
                    type="tel"
                    class="form-control @error('phone') is-invalid @enderror"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="e.g. +91 98765 43210"
                    inputmode="tel"
                    autocomplete="tel"
                    required
                  >
                  @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label for="email" class="form-label">Email Address <span class="required-star" aria-hidden="true">*</span></label>
                  <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="you@domain.com"
                    autocomplete="email"
                    required
                  >
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label for="subject" class="form-label">Inquiry Type</label>
                  <select class="form-select ignore @error('subject') is-invalid @enderror" id="subject" name="subject">
                    @foreach([
                      'General Inquiry' => 'General Service Inquiry',
                      'Car Wash Booking' => 'Car Wash Appointment',
                      'Ceramic Coating or PPF' => 'Ceramic Coating or PPF',
                      'Franchise Opportunity' => 'Franchise Inquiry',
                      'Rent Property' => 'Commercial Property Rental',
                      'Customer Feedback' => 'Customer Feedback',
                    ] as $value => $label)
                      <option value="{{ $value }}" @selected(old('subject', 'General Inquiry') === $value)>{{ $label }}</option>
                    @endforeach
                  </select>
                  @error('subject')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-12">
                  <label for="message" class="form-label">Your Message <span class="required-star" aria-hidden="true">*</span></label>
                  <textarea
                    class="form-control @error('message') is-invalid @enderror"
                    id="message"
                    name="message"
                    rows="5"
                    placeholder="Tell us about your vehicle, preferred service, city, or franchise inquiry..."
                    required
                  >{{ old('message') }}</textarea>
                  @error('message')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-12">
                  <div class="contact-form-footer">
                    <button type="submit" class="thm-btn ecw-btn" id="ecwContactSubmit">
                      <span class="ecw-btn__label">Submit Message</span>
                      <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                    </button>
                    <span class="contact-form-meta">
                      <i class="fas fa-shield-alt" aria-hidden="true"></i>
                      Direct support from our Noida HQ team
                    </span>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>

        <div class="col-lg-5" id="hq-map">
          <div class="contact-side-stack">
            <!-- Studio Showcase Image -->
            <div class="contact-studio-card">
              <img
                src="{{ asset('assets/images/backgrounds/contact-studio-card.jpg') }}"
                alt="Exppress Car Wash mechanized car detailing studio bay"
                loading="lazy"
                decoding="async"
              >
              <div class="contact-studio-card__overlay">
                <span class="contact-studio-card__badge">
                  <i class="fas fa-star" aria-hidden="true"></i>
                  220+ Studios PAN India
                </span>
                <h3 class="contact-studio-card__title">Exppress Car Wash — Noida HQ</h3>
                <p class="contact-studio-card__caption">Visit our corporate headquarters &amp; flagship training center in Sector-63, Noida.</p>
              </div>
            </div>

            <!-- Interactive Map Card -->
            <div class="card contact-map-card">
              <div class="contact-map-card__frame">
                <iframe
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.8360706059954!2d77.3820297762699!3d28.604689975680104!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce56627be9b15%3A0x6b9be2054ff8e9dc!2sManmachine%20Works!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin"
                  allowfullscreen=""
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"
                  title="Exppress Car Wash Headquarters Location Map">
                </iframe>
              </div>
              <div class="contact-map-card__bar">
                <div class="contact-map-card__address">
                  <span class="contact-map-card__pin" aria-hidden="true">
                    <i class="fas fa-location-dot"></i>
                  </span>
                  <div class="contact-map-card__address-text">
                    D-120, Sector-63, Noida
                    <span class="contact-map-card__address-sub">Uttar Pradesh – 201301</span>
                  </div>
                </div>
                <a
                  href="https://maps.google.com/?q=Manmachine+Works+D-120+Sector+63+Noida"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="contact-map-card__directions"
                >
                  Directions <span aria-hidden="true">&#8599;</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner', [
    'secondaryUrl' => '#hq-map',
  ])
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('ecwContactForm');
    var submitBtn = document.getElementById('ecwContactSubmit');
    if (!form || !submitBtn) return;

    form.addEventListener('submit', function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        form.classList.add('was-validated');
        var firstInvalid = form.querySelector(':invalid');
        if (firstInvalid) firstInvalid.focus();
        return;
      }
      submitBtn.disabled = true;
      var label = submitBtn.querySelector('.ecw-btn__label');
      if (label) label.textContent = 'Sending...';
    });
  });
</script>
@endpush
