@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Document Header Section -->
<section class="pg-hero text-center py-5">
    <div class="container">
        <div class="astryx-pill mb-3">
            <span class="pill-badge bg-dark text-white">OFFICIAL PRIVACY &amp; TRACKING CODE</span>
            <span class="pill-text">Governed by India's DPDP Act 2023 &amp; IT Act 2000</span>
        </div>
        
        <h1 class="display-4 fw-bold mb-3">Cookie Policy &amp; <span class="accent">Tracking Preferences</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 760px;">
            Full operational transparency on how PixelGo HMS utilizes authenticated session tokens, cashier shift balancing cookies, and performance telemetry across terminals.
        </p>

        <!-- Document Metadata Ribbon -->
        <div class="doc-meta-ribbon mt-4">
            <div class="meta-item"><i class="las la-calendar-check"></i> <strong>Effective:</strong> November 2026</div>
            <div class="meta-sep"></div>
            <div class="meta-item"><i class="las la-landmark"></i> <strong>Jurisdiction:</strong> Republic of India</div>
            <div class="meta-sep"></div>
            <div class="meta-item"><i class="las la-shield-alt"></i> <strong>Security:</strong> DPDP 2023 &bull; Encrypted Tokens</div>
            <div class="meta-sep"></div>
            <div class="meta-item">
                <button type="button" onclick="window.print()" class="btn-doc-print"><i class="las la-print"></i> Print Document</button>
            </div>
        </div>
    </div>
</section>

<!-- Unified Legal Policy Hub Navigation Bar -->
<section class="legal-nav-section">
    <div class="wrap">
        <div class="legal-nav-container">
            <a href="{{ url('policy/privacy-policy') }}" class="legal-nav-link">
                <i class="las la-user-shield"></i> Privacy Policy
            </a>
            <a href="{{ url('policy/terms-of-service') }}" class="legal-nav-link">
                <i class="las la-file-contract"></i> Terms of Service
            </a>
            <a href="{{ url('policy/refund-and-cancellation-policy') }}" class="legal-nav-link">
                <i class="las la-undo-alt"></i> Refund Policy
            </a>
            <a href="{{ url('policy/disclaimer') }}" class="legal-nav-link">
                <i class="las la-exclamation-triangle"></i> Disclaimer
            </a>
            <a href="{{ route('cookie.policy') }}" class="legal-nav-link active">
                <i class="las la-cookie-bite"></i> Cookie Policy
            </a>
            <a href="{{ route('dpdp.mydata') }}" class="legal-nav-link highlight-dpdp">
                <i class="las la-fingerprint"></i> My Data (DPDP)
            </a>
        </div>
    </div>
</section>

<!-- Main Legal Document Reading Body -->
<section class="sec py-5" style="background:#fbfbf8;">
    <div class="wrap">
        <div class="astryx-legal-doc-card">

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 1</div>
                <h2>Definition &amp; Purpose of Web Cookies</h2>
                <p>Cookies and local web storage tokens are small encrypted data strings stored on your device or browser when you access PixelGo HMS. PixelGo HMS uses cookies strictly to maintain authenticated staff sessions, preserve active cashier shift registers, enforce CSRF (Cross-Site Request Forgery) protection, and route multi-tenant database requests with zero latency.</p>
                <div class="callout-box callout-blue">
                    <div class="callout-icon"><i class="las la-shield-alt"></i></div>
                    <div class="callout-content">
                        <strong>Zero Third-Party Advertising Trackers:</strong> PixelGo HMS does not host any third-party behavioral advertising cookies, affiliate trackers, or surveillance pixels. All cookies deployed are functional, security-critical, or operational telemetry tokens.
                    </div>
                </div>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 2</div>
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
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 3</div>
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
                        <span id="cookie-status-msg" class="text-success small fw-semibold"><i class="las la-check-circle"></i> Your preferences are saved in your local browser storage.</span>
                        <button type="button" class="btn btn-sm btn-dark" onclick="resetCookiePreferences()">Reset to Defaults</button>
                    </div>
                </div>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 4</div>
                <h2>Managing Cookies in Your Web Browser</h2>
                <p>Most modern web browsers allow you to manage cookie permissions and clear existing cached tokens through browser settings. For detailed instructions, refer to your browser documentation:</p>
                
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
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 5</div>
                <h2>DPDP Act 2023 Statutory Data Rights</h2>
                <p>In full adherence to India's Digital Personal Data Protection Act 2023, you have the right to view every data item held by PixelGo, export your complete audit footprint in JSON format, or submit a formal Right to Erasure request.</p>
                <div class="callout-box callout-green">
                    <div class="callout-icon"><i class="las la-fingerprint"></i></div>
                    <div class="callout-content">
                        <strong>Exercise Your Data Principal Rights:</strong> Visit our dedicated statutory transparency portal to view real-time captured session telemetry and held records.
                        <div class="mt-2">
                            <a href="{{ route('dpdp.mydata') }}" class="fw-bold text-dark text-decoration-none">Open DPDP My Data Portal &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 6</div>
                <h2>Privacy Team &amp; Inquiries</h2>
                <p>If you have any questions or require assistance regarding our cookie architecture, reach out directly to our Data Protection Officer:</p>
                <div class="dpo-contact-card">
                    <div class="dpo-icon"><i class="las la-envelope-open-text"></i></div>
                    <div>
                        <strong>Data Protection &amp; Privacy Desk</strong>
                        <span>Email: <a href="mailto:privacy@pixelgo.live" class="fw-bold text-dark">privacy@pixelgo.live</a> &bull; Response SLA: Under 24 Business Hours</span>
                        <span>PixelGo Software Technologies Private Limited, India</span>
                    </div>
                </div>
            </div>

            <div class="legal-footer-cta mt-5 pt-4 border-top text-center">
                <h4 class="fw-bold mb-2">Ready to modernize your hotel or restaurant operations?</h4>
                <p class="text-muted small mb-4">Start your 14-day fully featured free trial with zero credit card commitment.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('vendor.request') }}" class="btn-primary-astryx">Start 14-Day Free Trial &rarr;</a>
                    <a href="{{ route('contact') }}" class="btn-secondary-astryx">Talk to Our Solutions Team</a>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
function saveCookiePref() {
    var telemetry = document.getElementById('pref-telemetry').checked;
    var ui = document.getElementById('pref-ui').checked;
    localStorage.setItem('pixelgo_pref_telemetry', telemetry ? '1' : '0');
    localStorage.setItem('pixelgo_pref_ui', ui ? '1' : '0');
    var msg = document.getElementById('cookie-status-msg');
    msg.innerHTML = '<i class="las la-check-circle"></i> Preferences updated successfully!';
    setTimeout(function() {
        msg.innerHTML = '<i class="las la-check-circle"></i> Your preferences are saved in your local browser storage.';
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
/* Astryx Legal Document System Tokens */
.astryx-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    border-radius: 999px;
    padding: 4px 14px;
    font-size: 0.8rem;
    font-weight: 600;
}
.pill-badge {
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 0.68rem;
    letter-spacing: 0.05em;
    font-weight: 700;
}
.pill-text { color: #334155; }
.accent { color: #ff8204; }

/* Metadata Ribbon */
.doc-meta-ribbon {
    display: inline-flex;
    align-items: center;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 18px;
    gap: 16px;
    font-size: 0.85rem;
    color: #475569;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    flex-wrap: wrap;
    justify-content: center;
}
.meta-sep {
    width: 1px;
    height: 16px;
    background: #cbd5e1;
}
.btn-doc-print {
    background: none;
    border: none;
    color: #0284c7;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0;
}
.btn-doc-print:hover { text-decoration: underline; }

/* Legal Nav Switcher */
.legal-nav-section {
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
    position: sticky;
    top: 60px;
    z-index: 40;
    box-shadow: 0 2px 4px rgba(0,0,0,0.03);
}
.legal-nav-container {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 0;
    overflow-x: auto;
    white-space: nowrap;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}
.legal-nav-container::-webkit-scrollbar { display: none; }
.legal-nav-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 0.86rem;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    transition: all 0.15s ease;
    border: 1px solid transparent;
}
.legal-nav-link:hover {
    background: #f1f5f9;
    color: #0f172a;
}
.legal-nav-link.active {
    background: #0f172a;
    color: #ffffff;
}
.legal-nav-link.highlight-dpdp {
    background: #fef3c7;
    color: #92400e;
    border-color: #fde68a;
}
.legal-nav-link.highlight-dpdp.active {
    background: #b45309;
    color: #ffffff;
    border-color: #b45309;
}

/* Document Reading Card */
.astryx-legal-doc-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 44px 48px;
    max-width: 920px;
    margin: 0 auto;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.04);
}
@media (max-width: 768px) {
    .astryx-legal-doc-card {
        padding: 24px 18px;
        border-radius: 8px;
    }
}
.legal-section-block {
    margin-bottom: 40px;
    padding-bottom: 32px;
    border-bottom: 1px solid #f1f5f9;
}
.legal-section-block:last-of-type {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}
.clause-num {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    color: #0284c7;
    background: #e0f2fe;
    padding: 2px 8px;
    border-radius: 4px;
    margin-bottom: 8px;
}
.legal-section-block h2 {
    font-size: 1.45rem;
    font-weight: 800;
    color: #0f172a;
    margin: 4px 0 14px 0;
    line-height: 1.35;
}
.legal-section-block p {
    font-size: 0.95rem;
    color: #334155;
    line-height: 1.7;
    margin-bottom: 14px;
}

/* Callout Boxes */
.callout-box {
    display: flex;
    gap: 14px;
    padding: 16px 20px;
    border-radius: 8px;
    margin: 18px 0;
    font-size: 0.92rem;
    line-height: 1.6;
}
.callout-blue {
    background: #f0f9ff;
    border-left: 4px solid #0284c7;
    color: #0c4a6e;
}
.callout-green {
    background: #f0fdf4;
    border-left: 4px solid #16a34a;
    color: #14532d;
}
.callout-icon {
    font-size: 1.4rem;
    flex-shrink: 0;
    margin-top: 2px;
}

/* Cookie Tiers Grid (Mobile-First: 1 col on mobile, 2 col on desktop) */
.cookie-tiers-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin: 20px 0;
}
@media (min-width: 768px) {
    .cookie-tiers-grid {
        grid-template-columns: 1fr 1fr;
    }
}
.cookie-tier-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    display: flex;
    flex-direction: column;
}
.tier-badge {
    font-size: 0.68rem;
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
    font-size: 1.05rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
}
.tier-desc {
    font-size: 0.88rem;
    color: #475569;
    line-height: 1.5;
    margin-bottom: 14px;
    flex-grow: 1;
}
.token-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 10px 12px;
}
.token-item {
    font-size: 0.78rem;
    color: #334155;
    line-height: 1.4;
}
.token-item code {
    background: #f1f5f9;
    padding: 2px 5px;
    border-radius: 3px;
    color: #0f172a;
    font-weight: 700;
    font-size: 0.82rem;
}

/* Cookie Controls Box */
.cookie-controls-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 22px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
}
.control-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 8px 0;
}
.control-info strong {
    display: block;
    font-size: 0.95rem;
    color: #0f172a;
    margin-bottom: 2px;
}
.control-info p {
    font-size: 0.85rem;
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
    font-size: 0.78rem;
    font-weight: 700;
    color: #15803d;
    background: #dcfce7;
    padding: 4px 10px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
}

/* Astryx Toggle Switch */
.astryx-switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
}
.astryx-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.astryx-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #cbd5e1;
    transition: .25s;
    border-radius: 24px;
}
.astryx-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .25s;
    border-radius: 50%;
}
.astryx-switch input:checked + .astryx-slider {
    background-color: #0284c7;
}
.astryx-switch input:checked + .astryx-slider:before {
    transform: translateX(20px);
}

/* Browser Links Grid */
.browser-links-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
    margin-top: 14px;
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
    padding: 12px 14px;
}
.browser-item i {
    font-size: 24px;
    color: #0f172a;
    flex-shrink: 0;
}
.browser-item strong {
    display: block;
    font-size: 0.88rem;
    color: #0f172a;
}
.browser-item span {
    display: block;
    font-size: 0.75rem;
    color: #64748b;
}

/* DPO Card */
.dpo-contact-card {
    display: flex;
    align-items: center;
    gap: 16px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 18px;
}
.dpo-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #0284c7;
    color: #ffffff;
    display: grid;
    place-items: center;
    font-size: 24px;
    flex-shrink: 0;
}
.dpo-contact-card strong { display: block; font-size: 0.98rem; color: #0f172a; }
.dpo-contact-card span { display: block; font-size: 0.85rem; color: #64748b; line-height: 1.4; }

/* Buttons */
.btn-primary-astryx {
    background: #0f172a;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.15s ease;
    display: inline-flex;
    align-items: center;
}
.btn-primary-astryx:hover { background: #334155; }
.btn-secondary-astryx {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #0f172a !important;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 12px 22px;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.15s ease;
    display: inline-flex;
    align-items: center;
}
.btn-secondary-astryx:hover { background: #f8fafc; }
</style>

@endsection
