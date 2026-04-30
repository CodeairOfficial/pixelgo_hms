@extends($activeTemplate . 'layouts.frontend')

@section('content')
    <!-- SEO Schema -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SoftwareApplication",
      "name": "Intelligent Hotel Management Software",
      "operatingSystem": "Web, iOS, Android",
      "applicationCategory": "BusinessApplication",
      "description": "Redefining luxury hospitality with an AI-driven Property Management System. Features contactless check-in, revenue management, and housekeeping optimization."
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
                        <span class="badge badge-glow-accent mb-4 px-4 py-2 fs-6 rounded-pill border" style="background: rgba(255,255,255,0.8); color: #333;" data-gsap="from:{y:30, opacity:0}">@lang('Premium Hotel PMS')</span>
                        <h1 class="display-2 fw-bold mb-4 text-start lh-sm" data-gsap="from:{y:50, opacity:0, duration:1.2}">
                            @lang('Where Technology <br><span class=\"text-gradient-primary\">Meets Timeless</span><br> Elegance')
                        </h1>
                        <p class="fs-5 text-muted mb-5 text-start" style="max-width: 600px;" data-gsap="from:{y:40, opacity:0, delay:0.3}">
                            @lang('Transform your hotel into an intelligent, guest-centric ecosystem. Orchestrate every touchpoint from arrival to departure with precision and warmth.')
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
                            <img src="{{ asset('assets/images/frontend/solution/hotel_premium_hero_1776620975368.png') }}" onerror="this.onerror=null; this.src='https://placehold.co/800x600/f8f9fc/6366f1?text=Intelligent+Hotel+Management+Software'" class="img-fluid rounded-3 w-100" alt="Dashboard">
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

                        <div class="row align-items-center mb-100 feature-row" style="margin-bottom: 100px;">
                <div class="col-lg-6 order-lg-1 mb-5 mb-lg-0" data-gsap="from:{x:-50, opacity:0, scrollTrigger:true}">
                    <div class="icon-box shadow-sm">
                        <i class="las la-brain fs-1"></i>
                    </div>
                    <h3 class="display-6 fw-bold mb-4">@lang('AI-Powered Revenue Management')</h3>
                    <p class="fs-5 text-muted mb-4">@lang('Dynamic pricing algorithms analyze market demand, competitor rates, and historical data to optimize room rates in real-time.')</p>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Demand forecasting</span></li><li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Competitor rate shopping</span></li><li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Seasonal pricing automation</span></li>
                    </ul>
                </div>
                <div class="col-lg-6 order-lg-2" data-gsap="from:{x:50, opacity:0, scrollTrigger:true}">
                    <div class="position-relative">
                        <div class="position-absolute bg-light rounded-circle w-75 h-100 top-50 start-50 translate-middle" style="z-index: 0;"></div>
                        <img src="{{ asset('assets/images/frontend/feature/' . '658ff8ff4be4a1703934207.png') }}" onerror="this.onerror=null; this.src='https://placehold.co/600x450/eef2ff/4f46e5?text=AI-Powered+Revenue+Management'" alt="AI-Powered Revenue Management" class="img-fluid rounded-4 shadow-lg position-relative z-1 border border-white border-4">
                    </div>
                </div>
            </div>            <div class="row align-items-center mb-100 feature-row" style="margin-bottom: 100px;">
                <div class="col-lg-6 order-lg-2 mb-5 mb-lg-0" data-gsap="from:{x:50, opacity:0, scrollTrigger:true}">
                    <div class="icon-box shadow-sm">
                        <i class="las la-mobile-alt fs-1"></i>
                    </div>
                    <h3 class="display-6 fw-bold mb-4">@lang('Contactless Guest Journey')</h3>
                    <p class="fs-5 text-muted mb-4">@lang('From digital check-in to mobile key delivery, create seamless, touch-free experiences that guests love and staff appreciate.')</p>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Mobile check-in/out</span></li><li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Digital room keys</span></li><li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">In-room tablet control</span></li>
                    </ul>
                </div>
                <div class="col-lg-6 order-lg-1" data-gsap="from:{x:-50, opacity:0, scrollTrigger:true}">
                    <div class="position-relative">
                        <div class="position-absolute bg-light rounded-circle w-75 h-100 top-50 start-50 translate-middle" style="z-index: 0;"></div>
                        <img src="{{ asset('assets/images/frontend/feature/' . '6590056e851d51703937390.png') }}" onerror="this.onerror=null; this.src='https://placehold.co/600x450/eef2ff/4f46e5?text=Contactless+Guest+Journey'" alt="Contactless Guest Journey" class="img-fluid rounded-4 shadow-lg position-relative z-1 border border-white border-4">
                    </div>
                </div>
            </div>            <div class="row align-items-center mb-100 feature-row" style="margin-bottom: 100px;">
                <div class="col-lg-6 order-lg-1 mb-5 mb-lg-0" data-gsap="from:{x:-50, opacity:0, scrollTrigger:true}">
                    <div class="icon-box shadow-sm">
                        <i class="las la-broom fs-1"></i>
                    </div>
                    <h3 class="display-6 fw-bold mb-4">@lang('Smart Housekeeping')</h3>
                    <p class="fs-5 text-muted mb-4">@lang('Optimize staff routes and room cleaning priorities automatically based on guest check-outs and VIP arrivals.')</p>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Real-time room status</span></li><li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Maintenance issue reporting</span></li><li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Automated task assignments</span></li>
                    </ul>
                </div>
                <div class="col-lg-6 order-lg-2" data-gsap="from:{x:50, opacity:0, scrollTrigger:true}">
                    <div class="position-relative">
                        <div class="position-absolute bg-light rounded-circle w-75 h-100 top-50 start-50 translate-middle" style="z-index: 0;"></div>
                        <img src="{{ asset('assets/images/frontend/feature/' . '659005dc2fc2c1703937500.png') }}" onerror="this.onerror=null; this.src='https://placehold.co/600x450/eef2ff/4f46e5?text=Smart+Housekeeping'" alt="Smart Housekeeping" class="img-fluid rounded-4 shadow-lg position-relative z-1 border border-white border-4">
                    </div>
                </div>
            </div>            <div class="row align-items-center mb-100 feature-row" style="margin-bottom: 100px;">
                <div class="col-lg-6 order-lg-2 mb-5 mb-lg-0" data-gsap="from:{x:50, opacity:0, scrollTrigger:true}">
                    <div class="icon-box shadow-sm">
                        <i class="las la-concierge-bell fs-1"></i>
                    </div>
                    <h3 class="display-6 fw-bold mb-4">@lang('Omnichannel Concierge')</h3>
                    <p class="fs-5 text-muted mb-4">@lang('Guests can request extra towels, book dinner, or order room service via WhatsApp, SMS, or the in-room tablet.')</p>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Unified inbox</span></li><li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Automated responses</span></li><li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Ticket escalation</span></li>
                    </ul>
                </div>
                <div class="col-lg-6 order-lg-1" data-gsap="from:{x:-50, opacity:0, scrollTrigger:true}">
                    <div class="position-relative">
                        <div class="position-absolute bg-light rounded-circle w-75 h-100 top-50 start-50 translate-middle" style="z-index: 0;"></div>
                        <img src="{{ asset('assets/images/frontend/feature/' . '659005f08b2b01703937520.png') }}" onerror="this.onerror=null; this.src='https://placehold.co/600x450/eef2ff/4f46e5?text=Omnichannel+Concierge'" alt="Omnichannel Concierge" class="img-fluid rounded-4 shadow-lg position-relative z-1 border border-white border-4">
                    </div>
                </div>
            </div>            <div class="row align-items-center mb-100 feature-row" style="margin-bottom: 100px;">
                <div class="col-lg-6 order-lg-1 mb-5 mb-lg-0" data-gsap="from:{x:-50, opacity:0, scrollTrigger:true}">
                    <div class="icon-box shadow-sm">
                        <i class="las la-chart-line fs-1"></i>
                    </div>
                    <h3 class="display-6 fw-bold mb-4">@lang('Executive Dashboards')</h3>
                    <p class="fs-5 text-muted mb-4">@lang('Get a bird\'s eye view of your hotel\'s performance. Monitor ADR, RevPAR, and occupancy in real-time.')</p>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Customizable widgets</span></li><li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Automated night audits</span></li><li class="mb-3 d-flex align-items-center"><i class="las la-check-circle text-success fs-4 me-3"></i><span class="fs-5">Owner reporting portal</span></li>
                    </ul>
                </div>
                <div class="col-lg-6 order-lg-2" data-gsap="from:{x:50, opacity:0, scrollTrigger:true}">
                    <div class="position-relative">
                        <div class="position-absolute bg-light rounded-circle w-75 h-100 top-50 start-50 translate-middle" style="z-index: 0;"></div>
                        <img src="{{ asset('assets/images/frontend/feature/' . '65900619013c21703937561.png') }}" onerror="this.onerror=null; this.src='https://placehold.co/600x450/eef2ff/4f46e5?text=Executive+Dashboards'" alt="Executive Dashboards" class="img-fluid rounded-4 shadow-lg position-relative z-1 border border-white border-4">
                    </div>
                </div>
            </div>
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
                            <div class="col-lg-5" data-gsap="from:{y:40, opacity:0, delay:0, scrollTrigger:true}">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 bg-white">
                    <div class="card-body">
                        <div class="text-warning mb-3">
                            <i class="las la-star fs-4"></i><i class="las la-star fs-4"></i><i class="las la-star fs-4"></i><i class="las la-star fs-4"></i><i class="las la-star fs-4"></i>
                        </div>
                        <p class="fs-5 font-italic text-dark mb-4">"@lang('The contactless check-in completely eliminated our front desk queues during peak hours. Guest satisfaction is at an all-time high.')"</p>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-5 me-3" style="width: 50px; height: 50px;">
                                J
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Jonathan Steele</h5>
                                <span class="text-muted small">Director of Operations, The Grand Plaza</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>            <div class="col-lg-5" data-gsap="from:{y:40, opacity:0, delay:0.2, scrollTrigger:true}">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 bg-white">
                    <div class="card-body">
                        <div class="text-warning mb-3">
                            <i class="las la-star fs-4"></i><i class="las la-star fs-4"></i><i class="las la-star fs-4"></i><i class="las la-star fs-4"></i><i class="las la-star fs-4"></i>
                        </div>
                        <p class="fs-5 font-italic text-dark mb-4">"@lang('The AI pricing engine helped us increase our RevPAR by 18% in the first year alone.')"</p>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-5 me-3" style="width: 50px; height: 50px;">
                                E
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Eleanor Rigby</h5>
                                <span class="text-muted small">Revenue Manager, Coastal Resorts</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                                    <div class="accordion-item">
                <h2 class="accordion-header" id="heading_faq_hotel_0">
                    <button class="accordion-button " type="button" data-bs-toggle="collapse" data-bs-target="#collapse_faq_hotel_0" aria-expanded="true" aria-controls="collapse_faq_hotel_0">
                        @lang('Can it integrate with our existing door locks?')
                    </button>
                </h2>
                <div id="collapse_faq_hotel_0" class="accordion-collapse collapse show" aria-labelledby="heading_faq_hotel_0" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        @lang('Yes, we integrate with all major electronic lock providers including Assa Abloy, Dormakaba, and Salto.')
                    </div>
                </div>
            </div>            <div class="accordion-item">
                <h2 class="accordion-header" id="heading_faq_hotel_1">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_faq_hotel_1" aria-expanded="false" aria-controls="collapse_faq_hotel_1">
                        @lang('Does the AI revenue manager require manual approval?')
                    </button>
                </h2>
                <div id="collapse_faq_hotel_1" class="accordion-collapse collapse " aria-labelledby="heading_faq_hotel_1" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        @lang('You can run it in \"Autopilot\" mode to push rates automatically, or \"Co-pilot\" mode where it suggests rates for your approval.')
                    </div>
                </div>
            </div>            <div class="accordion-item">
                <h2 class="accordion-header" id="heading_faq_hotel_2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_faq_hotel_2" aria-expanded="false" aria-controls="collapse_faq_hotel_2">
                        @lang('Is there a limit on the number of rooms?')
                    </button>
                </h2>
                <div id="collapse_faq_hotel_2" class="accordion-collapse collapse " aria-labelledby="heading_faq_hotel_2" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        @lang('No, our cloud architecture scales effortlessly from boutique 10-room properties to 1,000+ room mega-hotels.')
                    </div>
                </div>
            </div>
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