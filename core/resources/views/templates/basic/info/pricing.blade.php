@extends('templates.basic.layouts.frontend')
@section('content')
<section class="pg-hero text-center py-5">
    <div class="container">
        <div class="astryx-pill mb-3">
            <span class="pill-badge">TRANSPARENT PRICING</span>
            <span class="pill-text">Zero Per-Room Commission &bull; Flat Monthly Pricing</span>
        </div>
        <h1 class="display-4 fw-bold mb-3">Simple, Flat Pricing for <span class="accent">Every Property</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 680px;">
            No per-room penalties. No hidden transaction fees on direct bookings. Pause billing whenever your hotel closes for renovations or off-season.
        </p>
    </div>
</section>

<section class="sec py-4">
    <div class="container">
        <!-- Main Pricing Matrix Cards -->
        <div class="row g-4 justify-content-center">
            <!-- Flat Rate Featured Tier -->
            <div class="col-lg-6 col-md-8">
                <div class="pricing-card featured-plan">
                    <div class="plan-ribbon">MOST POPULAR</div>
                    <div class="plan-header">
                        <span class="plan-name">PixelGo All-Inclusive HMS</span>
                        <p class="plan-desc">Complete PMS, Point-of-Sale, Guest Experience and Channel Distribution for independent hotels and resorts.</p>
                        
                        <div class="plan-price-wrap">
                            @if($flatRate === null)
                                <span class="price-val">₹ 1,999</span>
                                <span class="price-period">/ month + GST</span>
                            @else
                                <span class="price-val">&#8377;{{ number_format($flatRate, 0) }}</span>
                                <span class="price-period">/ month + GST</span>
                            @endif
                        </div>
                        <span class="price-guarantee"><i class="las la-check text-success"></i> Fixed rate regardless of whether you have 5 or 50 rooms.</span>
                    </div>

                    <div class="plan-features">
                        <h5 class="features-title">Everything included in your subscription:</h5>
                        <ul class="feature-list">
                            <li><i class="las la-check-circle text-primary"></i> <strong>Front Desk & Room Rack:</strong> Live tape chart, walk-ins, and under 45-sec check-ins</li>
                            <li><i class="las la-check-circle text-primary"></i> <strong>Triple-Format Stays:</strong> Daily, hourly transit, and monthly bookings natively</li>
                            <li><i class="las la-check-circle text-primary"></i> <strong>GST & Folio Billing:</strong> Split bills, corporate credit, and SAC 9963 tax invoicing</li>
                            <li><i class="las la-check-circle text-primary"></i> <strong>Mobile Housekeeping App:</strong> Real-time room readiness updates & inspection</li>
                            <li><i class="las la-check-circle text-primary"></i> <strong>Restaurant & Bar POS:</strong> Direct room charge posting with zero unbilled orders</li>
                            <li><i class="las la-check-circle text-primary"></i> <strong>Guest KYC & Police Reporting:</strong> ID scan with C-Form compliance export</li>
                            <li><i class="las la-check-circle text-primary"></i> <strong>Payment Gateway Integration:</strong> Razorpay, Cashfree, and UPI QR codes</li>
                            <li><i class="las la-check-circle text-primary"></i> <strong>Thermal Printer Support:</strong> 58mm/80mm ESC/POS hardware printing</li>
                        </ul>
                    </div>

                    <div class="plan-footer">
                        <a href="{{ route('vendor.request') }}" class="btn-pricing-primary w-100">
                            Start 14-Day Free Trial <i class="las la-arrow-right ms-1"></i>
                        </a>
                        <p class="footer-note text-center mt-2 mb-0">No credit card required &bull; Immediate activation</p>
                    </div>
                </div>
            </div>

            <!-- Value Comparison & Protection Card -->
            <div class="col-lg-5 col-md-8">
                <div class="pricing-card info-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="info-badge mb-3">
                            <i class="las la-umbrella"></i> @lang('Seasonal Protection')
                        </div>
                        <h4>Pause While You Are Closed</h4>
                        <p class="text-muted">
                            Operating a resort or seasonal retreat? If your property closes for off-season, monsoon, or maintenance, your PixelGo subscription automatically pauses. You pay zero software fees while closed and resume seamlessly when you reopen.
                        </p>

                        <hr class="my-4">

                        <h5>Transparent Refund Policy</h5>
                        <p class="text-muted small">
                            {{ $refundRules }}
                        </p>
                        <p class="mb-0">
                            <a href="{{ route('public.cancel_anytime') }}" class="fw-semibold text-primary">Read our Cancel Anytime Policy &rarr;</a>
                        </p>

                        <hr class="my-4">

                        <h5>Accepted Payment Options</h5>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <span class="pay-chip"><i class="las la-qrcode"></i> UPI AutoPay</span>
                            <span class="pay-chip"><i class="las la-university"></i> Net Banking</span>
                            <span class="pay-chip"><i class="las la-credit-card"></i> RuPay / Visa / MC</span>
                            <span class="pay-chip"><i class="las la-file-invoice"></i> Corporate GST Invoicing</span>
                        </div>
                    </div>

                    <div class="contact-box mt-4 p-3 bg-light rounded">
                        <span class="fw-bold d-block text-dark">Need multi-property or chain pricing?</span>
                        <span class="text-muted small d-block mb-2">For hotel chains with 3+ locations, we offer custom central reservation clustering.</span>
                        <a href="{{ route('contact') }}" class="btn btn-sm btn-outline-primary">Speak to Our Team &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="pricing-faq mt-5 pt-4">
            <h3 class="text-center fw-bold mb-4">Frequently Asked Questions</h3>
            <div class="row g-3 justify-content-center">
                <div class="col-md-5">
                    <div class="faq-item">
                        <h6>Are there any per-booking commissions?</h6>
                        <p class="text-muted small mb-0">No. PixelGo charges 0% commission on your direct website, phone, and walk-in reservations. You keep 100% of your guest revenues.</p>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="faq-item">
                        <h6>Can I connect our OTAs like MakeMyTrip and Booking.com?</h6>
                        <p class="text-muted small mb-0">Yes. PixelGo's 2-way channel manager syncs real-time inventory and pricing across OTAs, automatically blocking booked dates to prevent double-bookings.</p>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="faq-item">
                        <h6>Does PixelGo calculate Indian GST automatically?</h6>
                        <p class="text-muted small mb-0">Yes. It applies standard SAC 9963 tiered GST rules (12% or 18% based on declared room tariffs) and splits CGST and SGST on guest tax invoices.</p>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="faq-item">
                        <h6>Will my receipt printers work?</h6>
                        <p class="text-muted small mb-0">PixelGo includes direct ESC/POS hardware drivers supporting standard 58mm and 80mm USB/Network thermal printers for KOTs and guest receipts.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Astryx Pricing Tokens */
.pricing-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 32px;
    position: relative;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
}
.pricing-card.featured-plan {
    border: 2px solid #0284c7;
    box-shadow: 0 10px 15px -3px rgba(2, 132, 199, 0.1), 0 4px 6px -4px rgba(2, 132, 199, 0.05);
}
.plan-ribbon {
    position: absolute;
    top: 16px;
    right: 16px;
    background: #0284c7;
    color: #ffffff;
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    padding: 3px 8px;
    border-radius: 4px;
}
.plan-name {
    font-size: 1.35rem;
    font-weight: 800;
    color: #0f172a;
    display: block;
    margin-bottom: 6px;
}
.plan-desc {
    font-size: 0.88rem;
    color: #64748b;
    margin-bottom: 20px;
}
.plan-price-wrap {
    display: flex;
    align-items: baseline;
    gap: 6px;
    margin-bottom: 6px;
}
.price-val {
    font-size: 2.5rem;
    font-weight: 800;
    color: #0f172a;
    font-variant-numeric: tabular-nums;
}
.price-period {
    font-size: 0.9rem;
    color: #64748b;
    font-weight: 500;
}
.price-guarantee {
    display: block;
    font-size: 0.82rem;
    color: #15803d;
    font-weight: 600;
    margin-bottom: 24px;
}
.features-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 14px;
}
.feature-list {
    list-style: none;
    padding: 0;
    margin: 0 0 28px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.feature-list li {
    font-size: 0.86rem;
    color: #334155;
    display: flex;
    align-items: baseline;
    gap: 8px;
}
.feature-list li i {
    font-size: 1.1rem;
    flex-shrink: 0;
}
.btn-pricing-primary {
    background: #0284c7;
    color: #ffffff;
    font-weight: 600;
    font-size: 1rem;
    padding: 14px 20px;
    border-radius: 8px;
    border: none;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    text-decoration: none;
    transition: background 0.15s ease;
}
.btn-pricing-primary:hover {
    background: #0369a1;
    color: #ffffff;
}
.footer-note {
    font-size: 0.75rem;
    color: #94a3b8;
}

.info-card {
    background: #f8fafc;
}
.info-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #e0f2fe;
    color: #0369a1;
    font-weight: 700;
    font-size: 0.75rem;
    padding: 3px 10px;
    border-radius: 20px;
}
.pay-chip {
    font-size: 0.78rem;
    font-weight: 500;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    padding: 4px 8px;
    border-radius: 6px;
    color: #334155;
}
.faq-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 16px;
}
.faq-item h6 {
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 6px;
}
</style>
@endsection
