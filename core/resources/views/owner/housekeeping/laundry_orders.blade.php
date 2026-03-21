@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">@lang('Laundry Orders')</h6>
                <button type="button" class="btn btn-sm btn--primary addBtn">
                    <i class="la la-plus"></i> @lang('Add New')
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Invoice No')</th>
                                <th>@lang('Room')</th>
                                <th>@lang('Order Date')</th>
                                <th>@lang('Total Amount')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Payment')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->invoice_no ?? $order->id }}</td>
                                <td>{{ $order->room ? $order->room->room_number : '-' }}</td>
                                <td>{{ showDateTime($order->order_date) }}</td>
                                <td>{{ showAmount($order->total_amount) }}</td>
                                <td>
                                    @php
                                        $statusClass = [
                                            'pending' => 'warning',
                                            'processing' => 'primary',
                                            'completed' => 'success',
                                            'delivered' => 'info'
                                        ];
                                    @endphp
                                    <span class="badge badge--{{ $statusClass[$order->status] ?? 'dark' }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge--{{ $order->payment_status == 'paid' ? 'success' : 'danger' }}">{{ ucfirst($order->payment_status) }}</span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline--primary editBtn" 
                                        data-id="{{ $order->id }}" 
                                        data-status="{{ $order->status }}"
                                        data-payment_status="{{ $order->payment_status }}"
                                    >
                                        <i class="la la-pencil"></i> @lang('Edit')
                                    </button>
                                    <button class="btn btn-sm btn-outline--danger deleteBtn" data-id="{{ $order->id }}">
                                        <i class="la la-trash"></i> @lang('Delete')
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) ?? 'No orders found' }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($orders->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($orders) }}
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('New Laundry Order')</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.housekeeping.laundry.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Room')</label>
                                <select name="room_id" class="form-control" required>
                                    <option value="">@lang('Select Room')</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}">{{ $room->room_number }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Order Date')</label>
                                <input type="datetime-local" name="order_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Status')</label>
                                <select name="status" class="form-control" required>
                                    <option value="pending">@lang('Pending')</option>
                                    <option value="processing">@lang('Processing')</option>
                                    <option value="completed">@lang('Completed')</option>
                                    <option value="delivered">@lang('Delivered')</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h6>@lang('Items') <button type="button" class="btn btn-sm btn--success float-right add-item"><i class="la la-plus"></i></button></h6>
                            <div class="items-wrapper">
                                <div class="row item-row mb-2">
                                    <div class="col-md-6">
                                        <select name="items[0][product_id]" class="form-control" required>
                                            <option value="">@lang('Select Product')</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->product_name }} ({{ showAmount($product->price) }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" name="items[0][quantity]" class="form-control" placeholder="@lang('Qty')" required min="1" value="1">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-item"><i class="la la-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Update Laundry Order')</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Status')</label>
                        <select name="status" class="form-control" required>
                            <option value="pending">@lang('Pending')</option>
                            <option value="processing">@lang('Processing')</option>
                            <option value="completed">@lang('Completed')</option>
                            <option value="delivered">@lang('Delivered')</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Payment Status')</label>
                        <select name="payment_status" class="form-control" required>
                            <option value="unpaid">@lang('Unpaid')</option>
                            <option value="paid">@lang('Paid')</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Update')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Delete Modal --}}
<div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Delete Order')</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure you want to delete this order?')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--danger">@lang('Delete')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    (function ($) {
        "use strict";

        $('.addBtn').on('click', function () {
            var modal = $('#addModal');
            modal.modal('show');
        });

        $('.editBtn').on('click', function () {
            var modal = $('#editModal');
            var id = $(this).data('id');
            var status = $(this).data('status');
            var payment_status = $(this).data('payment_status');
            var action = "{{ route('owner.housekeeping.laundry.update', ':id') }}";
            
            modal.find('form').attr('action', action.replace(':id', id));
            modal.find('select[name=status]').val(status);
            modal.find('select[name=payment_status]').val(payment_status);
            modal.modal('show');
        });

        $('.deleteBtn').on('click', function () {
            var modal = $('#deleteModal');
            var id = $(this).data('id');
            var action = "{{ route('owner.housekeeping.laundry.delete', ':id') }}";
            modal.find('form').attr('action', action.replace(':id', id));
            modal.modal('show');
        });

        // Dynamic Items
        var itemIndex = 1;
        $('.add-item').on('click', function() {
            var html = `
                <div class="row item-row mb-2">
                    <div class="col-md-6">
                        <select name="items[${itemIndex}][product_id]" class="form-control" required>
                            <option value="">@lang('Select Product')</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->product_name }} ({{ showAmount($product->price) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="items[${itemIndex}][quantity]" class="form-control" placeholder="@lang('Qty')" required min="1" value="1">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-item"><i class="la la-trash"></i></button>
                    </div>
                </div>
            `;
            $('.items-wrapper').append(html);
            itemIndex++;
        });

        $(document).on('click', '.remove-item', function() {
            $(this).closest('.item-row').remove();
        });

    })(jQuery);
</script>
@endpush
