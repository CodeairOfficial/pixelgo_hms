@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <!-- 1. HERO SECTION WITH GSAP ANIMATIONS -->
    <section class="banquet-hero position-relative overflow-hidden" style="min-height: 100vh; padding-top: 120px; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
        <!-- Animated Background Elements -->
        <div class="hero-bg-elements">
            <div class="floating-orb orb-1" style="top: 20%; left: 10%;"></div>
            <div class="floating-orb orb-2" style="top: 60%; right: 15%;"></div>
            <div class="floating-orb orb-3" style="bottom: 30%; left: 20%;"></div>
        </div>
        
        <div class="container position-relative z-index-2">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <span class="badge-glow mb-4 reveal" data-gsap="from:{y:30, opacity:0}">@lang('Elite Event Management Platform')</span>
                        <h1 class="display-2 fw-bold text-white mb-4 reveal" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                            @lang('Transform Grand Events')<br>
                            <span class="text-gradient-rose">@lang('Into Flawless Experiences')</span>
                        </h1>
                        <p class="fs-5 text-white-70 mb-5 reveal" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                            @lang('From royal weddings to corporate galas, manage every detail with surgical precision. Our banquet management system unifies venue booking, vendor coordination, and financial tracking in one powerful platform.')
                        </p>
                        <div class="d-flex flex-wrap gap-3 reveal" data-gsap="from:{y:30, opacity:0, delay:0.6}">
                            <a href="{{ route('vendor.request') }}" class="btn-rose px-5 py-3 rounded-pill shadow-lg fs-5">
                                @lang('Start Free Trial')
                            </a>
                            <a href="#features" class="btn-outline-light px-5 py-3 rounded-pill fs-5">
                                @lang('Explore Features')
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-visual reveal" data-gsap="from:{scale:0.8, opacity:0, delay:0.3}">
                        <div class="dashboard-preview rounded-4 overflow-hidden shadow-2xl border border-white-10">
                            <img src="{{ getImage('assets/images/frontend/solution/banquet_dashboard_preview.png') }}" 
                                 class="img-fluid" 
                                 alt="@lang('Banquet Management Dashboard')">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="scroll-indicator reveal" data-gsap="from:{y:20, opacity:0, delay:1}">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
        </div>
    </section>

    <!-- 2. STATISTICS SECTION -->
    <section class="py-100 bg-dark-premium">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="stat-number display-4 fw-bold text-rose mb-2">98%</div>
                        <div class="stat-label text-white-70">@lang('Event Success Rate')</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        <div class="stat-number display-4 fw-bold text-rose mb-2">40%</div>
                        <div class="stat-label text-white-70">@lang('Revenue Increase')</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="stat-number display-4 fw-bold text-rose mb-2">65%</div>
                        <div class="stat-label text-white-70">@lang('Time Saved')</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <div class="stat-number display-4 fw-bold text-rose mb-2">500+</div>
                        <div class="stat-label text-white-70">@lang('Events Managed')</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. FEATURES OVERVIEW -->
    <section id="features" class="py-100 bg-black">
        <div class="container">
            <div class="text-center mb-80 reveal" data-gsap="from:{y:30, opacity:0}">
                <span class="badge-glow mb-3">@lang('Powerful Features')</span>
                <h2 class="display-5 fw-bold text-white mb-4">@lang('Everything You Need for Grand Events')</h2>
                <p class="text-white-70 mx-auto" style="max-width: 700px;">
                    @lang('Our comprehensive banquet management system handles every aspect of event planning, from initial inquiry to final settlement.')
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card--elite p-4 h-100 reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="feature-icon mb-4">
                            <i class="las la-calendar-check text-rose fs-1"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Smart Venue Booking')</h4>
                        <p class="text-white-70 mb-0">
                            @lang('Visual calendar with real-time availability, automatic conflict detection, and multi-venue slot management.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card--elite p-4 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        <div class="feature-icon mb-4">
                            <i class="las la-file-pdf text-rose fs-1"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Instant PDF Proposals')</h4>
                        <p class="text-white-70 mb-0">
                            @lang('Generate professional, branded event proposals with dynamic pricing in under 60 seconds.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card--elite p-4 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="feature-icon mb-4">
                            <i class="las la-money-check-alt text-rose fs-1"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Milestone Payment Tracking')</h4>
                        <p class="text-white-70 mb-0">
                            @lang('Automated payment schedules with GST compliance, receipt generation, and collection alerts.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card--elite p-4 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <div class="feature-icon mb-4">
                            <i class="las la-users text-rose fs-1"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Vendor Coordination Hub')</h4>
                        <p class="text-white-70 mb-0">
                            @lang('Centralized platform for decorators, caterers, photographers with timeline synchronization.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card--elite p-4 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <div class="feature-icon mb-4">
                            <i class="las la-chart-bar text-rose fs-1"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Advanced Analytics')</h4>
                        <p class="text-white-70 mb-0">
                            @lang('Real-time revenue tracking, occupancy analysis, and predictive insights for better decision making.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card--elite p-4 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.5}">
                        <div class="feature-icon mb-4">
                            <i class="las la-mobile-alt text-rose fs-1"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Mobile Event Management')</h4>
                        <p class="text-white-70 mb-0">
                            @lang('Full-featured mobile app for on-the-go event coordination, guest management, and real-time updates.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. VENUE MANAGEMENT DEMO -->
    <section class="py-100 bg-dark-premium">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="demo-content reveal" data-gsap="from:{x:-50, opacity:0}">
                        <span class="badge-glow mb-3">@lang('Visual Booking System')</span>
                        <h2 class="display-5 fw-bold text-white mb-4">@lang('Zero-Conflict Event Scheduling')</h2>
                        <p class="text-white-70 mb-4">
                            @lang('Our intelligent venue management system prevents double-booking across multiple halls, lawns, and event spaces. Color-coded calendars provide instant visibility for your entire sales team.')
                        </p>
                        <ul class="list-unstyled space-y-3">
                            <li class="d-flex align-items-center text-white">
                                <i class="las la-check-circle text-rose me-3 fs-5"></i>
                                @lang('Real-time availability updates')
                            </li>
                            <li class="d-flex align-items-center text-white">
                                <i class="las la-check-circle text-rose me-3 fs-5"></i>
                                @lang('Multi-venue capacity management')
                            </li>
                            <li class="d-flex align-items-center text-white">
                                <i class="las la-check-circle text-rose me-3 fs-5"></i>
                                @lang('Automated hold and release logic')
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="demo-visual reveal" data-gsap="from:{x:50, opacity:0, delay:0.3}">
                        <div class="calendar-preview rounded-4 overflow-hidden shadow-2xl border border-white-10">
                            <img src="{{ getImage('assets/images/frontend/solution/venue_calendar_preview.png') }}" 
                                 class="img-fluid" 
                                 alt="@lang('Venue Calendar Preview')">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. QUOTATION SYSTEM -->
    <section class="py-100 bg-black">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6 order-lg-2">
                    <div class="demo-content reveal" data-gsap="from:{x:50, opacity:0}">
                        <span class="badge-glow mb-3">@lang('Dynamic Pricing Engine')</span>
                        <h2 class="display-5 fw-bold text-white mb-4">@lang('Proposal-to-Contract in Minutes')</h2>
                        <p class="text-white-70 mb-4">
                            @lang('Create beautiful, customized event proposals with our intelligent quotation system. Automatically calculate venue charges, catering packages, decor costs, and taxes with real-time adjustments.')
                        </p>
                        <div class="feature-highlight glass-card--elite p-4 mb-4">
                            <div class="d-flex align-items-center">
                                <i class="las la-bolt text-rose fs-2 me-3"></i>
                                <div>
                                    <h5 class="text-white mb-1">@lang('Instant PDF Generation')</h5>
                                    <p class="text-white-70 mb-0 small">@lang('Professional branded documents ready in 60 seconds')</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="demo-visual reveal" data-gsap="from:{x:-50, opacity:0, delay:0.3}">
                        <div class="quotation-preview rounded-4 overflow-hidden shadow-2xl border border-white-10">
                            <img src="{{ getImage('assets/images/frontend/solution/quotation_preview.png') }}" 
                                 class="img-fluid" 
                                 alt="@lang('Event Quotation Preview')">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. PAYMENT MANAGEMENT -->
    <section class="py-100 bg-dark-premium">
        <div class="container">
            <div class="text-center mb-80 reveal" data-gsap="from:{y:30, opacity:0}">
                <span class="badge-glow mb-3">@lang('Financial Control')</span>
                <h2 class="display-5 fw-bold text-white mb-4">@lang('Complete Revenue Visibility')</h2>
                <p class="text-white-70 mx-auto" style="max-width: 700px;">
                    @lang('Track every rupee from advance payments to final settlements with automated GST compliance and real-time financial reporting.')
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="payment-card glass-card--elite p-4 text-center h-100 reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="payment-icon mb-4">
                            <i class="las la-hand-holding-usd text-rose fs-1"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Milestone Tracking')</h4>
                        <p class="text-white-70 mb-0">
                            @lang('Automated payment schedules with 25%, 50%, 25% or custom milestone configurations.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="payment-card glass-card--elite p-4 text-center h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="payment-icon mb-4">
                            <i class="las la-file-invoice-dollar text-rose fs-1"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('GST Compliance')</h4>
                        <p class="text-white-70 mb-0">
                            @lang('Automatic GST calculation, invoice generation, and tax reporting for complete compliance.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="payment-card glass-card--elite p-4 text-center h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <div class="payment-icon mb-4">
                            <i class="las la-chart-line text-rose fs-1"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Revenue Analytics')</h4>
                        <p class="text-white-70 mb-0">
                            @lang('Real-time dashboards showing revenue trends, collection efficiency, and pending amounts.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. VENDOR COORDINATION -->
    <section class="py-100 bg-black">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="demo-content reveal" data-gsap="from:{x:-50, opacity:0}">
                        <span class="badge-glow mb-3">@lang('Seamless Collaboration')</span>
                        <h2 class="display-5 fw-bold text-white mb-4">@lang('Unified Vendor Ecosystem')</h2>
                        <p class="text-white-70 mb-4">
                            @lang('Bring all your event partners onto a single platform. Coordinate decorators, caterers, photographers, and entertainment teams with synchronized timelines and centralized communication.')
                        </p>
                        <div class="vendor-stats row g-3">
                            <div class="col-6">
                                <div class="stat-box glass-card--elite p-3 text-center">
                                    <div class="stat-number h4 text-rose mb-1">50+</div>
                                    <div class="stat-label text-white-70 small">@lang('Vendor Categories')</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box glass-card--elite p-3 text-center">
                                    <div class="stat-number h4 text-rose mb-1">24/7</div>
                                    <div class="stat-label text-white-70 small">@lang('Coordination Support')</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="demo-visual reveal" data-gsap="from:{x:50, opacity:0, delay:0.3}">
                        <div class="vendor-preview rounded-4 overflow-hidden shadow-2xl border border-white-10">
                            <img src="{{ getImage('assets/images/frontend/solution/vendor_coordination.png') }}" 
                                 class="img-fluid" 
                                 alt="@lang('Vendor Coordination Platform')">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. EVENT PACKAGE BUILDER -->
    <section class="py-100 bg-dark-premium">
        <div class="container">
            <div class="text-center mb-80 reveal" data-gsap="from:{y:30, opacity:0}">
                <span class="badge-glow mb-3">@lang('Custom Packages')</span>
                <h2 class="display-5 fw-bold text-white mb-4">@lang('Create Perfect Event Combinations')</h2>
                <p class="text-white-70 mx-auto" style="max-width: 700px;">
                    @lang('Design all-inclusive wedding or corporate packages by combining venue rental, catering menus, decor themes, and additional services into sellable units.')
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="package-card glass-card--elite p-4 text-center h-100 reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="package-icon mb-4">
                            <i class="las la-glass-cheers text-rose fs-1"></i>
                        </div>
                        <h5 class="text-white mb-3">@lang('Wedding Packages')</h5>
                        <p class="text-white-70 mb-0 small">
                            @lang('Complete wedding solutions with venue, catering, decor, and photography.')
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="package-card glass-card--elite p-4 text-center h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        <div class="package-icon mb-4">
                            <i class="las la-briefcase text-rose fs-1"></i>
                        </div>
                        <h5 class="text-white mb-3">@lang('Corporate Events')</h5>
                        <p class="text-white-70 mb-0 small">
                            @lang('Conference packages with AV equipment, catering, and accommodation.')
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="package-card glass-card--elite p-4 text-center h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="package-icon mb-4">
                            <i class="las la-birthday-cake text-rose fs-1"></i>
                        </div>
                        <h5 class="text-white mb-3">@lang('Social Gatherings')</h5>
                        <p class="text-white-70 mb-0 small">
                            @lang('Birthday parties, anniversaries, and family celebrations with full service.')
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="package-card glass-card--elite p-4 text-center h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <div class="package-icon mb-4">
                            <i class="las la-graduation-cap text-rose fs-1"></i>
                        </div>
                        <h5 class="text-white mb-3">@lang('Academic Events')</h5>
                        <p class="text-white-70 mb-0 small">
                            @lang('Convocation ceremonies, seminars, and educational conferences.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. GUEST MANAGEMENT -->
    <section class="py-100 bg-black">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6 order-lg-2">
                    <div class="demo-content reveal" data-gsap="from:{x:50, opacity:0}">
                        <span class="badge-glow mb-3">@lang('Guest Experience')</span>
                        <h2 class="display-5 fw-bold text-white mb-4">@lang('Personalized Guest Journeys')</h2>
                        <p class="text-white-70 mb-4">
                            @lang('Manage guest lists, seating arrangements, dietary preferences, and special requests with our comprehensive guest management system. Send automated invitations, reminders, and follow-ups.')
                        </p>
                        <ul class="list-unstyled space-y-3">
                            <li class="d-flex align-items-center text-white">
                                <i class="las la-check-circle text-rose me-3 fs-5"></i>
                                @lang('Digital invitation tracking and RSVP management')
                            </li>
                            <li class="d-flex align-items-center text-white">
                                <i class="las la-check-circle text-rose me-3 fs-5"></i>
                                @lang('Seating chart designer with drag-and-drop interface')
                            </li>
                            <li class="d-flex align-items-center text-white">
                                <i class="las la-check-circle text-rose me-3 fs-5"></i>
                                @lang('Dietary preference and special requirement tracking')
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="demo-visual reveal" data-gsap="from:{x:-50, opacity:0, delay:0.3}">
                        <div class="guest-preview rounded-4 overflow-hidden shadow-2xl border border-white-10">
                            <img src="{{ getImage('assets/images/frontend/solution/guest_management.png') }}" 
                                 class="img-fluid" 
                                 alt="@lang('Guest Management System')">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. INVENTORY & CATERING -->
    <section class="py-100 bg-dark-premium">
        <div class="container">
            <div class="text-center mb-80 reveal" data-gsap="from:{y:30, opacity:0}">
                <span class="badge-glow mb-3">@lang('Resource Management')</span>
                <h2 class="display-5 fw-bold text-white mb-4">@lang('Optimize Event Resources')</h2>
                <p class="text-white-70 mx-auto" style="max-width: 700px;">
                    @lang('Track inventory levels, manage catering requirements, and optimize resource allocation across multiple events simultaneously.')
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="inventory-card glass-card--elite p-4 h-100 reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="d-flex align-items-start mb-3">
                            <i class="las la-utensils text-rose fs-2 me-3"></i>
                            <div>
                                <h4 class="text-white mb-2">@lang('Catering Management')</h4>
                                <p class="text-white-70 mb-0">
                                    @lang('Plan menus, track ingredient requirements, manage chef assignments, and handle dietary restrictions across events.')
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="inventory-card glass-card--elite p-4 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="d-flex align-items-start mb-3">
                            <i class="las la-boxes text-rose fs-2 me-3"></i>
                            <div>
                                <h4 class="text-white mb-2">@lang('Equipment Tracking')</h4>
                                <p class="text-white-70 mb-0">
                                    @lang('Monitor AV equipment, furniture, decor items, and other event resources with barcode scanning and maintenance scheduling.')
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. REAL-TIME ANALYTICS -->
    <section class="py-100 bg-black">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="demo-content reveal" data-gsap="from:{x:-50, opacity:0}">
                        <span class="badge-glow mb-3">@lang('Data Intelligence')</span>
                        <h2 class="display-5 fw-bold text-white mb-4">@lang('Make Smarter Event Decisions')</h2>
                        <p class="text-white-70 mb-4">
                            @lang('Access real-time analytics and predictive insights to optimize venue utilization, pricing strategies, and resource allocation. Our AI-powered recommendations help you maximize profitability.')
                        </p>
                        <div class="analytics-highlight glass-card--elite p-4">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="text-center">
                                        <div class="h3 text-rose mb-1">85%</div>
                                        <div class="text-white-70 small">@lang('Venue Utilization')</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <div class="h3 text-rose mb-1">92%</div>
                                        <div class="text-white-70 small">@lang('Customer Satisfaction')</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="demo-visual reveal" data-gsap="from:{x:50, opacity:0, delay:0.3}">
                        <div class="analytics-preview rounded-4 overflow-hidden shadow-2xl border border-white-10">
                            <img src="{{ getImage('assets/images/frontend/solution/event_analytics.png') }}" 
                                 class="img-fluid" 
                                 alt="@lang('Event Analytics Dashboard')">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. MOBILE EVENT APP -->
    <section class="py-100 bg-dark-premium">
        <div class="container">
            <div class="text-center mb-80 reveal" data-gsap="from:{y:30, opacity:0}">
                <span class="badge-glow mb-3">@lang('On-the-Go Management')</span>
                <h2 class="display-5 fw-bold text-white mb-4">@lang('Event Control in Your Pocket')</h2>
                <p class="text-white-70 mx-auto" style="max-width: 700px;">
                    @lang('Manage events from anywhere with our feature-rich mobile application. Get real-time updates, coordinate with teams, and handle emergencies on the move.')
                </p>
            </div>
            
            <div class="row g-4 align-items-center">
                <div class="col-lg-4">
                    <div class="mobile-feature reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="d-flex align-items-start mb-4">
                            <i class="las la-bell text-rose fs-2 me-3"></i>
                            <div>
                                <h5 class="text-white mb-2">@lang('Real-time Notifications')</h5>
                                <p class="text-white-70 mb-0 small">
                                    @lang('Instant alerts for bookings, payments, and schedule changes.')
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mobile-feature reveal" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        <div class="d-flex align-items-start mb-4">
                            <i class="las la-comments text-rose fs-2 me-3"></i>
                            <div>
                                <h5 class="text-white mb-2">@lang('Team Communication')</h5>
                                <p class="text-white-70 mb-0 small">
                                    @lang('Integrated chat for instant coordination with staff and vendors.')
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="mobile-preview text-center reveal" data-gsap="from:{scale:0.8, opacity:0, delay:0.2}">
                        <div class="phone-mockup mx-auto">
                            <img src="{{ getImage('assets/images/frontend/solution/mobile_app_preview.png') }}" 
                                 class="img-fluid" 
                                 alt="@lang('Mobile App Preview')">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="mobile-feature reveal" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <div class="d-flex align-items-start mb-4">
                            <i class="las la-chart-pie text-rose fs-2 me-3"></i>
                            <div>
                                <h5 class="text-white mb-2">@lang('Live Dashboards')</h5>
                                <p class="text-white-70 mb-0 small">
                                    @lang('Monitor event metrics and financials from your mobile device.')
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mobile-feature reveal" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <div class="d-flex align-items-start mb-4">
                            <i class="las la-camera text-rose fs-2 me-3"></i>
                            <div>
                                <h5 class="text-white mb-2">@lang('Photo Documentation')</h5>
                                <p class="text-white-70 mb-0 small">
                                    @lang('Capture and upload event photos directly from the app.')
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 13. INTEGRATION ECOSYSTEM -->
    <section class="py-100 bg-black">
        <div class="container">
            <div class="text-center mb-80 reveal" data-gsap="from:{y:30, opacity:0}">
                <span class="badge-glow mb-3">@lang('Seamless Integration')</span>
                <h2 class="display-5 fw-bold text-white mb-4">@lang('Connect with Your Business Tools')</h2>
                <p class="text-white-70 mx-auto" style="max-width: 700px;">
                    @lang('Our banquet management platform integrates seamlessly with your existing business systems, payment gateways, and communication tools.')
                </p>
            </div>
            
            <div class="row g-4 justify-content-center">
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="integration-logo glass-card--elite p-3 text-center reveal" data-gsap="from:{scale:0.8, opacity:0}">
                        <i class="las la-credit-card fs-2 text-rose"></i>
                        <div class="integration-name mt-2 small">@lang('Payment Gateways')</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="integration-logo glass-card--elite p-3 text-center reveal" data-gsap="from:{scale:0.8, opacity:0, delay:0.1}">
                        <i class="las la-calendar-check fs-2 text-blue"></i>
                        <div class="integration-name mt-2 small">@lang('Booking Systems')</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="integration-logo glass-card--elite p-3 text-center reveal" data-gsap="from:{scale:0.8, opacity:0, delay:0.2}">
                        <i class="las la-user-friends fs-2 text-green"></i>
                        <div class="integration-name mt-2 small">@lang('CRM Platforms')</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="integration-logo glass-card--elite p-3 text-center reveal" data-gsap="from:{scale:0.8, opacity:0, delay:0.3}">
                        <i class="las la-chart-line fs-2 text-purple"></i>
                        <div class="integration-name mt-2 small">@lang('Analytics Tools')</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="integration-logo glass-card--elite p-3 text-center reveal" data-gsap="from:{scale:0.8, opacity:0, delay:0.4}">
                        <i class="las la-sms fs-2 text-orange"></i>
                        <div class="integration-name mt-2 small">@lang('Communication')</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="integration-logo glass-card--elite p-3 text-center reveal" data-gsap="from:{scale:0.8, opacity:0, delay:0.5}">
                        <i class="las la-boxes fs-2 text-teal"></i>
                        <div class="integration-name mt-2 small">@lang('Inventory')</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 14. CTA SECTION -->
    <section class="py-100 bg-gradient-rose position-relative overflow-hidden">
        <div class="bg-glow-white" style="top: 50%; left: 50%; transform: translate(-50%, -50%); width: 800px; height: 800px; background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 70%);"></div>
        <div class="container position-relative z-index-2">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="display-3 fw-bold text-white mb-4 reveal" data-gsap="from:{y:40, opacity:0}">
                        @lang('Elevate Your Banquet Business<br>to Unprecedented Heights')
                    </h2>
                    <p class="fs-5 text-white-90 mb-5 reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        @lang('Join 1,200+ luxury venues, hotels, and event spaces that have increased their banquet revenue by 42% while reducing operational costs by 28%.')
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <a href="{{ route('vendor.request') }}" class="btn-white px-5 py-3 rounded-pill shadow-lg fs-5 fw-semibold text-rose">
                            @lang('Start Free 30-Day Trial')
                        </a>
                        <a href="#features" class="btn-outline-white px-5 py-3 rounded-pill border-2 fs-5">
                            <i class="las la-play-circle me-2"></i>@lang('Watch Product Tour')
                        </a>
                    </div>
                    <p class="text-white-80 mt-4 small reveal" data-gsap="from:{y:20, opacity:0, delay:0.6}">
                        @lang('No setup fees • Dedicated onboarding • 24/7 premium support')
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        // GSAP Animations for Banquet Page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize GSAP ScrollTrigger
            gsap.registerPlugin(ScrollTrigger);

            // Hero section animations
            gsap.from('.banquet-hero h1', {
                y: 50,
                opacity: 0,
                duration: 1.2,
                ease: 'power3.out'
            });

            gsap.from('.banquet-hero p', {
                y: 30,
                opacity: 0,
                duration: 1,
                delay: 0.3,
                ease: 'power3.out'
            });

            gsap.from('.banquet-hero .btn-rose', {
                scale: 0.8,
                opacity: 0,
                duration: 0.8,
                delay: 0.6,
                ease: 'back.out(1.7)'
            });

            // Floating orbs animation
            gsap.to('.floating-orb', {
                y: 20,
                duration: 3,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
                stagger: 0.5
            });

            // Statistics counter animation
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;
                
                const updateCounter = () => {
                    current += step;
                    if (current < target) {
                        counter.textContent = Math.floor(current).toLocaleString();
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target.toLocaleString();
                    }
                };
                
                // Trigger on scroll
                ScrollTrigger.create({
                    trigger: counter,
                    start: 'top 80%',
                    onEnter: updateCounter
                });
            });

            // Feature cards animation
            gsap.utils.toArray('.feature-card').forEach((card, i) => {
                gsap.from(card, {
                    scrollTrigger: {
                        trigger: card,
                        start: 'top 80%',
                        toggleActions: 'play none none none'
                    },
                    y: 50,
                    opacity: 0,
                    duration: 0.8,
                    delay: i * 0.1,
                    ease: 'power3.out'
                });
            });

            // Timeline visualization animation
            gsap.from('.timeline-item', {
                scrollTrigger: {
                    trigger: '.timeline-section',
                    start: 'top 70%',
                    toggleActions: 'play none none none'
                },
                x: -50,
                opacity: 0,
                duration: 0.8,
                stagger: 0.2,
                ease: 'power3.out'
            });

            // Integration logos animation
            gsap.utils.toArray('.integration-logo').forEach((logo, i) => {
                gsap.from(logo, {
                    scrollTrigger: {
                        trigger: logo,
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    scale: 0.5,
                    opacity: 0,
                    duration: 0.6,
                    delay: i * 0.05,
                    ease: 'back.out(1.2)'
                });
            });

            // CTA section animation
            gsap.from('.bg-gradient-rose h2', {
                scrollTrigger: {
                    trigger: '.bg-gradient-rose',
                    start: 'top 70%',
                    toggleActions: 'play none none none'
                },
                y: 40,
                opacity: 0,
                duration: 1,
                ease: 'power3.out'
            });

            // Parallax effect for hero background
            gsap.to('.hero-bg-elements', {
                scrollTrigger: {
                    trigger: '.banquet-hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: true
                },
                y: 100,
                ease: 'none'
            });

            // Scroll indicator animation
            gsap.to('.scroll-indicator', {
                y: 10,
                duration: 1.5,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });
        });
    </script>
@endpush