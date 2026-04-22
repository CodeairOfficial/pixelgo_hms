@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <!-- 1. HERO SECTION -->
    <section class="bar-hero position-relative d-flex align-items-center overflow-hidden layered-bg" style="min-height: 100vh; padding-top: 120px; background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);">
        <div class="bg-glow-purple" style="top: -10%; right: -5%; width: 600px; height: 600px; background: radial-gradient(circle, rgba(147, 51, 234, 0.15) 0%, rgba(147, 51, 234, 0) 70%);"></div>
        <div class="bg-glow-blue" style="bottom: -10%; left: -5%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, rgba(59, 130, 246, 0) 70%);"></div>
        <div class="container position-relative z-index-2">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="stagger-reveal">
                        <span class="badge mb-4 reveal badge-glow border-purple text-purple px-4 py-2" data-gsap="from:{y:30, opacity:0}">@lang('Nightlife Intelligence Platform')</span>
                        <h1 class="display-2 fw-bold text-white mb-4 reveal" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                            @lang('Elevate Every<br>Pour with')
                            <span class="text-gradient-purple-blue">@lang('Precision')</span>
                        </h1>
                        <p class="fs-5 text-white-70 mb-5 reveal" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                            @lang('From micro-pour tracking to VIP lounge reservations, PixelGo Bar is the definitive OS for high-stakes nightlife properties. Real-time inventory, automated pricing, and guest experience analytics in one unified platform.')
                        </p>
                        <div class="d-flex flex-wrap gap-3 reveal" data-gsap="from:{y:30, opacity:0, delay:0.6}">
                            <a href="{{ route('vendor.request') }}" class="btn-gradient-purple px-5 py-3 rounded-pill shadow-lg fs-5 fw-semibold">
                                @lang('Start Free Trial')
                            </a>
                            <a href="#features" class="btn-glass px-5 py-3 rounded-pill border border-purple-500 text-purple-300 fs-5">
                                @lang('Explore Features')
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="floating-asset reveal" data-gsap="from:{y:50, opacity:0, delay:0.8}">
                        <div class="position-relative">
                            <img src="{{ getImage('assets/images/frontend/solution/bar_premium_hero_1776621115508.png') }}" 
                                 class="img-fluid rounded-4 shadow-2xl border border-white-10" 
                                 alt="Elite Bar Dashboard">
                            <div class="floating-badge position-absolute top-0 start-0 mt-4 ms-4 bg-dark-purple text-white px-3 py-2 rounded-pill">
                                <i class="las la-chart-line me-2"></i>@lang('Live Analytics')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. STATISTICS SECTION -->
    <section class="py-100 bg-dark-900" id="statistics">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="glass-card p-4 text-center reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="stat-icon mb-3 text-purple">
                            <i class="las la-glass-martini-alt fs-1"></i>
                        </div>
                        <h3 class="counter fw-bold text-white mb-2" data-count="98.5">0</h3>
                        <p class="text-white-60 mb-0">@lang('Pour Accuracy %')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card p-4 text-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        <div class="stat-icon mb-3 text-blue">
                            <i class="las la-wine-bottle fs-1"></i>
                        </div>
                        <h3 class="counter fw-bold text-white mb-2" data-count="23.7">0</h3>
                        <p class="text-white-60 mb-0">@lang('Inventory Waste Reduction %')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card p-4 text-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="stat-icon mb-3 text-green">
                            <i class="las la-couch fs-1"></i>
                        </div>
                        <h3 class="counter fw-bold text-white mb-2" data-count="42">0</h3>
                        <p class="text-white-60 mb-0">@lang('VIP Table Turnover Increase %')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card p-4 text-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <div class="stat-icon mb-3 text-pink">
                            <i class="las la-user-friends fs-1"></i>
                        </div>
                        <h3 class="counter fw-bold text-white mb-2" data-count="65">0</h3>
                        <p class="text-white-60 mb-0">@lang('Guest Satisfaction Score')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. FEATURES OVERVIEW -->
    <section class="py-100 bg-black" id="features">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-4 fw-bold text-white mb-4 reveal" data-gsap="from:{y:40, opacity:0}">
                    @lang('Comprehensive Bar Management<br>')
                    <span class="text-gradient-purple-blue">@lang('Platform Features')</span>
                </h2>
                <p class="fs-5 text-white-60 mx-auto reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}" style="max-width: 700px;">
                    @lang('Everything you need to run a profitable, efficient, and guest-centric bar operation.')
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card p-5 h-100 reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="feature-icon mb-4 text-purple">
                            <i class="las la-wine-bottle fs-2"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Smart Inventory Tracking')</h4>
                        <p class="text-white-60 mb-0">
                            @lang('Track every bottle, keg, and ingredient with milliliter precision. Automatic stock alerts, par level management, and supplier integration.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card p-5 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        <div class="feature-icon mb-4 text-blue">
                            <i class="las la-calculator fs-2"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Pour Cost Control')</h4>
                        <p class="text-white-60 mb-0">
                            @lang('Monitor pour costs in real-time with variance analysis. Set target pour costs and get alerts when actual costs deviate.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card p-5 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="feature-icon mb-4 text-green">
                            <i class="las la-couch fs-2"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('VIP Table Management')</h4>
                        <p class="text-white-60 mb-0">
                            @lang('Manage VIP sections, bottle service, and table reservations. Dynamic pricing, minimum spend enforcement, and guest history tracking.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card p-5 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <div class="feature-icon mb-4 text-pink">
                            <i class="las la-clock fs-2"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Dynamic Pricing Engine')</h4>
                        <p class="text-white-60 mb-0">
                            @lang('Automated happy hour pricing, peak time surcharges, and event-based pricing. Real-time price adjustments based on demand.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card p-5 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <div class="feature-icon mb-4 text-yellow">
                            <i class="las la-chart-bar fs-2"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Staff Performance Analytics')</h4>
                        <p class="text-white-60 mb-0">
                            @lang('Track bartender efficiency, sales performance, and pour accuracy. Identify training opportunities and reward top performers.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card glass-card p-5 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.5}">
                        <div class="feature-icon mb-4 text-cyan">
                            <i class="las la-receipt fs-2"></i>
                        </div>
                        <h4 class="text-white mb-3">@lang('Compliance & Reporting')</h4>
                        <p class="text-white-60 mb-0">
                            @lang('Automated excise tax calculations, sales reporting, and audit trails. Generate compliance reports with one click.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. INVENTORY MANAGEMENT DEMO -->
    <section class="py-100 bg-dark-900">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="reveal" data-gsap="from:{x:-50, opacity:0}">
                        <span class="badge bg-purple-900 text-purple-300 mb-3">@lang('Inventory Intelligence')</span>
                        <h2 class="display-5 fw-bold text-white mb-4">
                            @lang('Real-Time Stock<br>Visibility')
                        </h2>
                        <p class="text-white-60 mb-4">
                            @lang('Track every bottle from delivery to pour. Get real-time alerts when stock reaches reorder points, track shrinkage, and optimize inventory levels.')
                        </p>
                        <ul class="list-unstyled text-white-60 mb-5">
                            <li class="mb-3">
                                <i class="las la-check-circle text-purple me-2"></i>
                                @lang('ML-based consumption forecasting')
                            </li>
                            <li class="mb-3">
                                <i class="las la-check-circle text-purple me-2"></i>
                                @lang('Automated supplier ordering')
                            </li>
                            <li class="mb-3">
                                <i class="las la-check-circle text-purple me-2"></i>
                                @lang('Theoretical vs actual variance tracking')
                            </li>
                            <li class="mb-3">
                                <i class="las la-check-circle text-purple me-2"></i>
                                @lang('Batch and expiry date tracking')
                            </li>
                        </ul>
                        <a href="#demo" class="btn-gradient-purple px-4 py-3 rounded-pill">
                            @lang('View Live Demo')
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card p-4 reveal" data-gsap="from:{x:50, opacity:0, delay:0.3}">
                        <div class="inventory-demo">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="text-white mb-0">@lang('Live Inventory Dashboard')</h5>
                                <span class="badge bg-green-900 text-green-300">@lang('Updated 2 min ago')</span>
                            </div>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white-60">@lang('Premium Whiskey')</span>
                                    <span class="text-white">12.5L / 60L</span>
                                </div>
                                <div class="progress bg-dark-700" style="height: 8px;">
                                    <div class="progress-bar bg-gradient-purple" style="width: 21%;"></div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white-60">@lang('Vodka')</span>
                                    <span class="text-white">45L / 120L</span>
                                </div>
                                <div class="progress bg-dark-700" style="height: 8px;">
                                    <div class="progress-bar bg-gradient-blue" style="width: 38%;"></div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white-60">@lang('Craft Beer')</span>
                                    <span class="text-white">18 kegs / 40 kegs</span>
                                </div>
                                <div class="progress bg-dark-700" style="height: 8px;">
                                    <div class="progress-bar bg-gradient-green" style="width: 45%;"></div>
                                </div>
                            </div>
                            <div class="alert alert-purple mt-4">
                                <i class="las la-bell me-2"></i>
                                @lang('Reorder alert: Gin stock below 20%')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. VIP TABLE MANAGEMENT -->
    <section class="py-100 bg-black">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-4 fw-bold text-white mb-4 reveal" data-gsap="from:{y:40, opacity:0}">
                    @lang('Elite VIP Table<br>')
                    <span class="text-gradient-purple-blue">@lang('Management System')</span>
                </h2>
                <p class="fs-5 text-white-60 mx-auto reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}" style="max-width: 700px;">
                    @lang('Maximize revenue from premium seating with intelligent table management, dynamic pricing, and guest experience tracking.')
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card p-5 h-100 text-center reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="vip-icon mb-4">
                            <div class="rounded-circle bg-purple-900 p-4 d-inline-block">
                                <i class="las la-crown fs-2 text-purple"></i>
                            </div>
                        </div>
                        <h4 class="text-white mb-3">@lang('Table Reservation')</h4>
                        <p class="text-white-60">
                            @lang('Online reservations with deposit collection, guest preferences, and special requests. Integration with booking platforms.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card p-5 h-100 text-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        <div class="vip-icon mb-4">
                            <div class="rounded-circle bg-blue-900 p-4 d-inline-block">
                                <i class="las la-champagne-glasses fs-2 text-blue"></i>
                            </div>
                        </div>
                        <h4 class="text-white mb-3">@lang('Bottle Service')</h4>
                        <p class="text-white-60">
                            @lang('End-to-end bottle service management from ordering to delivery. Track bottle history, mixers, and garnish preferences.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card p-5 h-100 text-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="vip-icon mb-4">
                            <div class="rounded-circle bg-pink-900 p-4 d-inline-block">
                                <i class="las la-user-tie fs-2 text-pink"></i>
                            </div>
                        </div>
                        <h4 class="text-white mb-3">@lang('Guest Recognition')</h4>
                        <p class="text-white-60">
                            @lang('Recognize VIP guests, track preferences, and provide personalized service. Integration with CRM for guest history.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. DYNAMIC PRICING SYSTEM -->
    <section class="py-100 bg-dark-900">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="reveal" data-gsap="from:{x:50, opacity:0}">
                        <span class="badge bg-blue-900 text-blue-300 mb-3">@lang('Revenue Optimization')</span>
                        <h2 class="display-5 fw-bold text-white mb-4">
                            @lang('Intelligent Dynamic<br>Pricing')
                        </h2>
                        <p class="text-white-60 mb-4">
                            @lang('Automatically adjust prices based on demand, time of day, events, and inventory levels. Maximize revenue during peak hours.')
                        </p>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-start">
                                    <i class="las la-bolt text-blue fs-4 me-3 mt-1"></i>
                                    <div>
                                        <h5 class="text-white mb-2">@lang('Peak Pricing')</h5>
                                        <p class="text-white-60 small mb-0">@lang('Automatic price increases during busy hours')</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-start">
                                    <i class="las la-clock text-purple fs-4 me-3 mt-1"></i>
                                    <div>
                                        <h5 class="text-white mb-2">@lang('Happy Hour')</h5>
                                        <p class="text-white-60 small mb-0">@lang('Scheduled discounts during off-peak times')</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-start">
                                    <i class="las la-calendar-alt text-green fs-4 me-3 mt-1"></i>
                                    <div>
                                        <h5 class="text-white mb-2">@lang('Event Pricing')</h5>
                                        <p class="text-white-60 small mb-0">@lang('Special pricing for concerts, sports events')</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-start">
                                    <i class="las la-percent text-pink fs-4 me-3 mt-1"></i>
                                    <div>
                                        <h5 class="text-white mb-2">@lang('Inventory-Based')</h5>
                                        <p class="text-white-60 small mb-0">@lang('Discount slow-moving stock automatically')</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="glass-card p-5 reveal" data-gsap="from:{x:-50, opacity:0, delay:0.3}">
                        <div class="pricing-demo">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="text-white mb-0">@lang('Live Pricing Dashboard')</h5>
                                <div class="badge bg-purple-900 text-purple-300">@lang('Active Now')</div>
                            </div>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white-60">@lang('Friday Night (8PM-12AM)')</span>
                                    <span class="text-white">+25%</span>
                                </div>
                                <div class="progress bg-dark-700" style="height: 8px;">
                                    <div class="progress-bar bg-gradient-purple" style="width: 85%;"></div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white-60">@lang('Happy Hour (4PM-7PM)')</span>
                                    <span class="text-white">-15%</span>
                                </div>
                                <div class="progress bg-dark-700" style="height: 8px;">
                                    <div class="progress-bar bg-gradient-blue" style="width: 40%;"></div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white-60">@lang('Concert Night Surcharge')</span>
                                    <span class="text-white">+35%</span>
                                </div>
                                <div class="progress bg-dark-700" style="height: 8px;">
                                    <div class="progress-bar bg-gradient-pink" style="width: 95%;"></div>
                                </div>
                            </div>
                            <div class="alert alert-info mt-4">
                                <i class="las la-chart-line me-2"></i>
                                @lang('Dynamic pricing increased revenue by 23% this month')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. STAFF PERFORMANCE ANALYTICS -->
    <section class="py-100 bg-black">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-4 fw-bold text-white mb-4 reveal" data-gsap="from:{y:40, opacity:0}">
                    @lang('Bartender Performance<br>')
                    <span class="text-gradient-purple-blue">@lang('& Analytics')</span>
                </h2>
                <p class="fs-5 text-white-60 mx-auto reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}" style="max-width: 700px;">
                    @lang('Track, analyze, and optimize your staff performance with real-time metrics and actionable insights.')
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="glass-card p-5 h-100 reveal" data-gsap="from:{y:30, opacity:0}">
                        <h4 class="text-white mb-4">
                            <i class="las la-tachometer-alt text-purple me-2"></i>
                            @lang('Performance Metrics')
                        </h4>
                        <div class="staff-metrics">
                            <div class="metric-item d-flex justify-content-between align-items-center mb-3">
                                <span class="text-white-60">@lang('Pour Accuracy')</span>
                                <span class="text-white fw-bold">98.7%</span>
                            </div>
                            <div class="metric-item d-flex justify-content-between align-items-center mb-3">
                                <span class="text-white-60">@lang('Sales per Hour')</span>
                                <span class="text-white fw-bold">$245</span>
                            </div>
                            <div class="metric-item d-flex justify-content-between align-items-center mb-3">
                                <span class="text-white-60">@lang('Upsell Rate')</span>
                                <span class="text-white fw-bold">32%</span>
                            </div>
                            <div class="metric-item d-flex justify-content-between align-items-center mb-3">
                                <span class="text-white-60">@lang('Guest Satisfaction')</span>
                                <span class="text-white fw-bold">4.8/5</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="glass-card p-5 h-100 reveal" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        <h4 class="text-white mb-4">
                            <i class="las la-award text-blue me-2"></i>
                            @lang('Incentive Programs')
                        </h4>
                        <p class="text-white-60 mb-4">
                            @lang('Automated incentive calculations based on performance metrics. Reward top performers and identify training opportunities.')
                        </p>
                        <ul class="list-unstyled text-white-60">
                            <li class="mb-2">
                                <i class="las la-check-circle text-green me-2"></i>
                                @lang('Monthly performance bonuses')
                            </li>
                            <li class="mb-2">
                                <i class="las la-check-circle text-green me-2"></i>
                                @lang('Upsell commission tracking')
                            </li>
                            <li class="mb-2">
                                <i class="las la-check-circle text-green me-2"></i>
                                @lang('Accuracy-based rewards')
                            </li>
                            <li class="mb-2">
                                <i class="las la-check-circle text-green me-2"></i>
                                @lang('Guest feedback incentives')
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. COMPLIANCE & REPORTING -->
    <section class="py-100 bg-dark-900">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="reveal" data-gsap="from:{x:-50, opacity:0}">
                        <span class="badge bg-green-900 text-green-300 mb-3">@lang('Compliance Ready')</span>
                        <h2 class="display-5 fw-bold text-white mb-4">
                            @lang('Automated Compliance<br>& Tax Reporting')
                        </h2>
                        <p class="text-white-60 mb-4">
                            @lang('Stay compliant with liquor laws, excise taxes, and sales reporting requirements. Automated calculations and audit-ready reports.')
                        </p>
                        <div class="compliance-features">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="d-flex align-items-start">
                                        <div class="compliance-icon rounded-circle bg-green-900 p-3 me-3">
                                            <i class="las la-file-invoice-dollar text-green fs-4"></i>
                                        </div>
                                        <div>
                                            <h5 class="text-white mb-2">@lang('Excise Tax')</h5>
                                            <p class="text-white-60 small mb-0">@lang('Automated tax calculations by category')</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="d-flex align-items-start">
                                        <div class="compliance-icon rounded-circle bg-blue-900 p-3 me-3">
                                            <i class="las la-shield-alt text-blue fs-4"></i>
                                        </div>
                                        <div>
                                            <h5 class="text-white mb-2">@lang('Age Verification')</h5>
                                            <p class="text-white-60 small mb-0">@lang('Digital ID scanning and validation')</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="d-flex align-items-start">
                                        <div class="compliance-icon rounded-circle bg-purple-900 p-3 me-3">
                                            <i class="las la-chart-pie text-purple fs-4"></i>
                                        </div>
                                        <div>
                                            <h5 class="text-white mb-2">@lang('Sales Reporting')</h5>
                                            <p class="text-white-60 small mb-0">@lang('Real-time sales tax calculations')</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="d-flex align-items-start">
                                        <div class="compliance-icon rounded-circle bg-pink-900 p-3 me-3">
                                            <i class="las la-clipboard-check text-pink fs-4"></i>
                                        </div>
                                        <div>
                                            <h5 class="text-white mb-2">@lang('Audit Trail')</h5>
                                            <p class="text-white-60 small mb-0">@lang('Complete transaction history tracking')</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card p-5 reveal" data-gsap="from:{x:50, opacity:0, delay:0.3}">
                        <div class="compliance-demo">
                            <h5 class="text-white mb-4">@lang('Compliance Dashboard')</h5>
                            <div class="compliance-status mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-white-60">@lang('Excise Tax Due')</span>
                                    <span class="text-white fw-bold">$2,847.50</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-white-60">@lang('Sales Tax Collected')</span>
                                    <span class="text-white fw-bold">$8,452.30</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-white-60">@lang('Age Verifications')</span>
                                    <span class="text-white fw-bold">1,247</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-white-60">@lang('Compliance Score')</span>
                                    <span class="badge bg-green-900 text-green-300">98%</span>
                                </div>
                            </div>
                            <div class="alert alert-success mt-4">
                                <i class="las la-check-circle me-2"></i>
                                @lang('All compliance requirements met for current period')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. INTEGRATION ECOSYSTEM -->
    <section class="py-100 bg-black">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-4 fw-bold text-white mb-4 reveal" data-gsap="from:{y:40, opacity:0}">
                    @lang('Seamless<br>')
                    <span class="text-gradient-purple-blue">@lang('Integration Ecosystem')</span>
                </h2>
                <p class="fs-5 text-white-60 mx-auto reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}" style="max-width: 700px;">
                    @lang('Connect with your existing systems and third-party services for a unified bar management experience.')
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="integration-card glass-card p-4 text-center reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="integration-icon mb-3">
                            <i class="las la-cash-register fs-2 text-purple"></i>
                        </div>
                        <h6 class="text-white mb-2">@lang('POS Systems')</h6>
                        <p class="text-white-60 small mb-0">@lang('Toast, Square, Lightspeed')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="integration-card glass-card p-4 text-center reveal" data-gsap="from:{y:30, opacity:0}">
                        <div class="integration-icon mb-3">
                            <i class="las la-boxes fs-2 text-blue"></i>
                        </div>
                        <h6 class="text-white mb-2">@lang('Inventory Systems')</h6>
                        <p class="text-white-60 small mb-0">@lang('BevSpot, BarTrack, BinWise')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="integration-card glass-card p-4 text-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        <div class="integration-icon mb-3">
                            <i class="las la-credit-card fs-2 text-green"></i>
                        </div>
                        <h6 class="text-white mb-2">@lang('Payment Gateways')</h6>
                        <p class="text-white-60 small mb-0">@lang('Stripe, PayPal, Square')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="integration-card glass-card p-4 text-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="integration-icon mb-3">
                            <i class="las la-calendar-check fs-2 text-rose"></i>
                        </div>
                        <h6 class="text-white mb-2">@lang('Reservation Systems')</h6>
                        <p class="text-white-60 small mb-0">@lang('OpenTable, Resy, SevenRooms')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. CTA SECTION -->
    <section class="py-100 bg-gradient-dark position-relative overflow-hidden">
        <div class="bg-glow-purple" style="top: 50%; left: 50%; transform: translate(-50%, -50%); width: 800px; height: 800px; background: radial-gradient(circle, rgba(147, 51, 234, 0.1) 0%, rgba(147, 51, 234, 0) 70%);"></div>
        <div class="container position-relative z-index-2">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="display-3 fw-bold text-white mb-4 reveal" data-gsap="from:{y:40, opacity:0}">
                        @lang('Ready to Transform<br>Your Bar Operations?')
                    </h2>
                    <p class="fs-5 text-white-70 mb-5 reveal" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        @lang('Join 500+ elite bars, lounges, and nightclubs using PixelGo Bar to increase revenue by 35% and reduce waste by 22%.')
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center reveal" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <a href="{{ route('vendor.request') }}" class="btn-gradient-purple px-5 py-3 rounded-pill shadow-lg fs-5 fw-semibold">
                            @lang('Start Free 14-Day Trial')
                        </a>
                        <a href="#features" class="btn-glass px-5 py-3 rounded-pill border border-white-20 text-white fs-5">
                            <i class="las la-play-circle me-2"></i>@lang('Watch Demo')
                        </a>
                    </div>
                    <p class="text-white-50 mt-4 small reveal" data-gsap="from:{y:20, opacity:0, delay:0.6}">
                        @lang('No credit card required • Cancel anytime • Full support included')
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        // GSAP Animations for Bar Page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize GSAP ScrollTrigger
            gsap.registerPlugin(ScrollTrigger);

            // Hero section animations
            gsap.from('.bar-hero h1', {
                y: 50,
                opacity: 0,
                duration: 1.2,
                ease: 'power3.out'
            });

            gsap.from('.bar-hero p', {
                y: 30,
                opacity: 0,
                duration: 1,
                delay: 0.3,
                ease: 'power3.out'
            });

            gsap.from('.bar-hero .btn-gradient-purple', {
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

            // Integration cards animation
            gsap.utils.toArray('.integration-card').forEach((card, i) => {
                gsap.from(card, {
                    scrollTrigger: {
                        trigger: card,
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    },
                    scale: 0.8,
                    opacity: 0,
                    duration: 0.6,
                    delay: i * 0.05,
                    ease: 'back.out(1.2)'
                });
            });

            // CTA section animation
            gsap.from('.bg-gradient-dark h2', {
                scrollTrigger: {
                    trigger: '.bg-gradient-dark',
                    start: 'top 70%',
                    toggleActions: 'play none none none'
                },
                y: 40,
                opacity: 0,
                duration: 1,
                ease: 'power3.out'
            });

            // Parallax effect for hero background
            gsap.to('.bg-glow-purple', {
                scrollTrigger: {
                    trigger: '.bar-hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: true
                },
                y: 100,
                ease: 'none'
            });
        });
    </script>
@endpush