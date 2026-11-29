@php
    $owner = $vendorWebsite?->owner ?? authOwner();
    // §20.5(b): never fall back to owner 1's settings — without a tenant
    // there is no vendor identity to show. The session tenant id is the
    // GuestDomainMiddleware's resolution when $vendorWebsite is absent.
    $ownerId = $owner?->id ?? session('tenant_owner_id');
    $settings = $ownerId ? \App\Models\VendorWebsiteSetting::where('owner_id', $ownerId)->first() : null;
    $topMenus = $ownerId ? \App\Models\VendorWebsiteMenu::where('owner_id', $ownerId)
        ->whereNull('parent_id')
        ->with('children')
        ->orderBy('sort_order', 'asc')
        ->get() : collect();
    $brandName = $vendorWebsite?->hotel?->name
        ?? ($settings?->from_name ?? ($vendorWebsite?->seo_title ?? 'Our Hotel'));
    $brandTag = strtoupper($vendorWebsite?->seo_title ?? 'Hospitality');

    $currencySymbol = match($settings?->currency_code ?? 'INR') {
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        default => '₹',
    };
@endphp

<!-- Top Utility Bar -->
@if($settings?->utility_bar_enabled ?? true)
<div class="utility-bar">
    <div style="display:flex; align-items:center; gap:20px;">
        @if($settings?->utility_phone)
            <span><i class="fa-solid fa-phone me-1" style="color:var(--accent-gold-bright);"></i> {{ $settings->utility_phone }}</span>
        @endif
        @if($settings?->utility_address)
            <span><i class="fa-solid fa-location-dot me-1" style="color:var(--accent-gold-bright);"></i> {{ $settings->utility_address }}</span>
        @endif
    </div>
    <ul class="utility-links">
        @if($settings?->announcement_text)
            <li style="color:var(--accent-gold-bright); font-weight:600;"><i class="fa-solid fa-bullhorn me-1"></i> {{ $settings->announcement_text }}</li>
        @endif
        <li>
            <select class="form-select form-select-sm" style="background:#10141e; color:#fff; border:1px solid var(--border-gold); font-size:0.78rem; padding:3px 10px; border-radius:4px;" onchange="window.location.search='?currency='+this.value">
                <option value="INR" {{ ($settings?->currency_code ?? 'INR') == 'INR' ? 'selected' : '' }}>INR (₹)</option>
                <option value="USD" {{ ($settings?->currency_code ?? 'INR') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                <option value="EUR" {{ ($settings?->currency_code ?? 'INR') == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                <option value="GBP" {{ ($settings?->currency_code ?? 'INR') == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
            </select>
        </li>
    </ul>
</div>
@endif

<!-- Glass Header Navigation -->
<header class="taj-header">
    <a href="{{ url('/') }}" class="brand-box">
        @if($settings?->logo_light)
            <img src="{{ asset('storage/' . $settings->logo_light) }}" alt="Logo" class="brand-logo-img" style="height: {{ $settings->logo_height ?? 54 }}px;">
        @else
            <div class="brand-logo-img" style="height: {{ $settings?->logo_height ?? 54 }}px; width: {{ $settings?->logo_height ?? 54 }}px; display:flex; align-items:center; justify-content:center; background:var(--accent-gold); color:#10141e; font-family:'Cinzel',serif; font-weight:700; font-size:1.4rem; border-radius:6px; border:1px solid var(--border-gold);">{{ strtoupper(substr(trim($brandName), 0, 1)) }}</div>
        @endif
        <div class="brand-text">
            <h1>{{ $brandName }}</h1>
            <span>{{ $brandTag }}</span>
        </div>
    </a>

    <div style="display:flex; align-items:center; gap:20px;">
        <a href="#suites" class="btn-gold-luxury"><i class="fa-solid fa-calendar-check me-2"></i> BOOK A STAY</a>
        <button class="burger-trigger" onclick="toggleOffCanvas()">
            <span>MENU</span>
            <i class="fa-solid fa-bars-staggered"></i>
        </button>
    </div>
</header>

<!-- Off-Canvas Drawer Backdrop & Drawer -->
<div class="offcanvas-backdrop" id="offcanvasBackdrop" onclick="toggleOffCanvas()"></div>

<div class="offcanvas-drawer" id="offcanvasDrawer">
    <div style="padding:28px 36px; border-bottom:1px solid var(--border-gold); display:flex; align-items:center; justify-content:space-between;">
        <h3 style="font-family:'Cinzel',serif; font-size:1.1rem; color:var(--accent-gold-bright); letter-spacing:0.15em;">EXPLORE</h3>
        <button onclick="toggleOffCanvas()" style="background:none; border:none; color:#fff; font-size:1.4rem; cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div style="padding:30px 36px; overflow-y:auto; flex-grow:1;">
        <ul style="list-style:none;">
            <li style="margin-bottom:18px;">
                <a href="{{ url('/') }}" style="color:#fff; text-decoration:none; font-family:'Cormorant Garamond',serif; font-size:1.5rem; display:flex; align-items:center; gap:12px;">
                    <i class="fa-solid fa-house" style="color:var(--accent-gold); font-size:1.1rem;"></i> Homepage
                </a>
            </li>

            @foreach($topMenus as $menu)
                <li style="margin-bottom:18px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; cursor:pointer;" onclick="toggleSubmenu('sub-menu-{{ $menu->id }}')">
                        <a href="{{ $menu->target_value }}" style="color:#fff; text-decoration:none; font-family:'Cormorant Garamond',serif; font-size:1.5rem; display:flex; align-items:center; gap:12px;">
                            @if($menu->icon_class)
                                <i class="{{ $menu->icon_class }}" style="color:var(--accent-gold); font-size:1.1rem;"></i>
                            @endif
                            {{ $menu->title }}
                        </a>
                        @if($menu->children && $menu->children->count() > 0)
                            <i class="fa-solid fa-chevron-down" style="color:var(--accent-gold); font-size:0.9rem;"></i>
                        @endif
                    </div>

                    @if($menu->children && $menu->children->count() > 0)
                        <ul id="sub-menu-{{ $menu->id }}" style="list-style:none; padding-left:28px; margin-top:10px; display:none;">
                            @foreach($menu->children as $child)
                                <li style="margin-bottom:10px;">
                                    <a href="{{ $child->target_value }}" style="color:var(--text-muted); text-decoration:none; font-size:1.05rem;">
                                        @if($child->icon_class)
                                            <i class="{{ $child->icon_class }} me-2" style="color:var(--accent-gold-bright);"></i>
                                        @endif
                                        {{ $child->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>

    <!-- Social Links in Off-Canvas Drawer -->
    <div style="padding:28px 36px; border-top:1px solid var(--border-gold); background:#05070c;">
        <p style="font-size:0.78rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.15em; margin-bottom:14px;">CONNECT WITH US</p>
        <div style="display:flex; gap:16px;">
            <a href="#" style="width:38px; height:38px; border-radius:50%; border:1px solid var(--border-gold); display:flex; align-items:center; justify-content:center; color:var(--accent-gold-bright); text-decoration:none;"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" style="width:38px; height:38px; border-radius:50%; border:1px solid var(--border-gold); display:flex; align-items:center; justify-content:center; color:var(--accent-gold-bright); text-decoration:none;"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" style="width:38px; height:38px; border-radius:50%; border:1px solid var(--border-gold); display:flex; align-items:center; justify-content:center; color:var(--accent-gold-bright); text-decoration:none;"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="#" style="width:38px; height:38px; border-radius:50%; border:1px solid var(--border-gold); display:flex; align-items:center; justify-content:center; color:var(--accent-gold-bright); text-decoration:none;"><i class="fa-brands fa-youtube"></i></a>
        </div>
    </div>
</div>
