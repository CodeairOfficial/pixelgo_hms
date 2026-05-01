<!doctype html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ?? gs('site_name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; font-size: 16px; }
        :root {
            --gold: #C9A84C;
            --gold-light: #E8C97A;
            --gold-dim: #7A6030;
            --gold-pale: rgba(201,168,76,0.12);
            --font-display: 'Playfair Display', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', sans-serif;
            --radius: 4px;
            --transition: 0.35s cubic-bezier(0.4,0,0.2,1);
        }
        [data-theme="dark"] {
            --bg: #080A0E;
            --bg2: #0F1118;
            --bg3: #161B24;
            --bg4: #1E2433;
            --text: #EDE8DF;
            --text-2: #9B9589;
            --text-3: #6A6560;
            --border: rgba(201,168,76,0.13);
            --border-2: rgba(255,255,255,0.06);
            --card-bg: #111520;
            --header-bg: rgba(8,10,14,0.94);
            --shadow: 0 32px 80px rgba(0,0,0,0.6);
        }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-body);
            font-weight: 400;
            overflow-x: hidden;
            transition: background var(--transition), color var(--transition);
            cursor: none;
        }
        body.no-scroll { overflow: hidden; }
        @media (pointer: coarse) {
            body { cursor: auto; }
            #cursor, #cursor-ring { display: none; }
        }
        #cursor {
            position: fixed; width: 12px; height: 12px;
            border-radius: 50%; background: var(--gold);
            pointer-events: none; z-index: 9999;
            transform: translate(-50%,-50%);
            transition: transform 0.1s, width 0.3s, height 0.3s, opacity 0.3s;
            mix-blend-mode: difference;
        }
        #cursor-ring {
            position: fixed; width: 36px; height: 36px;
            border-radius: 50%; border: 1px solid rgba(201,168,76,0.5);
            pointer-events: none; z-index: 9998;
            transform: translate(-50%,-50%);
            transition: transform 0.15s ease-out, width 0.3s, height 0.3s, opacity 0.3s;
        }
        body::after {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='256' height='256' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
            opacity: 0.022; pointer-events: none; z-index: 9000;
        }
        #header {
            position: fixed; top: 0; left: 0; right: 0; z-index: 800;
            background: var(--header-bg);
            backdrop-filter: blur(18px) saturate(1.4);
            -webkit-backdrop-filter: blur(18px) saturate(1.4);
            border-bottom: 1px solid var(--border);
            transition: background var(--transition), border-color var(--transition), box-shadow var(--transition);
        }
        #header.elevated { box-shadow: 0 4px 40px rgba(0,0,0,0.25); }
        .header-inner {
            display: flex; align-items: center; justify-content: space-between;
            max-width: 1400px; margin: 0 auto;
            padding: 0 48px; height: 76px;
        }
        .h-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0; }
        .logo-img { width: 48px; height: 48px; background: transparent; border-radius: 10px; object-fit: contain; transition: transform 0.3s; }
        .h-logo:hover .logo-img { transform: rotate(6deg) scale(1.05); }
        .h-nav { display: flex; align-items: center; gap: 4px; }
        .h-nav a {
            padding: 6px 14px;
            font-size: 0.8rem; font-weight: 500; letter-spacing: 0.04em;
            color: var(--text-2); text-decoration: none;
            border-radius: 20px;
            transition: color 0.25s, background 0.25s;
            position: relative;
        }
        .h-nav a::after {
            content: '';
            position: absolute; bottom: -2px; left: 14px; right: 14px;
            height: 1px; background: var(--gold);
            transform: scaleX(0); transform-origin: center;
            transition: transform 0.3s;
        }
        .h-nav a:hover { color: var(--gold); }
        .h-nav a:hover::after { transform: scaleX(1); }
        .h-controls { display: flex; align-items: center; gap: 12px; }
        .h-auth-btn {
            padding: 10px 18px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-2);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 2px;
            cursor: none;
            transition: transform 0.25s, border-color 0.25s, color 0.25s, background 0.25s, box-shadow 0.25s;
            white-space: nowrap;
        }
        .h-auth-btn:hover {
            transform: translateY(-2px);
            border-color: var(--gold-dim);
            color: var(--gold);
            background: rgba(201,168,76,0.06);
        }
        .h-auth-btn.primary {
            background: linear-gradient(135deg, var(--gold), #A07828);
            color: #0A0800;
            border-color: transparent;
            box-shadow: 0 4px 20px rgba(201,168,76,0.28);
        }
        .h-auth-btn.primary:hover {
            color: #0A0800;
            box-shadow: 0 8px 32px rgba(201,168,76,0.45);
            filter: brightness(1.05);
        }
        .nav-burger {
            width: 42px;
            height: 42px;
            border: 1px solid var(--border);
            background: transparent;
            border-radius: 10px;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: none;
            transition: border-color 0.25s, background 0.25s, transform 0.25s;
            color: var(--text-2);
        }
        .nav-burger:hover {
            border-color: var(--gold-dim);
            background: rgba(201,168,76,0.06);
            transform: translateY(-1px);
        }
        .nav-burger span { font-size: 1.2rem; line-height: 1; }
        #progress-bar-wrap { position: absolute; bottom: 0; left: 0; right: 0; height: 2.5px; background: var(--border-2); overflow: hidden; }
        #progress-bar {
            height: 100%; width: 0%;
            background: linear-gradient(90deg, var(--gold-dim), var(--gold), var(--gold-light), var(--gold), var(--gold-dim));
            background-size: 200% 100%;
            animation: gradientShift 3s linear infinite;
            transition: width 0.1s linear;
            box-shadow: 0 0 8px rgba(201,168,76,0.6);
        }
        @keyframes gradientShift { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }
        .offcanvas-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s ease;
            z-index: 1100;
        }
        .offcanvas-backdrop.open { opacity: 1; pointer-events: auto; }
        .offcanvas {
            position: fixed;
            top: 0;
            right: 0;
            height: 100%;
            width: min(380px, 88vw);
            background: rgba(15,17,24,0.92);
            backdrop-filter: blur(22px) saturate(1.2);
            -webkit-backdrop-filter: blur(22px) saturate(1.2);
            border-left: 1px solid var(--border);
            transform: translateX(105%);
            transition: transform 0.45s cubic-bezier(0.4,0,0.2,1);
            z-index: 1150;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .offcanvas.open { transform: translateX(0); }
        .oc-top { display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .oc-close {
            width: 42px; height: 42px;
            border: 1px solid var(--border);
            background: transparent;
            border-radius: 10px;
            cursor: none;
            color: var(--text-2);
            transition: border-color 0.25s, background 0.25s, transform 0.25s;
        }
        .oc-close:hover { border-color: var(--gold-dim); background: rgba(201,168,76,0.06); transform: rotate(6deg); }
        .oc-nav { display: flex; flex-direction: column; gap: 8px; padding-top: 6px; }
        .oc-nav a {
            padding: 12px 14px;
            border: 1px solid var(--border-2);
            border-radius: 12px;
            color: rgba(237,232,223,0.85);
            text-decoration: none;
            letter-spacing: 0.04em;
            font-size: 0.85rem;
            transition: border-color 0.25s, background 0.25s, transform 0.25s, color 0.25s;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .oc-nav a:hover { border-color: var(--gold-dim); background: rgba(201,168,76,0.08); color: var(--gold); transform: translateX(4px); }
        .oc-actions { margin-top: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.65);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s ease;
            z-index: 1300;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .modal-backdrop.open { opacity: 1; pointer-events: auto; }
        .auth-modal {
            width: min(520px, 92vw);
            background: rgba(17,21,32,0.92);
            backdrop-filter: blur(22px) saturate(1.2);
            -webkit-backdrop-filter: blur(22px) saturate(1.2);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 22px;
            position: relative;
        }
        .auth-modal-close {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 42px;
            height: 42px;
            border: 1px solid var(--border);
            background: transparent;
            border-radius: 12px;
            color: var(--text-2);
            cursor: none;
            transition: border-color 0.25s, background 0.25s, transform 0.25s;
        }
        .auth-modal-close:hover { border-color: var(--gold-dim); background: rgba(201,168,76,0.06); transform: rotate(8deg); }
        .auth-modal-title { font-family: var(--font-display); font-size: 1.6rem; font-weight: 500; margin-bottom: 8px; }
        .auth-modal-sub { color: var(--text-2); font-size: 0.9rem; line-height: 1.6; margin-bottom: 18px; }
        .auth-options { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .auth-option {
            border: 1px solid var(--border);
            background: rgba(22,27,36,0.7);
            border-radius: 14px;
            padding: 16px 14px;
            cursor: none;
            transition: border-color 0.25s, transform 0.25s, background 0.25s;
            display: flex;
            flex-direction: column;
            gap: 10px;
            text-align: left;
        }
        .auth-option:hover { border-color: var(--gold-dim); transform: translateY(-3px); background: rgba(201,168,76,0.06); }
        .ao-icon { font-size: 1.3rem; }
        .ao-title { font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; font-size: 0.75rem; color: var(--gold); }
        .ao-desc { font-size: 0.8rem; color: var(--text-2); line-height: 1.6; }
        .ao-arrow { margin-top: auto; font-size: 0.85rem; color: rgba(237,232,223,0.7); }
        .auth-option:hover .ao-arrow { color: var(--gold); }
        .main-wrap { padding-top: 76px; }
        .section-wrap { max-width: 1320px; margin: 0 auto; padding: 96px 60px; }
        .s-label { display: flex; align-items: center; gap: 12px; font-size: 0.68rem; letter-spacing: 0.28em; text-transform: uppercase; color: var(--gold); margin-bottom: 18px; }
        .s-label::before { content: ''; width: 28px; height: 1px; background: var(--gold); }
        .s-title { font-family: var(--font-display); font-size: clamp(2rem, 4vw, 3.6rem); font-weight: 400; line-height: 1.1; }
        .s-title em { font-style: italic; color: var(--gold); }
        .s-desc { margin-top: 18px; font-size: 1rem; line-height: 1.8; color: var(--text-2); max-width: 760px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 36px; }
        .card {
            padding: 22px 22px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            transition: border-color 0.25s, transform 0.25s, background 0.25s;
        }
        .card:hover { border-color: var(--gold-dim); transform: translateY(-3px); background: var(--bg3); }
        .card-title { font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; font-size: 0.78rem; color: var(--gold); }
        .card-desc { margin-top: 10px; color: var(--text-2); font-size: 0.9rem; line-height: 1.7; }
        .cta-row { margin-top: 34px; display: flex; gap: 14px; flex-wrap: wrap; }
        .btn-gold {
            position: relative; overflow: hidden;
            padding: 16px 36px;
            background: linear-gradient(135deg, var(--gold), #9A6C1A);
            color: #0A0800;
            font-size: 0.78rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase;
            text-decoration: none;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 6px 30px rgba(201,168,76,0.35);
            border-radius: 2px;
        }
        .btn-gold:hover { transform: translateY(-3px); box-shadow: 0 12px 40px rgba(201,168,76,0.5); }
        .btn-outline {
            padding: 16px 36px;
            border: 1px solid rgba(237,232,223,0.3);
            color: rgba(237,232,223,0.85);
            font-size: 0.78rem; font-weight: 500; letter-spacing: 0.12em; text-transform: uppercase;
            text-decoration: none; backdrop-filter: blur(8px);
            transition: border-color 0.3s, color 0.3s, background 0.3s;
            border-radius: 2px;
        }
        .btn-outline:hover { border-color: var(--gold-dim); color: var(--gold); background: rgba(201,168,76,0.07); }
        .page-hero {
            position: relative;
            background: radial-gradient(circle at 20% 10%, rgba(201,168,76,0.12), transparent 55%), radial-gradient(circle at 85% 25%, rgba(180,120,40,0.10), transparent 60%), linear-gradient(180deg, rgba(8,10,14,1) 0%, rgba(15,17,24,1) 100%);
            border-bottom: 1px solid var(--border);
            overflow: hidden;
        }
        .page-hero-inner { max-width: 1320px; margin: 0 auto; padding: 84px 60px 76px; }
        .page-hero-grid { display: grid; grid-template-columns: 1.25fr 0.75fr; gap: 28px; align-items: center; }
        .hero-title { font-family: var(--font-display); font-size: clamp(2.4rem, 5.5vw, 4.6rem); font-weight: 400; line-height: 1.06; max-width: 980px; }
        .hero-title em { font-style: italic; color: var(--gold); }
        .hero-media {
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            background: var(--bg3);
            box-shadow: var(--shadow);
            position: relative;
            min-height: 260px;
        }
        .hero-media::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 20% 10%, rgba(201,168,76,0.18), transparent 55%), linear-gradient(180deg, rgba(0,0,0,0.22), rgba(0,0,0,0.65));
            pointer-events: none;
        }
        .hero-media img { width: 100%; height: 100%; object-fit: cover; display: block; transform: scale(1.05); }
        .feature-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 36px; }
        .feature-card {
            padding: 22px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            transition: border-color 0.25s, transform 0.25s, background 0.25s;
            position: relative;
            overflow: hidden;
        }
        .feature-card:hover { border-color: var(--gold-dim); transform: translateY(-4px); background: var(--bg3); }
        .feature-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .feature-pill { font-size: 0.62rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--gold); border: 1px solid rgba(201,168,76,0.28); padding: 6px 10px; border-radius: 999px; background: rgba(201,168,76,0.06); }
        .feature-title { font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; font-size: 0.78rem; margin-top: 14px; color: rgba(237,232,223,0.92); }
        .feature-desc { margin-top: 10px; color: var(--text-2); font-size: 0.9rem; line-height: 1.75; }
        .feature-more {
            margin-top: 14px;
            border-top: 1px dashed var(--border);
            padding-top: 12px;
            color: rgba(237,232,223,0.78);
            font-size: 0.84rem;
            line-height: 1.7;
            max-height: 0;
            opacity: 0;
            transition: max-height 0.35s ease, opacity 0.35s ease;
            overflow: hidden;
        }
        .feature-card:hover .feature-more { max-height: 160px; opacity: 1; }
        .media-split { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; align-items: center; }
        .media-card {
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            background: var(--bg3);
            min-height: 320px;
            box-shadow: var(--shadow);
        }
        .media-card img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .mini-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin-top: 24px; }
        #footer { background: var(--bg2); border-top: 1px solid var(--border); }
        .footer-top {
            max-width: 1320px; margin: 0 auto;
            padding: 70px 60px 56px;
            display: grid; grid-template-columns: 1.6fr 1fr 1fr 1.4fr;
            gap: 60px;
        }
        .f-brand .f-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; text-decoration: none; }
        .f-logo-icon { width: 44px; height: 44px; border-radius: 10px; object-fit: contain; background: transparent; }
        .f-brand-desc { font-size: 0.83rem; line-height: 1.75; color: var(--text-2); margin-bottom: 24px; }
        .f-col-title { font-size: 0.7rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--gold); margin-bottom: 24px; }
        .f-links { list-style: none; display: flex; flex-direction: column; gap: 11px; }
        .f-links a { font-size: 0.83rem; color: var(--text-2); text-decoration: none; transition: color 0.25s, transform 0.25s; display: inline-block; }
        .f-links a:hover { color: var(--gold); transform: translateX(4px); }
        .footer-bottom {
            border-top: 1px solid var(--border);
            padding: 22px 60px;
            max-width: 1320px; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between;
            gap: 20px; flex-wrap: wrap;
        }
        .fb-copy { font-size: 0.75rem; color: var(--text-3); }
        .fb-links { display: flex; gap: 24px; flex-wrap: wrap; }
        .fb-links a { font-size: 0.72rem; color: var(--text-3); text-decoration: none; transition: color 0.25s; }
        .fb-links a:hover { color: var(--gold); }
        .fb-made { font-size: 0.72rem; color: var(--text-3); display: flex; align-items: center; gap: 4px; }
        .fb-made span { color: var(--gold); }
        @media (max-width: 1100px) {
            .header-inner { padding: 0 28px; }
            .h-nav { display: none; }
            .h-auth-btn { display: none; }
            .nav-burger { display: flex; }
            .footer-top { grid-template-columns: 1fr 1fr; gap: 40px; }
        }
        @media (max-width: 900px) {
            .section-wrap { padding: 76px 28px; }
            .page-hero-inner { padding: 72px 28px 62px; }
            .page-hero-grid { grid-template-columns: 1fr; }
            .grid-2 { grid-template-columns: 1fr; }
            .feature-grid { grid-template-columns: 1fr; }
            .media-split { grid-template-columns: 1fr; }
            .mini-grid { grid-template-columns: 1fr; }
            .footer-top { grid-template-columns: 1fr; padding: 60px 28px 40px; }
            .footer-bottom { padding: 20px 28px; flex-direction: column; text-align: center; }
        }
        @media (max-width: 600px) {
            .auth-options { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div id="cursor"></div>
<div id="cursor-ring"></div>

<header id="header">
    <div class="header-inner">
        <a href="{{ route('home') }}" class="h-logo">
            <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="logo-img">
        </a>

        <nav class="h-nav">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('marketing.show', 'hotel-management') }}">Solutions</a>
            <a href="{{ route('marketing.show', 'mobile-app') }}">Mobile App</a>
            <a href="{{ route('marketing.show', 'analytics-dashboard') }}">Analytics</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>

        <div class="h-controls">
            <a href="#" class="h-auth-btn" data-auth-action="login">Login</a>
            <a href="#" class="h-auth-btn primary" data-auth-action="register">Register</a>
            <button class="nav-burger" id="navBurger" aria-label="Open menu"><span>☰</span></button>
        </div>
    </div>
    <div id="progress-bar-wrap"><div id="progress-bar"></div></div>
</header>

<div class="offcanvas-backdrop" id="offcanvasBackdrop"></div>
<aside class="offcanvas" id="offcanvas">
    <div class="oc-top">
        <a href="{{ route('home') }}" class="h-logo">
            <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="logo-img">
        </a>
        <button class="oc-close" id="offcanvasClose" aria-label="Close menu">✕</button>
    </div>
    <nav class="oc-nav">
        <a href="{{ route('home') }}"><span>Home</span><span>→</span></a>
        <a href="{{ route('marketing.show', 'hotel-management') }}"><span>Solutions</span><span>→</span></a>
        <a href="{{ route('marketing.show', 'mobile-app') }}"><span>Mobile App</span><span>→</span></a>
        <a href="{{ route('marketing.show', 'analytics-dashboard') }}"><span>Analytics</span><span>→</span></a>
        <a href="{{ route('contact') }}"><span>Contact</span><span>→</span></a>
    </nav>
    <div class="oc-actions">
        <a href="#" class="h-auth-btn" data-auth-action="login">Login</a>
        <a href="#" class="h-auth-btn primary" data-auth-action="register">Register</a>
    </div>
</aside>

<div class="modal-backdrop" id="authModal"
     data-business-login="{{ route('owner.login') }}"
     data-reseller-login="{{ route('reseller.login') }}"
     data-business-register="{{ route('vendor.request') }}"
     data-reseller-register="{{ route('reseller.register') }}">
    <div class="auth-modal" role="dialog" aria-modal="true" aria-labelledby="authModalTitle">
        <button class="auth-modal-close" id="authModalClose" aria-label="Close">✕</button>
        <div class="auth-modal-title" id="authModalTitle">Continue</div>
        <div class="auth-modal-sub" id="authModalSub">Choose where you want to proceed</div>
        <div class="auth-options">
            <button class="auth-option" data-auth-choice="business">
                <div class="ao-icon">🏨</div>
                <div class="ao-title">Business</div>
                <div class="ao-desc">Hotel · Restaurant · Bar · Resort · Banquet</div>
                <div class="ao-arrow">Continue →</div>
            </button>
            <button class="auth-option" data-auth-choice="reseller">
                <div class="ao-icon">🤝</div>
                <div class="ao-title">Reseller</div>
                <div class="ao-desc">Refer vendors and earn recurring commissions</div>
                <div class="ao-arrow">Continue →</div>
            </button>
        </div>
    </div>
</div>

<main class="main-wrap">
    @yield('content')
</main>

<footer id="footer">
    <div class="footer-top">
        <div class="f-brand">
            <a href="{{ route('home') }}" class="f-logo">
                <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="f-logo-icon">
            </a>
            <p class="f-brand-desc">
                India's unified Hospitality Operating System. Built to run Hotels, Restaurants, Bars, Resorts, and Banquets from one platform.
            </p>
        </div>

        <div>
            <div class="f-col-title">Product</div>
            <ul class="f-links">
                <li><a href="{{ route('marketing.show', 'hotel-management') }}">Hotel Management</a></li>
                <li><a href="{{ route('marketing.show', 'restaurant-pos') }}">Restaurant POS</a></li>
                <li><a href="{{ route('marketing.show', 'bar-system') }}">Bar System</a></li>
                <li><a href="{{ route('marketing.show', 'banquet-events') }}">Banquet & Events</a></li>
                <li><a href="{{ route('marketing.show', 'resort-management') }}">Resort Management</a></li>
                <li><a href="{{ route('marketing.show', 'mobile-app') }}">Mobile App</a></li>
                <li><a href="{{ route('marketing.show', 'analytics-dashboard') }}">Analytics Dashboard</a></li>
            </ul>
        </div>

        <div>
            <div class="f-col-title">Company</div>
            <ul class="f-links">
                <li><a href="{{ route('marketing.show', 'about') }}">About PixelGo</a></li>
                <li><a href="{{ route('marketing.show', 'mission') }}">Our Mission</a></li>
                <li><a href="{{ route('marketing.show', 'careers') }}">Careers</a></li>
                <li><a href="{{ route('marketing.show', 'partner-program') }}">Partner Program</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                <li><a href="{{ route('marketing.show', 'support-center') }}">Support Center</a></li>
            </ul>
        </div>

        <div>
            <div class="f-col-title">Get Started</div>
            <ul class="f-links">
                    <li><a href="{{ route('vendor.request') }}">Register Your Business</a></li>
                <li><a href="{{ route('owner.login') }}">Business Login</a></li>
                <li><a href="{{ route('reseller.register') }}">Reseller Register</a></li>
                <li><a href="{{ route('reseller.login') }}">Reseller Login</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="fb-copy">© {{ date('Y') }} {{ gs('site_name') }}. All rights reserved.</div>
        <div class="fb-links">
            @php
                $policyPages = getContent('policy_pages.element', false, null, true);
            @endphp
            @foreach ($policyPages as $policy)
                <a href="{{ route('policy.pages', $policy->slug) }}">{{ __($policy->data_values->title) }}</a>
            @endforeach
            <a href="{{ route('cookie.policy') }}">Cookie Policy</a>
        </div>
        <div class="fb-made">Built in India <span>♥</span> for India</div>
    </div>
</footer>

<script>
    gsap.registerPlugin(ScrollTrigger);

    const isCoarsePointer = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
    if (!isCoarsePointer) {
        const cursor = document.getElementById('cursor');
        const ring = document.getElementById('cursor-ring');
        let mx = 0, my = 0, rx = 0, ry = 0;

        document.addEventListener('mousemove', e => {
            mx = e.clientX; my = e.clientY;
            gsap.set(cursor, { x: mx, y: my });
        });

        function animateRing() {
            rx += (mx - rx) * 0.12;
            ry += (my - ry) * 0.12;
            gsap.set(ring, { x: rx, y: ry });
            requestAnimationFrame(animateRing);
        }
        animateRing();

        document.querySelectorAll('a, button, .card, .auth-option, .oc-nav a').forEach(el => {
            el.addEventListener('mouseenter', () => {
                gsap.to(cursor, { width: 6, height: 6, duration: 0.2 });
                gsap.to(ring, { width: 60, height: 60, borderColor: 'rgba(201,168,76,0.7)', duration: 0.3 });
            });
            el.addEventListener('mouseleave', () => {
                gsap.to(cursor, { width: 12, height: 12, duration: 0.2 });
                gsap.to(ring, { width: 36, height: 36, borderColor: 'rgba(201,168,76,0.5)', duration: 0.3 });
            });
        });
    }

    const header = document.getElementById('header');
    const progressBar = document.getElementById('progress-bar');
    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY;
        const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
        if (progressBar) progressBar.style.width = (scrolled / maxScroll * 100) + '%';
        if (header) header.classList.toggle('elevated', scrolled > 20);
    });

    const navBurger = document.getElementById('navBurger');
    const offcanvas = document.getElementById('offcanvas');
    const offcanvasBackdrop = document.getElementById('offcanvasBackdrop');
    const offcanvasClose = document.getElementById('offcanvasClose');

    function openOffcanvas() {
        if (!offcanvas || !offcanvasBackdrop) return;
        offcanvas.classList.add('open');
        offcanvasBackdrop.classList.add('open');
        document.body.classList.add('no-scroll');
    }
    function closeOffcanvas() {
        if (!offcanvas || !offcanvasBackdrop) return;
        offcanvas.classList.remove('open');
        offcanvasBackdrop.classList.remove('open');
        document.body.classList.remove('no-scroll');
    }

    if (navBurger) navBurger.addEventListener('click', openOffcanvas);
    if (offcanvasBackdrop) offcanvasBackdrop.addEventListener('click', closeOffcanvas);
    if (offcanvasClose) offcanvasClose.addEventListener('click', closeOffcanvas);

    const authModal = document.getElementById('authModal');
    const authModalClose = document.getElementById('authModalClose');
    const authModalTitle = document.getElementById('authModalTitle');
    const authModalSub = document.getElementById('authModalSub');
    let authMode = 'login';

    function openAuthModal(mode) {
        authMode = mode;
        if (authModalTitle) authModalTitle.textContent = mode === 'register' ? 'Register' : 'Login';
        if (authModalSub) authModalSub.textContent = mode === 'register' ? 'Select your account type to register' : 'Select your account type to login';
        if (authModal) authModal.classList.add('open');
        document.body.classList.add('no-scroll');
    }
    function closeAuthModal() {
        if (authModal) authModal.classList.remove('open');
        document.body.classList.remove('no-scroll');
    }

    if (authModalClose) authModalClose.addEventListener('click', closeAuthModal);
    if (authModal) authModal.addEventListener('click', (e) => { if (e.target === authModal) closeAuthModal(); });

    document.querySelectorAll('[data-auth-action]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            closeOffcanvas();
            openAuthModal(btn.getAttribute('data-auth-action') || 'login');
        });
    });

    document.querySelectorAll('[data-auth-choice]').forEach(btn => {
        btn.addEventListener('click', () => {
            if (!authModal) return;
            const choice = btn.getAttribute('data-auth-choice');
            const url = authMode === 'register'
                ? (choice === 'reseller' ? authModal.dataset.resellerRegister : authModal.dataset.businessRegister)
                : (choice === 'reseller' ? authModal.dataset.resellerLogin : authModal.dataset.businessLogin);
            if (url) window.location.href = url;
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeOffcanvas();
            closeAuthModal();
        }
    });
</script>
</body>
</html>
