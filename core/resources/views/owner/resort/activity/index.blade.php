@extends('owner.layouts.app')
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
                                <th>@lang('Type')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($activities as $activity)
                                <tr>
                                    <td>{{ __($activity->name) }}</td>
                                    <td>
                                        @if($activity->type == 'free')
                                            <span class="badge badge--success">@lang('Free')</span>
                                        @else
                                            <span class="badge badge--warning">@lang('Paid')</span>
                                        @endif
                                    </td>
                                    <td>{{ $activity->type == 'free' ? 'N/A' : showAmount($activity->price) }}</td>
                                    <td>
                                        @if($activity->status == 1)
                                            <span class="badge badge--success">@lang('Active')</span>
                                        @else
                                            <span class="badge badge--danger">@lang('Inactive')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline--primary editBtn"
                                            data-id="{{ $activity->id }}"
                                            data-name="{{ $activity->name }}"
                                            data-type="{{ $activity->type }}"
                                            data-price="{{ $activity->price }}"
                                            data-status="{{ $activity->status }}">
                                            <i class="la la-pencil"></i> @lang('Edit')
                                        </button>
                                        <button class="btn btn-sm btn-outline--{{ $activity->status == 1 ? 'danger' : 'success' }} confirmationBtn" data-question="@lang('Are you sure to change status?')" data-action="{{ route('owner.resort.activity.status', $activity->id) }}">
                                            <i class="la la-eye{{ $activity->status == 1 ? '-slash' : '' }}"></i>
                                            @if($activity->status == 1) @lang('Disable') @else @lang('Enable') @endif
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage ?? 'No activities found') }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($activities->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($activities) }}
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div id="activityModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add New Activity')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('owner.resort.activity.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Activity Name')</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Type')</label>
                            <select name="type" class="form-control" required id="activityType">
                                <option value="free">@lang('Free')</option>
                                <option value="paid">@lang('Paid')</option>
                            </select>
                        </div>
                        <div class="form-group" id="priceDiv" style="display:none;">
                            <label>@lang('Price')</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ gs('cur_sym') }}</span>
                                <input type="number" step="any" class="form-control" name="price" value="0">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Status')</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="status" id="statusSwitch" checked>
                                <label class="form-check-label" for="statusSwitch">@lang('Active')</label>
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
    <button class="btn btn-sm btn-outline--primary addBtn"><i class="las la-plus"></i>@lang('Add New')</button>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        $('#activityType').on('change', function() {
            if($(this).val() == 'paid') {
                $('#priceDiv').show();
            } else {
                $('#priceDiv').hide();
            }
        });

        $('.addBtn').on('click', function() {
            var modal = $('#activityModal');
            modal.find('.modal-title').text('@lang('Add New Activity')');
            modal.find('form').attr('action', `{{ route('owner.resort.activity.store') }}`);
            modal.find('input[name=name]').val('');
            modal.find('select[name=type]').val('free').trigger('change');
            modal.find('input[name=price]').val(0);
            modal.find('input[name=status]').prop('checked', true);
            modal.modal('show');
        });

        $('.editBtn').on('click', function() {
            var modal = $('#activityModal');
            var data = $(this).data();
            modal.find('.modal-title').text('@lang('Update Activity')');
            modal.find('form').attr('action', `{{ route('owner.resort.activity.store', '') }}/${data.id}`);
            modal.find('input[name=name]').val(data.name);
            modal.find('select[name=type]').val(data.type).trigger('change');
            modal.find('input[name=price]').val(data.price);
            modal.find('input[name=status]').prop('checked', data.status == 1);
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
