{{-- 
  Navigation Hierarchy Visual Card Component
  Matches the exact structure, styling, and indentation from the official ECW navigation blueprint.
--}}
<div class="nav-hierarchy-card">
  <!-- 1. Home -->
  <div class="nav-hierarchy-card__section">
    <div class="nav-hierarchy-card__section-head">
      <a href="{{ url('/') }}" class="nav-hierarchy-card__section-title">Home</a>
      <a href="{{ url('/') }}" class="nav-hierarchy-card__slug">/</a>
    </div>
  </div>

  <div class="nav-hierarchy-card__divider"></div>

  <!-- 2. Services -->
  <div class="nav-hierarchy-card__section">
    <div class="nav-hierarchy-card__section-head">
      <a href="{{ url('/programs') }}" class="nav-hierarchy-card__section-title">Services</a>
      <a href="{{ url('/programs') }}" class="nav-hierarchy-card__slug">/programs</a>
    </div>

    <!-- Car Wash & Cleaning -->
    <div class="nav-hierarchy-card__subgroup">
      <div class="nav-hierarchy-card__subgroup-title">
        <a href="{{ url('/programs') }}">Car Wash &amp; Cleaning</a>
      </div>
      <ul class="nav-hierarchy-card__items-list">
        <li><a href="{{ url('/programs') }}">Car Wash Programs</a></li>
        <li><a href="{{ url('/cleaning-process') }}">Cleaning Process</a></li>
        <li><a href="{{ url('/car-polishing') }}">Car Polishing &amp; Waxing</a></li>
      </ul>
    </div>

    <!-- Ceramic Coating -->
    <div class="nav-hierarchy-card__subgroup">
      <div class="nav-hierarchy-card__subgroup-title">
        <a href="{{ url('/ceramic-coating') }}">Ceramic Coating</a>
      </div>
      <ul class="nav-hierarchy-card__items-list">
        <li><a href="{{ url('/1-year-ceramic-coating') }}">1 Year Ceramic Coating</a></li>
        <li><a href="{{ url('/2-year-ceramic-coating') }}">2 Year Ceramic Coating</a></li>
        <li><a href="{{ url('/5-year-ceramic-coating') }}">5 Year Ceramic Coating</a></li>
      </ul>
    </div>

    <!-- Paint Protection Film (PPF) -->
    <div class="nav-hierarchy-card__subgroup">
      <div class="nav-hierarchy-card__subgroup-title">
        <a href="{{ url('/paint-protection-film') }}">Paint Protection Film (PPF)</a>
      </div>
      <ul class="nav-hierarchy-card__items-list">
        <li class="nav-hierarchy-card__inline-group">
          <a href="{{ url('/clear-ppf') }}">Clear PPF</a>
          <span class="nav-hierarchy-card__dot">·</span>
          <a href="{{ url('/matteppf') }}">Matte PPF</a>
          <span class="nav-hierarchy-card__dot">·</span>
          <a href="{{ url('/black-paint-protective-film') }}">Black PPF</a>
        </li>
        <li class="nav-hierarchy-card__inline-group">
          <a href="{{ url('/colorppf') }}">Colour PPF</a>
          <span class="nav-hierarchy-card__dot">·</span>
          <a href="{{ url('/texture-ppf') }}">Texture PPF</a>
        </li>
        <li class="nav-hierarchy-card__inline-group">
          <a href="{{ url('/custom-fit-ppf') }}">Custom Fit PPF</a>
          <span class="nav-hierarchy-card__dot">·</span>
          <a href="{{ url('/sunroofppf') }}">Sunroof PPF</a>
        </li>
      </ul>
    </div>
  </div>

  <div class="nav-hierarchy-card__divider"></div>

  <!-- 3. Franchise -->
  <div class="nav-hierarchy-card__section">
    <div class="nav-hierarchy-card__section-head">
      <a href="{{ url('/franchise') }}" class="nav-hierarchy-card__section-title">Franchise</a>
      <a href="{{ url('/franchise') }}" class="nav-hierarchy-card__slug">/franchise</a>
    </div>
    <div class="nav-hierarchy-card__subgroup">
      <ul class="nav-hierarchy-card__items-list">
        <li><a href="{{ url('/franchise') }}">Franchise Overview</a></li>
        <li><a href="{{ url('/car-detailing-franchise') }}">Car Detailing Franchise</a></li>
        <li><a href="{{ url('/ecw-franchise-process') }}">Franchise Process</a></li>
        <li><a href="{{ url('/faq') }}">Franchise FAQs</a></li>
        <li><a href="{{ url('/propertyonrent') }}">Rent Your Property</a></li>
      </ul>
    </div>
  </div>

  <div class="nav-hierarchy-card__divider"></div>

  <!-- 4. Find Outlets -->
  <div class="nav-hierarchy-card__section">
    <div class="nav-hierarchy-card__section-head">
      <a href="{{ url('/locateouroutlets') }}" class="nav-hierarchy-card__section-title">Find Outlets</a>
      <a href="{{ url('/locateouroutlets') }}" class="nav-hierarchy-card__slug">/locateouroutlets</a>
    </div>
  </div>

  <div class="nav-hierarchy-card__divider"></div>

  <!-- 5. About Us -->
  <div class="nav-hierarchy-card__section">
    <div class="nav-hierarchy-card__section-head">
      <a href="{{ url('/about-us') }}" class="nav-hierarchy-card__section-title">About Us</a>
      <a href="{{ url('/about-us') }}" class="nav-hierarchy-card__slug">/about-us</a>
    </div>
    <div class="nav-hierarchy-card__subgroup">
      <ul class="nav-hierarchy-card__items-list">
        <li><a href="{{ url('/concept') }}">Our Concept</a></li>
        <li><a href="{{ url('/about-manmachine') }}">About Manmachine</a></li>
        <li><a href="{{ url('/team') }}">Our Team</a></li>
        <li><a href="{{ url('/contact') }}">Contact Us</a></li>
      </ul>
    </div>
  </div>

  <div class="nav-hierarchy-card__divider"></div>

  <!-- 6. Blog -->
  <div class="nav-hierarchy-card__section">
    <div class="nav-hierarchy-card__section-head">
      <a href="{{ url('/blog/') }}" class="nav-hierarchy-card__section-title">Blog</a>
      <a href="{{ url('/blog/') }}" class="nav-hierarchy-card__slug">/blog/</a>
    </div>
  </div>
</div>

<style>
  .nav-hierarchy-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 18px;
    padding: 28px 26px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    color: #1e293b;
    max-width: 580px;
    margin: 0 auto;
  }

  .nav-hierarchy-card__section {
    position: relative;
  }

  .nav-hierarchy-card__section-head {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    padding: 2px 0;
  }

  .nav-hierarchy-card__section-title {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
    text-decoration: none;
    letter-spacing: -0.01em;
    transition: color 0.15s ease;
  }

  .nav-hierarchy-card__section-title:hover {
    color: #b45309;
  }

  .nav-hierarchy-card__slug {
    font-size: 12.5px;
    font-weight: 400;
    color: #94a3b8;
    text-decoration: none;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    transition: color 0.15s ease;
  }

  .nav-hierarchy-card__slug:hover {
    color: #64748b;
  }

  .nav-hierarchy-card__divider {
    height: 1px;
    background: #f1f5f9;
    margin: 16px 0;
    border: 0;
  }

  .nav-hierarchy-card__subgroup {
    padding-left: 18px;
    margin-top: 10px;
  }

  .nav-hierarchy-card__subgroup-title {
    margin-bottom: 5px;
    margin-top: 10px;
  }

  .nav-hierarchy-card__subgroup-title:first-child {
    margin-top: 6px;
  }

  .nav-hierarchy-card__subgroup-title a {
    font-size: 13.5px;
    font-weight: 600;
    color: #334155;
    text-decoration: none;
    transition: color 0.15s ease;
  }

  .nav-hierarchy-card__subgroup-title a:hover {
    color: #0f172a;
  }

  .nav-hierarchy-card__items-list {
    list-style: none;
    padding-left: 16px;
    margin: 0 0 10px 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .nav-hierarchy-card__items-list li a {
    font-size: 13px;
    font-weight: 400;
    color: #64748b;
    text-decoration: none;
    transition: color 0.15s ease;
    line-height: 1.5;
  }

  .nav-hierarchy-card__items-list li a:hover {
    color: #0f172a;
  }

  .nav-hierarchy-card__inline-group {
    font-size: 13px;
    color: #64748b;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
    line-height: 1.5;
  }

  .nav-hierarchy-card__dot {
    color: #cbd5e1;
    font-weight: bold;
    user-select: none;
    padding: 0 2px;
  }

  @media (max-width: 576px) {
    .nav-hierarchy-card {
      padding: 22px 18px;
      border-radius: 14px;
    }
    .nav-hierarchy-card__subgroup {
      padding-left: 12px;
    }
    .nav-hierarchy-card__items-list {
      padding-left: 12px;
    }
  }
</style>
