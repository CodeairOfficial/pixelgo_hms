@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Astryx Hero Section -->
<section class="pg-hero">
    <div class="astryx-pill mb-3" style="margin-bottom: 18px;">
        <span class="pill-badge" style="background:#0284c7;color:#fff;font-size:11px;font-weight:700;padding:3px 8px;border-radius:999px;">HOSPITALITY SUPPORT DESK</span>
        <span class="pill-text" style="font-size:12.5px;font-weight:600;color:var(--ink-2);margin-left:6px;">Average Response SLA &lt; 14 Minutes &bull; 24/7 Hoteliers Support</span>
    </div>
    <h1>Speak to an Onboarding <span class="accent">Specialist</span></h1>
    <p class="lede">
        Questions about multi-property setup, custom hardware integration, or migrating from legacy PMS systems like IDS Next, ShawMan, or Petpooja? Our technical architects respond within 14 minutes.
    </p>
    <div class="cta-row">
        <a href="#contactForm" class="btn">Send an Inquiry &darr;</a>
        <a href="https://wa.me/919109995511" target="_blank" rel="noopener" class="btn btn-ghost" style="display:inline-flex;align-items:center;gap:6px;">
            <i class="lab la-whatsapp" style="color:#22c55e;font-size:18px;"></i> Quick WhatsApp Chat
        </a>
    </div>
</section>

<!-- Direct Support Channels (Astryx Cards) -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center" style="margin-bottom: 32px;">
            <span class="astryx-chip chip-primary mb-2" style="background:#e0f2fe;color:#0369a1;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;display:inline-block;">DIRECT ENGINEER ACCESS</span>
            <h2>Three Direct Channels to Help You Run Flawlessly</h2>
            <p>No tier-1 gatekeepers or circular bot scripts. Connect directly with people who understand room folios, KOT printers, and night audits.</p>
        </div>

        <div class="contact-channels-grid">
            <!-- Channel 1: WhatsApp Priority -->
            <div class="channel-card">
                <div class="channel-top">
                    <div class="channel-icon-box bg-green-subtle">
                        <i class="lab la-whatsapp text-green"></i>
                    </div>
                    <span class="channel-sla-pill pill-success"><i class="las la-bolt"></i> &lt; 4 Mins SLA</span>
                </div>
                <h3>WhatsApp Priority Desk</h3>
                <p>Fastest channel for live property issues &mdash; thermal printer disconnects, table map locks, or room folio sync.</p>
                <div class="channel-footer">
                    <a href="https://wa.me/919109995511" target="_blank" rel="noopener" class="channel-btn btn-whatsapp">
                        <i class="lab la-whatsapp"></i> +91 91099 95511
                    </a>
                </div>
            </div>

            <!-- Channel 2: Direct Email -->
            <div class="channel-card">
                <div class="channel-top">
                    <div class="channel-icon-box bg-blue-subtle">
                        <i class="las la-envelope-open-text text-blue"></i>
                    </div>
                    <span class="channel-sla-pill pill-primary"><i class="las la-clock"></i> &lt; 14 Mins SLA</span>
                </div>
                <h3>Engineering &amp; Architecture</h3>
                <p>Enterprise proposals, custom SAC 9963 GST tax rules, OTA channel manager credentials, and database migrations.</p>
                <div class="channel-footer">
                    <a href="mailto:hello@pixelgo.live" class="channel-btn btn-email">
                        <i class="las la-envelope"></i> hello@pixelgo.live
                    </a>
                </div>
            </div>

            <!-- Channel 3: Headquarters & Hardware Lab -->
            <div class="channel-card">
                <div class="channel-top">
                    <div class="channel-icon-box bg-purple-subtle">
                        <i class="las la-landmark text-purple"></i>
                    </div>
                    <span class="channel-sla-pill pill-purple"><i class="las la-shield-alt"></i> Hardware Certified</span>
                </div>
                <h3>Hardware &amp; R&amp;D Lab</h3>
                <p>Hardware testing lab for 58mm/80mm USB/LAN thermal printers, RFID keycard encoders, and biometric check-in tablets.</p>
                <div class="channel-footer">
                    <span class="channel-meta-loc">
                        <i class="las la-map-pin"></i> Bangalore &bull; Raipur &bull; Mumbai (India)
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Inquiry Form Section -->
<section class="sec" id="contactForm" style="background: #f8fafc; padding: 64px 0;">
    <div class="wrap">
        <div class="contact-form-shell">
            <div class="form-header">
                <span class="form-badge">ONBOARDING DISPATCH</span>
                <h2>Tell Us About Your Property</h2>
                <p>Fill out the details below and an onboarding engineer will prepare a tailored demonstration for your property.</p>
                <div class="form-trust-ribbon">
                    <span><i class="las la-lock text-success"></i> 256-Bit SSL</span>
                    <span><i class="las la-shield-alt text-primary"></i> DPDP Act 2023 Compliant</span>
                    <span><i class="las la-clock text-orange"></i> 14-Minute Guaranteed SLA</span>
                </div>
            </div>

            <form action="{{ route('contact') }}" method="POST" class="astryx-contact-form">
                @csrf
                <div class="form-row-2">
                    <div class="field">
                        <label for="contact-name">Full Name <span class="req">*</span></label>
                        <input id="contact-name" name="name" type="text" class="input @error('name') is-invalid @enderror" required placeholder="e.g. Vikram Sharma" value="{{ old('name') }}">
                        @error('name')<div class="field-err">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="contact-email">Email Address <span class="req">*</span></label>
                        <input id="contact-email" name="email" type="email" class="input @error('email') is-invalid @enderror" required placeholder="name@yourhotel.com" value="{{ old('email') }}">
                        @error('email')<div class="field-err">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="field">
                        <label for="contact-phone">Phone / WhatsApp Number <span class="req">*</span></label>
                        <input id="contact-phone" name="phone" type="tel" class="input @error('phone') is-invalid @enderror" required placeholder="+91 98765 43210" value="{{ old('phone') }}">
                        @error('phone')<div class="field-err">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="contact-subject">Property Type &amp; Requirements <span class="req">*</span></label>
                        <select id="contact-subject" name="subject" class="input @error('subject') is-invalid @enderror" required>
                            <option value="">Select Property Type...</option>
                            <option value="Hotel & Resort (PMS + POS)" @selected(old('subject') == 'Hotel & Resort (PMS + POS)')>Hotel &amp; Resort (PMS + POS + Channel Manager)</option>
                            <option value="Independent Restaurant / Bar / Cafe" @selected(old('subject') == 'Independent Restaurant / Bar / Cafe')>Independent Restaurant / Bar / Cafe (High-Speed POS &amp; KOT)</option>
                            <option value="Banquet Hall & Lawns" @selected(old('subject') == 'Banquet Hall & Lawns')>Banquet Hall &amp; Lawns (BEOs &amp; Milestone Bookings)</option>
                            <option value="Multi-Outlet Hotel & Dining Complex" @selected(old('subject') == 'Multi-Outlet Hotel & Dining Complex')>Multi-Outlet Hotel &amp; Dining Complex (Full 5-in-1 Suite)</option>
                            <option value="Migration from Legacy System" @selected(old('subject') == 'Migration from Legacy System')>Migration from Legacy System (IDS / ShawMan / Petpooja)</option>
                            <option value="Reseller / Agency Partnership" @selected(old('subject') == 'Reseller / Agency Partnership')>Reseller / Agency Partnership Inquiry</option>
                        </select>
                        @error('subject')<div class="field-err">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="field">
                    <label for="contact-message">Property Details &amp; Questions <span class="req">*</span></label>
                    <textarea id="contact-message" name="message" class="input @error('message') is-invalid @enderror" rows="4" required placeholder="Tell us room count, current software, pain points, or specific questions...">{{ old('message') }}</textarea>
                    @error('message')<div class="field-err">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-submit-inquiry">
                    <i class="las la-paper-plane"></i> Submit Inquiry &mdash; We'll Call You in Under 14 Mins
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Bottom CTA Band -->
<section class="sec" style="padding: 60px 0;">
    <div class="wrap text-center">
        <h2 style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin-bottom: 8px;">Prefer to Start Immediately?</h2>
        <p style="color: #64748b; font-size: 0.96rem; max-width: 600px; margin: 0 auto 20px;">
            Set up your live property workspace with 14 days full access, zero hardware lock-in, and instant cloud provisioning.
        </p>
        <div class="cta-row" style="display:flex; justify-content:center; gap:12px;">
            <a href="{{ route('vendor.request') }}" class="btn">Start 14-Day Free Trial</a>
            <a href="{{ route('marketing.page', 'mobile-app') }}" class="btn btn-ghost">View Staff &amp; Vendor App &rarr;</a>
        </div>
    </div>
</section>

<style>
/* Astryx Contact Channels Grid */
.contact-channels-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    width: 100%;
}
@media (max-width: 991px) {
    .contact-channels-grid {
        grid-template-columns: 1fr;
    }
}
.channel-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 28px 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}
.channel-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 28px -6px rgba(0,0,0,0.08);
    border-color: #cbd5e1;
}
.channel-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}
.channel-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
}
.bg-green-subtle { background: #f0fdf4; }
.text-green { color: #16a34a; }
.bg-blue-subtle { background: #eff6ff; }
.text-blue { color: #2563eb; }
.bg-purple-subtle { background: #faf5ff; }
.text-purple { color: #9333ea; }

.channel-sla-pill {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
    letter-spacing: 0.02em;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.pill-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
.pill-primary { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
.pill-purple { background: #faf5ff; color: #9333ea; border: 1px solid #f3e8ff; }

.channel-card h3 {
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 8px;
}
.channel-card p {
    font-size: 0.88rem;
    color: #475569;
    line-height: 1.55;
    margin: 0 0 20px;
    flex: 1;
}
.channel-footer {
    border-top: 1px solid #f1f5f9;
    padding-top: 16px;
}
.channel-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 10px 16px;
    border-radius: 8px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
}
.btn-whatsapp {
    background: #22c55e;
    color: #ffffff;
}
.btn-whatsapp:hover {
    background: #16a34a;
    color: #ffffff;
}
.btn-email {
    background: #0f172a;
    color: #ffffff;
}
.btn-email:hover {
    background: #1e293b;
    color: #ffffff;
}
.channel-meta-loc {
    font-size: 0.82rem;
    font-weight: 600;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Contact Form Shell */
.contact-form-shell {
    max-width: 760px;
    margin: 0 auto;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 44px 40px;
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
}
@media (max-width: 768px) {
    .contact-form-shell {
        padding: 24px 20px;
    }
}
.form-header {
    text-align: center;
    margin-bottom: 32px;
}
.form-badge {
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    color: #0284c7;
    background: #e0f2fe;
    padding: 3px 10px;
    border-radius: 4px;
    display: inline-block;
    margin-bottom: 8px;
}
.form-header h2 {
    font-size: 1.75rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 6px;
}
.form-header p {
    font-size: 0.92rem;
    color: #64748b;
    margin: 0 0 16px;
}
.form-trust-ribbon {
    display: flex;
    justify-content: center;
    gap: 18px;
    flex-wrap: wrap;
    font-size: 0.78rem;
    color: #64748b;
    font-weight: 600;
}
.form-trust-ribbon span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
@media (max-width: 640px) {
    .form-row-2 {
        grid-template-columns: 1fr;
    }
}
.field {
    margin-bottom: 18px;
    display: flex;
    flex-direction: column;
}
.field label {
    font-size: 0.84rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 6px;
}
.field .req {
    color: #ef4444;
}
.field .input {
    width: 100%;
    padding: 11px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 0.92rem;
    color: #0f172a;
    background: #ffffff;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
    box-sizing: border-box;
}
.field .input:focus {
    outline: none;
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2,132,199,0.15);
}
.field-err {
    color: #ef4444;
    font-size: 0.78rem;
    margin-top: 4px;
    font-weight: 600;
}
.btn-submit-inquiry {
    width: 100%;
    padding: 14px 24px;
    font-size: 0.96rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #0f172a;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.15s ease;
    margin-top: 8px;
}
.btn-submit-inquiry:hover {
    background: #1e293b;
}
</style>
@endsection
