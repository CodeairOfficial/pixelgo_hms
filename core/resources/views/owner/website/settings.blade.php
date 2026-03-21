@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg--primary">
                    <h5 class="card-title text-white mb-0">@lang('Website Configuration')</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('owner.website.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="d-flex overflow-auto pb-2" style="scrollbar-width: thin;">
                            <ul class="nav nav-tabs nav-justified flex-nowrap" id="websiteSettingsTabs" role="tablist" style="min-width: 500px; width: 100%;">
                                <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">
                                    <i class="las la-cog"></i> @lang('General')
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="theme-tab" data-bs-toggle="tab" data-bs-target="#theme" type="button" role="tab" aria-controls="theme" aria-selected="false">
                                    <i class="las la-palette"></i> @lang('Theme')
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo" type="button" role="tab" aria-controls="seo" aria-selected="false">
                                    <i class="las la-search"></i> @lang('SEO')
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="analytics-tab" data-bs-toggle="tab" data-bs-target="#analytics" type="button" role="tab" aria-controls="analytics" aria-selected="false">
                                    <i class="las la-chart-bar"></i> @lang('Analytics')
                                </button>
                            </li>
                        </ul>
                        </div>

                        <div class="tab-content mt-4" id="websiteSettingsTabContent">
                            {{-- General Tab --}}
                            <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                                <div class="row gy-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">@lang('Website Logo')</label>
                                            <x-image-uploader 
                                                :imagePath="$website->logo_image ? asset('storage/'.$website->logo_image) : asset('assets/images/default.png')" 
                                                name="logo_image" 
                                                id="logo_image" 
                                                size="350x75" 
                                                accept=".png, .jpg, .jpeg" 
                                                :required="false" 
                                                class="w-100" 
                                            />
                                            <small class="text-muted">@lang('Supported: .png, .jpg, .jpeg. Size: 350x75px')</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">@lang('Favicon')</label>
                                            <x-image-uploader 
                                                :imagePath="$website->favicon ? asset('storage/'.$website->favicon) : asset('assets/images/default.png')" 
                                                name="favicon" 
                                                id="favicon" 
                                                size="64x64" 
                                                accept=".png, .ico" 
                                                :required="false" 
                                                class="w-100" 
                                            />
                                            <small class="text-muted">@lang('Supported: .png, .ico. Size: 64x64px')</small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label">@lang('Website Status')</label>
                                            <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Active')" data-off="@lang('Inactive')" name="is_active" @if($website && $website->is_active) checked @endif>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">@lang('Primary Color')</label>
                                            <div class="input-group">
                                                <input type="color" name="primary_color" class="form-control form-control-color" value="{{ $website->primary_color ?? '#000000' }}" title="Choose your color">
                                                <input type="text" class="form-control" value="{{ $website->primary_color ?? '#000000' }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">@lang('Secondary Color')</label>
                                            <div class="input-group">
                                                <input type="color" name="secondary_color" class="form-control form-control-color" value="{{ $website->secondary_color ?? '#ffffff' }}" title="Choose your color">
                                                <input type="text" class="form-control" value="{{ $website->secondary_color ?? '#ffffff' }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Theme Tab --}}
                            <div class="tab-pane fade" id="theme" role="tabpanel" aria-labelledby="theme-tab">
                                <div class="row g-3">
                                    @foreach($templates as $template)
                                    <div class="col-sm-6 col-md-4">
                                        <label class="w-100 cursor-pointer">
                                            <input type="radio" name="template_id" value="{{ $template->id }}" class="peer d-none" @if($website->template_id == $template->id) checked @endif>
                                            <div class="card h-100 template-card position-relative border">
                                                <div class="aspect-ratio-box" style="position: relative; width: 100%; padding-top: 75%; overflow: hidden;">
                                                    <img src="{{ getImage('assets/templates/'.$template->unique_code.'/thumbnail.jpg', '400x300') }}" class="card-img-top position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="{{ $template->name }}">
                                                </div>
                                                <div class="card-body p-2 text-center bg-light">
                                                    <h6 class="mb-0">{{ __($template->name) }}</h6>
                                                </div>
                                                <i class="las la-check-circle selected-overlay"></i>
                                            </div>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- SEO Tab --}}
                            <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">@lang('SEO Title')</label>
                                            <input type="text" name="seo_title" class="form-control" value="{{ $website->seo_title ?? '' }}">
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">@lang('SEO Description')</label>
                                            <textarea name="seo_description" class="form-control" rows="3">{{ $website->seo_description ?? '' }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">@lang('SEO Keywords')</label>
                                            <input type="text" name="seo_keywords" class="form-control" value="{{ $website->seo_keywords ?? '' }}" placeholder="keyword1, keyword2, keyword3">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Analytics Tab --}}
                            <div class="tab-pane fade" id="analytics" role="tabpanel" aria-labelledby="analytics-tab">
                                <div class="row gy-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">@lang('Google Analytics ID')</label>
                                            <input type="text" name="google_analytics_id" class="form-control" value="{{ $website->google_analytics_id ?? '' }}" placeholder="UA-XXXXX-Y">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">@lang('Facebook Pixel ID')</label>
                                            <input type="text" name="facebook_pixel_id" class="form-control" value="{{ $website->facebook_pixel_id ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn--primary w-100 h-45">@lang('Save Changes')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.website.dashboard') }}" class="btn btn-sm btn--primary">
        <i class="la la-arrow-left"></i> @lang('Back to Dashboard')
    </a>
@endpush

@push('style')
<style>
    .cursor-pointer { cursor: pointer; }
    .template-card { transition: all 0.3s; border-color: #dee2e6; border-radius: 8px; overflow: hidden; }
    .peer:checked + .template-card { border-color: #4634ff; box-shadow: 0 5px 15px rgba(70, 52, 255, 0.15); transform: translateY(-2px); }
    .selected-overlay {
        position: absolute; top: 10px; right: 10px; color: #4634ff; font-size: 28px; opacity: 0; transition: all 0.3s; background: white; border-radius: 50%;
    }
    .peer:checked + .template-card .selected-overlay { opacity: 1; }
    .form-label { font-weight: 500; }
    .object-fit-cover { object-fit: cover; }
    .nav-tabs .nav-link { border-radius: 0; padding: 12px 20px; font-weight: 500; color: #5b6e88; background: #f8f9fa; border: 1px solid #dee2e6; margin-right: 5px; }
    .nav-tabs .nav-link.active { color: #fff; background-color: #4634ff; border-color: #4634ff; }
    .nav-tabs .nav-link:hover { background-color: #e9ecef; color: #4634ff; }
    .nav-tabs .nav-link.active:hover { color: #fff; background-color: #4634ff; }
</style>
@endpush

@push('style-lib')
    <link href="{{ asset('assets/global/css/image-uploader.min.css') }}" rel="stylesheet">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/global/js/image-uploader.min.js') }}"></script>
@endpush
