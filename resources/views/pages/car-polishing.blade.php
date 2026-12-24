@extends('layouts.main')

@section('title', 'Car Polishing, Rubbing & Waxing Services | Exppress Car Wash')
@section('meta_description', 'Explore professional car polishing, rubbing and waxing at Exppress Car Wash. Learn about paint correction, gloss enhancement, aftercare and book a studio consultation.')
@section('og_image', url('/assets/images/cleaning-process/polishing.webp'))
@section('twitter_image', url('/assets/images/cleaning-process/polishing.webp'))

@push('css')
<link rel="preload" as="image" href="{{ asset('assets/images/cleaning-process/polishing.webp') }}">
<link rel="stylesheet" href="{{ asset('assets/css/car-polishing.css') }}?v={{ filemtime(public_path('assets/css/car-polishing.css')) }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/js/car-polishing.js') }}?v={{ filemtime(public_path('assets/js/car-polishing.js')) }}" defer></script>
@endpush

@section('content')
@php
    $activeServices = \App\Models\Service::query()
        ->where('is_active', true)
        ->orderBy('name')
        ->get(['id', 'name', 'slug']);

    $activeBranches = \App\Models\Branch::query()
        ->where('is_active', true)
        ->orderBy('name')
        ->get(['id', 'name', 'city']);

    $defaultPolishingService = $activeServices->first(
        fn ($s) => preg_match('/polish|rub|wax|detail/i', $s->name . ' ' . $s->slug)
    ) ?? $activeServices->first();

    $hasLiveBooking = $activeServices->isNotEmpty();

    $diagnostics = [
        [
            'icon' => 'fa-sun',
            'stage' => 'Stage 1',
            'title' => 'Dull or faded appearance',
            'desc' => 'Surface clearcoat has micro-roughness from sunlight, highway pollutants, and mineral stains, causing flat scattered reflections.',
            'rec' => 'Machine Gloss Polish & Polymer Seal',
        ],
        [
            'icon' => 'fa-arrows-spin',
            'stage' => 'Stage 2',
            'title' => 'Spiderweb swirls & light scratches',
            'desc' => 'Circular scratches caused by dry dusting cloths, unscientific bucket washes, or abrasive roadside wiping.',
            'rec' => 'Medium Compound Rubbing + Refining Polish',
        ],
        [
            'icon' => 'fa-spray-can-sparkles',
            'stage' => 'Stage 3',
            'title' => 'Severe haze & paint roughness',
            'desc' => 'Embedded tree sap, industrial fallout, road film, and oxidation that routine exterior shampooing cannot remove.',
            'rec' => 'Clay Bar Decon + Multi-Stage Polish',
        ],
    ];

    $terms = [
        [
            'num' => '01',
            'badge' => 'Correction Step',
            'title' => 'Rubbing / Compound',
            'desc' => 'A controlled abrasive cutting compound that levels microscopic clearcoat imperfections to reduce visible swirl marks and heavy oxidation.',
            'points' => [
                ['fa-check', 'Controlled leveling of suitable clearcoat defects'],
                ['fa-check', 'Selected compounding pad matched to paint hardness'],
                ['fa-triangle-exclamation', 'Typically followed by a refining polish pass'],
            ],
        ],
        [
            'num' => '02',
            'badge' => 'Refinement Step',
            'title' => 'Car Polishing',
            'desc' => 'Fine diminishing abrasives with foam finishing pads that remove residual haze and restore deep optical reflection and color clarity.',
            'points' => [
                ['fa-check', 'Restores authentic paint depth and gloss'],
                ['fa-check', 'Dual-action orbital machine refinement'],
                ['fa-check', 'Smooth, uniform reflective surface finish'],
            ],
        ],
        [
            'num' => '03',
            'badge' => 'Protection Step',
            'title' => 'Waxing / Sealant',
            'desc' => 'A non-abrasive carnauba wax or synthetic polymer layer applied over clean or polished paint to aid water beading and short-term protection.',
            'points' => [
                ['fa-check', 'Enhances slickness and hydrophobic beading'],
                ['fa-check', 'Temporary sacrificial finishing layer (reapply periodically)'],
                ['fa-circle-info', 'Does not replace correction, ceramic coating, or PPF'],
            ],
        ],
    ];

    $workflowRows = [
        [
            'image' => 'cleaning-process/body-rinse.webp',
            'width' => 300,
            'height' => 300,
            'alt' => 'Vehicle undergoing thorough pre-wash rinse and paint preparation before polishing',
            'reverse' => false,
            'steps' => [
                [
                    'num' => '01',
                    'title' => 'Vehicle & Paint Inspection',
                    'desc' => 'Technicians inspect paint condition, panel history, and clearcoat health under studio lighting before selecting any abrasive approach.',
                ],
                [
                    'num' => '02',
                    'title' => 'Snow Foam Wash & Decontamination',
                    'desc' => 'Thorough foam wash and surface decontamination lift embedded road film, tar, and brake dust so pads work cleanly on bare paint.',
                ],
            ],
        ],
        [
            'image' => 'cleaning-process/polishing.webp',
            'width' => 400,
            'height' => 266,
            'alt' => 'Machine polisher refining glossy paintwork near the vehicle front panel',
            'reverse' => true,
            'steps' => [
                [
                    'num' => '03',
                    'title' => 'Precision Masking & Surface Prep',
                    'desc' => 'Automotive masking tape protects rubber window gaskets, matte plastic trim, sharp edges, and badges against compound residue.',
                ],
                [
                    'num' => '04',
                    'title' => 'Test Spot Calibration',
                    'desc' => 'A small test section is evaluated with compatible pad and polish combinations to confirm the safest, most effective correction plan.',
                ],
            ],
        ],
        [
            'image' => 'cleaning-process/finishing.webp',
            'width' => 614,
            'height' => 614,
            'alt' => 'Detailer performing final microfiber inspection and surface finishing on a blue car',
            'reverse' => false,
            'steps' => [
                [
                    'num' => '05',
                    'title' => 'Controlled Dual-Action Polishing',
                    'desc' => 'Slow, overlapping section passes refine the clearcoat, reduce swirl visibility, and build uniform optical gloss without excess heat.',
                ],
                [
                    'num' => '06',
                    'title' => 'Residue Wipe & Finishing Protection',
                    'desc' => 'Polishing oils are wiped clean for honest inspection, followed by the selected finishing wax or sealant and tailored aftercare advice.',
                ],
            ],
        ],
    ];

    $gallery = [
        [
            'image' => 'ceramic-coating/application.webp',
            'width' => 1000,
            'height' => 667,
            'tag' => 'Swirl Removal',
            'title' => 'True Paint Clarity',
            'desc' => 'Refining micro-scratches helps restore crisp factory metallic depth and clean reflections.',
            'alt' => 'Close-up of glossy automotive panel refinement inside an Exppress Car Wash studio',
        ],
        [
            'image' => 'ceramic-coating/finish.webp',
            'width' => 400,
            'height' => 266,
            'tag' => 'Wet Look Finish',
            'title' => 'Gloss Depth & Warmth',
            'desc' => 'Uniform finishing passes enhance optical clarity across dark, metallic, and pearl finishes.',
            'alt' => 'Sleek car panel showing deep mirror gloss under overhead studio lights',
        ],
        [
            'image' => 'cleaning-process/panel-care.webp',
            'width' => 614,
            'height' => 614,
            'tag' => 'Hydrophobic Shield',
            'title' => 'Final Finishing Care',
            'desc' => 'Protective sealants leave a smooth surface that makes subsequent safe washing easier.',
            'alt' => 'Water beading cleanly over freshly cared-for blue vehicle paintwork',
        ],
    ];

    $whyExppress = [
        [
            'icon' => 'fa-circle-check',
            'title' => 'Process-Led Care',
            'desc' => 'Structured inspection and surface preparation checklists before a machine polisher touches your car’s panels.',
        ],
        [
            'icon' => 'fa-users',
            'title' => 'Trained Detailers',
            'desc' => 'Technicians trained in rotary and dual-action machine control, pad selection, and clearcoat-safe techniques.',
        ],
        [
            'icon' => 'fa-gears',
            'title' => 'Industrial Equipment',
            'desc' => 'Backed by Manmachine Group’s automotive care expertise with dedicated polishers, pads, and car-care formulations.',
        ],
        [
            'icon' => 'fa-shield-halved',
            'title' => 'Care Beyond One Visit',
            'desc' => 'Practical wash and maintenance guidance across our network of 220+ outlets so your finish stays cleaner longer.',
        ],
    ];

    $comparisonMatrix = [
        [
            'kicker' => '01 / Hygiene',
            'title' => 'Regular Wash',
            'route' => 'services.programs',
            'desc' => 'High-pressure rinse, snow foam, wheel cleaning, and cabin vacuuming for routine upkeep.',
            'correction' => 'None (Cleaning only)',
            'role' => 'Day-to-day maintenance',
            'active' => false,
        ],
        [
            'kicker' => '02 / Paint Repair',
            'title' => 'Polishing & Rubbing',
            'route' => null,
            'desc' => 'Controlled machine compounding and foam pad refining to reduce light swirls and dullness.',
            'correction' => 'Suitable minor clearcoat defects',
            'role' => 'Paint clarity & gloss restoration',
            'active' => true,
        ],
        [
            'kicker' => '03 / Gloss Layer',
            'title' => 'Carnauba Wax',
            'route' => null,
            'desc' => 'Protective wax or polymer layer adding warm visual depth and temporary water beading.',
            'correction' => 'Temporary cosmetic masking only',
            'role' => 'Short-term surface finish',
            'active' => false,
        ],
        [
            'kicker' => '04 / Hard Shield',
            'title' => 'Ceramic Coating',
            'route' => 'services.ceramic',
            'desc' => 'Dedicated protective surface treatment applied after thorough preparation for lasting hydrophobic care.',
            'correction' => 'Requires pre-coat paint prep',
            'role' => 'Long-term chemical & UV barrier',
            'active' => false,
        ],
        [
            'kicker' => '05 / Physical Armor',
            'title' => 'Paint Protection Film',
            'route' => 'services.ppf',
            'desc' => 'Physical TPU protective film installed on exposed panels to help guard against chips and scrapes.',
            'correction' => 'Separate film installation',
            'role' => 'High-impact physical defense',
            'active' => false,
        ],
    ];

    $aftercareRules = [
        [
            'icon' => 'fa-ban',
            'title' => 'No Dry Duster Wipes:',
            'text' => 'Avoid wiping dusty paint with dry cloths; surface grit causes new swirl scratches quickly.',
        ],
        [
            'icon' => 'fa-droplet',
            'title' => 'pH-Neutral Shampoos:',
            'text' => 'Use proper automotive wash shampoos rather than harsh household detergents that strip wax layers.',
        ],
        [
            'icon' => 'fa-hand-sparkles',
            'title' => 'Clean Microfiber Only:',
            'text' => 'Use clean, plush microfiber towels for drying and gentle wipe-downs.',
        ],
        [
            'icon' => 'fa-clock',
            'title' => 'Periodic Reassessment:',
            'text' => 'Refresh wax or sealant protection periodically based on parking, weather, and driving habits.',
        ],
    ];

    $faqs = [
        [
            'q' => 'What is the difference between rubbing, polishing, and waxing?',
            'a' => 'Rubbing or compounding is a controlled abrasive step for suitable paint defects and oxidation. Polishing refines micro-haze into clear optical gloss. Waxing is a non-abrasive finishing layer that adds temporary protection and beading — it does not replace correction, ceramic coating, or PPF.',
        ],
        [
            'q' => 'Can car polishing remove scratches completely?',
            'a' => 'Suitable minor clearcoat scratches, spiderweb swirls, and haze can be significantly reduced. Deep scratches that penetrate into the base coat or primer, or peeling clearcoat, cannot be safely polished away and will be flagged during inspection.',
        ],
        [
            'q' => 'Will polishing reduce the thickness of my car’s clear coat?',
            'a' => 'Abrasive compounding removes a very fine amount of clearcoat to level defects. That is why our technicians assess paint condition first and choose the most conservative pad and compound combination rather than unnecessary aggressive cutting.',
        ],
        [
            'q' => 'How long does a professional car polishing session take?',
            'a' => 'Timing depends on vehicle size, paint condition, preparation stages, and whether single-stage gloss enhancement or multi-stage correction is chosen. Confirm the exact studio estimate with your outlet after assessment.',
        ],
        [
            'q' => 'Is waxing included with car polishing?',
            'a' => 'Package inclusions can vary by outlet and tier. Ask your chosen Exppress Car Wash studio to confirm the finishing wax or sealant included and the exact quote before booking.',
        ],
        [
            'q' => 'How often should I get my car polished?',
            'a' => 'Follow actual paint condition and professional assessment rather than a fixed aggressive schedule. Protective waxing or safe maintenance washes can be done periodically, while abrasive compounding should only be carried out when needed.',
        ],
    ];

    $relatedServices = [
        [
            'icon' => 'fa-spray-can-sparkles',
            'title' => 'Deep Interior & Car Detailing',
            'desc' => 'Comprehensive interior sanitization, steam cleaning, upholstery care, and exterior detailing for a complete refresh.',
            'cta' => 'Explore Car Detailing',
            'route' => 'services.detailing',
        ],
        [
            'icon' => 'fa-shield-halved',
            'title' => '9H Ceramic Coating',
            'desc' => 'Protect freshly corrected paint with hydrophobic ceramic coating options backed by structured studio preparation.',
            'cta' => 'Explore Ceramic Coating',
            'route' => 'services.ceramic',
        ],
        [
            'icon' => 'fa-layer-group',
            'title' => 'Paint Protection Film (PPF)',
            'desc' => 'Optical TPU film installed on exposed bodywork to defend bumpers, bonnets, and mirrors from stone chips.',
            'cta' => 'Explore PPF Options',
            'route' => 'services.ppf',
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

<main id="main-content" class="cpol-page">
    {{-- 1. HERO SECTION --}}
    <section class="cpol-hero" aria-label="Car Polishing, Rubbing and Waxing Overview">
        <div class="cpol-container">
            <nav class="cpol-breadcrumb" aria-label="Breadcrumb">
                <ol>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('services.programs') }}">Services</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page">Car Polishing &amp; Detailing</li>
                </ol>
            </nav>

            <div class="cpol-hero-grid">
                <div>
                    <div class="cpol-eyebrow-row">
                        <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                        <span class="cpol-eyebrow">Professional Car Paint Care</span>
                    </div>

                    <h1>
                        Car Polishing, Rubbing &amp; Waxing
                        <span class="cpol-highlight-bar">at Exppress Car Wash.</span>
                    </h1>

                    <p class="cpol-hero__lead">
                        From dull clearcoat and light swirl marks to restored paint clarity, experience process-led rubbing, orbital polishing, and protective waxing executed by trained technicians using surface-safe automotive formulations.
                    </p>

                    <div class="cpol-hero__actions">
                        <a class="thm-btn ecw-btn" href="#booking-card">
                            <span class="ecw-btn__label">Book a Polishing Consultation</span>
                            <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                        </a>
                        <a class="cpol-btn-secondary ecw-btn" href="{{ route('outlets.index') }}">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <span class="ecw-btn__label">Find Nearest Studio</span>
                        </a>
                    </div>

                    <div class="cpol-trust-grid" aria-label="Key quality assurances">
                        <div class="cpol-trust-item">
                            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                            <div>
                                <strong>Trained Techs</strong>
                                <span>Dual-Action certified</span>
                            </div>
                        </div>
                        <div class="cpol-trust-item">
                            <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                            <div>
                                <strong>Equipment</strong>
                                <span>Orbital &amp; rotary units</span>
                            </div>
                        </div>
                        <div class="cpol-trust-item">
                            <i class="fa-solid fa-droplet" aria-hidden="true"></i>
                            <div>
                                <strong>pH-Safe Care</strong>
                                <span>Surface-safe compounds</span>
                            </div>
                        </div>
                    </div>
                </div>

                <figure class="cpol-hero-card">
                    <div class="cpol-hero-card__media">
                        <img
                            src="{{ asset('assets/images/cleaning-process/polishing.webp') }}"
                            alt="Technician using a machine polisher on car paintwork inside an Exppress Car Wash studio"
                            width="400"
                            height="266"
                            fetchpriority="high"
                        >
                        <div class="cpol-live-pill" aria-hidden="true">
                            <span class="cpol-live-dot"></span>
                            <span>Studio Bay Inspection</span>
                        </div>
                    </div>
                    <figcaption class="cpol-hero-card__overlay">
                        <span class="cpol-hero-card__kicker">Inspect &bull; Polish &bull; Shield</span>
                        <h2>Bring back your car’s true mirror reflection.</h2>
                        <p>Controlled machine refinement helps reduce visible swirl marks and surface haze while respecting factory clearcoat integrity.</p>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- 2. DIAGNOSTIC SELECTOR: WHAT DOES YOUR PAINT NEED? --}}
    <section class="cpol-section" aria-labelledby="cpol-diag-heading">
        <div class="cpol-container">
            <div class="cpol-head">
                <div>
                    <div class="cpol-eyebrow-row">
                        <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                        <span class="cpol-eyebrow">Start With What You Observe</span>
                    </div>
                    <h2 id="cpol-diag-heading">What does your paint need?</h2>
                </div>
                <p class="cpol-head__sub">
                    Talk through the observed concern before locking in a treatment. The right starting point is an honest physical assessment, not over-promising paint miracles.
                </p>
            </div>

            <div class="cpol-diag-grid">
                @foreach ($diagnostics as $item)
                    <article class="cpol-diag-card">
                        <div class="cpol-diag-card__icon" aria-hidden="true">
                            <i class="fa-solid {{ $item['icon'] }}"></i>
                        </div>
                        <div class="cpol-diag-card__top">
                            <h3>{{ $item['title'] }}</h3>
                            <span class="cpol-stage-pill">{{ $item['stage'] }}</span>
                        </div>
                        <p>{{ $item['desc'] }}</p>
                        <div class="cpol-diag-card__rec">
                            <span class="cpol-diag-card__rec-label">Typical Discussion Point</span>
                            <span class="cpol-diag-card__rec-val">
                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                <span>{{ $item['rec'] }}</span>
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="cpol-advisory-bar" role="note">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <p>
                    <strong>Important Advisory:</strong> Outcomes depend on clearcoat thickness, paint condition, and defect depth. Deep scratches that have breached the primer layer or peeling clearcoat cannot be rectified by machine polishing alone and will be flagged during studio inspection.
                </p>
            </div>
        </div>
    </section>

    {{-- 3. TECHNICAL CLARIFICATION: RUBBING. POLISHING. WAXING. --}}
    <section class="cpol-section cpol-section--dark" aria-labelledby="cpol-terms-heading">
        <div class="cpol-container">
            <div class="cpol-head">
                <div>
                    <div class="cpol-eyebrow-row">
                        <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                        <span class="cpol-eyebrow cpol-eyebrow--light">Three Terms. Different Purposes.</span>
                    </div>
                    <h2 id="cpol-terms-heading">Rubbing. Polishing. Waxing.</h2>
                </div>
                <p class="cpol-head__sub">
                    Understanding the functional difference between correction, refinement, and protection helps you choose the exact treatment your car actually needs.
                </p>
            </div>

            <div class="cpol-terms-grid">
                @foreach ($terms as $term)
                    <article class="cpol-term-card">
                        <div class="cpol-term-card__top">
                            <span class="cpol-term-card__num" aria-hidden="true">{{ $term['num'] }}</span>
                            <span class="cpol-term-card__badge">{{ $term['badge'] }}</span>
                        </div>
                        <h3>{{ $term['title'] }}</h3>
                        <p>{{ $term['desc'] }}</p>
                        <ul class="cpol-term-list">
                            @foreach ($term['points'] as $point)
                                <li>
                                    <i class="fa-solid {{ $point[0] }}" aria-hidden="true"></i>
                                    <span>{{ $point[1] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>

            <div class="cpol-flow-strip">
                <div class="cpol-flow-strip__left">
                    <span class="cpol-live-dot" aria-hidden="true"></span>
                    <span class="cpol-flow-strip__label">Engineered Flow:</span>
                    <div class="cpol-flow-steps">
                        <span>Assess Paint</span>
                        <span class="cpol-flow-sep" aria-hidden="true">&rarr;</span>
                        <span>Decontaminate</span>
                        <span class="cpol-flow-sep" aria-hidden="true">&rarr;</span>
                        <span>Correct</span>
                        <span class="cpol-flow-sep" aria-hidden="true">&rarr;</span>
                        <span>Refine Gloss</span>
                        <span class="cpol-flow-sep" aria-hidden="true">&rarr;</span>
                        <span>Seal &amp; Protect</span>
                    </div>
                </div>
                <span class="cpol-flow-strip__note">Exact sequence depends on studio paint assessment</span>
            </div>
        </div>
    </section>

    {{-- 4. 6-STAGE PROCESS WORKFLOW --}}
    <section class="cpol-section cpol-section--soft" id="polishing-process" aria-labelledby="cpol-workflow-heading">
        <div class="cpol-container">
            <div class="cpol-head cpol-head--center">
                <div class="cpol-eyebrow-row">
                    <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                    <span class="cpol-eyebrow">A Considered Workflow</span>
                    <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                </div>
                <h2 id="cpol-workflow-heading">How Professional Polishing Works</h2>
                <p class="cpol-head__sub">
                    Six standardized stages across inspection, preparation, and dual-action refinement. Specific steps and inclusions depend on outlet equipment and paint assessment.
                </p>
            </div>

            <div class="cpol-workflow-rows">
                @foreach ($workflowRows as $row)
                    <div class="cpol-workflow-row {{ $row['reverse'] ? 'cpol-workflow-row--reverse' : '' }}">
                        <figure class="cpol-workflow-media">
                            <img
                                src="{{ asset('assets/images/' . $row['image']) }}"
                                alt="{{ $row['alt'] }}"
                                width="{{ $row['width'] }}"
                                height="{{ $row['height'] }}"
                                loading="lazy"
                                decoding="async"
                            >
                        </figure>

                        <div class="cpol-workflow-steps">
                            @foreach ($row['steps'] as $step)
                                <article class="cpol-step-card">
                                    <span class="cpol-step-badge" aria-hidden="true">{{ $step['num'] }}</span>
                                    <div>
                                        <h3>{{ $step['title'] }}</h3>
                                        <p>{{ $step['desc'] }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. STUDIO GALLERY: THE FINISH IS IN THE DETAILS --}}
    <section class="cpol-section" aria-labelledby="cpol-gallery-heading">
        <div class="cpol-container">
            <div class="cpol-head">
                <div>
                    <div class="cpol-eyebrow-row">
                        <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                        <span class="cpol-eyebrow">A Closer Look</span>
                    </div>
                    <h2 id="cpol-gallery-heading">The Finish Is in the Details</h2>
                </div>
                <p class="cpol-head__sub">
                    Service imagery illustrating paint care stages at Exppress Car Wash. Actual finish improvement depends on vehicle paint condition and chosen tier.
                </p>
            </div>

            <div class="cpol-gallery-grid">
                @foreach ($gallery as $card)
                    <figure class="cpol-gallery-card">
                        <div class="cpol-gallery-card__media">
                            <img
                                src="{{ asset('assets/images/' . $card['image']) }}"
                                alt="{{ $card['alt'] }}"
                                width="{{ $card['width'] }}"
                                height="{{ $card['height'] }}"
                                loading="lazy"
                                decoding="async"
                            >
                            <span class="cpol-gallery-tag">{{ $card['tag'] }}</span>
                        </div>
                        <figcaption class="cpol-gallery-card__body">
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['desc'] }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. WHY CHOOSE EXPPRESS CAR WASH --}}
    <section class="cpol-section cpol-section--dark" aria-labelledby="cpol-why-heading">
        <div class="cpol-container">
            <div class="cpol-head cpol-head--center">
                <div class="cpol-eyebrow-row">
                    <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                    <span class="cpol-eyebrow cpol-eyebrow--light">Care With a Purpose</span>
                    <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                </div>
                <h2 id="cpol-why-heading">Why Choose Exppress Car Wash?</h2>
                <p class="cpol-head__sub">
                    Backed by Manmachine Group’s 35+ years of mechanized cleaning engineering, our detailing processes prioritize safe vehicle stewardship across 220+ studios.
                </p>
            </div>

            <div class="cpol-why-grid">
                @foreach ($whyExppress as $feature)
                    <article class="cpol-why-card">
                        <div class="cpol-why-card__icon" aria-hidden="true">
                            <i class="fa-solid {{ $feature['icon'] }}"></i>
                        </div>
                        <h3>{{ $feature['title'] }}</h3>
                        <p>{{ $feature['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. SERVICE COMPARISON MATRIX (5 TIERS) --}}
    <section class="cpol-section cpol-section--soft" aria-labelledby="cpol-matrix-heading">
        <div class="cpol-container">
            <div class="cpol-head">
                <div>
                    <div class="cpol-eyebrow-row">
                        <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                        <span class="cpol-eyebrow">Transparent Tiers</span>
                    </div>
                    <h2 id="cpol-matrix-heading">Which Service Should You Choose?</h2>
                </div>
                <p class="cpol-head__sub">
                    Washing, correction, and protection address different levels of wear. Review this comparison matrix to pick the right care level.
                </p>
            </div>

            <div class="cpol-matrix-grid">
                @foreach ($comparisonMatrix as $col)
                    <article class="cpol-matrix-card {{ $col['active'] ? 'cpol-matrix-card--active' : '' }}">
                        @if ($col['active'])
                            <span class="cpol-matrix-pill">This Service</span>
                        @endif
                        <span class="cpol-matrix-kicker">{{ $col['kicker'] }}</span>
                        <h3>
                            @if ($col['route'])
                                <a href="{{ route($col['route']) }}">{{ $col['title'] }} &#8599;</a>
                            @else
                                {{ $col['title'] }}
                            @endif
                        </h3>
                        <p class="cpol-matrix-desc">{{ $col['desc'] }}</p>
                        <dl class="cpol-matrix-meta">
                            <dt>Defect Correction</dt>
                            <dd>{{ $col['correction'] }}</dd>
                            <dt>Best Considered For</dt>
                            <dd>{{ $col['role'] }}</dd>
                        </dl>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. AFTERCARE GUIDANCE: A FINISH WORTH MAINTAINING --}}
    <section class="cpol-section" aria-labelledby="cpol-aftercare-heading">
        <div class="cpol-container">
            <div class="cpol-aftercare-grid">
                <figure class="cpol-aftercare-media">
                    <img
                        src="{{ asset('assets/images/cleaning-process/foam-wash.webp') }}"
                        alt="Car covered in thick neutral foam inside an Exppress Car Wash studio bay"
                        width="614"
                        height="614"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption class="cpol-aftercare-caption">
                        <span>Studio Standard</span>
                        <p>Safe wash routines help preserve freshly refined paint and minimize new swirl marks.</p>
                    </figcaption>
                </figure>

                <div class="cpol-aftercare-copy">
                    <div class="cpol-eyebrow-row">
                        <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                        <span class="cpol-eyebrow">After Your Studio Visit</span>
                    </div>
                    <h2 id="cpol-aftercare-heading">A Finish Worth Maintaining</h2>
                    <p>
                        Polishing refines existing clearcoat flaws, but improper roadside wiping can reintroduce swirl marks quickly. Protect your freshly detailed finish with these practical habits:
                    </p>

                    <div class="cpol-rules-grid">
                        @foreach ($aftercareRules as $rule)
                            <div class="cpol-rule-item">
                                <i class="fa-solid {{ $rule['icon'] }}" aria-hidden="true"></i>
                                <p><strong>{{ $rule['title'] }}</strong> {{ $rule['text'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <a class="cpol-text-link" href="{{ route('services.cleaning-process') }}">
                        <span>Explore Our Cleaning Process</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. SPLIT CONSULTATION & BOOKING FORM CARD --}}
    <section class="cpol-section cpol-section--soft" id="booking-card" aria-labelledby="cpol-booking-heading">
        <div class="cpol-container">
            <div class="cpol-booking-shell">
                <div class="cpol-booking-info">
                    <div>
                        <span class="cpol-eyebrow cpol-eyebrow--light">Studio Consultation</span>
                        <h2 id="cpol-booking-heading">Get Your Paint Assessed Before You Polish.</h2>
                        <p>
                            Share your paint concerns, previous repaints, and existing coatings or film. Confirm what can reasonably be improved before committing to a package.
                        </p>
                    </div>

                    <div class="cpol-info-stack">
                        <div class="cpol-info-tile">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <div>
                                <strong>Over 220+ Outlets Pan-India</strong>
                                <span>Authorized detailing studios across 30+ states &amp; UTs</span>
                            </div>
                        </div>
                        <div class="cpol-info-tile">
                            <i class="fa-solid fa-headset" aria-hidden="true"></i>
                            <div>
                                <strong>Direct Assistance Line</strong>
                                <a href="tel:+918010044000">+91 80-100-44-000</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cpol-booking-form-wrap">
                    <span class="cpol-eyebrow">Quick Appointment Request</span>
                    <h3>Talk through the right treatment</h3>
                    <p class="cpol-booking-form-sub">
                        Share your vehicle and preferred schedule. Your chosen Exppress Car Wash studio will confirm availability and local pricing.
                    </p>

                    @if (session('status'))
                        <div class="cpol-form-alert cpol-form-alert--success" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="cpol-form-alert cpol-form-alert--error" role="alert">
                            <strong>Please review your consultation details:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        action="{{ $hasLiveBooking ? route('booking.store') : route('booking.create') }}"
                        method="{{ $hasLiveBooking ? 'POST' : 'GET' }}"
                    >
                        @if ($hasLiveBooking)
                            @csrf
                            <div class="cpol-honeypot" aria-hidden="true">
                                <label for="cpol-website">Leave this field empty</label>
                                <input type="text" id="cpol-website" name="ceramic_website" tabindex="-1" autocomplete="off">
                            </div>
                        @endif

                        <div class="cpol-form-grid">
                            <div class="cpol-field">
                                <label for="cpol-name">Full Name *</label>
                                <input
                                    type="text"
                                    id="cpol-name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="e.g. Vikram Malhotra"
                                    autocomplete="name"
                                    maxlength="255"
                                    required
                                >
                                @error('name')<span class="cpol-field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="cpol-field">
                                <label for="cpol-phone">Phone Number *</label>
                                <input
                                    type="tel"
                                    id="cpol-phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="+91 98765 43210"
                                    autocomplete="tel"
                                    inputmode="tel"
                                    maxlength="20"
                                    required
                                >
                                @error('phone')<span class="cpol-field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="cpol-field">
                                <label for="cpol-vehicle">Vehicle Segment *</label>
                                <select id="cpol-vehicle" name="vehicle_type" class="ignore" required>
                                    <option value="">Select vehicle segment</option>
                                    @foreach (['Hatchback', 'Sedan', 'Compact SUV', 'Full-Size SUV', 'Luxury'] as $segment)
                                        <option value="{{ $segment }}" @selected(old('vehicle_type') === $segment)>{{ $segment }}</option>
                                    @endforeach
                                </select>
                                @error('vehicle_type')<span class="cpol-field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="cpol-field">
                                @if ($activeBranches->isNotEmpty())
                                    <label for="cpol-branch">Preferred Outlet</label>
                                    <select id="cpol-branch" name="branch_id" class="ignore">
                                        <option value="">Choose nearest outlet</option>
                                        @foreach ($activeBranches as $branch)
                                            <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>
                                                {{ $branch->name }} — {{ $branch->city }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('branch_id')<span class="cpol-field-error">{{ $message }}</span>@enderror
                                @else
                                    <label for="cpol-location">City / Location</label>
                                    <input
                                        type="text"
                                        id="cpol-location"
                                        name="location_address"
                                        value="{{ old('location_address') }}"
                                        placeholder="e.g. Gurgaon / Noida / Mumbai"
                                        maxlength="255"
                                    >
                                @endif
                            </div>

                            <div class="cpol-field">
                                <label for="cpol-date">Preferred Date *</label>
                                <input
                                    type="date"
                                    id="cpol-date"
                                    name="booking_date"
                                    min="{{ now()->toDateString() }}"
                                    value="{{ old('booking_date', now()->addDay()->toDateString()) }}"
                                    required
                                >
                                @error('booking_date')<span class="cpol-field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="cpol-field">
                                <label for="cpol-time">Preferred Time *</label>
                                <input
                                    type="time"
                                    id="cpol-time"
                                    name="booking_time"
                                    value="{{ old('booking_time', '11:00') }}"
                                    required
                                >
                                @error('booking_time')<span class="cpol-field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="cpol-field cpol-field--full">
                                @if ($hasLiveBooking)
                                    <label for="cpol-service">Select Requested Service *</label>
                                    <select id="cpol-service" name="service_id" class="ignore" required>
                                        @foreach ($activeServices as $service)
                                            <option
                                                value="{{ $service->id }}"
                                                @selected(old('service_id', $defaultPolishingService?->id) == $service->id)
                                            >
                                                {{ $service->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('service_id')<span class="cpol-field-error">{{ $message }}</span>@enderror
                                @else
                                    <label for="cpol-service-pref">Requested Polishing Treatment</label>
                                    <select id="cpol-service-pref" name="treatment" class="ignore">
                                        <option value="stage-2-polishing">Swirl Reduction &amp; Machine Polishing</option>
                                        <option value="rubbing-compound">Rubbing &amp; Surface Compounding</option>
                                        <option value="gloss-wax">Machine Gloss Polish &amp; Wax</option>
                                        <option value="ceramic-prep">Paint Correction + Ceramic Coating Prep</option>
                                        <option value="bay-inspection">Studio Bay Paint Assessment</option>
                                    </select>
                                @endif
                            </div>

                            <div class="cpol-field cpol-field--full">
                                <label for="cpol-message">Car Make/Model &amp; Paint Notes (Optional)</label>
                                <textarea
                                    id="cpol-message"
                                    name="message"
                                    rows="2"
                                    maxlength="2000"
                                    placeholder="e.g. Hyundai Creta — light swirl marks on bonnet and doors"
                                >{{ old('message') }}</textarea>
                                @error('message')<span class="cpol-field-error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <button type="submit" class="thm-btn ecw-btn cpol-form-submit">
                            <span class="ecw-btn__label">Confirm Free Consultation Booking</span>
                            <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
                        </button>
                        <p class="cpol-form-footnote">
                            No upfront payment required. Your nearest Exppress Car Wash studio confirms slot availability and pricing.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- 10. INTERACTIVE FAQ ACCORDION --}}
    <section class="cpol-section" id="faq-section" aria-labelledby="cpol-faq-heading">
        <div class="cpol-container">
            <div class="cpol-faq-wrap">
                <div class="cpol-head cpol-head--center">
                    <div class="cpol-eyebrow-row">
                        <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                        <span class="cpol-eyebrow">Before You Book</span>
                        <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                    </div>
                    <h2 id="cpol-faq-heading">Car Polishing Questions, Answered.</h2>
                    <p class="cpol-head__sub">
                        Clear expectations about clearcoat safety, swirl reduction, and what to discuss with your outlet team before booking.
                    </p>
                </div>

                <div class="cpol-faq">
                    @foreach ($faqs as $faq)
                        <details id="cpol-faq-{{ $loop->iteration }}" @if ($loop->first) open @endif>
                            <summary>
                                <span>{{ $faq['q'] }}</span>
                                <span class="cpol-faq-icon" aria-hidden="true">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </summary>
                            <p>{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 11. BEYOND PAINT POLISHING: RELATED SERVICES --}}
    <section class="cpol-section cpol-section--soft" aria-labelledby="cpol-related-heading">
        <div class="cpol-container">
            <div class="cpol-head">
                <div>
                    <div class="cpol-eyebrow-row">
                        <span class="cpol-eyebrow-bar" aria-hidden="true"></span>
                        <span class="cpol-eyebrow">Complete Detailing Suite</span>
                    </div>
                    <h2 id="cpol-related-heading">Beyond Paint Polishing</h2>
                </div>
                <p class="cpol-head__sub">
                    Pair paint refinement with cabin sanitization or long-term surface protection at participating Exppress Car Wash outlets.
                </p>
            </div>

            <div class="cpol-related-grid">
                @foreach ($relatedServices as $related)
                    <a class="cpol-related-card" href="{{ route($related['route']) }}">
                        <div class="cpol-related-card__icon" aria-hidden="true">
                            <i class="fa-solid {{ $related['icon'] }}"></i>
                        </div>
                        <h3>{{ $related['title'] }}</h3>
                        <p>{{ $related['desc'] }}</p>
                        <span class="cpol-related-card__cta">
                            <span>{{ $related['cta'] }}</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </span>
                    </a>
                @endforeach
            </div>

            <aside class="cpol-franchise-strip">
                <p>Thinking about opening your own Exppress Car Wash detailing studio?</p>
                <a class="cpol-text-link" href="{{ route('franchise.detailing') }}">
                    <span>Explore Car Detailing Franchise</span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </aside>
        </div>
    </section>

    {{-- 12. BOTTOM YELLOW IMPACT ACTION STRIP --}}
    <section class="cpol-impact-strip" aria-labelledby="cpol-impact-heading">
        <div class="cpol-container">
            <div class="cpol-impact-strip__inner">
                <div>
                    <span class="cpol-impact-strip__eyebrow">Your Next Step</span>
                    <h2 id="cpol-impact-heading">Give your car a finish worth maintaining.</h2>
                </div>
                <div class="cpol-impact-strip__actions">
                    <a class="cpol-btn-dark ecw-btn" href="#booking-card">
                        <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
                        <span class="ecw-btn__label">Book Bay Appointment</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- MOBILE STICKY BOTTOM BAR (<= 767px) --}}
    <nav class="cpol-mobile-bar" aria-label="Quick polishing actions">
        <a href="tel:+918010044000">
            <i class="fa-solid fa-phone" aria-hidden="true"></i>
            <span>Call</span>
        </a>
        <a href="{{ route('outlets.index') }}">
            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
            <span>Studios</span>
        </a>
        <a href="#booking-card" class="is-active" aria-current="page">
            <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
            <span>Book</span>
        </a>
        <a href="{{ route('franchise.detailing') }}">
            <i class="fa-solid fa-store" aria-hidden="true"></i>
            <span>Franchise</span>
        </a>
    </nav>
</main>
@endsection
