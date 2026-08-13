@extends('templates.basic.layouts.frontend')
@section('content')
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO RESORT ENGINE</div>
    <h1 class="subpage-title">Resort & Villa <span>Hospitality Platform</span></h1>
    <p class="subpage-subtitle">Unified guest experience management across sprawling resort villas, spa wellness, F&B outlets, and package stay bundles.</p>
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
                <div class="subpage-icon-box"><i class="fa-solid fa-umbrella-beach"></i></div>
                <h3 class="subpage-card-title">All-Inclusive Resort Billing</h3>
                <p class="subpage-card-desc">Single guest wristband or room folio billing across villas, spas, water sports, activities, and specialty restaurants.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-spa"></i></div>
                <h3 class="subpage-card-title">Activity & Facility Scheduling</h3>
                <p class="subpage-card-desc">Book spa sessions, golf slots, conference halls, and adventure sports with real-time staff schedule coordination.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-house-chimney-window"></i></div>
                <h3 class="subpage-card-title">Villa & Cottage Maintenance</h3>
                <p class="subpage-card-desc">Manage sprawling resort grounds with geo-tagged maintenance work orders and housekeeping equipment tracking.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                <h3 class="subpage-card-title">Package Rate Engine</h3>
                <p class="subpage-card-desc">Design complex stay package bundles including breakfast, airport transfers, spa credits, and sightseeing tours.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-users"></i></div>
                <h3 class="subpage-card-title">Group & Tour Leader Management</h3>
                <p class="subpage-card-desc">Streamline corporate retreats and destination wedding group check-ins with bulk room assignments and master folio setup.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-chart-line"></i></div>
                <h3 class="subpage-card-title">Resort TRevPAR Analytics</h3>
                <p class="subpage-card-desc">Monitor Total Revenue Per Available Room (TRevPAR) across room charges, F&B outlets, and ancillary resort services.</p>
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
