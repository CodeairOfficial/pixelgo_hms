@extends('owner.layouts.app')

@section('panel')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="las la-globe f-size--100 text--primary"></i>
                    </div>
                    <h2 class="mb-3">@lang('Create Your Website')</h2>
                    <p class="mb-4 text-muted">@lang('You haven\'t set up your hotel website yet. Get started by configuring your domain and basic settings.')</p>
                    
                    <a href="{{ route('owner.website.setup') }}" class="btn btn--primary btn-lg px-5">
                        <i class="las la-magic"></i> @lang('Start Setup')
                    </a>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="las la-paint-brush f-size--40 text--success mb-3"></i>
                            <h5>@lang('Customizable')</h5>
                            <p class="small text-muted">@lang('Choose colors and upload your logo to match your brand.')</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="las la-mobile f-size--40 text--info mb-3"></i>
                            <h5>@lang('Mobile Friendly')</h5>
                            <p class="small text-muted">@lang('Your website will look great on all devices.')</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="las la-search f-size--40 text--warning mb-3"></i>
                            <h5>@lang('SEO Optimized')</h5>
                            <p class="small text-muted">@lang('Built-in SEO tools to help you rank higher.')</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
