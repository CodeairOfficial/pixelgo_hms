@extends('owner.layouts.app')

@section('panel')
<form action="{{ route('owner.website.booking-settings.update') }}" method="POST">
    @csrf
    <div class="row gy-4">
        <div class="col-lg-6">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-user-lock me-2"></i> @lang('Guest Access')</h5>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="require_guest_login" value="1" id="reqLogin" {{ $website?->require_guest_login ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="reqLogin">@lang('Login Required to book')</label>
                        <small class="text-muted d-block">@lang('When ON, the vendor site switches its default auth guard to guest — guests must log in before booking.')</small>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="allow_guest_booking" value="1" id="allowBooking" {{ $website?->allow_guest_booking ?? true ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="allowBooking">@lang('Allow Guest Booking')</label>
                    </div>
                    @if(!$website)
                        <div class="alert alert-warning mb-0">@lang('No website yet — login settings will apply once the website is created.')</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-clock me-2"></i> @lang('Check-in / Check-out & Cancellation')</h5>
                </div>
                <div class="card-body">
                    @if(!$hotel)
                        <div class="alert alert-warning">@lang('No hotel is linked to this website yet, so check-in/out times and the cancellation policy have nowhere to be stored. Link a hotel first.')</div>
                    @else
                        <div class="form-group mb-3">
                            <label class="fw-bold">@lang('Check-in Time')</label>
                            <input type="time" name="checkin_time" class="form-control" value="{{ $hotelSetting?->checkin_time ? \Carbon\Carbon::parse($hotelSetting->checkin_time)->format('H:i') : '' }}">
                            <small class="text-muted">@lang('Hotel: ') {{ $hotel->name }}</small>
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">@lang('Check-out Time')</label>
                            <input type="time" name="checkout_time" class="form-control" value="{{ $hotelSetting?->checkout_time ? \Carbon\Carbon::parse($hotelSetting->checkout_time)->format('H:i') : '' }}">
                        </div>
                        <div class="form-group mb-3">
                            <label class="fw-bold">@lang('Cancellation Policy')</label>
                            <input type="text" name="cancellation_policy" class="form-control" value="{{ $hotelSetting?->cancellation_policy }}" placeholder="@lang('Free cancellation up to 24 hours before check-in')">
                            <small class="text-muted">@lang('Stored on the hotel settings. The guest booking flow currently prices and cancels off each room type\'s own policy, not this hotel-level text.')</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <button type="submit" class="btn btn--primary btn-lg w-100"><i class="las la-save me-1"></i> @lang('Save Booking Settings')</button>
        </div>
    </div>
</form>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.website.dashboard') }}" class="btn btn-sm btn--dark">
        <i class="la la-arrow-left"></i> @lang('Back')
    </a>
@endpush
