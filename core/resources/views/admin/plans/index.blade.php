@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Price')</th>
                                    <th>@lang('Duration')</th>
                                    <th>@lang('Max Hotels')</th>
                                    <th>@lang('Custom Domain')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plans as $plan)
                                    <tr>
                                        <td data-label="@lang('Name')">
                                            <span class="font-weight-bold">{{ __($plan->name) }}</span>
                                            @if($plan->is_trial)
                                                <span class="badge badge--info">@lang('Trial')</span>
                                            @endif
                                        </td>
                                        <td data-label="@lang('Price')">
                                            @if($plan->is_trial)
                                                <span class="badge badge--info">@lang('Free')</span>
                                            @else
                                                <span class="font-weight-bold">{{ showAmount($plan->price) }}</span>
                                            @endif
                                        </td>
                                        <td data-label="@lang('Duration')">
                                            {{ $plan->duration_days }} @lang('Days')
                                        </td>
                                        <td data-label="@lang('Max Hotels')">
                                            {{ $plan->max_hotels }}
                                        </td>
                                        <td data-label="@lang('Custom Domain')">
                                            @if($plan->allow_custom_domain)
                                                <span class="badge badge--success">@lang('Yes')</span>
                                            @else
                                                <span class="badge badge--danger">@lang('No')</span>
                                            @endif
                                        </td>
                                        <td data-label="@lang('Status')">
                                            @if($plan->is_active)
                                                <span class="badge badge--success">@lang('Active')</span>
                                            @else
                                                <span class="badge badge--warning">@lang('Inactive')</span>
                                            @endif
                                        </td>
                                        <td data-label="@lang('Action')">
                                            <button class="btn btn-sm btn--primary editBtn" 
                                                data-id="{{ $plan->id }}" 
                                                data-name="{{ $plan->name }}" 
                                                data-price="{{ getAmount($plan->price) }}" 
                                                data-duration="{{ $plan->duration_days }}" 
                                                data-max_hotels="{{ $plan->max_hotels }}"
                                                data-allow_custom_domain="{{ $plan->allow_custom_domain }}"
                                                data-allow_guest_site="{{ $plan->allow_guest_site }}"
                                                data-is_trial="{{ $plan->is_trial }}"
                                                data-trial_days="{{ $plan->trial_days }}"
                                                data-description="{{ $plan->description }}"
                                                data-features="{{ json_encode($plan->features) }}"
                                                data-hotel_features="{{ json_encode($plan->hotel_features) }}"
                                                data-restaurant_features="{{ json_encode($plan->restaurant_features) }}"
                                                data-integration_features="{{ json_encode($plan->integration_features) }}"
                                                data-action="{{ route('admin.plans.update', $plan->id) }}"
                                            >
                                                <i class="la la-pen"></i> @lang('Edit')
                                            </button>
                                            
                                            <button class="btn btn-sm btn--{{ $plan->is_active ? 'danger' : 'success' }} confirmationBtn"
                                                data-question="@lang('Are you sure to change the status of this plan?')"
                                                data-action="{{ route('admin.plans.status', $plan->id) }}">
                                                <i class="la la-{{ $plan->is_active ? 'eye-slash' : 'eye' }}"></i> 
                                                {{ $plan->is_active ? __('Disable') : __('Enable') }}
                                            </button>
                                        </td>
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
            </div>
        </div>
    </div>

    {{-- Add/Edit Modal --}}
    <div id="planModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add Plan')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.plans.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Free Trial Plan')</label>
                                    <input type="checkbox" data-width="100%" data-onstyle="success" data-offstyle="danger" data-bs-toggle="toggle" data-on="@lang('Yes')" data-off="@lang('No')" name="is_trial">
                                </div>
                            </div>
                            <div class="col-md-6 trial-days-wrapper" style="display: none;">
                                <div class="form-group">
                                    <label>@lang('Trial Days')</label>
                                    <input type="number" class="form-control" name="trial_days">
                                </div>
                            </div>
                            <div class="col-md-6 price-wrapper">
                                <div class="form-group">
                                    <label>@lang('Price')</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ $general->cur_sym }}</span>
                                        <input type="number" step="any" class="form-control" name="price">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Name')</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Duration (Days)')</label>
                                    <input type="number" class="form-control" name="duration_days" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Maximum Hotels')</label>
                                    <input type="number" class="form-control" name="max_hotels" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Custom Domain Support')</label>
                                    <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Allowed')" data-off="@lang('Not Allowed')" name="allow_custom_domain">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Guest Site Support')</label>
                                    <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Allowed')" data-off="@lang('Not Allowed')" name="allow_guest_site">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Hotel Operations')</label>
                                    <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Enabled')" data-off="@lang('Disabled')" name="hotel_features[]" value="all">
                                </div>
                            </div>
                            


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Restaurant Operations')</label>
                                    <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Enabled')" data-off="@lang('Disabled')" name="restaurant_features[]" value="all">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Integrations')</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="integration_features[]" value="google_maps" id="int_maps">
                                                <label class="form-check-label" for="int_maps">Google Maps</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="integration_features[]" value="weather" id="int_weather">
                                                <label class="form-check-label" for="int_weather">Weather</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="integration_features[]" value="whatsapp" id="int_whatsapp">
                                                <label class="form-check-label" for="int_whatsapp">WhatsApp</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Description')</label>
                                    <textarea class="form-control" name="description" rows="3"></textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Other Features (Manual List)')</label>
                                    <div class="feature-list">
                                        <!-- Features will be added here via JS -->
                                    </div>
                                    <button type="button" class="btn btn--sm btn--success addFeatureBtn mt-2">
                                        <i class="la la-plus"></i> @lang('Add Feature')
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary">@lang('Submit')</button>
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

<div id="featuresModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Features Pricing')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.features.save') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Code')</th>
                                    <th>@lang('Price')</th>
                                    <th>@lang('Enabled')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($features ?? [] as $feature)
                                <tr>
                                    <td>
                                        <input type="text" class="form-control" name="features[{{ $feature->id }}][name]" value="{{ $feature->name }}">
                                    </td>
                                    <td>{{ $feature->code }}</td>
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text">{{ $general->cur_sym }}</span>
                                            <input type="number" step="any" class="form-control" name="features[{{ $feature->id }}][price_amount]" value="{{ getAmount($feature->price_amount) }}">
                                        </div>
                                        @if($feature->code === 'add_hotel' && $feature->unit_label)
                                            <small class="text-muted ms-2">{{ $feature->unit_label }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <input type="checkbox" name="features[{{ $feature->id }}][enabled]" @if($feature->enabled) checked @endif>
                                    </td>
                                    <td></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn--sm btn--success mt-2 addAdminFeatureBtn">
                        <i class="la la-plus"></i> @lang('Add Feature')
                    </button>
                    <a href="{{ route('admin.features.history') }}" class="btn btn--secondary mt-2">@lang('View Purchase History')</a>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary">@lang('Save')</button>
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn--info featuresBtn"><i class="las la-list"></i> @lang('Features')</button>
    <button class="btn btn-sm btn--primary addBtn"><i class="las la-plus"></i> @lang('Add New')</button>
@endpush

@push('script')
    <script>
        (function ($) {
            "use strict";
            
            function addFeatureField(value = '', selector = '.feature-list', name = 'features[]') {
                var html = `
                    <div class="input-group mb-2 feature-item">
                        <input type="text" class="form-control" name="${name}" value="${value}" placeholder="@lang('Feature description')">
                        <button type="button" class="btn btn--danger removeFeatureBtn"><i class="la la-times"></i></button>
                    </div>
                `;
                $(selector).append(html);
            }

            $('.addFeatureBtn').on('click', function() { addFeatureField('', '.feature-list', 'features[]'); });

            $(document).on('click', '.removeFeatureBtn', function() {
                $(this).closest('.feature-item').remove();
            });

            $('input[name=is_trial]').on('change', function() {
                if($(this).is(':checked')) {
                    $('.trial-days-wrapper').show();
                    $('.price-wrapper').hide();
                    
                    // Enable all features for Free Trial
                    $('input[name=allow_custom_domain]').bootstrapToggle('on');
                    $('input[name=allow_guest_site]').bootstrapToggle('on');
                    $('input[name="hotel_features[]"]').bootstrapToggle('on');
                    $('input[name="restaurant_features[]"]').bootstrapToggle('on');
                    $('input[name="integration_features[]"]').prop('checked', true);
                } else {
                    $('.trial-days-wrapper').hide();
                    $('.price-wrapper').show();
                }
            });

            $('.addBtn').on('click', function () {
                var modal = $('#planModal');
                modal.find('.modal-title').text('@lang('Add Plan')');
                modal.find('form').attr('action', "{{ route('admin.plans.store') }}");
                modal.find('form')[0].reset();
                $('.feature-list').html('');
                
                // Reset toggles
                modal.find('input[type=checkbox][data-toggle=toggle]').bootstrapToggle('off');
                $('.trial-days-wrapper').hide();
                $('.price-wrapper').show();
                
                modal.modal('show');
            });

            $('.editBtn').on('click', function () {
                var modal = $('#planModal');
                modal.find('.modal-title').text('@lang('Edit Plan')');
                var action = $(this).data('action');
                modal.find('form').attr('action', action);
                modal.find('input[name=name]').val($(this).data('name'));
                modal.find('input[name=price]').val($(this).data('price'));
                modal.find('input[name=duration_days]').val($(this).data('duration'));
                modal.find('input[name=max_hotels]').val($(this).data('max_hotels'));
                modal.find('textarea[name=description]').val($(this).data('description'));
                modal.find('input[name=trial_days]').val($(this).data('trial_days'));

                // Toggles
                if($(this).data('is_trial') == 1){
                    modal.find('input[name=is_trial]').bootstrapToggle('on');
                    $('.trial-days-wrapper').show();
                    $('.price-wrapper').hide();
                }else{
                    modal.find('input[name=is_trial]').bootstrapToggle('off');
                    $('.trial-days-wrapper').hide();
                    $('.price-wrapper').show();
                }

                if($(this).data('allow_custom_domain') == 1){
                    modal.find('input[name=allow_custom_domain]').bootstrapToggle('on');
                }else{
                    modal.find('input[name=allow_custom_domain]').bootstrapToggle('off');
                }

                if($(this).data('allow_guest_site') == 1){
                    modal.find('input[name=allow_guest_site]').bootstrapToggle('on');
                }else{
                    modal.find('input[name=allow_guest_site]').bootstrapToggle('off');
                }
                
                // Hotel Features
                var hotelFeatures = $(this).data('hotel_features');
                // Reset
                modal.find('input[name="hotel_features[]"][data-toggle="toggle"]').bootstrapToggle('off');

                if(hotelFeatures){
                    if(hotelFeatures.includes('all')) {
                         modal.find('input[name="hotel_features[]"][value="all"]').bootstrapToggle('on');
                    }
                }

                var restaurantFeatures = $(this).data('restaurant_features');
                if(restaurantFeatures && (restaurantFeatures.includes('all') || restaurantFeatures.length > 0)){
                     modal.find('input[name="restaurant_features[]"]').bootstrapToggle('on');
                }else{
                     modal.find('input[name="restaurant_features[]"]').bootstrapToggle('off');
                }

                // Integrations
                var integrationFeatures = $(this).data('integration_features');
                $('input[name="integration_features[]"]').prop('checked', false);
                if(integrationFeatures){
                    if(integrationFeatures.includes('google_maps')) $('#int_maps').prop('checked', true);
                    if(integrationFeatures.includes('weather')) $('#int_weather').prop('checked', true);
                    if(integrationFeatures.includes('whatsapp')) $('#int_whatsapp').prop('checked', true);
                }

                // Manual Features List
                var features = $(this).data('features');
                var html = '';
                if(features){
                    $.each(features, function (i, val) {
                        html += `
                            <div class="input-group mb-2 feature-item">
                                <input type="text" class="form-control" name="features[]" value="${val}" placeholder="@lang('Feature description')">
                                <button type="button" class="btn btn--danger removeFeatureBtn"><i class="la la-times"></i></button>
                            </div>
                        `;
                    });
                }
                $('.feature-list').html(html);

                modal.modal('show');
            });
            
            $('.featuresBtn').on('click', function () {
                $('#featuresModal').modal('show');
            });
            
            function addNewFeatureRow() {
                var row = `
                    <tr class="new-feature-row">
                        <td>
                            <input type="text" class="form-control" name="new_features[][name]" placeholder="@lang('Name')" required>
                        </td>
                        <td>
                            <input type="text" class="form-control" name="new_features[][code]" placeholder="@lang('Code')" required>
                        </td>
                        <td>
                            <div class="input-group">
                                <span class="input-group-text">{{ $general->cur_sym }}</span>
                                <input type="number" step="any" class="form-control" name="new_features[][price_amount]" placeholder="0">
                            </div>
                        </td>
                        <td>
                            <input type="checkbox" name="new_features[][enabled]" checked>
                        </td>
                        <td>
                            <button type="button" class="btn btn--danger btn--sm removeNewFeatureRow"><i class="la la-times"></i></button>
                        </td>
                    </tr>
                `;
                $('#featuresModal tbody').append(row);
            }
            
            $('.addAdminFeatureBtn').on('click', function() {
                addNewFeatureRow();
            });
            
            $(document).on('click', '.removeNewFeatureRow', function() {
                $(this).closest('tr').remove();
            });
        })(jQuery);
    </script>
@endpush
