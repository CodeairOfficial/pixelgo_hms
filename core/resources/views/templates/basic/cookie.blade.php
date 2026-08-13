@extends('templates.basic.layouts.marketing')
@section('content')
<section class="subpage-hero">
    <div class="subpage-eyebrow">LEGAL &amp; COMPLIANCE DOCUMENT</div>
    <h1 class="subpage-title">{{ __($pageTitle ?? 'Cookie Policy & Tracking Preferences') }}</h1>
    <p class="subpage-subtitle">Official policy guidelines governing data collection, platform security, and operational usage for PixelGo HMS.</p>
</section>

<section class="subpage-doc-card">
    @if(isset($policy) && $policy)
        {!! $policy->details ?? '' !!}
    @else
        <h2>1. Data Collection &amp; Privacy Protection</h2>
        <p>PixelGo HMS is designed with privacy-first principles in compliance with the Digital Personal Data Protection (DPDP) Act 2023. All personal data collected from hotel guests, property staff, and vendor accounts is encrypted in transit and at rest using AES-256 standards.</p>
        
        <h2>2. Terms of Service &amp; Usage Rights</h2>
        <p>By subscribing to or accessing the PixelGo HMS platform, property owners agree to maintain authorized credential access and utilize system audit logging to ensure operational compliance.</p>
        
        <h2>3. Data Retention &amp; Security Audits</h2>
        <p>System transaction logs, cashier shift balancing ledgers, and billing records are stored in secure multi-region cloud servers with continuous backups and automated disaster recovery protocols.</p>
    @endif
</section>
@endsection
