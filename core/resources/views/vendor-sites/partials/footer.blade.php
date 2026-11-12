@php
    $owner = $vendorWebsite?->owner ?? authOwner();
    // §20.5(b): same tenant resolution as the header — never owner 1.
    $ownerId = $owner?->id ?? session('tenant_owner_id');
    $settings = $ownerId ? \App\Models\VendorWebsiteSetting::where('owner_id', $ownerId)->first() : null;
    $col1Menus = $ownerId ? \App\Models\VendorWebsiteMenu::where('owner_id', $ownerId)->where('menu_location', 'footer_col1')->get() : collect();
    $col2Menus = $ownerId ? \App\Models\VendorWebsiteMenu::where('owner_id', $ownerId)->where('menu_location', 'footer_col2')->get() : collect();
@endphp

<footer class="taj-footer">
    <div class="footer-grid">
        <div>
            <h3 style="font-family:'Cinzel',serif; font-size:1.3rem; color:#fff; margin-bottom:18px;">{{ $vendorWebsite?->hotel?->name ?? '' }}</h3>
            <p style="font-size:0.92rem; color:var(--text-muted); margin-bottom:24px; line-height:1.7;">
                {{ $settings?->footer_description ?? 'Immerse yourself in legendary hospitality, timeless royal elegance, and grand architectural majesty.' }}
            </p>
            <div style="display:flex; gap:14px;">
                <a href="#" style="width:36px; height:36px; border-radius:50%; border:1px solid var(--border-gold); display:flex; align-items:center; justify-content:center; color:var(--accent-gold-bright); text-decoration:none;"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" style="width:36px; height:36px; border-radius:50%; border:1px solid var(--border-gold); display:flex; align-items:center; justify-content:center; color:var(--accent-gold-bright); text-decoration:none;"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" style="width:36px; height:36px; border-radius:50%; border:1px solid var(--border-gold); display:flex; align-items:center; justify-content:center; color:var(--accent-gold-bright); text-decoration:none;"><i class="fa-brands fa-x-twitter"></i></a>
            </div>
        </div>

        <div>
            <h4 style="font-family:'Cinzel',serif; font-size:1.05rem; color:var(--accent-gold-bright); margin-bottom:18px;">QUICK EXPLORE</h4>
            <ul style="list-style:none;">
                <li style="margin-bottom:10px;"><a href="{{ url('/') }}" style="color:var(--text-muted); text-decoration:none;"><i class="fa-solid fa-chevron-right me-2" style="font-size:0.75rem; color:var(--accent-gold);"></i> Home</a></li>
                @foreach($col1Menus as $menu)
                    <li style="margin-bottom:10px;"><a href="{{ $menu->target_value }}" style="color:var(--text-muted); text-decoration:none;"><i class="fa-solid fa-chevron-right me-2" style="font-size:0.75rem; color:var(--accent-gold);"></i> {{ $menu->title }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h4 style="font-family:'Cinzel',serif; font-size:1.05rem; color:var(--accent-gold-bright); margin-bottom:18px;">POLICIES & GOVERNANCE</h4>
            <ul style="list-style:none;">
                @foreach($col2Menus as $menu)
                    <li style="margin-bottom:10px;"><a href="{{ $menu->target_value }}" style="color:var(--text-muted); text-decoration:none;"><i class="fa-solid fa-chevron-right me-2" style="font-size:0.75rem; color:var(--accent-gold);"></i> {{ $menu->title }}</a></li>
                @endforeach
                <li style="margin-bottom:10px;"><a href="#" style="color:var(--text-muted); text-decoration:none;"><i class="fa-solid fa-chevron-right me-2" style="font-size:0.75rem; color:var(--accent-gold);"></i> Privacy Policy</a></li>
                <li style="margin-bottom:10px;"><a href="#" style="color:var(--text-muted); text-decoration:none;"><i class="fa-solid fa-chevron-right me-2" style="font-size:0.75rem; color:var(--accent-gold);"></i> Terms of Service</a></li>
                <li style="margin-bottom:10px;"><a href="#" style="color:var(--text-muted); text-decoration:none;"><i class="fa-solid fa-chevron-right me-2" style="font-size:0.75rem; color:var(--accent-gold);"></i> Refund & Cancellation</a></li>
            </ul>
        </div>

        <div>
            <h4 style="font-family:'Cinzel',serif; font-size:1.05rem; color:var(--accent-gold-bright); margin-bottom:18px;">PRIVILEGE CLUB NEWSLETTER</h4>
            <p style="font-size:0.86rem; color:var(--text-muted); margin-bottom:16px;">Subscribe for exclusive royal invitations and private suite rate releases.</p>
            <form action="{{ url('/api/v1/newsletter/subscribe') }}" method="POST" style="display:flex; gap:8px;">
                @csrf
                <input type="hidden" name="outlet_id" value="{{ $vendorWebsite?->outlet_id ?? 1 }}">
                <input type="email" name="email" placeholder="Enter guest email address" required style="background:#10141e; border:1px solid var(--border-gold); color:#fff; padding:10px 14px; border-radius:4px; font-size:0.88rem; flex-grow:1;">
                <button type="submit" style="background:linear-gradient(135deg, #c5a059 0%, #96722d 100%); color:#fff; border:none; padding:10px 18px; border-radius:4px; font-weight:700; cursor:pointer;"><i class="fa-solid fa-paper-plane"></i></button>
            </form>
        </div>
    </div>

    <div class="footer-bottom">
        <div>
            &copy; {{ date('Y') }} {{ $vendorWebsite?->hotel?->name ?? ($vendorWebsite?->seo_title ?? 'This property') }}. All rights reserved.
        </div>
        <div>
            Designed & Engineered by <a href="https://pixelgo.live" target="_blank" style="color:var(--accent-gold-bright); text-decoration:none; font-weight:700;">PixelGo HMS OS</a>
        </div>
    </div>
</footer>
