<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $settings->title ?? 'Petromin Fuel Fleet Management — Intelligent Fleet & Fuel Control' }}</title>
  <meta name="description" content="{{ $settings->description ?? 'Petromin Fuel Fleet Management helps enterprises optimize fuel usage, monitor fleets in real time, and improve operational control with AI-driven insights.' }}" />
  <meta name="theme-color" content="#08060a" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
  <link rel="icon" type="image/x-icon" href="{{ $settings->favicon ?? asset('assets/logo.png') }}">
  @yield('styles')
  <script>
    window.API_BASE_URL = "{{ env('SETTINGS_SERVICE_URL', 'https://settings.sairhub.com/api/') }}";
  </script>
</head>

<body data-page="@yield('data_page', 'index')">
  <!-- Animated Background -->
  <canvas id="techCanvas" role="img" aria-label="Animated network background"></canvas>

  <!-- Header -->
  <header class="site-header" id="siteHeader">
    <div class="container nav">
      <a href="{{ route('home') }}" class="brand" id="brand">
        @if(!empty($settings->header_logo))
          <img src="{{ $settings->header_logo }}" alt="" class="brand-logo" onerror="this.src='{{ asset('assets/logo.png') }}'; this.onerror=null;" />
        @elseif(!empty($settings->logo))
          <img src="{{ $settings->logo }}" alt="" class="brand-logo" onerror="this.src='{{ asset('assets/logo.png') }}'; this.onerror=null;" />
        @else
          <img src="{{ asset('assets/logo.png') }}" alt="" class="brand-logo" />
        @endif
      </a>

      <nav class="desktop-nav" aria-label="Primary">
        <a href="{{ route('home') }}#about-platform" class="{{ request()->routeIs('home') ? 'active' : '' }}" data-i18n="nav_about">Platform</a>
        <a href="{{ route('product') }}" class="{{ request()->routeIs('product') ? 'active' : '' }}" data-i18n="nav_product">Product</a>
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}" data-i18n="nav_about_us">About Us</a>
        <a href="{{ route('home') }}#coverage" data-i18n="nav_find_us">Find Us</a>
        <a href="{{ route('verticals') }}" class="{{ request()->routeIs('verticals') ? 'active' : '' }}" data-i18n="nav_verticals">Business Verticals</a>
      </nav>

      <div class="nav-actions">
        <a href="#cta" class="button glow-cta small nav-cta" data-i18n="nav_book_demo">Book Demo</a>
        <button class="lang-toggle" id="langToggle" type="button" data-i18n-aria-label="ui_toggle_language" aria-label="Switch language">AR</button>
        <button class="menu-toggle" id="menuToggle" data-i18n-aria-label="ui_open_menu" aria-label="Open menu" type="button">
          <span class="menu-dot"></span>
          <span class="menu-dot"></span>
          <span class="menu-dot"></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Fullscreen Navigation Overlay -->
  <div class="nav-overlay" id="navOverlay">
    <div class="nav-overlay-content">
      <div class="nav-links">
        <a href="{{ route('home') }}#about-platform" class="{{ request()->routeIs('home') ? 'active' : '' }}" data-i18n="nav_about">Platform</a>
        <a href="{{ route('product') }}" data-i18n="nav_product">Product</a>
        <a href="{{ route('about') }}" data-i18n="nav_about_us">About Us</a>
        <a href="{{ route('home') }}#coverage" data-i18n="nav_find_us">Find Us</a>
        <a href="{{ route('verticals') }}" data-i18n="nav_verticals">Business Verticals</a>
      </div>
      <div class="nav-footer">
        <a class="button glow-cta" href="#cta" data-i18n="nav_demo">Request Demo</a>
      </div>
    </div>
  </div>

  @yield('content')

  <!-- Footer -->
  <footer class="site-footer" id="siteFooter">
    <div class="container footer-grid">
      <div class="footer-brand-wrap">
        <div class="brand footer-brand">
          @if(!empty($settings->footer_logo))
            <img src="{{ $settings->footer_logo }}" alt="" class="brand-logo" onerror="this.src='{{ asset('assets/logo.png') }}'; this.onerror=null;" />
          @elseif(!empty($settings->logo))
            <img src="{{ $settings->logo }}" alt="" class="brand-logo" onerror="this.src='{{ asset('assets/logo.png') }}'; this.onerror=null;" />
          @else
            <img src="{{ asset('assets/logo.png') }}" alt="" class="brand-logo" />
          @endif
        </div>
        <p data-i18n="footer_text">{{ $settings->footer_text ?? 'Digital transformation for the regional fuel industry.' }}</p>
        <div class="footer-social">
          @if(!empty($settings->linkedIn))
          <a href="{{ $settings->linkedIn }}" class="footer-social-link" aria-label="LinkedIn" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.37V9h3.41v1.56h.05c.47-.9 1.63-1.85 3.36-1.85 3.59 0 4.26 2.36 4.26 5.44v6.3ZM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12ZM7.12 20.45H3.56V9h3.56v11.45Z"/></svg>
          </a>
          @endif
          @if(!empty($settings->twitter))
          <a href="{{ $settings->twitter }}" class="footer-social-link" aria-label="X / Twitter" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M18.24 3h3.26l-7.13 8.15L22.5 21h-6.57l-5.14-6.73L4.76 21H1.5l7.63-8.72L1.5 3h6.73l4.65 6.08L18.24 3Zm-1.14 16.18h1.81L6.97 4.85H5.03l12.07 14.33Z"/></svg>
          </a>
          @endif
          @if(!empty($settings->instagram))
          <a href="{{ $settings->instagram }}" class="footer-social-link" aria-label="Instagram" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85 0 3.2-.01 3.58-.07 4.85-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.64.07-4.85.07-3.2 0-3.58-.01-4.85-.07C3.68 21.77 2.15 20.23 2 17c-.06-1.27-.07-1.64-.07-4.85 0-3.2.01-3.58.07-4.85C2.15 3.69 3.69 2.15 6.93 2c1.27-.06 1.65-.07 4.85-.07ZM12 0C8.74 0 8.33.01 7.05.07 2.7.27.27 2.7.07 7.05.01 8.33 0 8.74 0 12c0 3.26.01 3.67.07 4.95.2 4.36 2.62 6.78 6.98 6.98C8.33 23.99 8.74 24 12 24c3.26 0 3.67-.01 4.95-.07 4.35-.2 6.78-2.62 6.98-6.98.06-1.28.07-1.69.07-4.95 0-3.26-.01-3.67-.07-4.95C23.73 2.7 21.3.27 16.95.07 15.67.01 15.26 0 12 0Zm0 5.84a6.16 6.16 0 1 0 0 12.32A6.16 6.16 0 0 0 12 5.84ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.4-11.85a1.44 1.44 0 1 0 0 2.88 1.44 1.44 0 0 0 0-2.88Z"/></svg>
          </a>
          @endif
          @if(!empty($settings->youTube))
          <a href="{{ $settings->youTube }}" class="footer-social-link" aria-label="YouTube" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.54 3.5 12 3.5 12 3.5s-7.54 0-9.38.55A3.02 3.02 0 0 0 .5 6.19C0 8.04 0 12 0 12s0 3.96.5 5.81a3.02 3.02 0 0 0 2.12 2.14C4.46 20.5 12 20.5 12 20.5s7.54 0 9.38-.55a3.02 3.02 0 0 0 2.12-2.14C24 15.96 24 12 24 12s0-3.96-.5-5.81ZM9.75 15.5v-7l6.5 3.5-6.5 3.5Z"/></svg>
          </a>
          @endif
        </div>
      </div>
      <div class="footer-links" id="footerLinks">
        <a href="{{ route('home') }}#about-platform" class="mono" data-i18n="footer_link_1">Platform</a>
        <a href="{{ route('home') }}#benefits" class="mono" data-i18n="footer_link_2">Benefits</a>
        <a href="{{ route('product') }}" class="mono" data-i18n="nav_product">Product</a>
      </div>
    </div>
  </footer>

  <script src="{{ asset('js/main.js') }}"></script>
  @yield('scripts')
</body>

</html>
