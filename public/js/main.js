/* ═══════════════════════════════════════════════════════
   PETROMIN FUEL FLEET — Premium Interaction Logic
   ═══════════════════════════════════════════════════════ */

// ── DOM References ────────────────────────────────────
const menuToggle = document.getElementById('menuToggle');
const navOverlay = document.getElementById('navOverlay');
const pricingToggle = document.getElementById('pricingToggle');
const priceNodes = document.querySelectorAll('.price');
const revealNodes = document.querySelectorAll('.reveal');
const counters = document.querySelectorAll('.counter');
const langToggle = document.getElementById('langToggle');
const header = document.getElementById('siteHeader');
const magneticButtons = document.querySelectorAll('.button, .journey-tab, .lang-toggle');
const interactiveCards = document.querySelectorAll('.stepped-card');
const ctaForm = document.getElementById('ctaForm');
const journeyTabs = document.querySelectorAll('.journey-tab');
const journeyPanels = document.querySelectorAll('[data-journey-panel]');

const LANGUAGE_STORAGE_KEY = 'petromin-fleet-language';

// ── Custom Cursor ─────────────────────────────────────
(function initCustomCursor() {
  const supportsFinePointer =
    window.matchMedia('(pointer: fine)').matches &&
    window.matchMedia('(hover: hover)').matches &&
    !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (!supportsFinePointer) return;

  const dot = document.createElement('div');
  const ring = document.createElement('div');
  dot.className = 'custom-cursor-dot';
  ring.className = 'custom-cursor-ring';
  ring.setAttribute('aria-hidden', 'true');
  dot.setAttribute('aria-hidden', 'true');
  document.body.append(dot, ring);
  document.body.classList.add('custom-cursor-enabled');

  const interactiveSelector = [
    'a',
    'button',
    'input',
    'textarea',
    'select',
    'label',
    'summary',
    '[role="button"]',
    '.button',
    '.journey-tab',
    '.lang-toggle',
    '.menu-toggle',
    '.station-search-results li',
    '.pricing-toggle',
    '.close-btn'
  ].join(', ');

  let mouseX = window.innerWidth / 2;
  let mouseY = window.innerHeight / 2;
  let ringX = mouseX;
  let ringY = mouseY;
  let rafId = null;

  function render() {
    ringX += (mouseX - ringX) * 0.18;
    ringY += (mouseY - ringY) * 0.18;
    dot.style.transform = `translate3d(${mouseX}px, ${mouseY}px, 0)`;
    ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0)`;
    rafId = requestAnimationFrame(render);
  }

  function showCursor() {
    document.body.classList.add('custom-cursor-visible');
  }

  function hideCursor() {
    document.body.classList.remove('custom-cursor-visible', 'custom-cursor-hover', 'custom-cursor-pressed');
  }

  function setHoverState(target) {
    document.body.classList.toggle('custom-cursor-hover', Boolean(target?.closest(interactiveSelector)));
  }

  document.addEventListener('pointermove', (event) => {
    if (event.pointerType !== 'mouse') return;
    mouseX = event.clientX;
    mouseY = event.clientY;
    showCursor();
    setHoverState(event.target);
  }, { passive: true });

  document.addEventListener('pointerdown', (event) => {
    if (event.pointerType !== 'mouse') return;
    document.body.classList.add('custom-cursor-pressed');
    setHoverState(event.target);
  });

  document.addEventListener('pointerup', (event) => {
    if (event.pointerType !== 'mouse') return;
    document.body.classList.remove('custom-cursor-pressed');
    setHoverState(event.target);
  });

  document.addEventListener('pointerleave', hideCursor);
  document.addEventListener('pointercancel', hideCursor);
  window.addEventListener('blur', hideCursor);

  if (!rafId) rafId = requestAnimationFrame(render);
})();

// ── Mobile Menu ──────────────────────────────
menuToggle?.addEventListener('click', () => {
  const isActive = navOverlay?.classList.toggle('active');
  document.body.style.overflow = isActive ? 'hidden' : '';
});

navOverlay?.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    navOverlay.classList.remove('active');
    document.body.style.overflow = '';
  });
});

// ── Header Scroll Effect ──────────────────────────────
window.addEventListener('scroll', () => {
  if (header) {
    header.classList.toggle('scrolled', window.scrollY > 40);
  }
}, { passive: true });

// ── About Video Scroll Expand ─────────────────────────
(function initAboutVideoExpand() {
  const section = document.querySelector('.about-video-section');
  if (!section) return;

  let rafId = null;

  function updateProgress() {
    rafId = null;
    const rect = section.getBoundingClientRect();
    const viewportH = window.innerHeight || document.documentElement.clientHeight;
    const start = viewportH * 1.02;
    const end = viewportH * -0.08;
    const raw = (start - rect.top) / (start - end);
    const clamped = Math.max(0, Math.min(raw, 1));
    const progress = 1 - Math.pow(1 - clamped, 2.2);

    section.style.setProperty('--about-video-progress', progress.toFixed(4));
  }

  function requestUpdate() {
    if (rafId !== null) return;
    rafId = requestAnimationFrame(updateProgress);
  }

  updateProgress();
  window.addEventListener('scroll', requestUpdate, { passive: true });
  window.addEventListener('resize', requestUpdate);
})();

// ── Pricing Toggle ────────────────────────────────────
pricingToggle?.addEventListener('click', () => {
  const isAnnual = pricingToggle.classList.toggle('active');
  priceNodes.forEach(node => {
    node.style.opacity = '0';
    node.style.transform = 'translateY(10px)';
    setTimeout(() => {
      node.textContent = isAnnual ? node.dataset.annual : node.dataset.monthly;
      node.style.opacity = '1';
      node.style.transform = 'translateY(0)';
    }, 200);
  });
});

// ── Intersection Observer (Reveal + Counters) ─────────
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    entry.target.classList.add('visible');
    if (entry.target.classList.contains('counter')) {
      animateCounter(entry.target);
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

revealNodes.forEach(node => observer.observe(node));
counters.forEach(counter => observer.observe(counter));

function animateCounter(node) {
  const target = Number(node.dataset.target);
  const duration = 2000;
  const start = performance.now();
  
  function frame(now) {
    const progress = Math.min((now - start) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 4); // Quartic ease out
    node.textContent = Math.floor(target * eased).toLocaleString();
    if (progress < 1) requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);
}

// ── Magnetic Buttons ──────────────────────────────────
magneticButtons.forEach((btn) => {
  let rafMag = null;
  btn.addEventListener('mousemove', (e) => {
    if (window.innerWidth < 860) return;
    if (rafMag) return;
    rafMag = requestAnimationFrame(() => {
      const rect = btn.getBoundingClientRect();
      const x = e.clientX - (rect.left + rect.width / 2);
      const y = e.clientY - (rect.top + rect.height / 2);
      btn.style.transform = `translate(${x * 0.15}px, ${y * 0.15}px)`;
      rafMag = null;
    });
  });
  btn.addEventListener('mouseleave', () => {
    if (rafMag) { cancelAnimationFrame(rafMag); rafMag = null; }
    btn.style.transform = '';
  });
});

// ── Card Parallax (Subtle) ───────────────────────────
interactiveCards.forEach((card) => {
  let rafCard = null;
  card.addEventListener('mousemove', (e) => {
    if (window.innerWidth < 860) return;
    if (rafCard) return;
    rafCard = requestAnimationFrame(() => {
      const rect = card.getBoundingClientRect();
      const x = ((e.clientX - rect.left) / rect.width - 0.5) * 10;
      const y = ((e.clientY - rect.top) / rect.height - 0.5) * -10;
      card.style.transform = `perspective(1000px) rotateY(${x}deg) rotateX(${y}deg) translateY(-5px)`;
      rafCard = null;
    });
  });
  card.addEventListener('mouseleave', () => {
    if (rafCard) { cancelAnimationFrame(rafCard); rafCard = null; }
    card.style.transform = '';
  });
});

// ── Journey Tabs ─────────────────────────────────────
journeyTabs.forEach((tab) => {
  tab.addEventListener('click', () => {
    const target = tab.dataset.journey;
    journeyTabs.forEach(t => t.classList.toggle('active', t === tab));
    journeyPanels.forEach(p => {
      p.classList.toggle('active', p.dataset.journeyPanel === target);
      if (p.classList.contains('active')) {
          p.style.opacity = '0';
          p.style.transform = 'translateY(10px)';
          setTimeout(() => {
              p.style.opacity = '1';
              p.style.transform = 'translateY(0)';
              p.style.transition = 'all 0.4s ease';
          }, 50);
      }
    });
  });
});

// ── Tech Canvas Background ────────────────────────────
(function initTechCanvas() {
  const canvas = document.getElementById('techCanvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');

  let W, H, nodes;

  const BRAND_RED    = 'rgba(196,24,24,';    // Petromin Crimson  #c41818
  const BRAND_ORANGE = 'rgba(232,112,16,';   // Petromin Orange   #e87010
  const GRID_COLOR   = 'rgba(196,24,24,0.12)';
  const NODE_COUNT   = 72;
  const MAX_DIST     = 210;

  function resize() {
    W = canvas.width  = window.innerWidth;
    H = canvas.height = window.innerHeight;
    buildNodes();
  }

  function buildNodes() {
    nodes = Array.from({ length: NODE_COUNT }, () => ({
      x:  Math.random() * W,
      y:  Math.random() * H,
      vx: (Math.random() - 0.5) * 0.4,
      vy: (Math.random() - 0.5) * 0.4,
      r:  1 + Math.random() * 1.5,
      orange: Math.random() < 0.25,
      pulse: Math.random() * Math.PI * 2,
    }));
  }

  function drawGrid() {
    // Perspective grid converging to centre-bottom vanishing point
    const vx = W / 2, vy = H * 1.1;
    const cols = 18;
    const spread = W * 1.2;

    ctx.strokeStyle = GRID_COLOR;
    ctx.lineWidth = 0.6;

    for (let i = 0; i <= cols; i++) {
      const t = i / cols;
      const sx = vx - spread / 2 + spread * t;
      ctx.beginPath();
      ctx.moveTo(sx, 0);
      ctx.lineTo(vx, vy);
      ctx.stroke();
    }

    // Horizontal depth lines (closer = lower on screen, wider spacing)
    const rows = 12;
    for (let j = 1; j <= rows; j++) {
      const ty  = j / rows;
      const py  = H * 0.1 + (H * 0.95 - H * 0.1) * (ty * ty); // quadratic
      const half = (spread / 2) * ty;
      ctx.globalAlpha = 0.04 + ty * 0.06;
      ctx.beginPath();
      ctx.moveTo(vx - half, py);
      ctx.lineTo(vx + half, py);
      ctx.stroke();
    }
    ctx.globalAlpha = 1;
  }

  function drawConnections() {
    for (let i = 0; i < nodes.length; i++) {
      for (let j = i + 1; j < nodes.length; j++) {
        const a = nodes[i], b = nodes[j];
        const dx = a.x - b.x, dy = a.y - b.y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist > MAX_DIST) continue;

        const alpha = (1 - dist / MAX_DIST) * 0.50;
        const color = (a.orange || b.orange) ? BRAND_ORANGE : BRAND_RED;
        ctx.strokeStyle = color + alpha + ')';
        ctx.lineWidth = 0.7;
        ctx.beginPath();
        ctx.moveTo(a.x, a.y);
        ctx.lineTo(b.x, b.y);
        ctx.stroke();
      }
    }
  }

  function drawNodes(t) {
    nodes.forEach(n => {
      const pulse = 0.6 + 0.4 * Math.sin(n.pulse + t * 0.001);
      const color = n.orange ? BRAND_ORANGE : BRAND_RED;

      // Glow halo
      const grad = ctx.createRadialGradient(n.x, n.y, 0, n.x, n.y, n.r * 8);
      grad.addColorStop(0, color + (0.35 * pulse) + ')');
      grad.addColorStop(1, color + '0)');
      ctx.fillStyle = grad;
      ctx.beginPath();
      ctx.arc(n.x, n.y, n.r * 8, 0, Math.PI * 2);
      ctx.fill();

      // Core dot
      ctx.fillStyle = color + (0.85 * pulse) + ')';
      ctx.beginPath();
      ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
      ctx.fill();
    });
  }

  function drawDataPackets(t) {
    // Animate small bright dots moving along random node pairs
    const speed = t * 0.0004;
    for (let i = 0; i < nodes.length; i += 4) {
      const a = nodes[i], b = nodes[(i + 7) % nodes.length];
      const dx = b.x - a.x, dy = b.y - a.y;
      const dist = Math.sqrt(dx * dx + dy * dy);
      if (dist > MAX_DIST * 1.5) continue;

      const prog = (speed + i * 0.13) % 1;
      const px = a.x + dx * prog, py = a.y + dy * prog;
      ctx.fillStyle = a.orange ? BRAND_ORANGE + '0.9)' : BRAND_RED + '0.9)';
      ctx.beginPath();
      ctx.arc(px, py, 1.5, 0, Math.PI * 2);
      ctx.fill();
    }
  }

  let rafId = null;
  let paused = false;

  function tick(t) {
    if (paused) return;
    ctx.fillStyle = '#f0ece8';
    ctx.fillRect(0, 0, W, H);
    drawGrid();
    drawConnections();
    drawNodes(t);
    drawDataPackets(t);

    // Move nodes
    nodes.forEach(n => {
      n.x += n.vx; n.y += n.vy;
      if (n.x < -20) n.x = W + 20;
      if (n.x > W + 20) n.x = -20;
      if (n.y < -20) n.y = H + 20;
      if (n.y > H + 20) n.y = -20;
    });

    rafId = requestAnimationFrame(tick);
  }

  function pause()  { paused = true;  if (rafId) { cancelAnimationFrame(rafId); rafId = null; } }
  function resume() { if (paused) { paused = false; rafId = requestAnimationFrame(tick); } }

  document.addEventListener('visibilitychange', () => {
    document.hidden ? pause() : resume();
  });

  resize();
  window.addEventListener('resize', resize);
  rafId = requestAnimationFrame(tick);
})();

// ── i18n Translations ─────────────────────────────────
const translations = {
  en: {
    nav_about: 'Platform', nav_challenge: 'Challenge', nav_pricing: 'Pricing', nav_trusted: 'Trusted By', nav_demo: 'Request Demo',
    hero_eyebrow: 'Integrated Fleet Fuel Management',
    hero_title: 'POWER YOUR FLEET WITH FULL AI CONTROL',
    hero_text: 'Real-time visibility, fraud prevention, and AI-powered fuel management in one unified platform.',
    hero_cta_primary: 'Book a Demo', hero_cta_secondary: 'Contact Sales',
    hero_badge_1: 'Full visibility', hero_badge_2: 'Fraud prevention', hero_badge_3: 'Compliance and control',
    about_eyebrow: 'Who Are We?', about_title: 'An integrated platform built for fleet fuel visibility and control',
    about_text: 'Petromin Fuel Fleet Management combines transaction intelligence, station connectivity, driver controls, and compliance tooling into one operating layer.',
    about_card_1_title: 'Full Visibility', about_card_1_text: 'Track fueling, spend, and activity in one dashboard.',
    about_card_2_title: 'Fraud Prevention', about_card_2_text: 'Stop unauthorized fueling with layered controls.',
    about_card_3_title: 'Compliance Ready', about_card_3_text: 'Support invoicing, reporting, and audit-ready workflows.',
    challenge_eyebrow: 'The Challenge', challenge_title: 'Fuel cost is no longer a line item. It is a strategic crisis.',
    challenge_text: 'Rising diesel costs, theft exposure, and uncontrolled operational leakage make fuel the most urgent cost center for fleet operators.',
    challenge_stat_1: 'Diesel costs risen over 700%', challenge_stat_2: 'Fuel is the number one fleet operating cost', challenge_stat_3: 'Preventable waste',
    advantage_eyebrow: 'Unified Platform Advantage', advantage_title: 'Accounting and operational control in one platform',
    advantage_text: 'Bring payments, invoicing, reconciliation, and fraud-safe controls into the same workflow used by fleet and finance teams.',
    advantage_card_1_title: 'Auto-sync transactions', advantage_card_1_text: 'Synchronize fleet fueling records directly into your reporting.',
    advantage_card_2_title: 'VAT-compliant e-invoicing', advantage_card_2_text: 'Generate compliant transaction records aligned with KSA.',
    advantage_card_3_title: 'Fraud-safe architecture', advantage_card_3_text: 'Secure every transaction with role controls and validation layers.',
    services_eyebrow: 'Beyond Fuel', services_title: 'A wider service ecosystem for fleet operations',
    services_text: 'Extend the platform beyond fuel into the day-to-day services fleets rely on across Saudi Arabia.',
    service_1_title: 'Fuel Stations', service_1_text: 'Route fleets through connected fueling sites.',
    service_2_title: 'Oil change & workshops', service_2_text: 'Manage approved maintenance spend.',
    service_3_title: 'Car washes', service_3_text: 'Bring vehicle cleaning services into trackable spend.',
    benefits_eyebrow: 'Benefits', benefits_title: 'Built to improve control and unlock measurable savings',
    benefit_1_title: 'Easy monitoring', benefit_2_title: 'Theft detection', benefit_3_title: 'Data analytics',
    benefit_4_title: 'Cashless payments', benefit_5_title: 'Savings up to 20–30%',
    verification_eyebrow: '5 Layers of Verification', verification_title: 'A premium fraud defense system',
    verification_text: 'Every fueling event can be validated through multiple synchronized checks.',
    verification_1_title: 'Driver recognition', verification_2_title: 'Vehicle recognition', verification_3_title: 'GPS location',
    verification_4_title: 'Odometer reading', verification_5_title: 'Dispenser reading',
    journey_eyebrow: 'Customer Journey', journey_title: 'Step-by-step experiences',
    journey_tab_1: 'Driver + Aleph App', journey_tab_2: 'Pump Attendant + NFC',
    journey_driver_1_title: 'Fueling access issued', journey_driver_1_text: 'The app shows approved vehicle and station.',
    journey_driver_2_title: 'Identity verified', journey_driver_2_text: 'Driver and route are checked.',
    journey_driver_3_title: 'Cashless fueling', journey_driver_3_text: 'Transaction recorded in real time.',
    journey_attendant_1_title: 'NFC workflow', journey_attendant_1_text: 'Staff initiate via NFC process.',
    journey_attendant_2_title: 'Rules validated', journey_attendant_2_text: 'Policy and location checked in seconds.',
    journey_attendant_3_title: 'Sync instantly', journey_attendant_3_text: 'Data flows into dashboard reporting.',
    coverage_eyebrow: 'Network Coverage', coverage_title: 'Coverage across Saudi Arabia',
    coverage_text: 'Connected stations and service points across major logistics corridors.',
    pricing_eyebrow: 'Pricing', pricing_title: 'Simple plans for fleet scale',
    pricing_text: 'Choose monthly or annual billing.',
    pricing_monthly: 'Monthly', pricing_annual: 'Annual',
    plan_1: '1-199 Vehicles', plan_2: '200-499 Vehicles', plan_3: '500+ Vehicles',
    plan_1_price: '6', plan_2_price: '5', plan_3_price: '4',
    plan_1_text: 'Best for smaller fleets.',
    plan_2_text: 'For growing multi-site fleets.',
    plan_3_text: 'For enterprise fleets.',
    plan_1_feature_1: 'Fuel monitoring', plan_1_feature_2: 'Dashboard access', plan_1_feature_3: 'NFC chip: <span class="sr-sym">&#x20C1;</span> 40',
    plan_2_feature_1: 'Advanced analytics', plan_2_feature_2: 'Anomaly alerts', plan_2_feature_3: 'NFC chip: <span class="sr-sym">&#x20C1;</span> 30',
    plan_3_feature_1: 'Custom workflows', plan_3_feature_2: 'Enterprise support', plan_3_feature_3: 'NFC chip: <span class="sr-sym">&#x20C1;</span> 20',
    contact_sales: 'Contact Sales', request_demo: 'Book Demo', talk_to_team: 'Talk to Team', most_popular: 'Most Popular',
    cta_eyebrow: 'Book a Demo', cta_urgency: 'Get a live demo in 24 hours',
    cta_title: 'See how Petromin can cut fuel waste',
    cta_text: 'Book a guided demo to see real-time visibility and smarter fuel management.',
    cta_button: 'Book Demo', cta_note: 'Gain more control and measurable savings.',
    trusted_eyebrow: 'Trusted By', trusted_title: 'Trusted at fleet scale',
    trusted_text: 'Built for large vehicle and station networks.',
    trusted_stat_1: 'Vehicles on network', trusted_stat_2: 'Connected stations', trusted_stat_3: 'Traceability', trusted_stat_4: 'Operational visibility',
    footer_text: 'Digital transformation for the regional fuel industry.',
    footer_link_1: 'Platform', footer_link_2: 'Benefits', footer_link_3: 'Pricing', footer_link_4: 'Trusted By'
  },
  ar: {
    nav_about: 'المنصة', nav_challenge: 'التحدي', nav_pricing: 'الأسعار', nav_trusted: 'شركاؤنا', nav_demo: 'طلب عرض',
    hero_eyebrow: 'إدارة متكاملة لوقود الأساطيل',
    hero_title: 'تحكم كامل في أسطولك',
    hero_text: 'رؤية فورية، منع الاحتيال، وإدارة الوقود المدعومة بالذكاء الاصطناعي في منصة واحدة موحدة.',
    hero_cta_primary: 'احجز عرضاً', hero_cta_secondary: 'اتصل بالمبيعات',
    hero_badge_1: 'رؤية كاملة', hero_badge_2: 'منع الاحتيال', hero_badge_3: 'الامتثال والتحكم',
    about_eyebrow: 'من نحن؟', about_title: 'منصة متكاملة بنيت لرؤية والتحكم في وقود الأساطيل',
    about_text: 'تجمع إدارة وقود الأساطيل من بترومين بين ذكاء المعاملات، واتصال المحطات، وضوابط السائقين، وأدوات الامتثال في طبقة تشغيل واحدة.',
    about_card_1_title: 'رؤية كاملة', about_card_1_text: 'تتبع التزود بالوقود والإنفاق والنشاط في لوحة تحكم واحدة.',
    about_card_2_title: 'منع الاحتيال', about_card_2_text: 'إيقاف التزود بالوقود غير المصرح به باستخدام ضوابط متعددة الطبقات.',
    about_card_3_title: 'جاهز للامتثال', about_card_3_text: 'دعم الفواتير والتقارير وسير العمل الجاهز للتدقيق.',
    challenge_eyebrow: 'التحدي', challenge_title: 'تكلفة الوقود لم تعد مجرد بند. إنها أزمة استراتيجية.',
    challenge_text: 'ارتفاع تكاليف الديزل، والتعرض للسرقة، والتسرب التشغيلي غير المنضبط تجعل الوقود أهم مركز للتكلفة لمشغلي الأساطيل.',
    challenge_stat_1: 'ارتفعت تكاليف الديزل بنسبة تزيد عن 700%', challenge_stat_2: 'الوقود هو التكلفة التشغيلية الأولى للأساطيل', challenge_stat_3: 'نفايات يمكن منعها',
    advantage_eyebrow: 'ميزة المنصة الموحدة', advantage_title: 'الرقابة المحاسبية والرقابة التشغيلية في منصة واحدة',
    advantage_text: 'اجلب المدفوعات والفواتير والتسوية وضوابط منع الاحتيال إلى نفس سير العمل الذي تستخدمه فرق الأسطول والمالية.',
    advantage_card_1_title: 'مزامنة تلقائية للمعاملات', advantage_card_1_text: 'مزامنة سجلات وقود الأسطول مباشرة في تقاريرك.',
    advantage_card_2_title: 'فواتير إلكترونية متوافقة مع ضريبة القيمة المضافة', advantage_card_2_text: 'إنشاء سجلات معاملات متوافقة مع متطلبات المملكة.',
    advantage_card_3_title: 'بنية آمنة ضد الاحتيال', advantage_card_3_text: 'تأمين كل معاملة باستخدام ضوابط الأدوار وطبقات التحقق.',
    services_eyebrow: 'ما وراء الوقود', services_title: 'نظام خدمة أوسع لعمليات الأساطيل',
    services_text: 'توسيع المنصة لتشمل الخدمات اليومية التي تعتمد عليها الأساطيل في جميع أنحاء المملكة العربية السعودية.',
    service_1_title: 'محطات الوقود', service_1_text: 'توجيه الأساطيل عبر مواقع التزود بالوقود المتصلة.',
    service_2_title: 'تغيير الزيت والورش', service_2_text: 'إدارة الإنفاق المعتمد للصيانة.',
    service_3_title: 'غسيل السيارات', service_3_text: 'إدخال خدمات تنظيف المركبات في الإنفاق القابل للتتبع.',
    benefits_eyebrow: 'الفوائد', benefits_title: 'بنيت لتحسين الرقابة وتحقيق وفورات ملموسة',
    benefit_1_title: 'مراقبة سهلة', benefit_2_title: 'كشف السرقة', benefit_3_title: 'تحليلات البيانات',
    benefit_4_title: 'مدفوعات غير نقدية', benefit_5_title: 'توفير يصل إلى 20-30%',
    verification_eyebrow: '5 طبقات من التحقق', verification_title: 'نظام حماية من الاحتيال متميز',
    verification_text: 'يمكن التحقق من كل عملية تزود بالوقود من خلال فحوصات متزامنة متعددة.',
    verification_1_title: 'التعرف على السائق', verification_2_title: 'التعرف على المركبة', verification_3_title: 'موقع GPS',
    verification_4_title: 'قراءة عداد المسافات', verification_5_title: 'قراءة المضخة',
    journey_eyebrow: 'رحلة العميل', journey_title: 'تجارب خطوة بخطوة',
    journey_tab_1: 'السائق + تطبيق ألف', journey_tab_2: 'عامل المحطة + تقنية NFC',
    journey_driver_1_title: 'صدر تصريح الوقود', journey_driver_1_text: 'يوضح التطبيق المركبة والمحطة المعتمدة.',
    journey_driver_2_title: 'تم التحقق من الهوية', journey_driver_2_text: 'يتم فحص السائق والمسار.',
    journey_driver_3_title: 'تزويد بالوقود غير نقدي', journey_driver_3_text: 'يتم تسجيل المعاملة في الوقت الفعلي.',
    journey_attendant_1_title: 'سير عمل NFC', journey_attendant_1_text: 'يبدأ الموظفون عبر عملية NFC.',
    journey_attendant_2_title: 'تم التحقق من القواعد', journey_attendant_2_text: 'يتم فحص المتجر والموقع والسياسة في ثوانٍ.',
    journey_attendant_3_title: 'مزامنة فورية', journey_attendant_3_text: 'تتدفق البيانات إلى تقارير لوحة التحكم.',
    coverage_eyebrow: 'تغطية الشبكة', coverage_title: 'تغطية في جميع أنحاء المملكة',
    coverage_text: 'محطات متصلة ونقاط خدمة عبر الممرات اللوجستية الرئيسية.',
    pricing_eyebrow: 'الأسعار', pricing_title: 'خطط بسيطة لحجم أسطولك',
    pricing_text: 'اختر الفوترة الشهرية أو السنوية.',
    pricing_monthly: 'شهرياً', pricing_annual: 'سنوياً',
    plan_1: '1-199 مركبة', plan_2: '200-299 مركبة', plan_3: '500+ مركبة',
    plan_1_price: '6 ر.س', plan_2_price: '5 ر.س', plan_3_price: '4 ر.س',
    plan_1_text: 'الأفضل للأساطيل الصغيرة.',
    plan_2_text: 'للأساطيل المتنامية متعددة المواقع.',
    plan_3_text: 'لأساطيل الشركات الكبرى.',
    plan_1_feature_1: 'مراقبة معاملات الوقود', plan_1_feature_2: 'الوصول إلى لوحة التحكم', plan_1_feature_3: 'شريحة NFC: 40 ر.س',
    plan_2_feature_1: 'تحليلات متقدمة', plan_2_feature_2: 'تنبيهات تلقائية للنماذج غير الطبيعية', plan_2_feature_3: 'شريحة NFC: 30 ر.س',
    plan_3_feature_1: 'سير عمل مخصص', plan_3_feature_2: 'دعم تكامل الشركات', plan_3_feature_3: 'شريحة NFC: 20 ر.س',
    contact_sales: 'اتصل بالمبيعات', request_demo: 'اطلب عرضاً', talk_to_team: 'تحدث إلى الفريق', most_popular: 'الأكثر رواجاً',
    cta_eyebrow: 'احجز عرضاً', cta_urgency: 'احصل على عرض مباشر خلال 24 ساعة',
    cta_title: 'شاهد كيف يمكن لبترومين تقليل هدر الوقود',
    cta_text: 'احجز عرضاً إرشادياً لمشاهدة الرؤية الفورية وإدارة الوقود الأكثر ذكاءً.',
    cta_button: 'احجز عرضاً', cta_note: 'احصل على مزيد من التحكم وتوفير ملموس.',
    trusted_eyebrow: 'موثوق به من قبل', trusted_title: 'موثوق به على نطاق واسع',
    trusted_text: 'بني لدعم شبكات المركبات والمحطات الكبيرة.',
    trusted_stat_1: 'مركبة على الشبكة', trusted_stat_2: 'محطة متصلة', trusted_stat_3: 'تتبع المعاملات', trusted_stat_4: 'رؤية تشغيلية',
    footer_text: 'التحول الرقمي لصناعة الوقود الإقليمية.',
    footer_link_1: 'المنصة', footer_link_2: 'الفوائد', footer_link_3: 'الأسعار', footer_link_4: 'شركاؤنا'
  }
};

Object.assign(translations.en, {
  meta_index_title: 'Petromin Fuel Fleet Management — Intelligent Fleet & Fuel Control',
  meta_index_description: 'Petromin Fuel Fleet Management helps enterprises optimize fuel usage, monitor fleets in real time, and improve operational control with AI-driven insights.',
  meta_product_title: 'Product — Petromin Fuel Fleet Management',
  meta_product_description: 'Explore Petromin\'s fleet fuel management plans, pricing, and trusted network across Saudi Arabia.',
  meta_about_title: 'About Us — Petromin Fuel Fleet Management',
  meta_about_description: 'Learn about Petromin\'s heritage, milestones, and company profile as a leading mobility solutions provider across the region.',
  meta_verticals_title: 'Business Verticals — Petromin',
  meta_verticals_description: 'Explore Petromin\'s diverse business verticals — from fuel stations and EV solutions to automotive dealerships and fleet management.',
  ui_toggle_language: 'Switch language',
  ui_open_menu: 'Open menu',
  ui_clear_search: 'Clear search',
  ui_company_name: 'Company Name',
  ui_work_email: 'Work Email',
  form_missing_fields: 'Please fill in both fields.',
  form_sending: 'Sending…',
  form_sent: 'Sent ✓',
  form_success: '✓ Thanks! We\'ll reach out within 24 hours.',
  nav_product: 'Product',
  nav_about_us: 'About Us',
  nav_find_us: 'Find Us',
  nav_verticals: 'Business Verticals',
  nav_book_demo: 'Book Demo',
  coverage_eyebrow: 'Our Location',
  coverage_title: 'Find Us',
  coverage_search_placeholder: 'Search station…',
  coverage_directions: 'Get Directions',
  coverage_hq_title: 'Petromin HQ',
  coverage_hq_location: 'Jeddah, Saudi Arabia',
  coverage_status_active: 'Active',
  coverage_status_coming_soon: 'Coming Soon',
  hero_cta_primary: 'Book a Demo →',
  advantage_card_1_text: 'Synchronize fleet fueling records directly into your reporting and finance environment with less manual work.',
  advantage_card_2_text: 'Generate compliant transaction records and invoice outputs aligned with KSA business requirements.',
  advantage_card_3_text: 'Secure every transaction with role controls, validation layers, and traceable audit history.',
  benefits_title: 'Built to improve control, reduce leakage, and unlock measurable savings',
  benefit_1_title: 'Easy monitoring and control',
  benefit_2_title: 'Fraud and theft detection',
  benefit_4_title: 'Cashless fuel payments',
  verification_title: 'A premium fraud defense system built into every transaction',
  verification_text: 'Every fueling event can be validated through multiple synchronized checks before approval and reconciliation.',
  cta_title: 'See how Petromin can cut fuel waste and strengthen fleet control',
  cta_text: 'Book a guided demo to see real-time visibility, fraud prevention, and smarter fuel management tailored to your operation.',
  cta_button: 'Book Demo →',
  cta_note: 'Discover how your fleet can gain more control, faster decisions, and measurable savings.',
  product_hero_title: 'Powering Fuel<br>Retail Growth',
  product_hero_lead: 'Connecting fuel station networks to high-value fleet demand, with secure, cashless, and data-driven transactions.',
  product_capabilities_eyebrow: 'Core Capabilities',
  product_capabilities_title: 'Built for control at every layer',
  about_card_1_text: 'See every fueling event, route exception, station interaction, and spend pattern from a single dashboard.',
  about_card_2_text: 'Block unauthorized fueling with policy rules, verification layers, and live anomaly detection.',
  about_card_3_text: 'Support VAT-compliant invoicing, reconciled reporting, and auditable workflows across operations.',
  service_1_text: 'Connected fueling sites with centralized monitoring and cashless controls.',
  service_2_text: 'Approved maintenance spend and service requests through one controlled platform.',
  service_3_text: 'Vehicle cleaning services in policy-led, trackable spend workflows.',
  pricing_title: 'Fleet plans scaled to your vehicle count',
  pricing_text: 'Switch between monthly and annual billing and review NFC chip pricing for operational rollout.',
  plan_1_text: 'Best for smaller fleets launching visibility and spend control.',
  plan_2_text: 'For growing multi-site fleets that need stronger controls, policies, and verification.',
  plan_3_text: 'For enterprise fleets requiring architecture integration, compliance depth, and large-scale controls.',
  plan_1_feature_1: 'Fuel transaction monitoring',
  plan_1_feature_2: 'Fleet dashboard access',
  plan_1_feature_3: 'NFC chip: <span class="sr-sym">&#x20C1;</span> 40 / chip',
  plan_2_feature_2: 'Automated anomaly alerts',
  plan_2_feature_3: 'NFC chip: <span class="sr-sym">&#x20C1;</span> 30 / chip',
  plan_3_feature_2: 'Enterprise integration support',
  plan_3_feature_3: 'NFC chip: <span class="sr-sym">&#x20C1;</span> 20 / chip',
  request_demo: 'Book Demo <span class="arrow">→</span>',
  trusted_title: 'Trusted across fleets, vehicles, and stations',
  trusted_text: 'Built to support large operating environments with measurable reach and partner confidence.',
  trusted_stat_3: 'Transaction traceability'
});

Object.assign(translations.ar, {
  meta_index_title: 'بترومين لإدارة وقود الأساطيل — تحكم ذكي بالأسطول والوقود',
  meta_index_description: 'تساعد بترومين لإدارة وقود الأساطيل الشركات على تحسين استهلاك الوقود، ومراقبة الأساطيل لحظياً، ورفع مستوى التحكم التشغيلي من خلال رؤى مدعومة بالذكاء الاصطناعي.',
  meta_product_title: 'المنتج — بترومين لإدارة وقود الأساطيل',
  meta_product_description: 'استكشف خطط بترومين لإدارة وقود الأساطيل والأسعار والشبكة الموثوقة عبر المملكة العربية السعودية.',
  meta_about_title: 'من نحن — بترومين لإدارة وقود الأساطيل',
  meta_about_description: 'تعرّف على إرث بترومين ومحطاتها الرئيسية وملفها المؤسسي كمزود رائد لحلول التنقل في المنطقة.',
  meta_verticals_title: 'قطاعات الأعمال — بترومين',
  meta_verticals_description: 'استكشف قطاعات أعمال بترومين المتنوعة، من محطات الوقود وحلول المركبات الكهربائية إلى وكالات السيارات وإدارة الأساطيل.',
  ui_toggle_language: 'تبديل اللغة',
  ui_open_menu: 'فتح القائمة',
  ui_clear_search: 'مسح البحث',
  ui_company_name: 'اسم الشركة',
  ui_work_email: 'البريد الإلكتروني للعمل',
  form_missing_fields: 'يرجى تعبئة الحقلين.',
  form_sending: 'جارٍ الإرسال…',
  form_sent: 'تم الإرسال ✓',
  form_success: '✓ شكراً لك! سنتواصل معك خلال 24 ساعة.',
  nav_product: 'المنتج',
  nav_about_us: 'من نحن',
  nav_find_us: 'اعثر علينا',
  nav_verticals: 'قطاعات الأعمال',
  nav_book_demo: 'احجز عرضاً',
  coverage_eyebrow: 'مواقعنا',
  coverage_title: 'اعثر علينا',
  coverage_search_placeholder: 'ابحث عن محطة…',
  coverage_directions: 'الاتجاهات',
  coverage_hq_title: 'المقر الرئيسي لبترومين',
  coverage_hq_location: 'جدة، المملكة العربية السعودية',
  coverage_status_active: 'نشطة',
  coverage_status_coming_soon: 'قريباً',
  hero_cta_primary: 'احجز عرضاً →',
  benefits_title: 'مصممة لتحسين التحكم وتقليل الهدر وتحقيق وفورات ملموسة',
  benefit_1_title: 'سهولة المراقبة والتحكم',
  benefit_2_title: 'كشف الاحتيال والسرقة',
  benefit_4_title: 'مدفوعات وقود غير نقدية',
  verification_title: 'منظومة متقدمة لمكافحة الاحتيال مدمجة في كل معاملة',
  verification_text: 'يمكن التحقق من كل عملية تزويد بالوقود عبر عدة فحوصات متزامنة قبل الاعتماد والتسوية.',
  cta_title: 'شاهد كيف يمكن لبترومين تقليل هدر الوقود وتعزيز التحكم بالأسطول',
  cta_text: 'احجز عرضاً إرشادياً لتشاهد الرؤية اللحظية ومنع الاحتيال وإدارة الوقود الأذكى المصممة لعملياتك.',
  cta_button: 'احجز عرضاً →',
  cta_note: 'اكتشف كيف يمكن لأسطولك تحقيق مزيد من التحكم وقرارات أسرع ووفورات ملموسة.',
  product_hero_title: 'تمكين نمو<br>تجزئة الوقود',
  product_hero_lead: 'ربط شبكات محطات الوقود بطلب الأساطيل عالي القيمة عبر معاملات آمنة وغير نقدية ومدفوعة بالبيانات.',
  product_capabilities_eyebrow: 'القدرات الأساسية',
  product_capabilities_title: 'مصمم للتحكم في كل طبقة',
  pricing_title: 'خطط برونزية وفضية وذهبية تناسب حجم الأسطول',
  pricing_text: 'انتقل بين الفوترة الشهرية والسنوية وراجع أسعار شرائح NFC الخاصة بالتشغيل.',
  request_demo: 'احجز عرضاً <span class="arrow">→</span>',
  trusted_title: 'موثوق عبر الأساطيل والمركبات والمحطات',
  trusted_text: 'مصمم لدعم بيئات تشغيل كبيرة بمدى قابل للقياس وثقة الشركاء.',
  trusted_stat_3: 'قابلية تتبع المعاملات'
});

Object.assign(translations.en, {
  aboutpage_hero_eyebrow: 'Our Story',
  aboutpage_hero_title: 'Driving <span>Mobility</span><br>Across the Region',
  aboutpage_hero_text: 'From a 1968 Royal Decree joint venture to one of the region\'s leading mobility solutions providers — Petromin\'s story is one of heritage, innovation, and ambition.',
  company_profile_eyebrow: 'Company Profile',
  company_profile_title: 'A Legacy of Mobility at Scale',
  company_profile_stat_1: 'Cars Serviced',
  company_profile_stat_2: 'Happy Customers',
  company_profile_stat_3: 'Service / Original Equipment Network',
  company_profile_stat_4: 'Touch Points',
  company_profile_stat_5: 'Certified Technicians',
  heritage_eyebrow: 'Our Heritage',
  heritage_title: 'Over 55 Years of Mobility Leadership',
  heritage_text_1: 'Situated in the heart of Jeddah, Petromin was first established as Petrolube, in 1968, through a Royal Decree as a joint venture between Saudi Aramco and Exxon Mobil.',
  heritage_text_2: 'Al-Dabbagh Group acquired Petromin, a respected family conglomerate in the region. Petromin became one of the leading mobility solutions providers in the region.',
  heritage_text_3: 'Today, our diverse team brings its united passion for technology, innovation and quality to achieve one goal – mobility for all. One of the notable milestones during this period was the expansion of Petromin\'s operations to the United Arab Emirates (UAE), Morocco, and Pakistan.',
  heritage_badge: 'Est. 1968 — Jeddah, Saudi Arabia',
  about_timeline_1968: 'Saudi Aramco joins hands with Exxon Mobil through a Royal Decree, laying the foundation for what would become Petromin.',
  about_timeline_1969: 'Petrolube comes into being — marking the official launch of the company\'s operations.',
  about_timeline_1992: 'Petrolube expands its footprint into Egypt, beginning its journey as a regional mobility leader.',
  about_timeline_2007: 'Al-Dabbagh Group (ADG) joins forces with Gulf Oil to acquire Petrolube.',
  about_timeline_2012: 'Launches its first Fuel Station in Saudi Arabia.',
  about_timeline_2013_1: 'Al-Dabbagh Group fully acquires Petrolube',
  about_timeline_2013_2: 'Inaugurates first Petromin Express in KSA as \'Gulf Express\'',
  about_timeline_2015: 'Expands Petromin Express\' footprint to Egypt.',
  about_timeline_2016_1: 'Begins countrywide authorized dealership of Nissan',
  about_timeline_2016_2: 'Acquires Emirates Lubricants Co. in UAE',
  about_timeline_2018: 'Inaugurates first Petromin Express in UAE and Pakistan.',
  about_timeline_2020_1: 'Launches Electromin — the first EV solutions company in Saudi Arabia',
  about_timeline_2020_2: 'Inaugurates 100th fuel station in Egypt',
  about_timeline_2021_1: 'Launches National Transportation Solutions Company',
  about_timeline_2021_2: 'Begins nationwide authorized dealership of 9 international brands of Stellantis',
  about_timeline_2021_3: 'Launch of Tires partnerships',
  about_timeline_2022_1: 'Foton Dealership',
  about_timeline_2022_2: 'Launch of Petromin Body and Paint',
  about_timeline_2022_3: 'Opens First Petromin Express in India',
  about_timeline_2022_4: 'Petromin expands to Malaysia through a joint venture with DRB-HICOM and EON',
  about_timeline_2022_5: 'Electromin launches KSA\'s first EV charging network with 100 stations across KSA',
  about_timeline_2022_6: 'Petromin Nissan launches Saudi Arabia\'s first female-run showroom in Khobar',
  about_timeline_2022_7: 'Launched National Oil Stop',
  about_timeline_2023_1: 'Pirelli Distribution',
  about_timeline_2023_2: 'Petromin pilots Saudi Arabia\'s first EV delivery truck with PepsiCo Positive (pep+) Middle East',
  about_timeline_2023_3: 'Electromin launches KSA\'s first EV ultra-fast DC charging network',
  about_timeline_2023_4: 'Petromin fuel launches 33 new fuel stations in KSA and Egypt',
  about_timeline_2023_5: 'Petromin receives first-ever MSCI ESG Rating, achieves \'A\'',
  about_timeline_2024_1: 'Volvo Dealership',
  about_timeline_2024_2: 'Awarded BRT project in Makkah — the Masar project',
  about_timeline_2024_3: 'Petromin and Transregions launch joint venture "PetroRent"',
  about_timeline_2024_4: 'Electromin becomes Global Sponsor of Nissan Formula E Team (four-year agreement)',
  about_timeline_2024_5: 'First BCG Innovation to Impact (i2i) — Petromin categorized as Leader',
  about_timeline_2024_6: 'Launch of KSA\'s first Automotive Agentic AI solution (WhatsApp Chatbot)',
  about_timeline_2024_7: 'Reached 82 Fuel Stations in KSA',
  about_timeline_2024_8: 'National Car Maintenance Company launches "PetrominIT!" App',
  about_timeline_2025_1: 'The Volvo showroom in Riyadh — the world\'s first dedicated new energy vehicle showroom — begins installing solar panels',
  about_timeline_2025_2: 'Petromin publishes its first independent GRI-standard Sustainability Report',
  about_cta_eyebrow: 'Join the Journey',
  about_cta_title: 'See Petromin Fleet Management in action',
  about_cta_text: 'Experience the platform built on 55 years of mobility expertise — real-time visibility, fraud prevention, and smarter fuel management.'
});

Object.assign(translations.ar, {
  aboutpage_hero_eyebrow: 'قصتنا',
  aboutpage_hero_title: 'نقود <span>التنقل</span><br>في المنطقة',
  aboutpage_hero_text: 'من مشروع مشترك صدر بمرسوم ملكي في عام 1968 إلى واحدة من أبرز شركات حلول التنقل في المنطقة، تمثل قصة بترومين مزيجاً من الإرث والابتكار والطموح.',
  company_profile_eyebrow: 'الملف التعريفي',
  company_profile_title: 'إرث في التنقل على نطاق واسع',
  company_profile_stat_1: 'سيارة تمت خدمتها',
  company_profile_stat_2: 'عميل سعيد',
  company_profile_stat_3: 'شبكة خدمات ومعدات أصلية',
  company_profile_stat_4: 'نقطة خدمة',
  company_profile_stat_5: 'فني معتمد',
  heritage_eyebrow: 'إرثنا',
  heritage_title: 'أكثر من 55 عاماً من الريادة في التنقل',
  heritage_text_1: 'في قلب جدة، تأسست بترومين أولاً باسم بتروليوب في عام 1968 بمرسوم ملكي كمشروع مشترك بين أرامكو السعودية وإكسون موبيل.',
  heritage_text_2: 'استحوذت مجموعة الدباغ على بترومين، وهي مجموعة عائلية عريقة في المنطقة، لتصبح بترومين واحدة من أبرز مزودي حلول التنقل في المنطقة.',
  heritage_text_3: 'اليوم يوحد فريقنا المتنوع شغفه بالتقنية والابتكار والجودة لتحقيق هدف واحد: التنقل للجميع. ومن أبرز المحطات خلال هذه الفترة توسع عمليات بترومين إلى الإمارات العربية المتحدة والمغرب وباكستان.',
  heritage_badge: 'تأسست 1968 — جدة، المملكة العربية السعودية',
  about_timeline_1968: 'تعاونت أرامكو السعودية مع إكسون موبيل عبر مرسوم ملكي، واضعة الأساس لما سيصبح لاحقاً بترومين.',
  about_timeline_1969: 'انطلقت بتروليوب رسمياً، معلنة بدء عمليات الشركة.',
  about_timeline_1992: 'وسعت بتروليوب حضورها إلى مصر، لتبدأ رحلتها كقائد إقليمي في التنقل.',
  about_timeline_2007: 'انضمت مجموعة الدباغ مع غلف أويل للاستحواذ على بتروليوب.',
  about_timeline_2012: 'افتتحت أول محطة وقود لها في المملكة العربية السعودية.',
  about_timeline_2013_1: 'استحوذت مجموعة الدباغ بالكامل على بتروليوب',
  about_timeline_2013_2: 'افتتحت أول بترومين إكسبريس في المملكة باسم "غلف إكسبريس"',
  about_timeline_2015: 'وسعت بترومين إكسبريس حضورها إلى مصر.',
  about_timeline_2016_1: 'بدأت الوكالة المعتمدة لسيارات نيسان على مستوى المملكة',
  about_timeline_2016_2: 'استحوذت على شركة الإمارات للزيوت في الإمارات',
  about_timeline_2018: 'افتتحت أول بترومين إكسبريس في الإمارات وباكستان.',
  about_timeline_2020_1: 'أطلقت إلكترومين، أول شركة لحلول المركبات الكهربائية في المملكة',
  about_timeline_2020_2: 'افتتحت المحطة رقم 100 للوقود في مصر',
  about_timeline_2021_1: 'أطلقت الشركة الوطنية لحلول النقل',
  about_timeline_2021_2: 'بدأت الوكالة المعتمدة لتسع علامات عالمية من ستيلانتس على مستوى المملكة',
  about_timeline_2021_3: 'إطلاق شراكات الإطارات',
  about_timeline_2022_1: 'وكالة فوتون',
  about_timeline_2022_2: 'إطلاق بترومين للسمكرة والدهان',
  about_timeline_2022_3: 'افتتاح أول بترومين إكسبريس في الهند',
  about_timeline_2022_4: 'توسعت بترومين إلى ماليزيا عبر مشروع مشترك مع DRB-HICOM وEON',
  about_timeline_2022_5: 'أطلقت إلكترومين أول شبكة شحن مركبات كهربائية في المملكة تضم 100 محطة',
  about_timeline_2022_6: 'أطلقت بترومين نيسان أول صالة عرض تديرها نساء في الخبر',
  about_timeline_2022_7: 'إطلاق ناشيونال أويل ستوب',
  about_timeline_2023_1: 'توزيع بيريلي',
  about_timeline_2023_2: 'قادت بترومين أول تجربة لشاحنة توصيل كهربائية في السعودية مع PepsiCo Positive Middle East',
  about_timeline_2023_3: 'أطلقت إلكترومين أول شبكة شحن فائق السرعة DC للمركبات الكهربائية في المملكة',
  about_timeline_2023_4: 'أطلقت بترومين للوقود 33 محطة جديدة في المملكة ومصر',
  about_timeline_2023_5: 'حصلت بترومين على أول تصنيف MSCI ESG وحققت الدرجة A',
  about_timeline_2024_1: 'وكالة فولفو',
  about_timeline_2024_2: 'فازت بمشروع الحافلات السريعة في مكة — مشروع مسار',
  about_timeline_2024_3: 'أطلقت بترومين وترانسرجنز المشروع المشترك "PetroRent"',
  about_timeline_2024_4: 'أصبحت إلكترومين الراعي العالمي لفريق نيسان فورمولا E لمدة أربع سنوات',
  about_timeline_2024_5: 'أول تصنيف من BCG Innovation to Impact (i2i) — بترومين ضمن القادة',
  about_timeline_2024_6: 'إطلاق أول حل ذكاء اصطناعي وكلائي للسيارات في المملكة عبر واتساب',
  about_timeline_2024_7: 'الوصول إلى 82 محطة وقود في المملكة',
  about_timeline_2024_8: 'أطلقت الشركة الوطنية لصيانة السيارات تطبيق "PetrominIT!"',
  about_timeline_2025_1: 'بدأت صالة فولفو في الرياض، أول صالة مخصصة لمركبات الطاقة الجديدة في العالم، تركيب الألواح الشمسية',
  about_timeline_2025_2: 'نشرت بترومين أول تقرير استدامة مستقل وفق معايير GRI',
  about_cta_eyebrow: 'انضم إلى الرحلة',
  about_cta_title: 'شاهد بترومين لإدارة وقود الأساطيل على أرض الواقع',
  about_cta_text: 'اختبر المنصة المبنية على 55 عاماً من خبرة التنقل — رؤية لحظية ومنع احتيال وإدارة وقود أكثر ذكاءً.'
});

Object.assign(translations.en, {
  verticals_hero_eyebrow: 'What We Do',
  verticals_hero_title: 'Our <span>Business</span><br>Verticals',
  verticals_hero_text: 'Petromin stands as a highly advanced provider of automotive services across the Middle East, Central and Southeast Asia. Its expansive reach spans 40 countries, supported by state-of-the-art facilities and a dedicated workforce. With an extensive portfolio of 8 business verticals, we are devoted to streamlining your automotive journey from buying a vehicle, maintaining it, selling it and finally upgrading it to future-proof your rides.',
  vertical_filter_all: 'All Verticals',
  vertical_filter_automotive: 'Automotive',
  vertical_filter_transport: 'Transportation',
  vertical_filter_fuel: 'Fuel & Energy',
  vertical_filter_lubricants: 'Lubricants',
  vertical_filter_services: 'Car Maintenance',
  vertical_filter_trust: 'Auto Trust',
  vertical_filter_ev: 'Electric Vehicles',
  vertical_nmc_category: 'Automotive',
  vertical_nmc_text: 'National Motor Company, a Petromin subsidiary, leads Petromin\'s automotive vertical, managing a diverse portfolio of global brands across Saudi Arabia — including Stellantis marques (Jeep, Dodge, RAM, Chrysler, Fiat, Alfa Romeo, Abarth, Fiat Professional, and Mopar), as well as Foton and Nissan. Through an extensive network of showrooms, service centers, and parts facilities, NMC ensures a premium ownership experience supported by reliable aftersales care.',
  vertical_nmc_link_1: 'Visit Nissan Website ↗',
  vertical_nmc_link_2: 'Visit Stellantis Website ↗',
  vertical_nmc_link_3: 'Visit Foton Website ↗',
  vertical_nmc_stat_1: 'Global Stellantis brands under one roof',
  vertical_nmc_stat_2: 'Nationwide showroom & service network',
  vertical_nmc_stat_3: 'Nissan partnership established',
  vertical_ntsc_category: 'Transportation',
  vertical_ntsc_text: 'NTSC delivers integrated mobility and fleet management solutions across Saudi Arabia. It serves corporate, government, and individual clients with intelligent transport systems, leasing, and logistics services. NTSC\'s focus on digital platforms and sustainable operations aligns with Saudi Vision 2030.',
  vertical_ntsc_link_1: 'Visit NTSC Website ↗',
  vertical_nfc_category: 'Fuel & Energy',
  vertical_nfc_text: 'NFC operates a rapidly expanding network of service centers across Saudi Arabia and Egypt. Designed as one-stop mobility destinations, these centers offer premium fuels, lubricants, convenience retail, food & beverage, carwash, EV charging, and advanced mobility solutions aligned with Saudi Vision 2030.',
  vertical_petrolube_category: 'Lubricants',
  vertical_petrolube_text: 'Petrolube is an undisputed leader of lubricant companies in the Kingdom of Saudi Arabia. With industrial expertise of 60 years, we formulate premium lubricants and oils for industrial and commercial markets. Our products ensure ultimate engine protection and are high-performance through every ride, every day.',
  vertical_petrolube_link_1: 'Read More ↗',
  vertical_ncmc_category: 'Car Maintenance',
  vertical_ncmc_text: 'NCMC operates Saudi Arabia\'s largest automotive service network, with a growing international presence across the UAE, Egypt, India, Pakistan, and Malaysia. Its flagship brand, Petromin Express, runs more than 700 quick-service centers offering oil changes, tire, battery, and AC maintenance. Petromin AutoCare extends this with full mechanical, electrical, and diagnostic solutions, while Tristar and Body & Paint offer specialized repair services.',
  vertical_ncmc_link_1: 'Visit NCMC Website ↗',
  vertical_ncmc_link_2: 'Visit Petromin Express ↗',
  vertical_ncmc_link_3: 'Visit Petromin Auto Care ↗',
  vertical_ncmc_stat_1: 'Quick-service centers worldwide',
  vertical_ncmc_stat_2: 'Countries — KSA, UAE, Egypt, India, Pakistan, Malaysia',
  vertical_ncmc_stat_3: 'Customers served annually',
  vertical_natc_category: 'Auto Trust',
  vertical_natc_text: 'NATC is redefining Saudi Arabia\'s automotive market through seamless digital platforms. Its ecosystem includes GoGo Motor (digital marketplace for new and used vehicles), GoGo ProShield (warranty & protection), and FinPal (fully digital automotive financing). By leveraging advanced technology, NATC empowers individuals and businesses with solutions that simplify vehicle ownership.',
  vertical_natc_link_1: 'Visit GoGo Motor ↗',
  vertical_natc_link_2: 'Visit FinPal ↗',
  vertical_electromin_category: 'Electric Vehicles',
  vertical_electromin_text: 'Electromin, a Petromin subsidiary, is Saudi Arabia\'s leading provider of electric mobility and charging infrastructure. It operates the Kingdom\'s largest EV charging network, offering fast and ultra-fast charging across highways, cities, and retail destinations. Electromin is the exclusive distributor of Volvo electric vehicles in Saudi Arabia and the global official sponsor of Nissan Formula E — underscoring its commitment to innovation and sustainable motorsport in support of Saudi Vision 2030.',
  vertical_electromin_link_1: 'Visit Electromin Website ↗',
  vertical_electromin_link_2: 'Visit Volvo Website ↗',
  vertical_electromin_stat_1: 'EV charging stations across KSA',
  vertical_electromin_stat_2: 'Global Nissan Formula E sponsorship',
  vertical_electromin_stat_3: 'KSA\'s first EV solutions company',
  verticals_cta_eyebrow: 'Get Started',
  verticals_cta_title: 'Ready to bring Petromin Fleet Management to your operation?',
  verticals_cta_text: 'Join thousands of vehicles already on the network with real-time visibility, fraud prevention, and smarter fuel management.'
});

Object.assign(translations.ar, {
  verticals_hero_eyebrow: 'ماذا نفعل',
  verticals_hero_title: '<span>قطاعات</span><br>أعمالنا',
  verticals_hero_text: 'تمثل بترومين مزوداً متقدماً للغاية لخدمات السيارات عبر الشرق الأوسط وآسيا الوسطى وجنوب شرق آسيا. يمتد حضورها إلى 40 دولة بدعم من مرافق متطورة وفريق عمل متخصص. ومن خلال محفظة واسعة تضم 8 قطاعات أعمال، نكرس جهودنا لتبسيط رحلتك مع السيارة من الشراء إلى الصيانة فالبيع ثم الترقية إلى حلول مستقبلية أكثر جاهزية.',
  vertical_filter_all: 'كل القطاعات',
  vertical_filter_automotive: 'السيارات',
  vertical_filter_transport: 'النقل',
  vertical_filter_fuel: 'الوقود والطاقة',
  vertical_filter_lubricants: 'الزيوت',
  vertical_filter_services: 'صيانة السيارات',
  vertical_filter_trust: 'الثقة في السيارات',
  vertical_filter_ev: 'المركبات الكهربائية',
  vertical_nmc_category: 'السيارات',
  vertical_nmc_text: 'تقود الشركة الوطنية للسيارات، التابعة لبترومين، قطاع السيارات لدى بترومين، حيث تدير محفظة متنوعة من العلامات العالمية في المملكة العربية السعودية، بما في ذلك علامات ستيلانتس مثل جيب ودودج ورام وكرايسلر وفيات وألفا روميو وأبارث وفيات بروفيشنال وموبار، إضافة إلى فوتون ونيسان. ومن خلال شبكة واسعة من المعارض ومراكز الخدمة وقطع الغيار، تضمن NMC تجربة ملكية متميزة مدعومة بخدمات ما بعد البيع الموثوقة.',
  vertical_nmc_link_1: 'زيارة موقع نيسان ↗',
  vertical_nmc_link_2: 'زيارة موقع ستيلانتس ↗',
  vertical_nmc_link_3: 'زيارة موقع فوتون ↗',
  vertical_nmc_stat_1: 'علامات ستيلانتس العالمية تحت سقف واحد',
  vertical_nmc_stat_2: 'شبكة معارض وخدمات على مستوى المملكة',
  vertical_nmc_stat_3: 'بداية شراكة نيسان',
  vertical_ntsc_category: 'النقل',
  vertical_ntsc_text: 'تقدم NTSC حلولاً متكاملة للتنقل وإدارة الأساطيل في جميع أنحاء المملكة. وتخدم العملاء من الشركات والجهات الحكومية والأفراد عبر أنظمة نقل ذكية وخدمات تأجير وحلول لوجستية. كما ينسجم تركيزها على المنصات الرقمية والعمليات المستدامة مع رؤية السعودية 2030.',
  vertical_ntsc_link_1: 'زيارة موقع NTSC ↗',
  vertical_nfc_category: 'الوقود والطاقة',
  vertical_nfc_text: 'تشغّل NFC شبكة متنامية بسرعة من مراكز الخدمة في السعودية ومصر. وقد صممت هذه المراكز لتكون وجهات تنقل متكاملة تقدم أنواع الوقود الممتازة والزيوت والتجزئة المساندة والأغذية والمشروبات وغسيل السيارات وشحن المركبات الكهربائية وحلول التنقل المتقدمة المتوافقة مع رؤية السعودية 2030.',
  vertical_petrolube_category: 'الزيوت',
  vertical_petrolube_text: 'تعد بتروليوب من أبرز شركات الزيوت في المملكة العربية السعودية. وبخبرة صناعية تمتد إلى 60 عاماً، نقوم بتطوير زيوت وتشحيمات عالية الجودة للأسواق الصناعية والتجارية. وتوفر منتجاتنا أعلى درجات حماية المحرك والأداء العالي في كل رحلة وكل يوم.',
  vertical_petrolube_link_1: 'اقرأ المزيد ↗',
  vertical_ncmc_category: 'صيانة السيارات',
  vertical_ncmc_text: 'تشغل NCMC أكبر شبكة لخدمات السيارات في السعودية، مع حضور دولي متنامٍ في الإمارات ومصر والهند وباكستان وماليزيا. وتدير علامتها الرئيسية بترومين إكسبريس أكثر من 700 مركز خدمة سريعة تقدم تغيير الزيت والإطارات والبطاريات وصيانة التكييف. وتستكمل Petromin AutoCare ذلك بحلول ميكانيكية وكهربائية وتشخيصية متكاملة، فيما تقدم Tristar وBody & Paint خدمات إصلاح متخصصة.',
  vertical_ncmc_link_1: 'زيارة موقع NCMC ↗',
  vertical_ncmc_link_2: 'زيارة موقع بترومين إكسبريس ↗',
  vertical_ncmc_link_3: 'زيارة موقع بترومين أوتو كير ↗',
  vertical_ncmc_stat_1: 'مراكز خدمة سريعة حول العالم',
  vertical_ncmc_stat_2: 'دول — السعودية والإمارات ومصر والهند وباكستان وماليزيا',
  vertical_ncmc_stat_3: 'عملاء تتم خدمتهم سنوياً',
  vertical_natc_category: 'الثقة في السيارات',
  vertical_natc_text: 'تعيد NATC صياغة سوق السيارات في السعودية عبر منصات رقمية سلسة. وتضم منظومتها GoGo Motor كسوق رقمي للسيارات الجديدة والمستعملة، وGoGo ProShield للحماية والضمان، وFinPal للتمويل الرقمي الكامل للسيارات. ومن خلال توظيف التقنيات المتقدمة، تمكن NATC الأفراد والشركات من حلول تبسط امتلاك المركبات.',
  vertical_natc_link_1: 'زيارة GoGo Motor ↗',
  vertical_natc_link_2: 'زيارة FinPal ↗',
  vertical_electromin_category: 'المركبات الكهربائية',
  vertical_electromin_text: 'إلكترومين، التابعة لبترومين، هي المزود الرائد لحلول التنقل الكهربائي والبنية التحتية للشحن في المملكة. وتشغّل أكبر شبكة شحن مركبات كهربائية في البلاد، مع شحن سريع وفائق السرعة عبر الطرق السريعة والمدن والوجهات التجارية. كما تعد الموزع الحصري لمركبات فولفو الكهربائية في المملكة والراعي العالمي الرسمي لفريق نيسان فورمولا E، مما يعكس التزامها بالابتكار ورياضة المحركات المستدامة دعماً لرؤية السعودية 2030.',
  vertical_electromin_link_1: 'زيارة موقع إلكترومين ↗',
  vertical_electromin_link_2: 'زيارة موقع فولفو ↗',
  vertical_electromin_stat_1: 'محطات شحن مركبات كهربائية في المملكة',
  vertical_electromin_stat_2: 'رعاية عالمية لفريق نيسان فورمولا E',
  vertical_electromin_stat_3: 'أول شركة حلول مركبات كهربائية في المملكة',
  verticals_cta_eyebrow: 'ابدأ الآن',
  verticals_cta_title: 'هل أنت مستعد لجلب بترومين لإدارة وقود الأساطيل إلى عملياتك؟',
  verticals_cta_text: 'انضم إلى آلاف المركبات الموجودة بالفعل على الشبكة مع رؤية لحظية ومنع احتيال وإدارة وقود أكثر ذكاءً.'
});

const descriptionMeta = document.querySelector('meta[name="description"]');

function currentLanguage() {
  return window.localStorage.getItem(LANGUAGE_STORAGE_KEY) || 'en';
}

function getTranslation(key, lang = currentLanguage()) {
  return translations[lang]?.[key] ?? translations.en?.[key] ?? '';
}

function getLocalizedPrice(node, isAnnual, lang) {
  const period = isAnnual ? 'annual' : 'monthly';
  const suffix = lang === 'ar' ? 'Ar' : 'En';
  return node.dataset[`${period}${suffix}`] || node.dataset[period] || node.textContent;
}

function updateLocalizedPrices(lang, isAnnual = pricingToggle?.classList.contains('active')) {
  priceNodes.forEach((node) => {
    node.textContent = getLocalizedPrice(node, isAnnual, lang);
  });
}

// ── Language Toggle Action ─────────────────────────────
function applyLanguage(lang) {
  const dict = translations[lang] || translations.en;
  const page = document.body?.dataset.page;

  document.documentElement.lang = lang;
  document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
  document.body?.setAttribute('dir', document.documentElement.dir);

  if (langToggle) {
    langToggle.textContent = lang === 'ar' ? 'EN' : 'AR';
    langToggle.setAttribute('aria-label', dict.ui_toggle_language || 'Switch language');
  }

  window.localStorage.setItem(LANGUAGE_STORAGE_KEY, lang);

  document.querySelectorAll('[data-i18n]').forEach((node) => {
    const key = node.dataset.i18n;
    if (dict[key]) node.textContent = dict[key];
  });

  document.querySelectorAll('[data-i18n-html]').forEach((node) => {
    const key = node.dataset.i18nHtml;
    if (dict[key]) node.innerHTML = dict[key];
  });

  document.querySelectorAll('[data-placeholder]').forEach((node) => {
    const key = node.dataset.placeholder;
    if (dict[key]) node.setAttribute('placeholder', dict[key]);
  });

  document.querySelectorAll('[data-i18n-aria-label]').forEach((node) => {
    const key = node.dataset.i18nAriaLabel;
    if (dict[key]) node.setAttribute('aria-label', dict[key]);
  });

  updateLocalizedPrices(lang);

  if (page) {
    const titleKey = `meta_${page}_title`;
    const descriptionKey = `meta_${page}_description`;
    if (dict[titleKey]) document.title = dict[titleKey];
    if (descriptionMeta && dict[descriptionKey]) {
      descriptionMeta.setAttribute('content', dict[descriptionKey]);
    }
  }

  document.dispatchEvent(new CustomEvent('petromin:languagechange', {
    detail: { lang, dict }
  }));
}

window.petrominFleetI18n = {
  applyLanguage,
  currentLanguage,
  getTranslation
};

langToggle?.addEventListener('click', () => {
  applyLanguage(currentLanguage() === 'en' ? 'ar' : 'en');
});

// ── CTA Form Submission ───────────────────────────────
ctaForm?.addEventListener('submit', (e) => {
  e.preventDefault();
  
  const formData = new FormData(ctaForm);
  const data = Object.fromEntries(formData.entries());
  
  // Merge names for the API
  data.name = (data.first_name || '') + ' ' + (data.last_name || '');
  
  const feedback  = document.getElementById('ctaFeedback');
  const btn       = document.getElementById('ctaSubmit');

  if (!data.name.trim() || !data.email || !data.message) {
    if (feedback) {
      feedback.style.color = '#c41818';
      feedback.textContent = getTranslation('form_missing_fields') || 'Please fill in your name and email.';
    }
    return;
  }

  if (btn) {
    btn.setAttribute('data-original-text', btn.textContent);
    btn.textContent = getTranslation('form_sending') || 'Sending…';
    btn.disabled = true;
    btn.classList.add('btn-loading');
  }
  if (feedback) feedback.textContent = '';

  // Real API Call to Basic Service
  fetch((window.API_BASE_URL || 'https://settings.sairhub.com/api/') + 'contact-us', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json'
    },
    body: JSON.stringify(data)
  })
  .then(response => response.json())
  .then(res => {
    console.log('API Response:', res); // سطر للتأكد من وصول البيانات
    if (feedback) {
      feedback.style.color = '#2e7d32';
      feedback.textContent = getTranslation('form_success') || '✓ Thanks! We\'ll reach out within 24 hours.';
    }
    if (btn) {
      btn.textContent = getTranslation('form_sent') || 'Sent ✓';
      btn.classList.remove('btn-loading');
      setTimeout(() => {
        btn.textContent = btn.getAttribute('data-original-text') || 'Book Demo →';
        btn.disabled = false;
        if (feedback) feedback.textContent = '';
      }, 3500);
    }
    ctaForm.reset();
  })
  .catch(error => {
    console.error('Error:', error);
    if (feedback) {
      feedback.style.color = '#c41818';
      feedback.textContent = 'Error sending message. Please try again.';
    }
    if (btn) {
      btn.textContent = btn.getAttribute('data-original-text') || 'Book Demo →';
      btn.disabled = false;
      btn.classList.remove('btn-loading');
    }
  });
});

// ── Active Nav Link on Scroll ─────────────────────────
const navLinks = document.querySelectorAll('.desktop-nav a[href^="#"]');
const sections = document.querySelectorAll('main section[id]');

const navObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    const id = entry.target.getAttribute('id');
    navLinks.forEach(link => {
      link.classList.toggle('active', link.getAttribute('href') === `#${id}`);
    });
  });
}, {
  rootMargin: '-40% 0px -55% 0px', // trigger when section is in the middle third of viewport
  threshold: 0
});

sections.forEach(section => navObserver.observe(section));

// ── Initialize ────────────────────────────────────────
applyLanguage(currentLanguage());
