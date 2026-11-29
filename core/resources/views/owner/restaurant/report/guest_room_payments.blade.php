@extends('owner.layouts.app')

@section('panel')
@php
    $activeMode = activeBusinessMode();
    $modeLabels = [
        'hotel' => ['singular' => 'Hotel', 'plural' => 'Hotels'],
        'restaurant' => ['singular' => 'Restaurant', 'plural' => 'Restaurants'],
        'bar' => ['singular' => 'Bar', 'plural' => 'Bars'],
        'banquet' => ['singular' => 'Banquet', 'plural' => 'Banquets'],
        'resort' => ['singular' => 'Resort', 'plural' => 'Resorts'],
    ];
    $currentLabel = $modeLabels[$activeMode] ?? ['singular' => 'Hotel', 'plural' => 'Hotels'];
@endphp
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body">
                <h5 class="mb-3">@lang('Guest Room Payments')</h5>
                            <div class="d-flex justify-content-end mb-3 gap-2">
                <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 0]) }}" style="padding: 6px 16px; border-radius: 20px; font-weight: 500; font-size: 0.85rem; text-decoration: none; border: 1.5px solid var(--base-color); {{ empty(request('all_hotels')) ? 'background-color: var(--base-color); color: #ffffff;' : 'background-color: #ffffff; color: var(--base-color);' }}">
                    Active <span class="d-none d-sm-inline" style="color: inherit !important;">{{ $currentLabel['singular'] }}</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 1]) }}" style="padding: 6px 16px; border-radius: 20px; font-weight: 500; font-size: 0.85rem; text-decoration: none; border: 1.5px solid var(--base-color); {{ !empty(request('all_hotels')) ? 'background-color: var(--base-color); color: #ffffff;' : 'background-color: #ffffff; color: var(--base-color);' }}">
                    All <span class="d-none d-sm-inline" style="color: inherit !important;">{{ $currentLabel['plural'] }}</span>
                </a>
            </div>
                        <div class="col-md-4">
                            <input type="date" name="to" value="{{ $to }}" class="form-control" placeholder="To">
                        </div>
                        <input type="hidden" name="all_hotels" value="{{ request('all_hotels') }}">
                        <div class="col-md-4">
                            <button class="btn btn--primary" type="submit">@lang('Filter')</button>
                        </div>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Order ID')</th>
                                <th>@lang('Booking Number')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Reference')</th>
                                <th>@lang('Date')</th>
                                <th>@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $p)
                                <tr>
                                    <td>{{ $p->order_id }}</td>
                                    <td>{{ $p->reference }}</td>
                                    <td>{{ $general->cur_sym }}{{ showAmount($p->amount) }}</td>
                                    <td>{{ $p->method }}</td>
                                    <td>{{ showDateTime($p->created_at) }}</td>
                                    <td>
                                        <a href="{{ route('owner.restaurant.order.payments.index', $p->order_id) }}" class="btn btn--dark btn-sm">@lang('View Order')</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%" class="text-muted text-center">@lang('No data')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer py-4">{{ paginateLinks($payments) }}</div>
        </div>
    </div>
</div>
@endsection
@push('style')
<style>
.card-body form .row .form-control{height:45px}
.card-body form .row .btn{height:45px;display:inline-flex;align-items:center}
</style>
@endpush
