@extends('layouts.frontend')

@section('content')
  <!-- Main Content -->
  <main>
    <!-- Hero Section -->
    <section class="hero section" id="hero">
      <div class="hero-bg-wrap">
        <div class="hero-grid-overlay"></div>
      </div>

      <div class="container hero-center">

        <div class="hero-copy reveal">
          <div class="hero-badge">
            <span class="hero-badge-dot"></span>
            <span class="eyebrow mono" data-i18n="hero_eyebrow">Integrated Fleet Fuel Management</span>
          </div>
          <h1 data-i18n="hero_title">{{ $settings->title ?? 'POWER YOUR FLEET WITH FULL AI CONTROL' }}</h1>
          <p class="lead" data-i18n="hero_text">
            {!! $settings->about ?? 'Real-time visibility, fraud prevention, and AI-powered fuel management in one unified platform.' !!}
          </p>

          <div class="hero-actions">
            <a href="#cta" class="button glow-cta" data-i18n="hero_cta_primary">Book a Demo →</a>
          </div>

          <div class="hero-trustbar">
            <div class="trust-item">
              <strong>360°</strong>
              <span data-i18n="hero_badge_1">Full visibility</span>
            </div>
            <div class="trust-item">
              <strong>SAFE</strong>
              <span data-i18n="hero_badge_2">Fraud prevention</span>
            </div>
            <div class="trust-item">
              <strong>KSA</strong>
              <span data-i18n="hero_badge_3">Compliance and control</span>
            </div>
          </div>
        </div>

      </div>

      <!-- Trusted By — anchored to bottom of hero -->
      <div class="trusted-by-section">
        <p class="trusted-by-label">Our Clients</p>
        <div class="container">
          <div class="trusted-by-track">
            <div class="trusted-by-inner">
              @foreach($sliders as $slider)
                <img src="{{ $slider->image ?? '' }}" alt="{{ $slider->title ?? '' }}" class="tb-logo">
              @endforeach
              <!-- duplicate for seamless loop -->
              @foreach($sliders as $slider)
                <img src="{{ $slider->image ?? '' }}" alt="{{ $slider->title ?? '' }}" class="tb-logo">
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="about-platform" class="section about-video-section">
      <div class="about-video-bg">
        <video autoplay muted loop playsinline>
          <source src="{{ asset('assets/hero-bg.mp4') }}" type="video/mp4">
        </video>
        <div class="about-video-overlay"></div>
      </div>
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="about_eyebrow">Who Are We?</span>
          <h2 data-i18n="about_title">An integrated platform built for fleet fuel visibility and control</h2>
          <p data-i18n="about_text">Petromin Fuel Fleet Management combines transaction intelligence, station
            connectivity, driver controls, and compliance tooling into one operating layer.</p>
        </div>
      </div>
    </section>


    <section id="advantage" class="section">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="advantage_eyebrow">Unified Platform Advantage</span>
          <h2 data-i18n="advantage_title">Accounting control and operational control in one platform</h2>
          <p data-i18n="advantage_text">Bring payments, invoicing, reconciliation, and fraud-safe controls into the same
            workflow used by fleet and finance teams.</p>
        </div>
        <div class="card-grid three">
          @foreach($features as $feature)
            <article class="stepped-card reveal mini-panel">
              <h3>{{ $feature->title ?? '' }}</h3>
              <p>{{ $feature->description ?? '' }}</p>
            </article>
          @endforeach
        </div>
      </div>
    </section>


    <section id="benefits" class="section">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="benefits_eyebrow">Benefits</span>
          <h2 data-i18n="benefits_title">Built to improve control, reduce leakage, and unlock measurable savings</h2>
        </div>
        <div class="benefit-grid">
          @foreach($howItWorks as $index => $item)
            <article class="stepped-card reveal benefit-card">
              <strong>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</strong>
              <h3>{{ $item->title ?? '' }}</h3>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <!-- Fuel Cost: A Strategic Crisis -->
    <section id="fuel-crisis" class="section">
      <div class="container">
        <div class="fuel-chart-block reveal">
          <div class="fuel-chart-header">
            <h3 class="fuel-chart-title">Fuel Cost: A Strategic Crisis</h3>
            <p class="fuel-chart-desc">Diesel costs have risen over <strong>700% in a decade</strong> threatening every
              fleet operator's bottom line. Without real-time visibility and control, fuel spend becomes one of the
              largest unmanaged costs in any operation — driving leakage, fraud, and budget overruns that erode margins
              year after year.</p>
          </div>
          <div class="fuel-chart-wrap">
            <canvas id="fuelCrisisChartIndex" role="img"
              aria-label="Line chart showing fuel price increases for 91 Octane, 95 Octane, and Diesel from 2015 to 2026"></canvas>
          </div>
        </div>
      </div>
    </section>

    <section id="verification" class="section premium-section">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="verification_eyebrow">5 Layers of Verification</span>
          <h2 data-i18n="verification_title">A premium fraud defense system built into every transaction</h2>
          <p data-i18n="verification_text">Every fueling event can be validated through multiple synchronized checks
            before approval and reconciliation.</p>
        </div>
        <div class="verification-grid">
          <article class="stepped-card reveal verification-card">
            <div class="icon">
              <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <circle cx="16" cy="11" r="5" stroke="#c41818" stroke-width="1.8" />
                <path d="M6 27c0-5.523 4.477-10 10-10s10 4.477 10 10" stroke="#c41818" stroke-width="1.8"
                  stroke-linecap="round" />
              </svg>
            </div>
            <h3 data-i18n="verification_1_title">Driver recognition</h3>
          </article>
          <article class="stepped-card reveal verification-card">
            <div class="icon">
              <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect x="2" y="10" width="28" height="14" rx="3" stroke="#e87010" stroke-width="1.8" />
                <circle cx="8" cy="24" r="3" stroke="#e87010" stroke-width="1.8" />
                <circle cx="24" cy="24" r="3" stroke="#e87010" stroke-width="1.8" />
                <path d="M2 16h28M10 10V7a2 2 0 012-2h8a2 2 0 012 2v3" stroke="#e87010" stroke-width="1.8"
                  stroke-linecap="round" />
              </svg>
            </div>
            <h3 data-i18n="verification_2_title">Vehicle recognition</h3>
          </article>
          <article class="stepped-card reveal verification-card">
            <div class="icon">
              <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M16 3C11.029 3 7 7.029 7 12c0 7 9 17 9 17s9-10 9-17c0-4.971-4.029-9-9-9z" stroke="#c41818"
                  stroke-width="1.8" stroke-linejoin="round" />
                <circle cx="16" cy="12" r="3" stroke="#c41818" stroke-width="1.8" />
              </svg>
            </div>
            <h3 data-i18n="verification_3_title">GPS location</h3>
          </article>
          <article class="stepped-card reveal verification-card">
            <div class="icon">
              <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <circle cx="16" cy="16" r="12" stroke="#4a3535" stroke-width="1.8" />
                <path d="M16 16l6-4" stroke="#c41818" stroke-width="2" stroke-linecap="round" />
                <circle cx="16" cy="16" r="2" fill="#c41818" />
                <path d="M16 7v2M16 23v2M7 16H9M23 16h2" stroke="#4a3535" stroke-width="1.5" stroke-linecap="round" />
              </svg>
            </div>
            <h3 data-i18n="verification_4_title">Odometer reading</h3>
          </article>
          <article class="stepped-card reveal verification-card">
            <div class="icon">
              <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect x="8" y="4" width="12" height="20" rx="3" stroke="#e87010" stroke-width="1.8" />
                <path d="M20 10h2a2 2 0 012 2v4a2 2 0 01-2 2h-2" stroke="#e87010" stroke-width="1.8"
                  stroke-linecap="round" />
                <path d="M14 28v-4M14 4V2" stroke="#e87010" stroke-width="1.8" stroke-linecap="round" />
                <circle cx="14" cy="19" r="2" fill="#e87010" />
              </svg>
            </div>
            <h3 data-i18n="verification_5_title">Dispenser reading</h3>
          </article>
        </div>
      </div>
    </section>

    <!-- Our Location Section -->
    <section id="coverage" class="section">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="coverage_eyebrow">Our Location</span>
          <h2 data-i18n="coverage_title">Find Us</h2>

        </div>
        <div class="find-us-layout reveal">
          <div class="station-search-panel">
            <h3 class="station-filter-title">Gas Stations</h3>

            <div class="station-filter-group">
              <label class="station-filter-label" for="filterRegion">Region</label>
              <div class="station-filter-select-wrap">
                <select id="filterRegion" class="station-filter-select">
                  <option value="">All</option>
                </select>
              </div>
            </div>

            <div class="station-filter-group">
              <label class="station-filter-label" for="filterLocation">Location</label>
              <div class="station-filter-select-wrap">
                <select id="filterLocation" class="station-filter-select">
                  <option value="">All</option>
                </select>
              </div>
            </div>

            <div class="station-filter-group">
              <label class="station-filter-label" for="filterFuel">Fuel Type</label>
              <div class="station-filter-select-wrap">
                <select id="filterFuel" class="station-filter-select">
                  <option value="">All</option>
                  <option value="G91">G91</option>
                  <option value="G95">G95</option>
                  <option value="Diesel">Diesel</option>
                </select>
              </div>
            </div>

            <button id="stationFilterSearch" class="station-filter-btn" type="button">
              Search
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                aria-hidden="true">
                <circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="2.2" />
                <path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
              </svg>
            </button>

            <div id="stationDetail" class="station-detail-card" hidden>
              <div class="station-detail-head">
                <div class="station-detail-copy">
                  <div class="station-detail-name" id="detailName"></div>
                  <div class="station-detail-status" id="detailStatus"></div>
                </div>
                <div class="station-detail-brand" id="detailBrand" aria-hidden="true" hidden>
                  <img src="{{ !empty($settings->logo) ? $settings->logo : asset('assets/logo.png') }}" alt="" />
                </div>
              </div>
              <div class="station-detail-fuels" id="detailFuels"></div>
              <a class="station-detail-directions" id="detailDirections" target="_blank" rel="noopener noreferrer" hidden>
                <svg width="11" height="11" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"
                  style="flex-shrink:0">
                  <path d="M10 2L18 10L10 18M18 10H2" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                <span data-i18n="coverage_directions">Get Directions</span>
              </a>
            </div>
          </div>
          <div class="map-wrapper">
            <div id="map"></div>
          </div>
        </div>
      </div>
    </section>


    <!-- Testimonials Section -->
    <section id="testimonials" class="section">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="testimonials_eyebrow">Testimonials</span>
          <h2 data-i18n="testimonials_title">Trusted by fleet managers across the region</h2>
        </div>
        <div class="testimonials-slider reveal">
          <div class="card-grid three">
            @foreach($testimonials as $testimonial)
              <article class="stepped-card testimonial-card reveal">
                <div class="testimonial-content">
                  <p>"{{ $testimonial->description ?? '' }}"</p>
                </div>
                <div class="testimonial-author">
                  <strong>{{ $testimonial->title ?? '' }}</strong>
                  @if(isset($testimonial->link))
                    <span>{{ $testimonial->link }}</span>
                  @endif
                </div>
              </article>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="section">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="faq_eyebrow">FAQ</span>
          <h2 data-i18n="faq_title">Common questions about our fleet platform</h2>
        </div>
        <div class="faq-grid reveal">
          @foreach($faqs as $faq)
            <div class="faq-item mini-panel">
              <h3 class="faq-question">{{ $faq->title ?? '' }}</h3>
              <div class="faq-answer">
                <p>{{ $faq->description ?? '' }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section id="cta" class="section">
      <div class="container">
        <div class="stepped-card cta-box reveal">

          <div class="cta-content">
            <span class="eyebrow mono accent-text" data-i18n="cta_eyebrow">Book a Demo</span>
            <div class="cta-urgency" data-i18n="cta_urgency">Get a live demo in 24 hours</div>
            <h2 data-i18n="cta_title">
              {{ $settings->contact_title ?? 'See how Petromin can cut fuel waste and strengthen fleet control' }}</h2>
            <p data-i18n="cta_text">
              {{ $settings->contact_description ?? 'Book a guided demo to see real-time visibility, fraud prevention, and smarter fuel management tailored to your operation.' }}
            </p>
          </div>

          <form class="cta-form" id="ctaForm" novalidate aria-label="Request a demo">
            <div class="cta-form-grid">
              <div class="form-field">
                <label for="inputFirstName" class="sr-only">First Name</label>
                <input type="text" name="first_name"
                  placeholder="{{ $settings->contact_form_name_placeholder ?? 'First Name' }}" id="inputFirstName"
                  required autocomplete="given-name" aria-required="true" />
              </div>
              <div class="form-field">
                <label for="inputLastName" class="sr-only">Last Name</label>
                <input type="text" name="last_name" placeholder="Last Name" id="inputLastName" required
                  autocomplete="family-name" aria-required="true" />
              </div>
              <div class="form-field">
                <label for="inputPhone" class="sr-only">Phone Number</label>
                <input type="tel" name="phone" placeholder="{{ $settings->contact_form_phone_placeholder ?? '9665xxx' }}"
                  id="inputPhone" autocomplete="tel" />
              </div>
              <div class="form-field">
                <label for="inputEmail" class="sr-only">Email Address</label>
                <input type="email" name="email" placeholder="{{ $settings->contact_form_email_placeholder ?? 'Email' }}"
                  id="inputEmail" required autocomplete="email" aria-required="true" />
              </div>
              <div class="form-field">
                <label for="inputFleetSize" class="sr-only">Fleet Size</label>
                <select name="fleet_size" id="inputFleetSize" aria-label="Fleet Size">
                  <option value="" disabled selected>Fleet Size</option>
                  <option value="1_10">1 – 10 vehicles</option>
                  <option value="11_50">11 – 50 vehicles</option>
                  <option value="51_200">51 – 200 vehicles</option>
                  <option value="201_500">201 – 500 vehicles</option>
                  <option value="500_plus">500+ vehicles</option>
                </select>
              </div>
            </div>
            <div class="form-field">
              <label for="inputMessage" class="sr-only">Message</label>
              <textarea name="message" id="inputMessage"
                placeholder="{{ $settings->contact_form_message_placeholder ?? 'Message' }}" rows="5"
                aria-label="Message"></textarea>
            </div>
            <div class="cta-form-submit-row">
              <button type="submit" class="button cta-primary" id="ctaSubmit"
                data-i18n="cta_button">{{ $settings->contact_form_button_text ?? 'Book Demo →' }}</button>
            </div>
            <p class="cta-feedback" id="ctaFeedback" aria-live="polite"></p>
          </form>
        </div>
      </div>
    </section>
  </main>
@endsection

@section('styles')
  <style>
    #advantage,
    #benefits {
      background: transparent !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
      border: none !important;
    }

    #advantage .stepped-card,
    #benefits .stepped-card {
      background: rgba(255, 255, 255, 0.10) !important;
      backdrop-filter: blur(16px) !important;
      -webkit-backdrop-filter: blur(16px) !important;
      border: 1px solid rgba(196, 24, 24, 0.18) !important;
    }

    #advantage .stepped-card h3,
    #benefits .stepped-card h3,
    #benefits .stepped-card strong {
      color: #1a1410;
    }

    #advantage .stepped-card p,
    #benefits .stepped-card p {
      color: #1a1410;
    }

    #benefits .savings-card {
      background: rgba(196, 24, 24, 0.08) !important;
      border-color: rgba(196, 24, 24, 0.28) !important;
    }

    /* ── Fuel Cost Chart ───────────────────────────────── */
    #fuel-crisis {
      padding-top: 0;
    }

    .fuel-chart-block {
      background: #f8f6f4;
      border-radius: 20px;
      padding: 36px;
      border: 1px solid rgba(196, 24, 24, 0.1);
    }

    .fuel-chart-header {
      margin-bottom: 24px;
    }

    .fuel-chart-title {
      font-size: clamp(1.5rem, 2.5vw, 2rem);
      font-family: var(--font-heading);
      font-weight: 800;
      color: #1a1410 !important;
      -webkit-text-fill-color: #1a1410 !important;
      margin-bottom: 10px;
      line-height: 1.2;
    }

    .fuel-chart-desc {
      font-size: 0.97rem;
      color: rgba(26, 20, 16, 0.6) !important;
      line-height: 1.75;
      max-width: 760px;
    }

    .fuel-chart-desc strong {
      color: #c41818 !important;
      -webkit-text-fill-color: #c41818 !important;
    }

    .fuel-chart-wrap {
      background: #ffffff;
      border: 1px solid rgba(196, 24, 24, 0.15);
      border-radius: 16px;
      padding: 32px 28px 24px;
      box-shadow: 0 0 0 1px rgba(196, 24, 24, 0.05), 0 8px 32px rgba(0, 0, 0, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.8);
      position: relative;
      overflow: hidden;
    }

    .fuel-chart-wrap::before {
      content: '';
      position: absolute;
      inset: 0;
      background:
        repeating-linear-gradient(0deg, transparent, transparent 39px, rgba(26, 20, 16, 0.03) 40px),
        repeating-linear-gradient(90deg, transparent, transparent 79px, rgba(26, 20, 16, 0.03) 80px);
      pointer-events: none;
    }

    .fuel-chart-wrap canvas {
      width: 100% !important;
      max-height: 340px;
      position: relative;
      z-index: 1;
    }

    /* ── FAQ ───────────────────────────────────────────── */
    .faq-grid {
      max-width: 800px;
      margin: 0 auto;
      display: grid;
      gap: 16px;
    }

    .faq-item {
      padding: 24px;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 12px;
      border: 1px solid rgba(196, 24, 24, 0.1);
      transition: all 0.3s ease;
    }

    .faq-item:hover {
      background: rgba(255, 255, 255, 0.08);
      border-color: rgba(196, 24, 24, 0.3);
      transform: translateY(-2px);
    }

    .faq-question {
      font-size: 1.1rem;
      font-weight: 700;
      margin-bottom: 12px;
      color: #1a1410;
    }

    .faq-answer {
      font-size: 0.95rem;
      line-height: 1.6;
      color: rgba(26, 20, 16, 0.7);
    }

    /* ── Testimonials ───────────────────────────────────── */
    .testimonial-card {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100%;
    }

    .testimonial-content p {
      font-style: italic;
      font-size: 1.05rem;
      margin-bottom: 20px;
      color: #1a1410;
    }

    .testimonial-author {
      margin-top: auto;
    }

    .testimonial-author strong {
      display: block;
      color: #c41818;
      font-size: 1rem;
    }

    .testimonial-author span {
      font-size: 0.85rem;
      color: rgba(26, 20, 16, 0.5);
    }

    /* ── Verification Grid ───────────────────────────── */
    .verification-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 20px;
      margin-top: 40px;
    }

    .verification-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 30px 20px !important;
    }

    .verification-card .icon {
      width: 48px;
      height: 48px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .verification-card .icon svg {
      width: 100%;
      height: 100%;
      display: block;
    }

    .verification-card h3 {
      font-size: 0.95rem;
      font-weight: 700;
      color: #1a1410;
      margin: 0;
    }

    @media (max-width: 1024px) {
      .verification-grid { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 768px) {
      .verification-grid { grid-template-columns: repeat(2, 1fr); }
    }
  </style>
@endsection

@section('scripts')
  <!-- Google Maps -->
  <script>
    function initMap() {
      const map = new google.maps.Map(document.getElementById('map'), {
        zoom: 6,
        center: { lat: 24.0, lng: 44.0 },
        mapTypeControl: false,
        streetViewControl: false,
        styles: [
          { featureType: 'poi', elementType: 'labels', stylers: [{ visibility: 'off' }] }
        ],
      });

      const infoWindow = new google.maps.InfoWindow();
      const getText = (key) => window.petrominFleetI18n?.getTranslation(key) || key;
      let activeSelection = null;
      const sharedMarkerIcon = {
        url: "{{ asset('assets/petromin_marker_tech.svg') }}?v=3",
        scaledSize: new google.maps.Size(40, 54),
        anchor: new google.maps.Point(20, 54),
      };

      // ── HQ Marker ──
      const hqMarker = new google.maps.Marker({
        position: { lat: 21.661528, lng: 39.119171 },
        map,
        title: getText('coverage_hq_title'),
        animation: google.maps.Animation.DROP,
        icon: sharedMarkerIcon,
        zIndex: 999,
      });
      hqMarker.addListener('click', () => {
        infoWindow.setContent(`
            <div style="padding:10px 14px;font-family:Arial,sans-serif;">
              <strong style="color:#c41818;font-size:14px;">${getText('coverage_hq_title')}</strong>
              <p style="margin:4px 0 0;font-size:12px;color:#1a1410;">${getText('coverage_hq_location')}</p>
            </div>
          `);
        infoWindow.open(map, hqMarker);
      });

      // ── Stations Data ──
      const activeStations = [
        { name: "Exit 14", lat: 24.698056, lng: 46.772778, fuels: ["G91", "G95"] },
        { name: "Al Sahafa", lat: 21.552778, lng: 39.209167, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Rabeea", lat: 21.580556, lng: 39.229444, fuels: ["G91", "G95"] },
        { name: "Al Saher", lat: 21.604722, lng: 39.210278, fuels: ["G91", "G95"] },
        { name: "Al Bshair", lat: 21.588333, lng: 39.205833, fuels: ["G91", "G95"] },
        { name: "Hera Quos", lat: 21.616944, lng: 39.171944, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Rami", lat: 21.601111, lng: 39.183333, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Maseef", lat: 22.858333, lng: 39.866667, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Quma", lat: 23.288889, lng: 39.936111, fuels: ["G91", "G95", "Diesel"] },
        { name: "Tasheelat Malaz (Sitteen Malaz)", lat: 24.687222, lng: 46.723889, fuels: ["G91", "G95"] },
        { name: "Al Najma", lat: 24.543889, lng: 46.467222, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Swahel (Thumama)", lat: 24.831667, lng: 46.730556, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Hadef", lat: 21.769444, lng: 39.194444, fuels: ["G91", "G95"] },
        { name: "Al Qwafil", lat: 21.373611, lng: 39.803889, fuels: ["G91", "G95"] },
        { name: "Al Mayadeen", lat: 26.290000, lng: 50.214722, fuels: ["G91", "G95"] },
        { name: "Exit 8", lat: 24.803611, lng: 46.750556, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Jaish", lat: 21.282500, lng: 40.403611, fuels: ["G91", "G95"] },
        { name: "Al Salamah", lat: 21.269167, lng: 40.403889, fuels: ["G91", "G95"] },
        { name: "Al Jalawyah", lat: 26.431111, lng: 50.068056, fuels: ["G91", "G95"] },
        { name: "Kaust", lat: 22.315000, lng: 39.106389, fuels: ["G91", "G95", "Diesel"] },
        { name: "Jawahir", lat: 24.574722, lng: 46.677778, fuels: ["G91", "G95", "Diesel"] },
        { name: "Exit 13", lat: 24.701111, lng: 46.770278, fuels: ["G91", "G95", "Diesel"] },
        { name: "Arbaaen", lat: 24.448611, lng: 39.531944, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Marwa", lat: 21.356667, lng: 39.791111, fuels: ["G91", "G95"] },
        { name: "Sqar Quraish", lat: 21.581944, lng: 39.150833, fuels: ["G91", "G95"] },
        { name: "Al Falah", lat: 21.294444, lng: 40.425833, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Raayah", lat: 21.288222, lng: 40.444000, fuels: ["G91", "G95"] },
        { name: "Al Amer (Mazaya)", lat: 26.428611, lng: 50.040833, fuels: ["G91", "G95"] },
        { name: "Al Taj", lat: 21.527250, lng: 39.215722, fuels: ["G91", "G95"] },
        { name: "Al Folan", lat: 21.295833, lng: 40.417778, fuels: ["G91", "G95"] },
        { name: "Al Dawadmi", lat: 24.523889, lng: 44.420444, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Rashid Mall", lat: 26.299167, lng: 50.181667, fuels: ["G91", "G95"] },
        { name: "Al Ryaan", lat: 26.411111, lng: 50.092500, fuels: ["G91", "G95"] },
        { name: "Imam Shafai Road", lat: 24.714167, lng: 46.794167, fuels: ["G91", "G95", "Diesel"] },
        { name: "Exit 11", lat: 24.745000, lng: 46.756389, fuels: ["G91", "G95"] },
        { name: "Exit 5", lat: 24.768889, lng: 46.667500, fuels: ["G91", "G95"] },
        { name: "Al Massif RYD", lat: 24.756806, lng: 46.685833, fuels: ["G91", "G95"] },
        { name: "Al Daham Land", lat: 21.563167, lng: 39.212500, fuels: ["G91", "G95"] },
        { name: "Makaronah", lat: 21.572472, lng: 39.189500, fuels: ["G91", "G95"] },
        { name: "Al Askan", lat: 24.582222, lng: 46.836889, fuels: ["G91", "G95"] },
        { name: "Al Askr", lat: 21.458333, lng: 39.933389, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Zunadi (1)", lat: 24.838722, lng: 46.676611, fuels: ["G91", "G95"] },
        { name: "Batha Quraysh", lat: 21.363889, lng: 39.823056, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Umrah Land", lat: 21.526000, lng: 39.788167, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Zunadi (2)", lat: 24.834222, lng: 46.766861, fuels: ["G91", "G95"] },
        { name: "Al Badeah", lat: 24.586389, lng: 46.639444, fuels: ["G91", "G95", "Diesel"] },
        { name: "Aba Nami", lat: 24.695028, lng: 46.791944, fuels: ["G91", "G95"] },
        { name: "Hashim Land", lat: 21.465583, lng: 39.945500, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Yarmok", lat: 24.805000, lng: 46.760000, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Ehsa Street Land", lat: 24.692778, lng: 46.732778, fuels: ["G91", "G95"] },
        { name: "Al Nada", lat: 21.598500, lng: 39.192167, fuels: ["G91", "G95"] },
        { name: "Exit 28", lat: 24.579472, lng: 46.604000, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Aboor", lat: 18.307500, lng: 42.706944, fuels: ["G91", "G95"] },
        { name: "Al Aziziah", lat: 24.571278, lng: 46.786472, fuels: ["G91", "G95", "Diesel"] },
        { name: "Olaya 2", lat: 24.751361, lng: 46.656500, fuels: ["G91", "G95"] },
        { name: "Madina Road Land 2", lat: 21.571861, lng: 39.167972, fuels: ["G91", "G95"] },
        { name: "Al Nassem", lat: 24.723806, lng: 46.813611, fuels: ["G91", "G95"] },
        { name: "Al Leith", lat: 20.289000, lng: 40.116583, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Etijah", lat: 21.580389, lng: 39.201944, fuels: ["G91", "G95"] },
        { name: "Al Hamadniyah", lat: 21.759750, lng: 39.197806, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Abar", lat: 24.661278, lng: 46.734639, fuels: ["G91", "G95", "Diesel"] },
        { name: "Kobri Al Moraba Land", lat: 21.565444, lng: 39.175167, fuels: ["G91", "G95"] },
        { name: "Al Safa Land", lat: 21.582278, lng: 39.218500, fuels: ["G91", "G95"] },
        { name: "Madina Road Land 1", lat: 21.594639, lng: 39.161250, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Matار", lat: 24.520667, lng: 39.596333, fuels: ["G91", "G95"] },
        { name: "Waleed", lat: 24.616194, lng: 46.649694, fuels: ["G91", "G95"] },
        { name: "Al Khalij", lat: 24.782167, lng: 46.812750, fuels: ["G91", "G95"] },
        { name: "Al Sanabel", lat: 21.401194, lng: 39.277639, fuels: ["G91", "G95", "Diesel"] },
        { name: "Numani Azeziah", lat: 24.585944, lng: 46.761028, fuels: ["G91", "G95"] },
        { name: "Al Rabwah", lat: 21.615278, lng: 39.179833, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Nasim", lat: 24.493611, lng: 39.592917, fuels: ["G91", "G95"] },
        { name: "Al Rasheed", lat: 28.378139, lng: 36.557444, fuels: ["G91", "G95"] },
        { name: "Qassim Land", lat: 26.363861, lng: 43.972889, fuels: ["G91", "G95", "Diesel"] },
        { name: "NEOM", lat: 28.130944, lng: 35.342611, fuels: ["G91", "G95", "Diesel"] },
        { name: "New Al Shamiyah", lat: 21.333861, lng: 39.683722, fuels: ["G91", "G95"] },
        { name: "Al Salam Station", lat: 24.468278, lng: 39.571444, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Ameer Nayif Station", lat: 27.547083, lng: 41.718139, fuels: ["G91", "G95", "Diesel"] },
        { name: "KAEC IV", lat: 22.514444, lng: 39.120833, fuels: ["G91", "G95", "Diesel"] },
        { name: "Hera 3", lat: 21.614556, lng: 39.157944, fuels: ["G91", "G95", "Diesel"] },
        { name: "Obhur 1 Al Sawari Dist.", lat: 21.810139, lng: 39.079917, fuels: ["G91", "G95"] },
        { name: "Obhur 2 Prince Nayif Rd", lat: 21.763278, lng: 39.077139, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Raheel Station", lat: 27.296167, lng: 40.972472, fuels: ["G91", "G95", "Diesel"] },
        { name: "Kanan", lat: 21.853306, lng: 39.205472, fuels: ["G91", "G95"] },
        { name: "Olaya 1", lat: 28.377528, lng: 36.584333, fuels: ["G91", "G95"] },
        { name: "Al Masah", lat: 21.628028, lng: 39.173778, fuels: ["G91", "G95"] },
        { name: "Madina 3", lat: 21.589111, lng: 39.161722, fuels: ["G91", "G95", "Diesel"] },
        { name: "Kharj 3", lat: 24.146167, lng: 47.370028, fuels: ["G91", "G95", "Diesel"] },
        { name: "Remal 2", lat: 24.933917, lng: 46.788222, fuels: ["G91", "G95", "Diesel"] },
        { name: "Sharari", lat: 31.328722, lng: 37.333750, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Saadah", lat: 24.683778, lng: 46.830333, fuels: ["G91", "G95", "Diesel"] },
        { name: "Jibbah (Al Nisiayah)", lat: 27.609500, lng: 41.677139, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Shera", lat: 26.425444, lng: 50.096722, fuels: ["G91", "G95"] },
        { name: "Dar Asfan", lat: 21.852833, lng: 39.214028, fuels: ["G91", "G95", "Diesel"] },
        { name: "Badr Station (Petrogen)", lat: 24.504278, lng: 46.739639, fuels: ["G91", "G95"] },
        { name: "Hay Al Matar (Hayee Al Matار)", lat: 24.550167, lng: 39.687222, fuels: ["G91", "G95", "Diesel"] },
        { name: "Emdad (Emdad NAFT 2)", lat: 21.585944, lng: 39.226667, fuels: ["G91", "G95"] },
        { name: "Bayhan", lat: 24.508361, lng: 39.682306, fuels: ["G91", "G95"] },
        { name: "Hera 4 (AlJawhara)", lat: 21.623611, lng: 39.207222, fuels: ["G91", "G95"] },
        { name: "Buraydah 2 (Al-Nakheel)", lat: 26.361917, lng: 43.910028, fuels: ["G91", "G95"] },
        { name: "Trubah", lat: 21.230500, lng: 41.577861, fuels: ["G91", "G95", "Diesel"] },
        { name: "Ad Dilam", lat: 23.982639, lng: 47.135278, fuels: ["G91", "G95", "Diesel"] },
        { name: "Layla King Abdulaziz Rd.", lat: 22.276361, lng: 46.721306, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Frosyah (Mazaya)", lat: 21.816361, lng: 39.202167, fuels: ["G91", "G95", "Diesel"] },
        { name: "Unaizah 1 (Khalej - Munawarah Rd 1)", lat: 26.089306, lng: 43.947306, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Namozaji (Al Namozaji 2)", lat: 24.462167, lng: 39.715278, fuels: ["G91", "G95"] },
        { name: "Al Maliah (W. Al Maliah 8)", lat: 24.434972, lng: 39.703333, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Salam 2", lat: 24.491333, lng: 39.493167, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Nublaa", lat: 24.376167, lng: 39.680194, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Salam 3", lat: 24.467861, lng: 39.575250, fuels: ["G91", "G95"] },
        { name: "King Khalid Rd (Al Mogawasah 5)", lat: 24.446528, lng: 39.706611, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Badrani", lat: 24.444639, lng: 39.686278, fuels: ["G91", "G95"] },
        { name: "Al Faisaliah", lat: 16.965194, lng: 42.810833, fuels: ["G91", "G95"] },
        { name: "Al Rehili 1 (Al Rehely par)", lat: 21.806944, lng: 39.140694, fuels: ["G91", "G95", "Diesel"] },
        { name: "Tayma", lat: 27.612000, lng: 38.538833, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Worood (Al Word)", lat: 21.859444, lng: 39.192722, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Murjan Station (Meda Yanbu-1255)", lat: 24.061250, lng: 38.134944, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Rabwah 2 (Al Mamoorah)", lat: 21.612944, lng: 39.170389, fuels: ["G91", "G95", "Diesel"] },
        { name: "Abrug Ar Rughamah Station (Jack)", lat: 21.499556, lng: 39.278833, fuels: ["G91", "G95"] },
        { name: "Al Ansari Station (Tabuk-1)", lat: 28.410056, lng: 36.437500, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Hada Rd Station (Al Taif)", lat: 21.303444, lng: 40.374000, fuels: ["G91", "G95"] },
        { name: "Al Sakb Station (Al Telal Fahad)", lat: 24.355472, lng: 39.602167, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Salam Station 4 (Al Salam Fahad)", lat: 24.489167, lng: 39.508194, fuels: ["G91", "G95"] },
        { name: "Al Suwaidi Station (Al Riyadh)", lat: 24.592806, lng: 46.676833, fuels: ["G91", "G95"] },
        { name: "Badr 2 Station", lat: 23.760278, lng: 38.738694, fuels: ["G91", "G95", "Diesel"] },
        { name: "Bahrah Station (Al Hayah)", lat: 21.415083, lng: 39.413778, fuels: ["G91", "G95", "Diesel"] },
        { name: "Duwaikhilah Station (Al Malik Fahad)", lat: 24.518139, lng: 39.673111, fuels: ["G91", "G95", "Diesel"] },
        { name: "Sharma Station (Tabuk-2)", lat: 28.336389, lng: 36.361667, fuels: ["G91", "G95", "Diesel"] },
        { name: "Nasiriyah Station (Al Mahadiyah (P.E))", lat: 30.952972, lng: 41.038417, fuels: ["G91", "G95", "Diesel"] },
        { name: "Obhur 3 Station (Meda Obhur)", lat: 21.757278, lng: 39.094694, fuels: ["G91", "G95"] },
        { name: "Remal 3 (Fuel X)", lat: 24.844639, lng: 46.826000, fuels: ["G91", "G95"] },
        { name: "Buraydah 3 (Nakheel)", lat: 26.347750, lng: 43.976361, fuels: ["G91", "G95", "Diesel"] },
        { name: "Buraydah 4 Station (Al Rayyan)", lat: 26.384111, lng: 43.905889, fuels: ["G91", "G95", "Diesel"] },
        { name: "Mudhainib Station (Harbi)", lat: 24.448667, lng: 39.671417, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Safa 2 Station (Safa 2 PE)", lat: 21.576444, lng: 39.209611, fuels: ["G91", "G95"] },
        { name: "Aljaiza staiton (Aljaiza staiton)", lat: 20.354194, lng: 40.947750, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Hamdaniyah 2 (Al Hamdaniyah)", lat: 21.747306, lng: 39.199361, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Frosiyah 2 (Frosiyah 2)", lat: 21.794861, lng: 39.200278, fuels: ["G91", "G95", "Diesel"] },
        { name: "Prince Sultan Rd Station (Meda complex Tabuk)", lat: 28.384417, lng: 36.580944, fuels: ["G91", "G95"] },
        { name: "Al Bishr Station (Al-Qasoumi)", lat: 26.379083, lng: 43.915944, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Nadeem Station (Khurias rd1)", lat: 24.808972, lng: 46.874750, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Wasit", lat: 21.473972, lng: 40.468444, fuels: ["G91", "G95"] },
        { name: "Arriyadh District station (Arriyadh)", lat: 21.857167, lng: 39.193750, fuels: ["G91", "G95"] },
        { name: "Al Nadwah Station (Nadwa)", lat: 24.791139, lng: 46.885028, fuels: ["G91", "G95"] },
        { name: "Al Falah Station (Al Falah)", lat: 21.788056, lng: 39.183306, fuels: ["G91", "G95", "Diesel"] },
        { name: "Kharj 2 Station (Kharj 2)", lat: 24.113389, lng: 47.283167, fuels: ["G91", "G95"] },
        { name: "Al Janadriyah 2", lat: 24.847528, lng: 46.893000, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Jawza", lat: 26.373611, lng: 43.900417, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Nuzha", lat: 21.626750, lng: 39.175111, fuels: ["G91", "G95"] },
        { name: "Mishrifah 2 Station (Arbaeen Aramco)", lat: 21.547556, lng: 39.215000, fuels: ["G91", "G95", "Diesel"] },
        { name: "Fayhaa Station (Fahyah)", lat: 24.686167, lng: 46.817694, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Rashidiyah Station (Al Rashidiyah)", lat: 21.474417, lng: 39.999611, fuels: ["G91", "G95"] },
        { name: "Al Yaqoot Station (Al Yaqoot)", lat: 21.793139, lng: 39.070583, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Aarid Station (Al Aarid 2)", lat: 24.910333, lng: 46.608389, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Khodariah Station", lat: 26.446944, lng: 50.044194, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Taawon Station (King Faisal road)", lat: 28.429000, lng: 36.456167, fuels: ["G91", "G95", "Diesel"] },
        { name: "Fadel Station (Salehya)", lat: 21.775833, lng: 39.217583, fuels: ["G91", "G95"] },
        { name: "Quba Station", lat: 24.394528, lng: 39.594694, fuels: ["G91", "G95"] },
        { name: "Al Jabir Station (AlJabir)", lat: 24.770917, lng: 46.837972, fuels: ["G91", "G95", "Diesel"] },
        { name: "Al Farsi Station", lat: 24.766833, lng: 46.808361, fuels: ["G91", "G95"] },
        { name: "Rayhanah Station (Tamayoz - Al-Salihiyah)", lat: 21.759222, lng: 39.224111, fuels: ["G91", "G95"] },
        { name: "Sheraa Obhur Station (Tamayoz - Al Shiraa - Ubhor)", lat: 21.764194, lng: 39.109667, fuels: ["G91", "G95"] },
        { name: "Al Muhammadiyah Station (Tamayoz - Al Muhammadiyah)", lat: 21.652111, lng: 39.137528, fuels: ["G91", "G95"] },
        { name: "Al Tamayoz Station (Tamayoz - Al Faisalyia -1)", lat: 21.577417, lng: 39.168194, fuels: ["G91", "G95"] },
        { name: "Al Shakireen Station (Tamayoz - Al Safa-1)", lat: 21.576333, lng: 39.227306, fuels: ["G91", "G95"] },
        { name: "Um Al Qura Station (Tamayoz - Al Safa-2)", lat: 21.576222, lng: 39.219750, fuels: ["G91", "G95"] },
        { name: "Al Samer Station (Tamayoz - Al Samer)", lat: 21.582944, lng: 39.232750, fuels: ["G91", "G95"] },
        { name: "Al Kawthar Station (Tamayoz - Al Kawther)", lat: 21.728556, lng: 39.202667, fuels: ["G91", "G95"] },
        { name: "Al Marwaniah station (Tuwaiq 4)", lat: 24.568361, lng: 46.536139, fuels: ["G91", "G95", "Diesel"] },
      ];

      const comingSoonStations = [
        { name: "Al Jazira", lat: 22.204667, lng: 39.116694 },
        { name: "Asfan 2 (Asfan highway)", lat: 21.953333, lng: 39.353278 },
        { name: "Jumum 3", lat: 21.718083, lng: 39.564944 },
        { name: "Tanomah", lat: 18.952167, lng: 42.178333 },
        { name: "Al Sulayyil", lat: 27.318111, lng: 42.182139 },
        { name: "Afif (Afif 5)", lat: 23.910306, lng: 42.918444 },
        { name: "Buraydah 1 (Al-Fayziyah)", lat: 26.367056, lng: 43.967278 },
        { name: "Al Ghazalah", lat: 26.821361, lng: 41.286528 },
        { name: "As Siyanah (Petro one) Taif", lat: 21.334250, lng: 40.438222 },
        { name: "Al Masarrah (Al Furat)", lat: 21.299361, lng: 40.390278 },
        { name: "Afif 2", lat: 23.195500, lng: 42.495889 },
        { name: "Afif 3", lat: 23.023472, lng: 42.389972 },
        { name: "Al Shinan Station (Al Sawadi)", lat: 27.198583, lng: 42.451306 },
        { name: "Al Nasim 3 Station (Abu Dabil)", lat: 18.299722, lng: 42.766667 },
        { name: "Unaizah 2 Station (Munawarah-2)", lat: 26.088278, lng: 43.949139 },
        { name: "Tuwaiq 2 Station (Tuwaiq)", lat: 24.584333, lng: 46.577167 },
        { name: "Hilalah Station (Shuraymiah)", lat: 26.097500, lng: 43.979389 },
        { name: "Elien Station (Elien)", lat: 24.491833, lng: 39.702306 },
        { name: "Al Noor Station (Mubaraki Stn)", lat: 16.929222, lng: 42.622806 },
        { name: "Unaizah 3 (Nah)", lat: 26.107056, lng: 43.964694 },
        { name: "Al Rawabi Station (Faith Station)", lat: 21.475306, lng: 39.262444 },
        { name: "Al Janadriyah (Al Janadriyah)", lat: 24.878611, lng: 46.845222 },
        { name: "Buraydah 5 Station (Baseer)", lat: 26.326250, lng: 43.952972 },
        { name: "Sari Station (Saari Street)", lat: 21.586528, lng: 39.179278 },
        { name: "Al Salehyah Station (Al Salehyah)", lat: 21.767361, lng: 39.221889 },
        { name: "Al Hazm Station (Al-Hazm)", lat: 24.536444, lng: 46.646250 },
        { name: "Al Arid Station (Al-Arid)", lat: 24.855139, lng: 46.600222 },
        { name: "Al Sahil Station (Naseem)", lat: 24.746500, lng: 46.838056 },
        { name: "Al Mesfah Station (Fauzan)", lat: 24.470472, lng: 46.969556 },
        { name: "Al Mansourah Station (Mansoura)", lat: 24.606722, lng: 46.743000 },
        { name: "Al Hizam Station (Al-Hassa)", lat: 25.323056, lng: 49.641167 },
        { name: "Mishrifah station", lat: 21.538639, lng: 39.177917 },
        { name: "Jizaniah (King Abdulaziz Rd, Nissan)", lat: 16.886167, lng: 42.572528 },
        { name: "Al Quryniah", lat: 21.316250, lng: 39.252333 },
        { name: "Al Danah Station (Dawar)", lat: 20.152056, lng: 40.273556 },
        { name: "Al Madaen Station (Naft Sari)", lat: 21.455944, lng: 39.246278 },
        { name: "Arkan Al Rabwah (Arkan)", lat: 21.614306, lng: 39.178028 },
        { name: "Rafeed Obhur Station (Rafidi)", lat: 21.766556, lng: 39.129194 },
        { name: "Buraydiyah Station (Buraydah 7)", lat: 26.314806, lng: 43.927917 },
        { name: "Al Hafar Station (Hafar AL Batin)", lat: 28.440306, lng: 46.023583 },
        { name: "Narjis Station (Alnarjs)", lat: 24.868000, lng: 46.666111 },
        { name: "Al Gharbi Station", lat: 24.582000, lng: 46.628667 },
        { name: "Al Hazm Station", lat: 26.426083, lng: 43.916889 },
        { name: "Al Numan Station (Al Hodoa)", lat: 21.854722, lng: 39.175417 },
        { name: "Shayba Station (Al Mudhaineb 2)", lat: 24.443111, lng: 39.680917 },
        { name: "Kilo 14 Station", lat: 21.450222, lng: 39.326944 },
        { name: "Al Thahabi Station (Tuwaiq 3)", lat: 24.573222, lng: 46.545361 },
        { name: "Al Ummal Station (Al Ummal)", lat: 26.427917, lng: 50.108944 },
        { name: "Al Faisal Station (Tamayoz - Al Faisalyia -2 NTI)", lat: 21.571889, lng: 39.195444 },
        { name: "Al Narjis 2 station", lat: 24.855972, lng: 46.668917 },
        { name: "Rabwat Al Riyadh station", lat: 24.682250, lng: 46.767333 },
        { name: "Al Hakam Station", lat: 21.299333, lng: 40.427306 },
        { name: "Al Sonbol Station", lat: 24.845444, lng: 46.875389 },
        { name: "Al waha Station", lat: 21.548278, lng: 39.236972 },
        { name: "Al Rehab Station", lat: 21.557417, lng: 39.223806 },
      ];

      // ── Icons ──
      const activeIcon = sharedMarkerIcon;
      const comingSoonIcon = sharedMarkerIcon;

      function buildActiveInfo(s) {
        const badges = s.fuels.map(f =>
          `<span style="display:inline-block;background:#e87010;color:#fff;border-radius:3px;padding:1px 7px;font-size:11px;margin:2px 2px 0 0;font-weight:600;">${f}</span>`
        ).join('');
        return `<div style="padding:10px 14px;font-family:Arial,sans-serif;min-width:180px;">
            <div style="display:flex;justify-content:flex-end;margin-bottom:8px;">
              <img src="{{ asset('assets/logo.png') }}" alt="Petromin" style="display:block;width:92px;height:auto;">
            </div>
            <strong style="color:#c41818;font-size:13px;">${s.name}</strong>
            <p style="margin:5px 0 3px;font-size:11px;color:#2e7d32;font-weight:700;">&#10003; ${getText('coverage_status_active')}</p>
            <div style="margin-top:4px;">${badges}</div>
          </div>`;
      }

      function buildComingSoonInfo(s) {
        return `<div style="padding:10px 14px;font-family:Arial,sans-serif;min-width:180px;">
            <div style="display:flex;justify-content:flex-end;margin-bottom:8px;">
              <img src="{{ asset('assets/logo.png') }}" alt="Petromin" style="display:block;width:92px;height:auto;">
            </div>
            <strong style="color:#1a1410;font-size:13px;">${s.name}</strong>
            <p style="margin:5px 0 3px;font-size:11px;color:#c41818;font-weight:700;">&#9679; ${getText('coverage_status_coming_soon')}</p>
          </div>`;
      }

      const markers = [];

      activeStations.forEach(s => {
        const m = new google.maps.Marker({ position: { lat: s.lat, lng: s.lng }, map, title: s.name, icon: activeIcon });
        m.addListener('click', () => {
          infoWindow.setContent(buildActiveInfo(s));
          infoWindow.open(map, m);
          showDetailCard(s, 'active');
        });
        markers.push({ station: s, marker: m, status: 'active' });
      });

      comingSoonStations.forEach(s => {
        const m = new google.maps.Marker({ position: { lat: s.lat, lng: s.lng }, map, title: s.name, icon: comingSoonIcon });
        m.addListener('click', () => {
          infoWindow.setContent(buildComingSoonInfo(s));
          infoWindow.open(map, m);
          showDetailCard(s, 'coming-soon');
        });
        markers.push({ station: s, marker: m, status: 'coming-soon' });
      });

      // ── Station Classification ──
      function classifyStation(lat, lng) {
        const bounds = [
          { city: 'Jeddah', region: 'Makkah', latMin: 21.1, latMax: 22.1, lngMin: 38.8, lngMax: 39.6 },
          { city: 'KAEC', region: 'Makkah', latMin: 22.2, latMax: 22.7, lngMin: 38.9, lngMax: 39.3 },
          { city: 'Taif', region: 'Makkah', latMin: 21.1, latMax: 21.6, lngMin: 40.2, lngMax: 40.7 },
          { city: 'Al Leith', region: 'Makkah', latMin: 20.1, latMax: 20.5, lngMin: 39.9, lngMax: 40.4 },
          { city: 'Aljaiza', region: 'Makkah', latMin: 20.2, latMax: 20.6, lngMin: 40.7, lngMax: 41.2 },
          { city: 'Trubah', region: 'Makkah', latMin: 21.0, latMax: 21.4, lngMin: 41.3, lngMax: 41.9 },
          { city: 'Mecca Area', region: 'Makkah', latMin: 21.3, latMax: 21.7, lngMin: 39.6, lngMax: 40.2 },
          { city: 'Riyadh', region: 'Riyadh', latMin: 24.3, latMax: 25.1, lngMin: 46.3, lngMax: 47.2 },
          { city: 'Al Kharj', region: 'Riyadh', latMin: 23.9, latMax: 24.3, lngMin: 47.0, lngMax: 47.6 },
          { city: 'Al Dawadmi', region: 'Riyadh', latMin: 24.4, latMax: 24.7, lngMin: 44.3, lngMax: 44.6 },
          { city: 'Layla', region: 'Riyadh', latMin: 22.1, latMax: 22.5, lngMin: 46.5, lngMax: 47.0 },
          { city: 'Medina', region: 'Medina', latMin: 24.2, latMax: 25.0, lngMin: 39.3, lngMax: 40.1 },
          { city: 'Yanbu', region: 'Medina', latMin: 23.9, latMax: 24.2, lngMin: 37.9, lngMax: 38.4 },
          { city: 'Badr', region: 'Medina', latMin: 23.6, latMax: 24.0, lngMin: 38.5, lngMax: 39.0 },
          { city: 'Al Khobar', region: 'Eastern Province', latMin: 26.1, latMax: 26.6, lngMin: 49.8, lngMax: 50.6 },
          { city: 'Hafar Al Batin', region: 'Eastern Province', latMin: 28.3, latMax: 28.6, lngMin: 45.8, lngMax: 46.2 },
          { city: 'Al Hasa', region: 'Eastern Province', latMin: 25.2, latMax: 25.5, lngMin: 49.3, lngMax: 49.9 },
          { city: 'Buraydah', region: 'Qassim', latMin: 25.9, latMax: 26.6, lngMin: 43.7, lngMax: 44.2 },
          { city: 'NEOM', region: 'Tabuk', latMin: 27.7, latMax: 28.5, lngMin: 35.0, lngMax: 36.2 },
          { city: 'Tabuk', region: 'Tabuk', latMin: 27.9, latMax: 28.7, lngMin: 36.1, lngMax: 37.0 },
          { city: 'Tayma', region: 'Tabuk', latMin: 27.4, latMax: 27.8, lngMin: 38.2, lngMax: 39.0 },
          { city: 'Hail', region: 'Hail', latMin: 27.1, latMax: 27.9, lngMin: 40.8, lngMax: 42.5 },
          { city: 'Jizan', region: 'Jizan', latMin: 16.8, latMax: 18.5, lngMin: 42.4, lngMax: 43.2 },
          { city: 'Northern Borders', region: 'Northern Borders', latMin: 30.5, latMax: 31.7, lngMin: 36.5, lngMax: 41.5 },
        ];
        for (const b of bounds) {
          if (lat >= b.latMin && lat <= b.latMax && lng >= b.lngMin && lng <= b.lngMax) {
            return { city: b.city, region: b.region };
          }
        }
        return { city: 'Other', region: 'Other' };
      }

      // Enrich stations with city/region
      markers.forEach(({ station }) => {
        const c = classifyStation(station.lat, station.lng);
        station.city = c.city;
        station.region = c.region;
      });

      // ── Populate Filter Dropdowns ──
      const regionSel = document.getElementById('filterRegion');
      const locationSel = document.getElementById('filterLocation');
      const fuelSel = document.getElementById('filterFuel');

      const allRegions = [...new Set(markers.map(m => m.station.region).filter(r => r !== 'Other'))].sort();
      allRegions.forEach(r => {
        const opt = document.createElement('option'); opt.value = r; opt.textContent = r; regionSel.appendChild(opt);
      });

      function populateLocations(regionFilter) {
        const current = locationSel.value;
        locationSel.innerHTML = '<option value="">All</option>';
        const cities = [...new Set(
          markers
            .map(m => m.station)
            .filter(s => !regionFilter || s.region === regionFilter)
            .map(s => s.city)
            .filter(c => c !== 'Other')
        )].sort();
        cities.forEach(c => {
          const opt = document.createElement('option'); opt.value = c; opt.textContent = c; locationSel.appendChild(opt);
        });
        if (cities.includes(current)) locationSel.value = current;
      }

      populateLocations('');
      regionSel.addEventListener('change', () => populateLocations(regionSel.value));

      // ── Filter Logic ──
      function applyFilters() {
        const region = regionSel.value;
        const location = locationSel.value;
        const fuel = fuelSel.value;

        let anyVisible = false;
        const bounds = new google.maps.LatLngBounds();

        markers.forEach(({ station, marker, status }) => {
          const matchRegion = !region || station.region === region;
          const matchLocation = !location || station.city === location;
          const matchFuel = !fuel || (status === 'active' && station.fuels && station.fuels.includes(fuel));
          const visible = matchRegion && matchLocation && matchFuel;
          marker.setVisible(visible);
          if (visible) { bounds.extend(marker.getPosition()); anyVisible = true; }
        });

        if (anyVisible) map.fitBounds(bounds, 60);
        document.getElementById('stationDetail').hidden = true;
      }

      document.getElementById('stationFilterSearch').addEventListener('click', applyFilters);

      function showDetailCard(s, status) {
        const card = document.getElementById('stationDetail');
        const nameEl = document.getElementById('detailName');
        const statusEl = document.getElementById('detailStatus');
        const brandEl = document.getElementById('detailBrand');
        const fuelsEl = document.getElementById('detailFuels');
        const dirEl = document.getElementById('detailDirections');
        nameEl.textContent = s.name;
        brandEl.hidden = false;
        if (status === 'active') {
          statusEl.className = 'station-detail-status active';
          statusEl.innerHTML = `&#9679; ${getText('coverage_status_active')}`;
          fuelsEl.innerHTML = s.fuels.map(f => `<span class="fuel-badge">${f}</span>`).join('');
          fuelsEl.hidden = false;
        } else {
          statusEl.className = 'station-detail-status coming-soon';
          statusEl.innerHTML = `&#9679; ${getText('coverage_status_coming_soon')}`;
          fuelsEl.innerHTML = '';
          fuelsEl.hidden = true;
        }
        dirEl.href = `https://www.google.com/maps/dir/?api=1&destination=${s.lat},${s.lng}`;
        dirEl.hidden = false;
        card.hidden = false;
        activeSelection = { station: s, status };
      }

      document.addEventListener('petromin:languagechange', () => {
        hqMarker.setTitle(getText('coverage_hq_title'));
        if (activeSelection) {
          showDetailCard(activeSelection.station, activeSelection.status);
        }
      });
    }
  </script>
  <script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCaYbo-LqKakwi04oMGh3ak4C-k7J67VQg&v=weekly&callback=initMap"
    async defer></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    (function () {
      const labels = ['Y15', 'Y16', 'Y17', 'Y18', 'Y19', 'Y20', 'Y21', 'Y22', 'Y23', 'Y24', 'Y25', 'Y26'];
      const data91 = [0.45, 0.65, 0.60, 0.85, 0.90, 0.90, 1.10, 1.05, 1.05, 1.10, 1.10, 2.18];
      const data95 = [0.60, 0.65, 0.65, 1.10, 1.15, 1.10, 1.20, 1.20, 1.20, 1.20, 1.20, 2.33];
      const dataDiesel = [0.25, 0.45, 0.45, 0.45, 0.45, 0.45, 0.50, 0.55, 0.65, 0.80, 1.45, 1.79];

      const glowPlugin = {
        id: 'glowLinesIndex',
        beforeDatasetDraw(chart, args) {
          const colors = ['#c41818', '#e87010', '#4a3535'];
          chart.ctx.save();
          chart.ctx.shadowColor = colors[args.index] || '#c41818';
          chart.ctx.shadowBlur = 14;
        },
        afterDatasetDraw(chart) { chart.ctx.restore(); }
      };

      const endLabelPlugin = {
        id: 'endLabelsIndex',
        afterDatasetsDraw(chart) {
          const ctx = chart.ctx;
          chart.data.datasets.forEach((ds, i) => {
            const meta = chart.getDatasetMeta(i);
            if (meta.hidden) return;
            const last = meta.data[meta.data.length - 1];
            if (!last) return;
            const colors = ['#c41818', '#e87010', '#4a3535'];
            ctx.save();
            ctx.font = 'bold 11px "Space Mono", monospace';
            ctx.fillStyle = colors[i] || '#1a1410';
            ctx.textAlign = 'left';
            ctx.shadowColor = colors[i];
            ctx.shadowBlur = 6;
            ctx.fillText(ds.data[ds.data.length - 1].toFixed(2), last.x + 8, last.y + 4);
            ctx.restore();
          });
        }
      };

      function initFuelChartIndex() {
        const canvas = document.getElementById('fuelCrisisChartIndex');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        const h = canvas.parentElement.clientHeight || 320;
        const grad91 = ctx.createLinearGradient(0, 0, 0, h);
        grad91.addColorStop(0, 'rgba(196,24,24,0.18)');
        grad91.addColorStop(1, 'rgba(196,24,24,0)');

        const grad95 = ctx.createLinearGradient(0, 0, 0, h);
        grad95.addColorStop(0, 'rgba(232,112,16,0.18)');
        grad95.addColorStop(1, 'rgba(232,112,16,0)');

        const gradD = ctx.createLinearGradient(0, 0, 0, h);
        gradD.addColorStop(0, 'rgba(74,53,53,0.14)');
        gradD.addColorStop(1, 'rgba(74,53,53,0)');

        new Chart(ctx, {
          type: 'line',
          plugins: [glowPlugin, endLabelPlugin],
          data: {
            labels,
            datasets: [
              { label: '91 Octane', data: data91, borderColor: '#c41818', backgroundColor: grad91, borderWidth: 2.5, pointRadius: 4, pointHoverRadius: 7, pointBackgroundColor: '#ffffff', pointBorderColor: '#c41818', pointBorderWidth: 2, tension: 0.4, fill: true },
              { label: '95 Octane', data: data95, borderColor: '#e87010', backgroundColor: grad95, borderWidth: 2.5, pointRadius: 4, pointHoverRadius: 7, pointBackgroundColor: '#ffffff', pointBorderColor: '#e87010', pointBorderWidth: 2, tension: 0.4, fill: true },
              { label: 'Diesel', data: dataDiesel, borderColor: '#4a3535', backgroundColor: gradD, borderWidth: 2.5, pointRadius: 4, pointHoverRadius: 7, pointBackgroundColor: '#ffffff', pointBorderColor: '#4a3535', pointBorderWidth: 2, tension: 0.4, fill: true }
            ]
          },
          options: {
            animation: { duration: 2000, easing: 'easeInOutQuart', x: { from: 0 } },
            responsive: true,
            maintainAspectRatio: true,
            layout: { padding: { right: 48, top: 16 } },
            interaction: { mode: 'index', intersect: false },
            plugins: {
              legend: {
                position: 'bottom',
                labels: { color: 'rgba(26,20,16,0.7)', font: { family: '"Space Mono", monospace', size: 12 }, usePointStyle: true, pointStyleWidth: 12, padding: 24, boxHeight: 6 }
              },
              tooltip: {
                backgroundColor: 'rgba(255,255,255,0.96)',
                borderColor: 'rgba(196,24,24,0.18)',
                borderWidth: 1,
                titleColor: 'rgba(26,20,16,0.9)',
                bodyColor: 'rgba(26,20,16,0.65)',
                titleFont: { family: '"Space Mono", monospace', size: 12 },
                bodyFont: { family: '"Space Mono", monospace', size: 12 },
                padding: 14,
                cornerRadius: 8,
                callbacks: { label: c => `  ${c.dataset.label}: 𞲰 ${c.parsed.y.toFixed(2)}` }
              }
            },
            scales: {
              x: { grid: { color: 'rgba(26,20,16,0.06)', drawTicks: false }, ticks: { color: 'rgba(26,20,16,0.45)', font: { family: '"Space Mono", monospace', size: 11 }, padding: 10 }, border: { color: 'rgba(26,20,16,0.1)' } },
              y: { display: true, grid: { color: 'rgba(26,20,16,0.06)', drawTicks: false }, ticks: { color: 'rgba(26,20,16,0.38)', font: { family: '"Space Mono", monospace', size: 10 }, padding: 12, callback: v => '𞲰 ' + v.toFixed(2) }, border: { color: 'rgba(26,20,16,0.1)', dash: [4, 4] } }
            }
          }
        });
      }

      const section = document.getElementById('fuel-crisis');
      if (section && 'IntersectionObserver' in window) {
        let started = false;
        new IntersectionObserver(entries => {
          if (entries[0].isIntersecting && !started) { started = true; initFuelChartIndex(); }
        }, { threshold: 0.2 }).observe(section);
      } else {
        initFuelChartIndex();
      }
    })();
  </script>
@endsection