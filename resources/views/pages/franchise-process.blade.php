@extends('layouts.main')
@section('title', 'Exppress Car Wash Franchise Process | Steps to Launch')
@section('meta_description', 'Learn the Exppress Car Wash franchise process, from enquiry and location evaluation to agreement, outlet setup, training and launch support.')
@section('og_image', 'https://www.exppresscarwash.com/assets/images/resources/cdf-franchise-studio.jpg')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/franchise-process.css') }}?v={{ filemtime(public_path('assets/css/franchise-process.css')) }}">
@endpush
@section('content')
@php
$steps = [
  ['name' => 'Enquiry & Application', 'summary' => 'Share city, property and budget details.', 'lead' => 'Start with your plans, not a commitment.', 'copy' => 'Submit your contact details, preferred location, available capital and property status through the existing application. Use the message field for your preferred starting period or questions.', 'checks' => ['City and state', 'Available or planned space', 'Budget bracket and contact details'], 'icon' => 'fa-file-lines', 'cue' => 'YOUR PLANS', 'items' => ['Location', 'Property', 'Budget']],
  ['name' => 'Evaluation & Discussion', 'summary' => 'Review suitability and expectations.', 'lead' => 'Understand the fit on both sides.', 'copy' => 'Discuss your city, proposed site and preferred format with the franchise team. Evaluation is an opportunity to clarify expectations; it is not automatic approval.', 'checks' => ['Proposed service mix', 'Location suitability', 'Roles and expectations'], 'icon' => 'fa-comments', 'cue' => 'THE DISCUSSION', 'items' => ['City + site', 'Format', 'Suitability']],
  ['name' => 'Agreement', 'summary' => 'Confirm and sign the applicable commercial terms.', 'lead' => 'Get the details in writing.', 'copy' => 'Review the final scope, fees, responsibilities and legal terms before signing. Ask the franchise team for the current written commercial documents and clarification on anything uncertain.', 'checks' => ['Included and additional costs', 'Support scope and responsibilities', 'Applicable agreement terms'], 'icon' => 'fa-file-signature', 'cue' => 'WRITTEN SCOPE', 'items' => ['Commercials', 'Responsibilities', 'Agreement']],
  ['name' => 'Site Setup', 'summary' => 'Prepare layout, systems, branding and equipment.', 'lead' => 'Turn an approved plan into a working studio.', 'copy' => 'Coordinate layout, infrastructure, equipment and branding around the selected format. Property readiness, permissions and installation requirements affect progress.', 'checks' => ['Layout and vehicle movement', 'Utilities and permissions', 'Equipment and branding'], 'icon' => 'fa-screwdriver-wrench', 'cue' => 'SITE READINESS', 'items' => ['Layout', 'Equipment', 'Systems']],
  ['name' => 'Training', 'summary' => 'Train management and service teams.', 'lead' => 'Prepare the people who will run the outlet.', 'copy' => 'Discuss technical and operations training for the services in your approved format. Topics can include working methods, equipment, customer service and studio management.', 'checks' => ['Service delivery and checks', 'Customer handling', 'Booking, billing and reporting'], 'icon' => 'fa-users-gear', 'cue' => 'TEAM READINESS', 'items' => ['Technical', 'Operations', 'Customer care']],
  ['name' => 'Launch & Support', 'summary' => 'Open the outlet and begin operations.', 'lead' => 'Opening is a milestone, not the finish line.', 'copy' => 'Prepare the opening plan, then begin operations with the support agreed for your format. Local execution and customer relationships remain part of the owner’s daily work.', 'checks' => ['Opening activities', 'Agreed post-launch support', 'Local operating responsibilities'], 'icon' => 'fa-flag-checkered', 'cue' => 'OPENING + OPERATIONS', 'items' => ['Launch plan', 'Service', 'Ongoing care']],
];

$faqs = [
  ['How do I apply for an Exppress Car Wash franchise?', 'Use the Start Franchise Application link to open the existing application form. Share your contact, location, budget and property information for review.'],
  ['What details do I need for the first enquiry?', 'Prepare your name, phone, email, city and state, available capital and space or property status. Add your preferred starting period and questions in the message field.'],
  ['What happens after my application is submitted?', 'The team reviews your enquiry and discusses suitability, location and current commercial terms. Submission does not guarantee acceptance or territory approval.'],
  ['What are the basic space and site requirements?', 'Requirements depend on the format, layout and equipment. Discuss usable space, frontage, vehicle access, utilities and local permissions with the franchise team before committing to a property.'],
  ['How is the franchise investment determined?', 'Request a current written proposal. City, property condition, fit-out, equipment, service mix and working capital affect the total. Do not rely on a single starting figure as a complete quotation.'],
  ['Do I need previous car care experience?', 'The published guidance allows enquiries from people without prior car-care experience. Discuss training needs; the owner still manages the team, expenses and local operations.'],
  ['What training and support are available?', 'Discuss technical training, setup planning, equipment, systems and launch guidance. Exact content, deliverables and service levels depend on the approved format and agreement.'],
  ['How long can setup and launch take?', 'Timing depends on site approval, agreement, property readiness, permits, fit-out, installations and training. A preferred starting period is a preference, not a promised opening date.'],
  ['Where can I get the current franchise terms?', 'Contact the franchise team through the application or contact page for the current written proposal, responsibilities and commercial terms. Review them before signing.'],
];
@endphp

<div class="fp-page-shell">
  @include('partials.page-header', [
    'title' => 'Franchise Process',
    'eyebrow' => 'Exppress Car Wash Franchise',
    'subtitle' => 'Explore how our franchise process works, from the first discussion and location review to agreement, studio setup, team training and launch.',
    'parent' => 'Franchise',
    'parentUrl' => route('franchise.page'),
    'breadcrumb' => 'Franchise Process',
    'bg' => 'assets/images/resources/cdf-franchise-studio.jpg',
  ])

  <main class="fp-page">
    <section class="fp-hero" aria-labelledby="fp-title">
      <div class="container">
        <div class="fp-hero-grid">
          <div>
            <span class="fp-eyebrow">EXPPRESS CAR WASH FRANCHISE</span>
            <h2 class="fp-hero-title" id="fp-title">A Clear Path From<br>Franchise Enquiry<br>to <em>Outlet Launch.</em></h2>
            <p class="fp-lead">Explore how our franchise process works, from the first discussion and location review to agreement, studio setup, team training and launch.</p>
            <div class="fp-actions">
              <a class="thm-btn ecw-btn" href="{{ route('franchise.create') }}"><span class="ecw-btn__label">Apply for Franchise</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
              <a class="fp-link ecw-btn" href="#franchise-steps"><span class="ecw-btn__label">Explore the Process</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            </div>
            <ul class="fp-hero-points">
              <li>Setup guidance</li>
              <li>Team preparation</li>
              <li>Agreed ongoing support</li>
            </ul>
          </div>
          <figure class="fp-hero-photo">
            <img src="{{ asset('assets/images/resources/cdf-franchise-studio.jpg') }}" alt="Exppress Car Wash multi-bay detailing studio with service bays and lounge" fetchpriority="high">
            <figcaption>ENQUIRY <span aria-hidden="true">&rarr;</span> LAUNCH</figcaption>
          </figure>
        </div>
      </div>
    </section>

    <nav class="fp-jump" aria-label="Franchise process sections">
      <div class="container">
        @foreach(['overview' => 'Overview', 'benefits' => 'Benefits', 'franchise-steps' => 'Steps', 'setup' => 'Setup', 'training' => 'Training', 'support' => 'Support', 'faq' => 'FAQs', 'apply' => 'Apply'] as $id => $label)
          <a href="#{{ $id }}">{{ $label }}</a>
        @endforeach
      </div>
    </nav>

    <section class="fp-section fp-soft" id="overview">
      <div class="container">
        <div class="fp-heading">
          <div>
            <span class="fp-eyebrow">THE PROCESS AT A GLANCE</span>
            <h2>Six Stages.<br>One Structured Journey.</h2>
          </div>
          <p>A clear sequence, with the details and timing assessed case by case. Follow each milestone to see what comes next.</p>
        </div>
        <ol class="fp-milestones">
          @foreach($steps as $step)
            <li>
              <a href="#fp-step-{{ $loop->iteration }}">
                <span class="fp-circle">0{{ $loop->iteration }}</span>
                <h3>{{ $step['name'] }}</h3>
                <p>{{ $step['summary'] }}</p>
                <span class="fp-view">View details &#8599;</span>
              </a>
            </li>
          @endforeach
        </ol>
      </div>
    </section>

    <section class="fp-section" id="benefits">
      <div class="container">
        <div class="fp-showcase">
          <div class="fp-heading">
            <div>
              <span class="fp-eyebrow">WHY PARTNER WITH EXPPRESS</span>
              <h2>Start With an Established<br>Car Care System.</h2>
            </div>
            <p>Explore the framework, then confirm the scope for your proposed studio. No promise of approval or profitability is implied.</p>
          </div>
          <div class="fp-benefits-layout">
            <figure>
              <img src="{{ asset('assets/images/resources/about-focus-center.jpg') }}" loading="lazy" decoding="async" alt="Detailing specialist applying snow foam during a professional vehicle wash">
            </figure>
            <div class="fp-benefit-grid">
              @foreach([
                ['fa-location-dot', 'Established Network', 'Discuss operating studios and the brand’s approach while evaluating your plans.'],
                ['fa-compass-drafting', 'Location & Setup Guidance', 'Review the site and layout for the approved service format.'],
                ['fa-users-gear', 'Technical Training', 'Prepare the team for the services and equipment selected.'],
                ['fa-comments', 'Operational & Marketing Support', 'Confirm systems, launch guidance and continuing support in your agreement.'],
              ] as $benefit)
                <article>
                  <i class="fa-solid {{ $benefit[0] }}" aria-hidden="true"></i>
                  <h3>{{ $benefit[1] }}</h3>
                  <p>{{ $benefit[2] }}</p>
                </article>
              @endforeach
            </div>
          </div>
          <div class="fp-showcase-actions">
            <a class="fp-link ecw-btn" href="{{ route('franchise.page') }}"><span class="ecw-btn__label">Explore Franchise Benefits</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
          </div>
        </div>
      </div>
    </section>

    <section class="fp-section" id="franchise-steps">
      <div class="container">
        <div class="fp-heading">
          <div>
            <span class="fp-eyebrow">FROM INTEREST TO OPENING DAY</span>
            <h2>Step-by-Step<br>Franchise Process.</h2>
          </div>
          <p>What to prepare, what to discuss and what to confirm at each stage.</p>
        </div>
        <div class="fp-detail-list">
          @foreach($steps as $step)
            <article class="fp-detail" id="fp-step-{{ $loop->iteration }}">
              <div class="fp-detail-copy">
                <span class="fp-step-number">0{{ $loop->iteration }}</span>
                <h3>{{ $step['name'] }}</h3>
                <strong class="fp-step-lead">{{ $step['lead'] }}</strong>
                <p>{{ $step['copy'] }}</p>
                <ul class="fp-checks">
                  @foreach($step['checks'] as $check)
                    <li>{{ $check }}</li>
                  @endforeach
                </ul>
              </div>
              <div class="fp-diagram" role="img" aria-label="{{ $step['name'] }}: {{ implode(', ', $step['items']) }}">
                <div class="fp-diagram-top">
                  <span>STAGE 0{{ $loop->iteration }}</span>
                  <i class="fa-solid {{ $step['icon'] }}" aria-hidden="true"></i>
                </div>
                <span class="fp-diagram-cue">{{ $step['cue'] }}</span>
                <ol aria-hidden="true">
                  @foreach($step['items'] as $item)
                    <li><span>0{{ $loop->iteration }}</span>{{ $item }}</li>
                  @endforeach
                </ol>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="fp-section fp-soft" id="setup">
      <div class="container">
        <div class="fp-heading">
          <div>
            <span class="fp-eyebrow">STUDIO PREPARATION</span>
            <h2>What Goes Into a<br>Franchise-Ready Outlet?</h2>
          </div>
          <p>Use the approved format to plan the space, equipment and customer experience. Confirm who supplies and pays for each item.</p>
        </div>
        <div class="fp-setup-grid">
          <figure>
            <img src="{{ asset('assets/images/resources/fp-studio-setup.jpg') }}" loading="lazy" decoding="async" alt="Modern mechanized car wash bay with wall-mounted pressure reels, drainage grates and LED lighting">
            <figcaption>Illustrative studio setup; your bay layout and equipment plan are reviewed individually.</figcaption>
          </figure>
          <div class="fp-setup-groups">
            @foreach([
              ['Site and infrastructure', 'Layout, vehicle movement, drainage, power and safety review.'],
              ['Service equipment', 'Approved wash, vacuum, detailing and water-management equipment appropriate to the selected format.'],
              ['Customer and brand experience', 'Signage, service zones, waiting area where relevant, workflow and systems.'],
            ] as $group)
              <article>
                <span>0{{ $loop->iteration }}</span>
                <div>
                  <h3>{{ $group[0] }}</h3>
                  <p>{{ $group[1] }}</p>
                </div>
              </article>
            @endforeach
          </div>
        </div>
        <div class="fp-responsibilities">
          <article>
            <span class="fp-eyebrow">BRAND SUPPORT</span>
            <h3>Guidance within the agreed scope.</h3>
            <p>Discuss layout, equipment planning, branding and training. Supply, installation and service obligations must be confirmed in the agreement.</p>
          </article>
          <article>
            <span class="fp-eyebrow">FRANCHISE PARTNER RESPONSIBILITIES</span>
            <h3>Local preparation and execution.</h3>
            <p>Plan property readiness, local permissions, staffing and expenses. Confirm the division of work and ongoing responsibilities before proceeding.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="fp-section" id="training">
      <div class="container">
        <div class="fp-heading">
          <div>
            <span class="fp-eyebrow">PEOPLE &amp; OPERATIONS</span>
            <h2>Training That Prepares<br>Your Team for Day One.</h2>
          </div>
          <p>Discuss the learning needs of the management and service team. Training content depends on the approved format.</p>
        </div>
        <div class="fp-training-grid">
          @foreach([
            ['fa-screwdriver-wrench', 'Technical Skills', 'Approved wash methods, chemical handling, detailing tools and service checks.'],
            ['fa-clipboard-check', 'Daily Operations', 'Customer handling, quality checks, booking and billing workflows, and reporting.'],
            ['fa-bullhorn', 'Local Marketing & Launch', 'Discuss promotional planning, local listings, launch assets and reviews management.'],
          ] as $track)
            <article>
              <i class="fa-solid {{ $track[0] }}" aria-hidden="true"></i>
              <h3>{{ $track[1] }}</h3>
              <p>{{ $track[2] }}</p>
            </article>
          @endforeach
        </div>
        <aside class="fp-prelaunch">
          <figure class="fp-prelaunch-photo">
            <img src="{{ asset('assets/images/resources/fp-team-training.jpg') }}" loading="lazy" decoding="async" alt="Senior detailing trainer demonstrating paint polishing technique to franchise studio trainees">
          </figure>
          <div class="fp-prelaunch-body">
            <span class="fp-eyebrow">BEFORE LAUNCH</span>
            <h3>A practical readiness check.</h3>
            <p>Illustrative checks, not a certification.</p>
            <ul>
              @foreach(['Staff readiness', 'Equipment tests', 'Local approvals', 'Signage', 'Booking workflow', 'Opening plan'] as $check)
                <li>{{ $check }}</li>
              @endforeach
            </ul>
          </div>
        </aside>
      </div>
    </section>

    <section class="fp-section fp-support" id="support">
      <div class="container">
        <div class="fp-heading">
          <div>
            <span class="fp-eyebrow">BEYOND OPENING DAY</span>
            <h2>Support Designed<br>for Consistency.</h2>
          </div>
          <p>Exact service levels, availability and charges depend on the current franchise agreement.</p>
        </div>
        <div class="fp-support-grid">
          @foreach([
            ['Service & process guidance', 'Clarify how operating questions are handled.'],
            ['Training updates', 'Discuss learning and refresher support.'],
            ['Reviews where included', 'Confirm any audits or performance reviews.'],
            ['Product access', 'Review consumable supply and ordering arrangements.'],
            ['Marketing guidance', 'Discuss agreed continuing brand and local support.'],
          ] as $item)
            <article>
              <span>0{{ $loop->iteration }}</span>
              <h3>{{ $item[0] }}</h3>
              <p>{{ $item[1] }}</p>
            </article>
          @endforeach
        </div>
        <aside class="fp-local">
          <h3>What You Manage Locally</h3>
          <p>Staffing, utilities, rent, compliance, service quality and customer relationships remain important owner responsibilities.</p>
        </aside>
      </div>
    </section>

    <section class="fp-section" id="timeline">
      <div class="container">
        <div class="fp-heading">
          <div>
            <span class="fp-eyebrow">PROJECT PLANNING</span>
            <h2>Opening Depends on Site<br>and Approval Readiness.</h2>
          </div>
          <p>A preferred starting period helps the discussion; it is not a promised opening date. No fixed duration is assigned to these phases.</p>
        </div>
        <ol class="fp-readiness">
          @foreach($steps as $step)
            <li>
              <span>0{{ $loop->iteration }}</span>
              <strong>{{ $step['name'] }}</strong>
            </li>
          @endforeach
        </ol>
        <div class="fp-dependencies">
          <h3>What can affect progress?</h3>
          <p>Location approval, agreement, property readiness, permits, fit-out, installation and training. Have a property already? Share the site information during your enquiry.</p>
        </div>
      </div>
    </section>

    <section class="fp-section fp-soft" id="apply">
      <div class="container fp-apply-layout">
        <div>
          <span class="fp-eyebrow">NEXT STEP</span>
          <h2>Prepare Your<br>Franchise Enquiry.</h2>
          <ul class="fp-checks">
            <li>Name, phone and email</li>
            <li>Preferred city and state</li>
            <li>Available or planned space and property status</li>
            <li>Budget bracket</li>
            <li>Preferred timeframe and questions in your message</li>
          </ul>
        </div>
        <aside class="fp-application-card">
          <span class="fp-eyebrow">START WITH THE ESSENTIALS</span>
          <h3>Your plans.<br>A useful first conversation.</h3>
          <p>The team will review your enquiry and contact you about suitability and current commercial terms.</p>
          <div class="fp-application-actions">
            <a class="thm-btn ecw-btn" href="{{ route('franchise.create') }}"><span class="ecw-btn__label">Start Franchise Application</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            <a class="fp-link ecw-btn" href="{{ route('contact') }}"><span class="ecw-btn__label">Ask a question first</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
          </div>
        </aside>
      </div>
    </section>

    <section class="fp-section" id="faq">
      <div class="container fp-faq-layout">
        <div>
          <span class="fp-eyebrow">FRANCHISE FAQs</span>
          <h2>Questions Before<br>You Get Started?</h2>
          <p>Discuss your specific plans and request current written terms before making a commitment.</p>
        </div>
        <div class="fp-faq">
          @foreach($faqs as $faq)
            <details id="fp-faq-{{ $loop->iteration }}" @if($loop->first) open @endif>
              <summary>{{ $faq[0] }}<span aria-hidden="true">+</span></summary>
              <p>{{ $faq[1] }}</p>
            </details>
          @endforeach
        </div>
      </div>
    </section>

    <section class="fp-section fp-final-section">
      <div class="container">
        <div class="fp-final">
          <div>
            <span class="fp-eyebrow">YOUR FRANCHISE JOURNEY</span>
            <h2>Ready to Take<br>the First Step?</h2>
            <p>Tell us about your preferred location and franchise plans. Our team can explain the current process and next requirements.</p>
          </div>
          <div class="fp-final-actions">
            <a class="thm-btn ecw-btn" href="{{ route('franchise.create') }}"><span class="ecw-btn__label">Apply for Franchise</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
            <a class="fp-link ecw-btn" href="{{ route('franchise.page') }}"><span class="ecw-btn__label">Explore Franchise Opportunities</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
          </div>
        </div>
      </div>
    </section>
  </main>
</div>
@endsection
