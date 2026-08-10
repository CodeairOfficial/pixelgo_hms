@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">@lang('Website Settings')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.website.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- General -->
                        <div class="col-md-6">
                            <h6 class="border-bottom pb-2 mb-3">@lang('General')</h6>
                            
                            <div class="form-group">
                                <label>@lang('Website Template')</label>
                                <select name="template_id" class="form-control select2" required>
                                    <option value="">@lang('Select Template')</option>
                                    @foreach($templates as $template)
                                        <option value="{{ $template->id }}" {{ $website->template_id == $template->id ? 'selected' : '' }}>
                                            {{ $template->name }} ({{ $template->category }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-check-label">
                                    <input type="checkbox" name="is_active" value="1" {{ $website->is_active ? 'checked' : '' }} class="form-check-input">
                                    @lang('Enable Website')
                                </label>
                            </div>

                            <div class="form-group">
                                <label class="form-check-label">
                                    <input type="checkbox" name="allow_guest_booking" value="1" {{ $website->allow_guest_booking ? 'checked' : '' }} class="form-check-input">
                                    @lang('Allow Guest Booking')
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-check-label">
                                    <input type="checkbox" name="require_guest_login" value="1" {{ $website->require_guest_login ? 'checked' : '' }} class="form-check-input">
                                    @lang('Require Guest Login for Booking')
                                </label>
                            </div>

                            <div class="form-group">
                                <label class="form-check-label">
                                    <input type="checkbox" name="enable_testimonials" value="1" {{ $website->enable_testimonials ? 'checked' : '' }} class="form-check-input">
                                    @lang('Enable Testimonials')
                                </label>
                            </div>

                            <div class="form-group">
                                <label class="form-check-label">
                                    <input type="checkbox" name="enable_blog" value="1" {{ $website->enable_blog ? 'checked' : '' }} class="form-check-input">
                                    @lang('Enable Blog')
                                </label>
                            </div>

                            <div class="form-group">
                                <label class="form-check-label">
                                    <input type="checkbox" name="enable_chat" value="1" {{ $website->enable_chat ? 'checked' : '' }} class="form-check-input">
                                    @lang('Enable Chat Widget')
                                </label>
                            </div>
                        </div>

                        <!-- Branding -->
                        <div class="col-md-6">
                            <h6 class="border-bottom pb-2 mb-3">@lang('Branding')</h6>

                            <div class="form-group">
                                <label>@lang('Logo')</label>
                                <input type="file" name="logo_image" class="form-control" accept="image/*">
                                @if($website->logo_image)
                                    <img src="{{ asset('storage/'.$website->logo_image) }}" class="mt-2" style="max-height:60px;">
                                @endif
                            </div>

                            <div class="form-group">
                                <label>@lang('Favicon')</label>
                                <input type="file" name="favicon" class="form-control" accept="image/*">
                                @if($website->favicon)
                                    <img src="{{ asset('storage/'.$website->favicon) }}" class="mt-2" style="max-height:32px;">
                                @endif
                            </div>

                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>@lang('Primary Color')</label>
                                        <input type="color" name="primary_color" class="form-control form-control-color" value="{{ $website->primary_color ?? '#007bff' }}">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>@lang('Secondary')</label>
                                        <input type="color" name="secondary_color" class="form-control form-control-color" value="{{ $website->secondary_color ?? '#6c757d' }}">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>@lang('Accent')</label>
                                        <input type="color" name="accent_color" class="form-control form-control-color" value="{{ $website->accent_color ?? '#28a745' }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SEO -->
                        <div class="col-md-6 mt-4">
                            <h6 class="border-bottom pb-2 mb-3">@lang('SEO Settings')</h6>

                            <div class="form-group">
                                <label>@lang('SEO Title')</label>
                                <input type="text" name="seo_title" class="form-control" value="{{ $website->seo_title }}" maxlength="255">
                            </div>

                            <div class="form-group">
                                <label>@lang('SEO Description')</label>
                                <textarea name="seo_description" class="form-control" rows="2" maxlength="500">{{ $website->seo_description }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>@lang('SEO Keywords')</label>
                                <input type="text" name="seo_keywords" class="form-control" value="{{ $website->seo_keywords }}" maxlength="500" placeholder="keyword1, keyword2, ...">
                            </div>
                        </div>

                        <!-- Analytics -->
                        <div class="col-md-6 mt-4">
                            <h6 class="border-bottom pb-2 mb-3">@lang('Analytics')</h6>

                            <div class="form-group">
                                <label>@lang('Google Analytics ID')</label>
                                <input type="text" name="google_analytics_id" class="form-control" value="{{ $website->google_analytics_id }}" placeholder="G-XXXXXXXXXX">
                            </div>

                            <div class="form-group">
                                <label>@lang('Google Tag Manager ID')</label>
                                <input type="text" name="google_tag_manager_id" class="form-control" value="{{ $website->google_tag_manager_id }}" placeholder="GTM-XXXXXXX">
                            </div>

                            <div class="form-group">
                                <label>@lang('Facebook Pixel ID')</label>
                                <input type="text" name="facebook_pixel_id" class="form-control" value="{{ $website->facebook_pixel_id }}">
                            </div>
                        </div>

                        <!-- Custom Code -->
                        <div class="col-md-6 mt-4">
                            <h6 class="border-bottom pb-2 mb-3">@lang('Custom CSS')</h6>
                            <textarea name="custom_css" class="form-control" rows="6" placeholder="/* Custom CSS */">{{ $website->custom_css }}</textarea>
                        </div>

                        <div class="col-md-6 mt-4">
                            <h6 class="border-bottom pb-2 mb-3">@lang('Custom JS')</h6>
                            <textarea name="custom_js" class="form-control" rows="6" placeholder="// Custom JavaScript">{{ $website->custom_js }}</textarea>
                        </div>

                        <!-- OG Image -->
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label>@lang('Social Share Image')</label>
                                <input type="file" name="og_image" class="form-control" accept="image/*">
                                @if($website->og_image)
                                    <img src="{{ asset('storage/'.$website->og_image) }}" class="mt-2" style="max-width:200px;">
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn--primary"><i class="las la-save"></i> @lang('Save Settings')</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Business Module Management -->
        @if($website && $website->activeModules->count())
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Business Module Sections')</h5>
                <small class="text-muted">@lang('Manage how each business section appears on your website')</small>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>@lang('Section')</th>
                                <th>@lang('Module')</th>
                                <th>@lang('URL')</th>
                                <th>@lang('Outlets')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Order')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($website->activeModules as $module)
                            <tr>
                                <td>
                                    <strong>{{ $module->label }}</strong>
                                    @if($module->section_description)
                                        <br><small class="text-muted">{{ $module->section_description }}</small>
                                    @endif
                                </td>
                                <td><span class="badge bg--info">{{ ucfirst($module->module) }}</span></td>
                                <td>
                                    <a href="{{ $website->getDomainUrl($module->section_slug) }}" target="_blank" class="text--primary">
                                        /{{ $module->section_slug }}
                                    </a>
                                </td>
                                <td>
                                    @foreach($module->outlets as $outletLink)
                                        <span class="badge bg--warning mb-1">{{ $outletLink->outlet->display_name ?? 'Outlet #'.$outletLink->outlet_id }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if($module->is_active)
                                        <span class="badge bg--success">@lang('Active')</span>
                                    @else
                                        <span class="badge bg--dark">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td>
                                    <input type="number" value="{{ $module->sort_order }}" 
                                           class="form-control form-control-sm module-order" 
                                           data-id="{{ $module->id }}" style="width:60px;" min="0">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- Domain Configuration -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title">@lang('Domain Configuration')</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <h6><i class="las la-globe"></i> @lang('Subdomain')</h6>
                            <p class="text-muted">
                                <strong>{{ $website->subdomain ?? 'Not set' }}.{{ config('app.domain', 'pixelgohms.com') }}</strong>
                            </p>
                            @if($website->is_domain_verified)
                                <span class="badge bg--success">@lang('Verified')</span>
                            @else
                                <span class="badge bg--warning">@lang('Pending')</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <h6><i class="las la-link"></i> @lang('Custom Domain')</h6>
                            @if($website->custom_domain)
                                <p class="text-muted"><strong>{{ $website->custom_domain }}</strong></p>
                                @if($website->is_domain_verified)
                                    <span class="badge bg--success">@lang('Active')</span>
                                @else
                                    <span class="badge bg--warning">@lang('Verifying')</span>
                                @endif
                            @else
                                <p class="text-muted">@lang('No custom domain configured')</p>
                                <a href="{{ route('owner.hotel.custom-domain.index') }}" class="btn btn-sm btn--primary">
                                    @lang('Add Custom Domain')
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$('.module-order').on('change', function() {
    var modules = [];
    $('.module-order').each(function() {
        modules.push({ id: $(this).data('id'), sort_order: $(this).val() });
    });
    $.post('{{ route('owner.website.modules.reorder') }}', {
        _token: '{{ csrf_token() }}',
        modules: modules
    }, function(res) {
        notify('success', 'Module order updated!');
    });
});
</script>
@endpush
