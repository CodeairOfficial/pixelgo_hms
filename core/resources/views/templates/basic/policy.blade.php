@extends('templates.basic.layouts.frontend')
@section('content')

@php
    $currentSlug = $slug ?? ($policy->slug ?? request()->segment(2) ?? 'privacy-policy');
@endphp

<!-- Document Header Section -->
<section class="pg-hero text-center py-5">
    <div class="container">
        <div class="astryx-pill mb-3">
            <span class="pill-badge bg-dark text-white">OFFICIAL LEGAL REPOSITORY</span>
            <span class="pill-text">Governed by the Laws of the Republic of India</span>
        </div>
        
        @if(in_array($currentSlug, ['terms-and-conditions', 'terms-of-service']))
            <h1 class="display-4 fw-bold mb-3">Terms &amp; Conditions <span class="accent">of Service</span></h1>
            <p class="lead text-muted mx-auto" style="max-width: 760px;">
                Master Software-as-a-Service (SaaS) agreement governing vendor subscriptions, multi-outlet platform access, cashier shift integrity, and SLA commitments.
            </p>
        @elseif(in_array($currentSlug, ['refund-policy', 'refund-and-cancellation-policy']))
            <h1 class="display-4 fw-bold mb-3">Refund &amp; Cancellation <span class="accent">Policy</span></h1>
            <p class="lead text-muted mx-auto" style="max-width: 760px;">
                Transparent 14-day free trial terms, monthly and annual subscription refund rules, and seasonal off-season pause policies.
            </p>
        @elseif($currentSlug === 'disclaimer')
            <h1 class="display-4 fw-bold mb-3">Platform <span class="accent">Disclaimer</span></h1>
            <p class="lead text-muted mx-auto" style="max-width: 760px;">
                Operational notices, third-party API dependencies, hardware compatibility guidelines, and platform liability limitations.
            </p>
        @else
            <h1 class="display-4 fw-bold mb-3">Privacy Policy &amp; <span class="accent">Data Protection</span></h1>
            <p class="lead text-muted mx-auto" style="max-width: 760px;">
                Comprehensive statutory privacy framework adhering strictly to India's Digital Personal Data Protection (DPDP) Act 2023 and IT Act 2000.
            </p>
        @endif

        <!-- Document Metadata Ribbon -->
        <div class="doc-meta-ribbon mt-4">
            <div class="meta-item"><i class="las la-calendar-check"></i> <strong>Effective:</strong> November 2026</div>
            <div class="meta-sep"></div>
            <div class="meta-item"><i class="las la-landmark"></i> <strong>Jurisdiction:</strong> Republic of India</div>
            <div class="meta-sep"></div>
            <div class="meta-item"><i class="las la-shield-alt"></i> <strong>Security:</strong> DPDP 2023 &bull; AES-256</div>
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
            <a href="{{ url('policy/privacy-policy') }}" class="legal-nav-link {{ in_array($currentSlug, ['privacy-policy']) ? 'active' : '' }}">
                <i class="las la-user-shield"></i> Privacy Policy
            </a>
            <a href="{{ url('policy/terms-of-service') }}" class="legal-nav-link {{ in_array($currentSlug, ['terms-and-conditions', 'terms-of-service']) ? 'active' : '' }}">
                <i class="las la-file-contract"></i> Terms of Service
            </a>
            <a href="{{ url('policy/refund-and-cancellation-policy') }}" class="legal-nav-link {{ in_array($currentSlug, ['refund-policy', 'refund-and-cancellation-policy']) ? 'active' : '' }}">
                <i class="las la-undo-alt"></i> Refund Policy
            </a>
            <a href="{{ url('policy/disclaimer') }}" class="legal-nav-link {{ $currentSlug === 'disclaimer' ? 'active' : '' }}">
                <i class="las la-exclamation-triangle"></i> Disclaimer
            </a>
            <a href="{{ route('cookie.policy') }}" class="legal-nav-link">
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

        @if(in_array($currentSlug, ['terms-and-conditions', 'terms-of-service']))
            <!-- ================= TERMS OF SERVICE ================= -->
            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 1</div>
                <h2>Acceptance of Master SaaS Terms &amp; Scope</h2>
                <p>By registering a vendor workspace, activating a property subscription, or accessing the PixelGo HMS software, property owners ("Vendors"), hotel general managers, restaurant operators, banquet organizers, staff members, and authorized system users agree to be legally bound by these Terms of Service. PixelGo HMS provides cloud-native Software-as-a-Service (SaaS) tools for hotel front-desk room management, restaurant point-of-sale (POS), kitchen order ticketing (KOT), bar liquor inventory auditing, banquet hall event orders (BEO), and automated GST billing.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 2</div>
                <h2>Vendor Account Responsibilities &amp; Staff PIN Security</h2>
                <p>Vendors maintain sole legal responsibility for the confidentiality of staff login credentials, supervisor PIN codes, and external API tokens. Any action, check-in registration, financial transaction, room status override, or folio discount initiated under an active staff account is deemed legally authorized by the Vendor. PixelGo HMS enforces automated cashier shift balancing audit trails to record every user interaction across all connected terminals.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 3</div>
                <h2>Billing, Subscription Cycles &amp; Statutory GST Invoicing</h2>
                <p>Subscriptions are billed on a recurring monthly or annual basis in Indian Rupees (INR). Official tax invoices are generated automatically in compliance with statutory Indian Goods and Services Tax (GST) rules under <strong>SAC Code 998313 (Information Technology &amp; Software Services)</strong>. Invoices clearly split applicable 18% GST (CGST 9% + SGST 9% or IGST 18%) and record the Vendor's declared business GSTIN for seamless Input Tax Credit (ITC) reconciliation. Failure to settle recurring subscription invoices within a 7-day grace period will result in temporary workspace restriction.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 4</div>
                <h2>Data Sovereignty &amp; 100% Multi-Tenant Isolation Guarantee</h2>
                <div class="legal-callout callout-blue">
                    <i class="las la-database"></i>
                    <div>
                        <strong>Database Multi-Tenant Isolation Guarantee</strong>
                        <p>PixelGo HMS enforces database-level multi-tenant isolation across all vendor workspaces. Data generated by Property A is strictly isolated, cryptographically partitioned, and completely inaccessible to Property B under any circumstances.</p>
                    </div>
                </div>
                <p class="mt-3">All personal guest records, financial folios, KOT logs, and inventory data are hosted strictly on secure Tier-4 cloud infrastructure located within the sovereign physical boundaries of the Republic of India, complying fully with national data residency regulations.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 5</div>
                <h2>Service Level Agreement (SLA) &amp; 99.99% Uptime Commitment</h2>
                <p>PixelGo HMS commits to a <strong>99.99% cloud service availability SLA</strong>. Scheduled system maintenance and software improvements are performed exclusively during designated low-traffic maintenance windows (02:00 AM – 04:00 AM IST) with advance dashboard notifications. Qualifying service interruptions exceeding SLA thresholds trigger pro-rata subscription fee credits upon written request to our support desk.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 6</div>
                <h2>Cashier Shift Balancing &amp; Front Desk Financial Integrity</h2>
                <p>Vendors agree to enforce daily shift close and cashier drawer balancing protocols within the PMS and POS modules. PixelGo HMS records calculated cash, card EDC settlements, dynamic UPI QR scans, and room folio postings. PixelGo holds zero financial liability for cash drawer shortages or discrepancies resulting from unrecorded physical cash transactions conducted outside the software.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 7</div>
                <h2>Third-Party Integrations &amp; API Usage</h2>
                <p>PixelGo HMS integrates with vetted third-party services including TRAI-compliant WhatsApp Business APIs for digital invoice delivery, RBI-licensed payment aggregators (Razorpay, Cashfree) for online settlements, ESC/POS hardware thermal printer drivers, and 2-way OTA channel managers. Usage of third-party APIs is subject to respective provider operating terms.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 8</div>
                <h2>Intellectual Property &amp; Platform License</h2>
                <p>All software source code, database architectures, user interface workflows, design systems, algorithms, trademarks, and documentation remain the exclusive intellectual property of PixelGo Software Technologies. Vendors receive a limited, revocable, non-transferable, non-exclusive license to access the platform during active, fully-paid subscription periods.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 9</div>
                <h2>Limitation of Liability &amp; Indemnification</h2>
                <p>To the maximum extent permitted under applicable law, PixelGo HMS's aggregate liability for any claim arising out of these terms shall not exceed the total subscription fees paid by the Vendor in the three (3) calendar months preceding the incident. Vendors agree to indemnify and hold harmless PixelGo HMS against third-party claims arising from staff negligence, unauthorized guest data disclosures, or statutory tax non-compliance on room tariffs.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 10</div>
                <h2>Account Termination &amp; Unconditional Data Export Rights</h2>
                <div class="legal-callout callout-green">
                    <i class="las la-file-download"></i>
                    <div>
                        <strong>Unconditional Data Ownership Guarantee</strong>
                        <p>Your property data belongs strictly to you. Upon cancellation, Vendors retain the unconditional right to export complete historical booking folios, financial ledgers, guest profiles, and sales registers in clean CSV or JSON format within thirty (30) calendar days prior to permanent data purging.</p>
                    </div>
                </div>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">CLAUSE 11</div>
                <h2>Governing Law &amp; Dispute Resolution</h2>
                <p>These terms shall be governed by and construed in accordance with the substantive laws of the Republic of India. Any legal dispute, claim, or controversy arising out of or in connection with this agreement shall be subject to the exclusive jurisdiction of the competent civil courts in India.</p>
            </div>

        @elseif(in_array($currentSlug, ['refund-policy', 'refund-and-cancellation-policy']))
            <!-- ================= REFUND & CANCELLATION POLICY ================= -->
            <div class="legal-section-block">
                <div class="clause-num">SECTION 1</div>
                <h2>14-Day Risk-Free Trial Period</h2>
                <p>PixelGo HMS provides an unrestricted 14-day free trial period for all new hotel, restaurant, bar, banquet, and resort registrations. During this trial period, property owners receive complete access to front-desk PMS, multi-station restaurant POS, liquor inventory peg audits, banquet event orders, and mobile housekeeping apps with zero financial obligation and zero credit card requirements.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 2</div>
                <h2>Monthly Subscription Cancellation &amp; 48-Hour Full Refund Window</h2>
                <div class="legal-callout callout-green">
                    <i class="las la-check-circle"></i>
                    <div>
                        <strong>48-Hour 100% Refund Window</strong>
                        <p>For monthly subscription plans, Vendors may cancel their subscription at any time directly from the Owner Hub. A full 100% refund is automatically issued if a cancellation request is submitted within 48 hours of initial subscription activation or automatic recurring renewal.</p>
                    </div>
                </div>
                <p class="mt-3">After the initial 48-hour window, cancellations immediately terminate future recurring billing cycles. The active month remains accessible until the cycle ends, but no partial mid-month pro-rata refunds are issued.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 3</div>
                <h2>Annual Subscription Pro-Rata Refund Rules</h2>
                <p>Annual discounted subscription plans canceled within thirty (30) calendar days of payment are eligible for a pro-rata refund. The refund amount is calculated by deducting the standard non-discounted monthly plan rate for the utilized period from the total annual fee paid, refunding the remaining balance directly to the source payment method.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 4</div>
                <h2>"Pause While Closed" Off-Season Balance Preservation</h2>
                <div class="legal-callout callout-blue">
                    <i class="las la-pause-circle"></i>
                    <div>
                        <strong>Zero Fees During Seasonal Property Closure</strong>
                        <p>For seasonal hill station retreats, monsoon beach resorts, or properties undergoing scheduled maintenance, subscription billing can be paused with 1 click. Unused prepaid subscription balances are safely credited, never forfeited, and resume seamlessly when the property reopens.</p>
                    </div>
                </div>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 5</div>
                <h2>Hardware Accessories &amp; Thermal Printer Replacement Warranty</h2>
                <p>Hardware accessories (Bluetooth thermal receipt printers, USB barcode scanners, handheld POS terminals) purchased directly through authorized PixelGo channels carry a <strong>7-day instant replacement warranty</strong> for any manufacturing or hardware defects. Returned hardware items must be in original packaging with all included power adapters and interface cables.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 6</div>
                <h2>Duplicate Charges &amp; Payment Gateway Resolution</h2>
                <p>In the event of duplicate billing or payment gateway network timeouts (e.g. money debited from account but subscription status not updated), PixelGo's automated reconciliation engine detects and reverses duplicate charges back to the source bank account within 24 hours.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 7</div>
                <h2>Banking Settlement Timeline</h2>
                <p>Approved refunds are processed back to the original payment instrument (UPI AutoPay, Net Banking, RuPay, Visa, MasterCard) within <strong>five (5) to seven (7) business banking days</strong> in compliance with Reserve Bank of India (RBI) payment settlement standards.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 8</div>
                <h2>Billing Escalations &amp; Support Desk</h2>
                <p>For refund requests, invoice adjustments, or billing clarification, contact our dedicated billing desk directly at <a href="mailto:billing@pixelgo.live" class="fw-bold text-primary">billing@pixelgo.live</a> or via WhatsApp support at <a href="https://wa.me/919109995511" class="fw-bold text-success">+91 91099 95511</a> with guaranteed 24-hour response SLAs.</p>
            </div>

        @elseif($currentSlug === 'disclaimer')
            <!-- ================= DISCLAIMER ================= -->
            <div class="legal-section-block">
                <div class="clause-num">NOTICE 1</div>
                <h2>General Information &amp; Platform Notice</h2>
                <p>The information provided by PixelGo Software Technologies on our website, software platform, and documentation is intended for general operational management purposes. While all platform capabilities are engineered with the highest standards of reliability, PixelGo makes no express or implied warranties regarding uninterrupted or defect-free operation under local environmental constraints beyond our control.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">NOTICE 2</div>
                <h2>Local Network &amp; Hardware Compatibility</h2>
                <p>PixelGo HMS provides standard ESC/POS drivers supporting industry-standard 58mm and 80mm USB, Ethernet, and Bluetooth thermal printers. However, final hardware functionality remains contingent on proper local operating system driver installation, local network routing, and hardware integrity maintained by the property.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">NOTICE 3</div>
                <h2>Tax Invoicing &amp; Statutory Regulatory Disclaimers</h2>
                <p>PixelGo automatically applies statutory Indian Goods and Services Tax (GST) rules (SAC 9963 for hotel stays, SAC 996331 for restaurant catering). However, final legal responsibility for accurate tax declarations, valid SAC classification, timely GST return filing (GSTR-1, GSTR-3B), and state excise liquor register compliance rests strictly with the property ownership and their designated chartered accountants.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">NOTICE 4</div>
                <h2>Third-Party OTA API Synchronization</h2>
                <p>PixelGo's 2-way channel manager connects directly via API with major online travel agencies including MakeMyTrip, Goibibo, Booking.com, and Agoda. In the rare event of external OTA network timeouts or API latency from the third-party portal, PixelGo dispatches automated retry requests, but disclaims liability for external channel partner downtime.</p>
            </div>

        @else
            <!-- ================= PRIVACY POLICY (DPDP 2023) ================= -->
            <div class="legal-section-block">
                <div class="clause-num">SECTION 1</div>
                <h2>Data Fiduciary Classification &amp; DPDP Act 2023 Compliance</h2>
                <p>PixelGo HMS operates as a designated <strong>Data Fiduciary</strong> under India's <strong>Digital Personal Data Protection (DPDP) Act 2023</strong>. We collect, store, and process personal data belonging to hotel guests, restaurant patrons, and vendor staff members strictly for specified, lawful business purposes directly connected to hospitality operations.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 2</div>
                <h2>Specified Lawful Processing Purposes</h2>
                <p>Personal data (Full Legal Name, Contact Mobile Number, Email Address, Government Photo Identity Cards, Passport &amp; Visa Details, Booking Dates, Room Folio Charges, and Food &amp; Beverage Orders) is collected exclusively for:</p>
                <ul class="legal-styled-list">
                    <li>Mandatory legal hotel guest check-in verification and automated <strong>Bureau of Immigration Form-C</strong> reporting for foreign nationals.</li>
                    <li>Generating statutory SAC 9963 GST tax invoices and itemized guest room folios.</li>
                    <li>Automated WhatsApp and SMS booking confirmations, digital invoices, and checkout receipts.</li>
                    <li>Cashier shift balancing audits and internal financial theft prevention.</li>
                </ul>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 3</div>
                <h2>Encrypted Data Storage &amp; Sovereign Indian Data Residency</h2>
                <div class="legal-callout callout-green">
                    <i class="las la-shield-alt"></i>
                    <div>
                        <strong>100% Indian Sovereign Data Residency</strong>
                        <p>All guest personal data, identity documents, and property financial transactions are stored exclusively on secure cloud servers located within the physical boundaries of the Republic of India (Mumbai Region). All data in transit is encrypted using TLS 1.3 protocols, and all data at rest is secured via AES-256 cryptographic standards.</p>
                    </div>
                </div>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 4</div>
                <h2>Enforceable Data Principal Rights</h2>
                <p>Under the DPDP Act 2023, individuals ("Data Principals") hold enforceable legal rights regarding their personal data:</p>
                <div class="rights-grid">
                    <div class="right-card">
                        <i class="las la-eye text-primary"></i>
                        <strong>Right to Access</strong>
                        <p>View complete stored personal data records via our <a href="{{ route('dpdp.mydata') }}">DPDP Transparency Portal</a>.</p>
                    </div>
                    <div class="right-card">
                        <i class="las la-edit text-success"></i>
                        <strong>Right to Correction</strong>
                        <p>Request immediate updates or corrections to inaccurate or incomplete personal records.</p>
                    </div>
                    <div class="right-card">
                        <i class="las la-trash-alt text-danger"></i>
                        <strong>Right to Erasure</strong>
                        <p>Request permanent deletion of personal data logs subject to statutory police record retention laws.</p>
                    </div>
                    <div class="right-card">
                        <i class="las la-user-tag text-purple"></i>
                        <strong>Right to Nominate</strong>
                        <p>Designate an authorized representative to exercise data rights in the event of death or incapacity.</p>
                    </div>
                </div>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 5</div>
                <h2>Zero Third-Party Data Monetization Guarantee</h2>
                <div class="legal-callout callout-blue">
                    <i class="las la-ban"></i>
                    <div>
                        <strong>Strict Zero-Monetization Policy</strong>
                        <p>PixelGo HMS maintains an absolute zero-monetization policy. We never sell, lease, trade, rent, or commercialize guest personal information, contact databases, or hotel transaction analytics to advertising networks, data brokers, or third-party marketing firms under any circumstances.</p>
                    </div>
                </div>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 6</div>
                <h2>Authorized Infrastructure Sub-Processors</h2>
                <p>PixelGo HMS engages vetted technical sub-processors solely for critical infrastructure delivery:</p>
                <ul class="legal-styled-list">
                    <li><strong>Cloud Infrastructure:</strong> Tier-4 Indian server data centers for encrypted hosting and automated daily offsite snapshots.</li>
                    <li><strong>Messaging Gateways:</strong> TRAI-compliant WhatsApp Business and SMS gateways for automated reservation and invoice dispatch.</li>
                    <li><strong>Payment Settlement Aggregators:</strong> RBI-licensed payment aggregators (Razorpay, Cashfree) for secure online collections.</li>
                </ul>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 7</div>
                <h2>Statutory Retention Schedules &amp; Automated Purging</h2>
                <p>Guest identity scans and room folios are retained for three (3) years to comply with statutory Indian Police regulations and local State Hotel Licensing Acts, after which records are automatically purged using cryptographic sanitization routines.</p>
            </div>

            <div class="legal-section-block">
                <div class="clause-num">SECTION 8</div>
                <h2>Data Protection Officer (DPO) Contact Details</h2>
                <p>For privacy grievances, data rights execution, or DPDP Act 2023 compliance inquiries, contact our Data Protection Officer directly:</p>
                <div class="dpo-contact-card mt-3">
                    <div class="dpo-icon"><i class="las la-user-tie"></i></div>
                    <div>
                        <strong>Data Protection Officer (DPO)</strong>
                        <span>PixelGo Software Technologies Pvt Ltd</span>
                        <span>Email: <a href="mailto:dpo@pixelgo.live" class="fw-bold text-primary">dpo@pixelgo.live</a></span>
                        <span>Statutory SLA: Grievance resolution within statutory 72-hour window</span>
                    </div>
                </div>
            </div>
        @endif

        </div>
    </div>
</section>

<!-- Bottom Legal Assistance Section -->
<section class="sec py-5" style="border-top:1px solid var(--line);background:#fafaf8;">
    <div class="wrap text-center">
        <div class="sec-head center mx-auto" style="max-width:680px;">
            <span class="astryx-chip chip-primary mb-2">LEGAL &amp; COMPLIANCE DESK</span>
            <h2 class="fw-bold mb-3">Questions About Our Legal Framework?</h2>
            <p class="text-muted mb-4">Our compliance team is available to assist property owners, hotel chains, and corporate legal departments.</p>
        </div>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('contact') }}" class="btn-primary-astryx">
                Contact Legal Desk &rarr;
            </a>
            <a href="{{ route('dpdp.mydata') }}" class="btn-secondary-astryx">
                <i class="las la-fingerprint me-1"></i> Open DPDP My Data Portal
            </a>
        </div>
    </div>
</section>

<style>
/* Astryx Legal & Policy Documentation Tokens */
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
    font-size: 0.68rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    letter-spacing: 0.04em;
}

/* Document Meta Ribbon */
.doc-meta-ribbon {
    display: inline-flex;
    align-items: center;
    gap: 16px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 8px 18px;
    border-radius: 999px;
    font-size: 0.82rem;
    color: #475569;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}
@media (max-width: 768px) {
    .doc-meta-ribbon {
        flex-direction: column;
        border-radius: 12px;
        align-items: flex-start;
        gap: 8px;
        width: 100%;
        max-width: 340px;
    }
    .meta-sep { display: none; }
}
.meta-sep { width: 1px; height: 16px; background: #cbd5e1; }
.btn-doc-print {
    background: none;
    border: none;
    font-size: 0.82rem;
    font-weight: 700;
    color: #0284c7;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 0;
}
.btn-doc-print:hover { text-decoration: underline; }

/* Legal Nav Bar */
.legal-nav-section {
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
    position: sticky;
    top: 60px;
    z-index: 10;
}
.legal-nav-container {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding: 10px 0;
    -webkit-overflow-scrolling: touch;
}
.legal-nav-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 0.86rem;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.15s ease;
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
    color: #0284c7;
    background: #f0f9ff;
    border: 1px solid #bae6fd;
}
.legal-nav-link.highlight-dpdp:hover {
    background: #e0f2fe;
}

/* Legal Document Reading Card */
.astryx-legal-doc-card {
    max-width: 920px;
    margin: 0 auto;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 44px 48px;
    box-shadow: 0 4px 20px -2px rgba(0,0,0,0.04);
}
@media (max-width: 768px) {
    .astryx-legal-doc-card {
        padding: 24px 20px;
        border-radius: 12px;
    }
}
.legal-section-block {
    margin-bottom: 36px;
    padding-bottom: 28px;
    border-bottom: 1px solid #f1f5f9;
}
.legal-section-block:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}
.clause-num {
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    color: #0284c7;
    text-transform: uppercase;
    margin-bottom: 6px;
}
.legal-section-block h2 {
    font-size: 1.35rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 12px;
    line-height: 1.35;
}
.legal-section-block p {
    font-size: 0.94rem;
    color: #334155;
    line-height: 1.7;
    margin-bottom: 12px;
}
.legal-styled-list {
    padding-left: 20px;
    margin: 12px 0;
    color: #334155;
}
.legal-styled-list li {
    font-size: 0.92rem;
    line-height: 1.65;
    margin-bottom: 8px;
}

/* Callouts */
.legal-callout {
    display: flex;
    gap: 14px;
    padding: 16px 20px;
    border-radius: 10px;
    margin: 18px 0;
}
.callout-blue { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; }
.callout-green { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
.legal-callout i { font-size: 1.4rem; flex-shrink: 0; margin-top: 2px; }
.legal-callout strong { display: block; font-size: 0.95rem; margin-bottom: 3px; }
.legal-callout p { font-size: 0.88rem; line-height: 1.5; margin: 0; color: inherit; }

/* Rights Grid */
.rights-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-top: 16px;
}
@media (max-width: 640px) {
    .rights-grid { grid-template-columns: 1fr; }
}
.right-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 16px;
}
.right-card i { font-size: 1.5rem; margin-bottom: 8px; display: block; }
.right-card strong { display: block; font-size: 0.95rem; color: #0f172a; margin-bottom: 4px; }
.right-card p { font-size: 0.85rem; color: #64748b; line-height: 1.5; margin: 0; }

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
