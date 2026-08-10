@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    .legal-hero {
        padding: 140px 20px 80px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(201, 168, 76, 0.12), transparent 70%);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .legal-eyebrow {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(201, 168, 76, 0.1);
        border: 1px solid rgba(201, 168, 76, 0.35);
        color: var(--gold);
        font-family: var(--font-body);
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        border-radius: 50px;
        margin-bottom: 22px;
    }
    .legal-title {
        font-family: var(--font-display);
        font-size: clamp(2.3rem, 5vw, 3.8rem);
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.15;
        max-width: 900px;
        margin: 0 auto 20px;
    }
    .legal-sub {
        font-family: var(--font-body);
        font-size: clamp(1rem, 1.8vw, 1.2rem);
        color: var(--text-secondary);
        max-width: 720px;
        margin: 0 auto 35px;
        line-height: 1.7;
    }
    .legal-wrap {
        max-width: 1320px;
        margin: 60px auto 100px;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 40px;
        align-items: start;
    }
    .legal-sidebar {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 30px;
        position: sticky;
        top: 100px;
        box-shadow: var(--shadow-xl);
    }
    .legal-sidebar-title {
        font-family: var(--font-display);
        font-size: 1.25rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .legal-nav {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .legal-nav-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 0.95rem;
        color: var(--text-secondary);
        text-decoration: none;
        border: 1px solid transparent;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.02);
    }
    .legal-nav-link:hover {
        background: rgba(201, 168, 76, 0.08);
        color: #fff;
        border-color: rgba(201, 168, 76, 0.25);
        transform: translateX(4px);
    }
    .legal-nav-link.active {
        background: linear-gradient(135deg, rgba(201, 168, 76, 0.16), rgba(201, 168, 76, 0.06));
        color: var(--gold);
        border-color: var(--gold);
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(201, 168, 76, 0.12);
    }
    .legal-content {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 28px;
        padding: 50px 48px;
        box-shadow: var(--shadow-xl);
    }
    .legal-meta-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding-bottom: 24px;
        margin-bottom: 32px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .legal-date {
        font-size: 0.9rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .legal-badge {
        padding: 6px 14px;
        border-radius: 20px;
        background: rgba(0, 212, 168, 0.12);
        color: #00d4a8;
        font-size: 0.82rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .legal-body {
        color: var(--text-secondary);
        line-height: 1.9;
        font-size: 1.05rem;
    }
    .legal-body h1, .legal-body h2, .legal-body h3, .legal-body h4 {
        font-family: var(--font-display);
        color: #fff;
        margin-top: 36px;
        margin-bottom: 16px;
    }
    .legal-body h2 {
        font-size: 1.7rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding-bottom: 12px;
    }
    .legal-body h3 { font-size: 1.35rem; }
    .legal-body p { margin-bottom: 18px; }
    .legal-body ul, .legal-body ol {
        padding-left: 24px;
        margin-bottom: 22px;
    }
    .legal-body li {
        margin-bottom: 10px;
    }
    .legal-contact-box {
        margin-top: 50px;
        padding: 32px;
        background: linear-gradient(135deg, rgba(201, 168, 76, 0.08), rgba(0, 0, 0, 0.4));
        border: 1px solid rgba(201, 168, 76, 0.3);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }
    @media (max-width: 991px) {
        .legal-wrap { grid-template-columns: 1fr; gap: 30px; }
        .legal-sidebar { position: relative; top: 0; }
        .legal-content { padding: 34px 26px; }
    }
</style>

@php
    $rawPolicyPages = getContent('policy_pages.element', orderById: true);
    $policyPages = collect($rawPolicyPages)->unique(function ($item) { return @$item->data_values->title; });
@endphp

<!-- SECTION 1: LEGAL HERO -->
<section class="legal-hero gsap-reveal">
    <div class="legal-eyebrow">Enterprise Governance &amp; Trust</div>
    <h1 class="legal-title">{{ $pageTitle ?? 'Legal Policy & Compliance' }}</h1>
    <p class="legal-sub">
        We maintain uncompromising standards for data privacy, uptime SLAs, and financial audit transparency across all our global hospitality software services.
    </p>
</section>

<!-- SECTION 2: LEGAL DIRECTORY & CONTENT ARCHITECTURE -->
<section class="legal-wrap gsap-reveal">
    <!-- Sidebar Navigation -->
    <aside class="legal-sidebar">
        <div class="legal-sidebar-title">
            <i class="las la-balance-scale" style="color: var(--gold); font-size: 1.4rem;"></i>
            <span>Legal Directory</span>
        </div>
        <nav class="legal-nav">
            @foreach ($policyPages as $item)
                @php $active = request()->url() == route('policy.pages', $item->slug); @endphp
                <a href="{{ route('policy.pages', $item->slug) }}" class="legal-nav-link {{ $active ? 'active' : '' }}">
                    <span>{{ __(@$item->data_values->title) }}</span>
                    <i class="las la-angle-right"></i>
                </a>
            @endforeach
            <a href="{{ route('cookie.policy') }}" class="legal-nav-link {{ request()->routeIs('cookie.policy') ? 'active' : '' }}">
                <span>Cookie Policy</span>
                <i class="las la-angle-right"></i>
            </a>
        </nav>
        
        <!-- Assurance Box -->
        <div style="margin-top: 30px; padding: 20px; background: rgba(0, 212, 168, 0.08); border: 1px solid rgba(0, 212, 168, 0.25); border-radius: 16px;">
            <div style="color: #00d4a8; font-weight: 700; font-size: 0.95rem; display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                <i class="las la-shield-alt" style="font-size: 1.3rem;"></i> ISO &amp; GDPR Ready
            </div>
            <p style="font-size: 0.82rem; color: var(--text-muted); line-height: 1.5; margin: 0;">
                All vendor transactional ledgers and guest records are encrypted at rest with AES-256 and TLS 1.3 in transit.
            </p>
        </div>
    </aside>

    <!-- Main Policy Content -->
    <div class="legal-content">
        <div class="legal-meta-bar">
            <div class="legal-date">
                <i class="las la-calendar-check" style="color: var(--gold); font-size: 1.2rem;"></i>
                <span>Last Updated: <strong>{{ \Carbon\Carbon::parse(@$policy->updated_at ?? now())->format('F d, Y') }}</strong></span>
            </div>
            <div class="legal-badge">
                <i class="las la-check-circle"></i> Verified Legal Charter
            </div>
        </div>

        <div class="legal-body">
            @if(isset($policy->data_values->details))
                @php echo $policy->data_values->details; @endphp
            @else
                <h2>1. Purpose &amp; Scope of Service</h2>
                <p>Welcome to PixelGo HMS. This policy document clearly defines the operational obligations, licensing bounds, and data processing terms governing the use of our cloud-based hospitality management software by registered hotel vendors, restaurants, bar operators, and their authorized staff members.</p>
                
                <h2>2. Data Privacy &amp; Guest Confidentiality</h2>
                <p>As a Software-as-a-Service (SaaS) provider, PixelGo processes personal identity data (such as guest government KYC cards, contact numbers, and payment folios) exclusively on behalf of the registered property owner (`Vendor`).</p>
                <ul>
                    <li><strong>No Third-Party Monetization:</strong> We never sell, lease, or distribute your customer database or reservation histories to third-party aggregators or advertising networks.</li>
                    <li><strong>Cryptographic Isolation:</strong> Each vendor's transactional data resides in strictly tenant-isolated schemas to prevent cross-account leakage.</li>
                    <li><strong>Right to Erasure:</strong> Property owners may initiate automated data purge requests for historical guest records in compliance with local privacy directives.</li>
                </ul>

                <h2>3. System Uptime &amp; SLA Commitment</h2>
                <p>PixelGo guarantees a Monthly Uptime Percentage of at least 99.98% for core cloud database routing, kitchen display routing (`KDS`), and payment gateway processing API endpoints.</p>
                
                <h2>4. Limitation of Liability</h2>
                <p>In no event shall PixelGo or its licensors be held liable for indirect, incidental, or consequential damages arising from localized hardware printer failures, internet ISP outages, or unauthorized staff discounting inside the physical establishment.</p>
            @endif
        </div>

        <!-- Contact Support CTA -->
        <div class="legal-contact-box">
            <div>
                <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 6px;">Questions Regarding Legal Compliance?</h4>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin: 0;">Our legal and data protection officers are available to assist with vendor vendor DPAs and compliance inquiries.</p>
            </div>
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 12px 28px; font-size: 0.9rem;">Contact Legal Team &rarr;</a>
        </div>
    </div>
</section>
@endsection
