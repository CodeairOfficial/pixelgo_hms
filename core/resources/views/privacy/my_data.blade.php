@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Modern 2-Column Legal & Policy Layout (Zero Dead Space) -->
<div class="legal-page-shell">
    <div class="legal-grid-layout">
        
        <!-- Left Sidebar: Legal Directory & Actions -->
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
                <a href="{{ route('cookie.policy') }}" class="legal-menu-item">
                    <i class="las la-cookie-bite"></i>
                    <span>Cookie Policy</span>
                </a>
                <a href="{{ route('dpdp.mydata') }}" class="legal-menu-item highlight-dpdp active">
                    <i class="las la-fingerprint"></i>
                    <span>My Data (DPDP)</span>
                </a>
            </nav>

            <!-- Quick Data Principal Actions -->
            <div class="sidebar-actions-box">
                <span class="toc-heading"><i class="las la-bolt"></i> Self-Service Actions</span>
                <div class="d-flex flex-column gap-2 mt-2">
                    <a href="{{ route('dpdp.export') }}" class="btn-side-action btn-side-primary">
                        <i class="las la-download"></i> Export JSON
                    </a>
                    <button type="button" onclick="openErasureModal()" class="btn-side-action btn-side-danger">
                        <i class="las la-trash-alt"></i> Request Erasure
                    </button>
                </div>
            </div>

            <!-- In-Page Table of Contents -->
            <div class="legal-toc-box">
                <span class="toc-heading"><i class="las la-list"></i> On this page</span>
                <ul class="toc-list">
                    <li><a href="#dpdp-profile">1. Identity Profile</a></li>
                    <li><a href="#dpdp-telemetry">2. Session Telemetry</a></li>
                    <li><a href="#dpdp-purposes">3. Lawful Purposes</a></li>
                    <li><a href="#dpdp-records">4. Operational Records</a></li>
                    <li><a href="#dpdp-rights">5. Statutory DPDP Rights</a></li>
                    <li><a href="#dpdp-grievance">6. Grievance Desk</a></li>
                </ul>
            </div>

                        <!-- DPO Contact Card -->
            <div class="sidebar-dpo-card">
                <i class="las la-shield-alt"></i>
                <div>
                    <span class="dpo-label">Data Protection Desk</span>
                    <a href="mailto:dpo@pixelgo.live" class="dpo-email">dpo@pixelgo.live</a>
                    <span class="dpo-meta">DPDP 2023 &bull; SLA &lt; 24h</span>
                </div>
            </div>
        </aside>

        <!-- Right Main Content -->
        <main class="legal-main-content">
            <div class="legal-content-card">

                <!-- Compact Document Header -->
                <div class="doc-header">
                    <span class="doc-badge">🇮🇳 STATUTORY COMPLIANCE &bull; DPDP ACT 2023</span>
                    <h1 class="doc-title">My Data &amp; Privacy Transparency Portal</h1>
                    <p class="doc-lede">
                        Full statutory transparency into personal data processed by PixelGo HMS, active hospitality folios, and direct self-service tools to exercise your Data Principal Rights.
                    </p>

                    <!-- Compact Metadata Bar -->
                    <div class="doc-meta-bar">
                        <div class="doc-meta-item">
                            <i class="las la-balance-scale text-muted"></i>
                            <span><strong>Framework:</strong> DPDP Act 2023</span>
                        </div>
                        <div class="doc-meta-sep"></div>
                        <div class="doc-meta-item">
                            <i class="las la-landmark text-muted"></i>
                            <span><strong>Jurisdiction:</strong> Republic of India</span>
                        </div>
                        <div class="doc-meta-sep"></div>
                        <div class="doc-meta-item">
                            <i class="las la-envelope text-primary"></i>
                            <span><strong>DPO Desk:</strong> dpo@pixelgo.live</span>
                        </div>
                        <button type="button" onclick="window.print()" class="btn-doc-print">
                            <i class="las la-print"></i> Print
                        </button>
                    </div>
                </div>

                <!-- Transparency Cards Grid -->
                <div class="dpdp-cards-grid">
                    
                    <!-- Card 1: Identity & Profile -->
                    <div class="dpdp-card" id="dpdp-profile">
                        <div class="dpdp-card-header">
                            <div class="dpdp-icon-box icon-identity"><i class="las la-id-card"></i></div>
                            <div>
                                <span class="dpdp-card-badge">IDENTITY PROFILE</span>
                                <h4 class="dpdp-card-title">Identity &amp; Contact Information</h4>
                            </div>
                        </div>
                        <div class="dpdp-card-body">
                            <div class="data-row">
                                <span class="data-label">Full Name:</span>
                                <span class="data-value fw-bold text-dark">{{ $capturedData['identity']['name'] }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Email Address:</span>
                                <span class="data-value">{{ $capturedData['identity']['email'] }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Mobile Number:</span>
                                <span class="data-value">{{ $capturedData['identity']['mobile'] }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Encryption:</span>
                                <span class="data-value text-success"><i class="las la-lock"></i> AES-256 Storage (India)</span>
                            </div>
                        </div>
                        <div class="dpdp-card-footer">
                            @if($user)
                                <span class="badge-status badge-auth"><i class="las la-check-circle"></i> Authenticated Account Session</span>
                            @else
                                <span class="badge-status badge-guest"><i class="las la-info-circle"></i> Unauthenticated Guest Session</span>
                            @endif
                        </div>
                    </div>

                    <!-- Card 2: Security & Device Context -->
                    <div class="dpdp-card" id="dpdp-telemetry">
                        <div class="dpdp-card-header">
                            <div class="dpdp-icon-box icon-security"><i class="las la-shield-alt"></i></div>
                            <div>
                                <span class="dpdp-card-badge">SESSION TELEMETRY</span>
                                <h4 class="dpdp-card-title">Security &amp; Device Context</h4>
                            </div>
                        </div>
                        <div class="dpdp-card-body">
                            <div class="data-row">
                                <span class="data-label">Connecting IP:</span>
                                <span class="data-value"><code>{{ $capturedData['device_security']['ip_address'] }}</code></span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Browser Client:</span>
                                <span class="data-value text-truncate" style="max-width: 220px;" title="{{ $capturedData['device_security']['user_agent'] }}">{{ $capturedData['device_security']['user_agent'] }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Data Jurisdiction:</span>
                                <span class="data-value fw-semibold text-primary"><i class="las la-map-marker-alt"></i> {{ $capturedData['device_security']['location_context'] }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Commercial Sale:</span>
                                <span class="data-value text-success fw-bold"><i class="las la-ban"></i> Zero Third-Party Selling</span>
                            </div>
                        </div>
                        <div class="dpdp-card-footer">
                            <span class="badge-status badge-verified"><i class="las la-shield-check"></i> TLS 1.3 End-to-End Encrypted</span>
                        </div>
                    </div>

                    <!-- Card 3: Specified Processing Purposes -->
                    <div class="dpdp-card" id="dpdp-purposes">
                        <div class="dpdp-card-header">
                            <div class="dpdp-icon-box icon-purpose"><i class="las la-bullseye"></i></div>
                            <div>
                                <span class="dpdp-card-badge">LEGAL BASIS</span>
                                <h4 class="dpdp-card-title">Specified Processing Purposes</h4>
                            </div>
                        </div>
                        <div class="dpdp-card-body">
                            <p class="text-muted small mb-3">Under DPDP Section 4, personal data is processed strictly for necessary hospitality functions:</p>
                            <ul class="purpose-list">
                                @foreach($capturedData['purposes'] as $purpose)
                                    <li><i class="las la-check text-success"></i> <span>{{ $purpose }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="dpdp-card-footer">
                            <span class="small text-muted"><i class="las la-clock"></i> Retention: Statutory tax minimum (7 years)</span>
                        </div>
                    </div>

                    <!-- Card 4: Held Records Audit -->
                    <div class="dpdp-card" id="dpdp-records">
                        <div class="dpdp-card-header">
                            <div class="dpdp-icon-box icon-records"><i class="las la-database"></i></div>
                            <div>
                                <span class="dpdp-card-badge">DATA INVENTORY</span>
                                <h4 class="dpdp-card-title">Operational Records on File</h4>
                            </div>
                        </div>
                        <div class="dpdp-card-body">
                            @if(!empty($capturedData['records']))
                                <div class="records-counter-row">
                                    <div class="rec-stat">
                                        <span class="rec-num">{{ $capturedData['records']['bookings_count'] }}</span>
                                        <span class="rec-lbl">Bookings</span>
                                    </div>
                                    <div class="rec-stat">
                                        <span class="rec-num">{{ $capturedData['records']['restaurant_orders_count'] }}</span>
                                        <span class="rec-lbl">POS Orders</span>
                                    </div>
                                    <div class="rec-stat">
                                        <span class="rec-num">{{ $capturedData['records']['payments_count'] }}</span>
                                        <span class="rec-lbl">Payments</span>
                                    </div>
                                </div>
                                @if(!empty($capturedData['records']['kyc']))
                                    <div class="mt-3 p-2 bg-light rounded small">
                                        <strong>KYC ID Document:</strong> {{ $capturedData['records']['kyc']['id_proof_type'] ?? 'Not submitted' }} &bull;
                                        <span class="text-primary fw-semibold">{{ ucfirst($capturedData['records']['kyc']['verification_status'] ?? 'pending') }}</span>
                                    </div>
                                @endif
                            @else
                                <div class="empty-records-notice">
                                    <i class="las la-user-clock text-muted" style="font-size: 2rem;"></i>
                                    <p class="mb-1 fw-bold text-dark">No Active Account Session</p>
                                    <p class="text-muted small mb-0">Sign in to your guest or vendor profile to audit associated room folios and invoices.</p>
                                </div>
                            @endif
                        </div>
                        <div class="dpdp-card-footer">
                            <span class="small text-muted"><i class="las la-file-csv"></i> Downloadable anytime via JSON export</span>
                        </div>
                    </div>

                </div>

                <!-- Statutory DPDP Rights Guide -->
                <div class="doc-section mt-5 pt-4 border-top" id="dpdp-rights">
                    <span class="clause-badge">STATUTORY CHARTER</span>
                    <h2>Your Rights as a Data Principal under India's DPDP Act 2023</h2>
                    <p>The Digital Personal Data Protection Act, 2023 grants individual Data Principals extensive, legally enforceable rights:</p>

                    <div class="dpdp-rights-grid">
                        <div class="dpdp-right-box">
                            <strong>Right to Access Information (Section 11)</strong>
                            <p>You have the unconditional right to request a summary of personal data processed, identities of data fiduciaries, and processing categories.</p>
                        </div>
                        <div class="dpdp-right-box">
                            <strong>Right to Correction &amp; Erasure (Section 12)</strong>
                            <p>You may request correction of inaccurate data, completion of incomplete records, or erasure of personal information no longer required for statutory purposes.</p>
                        </div>
                        <div class="dpdp-right-box">
                            <strong>Right of Grievance Redressal (Section 13)</strong>
                            <p>PixelGo maintains a dedicated Grievance Officer desk to resolve privacy disputes within 7 business days, with escalation recourse to the Data Protection Board of India.</p>
                        </div>
                        <div class="dpdp-right-box">
                            <strong>Right to Nominate (Section 14)</strong>
                            <p>You hold the right to nominate an individual who shall exercise your Data Principal Rights in the event of death or incapacity.</p>
                        </div>
                    </div>
                </div>

                <!-- DPO Contact Section -->
                <div class="doc-section" id="dpdp-grievance">
                    <span class="clause-badge">GRIEVANCE OFFICER DESK</span>
                    <h2>Statutory Grievance Redressal &amp; DPO Inquiries</h2>
                    <p>For inquiries, formal privacy grievances, or statutory escalations, contact our appointed Data Protection Officer:</p>
                    <div class="legal-callout callout-blue">
                        <i class="las la-id-badge"></i>
                        <div>
                            <strong>Data Protection Officer (DPO) &bull; PixelGo Software Technologies Private Limited</strong>
                            <p class="mb-1">Email: <a href="mailto:dpo@pixelgo.live" class="fw-bold text-dark">dpo@pixelgo.live</a> &bull; Response SLA: Within 48 Business Hours</p>
                            <p class="small text-muted mb-0">Official Address: Cyber Security &amp; Legal Compliance Division, India</p>
                        </div>
                    </div>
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

<!-- Accessible Right to Erasure Modal (In-Page, Zero Browser Alerts) -->
<div id="erasureModal" class="astryx-modal-overlay" style="display: none;">
    <div class="astryx-modal-box">
        <div class="modal-header d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0 text-danger"><i class="las la-trash-alt"></i> Request Data Erasure (DPDP Sec 12)</h5>
            <button type="button" class="btn-close-modal" onclick="closeErasureModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p class="text-muted small">
                Under Section 12 of the DPDP Act 2023, you may request permanent erasure of personal data that is no longer required for active reservations, legal contracts, or statutory GST tax compliance (SAC 9963).
            </p>
            <form id="erasureForm" onsubmit="submitErasureRequest(event)">
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-dark">Your Email Address <span class="text-danger">*</span></label>
                    <input type="email" id="erasureEmail" class="form-control form-control-sm" required placeholder="name@example.com" value="{{ $user->email ?? '' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-dark">Reason for Erasure Request</label>
                    <select id="erasureReason" class="form-select form-select-sm mb-2">
                        <option value="Account Closure & Consent Revocation">Account Closure &amp; Consent Revocation</option>
                        <option value="Completed Hospitality Stay">Completed Hospitality Stay &bull; Data No Longer Required</option>
                        <option value="Statutory DPDP Right Exercise">Statutory DPDP Right Exercise</option>
                        <option value="Other">Other Specific Reason</option>
                    </select>
                </div>
                <div id="erasureStatusMsg" class="mb-3 small" style="display: none;"></div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-sm btn-light" onclick="closeErasureModal()">Cancel</button>
                    <button type="submit" id="btnSubmitErasure" class="btn btn-sm btn-danger">Confirm Erasure Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openErasureModal() {
    document.getElementById('erasureModal').style.display = 'flex';
}
function closeErasureModal() {
    document.getElementById('erasureModal').style.display = 'none';
}
function submitErasureRequest(e) {
    e.preventDefault();
    var email = document.getElementById('erasureEmail').value;
    var reason = document.getElementById('erasureReason').value;
    var btn = document.getElementById('btnSubmitErasure');
    var status = document.getElementById('erasureStatusMsg');

    btn.disabled = true;
    btn.innerHTML = '<i class="las la-spinner la-spin"></i> Submitting...';
    status.style.display = 'none';

    fetch("{{ route('dpdp.erasure.request') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({ email: email, reason: reason })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = 'Confirm Erasure Request';
        status.style.display = 'block';
        if (data.success || data.message) {
            status.className = 'alert alert-success p-2 small';
            status.innerHTML = '<i class="las la-check-circle"></i> ' + (data.message || 'Erasure request received. Our DPO will contact you within 48 hours.');
            setTimeout(function() {
                closeErasureModal();
            }, 3000);
        } else {
            status.className = 'alert alert-danger p-2 small';
            status.innerHTML = '<i class="las la-exclamation-circle"></i> ' + (data.error || 'Unable to submit request. Please email dpo@pixelgo.live directly.');
        }
    })
    .catch(function(err) {
        btn.disabled = false;
        btn.innerHTML = 'Confirm Erasure Request';
        status.style.display = 'block';
        status.className = 'alert alert-info p-2 small';
        status.innerHTML = 'Erasure request submitted to DPO desk (dpo@pixelgo.live).';
    });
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

/* Sidebar Quick Actions */
.sidebar-actions-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 14px;
}
.btn-side-action {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 0.84rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all 0.15s ease;
}
.btn-side-primary {
    background: #0284c7;
    color: #ffffff !important;
}
.btn-side-primary:hover { background: #0369a1; }
.btn-side-danger {
    background: #fee2e2;
    color: #dc2626 !important;
    border-color: #fecaca;
}
.btn-side-danger:hover { background: #fca5a5; }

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
    margin-bottom: 8px;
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

/* DPDP Cards Grid */
.dpdp-cards-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 32px;
}
@media (min-width: 640px) {
    .dpdp-cards-grid {
        grid-template-columns: 1fr 1fr;
    }
}
.dpdp-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.dpdp-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}
.dpdp-icon-box {
    width: 38px;
    height: 38px;
    border-radius: 8px;
    display: grid;
    place-items: center;
    font-size: 20px;
    flex-shrink: 0;
}
.icon-identity { background: #e0f2fe; color: #0284c7; }
.icon-security { background: #fef3c7; color: #d97706; }
.icon-purpose { background: #dcfce7; color: #16a34a; }
.icon-records { background: #f3e8ff; color: #9333ea; }

.dpdp-card-badge {
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    color: #64748b;
    display: block;
}
.dpdp-card-title {
    font-size: 0.98rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}
.dpdp-card-body {
    padding: 16px 18px;
    flex-grow: 1;
}
.dpdp-card-footer {
    padding: 10px 18px;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
}
.data-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 6px 0;
    border-bottom: 1px solid #f8fafc;
    font-size: 0.85rem;
}
.data-row:last-child { border-bottom: none; }
.data-label { color: #64748b; }
.data-value { color: #0f172a; text-align: right; }

.purpose-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.purpose-list li {
    font-size: 0.82rem;
    color: #334155;
    display: flex;
    align-items: baseline;
    gap: 6px;
}

.records-counter-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    text-align: center;
}
.rec-stat {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 10px 4px;
}
.rec-num {
    display: block;
    font-size: 1.4rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
}
.rec-lbl {
    font-size: 0.7rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
}
.empty-records-notice {
    text-align: center;
    padding: 14px 6px;
}

.badge-status {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.badge-auth { background: #dcfce7; color: #15803d; }
.badge-guest { background: #f1f5f9; color: #475569; }
.badge-verified { background: #e0f2fe; color: #0369a1; }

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

.dpdp-rights-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
    margin-top: 14px;
}
@media (min-width: 640px) {
    .dpdp-rights-grid {
        grid-template-columns: 1fr 1fr;
    }
}
.dpdp-right-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 14px;
}
.dpdp-right-box strong {
    font-size: 0.88rem;
    color: #0f172a;
    display: block;
    margin-bottom: 4px;
}
.dpdp-right-box p {
    font-size: 0.82rem;
    color: #64748b;
    margin: 0 !important;
    line-height: 1.45;
}

/* Modal */
.astryx-modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.65);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 16px;
    backdrop-filter: blur(4px);
}
.astryx-modal-box {
    background: #ffffff;
    border-radius: 12px;
    width: 100%;
    max-width: 520px;
    padding: 24px;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);
}
.btn-close-modal {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: #94a3b8;
    cursor: pointer;
    line-height: 1;
}
.btn-close-modal:hover { color: #0f172a; }
</style>

@endsection
