@extends('templates.basic.layouts.frontend')
@section('content')
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO HOTEL ENGINE</div>
    <h1 class="subpage-title">Hotel & Room <span>Management System</span></h1>
    <p class="subpage-subtitle">Complete front-desk automation, OTA rate distribution, digital room folios, and mobile housekeeping operations built for modern hotels.</p>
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
                <div class="subpage-icon-box"><i class="fa-solid fa-bed"></i></div>
                <h3 class="subpage-card-title">Smart Front Desk & Check-in</h3>
                <p class="subpage-card-desc">Automated guest registration, digital KYC scanning, instant room allocation, and integrated keycard encoding.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-building-user"></i></div>
                <h3 class="subpage-card-title">Multi-Property Central PMS</h3>
                <p class="subpage-card-desc">Manage room inventory, tariffs, and guest profiles across multiple hotel branches from a single master dashboard.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-receipt"></i></div>
                <h3 class="subpage-card-title">Folio & Split Billing</h3>
                <p class="subpage-card-desc">Comprehensive folio management with GST tax breakdowns, corporate credit limits, and split payment settlement.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-mobile-screen-button"></i></div>
                <h3 class="subpage-card-title">Flutter Staff Operations App</h3>
                <p class="subpage-card-desc">Real-time room status updates for housekeeping and maintenance staff with photo proof and room readiness alerts.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-chart-line"></i></div>
                <h3 class="subpage-card-title">RevPAR & Yield Management</h3>
                <p class="subpage-card-desc">Dynamic pricing rules based on occupancy thresholds, seasonal demand, and direct channel booking engine sync.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                <h3 class="subpage-card-title">Audit & Audit Trail Logging</h3>
                <p class="subpage-card-desc">Immutable shift closing, cashier ledger balancing, and complete staff action audit logs for zero financial discrepancy.</p>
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
