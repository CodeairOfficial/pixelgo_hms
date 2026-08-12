@extends('templates.basic.layouts.landing_master')

@section('content')

<!-- Main Website Shell -->
<main>

                            <!-- 1) Frame-by-Frame Canvas Scrolltelling Hero Section (Skiper UI Vercel Liquid Layout) -->
    <section class="hero-scroll-section skiper-hero-wrapper" id="heroScrollSection">
        <!-- Sticky Canvas Viewport with Skiper Rounded-3xl Card Frame -->
        <div class="hero-sticky-viewport skiper-hero-frame">
            <!-- Pinned Background Canvas -->
            <canvas id="heroCanvas" class="skiper-liquid-canvas"></canvas>

            <!-- Bottom Floating Overlay Container (Exact Skiper UI Vercel Liquid Desktop Layout) -->
            <div class="skiper-liquid-overlay">
                
                <!-- Main Content Row: Left Dynamic Title & Right Dynamic Phase Contexts (NO BACKGROUND CARD) -->
                <div class="skiper-hero-main-row">
                    <!-- Left Column: Main Hero Headline -->
                    <div class="skiper-hero-left-col">
                        <h1 class="skiper-hero-title" id="skiperHeroTitle">
                            The All in One Operating System for Hotels &amp; Resorts
                        </h1>
                    </div>

                    <!-- Right Column: Phase Context (Pill Container + Subtext aligned vertically with SECURITY metadata) -->
                    <div class="skiper-hero-right-col" id="skiperRightContext">
                        <div class="skiper-context-badge" id="skiperContextBadge">ROOM BOOKINGS, POS &amp; AUTOMATED BILLING</div>
                        <p class="skiper-context-desc" id="skiperContextDesc">
                            PixelGo runs your entire hotel operations, room check-ins, restaurant POS, automated billing and guest management in one unified platform.
                        </p>
                        <div class="skiper-context-extra" id="skiperContextExtra" style="display:none;"></div>
                    </div>
                </div>

                <!-- Bottom Metadata Grid & High-Contrast White CTA Row (Exact Skiper UI Layout) -->
                <div class="skiper-liquid-bottom-bar">
                    <!-- Left Monospace Badges -->
                    <div class="skiper-mono-group">
                        <div class="skiper-mono-item">
                            <span class="mono-label">DEPLOYMENT</span>
                            <span class="mono-val" id="skiperMeta1">PAN-INDIA &amp; CLOUD SYNC</span>
                        </div>
                        <div class="skiper-mono-item">
                            <span class="mono-label">LIVE OUTLETS</span>
                            <span class="mono-val" id="skiperMeta2">HOTELS • RESTAURANTS • BARS</span>
                        </div>
                    </div>

                    <!-- Right Monospace Badges & White High-Contrast CTA -->
                    <div class="skiper-mono-group right-group">
                        <div class="skiper-mono-item">
                            <span class="mono-label">SECURITY</span>
                            <span class="mono-val" id="skiperMeta3">DPDP ACT 2023 COMPLIANT</span>
                        </div>
                        <a href="#features" class="skiper-white-cta-btn">
                            <span>REGISTER NOW</span>
                            <svg class="cta-arrow-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

            <!-- Brand Marquee Strip -->
            <div class="hero-brand-strip">
                <p class="hero-brand-label">Trusted by 500+ Hotels, Resorts &amp; Restaurants across India</p>
                <div class="hero-brand-track-wrapper">
                    <div class="hero-brand-track">
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b73896845431756838038.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b7388e511791756838030.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b738864e55e1756838022.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b73873d9d4c1756838003.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b7386ab942e1756837994.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b73864706f21756837988.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b7385e7f1601756837982.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b738594c7391756837977.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b73853631b71756837971.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b7384a75ece1756837962.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b7389f5ce1d1756838047.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b738d4ef8d41756838100.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b738b1e31241756838065.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b738c0232dc1756838080.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b73896845431756838038.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b7388e511791756838030.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b738864e55e1756838022.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b73873d9d4c1756838003.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b7386ab942e1756837994.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b73864706f21756837988.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b7385e7f1601756837982.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b738594c7391756837977.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b73853631b71756837971.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b7384a75ece1756837962.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b7389f5ce1d1756838047.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b738d4ef8d41756838100.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b738b1e31241756838065.png" alt="brand logo" loading="lazy" /></div>
                        <div class="hero-brand-item"><img src="https://pixelgo.live/assets/images/frontend/brand/68b738c0232dc1756838080.png" alt="brand logo" loading="lazy" /></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <!-- 1.5) About PixelGo HMS Section -->
    <section class="about-section" id="about">
        <div class="about-container">
            <div class="about-header reveal-inview">
                <span class="eyebrow tone-dark">ABOUT PIXELGO HMS</span>
                <h2 class="about-title">Built for Modern Indian Hospitality</h2>
            </div>

            <div class="about-two-col">
                <!-- LEFT: Large descriptive paragraph -->
                <div class="about-story reveal-inview">
                    <p class="about-story-lead">India's first multi-tenant hospitality operating system — engineered from scratch to eliminate the operational chaos that costs Indian hotels, restaurants, and resorts <strong>up to 25% of their monthly profit</strong>.</p>
                    <p class="about-story-body">Most hospitality businesses in India run 4–5 disconnected tools — Excel for bookings, WhatsApp for orders, a standalone POS, a separate accounting system. The result? Unbilled room charges, missed restaurant orders, and zero real-time visibility for owners.</p>
                    <p class="about-story-body">PixelGo replaces all of them with <strong>one unified platform</strong> that syncs every department — front desk, restaurant, bar, banquet, and housekeeping — in real-time, under a single dashboard.</p>
                    <div class="about-highlight-strip">
                        <div class="about-highlight-item">
                            <span class="about-highlight-num">5</span>
                            <span class="about-highlight-label">Modules in One</span>
                        </div>
                        <div class="about-highlight-item">
                            <span class="about-highlight-num">0%</span>
                            <span class="about-highlight-label">Revenue Leakage</span>
                        </div>
                        <div class="about-highlight-item">
                            <span class="about-highlight-num">24/7</span>
                            <span class="about-highlight-label">Real-Time Sync</span>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Bigger feature cards -->
                <div class="about-cards-col">
                    <div class="about-card about-card-big reveal-inview">
                        <div class="about-card-top-row">
                            <div class="about-card-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/></svg></div>
                            <h3>One Unified Platform</h3>
                        </div>
                        <p>Manage your Hotel Rooms, Restaurant POS, Bar Counter, Banquet Hall, and Resort Amenities under a single master dashboard with real-time sync across every department.</p>
                    </div>
                    <div class="about-card about-card-big reveal-inview" style="transition-delay: 100ms;">
                        <div class="about-card-top-row">
                            <div class="about-card-icon" style="background: rgba(22,163,74,0.1); border-color: rgba(22,163,74,0.2);"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></div>
                            <h3>Zero Revenue Leakage</h3>
                        </div>
                        <p>Every restaurant order, room service request, and bar bill auto-posts directly to the guest room folio instantly. Stop unbilled food orders forever.</p>
                    </div>
                    <div class="about-card about-card-big reveal-inview" style="transition-delay: 200ms;">
                        <div class="about-card-top-row">
                            <div class="about-card-icon" style="background: rgba(37,99,235,0.1); border-color: rgba(37,99,235,0.2);"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
                            <h3>Mobile Staff Operations</h3>
                        </div>
                        <p>Empower your front desk, waiters, and housekeeping teams with native Flutter apps for instant check-ins, KOT printing, and real-time task updates from anywhere.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- 2) Platform Performance Stats Section -->
    <section class="stats-section">
        <div class="section-header-wrap">
            <div>
                <div class="eyebrow tone-dark">Platform Performance</div>
                <h2 class="stats-title" id="statsTitle">Proven Metrics.<br>Real Impact.</h2>
            </div>
            <p class="stats-desc">Engineered to eliminate revenue leakage and sync operations across all hospitality business models, backed by verifiable data from 500+ properties.</p>
        </div>

        <dl class="stats-grid">
            <div class="stat-cell reveal-inview">
                <dt class="sr-only">Business Models Supported</dt>
                <dd class="stat-val">5</dd>
                <dd class="stat-lbl">Modules Supported</dd>
                <dd class="stat-sub">Hotel · Restaurant · Bar · Resort · Banquet</dd>
            </div>
            <div class="stat-cell reveal-inview" style="transition-delay: 110ms;">
                <dt class="sr-only">Revenue Leakage Eliminated</dt>
                <dd class="stat-val">25%</dd>
                <dd class="stat-lbl">Leakage Eliminated</dd>
                <dd class="stat-sub">Average across hotel clients on legacy tools</dd>
            </div>
            <div class="stat-cell reveal-inview" style="transition-delay: 220ms;">
                <dt class="sr-only">Real-Time Data Sync</dt>
                <dd class="stat-val">100%</dd>
                <dd class="stat-lbl">Real-Time Sync</dd>
                <dd class="stat-sub">POS ↔ Room Invoice ↔ Analytics</dd>
            </div>
            <div class="stat-cell reveal-inview" style="transition-delay: 330ms;">
                <dt class="sr-only">Booking Type Support</dt>
                <dd class="stat-val">3x</dd>
                <dd class="stat-lbl">Booking Engines</dd>
                <dd class="stat-sub">Daily · Hourly · Monthly in one core engine</dd>
            </div>
        </dl>
    </section>

    <!-- 3) Business Modules Section -->
    <section class="modules-section" id="modules">
        <div>
            <div class="eyebrow tone-dark">Business Modules</div>
            <h2 class="modules-title" id="modulesTitle">One Platform.<br>Five Worlds.</h2>
        </div>

        <ul class="modules-list">
            <li>
                <div class="module-row reveal-inview js-program-hover">
                    <span class="module-idx">01</span>
                    <div class="module-main">
                        <span class="module-name">Hotel &amp; Rooms</span>
                        <p class="module-desc">Full property management with triple booking engine, KYC, housekeeping, and car parking.</p>
                    </div>
                    <div class="module-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </div>
                </div>
            </li>
            <li>
                <div class="module-row reveal-inview js-program-hover" style="transition-delay: 90ms;">
                    <span class="module-idx">02</span>
                    <div class="module-main">
                        <span class="module-name">Restaurant &amp; Café</span>
                        <p class="module-desc">Full POS with KOT, live kitchen orders, and room-charge sync, eliminating manual billing entirely.</p>
                    </div>
                    <div class="module-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </div>
                </div>
            </li>
            <li>
                <div class="module-row reveal-inview js-program-hover" style="transition-delay: 180ms;">
                    <span class="module-idx">03</span>
                    <div class="module-main">
                        <span class="module-name">Bar &amp; Lounge</span>
                        <p class="module-desc">Liquor POS with alcohol category separation, variant sizes, and preloaded Indian bar catalogue.</p>
                    </div>
                    <div class="module-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </div>
                </div>
            </li>
            <li>
                <div class="module-row reveal-inview js-program-hover" style="transition-delay: 270ms;">
                    <span class="module-idx">04</span>
                    <div class="module-main">
                        <span class="module-name">Banquet &amp; Events</span>
                        <p class="module-desc">Full BEO creation with venue management, package selection, and auto-generated event invoices.</p>
                    </div>
                    <div class="module-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </div>
                </div>
            </li>
        </ul>
    </section>

    <!-- 4) Problem Section (The Fragmentation Trap) -->
    <section class="problem-section">
        <div class="problem-left">
            <div class="eyebrow tone-dark">The Problem We Solve</div>
            <h2 class="problem-title" id="problemTitle">The Fragmentation<br>Trap.</h2>
            <p class="problem-desc">Indian hospitality businesses manage 4–5 separate tools, Excel for bookings, WhatsApp for orders, a standalone POS, a separate accounting system. The result is 25% of profit quietly disappearing between the cracks.</p>

            <div class="problem-stat reveal-inview">
                <span class="problem-stat-num">₹</span>
                <span class="problem-stat-text"><strong>Real money is disappearing every month.</strong> Restaurant orders not charged to rooms. Bar bills forgotten. PixelGo closes every one of these gaps.</span>
            </div>
        </div>

        <div class="problem-right">
            <article class="pain-card pc-1 reveal-inview">
                <div class="pain-card-top-row">
                    <span class="pain-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
                    <h4>Revenue Leakage Between Departments</h4>
                </div>
                <p>Money disappears between restaurant POS and front desk. A guest orders food, it never gets added to their room bill. Multiplied across 30 guests, it's significant daily loss.</p>
            </article>
            <article class="pain-card pc-2 reveal-inview" style="transition-delay: 100ms;">
                <div class="pain-card-top-row">
                    <span class="pain-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg></span>
                    <h4>Zero Real-Time Visibility</h4>
                </div>
                <p>Owners ask "where am I losing money?" and get no answer. Legacy tools show total sales, not real profit, not waste, not pilferage. Every decision is a guess.</p>
            </article>
            <article class="pain-card pc-3 reveal-inview" style="transition-delay: 200ms;">
                <div class="pain-card-top-row">
                    <span class="pain-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><circle cx="19" cy="11" r="2"/><path d="M19 8v1"/><path d="M19 13v1"/></svg></span>
                    <h4>Dangerous Staff Dependency</h4>
                </div>
                <p>Operations collapse when a key staff member leaves. The process lives in people's heads, not in systems. PixelGo embeds the process in software, not in individuals.</p>
            </article>
        </div>
    </section>

    <!-- 5) Capabilities / Interactive Features -->
    <section class="features-section" id="features">
        <div class="features-header">
            <div class="eyebrow tone-dark">Platform Capabilities</div>
            <h2 class="features-section-title" id="featuresSectionTitle">Everything Your Hotel Needs.<br>Built From Scratch.</h2>
            <p class="features-section-desc">Unlike generic tools patched over decades, PixelGo is engineered specifically for Indian hospitality with real-time sync, multi-vendor isolation, and triple-threat booking native to the core engine.</p>
        </div>

        <div class="features-grid">
            <!-- Feature 1: Booking Engine -->
            <div class="feature-item-row">
                <div class="feature-content">
                    <span class="eyebrow tone-dark">Core Differentiator</span>
                    <h3 class="feature-title">Triple-Threat Booking Engine</h3>
                    <p class="feature-desc">Unlike competitors that patch hourly logic on top of daily-only code, PixelGo was built from day one to handle all three booking modes natively in the same calendar, zero workarounds, zero edge cases.</p>
                    <ul class="feat-points-list">
                        <li class="feat-point-row">
                            <span class="feat-point-icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                            <div class="feat-point-text-box">
                                <h4>Daily Booking</h4>
                                <p>Standard check-in / checkout with auto-GST, full invoice, and guest portal access.</p>
                            </div>
                        </li>
                        <li class="feat-point-row">
                            <span class="feat-point-icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
                            <div class="feat-point-text-box">
                                <h4>Hourly Booking</h4>
                                <p>Grace buffers, auto-pricing, room readiness tracking. Captures transit guests, pure new revenue.</p>
                            </div>
                        </li>
                        <li class="feat-point-row">
                            <span class="feat-point-icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                            <div class="feat-point-text-box">
                                <h4>Monthly Booking</h4>
                                <p>Long-stay logic for service apartments. Auto-rent cycles and monthly invoice generation built in.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="feature-visual">
                    <div class="booking-engine-vis live-booking-widget-container">
                        <div class="booking-widget-header">
                            <span class="booking-widget-badge">LIVE TRIPLE-THREAT ENGINE</span>
                            <span class="booking-widget-status">● Real-Time Calendar</span>
                        </div>
                        
                        <div class="booking-types">
                            <button class="booking-type-btn active" id="btnDailyMode" type="button">Daily Stay</button>
                            <button class="booking-type-btn" id="btnHourlyMode" type="button">Hourly Stay</button>
                            <button class="booking-type-btn" id="btnMonthlyMode" type="button">Monthly Stay</button>
                        </div>

                        <!-- Live Mode Info Panel -->
                        <div class="booking-mode-card" id="bookingModeCard">
                            <div class="mode-card-title-row">
                                <span class="mode-title-text" id="modeTitleText">Daily Stay</span>
                                <span class="mode-rate-tag" id="modeRateTag">₹2,242/night</span>
                            </div>
                            <p class="mode-card-sub" id="modeCardSub">Standard check-in / checkout with auto-GST invoice generation.</p>
                        </div>

                        <div class="calendar-strip" id="calendarStrip">
                            <div class="cal-day-cell booked" id="calCell1">
                                <span class="cal-d">Mon</span><span class="cal-n">14</span><span class="cal-label" id="calLbl1">Daily</span>
                            </div>
                            <div class="cal-day-cell booked-gold" id="calCell2">
                                <span class="cal-d">Tue</span><span class="cal-n">15</span><span class="cal-label" id="calLbl2">2h Transit</span>
                            </div>
                            <div class="cal-day-cell" id="calCell3">
                                <span class="cal-d">Wed</span><span class="cal-n">16</span><span class="cal-label" id="calLbl3">Available</span>
                            </div>
                            <div class="cal-day-cell booked" id="calCell4">
                                <span class="cal-d">Thu</span><span class="cal-n">17</span><span class="cal-label" id="calLbl4">Daily</span>
                            </div>
                            <div class="cal-day-cell booked-mint" id="calCell5">
                                <span class="cal-d">Fri</span><span class="cal-n">18</span><span class="cal-label" id="calLbl5">Monthly</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feature 2: POS Sync -->
            <div class="feature-item-row reverse">
                <div class="feature-content">
                    <span class="eyebrow tone-dark">Zero Revenue Leakage</span>
                    <h3 class="feature-title">POS ↔ Room Perfect Sync</h3>
                    <p class="feature-desc">The moment a guest orders food at the restaurant, the charge automatically appears on their room invoice. Bar bills, room delivery, minibar, all flow to one final checkout bill. No manual entry. No forgotten charges.</p>
                    <ul class="feat-points-list">
                        <li class="feat-point-row">
                            <span class="feat-point-icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></span>
                            <div class="feat-point-text-box">
                                <h4>Real-Time Charge Push</h4>
                                <p>Restaurant order → POS bill → Room invoice. Happens in milliseconds, not at checkout.</p>
                            </div>
                        </li>
                        <li class="feat-point-row">
                            <span class="feat-point-icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
                            <div class="feat-point-text-box">
                                <h4>Single Final Invoice</h4>
                                <p>Guests see one clean bill: Room + Restaurant + Bar + Room Service.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="feature-visual">
                    <div class="pos-sync-vis live-sync-animated-container">
                        <div class="live-sync-header">
                            <span class="live-sync-badge"><span class="live-pulse-dot"></span> REAL-TIME DATA FLOW</span>
                            <span class="live-sync-speed">0.02ms Instant Sync</span>
                        </div>
                        <div class="sync-nodes">
                            <div class="sync-node" id="nodeRestaurant">
                                <span class="sync-node-name">🍽️ Restaurant</span>
                                <span class="sync-node-sub">Order Placed</span>
                            </div>
                            <div class="sync-connector" id="connector1">
                                <div class="pulse-beam"></div>
                            </div>
                            <div class="sync-node" id="nodePOS">
                                <span class="sync-node-name">⚡ POS Engine</span>
                                <span class="sync-node-sub">Auto-Calculated</span>
                            </div>
                            <div class="sync-connector" id="connector2">
                                <div class="pulse-beam"></div>
                            </div>
                            <div class="sync-node" id="nodeRoom">
                                <span class="sync-node-name">🏨 Room Folio</span>
                                <span class="sync-node-sub">Charged to Room</span>
                            </div>
                        </div>

                        <div class="sync-receipt">
                            <div style="font-size:0.65rem;color:#4C6FFF;margin-bottom:0.5rem;text-transform:uppercase;letter-spacing:0.08em;font-weight:700;display:flex;justify-content:space-between;align-items:center;">
                                <span>Room Invoice, Room 201</span>
                                <span style="color:#22c55e;font-size:0.6rem;">● SYNC ACTIVE</span>
                            </div>
                            <div class="receipt-row"><span>Room Charges (2 Nights)</span><span>₹2,242</span></div>
                            <div class="receipt-row" id="receiptFood" style="display:none;"><span>Restaurant, Dinner Naan &amp; Curry</span><span>₹425</span></div>
                            <div class="receipt-row" id="receiptDrink" style="display:none;"><span>Bar, Premium Mocktails x2</span><span>₹400</span></div>
                            <div class="receipt-row"><span>GST (12%)</span><span>₹269</span></div>
                            <div class="receipt-row total"><span>Total Due</span><span id="receiptTotal">₹2,511</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feature 3: Multi-Vendor -->
            <div class="feature-item-row">
                <div class="feature-content">
                    <span class="eyebrow tone-dark">Platform Architecture</span>
                    <h3 class="feature-title">Multi-Vendor. Infinitely Scalable.</h3>
                    <p class="feature-desc">PixelGo is a true multi-tenant SaaS. Each vendor gets a completely isolated workspace, their own data, staff, inventory, websites, and analytics. No cross-contamination. No shared credentials.</p>
                    <ul class="feat-points-list">
                        <li class="feat-point-row">
                            <span class="feat-point-icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/></svg></span>
                            <div class="feat-point-text-box">
                                <h4>Isolated Vendor Workspaces</h4>
                                <p>Hotel A staff can never see Hotel B data. 100% data isolation enforced at L1.</p>
                            </div>
                        </li>
                        <li class="feat-point-row">
                            <span class="feat-point-icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></span>
                            <div class="feat-point-text-box">
                                <h4>White-Label Guest Portals</h4>
                                <p>Each vendor gets booking.theirhotelname.com, their logo, their brand.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="feature-visual">
                    <div class="vendor-vis">
                        <div style="font-size:0.625rem;color:var(--ink-soft);text-transform:uppercase;letter-spacing:0.1em;font-weight:600">Platform Architecture Layers</div>
                        <div class="vendor-layers">
                            <div class="v-layer" id="layerVendor">
                                <div class="vl-dot"></div>
                                <div>
                                    <div class="vl-name">Vendor Admin</div>
                                    <div class="vl-desc">Hotel owner, isolated workspace, all outlets</div>
                                </div>
                                <div class="vl-tag">L1</div>
                            </div>
                            <div class="v-layer" id="layerModule">
                                <div class="vl-dot"></div>
                                <div>
                                    <div class="vl-name">Business Modules</div>
                                    <div class="vl-desc">PMS / POS / Bar / Resort / Banquet</div>
                                </div>
                                <div class="vl-tag">L2</div>
                            </div>
                            <div class="v-layer" id="layerStaff">
                                <div class="vl-dot"></div>
                                <div>
                                    <div class="vl-name">Staff &amp; Reception</div>
                                    <div class="vl-desc">Role-based limited access duties</div>
                                </div>
                                <div class="vl-tag">L3</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6) Image Gallery Marquee (Seamless Infinite Snake Loop) -->
    <div class="gallery-marquee-wrapper reveal-inview">
        <div class="gallery-marquee-scrim-left"></div>
        <div class="gallery-marquee-scrim-right"></div>
        <div class="gallery-marquee">
            <!-- SET A -->
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_1_1786214555901.png') }}" alt="Hotel Exterior" loading="lazy">
                <div class="marquee-overlay">
                    <h3>Triple-Threat Engine</h3>
                    <p>Manage Daily, Hourly, and Monthly bookings natively in one calendar.</p>
                </div>
            </div>
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_2_1786214573800.png') }}" alt="Resort Pool" loading="lazy">
                <div class="marquee-overlay">
                    <h3>Zero Leakage</h3>
                    <p>Every restaurant order syncs instantly to the room invoice.</p>
                </div>
            </div>
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_3_1786214590813.png') }}" alt="Hotel Room" loading="lazy">
                <div class="marquee-overlay">
                    <h3>100% Data Isolation</h3>
                    <p>Multi-vendor architecture built for Indian hospitality groups.</p>
                </div>
            </div>
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_4_1786214607462.png') }}" alt="Hotel Restaurant" loading="lazy">
                <div class="marquee-overlay">
                    <h3>Smart Analytics</h3>
                    <p>Real-time P&amp;L visibility. Stop guessing your true profit.</p>
                </div>
            </div>
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_5_1786214624472.png') }}" alt="Hotel Bathroom" loading="lazy">
                <div class="marquee-overlay">
                    <h3>System Driven</h3>
                    <p>Embed your operations in software, not individual staff heads.</p>
                </div>
            </div>
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_6_1786214642056.png') }}" alt="Hotel Reception" loading="lazy">
                <div class="marquee-overlay">
                    <h3>White-Label Portal</h3>
                    <p>Let guests book via your own branded subdomain portal.</p>
                </div>
            </div>

            <!-- SET B (Duplicated for 100% Zero-Gap Infinite Loop) -->
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_1_1786214555901.png') }}" alt="Hotel Exterior" loading="lazy">
                <div class="marquee-overlay">
                    <h3>Triple-Threat Engine</h3>
                    <p>Manage Daily, Hourly, and Monthly bookings natively in one calendar.</p>
                </div>
            </div>
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_2_1786214573800.png') }}" alt="Resort Pool" loading="lazy">
                <div class="marquee-overlay">
                    <h3>Zero Leakage</h3>
                    <p>Every restaurant order syncs instantly to the room invoice.</p>
                </div>
            </div>
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_3_1786214590813.png') }}" alt="Hotel Room" loading="lazy">
                <div class="marquee-overlay">
                    <h3>100% Data Isolation</h3>
                    <p>Multi-vendor architecture built for Indian hospitality groups.</p>
                </div>
            </div>
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_4_1786214607462.png') }}" alt="Hotel Restaurant" loading="lazy">
                <div class="marquee-overlay">
                    <h3>Smart Analytics</h3>
                    <p>Real-time P&amp;L visibility. Stop guessing your true profit.</p>
                </div>
            </div>
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_5_1786214624472.png') }}" alt="Hotel Bathroom" loading="lazy">
                <div class="marquee-overlay">
                    <h3>System Driven</h3>
                    <p>Embed your operations in software, not individual staff heads.</p>
                </div>
            </div>
            <div class="gallery-marquee-item">
                <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_6_1786214642056.png') }}" alt="Hotel Reception" loading="lazy">
                <div class="marquee-overlay">
                    <h3>White-Label Portal</h3>
                    <p>Let guests book via your own branded subdomain portal.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 8) Comparison Section -->
    <section class="comparison-section" id="comparison">
        <div class="comparison-header">
            <div class="eyebrow tone-dark">Why Operators Switch</div>
            <h2 class="features-section-title">Legacy tools vs. PixelGo HMS</h2>
            <p class="features-section-desc">eZee and Hotelogix were built 15 years ago for daily bookings only. They patch new features on old foundations. PixelGo was designed from scratch for how Indian hospitality actually works.</p>
        </div>

        <div class="comp-table-wrap reveal-inview">
            <table class="comp-table">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th>eZee / Hotelogix</th>
                        <th>Little Hotelier</th>
                        <th class="th-pixelgo">PixelGo HMS<br><span style="font-size:0.75rem; color:var(--accent-gold); font-weight:normal; letter-spacing:0.05em; display:block; margin-top:4px;">India's #1</span></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="comp-feature">Daily / Hourly / Monthly Booking</div>
                            <div class="comp-sub">Native in one core engine</div>
                        </td>
                        <td class="check-partial">~</td>
                        <td class="check-no">✗</td>
                        <td class="comp-pg check-yes">✓</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="comp-feature">Native Restaurant POS</div>
                            <div class="comp-sub">KOT + room bills sync</div>
                        </td>
                        <td class="check-no">✗</td>
                        <td class="check-no">✗</td>
                        <td class="comp-pg check-yes">✓</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="comp-feature">Bar / Liquor Operations</div>
                            <div class="comp-sub">Liquor inventory + POS</div>
                        </td>
                        <td class="check-no">✗</td>
                        <td class="check-no">✗</td>
                        <td class="comp-pg check-yes">✓</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="comp-feature">Banquet &amp; Events BEO</div>
                            <div class="comp-sub">Venue blocker, packages, decoration pricing</div>
                        </td>
                        <td class="check-partial">~</td>
                        <td class="check-no">✗</td>
                        <td class="comp-pg check-yes">✓</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="comp-feature">Multi-Vendor SaaS</div>
                            <div class="comp-sub">Isolated vendor workspace &amp; domain white-labeling</div>
                        </td>
                        <td class="check-no">✗</td>
                        <td class="check-no">✗</td>
                        <td class="comp-pg check-yes">✓</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="comp-feature">Flutter Mobile App</div>
                            <div class="comp-sub">Full system control on your smartphone</div>
                        </td>
                        <td class="check-no">✗</td>
                        <td class="check-partial">~</td>
                        <td class="comp-pg check-yes">✓</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="comp-btn-row-desktop">
                        <td style="border:none; background:transparent;"></td>
                        <td style="border:none; background:transparent;"></td>
                        <td style="border:none; background:transparent;"></td>
                        <td class="comp-pg" style="text-align:center;">
                            <button class="btn-pill variant-solid js-book-visit-btn" style="white-space: nowrap;">Register Business</button>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <!-- 9) Mobile App Section -->
        <!-- 9) Flutter Mobile App Showcase Section (iPhone 16 Pro Titanium Frame) -->
    <section class="mobile-section" id="mobile">
        <div class="mobile-container">
            <div class="mobile-left">
                <div class="eyebrow tone-light">Flutter Staff Operations App</div>
                <h2 class="mobile-title">Your Entire Hotel Operation<br><span style="color:#4C6FFF;">In Your Pocket</span></h2>
                <p class="features-section-desc">Not just a passive dashboard. PixelGo empowers your front desk, restaurant waiters, and housekeeping staff with real-time operational execution from any smartphone.</p>

                <div class="mobile-feats-grid">
                    <div class="mobile-feat-box">
                        <div class="m-feat-icon-wrap"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg></div>
                        <div>
                            <span class="mobile-feat-name">Live Dashboard</span>
                            <p class="mobile-feat-desc">Real-time occupancy, revenue, and active stay counts at a glance.</p>
                        </div>
                    </div>
                    <div class="mobile-feat-box">
                        <div class="m-feat-icon-wrap"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg></div>
                        <div>
                            <span class="mobile-feat-name">Instant Check-In</span>
                            <p class="mobile-feat-desc">Scan guest ID, assign room, and collect payment instantly.</p>
                        </div>
                    </div>
                    <div class="mobile-feat-box">
                        <div class="m-feat-icon-wrap"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></div>
                        <div>
                            <span class="mobile-feat-name">KOT &amp; POS Firing</span>
                            <p class="mobile-feat-desc">Waiters fire KOT orders directly to kitchen bluetooth printers.</p>
                        </div>
                    </div>
                    <div class="mobile-feat-box">
                        <div class="m-feat-icon-wrap"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
                        <div>
                            <span class="mobile-feat-name">Floating Outlet Switcher</span>
                            <p class="mobile-feat-desc">Switch between Hotel, Restaurant, and Bar context in 1 tap.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ultra-Sleek iPhone 16 Pro Titanium Frame -->
            <div class="mobile-right">
                <div class="iphone16-mockup-wrapper">
                    <div class="iphone16-glow-aura"></div>
                    <div class="iphone16-frame">
                        <div class="iphone16-dynamic-island">
                            <div class="di-camera"></div>
                            <div class="di-sensor"></div>
                        </div>
                        <div class="iphone16-screen">
                            <div class="ip-screen-header">
                                <div>
                                    <div class="ip-brand-name">PixelGo Staff HMS</div>
                                    <div class="ip-status-badge">● Live Sync Active</div>
                                </div>
                                <div class="ip-avatar-chip">Staff #104</div>
                            </div>
                            
                            <!-- App Stat Cards -->
                            <div class="ip-stat-cards-grid">
                                <div class="ip-mini-card">
                                    <span class="ip-mc-title">Occupancy</span>
                                    <span class="ip-mc-val">88%</span>
                                    <span class="ip-mc-sub">22/25 Rooms</span>
                                </div>
                                <div class="ip-mini-card highlight">
                                    <span class="ip-mc-title">Today's POS</span>
                                    <span class="ip-mc-val">₹14,850</span>
                                    <span class="ip-mc-sub">+18 KOT Orders</span>
                                </div>
                            </div>

                            <!-- Live Action Feed -->
                            <div class="ip-feed-box">
                                <div class="ip-feed-head">Live Operations Stream</div>
                                <div class="ip-feed-item">
                                    <div class="ip-feed-dot green"></div>
                                    <div>
                                        <div class="ip-feed-title">KOT Fired — Table 04</div>
                                        <div class="ip-feed-sub">2x Butter Naan, 1x Paneer Tikka</div>
                                    </div>
                                    <span class="ip-feed-time">1m ago</span>
                                </div>
                                <div class="ip-feed-item">
                                    <div class="ip-feed-dot blue"></div>
                                    <div>
                                        <div class="ip-feed-title">Room 204 Checked In</div>
                                        <div class="ip-feed-sub">Daily Stay • Folio #8402</div>
                                    </div>
                                    <span class="ip-feed-time">4m ago</span>
                                </div>
                            </div>

                            <button class="ip-action-btn" type="button">⚡ Create Quick Order</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10) Testimonials Section -->
    <section class="testimonials-section" id="testimonials">
        <div>
            <div class="eyebrow tone-dark">What players say</div>
            <h2 class="testimonials-title" id="testimonialsTitle">Loved by the<br>Locker Room</h2>
        </div>

        <ul class="testimonials-grid">
            <li class="reveal-inview">
                <figure class="testimonial-card js-hover-lift">
                    <span class="testimonial-quote-icon">"</span>
                    <blockquote class="testimonial-text">We switched from eZee six months ago. The difference is night and day, our restaurant revenue is now fully captured on every room bill. We recovered ₹40,000 in the first month alone.</blockquote>
                    <figcaption class="testimonial-author">
                        <div class="author-name">Hans Ojha</div>
                        <div class="author-role">Owner, HRG Hospitality Group, Raipur</div>
                    </figcaption>
                </figure>
            </li>
            <li class="reveal-inview" style="transition-delay: 120ms;">
                <figure class="testimonial-card js-hover-lift">
                    <span class="testimonial-quote-icon">"</span>
                    <blockquote class="testimonial-text">We run a hotel, a restaurant, and a banquet hall. Before PixelGo we had three different systems. Now everything is one screen. Banquet invoices, food orders, room bills, all in one place.</blockquote>
                    <figcaption class="testimonial-author">
                        <div class="author-name">Rajesh Sharma</div>
                        <div class="author-role">GM, The Grand Residency, Nagpur</div>
                    </figcaption>
                </figure>
            </li>
            <li class="reveal-inview" style="transition-delay: 240ms;">
                <figure class="testimonial-card js-hover-lift">
                    <span class="testimonial-quote-icon">"</span>
                    <blockquote class="testimonial-text">The hourly booking feature alone pays for the subscription. We get transit guests and couples that we were turning away before. The grace buffer is something no other HMS in India offers natively.</blockquote>
                    <figcaption class="testimonial-author">
                        <div class="author-name">Pankaj Kumar</div>
                        <div class="author-role">Owner, Shiv Palace Hotels, Indore</div>
                    </figcaption>
                </figure>
            </li>
        </ul>
    </section>

    <!-- 7) PixelGo Workflow Section -->
        <!-- PixelGo Workflow Section (Seamless 3s Infinite Carousel & Progress Bar) -->
    <section class="how-it-works-section" id="workflow">
        <div class="hiw-container">
            <div class="hiw-header reveal-inview">
                <span class="hiw-eyebrow">PIXELGO WORKFLOW</span>
                <h2 class="hiw-title">Simplify Your Hotel Operations</h2>
                <p class="hiw-subtitle">Three steps to unify your property management.</p>
            </div>

            <div class="hiw-carousel-viewport">
                <div class="hiw-carousel-track" id="workflowTrack">
                    <!-- Slide 1 -->
                    <div class="hiw-card hiw-slide">
                        <div class="hiw-image-col">
                            <span class="hiw-step-num">01</span>
                            <img src="{{ asset('assets/templates/basic/new_landing/images/society_exterior.png') }}" alt="Setup Property" loading="lazy">
                        </div>
                        <div class="hiw-content-col">
                            <h3 class="hiw-card-title">Set Up Your Property</h3>
                            <p class="hiw-card-subtitle">Configure your hotel structure and business modules in minutes.</p>
                            <div class="hiw-features">
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Define room categories</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Set up POS outlets</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Configure staff roles</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Customize billing &amp; taxes</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="hiw-card hiw-slide">
                        <div class="hiw-image-col">
                            <span class="hiw-step-num">02</span>
                            <img src="{{ asset('assets/templates/basic/new_landing/images/modern_interior.png') }}" alt="Automate Operations" loading="lazy">
                        </div>
                        <div class="hiw-content-col">
                            <h3 class="hiw-card-title">Automate Daily Operations</h3>
                            <p class="hiw-card-subtitle">Manage bookings, check-ins, and POS from a single unified dashboard.</p>
                            <div class="hiw-features">
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Daily &amp; Hourly bookings</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Real-time POS to room sync</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Instant KOT printing</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Automated guest comms</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="hiw-card hiw-slide">
                        <div class="hiw-image-col">
                            <span class="hiw-step-num">03</span>
                            <img src="{{ asset('assets/templates/basic/new_landing/images/living_room_tv.png') }}" alt="Track Revenue" loading="lazy">
                        </div>
                        <div class="hiw-content-col">
                            <h3 class="hiw-card-title">Track &amp; Grow Revenue</h3>
                            <p class="hiw-card-subtitle">Make informed decisions with real-time analytics and zero revenue leakage.</p>
                            <div class="hiw-features">
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Live P&amp;L dashboard</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Track staff performance</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Multi-vendor data isolation</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>White-label booking engine</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 1 Clone for Seamless Forward Loop -->
                    <div class="hiw-card hiw-slide hiw-clone-slide">
                        <div class="hiw-image-col">
                            <span class="hiw-step-num">01</span>
                            <img src="{{ asset('assets/templates/basic/new_landing/images/society_exterior.png') }}" alt="Setup Property" loading="lazy">
                        </div>
                        <div class="hiw-content-col">
                            <h3 class="hiw-card-title">Set Up Your Property</h3>
                            <p class="hiw-card-subtitle">Configure your hotel structure and business modules in minutes.</p>
                            <div class="hiw-features">
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Define room categories</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Set up POS outlets</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Configure staff roles</span></div>
                                <div class="hiw-feature"><div class="hiw-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M5 13l4 4L19 7" /></svg></div><span>Customize billing &amp; taxes</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Progress Navigation -->
            <div class="hiw-nav-bar">
                <button class="hiw-nav-item active" data-index="0" type="button">
                    <span class="hiw-nav-num">01</span>
                    <span class="hiw-nav-label">Setup Property</span>
                    <div class="hiw-progress-track"><div class="hiw-progress-fill" id="hiwProgress0"></div></div>
                </button>
                <button class="hiw-nav-item" data-index="1" type="button">
                    <span class="hiw-nav-num">02</span>
                    <span class="hiw-nav-label">Automate Operations</span>
                    <div class="hiw-progress-track"><div class="hiw-progress-fill" id="hiwProgress1"></div></div>
                </button>
                <button class="hiw-nav-item" data-index="2" type="button">
                    <span class="hiw-nav-num">03</span>
                    <span class="hiw-nav-label">Grow Revenue</span>
                    <div class="hiw-progress-track"><div class="hiw-progress-fill" id="hiwProgress2"></div></div>
                </button>
            </div>
        </div>
    </section>

    

    <!-- 11) Blog Section -->
    <section class="blog-section" id="blog">
        <div>
            <div class="eyebrow tone-dark">Insights &amp; Engineering</div>
            <h2 class="testimonials-title">Hospitality Playbooks<br>&amp; Tech Notes</h2>
        </div>

        <div class="blog-grid">
            <div class="blog-card reveal-inview">
                <div class="blog-meta">
                    <span class="blog-tag">Operations</span>
                    <span class="blog-read-time">5 min read</span>
                </div>
                <h3 class="blog-title">Why Hourly Bookings Are the Hidden Profit Center of Indian Hotels</h3>
                <p class="blog-desc">How smart grace buffers, automated cleaning readiness alerts, and dynamic hourly pricing increase room revenue by 35% without adding overhead.</p>
                <a href="#playbook" class="blog-link">Read Playbook →</a>
            </div>
            <div class="blog-card reveal-inview" style="transition-delay: 120ms;">
                <div class="blog-meta">
                    <span class="blog-tag" style="background:rgba(0,212,168,0.15);color:var(--brand-light)">Tech Architecture</span>
                    <span class="blog-read-time">7 min read</span>
                </div>
                <h3 class="blog-title">Eliminating Revenue Leakage: POS to Room Charge Real-Time Sync</h3>
                <p class="blog-desc">A technical breakdown of how our event-driven architecture pushes restaurant KOT and bar charges directly to master room invoices in milliseconds.</p>
                <a href="#playbook" class="blog-link">Read Tech Note →</a>
            </div>
            <div class="blog-card reveal-inview" style="transition-delay: 240ms;">
                <div class="blog-meta">
                    <span class="blog-tag" style="background:rgba(201,168,76,0.15);color:var(--accent-gold)">Case Study</span>
                    <span class="blog-read-time">4 min read</span>
                </div>
                <h3 class="blog-title">From 3 Fragmented Systems to 1 Unified Dashboard: A GM's Journey</h3>
                <p class="blog-desc">Discover how a 45-room multi-outlet hotel in Raipur saved 20+ staff hours weekly and recovered ₹40,000 in unbilled restaurant orders during their first 30 days.</p>
                <a href="#playbook" class="blog-link">Read Case Study →</a>
            </div>
        </div>
    </section>

    <!-- 12) Site Footer Partial -->
    @include('templates.basic.landing_footer')

</main>

@endsection