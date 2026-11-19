@extends('templates.basic.layouts.frontend')
@section('content')

@php
    $currentSlug = $slug ?? ($policy->slug ?? request()->segment(2) ?? 'privacy-policy');
@endphp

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
                <a href="{{ url('policy/privacy-policy') }}" class="legal-menu-item {{ $currentSlug === 'privacy-policy' ? 'active' : '' }}">
                    <i class="las la-user-shield"></i>
                    <span>Privacy Policy</span>
                </a>
                <a href="{{ url('policy/terms-of-service') }}" class="legal-menu-item {{ in_array($currentSlug, ['terms-and-conditions', 'terms-of-service']) ? 'active' : '' }}">
                    <i class="las la-file-contract"></i>
                    <span>Terms of Service</span>
                </a>
                <a href="{{ url('policy/refund-and-cancellation-policy') }}" class="legal-menu-item {{ in_array($currentSlug, ['refund-policy', 'refund-and-cancellation-policy']) ? 'active' : '' }}">
                    <i class="las la-undo-alt"></i>
                    <span>Refund Policy</span>
                </a>
                <a href="{{ url('policy/disclaimer') }}" class="legal-menu-item {{ $currentSlug === 'disclaimer' ? 'active' : '' }}">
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

            <!-- In-Page Table of Contents for Current Document -->
            <div class="legal-toc-box">
                <span class="toc-heading"><i class="las la-list"></i> In this document</span>
                <ul class="toc-list">
                    @if(in_array($currentSlug, ['terms-and-conditions', 'terms-of-service']))
                        <li><a href="#clause-1">1. Master SaaS Terms</a></li>
                        <li><a href="#clause-2">2. Staff PIN Security</a></li>
                        <li><a href="#clause-3">3. Billing &amp; GST SAC 998313</a></li>
                        <li><a href="#clause-4">4. Multi-Tenant Isolation</a></li>
                        <li><a href="#clause-5">5. 99.99% Uptime SLA</a></li>
                        <li><a href="#clause-6">6. Cashier Shift Auditing</a></li>
                        <li><a href="#clause-7">7. Third-Party Integrations</a></li>
                        <li><a href="#clause-8">8. Platform License</a></li>
                        <li><a href="#clause-9">9. Liability Limitations</a></li>
                        <li><a href="#clause-10">10. Data Export Rights</a></li>
                        <li><a href="#clause-11">11. Governing Law</a></li>
                    @elseif(in_array($currentSlug, ['refund-policy', 'refund-and-cancellation-policy']))
                        <li><a href="#refund-1">1. 14-Day Free Trial</a></li>
                        <li><a href="#refund-2">2. 48-Hour Full Refund</a></li>
                        <li><a href="#refund-3">3. Annual Pro-Rata Rules</a></li>
                        <li><a href="#refund-4">4. Seasonal Pause Feature</a></li>
                        <li><a href="#refund-5">5. Hardware 7-Day Warranty</a></li>
                        <li><a href="#refund-6">6. Duplicate Debits</a></li>
                        <li><a href="#refund-7">7. Banking Timeline (5-7d)</a></li>
                        <li><a href="#refund-8">8. Billing Support Desk</a></li>
                    @elseif($currentSlug === 'disclaimer')
                        <li><a href="#notice-1">1. Platform Notice</a></li>
                        <li><a href="#notice-2">2. Hardware Compatibility</a></li>
                        <li><a href="#notice-3">3. Tax Regulatory Disclaimer</a></li>
                        <li><a href="#notice-4">4. OTA API Synchronization</a></li>
                        <li><a href="#notice-5">5. Local Backup Integrity</a></li>
                    @else
                        <li><a href="#sec-1">1. Data Fiduciary Status</a></li>
                        <li><a href="#sec-2">2. Lawful Processing Purposes</a></li>
                        <li><a href="#sec-3">3. Indian Sovereign Residency</a></li>
                        <li><a href="#sec-4">4. DPDP Data Principal Rights</a></li>
                        <li><a href="#sec-5">5. Retention &amp; Auto-Purge</a></li>
                        <li><a href="#sec-6">6. Grievance Redressal Officer</a></li>
                    @endif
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

        <!-- Right Main Reading Content -->
        <main class="legal-main-content">
            <div class="legal-content-card">

                <!-- Compact Document Header -->
                <div class="doc-header">
                    <span class="doc-badge">OFFICIAL STATUTORY DOCUMENT &bull; JURISDICTION: INDIA</span>
                    
                    @if(in_array($currentSlug, ['terms-and-conditions', 'terms-of-service']))
                        <h1 class="doc-title">Terms &amp; Conditions of Service</h1>
                        <p class="doc-lede">
                            Master Software-as-a-Service (SaaS) agreement governing vendor subscriptions, multi-property management access, cashier shift integrity, and SLA commitments.
                        </p>
                    @elseif(in_array($currentSlug, ['refund-policy', 'refund-and-cancellation-policy']))
                        <h1 class="doc-title">Refund &amp; Cancellation Policy</h1>
                        <p class="doc-lede">
                            Transparent 14-day free trial terms, monthly and annual subscription refund rules, and seasonal off-season pause policies.
                        </p>
                    @elseif($currentSlug === 'disclaimer')
                        <h1 class="doc-title">Platform Disclaimer</h1>
                        <p class="doc-lede">
                            Operational notices, third-party API dependencies, hardware compatibility guidelines, and platform liability limitations.
                        </p>
                    @else
                        <h1 class="doc-title">Privacy Policy &amp; Data Protection</h1>
                        <p class="doc-lede">
                            Comprehensive statutory privacy framework adhering strictly to India's Digital Personal Data Protection (DPDP) Act 2023 and IT Act 2000.
                        </p>
                    @endif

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
                            <span><strong>Security:</strong> DPDP 2023 &bull; AES-256</span>
                        </div>
                        <button type="button" onclick="window.print()" class="btn-doc-print">
                            <i class="las la-print"></i> Print
                        </button>
                    </div>
                </div>

                <!-- Document Body Clauses -->
                <div class="doc-body">

                @if(in_array($currentSlug, ['terms-and-conditions', 'terms-of-service']))
                    <!-- ================= TERMS OF SERVICE ================= -->
                    <section class="doc-section" id="clause-1">
                        <span class="clause-badge">CLAUSE 1</span>
                        <h2>Acceptance of Master SaaS Terms &amp; Scope</h2>
                        <p>By registering a vendor workspace, activating a property subscription, or accessing the PixelGo HMS software, property owners ("Vendors"), hotel general managers, restaurant operators, banquet organizers, staff members, and authorized system users agree to be legally bound by these Terms of Service. PixelGo HMS provides cloud-native Software-as-a-Service (SaaS) tools for hotel front-desk room management, restaurant point-of-sale (POS), kitchen order ticketing (KOT), bar liquor inventory auditing, banquet hall event orders (BEO), and automated GST billing.</p>
                    </section>

                    <section class="doc-section" id="clause-2">
                        <span class="clause-badge">CLAUSE 2</span>
                        <h2>Vendor Account Responsibilities &amp; Staff PIN Security</h2>
                        <p>Vendors maintain sole legal responsibility for the confidentiality of staff login credentials, supervisor PIN codes, and external API tokens. Any action, check-in registration, financial transaction, room status override, or folio discount initiated under an active staff account is deemed legally authorized by the Vendor. PixelGo HMS enforces automated cashier shift balancing audit trails to record every user interaction across all connected terminals.</p>
                    </section>

                    <section class="doc-section" id="clause-3">
                        <span class="clause-badge">CLAUSE 3</span>
                        <h2>Billing, Subscription Cycles &amp; Statutory GST Invoicing</h2>
                        <p>Subscriptions are billed on a recurring monthly or annual basis in Indian Rupees (INR). Official tax invoices are generated automatically in compliance with statutory Indian Goods and Services Tax (GST) rules under <strong>SAC Code 998313 (Information Technology &amp; Software Services)</strong>. Invoices clearly split applicable 18% GST (CGST 9% + SGST 9% or IGST 18%) and record the Vendor's declared business GSTIN for seamless Input Tax Credit (ITC) reconciliation. Failure to settle recurring subscription invoices within a 7-day grace period will result in temporary workspace restriction.</p>
                    </section>

                    <section class="doc-section" id="clause-4">
                        <span class="clause-badge">CLAUSE 4</span>
                        <h2>Data Sovereignty &amp; 100% Multi-Tenant Isolation Guarantee</h2>
                        <div class="legal-callout callout-blue">
                            <i class="las la-database"></i>
                            <div>
                                <strong>Database Multi-Tenant Isolation Guarantee</strong>
                                <p>PixelGo HMS enforces database-level multi-tenant isolation across all vendor workspaces. Data generated by Property A is strictly isolated, cryptographically partitioned, and completely inaccessible to Property B under any circumstances.</p>
                            </div>
                        </div>
                        <p class="mt-3">All personal guest records, financial folios, KOT logs, and inventory data are hosted strictly on secure Tier-4 cloud infrastructure located within the sovereign physical boundaries of the Republic of India, complying fully with national data residency regulations.</p>
                    </section>

                    <section class="doc-section" id="clause-5">
                        <span class="clause-badge">CLAUSE 5</span>
                        <h2>Service Level Agreement (SLA) &amp; 99.99% Uptime Commitment</h2>
                        <p>PixelGo HMS commits to a <strong>99.99% cloud service availability SLA</strong>. Scheduled system maintenance and software improvements are performed exclusively during designated low-traffic maintenance windows (02:00 AM – 04:00 AM IST) with advance dashboard notifications. Qualifying service interruptions exceeding SLA thresholds trigger pro-rata subscription fee credits upon written request to our support desk.</p>
                    </section>

                    <section class="doc-section" id="clause-6">
                        <span class="clause-badge">CLAUSE 6</span>
                        <h2>Cashier Shift Balancing &amp; Front Desk Financial Integrity</h2>
                        <p>Vendors agree to enforce daily shift close and cashier drawer balancing protocols within the PMS and POS modules. PixelGo HMS records calculated cash, card EDC settlements, dynamic UPI QR scans, and room folio postings. PixelGo holds zero financial liability for cash drawer shortages or discrepancies resulting from unrecorded physical cash transactions conducted outside the software.</p>
                    </section>

                    <section class="doc-section" id="clause-7">
                        <span class="clause-badge">CLAUSE 7</span>
                        <h2>Third-Party Integrations &amp; API Usage</h2>
                        <p>PixelGo HMS integrates with vetted third-party services including TRAI-compliant WhatsApp Business APIs for digital invoice delivery, RBI-licensed payment aggregators (Razorpay, Cashfree) for online settlements, ESC/POS hardware thermal printer drivers, and 2-way OTA channel managers. Usage of third-party APIs is subject to respective provider operating terms.</p>
                    </section>

                    <section class="doc-section" id="clause-8">
                        <span class="clause-badge">CLAUSE 8</span>
                        <h2>Intellectual Property &amp; Platform License</h2>
                        <p>All software source code, database architectures, user interface workflows, design systems, algorithms, trademarks, and documentation remain the exclusive intellectual property of PixelGo Software Technologies. Vendors receive a limited, revocable, non-transferable, non-exclusive license to access the platform during active, fully-paid subscription periods.</p>
                    </section>

                    <section class="doc-section" id="clause-9">
                        <span class="clause-badge">CLAUSE 9</span>
                        <h2>Limitation of Liability &amp; Indemnification</h2>
                        <p>To the maximum extent permitted under applicable law, PixelGo HMS's aggregate liability for any claim arising out of these terms shall not exceed the total subscription fees paid by the Vendor in the three (3) calendar months preceding the incident. Vendors agree to indemnify and hold harmless PixelGo HMS against third-party claims arising from staff negligence, unauthorized guest data disclosures, or statutory tax non-compliance on room tariffs.</p>
                    </section>

                    <section class="doc-section" id="clause-10">
                        <span class="clause-badge">CLAUSE 10</span>
                        <h2>Account Termination &amp; Unconditional Data Export Rights</h2>
                        <div class="legal-callout callout-green">
                            <i class="las la-file-download"></i>
                            <div>
                                <strong>Unconditional Data Ownership Guarantee</strong>
                                <p>Your property data belongs strictly to you. Upon cancellation, Vendors retain the unconditional right to export complete historical booking folios, financial ledgers, guest profiles, and sales registers in clean CSV or JSON format within thirty (30) calendar days prior to permanent data purging.</p>
                            </div>
                        </div>
                    </section>

                    <section class="doc-section" id="clause-11">
                        <span class="clause-badge">CLAUSE 11</span>
                        <h2>Governing Law &amp; Dispute Resolution</h2>
                        <p>These terms shall be governed by and construed in accordance with the substantive laws of the Republic of India. Any legal dispute, claim, or controversy arising out of or in connection with this agreement shall be subject to the exclusive jurisdiction of the competent civil courts in India.</p>
                    </section>

                @elseif(in_array($currentSlug, ['refund-policy', 'refund-and-cancellation-policy']))
                    <!-- ================= REFUND & CANCELLATION POLICY ================= -->
                    <section class="doc-section" id="refund-1">
                        <span class="clause-badge">SECTION 1</span>
                        <h2>14-Day Risk-Free Trial Period</h2>
                        <p>PixelGo HMS provides an unrestricted 14-day free trial period for all new hotel, restaurant, bar, banquet, and resort registrations. During this trial period, property owners receive complete access to front-desk PMS, multi-station restaurant POS, liquor inventory peg audits, banquet event orders, and mobile housekeeping apps with zero financial obligation and zero credit card requirements.</p>
                    </section>

                    <section class="doc-section" id="refund-2">
                        <span class="clause-badge">SECTION 2</span>
                        <h2>Monthly Subscription Cancellation &amp; 48-Hour Full Refund Window</h2>
                        <div class="legal-callout callout-green">
                            <i class="las la-check-circle"></i>
                            <div>
                                <strong>48-Hour 100% Refund Window</strong>
                                <p>For monthly subscription plans, Vendors may cancel their subscription at any time directly from the Owner Hub. A full 100% refund is automatically issued if a cancellation request is submitted within 48 hours of initial subscription activation or automatic recurring renewal.</p>
                            </div>
                        </div>
                        <p class="mt-3">After the initial 48-hour window, cancellations immediately terminate future recurring billing cycles. The active month remains accessible until the cycle ends, but no partial mid-month pro-rata refunds are issued.</p>
                    </section>

                    <section class="doc-section" id="refund-3">
                        <span class="clause-badge">SECTION 3</span>
                        <h2>Annual Subscription Pro-Rata Refund Rules</h2>
                        <p>Annual discounted subscription plans canceled within thirty (30) calendar days of payment are eligible for a pro-rata refund. The refund amount is calculated by deducting the standard non-discounted monthly plan rate for the utilized period from the total annual fee paid, refunding the remaining balance directly to the source payment method.</p>
                    </section>

                    <section class="doc-section" id="refund-4">
                        <span class="clause-badge">SECTION 4</span>
                        <h2>"Pause While Closed" Off-Season Balance Preservation</h2>
                        <div class="legal-callout callout-blue">
                            <i class="las la-pause-circle"></i>
                            <div>
                                <strong>Zero Fees During Seasonal Property Closure</strong>
                                <p>For seasonal hill station retreats, monsoon beach resorts, or properties undergoing scheduled maintenance, subscription billing can be paused with 1 click. Unused prepaid subscription balances are safely credited, never forfeited, and resume seamlessly when the property reopens.</p>
                            </div>
                        </div>
                    </section>

                    <section class="doc-section" id="refund-5">
                        <span class="clause-badge">SECTION 5</span>
                        <h2>Hardware Accessories &amp; Thermal Printer Replacement Warranty</h2>
                        <p>Hardware accessories (Bluetooth thermal receipt printers, USB barcode scanners, handheld POS terminals) purchased directly through authorized PixelGo channels carry a <strong>7-day instant replacement warranty</strong> for any manufacturing or hardware defects. Returned hardware items must be in original packaging with all included power adapters and interface cables.</p>
                    </section>

                    <section class="doc-section" id="refund-6">
                        <span class="clause-badge">SECTION 6</span>
                        <h2>Duplicate Charges &amp; Payment Gateway Resolution</h2>
                        <p>In the event of duplicate billing or payment gateway network timeouts (e.g. money debited from account but subscription status not updated), PixelGo's automated reconciliation engine detects and reverses duplicate charges back to the source bank account within 24 hours.</p>
                    </section>

                    <section class="doc-section" id="refund-7">
                        <span class="clause-badge">SECTION 7</span>
                        <h2>Banking Settlement Timeline</h2>
                        <p>Approved refunds are processed back to the original payment instrument (UPI AutoPay, Net Banking, RuPay, Visa, MasterCard) within <strong>five (5) to seven (7) business banking days</strong> in compliance with Reserve Bank of India (RBI) payment settlement standards.</p>
                    </section>

                    <section class="doc-section" id="refund-8">
                        <span class="clause-badge">SECTION 8</span>
                        <h2>Billing Escalations &amp; Support Desk</h2>
                        <p>For refund requests, invoice adjustments, or billing clarification, contact our dedicated billing desk directly at <a href="mailto:billing@pixelgo.live" class="fw-bold text-primary">billing@pixelgo.live</a> or via WhatsApp support at <a href="https://wa.me/919109995511" class="fw-bold text-success">+91 91099 95511</a> with guaranteed 24-hour response SLAs.</p>
                    </section>

                @elseif($currentSlug === 'disclaimer')
                    <!-- ================= DISCLAIMER ================= -->
                    <section class="doc-section" id="notice-1">
                        <span class="clause-badge">NOTICE 1</span>
                        <h2>General Information &amp; Platform Notice</h2>
                        <p>The information provided by PixelGo Software Technologies on our website, software platform, and documentation is intended for general operational management purposes. While all platform capabilities are engineered with the highest standards of reliability, PixelGo makes no express or implied warranties regarding uninterrupted or defect-free operation under local environmental constraints beyond our control.</p>
                    </section>

                    <section class="doc-section" id="notice-2">
                        <span class="clause-badge">NOTICE 2</span>
                        <h2>Local Network &amp; Hardware Compatibility</h2>
                        <p>PixelGo HMS provides standard ESC/POS drivers supporting industry-standard 58mm and 80mm USB, Ethernet, and Bluetooth thermal printers. However, final hardware functionality remains contingent on proper local operating system driver installation, local network routing, and hardware integrity maintained by the property.</p>
                    </section>

                    <section class="doc-section" id="notice-3">
                        <span class="clause-badge">NOTICE 3</span>
                        <h2>Tax Invoicing &amp; Statutory Regulatory Disclaimers</h2>
                        <p>PixelGo automatically applies statutory Indian Goods and Services Tax (GST) rules (SAC 9963 for hotel stays, SAC 996331 for restaurant catering). However, final legal responsibility for accurate tax declarations, valid SAC classification, timely GST return filing (GSTR-1, GSTR-3B), and state excise liquor register compliance rests strictly with the property ownership and their designated chartered accountants.</p>
                    </section>

                    <section class="doc-section" id="notice-4">
                        <span class="clause-badge">NOTICE 4</span>
                        <h2>Third-Party OTA API Synchronization</h2>
                        <p>PixelGo's 2-way channel manager connects directly via API with major online travel agencies including MakeMyTrip, Goibibo, Booking.com, and Agoda. In the rare event of external OTA network timeouts or API latency from the third-party portal, PixelGo dispatches automated retry requests, but disclaims liability for external channel partner downtime.</p>
                    </section>

                    <section class="doc-section" id="notice-5">
                        <span class="clause-badge">NOTICE 5</span>
                        <h2>Local Backup Integrity &amp; Cashier Reconciliation</h2>
                        <p>While PixelGo maintains real-time cloud database snapshots and redundancy across Tier-4 datacenters in India, property administrators are advised to perform periodic offline CSV folio exports and enforce daily cashier shift balancing procedures.</p>
                    </section>

                @else
                    <!-- ================= PRIVACY POLICY (DPDP 2023) ================= -->
                    <section class="doc-section" id="sec-1">
                        <span class="clause-badge">SECTION 1</span>
                        <h2>Data Fiduciary Classification &amp; DPDP Act 2023 Compliance</h2>
                        <p>PixelGo HMS operates as a designated <strong>Data Fiduciary</strong> under India's <strong>Digital Personal Data Protection (DPDP) Act 2023</strong>. We collect, store, and process personal data belonging to hotel guests, restaurant patrons, and vendor staff members strictly for specified, lawful business purposes directly connected to hospitality operations.</p>
                    </section>

                    <section class="doc-section" id="sec-2">
                        <span class="clause-badge">SECTION 2</span>
                        <h2>Specified Lawful Processing Purposes</h2>
                        <p>Personal data (Full Legal Name, Contact Mobile Number, Email Address, Government Photo Identity Cards, Passport &amp; Visa Details, Booking Dates, Room Folio Charges, and Food &amp; Beverage Orders) is collected exclusively for:</p>
                        <ul class="legal-styled-list">
                            <li>Mandatory legal hotel guest check-in verification and automated <strong>Bureau of Immigration Form-C</strong> reporting for foreign nationals.</li>
                            <li>Generating statutory SAC 9963 GST tax invoices and itemized guest room folios.</li>
                            <li>Automated WhatsApp and SMS booking confirmations, digital invoices, and checkout receipts.</li>
                            <li>Cashier shift balancing audits and internal financial theft prevention.</li>
                        </ul>
                    </section>

                    <section class="doc-section" id="sec-3">
                        <span class="clause-badge">SECTION 3</span>
                        <h2>Encrypted Data Storage &amp; Sovereign Indian Data Residency</h2>
                        <div class="legal-callout callout-green">
                            <i class="las la-shield-alt"></i>
                            <div>
                                <strong>100% Indian Sovereign Data Residency</strong>
                                <p>All personal guest data, identity documents, and hotel billing ledgers are encrypted at rest using industry-grade <strong>AES-256 encryption</strong> and hosted exclusively within Tier-4 cloud datacenters physically located within the Republic of India. No personal data is transferred across international borders.</p>
                            </div>
                        </div>
                    </section>

                    <section class="doc-section" id="sec-4">
                        <span class="clause-badge">SECTION 4</span>
                        <h2>Data Principal Rights Under DPDP Act 2023</h2>
                        <p>Under Chapter III of the DPDP Act 2023, every guest and vendor staff member holds enforceable rights:</p>
                        <div class="dpdp-rights-grid">
                            <div class="dpdp-right-box">
                                <strong>Right to Access Information (Sec 11)</strong>
                                <p>Right to request a summary of personal data processed, audit trails, and third-party recipients.</p>
                            </div>
                            <div class="dpdp-right-box">
                                <strong>Right to Correction &amp; Erasure (Sec 12)</strong>
                                <p>Right to correct inaccurate data or request erasure once statutory tax retention periods expire.</p>
                            </div>
                            <div class="dpdp-right-box">
                                <strong>Right of Grievance Redressal (Sec 13)</strong>
                                <p>Right to lodge grievances with our Data Protection Officer with guaranteed resolution in 7 business days.</p>
                            </div>
                            <div class="dpdp-right-box">
                                <strong>Right to Nominate (Sec 14)</strong>
                                <p>Right to nominate an authorized representative in the event of death or incapacity.</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('dpdp.mydata') }}" class="btn-portal-link">
                                <i class="las la-fingerprint"></i> Access Self-Service DPDP Portal &rarr;
                            </a>
                        </div>
                    </section>

                    <section class="doc-section" id="sec-5">
                        <span class="clause-badge">SECTION 5</span>
                        <h2>Data Retention Periods &amp; Automated Purging</h2>
                        <p>PixelGo HMS retains guest records and financial ledgers strictly in compliance with Indian regulatory mandates:</p>
                        <ul class="legal-styled-list">
                            <li><strong>Financial Invoices &amp; Tax Ledgers:</strong> 7 years from creation as mandated under the Central Goods and Services Tax (CGST) Act 2017.</li>
                            <li><strong>Foreign National Form-C Records:</strong> 3 years from checkout date as required by the Bureau of Immigration.</li>
                            <li><strong>Temporary POS Cart State:</strong> Automatically purged 24 hours after cashier shift closure.</li>
                        </ul>
                    </section>

                    <section class="doc-section" id="sec-6">
                        <span class="clause-badge">SECTION 6</span>
                        <h2>Grievance Officer &amp; Statutory Redressal Mechanism</h2>
                        <p>In compliance with Section 13(1) of the DPDP Act 2023, PixelGo Software Technologies has designated a qualified Data Protection Officer (DPO) to handle privacy escalations:</p>
                        <div class="legal-callout callout-blue">
                            <i class="las la-id-badge"></i>
                            <div>
                                <strong>Office of the Data Protection Officer (DPO)</strong>
                                <p>Email: <a href="mailto:dpo@pixelgo.live" class="fw-bold text-dark">dpo@pixelgo.live</a> &bull; Response SLA: Under 24 Business Hours</p>
                                <p class="small text-muted mb-0">PixelGo Software Technologies Private Limited, India</p>
                            </div>
                        </div>
                    </section>
                @endif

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
    font-size: 0.9rem;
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
