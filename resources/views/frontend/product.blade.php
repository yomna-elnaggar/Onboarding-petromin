@extends('layouts.frontend')

@section('title', 'Product — Petromin Fuel Fleet Management')

@section('content')
  <!-- Page Hero -->
  <section class="product-page-hero section">
    <div class="container">
      <div class="product-hero-inner reveal">
        <h1 class="product-hero-title" data-i18n-html="product_hero_title">Powering Fuel<br>Retail Growth</h1>
        <div class="product-hero-divider"></div>
        <p class="product-hero-lead" data-i18n="product_hero_lead">Connecting fuel station networks to high-value fleet demand, with secure, cashless, and data-driven transactions.</p>
      </div>
    </div>
  </section>

  <main>
    <!-- Platform Cards Section -->
    <section id="platform-features" class="section platform-features-section">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="product_capabilities_eyebrow">Core Capabilities</span>
          <h2 data-i18n="product_capabilities_title">Built for control at every layer</h2>
        </div>
        <div class="pf-grid">

          <!-- Card 1: Full Visibility -->
          <article class="pf-card reveal">
            <canvas class="pf-canvas" data-card="visibility" role="img" aria-hidden="true"></canvas>
            <div class="pf-card-body">
              <div class="pf-icon-wrap">
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="24" cy="24" r="10" stroke="#c41818" stroke-width="2"/>
                  <path d="M4 24C4 24 10 10 24 10C38 10 44 24 44 24C44 24 38 38 24 38C10 38 4 24 4 24Z" stroke="#c41818" stroke-width="2"/>
                  <circle cx="24" cy="24" r="3" fill="#c41818"/>
                </svg>
              </div>
              <h3 data-i18n="about_card_1_title">Full Visibility</h3>
              <p data-i18n="about_card_1_text">See every fueling event, route exception, station interaction, and spend pattern from a single dashboard.</p>
              <div class="pf-stat"><span class="pf-stat-num">360°</span><span class="pf-stat-label">Fleet Coverage</span></div>
            </div>
            <div class="pf-glow pf-glow-red"></div>
          </article>

          <!-- Card 2: Fraud Prevention -->
          <article class="pf-card reveal">
            <canvas class="pf-canvas" data-card="fraud" role="img" aria-hidden="true"></canvas>
            <div class="pf-card-body">
              <div class="pf-icon-wrap">
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M24 4L6 12V24C6 33.9 14.1 43.3 24 46C33.9 43.3 42 33.9 42 24V12L24 4Z" stroke="#c41818" stroke-width="2"/>
                  <path d="M16 24L21 29L32 18" stroke="#c41818" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </div>
              <h3 data-i18n="about_card_2_title">Fraud Prevention</h3>
              <p data-i18n="about_card_2_text">Block unauthorized fueling with policy rules, verification layers, and live anomaly detection.</p>
              <div class="pf-stat"><span class="pf-stat-num">5</span><span class="pf-stat-label">Verification Layers</span></div>
            </div>
            <div class="pf-glow pf-glow-red"></div>
          </article>

          <!-- Card 3: Compliance Ready -->
          <article class="pf-card reveal">
            <canvas class="pf-canvas" data-card="compliance" role="img" aria-hidden="true"></canvas>
            <div class="pf-card-body">
              <div class="pf-icon-wrap">
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect x="8" y="6" width="32" height="36" rx="4" stroke="#c41818" stroke-width="2"/>
                  <path d="M16 18H32M16 24H32M16 30H24" stroke="#c41818" stroke-width="2" stroke-linecap="round"/>
                  <circle cx="36" cy="34" r="7" fill="#f0ece8" stroke="#c41818" stroke-width="2"/>
                  <path d="M33 34L35.5 36.5L39 32" stroke="#c41818" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </div>
              <h3 data-i18n="about_card_3_title">Compliance Ready</h3>
              <p data-i18n="about_card_3_text">Support VAT-compliant invoicing, reconciled reporting, and auditable workflows across operations.</p>
              <div class="pf-stat"><span class="pf-stat-num">100%</span><span class="pf-stat-label">KSA VAT Compliant</span></div>
            </div>
            <div class="pf-glow pf-glow-red"></div>
          </article>

        </div>
      </div>
    </section>

    <!-- Beyond Fuel Section -->
    <section id="services" class="section services-minimal">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="services_eyebrow">Beyond Fuel</span>
          <h2 data-i18n="services_title">A wider service ecosystem for fleet operations</h2>
        </div>
        <div class="services-row reveal">
          <div class="service-item">
            <span class="service-icon">
              <!-- Fuel pump -->
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M3 22V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M3 22h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M3 10h12" stroke="currentColor" stroke-width="1.8"/>
                <rect x="6" y="13" width="6" height="5" rx="1" fill="currentColor" opacity="0.2"/>
                <path d="M15 7l3.5 3.5V18a1.5 1.5 0 0 0 3 0v-7l-2-2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <div>
              <h3 data-i18n="service_1_title">Fuel Stations</h3>
              <p data-i18n="service_1_text">Connected fueling sites with centralized monitoring and cashless controls.</p>
            </div>
          </div>
          <div class="service-divider"></div>
          <div class="service-item">
            <span class="service-icon">
              <!-- Wrench / workshop -->
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94L6.62 19.38a2.12 2.12 0 0 1-3-3l5.92-5.92a6 6 0 0 1 7.94-7.94L14.7 6.3z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <div>
              <h3 data-i18n="service_2_title">Oil change & Workshops</h3>
              <p data-i18n="service_2_text">Approved maintenance spend and service requests through one controlled platform.</p>
            </div>
          </div>
          <div class="service-divider"></div>
          <div class="service-item">
            <span class="service-icon">
              <!-- Car wash -->
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M7 17H5a1 1 0 0 1-1-1v-3a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v3a1 1 0 0 1-1 1h-2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <circle cx="7.5" cy="17.5" r="2.5" stroke="currentColor" stroke-width="1.8"/>
                <circle cx="16.5" cy="17.5" r="2.5" stroke="currentColor" stroke-width="1.8"/>
                <path d="M7 8V5M12 9V5M17 8V5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
              </svg>
            </span>
            <div>
              <h3 data-i18n="service_3_title">Car Washes</h3>
              <p data-i18n="service_3_text">Vehicle cleaning services in policy-led, trackable spend workflows.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Challenge Section -->
    <section id="challenge" class="section crisis-section">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="challenge_eyebrow">The Challenge</span>
          <h2 data-i18n="challenge_title">Fuel cost is no longer a line item. It is a strategic crisis.</h2>
          <p data-i18n="challenge_text">Rising diesel costs, theft exposure, and uncontrolled operational leakage make fuel the most urgent cost center for fleet operators.</p>
        </div>
        <div class="crisis-grid">
          <article class="stepped-card stat reveal crisis-card">
            <h3><span class="counter" data-target="700">0</span>%</h3>
            <p data-i18n="challenge_stat_1">Diesel costs risen over 700%</p>
          </article>
          <article class="stepped-card stat reveal crisis-card">
            <h3>#<span class="counter" data-target="1">0</span></h3>
            <p data-i18n="challenge_stat_2">Fuel is the number one fleet operating cost</p>
          </article>
          <article class="stepped-card stat reveal crisis-card">
            <h3><span class="counter" data-target="30">0</span>%</h3>
            <p data-i18n="challenge_stat_3">Preventable waste</p>
          </article>
        </div>

        <!-- Fuel Price Chart -->
        <div class="fuel-chart-block reveal">
          <div class="fuel-chart-header">
            <h3 class="fuel-chart-title">Fuel Cost: A Strategic Crisis</h3>
            <p class="fuel-chart-desc">Diesel costs have risen over <strong>700% in a decade</strong> threatening every fleet operator's bottom line. Without real-time visibility and control, fuel spend becomes one of the largest unmanaged costs in any operation — driving leakage, fraud, and budget overruns that erode margins year after year.</p>
          </div>
          <div class="fuel-chart-wrap">
            <canvas id="fuelCrisisChartProduct" role="img" aria-label="Line chart showing fuel price increases for 91 Octane, 95 Octane, and Diesel from 2015 to 2026"></canvas>
          </div>
        </div>
      </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="section">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="pricing_eyebrow">Pricing</span>
          <h2 data-i18n="pricing_title">Fleet plans scaled to your vehicle count</h2>
          <p data-i18n="pricing_text">Switch between monthly and annual billing and review NFC chip pricing for operational rollout.</p>
        </div>

        <div class="pricing-toggle reveal">
          <span data-i18n="pricing_monthly">Monthly</span>
          <button id="pricingToggle" class="toggle" type="button" aria-label="Toggle pricing">
            <span class="toggle-knob"></span>
          </button>
          <span data-i18n="pricing_annual">Annual</span>
        </div>

        <div class="card-grid three pricing-grid">
          @foreach($prices as $index => $price)
          <article class="stepped-card pricing-card {{ ['pricing-bronze', 'pricing-silver', 'pricing-gold'][$index % 3] }} reveal">
            <p class="plan mono">{{ $price->title ?? '' }}</p>
            <h3 class="price" 
                data-monthly="{{ $price->counter ?? 0 }}" 
                data-annual="{{ ($price->counter ?? 0) * 10 }}" 
                data-monthly-en="{{ $price->counter ?? 0 }}" 
                data-annual-en="{{ ($price->counter ?? 0) * 10 }}" 
                data-monthly-ar="{{ $price->counter ?? 0 }} ر.س" 
                data-annual-ar="{{ ($price->counter ?? 0) * 10 }} ر.س">
                {{ $price->counter ?? 0 }}
            </h3>
            <p class="price-meta">{{ $price->description ?? '' }}</p>
            @if(!empty($price->link))
            <ul>
              @foreach(explode("\n", $price->link) as $feat)
              <li>{{ $feat }}</li>
              @endforeach
            </ul>
            @endif
          </article>
          @endforeach
        </div>
        <div class="pricing-cta-wrap reveal">
          <a href="#cta" class="button glow-cta" data-i18n="nav_book_demo">Book Demo →</a>
        </div>
      </div>
    </section>

    <!-- Trusted By Section -->
    <section id="trusted" class="section">
      <div class="container">
        <div class="section-heading reveal center">
          <span class="eyebrow mono accent-text" data-i18n="trusted_eyebrow">Trusted By</span>
          <h2 data-i18n="trusted_title">Trusted across fleets, vehicles, and stations</h2>
          <p data-i18n="trusted_text">Built to support large operating environments with measurable reach and partner confidence.</p>
        </div>
        <div class="trusted-logos reveal">
          <div class="logo-badge"><span class="logo-mono">PE</span><span class="logo-name">Petromin</span></div>
          <div class="logo-badge"><span class="logo-mono">AL</span><span class="logo-name">Aleph</span></div>
          <div class="logo-badge"><span class="logo-mono">LC</span><span class="logo-name">Logistics Co.</span></div>
          <div class="logo-badge"><span class="logo-mono">FO</span><span class="logo-name">Fleet Ops</span></div>
          <div class="logo-badge"><span class="logo-mono">EM</span><span class="logo-name">Enterprise Mobility</span></div>
        </div>
        <div class="stat-grid trusted-stats">
          <div class="stepped-card stat reveal"><h3><span class="counter" data-target="12000">0</span>+</h3><p data-i18n="trusted_stat_1">Vehicles on network</p></div>
          <div class="stepped-card stat reveal"><h3><span class="counter" data-target="350">0</span>+</h3><p data-i18n="trusted_stat_2">Connected stations</p></div>
          <div class="stepped-card stat reveal"><h3><span class="counter" data-target="99">0</span>%</h3><p data-i18n="trusted_stat_3">Transaction traceability</p></div>
          <div class="stepped-card stat reveal"><h3><span class="counter" data-target="24">0</span>/7</h3><p data-i18n="trusted_stat_4">Operational visibility</p></div>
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
            <h2 data-i18n="cta_title">See how Petromin can cut fuel waste and strengthen fleet control</h2>
            <p data-i18n="cta_text">Book a guided demo to see real-time visibility, fraud prevention, and smarter fuel management tailored to your operation.</p>
          </div>

          <form class="cta-form" id="ctaForm" novalidate aria-label="Request a demo">
            <div class="cta-form-grid">
              <div class="form-field">
                <label for="inputFirstName" class="sr-only">First Name</label>
                <input type="text" name="first_name" placeholder="First Name" id="inputFirstName" required autocomplete="given-name" aria-required="true" />
              </div>
              <div class="form-field">
                <label for="inputLastName" class="sr-only">Last Name</label>
                <input type="text" name="last_name" placeholder="Last Name" id="inputLastName" required autocomplete="family-name" aria-required="true" />
              </div>
              <div class="form-field">
                <label for="inputPhone" class="sr-only">Phone Number</label>
                <input type="tel" name="phone" placeholder="9665xxx" id="inputPhone" autocomplete="tel" />
              </div>
              <div class="form-field">
                <label for="inputEmail" class="sr-only">Email Address</label>
                <input type="email" name="email" placeholder="Email" id="inputEmail" required autocomplete="email" aria-required="true" />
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
              <textarea name="message" id="inputMessage" placeholder="Message" rows="5" aria-label="Message"></textarea>
            </div>
            <div class="cta-form-submit-row">
              <button type="submit" class="button cta-primary" id="ctaSubmit" data-i18n="cta_button">Book Demo →</button>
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
    .product-page-hero {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding-top: 80px;
      padding-bottom: 0;
      background: transparent !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
      border: none !important;
    }

    .product-page-hero > .container {
      display: flex;
      justify-content: center;
      align-items: center;
      flex: 1;
    }

    .product-hero-inner {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      max-width: 780px;
    }

    .product-hero-title {
      font-family: var(--font-heading);
      font-size: clamp(2.2rem, 4.5vw, 4.2rem);
      font-weight: 900;
      line-height: 1.04;
      letter-spacing: -0.5px;
      margin-bottom: 28px;
      text-align: center;
      background: linear-gradient(
        90deg,
        #1a1410 0%,
        #e87010 18%,
        #c41818 38%,
        #1a1410 50%,
        #c41818 62%,
        #e87010 82%,
        #1a1410 100%
      );
      background-size: 250% 100%;
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: titleColorShift 8s linear infinite;
      filter: drop-shadow(0 1px 0px rgba(0,0,0,0.1));
    }

    .product-hero-divider {
      width: 100%;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(196,24,24,0.4), transparent);
      margin-bottom: 28px;
    }

    .product-hero-lead {
      font-size: 1.05rem;
      color: #4a3535;
      line-height: 1.75;
      max-width: 520px;
      margin-inline: auto;
      text-align: center;
    }

    /* ── Platform Feature Cards ──────────────────────── */
    .pf-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      margin-top: 52px;
    }

    .pf-card {
      position: relative;
      background: #ffffff;
      border: var(--border-light);
      border-radius: var(--radius-lg);
      padding: 40px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
      box-shadow: var(--shadow-card);
      min-height: 420px;
    }

    .pf-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 48px rgba(196, 24, 24, 0.12);
      border-color: rgba(196, 24, 24, 0.25);
    }

    .pf-canvas {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      pointer-events: none;
      opacity: 0.4;
    }

    .pf-card-body {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .pf-icon-wrap {
      width: 52px;
      height: 52px;
      border-radius: 12px;
      background: rgba(196, 24, 24, 0.05);
      border: 1px solid rgba(196, 24, 24, 0.12);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 32px;
      padding: 12px;
    }

    .pf-icon-wrap svg {
      width: 100%;
      height: 100%;
      display: block;
    }

    .pf-card h3 {
      font-size: 1.4rem;
      font-weight: 800;
      margin-bottom: 16px;
      color: #1a1410;
    }

    .pf-card p {
      font-size: 1rem;
      color: #4a3535;
      line-height: 1.7;
      margin-bottom: 32px;
      flex: 1;
    }

    .pf-stat {
      margin-top: auto;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .pf-stat-num {
      font-family: var(--font-heading);
      font-size: 2.2rem;
      font-weight: 900;
      color: #1a1410;
      line-height: 1;
    }

    .pf-stat-label {
      font-family: var(--font-mono);
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: var(--accent-dark);
      opacity: 0.7;
    }

    @media (max-width: 768px) {
      .pf-grid { grid-template-columns: 1fr; }
      .pf-card { padding: 32px; min-height: auto; }
    }

    /* ── Beyond Fuel Services ───────────────────────── */
    .services-row {
      display: flex;
      align-items: flex-start;
      justify-content: center;
      gap: 40px;
      margin-top: 50px;
    }

    .service-item {
      display: flex;
      align-items: center;
      gap: 20px;
      flex: 1;
      max-width: 320px;
    }

    .service-icon {
      flex-shrink: 0;
      width: 48px;
      height: 48px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #c41818;
    }

    .service-icon svg {
      width: 100%;
      height: 100%;
      display: block;
    }

    .service-divider {
      width: 1px;
      height: 80px;
      background: rgba(196, 24, 24, 0.15);
      align-self: center;
    }

    .service-item h3 {
      font-size: 1.15rem;
      font-weight: 700;
      margin-bottom: 4px;
      color: #1a1410;
    }

    .service-item p {
      font-size: 0.9rem;
      color: rgba(26, 20, 16, 0.65);
      line-height: 1.5;
    }

    @media (max-width: 1024px) {
      .services-row {
        flex-direction: column;
        align-items: center;
        gap: 30px;
      }
      .service-divider {
        width: 100%;
        height: 1px;
      }
      .service-item {
        max-width: 480px;
        text-align: center;
        flex-direction: column;
      }
    }
  </style>
@endsection

@section('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    (function () {
      const labels     = ['Y15','Y16','Y17','Y18','Y19','Y20','Y21','Y22','Y23','Y24','Y25','Y26'];
      const data91     = [0.45, 0.65, 0.60, 0.85, 0.90, 0.90, 1.10, 1.05, 1.05, 1.10, 1.10, 2.18];
      const data95     = [0.60, 0.65, 0.65, 1.10, 1.15, 1.10, 1.20, 1.20, 1.20, 1.20, 1.20, 2.33];
      const dataDiesel = [0.25, 0.45, 0.45, 0.45, 0.45, 0.45, 0.50, 0.55, 0.65, 0.80, 1.45, 1.79];

      /* Glow plugin — adds canvas shadow per dataset */
      const glowPlugin = {
        id: 'glowLines',
        beforeDatasetDraw(chart, args) {
          const colors = ['#c41818','#e87010','#4a3535'];
          chart.ctx.save();
          chart.ctx.shadowColor = colors[args.index] || '#c41818';
          chart.ctx.shadowBlur  = 14;
        },
        afterDatasetDraw(chart) { chart.ctx.restore(); }
      };

      /* End-value labels plugin */
      const endLabelPlugin = {
        id: 'endLabels',
        afterDatasetsDraw(chart) {
          const ctx = chart.ctx;
          chart.data.datasets.forEach((ds, i) => {
            const meta = chart.getDatasetMeta(i);
            if (meta.hidden) return;
            const last = meta.data[meta.data.length - 1];
            if (!last) return;
            const colors = ['#c41818','#e87010','#4a3535'];
            ctx.save();
            ctx.font = 'bold 11px "Space Mono", monospace';
            ctx.fillStyle = colors[i] || '#1a1410';
            ctx.textAlign = 'left';
            ctx.shadowColor = colors[i];
            ctx.shadowBlur  = 6;
            ctx.fillText(ds.data[ds.data.length - 1].toFixed(2), last.x + 8, last.y + 4);
            ctx.restore();
          });
        }
      };

      function initFuelChartProduct() {
        const canvas = document.getElementById('fuelCrisisChartProduct');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        /* Gradient fills */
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
              {
                label: '91 Octane',
                data: data91,
                borderColor: '#c41818',
                backgroundColor: grad91,
                borderWidth: 2.5,
                pointRadius: 4,
                pointHoverRadius: 7,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#c41818',
                pointBorderWidth: 2,
                tension: 0.4,
                fill: true,
              },
              {
                label: '95 Octane',
                data: data95,
                borderColor: '#e87010',
                backgroundColor: grad95,
                borderWidth: 2.5,
                pointRadius: 4,
                pointHoverRadius: 7,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#e87010',
                pointBorderWidth: 2,
                tension: 0.4,
                fill: true,
              },
              {
                label: 'Diesel',
                data: dataDiesel,
                borderColor: '#4a3535',
                backgroundColor: gradD,
                borderWidth: 2.5,
                pointRadius: 4,
                pointHoverRadius: 7,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#4a3535',
                pointBorderWidth: 2,
                tension: 0.4,
                fill: true,
              }
            ]
          },
          options: {
            animation: {
              duration: 2000,
              easing: 'easeInOutQuart',
              x: { from: 0 }
            },
            responsive: true,
            maintainAspectRatio: true,
            layout: { padding: { right: 48, top: 16 } },
            interaction: { mode: 'index', intersect: false },
            plugins: {
              legend: {
                position: 'bottom',
                labels: {
                  color: '#1a1410',
                  font: { family: '"Space Mono", monospace', size: 12 },
                  usePointStyle: true,
                  pointStyleWidth: 12,
                  padding: 24,
                  boxHeight: 6,
                }
              },
              tooltip: {
                backgroundColor: 'rgba(255,255,255,0.96)',
                borderColor: 'rgba(196,24,24,0.18)',
                borderWidth: 1,
                titleColor: 'rgba(26,20,16,0.9)',
                bodyColor: '#1a1410',
                titleFont: { family: '"Space Mono", monospace', size: 12 },
                bodyFont: { family: '"Space Mono", monospace', size: 12 },
                padding: 14,
                cornerRadius: 8,
                callbacks: {
                  label: c => `  ${c.dataset.label}: 𞲰 ${c.parsed.y.toFixed(2)}`
                }
              }
            },
            scales: {
              x: {
                grid: { color: 'rgba(26,20,16,0.06)', drawTicks: false },
                ticks: {
                  color: '#1a1410',
                  font: { family: '"Space Mono", monospace', size: 11 },
                  padding: 10,
                },
                border: { color: 'rgba(26,20,16,0.1)' }
              },
              y: {
                display: true,
                grid: { color: 'rgba(26,20,16,0.06)', drawTicks: false },
                ticks: {
                  color: '#1a1410',
                  font: { family: '"Space Mono", monospace', size: 10 },
                  padding: 12,
                  callback: v => '𞲰 ' + v.toFixed(2)
                },
                border: { color: 'rgba(26,20,16,0.1)', dash: [4,4] }
              }
            }
          }
        });
      }

      const section = document.getElementById('challenge');
      if (section && 'IntersectionObserver' in window) {
        let started = false;
        new IntersectionObserver(entries => {
          if (entries[0].isIntersecting && !started) {
            started = true;
            initFuelChartProduct();
          }
        }, { threshold: 0.2 }).observe(section);
      } else {
        initFuelChartProduct();
      }
    })();
  </script>
  <script>
  // ── Platform Feature Card Animations ──────────────────
  document.querySelectorAll('.pf-canvas').forEach(canvas => {
    const type = canvas.dataset.card;
    const ctx  = canvas.getContext('2d');
    const isOrange = type === 'fraud';
    const C = isOrange ? 'rgba(232,112,16,' : 'rgba(196,24,24,';

    let W, H, pts, t = 0;

    function resize() {
      W = canvas.width  = canvas.offsetWidth;
      H = canvas.height = canvas.offsetHeight;
      init();
    }

    function init() {
      if (type === 'visibility') {
        // Radar sweep + dots
        pts = Array.from({ length: 18 }, () => ({
          angle: Math.random() * Math.PI * 2,
          dist:  0.15 + Math.random() * 0.38,
          size:  1 + Math.random() * 2,
          fade:  Math.random(),
        }));
      } else if (type === 'fraud') {
        // Pulsing shield rings
        pts = Array.from({ length: 3 }, (_, i) => ({ r: 0.12 + i * 0.1, phase: i * 0.6 }));
      } else {
        // Scrolling data lines
        pts = Array.from({ length: 8 }, (_, i) => ({
          y:     (i + 1) / 9,
          width: 0.3 + Math.random() * 0.5,
          speed: 0.0004 + Math.random() * 0.0003,
          offset: Math.random(),
        }));
      }
    }

    function draw() {
      ctx.clearRect(0, 0, W, H);
      t++;

      if (type === 'visibility') {
        const cx = W * 0.75, cy = H * 0.5, R = Math.min(W, H) * 0.42;
        // Concentric rings
        [0.33, 0.66, 1].forEach(f => {
          ctx.beginPath();
          ctx.arc(cx, cy, R * f, 0, Math.PI * 2);
          ctx.strokeStyle = C + '0.12)';
          ctx.lineWidth = 1;
          ctx.stroke();
        });
        // Sweep
        const sweep = (t * 0.012) % (Math.PI * 2);
        const grad = ctx.createConicalGradient ? null : null;
        ctx.save();
        ctx.translate(cx, cy);
        ctx.rotate(sweep);
        const sg = ctx.createLinearGradient(0, 0, R, 0);
        sg.addColorStop(0, C + '0.35)');
        sg.addColorStop(1, C + '0)');
        ctx.beginPath();
        ctx.moveTo(0, 0);
        ctx.arc(0, 0, R, -0.4, 0);
        ctx.closePath();
        ctx.fillStyle = sg;
        ctx.fill();
        ctx.restore();
        // Blip dots
        pts.forEach(p => {
          const ax = cx + Math.cos(p.angle) * R * p.dist;
          const ay = cy + Math.sin(p.angle) * R * p.dist;
          const angleDiff = ((sweep - p.angle) % (Math.PI * 2) + Math.PI * 2) % (Math.PI * 2);
          const brightness = Math.max(0, 1 - angleDiff / (Math.PI * 2));
          if (brightness > 0.01) {
            ctx.beginPath();
            ctx.arc(ax, ay, p.size, 0, Math.PI * 2);
            ctx.fillStyle = C + (brightness * 0.9) + ')';
            ctx.fill();
          }
        });

      } else if (type === 'fraud') {
        const cx = W * 0.78, cy = H * 0.5;
        const base = Math.min(W, H) * 0.42;
        pts.forEach(p => {
          const pulse = 0.4 + 0.6 * Math.abs(Math.sin(t * 0.025 + p.phase));
          ctx.beginPath();
          ctx.arc(cx, cy, base * p.r * (1 + 0.08 * Math.sin(t * 0.02 + p.phase)), 0, Math.PI * 2);
          ctx.strokeStyle = C + (pulse * 0.4) + ')';
          ctx.lineWidth = 1.5;
          ctx.stroke();
        });
        // Lock icon outline
        ctx.strokeStyle = C + '0.25)';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.roundRect(cx - 14, cy - 6, 28, 22, 4);
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(cx, cy - 6, 9, Math.PI, 0);
        ctx.stroke();

      } else {
        // Scrolling line bars
        pts.forEach((p, i) => {
          const progress = (p.offset + t * p.speed) % 1;
          const x = (progress - 0.1) * W;
          const y = H * p.y;
          const w = W * p.width;
          const g = ctx.createLinearGradient(x, 0, x + w, 0);
          g.addColorStop(0,   C + '0)');
          g.addColorStop(0.3, C + '0.3)');
          g.addColorStop(0.7, C + '0.3)');
          g.addColorStop(1,   C + '0)');
          ctx.fillStyle = g;
          ctx.fillRect(x, y - 1, w, 1.5);
          // Bright leading edge
          ctx.beginPath();
          ctx.arc(x + w * 0.7, y, 2, 0, Math.PI * 2);
          ctx.fillStyle = C + '0.7)';
          ctx.fill();
        });
      }

      requestAnimationFrame(draw);
    }

    const ro = new ResizeObserver(resize);
    ro.observe(canvas.parentElement);
    resize();
    draw();
  });
  </script>
@endsection
