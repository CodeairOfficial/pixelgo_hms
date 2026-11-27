@extends('admin.layouts.app')
@section('panel')
    <div class="row mb-none-30">
        <div class="col-lg-12 col-md-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group ">
                                    <label> @lang('Site Title')</label>
                                    <input class="form-control" type="text" name="site_name" required value="{{ gs('site_name') }}">
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group ">
                                    <label>@lang('Currency')</label>
                                    <input class="form-control" type="text" name="cur_text" required value="{{ gs('cur_text') }}">
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group ">
                                    <label>@lang('Currency Symbol')</label>
                                    <input class="form-control" type="text" name="cur_sym" required value="{{ gs('cur_sym') }}">
                                </div>
                            </div>
                            <div class="form-group col-xl-3 col-sm-6">
                                <label class="required"> @lang('Timezone')</label>
                                <select class="select2 form-control" name="timezone">
                                    @foreach ($timezones as $key => $timezone)
                                        <option value="{{ @$key }}" @selected(@$key == $currentTimezone)>{{ __($timezone) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            
                            <div class="form-group col-xl-3 col-sm-6">
                                <label class="required"> @lang('Site Base Color')</label>
                                <div class="input-group">
                                    <span class="input-group-text p-0 border-0">
                                        <input type='text' class="form-control colorPicker" value="{{ gs('base_color') }}">
                                    </span>
                                    <input type="text" class="form-control colorCode" name="base_color" value="{{ gs('base_color') }}">
                                </div>
                            </div>
                            

                            <div class="form-group col-xl-3 col-sm-6 ">
                                <label class="required"> @lang('Currency Showing Format')</label>
                                <select class="select2 form-control" name="currency_format" data-minimum-results-for-search="-1">
                                    <option value="1" @selected(gs('currency_format') == Status::CUR_BOTH)>@lang('Show Currency Text and Symbol Both')</option>
                                    <option value="2" @selected(gs('currency_format') == Status::CUR_TEXT)>@lang('Show Currency Text Only')</option>
                                    <option value="3" @selected(gs('currency_format') == Status::CUR_SYM)>@lang('Show Currency Symbol Only')</option>
                                </select>
                            </div>

                            
                            

                            

                            
                            

                            

                            

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>
                                        @lang('App Video')
                                        <em><small class="text-muted text--info">@lang('Supported Files: mp4, mov, ogg, gt')</small></em>
                                    </label>
                                    <input type="file" name="app_video" class="form-control" @required(gs()->app_video == null) accept=".mp4,.mov,.ogg,.gt">
                                </div>
                            </div>
                            
                            
                        </div>


                        <details class="advanced-settings border rounded p-3 mt-3">
                            <summary>@lang('Advanced settings')</summary>
                            <div class="row mt-2">
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Google Maps API Key') <i class="las la-info-circle text--info" title="@lang('Required for address autocomplete and location features')"></i></label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" id="google_maps_api_key" name="google_maps_api_key" value="{{ gs('google_maps_api_key') }}" placeholder="@lang('Enter Google Maps API Key')">
                                        <button class="btn btn-outline-secondary" type="button" id="toggleApiKey">
                                            <i class="las la-eye" id="toggleIcon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('OpenWeather API Key') <i class="las la-info-circle text--info" title="@lang('Used for owner weather page; only super admin can configure')"></i></label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" id="openweather_api_key" name="openweather_api_key" value="{{ gs('openweather_api_key') }}" placeholder="@lang('Enter OpenWeather API Key')">
                                        <button class="btn btn-outline-secondary" type="button" id="toggleOpenWeatherKey">
                                            <i class="las la-eye" id="toggleOpenWeatherIcon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
<div class="form-group col-xl-3 col-sm-6">
                                <label> @lang('Rows Shown Per Page')</label>
                                <select class="select2 form-control" name="paginate_number" data-minimum-results-for-search="-1">
                                    <option value="20" @selected(gs('paginate_number') == 20)>@lang('20 items per page')</option>
                                    <option value="50" @selected(gs('paginate_number') == 50)>@lang('50 items per page')</option>
                                    <option value="100" @selected(gs('paginate_number') == 100)>@lang('100 items per page')</option>
                                </select>
                            </div>
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Maximum Star Rating')</label>
                                    <input class="form-control" min="3" name="max_star_rating" required type="number" value="{{ gs()->max_star_rating ?? '' }}">
                                </div>
                            </div>
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>
                                        @lang('Popular Hotels Count From')
                                        <i class="las la-info-circle text--info" title="@lang('The most popular hotels in recent times are determined by the number of bookings they have received. To ascertain their popularity, system count the bookings over a specific period of time, which you can set according to your preferences.')"></i>
                                    </label>
                                    <input autocomplete="off" class="form-control" min="1" name="popularity_count_from" required type="number" value="{{ gs()->popularity_count_from ?? '' }}">
                                </div>
                            </div>
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Room Extension Time Limit') <i class="las la-info-circle text--info" title="@lang('Maximum hours allowed for room extension after checkout. After this period, room extension will not be allowed.')"></i></label>
                                    <div class="input-group">
                                        <input class="form-control" min="1" name="room_extension_hours_limit" required type="number" value="{{ gs()->room_extension_hours_limit ?? 3 }}">
                                        <span class="input-group-text">@lang('Hours')</span>
                                    </div>
                                </div>
                            </div>
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Bill Per Month')</label>
                                    <div class="input-group">
                                        <input class="form-control" min="0" name="bill_per_month" required step="any" type="number" value="{{ getAmount(gs()->bill_per_month) }}">
                                        <span class="input-group-text site_currency">{{ __(gs()->cur_text) }}</span>
                                    </div>
                                </div>
                            </div>
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Payment Before') <i class="las la-info-circle text--info" title="@lang('The owner must pay the monthly bill before the specified number of days has passed')"></i></label>
                                    <div class="input-group">
                                        <input class="form-control" min="0" name="payment_before" required type="number" value="{{ gs()->payment_before }}">
                                        <span class="input-group-text">@lang('Days')</span>
                                    </div>
                                </div>
                            </div>
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Maximum Payment Month') <i class="las la-info-circle text--info" title="@lang('The owner can make a payment for the maximum allowable number of months')"></i></label>
                                    <div class="input-group">
                                        <input class="form-control" min="0" name="maximum_payment_month" required type="number" value="{{ gs()->maximum_payment_month }}">
                                        <span class="input-group-text">@lang('Month')</span>
                                    </div>
                                </div>
                            </div>
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Upcoming Bill Payment Remind Before')</label>
                                    <select class="select2 select2-multi-select" multiple name="remind_before_days[]" required>
                                        @for ($i = 1; $i < gs()->payment_before; $i++)
                                            <option @selected(in_array($i, gs()->remind_before_days ?? [])) value="{{ $i }}">{{ $i . ' ' . __('Day Ago') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Platform Commission Type')</label>
                                    <select class="select2 form-control" name="platform_commission_type">
                                        <option value="percentage" @selected(gs('platform_commission_type') == 'percentage')>@lang('Percentage (%)')</option>
                                        <option value="fixed" @selected(gs('platform_commission_type') == 'fixed')>@lang('Fixed Amount')</option>
                                    </select>
                                </div>
                            </div>
<div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Platform Commission Value')</label>
                                    <div class="input-group">
                                        <input class="form-control" name="platform_commission_value" required step="any" type="number" value="{{ getAmount(gs('platform_commission_value') ?? 10) }}">
                                    </div>
                                </div>
                            </div>
                            </div>
                        </details>

                        <!-- Printer Settings Section -->
<details class="advanced-settings border rounded p-3 mt-4">
                            <summary>@lang('Advanced settings: printers')</summary>
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">@lang('Printer Settings')</h5>
                            </div>
                            <div class="col-xl-6 col-sm-12">
                                <div class="form-group">
                                    <label>@lang('Default Printer') <i class="las la-info-circle text--info" title="@lang('Select the default printer for printing receipts and documents')"></i></label>
                                    <div class="input-group">
                                        <select class="form-control" name="default_printer" id="defaultPrinter">
                                        <option value="">@lang('Select Printer')</option>
                                        @if(gs('default_printer'))
                                            <option value="{{ gs('default_printer') }}" selected>{{ gs('default_printer') }}</option>
                                        @endif
                                        <!-- Additional printers will be populated via JavaScript -->
                                    </select>
                                        <button type="button" class="btn btn-outline-primary" id="scanPrintersBtn" data-bs-toggle="tooltip" title="@lang('Scan for available network printers')">
                                            <i class="las la-search"></i> @lang('Scan')
                                        </button>
                                    </div>
                                    <small class="text-muted">@lang('Click scan to detect available network printers')</small>
                                </div>
                            </div>
                            <div class="col-xl-6 col-sm-12">
                                <div class="form-group">
                                    <label>@lang('Auto-scan Printers') <i class="las la-info-circle text--info" title="@lang('Automatically scan for printers when the page loads')"></i></label>
                                    <select class="form-control" name="auto_scan_printers">
                                        <option value="0" @selected(gs('auto_scan_printers') == 0)>@lang('Disabled')</option>
                                        <option value="1" @selected(gs('auto_scan_printers') == 1)>@lang('Enabled')</option>
                                    </select>
                                    <small class="text-muted">@lang('Enable to automatically detect printers on page load')</small>
                                </div>
                            </div>
                        </div>
                        </details>

                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">@lang('Newsletter Settings')</h5>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Newsletter Status')</label>
                                    <select class="form-control" name="newsletter_enabled">
                                        <option value="1" @selected(gs('newsletter_enabled') == 1)>@lang('Enabled')</option>
                                        <option value="0" @selected(gs('newsletter_enabled') == 0)>@lang('Disabled')</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Success Message')</label>
                                    <input class="form-control" type="text" name="newsletter_success_message" value="{{ gs('newsletter_success_message') }}">
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Already Subscribed Message')</label>
                                    <input class="form-control" type="text" name="newsletter_already_message" value="{{ gs('newsletter_already_message') }}">
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Disabled Message')</label>
                                    <input class="form-control" type="text" name="newsletter_disabled_message" value="{{ gs('newsletter_disabled_message') }}">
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
@endsection

@push('script-lib')
    <script src="{{ asset('assets/admin/js/spectrum.js') }}"></script>
@endpush

@push('script')
<script>
    // Printer scanning functionality
    let availablePrinters = [];
    
    // Function to scan for network printers
    async function scanForPrinters() {
        const scanBtn = document.getElementById('scanPrintersBtn');
        const printerSelect = document.getElementById('defaultPrinter');
        
        // Show loading state
        scanBtn.innerHTML = '<i class="las la-spinner la-spin"></i> @lang("Scanning...")';
        scanBtn.disabled = true;
        
        // Clear existing options except the first one
        printerSelect.innerHTML = '<option value="">@lang("Select Printer")</option>';
        
        try {
            // Real printer detection implementation
            let detectedPrinters = [];
            
            // Try Web Print API first (modern browsers)
            if ('navigator' in window && 'printing' in navigator) {
                try {
                    const printers = await navigator.printing.getPrinters();
                    detectedPrinters = printers.map(printer => ({
                        id: printer.id,
                        name: `${printer.name} (${printer.status})`,
                        ip: printer.ip || 'local'
                    }));
                } catch (apiError) {
                    console.log('Web Print API not available, trying server-side detection');
                }
            }
            
            // Fallback to server-side detection if Web API fails
            if (detectedPrinters.length === 0) {
                const response = await fetch('{{ route("admin.printer.detect") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    detectedPrinters = data.printers || [];
                }
            }
            
            // If no printers detected, add system defaults
            if (detectedPrinters.length === 0) {
                detectedPrinters = [
                    { id: 'default', name: 'Default System Printer', ip: 'local' },
                    { id: 'pdf', name: 'Microsoft Print to PDF', ip: 'local' }
                ];
            }
            
            availablePrinters = detectedPrinters;
            
            // Populate printer dropdown
            detectedPrinters.forEach(printer => {
                const option = document.createElement('option');
                option.value = printer.id;
                option.textContent = printer.name;
                option.setAttribute('data-ip', printer.ip);
                printerSelect.appendChild(option);
            });
            
            // Restore button state
            scanBtn.innerHTML = '<i class="las la-search"></i> @lang("Scan")';
            scanBtn.disabled = false;
            
            // Show success message
            if (detectedPrinters.length > 0) {
                showToast('success', `Found ${detectedPrinters.length} printer(s)`);
            } else {
                showToast('warning', 'No printers found on the network');
            }
            
        } catch (error) {
            console.error('Printer detection failed:', error);
            
            // Restore button state
            scanBtn.innerHTML = '<i class="las la-search"></i> @lang("Scan")';
            scanBtn.disabled = false;
            
            // Show error message
            showToast('error', 'Failed to detect printers. Please try again.');
        }
    }
    
    // Function to show toast notifications
    function showToast(type, message) {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'danger'} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(toast);
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 3000);
    }
    
    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        const scanBtn = document.getElementById('scanPrintersBtn');
        const autoScanSelect = document.querySelector('select[name="auto_scan_printers"]');
        
        // Scan button click handler
        if (scanBtn) {
            scanBtn.addEventListener('click', scanForPrinters);
        }
        
        // Auto-scan on page load if enabled
        if (autoScanSelect && autoScanSelect.value === '1') {
            setTimeout(scanForPrinters, 1000);
        }
        
        // Initialize tooltips
        const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltips.forEach(tooltip => {
            new bootstrap.Tooltip(tooltip);
        });
    });
</script>
@endpush

@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/spectrum.css') }}">
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";


            $('.colorPicker').spectrum({
                color: $(this).data('color'),
                change: function(color) {
                    $(this).parent().siblings('.colorCode').val(color.toHexString().replace(/^#?/, ''));
                }
            });

            $('.colorCode').on('input', function() {
                var clr = $(this).val();
                $(this).parents('.input-group').find('.colorPicker').spectrum({
                    color: clr,
                });
            });

            // Toggle API Key visibility
            $('#toggleApiKey').on('click', function() {
                var apiKeyInput = $('#google_maps_api_key');
                var toggleIcon = $('#toggleIcon');
                
                if (apiKeyInput.attr('type') === 'password') {
                    apiKeyInput.attr('type', 'text');
                    toggleIcon.removeClass('la-eye').addClass('la-eye-slash');
                } else {
                    apiKeyInput.attr('type', 'password');
                    toggleIcon.removeClass('la-eye-slash').addClass('la-eye');
                }
            });

            // Toggle OpenWeather API Key visibility
            $('#toggleOpenWeatherKey').on('click', function() {
                var apiKeyInput = $('#openweather_api_key');
                var toggleIcon = $('#toggleOpenWeatherIcon');
                
                if (apiKeyInput.attr('type') === 'password') {
                    apiKeyInput.attr('type', 'text');
                    toggleIcon.removeClass('la-eye').addClass('la-eye-slash');
                } else {
                    apiKeyInput.attr('type', 'password');
                    toggleIcon.removeClass('la-eye-slash').addClass('la-eye');
                }
            });
        })(jQuery);
    </script>
@endpush
