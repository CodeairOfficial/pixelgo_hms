@php
    $bannerContent = getContent('banner.content', true);
    $bannerHeading = __(@$bannerContent->data_values->heading);
    if (trim(\Illuminate\Support\Str::lower($bannerHeading)) === 'run every outlet, one system.' || trim(\Illuminate\Support\Str::lower($bannerHeading)) === 'runs every outlet, one system') {
        $bannerHeading = 'Boost bookings. Cut chaos. One platform for your whole hospitality business.';
    }
@endphp

<section class="hero-premium" id="hero">
    <!-- Gradient Mesh Background -->
    <div class="hero-mesh-bg"></div>

    <!-- Decorative Orbs -->
    <div class="position-absolute" style="top:20%; right:10%; width:300px; height:300px; background: radial-gradient(circle, rgba(99,102,241,0.1), transparent); border-radius:50%; filter:blur(60px); z-index:0;"></div>
    <div class="position-absolute" style="bottom:10%; left:5%; width:200px; height:200px; background: radial-gradient(circle, rgba(236,72,153,0.08), transparent); border-radius:50%; filter:blur(50px); z-index:0;"></div>

    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center gy-5">
            <!-- Content -->
            <div class="col-lg-7">
                <div class="hero-content">
                    <div class="badge-glow mb-4">
                        <i class="las la-star" style="color:#f59e0b;"></i>
                        @lang('Next-Gen Hotel Intelligence')
                    </div>

                    <h1 class="hero-title" s-break="-2" s-class="gradient-text">
                        {{ $bannerHeading }}
                    </h1>

                    <p class="hero-subtitle">
                        {{ __(@$bannerContent->data_values->subheading) }}
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        @if(@$bannerContent->data_values->android_download_link)
                            <a class="glow-btn glow-btn-lg" href="{{ @$bannerContent->data_values->android_download_link }}">
                                <span><i class="fab fa-google-play me-2"></i> @lang('Get Started')</span>
                            </a>
                        @endif
                        <a class="glow-btn-outline" href="{{ route('contact') }}" style="padding:14px 32px;">
                            <i class="las la-play-circle me-1"></i> @lang('Watch Demo')
                        </a>
                    </div>
                </div>
            </div>

            <!-- Floating Stat Cards -->
            <div class="col-lg-5 d-none d-lg-block position-relative" style="min-height:400px;">
                <div class="stat-float-card animate-float" style="top:0; right:0;">
                    <div class="glass-card-static p-3" style="width:270px; border-radius:var(--radius-lg);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box-soft" style="background:rgba(16,185,129,0.1); color:#10b981;">
                                <i class="las la-chart-line"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold" style="font-size:0.95rem;">@lang('Bookings Up')</h6>
                                <span class="text-muted-premium" style="font-size:0.8rem;">+42% @lang('this month')</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="stat-float-card animate-float-delay" style="bottom:40px; left:0;">
                    <div class="glass-card-static p-3" style="width:250px; border-radius:var(--radius-lg);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex">
                                <img src="https://ui-avatars.com/api/?name=JD&background=6366f1&color=fff&size=36" class="rounded-circle border border-2" width="36" style="border-color:var(--bg-body)!important;">
                                <img src="https://ui-avatars.com/api/?name=AS&background=a855f7&color=fff&size=36" class="rounded-circle border border-2" width="36" style="margin-left:-10px; border-color:var(--bg-body)!important;">
                                <img src="https://ui-avatars.com/api/?name=PK&background=ec4899&color=fff&size=36" class="rounded-circle border border-2" width="36" style="margin-left:-10px; border-color:var(--bg-body)!important;">
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold" style="font-size:0.95rem;">@lang('New Vendors')</h6>
                                <span class="text-muted-premium" style="font-size:0.8rem;">12 @lang('recently joined')</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="stat-float-card animate-float" style="top:50%; right:20%; animation-delay:1.5s;">
                    <div class="glass-card-static p-3 animate-pulse-glow" style="width:180px; border-radius:var(--radius-lg);">
                        <div class="text-center">
                            <h4 class="gradient-text fw-bold mb-0">99.9%</h4>
                            <span class="text-muted-premium" style="font-size:0.8rem;">@lang('Uptime')</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('script')
<script>
    (function($) {
        "use strict";
        
        // Hide elements initially to prevent FOUC
        gsap.set("#hero .hero-content > *", { opacity: 0, y: 40 });
        
        // Use ScrollTrigger to ensure it plays safely when in view and doesn't disappear on scroll
        ScrollTrigger.create({
            trigger: "#hero",
            start: "top center",
            onEnter: () => {
                gsap.to("#hero .hero-content > *", {
                    y: 0,
                    opacity: 1,
                    duration: 1,
                    stagger: 0.15,
                    ease: "power3.out"
                });
            },
            once: true
        });

        // Parallax on mouse move for orbs and cards (limit intensive gsap to avoid scroll lag)
        const statCards = gsap.utils.toArray(".stat-float-card");
        if (statCards.length > 0) {
            $(document).on("mousemove", function(e) {
                let x = (e.clientX - window.innerWidth / 2) * 0.008;
                let y = (e.clientY - window.innerHeight / 2) * 0.008;

                gsap.to(statCards, {
                    x: x * 15,
                    y: y * 15,
                    duration: 1.2,
                    ease: "power2.out",
                    stagger: 0.05,
                    overwrite: "auto"
                });
            });
        }
    })(jQuery);
</script>
@endpush
