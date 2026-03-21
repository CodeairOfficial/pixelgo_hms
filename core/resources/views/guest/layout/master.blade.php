<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Guest Site')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root{--primary:#0ea5e9;--accent:#22c55e;--bg:#020617;--text:#e5e7eb;--muted:#9ca3af}
        *{box-sizing:border-box}
        body{margin:0;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:radial-gradient(circle at top,#111827 0,#020617 45%,#000 100%);color:var(--text)}
        a{text-decoration:none;color:inherit}
        .container{max-width:1120px;margin:0 auto;padding:0 1.4rem}
        .header{position:sticky;top:0;z-index:40;backdrop-filter:blur(12px);background:rgba(2,6,23,.9);border-bottom:1px solid rgba(15,23,42,.85)}
        .header-inner{display:flex;align-items:center;justify-content:space-between;padding:.8rem 1.4rem}
        .brand{display:flex;align-items:center;gap:.6rem}
        .brand-logo{width:36px;height:36px;border-radius:999px;background:linear-gradient(135deg,#0ea5e9,#22c55e);display:flex;align-items:center;justify-content:center;font-weight:700;color:#020617;box-shadow:0 0 0 1px rgba(15,23,42,.9),0 0 18px rgba(56,189,248,.75)}
        .nav{display:flex;align-items:center;gap:1.2rem;font-size:.82rem;color:#cbd5f5}
        .footer{border-top:1px solid rgba(15,23,42,.9);padding:1rem 1.4rem 1.4rem;font-size:.74rem;color:#6b7280;text-align:center}
    </style>
</head>
<body>
<header class="header">
    <div class="header-inner">
        <div class="brand">
            <div class="brand-logo">H</div>
            <div>
                <div class="brand-title">{{ @$vendor->hotel_name ?? 'Hotel' }}</div>
                <div class="brand-sub">Powered by PixelGO HMS</div>
            </div>
        </div>
        <nav class="nav">
            <a href="#features">Features</a>
            <a href="#faq">FAQ</a>
        </nav>
    </div>
</header>
@yield('content')
@stack('scripts')
<footer class="footer">&copy; {{ date('Y') }} <span class="brand">{{ @$vendor->hotel_name ?? 'Hotel' }}</span>. Powered by PixelGO HMS.</footer>
</body>
</html>
