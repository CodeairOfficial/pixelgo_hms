@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Unit')</th>
                                <th>@lang('Quantity')</th>
                                <th>@lang('Min Alert')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                            <tr>
                                <td data-label="@lang('Name')">{{ $item->name }}</td>
                                <td data-label="@lang('Unit')">{{ $item->unit }}</td>
                                <td data-label="@lang('Quantity')">{{ $item->current_qty }}</td>
                                <td data-label="@lang('Min Alert')">{{ $item->min_stock_alert ?? '—' }}</td>
                                <td data-label="@lang('Status')">
                                    @if($item->is_active)
                                    <span class="text--small badge font-weight-normal badge--success">@lang('Active')</span>
                                    @else
                                    <span class="text--small badge font-weight-normal badge--warning">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <button type="button" class="icon-btn edit-btn" data-toggle="modal" data-target="#editModal" data-item="{{ $item }}" data-original-title="@lang('Update')">
                                        <i class="la la-pencil"></i>
                                    </button>

                                    <button type="button" class="icon-btn status-btn {{ $item->is_active ? 'btn--warning' : 'btn--success' }}" data-toggle="modal" data-target="#statusModal" data-id="{{ $item->id }}" data-status="{{ $item->is_active }}" data-original-title="@lang('Update Status')">
                                        <i class="la la-{{ $item->is_active ? 'eye-slash' : 'eye' }}"></i>
                                    </button>

                                    <button type="button" class="icon-btn delete-btn btn--danger" data-id="{{ $item->id }}" data-original-title="@lang('Delete')">
                                        <i class="la la-trash"></i>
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
            <div class="card-footer py-4">
                {{ paginateLinks($items) }}
            </div>
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">@lang('Add Item')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.restaurant.inventory.item.save') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">@lang('Name')</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>

                    <div class="form-group">
                        <label for="unit">@lang('Unit')</label>
                        <input type="text" class="form-control" name="unit" id="unit">
                    </div>

                    <div class="form-group">
                        <label for="quantity">@lang('Quantity')</label>
                        <input type="number" step="any" class="form-control" name="quantity" id="quantity" required>
                    </div>
                    <div class="form-group">
                        <label for="min_stock_alert">@lang('Min Stock Alert')</label>
                        <input type="number" step="any" class="form-control" name="min_stock_alert" id="min_stock_alert">
                    </div>
                </div>
                <div class="modal-footer">
                    
                    <button type="submit" class="btn btn--primary">@lang('Save')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">@lang('Edit Item')</h5>
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">@lang('Name')</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>

                    <div class="form-group">
                        <label for="unit">@lang('Unit')</label>
                        <input type="text" class="form-control" name="unit" id="unit">
                    </div>

                    <div class="form-group">
                        <label for="quantity">@lang('Quantity')</label>
                        <input type="number" step="any" class="form-control" name="quantity" id="quantity" required>
                    </div>
                    <div class="form-group">
                        <label for="min_stock_alert">@lang('Min Stock Alert')</label>
                        <input type="number" step="any" class="form-control" name="min_stock_alert" id="min_stock_alert">
                    </div>
                </div>
                <div class="modal-footer">
                    
                    <button type="submit" class="btn btn--primary">@lang('Save')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Status Modal --}}
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">@lang('Update Status')</h5>
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to update the status?')</p>
                </div>
                <div class="modal-footer">
                    
                    <button type="submit" class="btn btn--primary">@lang('Update')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<button type="button" class="btn btn-sm btn--primary box--shadow1 text--small add-btn" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fa fa-fw fa-plus"></i>@lang('Add New')</button>
<form action="{{ route('owner.restaurant.inventory.item.seed.menu') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-sm btn--dark box--shadow1 text--small"><i class="las la-seedling"></i>@lang('Seed From Menu Items')</button>
</form>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        $('.edit-btn').on('click', function () {
            var modal = $('#editModal');
            var item = $(this).data('item');
            var action = `{{ route('owner.restaurant.inventory.item.save', '') }}/${item.id}`;

            modal.find('form').attr('action', action);
            modal.find('input[name=name]').val(item.name);
            modal.find('input[name=unit]').val(item.unit);
            modal.find('input[name=quantity]').val(item.current_qty);
            modal.find('input[name=min_stock_alert]').val(item.min_stock_alert);
            modal.modal('show');
        });

        $('.add-btn').on('click', function () {
            var el = document.getElementById('addModal');
            if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                new bootstrap.Modal(el).show();
            } else {
                $('#addModal').modal('show');
            }
        });

        $('.status-btn').on('click', function () {
            var modal = $('#statusModal');
            var id = $(this).data('id');
            var status = $(this).data('status');
            var action = `{{ route('owner.restaurant.inventory.item.status', '') }}/${id}`;

            modal.find('form').attr('action', action);
            modal.find('.modal-body p').text(status ? "@lang('Are you sure to inactive this item?')" : "@lang('Are you sure to active this item?')");
            modal.modal('show');
        });

        $(document).on('click', '.delete-btn', function () {
            var id = $(this).data('id');
            var action = `{{ route('owner.restaurant.inventory.item.delete', '') }}/${id}`;
            var modal = $('#confirmationModal');
            modal.find('.question').text("@lang('Are you sure to delete this item?')");
            modal.find('form').attr('action', action);
            modal.modal('show');
        });

    })(jQuery);
</script>
@endpush

@include('components.confirmation-modal')
