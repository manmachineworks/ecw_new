  <!-- Start sidebar widget content -->
  <div class="xs-sidebar-group info-group info-sidebar">
    <div class="xs-overlay xs-bg-black"></div>
    <div class="xs-sidebar-widget">
      <div class="sidebar-widget-container">
        <div class="widget-heading">
          <button type="button" class="close-side-widget" aria-label="Close sidebar">X</button>
        </div>
        <div class="sidebar-textwidget">
          <div class="sidebar-info-contents">
            <div class="content-inner">
              <div class="logo">
                <a href="{{ url('/') }}" aria-label="Exppress Car Wash Home"><img src="{{ asset('assets/images/ecw-website-header.png') }}" alt="Exppress Car Wash" width="200" height="55" loading="lazy" decoding="async" /></a>
              </div>
              <div class="content-box">
                <h4>About Us</h4>
                <p>
                  Exppress Car Wash is India's leading car wash and detailing company. We’re renowned for franchise
                  opportunities across PAN India for more than one decade.
                </p>
              </div>
              <div class="form-inner">
                <h4>Get a free quote</h4>
                <p>Tell our team which car care service you need and ask about availability at your nearest outlet.</p>
                <a href="{{ route('contact') }}" class="thm-btn form-inner__btn ecw-btn"><span class="ecw-btn__label">Contact Our Team</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
                <div class="result"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End sidebar widget content -->

  <header class="main-header">
    <div class="main-header__wrapper">
      <nav class="main-menu">
        <div class="main-menu__wrapper">
          <div class="container">
            <div class="main-menu__wrapper-inner">
              <div class="main-menu__left">
                <div class="main-header__logo">
                  <a href="{{ url('/') }}" aria-label="Exppress Car Wash Home"><img src="{{ asset('assets/images/ecw-website-header.png') }}" alt="Exppress Car Wash" width="200" height="55" decoding="async" /></a>
                </div>
              </div>
              <div class="main-menu__main-menu-box">
                <button type="button" class="mobile-nav__toggler" aria-label="Toggle navigation"><i class="fa fa-bars"></i></button>
                <ul class="main-menu__list">
                  <li>
                    <a href="{{ url('/') }}">Home</a>
                  </li>
                  <li class="dropdown">
                    <a href="{{ url('/programs') }}">Services</a>
                    <ul>
                      <li class="dropdown">
                        <a href="{{ url('/programs') }}">Car Wash &amp; Cleaning</a>
                        <ul>
                          <li><a href="{{ url('/programs') }}">Car Wash Programs</a></li>
                          <li><a href="{{ url('/cleaning-process') }}">Cleaning Process</a></li>
                          <li><a href="{{ url('/car-polishing') }}">Car Polishing &amp; Waxing</a></li>
                        </ul>
                      </li>
                      <li class="dropdown">
                        <a href="{{ url('/ceramic-coating') }}">Ceramic Coating</a>
                        <ul>
                          <li><a href="{{ url('/1-year-ceramic-coating') }}">1 Year Ceramic Coating</a></li>
                          <li><a href="{{ url('/2-year-ceramic-coating') }}">2 Year Ceramic Coating</a></li>
                          <li><a href="{{ url('/5-year-ceramic-coating') }}">5 Year Ceramic Coating</a></li>
                        </ul>
                      </li>
                      <li class="dropdown">
                        <a href="{{ url('/paint-protection-film') }}">Paint Protection Film (PPF)</a>
                        <ul>
                          <li><a href="{{ url('/clear-ppf') }}">Clear PPF</a></li>
                          <li><a href="{{ url('/matteppf') }}">Matte PPF</a></li>
                          <li><a href="{{ url('/black-paint-protective-film') }}">Black PPF</a></li>
                          <li><a href="{{ url('/colorppf') }}">Colour PPF</a></li>
                          <li><a href="{{ url('/texture-ppf') }}">Texture PPF</a></li>
                          <li><a href="{{ url('/custom-fit-ppf') }}">Custom Fit PPF</a></li>
                          <li><a href="{{ url('/sunroofppf') }}">Sunroof PPF</a></li>
                        </ul>
                      </li>
                    </ul>
                  </li>
                  <li class="dropdown">
                    <a href="{{ url('/franchise') }}">Franchise</a>
                    <ul>
                      <li><a href="{{ url('/franchise') }}">Franchise Overview</a></li>
                      <li><a href="{{ url('/car-detailing-franchise') }}">Car Detailing Franchise</a></li>
                      <li><a href="{{ url('/ecw-franchise-process') }}">Franchise Process</a></li>
                      <li><a href="{{ url('/faq') }}">Franchise FAQs</a></li>
                      <li><a href="{{ url('/propertyonrent') }}">Rent Your Property</a></li>
                    </ul>
                  </li>
                  <li>
                    <a href="{{ route('contact') }}">Ask About Outlets</a>
                  </li>
                  <li class="dropdown">
                    <a href="{{ url('/about') }}">About Us</a>
                    <ul>
                      <li><a href="{{ url('/concept') }}">Our Concept</a></li>
                      <li><a href="{{ url('/about-manmachine') }}">About Manmachine</a></li>
                      <li><a href="{{ url('/team') }}">Our Team</a></li>
                      <li><a href="{{ route('blog.index') }}">Blog &amp; Insights</a></li>
                      <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                    </ul>
                  </li>
                </ul>
              </div>
              <div class="main-menu__right">
                <!-- <div class="me-3 d-none d-lg-flex gap-2">
                  @auth
                    <a href="{{ auth()->user()->isBackofficeUser() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-warning btn-sm rounded-pill">Dashboard</a>
                  @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm rounded-pill">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-warning btn-sm rounded-pill ecw-btn"><span class="ecw-btn__label">Register</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
                  @endauth
                </div> -->
                <div class="main-menu__social">
                  <a href="https://www.facebook.com/Exppresscarwashservice" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                  <a href="https://x.com/Exppressoffical" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)"><i class="fab fa-x-twitter" aria-hidden="true"></i></a>
                  <a href="https://www.instagram.com/exppresscarwashofficial/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                  <a href="https://www.linkedin.com/company/exppress-car-wash/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                </div>
                <div class="main-menu__nav-sidebar-icon">
                  <button type="button" class="navSidebar-button" aria-label="Toggle sidebar menu">
                    <span class="icon-dots-menu-one"></span>
                    <span class="icon-dots-menu-two"></span>
                    <span class="icon-dots-menu-three"></span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <div class="stricky-header stricked-menu main-menu">
    <div class="sticky-header__content"></div>
    <!-- /.sticky-header__content -->
  </div>
  <!-- /.stricky-header -->
