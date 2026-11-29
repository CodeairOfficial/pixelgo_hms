@extends('templates.basic.layouts.marketing')
@section('content')
<section class="subpage-hero">
    <div class="subpage-eyebrow">GLOBAL COMMAND CENTER &amp; SUPPORT</div>
    <h1 class="subpage-title">Architecting Your <span>Hospitality Infrastructure</span></h1>
    <p class="subpage-subtitle">Whether deploying a 300-key luxury resort, high-velocity 50-table restaurant POS, or migrating legacy PMS data, our enterprise architects are ready.</p>
</section>

<section class="subpage-card-section">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem;">
        <div>
            <div class="subpage-eyebrow">CONTACT CHANNELS</div>
            <h2 class="subpage-heading">Get In Touch With Us</h2>
            <p style="color: #475569; line-height: 1.7; margin-bottom: 2rem;">Our technical support engineers and implementation experts are available 24/7/365.</p>
            
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <div class="subpage-icon-box" style="margin-bottom: 0;"><i class="fa-solid fa-building"></i></div>
                    <div>
                        <h4 style="font-weight: 600; color: #0f172a; margin-bottom: 2px;">HQ &amp; Engineering Center</h4>
                        <p style="color: #64748b; font-size: 0.9rem;">CodeAir Software Solutions, Tech Park, India</p>
                    </div>
                </div>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <div class="subpage-icon-box" style="margin-bottom: 0;"><i class="fa-solid fa-headset"></i></div>
                    <div>
                        <h4 style="font-weight: 600; color: #0f172a; margin-bottom: 2px;">24/7 Priority Support Desk</h4>
                        <p style="color: #64748b; font-size: 0.9rem;">support@codeair.dev | +91 (800) PIXELGO</p>
                    </div>
                </div>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <div class="subpage-icon-box" style="margin-bottom: 0;"><i class="fa-solid fa-handshake"></i></div>
                    <div>
                        <h4 style="font-weight: 600; color: #0f172a; margin-bottom: 2px;">Enterprise Sales &amp; Demo</h4>
                        <p style="color: #64748b; font-size: 0.9rem;">sales@codeair.dev</p>
                    </div>
                </div>
            </div>
        </div>

        <div style="background: #f8f6f0; padding: 2.5rem; border-radius: 1.5rem; border: 1px solid rgba(0,0,0,0.06);">
            <h3 style="font-size: 1.35rem; font-weight: 600; color: #0f172a; margin-bottom: 1.25rem;">Send Us A Direct Message</h3>
            <form action="{{ route('contact.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                @csrf
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Your Name</label>
                    <input type="text" name="name" required style="width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid #cbd5e1; font-family: 'Onest', sans-serif;" placeholder="John Doe">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Work Email</label>
                    <input type="email" name="email" required style="width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid #cbd5e1; font-family: 'Onest', sans-serif;" placeholder="john@hotel.com">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Property Type</label>
                    <select name="subject" style="width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid #cbd5e1; font-family: 'Onest', sans-serif;">
                        <option>Boutique Hotel / Resort</option>
                        <option>Restaurant / Bar / POS</option>
                        <option>Banquet &amp; Events</option>
                        <option>Enterprise Multi-Property</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Message / Requirement</label>
                    <textarea name="message" rows="4" required style="width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid #cbd5e1; font-family: 'Onest', sans-serif;" placeholder="Tell us about your property keys, outlets, and current software..."></textarea>
                </div>
                <button type="submit" class="subpage-btn-primary" style="justify-content: center; cursor: pointer;">Submit Request &rarr;</button>
            </form>
        </div>
    </div>
</section>
@endsection
