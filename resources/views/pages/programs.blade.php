@extends('layouts.main')

@section('title', 'Car Wash Packages & Programs | Exppress Car Wash')
@section('meta_description', 'Explore Exppress Car Wash programs including Exppress 1, 2, 3 and UCC. Compare cleaning options, watch service videos and find your nearest outlet.')
@section('og_image', url('/assets/images/resources/manmachine-engineering.jpg'))
@section('twitter_image', url('/assets/images/resources/manmachine-engineering.jpg'))

@push('css')
<link rel="preload" as="image" href="{{ asset('assets/images/resources/manmachine-engineering.jpg') }}">
<link rel="stylesheet" href="{{ asset('assets/css/programs.css') }}?v={{ filemtime(public_path('assets/css/programs.css')) }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/js/programs.js') }}?v={{ filemtime(public_path('assets/js/programs.js')) }}" defer></script>
@endpush

@section('content')
@php
    $needs = [
        [
            'icon' => 'fa-shield-halved',
            'title' => 'Regular Upkeep',
            'desc' => 'Keep your car clean, fresh, and presentable with everyday car wash programs.',
            'cta' => 'Book a Quick Wash',
            'href' => '#block-exppress-1',
        ],
        [
            'icon' => 'fa-spray-can-sparkles',
            'title' => 'Extra Cleaning',
            'desc' => 'A more detailed clean for better hygiene, shine, and all-round freshness.',
            'cta' => 'Explore Deep Cleaning',
            'href' => '#block-exppress-2',
        ],
        [
            'icon' => 'fa-car-side',
            'title' => 'Periodic Deep Care',
            'desc' => 'Restore cleanliness, protect surfaces, and maintain your car’s long-term look and value.',
            'cta' => 'View Care Programs',
            'href' => '#block-exppress-3',
        ],
        [
            'icon' => 'fa-gem',
            'title' => 'Premium Detailing',
            'desc' => 'Advanced detailing for a showroom-like finish and enhanced protection.',
            'cta' => 'Explore Detailing',
            'href' => route('services.detailing'),
        ],
    ];

    $programs = [
        [
            'id' => 'block-exppress-1',
            'step' => '01',
            'badge_num' => '1',
            'tier_title' => 'Quick & Regular Clean',
            'duration' => '(~ 15-20 min)',
            'gauge_angle' => -50,
            'gauge_offset' => 66,
            'name' => 'Exppress 1',
            'kicker' => 'Quick • Essential • Convenient',
            'highlights' => [
                'A quick and thorough wash for everyday cleanliness',
                'Exterior wash and wipe-down',
                'Removes dust, dirt and surface grime',
                'Ideal for regular upkeep',
            ],
            'card_cta' => 'View Exppress 1 Details',
            'detail_desc' => 'A quick and thorough exterior cleaning program to keep your car looking neat and fresh — ideal for regular upkeep and everyday road grime removal.',
            'chips' => ['Exterior Wash', 'Wash & Clean', 'Everyday Care'],
            'book_cta' => 'Book Exppress 1',
            'image' => 'assets/images/resources/fp-studio-setup.jpg',
            'alt' => 'Freshly washed car inside a bright mechanized Exppress Car Wash studio bay',
            'featured' => false,
            'reverse' => false,
        ],
        [
            'id' => 'block-exppress-2',
            'step' => '02',
            'badge_num' => '2',
            'tier_title' => 'Enhanced Clean',
            'duration' => '(~ 30-35 min)',
            'gauge_angle' => -15,
            'gauge_offset' => 46,
            'name' => 'Exppress 2',
            'kicker' => 'Enhanced • Thorough • More Complete',
            'highlights' => [
                'A more complete cleaning for a fresher and neater car',
                'Exterior + interior cleaning',
                'Helps remove everyday dirt and cabin dust',
                'A great choice for a cleaner, more comfortable drive',
            ],
            'card_cta' => 'View Exppress 2 Details',
            'detail_desc' => 'A more complete cleaning program that covers both exterior foam wash and cabin vacuuming, giving you a fresher and more comfortable feel on every drive.',
            'chips' => ['Exterior & Interior Cleaning', 'Dust & Dirt Removal', 'All-Round Freshness'],
            'book_cta' => 'Book Exppress 2',
            'image' => 'assets/images/resources/manmachine-mafra-care.jpg',
            'alt' => 'Technician applying rich active snow foam onto a car in an Exppress Car Wash studio',
            'featured' => false,
            'reverse' => true,
        ],
        [
            'id' => 'block-exppress-3',
            'step' => '03',
            'badge_num' => '3',
            'tier_title' => 'Deep Clean & Care',
            'duration' => '(~ 45-60 min)',
            'gauge_angle' => 22,
            'gauge_offset' => 24,
            'name' => 'Exppress 3',
            'kicker' => 'Deep Clean • Detailed • Refreshing',
            'highlights' => [
                'A thorough, top-to-bottom clean for a refreshed look and feel',
                'Detailed interior and exterior cleaning, including tricky areas',
                'Helps remove stubborn dirt and improve overall hygiene',
                'Ideal for periodic deep cleaning',
            ],
            'card_cta' => 'View Exppress 3 Details',
            'detail_desc' => 'A thorough deep-cleaning program with detailed attention to both exterior finish and cabin vents, helping remove stubborn dirt and restore a refreshed look and feel.',
            'chips' => ['Detailed Cleaning', 'Interior & Exterior Care', 'Improved Hygiene'],
            'book_cta' => 'Book Exppress 3',
            'image' => 'assets/images/cleaning-process/interior.webp',
            'alt' => 'Technician detailing car dashboard and cabin console with precision brush',
            'featured' => true,
            'reverse' => false,
        ],
        [
            'id' => 'block-exppress-ucc',
            'step' => '04',
            'badge_num' => 'UCC',
            'tier_title' => 'Ultimate Complete Care',
            'duration' => '(~ 60-90 min)',
            'gauge_angle' => 56,
            'gauge_offset' => 4,
            'name' => 'Exppress UCC',
            'kicker' => 'Ultimate Care • Protection • Premium Finish',
            'highlights' => [
                'Our most comprehensive car care program',
                'Full exterior, underbody and interior cleaning with added protection',
                'Helps maintain shine, hygiene and long-term value',
                'The complete care solution for a truly refreshed ride',
            ],
            'card_cta' => 'View Exppress UCC Details',
            'detail_desc' => 'Our most comprehensive car care program combining full exterior, high-pressure underbody, and interior cleaning with lasting surface protection for a truly refreshed car.',
            'chips' => ['Full Exterior & Interior', 'Underbody & Protection', 'Longer Lasting Shine'],
            'book_cta' => 'Book Exppress UCC',
            'image' => 'assets/images/resources/concept-water-recycling.jpg',
            'alt' => 'High-pressure mechanized wash gantry and underbody rinse bay at Exppress Car Wash',
            'featured' => false,
            'reverse' => true,
        ],
    ];

    $advisory = [
        [
            'num' => '01',
            'title' => 'What needs cleaning?',
            'desc' => 'Choose a clean and fresh look, remove everyday dirt, or go for a more detailed refresh.',
        ],
        [
            'num' => '02',
            'title' => 'How clean should it be?',
            'desc' => 'A quick express wash, a more thorough clean, or a complete deep-care experience?',
        ],
        [
            'num' => '03',
            'title' => 'What’s your time for it?',
            'desc' => 'Pick a program that fits your schedule — from a quick wash to a more detailed session.',
        ],
    ];

    $benefits = [
        [
            'icon' => 'fa-gem',
            'title' => 'Consistent Quality',
            'desc' => 'Standardized processes and trained professionals for a great clean, every time.',
        ],
        [
            'icon' => 'fa-gears',
            'title' => 'Professional Equipment',
            'desc' => 'Advanced, vehicle-safe machinery and cleaning products for better, safer results.',
        ],
        [
            'icon' => 'fa-award',
            'title' => 'Real Care, Lasting Results',
            'desc' => 'Goes beyond just cleaning by helping maintain appearance, hygiene, and long-term value.',
        ],
        [
            'icon' => 'fa-location-dot',
            'title' => 'Multiple Outlets',
            'desc' => 'A growing network of 220+ outlets for a consistent car care experience PAN India.',
        ],
    ];

    $videos = [
        [
            'id' => 'VX8HC2b_Mik',
            'duration' => '03:24',
            'label' => 'Professional Car Wash',
            'subtitle' => 'A closer look at our expert car wash process',
            'title' => 'Professional Car Wash • Car Wash Video • Car Care Business • Exppress Car Wash',
        ],
        [
            'id' => 'ivDB05P5t0U',
            'duration' => '02:15',
            'label' => 'Automatic Wash Setup',
            'subtitle' => 'See our modern automated wash system in action',
            'title' => 'Automatic Car Wash System | Manmachine Works (Introduced 1st time in India)',
        ],
        [
            'id' => 'zqhc1D2L0mk',
            'duration' => '04:12',
            'label' => 'Studio Walkthrough',
            'subtitle' => 'Explore our steam wash and studio facilities',
            'title' => 'The Best Way To PROFESSIONAL STEAM CAR WASH | Exppress Car Wash',
        ],
        [
            'id' => 'r4mpUFS2XbU',
            'duration' => '05:48',
            'label' => 'Detailed Car Care',
            'subtitle' => 'How we deliver a deep, showroom-refreshed finish',
            'title' => 'Exppress Car Wash Studio Process Tour',
        ],
    ];

    $faqs = [
        [
            'q' => 'What is included in each wash program?',
            'a' => 'Depending on the program and outlet, services cover mechanized exterior foam washing, interior vacuuming, wheel and underbody care, dashboard conditioning, and protective finishing. Confirm the exact checklist at your local Exppress outlet before booking.',
        ],
        [
            'q' => 'How do I choose the right program for my car?',
            'a' => 'Start with Exppress 1 for quick routine exterior upkeep, Exppress 2 for balanced exterior and cabin cleaning, Exppress 3 for periodic deep interior and exterior care, or Exppress UCC for comprehensive complete care including underbody cleaning.',
        ],
        [
            'q' => 'Are the cleaning products safe for my car’s paint?',
            'a' => 'Yes. Exppress Car Wash studios use pH-neutral, biodegradable Mafra Italy automotive shampoos, plush microfiber towels, and calibrated high-pressure equipment engineered to protect clear coats and trims.',
        ],
        [
            'q' => 'How long does each program take?',
            'a' => 'Exppress 1 typically takes 15–20 minutes, Exppress 2 takes 30–35 minutes, Exppress 3 takes 45–60 minutes, and Exppress UCC takes 60–90 minutes depending on vehicle size and bay availability.',
        ],
        [
            'q' => 'Do I need to book in advance?',
            'a' => 'Walk-ins are welcome at most outlets, though booking ahead online or calling your nearest studio guarantees your preferred wash slot and helps you confirm local pricing for your car category.',
        ],
    ];

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static function (array $item): array {
            return [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $item['a'],
                ],
            ];
        }, $faqs),
    ];
@endphp

@push('scripts')
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

<main id="main-content" class="ecw-programs">
    {{-- 1. DARK HERO WITH STUDIO BACKGROUND IMAGE & DECORATIVE SHAPES --}}
    <section class="ep-hero" aria-label="Exppress Car Wash Programs Overview">
        <div class="ep-hero__bg" style="background-image: url('{{ asset('assets/images/resources/about-hero-studio.jpg') }}');" aria-hidden="true"></div>
        <span class="ep-shape-rings ep-shape-rings--hero" aria-hidden="true"></span>
        <span class="ep-shape-ribbon ep-shape-ribbon--hero" aria-hidden="true"></span>

        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="ep-hero__pill">Professional Car Care</span>

                    <h1>
                        Car Wash Packages for
                        <span class="d-inline-block">Every <span class="ep-highlight">Cleaning Need.</span></span>
                    </h1>

                    <p class="ep-hero__lead">
                        From quick exterior washes to deep interior cleaning, our expert car wash programs are designed to keep your car spotless, protected, and always road-ready.
                    </p>

                    <div class="ecw-actions mb-4">
                        <a class="ecw-btn ep-btn--yellow" href="#programs-overview">
                            <span class="ecw-btn__label">Explore Our Services</span>
                            <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                        </a>
                        <a class="ecw-btn ep-btn--ghost" href="{{ route('outlets.index') }}">
                            <i class="fa-solid fa-location-dot ep-btn__icon" aria-hidden="true"></i>
                            <span class="ecw-btn__label">Find a Nearby Outlet</span>
                        </a>
                    </div>

                    <div class="ep-hero-trust" aria-label="Service highlights">
                        <span><i class="fa-solid fa-bolt" aria-hidden="true"></i> Fast Service</span>
                        <span><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Safe &amp; Reliable</span>
                        <span><i class="fa-solid fa-award" aria-hidden="true"></i> Premium Car Care</span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="ep-hero-visual">
                        <div class="ep-hero-slant-frame">
                            <div class="ep-hero-slant-frame__inner">
                                <img
                                    src="{{ asset('assets/images/resources/manmachine-engineering.jpg') }}"
                                    alt="Luxury sedan undergoing automated high-pressure wash inside an Exppress Car Wash studio"
                                    fetchpriority="high"
                                    decoding="async"
                                >
                            </div>
                        </div>
                        <div class="ep-hero-badge" aria-label="220 plus studios across India">
                            <strong>220+</strong>
                            <span>Studios PAN India</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. CHOOSE THE RIGHT SERVICE (THEME 4-COLUMN BOOTSTRAP GRID) --}}
    <section class="ep-section ep-section--white" aria-labelledby="ep-needs-heading">
        <span class="ep-shape-ribbon ep-shape-ribbon--light-right" aria-hidden="true"></span>
        <div class="container position-relative">
            <div class="row align-items-end justify-content-between g-3 mb-5">
                <div class="col-lg-7">
                    <div class="ep-eyebrow-row">
                        <span class="ep-eyebrow-bar" aria-hidden="true"></span>
                        <span class="ep-eyebrow">Choose the Right Service</span>
                    </div>
                    <h2 id="ep-needs-heading">What does your car need today?</h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <p class="ep-subcopy ms-lg-auto">
                        Simply match the care your vehicle needs — from regular cleaning to complete deep care.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($needs as $need)
                    <div class="col-lg-3 col-sm-6">
                        <article class="ep-card ep-need-card h-100 d-flex flex-column">
                            <div class="ep-icon-box" aria-hidden="true">
                                <i class="fa-solid {{ $need['icon'] }}"></i>
                            </div>
                            <h3>{{ $need['title'] }}</h3>
                            <p class="flex-grow-1 mb-4">{{ $need['desc'] }}</p>
                            <a class="ep-pill-cta w-100" href="{{ $need['href'] }}">
                                <span>{{ $need['cta'] }}</span>
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. EXPLORE OUR WASH PROGRAMS (4 GAUGE CARDS + SOFT DECORATIVE SHAPES) --}}
    <section class="ep-section ep-section--soft" id="programs-overview" aria-labelledby="ep-overview-heading">
        <span class="ep-shape-ribbon ep-shape-ribbon--light-left" aria-hidden="true"></span>
        <div class="container position-relative">
            <div class="row align-items-end justify-content-between g-3 mb-5">
                <div class="col-lg-7">
                    <div class="ep-eyebrow-row">
                        <span class="ep-eyebrow-bar" aria-hidden="true"></span>
                        <span class="ep-eyebrow">Car Wash Programs</span>
                    </div>
                    <h2 id="ep-overview-heading">Explore our wash programs.</h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <p class="ep-subcopy ms-lg-auto">
                        Tailored care solutions, from quick exterior washes to advanced programs with added protection.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($programs as $program)
                    <div class="col-lg-3 col-sm-6">
                        <article class="ep-card ep-program-card {{ $program['featured'] ? 'ep-program-card--featured' : '' }} h-100 d-flex flex-column">
                            @if ($program['featured'])
                                <span class="ep-popular-tag">Most Popular</span>
                            @endif

                            <div class="ep-program-card__head d-flex align-items-start justify-content-between">
                                <div>
                                    <span class="ep-program-card__brand">Exppress</span>
                                    <span class="ep-program-card__num">{{ $program['badge_num'] }}</span>
                                </div>
                                <div class="ep-gauge" aria-hidden="true">
                                    <svg viewBox="0 0 84 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10 42 A32 32 0 0 1 74 42" stroke="#EFECE2" stroke-width="7" stroke-linecap="round"/>
                                        <path d="M10 42 A32 32 0 0 1 74 42" stroke="#F0CB29" stroke-width="7" stroke-linecap="round" stroke-dasharray="101" stroke-dashoffset="{{ $program['gauge_offset'] }}"/>
                                        <g transform="rotate({{ $program['gauge_angle'] }} 42 42)">
                                            <line x1="42" y1="42" x2="42" y2="17" stroke="#171717" stroke-width="2.6" stroke-linecap="round"/>
                                        </g>
                                        <circle cx="42" cy="42" r="4" fill="#171717"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="mb-3">
                                <h3 class="ep-program-card__tier">{{ $program['tier_title'] }}</h3>
                                <span class="ep-program-card__duration">{{ $program['duration'] }}</span>
                            </div>

                            <ul class="ep-check-list flex-grow-1 mb-4" aria-label="{{ $program['name'] }} highlights">
                                @foreach ($program['highlights'] as $item)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <a class="ep-pill-cta w-100 mt-auto" href="#{{ $program['id'] }}">
                                <span>{{ $program['card_cta'] }}</span>
                            </a>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="ep-notice mt-4" role="note">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <p>Program names, included services, pricing and availability may vary by outlet. Please check with your nearest Exppress Car Wash studio for details.</p>
            </div>
        </div>
    </section>

    {{-- 4. ADVISORY STRIP (HORIZONTAL 3-STEP BAR + CTA) --}}
    <section class="ep-advisory-band" id="compare-programs" aria-labelledby="ep-advisory-heading">
        <span class="ep-shape-orb" aria-hidden="true"></span>
        <div class="container position-relative">
            <div class="mb-4">
                <div class="ep-eyebrow-row">
                    <span class="ep-eyebrow-bar" aria-hidden="true"></span>
                    <span class="ep-eyebrow">Our Car Wash Program Advisory</span>
                </div>
                <h2 id="ep-advisory-heading">A few questions. A clearer choice.</h2>
            </div>

            <div class="row align-items-center g-4">
                <div class="col-xl-9">
                    <div class="row g-4">
                        @foreach ($advisory as $step)
                            <div class="col-md-4">
                                <article class="ep-advisory-item h-100">
                                    <span class="ep-advisory-item__num" aria-hidden="true">{{ $step['num'] }}</span>
                                    <h3>{{ $step['title'] }}</h3>
                                    <p>{{ $step['desc'] }}</p>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-xl-3 text-xl-end">
                    <a class="ecw-btn ep-btn--yellow" href="{{ route('contact') }}">
                        <span class="ecw-btn__label">Help Me Choose</span>
                        <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. ALTERNATING SPLIT PROGRAM SHOWCASES --}}
    <section class="ep-section ep-section--white" aria-label="In-depth wash program details">
        <div class="container">
            <div class="d-flex flex-column gap-4">
                @foreach ($programs as $program)
                    <article class="ep-detail-card" id="{{ $program['id'] }}">
                        <div class="row g-0 align-items-stretch">
                            <div class="col-lg-6 {{ $program['reverse'] ? 'order-lg-2' : '' }}">
                                <div class="ep-detail-card__body h-100 d-flex flex-column justify-content-center">
                                    <span class="ep-detail-card__watermark" aria-hidden="true">{{ $program['step'] }}</span>
                                    <span class="ep-detail-card__kicker">{{ $program['kicker'] }}</span>
                                    <h2>{{ $program['name'] }}</h2>
                                    <p class="ep-detail-card__lead">{{ $program['detail_desc'] }}</p>

                                    <ul class="ep-detail-chips" aria-label="{{ $program['name'] }} key features">
                                        @foreach ($program['chips'] as $chip)
                                            <li>
                                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                                <span>{{ $chip }}</span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <div class="ecw-actions">
                                        <a class="ecw-btn ep-btn--yellow ep-btn--sm" href="{{ route('booking.create') }}">
                                            <span class="ecw-btn__label">{{ $program['book_cta'] }}</span>
                                            <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                                        </a>
                                        <a class="ep-pill-outline" href="{{ route('outlets.index') }}">
                                            <span>Find an Outlet</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 {{ $program['reverse'] ? 'order-lg-1' : '' }}">
                                <div class="ep-detail-card__media h-100">
                                    <img
                                        src="{{ asset($program['image']) }}"
                                        alt="{{ $program['alt'] }}"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. DARK ADVANTAGE BAND WITH BACKGROUND IMAGE & DIAGONAL SHAPES --}}
    <section class="ep-section ep-section--dark" aria-labelledby="ep-why-heading">
        <div class="ep-section__bg" style="background-image: url('{{ asset('assets/images/resources/car-detailing-plastic-care-2024-12-13-06-56-27-utc.jpg') }}');" aria-hidden="true"></div>
        <span class="ep-shape-rings ep-shape-rings--dark" aria-hidden="true"></span>
        <span class="ep-dark-corner ep-dark-corner--tl" aria-hidden="true"></span>
        <span class="ep-dark-corner ep-dark-corner--br" aria-hidden="true"></span>

        <div class="container position-relative">
            <div class="row align-items-end justify-content-between g-3 mb-5">
                <div class="col-lg-7">
                    <div class="ep-eyebrow-row">
                        <span class="ep-eyebrow-bar" aria-hidden="true"></span>
                        <span class="ep-eyebrow ep-eyebrow--light">The Exppress Car Wash Advantage</span>
                    </div>
                    <h2 id="ep-why-heading" class="text-white">Why choose a professional wash?</h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <p class="ep-subcopy ep-subcopy--light ms-lg-auto">
                        A trained and organized car care experience, designed for consistent quality, convenience, and long-term vehicle care.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($benefits as $benefit)
                    <div class="col-lg-3 col-sm-6">
                        <article class="ep-benefit-card h-100">
                            <div class="ep-icon-box ep-icon-box--dark" aria-hidden="true">
                                <i class="fa-solid {{ $benefit['icon'] }}"></i>
                            </div>
                            <h3>{{ $benefit['title'] }}</h3>
                            <p>{{ $benefit['desc'] }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. SEE THE WASH IN ACTION (4-CARD VIDEO GALLERY) --}}
    <section class="ep-section ep-section--white" id="wash-videos" aria-labelledby="ep-videos-heading">
        <div class="container">
            <div class="row align-items-end justify-content-between g-3 mb-5">
                <div class="col-lg-7">
                    <div class="ep-eyebrow-row">
                        <span class="ep-eyebrow-bar" aria-hidden="true"></span>
                        <span class="ep-eyebrow">See the Experience</span>
                    </div>
                    <h2 id="ep-videos-heading">See the wash in action.</h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <p class="ep-subcopy ms-lg-auto">
                        Watch our car wash programs in action, from cleaning and detailing to the final, refreshed look.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($videos as $video)
                    <div class="col-lg-3 col-sm-6">
                        <article class="ep-video-card h-100">
                            <a
                                class="ep-video-poster"
                                href="https://www.youtube.com/watch?v={{ $video['id'] }}"
                                data-ep-video="{{ $video['id'] }}"
                                data-ep-title="{{ $video['title'] }}"
                                aria-label="Play video: {{ $video['label'] }}"
                            >
                                <img
                                    src="{{ asset('assets/images/programs/' . $video['id'] . '.jpg') }}"
                                    alt="{{ $video['label'] }} demonstration preview"
                                    width="480"
                                    height="360"
                                    loading="lazy"
                                    decoding="async"
                                >
                                <span class="ep-video-play" aria-hidden="true">
                                    <i class="fa-solid fa-play"></i>
                                </span>
                                <span class="ep-video-duration" aria-hidden="true">{{ $video['duration'] }}</span>
                            </a>
                            <h3>{{ $video['label'] }}</h3>
                            <p>{{ $video['subtitle'] }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. FAQ ACCORDION & DARK PLAN YOUR VISIT CARD --}}
    <section class="ep-section ep-section--soft pb-5" id="faq-section" aria-labelledby="ep-faq-heading">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <h2 id="ep-faq-heading" class="mb-4">Questions about our wash programs?</h2>

                    <div class="d-flex flex-column gap-2">
                        @foreach ($faqs as $faq)
                            <details class="ep-faq-item" @if ($loop->first) open @endif id="ep-faq-{{ $loop->iteration }}">
                                <summary>
                                    <span>{{ $faq['q'] }}</span>
                                    <span class="ep-faq-item__icon" aria-hidden="true">
                                        <i class="fa-solid fa-plus"></i>
                                    </span>
                                </summary>
                                <div class="ep-faq-item__body">
                                    <p>{{ $faq['a'] }}</p>
                                </div>
                            </details>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5">
                    <aside class="ep-visit-card" aria-labelledby="ep-visit-heading">
                        <span class="ep-shape-rings ep-shape-rings--card" aria-hidden="true"></span>
                        <div class="position-relative">
                            <span class="ep-eyebrow ep-eyebrow--light d-block mb-2">Plan Your Visit</span>
                            <h2 id="ep-visit-heading" class="text-white mb-4">Let’s find the right care for your car.</h2>

                            <ul class="ep-check-list ep-check-list--light mb-4">
                                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Get guidance on choosing the right program</span></li>
                                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Know more about services and pricing</span></li>
                                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Check outlet availability in your area</span></li>
                                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Schedule your car wash visit</span></li>
                            </ul>

                            <a class="ecw-btn ep-btn--yellow mb-3" href="{{ route('contact') }}">
                                <span class="ecw-btn__label">Contact Our Team</span>
                                <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                            </a>

                            <div class="ep-visit-contact">
                                <a href="tel:+918010044000"><i class="fa-solid fa-phone" aria-hidden="true"></i> +91 80-100-44-000</a>
                                <span>|</span>
                                <a href="mailto:info@exppresscarwash.com">info@exppresscarwash.com</a>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. COMPACT DARK OUTLET LOCATOR BANNER --}}
    <section class="ep-closing-section" id="nearest-studio" aria-labelledby="ep-closing-heading">
        <div class="container">
            <div class="ep-closing-card">
                <span class="ep-closing-card__accent" aria-hidden="true"></span>
                <div class="row align-items-center g-4 position-relative">
                    <div class="col-lg-6">
                        <span class="ep-eyebrow ep-eyebrow--light d-block mb-2">Find a Studio Near You</span>
                        <h2 id="ep-closing-heading" class="text-white mb-2">Choose your wash. Find your Exppress outlet.</h2>
                        <p class="ep-subcopy ep-subcopy--light">With 220+ studios, premium car care is always within reach.</p>
                    </div>
                    <div class="col-lg-4">
                        <a class="ecw-btn ep-btn--yellow" href="{{ route('outlets.index') }}">
                            <span class="ecw-btn__label">Find the Nearest Outlet</span>
                            <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ACCESSIBLE VIDEO LIGHTBOX DIALOG --}}
    <dialog class="ep-video-dialog" aria-labelledby="ep-video-title">
        <div class="ep-dialog-top">
            <h2 id="ep-video-title" class="text-white">Car wash video</h2>
            <button type="button" class="ep-video-close" aria-label="Close video">Close &times;</button>
        </div>
        <div class="ep-player"></div>
        <a class="ep-youtube-fallback" href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer">
            Watch on YouTube if playback is unavailable &#8599;
        </a>
    </dialog>

    {{-- MOBILE STICKY BOTTOM BAR (<= 767px) --}}
    <nav class="ep-mobile-bar" aria-label="Quick wash actions">
        <div class="d-flex align-items-center gap-3">
            <a class="ep-mobile-bar__link ep-mobile-bar__link--active" href="#programs-overview">
                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                <span>Plans</span>
            </a>
            <a class="ep-mobile-bar__link" href="{{ route('outlets.index') }}">
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                <span>Outlets</span>
            </a>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a class="ep-mobile-bar__call" href="tel:+918010044000" aria-label="Call Exppress Car Wash helpline">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                <span>Call</span>
            </a>
            <a class="ep-mobile-bar__book" href="{{ route('booking.create') }}">
                <span>Book Wash</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </nav>
</main>
@endsection
