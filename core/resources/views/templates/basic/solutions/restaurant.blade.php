@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <!-- 1. HERO SECTION WITH GSAP ANIMATIONS -->
    <section class="restaurant-hero-v2 position-relative d-flex align-items-center overflow-hidden layered-bg" style="min-height: 100vh; padding-top: 120px; background: linear-gradient(135deg, #0c4a1e 0%, #22c55e 100%);" data-gsap="from:{y:50, opacity:0, duration:1.2, ease:'power3.out'}">
        <div class="mesh-glow" style="top: 20%; left: 30%; background: #22c55e;" data-gsap="from:{scale:0.8, opacity:0, duration:1.5, ease:'power2.out'}"></div>
        <div class="mesh-glow" style="bottom: 10%; right: 20%; background: #16a34a;" data-gsap="from:{scale:0.8, opacity:0, duration:1.7, ease:'power2.out'}"></div>
        
        <div class="container position-relative z-index-2">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <div class="stagger-reveal">
                        <span class="badge mb-4 reveal badge-glow border-emerald text-emerald px-3 py-2" data-gsap="from:{y:30, opacity:0, delay:0.2}">@lang('Enterprise PixelGo POS')</span>
                        <h1 class="display-2 fw-bold text-white mb-4 reveal" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                            @lang('Speed. Precision.')<br>
                            <span class="text-emerald pulsate-emerald" data-gsap="from:{scale:0.9, opacity:0, delay:0.4}">@lang('Gastronomy Tech.')</span>
                        </h1>
                        <p class="fs-5 text-white-50 mb-5 reveal max-w-600" data-gsap="from:{y:30, opacity:0, delay:0.5}">
                            @lang('Unify your FOH and BOH with PixelGo. A high-performance POS ecosystem designed for restaurants that refuse to slow down.')
                        </p>
                        <div class="d-flex flex-wrap gap-4 reveal" data-gsap="from:{y:30, opacity:0, delay:0.6}">
                            <a href="{{ route('vendor.request') }}" class="btn-emerald px-5 py-4 rounded-pill shadow-2xl fs-5" data-gsap="from:{scale:0.9, opacity:0, delay:0.7}"><span>@lang('Digitize Your Kitchen')</span></a>
                            <a href="#demo" class="glass-btn px-5 py-4 rounded-pill shadow-xl fs-5" data-gsap="from:{scale:0.9, opacity:0, delay:0.8}"><span>@lang('Live Demo')</span></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="floating-asset reveal" data-gsap="from:{y:60, opacity:0, rotation:5, duration:1.5, ease:'power3.out', delay:0.4}">
                        <div class="glass-card--elite p-5 text-center border-emerald-subtle" style="background: rgba(34, 197, 94, 0.05);">
                            <i class="las la-utensils text-emerald mb-4" style="font-size: 8rem;"></i>
                            <h4 class="text-white mb-3">@lang('Smart POS Dashboard')</h4>
                            <p class="text-white-50 small">@lang('Real-time order management with integrated kitchen display system')</p>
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
                        <h3 class="display-4 fw-bold text-emerald mb-2" data-count="68">0</h3>
                        <p class="text-white-50 mb-0">@lang('Order Processing Speed')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <h3 class="display-4 fw-bold text-emerald mb-2" data-count="92">0</h3>
                        <p class="text-white-50 mb-0">@lang('Table Turnover Rate')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <h3 class="display-4 fw-bold text-emerald mb-2" data-count="4.8">0</h3>
                        <p class="text-white-50 mb-0">@lang('Guest Rating')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <h3 class="display-4 fw-bold text-emerald mb-2" data-count="99.7">0</h3>
                        <p class="text-white-50 mb-0">@lang('System Uptime')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. KITCHEN DISPLAY SYSTEM (KDS) -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Surgical KDS Routing')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Automatically route orders to specific kitchen stations based on menu item categories for maximum efficiency.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-fire fs-1 text-emerald"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Grill Station')</h4>
                        <p class="text-muted-premium mb-0">
                            @lang('All grilled items automatically routed with cooking times, temperatures, and special instructions.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-blender fs-1 text-emerald"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Pantry Station')</h4>
                        <p class="text-muted-premium mb-0">
                            @lang('Salads, cold appetizers, and desserts routed with assembly instructions and plating guidelines.')
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-cocktail fs-1 text-emerald"></i>
                        </div>
                        <h4 class="fw-bold mb-3">@lang('Bar Station')</h4>
                        <p class="text-muted-premium mb-0">
                            @lang('Beverage orders with mixology instructions, garnish details, and service timing coordination.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. INVENTORY & RECIPE MANAGEMENT -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Micro-Level Inventory Precision')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Automatically deduct raw ingredients based on recipe logs when items are sold, maintaining perfect stock levels.')
                    </p>
                    <ul class="list-unstyled text-white-50" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <li class="mb-3"><i class="las la-check-circle text-emerald me-2"></i> @lang('Recipe-based inventory tracking')</li>
                        <li class="mb-3"><i class="las la-check-circle text-emerald me-2"></i> @lang('Automatic reorder point calculations')</li>
                        <li class="mb-3"><i class="las la-check-circle text-emerald me-2"></i> @lang('Waste and spoilage tracking')</li>
                        <li class="mb-3"><i class="las la-check-circle text-emerald me-2"></i> @lang('Supplier performance analytics')</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="inventory-demo" style="height: 300px; background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <h4 class="text-emerald mb-2">@lang('Smart Inventory System')</h4>
                                <p class="text-white-50">@lang('Real-time stock monitoring with automated alerts')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. TABLE & AREA MANAGEMENT -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Multi-Zone Restaurant Command')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Manage rooftop, main floor, patio, and private dining areas with unique table maps and waiter assignments.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-th-large fs-1 text-emerald"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Interactive Floor Plan')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Drag-and-drop table management with real-time status updates and reservation overlays.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-user-friends fs-1 text-emerald"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Staff Assignment')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Assign specific waitstaff to zones with performance tracking and tip distribution.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-clock fs-1 text-emerald"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Turnover Analytics')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Track table utilization, average dining duration, and peak hour performance.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. QR CONTACTLESS ORDERING -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Modern Menu Engineering')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Transform your menu into an interactive digital experience with QR-based contactless ordering.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <h5 class="fw-bold text-emerald mb-2">@lang('Digital Menus')</h5>
                        <p class="text-muted-premium mb-0 small">@lang('Interactive menus with images & descriptions')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <h5 class="fw-bold text-emerald mb-2">@lang('Instant Ordering')</h5>
                        <p class="text-muted-premium mb-0 small">@lang('Guests order directly from their phones')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <h5 class="fw-bold text-emerald mb-2">@lang('Customization')</h5>
                        <p class="text-muted-premium mb-0 small">@lang('Special requests and dietary preferences')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.5}">
                        <h5 class="fw-bold text-emerald mb-2">@lang('Split Bills')</h5>
                        <p class="text-muted-premium mb-0 small">@lang('Easy bill splitting and payment options')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. WASTE & DAMAGE AUDIT -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Plug the Spoilage')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Track every gram of wastage with comprehensive logging to identify bottlenecks and prevent resource drain.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Waste Categories')</h6>
                                <p class="text-emerald mb-0 small">@lang('Food, beverage, packaging')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Damage Tracking')</h6>
                                <p class="text-emerald mb-0 small">@lang('Breakage and spoilage logging')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Cost Analysis')</h6>
                                <p class="text-emerald mb-0 small">@lang('Financial impact reporting')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Trend Identification')</h6>
                                <p class="text-emerald mb-0 small">@lang('Pattern recognition and alerts')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="waste-demo" style="height: 300px; background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(13, 148, 136, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-chart-pie fs-1 text-emerald mb-3"></i>
                                <h4 class="text-emerald mb-2">@lang('Waste Analytics')</h4>
                                <p class="text-white-50">@lang('Comprehensive waste tracking dashboard')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. MULTI-GATEWAY SETTLEMENT -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Frictionless Bill Settlement')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Accept payments through multiple gateways with integrated tax calculations and digital receipts.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <h5 class="fw-bold mb-3">@lang('Payment Processing')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-credit-card text-emerald me-2"></i> @lang('Credit/Debit card support')</li>
                            <li class="mb-2"><i class="las la-mobile text-emerald me-2"></i> @lang('Mobile wallet integration')</li>
                            <li class="mb-2"><i class="las la-qrcode text-emerald me-2"></i> @lang('QR code payments')</li>
                            <li class="mb-2"><i class="las la-receipt text-emerald me-2"></i> @lang('Digital invoice generation')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <h5 class="fw-bold mb-3">@lang('Tax Compliance')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-percentage text-emerald me-2"></i> @lang('Automatic GST/VAT calculation')</li>
                            <li class="mb-2"><i class="las la-file-invoice text-emerald me-2"></i> @lang('Tax invoice generation')</li>
                            <li class="mb-2"><i class="las la-chart-bar text-emerald me-2"></i> @lang('Tax reporting and filing')</li>
                            <li class="mb-2"><i class="las la-globe text-emerald me-2"></i> @lang('Multi-country tax support')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <h5 class="fw-bold mb-3">@lang('Settlement Features')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-exchange-alt text-emerald me-2"></i> @lang('Multi-currency support')</li>
                            <li class="mb-2"><i class="las la-shield-alt text-emerald me-2"></i> @lang('PCI-DSS compliance')</li>
                            <li class="mb-2"><i class="las la-bell text-emerald me-2"></i> @lang('Fraud detection alerts')</li>
                            <li class="mb-2"><i class="las la-history text-emerald me-2"></i> @lang('Transaction history audit')</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. TABLE MERGING & SPLITTING -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Flexible Order Logic')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Handle complex dining scenarios with intuitive table merging, splitting, and order transfer capabilities.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <h5 class="fw-bold mb-3">@lang('Table Operations')</h5>
                        <p class="text-muted-premium mb-4">
                            @lang('Seamlessly manage large parties, split checks, and transfer orders between tables with a few clicks.')
                        </p>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="glass-card--elite p-3">
                                    <h6 class="fw-bold mb-1">@lang('Merge Tables')</h6>
                                    <p class="text-emerald mb-0 small">@lang('Combine multiple tables')</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="glass-card--elite p-3">
                                    <h6 class="fw-bold mb-1">@lang('Split Checks')</h6>
                                    <p class="text-emerald mb-0 small">@lang('Divide bills by guest')</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <h5 class="fw-bold mb-3">@lang('Order Management')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-exchange-alt text-emerald me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Order Transfers')</h6>
                                        <p class="mb-0 small">@lang('Move items between tables seamlessly')</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-copy text-emerald me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Order Splitting')</h6>
                                        <p class="mb-0 small">@lang('Divide orders for separate billing')</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="las la-undo text-emerald me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">@lang('Modification Tracking')</h6>
                                        <p class="mb-0 small">@lang('Audit trail for all order changes')</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. SHIFT CLOSURE ANALYTICS -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Accountable Handover in 2 Minutes')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Complete shift closure with automated cash reconciliation, tip distribution, and performance reporting.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Cash Reconciliation')</h6>
                                <p class="text-emerald mb-0 small">@lang('Automated cash counting')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Tip Distribution')</h6>
                                <p class="text-emerald mb-0 small">@lang('Fair tip sharing algorithms')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Sales Summary')</h6>
                                <p class="text-emerald mb-0 small">@lang('Detailed shift performance')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Inventory Check')</h6>
                                <p class="text-emerald mb-0 small">@lang('End-of-shift stock verification')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="shift-demo" style="height: 300px; background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(234, 179, 8, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-clipboard-check fs-1 text-emerald mb-3"></i>
                                <h4 class="text-emerald mb-2">@lang('Shift Management')</h4>
                                <p class="text-white-50">@lang('Automated closure and handover')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. SUPPLIER MANAGEMENT -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Master Your Supply Chain')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Streamline procurement with automated purchase orders, supplier performance tracking, and inventory forecasting.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-truck-loading fs-1 text-emerald"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Vendor Management')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Track supplier performance, delivery times, and quality ratings.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-file-purchase-order fs-1 text-emerald"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Purchase Orders')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Automated PO generation based on inventory levels and sales forecasts.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-chart-line fs-1 text-emerald"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Inventory Forecasting')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Predict demand patterns and optimize stock levels using AI-powered analytics.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. MENU ENGINEERING & PROFITABILITY -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Menu Profit Optimization')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Analyze dish profitability, popularity, and ingredient costs to design menus that maximize revenue.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <h5 class="fw-bold mb-3">@lang('Profit Margin Analysis')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-3"><i class="las la-chart-pie text-emerald me-2"></i> @lang('Dish-level profitability tracking')</li>
                            <li class="mb-3"><i class="las la-percent text-emerald me-2"></i> @lang('Ingredient cost vs. selling price analysis')</li>
                            <li class="mb-3"><i class="las la-star text-emerald me-2"></i> @lang('Popularity and sales velocity metrics')</li>
                            <li class="mb-3"><i class="las la-lightbulb text-emerald me-2"></i> @lang('AI-powered menu recommendations')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <h5 class="fw-bold mb-3">@lang('Menu Engineering Tools')</h5>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="glass-card--elite p-3">
                                    <h6 class="fw-bold mb-1">@lang('Menu Matrix')</h6>
                                    <p class="text-emerald mb-0 small">@lang('Stars, plow horses, puzzles, dogs')</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="glass-card--elite p-3">
                                    <h6 class="fw-bold mb-1">@lang('Seasonal Analysis')</h6>
                                    <p class="text-emerald mb-0 small">@lang('Demand forecasting by season')</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="glass-card--elite p-3">
                                    <h6 class="fw-bold mb-1">@lang('Price Testing')</h6>
                                    <p class="text-emerald mb-0 small">@lang('A/B testing for optimal pricing')</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="glass-card--elite p-3">
                                    <h6 class="fw-bold mb-1">@lang('Cross-Sell Insights')</h6>
                                    <p class="text-emerald mb-0 small">@lang('Bundling and pairing recommendations')</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 13. STAFF PERFORMANCE & TRAINING -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Elevate Service Standards')</h2>
                    <p class="text-white-50 fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Track server performance, upsell success rates, and guest satisfaction to build a world-class service team.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Performance Metrics')</h6>
                                <p class="text-emerald mb-0 small">@lang('Tables served, average ticket, tips')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Upsell Tracking')</h6>
                                <p class="text-emerald mb-0 small">@lang('Appetizers, desserts, premium drinks')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Guest Feedback')</h6>
                                <p class="text-emerald mb-0 small">@lang('Ratings and comment analysis')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold text-white mb-1">@lang('Training Modules')</h6>
                                <p class="text-emerald mb-0 small">@lang('Interactive learning and certification')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="staff-demo" style="height: 300px; background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-user-tie fs-1 text-emerald mb-3"></i>
                                <h4 class="text-emerald mb-2">@lang('Staff Analytics')</h4>
                                <p class="text-white-50">@lang('Comprehensive performance tracking dashboard')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 14. LOYALTY & GUEST RELATIONSHIP MANAGEMENT -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Build Guest Loyalty')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Create personalized experiences with guest profiles, preference tracking, and targeted loyalty programs.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-crown fs-1 text-emerald"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Guest Profiles')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Track preferences, allergies, anniversaries, and dining history.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-gift fs-1 text-emerald"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Loyalty Programs')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Points-based rewards, tiered memberships, and birthday specials.')
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card--elite h-100 p-4 text-center" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <div class="icon-wrapper mb-4">
                            <i class="las la-bullhorn fs-1 text-emerald"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Targeted Marketing')</h5>
                        <p class="text-muted-premium mb-0 small">
                            @lang('Personalized offers, SMS campaigns, and email newsletters.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 15. REPORTING & ANALYTICS DASHBOARD -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Real-Time Business Intelligence')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Access comprehensive dashboards with real-time metrics, trend analysis, and predictive insights.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <h5 class="fw-bold mb-3">@lang('Financial Reports')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-file-invoice-dollar text-emerald me-2"></i> @lang('Daily sales summaries')</li>
                            <li class="mb-2"><i class="las la-chart-bar text-emerald me-2"></i> @lang('Revenue by category')</li>
                            <li class="mb-2"><i class="las la-percent text-emerald me-2"></i> @lang('Profit margin analysis')</li>
                            <li class="mb-2"><i class="las la-calculator text-emerald me-2"></i> @lang('Cost of goods sold')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <h5 class="fw-bold mb-3">@lang('Operational Reports')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-users text-emerald me-2"></i> @lang('Staff performance metrics')</li>
                            <li class="mb-2"><i class="las la-utensils text-emerald me-2"></i> @lang('Menu item popularity')</li>
                            <li class="mb-2"><i class="las la-clock text-emerald me-2"></i> @lang('Table turnover rates')</li>
                            <li class="mb-2"><i class="las la-chart-line text-emerald me-2"></i> @lang('Peak hour analysis')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <h5 class="fw-bold mb-3">@lang('Predictive Analytics')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-brain text-emerald me-2"></i> @lang('Demand forecasting')</li>
                            <li class="mb-2"><i class="las la-shopping-cart text-emerald me-2"></i> @lang('Inventory optimization')</li>
                            <li class="mb-2"><i class="las la-calendar-alt text-emerald me-2"></i> @lang('Seasonal trend prediction')</li>
                            <li class="mb-2"><i class="las la-lightbulb text-emerald me-2"></i> @lang('Menu optimization suggestions')</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 16. INTEGRATION ECOSYSTEM -->
    <section class="section-rhythm bg-black" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Seamless Third-Party Integration')</h2>
                <p class="text-white-50 fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Connect with delivery platforms, accounting software, marketing tools, and more through our robust API ecosystem.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <i class="las la-shipping-fast fs-2 text-emerald mb-3"></i>
                        <h6 class="fw-bold text-white mb-2">@lang('Delivery Apps')</h6>
                        <p class="text-white-50 mb-0 small">@lang('Uber Eats, DoorDash, Grubhub')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                        <i class="las la-file-invoice-dollar fs-2 text-emerald mb-3"></i>
                        <h6 class="fw-bold text-white mb-2">@lang('Accounting')</h6>
                        <p class="text-white-50 mb-0 small">@lang('QuickBooks, Xero, Sage')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.4}">
                        <i class="las la-envelope fs-2 text-emerald mb-3"></i>
                        <h6 class="fw-bold text-white mb-2">@lang('Marketing')</h6>
                        <p class="text-white-50 mb-0 small">@lang('Mailchimp, HubSpot, Klaviyo')</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="glass-card--elite text-center p-4" data-gsap="from:{y:30, opacity:0, delay:0.5}">
                        <i class="las la-mobile-alt fs-2 text-emerald mb-3"></i>
                        <h6 class="fw-bold text-white mb-2">@lang('Mobile Apps')</h6>
                        <p class="text-white-50 mb-0 small">@lang('Custom branded ordering apps')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 17. SECURITY & COMPLIANCE -->
    <section class="section-rhythm bg-light-premium" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center mb-80">
                <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Enterprise-Grade Security')</h2>
                <p class="text-muted-premium fs-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Protect your business with bank-level security, PCI-DSS compliance, and comprehensive audit trails.')
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.2}">
                        <h5 class="fw-bold mb-3">@lang('Data Protection')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-shield-alt text-emerald me-2"></i> @lang('End-to-end encryption')</li>
                            <li class="mb-2"><i class="las la-lock text-emerald me-2"></i> @lang('Role-based access control')</li>
                            <li class="mb-2"><i class="las la-fingerprint text-emerald me-2"></i> @lang('Biometric authentication')</li>
                            <li class="mb-2"><i class="las la-database text-emerald me-2"></i> @lang('Secure cloud backups')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                        <h5 class="fw-bold mb-3">@lang('Compliance')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-certificate text-emerald me-2"></i> @lang('PCI-DSS Level 1 certified')</li>
                            <li class="mb-2"><i class="las la-gavel text-emerald me-2"></i> @lang('GDPR and data privacy')</li>
                            <li class="mb-2"><i class="las la-file-contract text-emerald me-2"></i> @lang('Tax compliance automation')</li>
                            <li class="mb-2"><i class="las la-audit text-emerald me-2"></i> @lang('Audit trail and logging')</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card--elite h-100 p-4" data-gsap="from:{y:40, opacity:0, delay:0.4}">
                        <h5 class="fw-bold mb-3">@lang('Fraud Prevention')</h5>
                        <ul class="list-unstyled text-muted-premium">
                            <li class="mb-2"><i class="las la-exclamation-triangle text-emerald me-2"></i> @lang('Real-time fraud detection')</li>
                            <li class="mb-2"><i class="las la-bell text-emerald me-2"></i> @lang('Suspicious activity alerts')</li>
                            <li class="mb-2"><i class="las la-user-shield text-emerald me-2"></i> @lang('Employee monitoring')</li>
                            <li class="mb-2"><i class="las la-history text-emerald me-2"></i> @lang('Transaction verification')</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 18. MOBILE MANAGEMENT APP -->
    <section class="section-rhythm" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Restaurant in Your Pocket')</h2>
                    <p class="text-muted-premium fs-5 mb-4" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                        @lang('Manage your restaurant from anywhere with our powerful mobile app for owners and managers.')
                    </p>
                    <div class="row g-3" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Real-Time Dashboard')</h6>
                                <p class="text-emerald mb-0 small">@lang('Live sales and performance metrics')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Remote Approval')</h6>
                                <p class="text-emerald mb-0 small">@lang('Approve discounts and voids remotely')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Staff Management')</h6>
                                <p class="text-emerald mb-0 small">@lang('Schedule and payroll on the go')</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card--elite p-3">
                                <h6 class="fw-bold mb-1">@lang('Inventory Alerts')</h6>
                                <p class="text-emerald mb-0 small">@lang('Low stock notifications')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="glass-card--elite p-4" data-gsap="from:{scale:0.9, opacity:0, delay:0.3}">
                        <div class="mobile-demo" style="height: 300px; background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="las la-mobile-alt fs-1 text-emerald mb-3"></i>
                                <h4 class="text-emerald mb-2">@lang('Mobile Command Center')</h4>
                                <p class="text-white-50">@lang('Complete restaurant management on your phone')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 19. CTA SECTION -->
    <section class="section-rhythm bg-emerald-gradient py-100" data-gsap="from:{y:50, opacity:0, duration:1}">
        <div class="container">
            <div class="text-center">
                <h2 class="display-4 fw-bold text-white mb-4" data-gsap="from:{y:30, opacity:0}">@lang('Ready to Transform Your Restaurant?')</h2>
                <p class="fs-5 text-white-50 mb-5" data-gsap="from:{y:30, opacity:0, delay:0.1}">
                    @lang('Join thousands of restaurants that have streamlined operations, increased revenue, and delighted guests with PixelGo.')
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-4" data-gsap="from:{y:30, opacity:0, delay:0.2}">
                    <a href="{{ route('vendor.request') }}" class="btn-dark px-5 py-4 rounded-pill shadow-2xl fs-5"><span>@lang('Start Free Trial')</span></a>
                    <a href="#demo" class="glass-btn px-5 py-4 rounded-pill shadow-xl fs-5"><span>@lang('Schedule Demo')</span></a>
                </div>
                <p class="text-white-50 mt-4 small" data-gsap="from:{y:30, opacity:0, delay:0.3}">
                    @lang('No credit card required • 30-day free trial • Full support included')
                </p>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        // GSAP Animations for Restaurant Page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize GSAP ScrollTrigger
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);

                // Hero section animations
                gsap.from('.restaurant-hero-v2 h1', {
                    y: 50,
                    opacity: 0,
                    duration: 1.2,
                    ease: 'power3.out'
                });

                gsap.from('.restaurant-hero-v2 p', {
                    y: 30,
                    opacity: 0,
                    duration: 1,
                    delay: 0.3,
                    ease: 'power3.out'
                });

                gsap.from('.restaurant-hero-v2 .btn-emerald', {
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

                // Menu items animation
                gsap.utils.toArray('.menu-item-card').forEach((card, i) => {
                    gsap.from(card, {
                        scrollTrigger: {
                            trigger: card,
                            start: 'top 85%',
                            toggleActions: 'play none none none'
                        },
                        x: -30,
                        opacity: 0,
                        duration: 0.6,
                        delay: i * 0.05,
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
                gsap.to('.mesh-glow', {
                    scrollTrigger: {
                        trigger: '.restaurant-hero-v2',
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
                    ease: 'sine.inOut',
                    stagger: 0.5
                });
            }
        });
    </script>
@endpush