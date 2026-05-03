@extends('layouts.frontend')

@section('title', 'Business Verticals — Petromin')

@section('content')
  <main>

    <!-- ── Page Hero ──────────────────────────────────── -->
    <section class="page-hero">
      <div class="page-hero-bg"></div>
      <div class="page-hero-grid"></div>
      <div class="container page-hero-content">
        <div class="page-hero-inner">
          <span class="eyebrow mono" data-i18n="verticals_hero_eyebrow">What We Do</span>
          <h1 data-i18n-html="verticals_hero_title">Our <span>Business</span><br>Verticals</h1>
          <p class="lead" data-i18n="verticals_hero_text">Petromin stands as a highly advanced provider of automotive services across the Middle East, Central and Southeast Asia. Its expansive reach spans 40 countries, supported by state-of-the-art facilities and a dedicated workforce. With an extensive portfolio of 8 business verticals, we are devoted to streamlining your automotive journey from buying a vehicle, maintaining it, selling it and finally upgrading it to future-proof your rides.</p>
        </div>
      </div>
    </section>

    <!-- ── Verticals Grid ──────────────────────────────── -->
    <section class="section">
      <div class="container">

        <!-- Fuel & Energy -->
        <!-- ── 8 Official Verticals ─────────────────────── -->
        <div class="verticals-grid">

          <!-- 1. National Motor Company -->
          <article class="vertical-card featured reveal" data-category="automotive">
            <div class="vertical-card-body">
              <div class="featured-left">
                <div class="vertical-card-icon">🚗</div>
                <div class="vertical-card-category" data-i18n="vertical_nmc_category">Automotive</div>
                <h3>National Motor Company (NMC)</h3>
                <p data-i18n="vertical_nmc_text">National Motor Company, a Petromin subsidiary, leads Petromin's automotive vertical, managing a diverse portfolio of global brands across Saudi Arabia — including Stellantis marques (Jeep, Dodge, RAM, Chrysler, Fiat, Alfa Romeo, Abarth, Fiat Professional, and Mopar), as well as Foton and Nissan. Through an extensive network of showrooms, service centers, and parts facilities, NMC ensures a premium ownership experience supported by reliable aftersales care.</p>
                <div class="vertical-card-tags">
                  <span class="vertical-tag">Nissan</span>
                  <span class="vertical-tag">Stellantis</span>
                  <span class="vertical-tag">Foton</span>
                  <span class="vertical-tag">Jeep</span>
                  <span class="vertical-tag">Dodge</span>
                  <span class="vertical-tag">RAM</span>
                </div>
                <div class="vertical-links">
                  <a href="#" class="vertical-link" data-i18n="vertical_nmc_link_1">Visit Nissan Website ↗</a>
                  <a href="#" class="vertical-link" data-i18n="vertical_nmc_link_2">Visit Stellantis Website ↗</a>
                  <a href="#" class="vertical-link" data-i18n="vertical_nmc_link_3">Visit Foton Website ↗</a>
                </div>
              </div>
              <div class="featured-right">
                <div class="featured-stat">
                  <div class="featured-stat-num">9+</div>
                  <div class="featured-stat-label" data-i18n="vertical_nmc_stat_1">Global Stellantis brands under one roof</div>
                </div>
                <div class="featured-stat">
                  <div class="featured-stat-num">KSA</div>
                  <div class="featured-stat-label" data-i18n="vertical_nmc_stat_2">Nationwide showroom & service network</div>
                </div>
                <div class="featured-stat">
                  <div class="featured-stat-num">2016</div>
                  <div class="featured-stat-label" data-i18n="vertical_nmc_stat_3">Nissan partnership established</div>
                </div>
              </div>
            </div>
          </article>

          <!-- 2. NTSC -->
          <article class="vertical-card reveal" data-category="transport">
            <div class="vertical-card-body">
              <div class="vertical-card-icon">🚌</div>
              <div class="vertical-card-category" data-i18n="vertical_ntsc_category">Transportation</div>
              <h3>National Transportation Solutions Company (NTSC)</h3>
              <p data-i18n="vertical_ntsc_text">NTSC delivers integrated mobility and fleet management solutions across Saudi Arabia. It serves corporate, government, and individual clients with intelligent transport systems, leasing, and logistics services. NTSC's focus on digital platforms and sustainable operations aligns with Saudi Vision 2030.</p>
              <div class="vertical-card-tags">
                <span class="vertical-tag">Vision 2030</span>
                <span class="vertical-tag">Fleet</span>
                <span class="vertical-tag">Logistics</span>
                <span class="vertical-tag">BRT Makkah</span>
              </div>
              <div class="vertical-links">
                <a href="#" class="vertical-link" data-i18n="vertical_ntsc_link_1">Visit NTSC Website ↗</a>
              </div>
            </div>
          </article>

          <!-- 3. National Fuel Company -->
          <article class="vertical-card reveal" data-category="fuel">
            <div class="vertical-card-body">
              <div class="vertical-card-icon">⛽</div>
              <div class="vertical-card-category" data-i18n="vertical_nfc_category">Fuel &amp; Energy</div>
              <h3>National Fuel Company (NFC)</h3>
              <p data-i18n="vertical_nfc_text">NFC operates a rapidly expanding network of service centers across Saudi Arabia and Egypt. Designed as one-stop mobility destinations, these centers offer premium fuels, lubricants, convenience retail, food &amp; beverage, carwash, EV charging, and advanced mobility solutions aligned with Saudi Vision 2030.</p>
              <div class="vertical-card-tags">
                <span class="vertical-tag">82+ KSA Stations</span>
                <span class="vertical-tag">100+ Egypt</span>
                <span class="vertical-tag">EV Charging</span>
                <span class="vertical-tag">Vision 2030</span>
              </div>
            </div>
          </article>

          <!-- 4. Petrolube -->
          <article class="vertical-card reveal" data-category="lubricants">
            <div class="vertical-card-body">
              <div class="vertical-card-icon">🛢</div>
              <div class="vertical-card-category" data-i18n="vertical_petrolube_category">Lubricants</div>
              <h3>Petrolube</h3>
              <p data-i18n="vertical_petrolube_text">Petrolube is an undisputed leader of lubricant companies in the Kingdom of Saudi Arabia. With industrial expertise of 60 years, we formulate premium lubricants and oils for industrial and commercial markets. Our products ensure ultimate engine protection and are high-performance through every ride, every day.</p>
              <div class="vertical-card-tags">
                <span class="vertical-tag">60 Years</span>
                <span class="vertical-tag">Premium Lubricants</span>
                <span class="vertical-tag">Industrial</span>
                <span class="vertical-tag">Commercial</span>
              </div>
              <div class="vertical-links">
                <a href="#" class="vertical-link" data-i18n="vertical_petrolube_link_1">Read More ↗</a>
              </div>
            </div>
          </article>

          <!-- 5. NCMC — featured -->
          <article class="vertical-card featured reveal" data-category="services">
            <div class="vertical-card-body">
              <div class="featured-left">
                <div class="vertical-card-icon">🔧</div>
                <div class="vertical-card-category" data-i18n="vertical_ncmc_category">Car Maintenance</div>
                <h3>National Car Maintenance Company (NCMC)</h3>
                <p data-i18n="vertical_ncmc_text">NCMC operates Saudi Arabia's largest automotive service network, with a growing international presence across the UAE, Egypt, India, Pakistan, and Malaysia. Its flagship brand, Petromin Express, runs more than 700 quick-service centers offering oil changes, tire, battery, and AC maintenance. Petromin AutoCare extends this with full mechanical, electrical, and diagnostic solutions, while Tristar and Body &amp; Paint offer specialized repair services.</p>
                <div class="vertical-card-tags">
                  <span class="vertical-tag">Petromin Express</span>
                  <span class="vertical-tag">AutoCare</span>
                  <span class="vertical-tag">Body &amp; Paint</span>
                  <span class="vertical-tag">Tristar</span>
                  <span class="vertical-tag">PetrominIT!</span>
                </div>
                <div class="vertical-links">
                  <a href="#" class="vertical-link" data-i18n="vertical_ncmc_link_1">Visit NCMC Website ↗</a>
                  <a href="#" class="vertical-link" data-i18n="vertical_ncmc_link_2">Visit Petromin Express ↗</a>
                  <a href="#" class="vertical-link" data-i18n="vertical_ncmc_link_3">Visit Petromin Auto Care ↗</a>
                </div>
              </div>
              <div class="featured-right">
                <div class="featured-stat">
                  <div class="featured-stat-num">700+</div>
                  <div class="featured-stat-label" data-i18n="vertical_ncmc_stat_1">Quick-service centers worldwide</div>
                </div>
                <div class="featured-stat">
                  <div class="featured-stat-num">6</div>
                  <div class="featured-stat-label" data-i18n="vertical_ncmc_stat_2">Countries — KSA, UAE, Egypt, India, Pakistan, Malaysia</div>
                </div>
                <div class="featured-stat">
                  <div class="featured-stat-num">Millions</div>
                  <div class="featured-stat-label" data-i18n="vertical_ncmc_stat_3">Customers served annually</div>
                </div>
              </div>
            </div>
          </article>

          <!-- 6. NATC -->
          <article class="vertical-card reveal" data-category="trust">
            <div class="vertical-card-body">
              <div class="vertical-card-icon">🛡</div>
              <div class="vertical-card-category" data-i18n="vertical_natc_category">Auto Trust</div>
              <h3>National Auto Trust Company (NATC)</h3>
              <p data-i18n="vertical_natc_text">NATC is redefining Saudi Arabia's automotive market through seamless digital platforms. Its ecosystem includes GoGo Motor (digital marketplace for new and used vehicles), GoGo ProShield (warranty &amp; protection), and FinPal (fully digital automotive financing). By leveraging advanced technology, NATC empowers individuals and businesses with solutions that simplify vehicle ownership.</p>
              <div class="vertical-card-tags">
                <span class="vertical-tag">GoGo Motor</span>
                <span class="vertical-tag">GoGo ProShield</span>
                <span class="vertical-tag">FinPal</span>
                <span class="vertical-tag">Digital</span>
              </div>
              <div class="vertical-links">
                <a href="#" class="vertical-link" data-i18n="vertical_natc_link_1">Visit GoGo Motor ↗</a>
                <a href="#" class="vertical-link" data-i18n="vertical_natc_link_2">Visit FinPal ↗</a>
              </div>
            </div>
          </article>

          <!-- 7. Electromin — featured -->
          <article class="vertical-card featured ev-card reveal" data-category="ev">
            <div class="vertical-card-body">
              <div class="featured-left">
                <div class="vertical-card-icon">⚡</div>
                <div class="vertical-card-category" data-i18n="vertical_electromin_category">Electric Vehicles</div>
                <h3>Electromin</h3>
                <p data-i18n="vertical_electromin_text">Electromin, a Petromin subsidiary, is Saudi Arabia's leading provider of electric mobility and charging infrastructure. It operates the Kingdom's largest EV charging network, offering fast and ultra-fast charging across highways, cities, and retail destinations. Electromin is the exclusive distributor of Volvo electric vehicles in Saudi Arabia and the global official sponsor of Nissan Formula E — underscoring its commitment to innovation and sustainable motorsport in support of Saudi Vision 2030.</p>
                <div class="vertical-card-tags">
                  <span class="vertical-tag">KSA's Largest EV Network</span>
                  <span class="vertical-tag">Volvo EV</span>
                  <span class="vertical-tag">Formula E Sponsor</span>
                  <span class="vertical-tag">Ultra-Fast DC</span>
                </div>
                <div class="vertical-links">
                  <a href="#" class="vertical-link ev-link" data-i18n="vertical_electromin_link_1">Visit Electromin Website ↗</a>
                  <a href="#" class="vertical-link ev-link" data-i18n="vertical_electromin_link_2">Visit Volvo Website ↗</a>
                </div>
              </div>
              <div class="featured-right">
                <div class="featured-stat">
                  <div class="featured-stat-num">100+</div>
                  <div class="featured-stat-label" data-i18n="vertical_electromin_stat_1">EV charging stations across KSA</div>
                </div>
                <div class="featured-stat">
                  <div class="featured-stat-num">4-Year</div>
                  <div class="featured-stat-label" data-i18n="vertical_electromin_stat_2">Global Nissan Formula E sponsorship</div>
                </div>
                <div class="featured-stat">
                  <div class="featured-stat-num">2020</div>
                  <div class="featured-stat-label" data-i18n="vertical_electromin_stat_3">KSA's first EV solutions company</div>
                </div>
              </div>
            </div>
          </article>

        </div><!-- /verticals grid -->

      </div>
    </section>


  </main>
@endsection

@section('styles')
  <style>

    /* ── Page Hero ───────────────────────────────────── */
    .page-hero {
      min-height: 52vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      padding-top: 80px;
      padding-bottom: 0;
    }

    .page-hero-bg {
      position: absolute;
      inset: 0;
      background: transparent;
      z-index: 0;
    }

    .page-hero-grid {
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, rgba(232, 52, 28, 0.13) 1px, transparent 1px);
      background-size: 40px 40px;
      mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.3) 40%, transparent 100%);
      -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.3) 40%, transparent 100%);
      z-index: 0;
    }

    .page-hero-content {
      position: relative;
      z-index: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding-block: clamp(40px, 6vw, 80px);
    }

    .page-hero-inner {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      max-width: 780px;
    }

    .page-hero-inner .eyebrow { margin-bottom: 16px; display: block; }

    .page-hero h1 {
      font-family: 'Tajawal', sans-serif;
      font-size: clamp(2.2rem, 4.5vw, 4.2rem);
      font-weight: 900;
      line-height: 1.04;
      letter-spacing: -0.5px;
      margin-bottom: 20px;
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

    .page-hero h1 span {
      background: inherit;
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .page-hero .lead {
      font-size: 1.1rem;
      color: #4a3535;
      max-width: 600px;
      margin-inline: auto;
      line-height: 1.75;
    }

    .page-hero .eyebrow {
      color: var(--accent-cyan);
      display: block;
    }

    /* ── Vertical cards ───────────────────────────────── */
    .verticals-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      margin-top: 60px;
    }

    .vertical-card {
      background: var(--bg-surface);
      border: var(--border-premium);
      border-radius: var(--radius-lg);
      overflow: hidden;
      backdrop-filter: blur(20px);
      box-shadow: var(--shadow-premium);
      transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
      display: flex;
      flex-direction: column;
      position: relative;
    }

    .vertical-card:hover {
      transform: translateY(-8px);
      border-color: rgba(232, 52, 28, 0.4);
      box-shadow: 0 30px 70px rgba(0,0,0,0.5), 0 0 0 1px rgba(232,52,28,0.08);
    }

    /* Top accent bar */
    .vertical-card::after {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      background: var(--accent-gradient);
      opacity: 0;
      transition: opacity 0.35s ease;
    }

    .vertical-card:hover::after { opacity: 1; }

    .vertical-card-icon {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      background: rgba(232, 52, 28, 0.08);
      border: 1px solid rgba(232, 52, 28, 0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
      margin-bottom: 20px;
      flex-shrink: 0;
      transition: background 0.3s, border-color 0.3s;
    }

    .vertical-card:hover .vertical-card-icon {
      background: rgba(232, 52, 28, 0.14);
      border-color: rgba(232, 52, 28, 0.35);
    }

    .vertical-card-body {
      padding: 32px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .vertical-card-category {
      font-family: 'Space Mono', monospace;
      font-size: 0.65rem;
      color: var(--accent-purple);
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-bottom: 10px;
      font-weight: 700;
    }

    .vertical-card h3 {
      font-family: 'Outfit', sans-serif;
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--text-main);
      margin-bottom: 12px;
      line-height: 1.3;
    }

    .vertical-card p {
      font-size: 0.88rem;
      color: var(--text-muted);
      line-height: 1.7;
      flex: 1;
      margin-bottom: 24px;
    }

    .vertical-card-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 7px;
      margin-top: auto;
    }

    .vertical-tag {
      padding: 4px 12px;
      border-radius: 99px;
      background: rgba(232, 52, 28, 0.06);
      border: 1px solid rgba(232, 52, 28, 0.15);
      font-size: 0.68rem;
      font-family: 'Space Mono', monospace;
      color: var(--accent-cyan);
      letter-spacing: 0.5px;
    }

    /* Featured (wide) card */
    .vertical-card.featured {
      grid-column: span 2;
      background: linear-gradient(135deg, rgba(232,52,28,0.09), rgba(245,166,35,0.06));
      border-color: rgba(232, 52, 28, 0.28);
    }

    .vertical-card.featured .vertical-card-body {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
      align-items: center;
    }

    .featured-left { display: flex; flex-direction: column; }
    .featured-right { display: flex; flex-direction: column; gap: 14px; }

    .featured-stat {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 14px 16px;
      background: rgba(232, 52, 28, 0.05);
      border: 1px solid rgba(232, 52, 28, 0.12);
      border-radius: var(--radius-md);
    }

    .featured-stat-num {
      font-family: 'Outfit', sans-serif;
      font-size: 1.5rem;
      font-weight: 900;
      background: var(--accent-gradient);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      white-space: nowrap;
      line-height: 1;
    }

    .featured-stat-label {
      font-size: 0.78rem;
      color: var(--text-muted);
      line-height: 1.4;
    }

    /* EV card special glow */
    .vertical-card.ev-card {
      border-color: rgba(245, 166, 35, 0.25);
    }

    .vertical-card.ev-card::after {
      background: linear-gradient(90deg, #f5a623, #ffcc44);
    }

    .vertical-card.ev-card .vertical-card-icon {
      background: rgba(245, 166, 35, 0.08);
      border-color: rgba(245, 166, 35, 0.25);
    }

    .vertical-card.ev-card:hover {
      border-color: rgba(245, 166, 35, 0.45);
    }

    /* ── Section separator label ─────────────────────── */
    .section-sep {
      display: flex;
      align-items: center;
      gap: 20px;
      margin: 72px 0 0;
    }

    .section-sep-line {
      flex: 1;
      height: 1px;
      background: linear-gradient(90deg, rgba(232,52,28,0.3), transparent);
    }

    .section-sep-line.right {
      background: linear-gradient(270deg, rgba(232,52,28,0.3), transparent);
    }

    .section-sep-label {
      font-family: 'Space Mono', monospace;
      font-size: 0.68rem;
      color: var(--accent-cyan);
      letter-spacing: 4px;
      text-transform: uppercase;
      white-space: nowrap;
    }

    /* ── Vertical website links ──────────────────────── */
    .vertical-links {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 20px;
    }

    .vertical-link {
      display: inline-flex;
      align-items: center;
      padding: 7px 14px;
      border-radius: 99px;
      border: 1px solid rgba(232, 52, 28, 0.25);
      background: rgba(232, 52, 28, 0.05);
      color: var(--accent-cyan);
      font-family: 'Space Mono', monospace;
      font-size: 0.68rem;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-decoration: none;
      transition: background 0.25s, border-color 0.25s, color 0.25s;
      white-space: nowrap;
    }

    .vertical-link:hover {
      background: rgba(232, 52, 28, 0.12);
      border-color: rgba(232, 52, 28, 0.5);
      color: #fff;
    }

    .vertical-link.ev-link {
      border-color: rgba(245, 166, 35, 0.25);
      background: rgba(245, 166, 35, 0.05);
      color: var(--accent-purple);
    }

    .vertical-link.ev-link:hover {
      background: rgba(245, 166, 35, 0.12);
      border-color: rgba(245, 166, 35, 0.5);
      color: #fff;
    }

    /* ── Make all sections show canvas background ────── */
    .section {
      background: transparent !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
      border: none !important;
    }

    /* Vertical cards — glassmorphic */
    .vertical-card {
      background: rgba(255,255,255,0.08) !important;
      border: 1px solid rgba(196,24,24,0.18) !important;
    }
    .vertical-card.featured {
      background: rgba(196,24,24,0.07) !important;
      border-color: rgba(196,24,24,0.25) !important;
    }
    .vertical-card.ev-card {
      border-color: rgba(232,112,16,0.22) !important;
    }
    .vertical-card.ev-card.featured {
      background: rgba(232,112,16,0.06) !important;
    }

    /* Featured stat boxes inside cards */
    .featured-stat {
      background: rgba(255,255,255,0.06) !important;
      border: 1px solid rgba(196,24,24,0.12) !important;
    }
  </style>
@endsection
