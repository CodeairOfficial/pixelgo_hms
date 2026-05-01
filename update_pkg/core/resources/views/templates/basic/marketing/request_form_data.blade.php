@extends($activeTemplate . 'layouts.marketing')

@section('content')
    @php
        $elements = getContent('owner_request.element', true, null, true);
        $vendorContent = getContent('vendor_form_data.content', true);
    @endphp

    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="s-label">Onboarding</div>
            <h1 class="hero-title">Complete your <em>business</em> details</h1>
            <p class="s-desc">A few more details help us configure your modules and onboarding properly.</p>
        </div>
    </section>

    <section class="section-wrap">
        <div class="grid-2" style="align-items:start;">
            <div>
                <div class="s-label">What You Get</div>
                <h2 class="s-title">Everything stays <em>unified</em></h2>
                <p class="s-desc">Bookings, POS, inventory, staff workflows, billing, and analytics in one platform.</p>
                <div class="grid-2" style="margin-top:24px;">
                    @foreach ($elements as $item)
                        <div class="card">
                            <div class="card-title">{{ __($item->data_values->title) }}</div>
                            <div class="card-desc">{{ __($item->data_values->description) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card" style="padding:28px;">
                <div class="card-title">Additional Details</div>
                <div class="card-desc">Submit the remaining information to complete your request.</div>

                <form action="{{ route('vendor.send.form.data', session()->get('OWNER_ID') ?? 0) }}" method="POST" enctype="multipart/form-data" style="margin-top:18px;">
                    @csrf
                    <div>
                        <x-viser-form identifier="act" identifierValue="owner_form" />
                    </div>
                    <div class="cta-row" style="margin-top:14px;">
                        <button type="submit" class="btn-gold" style="border:none; cursor:none;">Send Request</button>
                        <a class="btn-outline" href="{{ route('home') }}">Back to Home</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

