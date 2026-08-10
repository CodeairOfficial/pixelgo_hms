@extends($activeTemplate . 'layouts.marketing')

@section('content')
    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="s-label">Support</div>
            <h1 class="hero-title">Support that keeps your <em>operations running</em>.</h1>
            <p class="s-desc">Raise tickets, track replies, and get guidance on setup, workflows, inventory, bookings, and staff roles.</p>
            <div class="cta-row">
                <a class="btn-gold" href="{{ route('support.dispatch', 'open') }}">Create a Ticket</a>
                <a class="btn-outline" href="{{ route('contact') }}">Contact Us</a>
            </div>
        </div>
    </section>

    <section class="section-wrap">
        <div class="s-label">How It Works</div>
        <h2 class="s-title">Get help in <em>3</em> steps</h2>
        <p class="s-desc">We keep it simple: submit, track, resolve.</p>

        <div class="grid-2">
            <div class="card">
                <div class="card-title">1. Create Ticket</div>
                <div class="card-desc">Describe the issue or request. Add screenshots where needed. Choose a clear subject so the team routes it correctly.</div>
            </div>
            <div class="card">
                <div class="card-title">2. Track Replies</div>
                <div class="card-desc">All communication stays inside the ticket thread so nothing is lost and your team can follow the resolution timeline.</div>
            </div>
            <div class="card">
                <div class="card-title">3. Apply Fix</div>
                <div class="card-desc">We confirm resolution and share best practices to avoid repeat issues across outlets and staff shifts.</div>
            </div>
            <div class="card">
                <div class="card-title">Common Topics</div>
                <div class="card-desc">Bookings · Payments · POS/KOT · Inventory · Staff/HRM · Housekeeping · Maintenance · Website/SEO · Reports.</div>
            </div>
        </div>
    </section>

    <section class="section-wrap" style="padding-top:0;">
        <div class="s-label">Quick Links</div>
        <h2 class="s-title">Jump to what you need</h2>
        <p class="s-desc">Fast access to the most-used flows.</p>

        <div class="grid-2">
            <div class="card">
                <div class="card-title">Support Tickets</div>
                <div class="card-desc">Open new tickets or review your history.</div>
                <div class="cta-row">
                    <a class="btn-outline" href="{{ route('support.dispatch', 'index') }}">View Tickets</a>
                    <a class="btn-gold" href="{{ route('support.dispatch', 'open') }}" style="border:none;">Open Ticket</a>
                </div>
            </div>
            <div class="card">
                <div class="card-title">Sales & Onboarding</div>
                <div class="card-desc">Need help choosing modules or planning rollout?</div>
                <div class="cta-row">
                    <a class="btn-outline" href="{{ route('contact') }}">Contact</a>
                    <a class="btn-gold" href="{{ route('vendor.request') }}" style="border:none;">Register</a>
                </div>
            </div>
        </div>
    </section>
@endsection
