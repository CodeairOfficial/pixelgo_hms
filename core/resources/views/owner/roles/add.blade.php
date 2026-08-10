@extends('owner.layouts.app')
@section('panel')
    <form action="{{ route('owner.roles.save', @$role->id) }}" method="post">
        @csrf
        <div class="row gy-4">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">@lang('Role Name')</label>
                                    <input class="form-control" name="name" type="text" value="{{ old('name', @$role->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Role Template (Predefined)')</label>
                                    <select class="form-select" id="roleTemplate">
                                        <option value="">@lang('Custom Role')</option>
                                        <option value="additional_owner">@lang('Additional Hotel Owner')</option>
                                        <option value="hotel_manager">@lang('Hotel Manager')</option>
                                        <option value="financial_manager">@lang('Financial Manager')</option>
                                        <option value="reception">@lang('Receptionist')</option>
                                        <option value="housekeeping">@lang('Housekeeping')</option>
                                        <option value="restaurant_manager">@lang('Restaurant Manager')</option>
                                        <option value="kitchen_chef">@lang('Kitchen Chef')</option>
                                        <option value="pos_operator">@lang('POS Operator')</option>
                                    </select>
                                    <small class="text-muted">@lang('Select a template to auto-fill permissions')</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">@lang('Set Permissions')</h5>
                        <button type="button" class="btn btn-sm btn-outline--primary" id="selectAll">@lang('Select All')</button>
                    </div>
                    <div class="card-body">
                        <div class="">
                            <div class="row gy-4">
                                @foreach ($permissionGroups as $key => $permissionGroup)
                                    <div class="col-12">
                                        <div class="permission-item">
                                            <div class="row gy-2 align-items-center">
                                                <div class="col-sm-3">
                                                    <h6 class="mb-0">{{ $key }}</h6>
                                                </div>
                                                <div class="col-sm-9">
                                                    <div class="d-flex flex-wrap gap-3">
                                                        @foreach ($permissionGroup as $permission)
                                                            <div class="custom-control custom-checkbox form-check-primary">
                                                                <input class="custom-control-input permission-check" 
                                                                       id="customCheck{{ $permission->id }}" 
                                                                       name="permissions[]" 
                                                                       type="checkbox" 
                                                                       value="{{ $permission->id }}"
                                                                       data-code="{{ $permission->code }}"
                                                                       data-group="{{ $key }}">
                                                                <label class="custom-control-label" for="customCheck{{ $permission->id }}">{{ $permission->name }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @can('owner.roles.save')
                <div class="col-lg-12">
                    <button class="btn btn--primary h-45 w-100" type="submit">@lang('Submit')</button>
                </div>
            @endcan
        </div>
    </form>
@endsection

@push('style')
    <style>
        .permission-item {
            background: #fafafa;
            border: 1px solid #f7f7f7;
            padding: 1rem;
            border-radius: 5px;
        }
        .permission-item:hover {
            background: #f0f4f8;
            border-color: #dbeafe;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            // Initialize existing permissions
            @isset($permissions)
                const savedPermissions = @json($permissions);
                if (Array.isArray(savedPermissions)) {
                    savedPermissions.forEach(id => {
                        $(`#customCheck${id}`).prop('checked', true);
                    });
                }
            @endif

            // Select All Toggle
            $('#selectAll').on('click', function() {
                const checkboxes = $('.permission-check');
                const allChecked = checkboxes.length === checkboxes.filter(':checked').length;
                checkboxes.prop('checked', !allChecked);
                $(this).text(allChecked ? '@lang('Select All')' : '@lang('Deselect All')');
            });

            // Role Templates Logic
            const templates = {
                'additional_owner': ['owner.*'], // All
                'hotel_manager': [
                    'owner.hotels.*', 'owner.hotel.setting.*', 'owner.hotel.room.*', 'owner.hotel.room.type.*', 
                    'owner.booking.*', 'owner.manage.booking.*', 'owner.housekeeping.*', 
                    'owner.staff.*', 'owner.report.*', 'owner.pricing.*', 'owner.dashboard'
                ],
                'financial_manager': [
                    'owner.payment.*', 'owner.withdraw.*', 'owner.deposit.*', 'owner.report.*', 'owner.chart.*', 'owner.dashboard'
                ],
                'reception': [
                    'owner.booking.*', 'owner.book.room.*', 'owner.manage.booking.*', 'owner.dashboard' 
                ],
                'housekeeping': [
                    'owner.housekeeping.*', 'owner.cleaning.*', 'owner.maintenance.*'
                ],
                'restaurant_manager': [
                    'owner.restaurant.*', 'owner.restaurant.pos.*', 'owner.report.*', 'owner.dashboard'
                ],
                'kitchen_chef': [
                    'owner.restaurant.kitchen.*', 'owner.restaurant.inventory.*', 'owner.restaurant.order.*'
                ],
                'pos_operator': [
                    'owner.restaurant.pos.*', 'owner.restaurant.order.*'
                ]
            };

            $('#roleTemplate').on('change', function() {
                const role = $(this).val();
                if (!role) return; // Keep current selection if "Custom" selected

                $('.permission-check').prop('checked', false); // Clear first

                if (role === 'additional_owner') {
                    $('.permission-check').prop('checked', true);
                } else {
                    const rules = templates[role] || [];
                    rules.forEach(rule => {
                        if (rule.includes('owner.')) {
                            // Match by specific code prefix
                            $(`input[data-code^="${rule}"]`).prop('checked', true);
                        } else {
                            // Match by Group Name
                            $(`input[data-group="${rule}"]`).prop('checked', true);
                        }
                    });
                }
            });

        })(jQuery);
    </script>
@endpush
