@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ $pageTitle }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('owner.resort.settings.update') }}" method="POST">
                        @csrf

                        {{-- Basic Info --}}
                        <div class="row mb-4">
                            <div class="col-12"><h6 class="border-bottom pb-2 mb-3">@lang('Basic Information')</h6></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">@lang('Resort Name')</label>
                                    <input type="text" name="resort_name" class="form-control" value="{{ old('resort_name', $setting->resort_name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">@lang('Resort Type')</label>
                                    <select name="resort_type" class="form-control" required>
                                        <option value="mixed" {{ $setting->resort_type == 'mixed' ? 'selected' : '' }}>@lang('Mixed (Day Outing + Overnight)')</option>
                                        <option value="day_outing_only" {{ $setting->resort_type == 'day_outing_only' ? 'selected' : '' }}>@lang('Day Outing Only')</option>
                                        <option value="overnight_only" {{ $setting->resort_type == 'overnight_only' ? 'selected' : '' }}>@lang('Overnight Only')</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">@lang('Description')</label>
                                    <textarea name="description" class="form-control" rows="3">{{ old('description', $setting->description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Operating Hours --}}
                        <div class="row mb-4">
                            <div class="col-12"><h6 class="border-bottom pb-2 mb-3">@lang('Operating Hours')</h6></div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('Day Outing Start')</label>
                                    <input type="time" name="day_outing_start" class="form-control" value="{{ old('day_outing_start', $setting->day_outing_start ? \Carbon\Carbon::parse($setting->day_outing_start)->format('H:i') : '09:00') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('Day Outing End')</label>
                                    <input type="time" name="day_outing_end" class="form-control" value="{{ old('day_outing_end', $setting->day_outing_end ? \Carbon\Carbon::parse($setting->day_outing_end)->format('H:i') : '18:00') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('Overnight Check-in Time')</label>
                                    <input type="time" name="overnight_checkin_time" class="form-control" value="{{ old('overnight_checkin_time', $setting->overnight_checkin_time ? \Carbon\Carbon::parse($setting->overnight_checkin_time)->format('H:i') : '14:00') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('Overnight Check-out Time')</label>
                                    <input type="time" name="overnight_checkout_time" class="form-control" value="{{ old('overnight_checkout_time', $setting->overnight_checkout_time ? \Carbon\Carbon::parse($setting->overnight_checkout_time)->format('H:i') : '11:00') }}">
                                </div>
                            </div>
                        </div>

                        {{-- Tax & Billing --}}
                        <div class="row mb-4">
                            <div class="col-12"><h6 class="border-bottom pb-2 mb-3">@lang('Tax & Billing')</h6></div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('Tax Name')</label>
                                    <input type="text" name="tax_name" class="form-control" value="{{ old('tax_name', $setting->tax_name) }}" placeholder="GST">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('GSTIN')</label>
                                    <input type="text" name="gstin" class="form-control" value="{{ old('gstin', $setting->gstin) }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('State / Union Territory')</label>
                                    <select class="form-control" name="state_code">
                                        <option value="">@lang('-- Select State --')</option>
                                        @foreach(\App\Lib\TaxHelper::getStateList() as $code => $state)
                                            <option value="{{ $code }}" {{ old('state_code', $setting->state_code ?? '') == $code ? 'selected' : '' }}>{{ $state }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('Tax Percentage') (%)</label>
                                    <input type="number" name="tax_percentage" class="form-control" value="{{ old('tax_percentage', $setting->tax_percentage) }}" min="0" max="100" step="0.01">
                                </div>
                            </div>
                        </div>

                        {{-- Cancellation --}}
                        <div class="row mb-4">
                            <div class="col-12"><h6 class="border-bottom pb-2 mb-3">@lang('Cancellation Policy')</h6></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">@lang('Policy Description')</label>
                                    <textarea name="cancellation_policy" class="form-control" rows="2">{{ old('cancellation_policy', $setting->cancellation_policy) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('Cancel Hours Before')</label>
                                    <input type="number" name="cancellation_hours_before" class="form-control" value="{{ old('cancellation_hours_before', $setting->cancellation_hours_before) }}" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('Cancellation Fee') (%)</label>
                                    <input type="number" name="cancellation_fee_percentage" class="form-control" value="{{ old('cancellation_fee_percentage', $setting->cancellation_fee_percentage) }}" min="0" max="100" step="0.01">
                                </div>
                            </div>
                        </div>

                        {{-- Payment & Automation --}}
                        <div class="row mb-4">
                            <div class="col-12"><h6 class="border-bottom pb-2 mb-3">@lang('Payment & Automation')</h6></div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="razorpay_enabled" id="razorpayEnabled" {{ $setting->razorpay_enabled ? 'checked' : '' }}>
                                    <label class="form-check-label" for="razorpayEnabled">@lang('Razorpay Online Payments')</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="cash_enabled" id="cashEnabled" {{ $setting->cash_enabled ? 'checked' : '' }}>
                                    <label class="form-check-label" for="cashEnabled">@lang('Cash / Offline Payments')</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="auto_confirm_bookings" id="autoConfirm" {{ $setting->auto_confirm_bookings ? 'checked' : '' }}>
                                    <label class="form-check-label" for="autoConfirm">@lang('Auto-Confirm Bookings')</label>
                                </div>
                            </div>
                        </div>

                        {{-- Contact --}}
                        <div class="row mb-4">
                            <div class="col-12"><h6 class="border-bottom pb-2 mb-3">@lang('Contact Information')</h6></div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">@lang('Phone')</label>
                                    <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $setting->contact_phone) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">@lang('Email')</label>
                                    <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $setting->contact_email) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">@lang('Address')</label>
                                    <input type="text" name="address" class="form-control" value="{{ old('address', $setting->address) }}">
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn--primary w-100">
                                <i class="las la-save"></i> @lang('Save Settings')
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
