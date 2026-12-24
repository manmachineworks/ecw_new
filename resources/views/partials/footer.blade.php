      <!--Pre-Footer Franchise CTA Start-->
      <section class="ecw-prefooter-franchise" aria-labelledby="ecw-prefooter-franchise-heading">
        <!-- Subtle Left Slanted Yellow Ribbons -->
        <div class="ecw-prefooter-franchise__decor-left" aria-hidden="true">
          <svg viewBox="0 0 360 520" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <defs>
              <linearGradient id="ecwRibbonTop" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#F8D848" stop-opacity="0.28"/>
                <stop offset="100%" stop-color="#F8D848" stop-opacity="0.06"/>
              </linearGradient>
              <linearGradient id="ecwRibbonBottom" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#F8D848" stop-opacity="0.24"/>
                <stop offset="100%" stop-color="#F8D848" stop-opacity="0.04"/>
              </linearGradient>
            </defs>
            <polygon points="88,0 246,0 132,148 0,148 0,92" fill="url(#ecwRibbonTop)"/>
            <polygon points="0,318 118,318 228,452 228,520 0,520" fill="url(#ecwRibbonBottom)"/>
            <polygon points="0,420 198,420 278,520 0,520" fill="url(#ecwRibbonTop)"/>
          </svg>
        </div>

        <!-- Right-Edge Glossy Car Accent -->
        <div class="ecw-prefooter-franchise__car" aria-hidden="true">
          <img
            src="{{ asset('assets/images/resources/prefooter-car-peek.jpg') }}"
            alt=""
            loading="lazy"
            decoding="async"
          />
        </div>

        <div class="container">
          <div class="ecw-prefooter-franchise__inner">
            <div class="ecw-prefooter-franchise__eyebrow" aria-hidden="true">
              <span class="ecw-prefooter-franchise__eyebrow-line ecw-prefooter-franchise__eyebrow-line--left"></span>
              <span class="ecw-prefooter-franchise__chevrons">
                <svg width="26" height="20" viewBox="0 0 26 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M3 2.5L10.5 10L3 17.5" stroke="#F5C71A" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                  <path d="M13.5 2.5L21 10L13.5 17.5" stroke="#F5C71A" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
              <span class="ecw-prefooter-franchise__eyebrow-line ecw-prefooter-franchise__eyebrow-line--right"></span>
            </div>

            <h2 class="ecw-prefooter-franchise__title" id="ecw-prefooter-franchise-heading">
              Ready to open your own <span class="ecw-prefooter-franchise__highlight">car wash</span><br class="d-none d-md-inline">
              franchise in India?
            </h2>

            <p class="ecw-prefooter-franchise__copy">
              220+ franchise partners have already built profitable businesses on the Exppress Car Wash system. The next one could be in your city.
            </p>

            <div class="ecw-prefooter-franchise__action">
              <a href="{{ Route::has('franchise.create') ? route('franchise.create') : url('/franchise') }}" class="thm-btn ecw-btn ecw-prefooter-franchise__cta">
                <span class="ecw-btn__label">Apply for Franchise Now</span>
                <span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span>
              </a>
            </div>

            <div class="ecw-prefooter-franchise__contact-row">
              <span class="ecw-prefooter-franchise__contact-lead">Prefer to talk first?</span>
              <span class="ecw-prefooter-franchise__divider" aria-hidden="true"></span>
              <a href="tel:+918010044000" class="ecw-prefooter-franchise__contact-item">
                <span class="ecw-prefooter-franchise__contact-icon" aria-hidden="true">
                  <i class="fas fa-phone-alt"></i>
                </span>
                <span class="ecw-prefooter-franchise__contact-text">+91 80-100-44000</span>
              </a>
              <span class="ecw-prefooter-franchise__divider" aria-hidden="true"></span>
              <a href="mailto:info@exppresscarwash.com" class="ecw-prefooter-franchise__contact-item">
                <span class="ecw-prefooter-franchise__contact-icon" aria-hidden="true">
                  <i class="far fa-envelope"></i>
                </span>
                <span class="ecw-prefooter-franchise__contact-text">info@exppresscarwash.com</span>
              </a>
            </div>
          </div>
        </div>
      </section>
      <!--Pre-Footer Franchise CTA End-->

      <!--Site Footer Start-->
      <footer class="site-footer">
        <div class="site-footer__wrap">
          <div class="site-footer__shape-1"></div>
          <div class="site-footer__shape-2"></div>

          <!-- Top Callout Banner -->
          <!-- <div class="site-footer__newsletter">
            <div class="container">
              <div class="footer-banner-optimized text-white rounded-4 overflow-hidden p-4 p-md-5 mb-5 position-relative" style="background: linear-gradient(135deg, #1f1f1a 0%, #2b2716 100%); border: 1px solid rgba(240, 203, 41, 0.3); box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4);">
                <div class="row align-items-center">
                  <div class="col-lg-7">
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 mb-2 fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.08em;">
                      IF ANY CAR RELATED ISSUES ARE BOTHERING YOU
                    </span>
                    <h2 class="text-white fw-bold mb-2" style="font-family: var(--crank-font-two, 'Archivo', sans-serif); font-size: clamp(24px, 3.2vw, 36px); line-height: 1.2;">
                      Give A Call To Exppress Car Wash
                    </h2>
                    <p class="text-white-50 mb-0 small" style="max-width: 580px;">
                      From an express 20-minute wash to deep detailing, 9H ceramic coating and self-healing PPF, our certified technicians are ready at 220+ studios across India.
                    </p>
                  </div>
                  <div class="col-lg-5">
                    <div class="d-flex align-items-center justify-content-lg-end gap-3 mt-4 mt-lg-0 flex-wrap">
                      <a href="tel:+918010044000" class="d-flex align-items-center bg-white text-dark px-4 py-3 rounded-pill text-decoration-none shadow" style="transition: transform 0.2s ease;">
                        <div class="bg-warning text-dark rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; font-size: 16px;">
                          <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                          <p class="small mb-0 text-muted text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 0.05em;">Need Help?</p>
                          <span class="fw-bold text-dark" style="font-size: 16px;">+91 80-100-44-000</span>
                        </div>
                      </a>
                      <a href="{{ route('booking.create') }}" class="thm-btn ecw-btn"><span class="ecw-btn__label">Book a Wash</span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div> -->

          <!-- Main Footer Top Content -->
          <div class="site-footer__top">
            <div class="container">
              <div class="site-footer__top-inner pt-0">
                <div class="row g-4">
                  <!-- Col 1: About & Contact -->
                  <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                    <div class="footer-widget__about">
                      <div class="footer-widget__about-logo mb-3">
                        <a href="{{ url('/') }}" aria-label="Exppress Car Wash Home">
                          <img src="{{ asset('assets/images/ecw-website-header.png') }}" alt="Exppress Car Wash" width="200" height="55" loading="lazy" decoding="async" style="max-width: 220px; height: auto;" />
                        </a>
                      </div>
                      <p class="text-white-50 small mb-4" style="line-height: 1.7; max-width: 340px;">
                        India's pioneer in mechanized car wash and detailing company since 1987. Powered by Manmachine Group's industrial cleaning engineering across 220+ studios.
                      </p>
                      <div class="footer-widget__contact-info mt-3">
                        <ul class="footer-widget__contact-list list-unstyled">
                          <li class="d-flex align-items-start gap-3 mb-3">
                            <span class="icon-pin text-warning mt-1 fs-5"></span>
                            <div>
                              <p class="small text-white-50 mb-0">Service Network</p>
                              <p class="footer-widget__contact-text mb-0 fs-6 text-white">220+ outlets across 20+ states in India</p>
                            </div>
                          </li>
                          <li class="d-flex align-items-start gap-3 mb-3">
                            <span class="icon-phone text-warning mt-1 fs-5"></span>
                            <div>
                              <p class="small text-white-50 mb-0">Toll-Free Helpline</p>
                              <p class="footer-widget__contact-text mb-0 fs-6">
                                <a href="tel:+918010044000" class="text-white text-decoration-none">+91 80-100-44000</a>
                              </p>
                            </div>
                          </li>
                          <li class="d-flex align-items-start gap-3 mb-3">
                            <span class="icon-mail text-warning mt-1 fs-5"></span>
                            <div>
                              <p class="small text-white-50 mb-0">Support Email</p>
                              <p class="footer-widget__contact-text mb-0 fs-6">
                                <a href="mailto:info@exppresscarwash.com" class="text-white text-decoration-none">info@exppresscarwash.com</a>
                              </p>
                            </div>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>

                  <!-- Col 2: Services -->
                  <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                    <div class="footer-widget__services">
                      <h4 class="footer-widget__title mb-4">Our Services</h4>
                      <ul class="footer-widget__page-link-list list-unstyled">
                        <li>
                          <a href="{{ url('/programs') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Car Wash Programs</p>
                          </a>
                        </li>
                        <li>
                          <a href="{{ url('/cleaning-process') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Cleaning Process</p>
                          </a>
                        </li>
                        <li>
                          <a href="{{ url('/car-detailing') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Car Detailing Services</p>
                          </a>
                        </li>
                        <li>
                          <a href="{{ url('/car-polishing') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Car Polishing &amp; Waxing</p>
                          </a>
                        </li>
                        <li>
                          <a href="{{ url('/ceramic-coating') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>9H Ceramic Coating</p>
                          </a>
                        </li>
                        <li>
                          <a href="{{ url('/paint-protection-film') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Paint Protection Film (PPF)</p>
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>

                  <!-- Col 3: Useful Links -->
                  <div class="col-xl-2 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                    <div class="footer-widget__page-link">
                      <h4 class="footer-widget__title mb-4">Useful Links</h4>
                      <ul class="footer-widget__page-link-list list-unstyled">
                        <li>
                          <a href="{{ url('/') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Home</p>
                          </a>
                        </li>
                        <li>
                          <a href="{{ url('/about') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>About Us</p>
                          </a>
                        </li>
                        <li>
                          <a href="{{ url('/concept') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>The Concept</p>
                          </a>
                        </li>
                        <li>
                          <a href="{{ url('/franchise') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Franchise Opportunities</p>
                          </a>
                        </li>
                        <li>
                          <a href="{{ url('/locateouroutlets') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Locate Outlets</p>
                          </a>
                        </li>
                        <li>
                          <a href="{{ url('/faq') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>FAQs</p>
                          </a>
                        </li>
                        <li><a href="{{ route('blog.index') }}"><span class="icon-double-arrow-right text-warning"></span><p>Blog &amp; Insights</p></a></li>
                        <li>
                          <a href="{{ url('/contact') }}">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Contact Us</p>
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>

                  <!-- Col 4: Manmachine Ecosystem -->
                  <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="400ms">
                    <div class="footer-widget__ecosystem">
                      <h4 class="footer-widget__title mb-4">Group Ecosystem</h4>
                      <p class="text-white-50 small mb-3">
                        Exppress Car Wash is proud to be part of the Manmachine automotive family:
                      </p>
                      <ul class="footer-widget__page-link-list list-unstyled mb-4">
                        <li>
                          <a href="https://www.manmachineworks.com/" target="_blank" rel="noopener noreferrer">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Manmachine Works</p>
                          </a>
                        </li>
                        <li>
                          <a href="https://www.mafraindia.com/" target="_blank" rel="noopener noreferrer">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Mafra India (Italian Care)</p>
                          </a>
                        </li>
                        <li>
                          <a href="https://www.menzernaindia.com/" target="_blank" rel="noopener noreferrer">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Menzerna India (German Polish)</p>
                          </a>
                        </li>
                        <li>
                          <a href="https://detailingessentials.in" target="_blank" rel="noopener noreferrer">
                            <span class="icon-double-arrow-right text-warning"></span>
                            <p>Detailing Essentials</p>
                          </a>
                        </li>
                      </ul>

                      <!-- <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(240, 203, 41, 0.2);">
                        <p class="text-white fw-bold mb-1 small">Own an Exppress Outlet</p>
                        <p class="text-white-50 small mb-2" style="font-size: 12px;">High-return franchise opportunities with turnkey equipment &amp; training.</p>
                        <a href="{{ url('/franchise') }}" class="btn btn-warning btn-sm rounded-pill px-3 py-1 fw-bold text-dark ecw-btn"><span class="ecw-btn__label">Explore Franchise <i class="fas fa-arrow-right ms-1"></i></span><span class="ecw-btn__arrow" aria-hidden="true">&#8599;</span></a>
                      </div> -->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Bottom Copyright Bar -->
          <div class="site-footer__bottom">
            <div class="container">
              <div class="row align-items-center">
                <div class="col-xl-12">
                  <div class="site-footer__bottom-inner d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="site-footer__copyright">
                      <p class="site-footer__copyright-text mb-0">
                        Copyright &copy; {{ date('Y') }} <a href="{{ url('/') }}" class="text-warning text-decoration-none fw-bold">Exppress Car Wash</a>. All rights reserved.
                      </p>
                    </div>

                    <!-- Social Icons -->
                    <div class="footer-widget__social-box d-flex align-items-center gap-3">
                      <a href="https://www.facebook.com/Exppresscarwashservice" target="_blank" rel="noopener noreferrer" class="text-white-50 hover-warning" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                      </a>
                      <a href="https://www.instagram.com/exppresscarwashofficial/" target="_blank" rel="noopener noreferrer" class="text-white-50 hover-warning" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                      </a>
                      <a href="https://x.com/Exppressoffical" target="_blank" rel="noopener noreferrer" class="text-white-50 hover-warning" aria-label="X (Twitter)">
                        <i class="fab fa-x-twitter"></i>
                      </a>
                      <a href="https://www.linkedin.com/company/exppress-car-wash/" target="_blank" rel="noopener noreferrer" class="text-white-50 hover-warning" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                      </a>
                      <a href="https://www.youtube.com/@exppresscarwashofficial" target="_blank" rel="noopener noreferrer" class="text-white-50 hover-warning" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                      </a>
                    </div>

                    <!-- Legal Links -->
                    <div class="site-footer__bottom-menu-box">
                      <ul class="list-unstyled site-footer__bottom-menu d-flex flex-wrap gap-3 mb-0 small text-white-50">
                        <li><a href="{{ url('/terms-and-conditions') }}" class="text-white-50 text-decoration-none">Terms &amp; Conditions</a></li>
                        <li><span class="text-white-50 opacity-25">|</span></li>
                        <li><a href="{{ url('/privacy-policy') }}" class="text-white-50 text-decoration-none">Privacy Policy</a></li>
                        <li><span class="text-white-50 opacity-25">|</span></li>
                        <li><a href="{{ url('/navigation') }}" class="text-white-50 text-decoration-none">Sitemap</a></li>
                        <li><span class="text-white-50 opacity-25">|</span></li>
                        <li><a href="{{ url('/contact') }}" class="text-white-50 text-decoration-none">Contact Us</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </footer>
      <!--Site Footer End-->

  <!-- Mobile Offcanvas Nav Wrapper -->
  <div class="mobile-nav__wrapper">
    <div class="mobile-nav__overlay mobile-nav__toggler"></div>
    <div class="mobile-nav__content">
      <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

      <div class="logo-box mb-4">
        <a href="{{ url('/') }}" aria-label="Exppress Car Wash logo">
          <img src="{{ asset('assets/images/ecw-website-header.png') }}" width="160" alt="Exppress Car Wash" />
        </a>
      </div>

      <div class="mobile-nav__container"></div>

      <ul class="mobile-nav__contact list-unstyled mt-4">
        <li class="d-flex align-items-center gap-2 mb-2">
          <i class="fa fa-envelope text-warning"></i>
          <a href="mailto:info@exppresscarwash.com" class="text-white text-decoration-none">info@exppresscarwash.com</a>
        </li>
        <li class="d-flex align-items-center gap-2 mb-2">
          <i class="fas fa-phone text-warning"></i>
          <a href="tel:+918010044000" class="text-white text-decoration-none">+91 80-100-44000</a>
        </li>
        <li class="d-flex align-items-center gap-2">
          <i class="fas fa-map-marker-alt text-warning"></i>
          <span class="text-white-50 small">D-120, Sector-63, Noida, U.P.</span>
        </li>
      </ul>

      <div class="mobile-nav__top mt-3">
        <div class="mobile-nav__social d-flex gap-3">
          <a href="https://x.com/Exppressoffical" target="_blank" rel="noopener noreferrer" class="fab fa-x-twitter" aria-label="Twitter"></a>
          <a href="https://www.facebook.com/Exppresscarwashservice" target="_blank" rel="noopener noreferrer" class="fab fa-facebook-square" aria-label="Facebook"></a>
          <a href="https://www.instagram.com/exppresscarwashofficial/" target="_blank" rel="noopener noreferrer" class="fab fa-instagram" aria-label="Instagram"></a>
          <a href="https://www.linkedin.com/company/exppress-car-wash/" target="_blank" rel="noopener noreferrer" class="fab fa-linkedin" aria-label="LinkedIn"></a>
        </div>
      </div>
    </div>
  </div>

  <div class="search-popup">
    <div class="search-popup__overlay search-toggler"></div>
    <div class="search-popup__content">
      <form action="{{ url('/programs') }}">
        <label for="search" class="sr-only">search here</label>
        <input type="text" id="search" placeholder="Search services..." />
        <button type="submit" aria-label="search submit" class="thm-btn">
          <i class="fas fa-search"></i>
        </button>
      </form>
    </div>
  </div>

  <a href="#top" data-target="html" class="scroll-to-target scroll-to-top" aria-label="Go Back to Top">
    <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
    <span class="scroll-to-top__text"> Go Back Top</span>
  </a>
