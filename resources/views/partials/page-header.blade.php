<section class="page-header">
  <div class="page-header__wrap">
    <div class="page-header__shape-1" style="background-image: url('{{ asset($bg ?? 'assets/images/resources/car-detailing-plastic-care-2024-12-13-06-56-27-utc.jpg') }}');" aria-hidden="true"></div>
    <div class="page-header__shape-2" aria-hidden="true"></div>
    <div class="page-header__shape-3" aria-hidden="true"></div>
    <div class="page-header__shape-4" aria-hidden="true"></div>
    <div class="container">
      <div class="page-header__inner text-center">
        @if(!empty($eyebrow))
          <div class="mb-3">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 text-uppercase fw-bold" style="letter-spacing: 0.1em; font-size: 13px;">
              {{ $eyebrow }}
            </span>
          </div>
        @endif
        <h1>{{ $title }}</h1>
        @if(!empty($subtitle))
          <p class="text-white-50 mx-auto mb-4" style="max-width: 720px; font-size: 17px; line-height: 1.6;">
            {{ $subtitle }}
          </p>
        @endif
        <nav class="thm-breadcrumb__box" aria-label="Breadcrumb">
          <ol class="thm-breadcrumb list-unstyled mb-0">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li aria-hidden="true"><span>/</span></li>
            @if(!empty($parent) && !empty($parentUrl))
              <li><a href="{{ $parentUrl }}">{{ $parent }}</a></li>
              <li aria-hidden="true"><span>/</span></li>
            @endif
            <li aria-current="page"><span>{{ $breadcrumb ?? $title }}</span></li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>
