@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <!-- 1. HERO SECTION WITH GSAP ANIMATIONS -->
    <section class="resort-hero-v2 position-relative d-flex align-items-center overflow-hidden layered-bg" style="min-height: 100vh; padding-top: 120px; background: linear-gradient(135deg, #001a1a 0%, #0d9488 100%);" data-gsap="from:{y:50, opacity:0, duration:1.2, ease:'power3.out'}">
        <div class="mesh-glow" style="top: 20%; left: 30%; background: #2dd4bf;" data-gsap="from:{scale:0.8, opacity:0, duration:1.5, ease:'power2.out'}"></div>
        <div class="mesh-glow" style="bottom: 10%; right: 20%; background: #14b8a6;" data-gsap="from:{scale:0.8, opacity:0, duration:1.7, ease:'power2.out'}"></div>
        
        <div class="container position-relative z-index-2">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <div class="stagger-reveal">
                        <span class="badge mb-4 reveal badge-glow border-teal text-teal px-3 py-2" data-gsap="from:{y:30, opacity:0, delay:0.2}">@lang('Elite Landscape Technology')</span>
                        <h1 class="display-2 fw-bold text-white mb-4 reveal" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                            @lang('Acre-Scale Luxury.')<br>
                            <span class="text-teal pulsate-teal" data-gsap="from:{scale:0.9, opacity:0, delay:0.4}">@lang('Unified Command.')</span>
                        </h1>
                        <p class="fs-5 text-white-50 mb-5 reveal max-w-600" data-gsap="from:{y:30, opacity:0, delay:0.5}">
                            @lang('Sprawling properties demand a different level of control. Unify villas, pools, spas, and club memberships into a single digital heartbeat with PixelGo Elite Resort OS.')
                        </p>
                        <div class="d-flex flex-wrap gap-4 reveal" data-gsap="from:{y:30, opacity:0, delay:0.6}">
                            <a href="{{ route('vendor.request') }}" class="btn-teal px-5 py-4 rounded-pill shadow-2xl fs-5" data-gsap="from:{scale:0.9, opacity:0, delay:0.7}"><span>@lang('Master Your Property')</span></a>
                            <a href="#demo" class="glass-btn px-5 py-4 rounded-pill shadow-xl fs-5" data-gsap="from:{scale:0.9, opacity:0, delay:0.8}"><span>@lang('Virtual Tour')</span></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="floating-asset reveal" data-gsap="from:{y:60, opacity:0, rotation:5, duration:1.5, ease:'power3.out', delay:0.4}">
                        <div class="glass-card--elite p-5 text-center border-teal-subtle" style="background: rgba(45, 212, 191, 0.05);">
                            <i class="las la-map-marked-alt text-teal mb-4" style="font-size: 8rem;"></i>
                            <h4 class="text-white mb-3">@lang('Visual Acreage Mapping')</h4>
                            <p class="text-white-50 small">@lang('Real-time property visualization with asset tracking across sprawling landscapes')</p>
                        </div>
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
                        <h3 class="display-4 fw-bold text-teal mb-2" data-count="85">0</h3>
                        <p class="text-white-50 mb-0">@lang('Occupancy Rate')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <h3 class="display-4 fw-bold text-teal mb-2" data-count="42">0</h3>
                        <p class="text-white-50 mb-0">@lang('Revenue Growth %')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <h3 class="display-4 fw-bold text-teal mb-2" data-count="4.9">0</h3>
                        <p class="text-white-50 mb-0">@lang('Guest Rating')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <h3 class="display-4 fw-bold text-teal mb-2" data-count="99.8">0</h3>
                        <p class="text-white-50 mb-0">@lang('System Uptime')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. COMPREHENSIVE RESORT MANAGEMENT -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Complete Resort Ecosystem')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('From luxury villas to championship golf courses, manage every aspect of your sprawling property with precision.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-hotel fs-1 text-teal"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Multi-Wing Management')</h4>
                        <p class="text-muted-premium mb-0">
                            @lang('Seamlessly manage North Wing, South Wing, Pool Villas, and Private Bungalows with unique staff assignments and billing rules.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-spa fs-1 text-teal"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Wellness & Spa Hub')</h4>
                        <p class="text-muted-premium mb-0">
                            @lang('Integrated spa management with practitioner scheduling, treatment rooms, and wellness package bundling.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-golf-ball fs-1 text-teal"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Activity & Recreation')</h4>
                        <p class="text-muted-premium mb-0">
                            @lang('Comprehensive activity booking system for golf, tennis, water sports, excursions, and cultural experiences.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. ALL-INCLUSIVE PACKAGE SOVEREIGNTY -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Dynamic Package Bundling')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Create premium all-inclusive packages that bundle accommodations, dining, spa treatments, and activities into seamless guest experiences.')
                    </p>
                    <ul class="list-unstyled text-white-50" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <li class="mb-3"><i class="las la-check-circle text-teal me-2"></i> @lang('Custom package creation with real-time pricing')</li>
                        <li class="mb-3"><i class="las la-check-circle text-teal me-2"></i> @lang('Automated upselling and cross-selling recommendations')</li>
                        <li class="mb-3"><i class="las la-check-circle text-teal me-2"></i> @lang('Seasonal and promotional package management')</li>
                        <li class="mb-3"><i class="las la-check-circle text-teal me-2"></i> @lang('Integrated billing across all package components')</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="package-demo" style="height: 300px; background: linear-gradient(135deg, rgba(45, 212, 191, 0.1) 0%, rgba(20, 184, 166, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <h4 class="text-teal mb-2">@lang('Premium Package Example')</h4>
                                <p class="text-white-50">@lang('Royal Retreat: 3 Nights + 2 Spa Sessions + Golf + Fine Dining')</p>
                                <p class="text-teal fw-bold">@lang('$2,499 per person')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SPA & WELLNESS SCHEDULING -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Resource-Level Precision')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Optimize practitioner availability, treatment room scheduling, and equipment allocation across your wellness facilities.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-user-md fs-1 text-teal"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Practitioner Management')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Track specialist availability, certifications, and appointment capacity with automated scheduling.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-door-closed fs-1 text-teal"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Room Optimization')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Maximize treatment room utilization with intelligent booking algorithms and turnaround time tracking.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-prescription-bottle fs-1 text-teal"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Inventory Control')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Monitor wellness product consumption, reorder points, and expiration dates for premium guest experiences.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. INTEGRATED REVENUE HUB -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Acreage Financial Sovereignty')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Consolidate revenue streams from accommodations, F&B, spa, activities, and retail into a unified financial ecosystem.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <h5 class="fw-bold text-teal mb-2">@lang('Room Revenue')</h5>
                        <p class="text-muted-premium mb-0 small">@lang('Villas, suites, bungalows')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <h5 class="fw-bold text-teal mb-2">@lang('F&B Revenue')</h5>
                        <p class="text-muted-premium mb-0 small">@lang('Restaurants, bars, room service')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <h5 class="fw-bold text-teal mb-2">@lang('Spa Revenue')</h5>
                        <p class="text-muted-premium mb-0 small">@lang('Treatments, wellness packages')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.5}">
                        <h5 class="fw-bold text-teal mb-2">@lang('Activity Revenue')</h5>
                        <p class="text-muted-premium mb-0 small">@lang('Golf, excursions, water sports')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. LANDSCAPE SETTING LOGIC -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Global Property Standards')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Define and enforce consistent operational policies across your entire resort property with centralized configuration management.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Check-in/out Rules')</h6>
                                <p class="text-teal mb-0 small">@lang('Flexible timing policies')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Meal Plans')</h6>
                                <p class="text-teal mb-0 small">@lang('All-inclusive configurations')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Amenity Policies')</h6>
                                <p class="text-teal mb-0 small">@lang('Usage rules and charges')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Service Charges')</h6>
                                <p class="text-teal mb-0 small">@lang('Automatic fee application')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="settings-demo" style="height: 300px; background: linear-gradient(135deg, rgba(45, 212, 191, 0.1) 0%, rgba(13, 148, 136, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-cogs fs-1 text-teal mb-3"></i>
                                <h4 class="text-teal mb-2">@lang('Centralized Configuration')</h4>
                                <p class="text-white-50">@lang('Unified property management settings')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. ACTIVITY BOOKING LOGS -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Monetize Guest Itineraries')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Transform guest activities into revenue streams with our comprehensive booking and scheduling platform.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <h5 class="fw-bold mb-3">@lang('Golf Course Management')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-flag text-teal me-2"></i> @lang('Tee time scheduling')</li>
                            <li class="mb-2"><i class="las la-golf-ball text-teal me-2"></i> @lang('Equipment rental tracking')</li>
                            <li class="mb-2"><i class="las la-user-friends text-teal me-2"></i> @lang('Tournament management')</li>
                            <li class="mb-2"><i class="las la-chart-line text-teal me-2"></i> @lang('Course utilization analytics')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <h5 class="fw-bold mb-3">@lang('Water Sports & Excursions')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-ship text-teal me-2"></i> @lang('Boat rental management')</li>
                            <li class="mb-2"><i class="las la-water text-teal me-2"></i> @lang('Diving & snorkeling packages')</li>
                            <li class="mb-2"><i class="las la-map-marked-alt text-teal me-2"></i> @lang('Excursion planning')</li>
                            <li class="mb-2"><i class="las la-life-ring text-teal me-2"></i> @lang('Safety compliance tracking')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <h5 class="fw-bold mb-3">@lang('Cultural Experiences')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-theater-masks text-teal me-2"></i> @lang('Cultural performance bookings')</li>
                            <li class="mb-2"><i class="las la-utensils text-teal me-2"></i> @lang('Culinary workshop scheduling')</li>
                            <li class="mb-2"><i class="las la-hiking text-teal me-2"></i> @lang('Guided tour management')</li>
                            <li class="mb-2"><i class="las la-gem text-teal me-2"></i> @lang('Artisan workshop coordination')</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. STAFF HECTARE ROSTERS -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Mobilize Your Hospitality Fleet')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Coordinate staff across sprawling landscapes with intelligent scheduling, task assignment, and performance tracking.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <h5 class="fw-bold mb-3">@lang('Geographic Zone Management')</h5>
                        <p class="text-muted-premium mb-4">
                            @lang('Assign staff to specific property zones with optimized routing and coverage based on real-time demand.')
                        </p>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="glass-card--elite p-3">
                                    <h6 class="fw-bold mb-1">@lang('North Wing')</h6>
                                    <p class="text-teal mb-0 small">@lang('12 staff assigned')</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="glass-card--elite p-3">
                                    <h6 class="fw-bold mb-1">@lang('Pool Area')</h6>
                                    <p class="text-teal mb-0 small">@lang('8 staff assigned')</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <h5 class="fw-bold mb-3">@lang('Specialized Team Coordination')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-concierge-bell text-teal me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Guest Services')</h6>
                                        <p class="mb-0 small">@lang('24/7 concierge and butler teams')</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-leaf text-teal me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Landscape Maintenance')</h6>
                                        <p class="mb-0 small">@lang('Groundskeeping and horticulture teams')</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-shield-alt text-teal me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Security Patrols')</h6>
                                        <p class="mb-0 small">@lang('Perimeter and internal security teams')</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. RFID CASHLESS ECOSYSTEM -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Absolute Frictionless Service')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Eliminate payment friction across your entire property with our integrated RFID cashless ecosystem.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Wristband Payments')</h6>
                                <p class="text-teal mb-0 small">@lang('Contactless transactions')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Access Control')</h6>
                                <p class="text-teal mb-0 small">@lang('Room and facility access')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Activity Check-ins')</h6>
                                <p class="text-teal mb-0 small">@lang('Automated participation tracking')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Spending Analytics')</h6>
                                <p class="text-teal mb-0 small">@lang('Real-time consumption insights')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="rfid-demo" style="height: 300px; background: linear-gradient(135deg, rgba(45, 212, 191, 0.1) 0%, rgba(108, 99, 255, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-id-card fs-1 text-teal mb-3"></i>
                                <h4 class="text-teal mb-2">@lang('RFID Ecosystem')</h4>
                                <p class="text-white-50">@lang('Seamless payment and access control')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. CLUB MEMBERSHIP PERKS -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Recognize Elite Recurring Guests')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Build loyalty and drive repeat business with our comprehensive club membership and rewards platform.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-crown fs-1 text-teal"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Tiered Membership')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Silver, Gold, Platinum tiers with escalating benefits and recognition.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-gift fs-1 text-teal"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Exclusive Benefits')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Priority reservations, complimentary upgrades, VIP check-in, and personalized amenities.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-chart-line fs-1 text-teal"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Loyalty Analytics')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Track member engagement, spending patterns, and lifetime value with predictive analytics.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. WHATSAPP CONCIERGE SYNC -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Personalized Presence, Everywhere')</h2>
                    <p class="text-muted-premium fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Stay connected with guests through their preferred communication channels with our integrated WhatsApp concierge system.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Automated Notifications')</h6>
                                <p class="text-teal mb-0 small">@lang('Booking confirmations & reminders')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Concierge Service')</h6>
                                <p class="text-teal mb-0 small">@lang('24/7 guest support')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Activity Bookings')</h6>
                                <p class="text-teal mb-0 small">@lang('Direct reservation links')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Feedback Collection')</h6>
                                <p class="text-teal mb-0 small">@lang('Instant satisfaction surveys')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="whatsapp-demo" style="height: 300px; background: linear-gradient(135deg, rgba(45, 212, 191, 0.1) 0%, rgba(37, 211, 102, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="lab la-whatsapp fs-1 text-teal mb-3"></i>
                                <h4 class="text-teal mb-2">@lang('WhatsApp Concierge')</h4>
                                <p class="text-white-50">@lang('Seamless guest communication')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 13. VILLA MAINTENANCE LOGS -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Preventative Asset Life-Scaling')</h2>
                <p class="text-white-50 fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Proactive maintenance scheduling and asset lifecycle management for your luxury villas and facilities.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <h5 class="fw-bold text-white mb-3">@lang('Predictive Maintenance')</h5>
                        <ul class="list-unstyled text-white-50">
                            <li class="mb-2"><i class="las la-calendar-check text-teal me-2"></i> @lang('Scheduled inspections')</li>
                            <li class="mb-2"><i class="las la-bell text-teal me-2"></i> @lang('Automated reminders')</li>
                            <li class="mb-2"><i class="las la-chart-line text-teal me-2"></i> @lang('Usage-based scheduling')</li>
                            <li class="mb-2"><i class="las la-tools text-teal me-2"></i> @lang('Vendor coordination')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <h5 class="fw-bold text-white mb-3">@lang('Asset Tracking')</h5>
                        <ul class="list-unstyled text-white-50">
                            <li class="mb-2"><i class="las la-qrcode text-teal me-2"></i> @lang('QR code inventory')</li>
                            <li class="mb-2"><i class="las la-history text-teal me-2"></i> @lang('Service history')</li>
                            <li class="mb-2"><i class="las la-wrench text-teal me-2"></i> @lang('Repair tracking')</li>
                            <li class="mb-2"><i class="las la-dollar-sign text-teal me-2"></i> @lang('Depreciation tracking')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <h5 class="fw-bold text-white mb-3">@lang('Facility Management')</h5>
                        <ul class="list-unstyled text-white-50">
                            <li class="mb-2"><i class="las la-swimming-pool text-teal me-2"></i> @lang('Pool maintenance')</li>
                            <li class="mb-2"><i class="las la-tree text-teal me-2"></i> @lang('Landscape care')</li>
                            <li class="mb-2"><i class="las la-snowflake text-teal me-2"></i> @lang('HVAC systems')</li>
                            <li class="mb-2"><i class="las la-shield-alt text-teal me-2"></i> @lang('Safety compliance')</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 14. EXCURSION BILLING LOOP -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Beyond-the-Room Revenue Growth')</h2>
                    <p class="text-muted-premium fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Maximize ancillary revenue with automated excursion billing, partner commissions, and seamless guest charging.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Partner Integration')</h6>
                                <p class="text-teal mb-0 small">@lang('Tour operator connectivity')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Commission Tracking')</h6>
                                <p class="text-teal mb-0 small">@lang('Automated partner payouts')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Real-time Availability')</h6>
                                <p class="text-teal mb-0 small">@lang('Live inventory updates')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Guest Charging')</h6>
                                <p class="text-teal mb-0 small">@lang('Direct room billing')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="excursion-demo" style="height: 300px; background: linear-gradient(135deg, rgba(45, 212, 191, 0.1) 0%, rgba(255, 193, 7, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-map-marked-alt fs-1 text-teal mb-3"></i>
                                <h4 class="text-teal mb-2">@lang('Excursion Hub')</h4>
                                <p class="text-white-50">@lang('Seamless activity booking & billing')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 15. MOBILE OWNER DASHBOARD -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Resort Analytics in Your Palm')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Monitor your entire property from anywhere with our comprehensive mobile management dashboard.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <h5 class="fw-bold mb-3">@lang('Real-time Monitoring')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-chart-bar text-teal me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Occupancy Dashboard')</h6>
                                        <p class="mb-0 small">@lang('Live room status across all wings')</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-money-bill-wave text-teal me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Revenue Analytics')</h6>
                                        <p class="mb-0 small">@lang('Real-time financial performance')</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-user-friends text-teal me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Staff Performance')</h6>
                                        <p class="mb-0 small">@lang('Productivity and service metrics')</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <h5 class="fw-bold mb-3">@lang('Mobile Operations')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-check-circle text-teal me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Approval Workflows')</h6>
                                        <p class="mb-0 small">@lang('Mobile approvals for expenses & requests')</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-bell text-teal me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Alert Management')</h6>
                                        <p class="mb-0 small">@lang('Real-time notifications and alerts')</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-file-invoice-dollar text-teal me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Financial Oversight')</h6>
                                        <p class="mb-0 small">@lang('Budget tracking and expense approval')</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 16. GET STARTED CTA -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center">
                <h2 class="display-4 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Rule Your Oasis')</h2>
                <p class="text-white-50 fs-5 mb-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Transform your sprawling property into a seamlessly managed luxury destination with PixelGo Elite Resort OS.')
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-4" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                    <a href="{{ route('vendor.request') }}" class="btn-teal px-5 py-4 rounded-pill shadow-2xl fs-5"><span>@lang('Schedule Demo')</span></a>
                    <a href="{{ route('contact') }}" class="glass-btn px-5 py-4 rounded-pill shadow-xl fs-5"><span>@lang('Contact Sales')</span></a>
                    <a href="{{ route('pricing') }}" class="outline-btn px-5 py-4 rounded-pill fs-5" style="border-color: #2dd4bf; color: #2dd4bf;"><span>@lang('View Pricing')</span></a>
                </div>
                <p class="text-white-30 mt-5 small" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                    @lang('30-day free trial • Full implementation support • Dedicated onboarding team')
                </p>
            </div>
        </div>
    </section>
@endsection

@push('style')
<style>
    .text-teal { color: #2dd4bf; }
    .bg-teal-subtle-10 { background: rgba(45, 212, 191, 0.05); }
    .border-teal { border-color: #2dd4bf !important; }
    .btn-teal { background: #2dd4bf; color: #000; font-weight: 700; border: none; transition: all 0.3s ease; }
    .btn-teal:hover { background: #14b8a6; transform: translateY(-3px); box-shadow: 0 10px 30px rgba(45, 212, 191, 0.4); }
    .mesh-glow { position: absolute; width: 400px; height: 400px; background: #0d9488; filter: blur(120px); border-radius: 50%; opacity: 0.3; }
    .pulsate-teal { animation: pulsate-teal 2s infinite; }
    @keyframes pulsate-teal {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }
</style>
@endpush

@push('script')
    <script>
        // GSAP Animations for Resort Page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize GSAP ScrollTrigger
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);

                // Hero section animations
                gsap.from('.resort-hero h1', {
                    y: 50,
                    opacity: 0,
                    duration: 1.2,
                    ease: 'power3.out'
                });

                gsap.from('.resort-hero p', {
                    y: 30,
                    opacity: 0,
                    duration: 1,
                    delay: 0.3,
                    ease: 'power3.out'
                });

                gsap.from('.resort-hero .btn-teal', {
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
                const counters = document.querySelectorAll('[data-count]');
                counters.forEach(counter => {
                    const target = parseFloat(counter.getAttribute('data-count'));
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
                gsap.to('.hero-bg-elements', {
                    scrollTrigger: {
                        trigger: '.resort-hero',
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

                // Mesh glow animation
                gsap.to('.mesh-glow', {
                    scale: 1.2,
                    duration: 3,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut'
                });
            }
        });
    </script>
@endpush