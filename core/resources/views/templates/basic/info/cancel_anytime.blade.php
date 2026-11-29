@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Modern 2-Column Legal & Policy Layout (Zero Dead Space) -->
<div class="legal-page-shell">
    <div class="legal-grid-layout">
        
        <!-- Left Sidebar: Legal Directory & In-Page Table of Contents -->
        <aside class="legal-sidebar">
            <div class="sidebar-header">
                <span class="sidebar-kicker">LEGAL REPOSITORY</span>
                <h4 class="sidebar-title">Policies &amp; Terms</h4>
            </div>

            <!-- All Legal Documents Menu -->
            <nav class="legal-nav-menu" aria-label="Legal Directory">
                <a href="{{ url('policy/privacy-policy') }}" class="legal-menu-item">
                    <i class="las la-user-shield"></i>
                    <span>Privacy Policy</span>
                </a>
                <a href="{{ url('policy/terms-of-service') }}" class="legal-menu-item">
                    <i class="las la-file-contract"></i>
                    <span>Terms of Service</span>
                </a>
                <a href="{{ url('policy/refund-and-cancellation-policy') }}" class="legal-menu-item active">
                    <i class="las la-undo-alt"></i>
                    <span>Refund Policy</span>
                </a>
                <a href="{{ url('policy/disclaimer') }}" class="legal-menu-item">
                    <i class="las la-exclamation-triangle"></i>
                    <span>Disclaimer</span>
                </a>
                <a href="{{ route('cookie.policy') }}" class="legal-menu-item">
                    <i class="las la-cookie-bite"></i>
                    <span>Cookie Policy</span>
                </a>
                <a href="{{ route('dpdp.mydata') }}" class="legal-menu-item highlight-dpdp">
                    <i class="las la-fingerprint"></i>
                    <span>My Data (DPDP)</span>
                </a>
            </nav>

            <!-- In-Page Table of Contents -->
            <div class="legal-toc-box">
                <span class="toc-heading"><i class="las la-list"></i> In this document</span>
                <ul class="toc-list">
                    <li><a href="#sec-cancel">1. Cancel Anytime Without Fees</a></li>
                    <li><a href="#sec-refunds">2. Full Unused Months Refund</a></li>
                    <li><a href="#sec-pause">3. Seasonal Pause Protection</a></li>
                    <li><a href="#sec-data">4. Unconditional Data Ownership</a></li>
                    <li><a href="#sec-help">5. Support &amp; Billing Escalations</a></li>
                </ul>
            </div>

                        <!-- DPO Contact Card -->
            <div class="sidebar-dpo-card">
                <i class="las la-wallet"></i>
                <div>
                    <span class="dpo-label">Billing &amp; Finance Desk</span>
                    <a href="mailto:billing@pixelgo.live" class="dpo-email">billing@pixelgo.live</a>
                    <span class="dpo-meta">WhatsApp SLA &lt; 24h</span>
                </div>
            </div>
        </aside>

        <!-- Right Main Reading Content -->
        <main class="legal-main-content">
            <div class="legal-content-card">

                <!-- Compact Document Header -->
                <div class="doc-header">
                    <span class="doc-badge">FAIR BILLING COMMITMENT &bull; JURISDICTION: INDIA</span>
                    <h1 class="doc-title">Cancel Anytime &amp; Fair Refund Code</h1>
                    <p class="doc-lede">
                        Zero vendor lock-in. Zero cancellation penalties. Your property data and historical billing folios always remain 100% your property.
                    </p>

                    <!-- Compact Metadata Bar -->
                    <div class="doc-meta-bar">
                        <div class="doc-meta-item">
                            <i class="las la-calendar-check text-muted"></i>
                            <span><strong>Effective:</strong> November 2026</span>
                        </div>
                        <div class="doc-meta-sep"></div>
                        <div class="doc-meta-item">
                            <i class="las la-landmark text-muted"></i>
                            <span><strong>Jurisdiction:</strong> Republic of India</span>
                        </div>
                        <div class="doc-meta-sep"></div>
                        <div class="doc-meta-item">
                            <i class="las la-check-circle text-success"></i>
                            <span><strong>Zero Lock-in:</strong> Cancel with 1 Click</span>
                        </div>
                        <button type="button" onclick="window.print()" class="btn-doc-print">
                            <i class="las la-print"></i> Print
                        </button>
                    </div>
                </div>

                <!-- Document Body Clauses -->
                <div class="doc-body">

                    <section class="doc-section" id="sec-cancel">
                        <span class="clause-badge">ARTICLE 1</span>
                        <h2>Cancel Anytime Without Exit Fees</h2>
                        <p>You can cancel your PixelGo HMS subscription at any moment directly from your Owner Hub billing settings, or by dispatching an email to our accounts desk. Cancellation takes effect at the end of the currently active paid billing cycle. PixelGo charges <strong>zero termination fees, zero penalties, and requires zero long-term contractual commitments</strong>.</p>
                        <div class="legal-callout callout-green">
                            <i class="las la-check-circle"></i>
                            <div>
                                <strong>1-Click Self-Service Cancellation</strong>
                                <p>You do not need to call sales agents or endure retention hurdles. Cancel directly with a single click in your admin dashboard whenever you choose.</p>
                            </div>
                        </div>
                    </section>

                    <section class="doc-section" id="sec-refunds">
                        <span class="clause-badge">ARTICLE 2</span>
                        <h2>Transparent Refunds on Prepaid Full Months</h2>
                        <p>For annual or multi-month advance subscriptions, any unused prepaid full calendar months following cancellation are refunded in full back to the original payment instrument (UPI AutoPay, Net Banking, or Credit/Debit Card) within 5 to 7 business banking days. The active current month is non-refundable once initiated.</p>
                    </section>

                    <section class="doc-section" id="sec-pause">
                        <span class="clause-badge">ARTICLE 3</span>
                        <h2>"Pause While Closed" Seasonal Property Protection</h2>
                        <p>Operating a seasonal resort in Himachal, a monsoon-closed beach retreat in Goa, or closing temporarily for property renovations? Rather than canceling and losing your room inventory configurations, simply toggle the <strong>Seasonal Pause</strong> mode.</p>
                        <div class="legal-callout callout-blue">
                            <i class="las la-pause-circle"></i>
                            <div>
                                <strong>Zero Software Charges While Closed</strong>
                                <p>Subscription pauses immediately and your unused prepaid days are credited, never forfeited. When you reopen for the new season, your system resumes seamlessly with 1 click.</p>
                            </div>
                        </div>
                    </section>

                    <section class="doc-section" id="sec-data">
                        <span class="clause-badge">ARTICLE 4</span>
                        <h2>Unconditional Data Portability Guarantee</h2>
                        <p>Before and after account cancellation, you retain the unconditional right to export your complete historical data in standard CSV and JSON formats: complete guest directory, room booking folios, restaurant KOT sales registers, tax ledgers, and inventory balances. Your data remains downloadable for 30 calendar days following account closure before permanent statutory purging.</p>
                    </section>

                    <section class="doc-section" id="sec-help">
                        <span class="clause-badge">ARTICLE 5</span>
                        <h2>Billing Support &amp; Escalations Desk</h2>
                        <p>Need assistance with subscription adjustments, invoice GSTIN reconciliation, or refund tracking? Contact our finance operations desk directly:</p>
                        <div class="legal-callout callout-blue">
                            <i class="las la-envelope-open-text"></i>
                            <div>
                                <strong>PixelGo Accounts &amp; Billing Support</strong>
                                <p class="mb-1">Email: <a href="mailto:billing@pixelgo.live" class="fw-bold text-dark">billing@pixelgo.live</a> &bull; Response SLA: Under 24 Business Hours</p>
                                <p class="small text-muted mb-0">WhatsApp Support: <a href="https://wa.me/919109995511" class="fw-bold text-success">+91 91099 95511</a></p>
                            </div>
                        </div>
                    </section>

                </div>

                <!-- Footer Action -->
                <div class="doc-footer mt-5 pt-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <span class="text-muted small">&copy; {{ date('Y') }} PixelGo Software Technologies Private Limited. All rights reserved.</span>
                    <button type="button" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="btn btn-sm btn-light border">
                        <i class="las la-arrow-up"></i> Back to Top
                    </button>
                </div>

            </div>
        </main>

    </div>
</div>

<style>
/* Astryx Modern 2-Column Legal Hub Styles */
.legal-page-shell {
    background: #f8fafc;
    padding: 84px 0 80px;
    min-height: calc(100vh - 120px);
}
.legal-grid-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 32px;
    align-items: start;
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
}
@media (max-width: 991px) {
    .legal-page-shell {
        padding: 68px 0 60px;
    }
    .legal-grid-layout {
        grid-template-columns: 1fr;
        gap: 20px;
        padding: 0 16px;
    }
}

/* Left Sidebar */
.legal-sidebar {
    position: sticky;
    top: 84px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}
.sidebar-kicker {
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    color: #64748b;
    text-transform: uppercase;
    display: block;
}
.sidebar-title {
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
    margin: 2px 0 0;
}
.legal-nav-menu {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
@media (max-width: 991px) {
    .legal-nav-menu {
        flex-direction: row;
        overflow-x: auto;
        white-space: nowrap;
        gap: 8px;
        padding-bottom: 6px;
        scrollbar-width: none;
    }
    .legal-nav-menu::-webkit-scrollbar { display: none; }
}
.legal-menu-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    border-radius: 8px;
    font-size: 0.88rem;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    transition: all 0.15s ease;
    border: 1px solid transparent;
}
.legal-menu-item i {
    font-size: 18px;
    color: #64748b;
    flex-shrink: 0;
}
.legal-menu-item:hover {
    background: #f1f5f9;
    color: #0f172a;
}
.legal-menu-item.active {
    background: #0f172a;
    color: #ffffff;
}
.legal-menu-item.active i {
    color: #ffffff;
}
.legal-menu-item.highlight-dpdp {
    background: #fef3c7;
    color: #92400e;
    border-color: #fde68a;
}
.legal-menu-item.highlight-dpdp i {
    color: #b45309;
}
.legal-menu-item.highlight-dpdp.active {
    background: #b45309;
    color: #ffffff;
    border-color: #b45309;
}

/* In-Page Table of Contents */
.legal-toc-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 14px 16px;
}
@media (max-width: 991px) {
    .legal-toc-box { display: none; }
}
.toc-heading {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    font-weight: 800;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 10px;
}
.toc-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.toc-list li a {
    font-size: 0.82rem;
    color: #64748b;
    text-decoration: none;
    line-height: 1.4;
    display: block;
    transition: color 0.15s ease;
}
.toc-list li a:hover {
    color: #0284c7;
    font-weight: 600;
}

/* Sidebar DPO Card */
.sidebar-dpo-card {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px 12px;
}
.sidebar-dpo-card i {
    font-size: 16px;
    color: #0284c7;
    flex-shrink: 0;
}
.sidebar-dpo-card .dpo-label {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    color: #64748b;
    text-transform: uppercase;
    display: block;
    line-height: 1.2;
}
.sidebar-dpo-card .dpo-email {
    font-size: 0.78rem;
    font-weight: 600;
    color: #0f172a;
    text-decoration: none;
    display: block;
    line-height: 1.3;
}
.sidebar-dpo-card .dpo-email:hover {
    color: #0284c7;
    text-decoration: underline;
}
.sidebar-dpo-card .dpo-meta {
    font-size: 0.68rem;
    color: #94a3b8;
    display: block;
    line-height: 1.2;
    margin-top: 2px;
}

/* Main Content Card */
.legal-content-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 44px 48px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03), 0 2px 4px -2px rgba(0,0,0,0.03);
}
@media (max-width: 768px) {
    .legal-content-card {
        padding: 24px 20px;
        border-radius: 10px;
    }
}

/* Compact Document Header */
.doc-header {
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 1px solid #f1f5f9;
}
.doc-badge {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    color: #0284c7;
    background: #e0f2fe;
    padding: 4px 12px;
    border-radius: 4px;
    margin-bottom: 14px;
}
.doc-title {
    font-size: 2.15rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
    margin: 0 0 10px;
    letter-spacing: -0.025em;
}
@media (max-width: 768px) {
    .doc-title {
        font-size: 1.65rem;
    }
}
.doc-lede {
    font-size: 0.96rem;
    color: #475569;
    line-height: 1.6;
    margin: 0 0 16px;
    max-width: 820px;
}
.doc-meta-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    font-size: 0.82rem;
    color: #64748b;
    background: #f8fafc;
    padding: 10px 14px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
}
.doc-meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
}
.doc-meta-item strong {
    color: #0f172a;
}
.doc-meta-sep {
    width: 1px;
    height: 14px;
    background: #cbd5e1;
}
.btn-doc-print {
    margin-left: auto;
    background: none;
    border: none;
    color: #0284c7;
    font-weight: 600;
    font-size: 0.82rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 0;
}
.btn-doc-print:hover { text-decoration: underline; }

/* Document Clauses & Sections */
.doc-section {
    margin-bottom: 36px;
    padding-bottom: 28px;
    border-bottom: 1px solid #f1f5f9;
}
.doc-section:last-of-type {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}
.clause-badge {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    color: #0284c7;
    background: #e0f2fe;
    padding: 2px 7px;
    border-radius: 4px;
    margin-bottom: 8px;
}
.doc-section h2 {
    font-size: 1.35rem;
    font-weight: 800;
    color: #0f172a;
    margin: 2px 0 12px;
    line-height: 1.35;
}
.doc-section p {
    font-size: 0.94rem;
    color: #334155;
    line-height: 1.7;
    margin-bottom: 12px;
}

/* Callouts */
.legal-callout {
    display: flex;
    gap: 14px;
    padding: 16px 18px;
    border-radius: 8px;
    margin: 16px 0;
    font-size: 0.92rem;
    line-height: 1.6;
}
.legal-callout i {
    font-size: 1.5rem;
    flex-shrink: 0;
    margin-top: 2px;
}
.callout-blue {
    background: #f0f9ff;
    border-left: 4px solid #0284c7;
    color: #0c4a6e;
}
.callout-blue i { color: #0284c7; }
.callout-green {
    background: #f0fdf4;
    border-left: 4px solid #16a34a;
    color: #14532d;
}
.callout-green i { color: #16a34a; }
</style>

@endsection
