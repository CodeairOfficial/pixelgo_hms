@extends($activeTemplate . 'layouts.marketing')

@section('content')
    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="s-label">Onboarding</div>
            <h1 class="hero-title"><em>Congratulations</em> — request submitted</h1>
            <p class="s-desc">Your registration process has been completed. Please wait for admin response.</p>
            <div class="cta-row">
                <a class="btn-gold" href="{{ route('home') }}">Back to Home</a>
                <a class="btn-outline" href="{{ route('ticket.open') }}">Open Support Ticket</a>
            </div>
        </div>
    </section>

    <section class="section-wrap" style="padding-top:0;">
        <div class="grid-2">
            <div class="card">
                <div class="card-title">Next Steps</div>
                <div class="card-desc">Our team reviews your request and enables the right modules for your business models.</div>
            </div>
            <div class="card">
                <div class="card-title">Need Help?</div>
                <div class="card-desc">If you have questions about onboarding or modules, open a ticket and we’ll guide you.</div>
            </div>
        </div>
    </section>
@endsection

