@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Guest / Table</th>
                                <th>Items</th>
                                <th>Total Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td><span class="fw-bold">{{ $order->order_number }}</span></td>
                                <td>
                                    {{ $order->guest_name ?? 'Walk-in' }}<br>
                                    <small>Table: {{ $order->table_number ?? 'N/A' }}</small>
                                </td>
                                <td>{{ $order->items->count() }} items</td>
                                <td>{{ getAmount($order->total_amount) }}</td>
                                <td>
                                    @if($order->payment_status == 'paid')
                                        <span class="badge badge--success">Paid</span>
                                    @elseif($order->payment_status == 'room_charge')
                                        <span class="badge badge--info">Room (#{{$order->booking_id}})</span>
                                    @else
                                        <span class="badge badge--warning">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($order->status == 'served')
                                        <span class="badge badge--success">Served</span>
                                    @elseif($order->status == 'cancelled')
                                        <span class="badge badge--danger">Cancelled</span>
                                    @else
                                        <span class="badge badge--warning">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('owner.print.bot', $order->id) }}" target="_blank" class="btn btn-sm btn-outline--dark">
                                        <i class="la la-print"></i> Print Bill
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">No orders found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($orders->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($orders) }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection