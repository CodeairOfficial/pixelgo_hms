@extends($activeTemplate . 'layouts.marketing')

@section('content')
    <section class="pg-hero">
        <h1>Request <span class="accent">submitted</span></h1>
        <p class="lede">Your registration process has been completed. Please wait for admin response.</p>
        <div class="cta-row">
            <a class="btn" href="{{ route('home') }}">Back to home</a>
            <a class="btn btn-ghost" href="{{ route('ticket.open') }}">Open support ticket</a>
        </div>
    </section>

    <section class="sec">
        <div class="wrap">
            <div class="empty">
                <h2>What happens next</h2>
                <p>Our team reviews your request and enables the right modules for your business models. If you have questions about onboarding or modules, open a ticket and we will guide you.</p>
            </div>
        </div>
    </section>
@endsection
