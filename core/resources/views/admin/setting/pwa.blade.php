@extends('admin.layouts.app')
@section('panel')
<div class="row mb-none-30">
    <div class="col-lg-12 col-md-12 mb-30">
        <div class="card b-radius--10 overflow-hidden box--shadow1">
            <div class="card-body p-4">
                <form action="{{ route('admin.setting.pwa.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <!-- PWA App Branding -->
                        <div class="col-md-12 mb-4">
                            <h5 class="card-title mb-3" style="color: #4C6FFF; font-weight: 700;">
                                <i class="fa-solid fa-mobile-screen-button"></i> Staff App Identity & Branding
                            </h5>
                            <hr>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">Staff App Full Name</label>
                                <input class="form-control" type="text" name="pwa_app_name" value="{{ $general->pwa_app_name ?? 'PixelGo HMS' }}" required>
                                <small class="text-muted">App name displayed on mobile home screen &amp; install prompts</small>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">App Short Name</label>
                                <input class="form-control" type="text" name="pwa_short_name" value="{{ $general->pwa_short_name ?? 'PixelGo' }}" required>
                                <small class="text-muted">Short name under app icon (max 12 chars recommended)</small>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">App Description</label>
                                <textarea class="form-control" name="pwa_description" rows="2">{{ $general->pwa_description ?? 'PixelGo HMS - Complete Operating System for Hotels, Resorts, Restaurants & Banquets' }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">Theme Color</label>
                                <input class="form-control" type="color" name="pwa_theme_color" value="{{ $general->pwa_theme_color ?? '#4C6FFF' }}" required>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">Background Color</label>
                                <input class="form-control" type="color" name="pwa_bg_color" value="{{ $general->pwa_bg_color ?? '#080c19' }}" required>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">Enable Automatic Install Prompt Banner</label>
                                <select class="form-control" name="pwa_install_prompt">
                                    <option value="1" @selected(($general->pwa_install_prompt ?? 1) == 1)>Enabled (Show Popup Banner)</option>
                                    <option value="0" @selected(($general->pwa_install_prompt ?? 1) == 0)>Disabled</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12 mb-4">
                            <div class="form-group">
                                <label class="fw-bold">Staff App Icon / Logo (512x512 PNG)</label>
                                <input class="form-control" type="file" name="pwa_icon" accept=".png,.jpg,.jpeg">
                                @if(!empty($general->pwa_icon))
                                    <div class="mt-2">
                                        <img src="{{ asset($general->pwa_icon) }}" alt="PWA Icon" style="height: 64px; width: 64px; border-radius: 12px; border: 1px solid #ddd;">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <details class="advanced-settings border rounded p-3">
                            <summary>@lang('Advanced settings: push notification keys')</summary>
                            <p class="text-muted mt-2">@lang('These keys connect push notifications. They are set once by a developer.')</p>
                            <div class="row mt-2">
                            <div class="col-md-12 my-4">
                            <h5 class="card-title mb-3" style="color: #10b981; font-weight: 700;">
                                <i class="fa-solid fa-bell"></i> Push Notification Keys
                            </h5>
                            <hr>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">Push API Key</label>
                                <input class="form-control" type="text" name="pwa_fcm_apiKey" value="{{ $general->pwa_fcm_apiKey ?? '' }}" placeholder="AIzaSy...">
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">Push Project ID</label>
                                <input class="form-control" type="text" name="pwa_fcm_projectId" value="{{ $general->pwa_fcm_projectId ?? '' }}" placeholder="pixelgo-hms">
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">Push Sender ID</label>
                                <input class="form-control" type="text" name="pwa_fcm_messagingSenderId" value="{{ $general->pwa_fcm_messagingSenderId ?? '' }}" placeholder="123456789">
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label class="fw-bold">Push App ID</label>
                                <input class="form-control" type="text" name="pwa_fcm_appId" value="{{ $general->pwa_fcm_appId ?? '' }}" placeholder="1:123456789:web:abcdef">
                            </div>
                        </div>

                        <div class="col-md-12 mb-4">
                            <div class="form-group">
                                <label class="fw-bold">Push Server Key</label>
                                <textarea class="form-control" name="pwa_fcm_serverKey" rows="2" placeholder="AAAA...">{{ $general->pwa_fcm_serverKey ?? '' }}</textarea>
                            </div>
                        </div>
                            </div>
                        </details>

                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn--primary h-45 w-100 fw-bold">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Save PWA &amp; FCM Settings
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
