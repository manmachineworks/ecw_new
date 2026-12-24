@extends('layouts.main')
@section('title', 'Car Detailing Services & Studio Franchise | Exppress Car Wash')
@section('meta_description', 'Explore professional car detailing, paint correction, ceramic coating and PPF at Exppress Car Wash. Learn about detailing studio franchise support and requirements.')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/car-detailing-franchise.css') }}?v={{ filemtime(public_path('assets/css/car-detailing-franchise.css')) }}">
@endpush
@section('content')
@php
$services = [
  ['fa-car', 'Professional Car Wash', 'Exterior washing, cabin vacuuming, glass cleaning and tyre care for regular upkeep.', 'services.cleaning-process', 'Explore the wash process'],
  ['fa-spray-can-sparkles', 'Interior & Exterior Detailing', 'Deep interior care, rubbing, polishing, waxing and paint correction, selected for the vehicle.', 'services.detailing', 'Explore detailing'],
  ['fa-shield-halved', 'Paint Protection', 'Discuss ceramic coating, PPF, glass treatments and underbody protection where offered.', 'services.ceramic', 'Explore ceramic coating'],
  ['fa-gears', 'Specialist Treatments', 'Ask about engine-bay care, AC treatment, leather conditioning, wheel protection and headlight restoration.', 'booking.create', 'Ask about specialist care'],
];

$workflow = [
  ['Vehicle assessment', 'Discuss the condition, surfaces and the service you want.', 'assets/images/backgrounds/contact-studio-card.jpg', 'Technician inspecting vehicle paintwork inside Exppress detailing bay'],
  ['Deep cleaning', 'Exterior and cabin cleaning prepare the vehicle for the selected work.', 'assets/images/resources/car-detailing-plastic-care-2024-12-13-06-56-27-utc.jpg', 'Technician cleaning dashboard and console details with a detailing brush'],
  ['Surface preparation', 'The team prepares the surfaces relevant to your chosen treatment.', 'assets/images/resources/about-focus-center.jpg', 'Detailing specialist applying snow foam to a dark SUV in the wash bay'],
  ['Correction or treatment', 'Where selected, polishing or other treatments address specific concerns.', 'assets/images/resources/cdf-hero-polishing.jpg', 'Machine polishing paintwork near a luxury vehicle headlight'],
  ['Selected protection', 'Discuss any wax, coating or PPF application as a separate service inclusion.', 'assets/images/ceramic-coating/application.webp', 'Technician applying ceramic paint protection over a clean bonnet'],
  ['Check & handover', 'Review the completed work and ask about suitable aftercare.', 'assets/images/resources/about-customer-value.jpg', 'Studio manager handing keys to customer beside a freshly detailed SUV'],
];

$gallery = [
  ['assets/images/resources/cdf-hero-polishing.jpg', 'Paintwork in focus', 'Machine polishing curved paintwork beside a vehicle headlight'],
  ['assets/images/resources/car-detailing-plastic-care-2024-12-13-06-56-27-utc.jpg', 'Attention to cabin surfaces', 'Detailing brush cleaning fine interior trim and dashboard controls'],
  ['assets/images/resources/cdf-franchise-studio.jpg', 'Inside the studio', 'Modern multi-bay Exppress Car Wash detailing studio and customer lounge'],
];

$journey = [
  ['Submit enquiry', 'Share your city, space and preferred starting timeframe.'],
  ['Discuss the opportunity', 'Review the model and your business plans with the team.'],
  ['Review the location', 'Discuss space, visibility, access and local suitability.'],
  ['Plan the studio', 'Work through layout, equipment and service planning.'],
  ['Prepare your team', 'Arrange training and operational readiness.'],
  ['Launch support', 'Discuss the agreed launch and marketing support.'],
];

$requirements = [
  ['fa-ruler-combined', 'Space', 'Published guidance starts at 1,000 sq. ft. Confirm the current minimum for your proposed format.'],
  ['fa-location-dot', 'Location', 'Discuss suitable ground-floor commercial or semi-commercial premises.'],
  ['fa-car-side', 'Access & visibility', 'Usable frontage and convenient vehicle movement matter during site review.'],
  ['fa-plug', 'Utilities', 'Review power, water and drainage needs for the selected equipment and local requirements.'],
  ['fa-users', 'Team', 'Plan for trained operators and staff who handle customer enquiries and service.'],
  ['fa-indian-rupee-sign', 'Investment', 'Request a current estimate for your city, space, equipment and service mix.'],
];

$faqs = [
  ['What is the difference between car wash and car detailing?', 'A wash is routine cleaning. Detailing is more extensive work on interior and exterior surfaces and can include correction, restoration or protection where selected.'],
  ['What services are included in professional detailing?', 'Discuss the package with your outlet. Work may include interior cleaning, exterior detailing, rubbing, polishing and waxing; specialist treatments depend on the selected service and location.'],
  ['Is ceramic coating or PPF included in standard detailing?', 'Do not assume either is included. Ask the outlet to confirm the scope, product and price of any coating or PPF application before booking.'],
  ['How often should a vehicle be detailed?', 'Base the decision on the vehicle’s condition, driving, parking and existing protection. Ask the studio for suitable maintenance advice rather than following a fixed interval for every vehicle.'],
  ['Can I start a detailing franchise with Exppress?', 'You can submit an enquiry for the detailing studio model. The team reviews your plans, location and suitability before confirming next steps.'],
  ['What space and investment are required?', 'The published space guidance starts at 1,000 sq. ft., subject to current format requirements. Investment depends on location, size, equipment and service mix; request an estimate from the franchise team.'],
  ['What training and setup support is offered?', 'Discuss technical and operational training, studio layout, equipment planning, branding and launch guidance. Final scope is confirmed during franchise evaluation.'],
  ['How do I submit an enquiry?', 'Use the existing franchise application linked on this page. Car owners can use the booking page or contact an outlet to discuss services.'],
];
@endphp

<div class="cdf-page-shell">
  @include('partials.page-header', [
    'title' => 'Car Detailing & Studio Franchise',
    'eyebrow' => 'Professional Detailing & Franchise',
    'subtitle' => 'Explore deep interior and exterior detailing, paint correction, ceramic coating and PPF — or discover how to start an Exppress car detailing studio.',
    'parent' => 'Franchise',
    'parentUrl' => route('franchise.page'),
    'breadcrumb' => 'Detailing & Studio Franchise',
    'bg' => 'assets/images/resources/about-hero-studio.jpg',
  ])

  <main class="cdf-page">
    <section class="cdf-hero">
      <div class="container">
        <div class="cdf-hero-grid">
          <div>
            <span class="cdf-eyebrow">PROFESSIONAL DETAILING &amp; FRANCHISE</span>
            <h2 class="cdf-hero-title">Professional Car Detailing &amp; <em>Studio Franchise.</em></h2>
            <p class="cdf-lead">Explore deep interior and exterior detailing, paint correction, ceramic coating and PPF — or discover how to start an Exppress car detailing studio.</p>
            <div class="cdf-actions">
              <a class="thm-btn ecw-btn" href="#detailing-services"><span class="ecw-btn__label">Explore Detailing Services</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
              <a class="cdf-link ecw-btn" href="#franchise-opportunity"><span class="ecw-btn__label">Start a Detailing Franchise</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            </div>
            <div class="cdf-hero-nav">
              <a href="#detailing-services">I own a car <span aria-hidden="true">&darr;</span></a>
              <a href="#franchise-opportunity">I want to start a studio <span aria-hidden="true">&darr;</span></a>
            </div>
          </div>
          <figure class="cdf-hero-image">
            <img src="{{ asset('assets/images/resources/cdf-hero-polishing.jpg') }}" fetchpriority="high" alt="Detailing specialist machine polishing vehicle paint beside a headlight">
            <figcaption>
              <span>CARE IN THE DETAILS</span>
              <strong>For your car.<br>For your next chapter.</strong>
            </figcaption>
          </figure>
        </div>
      </div>
    </section>

    <section class="cdf-section">
      <div class="container">
        <div class="cdf-paths">
          <article>
            <div class="cdf-paths-media">
              <img src="{{ asset('assets/images/resources/car-detailing-plastic-care-2024-12-13-06-56-27-utc.jpg') }}" alt="Brush cleaning fine details of a car dashboard" loading="lazy" decoding="async">
            </div>
            <div>
              <span class="cdf-eyebrow">FOR CAR OWNERS</span>
              <h2>A little more attention.<br>Inside and out.</h2>
              <p>Understand the options, discuss your vehicle’s condition and find the care it needs.</p>
              <a class="cdf-link ecw-btn" href="#detailing-services"><span class="ecw-btn__label">Explore Services</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            </div>
          </article>
          <article>
            <div class="cdf-paths-media">
              <img src="{{ asset('assets/images/resources/cdf-franchise-studio.jpg') }}" alt="Modern multi-bay Exppress Car Wash detailing studio" loading="lazy" decoding="async">
            </div>
            <div>
              <span class="cdf-eyebrow">FOR FUTURE STUDIO OWNERS</span>
              <h2>Build your plans<br>with Exppress.</h2>
              <p>Explore the studio model, support and practical considerations before applying.</p>
              <a class="cdf-link ecw-btn" href="#franchise-opportunity"><span class="ecw-btn__label">Explore Opportunity</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="cdf-section cdf-soft" id="detailing-services">
      <div class="container">
        <div class="cdf-heading">
          <div>
            <span class="cdf-eyebrow">CARE FOR THE WHOLE VEHICLE</span>
            <h2>Complete car detailing,<br>inside and out.</h2>
          </div>
          <p>Choose care around the surfaces and condition of your car. Specialist service availability differs by outlet; confirm the current range before booking.</p>
        </div>
        <div class="cdf-services">
          @foreach($services as $service)
            <article class="cdf-card">
              <i class="fa-solid {{ $service[0] }}" aria-hidden="true"></i>
              <h3>{{ $service[1] }}</h3>
              <p>{{ $service[2] }}</p>
              <a class="cdf-link ecw-btn" href="{{ route($service[3]) }}"><span class="ecw-btn__label">{{ $service[4] }}</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            </article>
          @endforeach
        </div>
        <a class="thm-btn cdf-ppf ecw-btn" href="{{ route('services.ppf') }}"><span class="ecw-btn__label">Discover paint protection film (PPF)</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
      </div>
    </section>

    <section class="cdf-section">
      <div class="container cdf-comparison-layout">
        <figure>
          <img src="{{ asset('assets/images/resources/about-focus-center.jpg') }}" loading="lazy" decoding="async" alt="Detailing specialist snow-foaming a freshly washed black SUV">
        </figure>
        <div>
          <span class="cdf-eyebrow">MORE THAN A REGULAR WASH</span>
          <h2>Different needs.<br>Different levels of care.</h2>
          <div class="cdf-comparison">
            <article>
              <h3>Regular car wash</h3>
              <ul>
                <li>Routine dirt removal</li>
                <li>Day-to-day exterior and cabin cleaning</li>
                <li>Regular maintenance based on use</li>
              </ul>
            </article>
            <article>
              <h3>Professional detailing</h3>
              <ul>
                <li>Deeper surface cleaning and treatment</li>
                <li>Selected correction or protection work</li>
                <li>Periodic care based on condition</li>
              </ul>
            </article>
          </div>
          <a class="cdf-link ecw-btn" href="{{ route('services.cleaning-process') }}"><span class="ecw-btn__label">See Our Cleaning Process</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
        </div>
      </div>
    </section>

    <section class="cdf-section">
      <div class="container">
        <div class="cdf-feature">
          <div class="cdf-heading">
            <div>
              <span class="cdf-eyebrow">THE WORK BEHIND THE FINISH</span>
              <h2>Why Exppress<br>for detailing?</h2>
            </div>
            <p>Considered vehicle care for customers. Practical planning and guidance for franchise applicants.</p>
          </div>
          <div class="cdf-benefits">
            @foreach([
              ['FOR YOUR CAR', 'Structured service process', 'Care is planned around the vehicle and the treatment selected.'],
              ['FOR YOUR STUDIO', 'Technical training support', 'Discuss skills training and operating guidance for the studio team.'],
              ['FOR YOUR CAR', 'Professional equipment', 'Purpose-specific tools support the cleaning and treatment work.'],
              ['FOR YOUR CAR', 'Multi-category car care', 'Explore wash, detailing and protection services where available.'],
              ['FOR YOUR STUDIO', 'Brand & marketing guidance', 'Discuss the local launch and marketing support in your franchise scope.'],
              ['FOR YOUR STUDIO', 'Customer operations guidance', 'Review customer handling, CRM and billing support with the team.'],
            ] as $benefit)
              <article>
                <span>{{ $benefit[0] }}</span>
                <h3>{{ $benefit[1] }}</h3>
                <p>{{ $benefit[2] }}</p>
              </article>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    <section class="cdf-section cdf-soft">
      <div class="container">
        <div class="cdf-heading">
          <div>
            <span class="cdf-eyebrow">AN ILLUSTRATIVE DETAILING JOURNEY</span>
            <h2>From first look<br>to final handover.</h2>
          </div>
          <p>Actual steps depend on the service ordered. Images show general car-care work, not a promise that every treatment is included.</p>
        </div>
        <ol class="cdf-workflow">
          @foreach($workflow as $step)
            <li>
              <div class="cdf-workflow-media">
                <img src="{{ asset($step[2]) }}" alt="{{ $step[3] }}" loading="lazy" decoding="async">
              </div>
              <div>
                <span class="cdf-number">0{{ $loop->iteration }}</span>
                <h3>{{ $step[0] }}</h3>
                <p>{{ $step[1] }}</p>
              </div>
            </li>
          @endforeach
        </ol>
      </div>
    </section>

    <section class="cdf-section">
      <div class="container">
        <div class="cdf-heading">
          <div>
            <span class="cdf-eyebrow">A CLOSER LOOK AT CAR CARE</span>
            <h2>See the difference<br>in the details.</h2>
          </div>
          <p>Workmanship and studio imagery from our detailing bays. Individual results depend on the vehicle and selected service.</p>
        </div>
        <div class="cdf-gallery">
          @foreach($gallery as $photo)
            <figure>
              <img src="{{ asset($photo[0]) }}" alt="{{ $photo[2] }}" loading="lazy" decoding="async">
              <figcaption>{{ $photo[1] }}</figcaption>
            </figure>
          @endforeach
        </div>
      </div>
    </section>

    <section class="cdf-section cdf-franchise-section" id="franchise-opportunity">
      <div class="container cdf-franchise-grid">
        <figure>
          <img src="{{ asset('assets/images/backgrounds/contact-studio-card.jpg') }}" alt="Exppress Car Wash detailing studio bay and customer lounge" loading="lazy" decoding="async">
        </figure>
        <div>
          <span class="cdf-eyebrow">BUILD WITH EXPPRESS</span>
          <h2>Start your own<br>car detailing studio.</h2>
          <p>Explore a franchise model with setup, equipment and operational guidance. Discuss what is included for your proposed city and studio format before making a commitment.</p>
          <ul class="cdf-checks">
            <li>Location evaluation and studio planning</li>
            <li>Equipment and service-workflow guidance</li>
            <li>Technical and operational staff training</li>
            <li>Brand, launch and marketing support</li>
          </ul>
          <div class="cdf-actions">
            <a class="thm-btn ecw-btn" href="{{ route('franchise.create') }}"><span class="ecw-btn__label">Apply for Franchise</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            <a class="cdf-link ecw-btn" href="#studio-requirements"><span class="ecw-btn__label">Check Requirements</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
          </div>
        </div>
      </div>
    </section>

    <section class="cdf-section">
      <div class="container">
        <div class="cdf-heading">
          <div>
            <span class="cdf-eyebrow">FROM ENQUIRY TO READINESS</span>
            <h2>Your studio journey.</h2>
          </div>
          <p>Typical discussion and preparation stages, subject to evaluation and the agreed franchise terms.</p>
        </div>
        <ol class="cdf-setup">
          @foreach($journey as $step)
            <li>
              <span class="cdf-number">0{{ $loop->iteration }}</span>
              <h3>{{ $step[0] }}</h3>
              <p>{{ $step[1] }}</p>
            </li>
          @endforeach
        </ol>
        <a class="cdf-link ecw-btn" href="{{ route('franchise.process') }}"><span class="ecw-btn__label">Explore the full franchise process</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
      </div>
    </section>

    <section class="cdf-section cdf-soft" id="studio-requirements">
      <div class="container">
        <div class="cdf-heading">
          <div>
            <span class="cdf-eyebrow">PLAN THE PRACTICAL DETAILS</span>
            <h2>A studio starts<br>with the right foundations.</h2>
          </div>
          <p>Use these points to prepare for your discussion. Final specifications and commercial terms are confirmed during franchise evaluation.</p>
        </div>
        <div class="cdf-requirements">
          @foreach($requirements as $item)
            <article class="cdf-card">
              <i class="fa-solid {{ $item[0] }}" aria-hidden="true"></i>
              <h3>{{ $item[1] }}</h3>
              <p>{{ $item[2] }}</p>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="cdf-section">
      <div class="container">
        <div class="cdf-how">
          <div>
            <span class="cdf-eyebrow">HOW WE WORK</span>
            <h2>Clarity before<br>the next step.</h2>
          </div>
          <div class="cdf-how-card">
            <h3>For your vehicle</h3>
            <p>Discuss concerns, confirm the selected treatment and ask about aftercare before leaving the studio.</p>
          </div>
          <div class="cdf-how-card">
            <h3>For your business</h3>
            <p>Review the proposed location, equipment and agreed support with the franchise team before proceeding.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="cdf-section cdf-soft">
      <div class="container">
        <span class="cdf-eyebrow">BETWEEN STUDIO VISITS</span>
        <h2>Keep the care going.</h2>
        <div class="cdf-tips">
          @foreach([
            ['Wash thoughtfully', 'Use suitable products and gentle methods, particularly on a coated or protected finish.'],
            ['Address contamination', 'Remove bird droppings and other contamination promptly using an appropriate cleaning method.'],
            ['Review as needed', 'Plan inspection and maintenance around driving conditions, storage and your car’s condition.'],
          ] as $tip)
            <article>
              <h3>{{ $tip[0] }}</h3>
              <p>{{ $tip[1] }}</p>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="cdf-section">
      <div class="container">
        <div class="cdf-faq-panel">
          <div>
            <span class="cdf-eyebrow">QUESTIONS, ANSWERED</span>
            <h2>Your car.<br>Your studio plans.</h2>
            <div class="cdf-faq">
              @foreach($faqs as $faq)
                <details @if($loop->first) open @endif id="cdf-faq-{{ $loop->iteration }}">
                  <summary>{{ $faq[0] }}<span aria-hidden="true">+</span></summary>
                  <p>{{ $faq[1] }}</p>
                </details>
              @endforeach
            </div>
          </div>
          <aside class="cdf-intent">
            <span class="cdf-eyebrow">CHOOSE YOUR NEXT STEP</span>
            <h3>How can we help?</h3>
            <p>Use the established forms to reach the right team.</p>
            <div class="cdf-intent-actions">
              <a class="thm-btn ecw-btn" href="{{ route('booking.create') }}"><span class="ecw-btn__label">Book Car Detailing</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
              <a class="cdf-outline" href="{{ route('franchise.create') }}">Franchise Enquiry &#8599;</a>
              <a class="cdf-link ecw-btn" href="{{ route('contact') }}"><span class="ecw-btn__label">Contact the team</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            </div>
          </aside>
        </div>
      </div>
    </section>

    <section class="cdf-section cdf-last">
      <div class="container">
        <div class="cdf-closing">
          <div>
            <span class="cdf-eyebrow">TWO PATHS. ONE EXPPRESS.</span>
            <h2>Care for your car.<br>Or build a car care business.</h2>
          </div>
          <div class="cdf-closing-actions">
            <a class="thm-btn ecw-btn ecw-btn--dark" href="{{ route('outlets.index') }}"><span class="ecw-btn__label">Find a Nearby Studio</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            <a class="cdf-link ecw-btn" href="{{ route('franchise.create') }}"><span class="ecw-btn__label">Apply for a Franchise</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
          </div>
        </div>
      </div>
    </section>
  </main>
</div>
@endsection
