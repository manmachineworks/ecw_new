<section class="cta-one">
  <div class="cta-one__bg" style="background-image: url('{{ asset('assets/images/backgrounds/cta-one-bg.jpg') }}?v={{ filemtime(public_path('assets/images/backgrounds/cta-one-bg.jpg')) }}');"></div>
  <div class="container">
    <div class="cta-one__inner">
      <div class="cta-one__left">
        <div class="mb-2">
          <span class="badge bg-warning text-dark rounded-pill px-3 py-1 text-uppercase fw-bold" style="font-size: 12px; letter-spacing: 0.1em;">
            {{ $tagline ?? 'Excellence in Every Detail' }}
          </span>
        </div>
        <h2 class="cta-one__title text-white" style="font-size: clamp(30px, 4vw, 48px); line-height: 1.2;">
          {!! $title ?? 'Give Your Car The Premium <br>Care It Deserves' !!}
        </h2>
        <p class="text-white-50 mt-2 mb-0" style="max-width: 600px; font-size: 16px;">
          {{ $subtitle ?? 'From express washes to ceramic coating & PPF, find your nearest Exppress studio or book an appointment online today.' }}
        </p>
      </div>
      <div class="cta-one__btn-and-video-link mt-4 mt-lg-0">
        <div class="cta-one__btn d-flex flex-wrap align-items-center gap-3">
          <a href="{{ $primaryUrl ?? (Route::has('booking.create') ? route('booking.create') : url('/booking')) }}" class="thm-btn ecw-btn"><span class="ecw-btn__label">{{ $primaryText ?? 'Book a Wash' }}</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
          <a href="{{ $secondaryUrl ?? (Route::has('outlets.index') ? route('outlets.index') : url('/contact')) }}" class="btn btn-outline-light rounded-pill px-4 py-3 fw-semibold cta-one__secondary-btn">
            {{ $secondaryText ?? 'Locate Nearest Outlet' }}
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
