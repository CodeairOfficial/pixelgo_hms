@extends('templates.basic.layouts.frontend')
@section('content')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How long does it take to onboard our hotel and go live on PixelGo HMS?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Most independent hotels, resorts, and restro-bars go live within 2 to 4 hours. You can import your entire room inventory, room categories, pricing tariffs, and menu items via our one-click Excel/CSV onboarding wizard. Our customer success team also provides guided 1-on-1 remote setup and staff training so your team is fully operational the same day."
      }
    },
    {
      "@type": "Question",
      "name": "Can we migrate our existing guest history and future reservations from another PMS or Excel?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. PixelGo provides dedicated automated migration tools for hotels transitioning from legacy software like eZee, IDS Next, Opera, ShawMan, or manual Excel spreadsheets. Your active reservations, historical guest profiles, outstanding corporate ledgers, and room rate tiers are safely imported without losing a single upcoming booking."
      }
    },
    {
      "@type": "Question",
      "name": "What hardware do we need? Can we use our existing PCs, tablets, and thermal printers?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PixelGo is 100% zero-capex cloud software. You do not need to buy proprietary POS hardware or servers. It runs smoothly on any existing Windows PC, Mac, laptop, Android tablet, iPad, or smartphone. Built-in ESC/POS drivers support all standard 58mm and 80mm USB, Ethernet, and Bluetooth thermal printers from brands like TVS, Epson, NGX, and Rugtek for KOTs and guest receipts."
      }
    },
    {
      "@type": "Question",
      "name": "What happens if our property internet connection drops?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PixelGo includes an offline-resilient local cache engine. If your broadband disconnects, your front desk can continue checking in walk-in guests, issuing room keys, and taking restaurant KOT orders. The system automatically syncs all offline transactions to the secure cloud as soon as the internet reconnects, preventing any operational disruption."
      }
    },
    {
      "@type": "Question",
      "name": "How does digital KYC Aadhaar and Passport OCR check-in work?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Front desk staff scan the guest's Government ID (Aadhaar, Passport, Driving License, Voter ID) using any smartphone camera, tablet, or webcam. PixelGo's high-speed OCR extracts the guest's name, age, address, and ID number in under 3 seconds, eliminating manual registration typing. For international guests, C-Form police reports are auto-compiled in compliance with Bureau of Immigration requirements."
      }
    },
    {
      "@type": "Question",
      "name": "How does the bar liquor peg audit prevent bartender theft and shrinkage?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Every 750ml spirit bottle is converted into exact 30ml, 60ml, and 90ml peg measures. Whenever a drink or cocktail is punched at the POS, PixelGo instantly decrements bottle volume in real time. At shift close, supervisors can weigh open bottles or check dipstick volume marks against system expected stock to pinpoint exact unrecorded shrinkage down to the milliliter."
      }
    },
    {
      "@type": "Question",
      "name": "How does Indian GST calculation work for room tariffs across tax slabs?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PixelGo automatically applies statutory SAC 9963 GST tax rules based on declared room tariffs (12% for room tariffs up to ₹7,500/night, and 18% for tariffs above ₹7,500/night). Invoices split CGST and SGST cleanly and format B2B guest GSTINs with reverse charge flags for seamless input tax credit filing."
      }
    }
  ]
}
</script>

<!-- Hero Section -->
<section class="pg-hero text-center py-5">
    <div class="container">
        <div class="astryx-pill mb-3">
            <span class="pill-badge">OPERATIONAL KNOWLEDGE BASE</span>
            <span class="pill-text">45+ Field-Tested Guides &bull; Real Indian Hospitality Workflows</span>
        </div>
        <h1 class="display-4 fw-bold mb-3">Everything You Need to Know About <span class="accent">Onboarding PixelGo</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 740px;">
            Clear, transparent answers to technical specifications, hardware compatibility, data migration, Indian GST compliance, and daily operations for hotel owners, GMs, and F&amp;B managers.
        </p>

        <!-- Live Instant Search Bar -->
        <div class="faq-search-wrapper mx-auto mt-4" style="max-width: 620px;">
            <div class="faq-search-box">
                <i class="las la-search search-icon"></i>
                <input type="text" id="faqSearchInput" placeholder="Search questions (e.g. 'Aadhaar OCR', 'printers', 'eZee migration', 'GST', 'offline')..." onkeyup="handleFaqSearch(this.value)">
                <button type="button" class="faq-clear-btn" id="faqClearBtn" onclick="clearFaqSearch()" style="display:none;">&times;</button>
            </div>
            <div class="faq-search-hint" id="faqSearchHint">Type any keyword to filter across all 8 modules instantly</div>
        </div>
    </div>
</section>

<!-- Main FAQ Interactive Section -->
<section class="sec py-4">
    <div class="wrap">
        <div class="faq-layout-container">
            
            <!-- Sticky Sidebar Module Navigation -->
            <aside class="faq-sidebar">
                <div class="faq-nav-card">
                    <div class="faq-nav-header">
                        <span class="nav-title">OPERATIONAL MODULES</span>
                        <span class="nav-count" id="activeQuestionCounter">49 Questions</span>
                    </div>

                    <div class="faq-category-list" role="tablist">
                        <button type="button" class="faq-tab-item active" data-tab="tab-onboarding" onclick="switchFaqCategory('tab-onboarding', this)">
                            <div class="tab-label-group">
                                <i class="las la-rocket tab-icon text-orange"></i>
                                <span>Onboarding &amp; Migration</span>
                            </div>
                            <span class="tab-counter">8</span>
                        </button>

                        <button type="button" class="faq-tab-item" data-tab="tab-hotel" onclick="switchFaqCategory('tab-hotel', this)">
                            <div class="tab-label-group">
                                <i class="las la-concierge-bell tab-icon text-primary"></i>
                                <span>Front Desk &amp; PMS</span>
                            </div>
                            <span class="tab-counter">8</span>
                        </button>

                        <button type="button" class="faq-tab-item" data-tab="tab-resto" onclick="switchFaqCategory('tab-resto', this)">
                            <div class="tab-label-group">
                                <i class="las la-utensils tab-icon text-green"></i>
                                <span>Restaurant POS &amp; KOT</span>
                            </div>
                            <span class="tab-counter">7</span>
                        </button>

                        <button type="button" class="faq-tab-item" data-tab="tab-bar" onclick="switchFaqCategory('tab-bar', this)">
                            <div class="tab-label-group">
                                <i class="las la-cocktail tab-icon text-purple"></i>
                                <span>Bar &amp; Liquor Pegs</span>
                            </div>
                            <span class="tab-counter">5</span>
                        </button>

                        <button type="button" class="faq-tab-item" data-tab="tab-banquet" onclick="switchFaqCategory('tab-banquet', this)">
                            <div class="tab-label-group">
                                <i class="las la-glass-cheers tab-icon text-pink"></i>
                                <span>Banquets &amp; BEOs</span>
                            </div>
                            <span class="tab-counter">5</span>
                        </button>

                        <button type="button" class="faq-tab-item" data-tab="tab-ota" onclick="switchFaqCategory('tab-ota', this)">
                            <div class="tab-label-group">
                                <i class="las la-globe tab-icon text-blue"></i>
                                <span>Channel Manager &amp; OTAs</span>
                            </div>
                            <span class="tab-counter">5</span>
                        </button>

                        <button type="button" class="faq-tab-item" data-tab="tab-pricing" onclick="switchFaqCategory('tab-pricing', this)">
                            <div class="tab-label-group">
                                <i class="las la-tags tab-icon text-warning"></i>
                                <span>Pricing, GST &amp; Billing</span>
                            </div>
                            <span class="tab-counter">6</span>
                        </button>

                        <button type="button" class="faq-tab-item" data-tab="tab-security" onclick="switchFaqCategory('tab-security', this)">
                            <div class="tab-label-group">
                                <i class="las la-shield-alt tab-icon text-teal"></i>
                                <span>Hardware &amp; Security</span>
                            </div>
                            <span class="tab-counter">5</span>
                        </button>
                    </div>

                    <!-- Onboarding Help Box -->
                    <div class="faq-sidebar-cta">
                        <span class="cta-kicker">NEED HANDS-ON HELP?</span>
                        <h5>Dedicated Onboarding Specialist</h5>
                        <p>Our implementation team sets up your hotel, connects printers, and migrates past bookings over Google Meet or AnyDesk.</p>
                        <a href="{{ route('contact') }}" class="btn-sidebar-contact">Schedule Setup Call &rarr;</a>
                    </div>
                </div>
            </aside>

            <!-- Main Accordion Pane Container -->
            <main class="faq-main-content">
                
                <!-- Search Result Indicator (Hidden by default) -->
                <div class="search-result-banner" id="searchResultBanner" style="display:none;">
                    <span id="searchResultCount">0 matching questions found</span>
                    <button type="button" class="search-reset-link" onclick="clearFaqSearch()">Show all categories</button>
                </div>

                <!-- ================= TAB 1: ONBOARDING & MIGRATION ================= -->
                <div class="faq-module-pane active" id="tab-onboarding">
                    <div class="module-intro-card">
                        <div class="module-header-tag text-orange"><i class="las la-rocket"></i> FAST-TRACK ONBOARDING</div>
                        <h2>Onboarding, Migration &amp; Setup FAQs</h2>
                        <p>How independent hotels, resorts, and restaurants switch to PixelGo without operational downtime or data loss.</p>
                    </div>

                    <div class="astryx-accordion-stack">
                        <details class="faq-accordion-item" open>
                            <summary class="faq-accordion-header">
                                <span class="q-title">How long does it take to get our hotel live on PixelGo HMS?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Most properties are fully live within 2 to 4 hours.</strong> The setup workflow is divided into three simple steps:</p>
                                <ol class="faq-step-list">
                                    <li><strong>Room &amp; Menu Upload:</strong> Import your room numbers, categories, rate cards, and restaurant menu items via our CSV/Excel template or guided wizard.</li>
                                    <li><strong>Hardware Connection:</strong> Connect your existing thermal receipt printers (USB, Ethernet, or Bluetooth) using PixelGo's native ESC/POS print driver.</li>
                                    <li><strong>Staff Walkthrough:</strong> Front-desk and F&amp;B staff complete a 30-minute interactive walkthrough and begin handling live check-ins and KOTs immediately.</li>
                                </ol>
                                <p class="mb-0 text-muted">Our onboarding specialists provide real-time WhatsApp and remote screen-share assistance throughout the entire process at zero additional cost.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can we import our existing data from Excel or other PMS software like eZee or IDS Next?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Yes, with 100% data integrity.</strong> PixelGo includes automated migration parsers for legacy hotel PMS systems including eZee Technosys, IDS Next, Opera, ShawMan, and custom Excel spreadsheets. We import:</p>
                                <ul>
                                    <li>Complete room inventory, room categories, and floor maps</li>
                                    <li>All upcoming reservations and advance deposits already paid by guests</li>
                                    <li>Historical guest profile database (names, phone numbers, KYC IDs, and stay history)</li>
                                    <li>Outstanding corporate B2B client ledgers and city ledgers</li>
                                    <li>Restaurant food &amp; beverage menu pricing and tax configurations</li>
                                </ul>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">What happens to reservations we already received for future dates?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Every future reservation remains safe and intact.</strong> You can bulk-import upcoming bookings directly from your OTA extranets (MakeMyTrip, Goibibo, Booking.com, Agoda) and manual diary records. The reservations populate on PixelGo's visual Room Tape Rack with the exact dates, guest contact info, room rate, advance token payment, and OTA voucher numbers.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Do we need technical staff or an IT engineer to manage PixelGo?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>No technical background required.</strong> PixelGo is intentionally designed with an intuitive, human-centered UI. Receptionists, room boys, and restaurant captains who use WhatsApp or UPI apps can master PixelGo's core features (check-in, walk-in allocation, food billing, and checkout) in under 30 minutes. All software updates, database backups, and security patches happen automatically in the cloud with zero maintenance on your part.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Will our daily hotel operations need to shut down during the transition?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Zero operational downtime.</strong> We recommend switching systems during afternoon check-out lull (around 1:00 PM to 3:00 PM) or during a night audit shift. You keep your existing software or diary open as a reference while front desk staff check in newly arriving guests on PixelGo. By the next morning's shift, the entire property runs smoothly on PixelGo.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Is staff training included in our subscription?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Yes, unlimited role-based training is 100% free.</strong> We provide interactive video guides, PDF operational checklists in Hindi and English, and live video training sessions for your receptionists, cashiers, restaurant captains, and night auditors. If you hire new front desk staff later, our team provides refresher training at any time.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can we test PixelGo with our real hotel rooms before committing?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Yes, we offer an unrestricted 14-day free trial.</strong> No credit card or upfront deposit is required. You get access to the full enterprise suite: front desk PMS, restaurant POS, mobile housekeeping app, thermal printing, and GST folio billing. If you decide PixelGo isn't the right fit, you can export your data and walk away with zero obligations.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How do we get started right now?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Click <a href="{{ route('vendor.request') }}" class="text-primary fw-bold">Start 14-Day Free Trial</a>, enter your hotel name, contact phone number, and city. Your property workspace is created within 60 seconds, and our onboarding team will reach out via WhatsApp to guide your setup.</p>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- ================= TAB 2: HOTEL FRONT DESK & PMS ================= -->
                <div class="faq-module-pane" id="tab-hotel">
                    <div class="module-intro-card">
                        <div class="module-header-tag text-primary"><i class="las la-concierge-bell"></i> FRONT DESK EXCELLENCE</div>
                        <h2>Hotel Front Desk &amp; PMS Operations FAQs</h2>
                        <p>Tape charts, under-45-second check-ins, hourly bookings, Aadhaar OCR, and cashier shift audits.</p>
                    </div>

                    <div class="astryx-accordion-stack">
                        <details class="faq-accordion-item" open>
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does digital Aadhaar / Passport OCR scanning achieve 45-second check-in?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>When a walk-in guest arrives, receptionists simply hold the guest's ID (Aadhaar Card, Passport, Voter ID, or Driving License) in front of their smartphone camera or desktop webcam. PixelGo's neural OCR engine extracts:</p>
                                <ul>
                                    <li>Full Legal Name and Age / Date of Birth</li>
                                    <li>Residential Address, City, State, and PIN code</li>
                                    <li>Government ID Number and scanned photo copy</li>
                                </ul>
                                <p class="mb-0">Manual data entry is completely eliminated, reducing registration time from 4 minutes to under 45 seconds while guaranteeing 100% compliance with local police reporting standards.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How are Bureau of Immigration C-Form police reports compiled for foreign guests?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Whenever a foreign passport holder checks in, PixelGo prompts for visa type, visa number, issuing country, and next destination. The system auto-compiles the statutory <strong>Bureau of Immigration Form-C</strong> format. Receptionists can export the exact XML or CSV file ready for immediate 1-click submission to the BoI official portal (boic.gov.in).</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does the "Triple-Threat" booking engine handle hourly transit stays?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Standard legacy hotel software only supports overnight stays (12:00 PM check-in to 11:00 AM check-out). PixelGo's Triple-Threat engine allows properties near airports, highways, and railway hubs to sell the exact same room inventory across three distinct modes:</p>
                                <ul>
                                    <li><strong>Daily Stays:</strong> Traditional 24-hour night reservations with standard checkout rules.</li>
                                    <li><strong>Hourly Transit Blocks:</strong> 3-hour, 6-hour, or 12-hour micro-stays with automated 30-minute housekeeping turnaround cleaning timers. One room can be sold 2 to 3 times in a single day!</li>
                                    <li><strong>Monthly Long-Term Stays:</strong> Flexible multi-week contracts with automated recurring weekly or monthly GST invoicing.</li>
                                </ul>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does cashier shift balancing eliminate front-desk money leakage?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>At the end of every 8-hour shift, cashiers are required to trigger a mandatory Shift Close protocol. PixelGo aggregates:</p>
                                <ul>
                                    <li>Physical cash collected at the counter</li>
                                    <li>Credit/Debit card EDC terminal settlements</li>
                                    <li>UPI QR and payment gateway transactions</li>
                                    <li>Corporate credit folios (Direct Billing)</li>
                                    <li>Any supervisor PIN-authorized discounts or voids</li>
                                </ul>
                                <p class="mb-0">If cash counted does not match system logs down to the exact rupee, PixelGo flags a red discrepancy alert on the Owner Hub before allowing the shift to close.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can housekeeping staff update room cleanliness status from their mobile phones?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Yes, via the PixelGo Mobile Housekeeping PWA.</strong> When a guest checks out, front desk flags the room "Dirty". Housekeeping staff receive an instant push notification on their Android/iOS phone. After cleaning and restocking linens, the floor boy uploads a mandatory photo and taps "Mark Clean". The Front Desk Room Tape Rack updates instantly without needing intercom calls.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does split-folio billing work for corporate B2B corporate guests?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>For business travelers where the company pays for the room tariff while the guest personally covers food, alcohol, and laundry, PixelGo supports <strong>1-click Folio Splitting</strong>. The master room tariff generates an official B2B GST tax invoice billed to the company's GSTIN, while incidental expenses split into a separate personal receipt settled via personal UPI or card.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How do we handle early check-ins, late check-outs, and day-use charges?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>PixelGo allows configurable early check-in and late check-out fee rules (e.g. 25% or 50% tariff surcharge for departures past 2:00 PM). Front desk staff can add the fee with one click, or apply a manager override PIN if waiving the charge for VIP guests.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can we block rooms for maintenance, painting, or seasonal repairs?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Yes. Front desk can mark any room as <strong>Out of Order (OOO)</strong> or <strong>Out of Service (OOS)</strong> with scheduled start and end dates and mandatory maintenance reason notes. Blocked rooms are automatically removed from hotel available inventory and synchronized to OTA channels to prevent accidental overbooking.</p>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- ================= TAB 3: RESTAURANT POS & KITCHEN KOT ================= -->
                <div class="faq-module-pane" id="tab-resto">
                    <div class="module-intro-card">
                        <div class="module-header-tag text-green"><i class="las la-utensils"></i> FOOD &amp; BEVERAGE SPEED</div>
                        <h2>Restaurant POS &amp; Kitchen Order Ticketing FAQs</h2>
                        <p>Waiter mobile ordering, multi-station thermal KOT routing, room service auto-posting, and table management.</p>
                    </div>

                    <div class="astryx-accordion-stack">
                        <details class="faq-accordion-item" open>
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does waiter mobile ordering route KOT tickets to specific kitchen thermal printers?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Waiters punch table orders directly into the PixelGo Mobile POS App on any Android/iOS smartphone or tablet. The system instantly evaluates menu item categories and splits the order docket over Wi-Fi/Bluetooth to designated stations:</p>
                                <ul>
                                    <li>Tandoor &amp; Starters &rarr; Prints at the Tandoor Station Thermal Printer</li>
                                    <li>Main Course &amp; Breads &rarr; Prints at the Main Curry Kitchen Thermal Printer</li>
                                    <li>Mocktails &amp; Desserts &rarr; Prints at the Beverage &amp; Service Bar Thermal Printer</li>
                                </ul>
                                <p class="mb-0">Orders are routed in less than 1.5 seconds, eliminating handwritten paper slips and miscommunication between service staff and chefs.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does room service auto-posting eliminate unbilled food charges at hotel checkout?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>When a resident hotel guest orders in-room dining, the room service attendant taps "Post to Room Folio". PixelGo verifies that the room is actively checked-in, captures the guest's digital signature on the waiter's phone, and <strong>instantly posts the itemized food charge to the room folio</strong>. Front desk receptionists cannot checkout a guest without settling all pending room service orders.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can we configure different price tiers for Dine-In, Room Service, and Takeaway?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Yes. PixelGo supports multi-channel price lists. You can define a base rate for restaurant dine-in tables, a +15% surcharge for in-room dining room service, and special discounted rates for takeaway orders, all managed from a single unified master menu catalog.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does Table QR Code digital self-ordering work for guests?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Every restaurant table or hotel room desk receives a unique dynamic QR code. Guests scan the QR with their smartphone camera without downloading any app. They browse rich photos of your menu, select spice levels, add chef instructions, and submit orders directly to the kitchen. Waiters receive an instant chime notification to approve or dispatch.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can restaurant captains transfer items between tables or merge bills?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Yes. With simple drag-and-drop actions, captains can transfer specific items from Table 2 to Table 4, split a single table bill equally among multiple patrons, or merge two adjacent tables when a large group sits together.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Does PixelGo support Kitchen Display System (KDS) screens?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Yes. In addition to thermal paper KOT printing, kitchen staff can view active ticket queues on any inexpensive Android tablet or smart TV screen. Orders are color-coded by waiting time (Green &lt; 10 min, Orange 10-20 min, Red &gt; 20 min) so head chefs can identify bottlenecks instantly.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does raw recipe ingredient stock decrement work?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>PixelGo features a built-in Recipe &amp; Food Costing engine. When a kitchen prepares a portion of "Paneer Butter Masala", the system automatically decrements 200g of Paneer, 50ml of Cream, and 30g of Butter from your central kitchen raw store, enabling daily food cost variance audits.</p>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- ================= TAB 4: BAR & LIQUOR SYSTEM ================= -->
                <div class="faq-module-pane" id="tab-bar">
                    <div class="module-intro-card">
                        <div class="module-header-tag text-purple"><i class="las la-cocktail"></i> LIQUOR CONTROL &amp; AUDIT</div>
                        <h2>Bar &amp; Liquor Peg Inventory FAQs</h2>
                        <p>30ml/60ml peg shrinkage auditing, state excise register compliance, bottle breakages, and minibar tracking.</p>
                    </div>

                    <div class="astryx-accordion-stack">
                        <details class="faq-accordion-item" open>
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does PixelGo audit liquor inventory down to 30ml and 60ml peg measures?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Every 750ml spirit bottle is converted by PixelGo into exact unit measures: <strong>25 standard 30ml pegs</strong> (or 12.5 large 60ml pegs). When a drink or cocktail recipe is punched at the bar POS terminal, PixelGo instantly decrements bottle volume in real time.</p>
                                <p class="mb-0">At shift handover, supervisors weigh open bottles on digital precision scales or inspect dipstick graduation marks against system-expected stock to pinpoint exact unrecorded liquor shrinkage down to the milliliter.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How are complimentary drinks, spills, and bottle breakages logged?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Bartenders cannot erase or void drinks. Any complimentary pour (e.g. VIP guest welcome drink) requires a manager PIN override with a mandatory justification note. Broken bottles or draft beer line wash wastage are logged under specialized excise wastage heads so your book stock always reconciles with physical cellar stock.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Does PixelGo generate State Excise Daily Liquor Registers (e.g. FL-9 / Form 6)?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Yes.</strong> PixelGo automatically compiles statutory State Excise Daily Brand-wise Sales Registers (opening stock, daily receipts from bonded warehouse, daily sales in bulk liters, and closing balance). Reports format to official state excise requirements, saving bar managers 2 hours of manual ledger bookkeeping every evening.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can bar drinks be charged directly to a hotel room folio?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Yes. Bartenders select "Charge to Room", enter the room number, and verify the primary guest name. The beverage charge posts to the room folio with statutory state VAT/liquor tax broken out separately from hotel room SAC 9963 GST charges.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does in-room minibar inspection and restocking work?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Housekeeping staff perform a daily 30-second minibar check on their mobile app. If a guest consumed two beers and an imported chocolate, the housekeeper ticks the items, and the charges immediately post to the front-desk room folio before the guest arrives for checkout.</p>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- ================= TAB 5: BANQUETS & EVENTS ================= -->
                <div class="faq-module-pane" id="tab-banquet">
                    <div class="module-intro-card">
                        <div class="module-header-tag text-pink"><i class="las la-glass-cheers"></i> EVENT MANAGEMENT</div>
                        <h2>Banquets, Weddings &amp; BEO Schedule FAQs</h2>
                        <p>Banquet Event Orders (BEOs), hall slot double-booking prevention, per-plate catering, and installment tokens.</p>
                    </div>

                    <div class="astryx-accordion-stack">
                        <details class="faq-accordion-item" open>
                            <summary class="faq-accordion-header">
                                <span class="q-title">How are Banquet Event Orders (BEO) generated for weddings and corporate conferences?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Banquet managers select the reserved event venue (e.g. Grand Ballroom, Royal Lawn) on the visual event calendar. They configure:</p>
                                <ul>
                                    <li>Per-plate catering menus (Welcome drinks, Starters, Main Course, Live Dessert counters)</li>
                                    <li>Seating layouts (Theater, Cluster, Round Table, U-Shape)</li>
                                    <li>Audio/Visual and staging requirements (LED walls, DJ console, Projectors)</li>
                                    <li>Payment installment milestones and security caution deposits</li>
                                </ul>
                                <p class="mb-0">PixelGo auto-generates a multi-page, branded BEO document with digital client signatures and distributes individual operational checklists to the kitchen head chef, banquet captain, and housekeeping teams.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does PixelGo prevent double-booking of banquet halls?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>The banquet visual schedule prevents any time conflicts. Halls can be reserved by morning slot (8:00 AM - 3:00 PM), evening slot (6:00 PM - 12:00 AM), or full-day block. A mandatory 2-hour turnaround buffer is enforced between slots for teardown, cleaning, and next-event setup.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can we track advance token payments and staggered installment payment schedules?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Yes. Weddings and large events typically involve a 25% booking advance token, a 50% food tasting milestone, and final 25% balance settlement on event day. PixelGo sends automated WhatsApp payment reminders with UPI payment links to the event host before each milestone date.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does GST invoicing work when an event includes both hall rental and food catering?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>PixelGo automatically applies statutory Indian composite GST tax rules: hall space rental falls under SAC 9972/9983, while outdoor catering falls under SAC 996331 (5% without ITC or 18% with ITC). Invoices format tax heads cleanly for corporate input tax credit compliance.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can banquet guests also book room blocks under a unified wedding folio?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Yes. You can link a group room block (e.g. 20 rooms for the groom's family) directly to the master Banquet Event folio, allowing the event host to settle room tariffs and banquet food under a single consolidated master bill.</p>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- ================= TAB 6: CHANNEL MANAGER & OTAS ================= -->
                <div class="faq-module-pane" id="tab-ota">
                    <div class="module-intro-card">
                        <div class="module-header-tag text-blue"><i class="las la-globe"></i> 2-WAY DISTRIBUTION</div>
                        <h2>Channel Manager &amp; Direct Booking Engine FAQs</h2>
                        <p>2-way API synchronization with MakeMyTrip, Goibibo, Booking.com, Agoda, and 0% commission direct bookings.</p>
                    </div>

                    <div class="astryx-accordion-stack">
                        <details class="faq-accordion-item" open>
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does the 2-way channel manager prevent double-bookings?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>PixelGo's 2-way channel manager connects directly via API with major online travel agencies including <strong>MakeMyTrip, Goibibo, Booking.com, Agoda, and Airbnb</strong>.</p>
                                <p>The moment a walk-in guest checks in at your front desk or a direct booking is confirmed on your website, PixelGo <strong>instantly decrements room inventory across all connected OTAs in under 3 seconds</strong>, making double bookings technically impossible.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can we push rate updates and dynamic seasonal pricing to all OTAs in one click?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Yes. Instead of logging into 5 different extranets separately, you update your room rate on PixelGo's central rate grid once. The updated pricing synchronizes automatically across MakeMyTrip, Booking.com, and Agoda simultaneously.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Do you provide a direct booking engine for our hotel's website? Are there any commissions?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Yes, every hotel gets a branded direct booking engine with 0% commission.</strong> Guests visiting your website or Instagram profile can view live room availability, select stay dates, and pay instantly via UPI or card. You pay zero commission fees on direct reservations.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How do OTA booking cancellations and modifications sync with PixelGo?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>If a guest cancels or alters their dates on MakeMyTrip or Booking.com, PixelGo receives the cancellation webhook immediately, releases the dates on your tape chart, and marks the room available for front desk walk-ins.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can we set minimum stay restrictions and closed-to-arrival rules for holiday peaks?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Yes. For long weekends, Diwali, or New Year peaks, you can configure Minimum Length of Stay (MLOS) rules (e.g. minimum 2 nights) and Closed to Arrival (CTA) restrictions that push directly to all OTA channels.</p>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- ================= TAB 7: PRICING, GST & BILLING ================= -->
                <div class="faq-module-pane" id="tab-pricing">
                    <div class="module-intro-card">
                        <div class="module-header-tag text-warning"><i class="las la-tags"></i> TRANSPARENT PRICING</div>
                        <h2>Pricing, GST &amp; Subscription Billing FAQs</h2>
                        <p>Flat monthly pricing, zero per-room penalties, off-season pause policy, and statutory SAC 9963 GST tax rules.</p>
                    </div>

                    <div class="astryx-accordion-stack">
                        <details class="faq-accordion-item" open>
                            <summary class="faq-accordion-header">
                                <span class="q-title">Are there any per-room penalties, commission cuts, or hidden transaction charges?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>None whatsoever.</strong> PixelGo operates on a transparent, flat monthly subscription model (₹1,999/month). Unlike traditional legacy vendors who charge ₹80 to ₹150 per room per month or take 2% to 3% cuts on your bookings, PixelGo charges the exact same flat fee whether your property has 8 rooms or 50 rooms. You keep 100% of your guest revenues.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does the "Pause While Closed" off-season policy work for seasonal resorts?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>If your property operates seasonally (such as a hill station resort during monsoons or a beach stay during off-season) or closes for scheduled renovations, <strong>your subscription automatically pauses</strong>. You pay zero software fees while closed and resume seamlessly when your doors reopen. Unused prepaid subscription balances are credited, never forfeited.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">How does Indian GST calculation work for room tariffs across tax slabs?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>PixelGo automatically applies statutory Indian SAC 9963 GST tax rules based on declared room tariffs:</p>
                                <ul>
                                    <li>Room Tariff up to ₹1,000 / night &rarr; 0% GST (Exempt)</li>
                                    <li>Room Tariff ₹1,001 to ₹7,500 / night &rarr; 12% GST (CGST 6% + SGST 6%)</li>
                                    <li>Room Tariff above ₹7,500 / night &rarr; 18% GST (CGST 9% + SGST 9%)</li>
                                </ul>
                                <p class="mb-0">For corporate guests, the invoice captures purchaser company GSTIN and state tax jurisdiction code for seamless Input Tax Credit (ITC) reconciliation.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Which payment methods are accepted for PixelGo subscriptions?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>We support all major Indian business payment modes including <strong>UPI AutoPay, Net Banking (all major national and private banks), RuPay, Visa, MasterCard, and Corporate GST Invoicing</strong>. Official GST invoices with your property's GSTIN are generated automatically on every billing cycle.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can we cancel anytime? How do refunds work on prepaid annual plans?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Yes, you can cancel your subscription at any time directly from your Owner Hub with zero cancellation penalties. If you prepaid on a discounted quarterly or annual plan and decide to cancel early, all unused full months are refunded back to your source bank account within 5 to 7 business days.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">What happens to our hotel data if we decide to cancel?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>Your data belongs strictly to you. Upon cancellation, you can export your entire database (guest profiles, financial folios, KOT sales registers, tax invoices, and room history) into clean Excel/CSV spreadsheets with a single click.</p>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- ================= TAB 8: HARDWARE & SECURITY ================= -->
                <div class="faq-module-pane" id="tab-security">
                    <div class="module-intro-card">
                        <div class="module-header-tag text-teal"><i class="las la-shield-alt"></i> HARDWARE &amp; COMPLIANCE</div>
                        <h2>Hardware, Printers &amp; Data Security FAQs</h2>
                        <p>Thermal printer drivers (58mm/80mm), offline network resiliency, DPDP Act 2023 compliance, and access controls.</p>
                    </div>

                    <div class="astryx-accordion-stack">
                        <details class="faq-accordion-item" open>
                            <summary class="faq-accordion-header">
                                <span class="q-title">What thermal receipt and KOT printers work with PixelGo?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>PixelGo works natively with all standard 58mm and 80mm ESC/POS thermal printers.</strong> No proprietary hardware locks or dongles needed. Supported connection types include:</p>
                                <ul>
                                    <li>USB Direct Cable &bull; Ethernet (LAN / Network IP)</li>
                                    <li>Bluetooth Wireless (ideal for mobile waiter tablets) &bull; Wi-Fi Network Printers</li>
                                </ul>
                                <p class="mb-0">Compatible with all leading brands including TVS Electronics, Epson, NGX, Rugtek, Everycom, Posiflex, and generic Chinese ESC/POS thermal printers.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">What happens if our hotel broadband internet disconnects?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p>PixelGo features local offline cache persistence. If your broadband line drops, front desk staff can continue processing walk-in registrations, viewing room availability, issuing keys, and punching restaurant KOTs. When connectivity is restored, all offline actions synchronize seamlessly to the cloud database without conflicting numbers.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Where is our hotel financial and guest data hosted? Is it compliant with India's DPDP Act?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>All data is strictly hosted on encrypted cloud servers located within the sovereign territory of India (Mumbai region).</strong> We fully comply with the <strong>Digital Personal Data Protection (DPDP) Act 2023</strong> and Indian IT Act regulations. Data is secured with AES-256 encryption at rest and TLS 1.3 in transit, with automated daily offsite snapshots.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can staff members delete past bills or manipulate daily sales reports?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Zero unauthorized deletions.</strong> PixelGo enforces strict Role-Based Access Control (RBAC). Front desk receptionists and waiters cannot delete bills, edit settled cash receipts, or void KOTs without an authorized manager PIN. Every action, discount, and room status change is permanently recorded in the immutable Owner Audit Trail.</p>
                            </div>
                        </details>

                        <details class="faq-accordion-item">
                            <summary class="faq-accordion-header">
                                <span class="q-title">Can hotel owners monitor sales and room occupancy remotely from their personal phone?</span>
                                <i class="las la-angle-down accordion-arrow"></i>
                            </summary>
                            <div class="faq-accordion-body">
                                <p><strong>Yes, 24/7 real-time remote visibility.</strong> Property owners receive access to the <strong>PixelGo Owner Hub</strong> on their smartphone. You can monitor live room occupancy percentages, today's cash vs online collections, real-time restaurant KOT volume, and bar peg consumption from anywhere in the world.</p>
                            </div>
                        </details>
                    </div>
                </div>

            </main>
        </div>
    </div>
</section>

<!-- Bottom CTA Section -->
<section class="sec py-5" style="border-top:1px solid var(--line);background:#fafaf8;">
    <div class="wrap text-center">
        <div class="sec-head center mx-auto" style="max-width:680px;">
            <span class="astryx-chip chip-primary mb-2">RISK-FREE 14-DAY ONBOARDING</span>
            <h2 class="fw-bold mb-3">Ready to Experience PixelGo on Your Property?</h2>
            <p class="text-muted mb-4">Our onboarding specialists configure your rooms, connect your printers, and train your staff in under 2 hours.</p>
        </div>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('vendor.request') }}" class="btn-cta-primary">
                Start 14-Day Free Trial <i class="las la-arrow-right ms-1"></i>
            </a>
            <a href="https://wa.me/919109995511" target="_blank" class="btn-cta-secondary">
                <i class="lab la-whatsapp text-success me-1"></i> Chat with Onboarding Lead
            </a>
        </div>
        <p class="text-muted small mt-3 mb-0">No credit card required &bull; Free data migration &bull; Zero operational downtime</p>
    </div>
</section>

<style>
/* Astryx Design Tokens for FAQ Page */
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
    background: #ea580c;
    color: #ffffff;
    font-size: 0.68rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    letter-spacing: 0.04em;
}
.pill-text {
    color: #334155;
}

/* Instant Search Input */
.faq-search-box {
    display: flex;
    align-items: center;
    background: #ffffff;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 8px 16px;
    box-shadow: 0 4px 12px -2px rgba(0,0,0,0.06);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.faq-search-box:focus-within {
    border-color: #0284c7;
    box-shadow: 0 8px 20px -4px rgba(2, 132, 199, 0.15);
}
.search-icon {
    font-size: 1.3rem;
    color: #64748b;
    margin-right: 12px;
    flex-shrink: 0;
}
.faq-search-box input {
    border: none;
    outline: none;
    width: 100%;
    font-size: 0.96rem;
    color: #0f172a;
    background: transparent;
}
.faq-clear-btn {
    background: none;
    border: none;
    font-size: 1.4rem;
    color: #94a3b8;
    cursor: pointer;
    padding: 0 4px;
    line-height: 1;
}
.faq-clear-btn:hover { color: #0f172a; }
.faq-search-hint {
    font-size: 0.78rem;
    color: #94a3b8;
    margin-top: 6px;
    text-align: center;
}

/* Layout Grid */
.faq-layout-container {
    display: flex;
    gap: 32px;
    align-items: flex-start;
    margin-top: 10px;
}
@media (max-width: 991px) {
    .faq-layout-container {
        flex-direction: column;
    }
}

/* Sticky Sidebar */
.faq-sidebar {
    width: 320px;
    flex: none;
    position: sticky;
    top: 80px;
    z-index: 10;
}
@media (max-width: 991px) {
    .faq-sidebar {
        width: 100%;
        position: static;
    }
}
.faq-nav-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.04);
}
.faq-nav-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 8px 12px;
    border-bottom: 1px solid #f1f5f9;
    margin-bottom: 8px;
}
.nav-title {
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    color: #64748b;
}
.nav-count {
    font-size: 0.75rem;
    font-weight: 700;
    background: #f1f5f9;
    color: #334155;
    padding: 2px 8px;
    border-radius: 999px;
}

/* Tab Items */
.faq-category-list {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
@media (max-width: 991px) {
    .faq-category-list {
        display: flex;
        flex-direction: row;
        overflow-x: auto;
        padding-bottom: 8px;
        -webkit-overflow-scrolling: touch;
        gap: 8px;
    }
}
.faq-tab-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 10px 12px;
    background: none;
    border: 1px solid transparent;
    border-radius: 8px;
    font-size: 0.88rem;
    font-weight: 600;
    color: #334155;
    text-align: left;
    cursor: pointer;
    transition: all 0.15s ease;
    white-space: nowrap;
}
.faq-tab-item:hover {
    background: #f8fafc;
    color: #0f172a;
}
.faq-tab-item.active {
    background: #0f172a;
    color: #ffffff;
    border-color: #0f172a;
}
.faq-tab-item.active .tab-icon {
    color: #38bdf8 !important;
}
.faq-tab-item.active .tab-counter {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
}
.tab-label-group {
    display: flex;
    align-items: center;
    gap: 10px;
}
.tab-icon {
    font-size: 1.15rem;
    flex-shrink: 0;
}
.tab-counter {
    font-size: 0.72rem;
    font-weight: 700;
    background: #f1f5f9;
    color: #64748b;
    padding: 2px 7px;
    border-radius: 999px;
}

/* Sidebar CTA */
.faq-sidebar-cta {
    margin-top: 16px;
    background: #fff7ed;
    border: 1px solid #ffedd5;
    border-radius: 10px;
    padding: 16px;
}
.cta-kicker {
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.04em;
    color: #ea580c;
    display: block;
    margin-bottom: 4px;
}
.faq-sidebar-cta h5 {
    font-size: 0.95rem;
    font-weight: 700;
    color: #9a3412;
    margin-bottom: 6px;
}
.faq-sidebar-cta p {
    font-size: 0.82rem;
    color: #7c2d12;
    line-height: 1.45;
    margin-bottom: 12px;
}
.btn-sidebar-contact {
    display: inline-block;
    font-size: 0.82rem;
    font-weight: 700;
    color: #ffffff !important;
    background: #ea580c;
    padding: 7px 12px;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.15s ease;
}
.btn-sidebar-contact:hover {
    background: #c2410c;
}

/* Main Content Area */
.faq-main-content {
    flex: 1;
    min-width: 0;
}
.module-intro-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.03);
}
.module-header-tag {
    font-size: 0.75rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 8px;
}
.module-intro-card h2 {
    font-size: 1.5rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 6px;
}
.module-intro-card p {
    font-size: 0.92rem;
    color: #64748b;
    margin: 0;
}

/* Accordion Stack */
.astryx-accordion-stack {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.faq-accordion-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.faq-accordion-item[open] {
    border-color: #0284c7;
    box-shadow: 0 4px 12px -2px rgba(2, 132, 199, 0.08);
}
.faq-accordion-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 20px;
    font-size: 0.98rem;
    font-weight: 700;
    color: #0f172a;
    cursor: pointer;
    list-style: none;
    user-select: none;
    gap: 16px;
}
.faq-accordion-header::-webkit-details-marker { display: none; }
.q-title { line-height: 1.4; }
.accordion-arrow {
    font-size: 1.15rem;
    color: #64748b;
    transition: transform 0.25s ease, color 0.25s ease;
    flex-shrink: 0;
}
.faq-accordion-item[open] .accordion-arrow {
    transform: rotate(180deg);
    color: #0284c7;
}
.faq-accordion-body {
    padding: 0 20px 20px 20px;
    font-size: 0.9rem;
    color: #334155;
    line-height: 1.65;
    border-top: 1px solid #f1f5f9;
    padding-top: 16px;
}
.faq-accordion-body ul, .faq-accordion-body ol {
    padding-left: 20px;
    margin: 10px 0;
}
.faq-accordion-body li {
    margin-bottom: 6px;
}
.faq-step-list {
    padding-left: 18px;
    margin: 12px 0;
}
.faq-step-list li {
    margin-bottom: 8px;
}

/* Search Banner */
.search-result-banner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #e0f2fe;
    border: 1px solid #bae6fd;
    padding: 12px 18px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 0.88rem;
    color: #0369a1;
    font-weight: 600;
}
.search-reset-link {
    background: none;
    border: none;
    color: #0284c7;
    font-weight: 700;
    text-decoration: underline;
    cursor: pointer;
    font-size: 0.85rem;
}

/* Pane switching */
.faq-module-pane { display: none; }
.faq-module-pane.active { display: block; }

/* Colors */
.text-orange { color: #ea580c; }
.text-green { color: #16a34a; }
.text-purple { color: #9333ea; }
.text-pink { color: #db2777; }
.text-blue { color: #2563eb; }
.text-warning { color: #d97706; }
.text-teal { color: #0d9488; }

/* CTA Buttons */
.btn-cta-primary {
    background: #0284c7;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 1rem;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.15s ease;
}
.btn-cta-primary:hover { background: #0369a1; }
.btn-cta-secondary {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #0f172a !important;
    font-weight: 600;
    font-size: 1rem;
    padding: 12px 22px;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.15s ease;
}
.btn-cta-secondary:hover { background: #f8fafc; }
</style>

<script>
// Category Tab Switching
function switchFaqCategory(paneId, btn) {
    document.querySelectorAll('.faq-tab-item').forEach(function(b) {
        b.classList.remove('active');
    });
    btn.classList.add('active');

    document.querySelectorAll('.faq-module-pane').forEach(function(pane) {
        pane.classList.remove('active');
    });

    var target = document.getElementById(paneId);
    if (target) {
        target.classList.add('active');
    }

    // Clear search if switching manually
    var searchInput = document.getElementById('faqSearchInput');
    if (searchInput.value.trim() !== '') {
        clearFaqSearch();
    }
}

// Live Instant Search across all modules
function handleFaqSearch(query) {
    var q = query.toLowerCase().trim();
    var clearBtn = document.getElementById('faqClearBtn');
    var banner = document.getElementById('searchResultBanner');
    var countSpan = document.getElementById('searchResultCount');
    var hint = document.getElementById('faqSearchHint');

    if (!q) {
        clearFaqSearch();
        return;
    }

    clearBtn.style.display = 'block';

    // Show all panes during search
    document.querySelectorAll('.faq-module-pane').forEach(function(p) {
        p.style.display = 'block';
    });

    var matchCount = 0;
    var allItems = document.querySelectorAll('.faq-accordion-item');

    allItems.forEach(function(item) {
        var text = item.innerText.toLowerCase();
        if (text.includes(q)) {
            item.style.display = 'block';
            item.setAttribute('open', 'open');
            matchCount++;
        } else {
            item.style.display = 'none';
        }
    });

    banner.style.display = 'flex';
    countSpan.innerText = matchCount + ' matching question' + (matchCount === 1 ? '' : 's') + ' found for "' + query + '"';
    hint.innerText = 'Showing matches across all 8 modules';
}

function clearFaqSearch() {
    var searchInput = document.getElementById('faqSearchInput');
    searchInput.value = '';
    document.getElementById('faqClearBtn').style.display = 'none';
    document.getElementById('searchResultBanner').style.display = 'none';
    document.getElementById('faqSearchHint').innerText = 'Type any keyword to filter across all 8 modules instantly';

    // Restore pane display
    document.querySelectorAll('.faq-module-pane').forEach(function(p) {
        p.style.display = '';
    });

    // Restore all items
    document.querySelectorAll('.faq-accordion-item').forEach(function(item) {
        item.style.display = 'block';
    });

    // Activate the currently selected tab
    var activeBtn = document.querySelector('.faq-tab-item.active');
    if (activeBtn) {
        var tabId = activeBtn.getAttribute('data-tab');
        document.querySelectorAll('.faq-module-pane').forEach(function(p) {
            p.classList.remove('active');
        });
        var activePane = document.getElementById(tabId);
        if (activePane) activePane.classList.add('active');
    }
}
</script>
@endsection
