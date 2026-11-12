@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">🇮🇳 INDIA DPDP ACT 2023 COMPLIANCE</div>
    <h1 class="subpage-title">My Data &amp; Privacy <span>Transparency Portal</span></h1>
    <p class="subpage-subtitle">Government of India DPDP Act 2023 rules mandate full transparency on what personal data is captured, why it is processed, and how you can exercise your Data Principal Rights.</p>
    
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 1.5rem;">
        <a href="{{ route('dpdp.export') }}" class="subpage-btn-primary"><span>📥</span> Export My Data (JSON) &rarr;</a>
        <button type="button" onclick="openErasureModal()" class="subpage-btn-secondary" style="border-color: rgba(239,68,68,0.4); color: #ef4444; background: rgba(239,68,68,0.1);"><span>🗑️</span> Request Data Erasure</button>
    </div>
</section>

<!-- 2) TRANSPARENCY CARDS GRID -->
<section class="subpage-card-section">
    <div class="subpage-grid">
        <!-- Card 1: Identity -->
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-user-shield"></i></div>
                <h3 class="subpage-card-title">Identity &amp; Contact Data Captured</h3>
                <ul style="list-style: none; padding: 0; margin: 1rem 0 0 0; font-size: 0.95rem; color: #475569; display: grid; gap: 0.5rem;">
                    <li><strong>Full Name:</strong> {{ $capturedData['identity']['name'] }}</li>
                    <li><strong>Email:</strong> {{ $capturedData['identity']['email'] }}</li>
                    <li><strong>Mobile:</strong> {{ $capturedData['identity']['mobile'] }}</li>
                    <li><strong>Security:</strong> Encrypted AES-256 Storage in India</li>
                </ul>
            </div>
        </div>

        <!-- Card 2: Security & Device Context -->
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                <h3 class="subpage-card-title">Security &amp; Device Context</h3>
                <ul style="list-style: none; padding: 0; margin: 1rem 0 0 0; font-size: 0.95rem; color: #475569; display: grid; gap: 0.5rem;">
                    <li><strong>Current IP:</strong> {{ $capturedData['device_security']['ip_address'] }}</li>
                    <li><strong>User-Agent:</strong> {{ $capturedData['device_security']['user_agent'] }}</li>
                    <li><strong>Jurisdiction:</strong> {{ $capturedData['device_security']['location_context'] }}</li>
                    <li><strong>Data Sale:</strong> <span style="color: #22c55e; font-weight: 700;">Zero Third-Party Selling</span></li>
                </ul>
            </div>
        </div>

        <!-- Card 3: Specified Processing Purposes -->
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-bullseye"></i></div>
                <h3 class="subpage-card-title">Specified Processing Purposes</h3>
                <ul style="list-style: none; padding: 0; margin: 1rem 0 0 0; font-size: 0.9rem; color: #475569; display: grid; gap: 0.5rem;">
                    @foreach($capturedData['purposes'] as $purpose)
                        <li style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #22c55e; font-weight: 700;">✓</span> {{ $purpose }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <!-- Card 4: Your Records Held (Group 10, W69) — real records,
             not a hardcoded list. Shows counts + a recent sample. -->
        @if(!empty($capturedData['records']))
            <div class="subpage-feature-card">
                <div>
                    <div class="subpage-icon-box"><i class="fa-solid fa-database"></i></div>
                    <h3 class="subpage-card-title">Your Records Held With Us</h3>
                    <ul style="list-style: none; padding: 0; margin: 1rem 0 0 0; font-size: 0.9rem; color: #475569; display: grid; gap: 0.5rem;">
                        <li><strong>Bookings:</strong> {{ $capturedData['records']['bookings_count'] }}</li>
                        <li><strong>Restaurant orders:</strong> {{ $capturedData['records']['restaurant_orders_count'] }}</li>
                        <li><strong>Payments:</strong> {{ $capturedData['records']['payments_count'] }}</li>
                        @if(!empty($capturedData['records']['kyc']))
                            <li><strong>KYC:</strong> {{ $capturedData['records']['kyc']['id_proof_type'] ?? 'Not submitted' }} — {{ ucfirst($capturedData['records']['kyc']['verification_status'] ?? 'pending') }}</li>
                        @endif
                        @foreach($capturedData['records']['bookings'] as $b)
                            <li>Booking {{ $b->booking_number }} — {{ $b->check_in }} to {{ $b->check_out }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- 3) DPDP RIGHTS ACTION CARD -->
<section class="subpage-card-section dark-mode">
    <div style="text-align: center; margin-bottom: 2rem;">
        <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">DATA PRINCIPAL RIGHTS PORTAL</div>
        <h2 class="subpage-heading" style="color: #ffffff;">Exercise Your Legal Data Rights Under DPDP 2023</h2>
        <p class="subpage-subtitle">You hold full rights to export your audit data, request data erasure, or contact our Data Protection Officer.</p>
    </div>

    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('dpdp.export') }}" class="subpage-btn-primary"><span>📥</span> Export My Data (JSON)</a>
        <button type="button" onclick="openErasureModal()" class="subpage-btn-primary" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); color: #ffffff;"><span>🗑️</span> Right To Erasure</button>
        <a href="mailto:dpo@pixelgo.live" class="subpage-btn-secondary" style="border-color: rgba(255,255,255,0.2); color: #ffffff;"><span>✉️</span> Contact DPO (dpo@pixelgo.live)</a>
    </div>
</section>

<!-- 4) UNIVERSAL TESTIMONIALS SECTION -->
<section class="testimonials-section" id="testimonials">
    <div>
        <div class="eyebrow tone-dark">What players say</div>
        <h2 class="testimonials-title" id="testimonialsTitle">Loved by Hospitality<br>Leaders Across India</h2>
    </div>

    <ul class="testimonials-grid">
        <li class="reveal-inview">
            <figure class="testimonial-card js-hover-lift">
                <span class="testimonial-quote-icon">"</span>
                <blockquote class="testimonial-text">We switched from eZee six months ago. The difference is night and day, our restaurant revenue is now fully captured on every room bill. We recovered ₹40,000 in the first month alone.</blockquote>
                <figcaption class="testimonial-author">
                    <div class="author-name">Hans Ojha</div>
                    <div class="author-role">Owner, HRG Hospitality Group, Raipur</div>
                </figcaption>
            </figure>
        </li>
        <li class="reveal-inview" style="transition-delay: 120ms;">
            <figure class="testimonial-card js-hover-lift">
                <span class="testimonial-quote-icon">"</span>
                <blockquote class="testimonial-text">We run a hotel, a restaurant, and a banquet hall. Before PixelGo we had three different systems. Now everything is one screen. Banquet invoices, food orders, room bills, all in one place.</blockquote>
                <figcaption class="testimonial-author">
                    <div class="author-name">Rajesh Sharma</div>
                    <div class="author-role">GM, The Grand Residency, Nagpur</div>
                </figcaption>
            </figure>
        </li>
        <li class="reveal-inview" style="transition-delay: 240ms;">
            <figure class="testimonial-card js-hover-lift">
                <span class="testimonial-quote-icon">"</span>
                <blockquote class="testimonial-text">The hourly booking feature alone pays for the subscription. We get transit guests and couples that we were turning away before. The grace buffer is something no other HMS in India offers natively.</blockquote>
                <figcaption class="testimonial-author">
                    <div class="author-name">Pankaj Kumar</div>
                    <div class="author-role">Owner, Shiv Palace Hotels, Indore</div>
                </figcaption>
            </figure>
        </li>
    </ul>
</section>

<!-- 5) FINAL CTA BANNER -->
<section class="subpage-card-section dark-mode" style="text-align: center;">
    <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">DATA SOVEREIGNTY</div>
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Ready to Scale Your Property With PixelGo HMS?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Experience 100% DPDP-compliant enterprise hospitality operations today.</p>
    <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>

<script>
    function openErasureModal() {
        var email = prompt("Enter your email address to confirm DPDP Right to Erasure request:");
        if (!email) return;

        fetch("{{ route('dpdp.erasure.request') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ email: email, reason: "User requested DPDP Act 2023 Data Erasure" })
        }).then(res => res.json())
        .then(data => {
            alert(data.message);
        });
    }
</script>
@endsection
