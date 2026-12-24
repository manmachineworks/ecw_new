@props(['service', 'number'])
<article class="ecw-notch-card">
  <a href="{{ $service['url'] }}" class="ecw-notch-link" aria-labelledby="service-card-{{ $number }}">
    <div class="ecw-notch-cover">
      <div class="ecw-notch-image">
        <img src="{{ asset('assets/images/services/' . $service['image']) }}" alt="{{ $service['alt'] }}" width="{{ $service['width'] }}" height="{{ $service['height'] }}" loading="lazy" decoding="async">
        <!-- <span class="ecw-notch-badge">Service {{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span> -->
      </div>
      <span class="ecw-notch-cut" aria-hidden="true"></span>
      <span class="ecw-notch-fillet ecw-notch-fillet--right" aria-hidden="true"></span>
      <span class="ecw-notch-fillet ecw-notch-fillet--bottom" aria-hidden="true"></span>
      <span class="ecw-notch-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"/></svg></span>
    </div>
    <h3 id="service-card-{{ $number }}">{{ $service['title'] }}</h3>
    <p class="ecw-notch-description">{{ $service['paragraphs'][0] }}</p>
  </a>
  <details class="ecw-notch-details">
    <summary>Service details <span aria-hidden="true">+</span></summary>
    <div class="ecw-notch-details-body">
      @if (!empty($service['tagline']))<p><strong>{{ $service['tagline'] }}</strong></p>@endif
      @foreach (array_slice($service['paragraphs'], 1) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
      @if (!empty($service['list']))<ul>@foreach ($service['list'] as $item)<li>{{ $item }}</li>@endforeach</ul>@endif
      @if (!empty($service['ideal_for']))<p><strong>Ideal for:</strong> {{ $service['ideal_for'] }}</p>@endif
    </div>
  </details>
</article>
