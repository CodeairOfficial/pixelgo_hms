@extends('templates.basic.layouts.frontend')
@section('content')
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO BANQUET SUITE</div>
    <h1 class="subpage-title">Banquet & Event <span>BEO Management</span></h1>
    <p class="subpage-subtitle">Seamless event booking, BEO creation, venue calendar management, advance payment tracking, and catering cost analysis.</p>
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
                <div class="subpage-icon-box"><i class="fa-solid fa-calendar-check"></i></div>
                <h3 class="subpage-card-title">BEO & Event Planning</h3>
                <p class="subpage-card-desc">Generate detailed Banquet Event Orders (BEO) covering venue setup, menu breakdown, AV requirements, and schedule.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-file-signature"></i></div>
                <h3 class="subpage-card-title">Advance Deposit & Payment Milestone</h3>
                <p class="subpage-card-desc">Track event advance payments, security deposits, installment schedules, and automated GST billing invoices.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-layer-group"></i></div>
                <h3 class="subpage-card-title">Hall & Lawn Availability Grid</h3>
                <p class="subpage-card-desc">Visual calendar matrix for venue availability, double-booking prevention, and tentative hold management.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-list-check"></i></div>
                <h3 class="subpage-card-title">Vendor & Decor Coordinator Sync</h3>
                <p class="subpage-card-desc">Share venue setup requirements and catering headcount directly with external decorators, sound teams, and chefs.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-bell"></i></div>
                <h3 class="subpage-card-title">Event Day Checklist & Mobile Alert</h3>
                <p class="subpage-card-desc">Real-time task tracking for event managers with staff duty assignments and kitchen preparation milestones.</p>
            </div>
        </div>
        
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-calculator"></i></div>
                <h3 class="subpage-card-title">Costing & Margin Analysis</h3>
                <p class="subpage-card-desc">Calculate gross profit margins per event based on raw catering costs, hall rental, staff overtime, and venue utility usage.</p>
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
