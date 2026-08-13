@extends('owner.layouts.app')

@section('panel')
<form action="{{ route('owner.website.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row gy-4">
        <!-- 1. Header & Logo Branding Settings -->
        <div class="col-lg-6">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-image me-2"></i> @lang('Header Logo & Branding Settings')</h5>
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
                        <label class="fw-bold">@lang('Logo Height Scaler (PX)')</label>
                        <input type="number" name="logo_height" class="form-control" value="{{ $settings?->logo_height ?? 54 }}" min="30" max="120" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Default Website Currency')</label>
                        <select name="currency_code" class="form-control" required>
                            <option value="INR" {{ ($settings?->currency_code ?? 'INR') == 'INR' ? 'selected' : '' }}>INR (₹)</option>
                            <option value="USD" {{ ($settings?->currency_code ?? 'INR') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                            <option value="EUR" {{ ($settings?->currency_code ?? 'INR') == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                            <option value="GBP" {{ ($settings?->currency_code ?? 'INR') == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Top Utility Bar Customizer -->
            <div class="card b-radius--10 box--shadow1 mt-4">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-bullhorn me-2"></i> @lang('Top Utility Bar Settings')</h5>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="utility_bar_enabled" id="utilEnable" {{ ($settings?->utility_bar_enabled ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="utilEnable">@lang('Enable Top Utility Bar')</label>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Hotline Phone')</label>
                        <input type="text" name="utility_phone" class="form-control" value="{{ $settings?->utility_phone ?? '+91 22 6665 3333' }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Estate Address')</label>
                        <input type="text" name="utility_address" class="form-control" value="{{ $settings?->utility_address ?? 'Apollo Bunder, Colaba, Mumbai 400001' }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Announcement Notice Bar Text')</label>
                        <input type="text" name="announcement_text" class="form-control" value="{{ $settings?->announcement_text ?? '👑 Royal Summer Privilege Offers Now Open' }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Hotel Custom Stay Rules & Newsletter SMTP Integration -->
        <div class="col-lg-6">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-concierge-bell me-2"></i> @lang('Hotel Custom Stay Instructions (Confirmation Emails)')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Instruction Line 1')</label>
                        <input type="text" name="instructions[]" class="form-control" value="{{ $settings?->hotel_stay_instructions[0] ?? 'Original Govt photo ID / Passport & Visa is mandatory for check-in.' }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Instruction Line 2')</label>
                        <input type="text" name="instructions[]" class="form-control" value="{{ $settings?->hotel_stay_instructions[1] ?? 'Complimentary royal buffet breakfast served 07:00 AM - 10:30 AM at Shamiana.' }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Instruction Line 3')</label>
                        <input type="text" name="instructions[]" class="form-control" value="{{ $settings?->hotel_stay_instructions[2] ?? 'Smart elegant dress code applies at Bukhara Fine Dining and Aer Lounge.' }}">
                    </div>
                </div>
            </div>

            <!-- Custom SMTP & Newsletter Gateway Integration -->
            <div class="card b-radius--10 box--shadow1 mt-4">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-paper-plane me-2"></i> @lang('Newsletter & Mailer Integration')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Mail Driver Mode')</label>
                        <select name="mail_driver" class="form-control">
                            <option value="platform_default" {{ ($settings?->mail_driver ?? 'platform_default') == 'platform_default' ? 'selected' : '' }}>@lang('PixelGo Default Mail API (Recommended)')</option>
                            <option value="custom_smtp" {{ ($settings?->mail_driver ?? 'platform_default') == 'custom_smtp' ? 'selected' : '' }}>@lang('Custom Vendor SMTP Mailer Server')</option>
                            <option value="hubspot_api" {{ ($settings?->mail_driver ?? 'platform_default') == 'hubspot_api' ? 'selected' : '' }}>@lang('HubSpot / External Marketing API')</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group mb-3">
                                <label class="fw-bold">@lang('SMTP Host')</label>
                                <input type="text" name="smtp_host" class="form-control" value="{{ $settings?->smtp_host }}" placeholder="smtp.mailtrap.io">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="fw-bold">@lang('SMTP Port')</label>
                                <input type="number" name="smtp_port" class="form-control" value="{{ $settings?->smtp_port ?? 587 }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('SMTP Username / API Key')</label>
                        <input type="text" name="smtp_username" class="form-control" value="{{ $settings?->smtp_username }}">
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('SMTP Password')</label>
                        <input type="password" name="smtp_password" class="form-control" placeholder="••••••••">
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Original SEO Information Section (Preserved) -->
        <div class="col-lg-12">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--dark text-white">
                    <h5 class="text-white mb-0"><i class="las la-globe me-2"></i> @lang('SEO & Meta Information')</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">@lang('SEO Title')</label>
                                <input type="text" name="seo_title" class="form-control" value="{{ $website?->seo_title }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">@lang('SEO Keywords')</label>
                                <input type="text" name="seo_keywords" class="form-control" value="{{ $website?->seo_keywords }}">
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">@lang('SEO Description')</label>
                                <textarea name="seo_description" class="form-control" rows="3">{{ $website?->seo_description }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Original Domain Configuration Section (Preserved) -->
        <div class="col-lg-12">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--dark text-white">
                    <h5 class="text-white mb-0"><i class="las la-link me-2"></i> @lang('Domain Configuration')</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <h6><i class="las la-globe"></i> @lang('Subdomain')</h6>
                                <p class="text-muted mb-1">
                                    <strong>{{ $website?->subdomain ?? 'Not set' }}.{{ config('app.domain', 'pixelgohms.com') }}</strong>
                                </p>
                                @if($website?->is_domain_verified)
                                    <span class="badge bg--success">@lang('Verified')</span>
                                @else
                                    <span class="badge bg--warning">@lang('Pending')</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <h6><i class="las la-link"></i> @lang('Custom Domain')</h6>
                                @if($website?->custom_domain)
                                    <p class="text-muted mb-1"><strong>{{ $website->custom_domain }}</strong></p>
                                    @if($website->is_domain_verified)
                                        <span class="badge bg--success">@lang('Active')</span>
                                    @else
                                        <span class="badge bg--warning">@lang('Verifying')</span>
                                    @endif
                                @else
                                    <p class="text-muted mb-1">@lang('No custom domain configured')</p>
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

        <div class="col-lg-12">
            <button type="submit" class="btn btn--primary btn-lg w-100"><i class="las la-save me-1"></i> @lang('Save All Branding & CMS Settings')</button>
        </div>
    </div>
</form>
@endsection
