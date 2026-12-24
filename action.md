# ACTION.md — Exppress Car Wash (ECW) Complete Website Rollout Plan

> **Governing Standards:** [DESIGN.md](file:///c:/wamp64/www/ecw/DESIGN.md)  
> **Reference Production Site:** [https://www.exppresscarwash.com/](https://www.exppresscarwash.com/)  
> **Brand Name Convention:** **Exppress** (Double "p" — intentional brand spelling).

---

## 1. Architectural Philosophy & Zero-Bloat Guidelines

The primary objective of this action plan is to reconstruct all pages of the official Exppress Car Wash website **without writing unnecessary custom CSS or redundant HTML markup**.

### 1.1 Core Rules for Clean, Reusable Implementation

1. **Strict Layout Inheritance (`layouts.main`):**
   - Every public marketing page **must** extend `layouts.main` (`resources/views/layouts/main.blade.php`).
   - Standalone HTML documents (such as legacy `contact.blade.php` or `faq.blade.php`) are prohibited.
   - Eliminates redundant `<!DOCTYPE>`, `<head>`, script links, font links, and header/footer duplications across 40+ views.

2. **Zero Redundant CSS — Reusing Existing "Crank" Template Modules:**
   - All section layouts must reuse classes already defined in `public/assets/css/module-css/`:
     - `services.css` (`.services-one`, `.services-one__single`)
     - `about.css` (`.about-five`, `.about-one`)
     - `counter.css` (`.counter-one`, `.counter-three`, `.odometer`)
     - `pricing.css` (`.pricing-one`, `.pricing-one__single`)
     - `faq.css` (`.faq-one`, `.accrodion-grp`, `.accrodion`)
     - `testimonial.css` (`.testimonial-one`, `.testimonial-two`)
     - `team.css` (`.team-one`, `.team-one__single`)
     - `brand.css` (`.brand-one`)
     - `feature.css` (`.feature-one`, `.feature-two`)
     - `why-choose.css` (`.why-choose-one`)
     - `cta.css` (`.cta-one`)
     - `gallery.css` (`.gallery-one`)
     - `blog.css` (`.blog-one`)
     - `contact.css` (`.contact-one`)
     - `page-header.css` (`.page-header`)
   - Avoid creating new CSS files or adding 500-line `<style>` blocks to views.
   - Any view-specific CSS must be limited to setting the background image for `.page-header__bg` or lightweight grid alignments within `@push('css')` under a single page scope root class.

3. **Bootstrap 5 Native Utility Classes:**
   - Spacing: `py-5`, `my-4`, `g-4`, `gx-3`, `gap-3`
   - Flex & Grid: `d-flex`, `align-items-center`, `justify-content-between`, `flex-wrap`, `row`, `col-lg-4`, `col-md-6`
   - Borders & Radii: `rounded-4`, `rounded-pill`, `border-0`, `border-bottom`
   - Shadows: `shadow-sm`, `shadow`
   - Badges: `badge bg-warning text-dark rounded-pill`, `badge bg-dark rounded-pill`
   - Form Controls: `form-control form-control-lg rounded-3`, `form-select form-select-lg rounded-3`

4. **Brand Design Tokens Only:**
   - Yellow Accent: `var(--crank-base)` (`#F0CB29`) or Bootstrap `text-warning` / `bg-warning text-dark`.
   - Dark Sections & Inks: `var(--crank-black)` (`#171717`), `var(--crank-gray)` (`#17080A`).
   - Cards & Light Backgrounds: `#FFFFFF`, `#FFFDF7`, `#F4F4F4`.

5. **Dry Blade Architecture via 4 Shared Partials:**
   - `resources/views/partials/page-header.blade.php`: Standardized hero header with breadcrumb and badge.
   - `resources/views/partials/cta-banner.blade.php`: Reusable "Ready to Transform Your Car?" conversion block.
   - `resources/views/partials/faq-accordion.blade.php`: Reusable data-driven accordion.
   - `resources/views/partials/quick-nav.blade.php`: Reusable sticky sub-navigation for multi-section service hubs.

---

## 2. Reusable Component Matrix & Pattern Guide

| Component Intent | Existing Template Classes | Bootstrap Utilities | Visual Treatment |
|---|---|---|---|
| **Page Header / Hero** | `.page-header`, `.page-header__bg`, `.page-header__inner`, `.thm-breadcrumb` | `text-center text-white position-relative overflow-hidden` | Dark background with soft yellow glow or automotive image overlay, Archivo `h2`, breadcrumb trail. |
| **Section Header** | `.section-title`, `.section-title__tagline-box`, `.section-title__tagline`, `.section-title__title` | `text-center mb-5` | Uppercase yellow Archivo tagline over bold 45px heading with optional intro paragraph. |
| **Service / Detailing Card** | `.services-one__single`, `.services-one__img`, `.services-one__icon`, `.services-one__content`, `.services-one__title` | `card border-0 rounded-4 shadow-sm h-100` | 20px rounded image, floating circular icon, bold title, short benefits copy, arrow link. |
| **Feature / Metric Card** | `.feature-one__single` or `.why-choose-one__single` | `p-4 rounded-4 bg-white shadow-sm border-0 h-100` | Icon in yellow circle, 18px title, muted description. |
| **Wash Package / Pricing** | `.pricing-one__single`, `.pricing-one__title`, `.pricing-one__price`, `.pricing-one__list` | `card border-0 rounded-4 shadow-sm p-4 h-100 position-relative` | Tier name, duration/price chip, checkmark list of features (`fa-check text-warning`), `.thm-btn`. |
| **Process / Step Item** | `.why-choose-one__points-single` | `d-flex align-items-start gap-3 p-3 rounded-3 bg-white shadow-sm` | Large step number chip (`badge bg-warning text-dark rounded-circle p-3`), title, detail. |
| **Stat Counter** | `.counter-one__single`, `.odometer`, `.counter-one__title` | `d-flex flex-column align-items-center text-center p-4` | 36px bold number, yellow accent, 14px uppercase label. |
| **Accordions (FAQs)** | `.accrodion-grp`, `.accrodion`, `.accrodion-title`, `.accrodion-content` | `accordion accordion-flush rounded-4 overflow-hidden shadow-sm` | Clean card with chevron indicator, smooth toggle, dark text. |
| **Primary CTA Button** | `.thm-btn` | `btn btn-warning rounded-pill px-4 py-2 fw-semibold text-dark` | Pill shape, brand yellow, uppercase Archivo text, trailing `icon-arrow-up-right`. |
| **Secondary Button** | `btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold` | — | Subtle dark outline on light backgrounds. |
| **Conversion Banner** | `.cta-one`, `.cta-one__inner`, `.cta-one__title` | `p-5 rounded-4 text-white bg-dark position-relative` | Black gradient banner, dual action buttons (Book Wash + Locate Outlet). |

---

## 3. Master Website Page Inventory & Route Registry

A total of **42 public pages** mapped directly from [https://www.exppresscarwash.com/](https://www.exppresscarwash.com/):

| # | Page Name | Route Name | URL Path | Blade View File | Category |
|---|---|---|---|---|---|
| 1 | Home | `home` | `/` | `resources/views/index.blade.php` | Core |
| 2 | About Us | `about` | `/about` (alias `/about-us`) | `resources/views/about.blade.php` | Corporate |
| 3 | The Concept | `concept` | `/concept` | `resources/views/pages/concept.blade.php` | Corporate |
| 4 | About Manmachine | `about-manmachine` | `/about-manmachine` | `resources/views/pages/about-manmachine.blade.php` | Corporate |
| 5 | Leadership & Team | `team` | `/team` | `resources/views/pages/team.blade.php` | Corporate |
| 6 | Contact Us | `contact` | `/contact` | `resources/views/contact.blade.php` | Corporate |
| 7 | FAQ Hub | `faq` | `/faq` (alias `/ecw-franchise-faq`) | `resources/views/faq.blade.php` | Corporate |
| 8 | Franchise Overview | `franchise.page` | `/franchise` | `resources/views/franchise.blade.php` | Franchise |
| 9 | Franchise Process | `franchise.process` | `/ecw-franchise-process` | `resources/views/pages/franchise-process.blade.php` | Franchise |
| 10 | Rent Your Property | `property.rent` | `/propertyonrent` | `resources/views/pages/property-on-rent.blade.php` | Franchise |
| 11 | Franchise Apply Form | `franchise.create` | `/franchise-apply` | `resources/views/frontend/franchise-form.blade.php` | Franchise |
| 12 | Locate Our Outlets | `outlets.index` | `/locateouroutlets` | `resources/views/pages/outlets.blade.php` | Network |
| 13 | Cleaning Process | `services.cleaning-process` | `/cleaning-process` | `resources/views/pages/cleaning-process.blade.php` | Services |
| 14 | Wash Programs / Packages | `services.programs` | `/programs` | `resources/views/pages/programs.blade.php` | Services |
| 15 | Car Detailing Hub | `services.detailing` | `/car-detailing` (alias `/car-detailing-franchise`) | `resources/views/pages/car-detailing.blade.php` | Detailing |
| 16 | Car Polishing, Rubbing & Waxing | `services.polishing` | `/car-polishing` (alias `/rubbing-and-waxing`) | `resources/views/pages/car-polishing.blade.php` | Detailing |
| 17 | Ceramic Coating Hub | `services.ceramic` | `/ceramic-coating` | `resources/views/pages/ceramic-coating.blade.php` | Ceramic |
| 18 | 1-Year Ceramic Coating | `services.ceramic.1yr` | `/1-year-ceramic-coating` | `resources/views/pages/ceramic-1-year.blade.php` | Ceramic |
| 19 | 2-Year Ceramic Coating | `services.ceramic.2yr` | `/2-year-ceramic-coating` | `resources/views/pages/ceramic-2-year.blade.php` | Ceramic |
| 20 | 5-Year Ceramic Coating | `services.ceramic.5yr` | `/5-year-ceramic-coating` | `resources/views/pages/ceramic-5-year.blade.php` | Ceramic |
| 21 | PPF Hub (Paint Protection Film) | `services.ppf` | `/paint-protection-film` | `resources/views/pages/ppf.blade.php` | PPF |
| 22 | Clear Gloss PPF | `services.ppf.clear` | `/clear-ppf` | `resources/views/pages/ppf-clear.blade.php` | PPF |
| 23 | Matte Finish PPF | `services.ppf.matte` | `/matteppf` | `resources/views/pages/ppf-matte.blade.php` | PPF |
| 24 | Black Gloss PPF | `services.ppf.black` | `/black-paint-protective-film` | `resources/views/pages/ppf-black.blade.php` | PPF |
| 25 | Texture & Carbon PPF | `services.ppf.texture` | `/texture-ppf` | `resources/views/pages/ppf-texture.blade.php` | PPF |
| 26 | Sunroof Heat & Impact PPF | `services.ppf.sunroof` | `/sunroofppf` | `resources/views/pages/ppf-sunroof.blade.php` | PPF |
| 27 | Custom Fit Pre-Cut PPF | `services.ppf.custom` | `/custom-fit-ppf` | `resources/views/pages/ppf-custom-fit.blade.php` | PPF |
| 28 | Color PPF | `services.ppf.color` | `/colorppf` | `resources/views/pages/ppf-color.blade.php` | PPF |
| 29 | Value Card Membership | `specials.value-card` | `/value-card` | `resources/views/pages/value-card.blade.php` | Specials |
| 30 | Refer Friends Program | `specials.refer` | `/referfriends` | `resources/views/pages/refer-friends.blade.php` | Specials |
| 31 | Testimonials & Reviews | `testimonials` | `/testimonial` | `resources/views/pages/testimonials.blade.php` | Specials |
| 32 | Ask a Query | `query` | `/query` | `resources/views/pages/query.blade.php` | Specials |
| 33 | Press & Media | `media.press` | `/press` | `resources/views/pages/press.blade.php` | Media |
| 34 | Video Gallery | `media.video` | `/video` | `resources/views/pages/video.blade.php` | Media |
| 35 | Picture Gallery | `media.gallery` | `/picture-gallery` | `resources/views/pages/gallery.blade.php` | Media |
| 36 | Blog Listing | `blog.index` | `/blog` | `resources/views/pages/blog.blade.php` | Content |
| 37 | Blog Article Detail | `blog.show` | `/blog/{slug}` | `resources/views/pages/blog-details.blade.php` | Content |
| 38 | News & Updates | `news.index` | `/news` | `resources/views/pages/news.blade.php` | Content |
| 39 | Book Car Wash & Detailing | `booking.create` | `/booking` (alias `/book-car-wash`) | `resources/views/frontend/booking-form.blade.php` | Conversion |
| 40 | Privacy Policy | `legal.privacy` | `/privacy-policy` | `resources/views/pages/privacy-policy.blade.php` | Legal |
| 41 | Terms & Conditions | `legal.terms` | `/terms-and-conditions` | `resources/views/pages/terms.blade.php` | Legal |
| 42 | Disclaimer | `legal.disclaimer` | `/disclaimer` | `resources/views/pages/disclaimer.blade.php` | Legal |

---

## 4. Section-by-Section Blueprint for Every Page

### Group 1: Corporate & Brand Pages

#### 1. Home Page (`/`)
- **File:** `resources/views/index.blade.php`
- **Sections:**
  1. *Hero Slider / GSAP Sequence:* Existing high-impact dark hero with headlight animation and odometer stats.
  2. *Feature Bar (`.feature-one`):* 3 USPs: 20-Minute Express Wash, Bio-Degradable Chemicals, 95% Water Recycling.
  3. *About Teaser (`.about-one`):* The Exppress Car Wash standard, legacy under Manmachine Group since 1987.
  4. *Core Services Grid (`.services-one`):* 4 core offerings (Car Wash Programs, Detailing, Ceramic Coating, PPF).
  5. *KPI Counters (`.counter-one`):* 220+ Outlets, 20+ States, 10M+ Washes, 98% Satisfaction.
  6. *Brand & Technology Partners (`.brand-one`):* Manmachine Works, Mafra Italy, Menzerna Germany.
  7. *Testimonial Carousel (`.testimonial-two`):* Customer reviews.
  8. *Franchise Teaser (`.why-choose-one`):* Why partner with ECW + "Apply for Franchise" CTA.
  9. *Latest News/Blog (`.blog-one`):* Recent car care guides.
  10. *Footer Conversion CTA (`.cta-one`).*

#### 2. About Us (`/about`)
- **File:** `resources/views/about.blade.php`
- **Sections:**
  1. *Hero Header:* `partials.page-header` with title "About Us", breadcrumb, badge "India's Car Care Pioneer".
  2. *Key Metrics Ribbon (`.counter-three`):* Overlapping card with 220+ Centers, 14+ Years, 20 States.
  3. *Story & Mission (`.about-five`):* Evolution of professional mechanized car washing in India.
  4. *Core Values (`.feature-one`):* Speed, Quality, Transparency, Environmental Responsibility.
  5. *Manmachine Lineage Ribbon:* Highlighting engineering support and Italian chemical partnerships.
  6. *Customer Reviews (`.testimonial-two`).*
  7. *CTA Banner:* `partials.cta-banner` (Book a Wash or Explore Franchise).

#### 3. The Concept (`/concept`)
- **File:** `resources/views/pages/concept.blade.php`
- **Sections:**
  1. *Hero Header:* `partials.page-header` ("The Exppress Concept — Revolutionizing Indian Car Care").
  2. *The Problem vs The ECW Solution:* Traditional bucket-and-rag scratching vs High-pressure snow-foam wash.
  3. *The 20-Minute Turnaround Pillar:* Process automation and synchronized multi-technician workflow.
  4. *Green Washing & Water Reclamation:* 95% water recycling system, saving up to 250 liters per car.
  5. *Customer Lounge Experience:* Wi-Fi, air-conditioned waiting bay, live wash viewing glass.
  6. *Equipment & Chemistry:* Italian high-pressure washers, steam extractors, Mafra bio-degradable shampoos.
  7. *CTA Banner.*

#### 4. About Manmachine (`/about-manmachine`)
- **File:** `resources/views/pages/about-manmachine.blade.php`
- **Sections:**
  1. *Hero Header:* "Manmachine Group — Industrial Powerhouse Since 1987".
  2. *Group History & Timeline:* From industrial cleaning machinery manufacturing to India's largest detailing network.
  3. *Group Ecosystem Grid (`.services-one`):*
     - *Manmachine Works:* Commercial cleaning equipment & pressure pumps.
     - *Mafra India:* Exclusive importer of Italian premium automotive cosmetics.
     - *Menzerna India:* German precision paint polishing compounds.
     - *Exppress Car Wash:* Direct retail consumer franchise network.
     - *Detailing Essentials:* Professional tools and microfibers.
  4. *Manufacturing & R&D Excellence:* Noida manufacturing facility, ISO quality standards.
  5. *CTA Banner:* "Join the Winning Network — Franchise Opportunities".

#### 5. Leadership & Team (`/team`)
- **File:** `resources/views/pages/team.blade.php`
- **Sections:**
  1. *Hero Header:* "Our Leadership — Driving Automotive Care Forward".
  2. *Founders' Spotlight (`.about-five`):* Mr. Anil Sethi (CMD) & Mrs. Rupali Sethi (Founder).
  3. *Executive Leadership Grid (`.team-one`):* Operations heads, technical detailing directors, franchise relations leaders.
  4. *Trainer Academy Section:* Manmachine Training Academy certifications for technicians.
  5. *Culture & Careers Callout:* Work with us badge + link to career inquiries.

#### 6. Contact Us (`/contact`)
- **File:** `resources/views/contact.blade.php` *(refactored to extend `layouts.main`)*
- **Sections:**
  1. *Hero Header:* "Contact Us — We're Here to Help".
  2. *Contact Cards Grid (Bootstrap `row g-4`):*
     - Phone: `+91 80-100-44-000` (Helpline)
     - Email: `info@exppresscarwash.com`
     - Head Office: D-120, Sector-63, Noida – 201301, U.P., India
     - Operating Hours: Mon–Sun: 9:00 AM – 7:00 PM
  3. *Interactive Inquiry Form (`.contact-one__form`):* Name, Email, Phone, Inquiry Type, Message.
  4. *HQ Google Map Embed:* Responsive 100% width map container.
  5. *Quick Support FAQs:* 3 most common customer questions.

#### 7. FAQs Hub (`/faq`)
- **File:** `resources/views/faq.blade.php` *(refactored to extend `layouts.main`)*
- **Sections:**
  1. *Hero Header:* "Frequently Asked Questions".
  2. *Category Filter Buttons:* All, Car Washing, Detailing & Coatings, PPF, Franchise.
  3. *Accordion Grids (`partials.faq-accordion`):* 15+ comprehensive questions and detailed answers.
  4. *Need More Help Card:* Direct contact box with phone link and WhatsApp button.

---

### Group 2: Franchise & Business Development Suite

#### 8. Franchise Overview (`/franchise`)
- **File:** `resources/views/franchise.blade.php`
- **Sections:**
  1. *Hero Header:* Full-width dark hero with 82px Archivo headline and "Apply Online" CTA.
  2. *Franchise Highlights (`.counter-one`):* 220+ Outlets, Low Break-Even Period, 95% Recurring Customers.
  3. *Why ECW Franchise (`.why-choose-one`):* Established brand, turn-key equipment supply, pan-India marketing, staff recruitment & training.
  4. *Franchise Formats (Card Grid):*
     - *Express Outlet:* Compact 2-bay quick wash model.
     - *Detailing Studio:* Comprehensive wash + ceramic + PPF studio.
     - *Flagship Mega Hub:* Multi-bay auto-wash + detailing lounge.
  5. *Financial Summary & Investment Matrix:* Investment brackets (₹15L to ₹35L), space requirements (1,000–2,500 sq ft).
  6. *Franchisee Success Stories / Testimonials (`.testimonial-one`).*
  7. *Application CTA & Modal trigger.*

#### 9. ECW Franchise Process (`/ecw-franchise-process`)
- **File:** `resources/views/pages/franchise-process.blade.php`
- **Sections:**
  1. *Hero Header:* "7-Step Franchise Onboarding Process".
  2. *Sticky QuickNav:* Why ECW | 7 Steps | Investment | Setup | Training | Launch | ROI.
  3. *The 7-Step Step-by-Step Timeline:*
     - Step 1: Initial Application & Background Check
     - Step 2: One-on-One Discovery Call & Market Evaluation
     - Step 3: Location Feasibility & Catchment Area Analysis
     - Step 4: Franchise Agreement & Commercial Onboarding
     - Step 5: Studio Architecture, Plumbing & Machine Installation
     - Step 6: 14-Day Staff Training at Manmachine Academy
     - Step 7: Grand Opening & Local Digital Marketing Blitz
  4. *Technical Infrastructure Checklist:* 3-phase electricity, water drainage, effluent treatment, customer lounge specs.
  5. *Timeline:* 45 to 60 days from signing to grand launch.
  6. *Lead Capture Form:* Direct franchise application fields.

#### 10. Rent Your Property (`/propertyonrent`)
- **File:** `resources/views/pages/property-on-rent.blade.php`
- **Sections:**
  1. *Hero Header:* "Partner with ECW — Rent Your Commercial Property".
  2. *Benefits for Landlords:* Guaranteed long-term lease (5–9 years), corporate tenant security, high footfall appreciation.
  3. *Ideal Location Criteria:*
     - Minimum 1,000 to 2,500 sq ft carpet area
     - Prominent road frontage (>30 feet)
     - High traffic density: Petrol pumps, highways, malls, prime residential clusters
     - Clear title, commercial zoning approvals
  4. *Property Submission Form:* Owner name, contact, property city/state, carpet area, commercial frontage, expected rent, upload property photos.
  5. *Landlord FAQs.*

---

### Group 3: Store Network & Locator

#### 11. Locate Our Outlets (`/locateouroutlets`)
- **File:** `resources/views/pages/outlets.blade.php`
- **Sections:**
  1. *Hero Header:* "Locate Your Nearest Exppress Car Wash Outlet".
  2. *Interactive Filter Panel (Bootstrap `row g-3`):* State dropdown (`#stateSelect`), City dropdown (`#citySelect`), Search input (`#outletSearch`).
  3. *Outlet Cards Grid (`#outletsContainer`):*
     - Studio name and badge (Express Wash / Detailing Studio)
     - Full street address
     - Direct phone click-to-call link
     - Operating hours chip
     - Service badges (Car Wash, Ceramic, PPF, AC Sanitize)
     - Action buttons: "Get Directions" (Google Maps) + "Book Here" (`/booking?branch=X`)
  4. *Non-Serviced City Callout:* "Want an outlet in your city? Explore Franchise Opportunities".

---

### Group 4: Washing & Detailing Services

#### 12. Cleaning Process (`/cleaning-process`)
- **File:** `resources/views/pages/cleaning-process.blade.php`
- **Sections:**
  1. *Hero Header:* "The Exppress 20-Minute Cleaning Process".
  2. *Philosophy:* Gentle on car paint, tough on grime — contactless pressure washing.
  3. *The 7-Stage Workflow (Numbered Cards):*
     - Stage 1: High-Pressure Wheel Arch & Underbody Wash
     - Stage 2: Rich Snow Foam Pre-Soak
     - Stage 3: Scratch-Free Microfiber Mitt Agitation
     - Stage 4: High-Pressure Water Rinse
     - Stage 5: High-Velocity Air Blower & Plush Microfiber Drying
     - Stage 6: Cabin Vacuuming, Dashboard Wipe & Glass Cleaning
     - Stage 7: Tire Dressing & Final Quality Inspection
  4. *Video Process Showcase:* Embedded responsive video player.
  5. *Eco-Friendly Highlight:* Italian Mafra pH-balanced chemicals and zero paint degradation.
  6. *CTA Banner:* "Experience the Clean — Book Your Wash Today".

#### 13. Wash Programs / Packages (`/programs`)
- **File:** `resources/views/pages/programs.blade.php`
- **Sections:**
  1. *Hero Header:* "Car Cleaning Programs & Packages".
  2. *Package Comparison Grid (`.pricing-one`):*
     - **Exppress 1 (Express Exterior):** Exterior foam wash, high pressure rinse, wheel cleaning, tire dressing, exterior glass wipe (15–20 mins).
     - **Exppress 2 (Deluxe Wash & Vacuum):** Exppress 1 + full cabin vacuum (seats, boot, floor mats), dashboard wipe, door jambs (25–30 mins).
     - **Exppress 3 (Super Wash & Spray Wax):** Exppress 2 + spray wax polish for quick gloss, rim deep clean, AC vent freshener (35–45 mins).
     - **Exppress UCC (Underbody Complete Care):** Exppress 3 + dedicated mechanized underbody wash & protective spray.
  3. *Vehicle Segment Pricing Table:* Hatchback vs Sedan vs SUV vs Luxury rates.
  4. *Package Walkthrough Video Tabs:* Dedicated video demonstrations for each tier.
  5. *Wash FAQs:* Frequency, mat cleaning, rain policy.
  6. *Direct Booking CTA.*

#### 14. Car Detailing Services (`/car-detailing`)
- **File:** `resources/views/pages/car-detailing.blade.php`
- **Sections:**
  1. *Hero Header:* "Professional Car Detailing — Complete Restoration Inside & Out".
  2. *Wash vs Detailing Comparison Table.*
  3. *Comprehensive Detailing Modules (`.services-one`):*
     - Interior Deep Steam Cleaning & Sanitization
     - Leather Seat Cleaning, Conditioning & Feeding
     - Engine Bay Degreasing & Dressing
     - Glass Treatment & Water Repellent Coating
     - Headlight Lens De-Yellowing & UV Restoration
     - Alloy Wheel Iron Particle Decontamination
     - AC Duct Ozone Disinfection & Odor Removal
     - Underbody Anti-Rust Bitumen Sealant
  4. *Before / After Interactive Slider.*
  5. *Detailing Process Checklist (20-point protocol).*
  6. *CTA Banner.*

#### 15. Car Polishing, Rubbing & Waxing (`/car-polishing`)
- **File:** `resources/views/pages/car-polishing.blade.php`
- **Sections:**
  1. *Hero Header:* "Car Polishing, Rubbing & Waxing — Mirror Finish Restored".
  2. *Paint Defects Breakdown:* Swirl marks, holograms, clear coat oxidation, etching, light scratches.
  3. *The 3-Stage Paint Correction Protocol:*
     - Stage 1: Heavy Cut Compounding (Menzerna 400) for deep defect elimination
     - Stage 2: Medium Cut Polishing (Menzerna 2500) for clarity and gloss
     - Stage 3: Super Finish Jeweling & Carnauba Wax / Sealant layer
  4. *Equipment Used:* Dual-action (DA) polishers, digital paint depth gauges, premium foam pads.
  5. *Pricing & Duration by Vehicle Size.*
  6. *Paint Care Advice & FAQs.*
  7. *CTA Banner.*

---

### Group 5: Ceramic Coating Suite

#### 16. Ceramic Coating Hub (`/ceramic-coating`)
- **File:** `resources/views/pages/ceramic-coating.blade.php`
- **Sections:**
  1. *Hero Header:* "9H Nano Ceramic Coating — Permanent Gloss & Paint Protection".
  2. *Sticky QuickNav:* What is Ceramic | Benefits | Packages | Application Process | Ceramic vs Wax | Maintenance | FAQs.
  3. *Science Behind 9H Nano Ceramic:* Liquid silica (SiO2) bonding with factory clear coat to create a permanent sacrificial shield.
  4. *Key Benefits Grid:* Super hydrophobic contact angle (>110°), 9H scratch resistance, UV fade protection, bird droppings / chemical resistance, high gloss candy look.
  5. *Package Comparison Grid (`.pricing-one`):*
     - 1-Year Ceramic Coating Package
     - 2-Year Ceramic Coating Package
     - 5-Year Dual-Layer 10H Ceramic Coating Package
  6. *Application Steps (Multi-Step Timeline):* Wash -> Clay bar -> Paint correction -> IPA panel wipe -> Precision ceramic application -> Infrared curing lamp.
  7. *Ceramic vs Traditional Wax Comparison Table.*
  8. *Post-Coating Maintenance Care Guide.*
  9. *Ceramic Coating FAQs.*
  10. *Consultation & Booking Form.*

#### 17. 1-Year Ceramic Coating (`/1-year-ceramic-coating`)
- **File:** `resources/views/pages/ceramic-1-year.blade.php`
- **Sections:**
  1. *Hero Header:* "1-Year Nano Ceramic Coating — Essential Paint Defense".
  2. *Package Overview:* Ideal for city runabouts and first-time coating adopters.
  3. *Included Scope:* Single-layer 9H coating, 1-stage gloss enhancement polish, windshield water repellent.
  4. *Warranty & Maintenance:* 1 complimentary annual inspection.
  5. *Book Package CTA.*

#### 18. 2-Year Ceramic Coating (`/2-year-ceramic-coating`)
- **File:** `resources/views/pages/ceramic-2-year.blade.php`
- **Sections:**
  1. *Hero Header:* "2-Year Ceramic Coating — Enhanced Durability & Depth".
  2. *Package Overview:* Multi-stage correction, twin-coat protection for daily driven executive sedans and SUVs.
  3. *Inclusions:* 2-stage compounding + polish, 9H nano ceramic body coat, alloy wheel rim face coating, glass repellent.
  4. *Warranty & Maintenance:* 1 free semi-annual maintenance checkup and top-up spray.
  5. *Book Package CTA.*

#### 19. 5-Year Ceramic Coating (`/5-year-ceramic-coating`)
- **File:** `resources/views/pages/ceramic-5-year.blade.php`
- **Sections:**
  1. *Hero Header:* "5-Year 10H Diamond Ceramic Coating — Maximum Protection".
  2. *Package Overview:* The ultimate multi-layer nano protection for premium and luxury vehicles.
  3. *Inclusions:* Multi-stage mirror paint correction, dual-layer base coat + ultra-slick hydrophobic top coat, wheels-off rim barrel coating, full glass treatment, plastic trim restoration, leather protection.
  4. *Warranty & Maintenance:* 5-Year official nationwide warranty card with free annual renewal inspections.
  5. *Book Package CTA.*

---

### Group 6: Paint Protection Film (PPF) Suite

#### 20. PPF Overview Hub (`/paint-protection-film`)
- **File:** `resources/views/pages/ppf.blade.php`
- **Sections:**
  1. *Hero Header:* "Paint Protection Film (PPF) — Invisible Armor for Your Car".
  2. *What is PPF?:* Aliphatic thermoplastic polyurethane (TPU) with elastomeric self-healing polymer technology.
  3. *What PPF Protects Against:* Flying gravel & stone chips, road salt, bird droppings, minor bumper scrapes, vandalism key marks, parking lot door dings.
  4. *Self-Healing Live Demo Video:* Scratches disappear under heat / sunlight.
  5. *PPF Product Range Grid (`.services-one`):*
     - Clear Gloss PPF (Invisible ultra-gloss)
     - Matte PPF (Satin frozen look)
     - Black PPF (Piano black contrast)
     - Texture & Carbon PPF (3D styling)
     - Sunroof PPF (Impact & heat barrier)
     - Custom-Fit Pre-Cut PPF (Precision digital plotter)
     - Color PPF (True TPU color conversion)
  6. *Computer Pre-Cut Software vs Manual Blade Cutting:* Zero blades touching your factory paint.
  7. *Warranty Specs (Up to 10 Years).*
  8. *PPF FAQs & Quote Request Form.*

#### 21. Clear Gloss PPF (`/clear-ppf`)
- **File:** `resources/views/pages/ppf-clear.blade.php`
- **Sections:**
  1. *Hero Header:* "Clear Gloss TPU PPF — Crystal Clear Paint Defense".
  2. *Key Features:* Optical clarity, non-yellowing UV stabilizers, hydrophobic top coat, self-healing.
  3. *Coverage Options:* Full front end (bumper, hood, fenders, mirrors) vs Full vehicle wrap.
  4. *Quote Request Form.*

#### 22. Matte PPF (`/matteppf`)
- **File:** `resources/views/pages/ppf-matte.blade.php`
- **Sections:**
  1. *Hero Header:* "Matte PPF — Transform Any Car into a Satin Beast".
  2. *Features:* Converts factory gloss paint into deep satin finish without respraying.
  3. *Maintenance:* No polishing needed, completely scratch resistant, easily washable.
  4. *Quote Request Form.*

#### 23. Black PPF (`/black-paint-protective-film`)
- **File:** `resources/views/pages/ppf-black.blade.php`
- **Sections:**
  1. *Hero Header:* "Gloss Black PPF — Deep Piano Black Roofs & Accents".
  2. *Features:* Ultra-deep black with zero orange peel; ideal for panoramic dual-tone roof wraps, mirror caps, and spoilers.
  3. *Quote Request Form.*

#### 24. Texture & Carbon PPF (`/texture-ppf`)
- **File:** `resources/views/pages/ppf-texture.blade.php`
- **Sections:**
  1. *Hero Header:* "Textured & Carbon Fiber PPF — Aggressive Style with TPU Armor".
  2. *Features:* 3D and 4D carbon textures for hoods, wing mirrors, splitters, and interior consoles.
  3. *Quote Request Form.*

#### 25. Sunroof PPF (`/sunroofppf`)
- **File:** `resources/views/pages/ppf-sunroof.blade.php`
- **Sections:**
  1. *Hero Header:* "Panoramic Sunroof PPF — Thermal Rejection & Shatter Shield".
  2. *Features:* 99% UV rejection, up to 88% infrared heat rejection, rock impact shatter-proofing.
  3. *Quote Request Form.*

#### 26. Custom Fit PPF (`/custom-fit-ppf`)
- **File:** `resources/views/pages/ppf-custom-fit.blade.php`
- **Sections:**
  1. *Hero Header:* "Digital Pre-Cut PPF Kits — Zero Blades on Paint".
  2. *Features:* CAD software tailored to exact vehicle model curves and sensors.
  3. *Wear & Tear Protection Kits:* Door cups, door edges, boot loading lip, ORVMs.
  4. *Quote Request Form.*

#### 27. Color PPF (`/colorppf`)
- **File:** `resources/views/pages/ppf-color.blade.php`
- **Sections:**
  1. *Hero Header:* "True TPU Color PPF — Change Color with Genuine Protection".
  2. *Features:* Unlike thin vinyl wraps, color PPF is genuine 8.5 mil TPU that resists stone chips and self-heals.
  3. *Color Palette Showcase:* Nardo Grey, British Racing Green, Chalk White, Miami Blue, Satin Bronze.
  4. *Quote Request Form.*

---

### Group 7: Customer Retention & Specials

#### 28. Value Card (`/value-card`)
- **File:** `resources/views/pages/value-card.blade.php`
- **Sections:**
  1. *Hero Header:* "Exppress Value Card — Save Up to 35% on Car Care".
  2. *Card Tiers (`.pricing-one`):*
     - Silver Card (Essential wash credits + discounts)
     - Gold Card (Wash + detailing balance + free polish)
     - Platinum VIP (Unlimited priority wash perks + deep detailing vouchers)
  3. *Key Privileges:* Valid at any of 220+ outlets across India, transferable to family vehicles, no expiration on wallet balance.
  4. *Value Card Purchase / Inquiry Form.*

#### 29. Refer Friends (`/referfriends`)
- **File:** `resources/views/pages/refer-friends.blade.php`
- **Sections:**
  1. *Hero Header:* "Refer Friends, Earn Free Car Washes".
  2. *How It Works (3 Steps):* Share your unique referral -> Friend gets 20% off their 1st wash -> You receive a free Express Wash credit.
  3. *Referral Form:* Name, mobile, friend's name and mobile.

#### 30. Testimonials & Reviews (`/testimonial`)
- **File:** `resources/views/pages/testimonials.blade.php`
- **Sections:**
  1. *Hero Header:* "What Car Owners Say About Exppress Car Wash".
  2. *Aggregate Ratings Bar:* 4.8/5 Stars across 15,000+ reviews.
  3. *Video Testimonials Grid (`.gallery-one`).*
  4. *Customer Reviews Grid (`.testimonial-two`):* Real owner reviews across sedans, SUVs, and luxury cars.
  5. *Review Submission Link / Google Review CTA.*

#### 31. Ask a Query (`/query`)
- **File:** `resources/views/pages/query.blade.php`
- **Sections:**
  1. *Hero Header:* "Ask an Automotive Care Expert".
  2. *Consultation Form:* Vehicle make/model, concern (paint swirl, stain, coating question), photo upload, contact preference.
  3. *Quick Answers & Advice.*

---

### Group 8: Media & Content

#### 32. Press & Media (`/press`)
- **File:** `resources/views/pages/press.blade.php`
- **Sections:**
  1. *Hero Header:* "ECW in the Press & Media".
  2. *Media Clippings & Features:* Coverage in *Autocar India*, *Overdrive*, *The Economic Times*, *Business Standard*.
  3. *Press Releases List.*
  4. *Download Media Kit CTA.*

#### 33. Video Gallery (`/video`)
- **File:** `resources/views/pages/video.blade.php`
- **Sections:**
  1. *Hero Header:* "Exppress Video Gallery".
  2. *Video Categories:* All, Wash Demos, Ceramic Transformations, PPF Installation, Franchise Interviews.
  3. *Responsive Video Grid with YouTube Modal Lightbox.*

#### 34. Picture Gallery (`/picture-gallery`)
- **File:** `resources/views/pages/gallery.blade.php`
- **Sections:**
  1. *Hero Header:* "Before & After Transformation Gallery".
  2. *Filter Tabs (`.isotope`):* All, Car Wash, Ceramic, PPF, Interior Detailing.
  3. *Interactive Zoom Image Lightbox Grid (`.gallery-one`).*

#### 35. Blog Listing (`/blog`) & Single Post (`/blog/{slug}`)
- **Files:** `resources/views/pages/blog.blade.php` and `resources/views/pages/blog-details.blade.php`
- **Sections (Blog Listing):**
  1. *Hero Header:* "The Exppress Car Care Blog".
  2. *Featured Post Banner.*
  3. *Post Grid (`.blog-one`):* 6+ articles on car maintenance, monsoon preparation, ceramic vs PPF, water conservation.
  4. *Sidebar:* Search box, categories, popular posts, newsletter signup.
  5. *Pagination.*
- **Sections (Single Post):**
  1. *Post Title, Meta, Featured Image.*
  2. *Rich Text Content Area.*
  3. *Author Box & Social Share Icons.*
  4. *Related Articles Carousel.*

#### 36. News & Announcements (`/news`)
- **File:** `resources/views/pages/news.blade.php`
- **Sections:**
  1. *Hero Header:* "Company News & Expansion Announcements".
  2. *Milestone Feed:* New outlet openings in Delhi NCR, Bangalore, Kolkata, Hyderabad.
  3. *Partnership Announcements.*

---

### Group 9: Booking & Customer Conversion

#### 37. Book Car Wash & Detailing (`/booking`)
- **File:** `resources/views/frontend/booking-form.blade.php` *(Already exists)*
- **Sections:**
  1. *Dark Hero Header:* "Book Car Wash & Detailing Services".
  2. *Split Card Layout:*
     - Left Aside: Why book with ECW (Fast 20-min wash, trained pros, transparent pricing).
     - Right Form: Service selection (Express 1/2/3/UCC), Detailing add-on, Name, Phone, City, Branch, Preferred Date & Time Slot.

---

### Group 10: Legal, Compliance & Utility

#### 38. Privacy Policy (`/privacy-policy`)
- **File:** `resources/views/pages/privacy-policy.blade.php`
- **Structure:** Clean reader layout using `.site-page__card` covering user data, lead management, cookies, contact DPO.

#### 39. Terms & Conditions (`/terms-and-conditions`)
- **File:** `resources/views/pages/terms.blade.php`
- **Structure:** Service warranties, cancellation rules, payment terms, outlet policies.

#### 40. Disclaimer (`/disclaimer`)
- **File:** `resources/views/pages/disclaimer.blade.php`
- **Structure:** Third-party automotive trademark acknowledgments, franchise performance estimates disclaimer.

---

## 5. Header & Footer Navigation Synchronization

To match [https://www.exppresscarwash.com/](https://www.exppresscarwash.com/) and replace the template's placeholder links, update `resources/views/partials/header.blade.php` and `resources/views/partials/footer.blade.php`:

### 5.1 Main Header Navigation Structure

> **Governing Blueprint:** [navigation.md](file:///c:/wamp64/www/ecw/navigation.md)  
> Visual Component: `resources/views/partials/navigation-hierarchy.blade.php`

```html
<ul class="main-menu__list">
  <li><a href="{{ url('/') }}">Home</a></li>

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

  <li><a href="{{ url('/locateouroutlets') }}">Find Outlets</a></li>

  <li class="dropdown">
    <a href="{{ url('/about-us') }}">About Us</a>
    <ul>
      <li><a href="{{ url('/concept') }}">Our Concept</a></li>
      <li><a href="{{ url('/about-manmachine') }}">About Manmachine</a></li>
      <li><a href="{{ url('/team') }}">Our Team</a></li>
      <li><a href="{{ url('/contact') }}">Contact Us</a></li>
    </ul>
  </li>

  <li><a href="{{ url('/blog/') }}">Blog</a></li>
  <li><a href="{{ route('booking.create') }}" class="thm-btn py-2 px-3 text-dark fw-bold">Book Wash</a></li>
</ul>
```

---

## 6. Phased Implementation Roadmap

### Phase 1: Shared Blade Partials & Route Architecture
- [ ] Create `resources/views/partials/page-header.blade.php` (reusable hero with title, subtitle, breadcrumb).
- [ ] Create `resources/views/partials/cta-banner.blade.php` (reusable conversion banner).
- [ ] Create `resources/views/partials/faq-accordion.blade.php` (reusable accordion).
- [ ] Register all 42 named routes and redirect aliases in `routes/web.php`.
- [ ] Update `resources/views/partials/header.blade.php` with real route names (remove template placeholders).
- [ ] Update `resources/views/partials/footer.blade.php` service and legal links.

### Phase 2: Corporate & Franchise Suite
- [ ] Refactor `contact.blade.php` to extend `layouts.main`.
- [ ] Refactor `faq.blade.php` to extend `layouts.main`.
- [ ] Create `pages/concept.blade.php`.
- [ ] Create `pages/about-manmachine.blade.php`.
- [ ] Create `pages/team.blade.php`.
- [ ] Create `pages/franchise-process.blade.php`.
- [ ] Create `pages/property-on-rent.blade.php`.

### Phase 3: Wash Programs & Detailing Hubs
- [ ] Create `pages/cleaning-process.blade.php`.
- [ ] Create `pages/programs.blade.php` (Exppress 1/2/3/UCC).
- [ ] Create `pages/car-detailing.blade.php`.
- [ ] Create `pages/car-polishing.blade.php`.

### Phase 4: Ceramic Coating & PPF Suites
- [ ] Create `pages/ceramic-coating.blade.php` (Overview).
- [ ] Create `pages/ceramic-1-year.blade.php`, `ceramic-2-year.blade.php`, `ceramic-5-year.blade.php`.
- [ ] Create `pages/ppf.blade.php` (Overview).
- [ ] Create `pages/ppf-clear.blade.php`, `pages/ppf-matte.blade.php`, `pages/ppf-black.blade.php`.
- [ ] Create `pages/ppf-texture.blade.php`, `pages/ppf-sunroof.blade.php`, `pages/ppf-custom-fit.blade.php`, `pages/ppf-color.blade.php`.

### Phase 5: Outlets Locator, Specials & Media
- [ ] Create `pages/outlets.blade.php` with state/city dropdown filter.
- [ ] Create `pages/value-card.blade.php`.
- [ ] Create `pages/refer-friends.blade.php`.
- [ ] Create `pages/testimonials.blade.php`.
- [ ] Create `pages/query.blade.php`.
- [ ] Create `pages/gallery.blade.php`, `pages/video.blade.php`, `pages/press.blade.php`.
- [ ] Create `pages/blog.blade.php` and `pages/news.blade.php`.

### Phase 6: Legal, Compliance & Verification
- [ ] Create `pages/privacy-policy.blade.php`.
- [ ] Create `pages/terms.blade.php`.
- [ ] Create `pages/disclaimer.blade.php`.
- [ ] Validate all routes using `php artisan route:list`.
- [ ] Verify responsive layout across mobile, tablet, and desktop breakpoints.
- [ ] Test booking and franchise form submission pipelines.
