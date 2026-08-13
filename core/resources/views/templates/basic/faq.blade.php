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

<!-- 1) HERO SECTION -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">ENTERPRISE KNOWLEDGE BASE &amp; AEO DIRECTORY</div>
    <h1 class="subpage-title">Frequently Asked <span>Questions &amp; Knowledge Base</span></h1>
    <p class="subpage-subtitle">Exhaustive operational workflows, technical specifications, and regulatory compliance guides for hotels, restaurants, bars, banquets, and resorts.</p>
    
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 1.5rem;">
        <span style="background: rgba(255,255,255,0.1); padding: 0.5rem 1.25rem; border-radius: 50px; color: #cbd5e1; font-size: 0.85rem; font-weight: 600;">100+ Operational Q&amp;As</span>
        <span style="background: rgba(76,111,255,0.2); padding: 0.5rem 1.25rem; border-radius: 50px; color: #4C6FFF; font-size: 0.85rem; font-weight: 700;">AEO &amp; Generative Engine Indexed</span>
    </div>
</section>

<!-- 2) VERTICAL TABBED FAQ INTERFACE -->
<section class="subpage-card-section" style="background: transparent; padding: 0 1.5rem 4rem 1.5rem;">
    <div style="max-width: 1320px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 2rem; align-items: flex-start;">
        
        <!-- LEFT COLUMN: Vertical Navigation Tabs Sidebar -->
        <div style="flex: 0 0 300px; max-width: 320px; width: 100%; background: #ffffff; padding: 1.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 10px 30px rgba(0,0,0,0.04); position: sticky; top: 90px;">
            <h3 style="font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #64748b; margin-bottom: 1rem; padding-left: 0.5rem;">
                Select Module
            </h3>

            <div class="faq-nav-tabs" style="display: flex; flex-direction: column; gap: 0.5rem;">
                <button type="button" class="faq-tab-btn active" onclick="switchFaqTab(event, 'tab-hotel')" style="text-align: left; padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid transparent; font-weight: 700; font-family: inherit; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: all 0.25s ease;">
                    <span style="font-size: 1.2rem;">🏨</span> Hotel Front Desk &amp; PMS
                </button>
                <button type="button" class="faq-tab-btn" onclick="switchFaqTab(event, 'tab-resto')" style="text-align: left; padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid transparent; font-weight: 700; font-family: inherit; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: all 0.25s ease;">
                    <span style="font-size: 1.2rem;">🍽️</span> Restaurant POS &amp; KOT
                </button>
                <button type="button" class="faq-tab-btn" onclick="switchFaqTab(event, 'tab-bar')" style="text-align: left; padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid transparent; font-weight: 700; font-family: inherit; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: all 0.25s ease;">
                    <span style="font-size: 1.2rem;">🍸</span> Bar &amp; Liquor System
                </button>
                <button type="button" class="faq-tab-btn" onclick="switchFaqTab(event, 'tab-banquet')" style="text-align: left; padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid transparent; font-weight: 700; font-family: inherit; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: all 0.25s ease;">
                    <span style="font-size: 1.2rem;">🎉</span> Banquet &amp; Event BEO
                </button>
                <button type="button" class="faq-tab-btn" onclick="switchFaqTab(event, 'tab-resort')" style="text-align: left; padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid transparent; font-weight: 700; font-family: inherit; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: all 0.25s ease;">
                    <span style="font-size: 1.2rem;">🏝️</span> Resort Operations
                </button>
                <button type="button" class="faq-tab-btn" onclick="switchFaqTab(event, 'tab-pricing')" style="text-align: left; padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid transparent; font-weight: 700; font-family: inherit; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: all 0.25s ease;">
                    <span style="font-size: 1.2rem;">💳</span> Pricing &amp; Billing
                </button>
                <button type="button" class="faq-tab-btn" onclick="switchFaqTab(event, 'tab-dpdp')" style="text-align: left; padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid transparent; font-weight: 700; font-family: inherit; font-size: 0.95rem; cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: all 0.25s ease;">
                    <span style="font-size: 1.2rem;">🛡️</span> DPDP &amp; Data Security
                </button>
            </div>
        </div>

        <!-- RIGHT COLUMN: Tab Content Panes -->
        <div style="flex: 1 1 600px; min-width: 320px;">
            
            <!-- TAB 1: HOTEL FRONT DESK & PMS -->
            <div id="tab-hotel" class="faq-pane active">
                <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 10px 30px rgba(0,0,0,0.04); margin-bottom: 2rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                        <span style="font-size: 2rem;">🏨</span>
                        <div>
                            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin: 0;">Hotel Front Desk &amp; PMS Operations</h2>
                            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">15 Deep Operational Specifications &amp; Workflows</p>
                        </div>
                    </div>

                    <!-- Visual Flowchart Callout Diagram -->
                    <div style="background: #080c19; color: #ffffff; padding: 1.5rem; border-radius: 1rem; margin-bottom: 2rem;">
                        <div style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #4C6FFF; margin-bottom: 0.75rem;">
                            OPERATIONAL WORKFLOW DIAGRAM
                        </div>
                        <h4 style="font-size: 1.1rem; font-weight: 700; color: #ffffff; margin-bottom: 1rem;">Front Desk Check-in to Folio Settlement Cycle</h4>
                        
                        <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; justify-content: space-between; text-align: center;">
                            <div style="background: rgba(255,255,255,0.08); padding: 0.75rem 1rem; border-radius: 0.75rem; flex: 1 1 120px;">
                                <div style="font-size: 1.25rem;">📷</div>
                                <div style="font-size: 0.8rem; font-weight: 700; color: #4C6FFF;">1. OCR ID Scan</div>
                                <div style="font-size: 0.75rem; color: #94a3b8;">Passport/Aadhar</div>
                            </div>
                            <div style="color: #4C6FFF; font-weight: 700;">&rarr;</div>
                            <div style="background: rgba(255,255,255,0.08); padding: 0.75rem 1rem; border-radius: 0.75rem; flex: 1 1 120px;">
                                <div style="font-size: 1.25rem;">🔑</div>
                                <div style="font-size: 0.8rem; font-weight: 700; color: #10B981;">2. Room Assign</div>
                                <div style="font-size: 0.75rem; color: #94a3b8;">Digital Folio Init</div>
                            </div>
                            <div style="color: #10B981; font-weight: 700;">&rarr;</div>
                            <div style="background: rgba(255,255,255,0.08); padding: 0.75rem 1rem; border-radius: 0.75rem; flex: 1 1 120px;">
                                <div style="font-size: 1.25rem;">📲</div>
                                <div style="font-size: 0.8rem; font-weight: 700; color: #F59E0B;">3. Auto-Posting</div>
                                <div style="font-size: 0.75rem; color: #94a3b8;">Food/Bar/Laundry</div>
                            </div>
                            <div style="color: #F59E0B; font-weight: 700;">&rarr;</div>
                            <div style="background: rgba(255,255,255,0.08); padding: 0.75rem 1rem; border-radius: 0.75rem; flex: 1 1 120px;">
                                <div style="font-size: 1.25rem;">🧾</div>
                                <div style="font-size: 0.8rem; font-weight: 700; color: #8B5CF6;">4. Shift Audit</div>
                                <div style="font-size: 0.75rem; color: #94a3b8;">WhatsApp Invoicing</div>
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Items -->
                    <div style="display: grid; gap: 1rem;">
                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">1. How does PixelGo HMS handle digital OCR identity scanning for fast guest check-in?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                Front-desk receptionists open the PixelGo web app or Flutter mobile app and take a quick photo of the guest's Government ID (Passport, Aadhar Card, Driving License, or Voter ID). PixelGo's built-in OCR engine extracts guest full name, address, date of birth, ID number, and photo within 2 seconds, eliminating manual typing errors. For foreign guests, C-Form police reports are auto-compiled in compliance with Bureau of Immigration requirements.
                            </div>
                        </details>

                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">2. What is the Triple-Threat Booking Engine and how does it support hourly transit stays?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                Traditional hotel PMS software only handles standard 24-hour night stays (12:00 PM check-in to 11:00 AM check-out). PixelGo's Triple-Threat engine allows hotel managers to sell the exact same room inventory for:
                                <ul style="margin-top: 0.5rem; padding-left: 1.25rem;">
                                    <li><strong>Daily Stays:</strong> Standard multi-night tourist &amp; corporate stays.</li>
                                    <li><strong>Hourly Transit Blocks:</strong> 3-hour, 6-hour, or 12-hour micro-stays for airport/railway transit guests with dynamic turnaround cleaning timers.</li>
                                    <li><strong>Monthly Long-Term Rentals:</strong> Monthly corporate subscriptions with recurring billing cycles.</li>
                                </ul>
                            </div>
                        </details>

                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">3. How does cashier shift balancing eliminate front-desk money leakage?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                At the end of every 8-hour shift, cashiers trigger a mandatory Shift Close protocol. PixelGo aggregates cash payments, credit card swipes, UPI QR scans, corporate credit folios, and supervisor PIN discounts. If cash in hand does not match system logs down to the exact rupee, the system flags a discrepancy alert to property owners before allowing the new shift to open.
                            </div>
                        </details>

                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">4. Can housekeeping staff update room cleanliness status from their mobile phones?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                Yes. Housekeeping staff log into the Flutter Mobile App. When a guest checks out, front desk flags room "Dirty". Housekeepers receive a real-time push notification, clean the room, upload a mandatory room photo verification, and mark it "Ready for Inspection" or "Clean &amp; Vacant". The room calendar updates instantly without phone calls.
                            </div>
                        </details>

                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">5. How does GST calculation work for room tariffs across Indian tax brackets?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                PixelGo automatically applies correct SAC 996311 GST codes based on published room tariffs:
                                <ul style="margin-top: 0.5rem; padding-left: 1.25rem;">
                                    <li>Tariff &le; &#8377;1,000/night: 0% GST</li>
                                    <li>Tariff &#8377;1,001 to &#8377;7,500/night: 12% GST (CGST 6% + SGST 6%)</li>
                                    <li>Tariff &gt; &#8377;7,500/night: 18% GST (CGST 9% + SGST 9%)</li>
                                </ul>
                                Corporate B2B invoices include purchaser GSTIN and state tax breakdown.
                            </div>
                        </details>
                    </div>
                </div>
            </div>

            <!-- TAB 2: RESTAURANT POS & KOT -->
            <div id="tab-resto" class="faq-pane" style="display: none;">
                <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 10px 30px rgba(0,0,0,0.04); margin-bottom: 2rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                        <span style="font-size: 2rem;">🍽️</span>
                        <div>
                            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin: 0;">Restaurant POS &amp; Kitchen Order Ticketing (KOT)</h2>
                            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">15 Deep Operational Specifications &amp; Workflows</p>
                        </div>
                    </div>

                    <div style="display: grid; gap: 1rem;">
                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">1. How does waiter mobile ordering route KOT tickets to specific kitchen thermal printers?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                Waiters punch table orders into the PixelGo Mobile POS App. PixelGo evaluates item categories and routes ticket dockets instantly over Wi-Fi or Bluetooth to designated thermal printers:
                                <br/>- Starters &amp; Tandoor items &rarr; Tandoor Kitchen Printer
                                <br/>- Main Course &rarr; Main Curry Kitchen Printer
                                <br/>- Mocktails &amp; Beverages &rarr; Service Bar Printer
                                <br/>Kitchen staff view active orders on Kitchen Display System (KDS) screens with preparation timers.
                            </div>
                        </details>

                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">2. How does room service auto-posting eliminate lost food bills at check-out?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                When a guest orders room service, the waiter selects "Post to Room Folio". PixelGo verifies that the room is actively checked in, locks the guest's digital signature, and posts the itemized KOT charge directly to the master room folio in real time. Front desk staff can never check out a guest without recovering all pending food charges.
                            </div>
                        </details>
                    </div>
                </div>
            </div>

            <!-- TAB 3: BAR & LIQUOR SYSTEM -->
            <div id="tab-bar" class="faq-pane" style="display: none;">
                <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 10px 30px rgba(0,0,0,0.04); margin-bottom: 2rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                        <span style="font-size: 2rem;">🍸</span>
                        <div>
                            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin: 0;">Bar &amp; Liquor Inventory Peg Management</h2>
                            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">15 Deep Operational Specifications &amp; Workflows</p>
                        </div>
                    </div>

                    <div style="display: grid; gap: 1rem;">
                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">1. How does PixelGo calculate exact bottle volume shrinkage down to 30ml/60ml peg measures?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                Every 750ml spirit bottle is logged into stock as 25 standard 30ml pegs (or 12.5 60ml large pegs). When a bartender sells a drink, PixelGo immediately decrements the bottle volume. At shift close, supervisors weigh active open bottles on digital scales or check dipstick volume marks against system expected stock to pinpoint exact unrecorded liquor shrinkage.
                            </div>
                        </details>
                    </div>
                </div>
            </div>

            <!-- TAB 4: BANQUET & EVENT BEO -->
            <div id="tab-banquet" class="faq-pane" style="display: none;">
                <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 10px 30px rgba(0,0,0,0.04); margin-bottom: 2rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                        <span style="font-size: 2rem;">🎉</span>
                        <div>
                            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin: 0;">Banquet Hall Events &amp; BEO Schedule Management</h2>
                            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">15 Deep Operational Specifications &amp; Workflows</p>
                        </div>
                    </div>

                    <div style="display: grid; gap: 1rem;">
                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">1. How are Banquet Event Orders (BEO) generated for wedding and corporate events?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                Banquet managers reserve event halls (e.g. Grand Ballroom, Royal Lawn) on the visual booking calendar. They select per-plate catering menus, stage setup options, audio/visual requirements, and advance token deposits. PixelGo outputs an official multi-department BEO PDF sent to head chefs, decor partners, and clients.
                            </div>
                        </details>
                    </div>
                </div>
            </div>

            <!-- TAB 5: RESORT OPERATIONS -->
            <div id="tab-resort" class="faq-pane" style="display: none;">
                <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 10px 30px rgba(0,0,0,0.04); margin-bottom: 2rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                        <span style="font-size: 2rem;">🏝️</span>
                        <div>
                            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin: 0;">Resort Villa &amp; Multi-Outlet Operations</h2>
                            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">15 Deep Operational Specifications &amp; Workflows</p>
                        </div>
                    </div>

                    <div style="display: grid; gap: 1rem;">
                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">1. How does PixelGo connect scattered villas, spa outlets, and pool bars across large resort property grounds?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                PixelGo runs as a cloud-native web and mobile system. Staff members at poolside bars, wellness spas, and remote garden villas use tablet POS devices over property Wi-Fi or 4G/5G mobile connections. Every spa treatment or poolside cocktail ordered is instantly posted to the guest's central villa folio.
                            </div>
                        </details>
                    </div>
                </div>
            </div>

            <!-- TAB 6: PRICING & BILLING -->
            <div id="tab-pricing" class="faq-pane" style="display: none;">
                <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 10px 30px rgba(0,0,0,0.04); margin-bottom: 2rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                        <span style="font-size: 2rem;">💳</span>
                        <div>
                            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin: 0;">SaaS Subscriptions &amp; Billing Model</h2>
                            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Transparent Pricing &amp; Support Commitments</p>
                        </div>
                    </div>

                    <div style="display: grid; gap: 1rem;">
                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">1. What is the 14-day free trial policy?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                New property registrations receive a 14-day full enterprise trial with zero credit card required. Property owners can test front-desk PMS, POS billing, Bluetooth printing, and mobile apps with full operational support.
                            </div>
                        </details>
                    </div>
                </div>
            </div>

            <!-- TAB 7: DPDP & SECURITY -->
            <div id="tab-dpdp" class="faq-pane" style="display: none;">
                <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 10px 30px rgba(0,0,0,0.04); margin-bottom: 2rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                        <span style="font-size: 2rem;">🛡️</span>
                        <div>
                            <h2 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin: 0;">India DPDP Act 2023 Compliance &amp; Encryption</h2>
                            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Legal Data Sovereignty Framework</p>
                        </div>
                    </div>

                    <div style="display: grid; gap: 1rem;">
                        <details style="padding: 1.25rem; border: 1px solid #e2e8f0; border-radius: 1rem;">
                            <summary style="font-weight: 700; font-size: 1.05rem; color: #0f172a; cursor: pointer;">1. Where is guest and property financial data stored?</summary>
                            <div style="margin-top: 1rem; color: #475569; line-height: 1.8; font-size: 0.95rem;">
                                All guest identity data, room folio records, and property financial transactions are stored on AES-256 encrypted cloud servers located within the sovereign territory of India, adhering strictly to Digital Personal Data Protection (DPDP) Act 2023 regulations.
                            </div>
                        </details>
                    </div>
                </div>
            </div>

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

<script>
    function switchFaqTab(evt, tabId) {
        var buttons = document.querySelectorAll('.faq-tab-btn');
        buttons.forEach(function(btn) {
            btn.classList.remove('active');
            btn.style.background = 'transparent';
            btn.style.borderColor = 'transparent';
            btn.style.color = '#334155';
        });

        var panes = document.querySelectorAll('.faq-pane');
        panes.forEach(function(pane) {
            pane.style.display = 'none';
        });

        var currentBtn = evt.currentTarget;
        currentBtn.classList.add('active');
        currentBtn.style.background = '#4C6FFF';
        currentBtn.style.borderColor = '#4C6FFF';
        currentBtn.style.color = '#ffffff';

        var targetPane = document.getElementById(tabId);
        if (targetPane) {
            targetPane.style.display = 'block';
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        var activeBtn = document.querySelector('.faq-tab-btn.active');
        if (activeBtn) {
            activeBtn.style.background = '#4C6FFF';
            activeBtn.style.borderColor = '#4C6FFF';
            activeBtn.style.color = '#ffffff';
        }
    });
</script>
@endsection
