@extends('owner.layouts.app')

@section('panel')
    <div class="row mb-4">
        <div class="col-lg-12">
            @if($website && $website->is_active)
                <div class="card bg-white border-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="las la-check-circle text--success" style="font-size: 3rem;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="text--success mb-1">@lang('Your Website is Live!')</h4>
                                <p class="mb-0 text--dark">
                                    @lang('Visit your website at'): 
                                    <a href="http://{{ $website->subdomain }}.pixelgohms.com" target="_blank" class="fw-bold text--primary">{{ $website->subdomain }}.pixelgohms.com</a>
                                    @if($website->custom_domain)
                                        <span class="mx-2">|</span>
                                        @lang('Custom Domain'): <a href="http://{{ $website->custom_domain }}" target="_blank" class="fw-bold text--primary">{{ $website->custom_domain }}</a>
                                    @endif
                                </p>
                            </div>
                            <div class="flex-shrink-0 ms-3">
                                <a href="{{ route('owner.website.settings') }}" class="btn btn-sm btn--primary">@lang('Configure')</a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="card bg-white border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="las la-exclamation-triangle text--warning" style="font-size: 3rem;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="text--warning mb-1">@lang('Website Inactive')</h4>
                                <p class="mb-0 text--dark">@lang('Your website is currently offline. Activate it in settings to go live.')</p>
                            </div>
                            <div class="flex-shrink-0 ms-3">
                                <a href="{{ route('owner.website.settings') }}" class="btn btn-sm btn--primary">@lang('Activate Now')</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--primary has-link overflow-hidden box--shadow2">
                <a href="{{ route('owner.website.pages.index') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-file-alt f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('Total Pages')</span>
                            <h2 class="text-white">{{ $stats['pages'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->
        
        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--success has-link overflow-hidden box--shadow2">
                <a href="{{ route('owner.website.settings') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-cogs f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('Settings')</span>
                            <h2 class="text-white">Config</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->

        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--warning has-link overflow-hidden box--shadow2">
                <a href="{{ route('owner.website.testimonials.index') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-star f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('Pending Reviews')</span>
                            <h2 class="text-white">{{ $stats['testimonials_pending'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->

        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--info has-link overflow-hidden box--shadow2">
                <a href="{{ route('owner.website.features.index') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-list f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('Features')</span>
                            <h2 class="text-white">{{ $stats['features'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->

        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--purple has-link overflow-hidden box--shadow2">
                <a href="{{ route('owner.website.sliders.index') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-images f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('Sliders')</span>
                            <h2 class="text-white">{{ $stats['sliders'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->

        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--orange has-link overflow-hidden box--shadow2">
                <a href="{{ route('owner.website.faqs.index') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-question-circle f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('FAQs')</span>
                            <h2 class="text-white">{{ $stats['faqs'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->

        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--pink has-link overflow-hidden box--shadow2">
                <a href="{{ route('owner.website.brands.index') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-handshake f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('Brands')</span>
                            <h2 class="text-white">{{ $stats['brands'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->
    </div>
@endsection
