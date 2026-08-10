@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">@lang('Products')</h6>
                <button type="button" class="btn btn-sm btn--primary addBtn">
                    <i class="la la-plus"></i> @lang('Add New')
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Product Name')</th>
                                <th>@lang('Quantity')</th>
                                <th>@lang('Unit')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $item)
                            <tr>
                                <td>{{ __($item->product_name) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ __($item->unit) }}</td>
                                <td>
                                    <div class="button--group">
                                        <button type="button" class="btn btn-sm btn-outline--primary updateBtn"
                                            data-id="{{ $item->id }}" 
                                            data-product_name="{{ $item->product_name }}"
                                            data-quantity="{{ $item->quantity }}"
                                            data-unit="{{ $item->unit }}">
                                            <i class="la la-pencil"></i> @lang('Edit')
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline--danger deleteBtn"
                                            data-id="{{ $item->id }}"
                                            data-product_name="{{ $item->product_name }}">
                                            <i class="la la-trash"></i> @lang('Delete')
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) ?? 'No products found' }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($products->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($products) }}
            </div>
            @endif
        </div>
    </div>
</div>

<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add Product')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.housekeeping.product.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Product Name')</label>
                        <input type="text" class="form-control" name="product_name" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Quantity')</label>
                        <input type="number" class="form-control" name="quantity" required min="0">
                    </div>
                    <div class="form-group">
                        <label>@lang('Unit')</label>
                        <input type="text" class="form-control" name="unit" placeholder="e.g. pcs, liters">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="updateModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Update Product')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Product Name')</label>
                        <input type="text" class="form-control" name="product_name" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Quantity')</label>
                        <input type="number" class="form-control" name="quantity" required min="0">
                    </div>
                    <div class="form-group">
                        <label>@lang('Unit')</label>
                        <input type="text" class="form-control" name="unit">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Delete Product')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to delete') <span class="fw-bold product-name"></span>?</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--danger w-100">@lang('Delete')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    (function($){
        "use strict";
        $('.addBtn').on('click', function () {
            var modal = $('#addModal');
            modal.modal('show');
        });

        $('.updateBtn').on('click', function () {
            var modal = $('#updateModal');
            var data = $(this).data();
            modal.find('input[name=product_name]').val(data.product_name);
            modal.find('input[name=quantity]').val(data.quantity);
            modal.find('input[name=unit]').val(data.unit);
            var action = "{{ route('owner.housekeeping.product.update', ':id') }}";
            modal.find('form').attr('action', action.replace(':id', data.id));
            modal.modal('show');
        });
        
        $('.deleteBtn').on('click', function () {
            var modal = $('#deleteModal');
            var data = $(this).data();
            modal.find('.product-name').text(data.product_name);
            var action = "{{ route('owner.housekeeping.product.delete', ':id') }}";
            modal.find('form').attr('action', action.replace(':id', data.id));
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
