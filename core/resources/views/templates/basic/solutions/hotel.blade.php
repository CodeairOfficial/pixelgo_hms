@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <!-- 1. HERO SECTION WITH GSAP ANIMATIONS -->
    <section class="hotel-hero-v2 position-relative d-flex align-items-center overflow-hidden layered-bg" style="min-height: 100vh; padding-top: 120px;" data-gsap="from:{y:50, opacity:0, duration:1.2, ease:'power3.out'}">
        <div class="bg-ambient-glow" style="top: -10%; right: -5%;" data-gsap="from:{scale:0.8, opacity:0, duration:1.5, ease:'power2.out'}"></div>
        <div class="container position-relative z-index-2">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="hero-content-elite stagger-reveal">
                        <span class="badge mb-4 reveal badge-glow border-accent text-accent px-3 py-2" data-gsap="from:{y:30, opacity:0, delay:0.2}">@lang('Enterprise PixelGo HMS')</span>
                        <h1 class="display-2 fw-bold mb-4 reveal line-height-sm" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                            <span class="text-white">@lang('The Digital Heart of')</span><br>
                            <span class="gradient-text-alt pulsate-accent" data-gsap="from:{scale:0.9, opacity:0, delay:0.4}">@lang('Luxury Hospitality.')</span>
                        </h1>
                        <p class="fs-5 text-muted-premium mb-5 reveal max-w-500" data-gsap="from:{y:30, opacity:0, delay:0.5}">
                            @lang('Transform your property with PixelGo Elite. Designed for luxury properties that demand precision, scale, and an uncompromising guest experience. Our AI-driven platform handles everything from dynamic pricing to personalized guest journeys.')
                        </p>
                        <div class="d-flex flex-wrap gap-4 reveal" data-gsap="from:{y:30, opacity:0, delay:0.6}">
                            <a href="{{ route('vendor.request') }}" class="glow-btn px-5 py-4 rounded-pill shadow-2xl fs-5" data-gsap="from:{scale:0.9, opacity:0, delay:0.7}"><span>@lang('Deploy PixelGo HMS')</span></a>
                            <a href="#demo" class="glass-btn px-5 py-4 rounded-pill shadow-xl fs-5" data-gsap="from:{scale:0.9, opacity:0, delay:0.8}"><span>@lang('Watch Demo')</span></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="floating-asset reveal" data-gsap="from:{y:60, opacity:0, rotation:5, duration:1.5, ease:'power3.out', delay:0.4}">
                        <img src="{{ getImage('assets/images/frontend/solution/hotel_premium_hero_1776620975368.png') }}" class="img-fluid rounded-4 shadow-2xl border border-white-10 shadow-accent-sm" alt="Elite HMS Dashboard">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. STATISTICS SECTION WITH ANIMATED COUNTERS -->
    <section class="section-rhythm bg-black overflow-hidden py-100" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        <h3 class="display-4 fw-bold text-accent mb-2" data-count="98.7">0</h3>
                        <p class="text-white-50 mb-0">@lang('Occupancy Rate')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <h3 class="display-4 fw-bold text-accent mb-2" data-count="35">0</h3>
                        <p class="text-white-50 mb-0">@lang('Revenue Growth %')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <h3 class="display-4 fw-bold text-accent mb-2" data-count="4.8">0</h3>
                        <p class="text-white-50 mb-0">@lang('Guest Rating')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <h3 class="display-4 fw-bold text-accent mb-2" data-count="99.9">0</h3>
                        <p class="text-white-50 mb-0">@lang('System Uptime')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. FEATURES OVERVIEW WITH GLASS MORPHISM CARDS -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Comprehensive Hotel Management Suite')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('From front desk operations to back-office analytics, PixelGo provides everything you need to run a modern, efficient hotel.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-calendar-check fs-1 text-accent"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Smart Reservations')</h4>
                        <p class="text-muted-premium mb-0">
                            @lang('AI-powered booking engine with dynamic pricing, availability management, and automated upselling recommendations.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-key fs-1 text-accent"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Digital Check-In')</h4>
                        <p class="text-muted-premium mb-0">
                            @lang('Contactless arrival with mobile key distribution, ID verification, and automated room assignment.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-concierge-bell fs-1 text-accent"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Guest Services Hub')</h4>
                        <p class="text-muted-premium mb-0">
                            @lang('Centralized platform for room service, housekeeping requests, maintenance, and personalized guest communications.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. REVENUE MANAGEMENT SYSTEM -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Intelligent Revenue Optimization')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Our AI-driven pricing engine analyzes market demand, competitor rates, historical data, and seasonal trends to maximize your ADR and RevPAR.')
                    </p>
                    <ul class="list-unstyled text-white-50" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <li class="mb-3"><i class="las la-check-circle text-accent me-2"></i> @lang('Dynamic pricing based on real-time demand')</li>
                        <li class="mb-3"><i class="las la-check-circle text-accent me-2"></i> @lang('Competitor rate monitoring and adjustment')</li>
                        <li class="mb-3"><i class="las la-check-circle text-accent me-2"></i> @lang('Forecast-based inventory management')</li>
                        <li class="mb-3"><i class="las la-check-circle text-accent me-2"></i> @lang('Automated upselling and cross-selling')</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="revenue-chart-placeholder" style="height: 300px; background: linear-gradient(135deg, rgba(0,123,255,0.1) 0%, rgba(108,99,255,0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <h4 class="text-accent mb-2">@lang('Revenue Dashboard')</h4>
                                <p class="text-white-50">@lang('Real-time revenue analytics and forecasting')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. HOUSEKEEPING MANAGEMENT -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Mobile Housekeeping Operations')</h2>
                    <p class="text-muted-premium fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Streamline your housekeeping workflow with real-time room status updates, automated task assignment, and quality control checks.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3 text-center">
                                <h5 class="fw-bold mb-1">@lang('Room Turnaround')</h5>
                                <p class="text-accent mb-0">@lang('45 min avg')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3 text-center">
                                <h5 class="fw-bold mb-1">@lang('Quality Score')</h5>
                                <p class="text-accent mb-0">@lang('98.2%')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="housekeeping-demo" style="height: 300px; background: linear-gradient(135deg, rgba(40,199,111,0.1) 0%, rgba(108,99,255,0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-broom fs-1 text-accent mb-3"></i>
                                <h4 class="text-accent mb-2">@lang('Housekeeping Dashboard')</h4>
                                <p class="text-white-50">@lang('Real-time room status and task management')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. GUEST EXPERIENCE PLATFORM -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Personalized Guest Journey')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Create memorable experiences with our comprehensive guest engagement platform.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-mobile-alt fs-1 text-accent"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Mobile App')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Dedicated guest app for room control, service requests, and local recommendations.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-robot fs-1 text-accent"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('AI Concierge')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('24/7 virtual assistant for instant responses to guest queries and recommendations.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-gift fs-1 text-accent"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Personalization')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Tailored experiences based on guest preferences, past stays, and special occasions.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.5}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-comments fs-1 text-accent"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Feedback System')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Real-time guest feedback collection and automated issue resolution workflows.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. INVENTORY & MAINTENANCE MANAGEMENT -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Asset & Maintenance Control')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Track and maintain all hotel assets, from room amenities to kitchen equipment, with predictive maintenance scheduling.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Preventive Maintenance')</h6>
                                <p class="text-accent mb-0 small">@lang('Scheduled checks and alerts')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Inventory Tracking')</h6>
                                <p class="text-accent mb-0 small">@lang('Real-time stock levels')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="maintenance-demo" style="height: 300px; background: linear-gradient(135deg, rgba(255,193,7,0.1) 0%, rgba(253,126,20,0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-tools fs-1 text-accent mb-3"></i>
                                <h4 class="text-accent mb-2">@lang('Maintenance Dashboard')</h4>
                                <p class="text-white-50">@lang('Asset tracking and work order management')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. REPORTING & ANALYTICS -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Business Intelligence Dashboard')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Make data-driven decisions with comprehensive analytics and customizable reports.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <h5 class="fw-bold mb-3">@lang('Financial Reports')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-chart-line text-accent me-2"></i> @lang('P&L Statements')</li>
                            <li class="mb-2"><i class="las la-money-bill-wave text-accent me-2"></i> @lang('Revenue Analysis')</li>
                            <li class="mb-2"><i class="las la-percentage text-accent me-2"></i> @lang('Occupancy Metrics')</li>
                            <li class="mb-2"><i class="las la-chart-pie text-accent me-2"></i> @lang('Channel Performance')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <h5 class="fw-bold mb-3">@lang('Operational Insights')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-user-clock text-accent me-2"></i> @lang('Staff Productivity')</li>
                            <li class="mb-2"><i class="las la-star text-accent me-2"></i> @lang('Guest Satisfaction')</li>
                            <li class="mb-2"><i class="las la-clock text-accent me-2"></i> @lang('Service Response Times')</li>
                            <li class="mb-2"><i class="las la-sync text-accent me-2"></i> @lang('Turnaround Analytics')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <h5 class="fw-bold mb-3">@lang('Market Intelligence')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-chart-bar text-accent me-2"></i> @lang('Competitor Benchmarking')</li>
                            <li class="mb-2"><i class="las la-trend-up text-accent me-2"></i> @lang('Market Trends')</li>
                            <li class="mb-2"><i class="las la-calendar text-accent me-2"></i> @lang('Seasonal Forecasting')</li>
                            <li class="mb-2"><i class="las la-bullseye text-accent me-2"></i> @lang('Demand Prediction')</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. INTEGRATION ECOSYSTEM -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Seamless Integration Ecosystem')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Connect with the tools and platforms you already use to create a unified hospitality ecosystem.')
                </p>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-2 col-md-3 col-4">
                    <div class="glass-card--elite p-3 text-center" data-gsap="from:{scale:0.8, opacity:0, delay:0.2}">
                        <i class="las la-credit-card fs-2 text-accent mb-2"></i>
                        <p class="mb-0 small">@lang('Payment Gateways')</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-4">
                    <div class="glass-card--elite p-3 text-center" data-gsap="from:{scale:0.8, opacity:0, delay:0.3}">
                        <i class="las la-calendar-alt fs-2 text-accent mb-2"></i>
                        <p class="mb-0 small">@lang('Channel Managers')</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-4">
                    <div class="glass-card--elite p-3 text-center" data-gsap="from:{scale:0.8, opacity:0, delay:0.4}">
                        <i class="las la-door-closed fs-2 text-accent mb-2"></i>
                        <p class="mb-0 small">@lang('Door Lock Systems')</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-4">
                    <div class="glass-card--elite p-3 text-center" data-gsap="from:{scale:0.8, opacity:0, delay:0.5}">
                        <i class="las la-phone fs-2 text-accent mb-2"></i>
                        <p class="mb-0 small">@lang('PBX Systems')</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-4">
                    <div class="glass-card--elite p-3 text-center" data-gsap="from:{scale:0.8, opacity:0, delay:0.6}">
                        <i class="las la-utensils fs-2 text-accent mb-2"></i>
                        <p class="mb-0 small">@lang('POS Systems')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. SECURITY & COMPLIANCE -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Enterprise-Grade Security')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Protect guest data and ensure regulatory compliance with our comprehensive security framework.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('GDPR Compliant')</h6>
                                <p class="text-accent mb-0 small">@lang('Data protection certified')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('PCI DSS Level 1')</h6>
                                <p class="text-accent mb-0 small">@lang('Payment security standard')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('256-bit Encryption')</h6>
                                <p class="text-accent mb-0 small">@lang('Military-grade security')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('SOC 2 Type II')</h6>
                                <p class="text-accent mb-0 small">@lang('Audited annually')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="security-demo" style="height: 300px; background: linear-gradient(135deg, rgba(0,123,255,0.1) 0%, rgba(40,199,111,0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-shield-alt fs-1 text-accent mb-3"></i>
                                <h4 class="text-accent mb-2">@lang('Security Dashboard')</h4>
                                <p class="text-white-50">@lang('Real-time security monitoring and alerts')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. MOBILE MANAGEMENT APP -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Manage On The Go')</h2>
                    <p class="text-muted-premium fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Stay connected to your hotel operations from anywhere with our powerful mobile management app.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Real-time Alerts')</h6>
                                <p class="text-accent mb-0 small">@lang('Instant notifications')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Approval Workflows')</h6>
                                <p class="text-accent mb-0 small">@lang('Mobile approvals')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Dashboard Access')</h6>
                                <p class="text-accent mb-0 small">@lang('Full functionality')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Offline Mode')</h6>
                                <p class="text-accent mb-0 small">@lang('Work without internet')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="mobile-demo" style="height: 300px; background: linear-gradient(135deg, rgba(108,99,255,0.1) 0%, rgba(255,99,132,0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-mobile fs-1 text-accent mb-3"></i>
                                <h4 class="text-accent mb-2">@lang('Mobile Manager')</h4>
                                <p class="text-white-50">@lang('Complete hotel control in your pocket')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. SCALABILITY & PERFORMANCE -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Built for Scale & Performance')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('PixelGo Elite is engineered to handle properties of any size, from boutique hotels to global chains with thousands of rooms.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-server fs-1 text-accent"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Cloud Architecture')</h5>
                        <p class="text-muted-premium mb-0">
                            @lang('Auto-scaling infrastructure that grows with your business, ensuring consistent performance during peak seasons.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-bolt fs-1 text-accent"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('High Availability')</h5>
                        <p class="text-muted-premium mb-0">
                            @lang('99.9% uptime SLA with multi-region redundancy, automatic failover, and zero-downtime deployments.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-chart-line fs-1 text-accent"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Performance Monitoring')</h5>
                        <p class="text-muted-premium mb-0">
                            @lang('Real-time performance dashboards, predictive analytics, and automated optimization recommendations.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 13. IMPLEMENTATION & SUPPORT -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Seamless Implementation')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Our expert team ensures a smooth transition with minimal disruption to your operations.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Dedicated Team')</h6>
                                <p class="text-accent mb-0 small">@lang('Implementation specialists')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Data Migration')</h6>
                                <p class="text-accent mb-0 small">@lang('Seamless data transfer')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Staff Training')</h6>
                                <p class="text-accent mb-0 small">@lang('Comprehensive onboarding')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('24/7 Support')</h6>
                                <p class="text-accent mb-0 small">@lang('Round-the-clock assistance')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="support-demo" style="height: 300px; background: linear-gradient(135deg, rgba(255,193,7,0.1) 0%, rgba(40,199,111,0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-headset fs-1 text-accent mb-3"></i>
                                <h4 class="text-accent mb-2">@lang('Premium Support')</h4>
                                <p class="text-white-50">@lang('Dedicated account management')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 14. ROI & BUSINESS VALUE -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Proven Business Impact')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('PixelGo Elite delivers measurable ROI through increased efficiency, revenue growth, and enhanced guest satisfaction.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <h3 class="display-4 fw-bold text-accent mb-2">35%</h3>
                        <p class="text-muted-premium mb-0">@lang('Operational Efficiency')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <h3 class="display-4 fw-bold text-accent mb-2">28%</h3>
                        <p class="text-muted-premium mb-0">@lang('Revenue Increase')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <h3 class="display-4 fw-bold text-accent mb-2">42%</h3>
                        <p class="text-muted-premium mb-0">@lang('Guest Satisfaction')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.5}">
                        <h3 class="display-4 fw-bold text-accent mb-2">67%</h3>
                        <p class="text-muted-premium mb-0">@lang('Staff Productivity')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 15. CUSTOMER SUCCESS STORIES -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Trusted by Industry Leaders')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Join hundreds of luxury properties worldwide that have transformed their operations with PixelGo Elite.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="testimonial-quote mb-4">
                            <i class="las la-quote-left fs-2 text-accent"></i>
                        </div>
                        <p class="text-muted-premium mb-4">
                            @lang('PixelGo Elite transformed our 500-room luxury resort. Revenue increased by 32% in the first year, and guest satisfaction scores reached an all-time high.')
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-placeholder rounded-circle" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6c63ff, #ff6384);"></div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="fw-bold mb-0">@lang('Michael Rodriguez')</h6>
                                <p class="text-accent mb-0 small">@lang('General Manager, Grand Luxe Resort')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="testimonial-quote mb-4">
                            <i class="las la-quote-left fs-2 text-accent"></i>
                        </div>
                        <p class="text-muted-premium mb-4">
                            @lang('The AI-driven pricing engine alone paid for the entire system in 6 months. Our ADR increased by 18% while maintaining 95% occupancy.')
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-placeholder rounded-circle" style="width: 50px; height: 50px; background: linear-gradient(135deg, #28c76f, #00c9ff);"></div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="fw-bold mb-0">@lang('Sarah Chen')</h6>
                                <p class="text-accent mb-0 small">@lang('Revenue Director, Urban Boutique Hotel')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="testimonial-quote mb-4">
                            <i class="las la-quote-left fs-2 text-accent"></i>
                        </div>
                        <p class="text-muted-premium mb-4">
                            @lang('Implementation was seamless. Our staff adapted quickly, and the mobile management app gives me real-time visibility across all 12 properties.')
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-placeholder rounded-circle" style="width: 50px; height: 50px; background: linear-gradient(135deg, #ff9f43, #7367f0);"></div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="fw-bold mb-0">@lang('James Wilson')</h6>
                                <p class="text-accent mb-0 small">@lang('COO, Global Hotel Group')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 16. GET STARTED CTA -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center">
                <h2 class="display-4 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Ready to Transform Your Hotel?')</h2>
                <p class="text-white-50 fs-5 mb-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Schedule a personalized demo and see how PixelGo Elite can elevate your property to new heights.')
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-4" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                    <a href="{{ route('vendor.request') }}" class="glow-btn px-5 py-4 rounded-pill shadow-2xl fs-5"><span>@lang('Request a Demo')</span></a>
                    <a href="{{ route('contact') }}" class="glass-btn px-5 py-4 rounded-pill shadow-xl fs-5"><span>@lang('Contact Sales')</span></a>
                    <a href="{{ route('contact') }}" class="outline-btn px-5 py-4 rounded-pill fs-5"><span>@lang('View Pricing')</span></a>
                </div>
                <p class="text-white-30 mt-5 small" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                    @lang('No credit card required • 30-day free trial • Full implementation support')
                </p>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        // GSAP Animations for Hotel Page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize GSAP ScrollTrigger
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);

                // Hero section animations
                gsap.from('.hotel-hero-v2 h1', {
                    y: 50,
                    opacity: 0,
                    duration: 1.2,
                    ease: 'power3.out'
                });

                gsap.from('.hotel-hero-v2 p', {
                    y: 30,
                    opacity: 0,
                    duration: 1,
                    delay: 0.3,
                    ease: 'power3.out'
                });

                gsap.from('.hotel-hero-v2 .glow-btn', {
                    scale: 0.8,
                    opacity: 0,
                    duration: 0.8,
                    delay: 0.6,
                    ease: 'back.out(1.7)'
                });

                // Floating asset animation
                gsap.to('.floating-asset', {
                    y: 20,
                    duration: 3,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut'
                });

                // Statistics counter animation
                const counters = document.querySelectorAll('[data-count]');
                counters.forEach(counter => {
                    const target = parseFloat(counter.getAttribute('data-count'));
                    const duration = 2000;
                    const step = target / (duration / 16);
                    let current = 0;
                    
                    const updateCounter = () => {
                        current += step;
                        if (current < target) {
                            counter.textContent = current.toFixed(1);
                            requestAnimationFrame(updateCounter);
                        } else {
                            counter.textContent = target.toFixed(1);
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
                gsap.utils.toArray('.glass-card--elite').forEach((card, i) => {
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

                // Testimonial cards animation
                gsap.utils.toArray('.testimonial-card').forEach((card, i) => {
                    gsap.from(card, {
                        scrollTrigger: {
                            trigger: card,
                            start: 'top 85%',
                            toggleActions: 'play none none none'
                        },
                        scale: 0.9,
                        opacity: 0,
                        duration: 0.6,
                        delay: i * 0.1,
                        ease: 'back.out(1.2)'
                    });
                });

                // CTA section animation
                gsap.from('.section-rhythm h2', {
                    scrollTrigger: {
                        trigger: '.section-rhythm',
                        start: 'top 70%',
                        toggleActions: 'play none none none'
                    },
                    y: 40,
                    opacity: 0,
                    duration: 1,
                    ease: 'power3.out'
                });

                // Parallax effect for hero background
                gsap.to('.bg-ambient-glow', {
                    scrollTrigger: {
                        trigger: '.hotel-hero-v2',
                        start: 'top top',
                        end: 'bottom top',
                        scrub: true
                    },
                    y: 100,
                    ease: 'none'
                });

                // Auto-animate elements with data-gsap attributes
                document.querySelectorAll('[data-gsap]').forEach(el => {
                    try {
                        const gsapConfig = JSON.parse(el.getAttribute('data-gsap').replace(/'/g, '"'));
                        gsap.from(el, {
                            scrollTrigger: {
                                trigger: el,
                                start: 'top 85%',
                                toggleActions: 'play none none none'
                            },
                            ...gsapConfig
                        });
                    } catch (e) {
                        console.log('Invalid GSAP config:', el.getAttribute('data-gsap'));
                    }
                });
            }
        });
    </script>
@endpush