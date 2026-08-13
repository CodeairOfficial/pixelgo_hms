@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION WITH HERO IMAGE -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO COMMAND CENTER</div>
    <h1 class="subpage-title">Contact Our <span>Engineering Team</span></h1>
    <p class="subpage-subtitle">Have questions about multi-property setup, custom hardware integration, or migrating from legacy PMS systems? Our dedicated architects respond within 14 minutes.</p>
    
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 2.5rem;">
        <a href="#contactForm" class="subpage-btn-primary">Send Direct Message &darr;</a>
        <a href="{{ route('vendor.request') }}" class="subpage-btn-secondary">Start Free Trial</a>
    </div>

    <div style="max-width: 1000px; margin: 0 auto; border-radius: 1.5rem; overflow: hidden; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_6_1786214642056.png') }}" alt="PixelGo Command Center & Support Engineering" style="width: 100%; height: auto; display: block; object-fit: cover;">
    </div>
</section>

<!-- 2) CONTACT CHANNELS & FORM SECTION -->
<section class="subpage-card-section" id="contactForm">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; align-items: start;">
        
        <!-- Contact Channels Info -->
        <div>
            <div class="subpage-eyebrow">DIRECT REACH</div>
            <h2 class="subpage-heading">Connect With PixelGo Hospitality Specialists</h2>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 2rem; font-size: 1.05rem;">
                Whether you operate a 15-room boutique hotel or a multi-location resort group, our team provides 24/7 technical onboarding and hardware integration support.
            </p>

            <div style="display: grid; gap: 1.5rem;">
                <div style="display: flex; gap: 1.25rem; align-items: center; background: #ffffff; padding: 1.25rem; border-radius: 1.25rem; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(76,111,255,0.1); color: #4C6FFF; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <div style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 700;">Direct Email</div>
                        <a href="mailto:hello@pixelgo.live" style="font-size: 1.1rem; color: #080c19; font-weight: 700; text-decoration: none;">hello@pixelgo.live</a>
                    </div>
                </div>

                <div style="display: flex; gap: 1.25rem; align-items: center; background: #ffffff; padding: 1.25rem; border-radius: 1.25rem; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(34,197,94,0.1); color: #22c55e; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"><i class="fa-brands fa-whatsapp"></i></div>
                    <div>
                        <div style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 700;">WhatsApp Support Desk</div>
                        <a href="https://wa.me/919109995511" target="_blank" style="font-size: 1.1rem; color: #080c19; font-weight: 700; text-decoration: none;">+91 91099 95511</a>
                    </div>
                </div>

                <div style="display: flex; gap: 1.25rem; align-items: center; background: #ffffff; padding: 1.25rem; border-radius: 1.25rem; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(245,158,11,0.1); color: #f59e0b; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <div style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 700;">Headquarters</div>
                        <div style="font-size: 1rem; color: #080c19; font-weight: 600;">PixelGo HQ, Tech Park, India</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form Box -->
        <div style="background: #ffffff; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 15px 40px rgba(0,0,0,0.04);">
            <h3 style="font-size: 1.5rem; font-weight: 800; color: #080c19; margin-bottom: 0.5rem;">Send Us A Message</h3>
            <p style="color: #64748b; margin-bottom: 2rem; font-size: 0.95rem;">Fill out your property details and our onboarding engineer will contact you.</p>

            <form action="{{ route('contact') }}" method="POST" style="display: grid; gap: 1.25rem;">
                @csrf
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Full Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Rajesh Sharma" style="width: 100%; padding: 0.85rem 1rem; border-radius: 0.75rem; border: 1px solid #cbd5e1; background: #f8fafc; font-family: inherit; font-size: 0.95rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Email Address *</label>
                    <input type="email" name="email" required placeholder="rajesh@yourhotel.com" style="width: 100%; padding: 0.85rem 1rem; border-radius: 0.75rem; border: 1px solid #cbd5e1; background: #f8fafc; font-family: inherit; font-size: 0.95rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Phone / WhatsApp Number</label>
                    <input type="text" name="phone" placeholder="+91 98765 43210" style="width: 100%; padding: 0.85rem 1rem; border-radius: 0.75rem; border: 1px solid #cbd5e1; background: #f8fafc; font-family: inherit; font-size: 0.95rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Property Type &amp; Subject *</label>
                    <input type="text" name="subject" required placeholder="e.g. 40-Room Hotel Demo Request" style="width: 100%; padding: 0.85rem 1rem; border-radius: 0.75rem; border: 1px solid #cbd5e1; background: #f8fafc; font-family: inherit; font-size: 0.95rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">Your Message / Requirements *</label>
                    <textarea name="message" rows="4" required placeholder="Tell us about your property, current software, and questions..." style="width: 100%; padding: 0.85rem 1rem; border-radius: 0.75rem; border: 1px solid #cbd5e1; background: #f8fafc; font-family: inherit; font-size: 0.95rem; resize: vertical;"></textarea>
                </div>

                <button type="submit" class="subpage-btn-primary" style="width: 100%; justify-content: center; margin-top: 0.5rem;">Send Inquiry Now &rarr;</button>
            </form>
        </div>
    </div>
</section>

<!-- 3) UNIVERSAL TESTIMONIALS SECTION -->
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

<!-- 4) FINAL CTA BANNER -->
<section class="subpage-card-section dark-mode" style="text-align: center;">
    <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">CONNECT WITH US</div>
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Ready to Scale Your Property Management?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Setup your PixelGo HMS workspace today with zero upfront hardware costs.</p>
    <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>
@endsection
