@extends('layouts.main')

@section('title', 'Frequently Asked Questions | Exppress Car Wash')
@section('meta_description', 'Find answers to common questions about Exppress Car Wash services, wash packages, detailing, ceramic coating, PPF, and franchise partnerships.')
@section('meta_keywords', 'exppress car wash faq, car wash questions, ceramic coating queries, ppf questions, car wash franchise faq')

@section('content')
  @include('partials.page-header', [
    'title' => 'Frequently Asked Questions',
    'eyebrow' => 'Help Center & Knowledge Base',
    'subtitle' => 'Everything you need to know about our mechanized car wash programs, detailing techniques, protective coatings, and franchise business model.',
    'breadcrumb' => 'FAQ'
  ])

  <section class="faq-page py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          
          <!-- Section 1: Car Wash Services -->
          <div class="mb-5">
            <div class="d-flex align-items-center gap-3 mb-3">
              <span class="badge bg-warning text-dark rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                <i class="fas fa-car"></i>
              </span>
              <h2 class="h4 fw-bold mb-0" style="font-family: var(--crank-font-two);">Car Washing & Cleaning Packages</h2>
            </div>
            @include('partials.faq-accordion', [
              'id' => 'faqWash',
              'faqs' => [
                [
                  'q' => 'How long does a standard Exppress Car Wash take?',
                  'a' => 'Our trademark Exppress 1 and Exppress 2 wash packages are completed in approximately 15 to 25 minutes using high-pressure mechanized equipment and multi-technician synchronization. More comprehensive programs like Exppress 3 or UCC take between 30 to 45 minutes.'
                ],
                [
                  'q' => 'Does frequent mechanized washing cause swirl marks or paint scratches?',
                  'a' => 'No. We use touchless high-pressure rinses to strip away abrasive road grit before any contact occurs. When washing, our staff uses premium, ultra-plush microfiber wash mitts alongside pH-neutral, high-lubricity shampoos imported from Mafra Italy, preventing swirl marks.'
                ],
                [
                  'q' => 'How does Exppress Car Wash recycle water?',
                  'a' => 'All Exppress outlets are equipped with advanced multi-stage automated water reclamation and filtration systems that recycle up to 95% of wash water. This saves hundreds of liters of fresh water per vehicle while meeting stringent environmental standards.'
                ],
                [
                  'q' => 'What is the difference between Exppress 1, Exppress 2, and Exppress 3?',
                  'a' => '<strong>Exppress 1</strong> is our express exterior wash (rinse, foam, wheel cleaning, tire shine). <strong>Exppress 2</strong> adds comprehensive interior cabin vacuuming, dashboard wiping, and door jamb cleaning. <strong>Exppress 3</strong> includes everything in Exppress 2 plus spray wax polish and AC vent freshening.'
                ]
              ]
            ])
          </div>

          <!-- Section 2: Detailing, Ceramic & PPF -->
          <div class="mb-5">
            <div class="d-flex align-items-center gap-3 mb-3">
              <span class="badge bg-warning text-dark rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                <i class="fas fa-shield-alt"></i>
              </span>
              <h2 class="h4 fw-bold mb-0" style="font-family: var(--crank-font-two);">Detailing, Ceramic Coating & PPF</h2>
            </div>
            @include('partials.faq-accordion', [
              'id' => 'faqProtection',
              'faqs' => [
                [
                  'q' => 'What is the main difference between Ceramic Coating and Paint Protection Film (PPF)?',
                  'a' => '<strong>Ceramic Coating</strong> is a liquid nano-silica polymer that hardens over factory clear coat to provide intense gloss, UV defense, chemical resistance, and extreme water beading (hydrophobic). <strong>Paint Protection Film (PPF)</strong> is a thick (180–200 micron), transparent physical TPU urethane shield with self-healing properties that physically absorbs stone chips, scratches, and door dings.'
                ],
                [
                  'q' => 'How long does Ceramic Coating last?',
                  'a' => 'We offer 1-Year, 2-Year, and 5-Year dual-layer warranty packages. Lifespan depends on vehicle storage, periodic maintenance washes, and timely annual booster coat inspections.'
                ],
                [
                  'q' => 'Can small scratches on PPF heal on their own?',
                  'a' => 'Yes! Our high-grade TPU films feature an elastomeric self-healing topcoat. Swirl marks, wash scuffs, and light scratches will vanish when exposed to direct sunlight, hot water, or a heat gun.'
                ],
                [
                  'q' => 'What does interior car detailing include?',
                  'a' => 'Interior detailing involves deep fabric steam extraction, upholstery stain removal, leather cleaning & rich conditioning, headliner cleaning, dashboard dressing, trunk detailing, and ozone air disinfection for germ and odor eradication.'
                ]
              ]
            ])
          </div>

          <!-- Section 3: Franchise & Business -->
          <div class="mb-5">
            <div class="d-flex align-items-center gap-3 mb-3">
              <span class="badge bg-warning text-dark rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                <i class="fas fa-handshake"></i>
              </span>
              <h2 class="h4 fw-bold mb-0" style="font-family: var(--crank-font-two);">Franchise & Commercial Queries</h2>
            </div>
            @include('partials.faq-accordion', [
              'id' => 'faqFranchise',
              'faqs' => [
                [
                  'q' => 'What is the minimum investment required to open an Exppress Car Wash franchise?',
                  'a' => 'Investment starts from approximately ₹14–18 Lakhs for an Express Wash center and up to ₹30–35 Lakhs for a flagship multi-bay detailing hub. This covers machinery, site branding, training, initial chemical inventories, and marketing support.'
                ],
                [
                  'q' => 'What space and infrastructure is needed for an outlet?',
                  'a' => 'A minimum carpet area of 1,000 to 1,500 sq. ft. is required with suitable road frontage, 3-phase electricity connection, and municipal or commercial water drainage permissions.'
                ],
                [
                  'q' => 'Does Exppress Car Wash provide staff recruitment and training?',
                  'a' => 'Yes. All technicians and outlet supervisors undergo mandatory 14-day rigorous training at the Manmachine Training Academy covering machine handling, detailing protocols, customer service, and billing software.'
                ]
              ]
            ])
          </div>


        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner')
@endsection
