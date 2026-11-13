<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ($vendorWebsite ?? null)?->seo_title ?? (($vendorWebsite ?? null)?->hotel?->name ?? 'Luxury Estate Hotel') }}</title>
    <meta name="description" content="{{ ($vendorWebsite ?? null)?->seo_description ?? '' }}">
    
    @if(($vendorWebsite ?? null)?->favicon)
    <link rel="icon" type="image/png" href="{{ asset('storage/' . $vendorWebsite->favicon) }}">
    @endif

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800;900&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Bootstrap: the guest views (login, register, bookings, checkout, outlets)
         are written with Bootstrap classes (container/row/form-control/d-flex).
         Local copy, same file the owner panel uses — no CDN dependency. -->
    <link href="{{ asset('assets/global/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- Real Razorpay SDK -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <!-- Ultra-Luxury Gold Design Tokens -->
    <style>
        :root {
            --bg-dark: #07090e;
            --bg-card: #10141e;
            --accent-gold: #c5a059;
            --accent-gold-bright: #f0ce88;
            --text-light: #f8fafc;
            --text-muted: #94a3b8;
            --border-gold: rgba(197, 160, 89, 0.3);
            --glow-gold: 0 10px 40px rgba(197, 160, 89, 0.25);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; overflow-x: hidden; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-light);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Gold WebKit Thin Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #040508; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #c5a059 0%, #96722d 100%);
            border-radius: 10px;
            border: 1px solid rgba(240, 206, 136, 0.3);
        }

        /* Top Utility Bar */
        .utility-bar {
            background: #040508;
            border-bottom: 1px solid var(--border-gold);
            padding: 10px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.82rem;
            color: var(--text-muted);
        }
        .utility-links { display: flex; gap: 28px; list-style: none; align-items: center; }
        .utility-links a { color: var(--text-muted); text-decoration: none; transition: color 0.2s; }
        .utility-links a:hover { color: var(--accent-gold-bright); }

        /* Widescreen Glass Header */
        .taj-header {
            background: rgba(7, 9, 14, 0.95);
            backdrop-filter: blur(25px);
            padding: 20px 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border-gold);
        }
        .brand-box { display: flex; align-items: center; gap: 18px; text-decoration: none; cursor: pointer; }
        .brand-logo-img { height: 54px; width: auto; object-fit: contain; }
        .brand-text h1 { font-family: 'Cinzel', serif; font-size: 1.4rem; font-weight: 700; color: #ffffff; letter-spacing: 0.08em; }
        .brand-text span { font-size: 0.68rem; color: var(--accent-gold-bright); text-transform: uppercase; letter-spacing: 0.2em; font-weight: 600; display: block; }

        .btn-gold-luxury {
            background: linear-gradient(135deg, #c5a059 0%, #96722d 100%);
            color: #ffffff;
            border: 1px solid var(--accent-gold-bright);
            padding: 14px 30px;
            border-radius: 6px;
            font-family: 'Cinzel', serif;
            font-size: 0.84rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(197, 160, 89, 0.35);
        }
        .btn-gold-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(197, 160, 89, 0.6);
            background: linear-gradient(135deg, #f0ce88 0%, #c5a059 100%);
        }

        .burger-trigger {
            display: flex; align-items: center; gap: 12px;
            background: rgba(197, 160, 89, 0.12); border: 1px solid var(--border-gold);
            color: var(--accent-gold-bright); padding: 12px 20px; border-radius: 6px;
            font-family: 'Cinzel', serif; font-size: 0.82rem; font-weight: 700; letter-spacing: 0.15em; cursor: pointer;
        }

        /* Off-Canvas Navigation */
        .offcanvas-backdrop {
            position: fixed; inset: 0; background: rgba(4, 5, 8, 0.85); backdrop-filter: blur(15px);
            z-index: 9998; opacity: 0; visibility: hidden; transition: all 0.4s ease;
        }
        .offcanvas-backdrop.active { opacity: 1; visibility: visible; }
        
        .offcanvas-drawer {
            position: fixed; top: 0; right: 0; width: 440px; max-width: 90vw; height: 100vh;
            background: #090c14; border-left: 1px solid var(--border-gold); z-index: 9999;
            transform: translateX(100%); transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex; flex-direction: column;
        }
        /* Shadow only when open: the inactive drawer's shadow bled a dark
           strip onto the right edge at 390px. */
        .offcanvas-drawer.active { transform: translateX(0); box-shadow: -20px 0 60px rgba(0,0,0,0.9); }

        .sec-block { padding: 100px 80px; }
        .sec-title { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; line-height: 1.14; color: #ffffff; margin-bottom: 22px; }
        .sec-tag { font-family: 'Cinzel', serif; color: var(--accent-gold-bright); font-size: 0.85rem; letter-spacing: 0.25em; text-transform: uppercase; margin-bottom: 14px; display: block; }

        .taj-footer { background: #040508; border-top: 1px solid var(--border-gold); padding: 100px 80px 44px 80px; color: var(--text-muted); }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 60px; margin-bottom: 80px; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); padding-top: 32px; display: flex; justify-content: space-between; font-size: 0.88rem; }

        @media screen and (max-width: 1024px) {
            .utility-bar { padding: 10px 32px; }
            .taj-header { padding: 16px 32px; }
            .sec-block { padding: 60px 32px; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 40px; }
        }
        @media screen and (max-width: 768px) {
            .utility-bar { flex-direction: column; gap: 6px; text-align: center; padding: 10px 16px; }
            .taj-header { padding: 14px 20px; }
            /* 390px: brand + Book button + Menu button do not fit side by
               side at full size — shrink the brand and both buttons. */
            .brand-box { gap: 10px; }
            .brand-text h1 { font-size: 1.05rem; }
            .brand-text span { display: none; }
            .btn-gold-luxury { padding: 10px 14px; font-size: 0.75rem; }
            .burger-trigger { padding: 10px 12px; gap: 8px; }
            .sec-block { padding: 48px 20px; }
            .sec-title { font-size: 2.4rem; }
            .footer-grid { grid-template-columns: 1fr; gap: 32px; }
            .footer-bottom { flex-direction: column; gap: 12px; text-align: center; }
        }
    </style>
    
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    @include('vendor-sites.partials.header')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('vendor-sites.partials.footer')

    <script>
        function toggleOffCanvas() {
            document.getElementById('offcanvasDrawer').classList.toggle('active');
            document.getElementById('offcanvasBackdrop').classList.toggle('active');
        }
        function toggleSubmenu(id) {
            let el = document.getElementById(id);
            if(el) el.classList.toggle('active');
        }
    </script>
    
    @stack('scripts')
</body>
</html>
