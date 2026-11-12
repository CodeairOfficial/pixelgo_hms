@php
    // §20.4 L4 + §21: the VENDOR header. Rendered only on vendor sites
    // (frontend layout branches on VendorContext::isVendorSite()).
    // Identity comes from the website row + VendorWebsiteSetting + the
    // active modules — never from platform copy. Queries here follow the
    // pattern the vendor-sites partials and theme blades already use.
    $website = $currentWebsite ?? $vendorWebsite ?? null;
    $owner = $website?->owner;
    $settings = $owner
        ? \App\Models\VendorWebsiteSetting::where('owner_id', $owner->id)->first()
        : null;
    $topMenus = $owner
        ? \App\Models\VendorWebsiteMenu::where('owner_id', $owner->id)
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
        : collect();
    $modules = $websiteModules ?? ($website?->activeModules ?? collect());
    $activeModule = $activeModule ?? $modules->first();

    $brandName = $website?->seo_title
        ?? $website?->hotel?->name
        ?? $owner?->fullname
        ?? 'Our Hotel';
    $tagline = $activeModule?->label ?? 'Hospitality';
    $logoUrl = $website?->logo_image
        ? asset('storage/' . $website->logo_image)
        : ($settings?->logo_light ? asset('storage/' . $settings->logo_light) : null);
    $words = preg_split('/\s+/', trim($brandName));
    $initials = strtoupper(substr($words[0] ?? 'P', 0, 1) . substr($words[1] ?? '', 0, 1));

    $contactPhone = $settings?->utility_phone
        ?? $activeModule?->outlet_list->first()?->phone;

    // Book CTA follows the active (else first) module: stay models go
    // to the rooms flow, the other three to the booking-request flow.
    // No modules at all: the CTA is Contact Us.
    $ctaModule = $activeModule ?? $modules->first();
    $ctaUrl = route('vendor.contact');
    $ctaLabel = 'Contact Us';
    if ($ctaModule) {
        if (in_array($ctaModule->module, ['hotel', 'resort'], true)) {
            $ctaUrl = route('vendor.book');
            $ctaLabel = 'Book Now';
        } elseif ($ctaModule->module === 'restaurant') {
            $ctaUrl = route('vendor.module.book', ['module' => 'restaurant']);
            $ctaLabel = 'Book a Table';
        } elseif ($ctaModule->module === 'bar') {
            $ctaUrl = route('vendor.module.book', ['module' => 'bar']);
            $ctaLabel = 'Book a Table';
        } elseif ($ctaModule->module === 'banquet') {
            $ctaUrl = route('vendor.module.book', ['module' => 'banquet']);
            $ctaLabel = 'Enquire';
        }
    }

    $menuUrl = function ($menu) {
        if ($menu->link_type === 'external_url') {
            return $menu->target_value;
        }
        if ($menu->link_type === 'route_name') {
            return \Illuminate\Support\Facades\Route::has($menu->target_value)
                ? route($menu->target_value)
                : '#';
        }
        return '#';
    };
@endphp

@if($website)
<header class="site" id="siteHeader">
  <nav class="nav" aria-label="Main">
    <a class="logo" href="{{ url('/') }}" aria-label="{{ $brandName }}">
      @if($logoUrl)
        <img class="logo-mark" src="{{ $logoUrl }}" alt="{{ $brandName }}" style="width:auto;height:32px;max-width:140px;object-fit:contain;">
      @else
        <span class="logo-mark" style="display:grid;place-items:center;width:32px;height:32px;background:{{ $website->primary_color ?? '#101013' }};color:#fff;font-family:var(--font-d);font-weight:700;font-size:14px;border-radius:6px;">{{ $initials }}</span>
      @endif
      <span class="logo-txt">{{ $brandName }}<small>{{ $tagline }}</small></span>
    </a>
    <div class="nav-links">
      @if($topMenus->count())
        @foreach($topMenus as $menu)
          <a href="{{ $menuUrl($menu) }}">{{ $menu->title }}</a>
        @endforeach
      @else
        @foreach($modules as $mod)
          <a href="{{ url('/' . $mod->section_slug) }}">{{ $mod->label }}</a>
        @endforeach
        <a href="{{ route('vendor.about') }}">About</a>
        <a href="{{ route('vendor.contact') }}">Contact</a>
      @endif
    </div>
    <div class="nav-right">
      @if($contactPhone)
        <a class="nav-touch" href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}">{{ $contactPhone }}</a>
      @endif
      <a class="nav-cta" href="{{ $ctaUrl }}"><span class="cta-long">{{ $ctaLabel }}</span><span class="cta-short">Book</span> <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      <button class="burger" id="burger" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobileMenu">
        <span class="pixmark" aria-hidden="true"><i style="background:var(--yellow)"></i><i style="background:var(--orange)"></i><i style="background:var(--red)"></i><i style="background:var(--orange)"></i><i style="background:var(--red)"></i><i style="background:var(--orange-deep)"></i><i style="background:var(--red)"></i><i style="background:var(--orange-deep)"></i><i style="background:#c4001d"></i></span>
      </button>
    </div>
  </nav>
  <div class="nav-center" aria-hidden="true"><span>MENU</span></div>
  <div class="mobile-menu" id="mobileMenu">
    <nav class="mm-rows" aria-label="Mobile">
      @if($topMenus->count())
        @foreach($topMenus as $menu)
          <a href="{{ $menuUrl($menu) }}">{{ $menu->title }} <svg class="px-chev" width="18" height="18" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M12.9995 25H8.99951V21H12.9995V25Z" fill="currentColor"/><path d="M16.9995 21H12.9995V17H16.9995V21Z" fill="currentColor"/><path d="M20.9995 17H16.9995V13H20.9995V17Z" fill="currentColor"/><path d="M16.9995 13H12.9995V9H16.9995V13Z" fill="currentColor"/><path d="M12.9995 9H8.99951V5H12.9995V9Z" fill="currentColor"/></svg></a>
        @endforeach
      @else
        @foreach($modules as $mod)
          <a href="{{ url('/' . $mod->section_slug) }}">{{ $mod->label }} <svg class="px-chev" width="18" height="18" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M12.9995 25H8.99951V21H12.9995V25Z" fill="currentColor"/><path d="M16.9995 21H12.9995V17H16.9995V21Z" fill="currentColor"/><path d="M20.9995 17H16.9995V13H20.9995V17Z" fill="currentColor"/><path d="M16.9995 13H12.9995V9H16.9995V13Z" fill="currentColor"/><path d="M12.9995 9H8.99951V5H12.9995V9Z" fill="currentColor"/></svg></a>
        @endforeach
        <a href="{{ route('vendor.about') }}">About</a>
        <a href="{{ route('vendor.contact') }}">Contact</a>
      @endif
      <a href="/vendor">Vendor Login</a>
    </nav>
    <div class="mm-ctas">
      <a class="btn" href="{{ $ctaUrl }}">{{ $ctaLabel }} <svg class="px-chev" width="18" height="18" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M12.9995 25H8.99951V21H12.9995V25Z" fill="currentColor"/><path d="M16.9995 21H12.9995V17H16.9995V21Z" fill="currentColor"/><path d="M20.9995 17H16.9995V13H20.9995V17Z" fill="currentColor"/><path d="M16.9995 13H12.9995V9H16.9995V13Z" fill="currentColor"/><path d="M12.9995 9H8.99951V5H12.9995V9Z" fill="currentColor"/></svg></a>
      <a class="btn btn-ghost" href="{{ route('vendor.contact') }}">Contact us <svg class="px-chev" width="18" height="18" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M12.9995 25H8.99951V21H12.9995V25Z" fill="currentColor"/><path d="M16.9995 21H12.9995V17H16.9995V21Z" fill="currentColor"/><path d="M20.9995 17H16.9995V13H20.9995V17Z" fill="currentColor"/><path d="M16.9995 13H12.9995V9H16.9995V13Z" fill="currentColor"/><path d="M12.9995 9H8.99951V5H12.9995V9Z" fill="currentColor"/></svg></a>
    </div>
  </div>
</header>
@endif
