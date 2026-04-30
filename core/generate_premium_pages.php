<?php

$pages = [
    'hotel' => [
        'path' => 'E:\hotel\core\resources\views\templates\basic\solutions\hotel.blade.php',
        'title' => 'Intelligent Hotel Management Software',
        'description' => 'Redefining luxury hospitality with an AI-driven Property Management System. Features contactless check-in, revenue management, and housekeeping optimization.',
        'hero_badge' => 'Premium Hotel PMS',
        'hero_title' => 'Where Technology <br><span class="text-gradient-primary">Meets Timeless</span><br> Elegance',
        'hero_desc' => 'Transform your hotel into an intelligent, guest-centric ecosystem. Orchestrate every touchpoint from arrival to departure with precision and warmth.',
        'features' => [
            ['icon' => 'la-brain', 'title' => 'AI-Powered Revenue Management', 'desc' => 'Dynamic pricing algorithms analyze market demand, competitor rates, and historical data to optimize room rates in real-time.', 'points' => ['Demand forecasting', 'Competitor rate shopping', 'Seasonal pricing automation']],
            ['icon' => 'la-mobile-alt', 'title' => 'Contactless Guest Journey', 'desc' => 'From digital check-in to mobile key delivery, create seamless, touch-free experiences that guests love and staff appreciate.', 'points' => ['Mobile check-in/out', 'Digital room keys', 'In-room tablet control']],
            ['icon' => 'la-broom', 'title' => 'Smart Housekeeping', 'desc' => 'Optimize staff routes and room cleaning priorities automatically based on guest check-outs and VIP arrivals.', 'points' => ['Real-time room status', 'Maintenance issue reporting', 'Automated task assignments']],
            ['icon' => 'la-concierge-bell', 'title' => 'Omnichannel Concierge', 'desc' => 'Guests can request extra towels, book dinner, or order room service via WhatsApp, SMS, or the in-room tablet.', 'points' => ['Unified inbox', 'Automated responses', 'Ticket escalation']],
            ['icon' => 'la-chart-line', 'title' => 'Executive Dashboards', 'desc' => 'Get a bird\'s eye view of your hotel\'s performance. Monitor ADR, RevPAR, and occupancy in real-time.', 'points' => ['Customizable widgets', 'Automated night audits', 'Owner reporting portal']]
        ],
        'faqs' => [
            ['q' => 'Can it integrate with our existing door locks?', 'a' => 'Yes, we integrate with all major electronic lock providers including Assa Abloy, Dormakaba, and Salto.'],
            ['q' => 'Does the AI revenue manager require manual approval?', 'a' => 'You can run it in "Autopilot" mode to push rates automatically, or "Co-pilot" mode where it suggests rates for your approval.'],
            ['q' => 'Is there a limit on the number of rooms?', 'a' => 'No, our cloud architecture scales effortlessly from boutique 10-room properties to 1,000+ room mega-hotels.']
        ],
        'testimonials' => [
            ['name' => 'Jonathan Steele', 'role' => 'Director of Operations, The Grand Plaza', 'text' => 'The contactless check-in completely eliminated our front desk queues during peak hours. Guest satisfaction is at an all-time high.'],
            ['name' => 'Eleanor Rigby', 'role' => 'Revenue Manager, Coastal Resorts', 'text' => 'The AI pricing engine helped us increase our RevPAR by 18% in the first year alone.']
        ]
    ],
    'home' => [
        'path' => 'E:\hotel\core\resources\views\templates\basic\home.blade.php',
        'title' => 'The Ultimate Hospitality OS | Hotel, Resort & Restaurant Management',
        'description' => 'Manage your entire hospitality business from a single platform. Cloud-based PMS for Hotels, Resorts, Restaurants, Bars, and Banquets with AI-driven analytics.',
        'hero_badge' => 'Complete Hospitality Suite',
        'hero_title' => 'One Platform to <br><span class="text-gradient-primary">Manage Every Aspect</span><br> of Your Property',
        'hero_desc' => 'From front desk to kitchen, spa to banquet hall. PixelGo connects all your departments in real-time, eliminating silos and boosting revenue.',
        'features' => [
            ['icon' => 'la-building', 'title' => 'Multi-Property Management', 'desc' => 'Control multiple hotels or resorts from a centralized dashboard. Share guest profiles and consolidate reporting.', 'points' => ['Centralized billing', 'Global guest profiles', 'Cross-property reports']],
            ['icon' => 'la-sync', 'title' => 'Real-Time Channel Manager', 'desc' => 'Sync inventory across OTAs (Booking.com, Expedia, etc.) instantly. Prevent overbookings and maximize occupancy.', 'points' => ['2-way real-time sync', 'Rate parity control', 'OTA commission tracking']],
            ['icon' => 'la-robot', 'title' => 'AI Revenue Optimization', 'desc' => 'Dynamic pricing rules adjust your rates automatically based on demand, season, and local events.', 'points' => ['Competitor tracking', 'Demand forecasting', 'Automated rate pushes']],
            ['icon' => 'la-users-cog', 'title' => 'Role-Based Staff App', 'desc' => 'Empower your team with mobile apps tailored for Housekeeping, Maintenance, Kitchen, and Management.', 'points' => ['Task assignments', 'Real-time alerts', 'Performance tracking']],
            ['icon' => 'la-chart-pie', 'title' => 'Advanced Analytics', 'desc' => 'Make data-driven decisions with customizable dashboards showing RevPAR, ADR, GOPPAR, and more.', 'points' => ['Custom report builder', 'Export to PDF/Excel', 'Automated daily emails']]
        ],
        'faqs' => [
            ['q' => 'Can I manage a hotel and a restaurant together?', 'a' => 'Yes! Our platform provides seamless integration between the Hotel PMS and Restaurant POS. Guests can charge meals directly to their rooms.'],
            ['q' => 'Is the software cloud-based?', 'a' => 'Absolutely. You can access your dashboard from any device, anywhere in the world, with bank-level security.'],
            ['q' => 'Do you offer a Channel Manager?', 'a' => 'Yes, our built-in Channel Manager connects to over 200+ OTAs worldwide with zero latency.']
        ],
        'testimonials' => [
            ['name' => 'Sarah Jenkins', 'role' => 'General Manager, The Grand Resort', 'text' => 'Switching to this OS reduced our administrative workload by 40%. The cross-department communication is flawless.'],
            ['name' => 'Michael Chen', 'role' => 'Owner, Horizon Boutique Hotels', 'text' => 'The AI revenue management alone paid for the software in the first month. Incredible ROI.']
        ]
    ],
    'restaurant' => [
        'path' => 'E:\hotel\core\resources\views\templates\basic\solutions\restaurant.blade.php',
        'title' => 'Smart Restaurant POS & Management System',
        'description' => 'Elevate your dining experience with our intelligent Restaurant POS. Features QR ordering, KDS, inventory tracking, and waitstaff mobile apps.',
        'hero_badge' => 'Next-Gen Restaurant POS',
        'hero_title' => 'Serve Faster, <br><span class="text-gradient-primary">Manage Smarter,</span><br> Grow Revenue',
        'hero_desc' => 'Streamline your front-of-house and back-of-house operations. From fine dining to quick service, our POS adapts to your workflow.',
        'features' => [
            ['icon' => 'la-qrcode', 'title' => 'Contactless QR Ordering', 'desc' => 'Guests can scan, order, and pay directly from their smartphones, reducing wait times and increasing average ticket size.', 'points' => ['Digital dynamic menus', 'Direct-to-kitchen routing', 'Split bill functionality']],
            ['icon' => 'la-tablet', 'title' => 'Kitchen Display System (KDS)', 'desc' => 'Eliminate paper tickets. Route orders instantly to the correct kitchen stations with color-coded prep times.', 'points' => ['Course management', 'Prep time tracking', 'SMS alerts for servers']],
            ['icon' => 'la-boxes', 'title' => 'Ingredient-Level Inventory', 'desc' => 'Track every gram and milliliter. Recipes automatically deduct from stock, triggering low-stock alerts before you run out.', 'points' => ['Recipe costing', 'Vendor management', 'Wastage tracking']],
            ['icon' => 'la-chair', 'title' => 'Visual Table Management', 'desc' => 'Design your floor plan and track table status in real-time. Know exactly who is ordering, eating, or paying.', 'points' => ['Drag-and-drop floor plan', 'Waitlist management', 'Turnover analytics']],
            ['icon' => 'la-user-check', 'title' => 'Loyalty & CRM', 'desc' => 'Build a database of your best customers. Track their favorite dishes and send targeted promotions.', 'points' => ['Points-based rewards', 'Birthday automations', 'Customer feedback loop']]
        ],
        'faqs' => [
            ['q' => 'Does it work offline?', 'a' => 'Yes, the POS continues to function during internet outages and syncs data automatically once reconnected.'],
            ['q' => 'Can we split bills easily?', 'a' => 'Our system allows splitting by item, by seat, or evenly across the table with just two taps.'],
            ['q' => 'Does it integrate with delivery apps?', 'a' => 'Yes, orders from UberEats, DoorDash, and others flow directly into your KDS.']
        ],
        'testimonials' => [
            ['name' => 'David Rossi', 'role' => 'Executive Chef, Bella Vita', 'text' => 'The KDS completely transformed our kitchen. Ticket times dropped by 20% and errors are practically non-existent.'],
            ['name' => 'Elena Soto', 'role' => 'Operations Manager, Urban Bites', 'text' => 'The ingredient-level inventory tracking helped us cut food waste by 15% in the first quarter.']
        ]
    ],
    'bar' => [
        'path' => 'E:\hotel\core\resources\views\templates\basic\solutions\bar.blade.php',
        'title' => 'Advanced Bar & Nightclub POS System',
        'description' => 'Fast, reliable POS designed specifically for high-volume bars and nightclubs. Features tab management, recipe costing, and happy hour automations.',
        'hero_badge' => 'High-Volume Bar POS',
        'hero_title' => 'Pour Faster, <br><span class="text-gradient-primary">Track Every Drop,</span><br> Maximize Profits',
        'hero_desc' => 'Built for speed and accuracy. Manage open tabs, automate happy hours, and keep your liquor inventory tightly controlled.',
        'features' => [
            ['icon' => 'la-glass-martini', 'title' => 'Lightning-Fast Ordering', 'desc' => 'A UI designed for speed. Bartenders can ring up complex rounds in seconds with customizable quick-keys.', 'points' => ['Custom modifiers', 'Combo meal pricing', 'Dark mode interface']],
            ['icon' => 'la-credit-card', 'title' => 'Pre-Authorized Tabs', 'desc' => 'Secure a credit card with a quick swipe and keep the tab open. Guests can close out with any bartender.', 'points' => ['Card pre-authorization', 'Name/Face tab tracking', 'Auto-close at end of night']],
            ['icon' => 'la-clock', 'title' => 'Automated Happy Hours', 'desc' => 'Set complex pricing rules that activate and deactivate automatically based on time, day, or special events.', 'points' => ['BOGO rules', 'Time-based discounts', 'VIP pricing tiers']],
            ['icon' => 'la-wine-bottle', 'title' => 'Liquor Pour Control', 'desc' => 'Integrate with smart pourers or use our detailed recipe costing to track variance between poured and sold liquor.', 'points' => ['Variance reporting', 'Keg & bottle tracking', 'Dead stock alerts']],
            ['icon' => 'la-id-card', 'title' => 'ID Verification Integration', 'desc' => 'Scan driver\'s licenses to verify age instantly and flag banned patrons at the door or bar.', 'points' => ['Age verification', 'VIP flagging', 'Capacity counting']]
        ],
        'faqs' => [
            ['q' => 'Can multiple bartenders work on the same terminal?', 'a' => 'Yes, quick PIN or RFID wristband logins allow staff to switch instantly without slowing down service.'],
            ['q' => 'How does the system handle walk-outs?', 'a' => 'With pre-authorized tabs, you can automatically close out and charge all open tabs at the end of the night with a 20% default gratuity.'],
            ['q' => 'Can we track complex cocktails?', 'a' => 'Absolutely. You can build recipes down to the dash and splash, automatically updating your liquor inventory with every sale.']
        ],
        'testimonials' => [
            ['name' => 'Marcus Thorne', 'role' => 'Owner, The Neon Room', 'text' => 'On a busy Friday night, speed is everything. This POS is the fastest we\'ve ever used.'],
            ['name' => 'Julia Vance', 'role' => 'Bar Manager, Crafted', 'text' => 'The variance reporting finally gave us a handle on our pour costs. We saved thousands in lost inventory.']
        ]
    ],
    'banquet' => [
        'path' => 'E:\hotel\core\resources\views\templates\basic\solutions\banquet.blade.php',
        'title' => 'Banquet & Event Management Software',
        'description' => 'Streamline event bookings, catering, and contract management for banquet halls, lawns, and conference centers.',
        'hero_badge' => 'Complete Event Management',
        'hero_title' => 'Flawless Events, <br><span class="text-gradient-primary">Zero Stress,</span><br> Happy Clients',
        'hero_desc' => 'Manage the entire lifecycle of events, weddings, and conferences. From initial inquiry and quoting to final billing and execution.',
        'features' => [
            ['icon' => 'la-calendar-check', 'title' => 'Visual Event Calendar', 'desc' => 'A centralized calendar for all your venues. Prevent double bookings and manage setup/teardown times easily.', 'points' => ['Multi-venue view', 'Drag-and-drop rescheduling', 'Conflict alerts']],
            ['icon' => 'la-file-signature', 'title' => 'Smart Contracts & BEOs', 'desc' => 'Generate professional Banquet Event Orders (BEOs) and contracts in one click. Send for digital signature.', 'points' => ['Digital signatures', 'Custom templates', 'Revision tracking']],
            ['icon' => 'la-utensils', 'title' => 'Catering & Menu Packages', 'desc' => 'Build flexible food and beverage packages. Calculate costs, margins, and automatically generate kitchen prep lists.', 'points' => ['Per-head pricing', 'Dietary requirement tracking', 'Tasting schedules']],
            ['icon' => 'la-file-invoice-dollar', 'title' => 'Flexible Billing & Deposits', 'desc' => 'Set up automated payment schedules. Send invoices for initial deposits, milestone payments, and final balances.', 'points' => ['Automated payment reminders', 'Secure online payment links', 'Refund management']],
            ['icon' => 'la-tasks', 'title' => 'Vendor & Task Coordination', 'desc' => 'Assign tasks to internal staff and external decorators, DJs, or florists. Keep everyone on the same page.', 'points' => ['External vendor portal', 'Run-of-show timelines', 'Task checklists']]
        ],
        'faqs' => [
            ['q' => 'Can clients sign contracts online?', 'a' => 'Yes, our system includes a secure client portal where they can review BEOs, sign contracts, and make payments.'],
            ['q' => 'How do we handle last-minute guest count changes?', 'a' => 'You can update the guaranteed guest count up to the cutoff date, and the system will automatically recalculate the catering costs and final invoice.'],
            ['q' => 'Does it sync with the hotel PMS?', 'a' => 'Yes, you can easily block group room rates for event attendees directly from the banquet module.']
        ],
        'testimonials' => [
            ['name' => 'Amanda Lewis', 'role' => 'Director of Events, The Heritage', 'text' => 'The automated BEO generation has saved our team countless hours of manual data entry. Everything is perfectly organized.'],
            ['name' => 'Raj Patel', 'role' => 'Owner, Royal Lawns', 'text' => 'Tracking deposits and payment schedules used to be a nightmare. Now it happens automatically.']
        ]
    ],
    'resort' => [
        'path' => 'E:\hotel\core\resources\views\templates\basic\solutions\resort.blade.php',
        'title' => 'All-in-One Resort Management System',
        'description' => 'Manage rooms, activities, spa, and transportation from a single platform. The ultimate software for luxury resorts and retreats.',
        'hero_badge' => 'Luxury Resort OS',
        'hero_title' => 'Orchestrate <br><span class="text-gradient-primary">Unforgettable</span><br> Guest Journeys',
        'hero_desc' => 'Resorts are complex ecosystems. Unify your room bookings, activity scheduling, spa management, and guest transport in one seamless interface.',
        'features' => [
            ['icon' => 'la-swimmer', 'title' => 'Activity & Spa Scheduling', 'desc' => 'Allow guests to book massages, golf tee times, or excursions online before they even arrive.', 'points' => ['Resource management', 'Staff scheduling', 'Package bundling']],
            ['icon' => 'la-shuttle-van', 'title' => 'Transport & Flight Tracking', 'desc' => 'Manage airport shuttles and VIP transfers. Integrate with flight tracking to adjust pickup times automatically.', 'points' => ['Driver dispatch app', 'Live flight status', 'Vehicle fleet management']],
            ['icon' => 'la-map-marked-alt', 'title' => 'Interactive Resort Map', 'desc' => 'Provide guests with a digital map of your sprawling property. They can navigate to amenities and request buggy pickups.', 'points' => ['GPS wayfinding', 'Buggy request button', 'Point of interest info']],
            ['icon' => 'la-concierge-bell', 'title' => 'Unified Guest Itinerary', 'desc' => 'Give each guest a beautiful digital itinerary combining their room, dining reservations, and booked activities.', 'points' => ['Mobile-friendly view', 'Automated reminders', 'Easy rescheduling']],
            ['icon' => 'la-umbrella-beach', 'title' => 'All-Inclusive Packages', 'desc' => 'Easily manage complex all-inclusive bands. Track entitlement usage across different F&B outlets and activities.', 'points' => ['RFID band integration', 'Entitlement tracking', 'Tiered package levels']]
        ],
        'faqs' => [
            ['q' => 'Can guests book activities before arrival?', 'a' => 'Yes, guests receive a pre-arrival email with a link to customize their stay, book spa treatments, and reserve dining.'],
            ['q' => 'How does the flight tracking work?', 'a' => 'Enter the guest\'s flight number, and the system monitors real-time aviation data, alerting your drivers if the flight is delayed.'],
            ['q' => 'Can we manage our golf course with this?', 'a' => 'Yes, the activity module includes dedicated features for tee time management, caddy assignment, and equipment rental.']
        ],
        'testimonials' => [
            ['name' => 'Thomas Wright', 'role' => 'GM, Paradise Cove Resort', 'text' => 'The unified guest itinerary completely changed how our guests experience the resort. No more paper schedules.'],
            ['name' => 'Sophia Martinez', 'role' => 'Director of Operations, Alpine Retreat', 'text' => 'Managing the spa, dining, and rooms in one system means we finally have a true 360-degree view of guest spending.']
        ]
    ]
];

$template = <<<'HTML'
@extends($activeTemplate . 'layouts.frontend')

@section('content')
    <!-- SEO Schema -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SoftwareApplication",
      "name": "{{TITLE}}",
      "operatingSystem": "Web, iOS, Android",
      "applicationCategory": "BusinessApplication",
      "description": "{{DESC}}"
    }
    </script>

    <!-- 1. HERO SECTION -->
    <section class="hotel-inspirational-hero position-relative overflow-hidden" style="padding-top: 65px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 90vh; display: flex; align-items: center;">
        <div class="hero-bg-elements position-absolute w-100 h-100 top-0 start-0 overflow-hidden pointer-events-none">
            <div class="circle-float position-absolute rounded-circle" style="width: 40vw; height: 40vw; background: var(--accent-1, rgba(99, 102, 241, 0.05)); top: -10%; left: -10%; filter: blur(60px);" data-gsap="from:{scale:0, opacity:0, duration:1.5}"></div>
            <div class="circle-float position-absolute rounded-circle" style="width: 30vw; height: 30vw; background: var(--accent-3, rgba(236, 72, 153, 0.05)); bottom: -5%; right: -5%; filter: blur(60px);" data-gsap="from:{scale:0, opacity:0, duration:1.5, delay:0.3}"></div>
        </div>

        <div class="container-fluid px-lg-5 position-relative z-1">
            <div class="row align-items-center">
                <div class="col-lg-6 ps-lg-5 mb-5 mb-lg-0">
                    <div class="hero-content-left">
                        <span class="badge badge-glow-accent mb-4 px-4 py-2 fs-6 rounded-pill border" style="background: rgba(255,255,255,0.8); color: #333;" data-gsap="from:{y:30, opacity:0}">@lang('{{BADGE}}')</span>
                        <h1 class="display-2 fw-bold mb-4 text-start lh-sm" data-gsap="from:{y:50, opacity:0, duration:1.2}">
                            @lang('{{TITLE_HTML}}')
                        </h1>
                        <p class="fs-5 text-muted mb-5 text-start" style="max-width: 600px;" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                            @lang('{{DESC_HTML}}')
                        </p>
                        <div class="d-flex flex-wrap gap-3" data-gsap="from:{y:40, opacity:0, delay:0.5}">
                            <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-lg text-white" style="background: linear-gradient(45deg, #4f46e5, #ec4899); border: none;">
                                <i class="las la-rocket me-2"></i>@lang('Start Free Trial')
                            </a>
                            <a href="#features" class="btn btn-outline-dark btn-lg px-5 py-3 rounded-pill border-2 bg-white">
                                <i class="las la-compass me-2"></i>@lang('Explore Features')
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 position-relative">
                    <div class="hero-visual-right" data-gsap="from:{x:100, opacity:0, duration:1.5, ease:'power3.out'}">
                        <div class="glass-card p-2 rounded-4 shadow-2xl bg-white bg-opacity-50 border border-white">
                            <img src="{{ asset('assets/images/frontend/solution/hotel_premium_hero_1776620975368.png') }}" onerror="this.onerror=null; this.src='https://placehold.co/800x600/f8f9fc/6366f1?text={{IMG_TEXT}}'" class="img-fluid rounded-3 w-100" alt="Dashboard">
                        </div>
                        <div class="floating-badge bg-white shadow-lg rounded-pill p-3 position-absolute top-0 end-0 mt-n3 me-n3 border" data-gsap="from:{y:-20, opacity:0, delay:1, duration:2}">
                            <i class="las la-star fs-3 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. FEATURES SECTIONS (5+ sections dynamically built) -->
    <section id="features" class="py-100 bg-white">
        <div class="container">
            <div class="text-center mb-80" data-gsap="from:{y:30, opacity:0, scrollTrigger:true}">
                <h2 class="display-5 fw-bold mb-3">@lang('Core Capabilities')</h2>
                <p class="fs-5 text-muted max-w-700 mx-auto">@lang('Everything you need to run your business efficiently, seamlessly integrated into one powerful platform.')</p>
            </div>

            {{FEATURES_HTML}}
        </div>
    </section>

    <!-- 3. TESTIMONIALS SECTION -->
    <section class="py-100 bg-light position-relative">
        <div class="container">
            <div class="text-center mb-80" data-gsap="from:{y:30, opacity:0, scrollTrigger:true}">
                <h2 class="display-5 fw-bold mb-3">@lang('Trusted by Industry Leaders')</h2>
                <p class="fs-5 text-muted max-w-700 mx-auto">@lang('See what our partners are saying about their experience.')</p>
            </div>
            <div class="row g-4 justify-content-center">
                {{TESTIMONIALS_HTML}}
            </div>
        </div>
    </section>

    <!-- 4. FAQ SECTION -->
    <section class="py-100 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0" data-gsap="from:{x:-50, opacity:0, scrollTrigger:true}">
                    <h2 class="display-5 fw-bold mb-4">@lang('Frequently Asked')<br><span class="text-primary">@lang('Questions')</span></h2>
                    <p class="fs-5 text-muted mb-4">@lang('Got questions? We have answers. If you need more details, our support team is available 24/7.')</p>
                    <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-lg rounded-pill px-4">@lang('Contact Support')</a>
                </div>
                <div class="col-lg-7" data-gsap="from:{x:50, opacity:0, scrollTrigger:true}">
                    <div class="accordion custom-accordion" id="faqAccordion">
                        {{FAQS_HTML}}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. PRE-FOOTER CTA -->
    <section class="py-5 position-relative overflow-hidden text-dark" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
        <div class="container position-relative z-1">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8" data-gsap="from:{y:50, opacity:0, duration:1}">
                    <h2 class="display-4 fw-bold mb-4">@lang('Ready to Transform Your Business?')</h2>
                    <p class="fs-4 mb-5 text-muted">@lang('Join thousands of successful properties using our premium solution.')</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-lg text-white" style="background: linear-gradient(45deg, #4f46e5, #ec4899); border: none;">
                            <i class="las la-paper-plane me-2"></i>@lang('Get Started Now')
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('style')
<style>
    .py-100 { padding-top: 100px; padding-bottom: 100px; }
    .mb-80 { margin-bottom: 80px; }
    .max-w-700 { max-width: 700px; }
    .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
    .custom-accordion .accordion-item { border: 1px solid #eee; border-radius: 12px !important; margin-bottom: 15px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
    .custom-accordion .accordion-button { padding: 20px 25px; font-weight: 600; font-size: 1.1rem; background: #fff; color: #333; box-shadow: none; }
    .custom-accordion .accordion-button:not(.collapsed) { background: #f8faff; color: #4f46e5; }
    .custom-accordion .accordion-body { padding: 20px 25px; color: #666; font-size: 1.05rem; background: #fff; }
    .feature-row { transition: all 0.3s ease; }
    .feature-row:hover { transform: translateY(-5px); }
    .icon-box { width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 16px; background: rgba(79, 70, 229, 0.1); color: #4f46e5; margin-bottom: 20px; }
</style>
@endpush

@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        gsap.registerPlugin(ScrollTrigger);
        
        const elements = document.querySelectorAll('[data-gsap]');
        elements.forEach(el => {
            const animStr = el.getAttribute('data-gsap');
            if(animStr) {
                // very basic parser for data-gsap="from:{y:30, opacity:0, scrollTrigger:true}"
                let vars = {};
                let isScrollTrigger = animStr.includes('scrollTrigger:true');
                
                if(animStr.includes('y:')) vars.y = parseFloat(animStr.match(/y:(-?\d+)/)[1]);
                if(animStr.includes('x:')) vars.x = parseFloat(animStr.match(/x:(-?\d+)/)[1]);
                if(animStr.includes('opacity:')) vars.opacity = parseFloat(animStr.match(/opacity:([\d.]+)/)[1]);
                if(animStr.includes('duration:')) vars.duration = parseFloat(animStr.match(/duration:([\d.]+)/)[1]);
                if(animStr.includes('delay:')) vars.delay = parseFloat(animStr.match(/delay:([\d.]+)/)[1]);
                if(animStr.includes('scale:')) vars.scale = parseFloat(animStr.match(/scale:([\d.]+)/)[1]);
                
                if(!vars.duration) vars.duration = 0.8;
                if(!vars.ease) vars.ease = "power2.out";
                
                if(isScrollTrigger) {
                    vars.scrollTrigger = {
                        trigger: el,
                        start: "top 85%",
                        toggleActions: "play none none reverse"
                    };
                }
                
                gsap.from(el, vars);
            }
        });
    });
</script>
@endpush
HTML;

foreach ($pages as $key => $data) {
    // Build Features HTML (Alternating rows for 5-10 sections effect)
    $featuresHtml = '';
    foreach ($data['features'] as $index => $f) {
        $isEven = $index % 2 !== 0;
        $order1 = $isEven ? 'order-lg-2' : 'order-lg-1';
        $order2 = $isEven ? 'order-lg-1' : 'order-lg-2';
        $animDir = $isEven ? 'x:50' : 'x:-50';
        $animDirImg = $isEven ? 'x:-50' : 'x:50';
        
        $pointsHtml = '';
        foreach ($f['points'] as $p) {
            $pointsHtml .= '<li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">'.htmlspecialchars($p).'</span></li>';
        }
        
        $imgText = urlencode($f['title']);

        // Pick a random image from the available feature images
        $featureImages = [
            '658ff8ff4be4a1703934207.png',
            '6590056e851d51703937390.png',
            '659005dc2fc2c1703937500.png',
            '659005f08b2b01703937520.png',
            '65900619013c21703937561.png',
            '65968400d24671704363008.png',
            '68b6a4cc6bf711756800204.png',
            '68b6a5bb68bb41756800443.png',
            '68b6a5cc1ffa71756800460.png',
            '68b6a5e3193cf1756800483.png',
            '68b6a5fdd96ff1756800509.png',
            '68b6a61193feb1756800529.png',
            '68b6a628bd6cd1756800552.png'
        ];
        $randomImg = $featureImages[$index % count($featureImages)];

        $fTitle = addslashes($f['title']);
        $fDesc = addslashes($f['desc']);

        $featuresHtml .= <<<HTML
            <div class="row align-items-center mb-100 feature-row" style="margin-bottom: 100px;">
                <div class="col-lg-6 {$order1} mb-5 mb-lg-0" data-gsap="from:{{$animDir}, opacity:0, scrollTrigger:true}">
                    <div class="icon-box shadow-sm">
                        <i class="las {$f['icon']} fs-1"></i>
                    </div>
                    <h3 class="display-6 fw-bold mb-4">@lang('{$fTitle}')</h3>
                    <p class="fs-5 text-muted mb-4">@lang('{$fDesc}')</p>
                    <ul class="list-unstyled mb-0">
                        {$pointsHtml}
                    </ul>
                </div>
                <div class="col-lg-6 {$order2}" data-gsap="from:{{$animDirImg}, opacity:0, scrollTrigger:true}">
                    <div class="position-relative">
                        <div class="position-absolute bg-light rounded-circle w-75 h-100 top-50 start-50 translate-middle" style="z-index: 0;"></div>
                        <img src="{{ asset('assets/images/frontend/feature/' . '{$randomImg}') }}" onerror="this.onerror=null; this.src='https://placehold.co/600x450/eef2ff/4f46e5?text={$imgText}'" alt="{$f['title']}" class="img-fluid rounded-4 shadow-lg position-relative z-1 border border-white border-4">
                    </div>
                </div>
            </div>
HTML;
    }

    // Build FAQs HTML
    $faqsHtml = '';
    foreach ($data['faqs'] as $index => $faq) {
        $id = "faq_{$key}_{$index}";
        $expanded = $index === 0 ? 'true' : 'false';
        $collapseClass = $index === 0 ? 'show' : '';
        $btnClass = $index === 0 ? '' : 'collapsed';
        
        $faqQ = addslashes($faq['q']);
        $faqA = addslashes($faq['a']);
        
        $faqsHtml .= <<<HTML
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading_{$id}">
                    <button class="accordion-button {$btnClass}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_{$id}" aria-expanded="{$expanded}" aria-controls="collapse_{$id}">
                        @lang('{$faqQ}')
                    </button>
                </h2>
                <div id="collapse_{$id}" class="accordion-collapse collapse {$collapseClass}" aria-labelledby="heading_{$id}" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        @lang('{$faqA}')
                    </div>
                </div>
            </div>
HTML;
    }

    // Build Testimonials HTML
    $testimonialsHtml = '';
    foreach ($data['testimonials'] as $index => $t) {
        $delay = $index * 0.2;
        $tText = addslashes($t['text']);
        $testimonialsHtml .= <<<HTML
            <div class="col-lg-5" data-gsap="from:{y:40, opacity:0, delay:{$delay}, scrollTrigger:true}">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 bg-white">
                    <div class="card-body">
                        <div class="text-warning mb-3">
                            <i class="las la-star fs-4"></i><i class="las la-star fs-4"></i><i class="las la-star fs-4"></i><i class="las la-star fs-4"></i><i class="las la-star fs-4"></i>
                        </div>
                        <p class="fs-5 font-italic text-dark mb-4">"@lang('{$tText}')"</p>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-5 me-3" style="width: 50px; height: 50px;">
                                {$t['name'][0]}
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">{$t['name']}</h5>
                                <span class="text-muted small">{$t['role']}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
HTML;
    }

    $hBadge = addslashes($data['hero_badge']);
    $hTitle = addslashes($data['hero_title']);
    $hDesc = addslashes($data['hero_desc']);
    $content = str_replace(
        ['{{TITLE}}', '{{DESC}}', '{{BADGE}}', '{{TITLE_HTML}}', '{{DESC_HTML}}', '{{FEATURES_HTML}}', '{{FAQS_HTML}}', '{{TESTIMONIALS_HTML}}', '{{IMG_TEXT}}'],
        [$data['title'], $data['description'], $hBadge, $hTitle, $hDesc, $featuresHtml, $faqsHtml, $testimonialsHtml, urlencode($data['title'])],
        $template
    );

    file_put_contents($data['path'], $content);
    echo "Generated: " . $data['path'] . "\n";
}

echo "All premium pages generated successfully!\n";
?>