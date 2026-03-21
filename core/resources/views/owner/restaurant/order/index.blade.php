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
                                <th>@lang('Order ID')</th>
                                <th>@lang('Customer')</th>
                                <th>@lang('Table')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Total')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td data-label="@lang('Order ID')">{{ $order->id }}</td>
                                <td data-label="@lang('Customer')">{{ $order->guest_name_snapshot ?: 'N/A' }}</td>
                                <td data-label="@lang('Table')">{{ optional($order->table)->name ?: 'N/A' }}</td>
                                <td data-label="@lang('Status')">
                                    @php($statusClass = match($order->status){
                                        'open' => 'badge--primary',
                                        'in_kitchen' => 'badge--warning',
                                        'served' => 'badge--info',
                                        'billed' => 'badge--dark',
                                        'paid' => 'badge--success',
                                        default => 'badge--secondary'
                                    })
                                    <span class="badge {{ $statusClass }}">{{ ucfirst(str_replace('_',' ', $order->status)) }}</span>
                                </td>
                                <td data-label="@lang('Total')">{{ $general->cur_sym }}{{ showAmount($order->grand_total) }}</td>
                                <td data-label="@lang('Action')">
                                    <button type="button" class="icon-btn view-btn" data-toggle="modal" data-target="#viewModal" data-id="{{ $order->id }}" data-original-title="@lang('View')">
                                        <i class="la la-eye"></i>
                                    </button>

                                    <button type="button" class="icon-btn status-btn" data-toggle="modal" data-target="#statusModal" data-id="{{ $order->id }}" data-original-title="@lang('Update Status')">
                                        <i class="la la-pencil"></i>
                                    </button>

                                    @if(!in_array($order->status, ['billed','paid']))
                                    <form action="{{ route('owner.restaurant.order.convert', $order->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="icon-btn" data-original-title="@lang('Convert to Bill')">
                                            <i class="la la-file-invoice"></i>
                                        </button>
                                    </form>
                                    @endif

                                    <a href="{{ route('owner.restaurant.order.payments.index', $order->id) }}" class="icon-btn" data-original-title="@lang('Payments')">
                                        <i class="la la-credit-card"></i>
                                    </a>

                                    <a href="{{ route('owner.restaurant.order.print', $order->id) }}" class="icon-btn" target="_blank" data-original-title="@lang('Print Bill')">
                                        <i class="la la-print"></i>
                                    </a>

                                    @if(!in_array($order->status, ['paid','void']))
                                    <button type="button" class="icon-btn void-btn" data-id="{{ $order->id }}" data-original-title="@lang('Void')">
                                        <i class="la la-ban"></i>
                                    </button>
                                    @endif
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
                {{ paginateLinks($orders) }}
            </div>
        </div>
    </div>
</div>

{{-- View Modal --}}
<div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewModalLabel">@lang('Order Details')</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="orderDetailsBody"></div>
                <hr>
                <h6>@lang('Modify Order')</h6>
                <div class="row">
                    <div class="col-md-6">
                        <label>@lang('Add Item')</label>
                        <div class="input-group mb-2">
                            <select class="form-control" id="catalogSelect"></select>
                            <input type="number" id="catalogQty" class="form-control" value="1" min="1" style="max-width:110px">
                            <button class="btn btn--primary" id="catalogAddBtn">@lang('Add')</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert--info">@lang('You can remove existing items below.')</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                <a id="printPDFBtn" class="btn btn--primary" target="_blank">@lang('Print Bill')</a>
            </div>
        </div>
    </div>
</div>

{{-- Status Modal --}}
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">@lang('Update Status')</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status">@lang('Status')</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="open">@lang('Open')</option>
                            <option value="in_kitchen">@lang('In Kitchen')</option>
                            <option value="served">@lang('Served')</option>
                            <option value="billed">@lang('Billed')</option>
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

<div class="modal fade" id="voidModal" tabindex="-1" role="dialog" aria-labelledby="voidModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="voidModalLabel">@lang('Void Order')</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="void_reason">@lang('Reason')</label>
                        <textarea name="reason" id="void_reason" class="form-control" required></textarea>
                        <input type="hidden" name="status" value="void">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--danger">@lang('Void')</button>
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

        $('.view-btn').on('click', function () {
            var modal = $('#viewModal');
            var id = $(this).data('id');
            modal.find('#orderDetailsBody').html('<p>Loading...</p>');
            $.get(`{{ route('owner.restaurant.order.details', '') }}/${id}`, function(order){
            var html = `
                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        @lang('Order ID')
                        <span>${order.id}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        @lang('Customer')
                        <span>${order.guest || 'N/A'}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        @lang('Table')
                        <span>${order.table || 'N/A'}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        @lang('Total Amount')
                        <span>{{ $general->cur_sym }}${parseFloat(order.grand_total).toFixed(2)}</span>
                    </li>
                </ul>

                <h6 class="mt-4">@lang('Items')</h6>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>@lang('Item')</th>
                            <th>@lang('Quantity')</th>
                            <th>@lang('Price')</th>
                            <th>@lang('Total')</th>
                            <th>@lang('Action')</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            order.items.forEach(function (detail) {
                html += `
                    <tr>
                        <td>${detail.name}</td>
                        <td>${detail.qty}</td>
                        <td>{{ $general->cur_sym }}${parseFloat(detail.price).toFixed(2)}</td>
                        <td>{{ $general->cur_sym }}${parseFloat(detail.total).toFixed(2)}</td>
                        <td><form method="POST" action="{{ route('owner.restaurant.order.items.remove', ['id'=>'__ID__','lineId'=>'__LINE__']) }}">@csrf<button type="submit" class="btn btn--danger btn-sm">@lang('Remove')</button></form></td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;

            html = html.replaceAll('__ID__', id);
            modal.find('#orderDetailsBody').html(html);
            modal.modal('show');

            // Load catalog
            $.get(`{{ route('owner.restaurant.order.items.catalog') }}`, function(items){
                var opts = items.map(function(i){ return `<option value="${i.id}" data-price="${i.price}">${i.name} — {{ $general->cur_sym }}${parseFloat(i.price).toFixed(2)}</option>`; }).join('');
                $('#catalogSelect').html(opts);
            });

            $('#catalogAddBtn').off('click').on('click', function(){
                var itemId = $('#catalogSelect').val();
                var qty = parseInt($('#catalogQty').val()||'1');
                var form = $('<form/>',{action:`{{ route('owner.restaurant.order.items.add','') }}/${id}`,method:'POST'});
                form.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                form.append(`<input type="hidden" name="item_id" value="${itemId}">`);
                form.append(`<input type="hidden" name="qty" value="${qty}">`);
                $('body').append(form);
                form.trigger('submit');
            });

            $('#printPDFBtn').attr('href', `{{ route('owner.restaurant.order.print', '') }}/${id}`);
            });
        });

        $('.status-btn').on('click', function () {
            var modal = $('#statusModal');
            var id = $(this).data('id');
            var action = `{{ route('owner.restaurant.order.status', '') }}/${id}`;

            modal.find('form').attr('action', action);
            modal.modal('show');
        });

        $('.void-btn').on('click', function(){
            var modal = $('#voidModal');
            var id = $(this).data('id');
            var action = `{{ route('owner.restaurant.order.status', '') }}/${id}`;
            modal.find('form').attr('action', action);
            modal.modal('show');
        });

    })(jQuery);
</script>
@endpush
