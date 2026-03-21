@extends($activeTemplate . 'layouts.frontend')

@section('content')
<section class="pt-120 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-header text-center mb-5">
                    <h2 class="section-title">@lang('Contact Us')</h2>
                    <p class="mt-3">@lang('Get in touch with us for any inquiries or assistance.')</p>
                </div>
            </div>
        </div>
        
        <div class="row gy-4 justify-content-center">
            <div class="col-md-4">
                <div class="contact-item text-center p-4 border rounded h-100">
                    <div class="contact-item__icon fs-1 text--base mb-3"><i class="las la-map-marker-alt"></i></div>
                    <div class="contact-item__content">
                        <h4 class="contact-item__title mb-2">@lang('Our Address')</h4>
                        {{-- Assuming Hotel model has address fields --}}
                        <p class="contact-item__desc">
                            {{ $currentHotel->address ?? '' }}<br>
                            {{ $currentHotel->city ?? '' }}, {{ $currentHotel->country ?? '' }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-item text-center p-4 border rounded h-100">
                    <div class="contact-item__icon fs-1 text--base mb-3"><i class="las la-phone"></i></div>
                    <div class="contact-item__content">
                        <h4 class="contact-item__title mb-2">@lang('Phone Number')</h4>
                         {{-- Assuming Hotel model has phone field or use user's mobile --}}
                         @if(isset($currentHotel->owner))
                            <p class="contact-item__number"><a href="tel:{{ $currentHotel->owner->mobile }}">{{ $currentHotel->owner->mobile }}</a></p>
                         @endif
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-item text-center p-4 border rounded h-100">
                    <div class="contact-item__icon fs-1 text--base mb-3"><i class="las la-envelope"></i></div>
                    <div class="contact-item__content">
                        <h4 class="contact-item__title mb-2">@lang('Email Address')</h4>
                        @if(isset($currentHotel->owner))
                            <p class="contact-item__desc"><a href="mailto:{{ $currentHotel->owner->email }}">{{ $currentHotel->owner->email }}</a></p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Contact Form --}}
        {{-- Not implemented for vendor yet, need backend handler --}}
    </div>
</section>
@endsection
