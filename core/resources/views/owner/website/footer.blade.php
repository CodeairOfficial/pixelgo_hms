@extends('owner.layouts.app')

@section('panel')
<form action="{{ route('owner.website.footer.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row gy-4">
        <div class="col-lg-6">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-image me-2"></i> @lang('Footer Logo & About')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Footer Logo (dark-theme logo)')</label>
                        <input type="file" name="logo_dark" class="form-control">
                        @if($settings?->logo_dark)
                            <img src="{{ asset('storage/' . $settings->logo_dark) }}" alt="Logo Dark" height="40" class="mt-2 border rounded p-1 bg-dark">
                        @endif
                        <small class="text-muted d-block">@lang('Stored as the dark-theme logo. The live footer currently shows the hotel name instead of a logo image.')</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Short About Text')</label>
                        <textarea name="footer_description" class="form-control" rows="4">{{ $settings?->footer_description }}</textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Copyright Line (preview — rendered from your hotel name)')</label>
                        <input type="text" class="form-control" value="© {{ date('Y') }} {{ $website?->hotel?->name ?? ($website?->seo_title ?? __('This property')) }}. All rights reserved." disabled>
                        <small class="text-muted">@lang('The live footer builds this line from the hotel name; there is no separate stored copyright field.')</small>
                    </div>
                </div>
            </div>

            <div class="card b-radius--10 box--shadow1 mt-4">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-address-book me-2"></i> @lang('Contact Info')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Phone')</label>
                        <input type="text" name="utility_phone" class="form-control" value="{{ $settings?->utility_phone }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Address')</label>
                        <input type="text" name="utility_address" class="form-control" value="{{ $settings?->utility_address }}">
                    </div>
                    <small class="text-muted">@lang('Saved with the header utility-bar fields (shared contact info). The live footer does not render a contact block yet.')</small>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-share-alt me-2"></i> @lang('Social Links')</h5>
                </div>
                <div class="card-body">
                    @php $social = $social ?? []; @endphp
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Instagram')</label>
                        <input type="url" name="social_instagram" class="form-control" value="{{ $social['instagram'] ?? '' }}" placeholder="https://instagram.com/...">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Facebook')</label>
                        <input type="url" name="social_facebook" class="form-control" value="{{ $social['facebook'] ?? '' }}" placeholder="https://facebook.com/...">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('YouTube')</label>
                        <input type="url" name="social_youtube" class="form-control" value="{{ $social['youtube'] ?? '' }}" placeholder="https://youtube.com/...">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('X (Twitter)')</label>
                        <input type="url" name="social_x" class="form-control" value="{{ $social['x'] ?? '' }}" placeholder="https://x.com/...">
                    </div>
                    <small class="text-muted">@lang('Saved to the website settings. The live footer currently links its social icons to "#" — the footer partial needs to read these links first.')</small>
                </div>
            </div>

            <div class="card b-radius--10 box--shadow1 mt-4">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-link me-2"></i> @lang('Footer Links')</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">@lang('Toggle a link ON to show it in the footer, OFF to hide it. Add links from the Menu Builder (Footer Column 1 / 2).')</p>
                    @forelse($footerMenus as $menu)
                        <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">
                            <div>
                                <strong>{{ $menu->title }}</strong>
                                <small class="text-muted d-block">{{ $menu->target_value }} — {{ $menu->menu_location === 'footer_col1' ? __('Quick Explore') : __('Policies') }}</small>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="footer_visible[]" value="{{ $menu->id }}" id="foot-{{ $menu->id }}" {{ $menu->is_active ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="foot-{{ $menu->id }}">{{ $menu->is_active ? __('ON') : __('OFF') }}</label>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">@lang('No footer links yet.')</p>
                    @endforelse
                    <a href="{{ route('owner.website.menus') }}" class="btn btn--dark w-100 mt-2">@lang('Go to Menu Builder')</a>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <button type="submit" class="btn btn--primary btn-lg w-100"><i class="las la-save me-1"></i> @lang('Save Footer')</button>
        </div>
    </div>
</form>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.website.dashboard') }}" class="btn btn-sm btn--dark">
        <i class="la la-arrow-left"></i> @lang('Back')
    </a>
@endpush
