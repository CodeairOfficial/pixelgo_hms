@extends('templates.basic.layouts.frontend')
@section('content')
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO DINING ENGINE</div>
    <h1 class="subpage-title">Restaurant POS & <span>KOT Management</span></h1>
    <p class="subpage-subtitle">High-speed touchscreen POS, multi-station KOT routing, QR digital menus, and ingredient-level inventory control for dining outlets.</p>
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="{ route('vendor.request') }" class="subpage-btn-primary">Register Business (14-Day Free) &rarr;</a>
        <a href="{ route('contact') }" class="subpage-btn-secondary">Speak to an Architect</a>
    </div>
</section>

<section class="subpage-card-section">
    <h2 class="subpage-heading" style="text-align: center; margin-bottom: 0.5rem;">Core Operational Capabilities</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 2.5rem;">Engineered specifically for Indian hospitality enterprises requiring 100% financial accuracy and instant sync.</p>
    <div class="subpage-grid">
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-utensils"></i></div>
                <h3 class="subpage-card-title">High-Velocity Touch POS</h3>
                <p class="subpage-card-desc">Process orders in under 3 seconds with visual table layouts, split bills, item modifiers, and instant receipt printing.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-print"></i></div>
                <h3 class="subpage-card-title">Kitchen Display & KOT Routing</h3>
                <p class="subpage-card-desc">Direct wireless KOT routing to multiple kitchen station printers with prep timer tracking and item readiness status.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-qrcode"></i></div>
                <h3 class="subpage-card-title">QR Code Table Ordering</h3>
                <p class="subpage-card-desc">Enable guests to scan table QR codes, browse digital menus with photos, customize orders, and pay online directly.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-boxes-stacked"></i></div>
                <h3 class="subpage-card-title">Recipe & Raw Ingredient Stock</h3>
                <p class="subpage-card-desc">Automatic deduction of raw ingredients per dish sold with low-stock alerts, purchase order creation, and wastage audit.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-store"></i></div>
                <h3 class="subpage-card-title">Aggregator Delivery Sync</h3>
                <p class="subpage-card-desc">Consolidate Zomato, Swiggy, and direct online orders into a single POS queue without manual re-entry.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-percent"></i></div>
                <h3 class="subpage-card-title">Combos, Discounts & Loyalty</h3>
                <p class="subpage-card-desc">Flexible discount approvals, happy hour auto-pricing, bill splitting, and customer loyalty point redemption.</p>
            </div>
        </div>
        
    </div>
</section>

<section class="subpage-card-section dark-mode" style="text-align: center;">
    <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">Zero Revenue Leakage Guarantee</div>
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Ready to Scale Your Property with PixelGo HMS?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Setup your workspace in under 10 minutes with automated data migration from legacy PMS servers.</p>
    <a href="{ route('vendor.request') }" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>
@endsection
