@extends('admin.layouts.app')
@section('panel')
@push('topBar')
  @include('admin.notification.top_bar')
@endpush
<div class="row">
    @include('admin.notification.global_template_nav')
    @include('admin.notification.global_shortcodes')

    <div class="col-md-12">
        <div class="card mt-5">
            <div class="card-body">
                <form action="{{ route('admin.setting.notification.global.whatsapp.update') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>@lang('WhatsApp Template Body') </label>
                                <textarea class="form-control" rows="4" placeholder="@lang('WhatsApp Template Body')" name="whatsapp_template" required>{{ gs('whatsapp_template') }}</textarea>
                                <small class="text-muted">@lang('This template wraps all individual WhatsApp notifications. Use') <code>@{{message}}</code> @lang('to inject the notification body content.')</small>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn w-100 btn--primary h-45">@lang('Submit')</button>
                </form>
            </div>
        </div><!-- card end -->
    </div>

</div>
@endsection
