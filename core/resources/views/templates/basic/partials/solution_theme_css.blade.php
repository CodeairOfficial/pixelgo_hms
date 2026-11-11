<!-- ══════════════════════════════════════════════════════════════
     UNIVERSAL 2026 OBSIDIAN & GOLD SOLUTION THEME ENGINE
     Parallax, Motion Design, Bento Grids & Interactive Tabs
══════════════════════════════════════════════════════════════ -->
<link rel="stylesheet" href="{{ asset('assets/global/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/global/css/line-awesome.min.css') }}">
<style id="pixelgo-solution-universal-css">
:root {
  --sol-bg: #080b18;
  --sol-card: rgba(13, 15, 29, 0.78);
  --sol-card-hover: rgba(22, 26, 48, 0.9);
  --sol-border: rgba(255, 255, 255, 0.08);
  --sol-border-gold: rgba(201, 168, 76, 0.35);
  --sol-gold: #c9a84c;
  --sol-gold-bright: #ffd700;
  --sol-mint: #00d4a8;
  --sol-electric: #4c6fff;
  --sol-text: #ffffff;
  --sol-muted: #a0a6b8;
}

body {
  background: var(--sol-bg) !important;
  color: var(--sol-text) !important;
  font-family: var(--font-body, 'Inter', -apple-system, BlinkMacSystemFont, sans-serif);
  overflow-x: hidden;
}

/* ── 1. PARALLAX HERO SECTION ── */
.sol-hero {
  position: relative;
  height: auto !important;
  min-height: auto !important;
  padding: 130px 5vw 70px !important;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 40px;
  background: var(--sol-bg);
  overflow: hidden;
  border-bottom: 1px solid var(--sol-border);
}
.sol-hero::before {
  content: "";
  position: absolute;
  top: -20%;
  left: 10%;
  width: 60vw;
  height: 60vw;
  background: radial-gradient(circle, rgba(201, 168, 76, 0.08) 0%, rgba(76, 111, 255, 0.06) 50%, transparent 70%);
  filter: blur(80px);
  pointer-events: none;
  z-index: 1;
  animation: heroOrbPulse 8s ease-in-out infinite alternate;
}
@keyframes heroOrbPulse {
  0% { transform: scale(1) translate(0, 0); }
  100% { transform: scale(1.15) translate(30px, -20px); }
}
.sol-hero-grid-bg {
  position: absolute;
  inset: 0;
  background-image: radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
  background-size: 36px 36px;
  pointer-events: none;
  z-index: 1;
  opacity: 0.6;
}
.sol-hero-content {
  position: relative;
  z-index: 3;
  flex: 1.1;
  max-width: 640px;
}
.sol-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 16px;
  border-radius: 50px;
  background: rgba(201, 168, 76, 0.12);
  border: 1px solid var(--sol-border-gold);
  color: var(--sol-gold-bright);
  font-size: 0.82rem;
  font-weight: 600;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  margin-bottom: 24px;
  box-shadow: 0 0 20px rgba(201, 168, 76, 0.15);
}
.sol-hero-title {
  font-size: clamp(2.4rem, 4.5vw, 3.6rem);
  font-weight: 800;
  line-height: 1.15;
  letter-spacing: -0.03em;
  color: #ffffff;
  margin-bottom: 22px;
}
.sol-hero-title span.gradient-text {
  background: linear-gradient(135deg, #ffffff 30%, var(--sol-gold-bright) 70%, var(--sol-mint) 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}
.sol-hero-subtitle {
  font-size: clamp(1rem, 1.4vw, 1.18rem);
  color: var(--sol-muted);
  line-height: 1.65;
  margin-bottom: 36px;
}
.sol-cta-group {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 16px;
}
.btn-sol-primary {
  padding: 14px 28px;
  border-radius: 10px;
  background: linear-gradient(135deg, var(--sol-electric), #3655d4);
  color: #ffffff !important;
  font-weight: 600;
  font-size: 0.96rem;
  text-decoration: none;
  box-shadow: 0 8px 25px rgba(76, 111, 255, 0.4);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  display: inline-flex;
  align-items: center;
  gap: 8px;
  border: none;
  cursor: pointer;
}
.btn-sol-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 32px rgba(76, 111, 255, 0.6);
  background: linear-gradient(135deg, #5b7bff, var(--sol-electric));
}
.btn-sol-gold {
  padding: 14px 26px;
  border-radius: 10px;
  background: rgba(201, 168, 76, 0.12);
  border: 1px solid var(--sol-border-gold);
  color: var(--sol-gold-bright) !important;
  font-weight: 600;
  font-size: 0.96rem;
  text-decoration: none;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.btn-sol-gold:hover {
  background: rgba(201, 168, 76, 0.25);
  border-color: var(--sol-gold-bright);
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(201, 168, 76, 0.25);
}

/* Parallax Hero Mockup & Floating Glass Cards */
.sol-hero-visual {
  position: relative;
  z-index: 3;
  flex: 1.2;
  display: flex;
  justify-content: center;
  align-items: center;
}
.parallax-mockup-frame {
  position: relative;
  width: 100%;
  max-width: 620px;
  background: rgba(13, 15, 29, 0.85);
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 18px;
  padding: 24px;
  box-shadow: 0 30px 70px rgba(0, 0, 0, 0.75), 0 0 40px rgba(76, 111, 255, 0.15);
  backdrop-filter: blur(20px);
  transition: transform 0.1s ease-out;
}
.mockup-top-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-bottom: 16px;
  border-bottom: 1px solid var(--sol-border);
  margin-bottom: 20px;
}
.mockup-dots {
  display: flex;
  gap: 6px;
}
.mockup-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}
.mockup-dot.red { background: #ff5f56; }
.mockup-dot.yellow { background: #ffbd2e; }
.mockup-dot.green { background: #27c93f; }
.mockup-title-bar {
  font-size: 0.82rem;
  color: var(--sol-muted);
  font-weight: 500;
}

/* Floating Parallax Cards */
.parallax-float-card {
  position: absolute;
  background: rgba(18, 22, 43, 0.92);
  border: 1px solid rgba(201, 168, 76, 0.35);
  border-radius: 14px;
  padding: 14px 18px;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.65);
  backdrop-filter: blur(16px);
  z-index: 5;
  display: flex;
  align-items: center;
  gap: 12px;
  pointer-events: none;
}
.float-card-1 {
  top: -25px;
  right: -20px;
  animation: floatCardAnim1 6s ease-in-out infinite alternate;
}
.float-card-2 {
  bottom: -30px;
  left: -20px;
  border-color: rgba(0, 212, 168, 0.35);
  animation: floatCardAnim2 7s ease-in-out infinite alternate;
}
@keyframes floatCardAnim1 {
  0% { transform: translateY(0px) rotate(0deg); }
  100% { transform: translateY(-14px) rotate(1.5deg); }
}
@keyframes floatCardAnim2 {
  0% { transform: translateY(0px) rotate(0deg); }
  100% { transform: translateY(12px) rotate(-1.5deg); }
}

/* ── 2. 2026 BENTO GRID SECTION (`CORE CAPABILITIES`) ── */
.sol-bento-section {
  padding: 100px 5vw;
  position: relative;
  z-index: 3;
  border-bottom: 1px solid var(--sol-border);
}
.sol-section-header {
  text-align: center;
  max-width: 720px;
  margin: 0 auto 60px;
}
.sol-section-tag {
  color: var(--sol-gold-bright);
  font-size: 0.82rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  margin-bottom: 12px;
  display: block;
}
.sol-section-title {
  font-size: clamp(2rem, 3.5vw, 2.8rem);
  font-weight: 800;
  color: #ffffff;
  margin-bottom: 16px;
}
.sol-section-desc {
  font-size: 1.05rem;
  color: var(--sol-muted);
  line-height: 1.6;
}
.bento-grid {
  display: grid !important;
  grid-template-columns: repeat(2, 1fr) !important;
  gap: 28px !important;
  align-items: stretch !important;
}
.bento-card {
  background: var(--sol-card);
  border: 1px solid var(--sol-border);
  border-radius: 20px;
  padding: 32px;
  transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  position: relative;
  overflow: hidden;
  display: flex !important;
  flex-direction: column !important;
  height: 100% !important;
  grid-column: span 1 !important;
  justify-content: flex-start !important;
}
.bento-card:hover {
  background: var(--sol-card-hover);
  border-color: var(--sol-border-gold);
  transform: translateY(-6px);
  box-shadow: 0 20px 45px rgba(0, 0, 0, 0.6), inset 0 0 20px rgba(201, 168, 76, 0.05);
}
.bento-card.col-span-2 {
  grid-column: span 1 !important;
}
@media (max-width: 767px) {
  .bento-grid {
    grid-template-columns: 1fr !important;
  }
}
.bento-icon-wrap {
  width: 54px;
  height: 54px;
  border-radius: 14px;
  background: rgba(201, 168, 76, 0.12);
  border: 1px solid var(--sol-border-gold);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.6rem;
  margin-bottom: 22px;
  transition: transform 0.3s;
  flex-shrink: 0;
}
.bento-card:hover .bento-icon-wrap {
  transform: scale(1.1) rotate(6deg);
  background: rgba(201, 168, 76, 0.22);
}
.bento-title {
  font-size: 1.3rem;
  font-weight: 700;
  color: #ffffff;
  margin-bottom: 12px;
}
.bento-desc {
  font-size: 0.94rem;
  color: var(--sol-muted);
  line-height: 1.6;
  margin-bottom: 24px;
}
.bento-visual-box {
  margin-top: auto !important;
  background: rgba(8, 11, 24, 0.8) !important;
  border: 1px solid rgba(255, 255, 255, 0.08) !important;
  border-radius: 12px !important;
  padding: 16px !important;
  font-size: 0.82rem !important;
  color: #cbd5e1 !important;
  line-height: 1.5 !important;
  display: flex !important;
  flex-wrap: wrap !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 12px !important;
  width: 100% !important;
  max-width: 100% !important;
  box-sizing: border-box !important;
  word-break: break-word !important;
  overflow-wrap: break-word !important;
  text-align: center !important;
}
.bento-visual-box > div, .bento-visual-box > span {
  max-width: 100% !important;
  word-break: break-word !important;
  overflow-wrap: break-word !important;
}

/* ── 3. INTERACTIVE TABbed SHOWCASE SECTION ── */
.sol-tabs-section {
  padding: 100px 5vw;
  background: rgba(13, 15, 29, 0.4);
  position: relative;
  border-bottom: 1px solid var(--sol-border);
}
.tab-buttons-wrap {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 44px;
}
.sol-tab-btn {
  padding: 12px 24px;
  border-radius: 50px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid var(--sol-border);
  color: var(--sol-muted);
  font-weight: 600;
  font-size: 0.92rem;
  cursor: pointer;
  transition: all 0.25s;
}
.sol-tab-btn:hover {
  background: rgba(255, 255, 255, 0.08);
  color: #ffffff;
}
.sol-tab-btn.active {
  background: rgba(201, 168, 76, 0.18);
  border-color: var(--sol-gold-bright);
  color: var(--sol-gold-bright);
  box-shadow: 0 0 20px rgba(201, 168, 76, 0.25);
}
.sol-tab-pane {
  display: none;
  animation: tabPaneFade 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
.sol-tab-pane.active {
  display: block;
}
@keyframes tabPaneFade {
  0% { opacity: 0; transform: translateY(12px); }
  100% { opacity: 1; transform: translateY(0); }
}
.tab-pane-grid {
  display: grid;
  grid-template-columns: 1.1fr 1fr;
  gap: 40px;
  align-items: center;
  background: var(--sol-card);
  border: 1px solid var(--sol-border);
  border-radius: 24px;
  padding: 44px;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6);
}

/* ── 4. PARALLAX STATS BAR & CTA SECTION ── */
.sol-stats-bar {
  padding: 70px 5vw;
  background: linear-gradient(90deg, rgba(201, 168, 76, 0.08), rgba(76, 111, 255, 0.08));
  border-bottom: 1px solid var(--sol-border);
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 30px;
  text-align: center;
}
.stat-item-num {
  font-size: clamp(2.2rem, 4vw, 3.2rem);
  font-weight: 800;
  color: var(--sol-gold-bright);
  margin-bottom: 6px;
  line-height: 1;
}
.stat-item-lbl {
  font-size: 0.9rem;
  color: var(--sol-muted);
  font-weight: 500;
}

.sol-final-cta {
  padding: 110px 5vw;
  text-align: center;
  position: relative;
  overflow: hidden;
}
.sol-cta-card {
  max-width: 840px;
  margin: 0 auto;
  background: linear-gradient(135deg, rgba(13, 15, 29, 0.9), rgba(26, 31, 58, 0.95));
  border: 1px solid rgba(201, 168, 76, 0.4);
  border-radius: 28px;
  padding: 60px 40px;
  position: relative;
  box-shadow: 0 30px 80px rgba(0, 0, 0, 0.8), 0 0 50px rgba(201, 168, 76, 0.15);
}

@media (max-width: 1199px) {
  .bento-grid, .sol-stats-bar {
    grid-template-columns: repeat(2, 1fr) !important;
  }
}
@media (max-width: 860px) {
  .sol-hero {
    flex-direction: column !important;
    padding: 100px 5vw 50px !important;
    gap: 30px !important;
  }
  .sol-hero-content, .sol-hero-visual {
    width: 100% !important;
    max-width: 100% !important;
  }
  .parallax-mockup-frame {
    width: 100% !important;
    max-width: 100% !important;
  }
  .bento-grid, .sol-stats-bar, .tab-pane-grid {
    grid-template-columns: 1fr !important;
    gap: 16px !important;
  }
  .bento-card, .stat-item, .bento-card.col-span-2 {
    grid-column: span 1 !important;
    width: 100% !important;
    max-width: 100% !important;
  }
  .tab-pane-grid {
    padding: 24px !important;
  }
  .sol-cta-group {
    flex-direction: column !important;
    width: 100% !important;
  }
  .btn-sol-primary, .btn-sol-gold {
    width: 100% !important;
    justify-content: center !important;
  }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // ── A. PARALLAX MOUSE & SCROLL TRACKER ──
  const heroVisual = document.querySelector('.sol-hero-visual');
  const mockupFrame = document.querySelector('.parallax-mockup-frame');
  const floatCard1 = document.querySelector('.float-card-1');
  const floatCard2 = document.querySelector('.float-card-2');

  // Clean initialization without heavy mouse 3D transforms causing scroll lag
  if (heroVisual && mockupFrame) {
    // Static pristine presentation on scroll
  }

  // ── B. INTERACTIVE TABS SWITCHER ──
  const tabBtns = document.querySelectorAll('.sol-tab-btn');
  const tabPanes = document.querySelectorAll('.sol-tab-pane');

  tabBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      const targetId = this.getAttribute('data-tab');
      tabBtns.forEach(b => b.classList.remove('active'));
      tabPanes.forEach(p => p.classList.remove('active'));

      this.classList.add('active');
      const targetPane = document.getElementById(targetId);
      if (targetPane) targetPane.classList.add('active');
    });
  });
});
</script>
