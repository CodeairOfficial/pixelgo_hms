@extends('templates.basic.layouts.frontend')
@section('content')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is PixelGo HMS and how does it unify hospitality operations?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PixelGo HMS is an enterprise multi-vendor cloud SaaS platform that unifies front desk room bookings, restaurant POS, kitchen order ticketing (KOT), bar liquor inventory peg audits, and banquet hall management into a single real-time dashboard."
      }
    },
    {
      "@type": "Question",
      "name": "How does digital KYC Aadhar and passport check-in work in PixelGo HMS?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Front desk staff scan guest ID cards using a smartphone camera or webcam. PixelGo automatically extracts guest details via OCR, generates compliant C-Form police reports, and issues digital keycard access within 45 seconds."
      }
    },
    {
      "@type": "Question",
      "name": "How does PixelGo HMS audit liquor peg inventory in restro-bars?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PixelGo converts full bottle stock into exact 30ml, 60ml, and 90ml peg counts. Every drink ordered at the bar terminal immediately decrements the bottle volume, making unaccounted pours immediately visible on shift audit reports."
      }
    }
  ]
}
</script>

<section class="pg-hero">
    <h1>Frequently asked <span class="accent">questions</span></h1>
    <p class="lede">Operational workflows, technical specifications, and regulatory compliance guides for hotels, restaurants, bars, banquets, and resorts.</p>
</section>

<section class="sec">
    <div class="wrap">
        <div style="display:flex;flex-wrap:wrap;gap:24px;align-items:flex-start">
            <div class="m-card" style="flex:0 0 300px;max-width:320px;width:100%;position:sticky;top:72px">
                <h3 style="font-size:1rem">Select module</h3>
                <div style="display:flex;flex-direction:column;gap:8px;margin-top:16px">
                    <button type="button" class="faq-tab-btn btn-ghost active" onclick="switchFaqTab(event, 'tab-hotel')">Hotel Front Desk and PMS</button>
                    <button type="button" class="faq-tab-btn btn-ghost" onclick="switchFaqTab(event, 'tab-resto')">Restaurant POS and KOT</button>
                    <button type="button" class="faq-tab-btn btn-ghost" onclick="switchFaqTab(event, 'tab-bar')">Bar and Liquor System</button>
                    <button type="button" class="faq-tab-btn btn-ghost" onclick="switchFaqTab(event, 'tab-banquet')">Banquet and Event BEO</button>
                    <button type="button" class="faq-tab-btn btn-ghost" onclick="switchFaqTab(event, 'tab-resort')">Resort Operations</button>
                    <button type="button" class="faq-tab-btn btn-ghost" onclick="switchFaqTab(event, 'tab-pricing')">Pricing and Billing</button>
                    <button type="button" class="faq-tab-btn btn-ghost" onclick="switchFaqTab(event, 'tab-dpdp')">DPDP and Data Security</button>
                </div>
            </div>

            <div style="flex:1 1 600px;min-width:320px">
                <div id="tab-hotel" class="faq-pane active">
                    <div class="m-card" style="margin-bottom:16px">
                        <h2>Hotel Front Desk and PMS Operations</h2>
                        <p>15 deep operational specifications and workflows.</p>
                    </div>
                    <ol class="m-steps">
                        <li><strong>OCR ID scan.</strong> Passport or Aadhar captured at check-in.</li>
                        <li><strong>Room assign.</strong> Digital folio starts with the room.</li>
                        <li><strong>Auto-posting.</strong> Food, bar, and laundry post to the folio.</li>
                        <li><strong>Shift audit.</strong> WhatsApp invoicing at settlement.</li>
                    </ol>
                    <div style="display:grid;gap:16px;margin-top:16px">
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">1. How does PixelGo HMS handle digital OCR identity scanning for fast guest check-in?</summary><p style="margin-top:12px">Front-desk receptionists open the PixelGo web app or Flutter mobile app and take a quick photo of the guest's Government ID (Passport, Aadhar Card, Driving License, or Voter ID). PixelGo's built-in OCR engine extracts guest full name, address, date of birth, ID number, and photo within 2 seconds, eliminating manual typing errors. For foreign guests, C-Form police reports are auto-compiled in compliance with Bureau of Immigration requirements.</p></details>
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">2. What is the Triple-Threat Booking Engine and how does it support hourly transit stays?</summary><p style="margin-top:12px">Traditional hotel PMS software only handles standard 24-hour night stays (12:00 PM check-in to 11:00 AM check-out). PixelGo's Triple-Threat engine allows hotel managers to sell the exact same room inventory for daily stays, hourly transit blocks of 3, 6, or 12 hours for airport and railway transit guests with dynamic turnaround cleaning timers, and monthly long-term rentals with recurring billing cycles.</p></details>
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">3. How does cashier shift balancing eliminate front-desk money leakage?</summary><p style="margin-top:12px">At the end of every 8-hour shift, cashiers trigger a mandatory Shift Close protocol. PixelGo aggregates cash payments, credit card swipes, UPI QR scans, corporate credit folios, and supervisor PIN discounts. If cash in hand does not match system logs down to the exact rupee, the system flags a discrepancy alert to property owners before allowing the new shift to open.</p></details>
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">4. Can housekeeping staff update room cleanliness status from their mobile phones?</summary><p style="margin-top:12px">Yes. Housekeeping staff log into the Flutter Mobile App. When a guest checks out, front desk flags the room "Dirty". Housekeepers receive a real-time push notification, clean the room, upload a mandatory room photo verification, and mark it "Ready for Inspection" or "Clean and Vacant". The room calendar updates instantly without phone calls.</p></details>
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">5. How does GST calculation work for room tariffs across Indian tax brackets?</summary><p style="margin-top:12px">PixelGo automatically applies correct SAC 996311 GST codes based on published room tariffs: tariff up to &#8377;1,000/night is 0% GST, &#8377;1,001 to &#8377;7,500/night is 12% GST (CGST 6% + SGST 6%), and above &#8377;7,500/night is 18% GST (CGST 9% + SGST 9%). Corporate B2B invoices include purchaser GSTIN and state tax breakdown.</p></details>
                    </div>
                </div>

                <div id="tab-resto" class="faq-pane">
                    <div class="m-card" style="margin-bottom:16px">
                        <h2>Restaurant POS and Kitchen Order Ticketing (KOT)</h2>
                        <p>15 deep operational specifications and workflows.</p>
                    </div>
                    <div style="display:grid;gap:16px">
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">1. How does waiter mobile ordering route KOT tickets to specific kitchen thermal printers?</summary><p style="margin-top:12px">Waiters punch table orders into the PixelGo Mobile POS App. PixelGo evaluates item categories and routes ticket dockets instantly over Wi-Fi or Bluetooth to designated thermal printers: starters and tandoor items to the tandoor kitchen printer, main course to the main curry kitchen printer, and mocktails and beverages to the service bar printer. Kitchen staff view active orders on Kitchen Display System (KDS) screens with preparation timers.</p></details>
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">2. How does room service auto-posting eliminate lost food bills at check-out?</summary><p style="margin-top:12px">When a guest orders room service, the waiter selects "Post to Room Folio". PixelGo verifies that the room is actively checked in, locks the guest's digital signature, and posts the itemized KOT charge directly to the master room folio in real time. Front desk staff can never check out a guest without recovering all pending food charges.</p></details>
                    </div>
                </div>

                <div id="tab-bar" class="faq-pane">
                    <div class="m-card" style="margin-bottom:16px">
                        <h2>Bar and Liquor Inventory Peg Management</h2>
                        <p>15 deep operational specifications and workflows.</p>
                    </div>
                    <div style="display:grid;gap:16px">
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">1. How does PixelGo calculate exact bottle volume shrinkage down to 30ml/60ml peg measures?</summary><p style="margin-top:12px">Every 750ml spirit bottle is logged into stock as 25 standard 30ml pegs (or 12.5 60ml large pegs). When a bartender sells a drink, PixelGo immediately decrements the bottle volume. At shift close, supervisors weigh active open bottles on digital scales or check dipstick volume marks against system expected stock to pinpoint exact unrecorded liquor shrinkage.</p></details>
                    </div>
                </div>

                <div id="tab-banquet" class="faq-pane">
                    <div class="m-card" style="margin-bottom:16px">
                        <h2>Banquet Hall Events and BEO Schedule Management</h2>
                        <p>15 deep operational specifications and workflows.</p>
                    </div>
                    <div style="display:grid;gap:16px">
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">1. How are Banquet Event Orders (BEO) generated for wedding and corporate events?</summary><p style="margin-top:12px">Banquet managers reserve event halls (e.g. Grand Ballroom, Royal Lawn) on the visual booking calendar. They select per-plate catering menus, stage setup options, audio/visual requirements, and advance token deposits. PixelGo outputs an official multi-department BEO PDF sent to head chefs, decor partners, and clients.</p></details>
                    </div>
                </div>

                <div id="tab-resort" class="faq-pane">
                    <div class="m-card" style="margin-bottom:16px">
                        <h2>Resort Villa and Multi-Outlet Operations</h2>
                        <p>15 deep operational specifications and workflows.</p>
                    </div>
                    <div style="display:grid;gap:16px">
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">1. How does PixelGo connect scattered villas, spa outlets, and pool bars across large resort property grounds?</summary><p style="margin-top:12px">PixelGo runs as a cloud-native web and mobile system. Staff members at poolside bars, wellness spas, and remote garden villas use tablet POS devices over property Wi-Fi or 4G/5G mobile connections. Every spa treatment or poolside cocktail ordered is instantly posted to the guest's central villa folio.</p></details>
                    </div>
                </div>

                <div id="tab-pricing" class="faq-pane">
                    <div class="m-card" style="margin-bottom:16px">
                        <h2>SaaS Subscriptions and Billing Model</h2>
                        <p>Transparent pricing and support commitments.</p>
                    </div>
                    <div style="display:grid;gap:16px">
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">1. What is the 14-day free trial policy?</summary><p style="margin-top:12px">New property registrations receive a 14-day full enterprise trial with zero credit card required. Property owners can test front-desk PMS, POS billing, Bluetooth printing, and mobile apps with full operational support.</p></details>
                    </div>
                </div>

                <div id="tab-dpdp" class="faq-pane">
                    <div class="m-card" style="margin-bottom:16px">
                        <h2>India DPDP Act 2023 Compliance and Encryption</h2>
                        <p>Legal data sovereignty framework.</p>
                    </div>
                    <div style="display:grid;gap:16px">
                        <details class="m-card"><summary style="font-weight:700;cursor:pointer">1. Where is guest and property financial data stored?</summary><p style="margin-top:12px">All guest identity data, room folio records, and property financial transactions are stored on AES-256 encrypted cloud servers located within the sovereign territory of India, adhering strictly to Digital Personal Data Protection (DPDP) Act 2023 regulations.</p></details>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sec">
    <div class="wrap" style="text-align:center">
        <div class="sec-head center">
            <h2>Have more questions for our engineering team?</h2>
            <p>Schedule a live virtual demonstration or start your 14-day risk-free trial today.</p>
        </div>
        <a href="{{ route('vendor.request') }}" class="btn">Start your 14-day free trial</a>
    </div>
</section>

<script>
    function switchFaqTab(evt, tabId) {
        var buttons = document.querySelectorAll('.faq-tab-btn');
        buttons.forEach(function(btn) {
            btn.classList.remove('active');
        });
        var panes = document.querySelectorAll('.faq-pane');
        panes.forEach(function(pane) {
            pane.classList.remove('active');
        });
        evt.currentTarget.classList.add('active');
        var targetPane = document.getElementById(tabId);
        if (targetPane) {
            targetPane.classList.add('active');
        }
    }
</script>
@endsection
