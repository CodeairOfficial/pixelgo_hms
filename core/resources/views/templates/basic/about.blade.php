@extends($activeTemplate . 'layouts.frontend')

@section('content')
<section class="pt-120 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="section-header text-center mb-5">
                    <h2 class="section-title">@lang('About Us')</h2>
                </div>
                
                <div class="about-content">
                    {{-- Use hotel description or website description --}}
                    @if(isset($currentHotel) && $currentHotel->description)
                        <div class="mb-4">
                            <h3 class="mb-3">{{ $currentHotel->name }}</h3>
                            <p>{!! $currentHotel->description !!}</p>
                        </div>
                    @endif
                    
                    @if(isset($vendorWebsite) && $vendorWebsite->description)
                        <div>
                             <p>{!! $vendorWebsite->description !!}</p>
                        </div>
                    @endif
                    
                    @if(isset($features) && $features->count() > 0)
                        <div class="mt-5">
                            <h4 class="mb-4">@lang('Why Choose Us?')</h4>
                            <div class="row gy-4">
                                @foreach($features as $feature)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="text--base fs-3">
                                                @php echo $feature->icon @endphp
                                            </div>
                                            <div>
                                                <h5>{{ __($feature->name) }}</h5>
                                                <p>{{ __($feature->description) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
