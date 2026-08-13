@extends('templates.basic.layouts.frontend')
@section('content')
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO BAR & LOUNGE</div>
    <h1 class="subpage-title">Bar & Nightclub <span>Liquor Engine</span></h1>
    <p class="subpage-subtitle">Precision liquor inventory control, state excise register automation, express tab billing, and portion loss prevention.</p>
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
                <div class="subpage-icon-box"><i class="fa-solid fa-wine-glass"></i></div>
                <h3 class="subpage-card-title">Liquor Stock & Portion Control</h3>
                <p class="subpage-card-desc">Track bottle inventory down to exact ml dispense levels with automatic peg calculation and spirit category reports.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h3 class="subpage-card-title">Excise & Compliance Reports</h3>
                <p class="subpage-card-desc">Automated daily liquor stock register generation matching state excise guidelines and audit documentation.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-bolt"></i></div>
                <h3 class="subpage-card-title">High-Speed Counter Billing</h3>
                <p class="subpage-card-desc">Express barcode scanning for bottled beverages, quick tab creation, and instant UPI payment QR integration.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-cubes"></i></div>
                <h3 class="subpage-card-title">Cocktail Recipe Deductions</h3>
                <p class="subpage-card-desc">Deconstruct cocktail sales into constituent spirits and mixers to eliminate bar counter spillages and unauthorized pours.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-user-lock"></i></div>
                <h3 class="subpage-card-title">Bar Cashier Audit Security</h3>
                <p class="subpage-card-desc">Role-based void/cancellation permissions with mandatory supervisor PIN approvals and drawer open logs.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-chart-pie"></i></div>
                <h3 class="subpage-card-title">Happy Hour & Dynamic Pricing</h3>
                <p class="subpage-card-desc">Automate scheduled drink specials, buy-1-get-1 offers, and dynamic pricing rules by day and time slot.</p>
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
