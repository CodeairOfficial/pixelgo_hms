@extends($activeTemplate . 'layouts.marketing')

@section('content')
    @php
        $elements = getContent('owner_request.element', false, null, true);
        $vendorContent = getContent('vendor_form_data.content', true);
    @endphp

    <section class="pg-hero">
        <h1>Complete your <span class="accent">business</span> details</h1>
        <p class="lede">A few more details help us configure your modules and onboarding properly.</p>
    </section>

    <section class="sec">
        <div class="wrap">
            <div class="sec-head">
                <h2>Everything stays unified</h2>
                <p>Bookings, POS, inventory, staff workflows, billing, and analytics in one platform.</p>
            </div>
            <div class="card-grid" style="margin-bottom:40px">
                @foreach ($elements as $item)
                    <div class="m-card">
                        <h3>{{ __($item->data_values->title) }}</h3>
                        <p>{{ __($item->data_values->description) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="m-card" style="max-width:720px;margin:0 auto">
                <h2>Additional details</h2>
                <p>Submit the remaining information to complete your request.</p>

                <form action="{{ route('vendor.send.form.data', session()->get('OWNER_ID') ?? 0) }}" method="POST" enctype="multipart/form-data" style="margin-top:24px;">
                    @csrf
                    <div>
                        <x-viser-form identifier="act" identifierValue="owner_form" />
                    </div>
                    <div class="cta-row" style="margin-top:14px">
                        <button type="submit" class="btn btn-block">Send request</button>
                        <a class="btn btn-ghost" href="{{ route('home') }}">Back to home</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
