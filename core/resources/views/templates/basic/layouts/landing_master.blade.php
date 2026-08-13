<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelGo HMS — The Hotel Operating System</title>
    <meta name="description" content="Multi-vendor SaaS hospitality platform. Hotels, Restaurants, Bars, Resorts and Banquets — one unified OS.">
    <link rel="manifest" href="{{ route('global.manifest') }}">
    <meta name="theme-color" content="{{ gs()->pwa_theme_color ?? '#4C6FFF' }}">

    <!-- Font Onest -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- New Design Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/templates/basic/new_landing/style.css') }}?v={{ time() }}">

    <style>
        /* Normal Native Smooth Scrolling */
        html, body {
            scroll-behavior: smooth !important;
            overflow-x: clip;
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #030712; }
        ::-webkit-scrollbar-thumb { background: #1f2937; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #374151; }

        /* Butter-Smooth Section Reveal Animation on Scroll */
        .reveal-inview {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-inview.revealed,
        .reveal-inview.in-view {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }

        /* Desktop margins for all sections and footer except hero */
        @media (min-width: 1024px) {
            main>section:not(.hero-scroll-section):not(.hero-section):not(.hero),
            main>footer {
                margin: 20px 60px;
            }
        }

        /* Mobile Zero-Gaps, Remove Curves, and Autofit Padding for all sections */
        @media (max-width: 1023px) {
            main>section:not(.hero-scroll-section):not(.hero-section):not(.hero),
            main>footer {
                margin: 0 !important;
                border-radius: 0 !important;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
                padding-top: 4rem !important;
                padding-bottom: 4rem !important;
            }
        }

        /* HERO RESPONSIVE FIXES */
        @media (max-width: 1023px) {
            .hero-cta { color: #ffffff !important; }
            .hero-section {
                min-height: 100svh !important;
                display: flex !important;
                flex-direction: column !important;
                padding-bottom: 0 !important;
            }
            .hero-main {
                display: flex !important;
                flex-direction: column !important;
                flex: 1 1 auto !important;
            }
            .hero {
                position: relative !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: flex-end !important;
                flex: 1 1 auto !important;
                min-height: 480px !important;
            }
            .hero-media {
                position: absolute !important;
                inset: 0 !important;
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
                z-index: 0 !important;
            }
            .hero-scrim {
                position: absolute !important;
                inset: 0 !important;
                background: linear-gradient(180deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.8) 100%) !important;
                z-index: 1 !important;
                pointer-events: none !important;
            }
            .hero-content {
                position: relative !important;
                z-index: 2 !important;
                padding-bottom: 2rem !important;
                padding-left: 24px !important;
                padding-right: 24px !important;
            }
            .hero-title {
                font-size: clamp(1.75rem, 5vw, 2.5rem) !important;
                font-weight: 300 !important;
                letter-spacing: 0.02em !important;
                line-height: 1.15 !important;
                font-family: var(--sans, sans-serif) !important;
                margin-bottom: 0 !important;
            }
            .hero-copy {
                font-size: 0.85rem !important;
                line-height: 1.5 !important;
                margin-top: 0.6rem !important;
                margin-bottom: 0 !important;
            }
            .hero-foot {
                margin-top: 0.6rem !important;
                margin-bottom: 0 !important;
            }
            .hero-cta {
                font-size: 0.8rem !important;
                padding: 10px 0 !important;
                margin-bottom: 0 !important;
            }
            .hero-cred {
                font-size: 0.65rem !important;
                margin-top: 0.6rem !important;
                margin-bottom: 0 !important;
            }
        }

        /* Mobile Mega Menu Scroll Enable */
        .menu-panel {
            display: block !important;
            overflow-y: auto !important;
            height: 100% !important;
            -webkit-overflow-scrolling: touch !important;
        }
        .menu-inner {
            display: block !important;
            height: auto !important;
            overflow: visible !important;
        }
        .menu-mega-body {
            display: block !important;
            height: auto !important;
            overflow: visible !important;
        }
        .menu-footer {
            margin-top: 2rem !important;
            padding-bottom: 2rem !important;
            display: flex !important;
            justify-content: center !important;
        }
        .menu-logo .logo-mark {
            width: auto !important;
            height: 28px !important;
            max-width: none !important;
        }
        .footer-cta-band {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: wrap !important;
            justify-content: space-between !important;
            align-items: flex-end !important;
            gap: 1.5rem !important;
        }
        .sync-nodes { isolation: isolate !important; }
        .sync-connector { z-index: -1 !important; }

        /* 100% SEAMLESS ZERO-GAP INFINITE SNAKE MARQUEE */
        .gallery-marquee-wrapper {
            overflow: hidden;
            width: 100%;
            position: relative;
            padding: 4rem 0;
            background: #ffffff;
            perspective: 1200px;
        }
        .gallery-marquee-scrim-left,
        .gallery-marquee-scrim-right {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 120px;
            z-index: 20;
            pointer-events: none;
        }
        .gallery-marquee-scrim-left {
            left: 0;
            background: linear-gradient(90deg, #ffffff 0%, rgba(255,255,255,0) 100%);
        }
        .gallery-marquee-scrim-right {
            right: 0;
            background: linear-gradient(-90deg, #ffffff 0%, rgba(255,255,255,0) 100%);
        }
        .gallery-marquee {
            display: flex;
            width: max-content;
            animation: scroll-marquee-infinite 28s linear infinite;
            gap: 1.5rem;
            transform-style: preserve-3d;
            will-change: transform;
        }
        .gallery-marquee:hover {
            animation-play-state: paused;
        }
        @keyframes scroll-marquee-infinite {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(calc(-50% - 0.75rem), 0, 0); }
        }
        .gallery-marquee-item {
            position: relative;
            height: 420px;
            width: 300px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: -15px 15px 25px rgba(0, 0, 0, 0.12);
            transform: rotateY(-12deg) scale(0.96);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            flex-shrink: 0;
        }
        .gallery-marquee-item:hover {
            transform: rotateY(0deg) scale(1.06) translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.35);
            z-index: 10;
        }
        .gallery-marquee-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .marquee-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 4rem 1.5rem 1.5rem;
            background: linear-gradient(to top, rgba(0,0,0,0.88) 0%, rgba(0,0,0,0.4) 60%, transparent 100%);
            color: white;
            text-align: left;
            pointer-events: none;
        }
        .marquee-overlay h3 {
            color: #fff;
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .marquee-overlay p {
            font-size: 0.875rem;
            color: rgba(255,255,255,0.9);
            margin: 0;
            line-height: 1.4;
        }
        @media (max-width: 768px) {
            .gallery-marquee-item {
                height: 320px;
                width: 240px;
                transform: rotateY(0deg) scale(1);
            }
            .gallery-marquee-scrim-left, .gallery-marquee-scrim-right {
                width: 40px;
            }
        }

        /* Split Feature Section (Elevate Your Property) */
        .split-feature-section {
            display: flex;
            align-items: center;
            justify-content: center;
            max-width: 1050px;
            margin: 6rem auto !important;
            padding: 0 24px;
            gap: 7rem; 
        }
        .split-feature-section.reverse {
            flex-direction: row-reverse;
        }
        .split-text {
            flex: 1;
            max-width: 450px; 
            width: 100%;
        }
        .split-image {
            flex: 1;
            max-width: 450px;
            width: 100%;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(0,0,0,0.18);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease;
        }
        .split-image:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 50px rgba(0,0,0,0.25);
        }
        .split-image img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .split-image:hover img {
            transform: scale(1.04);
        }
        @media (max-width: 900px) {
            .split-feature-section, .split-feature-section.reverse {
                flex-direction: column;
                gap: 2rem;
                margin: 2rem auto;
            }
            .split-text, .split-image {
                max-width: 100%;
            }
        }

        /* HOW IT WORKS SECTION (PixelGo Workflow) */
        .how-it-works-section {
            background-color: #030712;
            padding: 6rem 24px;
            color: #ffffff;
            font-family: var(--sans, sans-serif);
            border-radius: 40px;
            box-shadow: inset 0 1px 0 0 rgba(255,255,255,0.08);
        }
        .hiw-container {
            max-width: 1280px;
            margin: 0 auto;
        }
        .hiw-header {
            margin-bottom: 4rem;
        }
        .hiw-eyebrow {
            color: #4C6FFF;
            font-size: 0.875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 1rem;
            display: block;
        }
        .hiw-title {
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.1;
        }
        .hiw-subtitle {
            color: #9CA3AF;
            font-size: 1.125rem;
            margin-bottom: 0;
        }
        .hiw-steps {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        .hiw-card {
            background-color: #111827;
            border-radius: 32px;
            display: flex;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
            min-height: 360px;
            gap: 2rem;
            align-items: center;
            padding: 1.5rem;
            transition: transform 0.4s ease, border-color 0.4s ease, box-shadow 0.4s ease;
        }
        .hiw-card:hover {
            transform: translateY(-4px);
            border-color: rgba(76, 111, 255, 0.35);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        .hiw-card.reverse {
            flex-direction: row-reverse;
        }
        .hiw-image-col {
            flex: 1;
            position: relative;
            min-height: 320px;
            border-radius: 24px;
            overflow: hidden;
        }
        .hiw-image-col img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 24px;
            transition: transform 0.6s ease;
        }
        .hiw-card:hover .hiw-image-col img {
            transform: scale(1.04);
        }
        .hiw-step-num {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            font-size: 5rem;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.25);
            line-height: 1;
            pointer-events: none;
            z-index: 2;
        }
        .hiw-card.reverse .hiw-step-num {
            left: auto;
            right: 1.5rem;
        }
        .hiw-content-col {
            flex: 1.2;
            padding: 2rem 3rem 2rem 1rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .hiw-card.reverse .hiw-content-col {
            padding: 2rem 1rem 2rem 3rem;
        }
        .hiw-icon {
            font-size: 2rem;
            margin-bottom: 1.5rem;
            display: inline-block;
        }
        .hiw-card-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: #ffffff;
        }
        .hiw-card-subtitle {
            color: #D1D5DB;
            font-size: 1rem;
            margin-bottom: 2.5rem;
        }
        .hiw-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem 2rem;
        }
        .hiw-feature {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            font-size: 0.9rem;
            color: #E5E7EB;
            font-weight: 500;
        }
        .hiw-check {
            color: #4C6FFF;
            background: rgba(76, 111, 255, 0.15);
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .hiw-check svg {
            width: 12px;
            height: 12px;
        }
        @media (max-width: 900px) {
            .hiw-card, .hiw-card.reverse {
                flex-direction: column;
            }
            .hiw-image-col {
                min-height: 250px;
            }
            .hiw-content-col {
                padding: 2.5rem;
            }
            .hiw-features {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .hiw-step-num {
                top: 1rem;
                left: 1rem;
                font-size: 4rem;
            }
            .hiw-card.reverse .hiw-step-num {
                right: auto;
                left: 1rem;
            }
        }

        /* Pulsing Live Dot Animation */
        .live-pulse {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10B981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-glow 2s infinite;
            margin-right: 6px;
        }
        @keyframes pulse-glow {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* Hover Micro-Interactions on Cards */
        .stat-cell, .pain-card, .testimonial-card, .blog-card, .module-row {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease, box-shadow 0.3s ease !important;
        }
        .stat-cell:hover, .pain-card:hover, .testimonial-card:hover, .blog-card:hover {
            transform: translateY(-4px) !important;
            border-color: rgba(76, 111, 255, 0.3) !important;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1) !important;
        }
        .module-row:hover {
            background: rgba(76, 111, 255, 0.04) !important;
        }
        .module-row:hover .module-arrow {
            transform: translateX(6px);
            color: #4C6FFF;
        }
        .btn-pill, .btn-submit, .hero-cta {
            transition: transform 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease !important;
        }
        .btn-pill:hover, .btn-submit:hover, .hero-cta:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 20px rgba(76, 111, 255, 0.25) !important;
        }
    
/* HERO BRAND CAROUSEL 100% INFINITE ZERO-GAP LOOP */
.hero-brand-track-wrapper {
    overflow: hidden !important;
    position: relative !important;
    width: 100% !important;
}
.hero-brand-track-wrapper::before,
.hero-brand-track-wrapper::after {
    content: "" !important;
    position: absolute !important;
    top: 0 !important;
    bottom: 0 !important;
    width: 80px !important;
    z-index: 2 !important;
    pointer-events: none !important;
}
.hero-brand-track-wrapper::before {
    left: 0 !important;
    background: linear-gradient(90deg, #000000 0%, transparent 100%) !important;
}
.hero-brand-track-wrapper::after {
    right: 0 !important;
    background: linear-gradient(-90deg, #000000 0%, transparent 100%) !important;
}
.hero-brand-track {
    display: flex !important;
    align-items: center !important;
    gap: 16px !important;
    width: max-content !important;
    animation: heroBrandScrollInfinite 35s linear infinite !important;
    will-change: transform !important;
}
.hero-brand-track:hover {
    animation-play-state: paused !important;
}
@keyframes heroBrandScrollInfinite {
    0% { transform: translate3d(0, 0, 0); }
    100% { transform: translate3d(calc(-50% - 8px), 0, 0); }
}

    
/* DISABLE CURTAIN PRELOADER & HERO BLUR TRANSIENT EFFECTS */
.loader-curtain, #preloader {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
}
.rise, .rise-1, .rise-2, .rise-3 {
    opacity: 1 !important;
    transform: none !important;
    filter: none !important;
    animation: none !important;
    transition: none !important;
}

    
/* ============================================================
   DESKTOP & TABLET WIDE MEGA MENU OVERLAY (>= 768px)
   ============================================================ */
.menu-overlay {
    position: fixed !important;
    inset: 0 !important;
    z-index: 99999 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.35s ease !important;
}
.menu-overlay.active {
    opacity: 1 !important;
    visibility: visible !important;
}
.menu-backdrop {
    position: absolute !important;
    inset: 0 !important;
    background: rgba(3, 7, 18, 0.82) !important;
    backdrop-filter: blur(18px) !important;
    -webkit-backdrop-filter: blur(18px) !important;
}
.menu-panel {
    position: relative !important;
    z-index: 2 !important;
    width: 92% !important;
    max-width: 1140px !important;
    max-height: 90vh !important;
    overflow-y: auto !important;
    background: rgba(13, 17, 34, 0.96) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    border-radius: 28px !important;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
    padding: 2.5rem 3rem !important;
    transform: scale(0.95) translateY(20px) !important;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
}
.menu-overlay.active .menu-panel {
    transform: scale(1) translateY(0) !important;
}

.menu-inner {
    display: flex !important;
    flex-direction: column !important;
    gap: 2rem !important;
    height: auto !important;
}

.menu-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-bottom: 1.25rem !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}

/* 3-Column Side-by-Side Grid on Desktop & Tablet (>= 768px) */
@media (min-width: 768px) {
    .menu-mega-body {
        display: grid !important;
        grid-template-columns: 1fr 1fr 1fr !important;
        gap: 2.5rem !important;
        align-items: start !important;
    }
}

@media (max-width: 767px) {
    .menu-panel {
        width: 100% !important;
        height: 100vh !important;
        max-height: 100vh !important;
        border-radius: 0 !important;
        padding: 1.5rem !important;
    }
    .menu-mega-body {
        display: flex !important;
        flex-direction: column !important;
        gap: 1.5rem !important;
    }
}

.menu-mega-col {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.75rem !important;
}

.menu-mega-title {
    font-size: 0.75rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.12em !important;
    color: #4C6FFF !important;
    padding-bottom: 0.75rem !important;
    margin-bottom: 0.25rem !important;
    border-bottom: 1px solid rgba(76, 111, 255, 0.25) !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.menu-mega-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 0.875rem !important;
    padding: 0.875rem 1rem !important;
    border-radius: 14px !important;
    background: rgba(255, 255, 255, 0.02) !important;
    border: 1px solid rgba(255, 255, 255, 0.05) !important;
    transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #ffffff !important;
    text-decoration: none !important;
}

.menu-mega-item:hover {
    background: rgba(76, 111, 255, 0.08) !important;
    border-color: rgba(76, 111, 255, 0.3) !important;
    transform: translateX(6px) !important;
}

.menu-mega-icon {
    font-size: 1.35rem !important;
    flex-shrink: 0 !important;
    margin-top: 2px !important;
}

.menu-mega-name {
    display: block !important;
    font-size: 1.05rem !important;
    font-weight: 600 !important;
    color: #ffffff !important;
    margin-bottom: 2px !important;
}

.menu-mega-desc {
    font-size: 0.82rem !important;
    color: #9CA3AF !important;
    line-height: 1.4 !important;
    margin: 0 !important;
}

.menu-footer {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-top: 1.5rem !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
    margin-top: 0.5rem !important;
}

    
/* ============================================================
   ULTRA-WIDE 1400px MEGA MENU (DARK GLASS + HIGH CONTRAST + HIDDEN SCROLLBAR)
   ============================================================ */
.menu-overlay {
    position: fixed !important;
    inset: 0 !important;
    z-index: 99999 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.35s ease !important;
}
.menu-overlay.active {
    opacity: 1 !important;
    visibility: visible !important;
}
.menu-backdrop {
    position: absolute !important;
    inset: 0 !important;
    background: rgba(3, 7, 18, 0.88) !important;
    backdrop-filter: blur(20px) !important;
    -webkit-backdrop-filter: blur(20px) !important;
}
.menu-panel {
    position: relative !important;
    z-index: 2 !important;
    width: 96% !important;
    max-width: 1400px !important;
    max-height: 92vh !important;
    overflow-y: auto !important;
    background: #080c19 !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    border-radius: 28px !important;
    box-shadow: 0 30px 90px rgba(0, 0, 0, 0.75), inset 0 1px 0 rgba(255, 255, 255, 0.12) !important;
    padding: 2.5rem 3.5rem !important;
    transform: scale(0.96) translateY(15px) !important;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
    
    /* HIDE UGLY SCROLLBAR COMPLETELY */
    -ms-overflow-style: none !important;
    scrollbar-width: none !important;
}
.menu-panel::-webkit-scrollbar {
    display: none !important;
    width: 0 !important;
    height: 0 !important;
}
.menu-overlay.active .menu-panel {
    transform: scale(1) translateY(0) !important;
}

.menu-inner {
    display: flex !important;
    flex-direction: column !important;
    gap: 2rem !important;
    height: auto !important;
}

.menu-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-bottom: 1.25rem !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
}

/* 3-Column Side-by-Side Wide Grid */
@media (min-width: 768px) {
    .menu-mega-body {
        display: grid !important;
        grid-template-columns: 1fr 1fr 1fr !important;
        gap: 3rem !important;
        align-items: start !important;
    }
}

@media (max-width: 767px) {
    .menu-panel {
        width: 100% !important;
        height: 100vh !important;
        max-height: 100vh !important;
        border-radius: 0 !important;
        padding: 1.5rem !important;
    }
    .menu-mega-body {
        display: flex !important;
        flex-direction: column !important;
        gap: 1.5rem !important;
    }
}

.menu-mega-col {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.85rem !important;
}

/* HIGH-CONTRAST TEXT & HEADINGS (NO WHITE-ON-WHITE) */
.menu-mega-title {
    font-size: 0.8rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.14em !important;
    color: #60A5FA !important;
    padding-bottom: 0.75rem !important;
    margin-bottom: 0.25rem !important;
    border-bottom: 1px solid rgba(96, 165, 250, 0.2) !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.menu-mega-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 1rem !important;
    padding: 1rem 1.25rem !important;
    border-radius: 16px !important;
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.06) !important;
    transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #ffffff !important;
    text-decoration: none !important;
}

.menu-mega-item:hover {
    background: rgba(76, 111, 255, 0.12) !important;
    border-color: rgba(96, 165, 250, 0.35) !important;
    transform: translateX(8px) !important;
}

.menu-mega-icon {
    font-size: 1.45rem !important;
    flex-shrink: 0 !important;
    margin-top: 2px !important;
}

.menu-mega-name {
    display: block !important;
    font-size: 1.1rem !important;
    font-weight: 600 !important;
    color: #ffffff !important;
    margin-bottom: 3px !important;
}

.menu-mega-desc {
    font-size: 0.85rem !important;
    color: #94A3B8 !important;
    line-height: 1.45 !important;
    margin: 0 !important;
}

.menu-close {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    color: #ffffff !important;
    border-radius: 50% !important;
    width: 36px !important;
    height: 36px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: background 0.2s ease, transform 0.2s ease !important;
}

.menu-close:hover {
    background: rgba(255, 255, 255, 0.2) !important;
    transform: scale(1.08) !important;
}

.menu-footer {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-top: 1.5rem !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
    margin-top: 0.5rem !important;
}

    
/* ============================================================
   WHITE BACKGROUND MEGA MENU (CRISP DARK TEXT, NO DARK BACKDROP, NO OUTLINE)
   ============================================================ */
.menu-overlay {
    position: fixed !important;
    inset: 0 !important;
    z-index: 99999 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.35s ease !important;
}
.menu-overlay.active {
    opacity: 1 !important;
    visibility: visible !important;
}

/* Remove heavy dark backdrop */
.menu-backdrop {
    position: absolute !important;
    inset: 0 !important;
    background: rgba(255, 255, 255, 0.45) !important;
    backdrop-filter: blur(10px) !important;
    -webkit-backdrop-filter: blur(10px) !important;
}

/* CLEAN WHITE MODAL PANEL (NO BORDER / NO OUTLINE) */
.menu-panel {
    position: relative !important;
    z-index: 2 !important;
    width: 96% !important;
    max-width: 1400px !important;
    max-height: 92vh !important;
    overflow-y: auto !important;
    background: #ffffff !important;
    border: none !important;
    outline: none !important;
    border-radius: 24px !important;
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.15) !important;
    padding: 2.5rem 3.5rem !important;
    transform: scale(0.96) translateY(15px) !important;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #0f172a !important;
    
    /* HIDE SCROLLBAR */
    -ms-overflow-style: none !important;
    scrollbar-width: none !important;
}
.menu-panel::-webkit-scrollbar {
    display: none !important;
    width: 0 !important;
    height: 0 !important;
}
.menu-overlay.active .menu-panel {
    transform: scale(1) translateY(0) !important;
}

.menu-inner {
    display: flex !important;
    flex-direction: column !important;
    gap: 2rem !important;
    height: auto !important;
}

.menu-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-bottom: 1.25rem !important;
    border-bottom: 1px solid #e2e8f0 !important;
}

/* 3-Column Side-by-Side Wide Grid */
@media (min-width: 768px) {
    .menu-mega-body {
        display: grid !important;
        grid-template-columns: 1fr 1fr 1fr !important;
        gap: 3rem !important;
        align-items: start !important;
    }
}

@media (max-width: 767px) {
    .menu-panel {
        width: 100% !important;
        height: 100vh !important;
        max-height: 100vh !important;
        border-radius: 0 !important;
        padding: 1.5rem !important;
    }
    .menu-mega-body {
        display: flex !important;
        flex-direction: column !important;
        gap: 1.5rem !important;
    }
}

.menu-mega-col {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.85rem !important;
}

/* CRISP DARK TEXT & HEADINGS FOR WHITE BACKGROUND */
.menu-mega-title {
    font-size: 0.8rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.14em !important;
    color: #2563EB !important;
    padding-bottom: 0.75rem !important;
    margin-bottom: 0.25rem !important;
    border-bottom: 1px solid #e2e8f0 !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.menu-mega-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 1rem !important;
    padding: 1rem 1.25rem !important;
    border-radius: 16px !important;
    background: #f8fafc !important;
    border: 1px solid #f1f5f9 !important;
    transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #0f172a !important;
    text-decoration: none !important;
}

.menu-mega-item:hover {
    background: #eff6ff !important;
    border-color: #bfdbfe !important;
    transform: translateX(8px) !important;
}

.menu-mega-icon {
    font-size: 1.45rem !important;
    flex-shrink: 0 !important;
    margin-top: 2px !important;
}

.menu-mega-name {
    display: block !important;
    font-size: 1.1rem !important;
    font-weight: 600 !important;
    color: #0f172a !important;
    margin-bottom: 3px !important;
}

.menu-mega-desc {
    font-size: 0.85rem !important;
    color: #475569 !important;
    line-height: 1.45 !important;
    margin: 0 !important;
}

.menu-close {
    background: #f1f5f9 !important;
    border: 1px solid #e2e8f0 !important;
    color: #0f172a !important;
    border-radius: 50% !important;
    width: 36px !important;
    height: 36px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: background 0.2s ease, transform 0.2s ease !important;
}

.menu-close svg {
    stroke: #0f172a !important;
}

.menu-close:hover {
    background: #e2e8f0 !important;
    transform: scale(1.08) !important;
}

.menu-footer {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-top: 1.5rem !important;
    border-top: 1px solid #e2e8f0 !important;
    margin-top: 0.5rem !important;
}

    
/* ============================================================
   MEGA MENU OVERLAY (100% ZERO BACKDROP BEHIND CARD)
   ============================================================ */
.menu-overlay {
    position: fixed !important;
    inset: 0 !important;
    z-index: 99999 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    opacity: 0 !important;
    visibility: hidden !important;
    background: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    transition: opacity 0.3s ease, visibility 0.3s ease !important;
    pointer-events: none !important;
}
.menu-overlay.active {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
}

/* ZERO BACKDROP DIV BEHIND CARD */
.menu-backdrop, #menuBackdrop {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    width: 0 !important;
    height: 0 !important;
    background: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
}

/* FLOATING WHITE MEGA MENU CARD ONLY */
.menu-panel {
    position: relative !important;
    z-index: 2 !important;
    width: 96% !important;
    max-width: 1400px !important;
    max-height: 92vh !important;
    overflow-y: auto !important;
    background: #ffffff !important;
    border: none !important;
    outline: none !important;
    border-radius: 24px !important;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25) !important;
    padding: 2.5rem 3.5rem !important;
    transform: scale(0.96) translateY(15px) !important;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #0f172a !important;
    pointer-events: auto !important;
    
    /* HIDE SCROLLBAR */
    -ms-overflow-style: none !important;
    scrollbar-width: none !important;
}
.menu-panel::-webkit-scrollbar {
    display: none !important;
    width: 0 !important;
    height: 0 !important;
}
.menu-overlay.active .menu-panel {
    transform: scale(1) translateY(0) !important;
}

.menu-inner {
    display: flex !important;
    flex-direction: column !important;
    gap: 2rem !important;
    height: auto !important;
}

.menu-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-bottom: 1.25rem !important;
    border-bottom: 1px solid #e2e8f0 !important;
}

@media (min-width: 768px) {
    .menu-mega-body {
        display: grid !important;
        grid-template-columns: 1fr 1fr 1fr !important;
        gap: 3rem !important;
        align-items: start !important;
    }
}

@media (max-width: 767px) {
    .menu-panel {
        width: 100% !important;
        height: 100vh !important;
        max-height: 100vh !important;
        border-radius: 0 !important;
        padding: 1.5rem !important;
    }
    .menu-mega-body {
        display: flex !important;
        flex-direction: column !important;
        gap: 1.5rem !important;
    }
}

.menu-mega-col {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.85rem !important;
}

.menu-mega-title {
    font-size: 0.8rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.14em !important;
    color: #2563EB !important;
    padding-bottom: 0.75rem !important;
    margin-bottom: 0.25rem !important;
    border-bottom: 1px solid #e2e8f0 !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.menu-mega-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 1rem !important;
    padding: 1rem 1.25rem !important;
    border-radius: 16px !important;
    background: #f8fafc !important;
    border: 1px solid #f1f5f9 !important;
    transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #0f172a !important;
    text-decoration: none !important;
}

.menu-mega-item:hover {
    background: #eff6ff !important;
    border-color: #bfdbfe !important;
    transform: translateX(8px) !important;
}

.menu-mega-icon {
    font-size: 1.45rem !important;
    flex-shrink: 0 !important;
    margin-top: 2px !important;
}

.menu-mega-name {
    display: block !important;
    font-size: 1.1rem !important;
    font-weight: 600 !important;
    color: #0f172a !important;
    margin-bottom: 3px !important;
}

.menu-mega-desc {
    font-size: 0.85rem !important;
    color: #475569 !important;
    line-height: 1.45 !important;
    margin: 0 !important;
}

.menu-close {
    background: #f1f5f9 !important;
    border: 1px solid #e2e8f0 !important;
    color: #0f172a !important;
    border-radius: 50% !important;
    width: 36px !important;
    height: 36px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: background 0.2s ease, transform 0.2s ease !important;
}

.menu-close svg {
    stroke: #0f172a !important;
}

.menu-close:hover {
    background: #e2e8f0 !important;
    transform: scale(1.08) !important;
}

.menu-footer {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-top: 1.5rem !important;
    border-top: 1px solid #e2e8f0 !important;
    margin-top: 0.5rem !important;
}

    
/* ============================================================
   SINGLE FLAT MEGA MENU CONTAINER (OUTER WHITE CARD DELETED)
   ============================================================ */
.menu-overlay {
    position: fixed !important;
    inset: 0 !important;
    z-index: 99999 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    opacity: 0 !important;
    visibility: hidden !important;
    background: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    transition: opacity 0.3s ease, visibility 0.3s ease !important;
    pointer-events: none !important;
}
.menu-overlay.active {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
}

/* ZERO BACKDROP BEHIND CARD */
.menu-backdrop, #menuBackdrop {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    width: 0 !important;
    height: 0 !important;
}

/* SINGLE FLAT DARK/GREY MEGA MENU CONTAINER (WHITE CARD DELETED) */
.menu-panel {
    position: relative !important;
    z-index: 2 !important;
    width: 96% !important;
    max-width: 1400px !important;
    max-height: 92vh !important;
    overflow-y: auto !important;
    background: #080b18 !important; /* Single flat grey/dark layout */
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    border-radius: 20px !important;
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.65) !important;
    padding: 2.5rem 3.5rem !important;
    transform: scale(0.96) translateY(15px) !important;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #ffffff !important;
    pointer-events: auto !important;
    
    /* HIDE SCROLLBAR */
    -ms-overflow-style: none !important;
    scrollbar-width: none !important;
}
.menu-panel::-webkit-scrollbar {
    display: none !important;
    width: 0 !important;
    height: 0 !important;
}
.menu-overlay.active .menu-panel {
    transform: scale(1) translateY(0) !important;
}

.menu-inner {
    display: flex !important;
    flex-direction: column !important;
    gap: 2rem !important;
    background: transparent !important;
    box-shadow: none !important;
    border: none !important;
    padding: 0 !important;
    margin: 0 !important;
}

.menu-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-bottom: 1.25rem !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    background: transparent !important;
}

@media (min-width: 768px) {
    .menu-mega-body {
        display: grid !important;
        grid-template-columns: 1fr 1fr 1fr !important;
        gap: 3rem !important;
        align-items: start !important;
        background: transparent !important;
    }
}

@media (max-width: 767px) {
    .menu-panel {
        width: 100% !important;
        height: 100vh !important;
        max-height: 100vh !important;
        border-radius: 0 !important;
        padding: 1.5rem !important;
    }
    .menu-mega-body {
        display: flex !important;
        flex-direction: column !important;
        gap: 1.5rem !important;
    }
}

.menu-mega-col {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.85rem !important;
    background: transparent !important;
}

.menu-mega-title {
    font-size: 0.8rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.14em !important;
    color: #4C6FFF !important;
    padding-bottom: 0.75rem !important;
    margin-bottom: 0.25rem !important;
    border-bottom: 1px solid rgba(76, 111, 255, 0.25) !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.menu-mega-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 1rem !important;
    padding: 1rem 1.25rem !important;
    border-radius: 14px !important;
    background: rgba(255, 255, 255, 0.04) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #ffffff !important;
    text-decoration: none !important;
}

.menu-mega-item:hover {
    background: rgba(76, 111, 255, 0.15) !important;
    border-color: rgba(76, 111, 255, 0.4) !important;
    transform: translateX(8px) !important;
}

.menu-mega-icon {
    font-size: 1.45rem !important;
    flex-shrink: 0 !important;
    margin-top: 2px !important;
}

.menu-mega-name {
    display: block !important;
    font-size: 1.1rem !important;
    font-weight: 600 !important;
    color: #ffffff !important;
    margin-bottom: 3px !important;
}

.menu-mega-desc {
    font-size: 0.85rem !important;
    color: #9CA3AF !important;
    line-height: 1.45 !important;
    margin: 0 !important;
}

.menu-close {
    background: rgba(255, 255, 255, 0.1) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    color: #ffffff !important;
    border-radius: 50% !important;
    width: 36px !important;
    height: 36px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: background 0.2s ease, transform 0.2s ease !important;
}

.menu-close svg {
    stroke: #ffffff !important;
}

.menu-close:hover {
    background: rgba(255, 255, 255, 0.25) !important;
    transform: scale(1.08) !important;
}

.menu-footer {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-top: 1.5rem !important;
    border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
    margin-top: 0.5rem !important;
    background: transparent !important;
}

    
/* ============================================================
   SMOOTH MEGA MENU (BACKDROP BLUR + WIDE BUTTON + BUTTER-SMOOTH ANIMATION)
   ============================================================ */
.menu-overlay {
    position: fixed !important;
    inset: 0 !important;
    z-index: 99999 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transition: opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.4s ease !important;
    pointer-events: none !important;
}
.menu-overlay.active {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
}

/* BACKDROP OVERLAY WITH SMOOTH BLUR */
.menu-backdrop, #menuBackdrop {
    display: block !important;
    position: absolute !important;
    inset: 0 !important;
    background: rgba(3, 7, 18, 0.65) !important;
    backdrop-filter: blur(14px) !important;
    -webkit-backdrop-filter: blur(14px) !important;
    opacity: 0 !important;
    transition: opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
    pointer-events: auto !important;
}
.menu-overlay.active .menu-backdrop {
    opacity: 1 !important;
}

/* FLOATING MEGA MENU CARD WITH BUTTER-SMOOTH SPRING ANIMATION */
.menu-panel {
    position: relative !important;
    z-index: 2 !important;
    width: 96% !important;
    max-width: 1400px !important;
    max-height: 92vh !important;
    overflow-y: auto !important;
    background: #080b18 !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    border-radius: 24px !important;
    box-shadow: 0 30px 90px rgba(0, 0, 0, 0.7) !important;
    padding: 2.5rem 3.5rem !important;
    opacity: 0 !important;
    transform: scale(0.94) translateY(24px) !important;
    transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #ffffff !important;
    pointer-events: auto !important;
    will-change: transform, opacity !important;
    
    /* HIDE SCROLLBAR */
    -ms-overflow-style: none !important;
    scrollbar-width: none !important;
}
.menu-panel::-webkit-scrollbar {
    display: none !important;
    width: 0 !important;
    height: 0 !important;
}
.menu-overlay.active .menu-panel {
    opacity: 1 !important;
    transform: scale(1) translateY(0) !important;
}

.menu-inner {
    display: flex !important;
    flex-direction: column !important;
    gap: 2rem !important;
}

.menu-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-bottom: 1.25rem !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
}

@media (min-width: 768px) {
    .menu-mega-body {
        display: grid !important;
        grid-template-columns: 1fr 1fr 1fr !important;
        gap: 3rem !important;
        align-items: start !important;
    }
}

@media (max-width: 767px) {
    .menu-panel {
        width: 100% !important;
        height: 100vh !important;
        max-height: 100vh !important;
        border-radius: 0 !important;
        padding: 1.5rem !important;
    }
    .menu-mega-body {
        display: flex !important;
        flex-direction: column !important;
        gap: 1.5rem !important;
    }
}

.menu-mega-col {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.85rem !important;
}

.menu-mega-title {
    font-size: 0.8rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.14em !important;
    color: #4C6FFF !important;
    padding-bottom: 0.75rem !important;
    margin-bottom: 0.25rem !important;
    border-bottom: 1px solid rgba(76, 111, 255, 0.25) !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.menu-mega-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 1rem !important;
    padding: 1rem 1.25rem !important;
    border-radius: 14px !important;
    background: rgba(255, 255, 255, 0.04) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #ffffff !important;
    text-decoration: none !important;
}

.menu-mega-item:hover {
    background: rgba(76, 111, 255, 0.15) !important;
    border-color: rgba(76, 111, 255, 0.4) !important;
    transform: translateX(8px) !important;
}

.menu-mega-icon {
    font-size: 1.45rem !important;
    flex-shrink: 0 !important;
    margin-top: 2px !important;
}

.menu-mega-name {
    display: block !important;
    font-size: 1.1rem !important;
    font-weight: 600 !important;
    color: #ffffff !important;
    margin-bottom: 3px !important;
}

.menu-mega-desc {
    font-size: 0.85rem !important;
    color: #9CA3AF !important;
    line-height: 1.45 !important;
    margin: 0 !important;
}

.menu-close {
    background: rgba(255, 255, 255, 0.1) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    color: #ffffff !important;
    border-radius: 50% !important;
    width: 36px !important;
    height: 36px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: background 0.2s ease, transform 0.2s ease !important;
}

.menu-close svg {
    stroke: #ffffff !important;
}

.menu-close:hover {
    background: rgba(255, 255, 255, 0.25) !important;
    transform: scale(1.08) !important;
}

/* FOOTER & WIDER PROMINENT BUTTON */
.menu-footer {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    padding-top: 1.75rem !important;
    border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
    margin-top: 0.5rem !important;
}

.menu-footer .btn-pill {
    min-width: 260px !important;
    padding: 14px 36px !important;
    font-size: 0.95rem !important;
    font-weight: 700 !important;
    border-radius: 99px !important;
    background: #4C6FFF !important;
    color: #ffffff !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
    box-shadow: 0 10px 30px rgba(76, 111, 255, 0.35) !important;
    transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease !important;
}

.menu-footer .btn-pill:hover {
    background: #3B5BDB !important;
    transform: translateY(-2px) scale(1.02) !important;
    box-shadow: 0 14px 36px rgba(76, 111, 255, 0.5) !important;
}

    
/* ============================================================
   HEADER DROPDOWN BUTTONS (VENDOR & RESELLER)
   ============================================================ */
.header-dropdown-wrap {
    position: relative !important;
    display: inline-block !important;
}
.header-dropdown-btn {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 9px 18px !important;
    border-radius: 99px !important;
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    color: #ffffff !important;
    font-size: 0.85rem !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
    transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease !important;
}
.header-dropdown-btn.variant-brand {
    background: rgba(76, 111, 255, 0.25) !important;
    border-color: rgba(76, 111, 255, 0.4) !important;
}
.header-dropdown-btn:hover,
.header-dropdown-wrap:hover .header-dropdown-btn {
    background: rgba(76, 111, 255, 0.85) !important;
    border-color: #4C6FFF !important;
    color: #ffffff !important;
    box-shadow: 0 8px 20px rgba(76, 111, 255, 0.35) !important;
    transform: translateY(-1px) !important;
}
.dropdown-chevron {
    width: 14px !important;
    height: 14px !important;
    transition: transform 0.25s ease !important;
}
.header-dropdown-wrap.active .dropdown-chevron {
    transform: rotate(180deg) !important;
}

/* DROPDOWN MENU CARD (CLICK-ONLY TOGGLE) */
.header-dropdown-menu {
    position: absolute !important;
    top: calc(100% + 10px) !important;
    right: 0 !important;
    min-width: 240px !important;
    background: rgba(13, 17, 34, 0.96) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    border-radius: 18px !important;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
    padding: 8px !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transform: translateY(10px) scale(0.96) !important;
    transition: opacity 0.25s cubic-bezier(0.16, 1, 0.3, 1), transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.25s ease !important;
    pointer-events: none !important;
    z-index: 100000 !important;
}
.header-dropdown-wrap.active .header-dropdown-menu {
    opacity: 1 !important;
    visibility: visible !important;
    transform: translateY(0) scale(1) !important;
    pointer-events: auto !important;
}

.dropdown-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 10px !important;
    padding: 10px 12px !important;
    border-radius: 12px !important;
    color: #ffffff !important;
    text-decoration: none !important;
    transition: background 0.2s ease, transform 0.2s ease !important;
}
.dropdown-item:hover {
    background: rgba(76, 111, 255, 0.15) !important;
    transform: translateX(4px) !important;
}
.item-icon {
    font-size: 1.1rem !important;
    line-height: 1 !important;
    margin-top: 2px !important;
}
.item-title {
    display: block !important;
    font-size: 0.85rem !important;
    font-weight: 600 !important;
    color: #ffffff !important;
}
.item-sub {
    display: block !important;
    font-size: 0.72rem !important;
    color: #9CA3AF !important;
    margin-top: 2px !important;
}

    
/* ============================================================
   100% SYMMETRICAL SITE HEADER PADDING (MATCHES DESKTOP MARGINS)
   ============================================================ */
.site-header {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    z-index: 9999 !important;
    height: 100px !important;
    pointer-events: none !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    box-sizing: border-box !important;
}

.header-logo, .header-actions {
    pointer-events: auto !important;
    display: flex !important;
    align-items: center !important;
}
.header-actions {
    gap: 14px !important;
}

@media (min-width: 1400px) {
    .site-header {
        padding: 32px 80px !important; /* Symmetrical 80px on Ultra-Wide */
    }
}

@media (min-width: 1024px) and (max-width: 1399px) {
    .site-header {
        padding: 28px 60px !important; /* Symmetrical 60px on Desktop */
    }
}

@media (min-width: 768px) and (max-width: 1023px) {
    .site-header {
        padding: 24px 40px !important; /* Symmetrical 40px on Tablet */
    }
}

@media (max-width: 767px) {
    .site-header {
        padding: 20px 20px !important; /* Symmetrical 20px on Mobile */
    }
    .header-dropdown-btn span {
        display: none !important; /* Icon-only on mobile */
    }
    .header-dropdown-btn {
        padding: 8px 12px !important;
    }
}

    
/* RESTORED LOGO AT EXACT ORIGINAL POSITION (LEFT: 24px) & RESPONSIVE RIGHT ACTIONS */
@media (min-width: 1200px) {
    .header-actions-wrap {
        right: 60px !important;
    }
}
@media (max-width: 1199px) {
    .header-actions-wrap {
        right: 24px !important;
    }
}

    
/* ============================================================
   CANVAS HERO SCROLLTELLING SECTION (180 FRAMES)
   ============================================================ */
.hero-scroll-section {
    position: relative !important;
    height: 350vh !important;
    background: #000000 !important;
}

.hero-sticky-viewport {
    position: sticky !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100vh !important;
    overflow: hidden !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: #000000 !important;
}

#heroCanvas {
    position: absolute !important;
    inset: 0 !important;
    width: 100% !important;
    height: 100% !important;
    z-index: 1 !important;
    pointer-events: none !important;
    background: #000000 !important;
}

.hero-canvas-scrim {
    position: absolute !important;
    inset: 0 !important;
    z-index: 2 !important;
    background: linear-gradient(180deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.7) 100%) !important;
    pointer-events: none !important;
}

.hero-scroll-phase {
    position: absolute !important;
    z-index: 10 !important;
    padding: 0 40px !important;
    max-width: 750px !important;
    text-align: center !important;
    opacity: 0 !important;
    transform: translateY(30px) scale(0.96) !important;
    transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1) !important;
    pointer-events: none !important;
}

.hero-scroll-phase.active {
    opacity: 1 !important;
    transform: translateY(0) scale(1) !important;
    pointer-events: auto !important;
}

.hero-scroll-phase.phase-1 {
    text-align: left !important;
    left: 60px !important;
    top: 25% !important;
}

@media (max-width: 767px) {
    .hero-scroll-phase.phase-1 {
        left: 24px !important;
        right: 24px !important;
        top: 20% !important;
    }
}

.phase-badge {
    display: inline-block !important;
    background: rgba(76, 111, 255, 0.2) !important;
    border: 1px solid rgba(76, 111, 255, 0.4) !important;
    color: #4C6FFF !important;
    padding: 6px 16px !important;
    border-radius: 99px !important;
    font-size: 0.8rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.1em !important;
    margin-bottom: 1rem !important;
}

.phase-heading {
    font-size: clamp(2rem, 4vw, 3.2rem) !important;
    font-weight: 700 !important;
    color: #ffffff !important;
    line-height: 1.15 !important;
    margin-bottom: 1rem !important;
}

.phase-sub {
    font-size: clamp(0.95rem, 1.5vw, 1.15rem) !important;
    color: #D1D5DB !important;
    line-height: 1.5 !important;
    margin: 0 !important;
}

.scroll-prompt {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    margin-top: 2rem !important;
    font-size: 0.78rem !important;
    color: #9CA3AF !important;
    text-transform: uppercase !important;
    letter-spacing: 0.1em !important;
    animation: bounce-subtle 2s infinite !important;
}

.scroll-prompt svg {
    width: 16px !important;
    height: 16px !important;
}

@keyframes bounce-subtle {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(6px); }
}

    
/* ============================================================
   100% FULL-WIDTH HERO SCROLLTELLING SECTION (ZERO MARGIN, NO BOXING)
   ============================================================ */
main {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
}

.hero-scroll-section {
    position: relative !important;
    width: 100vw !important;
    max-width: 100vw !important;
    height: 400vh !important; /* 4x viewport height for smooth scrolling */
    margin: 0 !important;
    padding: 0 !important;
    left: 50% !important;
    right: 50% !important;
    margin-left: -50vw !important;
    margin-right: -50vw !important;
    background: #000000 !important;
    border-radius: 0 !important;
}

.hero-sticky-viewport {
    position: sticky !important;
    top: 0 !important;
    left: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: #000000 !important;
}

#heroCanvas {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    z-index: 1 !important;
    pointer-events: none !important;
    background: #000000 !important;
    object-fit: cover !important;
}

.hero-canvas-scrim {
    position: absolute !important;
    inset: 0 !important;
    z-index: 2 !important;
    background: linear-gradient(180deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.7) 100%) !important;
    pointer-events: none !important;
}

.hero-scroll-phase {
    position: absolute !important;
    z-index: 10 !important;
    padding: 0 40px !important;
    max-width: 750px !important;
    text-align: center !important;
    opacity: 0 !important;
    transform: translateY(30px) scale(0.96) !important;
    transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1) !important;
    pointer-events: none !important;
}

.hero-scroll-phase.active {
    opacity: 1 !important;
    transform: translateY(0) scale(1) !important;
    pointer-events: auto !important;
}

.hero-scroll-phase.phase-1 {
    text-align: left !important;
    left: 60px !important;
    top: 25% !important;
}

@media (max-width: 767px) {
    .hero-scroll-phase.phase-1 {
        left: 24px !important;
        right: 24px !important;
        top: 20% !important;
    }
}

    
/* REMOVE ALL CSS TRANSFORMS ON HERO SCROLL SECTION TO PRESERVE FIXED PINNING */
.hero-scroll-section, main {
    transform: none !important;
    perspective: none !important;
    filter: none !important;
    will-change: auto !important;
}

    
/* ============================================================
   SYMMETRICAL HEADER PADDING & LEFT-ALIGNED HERO OVERLAYS
   ============================================================ */
.header-logo-wrap {
    position: absolute !important;
    top: 24px !important;
    pointer-events: auto !important;
    display: block !important;
    text-decoration: none !important;
}

.header-actions-wrap {
    position: absolute !important;
    top: 24px !important;
    pointer-events: auto !important;
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
}

@media (min-width: 1024px) {
    .header-logo-wrap {
        left: 60px !important; /* Exact 60px desktop padding matching sections */
    }
    .header-actions-wrap {
        right: 60px !important; /* Exact 60px desktop padding matching sections */
    }
}

@media (max-width: 1023px) {
    .header-logo-wrap {
        left: 24px !important;
        top: 20px !important;
    }
    .header-actions-wrap {
        right: 24px !important;
        top: 20px !important;
    }
}

/* 100% LEFT-ALIGNED HERO SCROLLTELLING OVERLAYS */
.hero-scroll-phase {
    position: absolute !important;
    z-index: 10 !important;
    padding: 0 !important;
    max-width: 680px !important;
    text-align: left !important;
    opacity: 0 !important;
    transform: translateY(30px) scale(0.96) !important;
    transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1) !important;
    pointer-events: none !important;
}

.hero-scroll-phase.phase-1,
.hero-scroll-phase.phase-2,
.hero-scroll-phase.phase-3 {
    text-align: left !important;
    left: 60px !important;
    top: 28% !important;
}

@media (max-width: 1023px) {
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3 {
        left: 24px !important;
        right: 24px !important;
        max-width: calc(100vw - 48px) !important;
        top: 22% !important;
    }
}

    
/* ============================================================
   MOBILE & TABLET RESPONSIVE HERO SCROLLTELLING STYLES
   ============================================================ */
@media (max-width: 1023px) {
    .hero-scroll-section {
        height: 320vh !important;
        width: 100% !important;
        max-width: 100% !important;
        left: 0 !important;
        right: 0 !important;
        margin: 0 !important;
    }
    .hero-sticky-viewport {
        width: 100% !important;
        height: 100vh !important;
    }
    #heroCanvas {
        width: 100% !important;
        height: 100% !important;
    }
}

@media (max-width: 767px) {
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3 {
        left: 16px !important;
        right: 16px !important;
        width: calc(100% - 32px) !important;
        max-width: calc(100% - 32px) !important;
        top: auto !important;
        bottom: 8% !important;
        text-align: center !important;
        background: rgba(8, 12, 25, 0.82) !important;
        backdrop-filter: blur(16px) !important;
        -webkit-backdrop-filter: blur(16px) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 20px !important;
        padding: 1.25rem 1rem !important;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6) !important;
    }
    .hero-title, .phase-heading {
        font-size: 1.55rem !important;
        line-height: 1.25 !important;
        margin-bottom: 0.5rem !important;
    }
    .hero-copy, .phase-sub {
        font-size: 0.85rem !important;
        line-height: 1.4 !important;
    }
    .hero-foot {
        margin-top: 0.75rem !important;
    }
    .hero-cta {
        padding: 10px 18px !important;
        font-size: 0.82rem !important;
    }
    .scroll-prompt {
        margin-top: 0.75rem !important;
        justify-content: center !important;
    }
}

    
/* ============================================================
   WHITE PILL BADGES & POP-UP GLASS MOTION WIDGETS
   ============================================================ */
.white-pill {
    background: #ffffff !important;
    color: #080c19 !important;
    font-weight: 800 !important;
    border: none !important;
    box-shadow: 0 6px 20px rgba(255, 255, 255, 0.35) !important;
    padding: 7px 18px !important;
    border-radius: 99px !important;
    margin-bottom: 1.25rem !important;
    display: inline-block !important;
    letter-spacing: 0.08em !important;
}

.pos-widget-row {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    margin: 1.25rem 0 !important;
    flex-wrap: wrap !important;
}

.pos-chip {
    background: rgba(255, 255, 255, 0.12) !important;
    border: 1px solid rgba(255, 255, 255, 0.28) !important;
    backdrop-filter: blur(14px) !important;
    -webkit-backdrop-filter: blur(14px) !important;
    padding: 10px 16px !important;
    border-radius: 14px !important;
    color: #ffffff !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    font-weight: 700 !important;
    font-size: 0.9rem !important;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5) !important;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

.pos-chip:hover {
    transform: translateY(-3px) scale(1.05) !important;
    border-color: rgba(76, 111, 255, 0.6) !important;
}

.chip-sync-arrow {
    color: #4C6FFF !important;
    font-weight: 800 !important;
    font-size: 1.1rem !important;
}

.outlet-widget-grid {
    display: flex !important;
    gap: 10px !important;
    flex-wrap: wrap !important;
    margin: 1.25rem 0 !important;
}

.outlet-chip {
    background: rgba(76, 111, 255, 0.18) !important;
    border: 1px solid rgba(76, 111, 255, 0.45) !important;
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
    color: #ffffff !important;
    padding: 8px 16px !important;
    border-radius: 99px !important;
    font-size: 0.85rem !important;
    font-weight: 700 !important;
    box-shadow: 0 8px 25px rgba(0,0,0,0.4) !important;
}

.hero-desc-widget {
    background: rgba(255, 255, 255, 0.06) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    backdrop-filter: blur(14px) !important;
    -webkit-backdrop-filter: blur(14px) !important;
    border-radius: 16px !important;
    padding: 1rem 1.25rem !important;
    margin-top: 1rem !important;
}

@media (max-width: 767px) {
    .mobile-phase1-layout {
        display: flex !important;
        flex-direction: column !important;
        gap: 0.5rem !important;
    }
    .pos-widget-row {
        justify-content: center !important;
    }
    .outlet-widget-grid {
        justify-content: center !important;
    }
}

    
/* ============================================================
   100% PURE FULL-BLEED MOBILE HERO CANVAS (ZERO SCRIM, ZERO BLACK BARS)
   ============================================================ */
@media (max-width: 1023px) {
    html, body, main {
        margin: 0 !important;
        padding: 0 !important;
        width: 100vw !important;
        max-width: 100vw !important;
        overflow-x: clip !important;
        background: #090200 !important;
    }

    .hero-scroll-section {
        position: relative !important;
        width: 100vw !important;
        max-width: 100vw !important;
        height: 320vh !important;
        margin: 0 !important;
        padding: 0 !important;
        left: 0 !important;
        right: 0 !important;
        top: 0 !important;
        background: #090200 !important;
    }

    .hero-sticky-viewport {
        position: sticky !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        z-index: 1 !important;
        background: #090200 !important;
    }

    #heroCanvas {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
        display: block !important;
    }

    /* REMOVE DARK SCRIM GRADIENT AT TOP ON MOBILE */
    .hero-canvas-scrim {
        display: none !important;
        background: none !important;
    }

    header {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100vw !important;
        height: 70px !important;
        z-index: 99999 !important;
        background: transparent !important;
        margin: 0 !important;
        padding: 0 !important;
        pointer-events: none !important;
    }

    .header-logo-wrap {
        position: absolute !important;
        left: 16px !important;
        top: 16px !important;
        margin: 0 !important;
        padding: 0 !important;
        pointer-events: auto !important;
    }

    .header-actions-wrap {
        position: absolute !important;
        right: 16px !important;
        top: 16px !important;
        margin: 0 !important;
        padding: 0 !important;
        pointer-events: auto !important;
    }
}

    
        /* Force 100% Zero Padding & Full Viewport Bleed for Hero Scrolltelling Section */
        main > section.hero-scroll-section,
        .hero-scroll-section {
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 0 !important;
            width: 100vw !important;
            max-width: 100vw !important;
            left: 0 !important;
            right: 0 !important;
            top: 0 !important;
        }

        .hero-sticky-viewport {
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        #heroCanvas {
            top: 0 !important;
            left: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            margin: 0 !important;
            padding: 0 !important;
        }

    
/* ============================================================
   PURE TRANSPARENT OVERLAY & 5-PHASE PROGRESSIVE STORYTELLING
   ============================================================ */
@media (max-width: 767px) {
    /* REMOVE DARK CARD BACKGROUNDS ON MOBILE OVERLAYS */
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3,
    .hero-scroll-phase.phase-4,
    .hero-scroll-phase.phase-5 {
        left: 16px !important;
        right: 16px !important;
        width: calc(100vw - 32px) !important;
        max-width: calc(100vw - 32px) !important;
        top: auto !important;
        bottom: 24px !important;
        text-align: left !important;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        padding: 0 !important;
    }

    .hero-title.mobile-full-width,
    .phase-heading.mobile-full-width {
        font-size: 1.85rem !important;
        line-height: 1.2 !important;
        font-weight: 800 !important;
        width: 100% !important;
        max-width: 100% !important;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.95), 0 2px 6px rgba(0, 0, 0, 0.9) !important;
        color: #ffffff !important;
    }

    .hero-copy, .phase-sub {
        font-size: 0.92rem !important;
        line-height: 1.4 !important;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.9) !important;
        color: #e5e7eb !important;
    }
}

/* MEGA MENU OVERLAY FIX */
.menu-overlay {
    position: fixed !important;
    inset: 0 !important;
    z-index: 999999 !important;
    display: none !important;
    opacity: 0 !important;
    transition: opacity 0.3s ease !important;
}

.menu-overlay.active {
    display: flex !important;
    opacity: 1 !important;
}

.menu-backdrop {
    position: absolute !important;
    inset: 0 !important;
    background: rgba(0, 0, 0, 0.75) !important;
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
}

.menu-panel {
    position: relative !important;
    margin: auto !important;
    z-index: 2 !important;
    width: 92% !important;
    max-width: 1200px !important;
    max-height: 88vh !important;
    overflow-y: auto !important;
    background: #080c19 !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    border-radius: 24px !important;
    box-shadow: 0 30px 90px rgba(0, 0, 0, 0.8) !important;
    padding: 2.5rem !important;
    color: #ffffff !important;
}

.menu-columns-grid {
    display: grid !important;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)) !important;
    gap: 2rem !important;
}

.menu-col-title {
    font-size: 1.1rem !important;
    font-weight: 700 !important;
    color: #4C6FFF !important;
    margin-bottom: 1rem !important;
}

.menu-links-list {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.85rem !important;
}

.menu-link-item {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    padding: 10px 14px !important;
    border-radius: 12px !important;
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    color: #ffffff !important;
    text-decoration: none !important;
    transition: background 0.2s, border-color 0.2s !important;
}

.menu-link-item:hover {
    background: rgba(76, 111, 255, 0.15) !important;
    border-color: rgba(76, 111, 255, 0.4) !important;
}

.menu-link-item.highlight-brand {
    background: rgba(76, 111, 255, 0.2) !important;
    border-color: rgba(76, 111, 255, 0.5) !important;
}

.link-title {
    display: block !important;
    font-weight: 700 !important;
    font-size: 0.9rem !important;
}

.link-sub {
    display: block !important;
    font-size: 0.75rem !important;
    color: #9CA3AF !important;
}

    
/* ============================================================
   MOBILE OFF-CANVAS SLIDE DRAWER & ONEST FONT HARMONY
   ============================================================ */
*, body, html, h1, h2, h3, h4, p, span, button, a {
    font-family: 'Onest', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
}

/* 1. Mobile Off-Canvas Drawer Menu (< 1024px) */
@media (max-width: 1023px) {
    .menu-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 999999 !important;
        display: block !important;
        pointer-events: none !important;
        opacity: 1 !important;
    }

    .menu-backdrop {
        position: absolute !important;
        inset: 0 !important;
        background: rgba(0, 0, 0, 0.65) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
        opacity: 0 !important;
        pointer-events: none !important;
        transition: opacity 0.3s ease !important;
    }

    .menu-panel {
        position: fixed !important;
        top: 0 !important;
        right: 0 !important;
        width: 85vw !important;
        max-width: 340px !important;
        height: 100vh !important;
        background: #080c19 !important;
        border-left: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 0 !important;
        box-shadow: -20px 0 60px rgba(0, 0, 0, 0.85) !important;
        padding: 1.5rem !important;
        overflow-y: auto !important;
        transform: translateX(100%) !important;
        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
        pointer-events: auto !important;
        margin: 0 !important;
    }

    .menu-overlay.active .menu-backdrop {
        opacity: 1 !important;
        pointer-events: auto !important;
    }

    .menu-overlay.active .menu-panel {
        transform: translateX(0) !important;
    }

    .desktop-columns-view {
        display: none !important;
    }
    .mobile-offcanvas-view {
        display: block !important;
    }
}

/* 2. Compact Refined White Pills & Onest Fonts */
.white-pill {
    background: #ffffff !important;
    color: #080c19 !important;
    font-weight: 700 !important;
    font-family: 'Onest', sans-serif !important;
    font-size: 0.72rem !important;
    border: none !important;
    box-shadow: 0 4px 14px rgba(255, 255, 255, 0.28) !important;
    padding: 4px 14px !important;
    border-radius: 99px !important;
    margin-bottom: 0.75rem !important;
    display: inline-block !important;
    letter-spacing: 0.04em !important;
}

/* 3. Subtle Glass Bottom Panel on Mobile (24px from bottom) */
@media (max-width: 767px) {
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3,
    .hero-scroll-phase.phase-4,
    .hero-scroll-phase.phase-5 {
        left: 16px !important;
        right: 16px !important;
        width: calc(100vw - 32px) !important;
        max-width: calc(100vw - 32px) !important;
        top: auto !important;
        bottom: 24px !important;
        text-align: left !important;
        background: rgba(8, 12, 25, 0.78) !important;
        backdrop-filter: blur(16px) !important;
        -webkit-backdrop-filter: blur(16px) !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        border-radius: 18px !important;
        padding: 1.1rem 1.25rem !important;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.65) !important;
    }

    .hero-title.mobile-full-width,
    .phase-heading.mobile-full-width {
        font-size: 1.35rem !important;
        line-height: 1.28 !important;
        font-weight: 700 !important;
        font-family: 'Onest', sans-serif !important;
        margin-bottom: 0.35rem !important;
        color: #ffffff !important;
        text-shadow: none !important;
    }

    .hero-copy, .phase-sub {
        font-size: 0.82rem !important;
        line-height: 1.38 !important;
        font-family: 'Onest', sans-serif !important;
        color: #9CA3AF !important;
        text-shadow: none !important;
    }
}

    
/* ============================================================
   FULL-SCREEN TRANSLUCENT GLASS CANVAS MENU (ZERO EMOJIS, ZERO DESCRIPTIONS)
   ============================================================ */
.menu-overlay {
    position: fixed !important;
    inset: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    z-index: 999999 !important;
    display: none !important;
    opacity: 0 !important;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

.menu-overlay.active {
    display: flex !important;
    opacity: 1 !important;
}

.menu-backdrop {
    position: absolute !important;
    inset: 0 !important;
    background: rgba(0, 0, 0, 0.7) !important;
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
}

.menu-panel {
    position: fixed !important;
    inset: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    max-width: 100vw !important;
    max-height: 100vh !important;
    background: rgba(8, 12, 25, 0.88) !important;
    backdrop-filter: blur(24px) !important;
    -webkit-backdrop-filter: blur(24px) !important;
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    padding: 3rem 4rem !important;
    overflow-y: auto !important;
    transform: translateY(-100%) !important;
    transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #ffffff !important;
    z-index: 2 !important;
}

.menu-overlay.active .menu-panel {
    transform: translateY(0) !important;
}

.menu-col-title {
    font-size: 0.95rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.08em !important;
    color: #4C6FFF !important;
    margin-bottom: 1.25rem !important;
}

.menu-link-item {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    padding: 12px 16px !important;
    border-radius: 12px !important;
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    color: #ffffff !important;
    text-decoration: none !important;
    font-weight: 600 !important;
    font-size: 0.95rem !important;
    transition: background 0.2s, border-color 0.2s, transform 0.2s !important;
}

.menu-link-item:hover {
    background: rgba(76, 111, 255, 0.18) !important;
    border-color: rgba(76, 111, 255, 0.45) !important;
    transform: translateX(4px) !important;
}

.link-bullet {
    color: #4C6FFF !important;
    font-weight: 800 !important;
    font-size: 1.1rem !important;
    transition: transform 0.2s !important;
}

.menu-link-item:hover .link-bullet {
    transform: translateX(4px) !important;
}

@media (max-width: 767px) {
    .menu-panel {
        padding: 2rem 1.5rem !important;
    }
}

    
/* ============================================================
   REFINED GLASS TRANSLUCENCY, FLOW ALIGNMENT & TYPOGRAPHY
   ============================================================ */

/* 1. Translucent Glass Card Overlay positioned 36px from bottom */
@media (max-width: 767px) {
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3,
    .hero-scroll-phase.phase-4,
    .hero-scroll-phase.phase-5 {
        left: 16px !important;
        right: 16px !important;
        width: calc(100vw - 32px) !important;
        max-width: calc(100vw - 32px) !important;
        top: auto !important;
        bottom: 36px !important; /* Raised 36px up so Scroll to Explore fits comfortably */
        text-align: center !important;
        background: rgba(8, 12, 25, 0.65) !important; /* Perfect Translucent Glass Opacity */
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 18px !important;
        padding: 1rem 1.15rem !important;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.5) !important;
    }

    .hero-title.mobile-full-width {
        font-size: 1.3rem !important;
        line-height: 1.25 !important;
        font-weight: 600 !important; /* Unbolded clean font */
        font-family: 'Onest', sans-serif !important;
        color: #ffffff !important;
        margin-bottom: 0.3rem !important;
    }

    .phase-sub-clean,
    .phase-heading-clean {
        font-size: 0.92rem !important;
        line-height: 1.4 !important;
        font-weight: 500 !important; /* Unbolded clean font */
        font-family: 'Onest', sans-serif !important;
        color: #e5e7eb !important;
        margin-top: 0.4rem !important;
    }
}

/* 2. Refined White Pills */
.white-pill {
    background: #ffffff !important;
    color: #080c19 !important;
    font-weight: 700 !important;
    font-family: 'Onest', sans-serif !important;
    font-size: 0.68rem !important;
    border: none !important;
    box-shadow: 0 4px 12px rgba(255, 255, 255, 0.25) !important;
    padding: 3px 12px !important;
    border-radius: 99px !important;
    margin-bottom: 0.6rem !important;
    display: inline-block !important;
    letter-spacing: 0.04em !important;
}

/* 3. Clean Flow Row (POS ➔ Room Folio ➔ Analytics) */
.sync-flow-row {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    margin: 0.75rem 0 !important;
    font-size: 0.9rem !important;
    font-family: 'Onest', sans-serif !important;
    color: #ffffff !important;
    font-weight: 500 !important;
}

.flow-step {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    padding: 4px 10px !important;
    border-radius: 8px !important;
    color: #ffffff !important;
}

.flow-arrow {
    color: #4C6FFF !important;
    font-weight: 700 !important;
    font-size: 0.95rem !important;
}

/* 4. Clean Inline Text List (Hotel • Restaurant • Bar • Resort • Banquet) */
.outlet-inline-list {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
    gap: 6px !important;
    margin: 0.75rem 0 !important;
    font-size: 0.88rem !important;
    font-family: 'Onest', sans-serif !important;
    color: #ffffff !important;
    font-weight: 500 !important;
}

.dot-sep {
    color: #4C6FFF !important;
    margin: 0 2px !important;
}

    
/* ============================================================
   PERMANENTLY STICKY HEADER & UNIFORM CARD HEIGHT ALIGNMENT
   ============================================================ */

/* 1. Permanently Sticky Top Header floating over all sections */
.site-sticky-header {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100vw !important;
    height: 76px !important;
    z-index: 999999 !important; /* Topmost layer across entire site */
    background: rgba(8, 12, 25, 0.82) !important;
    backdrop-filter: blur(20px) !important;
    -webkit-backdrop-filter: blur(20px) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 0 60px !important;
    pointer-events: auto !important;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5) !important;
}

@media (max-width: 1023px) {
    .site-sticky-header {
        padding: 0 16px !important;
        height: 64px !important;
    }
    .header-logo-wrap {
        left: 16px !important;
        top: 14px !important;
    }
    .header-actions-wrap {
        right: 16px !important;
        top: 14px !important;
    }
}

/* 2. Uniform Card Height for ALL 5 Hero Overlay Phases */
@media (max-width: 767px) {
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3,
    .hero-scroll-phase.phase-4,
    .hero-scroll-phase.phase-5 {
        left: 16px !important;
        right: 16px !important;
        width: calc(100vw - 32px) !important;
        max-width: calc(100vw - 32px) !important;
        top: auto !important;
        bottom: 100px !important; /* Uniform height matching Phase 5 */
        text-align: center !important;
        background: rgba(8, 12, 25, 0.68) !important;
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 18px !important;
        padding: 1rem 1.15rem !important;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.5) !important;
    }
}

@media (min-width: 768px) {
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3,
    .hero-scroll-phase.phase-4,
    .hero-scroll-phase.phase-5 {
        left: 60px !important;
        top: auto !important;
        bottom: 120px !important; /* Uniform desktop height matching Phase 5 */
        max-width: 650px !important;
        text-align: left !important;
        background: rgba(8, 12, 25, 0.68) !important;
        backdrop-filter: blur(20px) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 20px !important;
        padding: 1.5rem 2rem !important;
    }
}

/* 3. Explore More Button Centering & No Underline */
.hero-foot {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    width: 100% !important;
    margin-top: 0.85rem !important;
}

.hero-cta {
    text-decoration: none !important;
    border-bottom: none !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    text-align: center !important;
    margin: 0 auto !important;
}

.hero-cta:hover {
    text-decoration: none !important;
    border-bottom: none !important;
}

    </style>
<script>
    (function(){
        try {
            if (localStorage.getItem("dpdp_consent_granted_v2") === "true" || sessionStorage.getItem("dpdp_consent_granted_v2") === "true" || document.cookie.indexOf("dpdp_consent=") !== -1) {
                document.write('<style>#dpdpBanner{display:none !important;}
/* ============================================================
   100% PURE FULL-BLEED MOBILE HERO CANVAS (ZERO SCRIM, ZERO BLACK BARS)
   ============================================================ */
@media (max-width: 1023px) {
    html, body, main {
        margin: 0 !important;
        padding: 0 !important;
        width: 100vw !important;
        max-width: 100vw !important;
        overflow-x: clip !important;
        background: #090200 !important;
    }

    .hero-scroll-section {
        position: relative !important;
        width: 100vw !important;
        max-width: 100vw !important;
        height: 320vh !important;
        margin: 0 !important;
        padding: 0 !important;
        left: 0 !important;
        right: 0 !important;
        top: 0 !important;
        background: #090200 !important;
    }

    .hero-sticky-viewport {
        position: sticky !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        z-index: 1 !important;
        background: #090200 !important;
    }

    #heroCanvas {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
        display: block !important;
    }

    /* REMOVE DARK SCRIM GRADIENT AT TOP ON MOBILE */
    .hero-canvas-scrim {
        display: none !important;
        background: none !important;
    }

    header {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100vw !important;
        height: 70px !important;
        z-index: 99999 !important;
        background: transparent !important;
        margin: 0 !important;
        padding: 0 !important;
        pointer-events: none !important;
    }

    .header-logo-wrap {
        position: absolute !important;
        left: 16px !important;
        top: 16px !important;
        margin: 0 !important;
        padding: 0 !important;
        pointer-events: auto !important;
    }

    .header-actions-wrap {
        position: absolute !important;
        right: 16px !important;
        top: 16px !important;
        margin: 0 !important;
        padding: 0 !important;
        pointer-events: auto !important;
    }
}

    
        /* Force 100% Zero Padding & Full Viewport Bleed for Hero Scrolltelling Section */
        main > section.hero-scroll-section,
        .hero-scroll-section {
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 0 !important;
            width: 100vw !important;
            max-width: 100vw !important;
            left: 0 !important;
            right: 0 !important;
            top: 0 !important;
        }

        .hero-sticky-viewport {
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        #heroCanvas {
            top: 0 !important;
            left: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            margin: 0 !important;
            padding: 0 !important;
        }

    
/* ============================================================
   PURE TRANSPARENT OVERLAY & 5-PHASE PROGRESSIVE STORYTELLING
   ============================================================ */
@media (max-width: 767px) {
    /* REMOVE DARK CARD BACKGROUNDS ON MOBILE OVERLAYS */
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3,
    .hero-scroll-phase.phase-4,
    .hero-scroll-phase.phase-5 {
        left: 16px !important;
        right: 16px !important;
        width: calc(100vw - 32px) !important;
        max-width: calc(100vw - 32px) !important;
        top: auto !important;
        bottom: 24px !important;
        text-align: left !important;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        padding: 0 !important;
    }

    .hero-title.mobile-full-width,
    .phase-heading.mobile-full-width {
        font-size: 1.85rem !important;
        line-height: 1.2 !important;
        font-weight: 800 !important;
        width: 100% !important;
        max-width: 100% !important;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.95), 0 2px 6px rgba(0, 0, 0, 0.9) !important;
        color: #ffffff !important;
    }

    .hero-copy, .phase-sub {
        font-size: 0.92rem !important;
        line-height: 1.4 !important;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.9) !important;
        color: #e5e7eb !important;
    }
}

/* MEGA MENU OVERLAY FIX */
.menu-overlay {
    position: fixed !important;
    inset: 0 !important;
    z-index: 999999 !important;
    display: none !important;
    opacity: 0 !important;
    transition: opacity 0.3s ease !important;
}

.menu-overlay.active {
    display: flex !important;
    opacity: 1 !important;
}

.menu-backdrop {
    position: absolute !important;
    inset: 0 !important;
    background: rgba(0, 0, 0, 0.75) !important;
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
}

.menu-panel {
    position: relative !important;
    margin: auto !important;
    z-index: 2 !important;
    width: 92% !important;
    max-width: 1200px !important;
    max-height: 88vh !important;
    overflow-y: auto !important;
    background: #080c19 !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    border-radius: 24px !important;
    box-shadow: 0 30px 90px rgba(0, 0, 0, 0.8) !important;
    padding: 2.5rem !important;
    color: #ffffff !important;
}

.menu-columns-grid {
    display: grid !important;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)) !important;
    gap: 2rem !important;
}

.menu-col-title {
    font-size: 1.1rem !important;
    font-weight: 700 !important;
    color: #4C6FFF !important;
    margin-bottom: 1rem !important;
}

.menu-links-list {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.85rem !important;
}

.menu-link-item {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    padding: 10px 14px !important;
    border-radius: 12px !important;
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    color: #ffffff !important;
    text-decoration: none !important;
    transition: background 0.2s, border-color 0.2s !important;
}

.menu-link-item:hover {
    background: rgba(76, 111, 255, 0.15) !important;
    border-color: rgba(76, 111, 255, 0.4) !important;
}

.menu-link-item.highlight-brand {
    background: rgba(76, 111, 255, 0.2) !important;
    border-color: rgba(76, 111, 255, 0.5) !important;
}

.link-title {
    display: block !important;
    font-weight: 700 !important;
    font-size: 0.9rem !important;
}

.link-sub {
    display: block !important;
    font-size: 0.75rem !important;
    color: #9CA3AF !important;
}

    
/* ============================================================
   MOBILE OFF-CANVAS SLIDE DRAWER & ONEST FONT HARMONY
   ============================================================ */
*, body, html, h1, h2, h3, h4, p, span, button, a {
    font-family: 'Onest', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
}

/* 1. Mobile Off-Canvas Drawer Menu (< 1024px) */
@media (max-width: 1023px) {
    .menu-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 999999 !important;
        display: block !important;
        pointer-events: none !important;
        opacity: 1 !important;
    }

    .menu-backdrop {
        position: absolute !important;
        inset: 0 !important;
        background: rgba(0, 0, 0, 0.65) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
        opacity: 0 !important;
        pointer-events: none !important;
        transition: opacity 0.3s ease !important;
    }

    .menu-panel {
        position: fixed !important;
        top: 0 !important;
        right: 0 !important;
        width: 85vw !important;
        max-width: 340px !important;
        height: 100vh !important;
        background: #080c19 !important;
        border-left: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 0 !important;
        box-shadow: -20px 0 60px rgba(0, 0, 0, 0.85) !important;
        padding: 1.5rem !important;
        overflow-y: auto !important;
        transform: translateX(100%) !important;
        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
        pointer-events: auto !important;
        margin: 0 !important;
    }

    .menu-overlay.active .menu-backdrop {
        opacity: 1 !important;
        pointer-events: auto !important;
    }

    .menu-overlay.active .menu-panel {
        transform: translateX(0) !important;
    }

    .desktop-columns-view {
        display: none !important;
    }
    .mobile-offcanvas-view {
        display: block !important;
    }
}

/* 2. Compact Refined White Pills & Onest Fonts */
.white-pill {
    background: #ffffff !important;
    color: #080c19 !important;
    font-weight: 700 !important;
    font-family: 'Onest', sans-serif !important;
    font-size: 0.72rem !important;
    border: none !important;
    box-shadow: 0 4px 14px rgba(255, 255, 255, 0.28) !important;
    padding: 4px 14px !important;
    border-radius: 99px !important;
    margin-bottom: 0.75rem !important;
    display: inline-block !important;
    letter-spacing: 0.04em !important;
}

/* 3. Subtle Glass Bottom Panel on Mobile (24px from bottom) */
@media (max-width: 767px) {
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3,
    .hero-scroll-phase.phase-4,
    .hero-scroll-phase.phase-5 {
        left: 16px !important;
        right: 16px !important;
        width: calc(100vw - 32px) !important;
        max-width: calc(100vw - 32px) !important;
        top: auto !important;
        bottom: 24px !important;
        text-align: left !important;
        background: rgba(8, 12, 25, 0.78) !important;
        backdrop-filter: blur(16px) !important;
        -webkit-backdrop-filter: blur(16px) !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        border-radius: 18px !important;
        padding: 1.1rem 1.25rem !important;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.65) !important;
    }

    .hero-title.mobile-full-width,
    .phase-heading.mobile-full-width {
        font-size: 1.35rem !important;
        line-height: 1.28 !important;
        font-weight: 700 !important;
        font-family: 'Onest', sans-serif !important;
        margin-bottom: 0.35rem !important;
        color: #ffffff !important;
        text-shadow: none !important;
    }

    .hero-copy, .phase-sub {
        font-size: 0.82rem !important;
        line-height: 1.38 !important;
        font-family: 'Onest', sans-serif !important;
        color: #9CA3AF !important;
        text-shadow: none !important;
    }
}

    
/* ============================================================
   FULL-SCREEN TRANSLUCENT GLASS CANVAS MENU (ZERO EMOJIS, ZERO DESCRIPTIONS)
   ============================================================ */
.menu-overlay {
    position: fixed !important;
    inset: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    z-index: 999999 !important;
    display: none !important;
    opacity: 0 !important;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

.menu-overlay.active {
    display: flex !important;
    opacity: 1 !important;
}

.menu-backdrop {
    position: absolute !important;
    inset: 0 !important;
    background: rgba(0, 0, 0, 0.7) !important;
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
}

.menu-panel {
    position: fixed !important;
    inset: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    max-width: 100vw !important;
    max-height: 100vh !important;
    background: rgba(8, 12, 25, 0.88) !important;
    backdrop-filter: blur(24px) !important;
    -webkit-backdrop-filter: blur(24px) !important;
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    padding: 3rem 4rem !important;
    overflow-y: auto !important;
    transform: translateY(-100%) !important;
    transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
    color: #ffffff !important;
    z-index: 2 !important;
}

.menu-overlay.active .menu-panel {
    transform: translateY(0) !important;
}

.menu-col-title {
    font-size: 0.95rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.08em !important;
    color: #4C6FFF !important;
    margin-bottom: 1.25rem !important;
}

.menu-link-item {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    padding: 12px 16px !important;
    border-radius: 12px !important;
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    color: #ffffff !important;
    text-decoration: none !important;
    font-weight: 600 !important;
    font-size: 0.95rem !important;
    transition: background 0.2s, border-color 0.2s, transform 0.2s !important;
}

.menu-link-item:hover {
    background: rgba(76, 111, 255, 0.18) !important;
    border-color: rgba(76, 111, 255, 0.45) !important;
    transform: translateX(4px) !important;
}

.link-bullet {
    color: #4C6FFF !important;
    font-weight: 800 !important;
    font-size: 1.1rem !important;
    transition: transform 0.2s !important;
}

.menu-link-item:hover .link-bullet {
    transform: translateX(4px) !important;
}

@media (max-width: 767px) {
    .menu-panel {
        padding: 2rem 1.5rem !important;
    }
}

    
/* ============================================================
   REFINED GLASS TRANSLUCENCY, FLOW ALIGNMENT & TYPOGRAPHY
   ============================================================ */

/* 1. Translucent Glass Card Overlay positioned 36px from bottom */
@media (max-width: 767px) {
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3,
    .hero-scroll-phase.phase-4,
    .hero-scroll-phase.phase-5 {
        left: 16px !important;
        right: 16px !important;
        width: calc(100vw - 32px) !important;
        max-width: calc(100vw - 32px) !important;
        top: auto !important;
        bottom: 36px !important; /* Raised 36px up so Scroll to Explore fits comfortably */
        text-align: center !important;
        background: rgba(8, 12, 25, 0.65) !important; /* Perfect Translucent Glass Opacity */
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 18px !important;
        padding: 1rem 1.15rem !important;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.5) !important;
    }

    .hero-title.mobile-full-width {
        font-size: 1.3rem !important;
        line-height: 1.25 !important;
        font-weight: 600 !important; /* Unbolded clean font */
        font-family: 'Onest', sans-serif !important;
        color: #ffffff !important;
        margin-bottom: 0.3rem !important;
    }

    .phase-sub-clean,
    .phase-heading-clean {
        font-size: 0.92rem !important;
        line-height: 1.4 !important;
        font-weight: 500 !important; /* Unbolded clean font */
        font-family: 'Onest', sans-serif !important;
        color: #e5e7eb !important;
        margin-top: 0.4rem !important;
    }
}

/* 2. Refined White Pills */
.white-pill {
    background: #ffffff !important;
    color: #080c19 !important;
    font-weight: 700 !important;
    font-family: 'Onest', sans-serif !important;
    font-size: 0.68rem !important;
    border: none !important;
    box-shadow: 0 4px 12px rgba(255, 255, 255, 0.25) !important;
    padding: 3px 12px !important;
    border-radius: 99px !important;
    margin-bottom: 0.6rem !important;
    display: inline-block !important;
    letter-spacing: 0.04em !important;
}

/* 3. Clean Flow Row (POS ➔ Room Folio ➔ Analytics) */
.sync-flow-row {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    margin: 0.75rem 0 !important;
    font-size: 0.9rem !important;
    font-family: 'Onest', sans-serif !important;
    color: #ffffff !important;
    font-weight: 500 !important;
}

.flow-step {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    padding: 4px 10px !important;
    border-radius: 8px !important;
    color: #ffffff !important;
}

.flow-arrow {
    color: #4C6FFF !important;
    font-weight: 700 !important;
    font-size: 0.95rem !important;
}

/* 4. Clean Inline Text List (Hotel • Restaurant • Bar • Resort • Banquet) */
.outlet-inline-list {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
    gap: 6px !important;
    margin: 0.75rem 0 !important;
    font-size: 0.88rem !important;
    font-family: 'Onest', sans-serif !important;
    color: #ffffff !important;
    font-weight: 500 !important;
}

.dot-sep {
    color: #4C6FFF !important;
    margin: 0 2px !important;
}

    
/* ============================================================
   PERMANENTLY STICKY HEADER & UNIFORM CARD HEIGHT ALIGNMENT
   ============================================================ */

/* 1. Permanently Sticky Top Header floating over all sections */
.site-sticky-header {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100vw !important;
    height: 76px !important;
    z-index: 999999 !important; /* Topmost layer across entire site */
    background: rgba(8, 12, 25, 0.82) !important;
    backdrop-filter: blur(20px) !important;
    -webkit-backdrop-filter: blur(20px) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 0 60px !important;
    pointer-events: auto !important;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5) !important;
}

@media (max-width: 1023px) {
    .site-sticky-header {
        padding: 0 16px !important;
        height: 64px !important;
    }
    .header-logo-wrap {
        left: 16px !important;
        top: 14px !important;
    }
    .header-actions-wrap {
        right: 16px !important;
        top: 14px !important;
    }
}

/* 2. Uniform Card Height for ALL 5 Hero Overlay Phases */
@media (max-width: 767px) {
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3,
    .hero-scroll-phase.phase-4,
    .hero-scroll-phase.phase-5 {
        left: 16px !important;
        right: 16px !important;
        width: calc(100vw - 32px) !important;
        max-width: calc(100vw - 32px) !important;
        top: auto !important;
        bottom: 100px !important; /* Uniform height matching Phase 5 */
        text-align: center !important;
        background: rgba(8, 12, 25, 0.68) !important;
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 18px !important;
        padding: 1rem 1.15rem !important;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.5) !important;
    }
}

@media (min-width: 768px) {
    .hero-scroll-phase.phase-1,
    .hero-scroll-phase.phase-2,
    .hero-scroll-phase.phase-3,
    .hero-scroll-phase.phase-4,
    .hero-scroll-phase.phase-5 {
        left: 60px !important;
        top: auto !important;
        bottom: 120px !important; /* Uniform desktop height matching Phase 5 */
        max-width: 650px !important;
        text-align: left !important;
        background: rgba(8, 12, 25, 0.68) !important;
        backdrop-filter: blur(20px) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 20px !important;
        padding: 1.5rem 2rem !important;
    }
}

/* 3. Explore More Button Centering & No Underline */
.hero-foot {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    width: 100% !important;
    margin-top: 0.85rem !important;
}

.hero-cta {
    text-decoration: none !important;
    border-bottom: none !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    text-align: center !important;
    margin: 0 auto !important;
}

.hero-cta:hover {
    text-decoration: none !important;
    border-bottom: none !important;
}

    </style>');
            }
        } catch(e){}
    })();
</script>

        <!-- CRITICAL 100% VERTICAL MIDDLE HEADER & MENU STYLES -->
    <style>
        .site-sticky-header {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100vw !important;
            height: 70px !important;
            z-index: 2147483647 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 60px !important;
            background: transparent !important;
            box-sizing: border-box !important;
            pointer-events: auto !important;
            transition: background 0.4s cubic-bezier(0.16, 1, 0.3, 1),
                        backdrop-filter 0.4s ease,
                        transform 0.4s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .site-sticky-header.header-hidden {
            transform: translateY(-100%) !important;
            opacity: 0 !important;
            pointer-events: none !important;
        }

        .header-logo-wrap {
            position: relative !important;
            top: auto !important;
            left: auto !important;
            display: flex !important;
            align-items: center !important;
            height: 100% !important;
            margin: 0 !important;
        }

        .header-actions-wrap {
            position: relative !important;
            top: auto !important;
            right: auto !important;
            display: flex !important;
            align-items: center !important;
            height: 100% !important;
            gap: 10px !important;
            margin: 0 !important;
        }

        .burger-btn {
            width: 44px !important;
            height: 44px !important;
            border-radius: 50% !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.18) !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 6px !important;
            cursor: pointer !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .burger-line {
            width: 18px !important;
            height: 2px !important;
            background: #ffffff !important;
            border-radius: 2px !important;
            display: block !important;
        }

        .menu-overlay {
            position: fixed !important;
            inset: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            z-index: 2147483647 !important;
            display: flex !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transition: opacity 0.45s ease, visibility 0.45s ease !important;
        }

        .menu-overlay.active {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }

        .menu-panel {
            position: fixed !important;
            inset: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            background: rgba(8, 12, 25, 0.95) !important;
            backdrop-filter: blur(32px) !important;
            -webkit-backdrop-filter: blur(32px) !important;
            padding: 5.5rem 4rem 3rem 4rem !important;
            overflow-y: auto !important;
            transform: translateY(-100%) !important;
            opacity: 0 !important;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.4s ease !important;
            box-sizing: border-box !important;
        }

        .menu-overlay.active .menu-panel {
            transform: translateY(0) !important;
            opacity: 1 !important;
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s ease !important;
        }

        /* CodeAir Menu Footer Branding & Social Buttons */
        .codeair-menu-footer {
            margin-top: 3.5rem !important;
            padding-top: 2rem !important;
            border-top: 1px solid rgba(255, 255, 255, 0.12) !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 1.25rem !important;
            text-align: center !important;
            width: 100% !important;
        }
        .codeair-social-row {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 1rem !important;
        }
        .codeair-social-btn {
            width: 44px !important;
            height: 44px !important;
            border-radius: 50% !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.16) !important;
            color: #ffffff !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.25s ease !important;
            text-decoration: none !important;
        }
        .codeair-social-btn:hover {
            background: #4C6FFF !important;
            border-color: #4C6FFF !important;
            color: #ffffff !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(76, 111, 255, 0.4) !important;
        }
        .codeair-brand-text {
            font-family: 'Inter', sans-serif !important;
            font-size: 0.9rem !important;
            font-weight: 500 !important;
            color: rgba(255, 255, 255, 0.6) !important;
            letter-spacing: 0.5px !important;
            margin: 0 !important;
        }

        .menu-header {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            height: 70px !important;
            padding: 0 60px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            pointer-events: none !important;
            box-sizing: border-box !important;
        }

        .menu-logo, .menu-close-btn {
            pointer-events: auto !important;
            display: flex !important;
            align-items: center !important;
        }

        .menu-close-btn {
            width: 44px !important;
            height: 44px !important;
            border-radius: 50% !important;
            background: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: #ffffff !important;
            font-size: 1.2rem !important;
            justify-content: center !important;
            cursor: pointer !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        @media (max-width: 1023px) {
            .site-sticky-header, .menu-header {
                height: 64px !important;
                padding: 0 16px !important;
            }
            .menu-panel {
                padding: 5rem 1.5rem 2rem 1.5rem !important;
            }
        }
    </style>
</head>
<body>
    @include('templates.basic.landing_header')

    <!-- Main Content Yield -->
    @yield('content')

    <!-- Clean Native JS Module -->
    <script type="module" src="{{ asset('assets/templates/basic/new_landing/script.js') }}?v={{ time() }}"></script>
    @include('partials.dpdp_wizard')
    @include('partials.pwa_install_banner')
</body>
</html>