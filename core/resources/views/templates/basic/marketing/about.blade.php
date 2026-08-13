@extends('templates.basic.layouts.marketing')
@section('content')
<section class="subpage-hero">
    <div class="subpage-eyebrow">THE PIXELGO ENGINEERING STANDARD</div>
    <h1 class="subpage-title">Re-Engineering Hospitality For <span>Zero Revenue Leakage</span></h1>
    <p class="subpage-subtitle">We built PixelGo HMS because traditional hotel and restaurant systems were fragmented, slow, and full of financial blind spots. Our mission is complete operational transparency.</p>
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Register Your Business &rarr;</a>
        <a href="{{ route('contact') }}" class="subpage-btn-secondary">Speak To Our Architects</a>
    </div>
</section>

<section class="subpage-card-section">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; align-items: center;">
        <div>
            <div class="subpage-eyebrow">OUR STORY</div>
            <h2 class="subpage-heading">Built From Ground Up For Indian Hospitality Enterprises</h2>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.25rem; font-size: 1.05rem;">
                Hospitality operators in India face unique challenges—from state excise compliance for bars, complex GST tax structures, to high staff turnover. Legacy desktop PMS software fails to connect front desk, POS, and mobile staff efficiently.
            </p>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.5rem; font-size: 1.05rem;">
                PixelGo HMS combines enterprise cloud infrastructure, offline-first local edge sync, and native Flutter mobile applications to deliver zero downtime and complete audit control over every rupee.
            </p>
        </div>
        <div class="subpage-grid" style="grid-template-columns: 1fr;">
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-shield-check"></i></div>
                <h3 class="subpage-card-title">100% Financial Integrity</h3>
                <p class="subpage-card-desc">Every transaction, cashier shift closing, and bill discount is audited with immutable system logs.</p>
            </div>
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-microchip"></i></div>
                <h3 class="subpage-card-title">Cloud + Edge Sync</h3>
                <p class="subpage-card-desc">Keep billing continuously even during internet outages. Data automatically syncs when connection resumes.</p>
            </div>
        </div>
    </div>
</section>

<section class="subpage-card-section dark-mode" style="text-align: center;">
    <h2 class="subpage-heading" style="color: #ffffff; margin-bottom: 1.5rem;">The Architecture Trusted By Leading Operators</h2>
    <div class="subpage-grid" style="margin-top: 2.5rem;">
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box"><i class="fa-solid fa-bolt"></i></div>
            <h3 class="subpage-card-title">&lt; 3s Billing Speed</h3>
            <p class="subpage-card-desc">Designed for lightning-fast front desk check-in and high-volume restaurant POS counter billing.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box"><i class="fa-solid fa-mobile"></i></div>
            <h3 class="subpage-card-title">Native Flutter Apps</h3>
            <p class="subpage-card-desc">Seamless mobile apps for property owners, hotel managers, housekeeping, and waiters.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box"><i class="fa-solid fa-lock"></i></div>
            <h3 class="subpage-card-title">DPDP Act Compliant</h3>
            <p class="subpage-card-desc">Built in compliance with the Digital Personal Data Protection Act 2023 for complete guest privacy.</p>
        </div>
    </div>
</section>
@endsection
