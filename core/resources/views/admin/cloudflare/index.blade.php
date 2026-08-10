@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.cloudflare.update') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Cloudflare Email')</label>
                                    <input type="email" class="form-control" name="cloudflare_email" id="cloudflare_email" value="{{ @$settings->cloudflare_email }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Cloudflare API Key')</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="cloudflare_api_key" id="cloudflare_api_key" value="{{ @$settings->cloudflare_api_key }}" required>
                                        <button type="button" class="btn btn--info input-group-text" id="scanBtn">@lang('Scan Zones')</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Cloudflare Zone ID')</label>
                                    <input type="text" class="form-control" name="cloudflare_zone_id" id="cloudflare_zone_id" value="{{ @$settings->cloudflare_zone_id }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Scan Result Modal --}}
    <div id="scanModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Select Cloudflare Zone')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Available Zones')</label>
                        <select class="form-control" id="zoneSelect">
                            <option value="">@lang('Select a zone')</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--primary" id="applyZoneBtn">@lang('Apply Zone ID')</button>
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function ($) {
            "use strict";
            $('#scanBtn').on('click', function () {
                var email = $('#cloudflare_email').val();
                var apiKey = $('#cloudflare_api_key').val();

                if (!email || !apiKey) {
                    notify('error', 'Please enter Email and API Key first');
                    return;
                }

                var btn = $(this);
                btn.text('Scanning...').attr('disabled', true);

                $.ajax({
                    url: "{{ route('admin.cloudflare.scan') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        cloudflare_email: email,
                        cloudflare_api_key: apiKey
                    },
                    success: function (response) {
                        btn.text('Scan Zones').attr('disabled', false);
                        if (response.success) {
                            var options = '<option value="">@lang('Select a zone')</option>';
                            $.each(response.zones, function (index, zone) {
                                options += `<option value="${zone.id}">${zone.name}</option>`;
                            });
                            $('#zoneSelect').html(options);
                            $('#scanModal').modal('show');
                        } else {
                            notify('error', response.message);
                        }
                    },
                    error: function () {
                        btn.text('Scan Zones').attr('disabled', false);
                        notify('error', 'Something went wrong');
                    }
                });
            });

            $('#applyZoneBtn').on('click', function () {
                var zoneId = $('#zoneSelect').val();
                if (zoneId) {
                    $('#cloudflare_zone_id').val(zoneId);
                    $('#scanModal').modal('hide');
                    notify('success', 'Zone ID applied');
                } else {
                    notify('error', 'Please select a zone');
                }
            });
        })(jQuery);
    </script>
@endpush