@php
    // §20.4 L4 + §21: the VENDOR footer. Same data sources as the vendor
    // header: website row, VendorWebsiteSetting, active modules, published
    // CMS pages, real outlets. No platform links, no platform wordmark.
    $website = $currentWebsite ?? $vendorWebsite ?? null;
    $owner = $website?->owner;
    $settings = $owner
        ? \App\Models\VendorWebsiteSetting::where('owner_id', $owner->id)->first()
        : null;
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

    $footerDescription = $settings?->footer_description
        ?? $activeModule?->section_description
        ?? $website?->seo_description
        ?? '';
    $contactPhone = $settings?->utility_phone;
    $contactAddress = $settings?->utility_address;
    $announcement = $settings?->announcement_text;

    $cmsPages = $owner
        ? \App\Models\WebsitePage::where('owner_id', $owner->id)
            ->where('is_published', true)
            ->where('display_in_menu', true)
            ->orderBy('menu_position')
            ->orderBy('id')
            ->get()
        : collect();
    $footerOutlets = $owner
        ? \App\Models\BusinessOutlet::where('owner_id', $owner->id)
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->limit(3)
            ->get()
        : collect();
    if (!$contactPhone) {
        $contactPhone = $footerOutlets->first()?->phone;
    }
    if (!$contactAddress) {
        $contactAddress = $footerOutlets->first()?->full_address;
    }
    $contactEmail = $footerOutlets->first()?->email;

    $hasStay = $modules->contains(fn ($m) => in_array($m->module, ['hotel', 'resort'], true));
    $creditText = $settings?->mandatory_credit ?? 'Designed & Engineered by PixelGo HMS OS';
    $creditUrl = $settings?->mandatory_credit_url ?? 'https://pixelgo.live';
@endphp

@if($website)
<footer>
  <div class="foot-grid">
    <div class="foot-col foot-brand">
      <a class="logo" href="{{ url('/') }}" style="padding:0;border:none">
        @if($logoUrl)
          <img class="logo-mark" src="{{ $logoUrl }}" alt="{{ $brandName }}" style="width:auto;height:32px;max-width:140px;object-fit:contain;">
        @else
          <span class="logo-mark" style="display:grid;place-items:center;width:32px;height:32px;background:{{ $website->primary_color ?? '#101013' }};color:#fff;font-family:var(--font-d);font-weight:700;font-size:14px;border-radius:6px;">{{ $initials }}</span>
        @endif
        <span class="logo-txt">{{ $brandName }}<small>{{ $tagline }}</small></span>
      </a>
      @if($footerDescription)
        <p>{{ $footerDescription }}</p>
      @endif
      @if($announcement)
        <p style="margin-top:12px;font-weight:600;color:var(--ink);">{{ $announcement }}</p>
      @endif
      @if($contactPhone)
        <p style="margin-top:12px;"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}" style="color:var(--ink);text-decoration:none;font-weight:600;">{{ $contactPhone }}</a></p>
      @endif
      @if($contactAddress)
        <p style="margin-top:6px;">{{ $contactAddress }}</p>
      @endif
      {{-- Social links from the CMS footer editor; only set links render. --}}
      @php $footerSocial = $settings?->social_links ?? []; @endphp
      @if(!empty($footerSocial))
        <p style="margin-top:14px; display:flex; gap:10px;">
          @if(!empty($footerSocial['instagram']))
            <a href="{{ $footerSocial['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram" style="color:var(--ink); font-size:1.15rem;"><i class="fa-brands fa-instagram"></i></a>
          @endif
          @if(!empty($footerSocial['facebook']))
            <a href="{{ $footerSocial['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook" style="color:var(--ink); font-size:1.15rem;"><i class="fa-brands fa-facebook-f"></i></a>
          @endif
          @if(!empty($footerSocial['x']))
            <a href="{{ $footerSocial['x'] }}" target="_blank" rel="noopener" aria-label="X" style="color:var(--ink); font-size:1.15rem;"><i class="fa-brands fa-x-twitter"></i></a>
          @endif
          @if(!empty($footerSocial['youtube']))
            <a href="{{ $footerSocial['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube" style="color:var(--ink); font-size:1.15rem;"><i class="fa-brands fa-youtube"></i></a>
          @endif
        </p>
      @endif
    </div>
    <div class="foot-col">
      <h4>Explore</h4>
      <ul>
        <li><a href="{{ url('/') }}">Home</a></li>
        @foreach($modules as $mod)
          <li><a href="{{ url('/' . $mod->section_slug) }}">{{ $mod->label }}</a></li>
        @endforeach
        @if($hasStay)
          <li><a href="{{ route('vendor.rooms') }}">Rooms</a></li>
        @endif
      </ul>
    </div>
    <div class="foot-col">
      <h4>Pages</h4>
      <ul>
        <li><a href="{{ route('vendor.about') }}">About Us</a></li>
        @foreach($cmsPages as $pg)
          <li><a href="{{ route('vendor.page', ['slug' => $pg->slug]) }}">{{ $pg->title }}</a></li>
        @endforeach
        {{-- S16: policy pages are published but display_in_menu=false, so the CMS loop above never lists them — link them directly, same as the vendor-sites footer. --}}
        <li><a href="{{ route('vendor.page', ['slug' => 'privacy-policy']) }}">Privacy Policy</a></li>
        <li><a href="{{ route('vendor.page', ['slug' => 'terms-of-service']) }}">Terms of Service</a></li>
        <li><a href="{{ route('vendor.page', ['slug' => 'refund-cancellation']) }}">Refund & Cancellation</a></li>
        <li><a href="{{ route('vendor.contact') }}">Contact</a></li>
      </ul>
    </div>
    <div class="foot-col">
      <h4>Our Locations</h4>
      <ul>
        @forelse($footerOutlets as $outlet)
          <li>
            @if($modules->contains(fn ($m) => $m->module === $outlet->module))
              <a href="{{ url('/' . $outlet->module) }}">{{ $outlet->name }}</a>
            @else
              <span style="font-family:var(--font-d);font-weight:600;font-size:15.5px;color:#101013;">{{ $outlet->name }}</span>
            @endif
            <div style="font-size:13px;color:var(--muted);margin-top:2px;">{{ $outlet->full_address }}</div>
            @if($outlet->phone)
              <div style="font-size:13px;color:var(--muted);">{{ $outlet->phone }}</div>
            @endif
          </li>
        @empty
          @if($contactEmail)
            <li><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></li>
          @endif
        @endforelse
      </ul>
    </div>
  </div>
  <div class="foot-legal">
    <span>© {{ date('Y') }} {{ $brandName }}. All rights reserved.</span>
    <span>·</span>
    <a href="{{ $creditUrl }}" target="_blank" rel="noopener">{{ $creditText }}</a>
  </div>
</footer>
@endif
