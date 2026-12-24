@extends('layouts.main')

@section('title', '2-Year Ceramic Coating for Cars | Exppress Car Wash')
@section('meta_description', 'Explore Exppress Car Wash 2-year ceramic coating for gloss, water repellency and easier maintenance. Compare packages and find your nearest outlet.')
@section('canonical', 'https://www.exppresscarwash.com/2-year-ceramic-coating')
@section('og_image', 'https://www.exppresscarwash.com/assets/images/ceramic-coating/paint-preparation.webp')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/pages/two-year-ceramic-coating.css') }}">
@endpush

@section('content')
@php
    $benefits = [
        ['gem', 'Stronger gloss retention', 'Suitable paint preparation and coating help keep the finish reflective. Everyday use and care affect the result.'],
        ['droplet', 'Hydrophobic performance', 'Water beads and releases more readily from correctly coated paint, supporting easier washing and drying.'],
        ['shield-halved', 'UV & stain resistance', 'Adds a surface barrier against some common contaminants and helps reduce environmental effects. Prompt cleaning still matters.'],
        ['calendar-check', 'Balanced ownership cost', 'A medium-term alternative between entry-level and longer-term packages. Compare the actual quote and inclusions locally.'],
    ];
    $expectations = [
        ['Who benefits most?', 'Daily-driven cars, owners keeping their vehicle beyond a year and drivers who value gloss and easier routine cleaning.'],
        ['What does it help resist?', 'Everyday grime, some environmental contamination and routine water exposure. Effectiveness depends on the system, preparation and care.'],
        ['What will it not prevent?', 'Deep scratches, impacts, dents or stone chips. Discuss PPF when physical surface protection is the priority.'],
    ];
    $steps = [
        ['Vehicle wash', 'Remove dust, road grime and visible dirt before working on the paint.'],
        ['Surface decontamination', 'Address bonded contaminants where necessary to prepare a cleaner surface.'],
        ['Paint inspection', 'Examine swirl marks, defects and overall surface condition.'],
        ['Correction, if required', 'Discuss appropriate correction and confirm whether it is quoted separately.'],
        ['Ceramic application', 'Apply the selected coating according to the manufacturer’s guidance.'],
        ['Product-specific curing', 'Follow the coating system’s cure times and initial care restrictions.'],
        ['Final quality check', 'Inspect the finish and explain the washing and aftercare requirements.'],
    ];
    $packages = [
        ['1', 'Entry-level option', 'Trying ceramic protection or planning a shorter ownership cycle.', 'services.ceramic.1yr', 'View 1-Year Coating'],
        ['2', 'Balanced medium-term option', 'Keeping your car for multiple years and seeking easier regular upkeep.', null, 'Enquire About 2-Year'],
        ['5', 'Longer-term option', 'Comparing a longer intended coating cycle for longer ownership plans.', 'services.ceramic.5yr', 'View 5-Year Coating'],
    ];
    $faqs = [
        ['Which coating product does the 2-year package use?', 'Earlier package information references MAFRA Forever Young 2.0. Current product selection can vary. Confirm the exact coating, warranty terms and package inclusions with your outlet before booking.'],
        ['Is the 2-year option worth considering over a 1-year option?', 'It can suit owners wanting a longer planned service cycle. The value depends on the quoted price, preparation, driving conditions and maintenance, rather than package duration alone.'],
        ['Does ceramic coating make washing easier?', 'A hydrophobic surface often releases water and some dirt more readily. Regular gentle washing and proper drying are still necessary; water spots can still occur.'],
        ['Does ceramic coating prevent stone chips or deep scratches?', 'No. It does not make paint scratch-proof or prevent deep scratches, dents or stone chips. Ask about suitable PPF if road-impact protection is your main concern.'],
        ['How should I maintain the coating?', 'Use suitable pH-neutral shampoo, gentle washing and clean microfiber towels. Remove contaminants promptly and follow the outlet’s curing, first-wash and maintenance instructions.'],
        ['How much does the 2-year package cost?', 'The quote depends on vehicle size, paint condition, preparation requirements, product system and outlet. Request a paint inspection and confirm current inclusions before choosing.'],
        ['Can the coating be applied to a used car?', 'Usually, subject to inspection and suitable preparation. Existing defects may need correction before coating; discuss the required work and quotation with your outlet.'],
    ];
@endphp

<main class="yc2-page" id="main-content">
    <section class="yc2-hero"><div class="container">
        <nav class="yc2-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('services.ceramic') }}">Ceramic Coating</a><span aria-hidden="true">/</span><span aria-current="page">2-Year Ceramic Coating</span></nav>
        <div class="yc2-hero-grid">
            <div class="yc2-hero-copy"><span class="yc2-eyebrow">Mid-range ceramic protection</span><h1>2-Year Ceramic<br>Coating for Cars</h1><p class="yc2-hero-line">A practical balance of gloss, durability and easier maintenance.</p><p>A 2-year ceramic coating is designed for drivers who want longer-lasting gloss and water-repellent paint protection without choosing a longer-term 5-year package. Actual performance depends on preparation, use and maintenance.</p>
                <div class="yc2-actions"><a class="thm-btn ecw-btn" href="{{ route('outlets.index') }}"><span class="ecw-btn__label">Find Nearest Outlet</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a><a class="yc2-link ecw-btn" href="#yc2-enquiry"><span class="ecw-btn__label"><span>Enquire About This Package</span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a></div>
                <ul class="yc2-highlights"><li>Enhanced Gloss</li><li>Hydrophobic Finish</li><li>Routine Washes Made Easier</li></ul>
            </div>
            <figure class="yc2-hero-photo"><img src="{{ asset('assets/images/ceramic-coating/paint-preparation.webp') }}" srcset="{{ asset('assets/images/ceramic-coating/paint-preparation.webp') }} 445w" sizes="(max-width: 767px) calc(100vw - 40px), 445px" width="445" height="445" alt="Dark car being machine-polished in a black and yellow detailing bay" fetchpriority="high"><figcaption><span>Preparation first</span><strong>Choose the plan.<br>Care for the finish.</strong></figcaption></figure>
        </div>
    </div></section>

    <section class="yc2-section"><div class="container yc2-intro-grid">
        <figure class="yc2-photo"><img src="{{ asset('assets/images/cleaning-process/polishing.webp') }}" width="400" height="266" alt="Machine polisher working on dark paint beside a headlight" loading="lazy" decoding="async"><figcaption>Paint preparation imagery from the existing site.</figcaption></figure>
        <div><span class="yc2-eyebrow">The medium-term choice</span><h2>More than entry-level protection, without a long-term commitment.</h2><p>The 2-year option suits owners planning to keep their car for several years and looking for gloss, water-repellent behaviour and easier day-to-day cleaning. Durability varies with the product, preparation, exposure and aftercare.</p>
            <dl class="yc2-reasons"><div><dt><i class="fa-solid fa-calendar-check" aria-hidden="true"></i>Balanced ownership horizon</dt><dd>A medium-term package to discuss alongside how long you plan to keep your vehicle.</dd></div><div><dt><i class="fa-solid fa-droplet" aria-hidden="true"></i>Water-repellent finish</dt><dd>Supports easier routine washing, with regular maintenance still required.</dd></div><div><dt><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>Surface-focused protection</dt><dd>Helps with everyday contamination; it is not protection from stone impacts.</dd></div></dl>
            <aside class="yc2-note"><strong>Confirm before booking</strong><p>Check the exact product, included paint preparation, aftercare schedule and warranty terms with your selected outlet.</p></aside>
        </div>
    </div></section>

    <section class="yc2-section yc2-dark" id="yc2-benefits"><div class="container">
        <div class="yc2-heading-row"><div><span class="yc2-eyebrow">Four reasons to consider it</span><h2>Why Choose a<br>2-Year Ceramic Coating?</h2></div><p>Paint appearance and easier care, balanced around a medium-term ownership plan.</p></div>
        <div class="yc2-benefits">@foreach($benefits as $benefit)<article><i class="fa-solid fa-{{ $benefit[0] }}" aria-hidden="true"></i><h3>{{ $benefit[1] }}</h3><p>{{ $benefit[2] }}</p></article>@endforeach</div>
    </div></section>

    <section class="yc2-section yc2-soft" id="yc2-expectations"><div class="container"><span class="yc2-eyebrow">Set the right expectations</span><h2>Three Things to Know<br>Before Choosing</h2><div class="yc2-expectations">@foreach($expectations as $item)<article><span class="yc2-number" aria-hidden="true">0{{ $loop->iteration }}</span><h3>{{ $item[0] }}</h3><p>{{ $item[1] }}</p>@if($loop->last)<a class="yc2-link ecw-btn" href="{{ route('services.ppf') }}"><span class="ecw-btn__label"><span>Explore PPF</span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>@endif</article>@endforeach</div><p class="yc2-caution">Ceramic coating complements correct car care; it does not replace careful washing or PPF.</p></div></section>

    <section class="yc2-section" id="yc2-process"><div class="container"><div class="yc2-heading-row"><div><span class="yc2-eyebrow">From clean paint to final checks</span><h2>How the Service Works</h2></div><p>A general professional sequence. Your outlet will confirm the preparation scope and product-specific application requirements.</p></div><ol class="yc2-process-list">@foreach($steps as $step)<li><span aria-hidden="true">0{{ $loop->iteration }}</span><h3>{{ $step[0] }}</h3><p>{{ $step[1] }}</p></li>@endforeach</ol><div class="yc2-process-bottom"><p>No fixed application or cure time applies to every car or coating system.</p><a class="yc2-link ecw-btn" href="#yc2-enquiry"><span class="ecw-btn__label"><span>Ask About Application & Preparation</span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a></div></div></section>

    <section class="yc2-section yc2-soft"><div class="container yc2-finish-grid"><figure class="yc2-photo"><img src="{{ asset('assets/images/ceramic-coating/application.webp') }}" width="1000" height="667" alt="Gloved hand wiping a silver car bonnet during surface care" loading="lazy" decoding="async"><figcaption>Care at the surface. Illustrative service imagery.</figcaption></figure><div><span class="yc2-eyebrow">Understand what the layer does</span><h2>An Extra Layer<br>for Daily Paint Care.</h2><p>A coating forms a transparent layer on prepared paint. It supports gloss and hydrophobic behaviour, helping water and some dirt release during cleaning. Water beading does not eliminate water spots; correct washing and drying remain important.</p><dl class="yc2-contrast"><div><dt>Ceramic coating</dt><dd>Gloss, water repellency and easier routine maintenance.</dd></div><div><dt>Paint protection film</dt><dd>Physical surface protection designed to help with road debris and chips.</dd></div></dl><a class="yc2-link ecw-btn" href="{{ route('services.ppf') }}"><span class="ecw-btn__label"><span>Compare Paint Protection Film</span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a></div></div></section>

    <section class="yc2-section" id="yc2-options"><div class="container"><div class="yc2-heading-row"><div><span class="yc2-eyebrow">Compare the intended service cycles</span><h2>One, Two or Five Years.<br>Start with Your Plans.</h2></div><p>Package names describe the offered tiers. They are not guaranteed warranty lengths or a universal promise of durability.</p></div><div class="yc2-packages">@foreach($packages as $package)<article class="yc2-package {{ $package[0] === '2' ? 'yc2-package-current' : '' }}"><span class="yc2-package-tag">{{ $package[0] === '2' ? 'Current package' : 'Compare your options' }}</span><h3><strong>{{ $package[0] }}</strong><span>{{ $package[0] === '1' ? 'Year' : 'Years' }} Ceramic Coating</span></h3><p class="yc2-package-position">{{ $package[1] }}</p><p>{{ $package[2] }}</p><dl><div><dt>Maintenance</dt><dd>Required</dd></div><div><dt>Paint inspection</dt><dd>Required</dd></div><div><dt>Package details</dt><dd>Confirm locally</dd></div></dl><a class="{{ $package[0] === '2' ? 'thm-btn' : 'yc2-link' }} ecw-btn" href="{{ $package[3] ? route($package[3]) : '#yc2-enquiry' }}"><span class="ecw-btn__label">{{ $package[4] }}</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a></article>@endforeach</div><p class="yc2-package-note">Coating selection, quoted price, service inclusion and warranty depend on the outlet and product system. Confirm before booking.</p></div></section>

    <section class="yc2-section yc2-soft" id="yc2-aftercare"><div class="container yc2-aftercare-grid"><div><span class="yc2-eyebrow">Keep the routine gentle</span><h2>Good Maintenance Helps<br>Preserve Results into<br>the Second Year.</h2><ul class="yc2-checklist"><li>Wash with suitable pH-neutral automotive shampoo.</li><li>Avoid abrasive automatic brush washing.</li><li>Use clean microfiber cloths and safe drying techniques.</li><li>Remove bird droppings, tree sap and staining contaminants promptly.</li><li>Follow outlet-specific curing and first-wash instructions.</li><li>Choose <a href="{{ route('services.ppf') }}">PPF</a> when stone-chip protection is the goal.</li></ul><aside class="yc2-year-note"><span class="yc2-number">Around Year 1</span><p>Consider a maintenance inspection <strong>if recommended</strong> by your coating provider. Confirm the schedule and any charges with your outlet.</p></aside></div><figure class="yc2-photo yc2-care-photo"><img src="{{ asset('assets/images/cleaning-process/panel-care.webp') }}" width="614" height="614" alt="Water rinsing a blue car bonnet during exterior cleaning" loading="lazy" decoding="async"><figcaption>Washing remains part of regular coating care.</figcaption></figure></div></section>

    <section class="yc2-section"><div class="container"><div class="yc2-why yc2-dark"><div class="yc2-heading-row"><div><span class="yc2-eyebrow">Why Exppress Car Wash?</span><h2>Preparation Matters.<br>Guidance Matters Too.</h2></div><a class="thm-btn ecw-btn" href="{{ route('outlets.index') }}"><span class="ecw-btn__label">Explore Nearby Outlets</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a></div><div class="yc2-quality">@foreach([
        ['Professional paint inspection', 'A condition-based assessment helps establish suitable preparation before application.'],
        ['Multiple coating options', 'Compare 1-year, 2-year and 5-year pathways around your vehicle and ownership plans.'],
        ['Preparation matters', 'Discuss washing, decontamination and correction where needed, with inclusions confirmed locally.'],
        ['Aftercare guidance', 'Ask for the selected system’s cleaning, curing and maintenance instructions.'],
    ] as $reason)<article><h3>{{ $reason[0] }}</h3><p>{{ $reason[1] }}</p></article>@endforeach</div></div></div></section>

    <section class="yc2-section yc2-gallery-section"><div class="container"><div class="yc2-heading-row"><div><span class="yc2-eyebrow">The work around paint care</span><h2>A Closer Look<br>at the Service.</h2></div><p>Existing brand-site imagery illustrating preparation and care. These are not matched before-and-after photographs or proof of a specific coating result.</p></div><div class="yc2-gallery">
        <figure><img src="{{ asset('assets/images/ceramic-coating/paint-preparation.webp') }}" width="445" height="445" alt="Polishing a dark car in a black and yellow detailing bay" loading="lazy" decoding="async"><figcaption><strong>Paint preparation</strong><span>Detailing-bay imagery used on the existing site.</span></figcaption></figure>
        <figure><img src="{{ asset('assets/images/ceramic-coating/application.webp') }}" width="1000" height="667" alt="A gloved hand carefully wiping vehicle paint with a cloth" loading="lazy" decoding="async"><figcaption><strong>Surface care</strong><span>Careful wiping during exterior treatment.</span></figcaption></figure>
        <figure><img src="{{ asset('assets/images/cleaning-process/polishing.webp') }}" width="400" height="266" alt="A machine polisher working beside a vehicle headlight" loading="lazy" decoding="async"><figcaption><strong>Correction where needed</strong><span>Polishing is assessed before a coating is applied.</span></figcaption></figure>
    </div></div></section>

    <section class="yc2-section yc2-soft" id="yc2-faq"><div class="container yc2-advice-grid"><div><span class="yc2-eyebrow">Current details, before you book</span><h2>Your 2-Year<br>Coating Questions.</h2><div class="yc2-faq">@foreach($faqs as $faq)<details><summary>{{ $faq[0] }}</summary><p>{{ $faq[1] }}</p></details>@endforeach</div></div><aside class="yc2-form-card" id="yc2-enquiry"><span class="yc2-eyebrow">Start with a paint inspection</span><h2>Ask About 2-Year<br>Ceramic Coating</h2><p>Request a consultation and an outlet-specific quote. The team will confirm product selection, preparation, warranty terms and availability.</p>@include('partials.two-year-ceramic-booking-form')</aside></div></section>

    <section class="yc2-close"><div class="container yc2-close-inner"><div><span class="yc2-eyebrow">Protect your paint</span><h2>Find Out if a 2-Year Coating<br>Is Right for Your Car.</h2><p>Get a local paint inspection, current package details and maintenance guidance before choosing.</p></div><div class="yc2-close-actions"><a class="thm-btn ecw-btn" href="{{ route('outlets.index') }}"><span class="ecw-btn__label">Find Nearest Outlet</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a><a class="yc2-link ecw-btn" href="#yc2-enquiry"><span class="ecw-btn__label"><span>Ask About Ceramic Coating</span></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a><a class="yc2-phone" href="tel:+918010044000">+91 80-100-44-000</a></div></div></section>

    <section class="yc2-related" aria-label="Related protection services"><div class="container"><a href="{{ route('services.ceramic') }}">Ceramic Coating Overview <span class="icon-arrow-up-right" aria-hidden="true"></span></a><a href="{{ route('services.ceramic.1yr') }}">1-Year Ceramic Coating <span class="icon-arrow-up-right" aria-hidden="true"></span></a><a href="{{ route('services.ceramic.5yr') }}">5-Year Ceramic Coating <span class="icon-arrow-up-right" aria-hidden="true"></span></a><a href="{{ route('services.ppf') }}">Paint Protection Film <span class="icon-arrow-up-right" aria-hidden="true"></span></a></div></section>
</main>
@endsection
