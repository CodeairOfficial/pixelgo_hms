@php
    $contactUs = getContent('contact_us.content', true);
@endphp

@extends($activeTemplate . 'layouts.marketing')

@section('content')
    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="s-label">Contact</div>
            <h1 class="hero-title">Let’s talk about your <em>outlets</em> and setup.</h1>
            <p class="s-desc">We’ll help you choose modules, rollout sequence, and best practices for smooth day-to-day operations.</p>
            <div class="cta-row">
                <a class="btn-gold" href="{{ route('vendor.request') }}">Register Your Business</a>
                <a class="btn-outline" href="{{ route('ticket.open') }}">Open Support Ticket</a>
            </div>
        </div>
    </section>

    <section class="section-wrap">
        <div class="grid-2" style="align-items:start;">
            <div class="card">
                <div class="card-title">Contact Details</div>
                <div class="card-desc" style="margin-top:14px;">
                    <div style="display:grid; gap:12px;">
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Address</div>
                            <div style="margin-top:6px; color:var(--text-2); line-height:1.7;">{{ __(@$contactUs->data_values->address) }}</div>
                        </div>
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Phone</div>
                            <div style="margin-top:6px;"><a href="tel:{{ @$contactUs->data_values->phone }}" style="color:var(--gold); text-decoration:none;">{{ @$contactUs->data_values->phone }}</a></div>
                        </div>
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Email</div>
                            <div style="margin-top:6px;"><a href="mailto:{{ @$contactUs->data_values->email }}" style="color:var(--gold); text-decoration:none;">{{ @$contactUs->data_values->email }}</a></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-title">{{ __(@$contactUs->data_values->form_title) ?: 'Send a Message' }}</div>
                <div class="card-desc">{{ __(@$contactUs->data_values->form_subtitle) ?: 'Tell us about your business model and number of outlets.' }}</div>

                <form method="post" action="{{ route('contact') }}" class="verify-gcaptcha disableSubmission" style="margin-top:18px;">
                    @csrf

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Full Name</div>
                            <input name="name" type="text" required
                                   style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                        </div>
                        <div>
                            <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Email</div>
                            <input name="email" type="email" required
                                   style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                        </div>
                    </div>

                    <div style="margin-top:12px;">
                        <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Subject</div>
                        <input name="subject" type="text" required
                               style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none;">
                    </div>

                    <div style="margin-top:12px;">
                        <div style="color:var(--text-3); font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase;">Message</div>
                        <textarea name="message" required rows="6"
                                  style="margin-top:8px; width:100%; padding:12px 12px; background:var(--bg3); border:1px solid var(--border); color:var(--text); border-radius:12px; outline:none; resize:vertical;"></textarea>
                    </div>

                    <div style="margin-top:12px;">
                        <x-captcha />
                    </div>

                    <div class="cta-row" style="margin-top:14px;">
                        <button type="submit" class="btn-gold" style="border:none; cursor:none;">Send Message</button>
                        <a class="btn-outline" href="{{ route('vendor.request') }}">Start Onboarding</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
