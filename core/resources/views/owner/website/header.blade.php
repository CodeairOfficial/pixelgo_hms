@extends('owner.layouts.app')

@section('panel')
<form action="{{ route('owner.website.header.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row gy-4">
        <div class="col-lg-6">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-image me-2"></i> @lang('Logo')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Light Theme Logo')</label>
                        <input type="file" name="logo_light" class="form-control">
                        @if($settings?->logo_light)
                            <img src="{{ asset('storage/' . $settings->logo_light) }}" alt="Logo Light" height="40" class="mt-2 border rounded p-1">
                        @endif
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Dark Theme Logo')</label>
                        <input type="file" name="logo_dark" class="form-control">
                        @if($settings?->logo_dark)
                            <img src="{{ asset('storage/' . $settings->logo_dark) }}" alt="Logo Dark" height="40" class="mt-2 border rounded p-1 bg-dark">
                        @endif
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Logo Height (PX)')</label>
                        <input type="number" name="logo_height" class="form-control" value="{{ $settings?->logo_height ?? 54 }}" min="30" max="120" required>
                    </div>
                </div>
            </div>

            <div class="card b-radius--10 box--shadow1 mt-4">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-bullhorn me-2"></i> @lang('Top Utility Bar')</h5>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="utility_bar_enabled" id="utilEnable" {{ ($settings?->utility_bar_enabled ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="utilEnable">@lang('Show Top Bar (includes phone number)')</label>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Header Phone Number')</label>
                        <input type="text" name="utility_phone" class="form-control" value="{{ $settings?->utility_phone }}" placeholder="+91 22 6665 3333">
                        <small class="text-muted">@lang('Shown in the top bar only when the top bar is enabled.')</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Header Email / Address')</label>
                        <input type="text" name="utility_address" class="form-control" value="{{ $settings?->utility_address }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Announcement Text')</label>
                        <input type="text" name="announcement_text" class="form-control" value="{{ $settings?->announcement_text }}">
                    </div>
                    <p class="text-muted small mb-0">@lang('Note: the live vendor header has no login button, so there is no "Show Login Button" switch here — the header partial would need a login button first.')</p>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-bars me-2"></i> @lang('Navigation Links')</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">@lang('Toggle a link ON to show it in the header menu, OFF to hide it. The live header lists top-level header links.')</p>
                    @forelse($navMenus as $menu)
                        <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">
                            <div>
                                <strong>{{ $menu->title }}</strong>
                                <small class="text-muted d-block">{{ $menu->target_value }}</small>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="nav_visible[]" value="{{ $menu->id }}" id="nav-{{ $menu->id }}" {{ $menu->is_active ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="nav-{{ $menu->id }}">{{ $menu->is_active ? __('ON') : __('OFF') }}</label>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">@lang('No header navigation links yet. Add one below.')</p>
                    @endforelse
                </div>
            </div>

            <div class="card b-radius--10 box--shadow1 mt-4">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-plus-circle me-2"></i> @lang('Add Nav Link')</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">@lang('New links are added to the header menu and start visible. Manage all menus on the Menus page.')</p>
                    <a href="{{ route('owner.website.menus') }}" class="btn btn--dark w-100">@lang('Go to Menu Builder')</a>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <button type="submit" class="btn btn--primary btn-lg w-100"><i class="las la-save me-1"></i> @lang('Save Header')</button>
        </div>
    </div>
</form>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.website.dashboard') }}" class="btn btn-sm btn--dark">
        <i class="la la-arrow-left"></i> @lang('Back')
    </a>
@endpush
