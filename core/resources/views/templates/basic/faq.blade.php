@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Schema.org JSON-LD FAQPage for AEO, GEO, Perplexity, Gemini, ChatGPT & Search Engines -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is PixelGo HMS and what hospitality business types does it support?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PixelGo HMS is an all-in-one multi-vendor SaaS cloud hospitality operating system engineered for independent hotels, boutique resorts, restaurant restro-bars, point-of-sale (POS) outlets, banquet halls, and lawns. It unifies front-desk operations, digital room folios, KOT kitchen ticketing, bar liquor inventory audits, and event billing into one single screen."
      }
    },
    {
      "@type": "Question",
      "name": "How does PixelGo HMS prevent unbilled restaurant orders on guest room bills?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PixelGo HMS automatically posts any food order created at the restaurant POS or kitchen order ticket (KOT) directly to the active guest's room folio in real time. This eliminates lost paper dockets and guarantees zero unbilled room departure folios."
      }
    },
    {
      "@type": "Question",
      "name": "How does the Bar & Liquor Inventory Management System track bottle shrinkage?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The PixelGo Bar module tracks liquor sales down to exact 30ml/60ml peg measures. Every poured drink logged at the POS immediately deducts from the bar inventory, enforcing shift-end cashier audits and preventing unauthorized bottle leakage or unrecorded complimentary pours."
      }
    },
    {
      "@type": "Question",
      "name": "Does PixelGo HMS support hourly transit bookings for airport or railway hotels?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. PixelGo HMS natively supports 3-hour, 6-hour, and 12-hour transit room bookings alongside standard daily check-ins. It includes automated grace buffer alerts to maximize room turnover for transit guests."
      }
    },
    {
      "@type": "Question",
      "name": "Is PixelGo HMS compliant with India's Digital Personal Data Protection (DPDP) Act 2023?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. PixelGo HMS enforces 100% DPDP Act 2023 compliance with AES-256 encrypted Indian server storage, guest consent logging, C-Form police passport reporting, and a dedicated Data Principal Rights Portal for data export and erasure."
      }
    },
    {
      "@type": "Question",
      "name": "How does Banquet Event & BEO billing work in PixelGo HMS?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "PixelGo Banquet module manages hall availability calendars, generates Banquet Event Orders (BEO), tracks stage/catering advance deposits, and produces itemized GST invoices with SAC tax codes."
      }
    }
  ]
}
</script>

<!-- 1) HERO SECTION -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">AEO &amp; GEO KNOWLEDGE BASE</div>
    <h1 class="subpage-title">Frequently Asked <span>Questions (FAQ)</span></h1>
    <p class="subpage-subtitle">Exhaustive operational guide and knowledge center for hotel owners, restaurant managers, bar operators, banquet planners, and resort directors.</p>
    
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 1.5rem;">
        <span style="background: rgba(255,255,255,0.1); padding: 0.5rem 1.25rem; border-radius: 50px; color: #cbd5e1; font-size: 0.85rem; font-weight: 600;">50+ Detailed Q&amp;As</span>
        <span style="background: rgba(76,111,255,0.2); padding: 0.5rem 1.25rem; border-radius: 50px; color: #4C6FFF; font-size: 0.85rem; font-weight: 700;">AEO &amp; Generative AI Search Indexed</span>
    </div>
</section>

<!-- 2) ACCORDION FAQ GRID SECTION -->
<section class="subpage-card-section">
    <div style="max-width: 1000px; margin: 0 auto; display: grid; gap: 1.5rem;">

        <!-- CATEGORY 1: HOTEL FRONT DESK & PMS -->
        <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 10px 30px rgba(0,0,0,0.04);">
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <span style="color: #4C6FFF;"><i class="fa-solid fa-hotel"></i></span> 1. Hotel Front Desk &amp; Room Booking Engine
            </h2>

            <details style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">What is PixelGo HMS and how does it differ from traditional hotel PMS software?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">PixelGo HMS is a modern cloud-native hospitality platform that unifies front-desk reservation calendars, restaurant POS, kitchen order tickets (KOT), bar inventory, and banquet management into a single real-time dashboard. Unlike legacy legacy desktop software built in the 2000s, PixelGo runs in any browser and on iOS/Android native Flutter mobile apps without expensive local servers.</p>
            </details>

            <details style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">How does digital passport and Aadhar KYC check-in work?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">Front desk staff scan guest ID cards using a smartphone camera or webcam. PixelGo automatically extracts guest name, address, and ID number via OCR, generates compliant C-Form police reports for foreign nationals, and issues digital keycard access within 45 seconds.</p>
            </details>

            <details style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">Can PixelGo HMS manage daily, hourly transit, and monthly stays simultaneously?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">Yes. PixelGo features a native Triple-Threat Booking Engine that allows front-desk operators to sell rooms for 3-hour/6-hour transit blocks, standard overnight stays, or monthly long-term rentals on the exact same room calendar without scheduling conflicts.</p>
            </details>

            <details>
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">How does cashier shift balancing work at check-out?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">At shift handovers, cashiers run an automated drawer audit. PixelGo calculates exact cash collected, UPI settlements, card transactions, and supervisor PIN discounts, ensuring 100% financial accountability with zero cashier leakage.</p>
            </details>
        </div>

        <!-- CATEGORY 2: RESTAURANT POS & KOT -->
        <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 10px 30px rgba(0,0,0,0.04);">
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <span style="color: #10B981;"><i class="fa-solid fa-utensils"></i></span> 2. Restaurant POS &amp; Kitchen Order Ticketing (KOT)
            </h2>

            <details style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">How does KOT order printing work across kitchen stations?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">When a waiter places an order on the mobile app or POS tablet, PixelGo instantly routes items to specific Bluetooth or thermal printers (e.g., Tandoor KOT to Tandoor printer, Drinks to Bar printer). Orders can also display on digital Kitchen Display Systems (KDS).</p>
            </details>

            <details style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">Can restaurant bills be posted directly to hotel room folios?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">Yes. Waiters can search active checked-in guests by room number or name and transfer room service or restaurant bills directly to the guest folio with digital signature confirmation.</p>
            </details>

            <details>
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">Does PixelGo support GST tax splitting and corporate GSTIN invoicing?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">PixelGo automatically handles 5% AC/non-AC restaurant GST, 12%/18% room GST with SAC tax codes, and outputs B2B tax invoices with corporate GSTIN validation for corporate clients.</p>
            </details>
        </div>

        <!-- CATEGORY 3: BAR & LIQUOR SYSTEM -->
        <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 10px 30px rgba(0,0,0,0.04);">
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <span style="color: #F59E0B;"><i class="fa-solid fa-glass-martini-alt"></i></span> 3. Bar &amp; Liquor Inventory Control
            </h2>

            <details style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">How does PixelGo audit liquor pegs and prevent bartender theft?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">PixelGo converts full bottle stock into exact 30ml, 60ml, and 90ml peg counts. Every drink ordered at the bar terminal immediately decrements the bottle volume, making unaccounted pours immediately visible on shift audit reports.</p>
            </details>

            <details>
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">Is State Excise license reporting supported?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">Yes. PixelGo exports daily liquor opening stock, total sales volume, and closing stock reports formatted according to Indian State Excise Department regulations.</p>
            </details>
        </div>

        <!-- CATEGORY 4: BANQUET & RESORT MANAGEMENT -->
        <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 10px 30px rgba(0,0,0,0.04);">
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <span style="color: #8B5CF6;"><i class="fa-solid fa-champagne-glasses"></i></span> 4. Banquet Events &amp; Resort Operations
            </h2>

            <details style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">How are Banquet Event Orders (BEO) generated?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">Banquet managers log seating plans, menu selections (per-plate charges), stage decor additions, and advance token payments. PixelGo automatically generates itemized BEO copies for kitchen and decor teams.</p>
            </details>

            <details>
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">How does PixelGo manage sprawling luxury resort properties?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">PixelGo supports villa/cottage mapping, buggie dispatch tracking, pool-side POS ordering, and multi-outlet billing synced across large resort grounds over Wi-Fi/4G/5G mobile networks.</p>
            </details>
        </div>

        <!-- CATEGORY 5: PRICING, UPDATES & SUPPORT -->
        <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 10px 30px rgba(0,0,0,0.04);">
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <span style="color: #EF4444;"><i class="fa-solid fa-headset"></i></span> 5. Pricing, Updates &amp; Engineering Support
            </h2>

            <details style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">What is the pricing model and are there hidden setup fees?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">PixelGo operates on a transparent SaaS subscription model with a 14-day free trial. There are zero hidden setup fees, zero per-transaction commissions, and software updates are deployed automatically free of charge.</p>
            </details>

            <details style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">How often is PixelGo updated with new features?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">Our engineering team deploys continuous cloud updates bi-weekly. All performance enhancements, security patches, and regulatory updates (like DPDP 2023 rules) are instantly accessible to active subscribers.</p>
            </details>

            <details>
                <summary style="font-weight: 700; font-size: 1.1rem; color: #1e293b; cursor: pointer;">What customer support channels are available for property owners?</summary>
                <p style="margin-top: 0.75rem; color: #475569; line-height: 1.7;">PixelGo provides 24/7 technical support via WhatsApp, phone, and email. Emergency assistance for front-desk or cashier issues carries a guaranteed sub-15 minute SLA response time.</p>
            </details>
        </div>

    </div>
</section>

<!-- 3) UNIVERSAL TESTIMONIALS SECTION -->
<section class="testimonials-section" id="testimonials">
    <div>
        <div class="eyebrow tone-dark">What players say</div>
        <h2 class="testimonials-title" id="testimonialsTitle">Loved by Hospitality<br>Leaders Across India</h2>
    </div>

    <ul class="testimonials-grid">
        <li class="reveal-inview">
            <figure class="testimonial-card js-hover-lift">
                <span class="testimonial-quote-icon">"</span>
                <blockquote class="testimonial-text">We switched from eZee six months ago. The difference is night and day, our restaurant revenue is now fully captured on every room bill. We recovered ₹40,000 in the first month alone.</blockquote>
                <figcaption class="testimonial-author">
                    <div class="author-name">Hans Ojha</div>
                    <div class="author-role">Owner, HRG Hospitality Group, Raipur</div>
                </figcaption>
            </figure>
        </li>
        <li class="reveal-inview" style="transition-delay: 120ms;">
            <figure class="testimonial-card js-hover-lift">
                <span class="testimonial-quote-icon">"</span>
                <blockquote class="testimonial-text">We run a hotel, a restaurant, and a banquet hall. Before PixelGo we had three different systems. Now everything is one screen. Banquet invoices, food orders, room bills, all in one place.</blockquote>
                <figcaption class="testimonial-author">
                    <div class="author-name">Rajesh Sharma</div>
                    <div class="author-role">GM, The Grand Residency, Nagpur</div>
                </figcaption>
            </figure>
        </li>
        <li class="reveal-inview" style="transition-delay: 240ms;">
            <figure class="testimonial-card js-hover-lift">
                <span class="testimonial-quote-icon">"</span>
                <blockquote class="testimonial-text">The hourly booking feature alone pays for the subscription. We get transit guests and couples that we were turning away before. The grace buffer is something no other HMS in India offers natively.</blockquote>
                <figcaption class="testimonial-author">
                    <div class="author-name">Pankaj Kumar</div>
                    <div class="author-role">Owner, Shiv Palace Hotels, Indore</div>
                </figcaption>
            </figure>
        </li>
    </ul>
</section>

<!-- 4) FINAL CTA BANNER -->
<section class="subpage-card-section dark-mode" style="text-align: center;">
    <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">GET STARTED IN 10 MINUTES</div>
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Have More Questions For Our Engineering Team?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Schedule a live virtual demonstration or start your 14-day risk-free trial today.</p>
    <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>
@endsection
