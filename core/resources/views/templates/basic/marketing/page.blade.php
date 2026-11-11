@extends($activeTemplate . 'layouts.marketing')

@section('content')
    <section class="pg-hero">
        <h1>{!! nl2br(e(str_replace([' — ', '—'], [', ', ','], $hero))) !!}</h1>
        <p class="lede">{{ str_replace([' — ', '—'], [', ', ','], $sub) }}</p>
        <div class="cta-row">
            <a class="btn" href="{{ $cta['href'] }}">{{ $cta['label'] }}</a>
            <a class="btn-ghost" href="{{ route('contact') }}">Contact</a>
        </div>
        @if (!empty($heroImage))
            <div class="hero-media">
                <img src="{{ $heroImage }}" alt="{{ $pageTitle }}" width="640" height="640">
            </div>
        @endif
    </section>

    <section class="sec">
        <div class="wrap">
            <div class="sec-head">
                <h2>Everything you need for {{ $pageTitle }}</h2>
                <p>These capabilities are designed to improve execution, reduce leakage, and help vendors scale across outlets.</p>
            </div>
            <div class="card-grid">
                @foreach ($features as $f)
                    <div class="m-card">
                        <h3>{{ str_replace([' — ', '—'], [', ', ','], $f['title']) }}</h3>
                        <p>{{ str_replace([' — ', '—'], [', ', ','], $f['desc']) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if (!empty($midImage))
        <section class="sec">
            <div class="wrap">
                <div class="sec-head">
                    <h2>Cleaner workflows. <span class="accent">Better margins.</span></h2>
                    <p>Reduce delays, remove confusion, and make performance measurable across staff, outlets, and services.</p>
                </div>
                <div class="hero-media" style="margin: 0 0 24px">
                    <img src="{{ $midImage }}" alt="{{ $pageTitle }} workflow" width="640" height="640">
                </div>
                <div class="card-grid">
                    @foreach (($outcomes ?? []) as $o)
                        <div class="m-card">
                            <h3>{{ str_replace([' — ', '—'], [', ', ','], $o['title']) }}</h3>
                            <p>{{ str_replace([' — ', '—'], [', ', ','], $o['desc']) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (!empty($benefits))
        <section class="sec">
            <div class="wrap">
                <div class="sec-head">
                    <h2>Business impact, not just software</h2>
                    <p>The platform is designed to improve revenue, reduce operational friction, and create consistent customer experiences.</p>
                </div>
                <div class="card-grid">
                    @foreach ($benefits as $b)
                        <div class="m-card">
                            <h3>{{ str_replace([' — ', '—'], [', ', ','], $b['title']) }}</h3>
                            <p>{{ str_replace([' — ', '—'], [', ', ','], $b['desc']) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="sec">
        <div class="wrap">
            <div class="sec-head">
                <h2>Vendors choose PixelGo for control and clarity</h2>
                <p>Teams move faster when workflows are clean and reporting is consistent across modules.</p>
            </div>
            <div class="card-grid">
                <div class="m-card">
                    <h3>Less chaos, more visibility</h3>
                    <p>We reduced manual steps across bookings and billing. The team works faster and the day closes cleanly. Hotel Owner, Multi-Outlet</p>
                </div>
                <div class="m-card">
                    <h3>Revenue leakage dropped</h3>
                    <p>Tracking services and inventory helped us understand where money was lost and fix it quickly. Restaurant and Bar Vendor</p>
                </div>
            </div>
        </div>
    </section>

    <section class="sec">
        <div class="wrap">
            <div class="sec-head center">
                <h2>See it in action with a free demo</h2>
                <p>Tell us your business model and number of outlets. We will recommend the best setup and rollout plan.</p>
            </div>
            <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
                <a class="btn" href="{{ $cta['href'] }}">{{ $cta['label'] }}</a>
                <a class="btn-ghost" href="{{ route('marketing.show', 'partner-program') }}">Partner Program</a>
            </div>
        </div>
    </section>
@endsection
