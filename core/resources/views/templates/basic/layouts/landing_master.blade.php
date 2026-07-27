<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PixelGo HMS — India's First Hotel Operating System</title>
<meta name="description" content="Multi-vendor SaaS hospitality platform. Hotels, Restaurants, Bars, Resorts and Banquets — one unified OS.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --ink:#080B18;
  --deep:#0C1020;
  --navy:#0F1733;
  --panel:#141B38;
  --electric:#4C6FFF;
  --electric-dim:rgba(76,111,255,0.15);
  --cyan:#00BFFF;
  --mint:#00D4A8;
  --gold:#C9A84C;
  --gold-bright:#E8C46A;
  --gold-dim:rgba(201,168,76,0.12);
  --white:#FAFAF8;
  --off-white:#F0EDE6;
  --muted:#7A85A8;
  --border:rgba(255,255,255,0.07);
  --border-gold:rgba(201,168,76,0.25);
  --fd:'Cormorant Garamond',Georgia,serif;
  --fb:'DM Sans','Helvetica Neue',sans-serif;
  --ease-out:cubic-bezier(0.16,1,0.3,1);
}
html{scroll-behavior:smooth;font-size:16px;overflow-x:hidden!important;max-width:100%!important;width:100%!important;}
body{background:var(--ink);color:var(--white);font-family:var(--fb);overflow-x:hidden!important;max-width:100%!important;width:100%!important;position:relative;line-height:1.6;-webkit-font-smoothing:antialiased;}

/* ── SCROLLBAR ── */
::-webkit-scrollbar{width:5px}
::-webkit-scrollbar-track{background:var(--deep)}
::-webkit-scrollbar-thumb{background:var(--royal,#1e2f6b);border-radius:9px}

/* ── SELECTION ── */
::selection{background:var(--gold-dim);color:var(--gold-bright)}

/* ── TYPOGRAPHY ── */
.display{font-family:var(--fd);font-weight:600;line-height:1.05;letter-spacing:-0.02em}
.display-xl{font-size:clamp(3rem,7vw,7.5rem)}
.display-lg{font-size:clamp(2.2rem,5vw,5rem)}
.display-md{font-size:clamp(1.8rem,3.5vw,3.2rem)}
.display-sm{font-size:clamp(1.4rem,2.5vw,2rem)}
.label{font-size:0.72rem;font-weight:600;letter-spacing:0.18em;text-transform:uppercase;color:var(--gold)}
.gold{color:var(--gold-bright)}
.electric{color:var(--electric)}
.muted{color:var(--muted)}

/* ── GRAIN OVERLAY ── */
body::before{content:'';position:fixed;inset:0;pointer-events:none;z-index:999;opacity:0.022;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
  background-size:200px}

/* ══════════════════════════════════════════
   NAV
══════════════════════════════════════════ */
nav{position:fixed !important;top:0 !important;left:0 !important;width:100% !important;max-width:100vw !important;right:auto !important;z-index:100002 !important;padding:0 5vw;height:68px;display:flex;align-items:center;justify-content:space-between;transition:background 0.4s,border-color 0.4s;border-bottom:1px solid transparent;box-sizing:border-box !important;}
nav.scrolled{background:rgba(8,11,24,0.88);backdrop-filter:blur(16px);border-color:var(--border)}
.nav-logo{display:flex;align-items:center;gap:10px;text-decoration:none}
.logo-mark{width:34px;height:34px;background:linear-gradient(135deg,var(--gold),var(--gold-bright));border-radius:8px;display:flex;align-items:center;justify-content:center;font-family:var(--fd);font-weight:700;font-size:1.1rem;color:var(--ink);letter-spacing:-1px}
.logo-text{font-family:var(--fd);font-weight:600;font-size:1.2rem;color:var(--white);letter-spacing:-0.01em}
.logo-text span{color:var(--gold)}
.nav-links{display:flex;align-items:center;gap:2rem}
.nav-links a{color:var(--muted);text-decoration:none;font-size:0.88rem;font-weight:500;transition:color 0.2s}
.nav-links a:hover{color:var(--white)}
.nav-cta{display:flex;align-items:center;gap:12px}
.btn-ghost{background:none;border:1px solid var(--border-gold);color:var(--gold);padding:0.45rem 1.1rem;border-radius:6px;font-family:var(--fb);font-size:0.84rem;font-weight:500;cursor:pointer;transition:all 0.2s;text-decoration:none}
.btn-ghost:hover{background:var(--gold-dim);color:var(--gold-bright)}
.btn-primary{background:var(--electric);border:none;color:#fff;padding:0.48rem 1.2rem;border-radius:6px;font-family:var(--fb);font-size:0.84rem;font-weight:600;cursor:pointer;transition:all 0.25s;text-decoration:none;box-shadow:0 0 0 0 rgba(76,111,255,0)}
.btn-primary:hover{background:#3d5ee6;box-shadow:0 0 22px rgba(76,111,255,0.45);transform:translateY(-1px)}

/* ══════════════════════════════════════════
   HERO
══════════════════════════════════════════ */
.hero{min-height:auto;display:grid;grid-template-columns:1fr;align-items:center;padding:5rem 5vw 3rem;gap:4vw;position:relative;overflow:hidden;text-align:left}
.hero-bg{position:absolute;inset:0;pointer-events:none}
.orb{position:absolute;border-radius:50%;filter:blur(90px)}
.orb-1{width:55vw;height:55vw;background:radial-gradient(circle,rgba(76,111,255,0.22),transparent 70%);top:-20%;right:-15%;animation:float 25s ease-in-out infinite}
.orb-2{width:40vw;height:40vw;background:radial-gradient(circle,rgba(201,168,76,0.14),transparent 70%);bottom:-10%;left:5%;animation:float 20s ease-in-out infinite reverse;animation-delay:-8s}
.orb-3{width:28vw;height:28vw;background:radial-gradient(circle,rgba(0,191,255,0.1),transparent 70%);top:40%;left:35%;animation:float 30s ease-in-out infinite;animation-delay:-15s}
@keyframes float{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(-20px,30px) scale(1.04)}66%{transform:translate(25px,-20px) scale(0.97)}}

/* hero grid line overlay */
.hero-bg::after{content:'';position:absolute;inset:0;
  background-image:linear-gradient(rgba(255,255,255,0.025) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,0.025) 1px,transparent 1px);
  background-size:80px 80px;mask-image:radial-gradient(ellipse 80% 80% at 50% 50%,black 30%,transparent 100%)}

.hero-left{position:relative;z-index:2;padding-top:68px}
.hero-badge{display:inline-flex;align-items:center;gap:8px;border:1px solid var(--border-gold);background:var(--gold-dim);padding:0.35rem 0.9rem;border-radius:20px;margin-bottom:1.8rem;animation:fade-up 0.8s var(--ease-out) both}
.hero-badge-dot{width:6px;height:6px;background:var(--gold);border-radius:50%;box-shadow:0 0 8px var(--gold)}
.hero-badge span{font-size:0.75rem;color:var(--gold-bright);font-weight:500}
.hero-heading{animation:fade-up 0.9s var(--ease-out) 0.1s both}
.hero-heading em{color:var(--gold-bright);font-style:italic}
.hero-sub{margin-top:1.6rem;font-size:1.05rem;color:var(--muted);max-width:440px;line-height:1.75;animation:fade-up 1s var(--ease-out) 0.22s both}
.hero-actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;width:100%;max-width:400px;margin-top:2.4rem;animation:fade-up 1s var(--ease-out) 0.32s both}
.btn-lg{padding:0.75rem 0.5rem;text-align:center;font-size:0.85rem;display:flex;align-items:center;justify-content:center}
.hero-trust{display:flex;align-items:center;gap:20px;margin-top:2.8rem;animation:fade-up 1s var(--ease-out) 0.42s both}
.trust-line{width:1px;height:28px;background:var(--border)}
.trust-item{font-size:0.78rem;color:var(--muted)}
.trust-item strong{color:var(--white);display:block;font-size:1rem;font-family:var(--fd)}

/* ── HERO DASHBOARD MOCKUP ── */
.hero-right{position:relative;z-index:2;padding-top:68px;display:flex!important;align-items:center;justify-content:center;margin-top:2rem}
.dashboard-mock{background:rgba(15,23,51,0.75);border:1px solid rgba(76,111,255,0.25);border-radius:16px;padding:20px;width:100%;max-width:520px;backdrop-filter:blur(10px);animation:float-y 6s ease-in-out infinite;box-shadow:0 30px 80px rgba(0,0,0,0.5),0 0 0 1px rgba(255,255,255,0.05)}
@keyframes float-y{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.mock-topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.mock-tabs{display:flex;gap:6px}
.mock-tab{padding:4px 12px;border-radius:6px;font-size:0.7rem;font-weight:500;cursor:default}
.mock-tab.active{background:var(--electric);color:#fff}
.mock-tab:not(.active){background:rgba(255,255,255,0.05);color:var(--muted)}
.mock-switcher{padding:4px 10px;border:1px solid rgba(255,255,255,0.1);border-radius:6px;font-size:0.68rem;color:var(--muted);background:rgba(255,255,255,0.03)}

.mock-metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:14px}
.mock-metric{background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:10px;padding:10px 10px 8px}
.mock-metric-num{font-family:var(--fd);font-size:1.3rem;font-weight:600;line-height:1}
.mock-metric-lbl{font-size:0.6rem;color:var(--muted);margin-top:3px}
.m-blue{color:var(--electric)}
.m-green{color:var(--mint)}
.m-gold{color:var(--gold)}
.m-red{color:#FF6B8A}

.mock-grid{display:grid;grid-template-columns:2fr 1.4fr;gap:10px}
.mock-section-title{font-size:0.65rem;color:var(--muted);font-weight:500;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.1em}
.mock-bookings{background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:10px;padding:10px}
.mock-row{display:flex;align-items:center;justify-content:space-between;padding:5px 0;border-bottom:1px solid rgba(255,255,255,0.04)}
.mock-row:last-child{border:none}
.mock-row-name{font-size:0.68rem;color:var(--white)}
.mock-row-sub{font-size:0.58rem;color:var(--muted)}
.mock-tag{font-size:0.55rem;padding:2px 7px;border-radius:4px;font-weight:600}
.tag-daily{background:rgba(76,111,255,0.2);color:var(--electric)}
.tag-monthly{background:rgba(0,212,168,0.2);color:var(--mint)}
.tag-hourly{background:rgba(201,168,76,0.2);color:var(--gold-bright)}
.mock-amount{font-size:0.68rem;color:var(--white);font-weight:500}

.mock-chart-box{background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:10px;padding:10px}
.mock-bars{display:flex;align-items:flex-end;gap:5px;height:60px;margin-top:6px}
.mock-bar{flex:1;border-radius:3px 3px 0 0;position:relative;min-height:6px}
.bar-1{background:linear-gradient(180deg,var(--electric),rgba(76,111,255,0.3));height:70%}
.bar-2{background:linear-gradient(180deg,var(--electric),rgba(76,111,255,0.3));height:50%}
.bar-3{background:linear-gradient(180deg,var(--electric),rgba(76,111,255,0.3));height:85%}
.bar-4{background:linear-gradient(180deg,var(--gold-bright),rgba(201,168,76,0.3));height:60%}
.bar-5{background:linear-gradient(180deg,var(--electric),rgba(76,111,255,0.3));height:90%}
.bar-6{background:linear-gradient(180deg,var(--mint),rgba(0,212,168,0.3));height:75%}
.mock-chart-labels{display:flex;gap:5px;margin-top:4px}
.mock-chart-labels span{flex:1;text-align:center;font-size:0.55rem;color:var(--muted)}

.mock-status-row{display:flex;gap:6px;margin-top:10px}
.mock-status{flex:1;background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:8px;padding:8px;display:flex;align-items:center;gap:6px}
.status-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
.dot-green{background:var(--mint)}
.dot-blue{background:var(--electric)}
.dot-gold{background:var(--gold)}
.mock-status-text{font-size:0.62rem;color:var(--muted);line-height:1.3}
.mock-status-text strong{color:var(--white);display:block;font-size:0.68rem}

@keyframes fade-up{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}

/* ══════════════════════════════════════════
   MARQUEE
══════════════════════════════════════════ */
.marquee-wrap{padding:0;border-top:1px solid rgba(255,255,255,0.08);border-bottom:1px solid rgba(255,255,255,0.08);overflow:hidden;background:rgba(255,255,255,0.04)}
.marquee-track{display:flex;width:max-content;animation:marquee 60s linear infinite}
.marquee-track:hover{animation-play-state:paused}
.marquee-item{display:flex;align-items:center;gap:14px;padding:16px 40px;white-space:nowrap;font-size:0.84rem;color:rgba(255,255,255,0.65);font-weight:400;letter-spacing:0.01em}
.marquee-item strong{color:rgba(255,255,255,0.92);font-weight:600}
.marq-dot{width:5px;height:5px;background:var(--gold);border-radius:50%;flex-shrink:0;opacity:0.85}
@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}

/* ══════════════════════════════════════════
   STATS
══════════════════════════════════════════ */
.stats{padding:6rem 5vw;background:var(--white);position:relative;overflow:hidden}
.stats::before{content:'';position:absolute;top:0;left:10%;width:30%;height:2px;background:linear-gradient(90deg,transparent,var(--gold),transparent)}
.stats-inner{max-width:1200px;margin:0 auto}
.stats-eyebrow{text-align:center;margin-bottom:3rem}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:2px;background:var(--off-white);border-radius:20px;overflow:hidden;box-shadow:0 2px 40px rgba(0,0,0,0.08)}
.stat-card{background:var(--white);padding:2.8rem 2rem;text-align:center;position:relative}
.stat-card::before{content:'';position:absolute;top:0;left:50%;transform:translateX(-50%);width:40px;height:2px}
.stat-card:nth-child(1)::before{background:var(--electric)}
.stat-card:nth-child(2)::before{background:var(--gold)}
.stat-card:nth-child(3)::before{background:#00D4A8}
.stat-card:nth-child(4)::before{background:#FF6B8A}
.stat-number{font-family:var(--fd);font-size:clamp(3rem,5vw,5rem);font-weight:700;line-height:1;color:var(--ink);display:block}
.stat-number sub{font-size:0.45em;vertical-align:middle}
.stat-number sup{font-size:0.5em;vertical-align:super}
.stat-label{font-size:0.82rem;color:#6b7280;margin-top:0.5rem;font-weight:500}
.stat-sub{font-size:0.72rem;color:#9ca3af;margin-top:0.25rem}

/* ══════════════════════════════════════════
   BUSINESS MODULES
══════════════════════════════════════════ */
.modules{padding:8rem 5vw;background:var(--deep);position:relative;overflow:hidden}
.modules-bg{position:absolute;inset:0;background:radial-gradient(ellipse 60% 40% at 50% 0%,rgba(76,111,255,0.07),transparent 60%)}
.section-header{max-width:1200px;margin:0 auto 4rem;display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:flex-start}
.section-header-text{max-width:500px}
.section-desc{color:var(--muted);font-size:1rem;line-height:1.75;margin-top:2.1rem}
.module-cards{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr;gap:16px}
.module-card{background:rgba(255,255,255,0.035);border:1px solid var(--border);border-radius:16px;padding:28px;position:relative;overflow:hidden;cursor:default;transition:all 0.35s var(--ease-out)}
.module-card::before{content:'';position:absolute;inset:0;opacity:0;transition:opacity 0.35s}
.module-card:hover{transform:translateY(-4px);border-color:rgba(255,255,255,0.12)}
.module-card:hover::before{opacity:1}
.mod-hotel::before{background:radial-gradient(ellipse at 0% 0%,rgba(76,111,255,0.12),transparent 60%)}
.mod-restaurant::before{background:radial-gradient(ellipse at 0% 0%,rgba(0,212,168,0.12),transparent 60%)}
.mod-bar::before{background:radial-gradient(ellipse at 0% 0%,rgba(255,139,0,0.12),transparent 60%)}
.mod-banquet::before{background:radial-gradient(ellipse at 0% 0%,rgba(180,100,255,0.12),transparent 60%)}
.mod-resort::before{background:radial-gradient(ellipse at 0% 0%,rgba(0,191,255,0.12),transparent 60%)}
.mod-unified::before{background:radial-gradient(ellipse at 0% 0%,rgba(201,168,76,0.12),transparent 60%)}
.module-card:first-child{grid-column:1}
.module-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin-bottom:18px;position:relative;z-index:1}
.icon-hotel{background:rgba(76,111,255,0.15);box-shadow:0 0 20px rgba(76,111,255,0.2)}
.icon-restaurant{background:rgba(0,212,168,0.15);box-shadow:0 0 20px rgba(0,212,168,0.2)}
.icon-bar{background:rgba(255,139,0,0.15);box-shadow:0 0 20px rgba(255,139,0,0.2)}
.icon-banquet{background:rgba(180,100,255,0.15);box-shadow:0 0 20px rgba(180,100,255,0.2)}
.icon-resort{background:rgba(0,191,255,0.15);box-shadow:0 0 20px rgba(0,191,255,0.2)}
.icon-unified{background:rgba(201,168,76,0.15);box-shadow:0 0 20px rgba(201,168,76,0.2)}
.mod-name{font-family:var(--fd);font-size:1.4rem;font-weight:600;position:relative;z-index:1}
.mod-desc{font-size:0.85rem;color:var(--muted);margin-top:6px;line-height:1.6;position:relative;z-index:1}
.mod-features{margin-top:18px;display:flex;flex-direction:column;gap:6px;position:relative;z-index:1}
.mod-feat{display:flex;align-items:center;gap:8px;font-size:0.8rem;color:var(--muted)}
.mod-feat::before{content:'';width:4px;height:4px;border-radius:50%;background:currentColor;flex-shrink:0}
.mod-feat-hotel{color:rgba(76,111,255,0.8)}
.mod-feat-restaurant{color:rgba(0,212,168,0.8)}
.mod-feat-bar{color:rgba(255,178,0,0.8)}
.mod-feat-banquet{color:rgba(180,100,255,0.8)}
.mod-feat-resort{color:rgba(0,191,255,0.8)}
.mod-badge{display:inline-flex;align-items:center;gap:6px;margin-top:18px;font-size:0.72rem;font-weight:600;color:var(--gold-bright);background:var(--gold-dim);border:1px solid var(--border-gold);padding:4px 10px;border-radius:20px;position:relative;z-index:1}

/* ══════════════════════════════════════════
   PROBLEM (EDITORIAL)
══════════════════════════════════════════ */
.problem{padding:8rem 5vw;background:var(--off-white);position:relative;overflow:hidden}
.problem-inner{max-width:1200px;margin:0 auto}
.problem-grid{display:grid;grid-template-columns:1fr 1.2fr;gap:6vw;align-items:start;margin-top:4rem}
.problem-left .label{color:var(--electric)}
.problem-left h2{color:var(--ink);margin-top:1rem}
.problem-left p{color:#4b5563;font-size:1rem;line-height:1.8;margin-top:1.2rem;max-width:400px}
.problem-right{display:flex;flex-direction:column;gap:12px}
.pain-card{background:var(--white);border:1px solid #e5e7eb;border-radius:16px;padding:24px;display:flex;gap:20px;align-items:flex-start;transition:all 0.3s;box-shadow:0 1px 4px rgba(0,0,0,0.04)}
.pain-card:hover{box-shadow:0 8px 30px rgba(0,0,0,0.1);transform:translateX(-4px)}
.pain-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
.pain-icon.pi-1{background:#FEF3F2;box-shadow:0 0 0 1px #FECACA}
.pain-icon.pi-2{background:#FFF7ED;box-shadow:0 0 0 1px #FED7AA}
.pain-icon.pi-3{background:#F0FDF4;box-shadow:0 0 0 1px #BBF7D0}
.pain-body h4{font-size:0.95rem;font-weight:600;color:var(--ink)}
.pain-body p{font-size:0.83rem;color:#6b7280;margin-top:4px;line-height:1.65}
.problem-stat{margin-top:2rem;padding:1.8rem;background:var(--ink);border-radius:16px;display:flex;align-items:center;gap:1.5rem}
.problem-stat-num{font-family:var(--fd);font-size:4rem;font-weight:700;color:var(--gold-bright);line-height:1;flex-shrink:0}
.problem-stat-text{font-size:0.9rem;color:var(--muted);line-height:1.6}
.problem-stat-text strong{color:var(--white);font-size:1rem;display:block;margin-bottom:4px}

/* ══════════════════════════════════════════
   FEATURES (SECTION 6 - EVEN = LIGHT BG)
══════════════════════════════════════════ */
.features, .feature-section{background:var(--white, #FAFAF8) !important;color:var(--ink, #080B18) !important;padding:7rem 5vw;border-bottom:1px solid #E2E8F0 !important;position:relative;overflow:hidden}
.feature-inner{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr;align-items:center;gap:2rem}
.feat-content .label{margin-bottom:1rem}
.feat-content h2{color:var(--ink, #080B18) !important;}
.feat-content p{color:#475569 !important;font-size:1rem;line-height:1.8;margin-top:1.2rem;max-width:100%}
.feat-points{margin-top:2rem;display:flex;flex-direction:column;gap:14px}
.feat-point{display:flex;align-items:flex-start;gap:14px}
.feat-point-icon{width:36px;height:36px;background:var(--electric-dim);border:1px solid rgba(76,111,255,0.3);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:0.95rem;flex-shrink:0;margin-top:2px}
.feat-point-text h4{font-size:0.92rem;font-weight:600;color:var(--white)}
.feat-point-text p{font-size:0.8rem;color:var(--muted);margin-top:3px;line-height:1.6}

/* Feature Visuals */
.feat-visual{position:relative;display:flex;align-items:center;justify-content:center}
.booking-engine-vis{background:rgba(15,23,51,0.8);border:1px solid rgba(76,111,255,0.2);border-radius:16px;padding:24px;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,0.4)}
.booking-types{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:16px}
.booking-type{border-radius:12px;padding:16px 10px;text-align:center}
.bt-daily{background:linear-gradient(145deg,rgba(76,111,255,0.2),rgba(76,111,255,0.08));border:1px solid rgba(76,111,255,0.3)}
.bt-hourly{background:linear-gradient(145deg,rgba(201,168,76,0.2),rgba(201,168,76,0.08));border:1px solid rgba(201,168,76,0.3)}
.bt-monthly{background:linear-gradient(145deg,rgba(0,212,168,0.2),rgba(0,212,168,0.08));border:1px solid rgba(0,212,168,0.3)}
.bt-icon{font-size:1.4rem;display:block;margin-bottom:8px}
.bt-name{font-size:0.72rem;font-weight:600;display:block}
.bt-desc{font-size:0.62rem;color:var(--muted);margin-top:3px}
.bt-daily .bt-name{color:var(--electric)}
.bt-hourly .bt-name{color:var(--gold-bright)}
.bt-monthly .bt-name{color:var(--mint)}
.calendar-strip{background:rgba(255,255,255,0.04);border-radius:10px;padding:12px;display:flex;gap:6px;overflow:hidden}
.cal-day{flex:1;text-align:center;padding:6px 2px;border-radius:6px;min-width:36px}
.cal-day.booked{background:linear-gradient(180deg,var(--electric),rgba(76,111,255,0.4));padding:6px 2px;position:relative;overflow:hidden}
.cal-day.booked-gold{background:linear-gradient(180deg,rgba(201,168,76,0.5),rgba(201,168,76,0.2))}
.cal-d{font-size:0.6rem;color:var(--muted)}
.cal-n{font-size:0.75rem;font-weight:600;color:var(--white);display:block}
.cal-day.booked .cal-d,.cal-day.booked .cal-n{color:#fff}
.cal-label{font-size:0.52rem;color:rgba(255,255,255,0.8);margin-top:2px;display:block}

.pos-sync-vis{background:rgba(15,23,51,0.8);border:1px solid rgba(0,212,168,0.2);border-radius:16px;padding:24px;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,0.4)}
.sync-nodes{display:flex;align-items:center;gap:0;margin-bottom:20px;position:relative}
.sync-node{background:rgba(255,255,255,0.05);border:1px solid var(--border);border-radius:10px;padding:10px 14px;font-size:0.72rem;text-align:center;flex:1;position:relative;z-index:1}
.sync-node-name{color:var(--white);font-weight:600;display:block}
.sync-node-sub{color:var(--muted);font-size:0.6rem}
.sync-connector{flex:0.5;height:2px;background:rgba(255,255,255,0.1);position:relative;z-index:0}
.sync-connector::after{content:'▶';position:absolute;right:-3px;top:50%;transform:translateY(-50%);font-size:0.55rem;color:var(--border)}
.sync-connector.pulsing::after{content:'';position:absolute;top:0;left:0;height:100%;width:25px;background:linear-gradient(90deg,transparent,var(--mint),transparent);animation:sync-flow-pulse 0.8s linear 1}
@keyframes sync-flow-pulse{0%{left:-25px}100%{left:100%}}
.sync-node{transition:all 0.4s ease}
.sync-node.active-glow{transform:translateY(-2px)}
#nodeRestaurant.active-glow{background:rgba(255,107,138,0.12);border-color:#FF6B8A;box-shadow:0 0 15px rgba(255,107,138,0.3)}
#nodePOS.active-glow{background:rgba(201,168,76,0.12);border-color:var(--gold-bright);box-shadow:0 0 15px rgba(201,168,76,0.3)}
#nodeRoom.active-glow{background:rgba(76,111,255,0.12);border-color:var(--electric);box-shadow:0 0 15px rgba(76,111,255,0.3)}
.receipt-row{display:flex;justify-content:space-between;padding:5px 0;font-size:0.75rem;border-bottom:1px solid rgba(255,255,255,0.04);animation:fade-up 0.3s ease-out}
.receipt-row:last-child{border:none;font-weight:600}
.receipt-row span:first-child{color:var(--muted)}
.receipt-row span:last-child{color:var(--white)}
.receipt-row.total span:last-child{color:var(--mint);font-size:0.9rem}
.sync-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(0,212,168,0.1);border:1px solid rgba(0,212,168,0.3);border-radius:20px;padding:6px 14px;margin-top:12px;font-size:0.72rem;color:var(--mint);font-weight:500}
.sync-dot-live{width:6px;height:6px;border-radius:50%;background:var(--mint);animation:pulse-live 1.5s ease-in-out infinite}
@keyframes pulse-live{0%,100%{box-shadow:0 0 0 0 rgba(0,212,168,0.4)}50%{box-shadow:0 0 0 6px rgba(0,212,168,0)}}

/* Layer active highlight */
.v-layer{transition:all 0.4s ease}
.v-layer.layer-active{transform:scale(1.02) translateX(4px);box-shadow:0 6px 20px rgba(0,0,0,0.3)}
.vl-1.layer-active{border-color:var(--gold-bright)!important;background:linear-gradient(90deg,rgba(201,168,76,0.3),rgba(201,168,76,0.1))!important}
.vl-2.layer-active{border-color:var(--electric)!important;background:linear-gradient(90deg,rgba(76,111,255,0.3),rgba(76,111,255,0.1))!important}
.vl-3.layer-active{border-color:var(--mint)!important;background:linear-gradient(90deg,rgba(0,212,168,0.25),rgba(0,212,168,0.08))!important}
.vl-4.layer-active{border-color:var(--white)!important;background:rgba(255,255,255,0.08)!important}

/* Booking Selector active */
.booking-type{transition:all 0.25s ease}
.booking-type.active{background:rgba(76,111,255,0.15)!important;border-color:var(--electric)!important;box-shadow:0 0 12px rgba(76,111,255,0.2)}
.booking-type.bt-hourly.active{background:rgba(201,168,76,0.12)!important;border-color:var(--gold-bright)!important;box-shadow:0 0 12px rgba(201,168,76,0.2)}
.booking-type.bt-monthly.active{background:rgba(0,212,168,0.12)!important;border-color:var(--mint)!important;box-shadow:0 0 12px rgba(0,212,168,0.2)}

.vendor-vis{background:rgba(15,23,51,0.8);border:1px solid var(--border-gold);border-radius:16px;padding:24px;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,0.4)}
.vendor-layers{display:flex;flex-direction:column;gap:6px}
.v-layer{display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:10px;position:relative}
.vl-1{background:linear-gradient(90deg,rgba(201,168,76,0.2),rgba(201,168,76,0.05));border:1px solid var(--border-gold)}
.vl-2{background:linear-gradient(90deg,rgba(76,111,255,0.2),rgba(76,111,255,0.05));border:1px solid rgba(76,111,255,0.25)}
.vl-3{background:linear-gradient(90deg,rgba(0,212,168,0.15),rgba(0,212,168,0.04));border:1px solid rgba(0,212,168,0.2)}
.vl-4{background:rgba(255,255,255,0.04);border:1px solid var(--border)}
.vl-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
.vl-1 .vl-dot{background:var(--gold)}
.vl-2 .vl-dot{background:var(--electric)}
.vl-3 .vl-dot{background:var(--mint)}
.vl-4 .vl-dot{background:var(--muted)}
.vl-name{font-size:0.8rem;font-weight:600;color:var(--white)}
.vl-desc{font-size:0.65rem;color:var(--muted);margin-top:2px}
.vl-tag{margin-left:auto;font-size:0.6rem;padding:3px 8px;border-radius:4px;font-weight:600;white-space:nowrap}
.vl-1 .vl-tag{background:var(--gold-dim);color:var(--gold-bright)}
.vl-2 .vl-tag{background:var(--electric-dim);color:var(--electric)}
.vl-3 .vl-tag{background:rgba(0,212,168,0.1);color:var(--mint)}
.vl-4 .vl-tag{background:rgba(255,255,255,0.06);color:var(--muted)}
.vendor-biz-row{margin-top:12px;display:flex;gap:6px;flex-wrap:wrap}
.biz-pill{padding:4px 10px;border-radius:20px;font-size:0.65rem;font-weight:600}
.bp-hotel{background:rgba(76,111,255,0.15);color:var(--electric);border:1px solid rgba(76,111,255,0.25)}
.bp-rest{background:rgba(0,212,168,0.12);color:var(--mint);border:1px solid rgba(0,212,168,0.2)}
.bp-bar{background:rgba(255,178,0,0.12);color:var(--gold-bright);border:1px solid rgba(255,178,0,0.2)}
.bp-banquet{background:rgba(180,100,255,0.12);color:#C478FF;border:1px solid rgba(180,100,255,0.2)}
.bp-resort{background:rgba(0,191,255,0.12);color:var(--cyan);border:1px solid rgba(0,191,255,0.2)}

/* ══════════════════════════════════════════
   COMPARISON TABLE
══════════════════════════════════════════ */
.comparison{padding:8rem 5vw;background:var(--ink);position:relative;overflow:hidden}
.comparison-bg{position:absolute;inset:0;background:radial-gradient(ellipse 50% 50% at 80% 50%,rgba(201,168,76,0.05),transparent 60%)}
.comparison-inner{max-width:1100px;margin:0 auto}
.comparison-header{text-align:center;max-width:600px;margin:0 auto 4rem}
.comp-table{width:100%;border-collapse:collapse;position:relative}
.comp-table thead th{padding:16px 20px;font-size:0.8rem;font-weight:600;border-bottom:1px solid var(--border)}
.th-feature{text-align:left;color:var(--muted);width:32%}
.th-legacy{color:var(--muted);text-align:center;background:rgba(255,255,255,0.02);font-size:0.75rem}
.th-pixelgo{text-align:center;background:linear-gradient(180deg,rgba(76,111,255,0.15),rgba(76,111,255,0.05));border-left:1px solid rgba(76,111,255,0.3);border-right:1px solid rgba(76,111,255,0.3);border-top:2px solid var(--electric);border-radius:8px 8px 0 0;color:var(--white)}
.th-pixelgo-badge{display:inline-flex;align-items:center;gap:6px;margin-top:4px}
.pixelgo-star{color:var(--gold);font-size:0.8rem}
.comp-table tbody tr{border-bottom:1px solid var(--border);transition:background 0.15s}
.comp-table tbody tr:hover{background:rgba(255,255,255,0.02)}
.comp-table tbody tr:last-child{border:none}
.comp-table td{padding:14px 20px;vertical-align:middle}
.comp-feature{font-size:0.88rem;color:var(--white);font-weight:500}
.comp-sub{font-size:0.72rem;color:var(--muted);margin-top:2px}
.comp-legacy{text-align:center;background:rgba(255,255,255,0.02)}
.comp-pg{text-align:center;background:linear-gradient(180deg,rgba(76,111,255,0.08),rgba(76,111,255,0.04));border-left:1px solid rgba(76,111,255,0.2);border-right:1px solid rgba(76,111,255,0.2)}
.comp-table tbody tr:last-child td.comp-pg{border-radius:0 0 8px 8px;border-bottom:2px solid var(--electric)}
.check-yes{color:var(--mint);font-weight:700;font-size:1.1rem}
.check-no{color:#4b5563;font-size:1.1rem}
.check-partial{color:var(--gold);font-size:1rem}

/* ══════════════════════════════════════════
   MOBILE APP (SECTION 8 - EVEN = LIGHT BG)
══════════════════════════════════════════ */
.mobile{padding:8rem 5vw;background:var(--off-white, #F0EDE6) !important;color:var(--ink, #080B18) !important;position:relative;overflow:hidden;border-top:1px solid #E2E8F0 !important;border-bottom:1px solid #E2E8F0 !important;}
.mobile-inner{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:6vw;align-items:center}
.mobile-label{color:var(--mint)}
.mobile-content h2{color:var(--ink, #080B18) !important;margin-top:1rem}
.mobile-content p{color:#475569 !important;font-size:1rem;line-height:1.8;margin-top:1.2rem}
.mobile-feats{margin-top:2.5rem;display:grid;grid-template-columns:1fr 1fr;gap:14px}
.mob-feat{background:#FFFFFF !important;border:1px solid #E2E8F0 !important;border-radius:12px;padding:14px 16px;box-shadow:0 4px 15px rgba(0,0,0,0.04) !important;}
.mob-feat-icon{font-size:1.2rem;margin-bottom:8px;display:block}
.mob-feat-name{font-size:0.82rem;font-weight:600;color:#0F172A !important;}
.mob-feat-desc{font-size:0.72rem;color:#64748B !important;margin-top:3px;line-height:1.55}
.mobile-phone-wrap{display:flex;justify-content:center;align-items:center;position:relative}
.phone-frame{width:240px;background:var(--ink);border:2px solid rgba(255,255,255,0.12);border-radius:36px;padding:16px 14px;position:relative;box-shadow:0 0 0 8px rgba(255,255,255,0.04),0 40px 80px rgba(0,0,0,0.5);animation:float-phone 7s ease-in-out infinite}
@keyframes float-phone{0%,100%{transform:translateY(0) rotate(-2deg)}50%{transform:translateY(-12px) rotate(2deg)}}
.phone-notch{width:80px;height:6px;background:rgba(255,255,255,0.1);border-radius:6px;margin:0 auto 14px}
.phone-screen{background:var(--deep);border-radius:20px;padding:14px;min-height:380px}
.phone-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
.phone-logo{font-family:var(--fd);font-size:0.8rem;font-weight:700;color:var(--gold-bright)}
.phone-notif{width:20px;height:20px;background:rgba(255,255,255,0.06);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.55rem;color:var(--muted)}
.phone-metrics{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:10px}
.ph-metric{background:rgba(255,255,255,0.05);border-radius:8px;padding:8px;text-align:center}
.ph-num{font-family:var(--fd);font-size:1.2rem;font-weight:700;color:var(--white);line-height:1}
.ph-lbl{font-size:0.55rem;color:var(--muted);margin-top:2px}
.phone-actions{display:grid;grid-template-columns:repeat(4,1fr);gap:5px;margin-bottom:10px}
.ph-action{background:rgba(255,255,255,0.05);border-radius:8px;padding:8px 4px;text-align:center;font-size:0.55rem;color:var(--muted)}
.ph-action-icon{font-size:1rem;display:block;margin-bottom:3px}
.phone-bookings{display:flex;flex-direction:column;gap:5px}
.ph-book-row{background:rgba(255,255,255,0.04);border-radius:6px;padding:7px 8px;display:flex;align-items:center;justify-content:space-between}
.ph-book-name{font-size:0.65rem;color:var(--white)}
.ph-book-sub{font-size:0.55rem;color:var(--muted)}
.ph-book-status{font-size:0.58rem;padding:2px 6px;border-radius:4px;font-weight:600}
.status-in{background:rgba(0,212,168,0.2);color:var(--mint)}
.status-pending{background:rgba(255,178,0,0.2);color:var(--gold-bright)}
.status-delayed{background:rgba(255,107,138,0.2);color:#FF6B8A}
.phone-glow{position:absolute;width:240px;height:300px;background:radial-gradient(ellipse,rgba(76,111,255,0.15),transparent 70%);bottom:-50px;filter:blur(40px);z-index:-1}

/* ══════════════════════════════════════════
   TESTIMONIALS
══════════════════════════════════════════ */
.testimonials{padding:8rem 5vw;background:var(--navy);position:relative;overflow:hidden}
.testimonials-bg{position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--gold),transparent)}
.testi-inner{max-width:1200px;margin:0 auto}
.testi-header{text-align:center;max-width:560px;margin:0 auto 4rem}
.testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.testi-card{background:rgba(255,255,255,0.035);border:1px solid var(--border);border-radius:16px;padding:28px;position:relative;transition:all 0.3s}
.testi-card:hover{border-color:var(--border-gold);transform:translateY(-3px)}
.testi-quote{font-family:var(--fd);font-size:2.5rem;color:var(--gold);line-height:1;margin-bottom:12px;opacity:0.7}
.testi-text{font-size:0.9rem;color:var(--muted);line-height:1.8;font-style:italic}
.testi-author{margin-top:1.5rem;display:flex;align-items:center;gap:12px;padding-top:1.2rem;border-top:1px solid var(--border)}
.testi-avatar{width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--electric),var(--cyan));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.9rem;color:#fff;flex-shrink:0;font-family:var(--fd)}
.testi-name{font-size:0.88rem;font-weight:600;color:var(--white)}
.testi-role{font-size:0.74rem;color:var(--muted)}
.testi-stars{color:var(--gold);font-size:0.75rem;letter-spacing:1px;margin-top:2px}

/* ══════════════════════════════════════════
   CTA
══════════════════════════════════════════ */
.cta{padding:9rem 5vw;background:var(--ink);position:relative;overflow:hidden;text-align:center}
.cta-bg-orb{position:absolute;width:80vw;height:80vw;border-radius:50%;background:radial-gradient(circle,rgba(76,111,255,0.1),transparent 65%);top:50%;left:50%;transform:translate(-50%,-50%);filter:blur(60px)}
.cta-gold-line{position:absolute;bottom:0;left:50%;transform:translateX(-50%);width:200px;height:2px;background:linear-gradient(90deg,transparent,var(--gold),transparent)}
.cta-inner{position:relative;z-index:2;max-width:700px;margin:0 auto}
.cta-eyebrow{margin-bottom:1.5rem}
.cta h2{font-family:var(--fd);font-size:clamp(2.5rem,6vw,5.5rem);font-weight:600;line-height:1.08;color:var(--white)}
.cta h2 em{color:var(--gold-bright);font-style:italic}
.cta-sub{color:var(--muted);font-size:1.05rem;margin-top:1.5rem;line-height:1.75}
.cta-actions{display:flex;align-items:stretch;justify-content:center;gap:16px;margin-top:2.8rem;max-width:560px;margin-left:auto;margin-right:auto}
.btn-cta{padding:0.9rem 2.2rem;font-size:1rem;font-weight:600;font-family:var(--fb);border-radius:8px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:all 0.3s var(--ease-out);cursor:pointer;flex:1;text-align:center;white-space:nowrap}
.btn-cta-primary{background:var(--electric);color:#fff;border:none;box-shadow:0 4px 20px rgba(76,111,255,0.4)}
.btn-cta-primary:hover{background:#3d5ee6;transform:translateY(-2px);box-shadow:0 8px 30px rgba(76,111,255,0.5)}
.btn-cta-gold{background:none;color:var(--gold-bright);border:1px solid var(--border-gold)}
.btn-cta-gold:hover{background:var(--gold-dim);transform:translateY(-2px)}
.cta-note{margin-top:1.5rem;font-size:0.8rem;color:var(--muted)}

/* ══════════════════════════════════════════
   FOOTER
══════════════════════════════════════════ */
footer{background:var(--deep);border-top:1px solid var(--border);padding:5rem 5vw 3rem}
.footer-inner{max-width:1200px;margin:0 auto}
.footer-top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:4rem;margin-bottom:4rem}
.footer-brand .logo-text{font-size:1.3rem}
.footer-tagline{font-size:0.85rem;color:var(--muted);margin-top:1rem;line-height:1.7;max-width:260px}
.footer-links h4{font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.15em;color:var(--gold);margin-bottom:1.2rem}
.footer-links ul{list-style:none}
.footer-links li{margin-bottom:0.75rem}
.footer-links a{color:var(--muted);text-decoration:none;font-size:0.85rem;transition:color 0.2s}
.footer-links a:hover{color:var(--white)}
.footer-bottom{display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--border);padding-top:2rem;flex-wrap:wrap;gap:12px}
.footer-copy{font-size:0.78rem;color:var(--muted)}
.footer-copy a{color:var(--gold);text-decoration:none}
.footer-meta{display:flex;gap:1.5rem}
.footer-meta a{font-size:0.78rem;color:var(--muted);text-decoration:none;transition:color 0.2s}
.footer-meta a:hover{color:var(--white)}
.footer-badge{display:inline-flex;align-items:center;gap:6px;background:var(--gold-dim);border:1px solid var(--border-gold);padding:6px 14px;border-radius:20px;font-size:0.72rem;color:var(--gold-bright);font-weight:600;margin-top:1rem}

/* ══════════════════════════════════════════
   SCROLL ANIMATIONS
══════════════════════════════════════════ */
.reveal{opacity:0;transform:translateY(30px);transition:opacity 0.7s var(--ease-out),transform 0.7s var(--ease-out)}
.reveal.visible{opacity:1;transform:translateY(0)}
.reveal-left{opacity:0;transform:translateX(-30px);transition:opacity 0.7s var(--ease-out),transform 0.7s var(--ease-out)}
.reveal-left.visible{opacity:1;transform:translateX(0)}
.reveal-right{opacity:0;transform:translateX(30px);transition:opacity 0.7s var(--ease-out),transform 0.7s var(--ease-out)}
.reveal-right.visible{opacity:1;transform:translateX(0)}
.stagger-1{transition-delay:0.1s}.stagger-2{transition-delay:0.2s}.stagger-3{transition-delay:0.3s}.stagger-4{transition-delay:0.4s}.stagger-5{transition-delay:0.5s}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .stats-grid{grid-template-columns:repeat(2,1fr)}
  .problem-grid{grid-template-columns:1fr}
  .testi-grid{grid-template-columns:1fr}
  .footer-top{grid-template-columns:1fr 1fr}
  .comp-table{font-size:0.85rem}
  .mobile-inner{grid-template-columns:1fr}
  .mobile-phone-wrap{display:none}
}
@media(max-width:640px){
  .nav-links{display:none}
  .stats-grid{grid-template-columns:1fr 1fr}
  .section-header{grid-template-columns:1fr}
  .cta-actions{gap:10px}
  .footer-top{grid-template-columns:1fr}
  .mobile-feats{grid-template-columns:1fr}
  .hero-trust{flex-wrap:wrap;gap:12px}
}
/* Mobile Nav */
.nav-mob-btn{display:none!important}
.nav-burger{display:none;flex-direction:column;gap:5px;background:none;border:none;cursor:pointer;padding:8px;z-index:101}
.nav-burger span{display:block;width:22px;height:2px;background:var(--white);border-radius:2px;transition:all 0.3s}
.nav-burger.open span:nth-child(1){transform:rotate(45deg) translate(5px,5px)}
.nav-burger.open span:nth-child(2){opacity:0}
.nav-burger.open span:nth-child(3){transform:rotate(-45deg) translate(5px,-5px)}
.mobile-menu{display:none;position:fixed;inset:0;background:var(--ink);z-index:99;padding:90px 5vw 2rem;overflow-y:auto}
.mobile-menu.open{display:flex;flex-direction:column}
.mobile-menu-inner{display:flex;flex-direction:column;gap:8px;max-width:400px;margin:0 auto;width:100%}
.mobile-menu-inner a{display:block;padding:14px 16px;color:var(--muted);text-decoration:none;font-size:1.1rem;font-weight:500;border-bottom:1px solid var(--border);transition:color 0.2s}
.mobile-menu-inner a:hover{color:var(--white)}
.mobile-menu-cta{display:flex;flex-direction:column;gap:10px;margin-top:20px}
.mobile-menu-cta .btn-primary,.mobile-menu-cta .btn-ghost{display:block;text-align:center;padding:12px 24px;border-radius:8px;font-size:0.95rem;font-weight:600}
@media(max-width:860px){
 nav{padding:0 16px !important;width:100vw !important;max-width:100vw !important;left:0 !important;right:auto !important;box-sizing:border-box !important;overflow:hidden !important;}
 .nav-links,.nav-cta{display:none!important}
 .nav-mob-btn{display:inline-flex!important;margin-right:20px}
 .nav-burger{display:flex !important;margin-left:auto !important;flex-shrink:0 !important;position:relative !important;right:0 !important;}
}
@media(max-width:600px){
  .hero-heading{font-size:clamp(2.8rem,8vw,4rem);margin-bottom:20px}
  .hero-sub{font-size:0.95rem;margin:0 auto}
  .hero-trust{justify-content:center}
  .stats-grid{grid-template-columns:1fr}
  .problem-grid{grid-template-columns:1fr;gap:2rem}
  .section-header{grid-template-columns:1fr;gap:1rem}
  .testi-grid{grid-template-columns:1fr}
  .comp-table{font-size:0.75rem}
  .mobile-feats{grid-template-columns:1fr}
  .cta h2{font-size:clamp(1.6rem,5vw,2.5rem)}
  .footer-top{flex-direction:column;gap:2rem}.cb-footer-grid{grid-template-columns:repeat(2,1fr)!important}
}

/* ── MOBILE FIRST UPGRADES ── */
@media(min-width:641px){
  .module-cards{grid-template-columns:1fr 1fr}
  .module-card:first-child{grid-column:1/3}
}
@media(min-width:1024px){
  .hero{min-height:100svh;grid-template-columns:1fr 1fr;padding:0 5vw;gap:4vw}
  .hero-right{margin-top:0}
  .hero-actions{display:flex;align-items:center;gap:14px;max-width:none}
  .btn-lg{padding:0.75rem 1.8rem;font-size:0.95rem;display:inline-flex}
  .module-cards{grid-template-columns:repeat(3,1fr)}
  .module-card:first-child{grid-column:1/2;grid-row:1/2}
  .module-card:nth-child(2){grid-column:2/3}
  .feature-inner{gap:5vw}
  .feat-text-left .feature-inner{grid-template-columns:1fr 1.2fr}
  .feat-text-right .feature-inner{grid-template-columns:1.2fr 1fr}
  .feat-content p{max-width:480px}
}

/* -- HERO WIDGET HOTELS DROPDOWN SWITCHER -- */
.mock-switcher {
  position: relative;
}
.switcher-dropdown {
  display: none;
  position: absolute;
  right: 0;
  top: calc(100% + 6px);
  background: #111422;
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 8px;
  width: 140px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.7);
  z-index: 200;
  overflow: hidden;
}
.switcher-dropdown.show {
  display: block;
}
.switcher-item {
  padding: 8px 12px;
  font-size: 0.72rem;
  color: var(--muted);
  text-align: left;
  cursor: pointer;
  transition: all 0.2s;
}
.switcher-item:hover {
  background: rgba(255,255,255,0.05);
  color: var(--white);
}
.switcher-item.active {
  color: var(--gold-bright);
  background: rgba(255,255,255,0.03);
  font-weight: 600;
}

/* -- PHONE SCREEN TRANSITION -- */
.phone-screen {
  position: relative;
  overflow: hidden;
}
.phone-screen-content {
  opacity: 1;
  transform: translateX(0);
  height: 100%;
  display: flex;
  flex-direction: column;
}
.mobile-login-row {
  display: flex;
  gap: 10px;
  width: 100%;
}
.mobile-login-row .btn-ghost {
  flex: 1;
  text-align: center;
}
@media(max-width: 768px) {
  .desktop-only {
    display: none !important;
  }
}

/* -- NAVBAR DROPDOWNS & MEGA MENU -- */
.nav-dropdown-wrap {
  position: relative;
  display: inline-block;
}
.nav-dropdown-trigger {
  cursor: pointer;
  display: inline-block;
  padding: 8px 12px;
  color: var(--muted);
  text-decoration: none;
  transition: color 0.2s;
}
.nav-dropdown-trigger:hover {
  color: var(--white);
}
.dropdown-menu {
  display: none;
  position: absolute;
  left: 0;
  top: 100%;
  background: #0d0f1d;
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 8px;
  width: 200px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.5);
  z-index: 1000;
  padding: 8px 0;
  margin-top: 10px;
  backdrop-filter: blur(8px);
}
.dropdown-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 16px;
  font-size: 0.85rem;
  color: var(--muted) !important;
  text-decoration: none;
  transition: all 0.2s;
  text-align: left;
}
.dropdown-item:hover {
  background: rgba(255,255,255,0.04);
  color: var(--white) !important;
}
.nav-dropdown-wrap:hover .dropdown-menu {
  display: block;
}

/* Mega Menu (Desktop-only) */
.mega-menu {
  display: none;
  position: absolute;
  left: -220px;
  top: 100%;
  background: #0d0f1d;
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  width: 720px;
  box-shadow: 0 15px 40px rgba(0,0,0,0.6);
  z-index: 1000;
  padding: 24px;
  margin-top: 10px;
  backdrop-filter: blur(8px);
  text-align: left;
}
.nav-dropdown-wrap:hover .mega-menu {
  display: block;
}
.mega-menu-inner {
  display: grid;
  grid-template-columns: 1.1fr 1.1fr 1.3fr;
  gap: 24px;
}
.mega-column {
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.mega-title {
  font-size: 0.72rem;
  color: var(--gold-bright);
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  border-bottom: 1px solid rgba(255,255,255,0.08);
  padding-bottom: 6px;
  margin-bottom: 4px;
}
.mega-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  text-decoration: none;
  transition: all 0.2s;
  text-align: left;
}
.mega-icon {
  font-size: 1.25rem;
  line-height: 1;
  margin-top: 2px;
}
.mega-name {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--white);
  margin-bottom: 2px;
}
.mega-desc {
  font-size: 0.72rem;
  color: var(--muted);
  line-height: 1.35;
}
.mega-item:hover .mega-name {
  color: var(--mint);
}
.featured-column {
  background: rgba(255,255,255,0.015);
  border-radius: 8px;
  padding: 16px;
  border: 1px solid rgba(255,255,255,0.04);
}
.mega-promo {
  margin-top: auto;
  padding-top: 12px;
  border-top: 1px solid rgba(255,255,255,0.04);
}
.promo-text {
  font-size: 0.75rem;
  color: var(--white);
  margin-bottom: 10px;
  font-weight: 500;
}
/* ══════════════════════════════════════════════════════════════════════════
   MASTER EXACT ALTERNATING SECTION CADENCE BETWEEN HERO & FOOTER (1 TO 11)
   ODD SECTIONS: 1 (Hero), 3 (Modules), 5 (#feature), 7 (Comparison), 9 (Testimonials), 11 (CTA) -> DARK BG
   EVEN SECTIONS: 2 (Stats), 4 (Problem), 6 (.features), 8 (Mobile), 10 (Blog) -> LIGHT BG
══════════════════════════════════════════════════════════════════════════ */
/* Section 1: Hero (ODD - DARK) */
.hero { background: var(--ink, #080B18) !important; color: var(--white, #FAFAF8) !important; }

/* Section 2: Stats & Brand Logos (EVEN - LIGHT) */
.stats { background: var(--white, #FAFAF8) !important; color: var(--ink, #080B18) !important; }
.stats .stats-eyebrow .label { color: var(--electric, #4C6FFF) !important; }

/* Section 3: Business Modules (ODD - DARK) */
.modules { background: var(--deep, #0C1020) !important; color: var(--white, #FAFAF8) !important; }

/* Section 4: Problem (EVEN - LIGHT) */
.problem { background: var(--off-white, #F0EDE6) !important; color: var(--ink, #080B18) !important; }
.problem .problem-left h2, .problem .pain-body h4 { color: var(--ink, #080B18) !important; }
.problem .problem-left p, .problem .pain-body p { color: #475569 !important; }
.problem .pain-card { background: #FFFFFF !important; border: 1px solid #CBD5E1 !important; box-shadow: 0 4px 15px rgba(0,0,0,0.04) !important; }

/* Section 5: Admin Features Bento Grid (ODD - DARK) */
#feature, .section-premium { background: var(--deep, #0C1020) !important; color: var(--white, #FAFAF8) !important; }
#feature .bento-item h4 { color: #FAFAF8 !important; }
#feature .bento-item p, #feature .bento-item .text-muted-premium { color: #838fae !important; }

/* Section 6: Core Differentiators (EVEN - LIGHT) */
.features, .features .feature-section { background: var(--deep, #0C1020) !important; color: var(--white, #FAFAF8) !important; border-bottom: 1px solid #E2E8F0 !important; }
.features .feat-content h2 { color: var(--white, #FAFAF8) !important; }
.features .feat-content p { color: var(--muted, #94A3B8) !important; }

/* Section 7: Comparison Table (ODD - DARK) */
.comparison { background: var(--ink, #080B18) !important; color: var(--white, #FAFAF8) !important; }

/* Section 8: Mobile App (EVEN - LIGHT) */
.mobile { background: var(--off-white, #F0EDE6) !important; color: var(--ink, #080B18) !important; border-top: 1px solid #E2E8F0 !important; border-bottom: 1px solid #E2E8F0 !important; }
.mobile .mobile-content h2 { color: var(--ink, #080B18) !important; }
.mobile .mobile-content p { color: #475569 !important; }
.mobile .mob-feat { background: #FFFFFF !important; border: 1px solid #CBD5E1 !important; box-shadow: 0 4px 15px rgba(0,0,0,0.04) !important; }
.mobile .mob-feat-name { color: #0F172A !important; }
.mobile .mob-feat-desc { color: #64748B !important; }

/* Section 9: Testimonials (ODD - DARK) */
.testimonials { background: var(--navy, #0F1733) !important; color: var(--white, #FAFAF8) !important; }

/* Section 10: Insights Blog (DARK LUXURY) */
.home-blog-section { background: #080b18 !important; color: var(--white, #FAFAF8) !important; border-top: 1px solid rgba(255,255,255,0.06) !important; border-bottom: 1px solid rgba(255,255,255,0.06) !important; }
.home-blog-section .home-blog-header h2 { color: var(--white, #FAFAF8) !important; }
.home-blog-section .home-blog-header p { color: var(--muted, #94A3B8) !important; }

/* Section 11: Call to Action (ODD - DARK) */
.cta { background: var(--ink, #080B18) !important; color: var(--white, #FAFAF8) !important; }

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

/* Light Mode Section Card Overrides (Only where explicitly needed) */
.mobile-feat-card, .blog-card, .careers-card, .c-channel-card, .c-dept-card, .c-sla-card, .kb-card, .lux-card, .mission-card, .mobile-card, .role-card, .related-card {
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

/* ══════════════════════════════════════════
   BRAND LOGOS INFINITE CAROUSEL
══════════════════════════════════════════ */
.brand-section-wrap {
  margin-top: 48px;
  padding-top: 36px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  position: relative;
  overflow: hidden;
  width: 100%;
}
.brand-section-heading {
  text-align: center;
  color: #64748b;
  font-size: 0.78rem;
  text-transform: uppercase;
  letter-spacing: 0.12em;
  font-weight: 600;
  margin-bottom: 24px;
}
.brand-carousel-container {
  width: 100%;
  overflow: hidden;
  position: relative;
  padding: 10px 0;
}
.brand-carousel-container::before,
.brand-carousel-container::after {
  content: "";
  position: absolute;
  top: 0;
  bottom: 0;
  width: 60px;
  z-index: 2;
  pointer-events: none;
}
.brand-carousel-container::before {
  left: 0;
  background: linear-gradient(to right, #080b18, rgba(8,11,24,0));
}
.brand-carousel-container::after {
  right: 0;
  background: linear-gradient(to left, #080b18, rgba(8,11,24,0));
}
.brand-carousel-track {
  display: flex;
  align-items: center;
  gap: 36px;
  width: max-content;
  animation: brandMarqueeScroll 28s linear infinite;
  will-change: transform;
}
.brand-carousel-track:hover {
  animation-play-state: paused;
}
@keyframes brandMarqueeScroll {
  0% { transform: translate3d(0, 0, 0); }
  100% { transform: translate3d(-33.333%, 0, 0); }
}
.brand-logo-item {
  flex: 0 0 auto;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 12px 24px;
  border-radius: 12px;
  opacity: 0.55;
  filter: grayscale(100%);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  cursor: pointer;
  background: transparent;
  border: 1px solid transparent;
}
.brand-logo-item img {
  height: 34px;
  width: auto;
  max-width: 140px;
  object-fit: contain;
  transition: transform 0.3s ease;
}
.brand-logo-item:hover {
  opacity: 1 !important;
  filter: grayscale(0%) !important;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(201, 168, 76, 0.4);
  box-shadow: 0 0 20px rgba(201, 168, 76, 0.25);
  transform: scale(1.1);
  z-index: 3;
}
@media (max-width: 767px) {
  .brand-carousel-container::before,
  .brand-carousel-container::after {
    width: 25px;
  }
  .brand-carousel-track {
    gap: 20px;
    animation-duration: 22s;
  }
  .brand-logo-item {
    flex: 0 0 calc(50vw - 30px);
    width: calc(50vw - 30px);
    max-width: calc(50vw - 30px);
    padding: 12px 10px;
  }
  .brand-logo-item img {
    height: 28px;
    max-width: 100%;
  }
}

/* ══════════════════════════════════════════
   REDESIGNED FEATURES SECTION (FULL BOX WIDTH, GSAP, CAROUSEL)
══════════════════════════════════════════ */
.features-redesign-section {
  padding: 100px 20px;
  background: var(--bg-main, #080B18);
  position: relative;
  overflow: hidden;
}
.features-section-header {
  text-align: center;
  max-width: 760px;
  margin: 0 auto 60px;
}
.feature-cards-track {
  display: flex;
  flex-direction: column;
  gap: 48px;
  max-width: 1240px;
  margin: 0 auto;
  width: 100%;
}
.feature-box-card {
  width: 100%;
  background: var(--bg-card, #0E1224);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 20px;
  padding: 44px;
  position: relative;
  transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}
.feature-box-card:hover {
  transform: translateY(-5px);
  border-color: rgba(201, 168, 76, 0.45);
  box-shadow: 0 16px 40px rgba(0, 0, 0, 0.5), 0 0 24px rgba(201, 168, 76, 0.15);
}
.feature-box-grid {
  display: grid;
  grid-template-columns: 1.15fr 1fr;
  gap: 48px;
  align-items: center;
}
.feature-box-content {
  display: flex;
  flex-direction: column;
  gap: 18px;
}
.feature-box-title {
  font-size: 2.2rem;
  font-weight: 800;
  line-height: 1.25;
  color: #FFFFFF;
}
.feature-box-title em {
  font-style: normal;
  color: var(--gold, #C9A84C);
}
.feature-box-desc {
  color: var(--muted, #94A3B8);
  font-size: 1.05rem;
  line-height: 1.7;
  margin-bottom: 8px;
}
.feature-box-visual {
  width: 100%;
  background: transparent !important;
  border: none !important;
  border-radius: 0 !important;
  padding: 0 !important;
  position: relative;
  box-shadow: none !important;
}
.feature-box-card .booking-engine-vis,
.feature-box-card .pos-sync-vis,
.feature-box-card .vendor-vis {
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
  padding: 0 !important;
  width: 100% !important;
  max-width: 100% !important;
}
.feature-mobile-controls {
  display: none;
}

@media (max-width: 1024px) {
  .feature-box-grid {
    grid-template-columns: 1fr;
    gap: 32px;
  }
}

@media (max-width: 767px) {
  .features-redesign-section {
    padding: 60px 14px;
  }
  .feature-cards-track {
    flex-direction: row !important;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    gap: 16px;
    padding-bottom: 12px;
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
  }
  .feature-cards-track::-webkit-scrollbar {
    display: none;
  }
  .feature-box-card {
    flex: 0 0 100%;
    width: 100%;
    max-width: 100%;
    scroll-snap-align: center;
    scroll-snap-stop: always;
    padding: 24px 18px;
  }
  .feature-box-title {
    font-size: 1.6rem;
  }
  .feature-mobile-controls {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 24px;
  }
  .feat-dot {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #94A3B8;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
  }
  .feat-dot.active {
    background: var(--gold, #C9A84C);
    color: #080B18;
    border-color: var(--gold, #C9A84C);
    box-shadow: 0 0 16px rgba(201, 168, 76, 0.4);
  }
}
</style>

<title>@yield('title', 'PixelGo HMS')</title>
</head>
<body>
@yield('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  function initGlowingEdgeCards() {
    const cardSelector = '.module-card, .testi-card, .stat-card, .home-blog-card, .mob-feat, .pain-card, .bento-item, .bento-card, .feature-card, .feat-point, .pricing-card, .plan-card, .laser-widget, .glowing-edge-card, .blog-card, .careers-card, .c-channel-card, .c-dept-card, .c-sla-card, .custom--card, .glass-card-solid, .glass-card-static, .kb-card, .lux-card, .media-card, .metric-card, .mission-card, .mobile-card, .related-card, .role-card, .room-card, .sol-cta-card, .testimonial-card-premium, .tier-card, .feature-box-card';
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
  initGlowingEdgeCards();
  window.addEventListener('load', initGlowingEdgeCards);

  window.goToFeatureCard = function(idx) {
    const track = document.getElementById('featureCardsTrack');
    const dots = document.querySelectorAll('.feature-mobile-controls .feat-dot');
    if (!track) return;
    const cards = track.querySelectorAll('.feature-box-card');
    if (idx < 0 || idx >= cards.length) return;
    
    // Use container-specific horizontal scrolling to PREVENT vertical page jumps on mobile
    const targetLeft = cards[idx].offsetLeft - track.offsetLeft;
    track.scrollTo({ left: targetLeft, behavior: 'smooth' });
    
    dots.forEach((d, i) => {
      d.classList.toggle('active', i === idx);
    });
  };

  let autoFeatureTimer = null;

  function initFeaturesRedesign() {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(ScrollTrigger);
      const featCards = document.querySelectorAll('.gsap-feature-card');
      if (featCards.length > 0 && window.innerWidth >= 768) {
        featCards.forEach((card) => {
          gsap.fromTo(card,
            { opacity: 0, y: 70, scale: 0.94 },
            {
              opacity: 1,
              y: 0,
              scale: 1,
              duration: 0.8,
              ease: 'power3.out',
              scrollTrigger: {
                trigger: card,
                start: 'top 88%',
                toggleActions: 'play none none none'
              }
            }
          );
        });
        setTimeout(() => ScrollTrigger.refresh(), 300);
      }
    }

    const track = document.getElementById('featureCardsTrack');
    const dots = document.querySelectorAll('.feature-mobile-controls .feat-dot');
    if (!track || window.innerWidth > 767) return;

    let currentCardIdx = 0;
    const cards = track.querySelectorAll('.feature-box-card');
    if (cards.length === 0) return;

    let scrollTimeout;
    track.addEventListener('scroll', function() {
      clearTimeout(scrollTimeout);
      scrollTimeout = setTimeout(() => {
        const trackLeft = track.scrollLeft;
        const cardWidth = track.clientWidth || 1;
        const newIdx = Math.round(trackLeft / cardWidth);
        if (newIdx >= 0 && newIdx < cards.length && newIdx !== currentCardIdx) {
          currentCardIdx = newIdx;
          dots.forEach((d, i) => d.classList.toggle('active', i === currentCardIdx));
        }
      }, 80);
    }, { passive: true });

    let isTouching = false;
    track.addEventListener('touchstart', () => { isTouching = true; }, { passive: true });
    track.addEventListener('touchend', () => { isTouching = false; }, { passive: true });
    track.addEventListener('pointerdown', () => { isTouching = true; }, { passive: true });
    track.addEventListener('pointerup', () => { isTouching = false; }, { passive: true });

    if (autoFeatureTimer) clearInterval(autoFeatureTimer);
    autoFeatureTimer = setInterval(() => {
      if (window.innerWidth > 767 || isTouching) return;
      currentCardIdx = (currentCardIdx + 1) % cards.length;
      goToFeatureCard(currentCardIdx);
    }, 3000);
  }
  initFeaturesRedesign();
  window.addEventListener('resize', function() {
    if (window.innerWidth <= 767) initFeaturesRedesign();
  });
});
</script>
</body>
</html>