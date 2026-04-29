@extends($activeTemplate . 'layouts.marketing')

@section('content')
    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-grid">
                <div>
                    <div class="s-label">{{ $eyebrow }}</div>
                    <h1 class="hero-title">{!! nl2br(e($hero)) !!}</h1>
                    <p class="s-desc">{{ $sub }}</p>
                    <div class="cta-row">
                        <a class="btn-gold" href="{{ $cta['href'] }}">{{ $cta['label'] }}</a>
                        <a class="btn-outline" href="{{ route('contact') }}">Contact</a>
                    </div>
                </div>
                @if (!empty($heroImage))
                    <div class="hero-media">
                        <img src="{{ $heroImage }}" alt="{{ $pageTitle }}">
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="section-wrap">
        <div class="s-label">Features</div>
        <h2 class="s-title">Everything you need for <em>{{ $pageTitle }}</em></h2>
        <p class="s-desc">These capabilities are designed to improve execution, reduce leakage, and help vendors scale across outlets.</p>

        <div class="feature-grid">
            @foreach ($features as $f)
                <div class="feature-card">
                    <div class="feature-top">
                        <div class="feature-pill">Feature</div>
                        <div style="color:var(--text-3); font-size:0.78rem;">→</div>
                    </div>
                    <div class="feature-title">{{ $f['title'] }}</div>
                    <div class="feature-desc">{{ $f['desc'] }}</div>
                    <div class="feature-more">
                        <div style="display:grid; gap:8px;">
                            <div>Designed to reduce manual steps and improve team execution.</div>
                            <div>Improves visibility and accountability through structured workflows.</div>
                            <div>Supports scalable growth across outlets with consistent operations.</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @if (!empty($midImage))
        <section class="section-wrap" style="padding-top:0;">
            <div class="s-label">How It Helps</div>
            <h2 class="s-title">Cleaner workflows. <em>Better margins.</em></h2>
            <p class="s-desc">Reduce delays, remove confusion, and make performance measurable across staff, outlets, and services.</p>
            <div class="media-split" style="margin-top:34px;">
                <div class="media-card">
                    <img src="{{ $midImage }}" alt="{{ $pageTitle }} workflow">
                </div>
                <div>
                    <div class="mini-grid">
                        @foreach (($outcomes ?? []) as $o)
                            <div class="card">
                                <div class="card-title">{{ $o['title'] }}</div>
                                <div class="card-desc">{{ $o['desc'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if (!empty($benefits))
        <section class="section-wrap" style="padding-top:0;">
            <div class="s-label">Benefits</div>
            <h2 class="s-title">Business impact, <em>not just software</em></h2>
            <p class="s-desc">The platform is designed to improve revenue, reduce operational friction, and create consistent customer experiences.</p>

            <div class="grid-2">
                @foreach ($benefits as $b)
                    <div class="card">
                        <div class="card-title">{{ $b['title'] }}</div>
                        <div class="card-desc">{{ $b['desc'] }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section-wrap" style="padding-top:0;">
        <div class="s-label">Reviews</div>
        <h2 class="s-title">Vendors choose PixelGo for <em>control</em> and <em>clarity</em></h2>
        <p class="s-desc">Teams move faster when workflows are clean and reporting is consistent across modules.</p>

        <div class="grid-2">
            <div class="card">
                <div class="card-title">“Less chaos, more visibility”</div>
                <div class="card-desc">We reduced manual steps across bookings and billing. The team works faster and the day closes cleanly.</div>
                <div class="card-desc" style="margin-top:12px; color:var(--text-3);">Hotel Owner · Multi‑Outlet</div>
            </div>
            <div class="card">
                <div class="card-title">“Revenue leakage dropped”</div>
                <div class="card-desc">Tracking services and inventory helped us understand where money was lost and fix it quickly.</div>
                <div class="card-desc" style="margin-top:12px; color:var(--text-3);">Restaurant + Bar Vendor</div>
            </div>
        </div>
    </section>

    <section class="section-wrap" style="padding-top:0;">
        <div class="s-label">Next Step</div>
        <h2 class="s-title">See it in action with a <em>free demo</em></h2>
        <p class="s-desc">Tell us your business model and number of outlets. We’ll recommend the best setup and rollout plan.</p>
        <div class="cta-row">
            <a class="btn-gold" href="{{ $cta['href'] }}">{{ $cta['label'] }}</a>
            <a class="btn-outline" href="{{ route('marketing.show', 'partner-program') }}">Partner Program</a>
        </div>
    </section>
@endsection
