@props(['faqs' => [], 'id' => 'faqAccordion'])

<div class="accordion accordion-flush bg-transparent" id="{{ $id }}">
  @foreach($faqs as $index => $faq)
    <div class="accordion-item mb-3 border-0 rounded-4 overflow-hidden shadow-sm" style="background: #ffffff;">
      <h3 class="accordion-header" id="{{ $id }}-heading-{{ $index }}">
        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }} fw-bold py-3 px-4 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $id }}-collapse-{{ $index }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="{{ $id }}-collapse-{{ $index }}" style="font-size: 17px; font-family: var(--crank-font-two);">
          {{ $faq['q'] }}
        </button>
      </h3>
      <div id="{{ $id }}-collapse-{{ $index }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="{{ $id }}-heading-{{ $index }}" data-bs-parent="#{{ $id }}">
        <div class="accordion-body px-4 pb-4 pt-1 text-muted" style="font-size: 15px; line-height: 1.8;">
          {!! $faq['a'] !!}
        </div>
      </div>
    </div>
  @endforeach
</div>
