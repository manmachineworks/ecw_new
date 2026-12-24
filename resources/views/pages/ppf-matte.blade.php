@extends('layouts.main')

@section('title', 'Matte Finish PPF | Satin Automotive Transformation | Exppress Car Wash')
@section('meta_description', 'Transform your glossy car paint into an aggressive satin matte finish without expensive repainting. Enjoy full self-healing TPU stone chip defense.')
@section('meta_keywords', 'matte ppf car, satin ppf, matte paint protection film, stealth car wrap tpu, frozen finish car wrap')

@section('content')
  @include('partials.page-header', [
    'title' => 'Matte Finish PPF',
    'eyebrow' => 'Satin Stealth Transformation',
    'subtitle' => 'Instantly convert your car’s factory gloss paint into a sophisticated satin matte finish while retaining identical high-grade self-healing stone chip defense.',
    'breadcrumb' => 'Matte PPF',
    'parent' => 'Paint Protection Film',
    'parentUrl' => route('services.ppf')
  ])

  <section class="py-5">
    <div class="container">
      <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
          <span class="badge bg-warning text-dark rounded-pill px-3 py-1 text-uppercase fw-bold mb-3">Reversible Customization</span>
          <h2 class="fw-bold mb-3" style="font-family: var(--crank-font-two);">Factory Matte Look Without The Respray Headache</h2>
          <p class="text-muted" style="line-height: 1.8;">
            Factory matte paint jobs are notoriously delicate: they cannot be polished, swirl marks cannot be removed, and even small scratches require repainting entire panels.
          </p>
          <p class="text-muted" style="line-height: 1.8;">
            Our <strong>Matte PPF</strong> solves this entirely. It diffuses light across your existing paint to create an aggressive, frozen satin sheen while giving you a thick 195-micron self-healing TPU shield that is completely scratch-resistant and 100% reversible.
          </p>
          <a href="{{ route('booking.create') }}?service=Matte%20PPF" class="thm-btn ecw-btn"><span class="ecw-btn__label">Request Matte PPF Estimate</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
        </div>

        <div class="col-lg-6">
          <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #171717 0%, #2b271d 100%);">
            <h3 class="h4 fw-bold text-warning mb-4" style="font-family: var(--crank-font-two);">Matte PPF Advantages</h3>
            <ul class="list-unstyled d-flex flex-column gap-3 small text-white-50 mb-0">
              <li class="d-flex align-items-start gap-2">
                <i class="fas fa-check-circle text-warning mt-1"></i>
                <div><strong class="text-white">Preserves Factory Value:</strong> Remove the film years later to reveal factory-mint gloss paint underneath.</div>
              </li>
              <li class="d-flex align-items-start gap-2">
                <i class="fas fa-check-circle text-warning mt-1"></i>
                <div><strong class="text-white">Zero Polishing Maintenance:</strong> No more wax, compounds, or swirl marks to worry about.</div>
              </li>
              <li class="d-flex align-items-start gap-2">
                <i class="fas fa-check-circle text-warning mt-1"></i>
                <div><strong class="text-white">Self-Healing Top Coat:</strong> Scuffs and micro-scratches disappear under the warmth of the sun.</div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-banner')
@endsection
