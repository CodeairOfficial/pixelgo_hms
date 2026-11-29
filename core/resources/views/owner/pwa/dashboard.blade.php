<!DOCTYPE html>
<html lang="{{ $currentLang }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $t['staff_app'] }} - {{ $t['dashboard'] }}</title>
    
    <link rel="manifest" href="{{ route('pwa.manifest') }}">
    <meta name="theme-color" content="#f59e0b">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logoIcon/favicon.png') }}">
    
    <!-- External CSS -->
    <link rel="stylesheet" href="{{ asset('assets/global/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/global/css/line-awesome.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
            margin: 0;
            padding: 0;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .app-header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border-bottom: 1px solid #334155;
            padding: 15px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .lang-btn {
            background-color: #1e293b;
            color: #94a3b8;
            border: 1px solid #334155;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .lang-btn.active {
            background-color: #f59e0b;
            color: #0f172a;
            border-color: #f59e0b;
        }
        .hero-section {
            padding: 25px 15px;
            text-align: center;
            background: radial-gradient(circle at top, rgba(245, 158, 11, 0.15), transparent 70%);
        }
        .menu-grid {
            padding: 0 15px 40px 15px;
        }
        .menu-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            margin-bottom: 20px;
            text-decoration: none !important;
            color: #f8fafc !important;
            display: block;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .menu-card:active {
            transform: scale(0.96);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        .menu-icon {
            font-size: 64px;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .menu-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .menu-desc {
            font-size: 14px;
            color: #94a3b8;
        }
        .pwa-badge {
            background: linear-gradient(90deg, #10b981, #059669);
            color: #ffffff;
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="app-header">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center">
                <span class="fs-4 fw-bold text-warning">{{ $t['staff_app'] }}</span>
            </div>
            <div>
                <a href="{{ route('owner.logout') }}" class="btn btn-sm btn-outline-danger px-3 py-1">
                    <i class="las la-sign-out-alt"></i> {{ $t['log_out'] }}
                </a>
            </div>
        </div>
        
        <!-- Real-Time Regional Indian Language Switcher -->
        <div class="d-flex justify-content-start gap-1 overflow-auto pb-1" style="scrollbar-width: none;">
            <button type="button" onclick="changePixelGoLanguage('en')" class="lang-btn pwa-lang-pill" data-lang="en">English</button>
            <button type="button" onclick="changePixelGoLanguage('hi')" class="lang-btn pwa-lang-pill" data-lang="hi">हिन्दी</button>
            <button type="button" onclick="changePixelGoLanguage('bn')" class="lang-btn pwa-lang-pill" data-lang="bn">বাংলা</button>
            <button type="button" onclick="changePixelGoLanguage('mr')" class="lang-btn pwa-lang-pill" data-lang="mr">मराठी</button>
            <button type="button" onclick="changePixelGoLanguage('te')" class="lang-btn pwa-lang-pill" data-lang="te">తెలుగు</button>
            <button type="button" onclick="changePixelGoLanguage('ta')" class="lang-btn pwa-lang-pill" data-lang="ta">தமிழ்</button>
            <button type="button" onclick="changePixelGoLanguage('gu')" class="lang-btn pwa-lang-pill" data-lang="gu">ગુજરાતી</button>
            <button type="button" onclick="changePixelGoLanguage('kn')" class="lang-btn pwa-lang-pill" data-lang="kn">ಕನ್ನಡ</button>
            <button type="button" onclick="changePixelGoLanguage('ml')" class="lang-btn pwa-lang-pill" data-lang="ml">മലയാളം</button>
            <button type="button" onclick="changePixelGoLanguage('pa')" class="lang-btn pwa-lang-pill" data-lang="pa">ਪੰਜਾਬੀ</button>
            <button type="button" onclick="changePixelGoLanguage('or')" class="lang-btn pwa-lang-pill" data-lang="or">ଓଡ଼ିଆ</button>
        </div>
    </div>

    <div class="hero-section">
        <div class="pwa-badge"><i class="las la-mobile-alt"></i> PWA App</div>
        <h2 class="fw-bold mb-1">{{ $t['welcome'] }}, {{ $owner->firstname }}!</h2>
        <p class="text-secondary">{{ $t['active_property'] }}: <strong class="text-white">{{ $activeHotel->name ?? 'None' }}</strong></p>
        
        <!-- Property Switcher Dropdown -->
        <div class="row justify-content-center">
            <div class="col-11 col-md-6">
                <form action="{{ route('owner.switch.mode') }}" method="POST" id="propForm">
                    @csrf
                    <select class="form-select bg-dark text-white border-secondary py-2" name="hotel_id" onchange="document.getElementById('propForm').submit();">
                        <option value="">-- {{ $t['switch_property'] }} --</option>
                        @foreach($hotels as $h)
                            <option value="{{ $h->id }}" {{ $activeHotel && $activeHotel->id == $h->id ? 'selected' : '' }}>
                                {{ $h->name }} ({{ strtoupper($h->business_type) }})
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </div>

    <div class="menu-grid">
        <div class="row">
            @if(!$activeHotel || $activeHotel->business_type === 'hotel' || $activeHotel->business_type === 'resort')
                <div class="col-12 col-sm-6">
                    <a href="{{ route('owner.pwa.housekeeping') }}" class="menu-card">
                        <i class="las la-broom menu-icon"></i>
                        <div class="menu-title">{{ $t['housekeeping'] }}</div>
                        <div class="menu-desc">Mark rooms clean, complete checklists</div>
                    </a>
                </div>
            @endif
            
            @if(!$activeHotel || $activeHotel->business_type === 'restaurant' || $activeHotel->business_type === 'bar')
                <div class="col-12 col-sm-6">
                    <a href="{{ route('owner.pwa.waiter') }}" class="menu-card">
                        <i class="las la-utensils menu-icon"></i>
                        <div class="menu-title">{{ $t['waiter'] }}</div>
                        <div class="menu-desc">Take table orders and view kitchen order status</div>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- PWA Installation Script & Google Translate Engine -->
    @include('partials.google_translate')
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('{{ route("pwa.sw") }}')
                .then(reg => console.log('Service Worker Registered'))
                .catch(err => console.log('Service Worker Failed', err));
        }
    </script>
</body>
</html>
