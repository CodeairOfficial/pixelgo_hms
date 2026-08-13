@extends('owner.layouts.app')

@section('panel')
<!-- Live Website Status Card (Original Preserved) -->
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
                            <h4 class="text--success mb-1">@lang('Your Multi-Business Website is Live!')</h4>
                            <p class="mb-0 text--dark">
                                @lang('Visit at'): 
                                <a href="http://{{ $website->subdomain }}.pixelgohms.com" target="_blank" class="fw-bold text--primary">{{ $website->subdomain }}.pixelgohms.com</a>
                                @if($website->custom_domain)
                                    <span class="mx-2">|</span>
                                    <a href="http://{{ $website->custom_domain }}" target="_blank" class="fw-bold text--primary">{{ $website->custom_domain }}</a>
                                @endif
                            </p>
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
                            <p class="mb-0 text--dark">@lang('Your website is currently offline. Activate it in settings.')</p>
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

<!-- Business Module Selector Tabs -->
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-body p-3">
                <ul class="nav nav-pills nav-justified" id="cmsBusinessTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active fw-bold" id="hotel-tab" data-bs-toggle="tab" href="#hotelCms" role="tab"><i class="las la-hotel me-1"></i> @lang('🏨 Hotel CMS')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" id="resort-tab" data-bs-toggle="tab" href="#resortCms" role="tab"><i class="las la-umbrella-beach me-1"></i> @lang('🌴 Resort CMS')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" id="restaurant-tab" data-bs-toggle="tab" href="#restoCms" role="tab"><i class="las la-utensils me-1"></i> @lang('🍽️ Restaurant CMS')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" id="bar-tab" data-bs-toggle="tab" href="#barCms" role="tab"><i class="las la-glass-martini me-1"></i> @lang('🍸 Bar CMS')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" id="banquet-tab" data-bs-toggle="tab" href="#banquetCms" role="tab"><i class="las la-glass-cheers me-1"></i> @lang('🎪 Banquet CMS')</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Quick Action Shortcuts -->
<div class="row gy-4 mb-4">
    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--primary has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.website.sections') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-puzzle-piece f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Sections Customizer')</span>
                        <h4 class="text-white">13 Sections</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--info has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.website.menus') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-sitemap f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Multilevel Menus')</span>
                        <h4 class="text-white">FontAwesome</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--success has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.website.settings') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-cog f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Logo & Utility Bar')</span>
                        <h4 class="text-white">Branding</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--warning has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.website.subscribers') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-envelope-open-text f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Newsletter & SMTP')</span>
                        <h4 class="text-white">Subscribers</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Original Stats Grid (Preserved) -->
<div class="row gy-4 mb-4">
    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--primary has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.website.pages.index') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-file-alt f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Total Pages')</span>
                        <h2 class="text-white">{{ $stats['pages'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--info has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.website.settings') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-layer-group f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Business Modules')</span>
                        <h2 class="text-white">{{ $stats['modules'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--warning has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.website.testimonials.index') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-star f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Pending Reviews')</span>
                        <h2 class="text-white">{{ $stats['testimonials_pending'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--purple has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.website.sliders.index') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-images f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Sliders')</span>
                        <h2 class="text-white">{{ $stats['sliders'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--orange has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.website.faqs.index') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-question-circle f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('FAQs')</span>
                        <h2 class="text-white">{{ $stats['faqs'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--pink has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.website.brands.index') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-handshake f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Brands')</span>
                        <h2 class="text-white">{{ $stats['brands'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--cyan has-link overflow-hidden box--shadow2">
            <a href="{{ route('owner.guests.index') }}" class="item-link"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4"><i class="las la-users f-size--56"></i></div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Visitors')</span>
                        <h2 class="text-white">{{ $stats['total_visitors'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mandatory Platform Credit Status Box -->
<div class="row">
    <div class="col-lg-12">
        <div class="card bg--dark border-secondary">
            <div class="card-body d-flex align-items-center justify-content-between text-white">
                <div>
                    <h5 class="text-warning mb-1"><i class="las la-shield-alt"></i> @lang('Mandatory Platform Attribution Guard Active')</h5>
                    <p class="text-muted mb-0 small">@lang('Footer credit line "Designed & Engineered by PixelGo HMS OS" is automatically injected across all public vendor sites.')</p>
                </div>
                <a href="https://pixelgo.live" target="_blank" class="btn btn-sm btn-outline-warning">@lang('pixelgo.live')</a>
            </div>
        </div>
    </div>
</div>
@endsection
