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
                                <th>@lang('Modes')</th>
                                <th>@lang('Base Price')</th>
                                <th>@lang('Add. Outlet Price')</th>
                                <th>@lang('Billing Cycle')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($plans as $plan)
                            <tr>
                                <td><span class="fw-bold">{{$plan->name}}</span></td>
                                <td>
                                    @if(is_array($plan->modes))
                                        @foreach($plan->modes as $mode)
                                            <span class="badge badge--info">{{ ucfirst($mode) }}</span>
                                        @endforeach
                                    @endif
                                </td>
                                <td>{{ showAmount($plan->base_price) }} {{ gs('cur_text') }}</td>
                                <td>{{ showAmount($plan->additional_outlet_price) }} {{ gs('cur_text') }}</td>
                                <td>{{ ucfirst($plan->billing_cycle) }}</td>
                                <td>
                                    @php
                                        echo $plan->status == 1 ? '<span class="badge badge--success">Active</span>' : '<span class="badge badge--danger">Inactive</span>';
                                    @endphp
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline--primary editBtn"
                                            data-id="{{ $plan->id }}"
                                            data-name="{{ $plan->name }}"
                                            data-modes="{{ json_encode($plan->modes) }}"
                                            data-base_price="{{ getAmount($plan->base_price) }}"
                                            data-additional_outlet_price="{{ getAmount($plan->additional_outlet_price) }}"
                                            data-billing_cycle="{{ $plan->billing_cycle }}"
                                            data-features="{{ json_encode($plan->features) }}">
                                        <i class="la la-pencil"></i> @lang('Edit')
                                    </button>
                                    @if($plan->status == 1)
                                        <button class="btn btn-sm btn-outline--danger confirmationBtn" data-action="{{ route('admin.business-plans.status', $plan->id) }}" data-question="@lang('Are you sure to disable this plan?')">
                                            <i class="la la-eye-slash"></i> @lang('Disable')
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-outline--success confirmationBtn" data-action="{{ route('admin.business-plans.status', $plan->id) }}" data-question="@lang('Are you sure to enable this plan?')">
                                            <i class="la la-eye"></i> @lang('Enable')
                                        </button>
                                    @endif
                                    <button class="btn btn-sm btn-outline--danger confirmationBtn" data-action="{{ route('admin.business-plans.delete', $plan->id) }}" data-question="@lang('Are you sure to delete this subscription plan irreversibly?')">
                                        <i class="la la-trash"></i> @lang('Delete')
                                    </button>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create/Edit Modal -->
    <div class="modal fade" id="planModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">@lang('Add New Business Plan')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.business-plans.store') }}" method="POST" id="planForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>@lang('Plan Name')</label>
                                <input type="text" name="name" class="form-control" required placeholder="e.g. Premium Hotel Plan">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('Business Modes')</label>
                                <select name="modes[]" class="form-control select2" multiple required>
                                    <option value="hotel">Hotel</option>
                                    <option value="restaurant">Restaurant</option>
                                    <option value="bar">Bar</option>
                                    <option value="banquet">Banquet</option>
                                    <option value="resort">Resort</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('Base Price (1 Outlet)')</label>
                                <div class="input-group">
                                    <input type="number" step="any" name="base_price" class="form-control" required>
                                    <span class="input-group-text">{{ gs('cur_text') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('Additional Outlet Price')</label>
                                <div class="input-group">
                                    <input type="number" step="any" name="additional_outlet_price" class="form-control" required>
                                    <span class="input-group-text">{{ gs('cur_text') }}</span>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label>@lang('Billing Cycle')</label>
                                <select name="billing_cycle" class="form-control" required>
                                    <option value="monthly">Monthly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <label class="d-flex justify-content-between">
                                <span>@lang('Features')</span>
                                <button type="button" class="btn btn-sm btn-outline--primary addFeatureBtn"><i class="la la-plus"></i> @lang('Add Feature')</button>
                            </label>
                            <div id="featuresContainer">
                                <div class="input-group mb-2 feature-item">
                                    <input type="text" name="features[]" class="form-control" placeholder="e.g. Max 50 Rooms">
                                    <button type="button" class="btn btn--danger removeFeatureBtn"><i class="la la-times"></i></button>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary addBtn"><i class="las la-plus"></i> @lang('Add New')</button>
@endpush

@push('script')
    <script>
        (function ($) {
            "use strict";

            $('.addFeatureBtn').on('click', function() {
                let html = `
                    <div class="input-group mb-2 feature-item">
                        <input type="text" name="features[]" class="form-control" placeholder="Feature description">
                        <button type="button" class="btn btn--danger removeFeatureBtn"><i class="la la-times"></i></button>
                    </div>
                `;
                $('#featuresContainer').append(html);
            });

            $(document).on('click', '.removeFeatureBtn', function() {
                $(this).closest('.feature-item').remove();
            });

            $('.addBtn').on('click', function () {
                var modal = $('#planModal');
                modal.find('.modal-title').text("@lang('Add New Subscription Plan')");
                modal.find('form').attr('action', `{{ route('admin.business-plans.store') }}`);
                modal.find('form')[0].reset();
                modal.find('[name="modes[]"]').val([]).trigger('change');
                $('#featuresContainer').html(`
                    <div class="input-group mb-2 feature-item">
                        <input type="text" name="features[]" class="form-control" placeholder="e.g. Max 50 Rooms">
                        <button type="button" class="btn btn--danger removeFeatureBtn"><i class="la la-times"></i></button>
                    </div>
                `);
                modal.modal('show');
            });

            $('.editBtn').on('click', function () {
                var modal = $('#planModal');
                var data = $(this).data();
                
                modal.find('.modal-title').text("@lang('Edit Subscription Plan')");
                modal.find('form').attr('action', `{{ route('admin.business-plans.update', '') }}/${data.id}`);
                
                modal.find('[name=name]').val(data.name);
                
                let modes = data.modes;
                if(typeof modes === 'string') {
                    try { modes = JSON.parse(modes); } catch(e) { modes = []; }
                }
                modal.find('[name="modes[]"]').val(modes).trigger('change');
                
                modal.find('[name=base_price]').val(data.base_price);
                modal.find('[name=additional_outlet_price]').val(data.additional_outlet_price);
                modal.find('[name=billing_cycle]').val(data.billing_cycle);
                
                let features = data.features;
                if(typeof features === 'string') {
                    try { features = JSON.parse(features); } catch(e) { features = []; }
                }
                
                let featuresHtml = '';
                if(features && features.length > 0) {
                    features.forEach(function(f) {
                        featuresHtml += `
                            <div class="input-group mb-2 feature-item">
                                <input type="text" name="features[]" class="form-control" value="${f}">
                                <button type="button" class="btn btn--danger removeFeatureBtn"><i class="la la-times"></i></button>
                            </div>
                        `;
                    });
                } else {
                    featuresHtml = `
                        <div class="input-group mb-2 feature-item">
                            <input type="text" name="features[]" class="form-control" placeholder="Feature description">
                            <button type="button" class="btn btn--danger removeFeatureBtn"><i class="la la-times"></i></button>
                        </div>
                    `;
                }
                $('#featuresContainer').html(featuresHtml);
                
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
