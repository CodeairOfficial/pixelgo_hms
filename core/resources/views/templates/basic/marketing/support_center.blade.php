@extends($activeTemplate . 'layouts.marketing')

@section('content')
<section class="pg-hero">
    <h1>Support that keeps your <span class="accent">operations running</span>.</h1>
    <p class="lede">Raise tickets, track replies, and get guidance on setup, workflows, inventory, bookings, and staff roles.</p>
    <div class="cta-row">
        <a class="btn" href="{{ route('support.dispatch', 'open') }}">Create a Ticket</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Contact Us</a>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Get help in 3 steps</h2>
        <p>We keep it simple: submit, track, resolve.</p>
        </div>
        <ol class="m-steps">
<li><div><strong>Create Ticket</strong><p style="color:var(--muted);margin:4px 0 0">Describe the issue or request. Add screenshots where needed. Choose a clear subject so the team routes it correctly.</p></div></li>
<li><div><strong>Track Replies</strong><p style="color:var(--muted);margin:4px 0 0">All communication stays inside the ticket thread so nothing is lost and your team can follow the resolution timeline.</p></div></li>
<li><div><strong>Apply Fix</strong><p style="color:var(--muted);margin:4px 0 0">We confirm resolution and share best practices to avoid repeat issues across outlets and staff shifts.</p></div></li>
        </ol>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">T</div>
                <h3>Common Topics</h3>
                <p>Bookings, Payments, POS/KOT, Inventory, Staff/HRM, Housekeeping, Maintenance, Website/SEO, Reports.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Jump to what you need</h2>
        <p>Fast access to the most-used flows.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">S</div>
                <h3>Support Tickets</h3>
                <p>Open new tickets or review your history.</p>
                <p style="margin-top:16px"><a class="btn btn-ghost btn-sm" href="{{ route('support.dispatch', 'index') }}">View Tickets</a> <a class="btn btn-sm" href="{{ route('support.dispatch', 'open') }}">Open Ticket</a></p>
            </div>
            <div class="m-card">
                <div class="mk">O</div>
                <h3>Sales and Onboarding</h3>
                <p>Need help choosing modules or planning rollout?</p>
                <p style="margin-top:16px"><a class="btn btn-ghost btn-sm" href="{{ route('contact') }}">Contact</a> <a class="btn btn-sm" href="{{ route('vendor.request') }}">Register</a></p>
            </div>
        </div>
    </div>
</section>

@endsection
