@php
    $bannerContent = getContent('banner.content', true);
    $bannerHeading = __(@$bannerContent->data_values->heading);
    if (trim(\Illuminate\Support\Str::lower($bannerHeading)) === 'run every outlet, one system.' || trim(\Illuminate\Support\Str::lower($bannerHeading)) === 'runs every outlet, one system') {
        $bannerHeading = 'Boost bookings. Cut chaos. One platform for your whole hospitality business.';
    }
@endphp

<section class="hero-premium" id="hero">
    <!-- Astryx Clean Architectural Background -->
    <div class="hero-mesh-bg"></div>

    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center gy-5">
            <!-- Content -->
            <div class="col-lg-7">
                <div class="hero-content">
                    <div class="astryx-pill mb-3">
                        <span class="pill-badge">HOSPITALITY OS</span>
                        <span class="pill-text">Engineered for Indian Hotels, Resorts & Outlets</span>
                    </div>

                    <h1 class="hero-title" s-break="-2" s-class="gradient-text">
                        {{ $bannerHeading }}
                    </h1>

                    <p class="hero-subtitle">
                        {{ __(@$bannerContent->data_values->subheading) }}
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a class="glow-btn glow-btn-lg" href="{{ route('vendor.request') }}">
                            <span><i class="las la-rocket me-2"></i> @lang('Start 14-Day Free Trial')</span>
                        </a>
                        <a class="glow-btn-outline" href="{{ route('contact') }}" style="padding:14px 28px;">
                            <i class="las la-calendar-check me-1"></i> @lang('Book Product Tour')
                        </a>
                    </div>

                    <div class="hero-trust-bar mt-4">
                        <span class="trust-item"><i class="las la-check-circle text-success"></i> Zero Per-Room Minimum</span>
                        <span class="trust-item"><i class="las la-check-circle text-success"></i> Instant UPI & Razorpay</span>
                        <span class="trust-item"><i class="las la-check-circle text-success"></i> GST & C-Form Compliant</span>
                    </div>
                </div>
            </div>

            <!-- Modern PMS Dashboard Snapshot Card -->
            <div class="col-lg-5 d-none d-lg-block position-relative">
                <div class="hero-pms-mockup">
                    <div class="mockup-header">
                        <div class="mockup-dots">
                            <span class="dot dot-red"></span>
                            <span class="dot dot-yellow"></span>
                            <span class="dot dot-green"></span>
                        </div>
                        <span class="mockup-title">PixelGo PMS &bull; Front Desk Live</span>
                        <span class="mockup-badge">IN-SYNC</span>
                    </div>

                    <div class="mockup-body">
                        <!-- Mini KPI Ribbon -->
                        <div class="mockup-kpi-row">
                            <div class="mini-kpi">
                                <span class="mini-kpi-label">Occupancy</span>
                                <span class="mini-kpi-val text-primary">88%</span>
                            </div>
                            <div class="mini-kpi">
                                <span class="mini-kpi-label">Today Arrivals</span>
                                <span class="mini-kpi-val text-success">14</span>
                            </div>
                            <div class="mini-kpi">
                                <span class="mini-kpi-label">Due Out</span>
                                <span class="mini-kpi-val text-warning">6</span>
                            </div>
                        </div>

                        <!-- Mini Tape Rack -->
                        <div class="mockup-tape-rack mt-3">
                            <div class="rack-row">
                                <span class="room-pill status-occ">101 &bull; Deluxe</span>
                                <span class="guest-pill">Sharma (In-House)</span>
                                <span class="paid-tag">Paid UPI</span>
                            </div>
                            <div class="rack-row">
                                <span class="room-pill status-occ">102 &bull; Suite</span>
                                <span class="guest-pill">Verma (OTA Booking)</span>
                                <span class="paid-tag">MMT Sync</span>
                            </div>
                            <div class="rack-row">
                                <span class="room-pill status-dirty">103 &bull; Standard</span>
                                <span class="guest-pill text-muted">Housekeeping Assigned</span>
                                <span class="tag-status">Cleaning</span>
                            </div>
                            <div class="rack-row">
                                <span class="room-pill status-vac">104 &bull; Standard</span>
                                <span class="guest-pill text-success">Ready for Check-In</span>
                                <span class="tag-ready">Available</span>
                            </div>
                        </div>

                        <!-- Settlement Snapshot -->
                        <div class="mockup-footer mt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small-text"><i class="las la-bolt text-warning"></i> Auto-Folio Split Billing Active</span>
                                <span class="small-badge">SAC 9963 &bull; 12% GST</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Astryx Hero & Trust Tokens */
.astryx-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(15, 23, 42, 0.05);
    border: 1px solid rgba(15, 23, 42, 0.1);
    padding: 4px 12px;
    border-radius: 20px;
}
.pill-badge {
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    background: #0284c7;
    color: #fff;
    padding: 2px 6px;
    border-radius: 4px;
}
.pill-text {
    font-size: 0.8rem;
    font-weight: 600;
    color: #334155;
}
.hero-trust-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    font-size: 0.85rem;
    color: #475569;
}
.trust-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 500;
}

/* Mockup Frame */
.hero-pms-mockup {
    background: #ffffff;
    border: 1px solid rgba(0,0,0,0.08);
    border-radius: 12px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
    overflow: hidden;
}
.mockup-header {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.mockup-dots {
    display: flex;
    gap: 5px;
}
.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}
.dot-red { background: #ef4444; }
.dot-yellow { background: #f59e0b; }
.dot-green { background: #10b981; }
.mockup-title {
    font-size: 0.75rem;
    font-weight: 600;
    color: #475569;
}
.mockup-badge {
    font-size: 0.65rem;
    font-weight: 700;
    background: #dcfce7;
    color: #15803d;
    padding: 2px 6px;
    border-radius: 4px;
}

.mockup-body {
    padding: 16px;
}
.mockup-kpi-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
}
.mini-kpi {
    display: flex;
    flex-direction: column;
}
.mini-kpi-label {
    font-size: 0.65rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
}
.mini-kpi-val {
    font-size: 1.15rem;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.mockup-tape-rack {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.rack-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 10px;
    border: 1px solid #f1f5f9;
    border-radius: 6px;
    background: #ffffff;
    font-size: 0.78rem;
}
.room-pill {
    font-weight: 700;
    color: #0f172a;
}
.status-occ { color: #0284c7; }
.status-dirty { color: #d97706; }
.status-vac { color: #16a34a; }
.guest-pill {
    font-weight: 500;
    color: #334155;
}
.paid-tag {
    font-size: 0.68rem;
    font-weight: 600;
    background: #e0f2fe;
    color: #0369a1;
    padding: 2px 6px;
    border-radius: 4px;
}
.tag-status {
    font-size: 0.68rem;
    font-weight: 600;
    background: #fef3c7;
    color: #92400e;
    padding: 2px 6px;
    border-radius: 4px;
}
.tag-ready {
    font-size: 0.68rem;
    font-weight: 600;
    background: #dcfce7;
    color: #15803d;
    padding: 2px 6px;
    border-radius: 4px;
}
.mockup-footer {
    border-top: 1px solid #f1f5f9;
    padding-top: 10px;
}
.small-text {
    font-size: 0.72rem;
    color: #475569;
    font-weight: 500;
}
.small-badge {
    font-size: 0.65rem;
    font-weight: 600;
    color: #64748b;
    background: #f1f5f9;
    padding: 2px 6px;
    border-radius: 4px;
}
</style>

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
