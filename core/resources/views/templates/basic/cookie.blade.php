@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    .cookie-hero {
        padding: 140px 20px 80px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(0, 212, 168, 0.12), transparent 70%);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .cookie-eyebrow {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(0, 212, 168, 0.08);
        border: 1px solid rgba(0, 212, 168, 0.3);
        color: #00d4a8;
        font-family: var(--font-body);
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        border-radius: 50px;
        margin-bottom: 22px;
    }
    .cookie-title {
        font-family: var(--font-display);
        font-size: clamp(2.3rem, 5vw, 3.8rem);
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.15;
        max-width: 900px;
        margin: 0 auto 20px;
    }
    .cookie-sub {
        font-family: var(--font-body);
        font-size: clamp(1rem, 1.8vw, 1.2rem);
        color: var(--text-secondary);
        max-width: 720px;
        margin: 0 auto 35px;
        line-height: 1.7;
    }
    .cookie-wrap {
        max-width: 1320px;
        margin: 60px auto 100px;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 40px;
        align-items: start;
    }
    .cookie-sidebar {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 30px;
        position: sticky;
        top: 100px;
        box-shadow: var(--shadow-xl);
    }
    .cookie-sidebar-title {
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
    .cookie-nav {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .cookie-nav-link {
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
    .cookie-nav-link:hover {
        background: rgba(0, 212, 168, 0.08);
        color: #fff;
        border-color: rgba(0, 212, 168, 0.25);
        transform: translateX(4px);
    }
    .cookie-nav-link.active {
        background: linear-gradient(135deg, rgba(0, 212, 168, 0.16), rgba(0, 212, 168, 0.06));
        color: #00d4a8;
        border-color: #00d4a8;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0, 212, 168, 0.12);
    }
    .cookie-content {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 28px;
        padding: 50px 48px;
        box-shadow: var(--shadow-xl);
    }
    .cookie-meta-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding-bottom: 24px;
        margin-bottom: 32px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .cookie-date {
        font-size: 0.9rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .cookie-badge {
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
    .cookie-body {
        color: var(--text-secondary);
        line-height: 1.9;
        font-size: 1.05rem;
    }
    .cookie-body h1, .cookie-body h2, .cookie-body h3, .cookie-body h4 {
        font-family: var(--font-display);
        color: #fff;
        margin-top: 36px;
        margin-bottom: 16px;
    }
    .cookie-body h2 {
        font-size: 1.7rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding-bottom: 12px;
    }
    .cookie-body h3 { font-size: 1.35rem; }
    .cookie-body p { margin-bottom: 18px; }
    .cookie-body ul, .cookie-body ol {
        padding-left: 24px;
        margin-bottom: 22px;
    }
    .cookie-body li {
        margin-bottom: 10px;
    }
    .cookie-table {
        width: 100%;
        border-collapse: collapse;
        margin: 24px 0 32px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 14px;
        overflow: hidden;
    }
    .cookie-table th, .cookie-table td {
        padding: 14px 18px;
        text-align: left;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        font-size: 0.92rem;
    }
    .cookie-table th {
        background: rgba(0, 212, 168, 0.1);
        color: #00d4a8;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.05em;
    }
    .cookie-table td { color: var(--text-secondary); }
    .cookie-contact-box {
        margin-top: 50px;
        padding: 32px;
        background: linear-gradient(135deg, rgba(0, 212, 168, 0.08), rgba(0, 0, 0, 0.4));
        border: 1px solid rgba(0, 212, 168, 0.3);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }
    @media (max-width: 991px) {
        .cookie-wrap { grid-template-columns: 1fr; gap: 30px; }
        .cookie-sidebar { position: relative; top: 0; }
        .cookie-content { padding: 34px 26px; }
    }
</style>

@php
    $rawPolicyPages = getContent('policy_pages.element', orderById: true);
    $policyPages = collect($rawPolicyPages)->unique(function ($item) { return @$item->data_values->title; });
@endphp

<!-- SECTION 1: COOKIE HERO -->
<section class="cookie-hero gsap-reveal">
    <div class="cookie-eyebrow">Privacy &amp; Cookie Charter</div>
    <h1 class="cookie-title">{{ $pageTitle ?? 'Cookie Policy & Local Storage' }}</h1>
    <p class="cookie-sub">
        This document explains how PixelGo uses essential session tokens and analytical cookies to safeguard vendor account security and optimize real-time KOT display performance.
    </p>
</section>

<!-- SECTION 2: COOKIE DIRECTORY & CONTENT ARCHITECTURE -->
<section class="cookie-wrap gsap-reveal">
    <!-- Sidebar Navigation -->
    <aside class="cookie-sidebar">
        <div class="cookie-sidebar-title">
            <i class="las la-cookie-bite" style="color: #00d4a8; font-size: 1.4rem;"></i>
            <span>Legal Directory</span>
        </div>
        <nav class="cookie-nav">
            @foreach ($policyPages as $item)
                <a href="{{ route('policy.pages', $item->slug) }}" class="cookie-nav-link">
                    <span>{{ __(@$item->data_values->title) }}</span>
                    <i class="las la-angle-right"></i>
                </a>
            @endforeach
            <a href="{{ route('cookie.policy') }}" class="cookie-nav-link active">
                <span>Cookie Policy</span>
                <i class="las la-angle-right"></i>
            </a>
        </nav>
        
        <!-- Assurance Box -->
        <div style="margin-top: 30px; padding: 20px; background: rgba(201, 168, 76, 0.08); border: 1px solid rgba(201, 168, 76, 0.25); border-radius: 16px;">
            <div style="color: var(--gold); font-weight: 700; font-size: 0.95rem; display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                <i class="las la-shield-alt" style="font-size: 1.3rem;"></i> Zero Ad-Tracking
            </div>
            <p style="font-size: 0.82rem; color: var(--text-muted); line-height: 1.5; margin: 0;">
                We do not deploy intrusive third-party cross-site advertising cookies or sell behavioral profiles.
            </p>
        </div>
    </aside>

    <!-- Main Cookie Content -->
    <div class="cookie-content">
        <div class="cookie-meta-bar">
            <div class="cookie-date">
                <i class="las la-calendar-check" style="color: #00d4a8; font-size: 1.2rem;"></i>
                <span>Status: <strong>Strictly Necessary &amp; Functional Compliance</strong></span>
            </div>
            <div class="cookie-badge">
                <i class="las la-check-circle"></i> GDPR &amp; ePrivacy Compliant
            </div>
        </div>

        <div class="cookie-body">
            @if(isset($cookie->data_values->description))
                @php echo $cookie->data_values->description; @endphp
            @else
                <h2>1. What Are Cookies?</h2>
                <p>Cookies are small encrypted text strings placed inside your browser's local memory when you access the PixelGo HMS web application or vendor terminal command centers. They allow our servers to recognize authenticated session state and maintain continuous live WebSocket connectivity without forcing staff members to re-enter credentials during active dinner rushes.</p>
                
                <h2>2. Classification of Cookies We Use</h2>
                <p>We restrict cookie usage strictly to operational requirements necessary for delivering high-speed hospitality software services:</p>
                
                <table class="cookie-table">
                    <thead>
                        <tr>
                            <th>Cookie Identifier</th>
                            <th>Category</th>
                            <th>Duration</th>
                            <th>Operational Purpose</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>laravel_session</code></td>
                            <td>Essential Security</td>
                            <td>2 Hours / Shift</td>
                            <td>Preserves cashier and administrative login state across encrypted CSRF tokens.</td>
                        </tr>
                        <tr>
                            <td><code>XSRF-TOKEN</code></td>
                            <td>Security Defense</td>
                            <td>Session</td>
                            <td>Mitigates Cross-Site Request Forgery (CSRF) during KOT transmission and checkouts.</td>
                        </tr>
                        <tr>
                            <td><code>gdpr_cookie</code></td>
                            <td>User Preference</td>
                            <td>12 Months</td>
                            <td>Stores your consent selection regarding browser local storage permissions.</td>
                        </tr>
                        <tr>
                            <td><code>kds_audio_prefs</code></td>
                            <td>Functional UI</td>
                            <td>Persistent</td>
                            <td>Remembers whether kitchen display order chime alerts are muted or enabled.</td>
                        </tr>
                    </tbody>
                </table>

                <h2>3. Local Storage &amp; Offline Cache</h2>
                <p>In addition to standard cookies, our Android and iOS Pocket POS applications utilize browser Local Storage (`SQLite / IndexedDB`) to buffer un-synchronized food orders and pending room postings whenever your establishment experiences temporary local internet or router disconnections.</p>
                
                <h2>4. Managing &amp; Revoking Preferences</h2>
                <p>Because `Essential Security` cookies are required for encrypted login authentication and fraud prevention, disabling them via your browser settings (`Chrome > Settings > Privacy and Security > Cookies`) will prevent you from accessing the vendor dashboard or operating kitchen display terminals.</p>
            @endif
        </div>

        <!-- Contact Support CTA -->
        <div class="cookie-contact-box">
            <div>
                <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 6px;">Questions About Session Security?</h4>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin: 0;">If you require technical details regarding our session encryption algorithms, reach out to our engineering support desk.</p>
            </div>
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 12px 28px; font-size: 0.9rem;">Contact Technical Support &rarr;</a>
        </div>
    </div>
</section>
@endsection
