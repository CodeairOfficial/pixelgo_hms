<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>{{ gs()->siteName($pageTitle ?? 'Maintenance Mode') }}</title>
    <link rel="shortcut icon" type="image/png" href="{{ siteFavicon() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root{
            color-scheme: light only;
            --bg:#fbfbf8; --bg-soft:#f5f4ef; --surface:#ffffff;
            --ink:#18181b; --ink-2:#3a3a41; --muted:#6d6d78;
            --steel-950:#101013; --line:#e4e3de;
            --yellow:#ffaf01; --orange:#ff8204;
            --font-d:"Inter Tight","Inter",system-ui,sans-serif;
            --font-b:"Inter",system-ui,sans-serif;
        }
        *{box-sizing:border-box}
        body{margin:0;font-family:var(--font-b);background:var(--bg);color:var(--ink);font-size:1rem;line-height:1.5;-webkit-font-smoothing:antialiased}
        ::selection{background:var(--yellow);color:var(--ink)}
        img{max-width:100%;display:block}
        h1,h2{font-family:var(--font-d);margin:0;font-weight:600;letter-spacing:-.025em}
        h1{font-size:2.5rem;line-height:3rem}
        a{color:inherit}
        .site-head{position:fixed;top:0;left:0;right:0;height:48px;display:flex;align-items:center;justify-content:center;background:var(--bg);border-bottom:1px solid var(--line);z-index:10}
        .site-head a{font-family:var(--font-d);font-weight:700;font-size:1.1rem;letter-spacing:-.02em;text-decoration:none}
        .pg-hero{background:var(--bg-soft);border-bottom:1px solid var(--line);padding:104px 16px 56px;text-align:center}
        .pg-hero h1{max-width:900px;margin:0 auto}
        .pg-hero h1 .accent{color:var(--orange)}
        .pg-hero .lede{color:var(--ink-2);font-size:1rem;line-height:1.6;max-width:640px;margin:20px auto 0}
        .pg-hero .hero-media{max-width:720px;margin:40px auto 0;border:1px solid var(--line);border-radius:16px;overflow:hidden;background:#fff}
        .pg-hero .hero-media img{width:100%;height:auto}
        .empty{text-align:center;padding:64px 16px;color:var(--muted)}
        .empty p{max-width:640px;margin:0 auto}
        .btn{display:inline-flex;align-items:center;justify-content:center;height:40px;padding:8px 12px;border-radius:6px;background:var(--steel-950);color:#fff;font-family:var(--font-d);font-weight:600;font-size:1rem;text-decoration:none;border:1px solid var(--steel-950)}
        .btn:hover{background:var(--ink)}
        :focus-visible{outline:2px solid var(--orange);outline-offset:2px}
        @media (prefers-reduced-motion: reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
    </style>
</head>
<body>
    <header class="site-head">
        <a href="{{ route('home') }}">PixelGo</a>
    </header>
    <section class="pg-hero">
        <h1>We are <span class="accent">under maintenance</span></h1>
        <p class="lede">PixelGo HMS is briefly unavailable while we improve the platform. Please check back soon.</p>
        @if(!empty($maintenance->data_values->image))
        <div class="hero-media">
            <img src="{{ getImage(getFilePath('maintenance').'/'.@$maintenance->data_values->image, getFileSize('maintenance')) }}" alt="Maintenance">
        </div>
        @endif
    </section>
    <div class="empty">
        @php echo $maintenance->data_values->description @endphp
        <p style="margin-top:24px"><a href="{{ route('home') }}" class="btn">Back to home</a></p>
    </div>
</body>
</html>
