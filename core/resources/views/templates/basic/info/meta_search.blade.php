@extends('templates.basic.layouts.frontend')
@section('content')
<section class="pg-hero">
    <h1>Google Hotel Ads &amp; <span class="accent">Meta-Search</span></h1>
    <p class="lede">A clear statement, not a sales page.</p>
</section>
<section class="sec">
    <div class="wrap">
        <div class="prose">
            @if(!$sold)
                <h2>PixelGo does not sell Google Hotel Ads or meta-search</h2>
                <p>PixelGo HMS does not currently sell Google Hotel Ads, TripAdvisor meta-search, Trivago meta-search, or any other meta-search placement. Your rates are not distributed to meta-search channels through PixelGo, and no meta-search fee is charged.</p>
                <p>If PixelGo ever sells meta-search, the fee will be stated up front, in writing, before you pay anything. No meta-search charge will ever appear on an invoice without that prior written statement.</p>
            @else
                <h2>PixelGo sells Google Hotel Ads / meta-search</h2>
                <p>Meta-search placement is available. The fee is stated up front in writing before you pay anything.</p>
            @endif
        </div>
    </div>
</section>
@endsection
