@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <!-- 1. INSPIRATIONAL HERO SECTION WITH GSAP ANIMATIONS -->
    <section class="hotel-inspirational-hero position-relative overflow-hidden" style="padding-top: 65px;">
        <div class="container-fluid px-lg-5">
            <div class="row align-items-center min-vh-90">
                <div class="col-lg-6 ps-lg-5">
                    <div class="hero-content-left">
                        <span class="badge badge-glow-accent mb-4 px-4 py-2 fs-6" data-gsap="from:{y:30, opacity:0}">@lang('Redefining Luxury Hospitality')</span>
                        <h1 class="display-1 fw-bold mb-4 text-start" data-gsap="from:{y:50, opacity:0, duration:1.2}">
                            <span class="text-gradient-primary">@lang('Where Technology')</span><br>
                            <span class="text-dark">@lang('Meets Timeless')</span><br>
                            <span class="text-accent">@lang('Elegance')</span>
                        </h1>
                        <p class="fs-5 text-muted mb-5 max-w-600 text-start" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                            @lang('PixelGo HMS transforms luxury hotels into intelligent, guest‑centric ecosystems. Our platform orchestrates every touchpoint—from arrival to departure—with AI‑driven precision and human warmth.')
                        </p>
                        <div class="d-flex flex-wrap gap-3" data-gsap="from:{y:40, opacity:0, delay:0.5}">
                            <a href="{{ route('vendor.request') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-lg">
                                <i class="las la-rocket me-2"></i>@lang('Start Free Trial')
                            </a>
                            <a href="#demo" class="btn btn-outline-dark btn-lg px-5 py-3 rounded-pill border-2">
                                <i class="las la-play-circle me-2"></i>@lang('Watch Demo')
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-visual-right position-relative" data-gsap="from:{x:100, opacity:0, duration:1.5, ease:'power3.out'}">
                        <div class="floating-dashboard-card">
                            <img src="{{ getImage('assets/images/frontend/solution/hotel_premium_hero_1776620975368.png') }}" 
                                 class="img-fluid rounded-4 shadow-2xl border border-white-20" 
                                 alt="Luxury Hotel Dashboard">
                        </div>
                        <div class="floating-badge bg-primary text-white rounded-pill p-3 position-absolute top-0 end-0 mt-n4 me-n4">
                            <i class="las la-chart-line fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Animated Background Elements -->
        <div class="hero-bg-elements">
            <div class="circle-float" style="top: 20%; left: 5%;" data-gsap="from:{scale:0, opacity:0, duration:1}"></div>
            <div class="circle-float" style="top: 60%; right: 10%;" data-gsap="from:{scale:0, opacity:0, duration:1, delay:0.2}"></div>
        </div>
    </section>

    <!-- 2. FEATURED CARDS SECTION - LEFT ALIGNED -->
    <section class="py-100 bg-light">
        <div class="container">
            <div class="row mb-80">
                <div class="col-lg-8">
                    <h2 class="display-4 fw-bold mb-4 text-start">@lang('Intelligent Features for Modern Hotels')</h2>
                    <p class="fs-5 text-muted text-start">
                        @lang('Our platform combines cutting‑edge technology with intuitive design to streamline operations, elevate guest experiences, and maximize revenue.')
                    </p>
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-left h-100 p-5 rounded-4 border-start border-5 border-primary shadow-sm" 
                         data-gsap="from:{x:-50, opacity:0, duration:0.8}">
                        <div class="icon-wrapper bg-primary bg-opacity-10 p-3 rounded-3 mb-4" style="width: 60px;">
                            <i class="las la-brain fs-2 text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('AI‑Powered Revenue Management')</h4>
                        <p class="text-muted mb-4">
                            @lang('Dynamic pricing algorithms analyze market demand, competitor rates, and historical data to optimize room rates in real‑time.')
                        </p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="las la-check-circle text-success me-2"></i>@lang('Demand forecasting')</li>
                            <li class="mb-2"><i class="las la-check-circle text-success me-2"></i>@lang('Competitor rate shopping')</li>
                            <li><i class="las la-check-circle text-success me-2"></i>@lang('Seasonal pricing automation')</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Card 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-left h-100 p-5 rounded-4 border-start border-5 border-success shadow-sm" 
                         data-gsap="from:{x:-50, opacity:0, duration:0.8, delay:0.1}">
                        <div class="icon-wrapper bg-success bg-opacity-10 p-3 rounded-3 mb-4" style="width: 60px;">
                            <i class="las la-mobile-alt fs-2 text-success"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Contactless Guest Journey')</h4>
                        <p class="text-muted mb-4">
                            @lang('From digital check‑in to mobile key delivery, create seamless, touch‑free experiences that guests love and staff appreciate.')
                        </p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="las la-check-circle text-success me-2"></i>@lang('Mobile check‑in/out')</li>
                            <li class="mb-2"><i class="las la-check-circle text-success me-2"></i>@lang('Digital room keys')</li>
                            <li><i class="las la-check-circle text-success me-2"></i>@lang('In‑room tablet control')</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Card 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-left h-100 p-5 rounded-4 border-start border-5 border-warning shadow-sm" 
                         data-gsap="from:{x:-50, opacity:0, duration:0.8, delay:0.2}">
                        <div class="icon-wrapper bg-warning bg-opacity-10 p-3 rounded-3 mb-4" style="width: 60px;">
                            <i class="las la-chart-pie fs-2 text-warning"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Real‑Time Analytics Dashboard')</h4>
                        <p class="text-muted mb-4">
                            @lang('Monitor KPIs, guest satisfaction, and operational performance with interactive dashboards that update in real‑time.')
                        </p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="las la-check-circle text-success me-2"></i>@lang('Occupancy analytics')</li>
                            <li class="mb-2"><i class="las la-check-circle text-success me-2"></i>@lang('Revenue per available room')</li>
                            <li><i class="las la-check-circle text-success me-2"></i>@lang('Guest sentiment analysis')</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. TABBED INTERFACE SECTION -->
    <section class="py-100 bg-white">
        <div class="container">
            <div class="row mb-80">
                <div class="col-lg-8">
                    <h2 class="display-4 fw-bold mb-4 text-start">@lang('Complete Hotel Management Suite')</h2>
                    <p class="fs-5 text-muted text-start">
                        @lang('Explore our modular platform designed to handle every aspect of hotel operations with precision and efficiency.')
                    </p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-3">
                    <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active text-start py-3 mb-2 rounded-3" id="v-pills-frontdesk-tab" data-bs-toggle="pill" data-bs-target="#v-pills-frontdesk" type="button" role="tab">
                            <i class="las la-concierge-bell me-2"></i>@lang('Front Desk')
                        </button>
                        <button class="nav-link text-start py-3 mb-2 rounded-3" id="v-pills-housekeeping-tab" data-bs-toggle="pill" data-bs-target="#v-pills-housekeeping" type="button" role="tab">
                            <i class="las la-broom me-2"></i>@lang('Housekeeping')
                        </button>
                        <button class="nav-link text-start py-3 mb-2 rounded-3" id="v-pills-restaurant-tab" data-bs-toggle="pill" data-bs-target="#v-pills-restaurant" type="button" role="tab">
                            <i class="las la-utensils me-2"></i>@lang('Restaurant')
                        </button>
                        <button class="nav-link text-start py-3 mb-2 rounded-3" id="v-pills-maintenance-tab" data-bs-toggle="pill" data-bs-target="#v-pills-maintenance" type="button" role="tab">
                            <i class="las la-tools me-2"></i>@lang('Maintenance')
                        </button>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="v-pills-frontdesk" role="tabpanel">
                            <div class="tab-content-card p-5 rounded-4 shadow-lg border">
                                <h3 class="fw-bold mb-4">@lang('Intelligent Front Desk Operations')</h3>
                                <p class="fs-5 text-muted mb-4">
                                    @lang('Streamline check‑in, check‑out, guest services, and billing with our AI‑assisted front desk module. Reduce wait times by 70% and increase guest satisfaction scores.')
                                </p>
                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="icon-sm bg-primary bg-opacity-10 p-2 rounded-2 me-3">
                                                <i class="las la-user-check text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0">@lang('Guest Profile Management')</h6>
                                                <small class="text-muted">@lang('Centralized guest histories and preferences')</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="icon-sm bg-success bg-opacity-10 p-2 rounded-2 me-3">
                                                <i class="las la-credit-card text-success"></i>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0">@lang('Integrated Payment Processing')</h6>
                                                <small class="text-muted">@lang('Secure multi‑currency transactions')</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <img src="{{ getImage('assets/images/frontend/solution/media__1776607768968.png') }}" 
                                     class="img-fluid rounded-3 mt-4" 
                                     alt="Front Desk Interface">
                            </div>
                        </div>
                        
                        <div class="tab-pane fade" id="v-pills-housekeeping" role="tabpanel">
                            <div class="tab-content-card p-5 rounded-4 shadow-lg border">
                                <h3 class="fw-bold mb-4">@lang('Smart Housekeeping Management')</h3>
                                <p class="fs-5 text-muted mb-4">
                                    @lang('Optimize cleaning schedules, room status updates, and inventory management with real‑time tracking and automated task assignment.')
                                </p>
                                <!-- Housekeeping content -->
                            </div>
                        </div>
                        
                        <!-- Additional tab panes would go here -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. INFOGRAPHICS WITH SVG ANIMATIONS -->
    <section class="py-100 bg-dark text-white">
        <div class="container">
            <div class="row mb-80">
                <div class="col-lg-8">
                    <h2 class="display-4 fw-bold mb-4 text-start">@lang('Performance Metrics That Matter')</h2>
                    <p class="fs-5 text-white-50 text-start">
                        @lang('Visualize your hotel\'s performance with interactive infographics powered by real‑time data.')
                    </p>
                </div>
            </div>
            
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="infographic-card p-4 rounded-4 bg-dark-2 border border-white-10">
                        <h4 class="fw-bold mb-4">@lang('Revenue Growth Timeline')</h4>
                        <div class="infographic-svg">
                            <svg width="100%" height="200" viewBox="0 0 400 200" class="svg-animated">
                                <!-- Animated line chart -->
                                <path d="M20,180 L80,120 L140,160 L200,100 L260,140 L320,80 L380,120" 
                                      stroke="#4f46e5" 
                                      stroke-width="3" 
                                      fill="none"
                                      class="chart-line"
                                      data-gsap="from:{drawSVG:'0% 0%', duration:2}">
                                </path>
                                <!-- Data points -->
                                <circle cx="20" cy="180" r="4" fill="#4f46e5" data-gsap="from:{scale:0, opacity:0}"/>
                                <circle cx="80" cy="120" r="4" fill="#4f46e5" data-gsap="from:{scale:0, opacity:0, delay:0.2}"/>
                                <circle cx="140" cy="160" r="4" fill="#4f46e5" data-gsap="from:{scale:0, opacity:0, delay:0.4}"/>
                                <circle cx="200" cy="100" r="4" fill="#4f46e5" data-gsap="from:{scale:0, opacity:0, delay:0.6}"/>
                                <circle cx="260" cy="140" r="4" fill="#4f46e5" data-gsap="from:{scale:0, opacity:0, delay:0.8}"/>
                                <circle cx="320" cy="80" r="4" fill="#4f46e5" data-gsap="from:{scale:0, opacity:0, delay:1}"/>
                                <circle cx="380" cy="120" r="4" fill="#4f46e5" data-gsap="from:{scale:0, opacity:0, delay:1.2}"/>
                            </svg>
                        </div>
                        <div class="mt-4">
                            <h5 class="fw-bold">@lang('35% Average Revenue Increase')</h5>
                            <p class="text-white-50">@lang('Hotels using PixelGo HMS see significant revenue growth within 6 months.')</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="infographic-card p-4 rounded-4 bg-dark-2 border border-white-10">
                        <h4 class="fw-bold mb-4">@lang('Guest Satisfaction Scores')</h4>
                        <div class="infographic-svg">
                            <svg width="100%" height="200" viewBox="0 0 400 200" class="svg-animated">
                                <!-- Animated pie chart -->
                                <circle cx="200" cy="100" r="80" fill="none" stroke="#10b981" stroke-width="40" 
                                        stroke-dasharray="502.4" stroke-dashoffset="502.4"
                                        class="pie-chart"
                                        data-gsap="to:{stroke-dashoffset:150, duration:2, ease:'power2.out'}">
                                </circle>
                                <text x="200" y="110" text-anchor="middle" fill="white" font-size="24" font-weight="bold"
                                      data-gsap="from:{opacity:0, delay:1.5}">4.8/5</text>
                            </svg>
                        </div>
                        <div class="mt-4">
                            <h5 class="fw-bold">@lang('4.8 Average Guest Rating')</h5>
                            <p class="text-white-50">@lang('Improved guest experiences lead to higher ratings and repeat bookings.')</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. FAQ ACCORDION SECTION -->
    <section class="py-100 bg-light">
        <div class="container">
            <div class="row mb-80">
                <div class="col-lg-8">
                    <h2 class="display-4 fw-bold mb-4 text-start">@lang('Hotel Management FAQs')</h2>
                    <p class="fs-5 text-muted text-start">
                        @lang('Answers to common questions about implementing and optimizing PixelGo HMS for your property.')
                    </p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-10">
                    <div class="accordion" id="hotelFAQAccordion">
                        <!-- FAQ 1 -->
                        <div class="accordion-item border-0 mb-3 shadow-sm rounded-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fs-5 fw-bold py-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    @lang('How does PixelGo HMS handle multi‑property management?')
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#hotelFAQAccordion">
                                <div class="accordion-body pt-0">
                                    <p class="text-muted">
                                        @lang('Our platform supports centralized management of multiple properties from a single dashboard. You can view consolidated reports, manage staff across locations, and implement standardized operational procedures while maintaining property‑specific configurations.')
                                    </p>
                                    <ul class="text-muted">
                                        <li>@lang('Unified guest database across properties')</li>
                                        <li>@lang('Cross‑property inventory management')</li>
                                        <li>@lang('Centralized billing and accounting')</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ 2 -->
                        <div class="accordion-item border-0 mb-3 shadow-sm rounded-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fs-5 fw-bold py-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    @lang('What integration options are available with existing systems?')
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#hotelFAQAccordion">
                                <div class="accordion-body pt-0">
                                    <p class="text-muted">
                                        @lang('PixelGo HMS offers extensive API‑first integration capabilities. We provide pre‑built connectors for popular PMS systems, channel managers, payment gateways, and accounting software. Our development team can also create custom integrations based on your specific requirements.')
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ 3 -->
                        <div class="accordion-item border-0 mb-3 shadow-sm rounded-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fs-5 fw-bold py-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    @lang('How does the AI‑driven pricing engine work?')
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#hotelFAQAccordion">
                                <div class="accordion-body pt-0">
                                    <p class="text-muted">
                                        @lang('Our pricing engine analyzes multiple data points including historical occupancy, competitor rates, local events, weather forecasts, and booking patterns. It uses machine learning algorithms to recommend optimal room rates that maximize revenue while maintaining competitive positioning.')
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ 4 -->
                        <div class="accordion-item border-0 mb-3 shadow-sm rounded-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fs-5 fw-bold py-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    @lang('What training and support is provided during implementation?')
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#hotelFAQAccordion">
                                <div class="accordion-body pt-0">
                                    <p class="text-muted">
                                        @lang('We provide comprehensive onboarding including dedicated implementation managers, customized training sessions for different staff roles, detailed documentation, and 24/7 technical support. Our average implementation timeline is 4‑6 weeks depending on property size and complexity.')
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. REVEAL SECTION (SCROLL‑TRIGGERED ANIMATIONS) -->
    <section class="py-100 bg-white overflow-hidden">
        <div class="container">
            <div class="row mb-80">
                <div class="col-lg-8">
                    <h2 class="display-4 fw-bold mb-4 text-start">@lang('The PixelGo Difference')</h2>
                    <p class="fs-5 text-muted text-start">
                        @lang('Discover how our platform transforms hotel operations through intelligent automation and data‑driven insights.')
                    </p>
                </div>
            </div>
            
            <div class="row g-5">
                <div class="col-lg-4" data-gsap="scrollTrigger:{trigger:this, start:'top 80%', toggleActions:'play none none none'}">
                    <div class="reveal-card p-5 rounded-4 border-start border-5 border-primary shadow-lg">
                        <div class="number-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                             style="width: 60px; height: 60px;" 
                             data-gsap="from:{scale:0, rotation:-180, duration:1}">
                            <span class="fs-3 fw-bold">1</span>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Operational Efficiency')</h4>
                        <p class="text-muted">
                            @lang('Reduce manual tasks by 60% with automated workflows, intelligent scheduling, and real‑time communication between departments.')
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4" data-gsap="scrollTrigger:{trigger:this, start:'top 80%', toggleActions:'play none none none', delay:0.2}">
                    <div class="reveal-card p-5 rounded-4 border-start border-5 border-success shadow-lg">
                        <div class="number-circle bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                             style="width: 60px; height: 60px;"
                             data-gsap="from:{scale:0, rotation:-180, duration:1, delay:0.2}">
                            <span class="fs-3 fw-bold">2</span>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Guest Experience')</h4>
                        <p class="text-muted">
                            @lang('Personalize every touchpoint with guest preference tracking, automated welcome messages, and proactive service recommendations.')
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4" data-gsap="scrollTrigger:{trigger:this, start:'top 80%', toggleActions:'play none none none', delay:0.4}">
                    <div class="reveal-card p-5 rounded-4 border-start border-5 border-warning shadow-lg">
                        <div class="number-circle bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                             style="width: 60px; height: 60px;"
                             data-gsap="from:{scale:0, rotation:-180, duration:1, delay:0.4}">
                            <span class="fs-3 fw-bold">3</span>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Revenue Optimization')</h4>
                        <p class="text-muted">
                            @lang('Increase ADR and occupancy with dynamic pricing, upsell automation, and channel management across 50+ distribution platforms.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. TESTIMONIAL SECTION -->
    <section class="py-100 bg-dark text-white">
        <div class="container">
            <div class="row mb-80">
                <div class="col-lg-8">
                    <h2 class="display-4 fw-bold mb-4 text-start">@lang('Trusted by Luxury Hotels Worldwide')</h2>
                    <p class="fs-5 text-white-50 text-start">
                        @lang('See how leading hoteliers are transforming their operations with PixelGo HMS.')
                    </p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="testimonial-card p-5 rounded-4 bg-dark-2 border border-white-10 h-100">
                        <div class="d-flex align-items-center mb-4">
                            <img src="{{ getImage('assets/images/frontend/testimonial/68b6a7ae2a6521756800942.jpg') }}" 
                                 class="rounded-circle me-3" 
                                 width="60" 
                                 height="60" 
                                 alt="Testimonial">
                            <div>
                                <h5 class="fw-bold mb-0">@lang('Sarah Chen')</h5>
                                <small class="text-white-50">@lang('General Manager, The Grand Plaza')</small>
                            </div>
                        </div>
                        <p class="text-white-50 mb-0">
                            @lang('"PixelGo transformed our 300‑room property from manual processes to complete automation. Our operational costs decreased by 35% while guest satisfaction scores reached an all‑time high."')
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="testimonial-card p-5 rounded-4 bg-dark-2 border border-white-10 h-100">
                        <div class="d-flex align-items-center mb-4">
                            <img src="{{ getImage('assets/images/frontend/testimonial/68b6a7f79fbd51756801015.jpg') }}" 
                                 class="rounded-circle me-3" 
                                 width="60" 
                                 height="60" 
                                 alt="Testimonial">
                            <div>
                                <h5 class="fw-bold mb-0">@lang('Marcus Rodriguez')</h5>
                                <small class="text-white-50">@lang('Operations Director, Coastal Resorts')</small>
                            </div>
                        </div>
                        <p class="text-white-50 mb-0">
                            @lang('"The AI‑driven pricing engine alone increased our revenue by 28% in the first quarter. The seamless integration with our existing systems made the transition remarkably smooth."')
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="testimonial-card p-5 rounded-4 bg-dark-2 border border-white-10 h-100">
                        <div class="d-flex align-items-center mb-4">
                            <img src="{{ getImage('assets/images/frontend/testimonial/68b6a8ce73d321756801230.jpg') }}" 
                                 class="rounded-circle me-3" 
                                 width="60" 
                                 height="60" 
                                 alt="Testimonial">
                            <div>
                                <h5 class="fw-bold mb-0">@lang('James Wilson')</h5>
                                <small class="text-white-50">@lang('CEO, Heritage Hotels Group')</small>
                            </div>
                        </div>
                        <p class="text-white-50 mb-0">
                            @lang('"Managing multiple properties was a challenge until we implemented PixelGo. The centralized dashboard gives us real‑time visibility across all locations, enabling data‑driven decisions."')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. LOGO CAROUSEL SECTION (2X SIZE, REDUCED GAP) -->
    <section class="py-80 bg-light">
        <div class="container">
            <div class="row mb-60">
                <div class="col-lg-8">
                    <h3 class="fs-2 fw-bold mb-3 text-start">@lang('Used by the World\'s Most Average Companies')</h3>
                    <p class="text-muted text-start">
                        @lang('Join thousands of hotels worldwide that trust PixelGo HMS for their daily operations.')
                    </p>
                </div>
            </div>
            
            <div class="logo-carousel-wrapper">
                <div class="logo-carousel-track" data-gsap="to:{x:'-100%', duration:30, repeat:-1, ease:'linear'}">
                    <!-- Logo items with 2x size and reduced gap -->
                    <div class="logo-item mx-3" style="width: 180px;"> <!-- Increased from ~90px to 180px -->
                        <div class="logo-card bg-white p-4 rounded-3 shadow-sm border h-100 d-flex align-items-center justify-content-center">
                            <span class="fw-bold text-dark fs-5">@lang('Grand Hotels')</span>
                        </div>
                    </div>
                    <div class="logo-item mx-3" style="width: 180px;">
                        <div class="logo-card bg-white p-4 rounded-3 shadow-sm border h-100 d-flex align-items-center justify-content-center">
                            <span class="fw-bold text-dark fs-5">@lang('Luxury Resorts')</span>
                        </div>
                    </div>
                    <div class="logo-item mx-3" style="width: 180px;">
                        <div class="logo-card bg-white p-4 rounded-3 shadow-sm border h-100 d-flex align-items-center justify-content-center">
                            <span class="fw-bold text-dark fs-5">@lang('Boutique Hotels')</span>
                        </div>
                    </div>
                    <div class="logo-item mx-3" style="width: 180px;">
                        <div class="logo-card bg-white p-4 rounded-3 shadow-sm border h-100 d-flex align-items-center justify-content-center">
                            <span class="fw-bold text-dark fs-5">@lang('Business Hotels')</span>
                        </div>
                    </div>
                    <div class="logo-item mx-3" style="width: 180px;">
                        <div class="logo-card bg-white p-4 rounded-3 shadow-sm border h-100 d-flex align-items-center justify-content-center">
                            <span class="fw-bold text-dark fs-5">@lang('Resort Chains')</span>
                        </div>
                    </div>
                    <!-- Duplicate for seamless loop -->
                    <div class="logo-item mx-3" style="width: 180px;">
                        <div class="logo-card bg-white p-4 rounded-3 shadow-sm border h-100 d-flex align-items-center justify-content-center">
                            <span class="fw-bold text-dark fs-5">@lang('Grand Hotels')</span>
                        </div>
                    </div>
                    <div class="logo-item mx-3" style="width: 180px;">
                        <div class="logo-card bg-white p-4 rounded-3 shadow-sm border h-100 d-flex align-items-center justify-content-center">
                            <span class="fw-bold text-dark fs-5">@lang('Luxury Resorts')</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. FINAL CTA SECTION -->
    <section class="py-100 bg-gradient-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="display-3 fw-bold mb-4 text-start">@lang('Ready to Transform Your Hotel?')</h2>
                    <p class="fs-5 text-white-80 mb-5 text-start">
                        @lang('Join the future of hospitality management. Schedule a personalized demo to see how PixelGo HMS can elevate your property.')
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('vendor.request') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold" data-gsap="from:{scale:0.9, opacity:0}">
                            <i class="las la-calendar-check me-2"></i>@lang('Schedule a Demo')
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill border-2 fw-bold" data-gsap="from:{scale:0.9, opacity:0, delay:0.1}">
                            <i class="las la-headset me-2"></i>@lang('Contact Sales')
                        </a>
                    </div>
                    <p class="text-white-60 mt-4 small">
                        <i class="las la-shield-alt me-1"></i> @lang('30‑day free trial • No credit card required • Cancel anytime')
                    </p>
                </div>
                <div class="col-lg-4 text-center text-lg-end mt-5 mt-lg-0">
                    <div class="cta-visual" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <div class="cta-badge bg-white text-primary rounded-pill px-4 py-2 d-inline-block shadow-lg">
                            <i class="las la-award fs-4 me-2"></i>
                            <span class="fw-bold">@lang('Award‑Winning Platform')</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GSAP ANIMATION INITIALIZATION -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize GSAP animations
            if (typeof gsap !== 'undefined') {
                // Hero animations
                gsap.utils.toArray('[data-gsap]').forEach(el => {
                    const config = JSON.parse(el.dataset.gsap.replace(/'/g, '"'));
                    gsap.from(el, config);
                });

                // ScrollTrigger for reveal sections
                if (typeof ScrollTrigger !== 'undefined') {
                    gsap.utils.toArray('[data-gsap*="scrollTrigger"]').forEach(el => {
                        const configStr = el.dataset.gsap.replace(/'/g, '"');
                        const config = JSON.parse(configStr);
                        config.scrollTrigger.trigger = el;
                        gsap.from(el, config);
                    });
                }

                // Animated counters
                gsap.utils.toArray('[data-count]').forEach(counter => {
                    const target = parseInt(counter.dataset.count);
                    gsap.to(counter, {
                        innerText: target,
                        duration: 2,
                        snap: { innerText: 1 },
                        ease: "power2.out",
                        scrollTrigger: {
                            trigger: counter,
                            start: "top 80%",
                            toggleActions: "play none none none"
                        }
                    });
                });
            }
        });
    </script>
@endsection