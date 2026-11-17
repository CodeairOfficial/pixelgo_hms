@extends('templates.basic.layouts.frontend')
@section('content')
<section class="pg-hero">
    <h1>Transparent <span class="accent">Pricing</span></h1>
    <p class="lede">One flat rate. No per-room minimum for small hotels. Pause while you are closed.</p>
</section>
<section class="sec">
    <div class="wrap">
        <div class="prose">
            @if($flatRate === null)
                <h2>Price to be announced</h2>
                <p>PixelGo HMS is sold at one flat monthly rate. The published rate is set by the PixelGo team and is not listed here yet. Contact us and we will confirm the current flat rate in writing before you pay anything.</p>
            @else
                <h2>One flat rate: &#8377;{{ number_format($flatRate, 0) }} per month</h2>
                <p>Every hotel pays the same flat monthly rate, whatever its size.</p>
            @endif
            <h2>What is included</h2>
            <ul>
                <li>Front desk, housekeeping, billing, night audit and reports for all your rooms.</li>
                <li>No per-room minimum: a 6-room hotel pays the same flat rate as a 60-room hotel, with no minimum room charge.</li>
                <li>Pause during closure: if your property closes for a season, your subscription pauses and resumes when you reopen.</li>
            </ul>
            <h2>Refund rules</h2>
            <p>{{ $refundRules }}</p>
            <p><a href="{{ route('public.cancel_anytime') }}">Cancel anytime</a> &middot; <a href="{{ route('contact') }}">Contact us for the current rate</a></p>
        </div>
    </div>
</section>
@endsection
