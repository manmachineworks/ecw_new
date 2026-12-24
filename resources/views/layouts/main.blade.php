@php
  $seoRecord = $adminPageSeo ?? null;
  $seoFallbackPath = 'https://www.exppresscarwash.com' . (request()->getPathInfo() === '/' ? '' : request()->getPathInfo());
  $seoFallbackDesc = 'Exppress Car Wash offers professional car wash, car detailing, ceramic coating, PPF and polishing services across India.';
  $seoFallbackImage = 'https://www.exppresscarwash.com/assets/img/og/exppress-car-wash.jpg';

  $seoTitle = ($seoRecord && filled($seoRecord->meta_title))
    ? $seoRecord->meta_title
    : trim(View::yieldContent('title', 'Exppress Car Wash'));

  $seoDescription = ($seoRecord && filled($seoRecord->meta_description))
    ? $seoRecord->meta_description
    : trim(View::yieldContent('meta_description', $seoFallbackDesc));

  $seoKeywords = ($seoRecord && filled($seoRecord->meta_keywords))
    ? $seoRecord->meta_keywords
    : trim(View::yieldContent('meta_keywords', ''));

  $seoRobots = ($seoRecord && filled($seoRecord->meta_robots))
    ? $seoRecord->meta_robots
    : trim(View::yieldContent('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'));

  $seoCanonical = ($seoRecord && filled($seoRecord->canonical_url))
    ? $seoRecord->canonical_url
    : trim(View::yieldContent('canonical', $seoFallbackPath));

  $seoOgType = ($seoRecord && filled($seoRecord->og_type))
    ? $seoRecord->og_type
    : trim(View::yieldContent('og_type', 'website'));

  $seoOgTitle = ($seoRecord && filled($seoRecord->og_title))
    ? $seoRecord->og_title
    : (trim(View::yieldContent('og_title', '')) ?: $seoTitle);

  $seoOgDescription = ($seoRecord && filled($seoRecord->og_description))
    ? $seoRecord->og_description
    : (trim(View::yieldContent('og_description', '')) ?: $seoDescription);

  $seoOgUrl = trim(View::yieldContent('og_url', '')) ?: $seoCanonical;

  $seoOgImage = ($seoRecord && filled($seoRecord->og_image))
    ? $seoRecord->resolvedImageUrl($seoRecord->og_image)
    : (trim(View::yieldContent('og_image', '')) ?: $seoFallbackImage);

  $seoTwitterTitle = ($seoRecord && filled($seoRecord->twitter_title))
    ? $seoRecord->twitter_title
    : (trim(View::yieldContent('twitter_title', '')) ?: $seoOgTitle);

  $seoTwitterDescription = ($seoRecord && filled($seoRecord->twitter_description))
    ? $seoRecord->twitter_description
    : (trim(View::yieldContent('twitter_description', '')) ?: $seoOgDescription);

  $seoTwitterImage = ($seoRecord && filled($seoRecord->twitter_image))
    ? $seoRecord->resolvedImageUrl($seoRecord->twitter_image)
    : (trim(View::yieldContent('twitter_image', '')) ?: $seoOgImage);

  $seoSchemaJson = ($seoRecord && filled($seoRecord->schema_json))
    ? $seoRecord->schema_json
    : null;

  $seoAutoGraph = app(\App\Services\PageSeoSchemaService::class)->buildGraph(
    request(),
    $seoTitle,
    $seoDescription,
    $seoCanonical,
    $seoOgImage,
    $seoRecord,
    ! View::hasSection('disable_auto_breadcrumb_schema')
  );
@endphp
<!DOCTYPE html>
<html lang="en-IN">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#F0CB29" />
  <title>{{ $seoTitle }}</title>

  <!-- Favicons -->
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicons/apple-touch-icon.png') }}" />
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicons/favicon-32x32.png') }}" />
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicons/favicon-16x16.png') }}" />
  <link rel="manifest" href="{{ asset('assets/images/favicons/site.webmanifest') }}" />

  <!-- Core SEO Metadata (Admin-managed with Blade fallbacks) -->
  <meta name="description" content="{{ $seoDescription }}" />
  @if($seoKeywords !== '')
  <meta name="keywords" content="{{ $seoKeywords }}" />
  @endif
  <meta name="robots" content="{{ $seoRobots }}" />
  <link rel="canonical" href="{{ $seoCanonical }}" />

  <!-- Open Graph Metadata -->
  <meta property="og:type" content="{{ $seoOgType }}" />
  <meta property="og:site_name" content="Exppress Car Wash" />
  <meta property="og:locale" content="en_IN" />
  <meta property="og:title" content="{{ $seoOgTitle }}" />
  <meta property="og:description" content="{{ $seoOgDescription }}" />
  <meta property="og:url" content="{{ $seoOgUrl }}" />
  <meta property="og:image" content="{{ $seoOgImage }}" />

  <!-- Twitter Card Metadata -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:site" content="@Exppressoffical" />
  <meta name="twitter:title" content="{{ $seoTwitterTitle }}" />
  <meta name="twitter:description" content="{{ $seoTwitterDescription }}" />
  <meta name="twitter:image" content="{{ $seoTwitterImage }}" />

  <!-- Structured Data (Organization, WebSite, WebPage & BreadcrumbList JSON-LD) -->
  <script type="application/ld+json">{!! json_encode($seoAutoGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
  @if($seoSchemaJson)
  <script type="application/ld+json">{!! $seoSchemaJson !!}</script>
  @endif

  <!-- Resource Hints for Core Web Vitals (LCP / FCP) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />
  <link rel="dns-prefetch" href="https://cdn.jsdelivr.net" />

  <!-- Optimized Brand Fonts (display=swap prevents invisible text) -->
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <!-- Critical Layout & Theme Styles -->
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

  <!-- Non-blocking Deferred Plugin Styles (improves FCP & LCP) -->
  <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}" media="print" onload="this.media='all'" />
  <link rel="stylesheet" href="{{ asset('assets/css/custom-animate.css') }}" media="print" onload="this.media='all'" />
  <link rel="stylesheet" href="{{ asset('assets/css/jarallax.css') }}" media="print" onload="this.media='all'" />
  <link rel="stylesheet" href="{{ asset('assets/css/jquery.magnific-popup.css') }}" media="print" onload="this.media='all'" />
  <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}" media="print" onload="this.media='all'" />
  <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}" media="print" onload="this.media='all'" />
  <link rel="stylesheet" href="{{ asset('assets/css/odometer.min.css') }}" media="print" onload="this.media='all'" />
  <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}" media="print" onload="this.media='all'" />
  <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}" media="print" onload="this.media='all'" />
  <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}" media="print" onload="this.media='all'" />
  <noscript>
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}" />
  </noscript>

  <!-- Module & Template Styles -->
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/slider.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/footer.css') }}?v={{ filemtime(public_path('assets/css/module-css/footer.css')) }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/counter.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/services.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/about.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/brand.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/gallery.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/faq.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/testimonial.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/team.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/contact.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/blog.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/sliding-text.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/cta.css') }}?v={{ filemtime(public_path('assets/css/module-css/cta.css')) }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/feature.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/banner.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/why-choose.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/page-header.css') }}?v={{ filemtime(public_path('assets/css/module-css/page-header.css')) }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/module-css/pricing.css') }}" />

  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/dark.css') }}" />

  @stack('css')
  <link rel="stylesheet" href="{{ asset('assets/css/default.css') }}?v={{ filemtime(public_path('assets/css/default.css')) }}">
</head>

<body class="custom-cursor body-bg-color">
  <a class="visually-hidden-focusable position-fixed top-0 start-0 m-2 px-3 py-2 bg-warning text-dark fw-bold rounded shadow" style="z-index: 10000;" href="#page-main-content">Skip to main content</a>
  <div class="custom-cursor__cursor" aria-hidden="true"></div>
  <div class="custom-cursor__cursor-two" aria-hidden="true"></div>

  @include('partials.header')

  <div class="page-wrapper" id="page-main-content">
    @yield('content')
    @include('partials.footer')
  </div>

  <!-- Deferred Scripts (non-blocking HTML parse, ordered execution for INP & LCP) -->
  <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/jarallax.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/jquery.ajaxchimp.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/jquery.appear.min.js') }}" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js" defer></script>
  <script src="{{ asset('assets/js/jquery.circle-progress.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/isotope.js') }}" defer></script>
  <script src="{{ asset('assets/js/jquery.validate.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/wNumb.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/wow.js') }}" defer></script>
  <script src="{{ asset('assets/js/owl.carousel.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/jquery-ui.js') }}" defer></script>
  <script src="{{ asset('assets/js/odometer.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/jquery-sidebar-content.js') }}" defer></script>
  <script src="{{ asset('assets/js/marquee.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/gsap/gsap.js') }}" defer></script>
  <script src="{{ asset('assets/js/gsap/ScrollTrigger.js') }}" defer></script>
  <script src="{{ asset('assets/js/gsap/SplitText.js') }}" defer></script>
  <script src="{{ asset('assets/js/aos.js') }}" defer></script>
  <script src="{{ asset('assets/js/script.js') }}" defer></script>

  @stack('scripts')
</body>

</html>
