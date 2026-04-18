@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Email')</th>
                                    <th>@lang('Role')</th>
                                    <th>@lang('Status')</th>
                                    @can(['owner.staff.*'])
                                        <th>@lang('Action')</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($allStaff as $staff)
                                    <tr>
                                        <td>{{ $staff->fullname }}</td>
                                        <td>{{ $staff->email }}</td>
                                        <td>
                                            @if ($staff->role)
                                                {{ $staff->role->name }}
                                            @else
                                                @lang('Super Vendor')
                                            @endif
                                        </td>

                                        <td>
                                            @php
                                                echo $staff->statusBadge;
                                            @endphp
                                        </td>
                                        @can(['owner.staff.*'])
                                            <td>
                                                <div class="button--group">
                                                    @if ($staff->id > 1)
                                                        @can('owner.staff.save')
                                                            <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Update Staff')" data-resource="{{ $staff }}" type="button">
                                                                <i class="la la-pencil"></i>@lang('Edit')
                                                            </button>
                                                        @endcan
                                                        @can('owner.staff.status')
                                                            @if ($staff->status)
                                                                <button class="btn btn-sm confirmationBtn btn-outline--danger" data-action="{{ route('owner.staff.status', $staff->id) }}" data-question="@lang('Are you sure to ban this staff?')" type="button">
                                                                    <i class="las la-user-alt-slash"></i>@lang('Ban')
                                                                </button>
                                                            @else
                                                                <button class="btn btn-sm confirmationBtn btn-outline--success" data-action="{{ route('owner.staff.status', $staff->id) }}" data-question="@lang('Are you sure to unban this staff?')" type="button">
                                                                    <i class="las la-user-check"></i>@lang('Unban')
                                                                </button>
                                                            @endif
                                                        @endcan
                                                        @can('owner.staff.login')
                                                            <a class="btn btn-sm btn-outline--dark" href="{{ route('owner.staff.login', $staff->id) }}" target="_blank">
                                                                <i class="las la-sign-in-alt"></i>@lang('Login')
                                                            </a>
                                                        @endcan
                                                    @endif
                                                </div>
                                            </td>
                                        @endcan
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($allStaff->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($allStaff) }}

                    </div>
                @endif
            </div>
        </div>
    </div>
    <x-confirmation-modal />

    @can('owner.staff.save')
        <!-- Create Update Modal -->
        <div class="modal fade" id="cuModal">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"></h5>
                        <button aria-label="Close" class="close" data-bs-dismiss="modal" type="button">
                            <i class="las la-times"></i>
                        </button>
                    </div>

                    <form action="{{ route('owner.staff.save') }}" method="POST">
                        @csrf
                        <div class="modal-body px-lg-4 py-lg-4">
                            <div class="row gy-4">
                                <div class="col-lg-6 border-end">
                                    <h5 class="mb-4 border-bottom pb-2 text--primary"><i class="las la-user-tie me-2"></i>@lang('Personal & Employment Details')</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>@lang('First Name')</label>
                                                <input class="form-control" name="firstname" required type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>@lang('Last Name')</label>
                                                <input class="form-control" name="lastname" required type="text">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>@lang('Email')</label>
                                        <input class="form-control" name="email" required type="email">
                                    </div>

                                    <div class="form-group">
                                        <label>@lang('Role')</label>
                                        <select class="form-control" name="role_id" required>
                                            <option disabled selected value="">@lang('Select One')</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>@lang('HRM Department')</label>
                                                <select class="form-control" name="hrm_department_id">
                                                    <option value="">@lang('Select One')</option>
                                                    @foreach ($departments as $department)
                                                        <option value="{{ $department->id }}">{{ $department->department_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>@lang('HRM Position')</label>
                                                <select class="form-control" name="hrm_position_id">
                                                    <option value="">@lang('Select One')</option>
                                                    @foreach ($positions as $position)
                                                        <option value="{{ $position->id }}">{{ $position->position_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>@lang('Password')</label>
                                        <div class="input-group">
                                            <input class="form-control" name="password" required type="text">
                                            <button class="input-group-text generatePassword" type="button">@lang('Generate')</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 ps-lg-4">
                                    <h5 class="mb-4 border-bottom pb-2 text--primary"><i class="las la-shekel-sign me-2"></i>@lang('Access Configuration')</h5>
                                    
                                    <div class="form-group mb-4">
                                        <label class="fw-bold fs-6">@lang('Job Configuration & Access Limits')</label>
                                        <div class="p-3 bg-light rounded shadow-sm border">
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="singleModeToggle" name="single_business_mode_locked">
                                                <label class="form-check-label fw-bold" for="singleModeToggle">@lang('Bind to Single Business Model Only')</label>
                                                <div class="text-muted small">@lang('Staff will only see chosen module, no topnav switcher.')</div>
                                            </div>
                                            
                                            <div id="businessModesContainer">
                                                <label class="d-block mb-2 mt-3 fw-bold text-muted small text-uppercase">@lang('Allowed Business Models')</label>
                                                <div class="d-flex flex-wrap gap-2 bm-pill-container">
                                                    @foreach($ownerModes as $mode)
                                                        <div class="bm-pill-item">
                                                            <input type="checkbox" name="business_modes[]" value="{{ $mode }}" id="mode_{{ $mode }}" class="bm-check d-none">
                                                            <label for="mode_{{ $mode }}" class="bm-pill-label">
                                                                <i class="las {{ $mode == 'hotel' ? 'la-hotel' : ($mode == 'restaurant' ? 'la-utensils' : 'la-briefcase') }} me-1"></i>
                                                                {{ ucfirst($mode) }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="fw-bold">@lang('Allowed Properties')</label>
                                        <p class="text-muted small mb-3">@lang('Automatically filtered based on active business models.')</p>
                                        <select class="form-control select2-basic" name="allowed_hotel_ids[]" id="allowedHotelsSelect" multiple>
                                            @foreach($hotels as $hotel)
                                                <option value="{{ $hotel->id }}" data-business-type="{{ $hotel->business_type }}">{{ $hotel->name }} ({{ ucfirst($hotel->business_type) }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer px-lg-4">
                            <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan
@endsection

@push('style')
<style>
    .bm-pill-container {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .bm-pill-label {
        padding: 8px 16px;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 30px;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-block;
        user-select: none;
        font-weight: 500;
        font-size: 0.9rem;
        color: #555;
    }
    .bm-check:checked + .bm-pill-label {
        background: #4634ff;
        color: #fff;
        border-color: #4634ff;
        box-shadow: 0 4px 8px rgba(70, 52, 255, 0.2);
    }
    .bm-pill-label:hover {
        border-color: #4634ff;
        color: #4634ff;
    }
    .bm-check:checked + .bm-pill-label:hover {
        color: #fff;
    }
    
    .select2-container--default .select2-selection--multiple {
        border: 1px solid #ced4da;
        border-radius: 4px;
        min-height: 45px;
        padding-top: 4px;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #4634ff;
    }
    
    @media (max-width: 991px) {
        .col-lg-6.border-end {
            border-end: 0 !important;
            border-bottom: 1px solid #ddd;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
    }
</style>
@endpush

@push('breadcrumb-plugins')
    <x-search-form placeholder="Username" />
    <!-- Modal Trigger Button -->
    @can('owner.staff.save')
        <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Staff')" type="button">
            <i class="las la-plus"></i>@lang('Add New')
        </button>
    @endcan
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            
            // Initialize Select2
            function initSelect2() {
                $('.select2-basic').select2({
                    dropdownParent: $('#cuModal'),
                    placeholder: "@lang('Select Properties')"
                });
            }

            $('.generatePassword').on('click', function() {
                $(this).siblings('[name=password]').val(generatePassword());
            });

            $('.cuModalBtn').on('click', function() {
                let passwordField = $('#cuModal').find($('[name=password]'));
                let label = passwordField.parents('.form-group').find('label');
                
                // Initialize Select2 if not already
                initSelect2();
                
                if ($(this).data('resource')) {
                    let resource = $(this).data('resource');
                    passwordField.removeAttr('required');
                    label.removeClass('required');
                    
                    // Set single mode toggle
                    $('#singleModeToggle').prop('checked', !!resource.single_business_mode_locked).trigger('change');

                    // Set business modes (Pills)
                    $('.bm-check').prop('checked', false);
                    let staffModes = [];
                    if (resource.business_modes) {
                         if (typeof resource.business_modes === 'string') {
                             try { staffModes = JSON.parse(resource.business_modes); } catch(e) {}
                         } else if (Array.isArray(resource.business_modes)) {
                             staffModes = resource.business_modes;
                         }
                    }
                    staffModes.forEach(mode => {
                        $(`#mode_${mode}`).prop('checked', true);
                    });
                    
                    updatePropertyOptions();

                    // Set allowed hotels (Select2)
                    if (resource.allowed_hotel_ids) {
                        let allowedIds = [];
                        if (typeof resource.allowed_hotel_ids === 'string') {
                            try { allowedIds = JSON.parse(resource.allowed_hotel_ids); } catch (e) {
                                console.error('Failed to parse allowed_hotel_ids', e);
                            }
                        } else if (Array.isArray(resource.allowed_hotel_ids)) {
                            allowedIds = resource.allowed_hotel_ids;
                        }
                        $('#allowedHotelsSelect').val(allowedIds).trigger('change');
                    } else {
                         $('#allowedHotelsSelect').val([]).trigger('change');
                    }
                } else {
                    passwordField.attr('required', 'required');
                    label.addClass('required');
                    
                    $('#singleModeToggle').prop('checked', false).trigger('change');
                    $('.bm-check').prop('checked', false);
                    $('#allowedHotelsSelect').val([]).trigger('change');
                    updatePropertyOptions();
                }
            });

            // Handle UI changes for single Mode
            $('#singleModeToggle').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#bmLabelSelect').text("@lang('Select Specific Business Model')");
                    // If multiple are checked, keep only first one
                    let checked = $('.bm-check:checked');
                    if (checked.length > 1) {
                        checked.slice(1).prop('checked', false);
                    }
                } else {
                    $('#bmLabelSelect').text("@lang('Allowed Business Models')");
                }
                updatePropertyOptions();
            });

            // Pill clicks
            $('.bm-check').on('change', function() {
                if ($('#singleModeToggle').is(':checked')) {
                    if ($(this).is(':checked')) {
                        $('.bm-check').not(this).prop('checked', false);
                    }
                }
                updatePropertyOptions();
            });

            // Dynamically filter properties based on chosen modes
            function updatePropertyOptions() {
                let selectedModes = [];
                $('.bm-check:checked').each(function() {
                    selectedModes.push($(this).val());
                });
                
                $('#allowedHotelsSelect option').each(function() {
                     let pType = $(this).data('business-type');
                     if(selectedModes.length === 0 || selectedModes.includes(pType)) {
                         $(this).prop('disabled', false);
                     } else {
                         $(this).prop('disabled', true);
                         $(this).prop('selected', false);
                     }
                });
                
                // Refresh Select2 to reflect disabled states
                $('#allowedHotelsSelect').select2({
                    dropdownParent: $('#cuModal'),
                    placeholder: "@lang('Select Properties')"
                });
            }

            function generatePassword(length = 12) {
                let charset = \"abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+<>?/\";
                let password = '';
                for (var i = 0, n = charset.length; i < length; ++i) {
                    password += charset.charAt(Math.floor(Math.random() * n));
                }
                return password;
            }
        })(jQuery);
    </script>
@endpush
