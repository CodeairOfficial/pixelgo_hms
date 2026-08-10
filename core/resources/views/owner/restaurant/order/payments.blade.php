@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">@lang('Order Payments')</h5>
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div>@lang('Order ID'): {{ $order->id }}</div>
                            <div>@lang('Status'): {{ ucfirst(str_replace('_',' ', $order->status)) }}</div>
                        </div>
                        <div class="text-end">
                            <div>@lang('Subtotal'): {{ $general->cur_sym }}{{ showAmount($order->subtotal) }}</div>
                            <div>@lang('Tip'): {{ $general->cur_sym }}{{ showAmount($order->tip_amount) }}</div>
                            <div>@lang('Service Charge'): {{ $general->cur_sym }}{{ showAmount($order->service_charge_amount) }}</div>
                            <div class="fw-bold">@lang('Grand Total'): {{ $general->cur_sym }}{{ showAmount($order->grand_total) }}</div>
                            <div class="">@lang('Paid'): {{ $general->cur_sym }}{{ showAmount($order->paid_amount) }}</div>
                            <div class="text--danger">@lang('Due'): {{ $general->cur_sym }}{{ showAmount(max(0, $order->grand_total - $order->paid_amount)) }}</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h6 class="mb-2">@lang('Add Payment')</h6>
                        <form action="{{ route('owner.restaurant.order.payments.store', $order->id) }}" method="POST">
                            @csrf
                            <div class="form-group mb-2">
                                <label>@lang('Method')</label>
                                <select name="method" class="form-control" required>
                                    <option value="cash">@lang('Cash')</option>
                                    <option value="upi">@lang('UPI')</option>
                                    <option value="card">@lang('Card')</option>
                                    <option value="room">@lang('Room Charge')</option>
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label>@lang('Amount')</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ $general->cur_sym }}</span>
                                    <input type="number" step="any" name="amount" class="form-control" required>
                                </div>
                            </div>
                            <div class="form-group mb-2">
                                <label>@lang('Reference')</label>
                                <input type="text" name="reference" class="form-control" placeholder="@lang('Optional')">
                            </div>
                            <div class="mt-2">
                                <button type="submit" class="btn btn--primary">@lang('Add Payment')</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-2">@lang('Tip / Service Charge')</h6>
                        <form action="{{ route('owner.restaurant.order.extras', $order->id) }}" method="POST" class="mb-3">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <label>@lang('Tip')</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ $general->cur_sym }}</span>
                                        <input type="number" step="any" name="tip_amount" class="form-control" value="{{ old('tip_amount', $order->tip_amount) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>@lang('Service Charge')</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ $general->cur_sym }}</span>
                                        <input type="number" step="any" name="service_charge_amount" class="form-control" value="{{ old('service_charge_amount', $order->service_charge_amount) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="mt-2">
                                <button type="submit" class="btn btn--dark">@lang('Update')</button>
                            </div>
                        </form>
                        <h6 class="mb-2">@lang('Existing Payments')</h6>
                        <div class="table-responsive">
                            <table class="table table--light style--two">
                                <thead>
                                    <tr>
                                        <th>@lang('Method')</th>
                                        <th>@lang('Amount')</th>
                                        <th>@lang('Reference')</th>
                                        <th>@lang('Date')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($payments as $p)
                                        <tr>
                                            <td>{{ strtoupper($p->method) }}</td>
                                            <td>{{ $general->cur_sym }}{{ showAmount($p->amount) }}</td>
                                            <td>{{ $p->reference ?: '-' }}</td>
                                            <td>{{ showDateTime($p->created_at) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="100%" class="text-muted text-center">@lang('No payments yet')</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 </div>
@endsection
