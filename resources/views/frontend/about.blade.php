@extends('layouts.frontend')

@section('title', 'About Us — Petromin Fuel Fleet Management')

@section('content')
  <main>

    <!-- ── Page Hero ──────────────────────────────────── -->
    <section class="about-hero">
      <div class="about-hero-bg"></div>
      <div class="about-hero-grid"></div>
      <div class="container about-hero-content">
        <div class="about-hero-inner">
          <span class="eyebrow mono" data-i18n="aboutpage_hero_eyebrow">Our Story</span>
          <h1 data-i18n-html="aboutpage_hero_title">{{ $settings->about_title ?? 'Driving Mobility Across the Region' }}</h1>
          <p class="lead" data-i18n="aboutpage_hero_text">{{ $settings->about_description ?? "From a 1968 Royal Decree joint venture to one of the region's leading mobility solutions providers — Petromin's story is one of heritage, innovation, and ambition." }}</p>
        </div>
      </div>
    </section>

    <!-- ── Company Profile ───────────────────────────── -->
    <section class="section company-profile-section">
      <div class="container">
        <div class="section-heading center reveal">
          <span class="eyebrow mono accent-text" data-i18n="company_profile_eyebrow">Company Profile</span>
          <h2 data-i18n="company_profile_title">A Legacy of Mobility at Scale</h2>
        </div>

        <div class="profile-stats-grid reveal">
          <div class="profile-stat-card">
            <div class="profile-stat-num">+4 Million</div>
            <div class="profile-stat-label" data-i18n="company_profile_stat_1">Cars Serviced</div>
          </div>
          <div class="profile-stat-card">
            <div class="profile-stat-num">+3 Million</div>
            <div class="profile-stat-label" data-i18n="company_profile_stat_2">Happy Customers</div>
          </div>
          <div class="profile-stat-card highlight">
            <div class="profile-stat-num">5th Largest</div>
            <div class="profile-stat-label" data-i18n="company_profile_stat_3">Service / Original Equipment Network</div>
          </div>
          <div class="profile-stat-card">
            <div class="profile-stat-num">+700</div>
            <div class="profile-stat-label" data-i18n="company_profile_stat_4">Touch Points</div>
          </div>
          <div class="profile-stat-card">
            <div class="profile-stat-num">+4,000</div>
            <div class="profile-stat-label" data-i18n="company_profile_stat_5">Certified Technicians</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ── Heritage + Timeline ────────────────────────── -->
    <section class="section" id="heritage">
      <div class="container">
        <div class="heritage-layout">

          <!-- Sticky left: Heritage intro -->
          <div class="heritage-sticky">
            <span class="eyebrow mono accent-text" data-i18n="heritage_eyebrow">Our Heritage</span>
            <h2 data-i18n="heritage_title">Over 55 Years of Mobility Leadership</h2>
            <p data-i18n="heritage_text_1">Situated in the heart of Jeddah, Petromin was first established as Petrolube, in 1968, through a Royal Decree as a joint venture between Saudi Aramco and Exxon Mobil.</p>
            <p data-i18n="heritage_text_2">Al-Dabbagh Group acquired Petromin, a respected family conglomerate in the region. Petromin became one of the leading mobility solutions providers in the region.</p>
            <p data-i18n="heritage_text_3">Today, our diverse team brings its united passion for technology, innovation and quality to achieve one goal – mobility for all. One of the notable milestones during this period was the expansion of Petromin's operations to the United Arab Emirates (UAE), Morocco, and Pakistan.</p>
            <div class="heritage-badge">
              <span class="heritage-badge-dot"></span>
              <span data-i18n="heritage_badge">Est. 1968 — Jeddah, Saudi Arabia</span>
            </div>
          </div>

          <!-- Right: Timeline -->
          <div class="timeline" id="timeline">

            <div class="timeline-item">
              <div class="timeline-year">1968</div>
              <div class="timeline-card">
                <div class="timeline-photo-wrap" data-year="1968">
                  <img class="timeline-photo" src="{{ asset('assets/About us journey/1968.jpg') }}" alt="Petromin 1968" loading="lazy" />
                  <div class="timeline-photo-overlay"><div class="timeline-photo-overlay-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg></div></div>
                  <span class="timeline-photo-year-badge">1968</span>
                </div>
                <p data-i18n="about_timeline_1968">Saudi Aramco joins hands with Exxon Mobil through a Royal Decree, laying the foundation for what would become Petromin.</p>
              </div>
            </div>

            <div class="timeline-item">
              <div class="timeline-year">1969</div>
              <div class="timeline-card">
                <div class="timeline-photo-wrap" data-year="1969">
                  <img class="timeline-photo" src="{{ asset('assets/About us journey/1969.jpg') }}" alt="Petromin 1969" loading="lazy" />
                  <div class="timeline-photo-overlay"><div class="timeline-photo-overlay-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg></div></div>
                  <span class="timeline-photo-year-badge">1969</span>
                </div>
                <p data-i18n="about_timeline_1969">Petrolube comes into being — marking the official launch of the company's operations.</p>
              </div>
            </div>

            <div class="timeline-item">
              <div class="timeline-year">1992</div>
              <div class="timeline-card">
                <div class="timeline-photo-wrap" data-year="1992">
                  <img class="timeline-photo" src="{{ asset('assets/About us journey/1992.jpg') }}" alt="Petromin 1992" loading="lazy" />
                  <div class="timeline-photo-overlay"><div class="timeline-photo-overlay-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg></div></div>
                  <span class="timeline-photo-year-badge">1992</span>
                </div>
                <p data-i18n="about_timeline_1992">Petrolube expands its footprint into Egypt, beginning its journey as a regional mobility leader.</p>
              </div>
            </div>

            <div class="timeline-item">
              <div class="timeline-year">2007</div>
              <div class="timeline-card">
                <div class="timeline-photo-wrap" data-year="2007">
                  <img class="timeline-photo" src="{{ asset('assets/About us journey/2007.jpg') }}" alt="Petromin 2007" loading="lazy" />
                  <div class="timeline-photo-overlay"><div class="timeline-photo-overlay-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg></div></div>
                  <span class="timeline-photo-year-badge">2007</span>
                </div>
                <p data-i18n="about_timeline_2007">Al-Dabbagh Group (ADG) joins forces with Gulf Oil to acquire Petrolube.</p>
              </div>
            </div>

            <div class="timeline-item">
              <div class="timeline-year">2012</div>
              <div class="timeline-card">
                <div class="timeline-photo-wrap" data-year="2012">
                  <img class="timeline-photo" src="{{ asset('assets/About us journey/2012.jpg') }}" alt="Petromin 2012" loading="lazy" />
                  <div class="timeline-photo-overlay"><div class="timeline-photo-overlay-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg></div></div>
                  <span class="timeline-photo-year-badge">2012</span>
                </div>
                <p data-i18n="about_timeline_2012">Launches its first Fuel Station in Saudi Arabia.</p>
              </div>
            </div>

            <div class="timeline-item">
              <div class="timeline-year">2013</div>
              <div class="timeline-card">
                <div class="timeline-photo-wrap" data-year="2013">
                  <img class="timeline-photo" src="{{ asset('assets/About us journey/2013.jpg') }}" alt="Petromin 2013" loading="lazy" />
                  <div class="timeline-photo-overlay"><div class="timeline-photo-overlay-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg></div></div>
                  <span class="timeline-photo-year-badge">2013</span>
                </div>
                <ul>
                  <li data-i18n="about_timeline_2013_1">Al-Dabbagh Group fully acquires Petrolube</li>
                  <li data-i18n="about_timeline_2013_2">Inaugurates first Petromin Express in KSA as 'Gulf Express'</li>
                </ul>
              </div>
            </div>

            <div class="timeline-item">
              <div class="timeline-year">2015</div>
              <div class="timeline-card">
                <div class="timeline-photo-wrap" data-year="2015">
                  <img class="timeline-photo" src="{{ asset('assets/About us journey/2015.jpg') }}" alt="Petromin 2015" loading="lazy" />
                  <div class="timeline-photo-overlay"><div class="timeline-photo-overlay-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg></div></div>
                  <span class="timeline-photo-year-badge">2015</span>
                </div>
                <p data-i18n="about_timeline_2015">Expands Petromin Express' footprint to Egypt.</p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>
  </main>
@endsection

@section('styles')
  <style>
    /* ── About Page Specific Styles ─────────────────────── */

    /* Page hero */
    .about-hero {
      min-height: 52vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      padding-top: 80px;
      padding-bottom: 0;
    }

    .about-hero-bg {
      position: absolute;
      inset: 0;
      background: transparent;
      z-index: 0;
    }

    /* Animated grid */
    .about-hero-grid {
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, rgba(232, 52, 28, 0.14) 1px, transparent 1px);
      background-size: 40px 40px;
      mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.35) 40%, transparent 100%);
      -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.35) 40%, transparent 100%);
      z-index: 0;
    }

    .about-hero-content {
      position: relative;
      z-index: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding-block: clamp(40px, 6vw, 80px);
    }

    .about-hero-inner {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      max-width: 780px;
    }

    .about-hero-inner .eyebrow { margin-bottom: 16px; }

    .about-hero h1 {
      font-family: var(--font-heading);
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

    .about-hero h1 span {
      background: inherit;
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .about-hero .lead {
      font-size: 1.1rem;
      color: #4a3535;
      max-width: 600px;
      margin-inline: auto;
      line-height: 1.75;
    }

    .about-hero .eyebrow {
      color: var(--accent-cyan);
      display: block;
    }

    /* ── Stats strip ──────────────────────────────────── */
    .stats-strip {
      background: rgba(22, 8, 5, 0.7);
      border-top: 1px solid rgba(232, 52, 28, 0.12);
      border-bottom: 1px solid rgba(232, 52, 28, 0.12);
      backdrop-filter: blur(20px);
      padding: 0;
    }

    .stats-strip-inner {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
    }

    .stat-block {
      padding: 36px 24px;
      text-align: center;
      border-right: 1px solid rgba(232, 52, 28, 0.1);
      transition: background 0.3s;
    }

    .stat-block:last-child { border-right: none; }

    .stat-block:hover {
      background: rgba(232, 52, 28, 0.04);
    }

    .stat-block-num {
      font-family: var(--font-heading);
      font-size: clamp(1.8rem, 3.5vw, 2.8rem);
      font-weight: 900;
      background: var(--accent-gradient);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1;
      margin-bottom: 8px;
    }

    .stat-block-label {
      font-size: 0.82rem;
      color: var(--text-muted);
      line-height: 1.45;
      max-width: 140px;
      margin-inline: auto;
    }

    /* ── Heritage section ─────────────────────────────── */
    .heritage-layout {
      display: grid;
      grid-template-columns: 1fr 1.6fr;
      gap: 80px;
      align-items: start;
    }

    .heritage-sticky {
      position: sticky;
      top: 100px;
    }

    .heritage-sticky h2 { margin-bottom: 20px; }

    .heritage-sticky p {
      font-size: 1rem;
      color: var(--text-muted);
      line-height: 1.8;
      margin-bottom: 16px;
    }

    .heritage-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-top: 28px;
      padding: 10px 18px;
      background: rgba(232, 52, 28, 0.06);
      border: 1px solid rgba(232, 52, 28, 0.2);
      border-radius: 99px;
    }

    .heritage-badge-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--accent-cyan);
      box-shadow: 0 0 8px var(--accent-cyan);
      animation: pulse 2s ease-in-out infinite;
    }

    .heritage-badge span {
      font-family: var(--font-mono);
      font-size: 0.72rem;
      color: var(--accent-cyan);
      letter-spacing: 2px;
      text-transform: uppercase;
    }

    /* ── Timeline ─────────────────────────────────────── */
    .timeline {
      position: relative;
      padding-left: 36px;
    }

    /* Vertical line */
    .timeline::before {
      content: '';
      position: absolute;
      left: 7px;
      top: 6px;
      bottom: 6px;
      width: 2px;
      background: linear-gradient(180deg,
        var(--accent-cyan) 0%,
        rgba(245, 166, 35, 0.4) 60%,
        transparent 100%);
      border-radius: 2px;
    }

    .timeline-item {
      position: relative;
      margin-bottom: 48px;
      opacity: 0;
      transform: translateX(-16px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .timeline-item.visible {
      opacity: 1;
      transform: translateX(0);
    }

    /* Year dot */
    .timeline-item::before {
      content: '';
      position: absolute;
      left: -32px;
      top: 6px;
      width: 14px;
      height: 14px;
      border-radius: 50%;
      background: var(--accent-cyan);
      border: 2px solid rgba(8, 5, 4, 1);
      box-shadow: 0 0 0 3px rgba(232, 52, 28, 0.25), 0 0 12px rgba(232, 52, 28, 0.4);
      z-index: 1;
    }

    .timeline-year {
      font-family: var(--font-mono);
      font-size: 0.75rem;
      color: var(--accent-purple);
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-bottom: 8px;
      font-weight: 700;
    }

    .timeline-card {
      background: var(--bg-surface);
      border: var(--border-premium);
      border-radius: var(--radius-md);
      padding: 20px 24px;
      backdrop-filter: blur(20px);
      transition: border-color 0.3s, transform 0.3s;
    }

    .timeline-card:hover {
      border-color: rgba(232, 52, 28, 0.35);
      transform: translateX(4px);
    }

    .timeline-card ul {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin: 0;
      padding: 0;
    }

    .timeline-card ul li {
      font-size: 0.9rem;
      color: var(--text-muted);
      padding-left: 18px;
      position: relative;
      line-height: 1.55;
    }

    .timeline-card ul li::before {
      content: '›';
      position: absolute;
      left: 0;
      color: var(--accent-cyan);
      font-weight: 700;
      font-size: 1rem;
    }

    .timeline-card p {
      font-size: 0.9rem;
      color: var(--text-muted);
      line-height: 1.6;
      margin: 0;
    }

    /* ── Timeline Photo Showcase ──────────────────────── */
    .timeline-photo-wrap {
      position: relative;
      width: calc(100% + 48px);
      margin: -20px -24px 20px -24px;
      border-radius: var(--radius-md) var(--radius-md) 0 0;
      overflow: hidden;
      cursor: zoom-in;
      background: #0a0604;
    }

    .timeline-photo {
      width: 100%;
      height: 320px;
      object-fit: cover;
      object-position: center top;
      display: block;
      transition: transform 0.55s cubic-bezier(0.4,0,0.2,1);
      image-rendering: auto;
    }

    /* Gradient vignette at the bottom */
    .timeline-photo-wrap::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(
        180deg,
        transparent 50%,
        rgba(8,5,4,0.65) 100%
      );
      pointer-events: none;
      transition: opacity 0.35s;
    }

    /* Hover overlay */
    .timeline-photo-overlay {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(8,5,4,0.25);
      opacity: 0;
      transition: opacity 0.35s;
      z-index: 2;
    }

    .timeline-photo-overlay-icon {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      background: rgba(232,52,28,0.85);
      border: 2px solid rgba(255,255,255,0.25);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 24px rgba(232,52,28,0.45);
      transform: scale(0.8);
      transition: transform 0.35s cubic-bezier(0.34,1.56,0.64,1);
    }

    .timeline-photo-overlay-icon svg {
      width: 22px;
      height: 22px;
      fill: none;
      stroke: #fff;
      stroke-width: 2;
      stroke-linecap: round;
      stroke-linejoin: round;
    }

    .timeline-photo-wrap:hover .timeline-photo {
      transform: scale(1.05);
    }

    .timeline-photo-wrap:hover .timeline-photo-overlay {
      opacity: 1;
    }

    .timeline-photo-wrap:hover .timeline-photo-overlay-icon {
      transform: scale(1);
    }

    /* Year badge on photo */
    .timeline-photo-year-badge {
      position: absolute;
      bottom: 12px;
      left: 16px;
      z-index: 3;
      font-family: var(--font-mono);
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 3px;
      color: #ffffff;
      text-transform: uppercase;
      text-shadow: 0 1px 4px rgba(0,0,0,0.6);
      pointer-events: none;
    }

    /* ── Lightbox ─────────────────────────────────────── */
    .photo-lightbox {
      position: fixed;
      inset: 0;
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(0,0,0,0);
      backdrop-filter: blur(0px);
      -webkit-backdrop-filter: blur(0px);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.35s ease, background 0.35s ease, backdrop-filter 0.35s ease;
    }

    .photo-lightbox.open {
      opacity: 1;
      pointer-events: all;
      background: rgba(0,0,0,0.88);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
    }

    .photo-lightbox-inner {
      position: relative;
      max-width: min(96vw, 1600px);
      max-height: 94vh;
      transform: scale(0.92) translateY(16px);
      transition: transform 0.4s cubic-bezier(0.34,1.3,0.64,1);
    }

    .photo-lightbox.open .photo-lightbox-inner {
      transform: scale(1) translateY(0);
    }

    .photo-lightbox-img {
      display: block;
      width: auto;
      height: auto;
      max-width: min(96vw, 1600px);
      max-height: 90vh;
      object-fit: contain;
      border-radius: var(--radius-md);
      image-rendering: auto;
      -webkit-transform: translateZ(0);
      transform: translateZ(0);
      box-shadow:
        0 0 0 1px rgba(232,52,28,0.2),
        0 32px 80px rgba(0,0,0,0.7),
        0 0 120px rgba(232,52,28,0.08);
    }

    .photo-lightbox-caption {
      position: absolute;
      bottom: -40px;
      left: 0; right: 0;
      text-align: center;
      font-family: var(--font-mono);
      font-size: 0.75rem;
      letter-spacing: 3px;
      color: #ffffff;
      text-transform: uppercase;
    }

    .photo-lightbox-close {
      position: absolute;
      top: -48px;
      right: 0;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
    }

    .photo-lightbox-close:hover {
      background: rgba(232,52,28,0.4);
    }

    .photo-lightbox-close svg {
      width: 16px;
      height: 16px;
      fill: none;
      stroke: #fff;
      stroke-width: 2.5;
      stroke-linecap: round;
    }

    /* ── Company Profile Stats Grid ──────────────────── */
    .company-profile-section {
      background: linear-gradient(180deg, rgba(8,5,4,0) 0%, rgba(22,8,5,0.4) 100%);
    }

    .profile-stats-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 16px;
      margin-top: 48px;
    }

    .profile-stat-card {
      background: var(--bg-surface);
      border: var(--border-premium);
      border-radius: var(--radius-lg);
      padding: 32px 20px;
      backdrop-filter: blur(20px);
      text-align: center;
      position: relative;
      overflow: hidden;
      transition: border-color 0.3s, transform 0.3s;
    }

    .profile-stat-card::before {
      content: '';
      position: absolute;
      bottom: 0; left: 0; right: 0;
      height: 3px;
      background: var(--accent-gradient);
      opacity: 0;
      transition: opacity 0.3s;
    }

    .profile-stat-card:hover {
      border-color: rgba(232, 52, 28, 0.4);
      transform: translateY(-6px);
    }

    .profile-stat-card:hover::before { opacity: 1; }

    .profile-stat-card.highlight {
      background: linear-gradient(135deg, rgba(232,52,28,0.1), rgba(245,166,35,0.08));
      border-color: rgba(232, 52, 28, 0.3);
      grid-column: span 1;
    }

    .profile-stat-num {
      font-family: var(--font-heading);
      font-size: clamp(1.4rem, 2.5vw, 2rem);
      font-weight: 900;
      background: var(--accent-gradient);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1.1;
      margin-bottom: 10px;
    }

    .profile-stat-label {
      font-size: 0.78rem;
      color: var(--text-muted);
      line-height: 1.5;
      letter-spacing: 0.3px;
    }

    /* ── Responsive ───────────────────────────────────── */
    @media (max-width: 1024px) {
      .heritage-layout { grid-template-columns: 1fr; gap: 48px; }
      .heritage-sticky { position: static; }
      .profile-stats-grid { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 768px) {
      .profile-stats-grid { grid-template-columns: repeat(2, 1fr); }
      .profile-stat-card.highlight { grid-column: span 2; }
      .about-hero h1 { font-size: 2.4rem; }
      .timeline { padding-left: 28px; }
    }

    @media (max-width: 480px) {
      .profile-stats-grid { grid-template-columns: 1fr; }
      .profile-stat-card.highlight { grid-column: span 1; }
    }
  </style>
@endsection
