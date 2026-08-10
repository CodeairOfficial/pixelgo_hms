<style id="pixelgo-universal-navbar-css">
/* ══════════════════════════════════════════
   EXACT UNIVERSAL NAVBAR & MEGA MENU CSS
══════════════════════════════════════════ */
nav#navbar {
  position: fixed !important;
  top: 0;
  left: 0;
  width: 100% !important;
  max-width: 100vw !important;
  z-index: 100002;
  padding: 0 5vw;
  height: 68px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  transition: background 0.4s, border-color 0.4s, box-shadow 0.4s;
  border-bottom: 1px solid var(--border, rgba(255, 255, 255, 0.08));
  background: rgba(8, 11, 24, 0.92);
  backdrop-filter: blur(16px);
  box-sizing: border-box;
}
nav#navbar.scrolled {
  background: rgba(8, 11, 24, 0.96);
  backdrop-filter: blur(16px);
  border-color: var(--border, rgba(255, 255, 255, 0.14));
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);
}
nav#navbar .nav-logo {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
}
nav#navbar .nav-logo img {
  height: 34px;
  flex-shrink: 0;
  display: block;
}
nav#navbar .logo-mark {
  width: 34px;
  height: 34px;
  background: linear-gradient(135deg, var(--gold, #c9a84c), var(--gold-bright, #ffd700));
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: var(--font-display, inherit);
  font-weight: 700;
  font-size: 1.1rem;
  color: #080b18;
  letter-spacing: -1px;
}
nav#navbar .logo-text {
  font-family: var(--font-display, inherit);
  font-weight: 600;
  font-size: 1.2rem;
  color: #ffffff;
  letter-spacing: -0.01em;
}
nav#navbar .logo-text span {
  color: var(--gold, #c9a84c);
}

/* ── NAV LINKS & SLEEK HOVER ANIMATION ── */
nav#navbar .nav-links {
  display: flex;
  align-items: center;
  gap: 2rem;
  height: 100%;
}
nav#navbar .nav-links > a,
nav#navbar .nav-dropdown-trigger {
  position: relative;
  color: var(--muted, #a0a6b8);
  text-decoration: none;
  font-size: 0.88rem;
  font-weight: 500;
  padding: 8px 4px;
  transition: color 0.25s ease, transform 0.2s ease;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 4px;
}
nav#navbar .nav-links > a:hover,
nav#navbar .nav-dropdown-trigger:hover,
nav#navbar .nav-dropdown-wrap.active .nav-dropdown-trigger {
  color: #ffffff;
  transform: translateY(-1px);
}
/* Glowing animated underline indicator on nav items */
nav#navbar .nav-links > a::after,
nav#navbar .nav-dropdown-trigger::after {
  content: "";
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 2px;
  background: linear-gradient(90deg, #ffd700, #00d4a8);
  border-radius: 2px;
  transform: scaleX(0);
  transform-origin: center;
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  box-shadow: 0 0 8px rgba(255, 215, 0, 0.6);
}
nav#navbar .nav-links > a:hover::after,
nav#navbar .nav-dropdown-wrap:hover .nav-dropdown-trigger::after,
nav#navbar .nav-dropdown-wrap.active .nav-dropdown-trigger::after {
  transform: scaleX(1);
}


nav#navbar .reseller-login-btn,
.mobile-login-row .reseller-login-btn {
  border-color: rgba(0, 212, 168, 0.35) !important;
  color: #00d4a8 !important;
}
nav#navbar .reseller-login-btn:hover,
.mobile-login-row .reseller-login-btn:hover {
  background: rgba(0, 212, 168, 0.15) !important;
  color: #5effda !important;
  border-color: #00d4a8 !important;
  transform: translateY(-1px);
}
/* ── NAV CTA BUTTONS ── */
nav#navbar .nav-cta {
  display: flex;
  align-items: center;
  gap: 12px;
}
nav#navbar .btn-ghost {
  background: none;
  border: 1px solid var(--border-gold, rgba(201, 168, 76, 0.35));
  color: var(--gold, #c9a84c);
  padding: 0.45rem 1.1rem;
  border-radius: 6px;
  font-family: var(--font-body, inherit);
  font-size: 0.84rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  text-decoration: none;
  display: inline-block;
}
nav#navbar .btn-ghost:hover {
  background: rgba(201, 168, 76, 0.15);
  color: var(--gold-bright, #ffd700);
  border-color: #ffd700;
  transform: translateY(-1px);
}
nav#navbar .btn-primary {
  background: var(--electric, #4c6fff);
  border: none;
  color: #ffffff !important;
  padding: 0.48rem 1.2rem;
  border-radius: 6px;
  font-family: var(--font-body, inherit);
  font-size: 0.84rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.25s;
  text-decoration: none;
  box-shadow: 0 0 0 0 rgba(76, 111, 255, 0);
  display: inline-block;
}
nav#navbar .btn-primary:hover {
  background: #3d5ee6;
  box-shadow: 0 0 22px rgba(76, 111, 255, 0.45);
  transform: translateY(-1px);
}

/* ══════════════════════════════════════════
   NAVBAR DROPDOWNS & MEGA MENU (ZERO GAP & STABLE HOVER)
══════════════════════════════════════════ */
nav#navbar .nav-dropdown-wrap {
  position: relative;
  display: inline-flex;
  align-items: center;
  height: 100%;
}

/* Dropdown Menu (Company ▾) */
nav#navbar .dropdown-menu {
  display: none;
  position: absolute;
  left: 0;
  top: 100%;
  margin-top: 0;
  background: #0d0f1d;
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 12px;
  width: 210px;
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.65), 0 0 20px rgba(201, 168, 76, 0.08);
  z-index: 1000;
  padding: 10px;
  backdrop-filter: blur(12px);
  animation: megaMenuFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
/* INVISIBLE HOVER BRIDGE TO PREVENT CLOSING WHEN CURSOR MOVES DOWN */
nav#navbar .dropdown-menu::before,
nav#navbar .mega-menu::before {
  content: "";
  position: absolute;
  top: -36px;
  left: -50px;
  right: -50px;
  height: 36px;
  background: transparent;
}
nav#navbar .dropdown-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 14px;
  font-size: 0.88rem;
  font-weight: 500;
  color: var(--muted, #a0a6b8) !important;
  text-decoration: none;
  border-radius: 8px;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  text-align: left;
  border: 1px solid transparent;
}
nav#navbar .dropdown-item:hover {
  background: rgba(255, 255, 255, 0.04);
  color: #ffffff !important;
  border-color: rgba(201, 168, 76, 0.25);
  transform: translateX(4px);
}
nav#navbar .nav-dropdown-wrap:hover .dropdown-menu,
nav#navbar .nav-dropdown-wrap.active .dropdown-menu {
  display: block;
}

/* Mega Menu (Solutions ▾) */
nav#navbar .mega-menu {
  display: none;
  position: absolute;
  left: -220px;
  top: 100%;
  margin-top: 0;
  background: #0d0f1d;
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 16px;
  width: 760px;
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.75), 0 0 30px rgba(201, 168, 76, 0.1);
  z-index: 1000;
  padding: 26px;
  backdrop-filter: blur(14px);
  text-align: left;
  animation: megaMenuFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
@keyframes megaMenuFadeIn {
  0% {
    opacity: 0;
    transform: translateY(8px) scale(0.98);
  }
  100% {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}
nav#navbar .nav-dropdown-wrap:hover .mega-menu,
nav#navbar .nav-dropdown-wrap.active .mega-menu,
nav#navbar .mega-menu:hover {
  display: block;
}
nav#navbar .mega-menu-inner {
  display: grid;
  grid-template-columns: 1.1fr 1.1fr 1.25fr;
  gap: 22px;
}
nav#navbar .mega-column {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
nav#navbar .mega-title {
  font-size: 0.72rem;
  color: var(--gold-bright, #ffd700);
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  padding-bottom: 8px;
  margin-bottom: 6px;
  display: flex;
  align-items: center;
  gap: 6px;
}
nav#navbar .mega-title::before {
  content: "";
  display: inline-block;
  width: 6px;
  height: 6px;
  background: var(--gold, #c9a84c);
  border-radius: 50%;
  box-shadow: 0 0 6px var(--gold, #c9a84c);
}

/* Beautified Mega Menu Items & Hover Animations */
nav#navbar .mega-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 11px 12px;
  border-radius: 10px;
  text-decoration: none;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  text-align: left;
  border: 1px solid transparent;
  background: transparent;
}
nav#navbar .mega-item:hover {
  background: rgba(255, 255, 255, 0.035);
  border-color: rgba(201, 168, 76, 0.3);
  transform: translateX(6px);
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.35), inset 0 0 12px rgba(201, 168, 76, 0.05);
}
nav#navbar .mega-icon {
  font-size: 1.35rem;
  line-height: 1;
  margin-top: 1px;
  padding: 8px;
  background: rgba(255, 255, 255, 0.03);
  border-radius: 8px;
  border: 1px solid rgba(255, 255, 255, 0.06);
  transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.3s, border-color 0.3s;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 38px;
  height: 38px;
}
nav#navbar .mega-item:hover .mega-icon {
  transform: scale(1.06);
  background: rgba(201, 168, 76, 0.12);
  border-color: rgba(201, 168, 76, 0.45);
}
nav#navbar .mega-name {
  font-size: 0.88rem;
  font-weight: 600;
  color: #ffffff;
  margin-bottom: 3px;
  transition: color 0.2s;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
nav#navbar .mega-item:hover .mega-name {
  color: #ffd700;
}
/* Animated arrow inside mega name on hover */
nav#navbar .mega-arrow {
  opacity: 0;
  transform: translateX(-6px);
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  color: #ffd700;
  font-size: 0.85rem;
}
nav#navbar .mega-item:hover .mega-arrow {
  opacity: 1;
  transform: translateX(0);
}
nav#navbar .mega-desc {
  font-size: 0.74rem;
  color: var(--muted, #a0a6b8);
  line-height: 1.38;
  transition: color 0.2s;
}
nav#navbar .mega-item:hover .mega-desc {
  color: #d0d6e8;
}

/* Featured Column inside Mega Menu */
nav#navbar .featured-column {
  background: linear-gradient(145deg, rgba(255, 255, 255, 0.02), rgba(201, 168, 76, 0.03));
  border-radius: 12px;
  padding: 18px;
  border: 1px solid rgba(255, 255, 255, 0.06);
  display: flex;
  flex-direction: column;
}
nav#navbar .mega-promo {
  margin-top: auto;
  padding-top: 14px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}
nav#navbar .promo-text {
  font-size: 0.78rem;
  color: #ffffff;
  margin-bottom: 12px;
  font-weight: 500;
  line-height: 1.4;
}

/* ══════════════════════════════════════════
   LASER LOADING PROGRESS BAR IN HEADER BOTTOM
══════════════════════════════════════════ */
#progress-bar-wrap {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 2.5px;
  background: rgba(255, 255, 255, 0.05);
  overflow: hidden;
  z-index: 100000;
  pointer-events: none !important;
}
#progress-bar {
  height: 100%;
  width: 0%;
  background: linear-gradient(90deg, #ffd700, #c9a84c, #00d4a8, #4c6fff, #ffd700);
  background-size: 200% 100%;
  animation: gradientShift 2.5s linear infinite;
  box-shadow: 0 0 12px rgba(255, 215, 0, 0.85), 0 0 6px rgba(0, 212, 168, 0.6);
  transition: width 0.08s ease-out;
  pointer-events: none !important;
}
@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  100% { background-position: 200% 50%; }
}

/* ══════════════════════════════════════════
   DROPDOWN & MEGA MENU Z-INDEX FIX
══════════════════════════════════════════ */
nav#navbar .dropdown-menu,
nav#navbar .mega-menu {
  z-index: 100005 !important;
}
nav#navbar .dropdown-menu::before,
nav#navbar .mega-menu::before {
  content: "";
  position: absolute;
  top: -30px;
  left: -40px;
  right: -40px;
  height: 35px;
  background: transparent;
  pointer-events: auto !important;
}

/* ══════════════════════════════════════════
   MOBILE NAV BURGER & OPTIMIZED DRAWER MENU
══════════════════════════════════════════ */
nav#navbar .nav-burger {
  display: none;
  flex-direction: column;
  gap: 5px;
  background: none;
  border: none;
  cursor: pointer;
  padding: 8px;
  z-index: 100003;
}
nav#navbar .nav-burger span {
  display: block;
  width: 22px;
  height: 2px;
  background: #ffffff;
  border-radius: 2px;
  transition: all 0.3s;
}
nav#navbar .nav-burger.open span:nth-child(1) {
  transform: rotate(45deg) translate(5px, 5px);
}
nav#navbar .nav-burger.open span:nth-child(2) {
  opacity: 0;
}
nav#navbar .nav-burger.open span:nth-child(3) {
  transform: rotate(-45deg) translate(5px, -5px);
}

.mobile-menu-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.72);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
  z-index: 100001;
  opacity: 0;
  pointer-events: none;
  visibility: hidden;
  transition: opacity 0.3s ease, visibility 0.3s ease;
}
.mobile-menu-backdrop.open {
  opacity: 1;
  pointer-events: auto;
  visibility: visible;
}
.mobile-menu {
  display: none !important;
  position: fixed;
  top: 0;
  right: 0;
  bottom: 0;
  width: min(380px, 88vw);
  background: #090c17;
  border-left: 1px solid rgba(255, 255, 255, 0.1);
  z-index: 100002;
  flex-direction: column;
  transform: translateX(100%);
  transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease;
  box-shadow: -10px 0 40px rgba(0,0,0,0.8);
  padding: 0 !important;
  opacity: 0;
  visibility: hidden;
  pointer-events: none;
}
@media (max-width: 860px) {
  .mobile-menu.open {
    display: flex !important;
    transform: translateX(0);
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
  }
}
@media (min-width: 861px) {
  .mobile-menu,
  .mobile-menu-backdrop {
    display: none !important;
    pointer-events: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
  }
}
.mobile-menu-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  background: rgba(13, 15, 29, 0.95);
}
.mobile-close-btn {
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.1);
  color: #fff;
  width: 34px;
  height: 34px;
  border-radius: 8px;
  font-size: 1rem;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
}
.mobile-close-btn:hover {
  background: rgba(201, 168, 76, 0.15);
  border-color: rgba(201, 168, 76, 0.3);
}
.mobile-menu-inner {
  flex: 1;
  overflow-y: auto;
  padding: 16px 20px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  width: 100% !important;
  max-width: 100% !important;
  margin: 0 !important;
}
.mobile-accordion {
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 10px;
  overflow: hidden;
}
.mobile-accordion-trigger {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 14px;
  color: #ffffff;
  font-weight: 600;
  font-size: 0.96rem;
  cursor: pointer;
  text-decoration: none;
  background: rgba(255, 255, 255, 0.02);
  border-radius: 8px;
  transition: background 0.2s;
}
.mobile-accordion-trigger:hover {
  background: rgba(255, 255, 255, 0.05);
}
.mobile-accordion-trigger span.arrow {
  font-size: 0.75rem;
  transition: transform 0.3s ease;
  color: var(--gold, #c9a84c);
}
.mobile-accordion.open .mobile-accordion-trigger span.arrow {
  transform: rotate(180deg);
}
.mobile-accordion-content {
  display: none;
  padding: 6px 4px 10px;
  flex-direction: column;
  gap: 5px;
}
.mobile-accordion.open .mobile-accordion-content {
  display: flex;
}
.mobile-mega-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 8px 12px;
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.025);
  border: 1px solid rgba(255, 255, 255, 0.05);
  text-decoration: none;
  transition: all 0.2s;
  height: 40px;
}
.mobile-mega-item:active, .mobile-mega-item:hover {
  background: rgba(201, 168, 76, 0.12);
  border-color: rgba(201, 168, 76, 0.3);
}
.mobile-mega-left {
  display: flex;
  align-items: center;
  gap: 10px;
}
.mobile-mega-icon {
  font-size: 1.1rem;
  width: 28px;
  height: 28px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 6px;
  background: rgba(255,255,255,0.05);
  flex-shrink: 0;
}
.mobile-mega-title {
  font-size: 0.86rem;
  font-weight: 600;
  color: #ffffff;
}
.mobile-mega-arrow {
  color: var(--muted, #a0a6b8);
  font-size: 0.85rem;
  transition: transform 0.2s;
}
.mobile-mega-item:hover .mobile-mega-arrow {
  color: var(--gold, #c9a84c);
  transform: translateX(2px);
}
.mobile-menu-cta {
  padding: 16px 20px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  background: rgba(13, 15, 29, 0.95);
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.mobile-login-row {
  display: flex;
  gap: 10px;
  width: 100%;
}
.mobile-login-row .btn-ghost {
  flex: 1;
  text-align: center;
  border: 1px solid rgba(201, 168, 76, 0.35);
  color: var(--gold, #c9a84c);
  padding: 10px;
  border-radius: 6px;
  text-decoration: none;
}
@media (max-width: 860px) {
  nav#navbar {
    padding: 0 16px !important;
    width: 100vw !important;
    max-width: 100vw !important;
    left: 0 !important;
    right: auto !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
  }
  nav#navbar .nav-links, nav#navbar .nav-cta {
    display: none !important;
  }
  nav#navbar .nav-burger {
    display: flex !important;
    margin-left: auto !important;
    flex-shrink: 0 !important;
    position: relative !important;
    right: 0 !important;
  }
}
/* Ensure top spacing for non-landing pages */
body:not(.landing-page) .main-wrap,
body:not(.landing-page) .section-wrap,
body:not(.landing-page) .page-hero-inner {
  padding-top: 76px !important;
}

/* ══════════════════════════════════════════
   GLOWING EDGE CARD EFFECT (INTERACTIVE MESH)
══════════════════════════════════════════ */
.module-card, .testi-card, .stat-card, .home-blog-card, .mob-feat, .pain-card, .bento-item, .bento-card, .feature-card, .feat-point, .pricing-card, .plan-card, .laser-widget, .glowing-edge-card, .blog-card, .careers-card, .c-channel-card, .c-dept-card, .c-sla-card, .custom--card, .glass-card-solid, .glass-card-static, .kb-card, .lux-card, .media-card, .metric-card, .mission-card, .mobile-card, .related-card, .role-card, .room-card, .sol-cta-card, .testimonial-card-premium, .tier-card {
  --glow-sens: 20;
  --color-sens: 35;
  --pointer-x: 50%;
  --pointer-y: 50%;
  --pointer-deg: 45deg;
  --pointer-d: 0;
  --glowing-bg: rgba(20, 27, 56, 0.95);
  position: relative !important;
  z-index: 1;
}

/* Light Mode Section Card Overrides */
.stat-card, .pain-card, .home-blog-card, .mob-feat, .feature-card, .feat-point, .mobile-feat-card, .blog-card, .careers-card, .c-channel-card, .c-dept-card, .c-sla-card, .kb-card, .lux-card, .mission-card, .mobile-card, .role-card, .related-card {
  --glowing-bg: #FFFFFF;
}

/* Ensure direct children sit cleanly on top of the mesh border/bg layers */
.module-card > *:not([class*="glowing-card-"]),
.testi-card > *:not([class*="glowing-card-"]),
.stat-card > *:not([class*="glowing-card-"]),
.home-blog-card > *:not([class*="glowing-card-"]),
.mob-feat > *:not([class*="glowing-card-"]),
.pain-card > *:not([class*="glowing-card-"]),
.bento-item > *:not([class*="glowing-card-"]),
.bento-card > *:not([class*="glowing-card-"]),
.feature-card > *:not([class*="glowing-card-"]),
.feat-point > *:not([class*="glowing-card-"]),
.pricing-card > *:not([class*="glowing-card-"]),
.plan-card > *:not([class*="glowing-card-"]),
.laser-widget > *:not([class*="glowing-card-"]),
.glowing-edge-card > *:not([class*="glowing-card-"]),
.blog-card > *:not([class*="glowing-card-"]),
.careers-card > *:not([class*="glowing-card-"]),
.c-channel-card > *:not([class*="glowing-card-"]),
.c-dept-card > *:not([class*="glowing-card-"]),
.c-sla-card > *:not([class*="glowing-card-"]),
.custom--card > *:not([class*="glowing-card-"]),
.glass-card-solid > *:not([class*="glowing-card-"]),
.glass-card-static > *:not([class*="glowing-card-"]),
.kb-card > *:not([class*="glowing-card-"]),
.lux-card > *:not([class*="glowing-card-"]),
.media-card > *:not([class*="glowing-card-"]),
.metric-card > *:not([class*="glowing-card-"]),
.mission-card > *:not([class*="glowing-card-"]),
.mobile-card > *:not([class*="glowing-card-"]),
.related-card > *:not([class*="glowing-card-"]),
.role-card > *:not([class*="glowing-card-"]),
.room-card > *:not([class*="glowing-card-"]),
.sol-cta-card > *:not([class*="glowing-card-"]),
.testimonial-card-premium > *:not([class*="glowing-card-"]),
.tier-card > *:not([class*="glowing-card-"]) {
  position: relative;
  z-index: 2;
}

/* ── MESH BORDER LAYER ── */
.glowing-card-mesh-border {
  position: absolute;
  inset: 0;
  border-radius: inherit;
  z-index: 0;
  border: 1.5px solid transparent;
  pointer-events: none;
  background:
    linear-gradient(var(--glowing-bg) 0 100%) padding-box,
    linear-gradient(rgb(255 255 255 / 0%) 0% 100%) border-box,
    radial-gradient(at 80% 55%, hsla(268,100%,76%,1) 0px, transparent 50%) border-box,
    radial-gradient(at 69% 34%, hsla(349,100%,74%,1) 0px, transparent 50%) border-box,
    radial-gradient(at 8% 6%, hsla(136,100%,78%,1) 0px, transparent 50%) border-box,
    radial-gradient(at 41% 38%, hsla(192,100%,64%,1) 0px, transparent 50%) border-box,
    radial-gradient(at 86% 85%, hsla(186,100%,74%,1) 0px, transparent 50%) border-box,
    radial-gradient(at 82% 18%, hsla(52,100%,65%,1) 0px, transparent 50%) border-box,
    radial-gradient(at 51% 4%, hsla(12,100%,72%,1) 0px, transparent 50%) border-box,
    linear-gradient(135deg, #ffd700, #c9a84c, #00d4a8, #4c6fff) border-box;
  opacity: calc((var(--pointer-d, 0) - var(--color-sens, 35)) / (100 - var(--color-sens, 35)));
  mask-image: conic-gradient(from var(--pointer-deg, 45deg) at center, black 25%, transparent 40%, transparent 60%, black 75%);
  -webkit-mask-image: conic-gradient(from var(--pointer-deg, 45deg) at center, black 25%, transparent 40%, transparent 60%, black 75%);
  transition: opacity 0.2s ease-out;
}

/* ── MESH BG LAYER ── */
.glowing-card-mesh-bg {
  position: absolute;
  inset: 0;
  border-radius: inherit;
  z-index: 0;
  pointer-events: none;
  background:
    radial-gradient(at 80% 55%, hsla(268,100%,76%,0.35) 0px, transparent 50%) padding-box,
    radial-gradient(at 69% 34%, hsla(349,100%,74%,0.35) 0px, transparent 50%) padding-box,
    radial-gradient(at 8% 6%, hsla(136,100%,78%,0.35) 0px, transparent 50%) padding-box,
    radial-gradient(at 41% 38%, hsla(192,100%,64%,0.35) 0px, transparent 50%) padding-box,
    radial-gradient(at 86% 85%, hsla(186,100%,74%,0.35) 0px, transparent 50%) padding-box,
    radial-gradient(at 82% 18%, hsla(52,100%,65%,0.35) 0px, transparent 50%) padding-box,
    radial-gradient(at 51% 4%, hsla(12,100%,72%,0.35) 0px, transparent 50%) padding-box;
  mask-image:
    linear-gradient(to bottom, black, black),
    radial-gradient(ellipse at 50% 50%, black 40%, transparent 65%),
    conic-gradient(from var(--pointer-deg, 45deg) at center, transparent 5%, black 15%, black 85%, transparent 95%);
  -webkit-mask-image:
    linear-gradient(to bottom, black, black),
    radial-gradient(ellipse at 50% 50%, black 40%, transparent 65%),
    conic-gradient(from var(--pointer-deg, 45deg) at center, transparent 5%, black 15%, black 85%, transparent 95%);
  mask-composite: exclude;
  -webkit-mask-composite: destination-out;
  opacity: calc((var(--pointer-d, 0) - var(--color-sens, 35)) / (100 - var(--color-sens, 35)));
  transition: opacity 0.2s ease-out;
}

/* ── OUTER GLOW RING ── */
.glowing-card-glow {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 0;
  border-radius: inherit;
  mask-image: conic-gradient(from var(--pointer-deg, 45deg) at center, black 2.5%, transparent 10%, transparent 90%, black 97.5%);
  -webkit-mask-image: conic-gradient(from var(--pointer-deg, 45deg) at center, black 2.5%, transparent 10%, transparent 90%, black 97.5%);
  opacity: calc((var(--pointer-d, 0) - var(--glow-sens, 20)) / (100 - var(--glow-sens, 20)));
  transition: opacity 0.2s ease-out;
}
.glowing-card-glow::before {
  content: "";
  position: absolute;
  inset: -1.5px;
  border-radius: inherit;
  box-shadow: 
    inset 0 0 0 1px rgba(201, 168, 76, 0.85),
    inset 0 0 8px 0 rgba(0, 212, 168, 0.45),
    0 0 16px 2px rgba(201, 168, 76, 0.5),
    0 0 28px 4px rgba(76, 111, 255, 0.4);
}
</style>

<nav id="navbar">
  <a href="{{ route('home') }}" class="nav-logo">
    <img src="{{ siteLogo() }}" alt="PixelGo HMS" style="height:34px;flex-shrink:0">
  </a>
  <div class="nav-links" id="navLinks">
    <!-- Solutions Mega Menu Trigger -->
    <div class="nav-dropdown-wrap" id="solutionsDropdownWrap">
      <a href="javascript:void(0)" class="nav-dropdown-trigger">Solutions ▾</a>
      <div class="mega-menu" id="solutionsMegaMenu">
        <div class="mega-menu-inner">
          <div class="mega-column">
            <div class="mega-title">Core Modules</div>
            <a href="{{ route('solutions.hotels') }}" class="mega-item">
              <span class="mega-icon">🛎️</span>
              <div style="flex: 1;">
                <div class="mega-name"><span>Hotel PMS</span><span class="mega-arrow">→</span></div>
                <div class="mega-desc">Full hotel desk operations & daily booking engine</div>
              </div>
            </a>
            <a href="{{ route('solutions.restaurant') }}" class="mega-item">
              <span class="mega-icon">🍽️</span>
              <div style="flex: 1;">
                <div class="mega-name"><span>Restaurant POS</span><span class="mega-arrow">→</span></div>
                <div class="mega-desc">Kitchen Order Tickets (KOT) & table management</div>
              </div>
            </a>
            <a href="{{ route('solutions.bar') }}" class="mega-item">
              <span class="mega-icon">🍺</span>
              <div style="flex: 1;">
                <div class="mega-name"><span>Bar Operations</span><span class="mega-arrow">→</span></div>
                <div class="mega-desc">Excise stock logging & drink counter billing</div>
              </div>
            </a>
          </div>
          <div class="mega-column">
            <div class="mega-title">Specialty Modules</div>
            <a href="{{ route('solutions.banquet') }}" class="mega-item">
              <span class="mega-icon">🎪</span>
              <div style="flex: 1;">
                <div class="mega-name"><span>Banquet &amp; Events</span><span class="mega-arrow">→</span></div>
                <div class="mega-desc">Event booking layouts, catering details &amp; BEO logs</div>
              </div>
            </a>
            <a href="{{ route('solutions.resort') }}" class="mega-item">
              <span class="mega-icon">🏞️</span>
              <div style="flex: 1;">
                <div class="mega-name"><span>Resort &amp; Day Use</span><span class="mega-arrow">→</span></div>
                <div class="mega-desc">Activities scheduler, packages &amp; zone billing</div>
              </div>
            </a>
            <a href="{{ route('marketing.show', 'mobile-app') }}" class="mega-item">
              <span class="mega-icon">📱</span>
              <div style="flex: 1;">
                <div class="mega-name"><span>Flutter Mobile App</span><span class="mega-arrow">→</span></div>
                <div class="mega-desc">Manage entire hotel operations from your phone</div>
              </div>
            </a>
          </div>
          <div class="mega-column featured-column">
            <div class="mega-title">Why PixelGo</div>
            <a href="{{ route('marketing.show', 'analytics-dashboard') }}" class="mega-item" style="padding: 10px 8px;">
              <span class="mega-icon">📊</span>
              <div style="flex: 1;">
                <div class="mega-name"><span>Analytics &amp; AI</span><span class="mega-arrow">→</span></div>
                <div class="mega-desc">Live occupancy trends &amp; profit tracking</div>
              </div>
            </a>
            <div class="mega-promo">
              <div class="promo-text">Ready to unify your business operations?</div>
              <a href="{{ route('vendor.request') }}" class="btn-primary" style="padding: 8px 16px; font-size: 0.8rem; color:#ffffff !important; display:inline-block;">Register Business</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Company Dropdown Trigger -->
    <div class="nav-dropdown-wrap" id="companyDropdownWrap">
      <a href="javascript:void(0)" class="nav-dropdown-trigger">Company ▾</a>
      <div class="dropdown-menu" id="companyDropdownMenu">
        <a href="{{ route('marketing.show', 'about') }}" class="dropdown-item">
          <span>🏢</span><span>About Us</span>
        </a>
        <a href="{{ route('marketing.show', 'careers') }}" class="dropdown-item">
          <span>💼</span><span>Careers</span>
        </a>
        <a href="{{ route('marketing.show', 'partner-program') }}" class="dropdown-item">
          <span>🤝</span><span>Partner Program</span>
        </a>
        <a href="{{ route('contact') }}" class="dropdown-item">
          <span>✉️</span><span>Contact Us</span>
        </a>
      </div>
    </div>

    <a href="{{ route('home') }}#comparison">Why PixelGo</a>
    <a href="{{ route('blog.index') }}">Blog</a>
  </div>
  <div class="nav-cta" id="navCta">
    <a href="{{ route('owner.login') }}" class="btn-ghost">Vendor Login</a>
    <a href="{{ route('reseller.login') }}" class="btn-ghost reseller-login-btn" style="border-color:rgba(0,212,168,0.25);color:#00d4a8 !important">Reseller Login</a>
  </div>
  <button class="nav-burger" id="burgerBtn" aria-label="Menu" onclick="toggleMobileDrawer()">
    <span></span><span></span><span></span>
  </button>
  <div id="progress-bar-wrap">
      <div id="progress-bar"></div>
  </div>
</nav>

<div class="mobile-menu-backdrop" id="mobileBackdrop" onclick="closeMobileDrawer()"></div>

<div class="mobile-menu" id="mobileMenu">
  <div class="mobile-menu-header">
    <div style="display:flex;align-items:center;gap:10px;">
      <span style="font-family:var(--font-display);font-size:1.15rem;font-weight:700;color:#fff;">PixelGo</span>
      <span style="font-size:0.68rem;padding:2px 6px;border-radius:4px;background:rgba(201,168,76,0.18);color:var(--gold);font-weight:700;">HMS OS</span>
    </div>
    <button class="mobile-close-btn" onclick="closeMobileDrawer()" aria-label="Close menu">✕</button>
  </div>

  <div class="mobile-menu-inner">
    <!-- Solutions Single-Open Accordion -->
    <div class="mobile-accordion" id="mobileSolutionsAcc">
      <div class="mobile-accordion-trigger" onclick="toggleMobileAccordion('mobileSolutionsAcc')">
        <span>Solutions</span>
        <span class="arrow">▼</span>
      </div>
      <div class="mobile-accordion-content">
        <div style="font-size:0.65rem;color:var(--gold-bright, #ffd700);font-weight:700;text-transform:uppercase;letter-spacing:0.1em;margin:4px 0 2px 4px;">Core Modules</div>
        <a href="{{ route('solutions.hotels') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">🛎️</span>
            <span class="mobile-mega-title">Hotel PMS</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>
        <a href="{{ route('solutions.restaurant') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">🍽️</span>
            <span class="mobile-mega-title">Restaurant POS</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>
        <a href="{{ route('solutions.bar') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">🍺</span>
            <span class="mobile-mega-title">Bar Operations</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>

        <div style="font-size:0.65rem;color:var(--gold-bright, #ffd700);font-weight:700;text-transform:uppercase;letter-spacing:0.1em;margin:8px 0 2px 4px;">Specialty Modules</div>
        <a href="{{ route('solutions.banquet') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">🎪</span>
            <span class="mobile-mega-title">Banquet &amp; Events</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>
        <a href="{{ route('solutions.resort') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">🏞️</span>
            <span class="mobile-mega-title">Resort &amp; Day Use</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>
        <a href="{{ route('marketing.show', 'mobile-app') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">📱</span>
            <span class="mobile-mega-title">Flutter Mobile App</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>

        <div style="font-size:0.65rem;color:var(--gold-bright, #ffd700);font-weight:700;text-transform:uppercase;letter-spacing:0.1em;margin:8px 0 2px 4px;">Why PixelGo</div>
        <a href="{{ route('marketing.show', 'analytics-dashboard') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">📊</span>
            <span class="mobile-mega-title">Analytics &amp; AI</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>
      </div>
    </div>

    <!-- Company Single-Open Accordion -->
    <div class="mobile-accordion" id="mobileCompanyAcc">
      <div class="mobile-accordion-trigger" onclick="toggleMobileAccordion('mobileCompanyAcc')">
        <span>Company</span>
        <span class="arrow">▼</span>
      </div>
      <div class="mobile-accordion-content">
        <a href="{{ route('marketing.show', 'about') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">🏢</span>
            <span class="mobile-mega-title">About Us</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>
        <a href="{{ route('marketing.show', 'careers') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">💼</span>
            <span class="mobile-mega-title">Careers</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>
        <a href="{{ route('marketing.show', 'partner-program') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">🤝</span>
            <span class="mobile-mega-title">Partner Program</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>
        <a href="{{ route('contact') }}" class="mobile-mega-item">
          <div class="mobile-mega-left">
            <span class="mobile-mega-icon">✉️</span>
            <span class="mobile-mega-title">Contact Us</span>
          </div>
          <span class="mobile-mega-arrow">›</span>
        </a>
      </div>
    </div>

    <a href="{{ route('home') }}#comparison" class="mobile-accordion-trigger" style="text-decoration:none;">
      <span>Why PixelGo</span>
      <span class="mobile-mega-arrow">›</span>
    </a>
    <a href="{{ route('blog.index') }}" class="mobile-accordion-trigger" style="text-decoration:none;">
      <span>Blog</span>
      <span class="mobile-mega-arrow">›</span>
    </a>
  </div>

  <div class="mobile-menu-cta">
    <div class="mobile-login-row">
      <a href="{{ route('owner.login') }}" class="btn-ghost">Vendor Login</a>
      <a href="{{ route('reseller.login') }}" class="btn-ghost reseller-login-btn" style="border-color:rgba(0,212,168,0.25);color:#00d4a8 !important">Reseller Login</a>
    </div>
    <a href="{{ route('vendor.request') }}" class="btn-primary" style="color: #ffffff !important; text-align: center; padding: 12px; font-size: 0.95rem;">Register Business</a>
  </div>
</div>

<script>
(function() {
  window.toggleMobileDrawer = function() {
    const drawer = document.getElementById('mobileMenu');
    const backdrop = document.getElementById('mobileBackdrop');
    const burger = document.getElementById('burgerBtn');
    if (!drawer) return;
    const isOpen = drawer.classList.contains('open');
    if (isOpen) {
      closeMobileDrawer();
    } else {
      drawer.classList.add('open');
      if (backdrop) backdrop.classList.add('open');
      if (burger) burger.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
  };

  window.closeMobileDrawer = function() {
    const drawer = document.getElementById('mobileMenu');
    const backdrop = document.getElementById('mobileBackdrop');
    const burger = document.getElementById('burgerBtn');
    if (drawer) drawer.classList.remove('open');
    if (backdrop) backdrop.classList.remove('open');
    if (burger) burger.classList.remove('open');
    document.body.style.overflow = '';
  };

  window.toggleMobileAccordion = function(accId) {
    const target = document.getElementById(accId);
    if (!target) return;
    const allAccs = document.querySelectorAll('.mobile-accordion');
    allAccs.forEach(acc => {
      if (acc !== target) {
        acc.classList.remove('open');
      }
    });
    target.classList.toggle('open');
  };
  // ── 1. LASER SCROLL & LOADING PROGRESS BAR ──
  function updateScrollProgress() {
    const progressBar = document.getElementById('progress-bar');
    if (!progressBar) return;
    const scrolled = window.scrollY || document.documentElement.scrollTop || 0;
    const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    const percentage = Math.min(100, Math.max(0, (scrolled / maxScroll) * 100));
    progressBar.style.width = percentage + '%';
  }
  window.addEventListener('scroll', updateScrollProgress, { passive: true });
  window.addEventListener('resize', updateScrollProgress, { passive: true });
  document.addEventListener('DOMContentLoaded', updateScrollProgress);
  updateScrollProgress();

  // ── 2. HOVER INTENT & ZERO-GAP PREVENT CLOSE GUARD ──
  function setupDropdownGuard(wrapId, menuId) {
    const wrap = document.getElementById(wrapId);
    const menu = document.getElementById(menuId);
    if (!wrap || !menu) return;

    let closeTimer = null;

    wrap.addEventListener('mouseenter', function() {
      if (closeTimer) {
        clearTimeout(closeTimer);
        closeTimer = null;
      }
      wrap.classList.add('active');
      menu.style.display = 'block';
    });

    wrap.addEventListener('mouseleave', function() {
      closeTimer = setTimeout(function() {
        wrap.classList.remove('active');
        menu.style.display = 'none';
      }, 380); // 380ms buffer allows smooth diagonal mouse movement to items without menu closing!
    });

    menu.addEventListener('mouseenter', function() {
      if (closeTimer) {
        clearTimeout(closeTimer);
        closeTimer = null;
      }
      wrap.classList.add('active');
      menu.style.display = 'block';
    });

    menu.addEventListener('mouseleave', function() {
      closeTimer = setTimeout(function() {
        wrap.classList.remove('active');
        menu.style.display = 'none';
      }, 380);
    });
  }

  // Initialize both Solutions and Company dropdown guards
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      setupDropdownGuard('solutionsDropdownWrap', 'solutionsMegaMenu');
      setupDropdownGuard('companyDropdownWrap', 'companyDropdownMenu');
      initGlowingEdgeCards();
    });
  } else {
    setupDropdownGuard('solutionsDropdownWrap', 'solutionsMegaMenu');
    setupDropdownGuard('companyDropdownWrap', 'companyDropdownMenu');
    initGlowingEdgeCards();
  }

  function initGlowingEdgeCards() {
    const cardSelector = '.module-card, .testi-card, .stat-card, .home-blog-card, .mob-feat, .pain-card, .bento-item, .bento-card, .feature-card, .feat-point, .pricing-card, .plan-card, .laser-widget, .glowing-edge-card, .blog-card, .careers-card, .c-channel-card, .c-dept-card, .c-sla-card, .custom--card, .glass-card-solid, .glass-card-static, .kb-card, .lux-card, .media-card, .metric-card, .mission-card, .mobile-card, .related-card, .role-card, .room-card, .sol-cta-card, .testimonial-card-premium, .tier-card';
    const cards = document.querySelectorAll(cardSelector);
    
    cards.forEach(card => {
      if (!card.querySelector('.glowing-card-mesh-border')) {
        const borderEl = document.createElement('div');
        borderEl.className = 'glowing-card-mesh-border';
        const bgEl = document.createElement('div');
        bgEl.className = 'glowing-card-mesh-bg';
        const glowEl = document.createElement('div');
        glowEl.className = 'glowing-card-glow';
        
        card.insertBefore(glowEl, card.firstChild);
        card.insertBefore(bgEl, card.firstChild);
        card.insertBefore(borderEl, card.firstChild);
      }

      card.addEventListener('pointermove', function(e) {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        const px = Math.min(Math.max((100 / rect.width) * x, 0), 100);
        const py = Math.min(Math.max((100 / rect.height) * y, 0), 100);
        
        const cx = rect.width / 2;
        const cy = rect.height / 2;
        const dx = x - cx;
        const dy = y - cy;
        
        let k_x = dx !== 0 ? cx / Math.abs(dx) : Infinity;
        let k_y = dy !== 0 ? cy / Math.abs(dy) : Infinity;
        const edge = Math.min(Math.max((1 / Math.min(k_x, k_y)), 0), 1);

        let angleDegrees = 0;
        if (dx !== 0 || dy !== 0) {
          angleDegrees = Math.atan2(dy, dx) * (180 / Math.PI) + 90;
          if (angleDegrees < 0) angleDegrees += 360;
        }

        card.style.setProperty('--pointer-x', `${px.toFixed(2)}%`);
        card.style.setProperty('--pointer-y', `${py.toFixed(2)}%`);
        card.style.setProperty('--pointer-deg', `${angleDegrees.toFixed(2)}deg`);
        card.style.setProperty('--pointer-d', `${(edge * 100).toFixed(2)}`);
      });

      card.addEventListener('pointerleave', function() {
        card.style.setProperty('--pointer-d', '0');
      });
    });
  }
})();
</script>
