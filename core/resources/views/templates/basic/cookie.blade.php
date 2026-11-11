@extends('templates.basic.layouts.frontend')
@section('content')

<section class="pg-hero">
    <h1>Cookie policy and <span class="accent">tracking preferences</span></h1>
    <p class="lede">Official policy guidelines governing web session cookies, security tokens, analytics preferences, and consent controls on PixelGo HMS.</p>
</section>

<section class="sec">
    <div class="wrap">
        <div class="prose">

        @if(!empty($cookie->data_values->details))
            {!! $cookie->data_values->details !!}
        @else
<h2>1. Definition &amp; Purpose of Web Cookies</h2>
    <p>Cookies are small encrypted text files stored on your browser or hardware device when accessing PixelGo HMS. PixelGo HMS uses cookies strictly to maintain authenticated staff sessions, store local interface preferences, preserve active cashier shift state, and prevent Cross-Site Request Forgery (CSRF) vulnerabilities.</p>

    <h2>2. Category 1: Strictly Necessary Operational Cookies</h2>
    <p>Essential cookies are mandatory for core system functionality. These cookies enable staff login sessions, active POS shopping cart persistence, thermal printer connection states, and multi-tenant database routing. Disabling these cookies will prevent access to vendor dashboard functions.</p>

    <h2>3. Category 2: Performance &amp; Analytics Cookies</h2>
    <p>Performance cookies allow PixelGo engineering teams to measure server response times, load balancing efficiency, and UI interaction latency across devices. All analytics data is anonymized and processed without recording personally identifiable information (PII).</p>

    <h2>4. Category 3: Security &amp; Fraud Prevention Tokens</h2>
    <p>Security tokens are generated to validate active sessions and audit cashier drawer actions. These tokens expire automatically upon logout or after periods of inactivity to protect property financial ledgers.</p>

    <h2>5. Third-Party Integration Cookies &amp; Tokens</h2>
    <p>PixelGo HMS integrates third-party services including payment aggregators (Razorpay, Stripe) for subscription settlements and Google Maps API for property location verification. These third-party providers issue secure, encrypted session tokens required to complete payment flows.</p>

    <h2>6. User Consent Controls &amp; Browser Management</h2>
    <p>Users can modify cookie preferences at any time through our DPDP Consent Banner or by adjusting browser settings. Please note that restricting strictly necessary cookies will render POS billing and front desk reservation features unavailable.</p>

    <h2>7. Privacy Team Contact Details</h2>
    <p>If you have any questions regarding our cookie implementation or tracking preferences, please email <a href="mailto:privacy@pixelgo.live">privacy@pixelgo.live</a>.</p>
        @endif
            </div>
    </div>
</section>

<section class="sec">
    <div class="wrap" style="text-align:center">
        <div class="sec-head center">
            <h2>Manage your DPDP data rights</h2>
            <p>Access your stored data logs or request data erasure via our transparency dashboard.</p>
        </div>
        <a href="{{ route('dpdp.mydata') }}" class="btn">Open DPDP My Data portal</a>
    </div>
</section>
@endsection
