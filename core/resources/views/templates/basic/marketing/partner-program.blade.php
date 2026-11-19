@extends($activeTemplate . 'layouts.marketing')
@section('content')

<style>
.partner-hero-section {
    padding: 72px 24px 48px;
    text-align: center;
    max-width: 1080px;
    margin: 0 auto;
}
.partner-hero-section h1 {
    font-size: 3rem;
    line-height: 1.15;
    font-weight: 800;
    color: var(--steel-950);
    letter-spacing: -0.03em;
    margin: 16px 0 20px;
}
@media (max-width: 768px) {
    .partner-hero-section h1 { font-size: 2.1rem; }
}
.partner-hero-section .lede {
    font-size: 1.1rem;
    line-height: 1.6;
    color: var(--ink-2);
    margin: 0 auto 32px;
    max-width: 680px;
}

/* Commission Tier Grid */
.partner-tier-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 36px;
}
@media (max-width: 900px) {
    .partner-tier-grid { grid-template-columns: 1fr; }
}
.partner-tier-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 30px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.03);
    text-align: left;
    position: relative;
    transition: all 0.2s ease;
}
.partner-tier-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 32px -8px rgba(15, 23, 42, 0.1);
    border-color: var(--line-dark);
}
.partner-tier-card.featured-tier {
    border: 2px solid #ff8204;
    box-shadow: 0 12px 30px -6px rgba(255, 130, 4, 0.18);
}
.tier-tag {
    font-family: var(--font-m);
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    color: var(--orange);
    letter-spacing: 0.05em;
    display: block;
    margin-bottom: 6px;
}
.tier-earning {
    font-family: var(--font-d);
    font-size: 2.2rem;
    font-weight: 800;
    color: var(--steel-950);
    line-height: 1.1;
    margin: 8px 0;
}
.tier-earning small {
    font-size: 12px;
    font-weight: 500;
    color: var(--muted);
}
.tier-features {
    list-style: none;
    padding: 0;
    margin: 20px 0;
    font-size: 13px;
    color: var(--ink-2);
}
.tier-features li {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
}
.tier-features li i {
    color: #16a34a;
    font-size: 16px;
    flex: none;
}
</style>

<!-- Hero Section -->
<section style="background:var(--bg-soft);border-bottom:1px solid var(--line);">
    <div class="partner-hero-section">
        <div class="astryx-pill" style="margin-bottom:14px;background:#fff;border:1px solid var(--line);border-radius:999px;padding:4px 12px;display:inline-flex;align-items:center;gap:8px;">
            <span style="background:#ff8204;color:#fff;font-size:10px;font-weight:800;padding:2px 7px;border-radius:999px;">RESELLER &amp; CHANNEL PROGRAM</span>
            <span style="font-size:12px;font-weight:600;color:var(--ink-2);">Recurring Monthly Revenue &bull; Dedicated Partner Desk</span>
        </div>
        <h1>Help Local Hoteliers Modernize. <span class="accent">Earn Recurring Income.</span></h1>
        <p class="lede">Join hundreds of hospitality consultants, IT vendors, and marketing agencies across India who earn recurring monthly commissions by bringing hotels, restaurants, and banquet lawns onto PixelGo.</p>
        
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a class="btn" href="/reseller/register">Register as an Official Partner</a>
            <a class="btn btn-ghost" href="{{ route('contact') }}">Schedule Partner Briefing &rarr;</a>
        </div>
    </div>
</section>

<!-- Partner Commission Tiers -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-pill" style="margin-bottom:12px;background:#fff3e0;color:#c2410c;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;display:inline-block;">TRANSPARENT PAYOUTS</span>
            <h2>Predictable Recurring Revenue On Every Active Property</h2>
            <p>You don't just earn a one-time referral fee—you earn recurring revenue every single month as your client properties continue operating on PixelGo.</p>
        </div>

        <div class="partner-tier-grid">
            
            <div class="partner-tier-card">
                <span class="tier-tag">Affiliate Partner</span>
                <h3>Referral Starter</h3>
                <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">Ideal for independent hospitality consultants and freelance POS technicians.</p>
                
                <div class="tier-earning">₹ 15,000+ <small>/ month</small></div>
                
                <ul class="tier-features">
                    <li><i class="las la-check-circle"></i> 15% recurring monthly commission</li>
                    <li><i class="las la-check-circle"></i> Dedicated referral tracking links</li>
                    <li><i class="las la-check-circle"></i> Monthly direct UPI &amp; bank payouts</li>
                    <li><i class="las la-check-circle"></i> Client demo collateral &amp; pitch decks</li>
                </ul>

                <a class="btn btn-ghost" style="width:100%;text-align:center;justify-content:center;" href="/reseller/register">Apply as Affiliate</a>
            </div>

            <div class="partner-tier-card featured-tier">
                <span class="tier-tag" style="color:#ea580c;">Most Popular</span>
                <h3>Certified Agency</h3>
                <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">For regional IT providers, POS hardware vendors, and hotel management agencies.</p>
                
                <div class="tier-earning">₹ 45,000+ <small>/ month</small></div>
                
                <ul class="tier-features">
                    <li><i class="las la-check-circle"></i> 25% recurring monthly commission</li>
                    <li><i class="las la-check-circle"></i> Co-branded client onboarding portal</li>
                    <li><i class="las la-check-circle"></i> On-ground field technician assistance</li>
                    <li><i class="las la-check-circle"></i> Priority WhatsApp support channel</li>
                </ul>

                <a class="btn" style="width:100%;text-align:center;justify-content:center;" href="/reseller/register">Join as Certified Agency</a>
            </div>

            <div class="partner-tier-card">
                <span class="tier-tag">Enterprise</span>
                <h3>Master Distributor</h3>
                <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">For multi-city franchise operators and regional hotel association partners.</p>
                
                <div class="tier-earning">₹ 1,50,000+ <small>/ month</small></div>
                
                <ul class="tier-features">
                    <li><i class="las la-check-circle"></i> 35% custom commission structure</li>
                    <li><i class="las la-check-circle"></i> Dedicated account director</li>
                    <li><i class="las la-check-circle"></i> Direct API integration support</li>
                    <li><i class="las la-check-circle"></i> Quarterly growth milestone bonuses</li>
                </ul>

                <a class="btn btn-ghost" style="width:100%;text-align:center;justify-content:center;" href="{{ route('contact') }}">Talk to Partner Director</a>
            </div>

        </div>
    </div>
</section>

@endsection
