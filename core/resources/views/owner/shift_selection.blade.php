@extends('owner.layouts.master')
@section('content')
    <div class="page-wrapper default-version">
        <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="card shadow-lg border-0 w-100" style="max-width: 500px; border-radius: 15px;">
                <div class="card-header bg--primary text-white text-center py-4" style="border-radius: 15px 15px 0 0;">
                    <h3 class="mb-0 text-white">@lang('Start Your Shift')</h3>
                    <p class="mb-0 mt-2 text-white-50">@lang('Select your business module and property.')</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('owner.shift.start') }}" method="POST" id="shiftForm">
                        @csrf
                        
                        <div class="form-group mb-4">
                            <label class="fw-bold mb-2">@lang('Select Business Module') <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-2" id="moduleContainer">
                                @foreach($businessModes as $mode)
                                    @php
                                        $icon = 'la-briefcase';
                                        if($mode == 'hotel') $icon = 'la-hotel';
                                        if($mode == 'resort') $icon = 'la-umbrella-beach';
                                        if($mode == 'restaurant') $icon = 'la-utensils';
                                        if($mode == 'bar') $icon = 'la-glass-martini';
                                        if($mode == 'banquet') $icon = 'la-glass-cheers';
                                    @endphp
                                    <div class="position-relative">
                                        <input type="radio" class="btn-check module-radio" name="business_mode" id="btn-{{ $mode }}" value="{{ $mode }}" autocomplete="off" required>
                                        <label class="btn btn-outline-primary d-flex align-items-center px-4 py-2" for="btn-{{ $mode }}">
                                            <i class="las {{ $icon }} fs-4 me-2"></i> {{ ucfirst($mode) }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="fw-bold mb-2">@lang('Select Property / Hotel') <span class="text-danger">*</span></label>
                            <select name="hotel_id" class="form-control form-select-lg" id="propertySelect" required>
                                <option value="" selected disabled>@lang('Select module first...')</option>
                                @foreach($hotels as $hotel)
                                    <option value="{{ $hotel->id }}" data-module="{{ $hotel->business_type }}" style="display:none;">
                                        {{ $hotel->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="d-flex flex-wrap gap-2">
                             <button type="submit" class="btn btn--primary btn-lg flex-fill text-nowrap" id="startShiftBtn" disabled>
                                 <i class="las la-clock me-2"></i> @lang('Clock In')
                             </button>
                             <a href="{{ route('owner.logout') }}" class="btn btn-outline-danger flex-fill text-nowrap">
                                 <i class="las la-sign-out-alt me-2"></i> @lang('Cancel')
                             </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    (function($) {
        "use strict";

        // Auto-select logic if single mode locked
        let isLocked = {{ $owner->single_business_mode_locked ? 'true' : 'false' }};
        let modes = @json($businessModes);

        if(isLocked && modes.length > 0) {
            $('#btn-' + modes[0]).prop('checked', true).trigger('change');
            $('#moduleContainer input.module-radio').not(':checked').parent().hide();
        }

        // Filtering hotels
        $('.module-radio').on('change', function() {
            let selectedMode = $(this).val();
            let selectBox = $('#propertySelect');
            
            // reset selection
            selectBox.val('');
            $('#startShiftBtn').prop('disabled', true);
            
            // show matching options
            let count = 0;
            selectBox.find('option[data-module]').each(function() {
                if ($(this).data('module') === selectedMode) {
                    $(this).show();
                    count++;
                } else {
                    $(this).hide();
                }
            });

            if(count > 0) {
                selectBox.find('option:first-child').text('@lang("Select your property...")');
            } else {
                selectBox.find('option:first-child').text('@lang("No properties available for this module.")');
            }
        });

        $('#propertySelect').on('change', function() {
            if($(this).val()) {
                $('#startShiftBtn').prop('disabled', false);
            }
        });

        // if radio is already checked (from locked), trigger change
        if($('.module-radio:checked').length > 0) {
            $('.module-radio:checked').trigger('change');
        }

    })(jQuery);
</script>
@endpush
