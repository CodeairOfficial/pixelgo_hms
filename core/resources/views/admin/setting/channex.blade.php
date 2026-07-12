@extends('admin.layouts.app')
@section('panel')
    @php
        $config = json_decode(gs('channex_config'));
        $apiKey = $config->api_key ?? '';
    @endphp
    <div class="row mb-none-30">
        <div class="col-lg-12 col-md-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label class="required">@lang('Channex API Key (user-api-key)')</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" name="api_key" id="channex_api_key" required value="{{ $apiKey }}" placeholder="@lang('Enter Channex API Key')">
                                        <button class="btn btn-outline-secondary" type="button" id="toggleChannexKey">
                                            <i class="las la-eye" id="toggleIcon"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted"><i class="las la-info-circle"></i> @lang('Generate this key from your Channex profile settings page.')</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Status')</label>
                                    <input type="checkbox" data-width="100%" data-size="large" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Enabled')" data-off="@lang('Disabled')" name="status" value="1" @checked(gs('channex_status'))>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Instructions card -->
            <div class="card mt-4">
                <div class="card-header bg--dark">
                    <h5 class="text-white m-0"><i class="las la-book"></i> @lang('Channex Integration Guide')</h5>
                </div>
                <div class="card-body">
                    <h6>@lang('How it works:')</h6>
                    <ol class="pl-3 mt-2">
                        <li>@lang('Retrieve your API key from Channex.io (Profile -> API Keys).')</li>
                        <li>@lang('Submit the API key above and enable the status.')</li>
                        <li>@lang('Under each hotel/property settings page, hotel owners can configure their specific Channex Property ID.')</li>
                        <li>@lang('Once linked, room type rates and inventory availability will sync automatically, and booking webhooks will pull direct reservations into the Hospitality OS booking records.')</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($){
            "use strict";
            $('#toggleChannexKey').on('click', function() {
                var input = $('#channex_api_key');
                var icon = $('#toggleIcon');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('la-eye').addClass('la-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('la-eye-slash').addClass('la-eye');
                }
            });
        })(jQuery);
    </script>
@endpush
