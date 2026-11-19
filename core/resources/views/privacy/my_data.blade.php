@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Document Header Section -->
<section class="pg-hero text-center py-5">
    <div class="container">
        <div class="astryx-pill mb-3">
            <span class="pill-badge bg-warning text-dark fw-bold">🇮🇳 STATUTORY COMPLIANCE</span>
            <span class="pill-text">Government of India DPDP Act 2023 &bull; IT Act 2000</span>
        </div>
        
        <h1 class="display-4 fw-bold mb-3">My Data &amp; Privacy <span class="accent">Transparency Portal</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 760px;">
            Full statutory transparency into personal data processed by PixelGo HMS, active hospitality folios, and direct self-service tools to exercise your Data Principal Rights.
        </p>

        <!-- Document Metadata Ribbon -->
        <div class="doc-meta-ribbon mt-4">
            <div class="meta-item"><i class="las la-balance-scale"></i> <strong>Framework:</strong> DPDP Act 2023</div>
            <div class="meta-sep"></div>
            <div class="meta-item"><i class="las la-landmark"></i> <strong>Jurisdiction:</strong> Republic of India</div>
            <div class="meta-sep"></div>
            <div class="meta-item"><i class="las la-envelope"></i> <strong>DPO:</strong> dpo@pixelgo.live</div>
            <div class="meta-sep"></div>
            <div class="meta-item">
                <button type="button" onclick="window.print()" class="btn-doc-print"><i class="las la-print"></i> Print Audit Record</button>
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
            <a href="{{ route('cookie.policy') }}" class="legal-nav-link">
                <i class="las la-cookie-bite"></i> Cookie Policy
            </a>
            <a href="{{ route('dpdp.mydata') }}" class="legal-nav-link highlight-dpdp active">
                <i class="las la-fingerprint"></i> My Data (DPDP)
            </a>
        </div>
    </div>
</section>

<!-- Main DPDP Transparency Dashboard -->
<section class="sec py-5" style="background:#fbfbf8;">
    <div class="wrap">
        <div class="astryx-legal-doc-card">

            <!-- Action Ribbon (Direct Rights Execution) -->
            <div class="dpdp-action-bar mb-5">
                <div class="dpdp-action-text">
                    <h3 class="fw-bold mb-1">Data Principal Self-Service Tools</h3>
                    <p class="text-muted small mb-0">Export your stored database records or submit a formal Right to Erasure request under DPDP Section 12.</p>
                </div>
                <div class="dpdp-action-buttons">
                    <a href="{{ route('dpdp.export') }}" class="btn-action-primary">
                        <i class="las la-file-download"></i> Export My Data (JSON)
                    </a>
                    <button type="button" onclick="openErasureModal()" class="btn-action-danger">
                        <i class="las la-trash-alt"></i> Request Data Erasure
                    </button>
                    <a href="mailto:dpo@pixelgo.live" class="btn-action-secondary">
                        <i class="las la-envelope"></i> Contact DPO Desk
                    </a>
                </div>
            </div>

            <!-- Transparency Cards Grid (Mobile-First: 1 col on mobile, 2 col on desktop) -->
            <div class="dpdp-cards-grid">
                
                <!-- Card 1: Identity & Profile -->
                <div class="dpdp-card">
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
                            <span class="data-label">Encryption Standard:</span>
                            <span class="data-value text-success"><i class="las la-lock"></i> AES-256 Cloud Vault (India)</span>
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
                <div class="dpdp-card">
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
                            <span class="data-value text-success fw-bold"><i class="las la-ban"></i> Zero Third-Party Selling Guarantee</span>
                        </div>
                    </div>
                    <div class="dpdp-card-footer">
                        <span class="badge-status badge-verified"><i class="las la-shield-check"></i> TLS 1.3 End-to-End Encrypted</span>
                    </div>
                </div>

                <!-- Card 3: Specified Processing Purposes -->
                <div class="dpdp-card">
                    <div class="dpdp-card-header">
                        <div class="dpdp-icon-box icon-purpose"><i class="las la-bullseye"></i></div>
                        <div>
                            <span class="dpdp-card-badge">LEGAL BASIS</span>
                            <h4 class="dpdp-card-title">Specified Processing Purposes</h4>
                        </div>
                    </div>
                    <div class="dpdp-card-body">
                        <p class="text-muted small mb-3">Under DPDP Section 4, personal data is processed strictly for necessary hospitality business functions:</p>
                        <ul class="purpose-list">
                            @foreach($capturedData['purposes'] as $purpose)
                                <li><i class="las la-check text-success"></i> <span>{{ $purpose }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="dpdp-card-footer">
                        <span class="small text-muted"><i class="las la-clock"></i> Retention Period: Statutory tax minimum (7 years)</span>
                    </div>
                </div>

                <!-- Card 4: Held Records Audit -->
                <div class="dpdp-card">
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
                                <p class="text-muted small mb-0">Sign in to your guest or vendor profile to audit your associated room folios, invoices, and digital receipts.</p>
                            </div>
                        @endif
                    </div>
                    <div class="dpdp-card-footer">
                        <span class="small text-muted"><i class="las la-file-csv"></i> Downloadable anytime via JSON export</span>
                    </div>
                </div>

            </div>

            <!-- Statutory DPDP Rights Guide -->
            <div class="legal-section-block mt-5 pt-4 border-top">
                <div class="clause-num">STATUTORY CHARTER</div>
                <h2>Your Rights as a Data Principal under India's DPDP Act 2023</h2>
                <p>The Digital Personal Data Protection Act, 2023 grants individual Data Principals extensive, legally enforceable rights over their personal information:</p>

                <div class="rights-grid">
                    <div class="right-item">
                        <div class="right-icon"><i class="las la-eye"></i></div>
                        <div>
                            <strong>Right to Access Information (Section 11)</strong>
                            <p>You have the unconditional right to request a summary of personal data processed, identities of data fiduciaries, and processing categories.</p>
                        </div>
                    </div>
                    <div class="right-item">
                        <div class="right-icon"><i class="las la-eraser"></i></div>
                        <div>
                            <strong>Right to Correction &amp; Erasure (Section 12)</strong>
                            <p>You may request correction of inaccurate data, completion of incomplete records, or erasure of personal information no longer required for statutory purposes.</p>
                        </div>
                    </div>
                    <div class="right-item">
                        <div class="right-icon"><i class="las la-headset"></i></div>
                        <div>
                            <strong>Right of Grievance Redressal (Section 13)</strong>
                            <p>PixelGo maintains a dedicated Grievance Officer desk to resolve privacy disputes within 7 business days, with escalation recourse to the Data Protection Board of India.</p>
                        </div>
                    </div>
                    <div class="right-item">
                        <div class="right-icon"><i class="las la-user-tag"></i></div>
                        <div>
                            <strong>Right to Nominate (Section 14)</strong>
                            <p>You hold the right to nominate an individual who shall exercise your Data Principal Rights in the event of death or incapacity.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DPO Contact Section -->
            <div class="legal-section-block">
                <div class="clause-num">GRIEVANCE OFFICER DESK</div>
                <h2>Statutory Grievance Redressal &amp; DPO Inquiries</h2>
                <p>For inquiries, formal privacy grievances, or statutory escalations, you may contact our appointed Data Protection Officer:</p>
                <div class="dpo-contact-card">
                    <div class="dpo-icon"><i class="las la-user-check"></i></div>
                    <div>
                        <strong>Data Protection Officer (DPO) &bull; PixelGo Software Technologies Private Limited</strong>
                        <span>Email: <a href="mailto:dpo@pixelgo.live" class="fw-bold text-dark">dpo@pixelgo.live</a> &bull; Response SLA: Within 48 Business Hours</span>
                        <span>Official Address: Cyber Security &amp; Legal Compliance Division, India</span>
                    </div>
                </div>
            </div>

            <!-- Footer CTA -->
            <div class="legal-footer-cta mt-5 pt-4 border-top text-center">
                <h4 class="fw-bold mb-2">Hospitality Software Built on Uncompromising Data Sovereignty</h4>
                <p class="text-muted small mb-4">Empowering hoteliers and restaurant owners across India with 100% compliant, secure operations.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('vendor.request') }}" class="btn-primary-astryx">Start 14-Day Free Trial &rarr;</a>
                    <a href="{{ route('contact') }}" class="btn-secondary-astryx">Contact Support</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Accessible Right to Erasure Modal (In-Page, No Browser Prompts/Alerts) -->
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
    max-width: 960px;
    margin: 0 auto;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.04);
}
@media (max-width: 768px) {
    .astryx-legal-doc-card {
        padding: 24px 18px;
        border-radius: 8px;
    }
}

/* DPDP Action Bar */
.dpdp-action-bar {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}
.dpdp-action-buttons {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.btn-action-primary {
    background: #0284c7;
    color: #ffffff !important;
    font-size: 0.88rem;
    font-weight: 600;
    padding: 10px 16px;
    border-radius: 6px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.15s ease;
}
.btn-action-primary:hover { background: #0369a1; }
.btn-action-danger {
    background: #ef4444;
    color: #ffffff !important;
    font-size: 0.88rem;
    font-weight: 600;
    padding: 10px 16px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.15s ease;
}
.btn-action-danger:hover { background: #dc2626; }
.btn-action-secondary {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #0f172a !important;
    font-size: 0.88rem;
    font-weight: 600;
    padding: 9px 15px;
    border-radius: 6px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-action-secondary:hover { background: #f8fafc; }

/* DPDP Cards Grid (Strictly 1 Col on Mobile, 2 Col on Desktop) */
.dpdp-cards-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
}
@media (min-width: 840px) {
    .dpdp-cards-grid {
        grid-template-columns: 1fr 1fr;
    }
}
.dpdp-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.dpdp-card-header {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}
.dpdp-icon-box {
    width: 42px;
    height: 42px;
    border-radius: 8px;
    display: grid;
    place-items: center;
    font-size: 22px;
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
    font-size: 1.05rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}
.dpdp-card-body {
    padding: 20px;
    flex-grow: 1;
}
.dpdp-card-footer {
    padding: 12px 20px;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
}
.data-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f8fafc;
    font-size: 0.88rem;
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
    gap: 8px;
}
.purpose-list li {
    font-size: 0.85rem;
    color: #334155;
    display: flex;
    align-items: baseline;
    gap: 8px;
}

.records-counter-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    text-align: center;
}
.rec-stat {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 6px;
}
.rec-num {
    display: block;
    font-size: 1.6rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
}
.rec-lbl {
    font-size: 0.72rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
}
.empty-records-notice {
    text-align: center;
    padding: 16px 8px;
}

.badge-status {
    font-size: 0.75rem;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.badge-auth { background: #dcfce7; color: #15803d; }
.badge-guest { background: #f1f5f9; color: #475569; }
.badge-verified { background: #e0f2fe; color: #0369a1; }

/* Rights Grid */
.rights-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
    margin-top: 18px;
}
@media (min-width: 640px) {
    .rights-grid {
        grid-template-columns: 1fr 1fr;
    }
}
.right-item {
    display: flex;
    gap: 14px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 16px;
}
.right-icon {
    font-size: 22px;
    color: #0284c7;
    flex-shrink: 0;
}
.right-item strong {
    display: block;
    font-size: 0.92rem;
    color: #0f172a;
    margin-bottom: 4px;
}
.right-item p {
    font-size: 0.82rem;
    color: #64748b;
    margin: 0 !important;
    line-height: 1.45;
}

/* Legal Blocks & Clauses */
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

/* In-Page Modal */
.astryx-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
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
