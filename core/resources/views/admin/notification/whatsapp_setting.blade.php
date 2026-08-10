@extends('admin.layouts.app')
@section('panel')
@push('topBar')
  @include('admin.notification.top_bar')
@endpush
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <form method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>@lang('WhatsApp Send Method')</label>
                            <select name="whatsapp_method" class="select2 form-control" data-minimum-results-for-search="-1">
                                <option value="twilio" @if(@gs('whatsapp_config')->name == 'twilio') selected @endif>@lang('Twilio')</option>
                                <option value="wati" @if(@gs('whatsapp_config')->name == 'wati') selected @endif>@lang('Wati')</option>
                                <option value="aisensy" @if(@gs('whatsapp_config')->name == 'aisensy') selected @endif>@lang('AISensy')</option>
                                <option value="custom" @if(@gs('whatsapp_config')->name == 'custom') selected @endif>@lang('Custom API')</option>
                            </select>
                        </div>
                        
                        <div class="row mt-4 d-none configForm" id="twilio">
                            <div class="col-md-12">
                                <h6 class="mb-2">@lang('Twilio Configuration')</h6>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Account SID') </label>
                                    <input type="text" class="form-control" placeholder="@lang('Account SID')" name="twilio_account_sid" value="{{ @gs('whatsapp_config')->twilio->account_sid }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Auth Token') </label>
                                    <input type="text" class="form-control" placeholder="@lang('Auth Token')" name="twilio_auth_token" value="{{ @gs('whatsapp_config')->twilio->auth_token }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('From WhatsApp Number (with whatsapp: prefix)') </label>
                                    <input type="text" class="form-control" placeholder="whatsapp:+14155238886" name="twilio_from" value="{{ @gs('whatsapp_config')->twilio->from }}">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4 d-none configForm" id="wati">
                            <div class="col-md-12">
                                <h6 class="mb-2">@lang('Wati Configuration')</h6>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('API Endpoint URL') </label>
                                    <input type="text" class="form-control" placeholder="https://api.wati.io/api/v1/..." name="wati_endpoint" value="{{ @gs('whatsapp_config')->wati->endpoint }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Access Token') </label>
                                    <input type="text" class="form-control" placeholder="@lang('Access Token')" name="wati_token" value="{{ @gs('whatsapp_config')->wati->token }}">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4 d-none configForm" id="aisensy">
                            <div class="col-md-12">
                                <h6 class="mb-2">@lang('AISensy Configuration')</h6>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('API Key') </label>
                                    <input type="text" class="form-control" placeholder="@lang('API Key')" name="aisensy_api_key" value="{{ @gs('whatsapp_config')->aisensy->api_key }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Campaign Name (Optional)') </label>
                                    <input type="text" class="form-control" placeholder="session_message" name="aisensy_campaign_name" value="{{ @gs('whatsapp_config')->aisensy->campaign_name }}">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4 d-none configForm" id="custom">
                            <div class="col-md-12">
                                <h6 class="mb-2">@lang('Custom WhatsApp HTTP API')</h6>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('API URL') </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <select name="custom_api_method" class="method-select">
                                                <option value="get" @if(@gs('whatsapp_config')->custom->method == 'get') selected @endif>@lang('GET')</option>
                                                <option value="post" @if(@gs('whatsapp_config')->custom->method == 'post') selected @endif>@lang('POST')</option>
                                            </select>
                                        </span>
                                        <input type="text" class="form-control" name="custom_api_url" value="{{ @gs('whatsapp_config')->custom->url }}" placeholder="@lang('API URL')">
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive table-responsive--sm mb-3">
                                        <table class="table align-items-center table--light">
                                            <thead>
                                                <tr>
                                                    <th>@lang('Short Code') </th>
                                                    <th>@lang('Description')</th>
                                                </tr>
                                            </thead>
                                            <tbody class="list">
                                                <tr>
                                                    <td><span class="short-codes">@{{message}}</span></td>
                                                    <td>@lang('Message')</td>
                                                </tr>
                                                <tr>
                                                    <td><span class="short-codes">@{{number}}</span></td>
                                                    <td>@lang('Number (with country code)')</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border--dark mb-3">
                                        <div class="card-header bg--dark d-flex justify-content-between">
                                            <h5 class="text-white">@lang('Headers')</h5>
                                            <button type="button" class="btn btn-sm btn-outline-light float-right addHeader"><i class="la la-fw la-plus"></i>@lang('Add') </button>
                                        </div>
                                        <div class="card-body">
                                            <div class="headerFields">
                                                @if(!empty(gs('whatsapp_config')->custom->headers->name))
                                                    @for($i = 0; $i < count(gs('whatsapp_config')->custom->headers->name); $i++)
                                                        <div class="row mt-3">
                                                            <div class="col-md-5">
                                                                <input type="text" name="custom_header_name[]" class="form-control" value="{{ @gs('whatsapp_config')->custom->headers->name[$i] }}" placeholder="@lang('Headers Name')">
                                                            </div>
                                                            <div class="col-md-5">
                                                                <input type="text" name="custom_header_value[]" class="form-control" value="{{ @gs('whatsapp_config')->custom->headers->value[$i] }}" placeholder="@lang('Headers Value')">
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button type="button" class="btn btn--danger btn-block removeHeader h-100"><i class="las la-times"></i></button>
                                                            </div>
                                                        </div>
                                                    @endfor
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border--dark mb-3">
                                        <div class="card-header bg--dark d-flex justify-content-between">
                                            <h5 class="text-white">@lang('Body')</h5>
                                            <button type="button" class="btn btn-sm btn-outline-light float-right addBody"><i class="la la-fw la-plus"></i>@lang('Add') </button>
                                        </div>
                                        <div class="card-body">
                                            <div class="bodyFields">
                                                @if(!empty(gs('whatsapp_config')->custom->body->name))
                                                    @for($i = 0; $i < count(gs('whatsapp_config')->custom->body->name); $i++)
                                                        <div class="row mt-3">
                                                            <div class="col-md-5">
                                                                <input type="text" name="custom_body_name[]" class="form-control" value="{{ @gs('whatsapp_config')->custom->body->name[$i] }}" placeholder="@lang('Body Name')">
                                                            </div>
                                                            <div class="col-md-5">
                                                                <input type="text" name="custom_body_value[]" value="{{ @gs('whatsapp_config')->custom->body->value[$i] }}" class="form-control" placeholder="@lang('Body Value')">
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button type="button" class="btn btn--danger btn-block removeBody h-100"><i class="las la-times"></i></button>
                                                            </div>
                                                        </div>
                                                    @endfor
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn w-100 h-45 btn--primary mt-4">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- TEST WHATSAPP MODAL --}}
    <div id="testWhatsappModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Test WhatsApp Setup')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.setting.notification.whatsapp.test') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Mobile Number (with country code, e.g. 91XXXXXXXXXX)')</label>
                            <input type="text" name="mobile" class="form-control" placeholder="91XXXXXXXXXX">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--primary">@lang('Send Message')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <button type="button" data-bs-target="#testWhatsappModal" data-bs-toggle="modal" class="btn btn-outline--info btn-sm"><i class="las la-paper-plane"></i> @lang('Send Test Message')</button>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        var method = '{{ @gs('whatsapp_config')->name }}';
        if (!method) {
            method = 'twilio';
        }
        whatsappMethod(method);
        $('select[name=whatsapp_method]').on('change', function() {
            var method = $(this).val();
            whatsappMethod(method);
        });

        function whatsappMethod(method){
            $('.configForm').addClass('d-none');
            if(method != 'php') {
                $(`#${method}`).removeClass('d-none');
            }
        }

        $('.addHeader').on('click', function(){
            var html = `
                <div class="row mt-3">
                    <div class="col-md-5">
                        <input type="text" name="custom_header_name[]" class="form-control" placeholder="@lang('Headers Name')">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="custom_header_value[]" class="form-control" placeholder="@lang('Headers Value')">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn--danger btn-block removeHeader h-100"><i class="las la-times"></i></button>
                    </div>
                </div>
            `;
            $('.headerFields').append(html);
        });

        $(document).on('click','.removeHeader',function(){
            $(this).closest('.row').remove();
        });

        $('.addBody').on('click', function(){
            var html = `
                <div class="row mt-3">
                    <div class="col-md-5">
                        <input type="text" name="custom_body_name[]" class="form-control" placeholder="@lang('Body Name')">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="custom_body_value[]" class="form-control" placeholder="@lang('Body Value')">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn--danger btn-block removeBody h-100"><i class="las la-times"></i></button>
                    </div>
                </div>
            `;
            $('.bodyFields').append(html);
        });

        $(document).on('click','.removeBody',function(){
            $(this).closest('.row').remove();
        });

    })(jQuery);
</script>
@endpush
