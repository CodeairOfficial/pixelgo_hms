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
                <a href="{{ url('policy/refund-and-cancellation-policy') }}" class="legal-menu-item">
                    <i class="las la-undo-alt"></i>
                    <span>Refund Policy</span>
                </a>
                <a href="{{ url('policy/disclaimer') }}" class="legal-menu-item">
                    <i class="las la-exclamation-triangle"></i>
                    <span>Disclaimer</span>
                </a>
                <a href="{{ route('cookie.policy') }}" class="legal-menu-item active">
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
                    <li><a href="#cookie-1">1. Definition &amp; Purpose</a></li>
                    <li><a href="#cookie-2">2. 4 Categories of Cookies</a></li>
                    <li><a href="#cookie-3">3. Interactive Consent Controls</a></li>
                    <li><a href="#cookie-4">4. Browser Cookie Settings</a></li>
                    <li><a href="#cookie-5">5. DPDP Statutory Rights</a></li>
                    <li><a href="#cookie-6">6. Privacy Team &amp; Inquiries</a></li>
                </ul>
            </div>

                        <!-- DPO Contact Card -->
            <div class="sidebar-dpo-card">
                <i class="las la-shield-alt"></i>
                <div>
                    <span class="dpo-label">Data Protection Desk</span>
                    <a href="mailto:privacy@pixelgo.live" class="dpo-email">privacy@pixelgo.live</a>
                    <span class="dpo-meta">DPDP 2023 &bull; SLA &lt; 24h</span>
                </div>
            </div>
        </aside>

        <!-- Right Main Reading Content -->
        <main class="legal-main-content">
            <div class="legal-content-card">

                <!-- Compact Document Header -->
                <div class="doc-header">
                    <span class="doc-badge">OFFICIAL PRIVACY &amp; TRACKING CODE &bull; JURISDICTION: INDIA</span>
                    <h1 class="doc-title">Cookie Policy &amp; Tracking Preferences</h1>
                    <p class="doc-lede">
                        Full operational transparency on how PixelGo HMS utilizes authenticated session tokens, cashier shift balancing cookies, and performance telemetry across terminals.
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
                            <i class="las la-lock text-success"></i>
                            <span><strong>Security:</strong> DPDP 2023 &bull; Encrypted Tokens</span>
                        </div>
                        <button type="button" onclick="window.print()" class="btn-doc-print">
                            <i class="las la-print"></i> Print
                        </button>
                    </div>
                </div>

                <!-- Document Body Clauses -->
                <div class="doc-body">

                    <section class="doc-section" id="cookie-1">
                        <span class="clause-badge">CLAUSE 1</span>
                        <h2>Definition &amp; Purpose of Web Cookies</h2>
                        <p>Cookies and local web storage tokens are small encrypted data strings stored on your device or browser when you access PixelGo HMS. PixelGo HMS uses cookies strictly to maintain authenticated staff sessions, preserve active cashier shift registers, enforce CSRF (Cross-Site Request Forgery) protection, and route multi-tenant database requests with zero latency.</p>
                        <div class="legal-callout callout-blue">
                            <i class="las la-shield-alt"></i>
                            <div>
                                <strong>Zero Third-Party Advertising Trackers Guarantee</strong>
                                <p>PixelGo HMS does not host any third-party behavioral advertising cookies, affiliate trackers, or surveillance pixels. All cookies deployed are functional, security-critical, or operational telemetry tokens.</p>
                            </div>
                        </div>
                    </section>

                    <section class="doc-section" id="cookie-2">
                        <span class="clause-badge">CLAUSE 2</span>
                        <h2>The 4 Categories of Cookies Deployed on PixelGo</h2>
                        <p>We classify all cookies and local browser storage identifiers into four distinct operational tiers:</p>

                        <div class="cookie-tiers-grid">
                            <!-- Tier 1 -->
                            <div class="cookie-tier-card">
                                <div class="tier-badge badge-mandatory">STRICTLY NECESSARY (MANDATORY)</div>
                                <h4 class="tier-title">Core Authentication &amp; Multi-Tenant Routing</h4>
                                <p class="tier-desc">Enables secure login sessions, role-based access control (General Manager, Front Desk, Waiter, Cashier), and active cart persistence. These cannot be disabled.</p>
                                <div class="token-list">
                                    <div class="token-item"><code>pixelgo_session</code> &bull; Preserves active login state &bull; Session expiry</div>
                                    <div class="token-item"><code>XSRF-TOKEN</code> &bull; Cryptographic anti-forgery protection &bull; 2 Hours</div>
                                    <div class="token-item"><code>tenant_id</code> &bull; Multi-property tenant partition routing &bull; Session</div>
                                </div>
                            </div>

                            <!-- Tier 2 -->
                            <div class="cookie-tier-card">
                                <div class="tier-badge badge-security">FINANCIAL SECURITY &amp; SHIFT AUDIT</div>
                                <h4 class="tier-title">Cashier Drawer &amp; Terminal Binding</h4>
                                <p class="tier-desc">Validates active cashier shift drawers, supervisor PIN overrides, and hardware terminal binding to ensure immutable financial audit trails.</p>
                                <div class="token-list">
                                    <div class="token-item"><code>pos_shift_id</code> &bull; Active cash register shift identifier &bull; Shift duration</div>
                                    <div class="token-item"><code>terminal_bind_key</code> &bull; Validates authorized physical POS terminal &bull; 30 Days</div>
                                </div>
                            </div>

                            <!-- Tier 3 -->
                            <div class="cookie-tier-card">
                                <div class="tier-badge badge-perf">PERFORMANCE &amp; TELEMETRY</div>
                                <h4 class="tier-title">Real-Time Dispatch &amp; Latency Audits</h4>
                                <p class="tier-desc">Measures kitchen order ticket (KOT) dispatch latency, websocket synchronization speed, and server load balancing. No personal data is stored.</p>
                                <div class="token-list">
                                    <div class="token-item"><code>kot_latency_ms</code> &bull; Dispatched KOT turnaround benchmark &bull; Session</div>
                                    <div class="token-item"><code>lb_route</code> &bull; Indian cloud datacenter cluster routing &bull; Session</div>
                                </div>
                            </div>

                            <!-- Tier 4 -->
                            <div class="cookie-tier-card">
                                <div class="tier-badge badge-third">THIRD-PARTY INTEGRATION TOKENS</div>
                                <h4 class="tier-title">Payment Gateways &amp; Hardware Printing</h4>
                                <p class="tier-desc">Required when initiating guest folio settlements via Razorpay or Cashfree, or connecting network thermal receipt printers.</p>
                                <div class="token-list">
                                    <div class="token-item"><code>rzp_checkout_state</code> &bull; Razorpay UPI / Card checkout session &bull; 15 Mins</div>
                                    <div class="token-item"><code>escpos_driver_status</code> &bull; Thermal printer hardware handshake &bull; Local Storage</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="doc-section" id="cookie-3">
                        <span class="clause-badge">CLAUSE 3</span>
                        <h2>Interactive Consent &amp; Privacy Preferences</h2>
                        <p>You maintain full control over optional performance telemetry cookies. Strictly necessary authentication and financial audit tokens cannot be toggled off because they are required to operate the property management platform.</p>

                        <div class="cookie-controls-box">
                            <div class="control-row">
                                <div class="control-info">
                                    <strong>Strictly Necessary &amp; Security Cookies</strong>
                                    <p>Mandatory for front desk room rack, POS billing, and staff session authentication.</p>
                                </div>
                                <div class="control-action">
                                    <span class="badge-locked"><i class="las la-lock"></i> Always Active</span>
                                </div>
                            </div>
                            <div class="control-divider"></div>
                            <div class="control-row">
                                <div class="control-info">
                                    <strong>Performance &amp; Real-Time Telemetry</strong>
                                    <p>Helps our engineering team optimize KOT dispatch speed and server latency across Indian networks.</p>
                                </div>
                                <div class="control-action">
                                    <label class="astryx-switch">
                                        <input type="checkbox" id="pref-telemetry" checked onchange="saveCookiePref()">
                                        <span class="astryx-slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="control-divider"></div>
                            <div class="control-row">
                                <div class="control-info">
                                    <strong>Interface &amp; Sound Preferences</strong>
                                    <p>Saves your preferred dark/light UI theme, table layout zoom level, and audio alert settings.</p>
                                </div>
                                <div class="control-action">
                                    <label class="astryx-switch">
                                        <input type="checkbox" id="pref-ui" checked onchange="saveCookiePref()">
                                        <span class="astryx-slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="control-footer mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                                <span id="cookie-status-msg" class="text-success small fw-semibold"><i class="las la-check-circle"></i> Preferences saved in local browser storage.</span>
                                <button type="button" class="btn btn-sm btn-dark" onclick="resetCookiePreferences()">Reset to Defaults</button>
                            </div>
                        </div>
                    </section>

                    <section class="doc-section" id="cookie-4">
                        <span class="clause-badge">CLAUSE 4</span>
                        <h2>Managing Cookies in Your Web Browser</h2>
                        <p>Most modern web browsers allow you to manage cookie permissions and clear existing cached tokens through browser settings:</p>
                        
                        <div class="browser-links-grid">
                            <div class="browser-item">
                                <i class="lab la-chrome"></i>
                                <div>
                                    <strong>Google Chrome</strong>
                                    <span>Settings &rarr; Privacy and security &rarr; Third-party cookies</span>
                                </div>
                            </div>
                            <div class="browser-item">
                                <i class="lab la-safari"></i>
                                <div>
                                    <strong>Apple Safari</strong>
                                    <span>Preferences &rarr; Privacy &rarr; Manage Website Data</span>
                                </div>
                            </div>
                            <div class="browser-item">
                                <i class="lab la-firefox"></i>
                                <div>
                                    <strong>Mozilla Firefox</strong>
                                    <span>Settings &rarr; Privacy &amp; Security &rarr; Enhanced Tracking</span>
                                </div>
                            </div>
                            <div class="browser-item">
                                <i class="lab la-edge"></i>
                                <div>
                                    <strong>Microsoft Edge</strong>
                                    <span>Settings &rarr; Cookies and site permissions &rarr; Manage and delete</span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="doc-section" id="cookie-5">
                        <span class="clause-badge">CLAUSE 5</span>
                        <h2>DPDP Act 2023 Statutory Data Rights</h2>
                        <p>In full adherence to India's Digital Personal Data Protection Act 2023, you have the right to view every data item held by PixelGo, export your complete audit footprint in JSON format, or submit a formal Right to Erasure request.</p>
                        <div class="legal-callout callout-green">
                            <i class="las la-fingerprint"></i>
                            <div>
                                <strong>Exercise Your Data Principal Rights:</strong> Visit our dedicated statutory transparency portal to view real-time captured session telemetry and held records.
                                <div class="mt-2">
                                    <a href="{{ route('dpdp.mydata') }}" class="btn-portal-link">Open DPDP My Data Portal &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="doc-section" id="cookie-6">
                        <span class="clause-badge">CLAUSE 6</span>
                        <h2>Privacy Team &amp; Inquiries</h2>
                        <p>If you have any questions or require assistance regarding our cookie architecture, reach out directly to our Data Protection Officer:</p>
                        <div class="legal-callout callout-blue">
                            <i class="las la-envelope-open-text"></i>
                            <div>
                                <strong>Data Protection &amp; Privacy Desk</strong>
                                <p>Email: <a href="mailto:privacy@pixelgo.live" class="fw-bold text-dark">privacy@pixelgo.live</a> &bull; Response SLA: Under 24 Business Hours</p>
                                <p class="small text-muted mb-0">PixelGo Software Technologies Private Limited, India</p>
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

<script>
function saveCookiePref() {
    var telemetry = document.getElementById('pref-telemetry').checked;
    var ui = document.getElementById('pref-ui').checked;
    localStorage.setItem('pixelgo_pref_telemetry', telemetry ? '1' : '0');
    localStorage.setItem('pixelgo_pref_ui', ui ? '1' : '0');
    var msg = document.getElementById('cookie-status-msg');
    msg.innerHTML = '<i class="las la-check-circle"></i> Preferences updated successfully!';
    setTimeout(function() {
        msg.innerHTML = '<i class="las la-check-circle"></i> Preferences saved in local browser storage.';
    }, 2500);
}

function resetCookiePreferences() {
    document.getElementById('pref-telemetry').checked = true;
    document.getElementById('pref-ui').checked = true;
    localStorage.removeItem('pixelgo_pref_telemetry');
    localStorage.removeItem('pixelgo_pref_ui');
    var msg = document.getElementById('cookie-status-msg');
    msg.innerHTML = '<i class="las la-check-circle"></i> Reset to default preferences.';
}
</script>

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
        padding: 16px 0 60px;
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
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}
@media (max-width: 768px) {
    .legal-content-card {
        padding: 22px 18px;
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
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    color: #0284c7;
    background: #e0f2fe;
    padding: 3px 10px;
    border-radius: 4px;
    margin-bottom: 12px;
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

/* Cookie Tiers Grid */
.cookie-tiers-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 18px;
    margin: 18px 0;
}
@media (min-width: 640px) {
    .cookie-tiers-grid {
        grid-template-columns: 1fr 1fr;
    }
}
.cookie-tier-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 18px;
    display: flex;
    flex-direction: column;
}
.tier-badge {
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    padding: 3px 8px;
    border-radius: 4px;
    display: inline-block;
    align-self: flex-start;
    margin-bottom: 10px;
}
.badge-mandatory { background: #fee2e2; color: #991b1b; }
.badge-security { background: #fef3c7; color: #92400e; }
.badge-perf { background: #e0f2fe; color: #075985; }
.badge-third { background: #f3e8ff; color: #6b21a8; }

.tier-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 6px;
}
.tier-desc {
    font-size: 0.85rem;
    color: #475569;
    line-height: 1.45;
    margin-bottom: 12px;
    flex-grow: 1;
}
.token-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 8px 10px;
}
.token-item {
    font-size: 0.76rem;
    color: #334155;
    line-height: 1.4;
}
.token-item code {
    background: #f1f5f9;
    padding: 2px 4px;
    border-radius: 3px;
    color: #0f172a;
    font-weight: 700;
}

/* Cookie Controls Box */
.cookie-controls-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
}
.control-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding: 6px 0;
}
.control-info strong {
    display: block;
    font-size: 0.92rem;
    color: #0f172a;
    margin-bottom: 2px;
}
.control-info p {
    font-size: 0.82rem;
    color: #64748b;
    margin: 0 !important;
    line-height: 1.4;
}
.control-divider {
    height: 1px;
    background: #f1f5f9;
    margin: 8px 0;
}
.badge-locked {
    font-size: 0.75rem;
    font-weight: 700;
    color: #15803d;
    background: #dcfce7;
    padding: 4px 8px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
}

/* Astryx Switch */
.astryx-switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
}
.astryx-switch input { opacity: 0; width: 0; height: 0; }
.astryx-slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: #cbd5e1;
    transition: .25s;
    border-radius: 24px;
}
.astryx-slider:before {
    position: absolute;
    content: "";
    height: 18px; width: 18px;
    left: 3px; bottom: 3px;
    background-color: white;
    transition: .25s;
    border-radius: 50%;
}
.astryx-switch input:checked + .astryx-slider { background-color: #0284c7; }
.astryx-switch input:checked + .astryx-slider:before { transform: translateX(20px); }

/* Browser Links Grid */
.browser-links-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 10px;
    margin-top: 12px;
}
@media (min-width: 640px) {
    .browser-links-grid {
        grid-template-columns: 1fr 1fr;
    }
}
.browser-item {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px 12px;
}
.browser-item i { font-size: 22px; color: #0f172a; flex-shrink: 0; }
.browser-item strong { display: block; font-size: 0.85rem; color: #0f172a; }
.browser-item span { display: block; font-size: 0.74rem; color: #64748b; }

.btn-portal-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #0f172a;
    color: #ffffff !important;
    font-size: 0.85rem;
    font-weight: 600;
    padding: 9px 15px;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.15s ease;
}
.btn-portal-link:hover { background: #334155; }
</style>

@endsection
