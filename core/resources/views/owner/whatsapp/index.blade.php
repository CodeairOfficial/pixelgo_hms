@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">@lang('WhatsApp Configuration')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.whatsapp.update') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">@lang('WhatsApp Number') <small class="text-muted">(@lang('With Country Code'))</small></label>
                            <input type="text" class="form-control" name="whatsapp_number" value="{{ $setting->whatsapp_number ?? '' }}" placeholder="e.g. 15551234567" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">@lang('Business Account ID')</label>
                            <input type="text" class="form-control" name="business_account_id" value="{{ $setting->business_account_id ?? '' }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">@lang('Phone Number ID')</label>
                            <input type="text" class="form-control" name="phone_number_id" value="{{ $setting->phone_number_id ?? '' }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">@lang('Access Token')</label>
                            <input type="text" class="form-control" name="access_token" value="{{ $setting->access_token ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="chat_enable" id="chat_enable" {{ ($setting->chat_enable ?? 0) ? 'checked' : '' }}>
                                <label class="form-check-label" for="chat_enable">@lang('Enable Chat Widget')</label>
                            </div>
                            <small class="text-muted">@lang('Show WhatsApp chat button on guest interface.')</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="order_enable" id="order_enable" {{ ($setting->order_enable ?? 0) ? 'checked' : '' }}>
                                <label class="form-check-label" for="order_enable">@lang('Enable Order Notifications')</label>
                            </div>
                            <small class="text-muted">@lang('Send order notifications via WhatsApp.')</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                             <button type="submit" class="btn btn--primary">@lang('Save Changes')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
