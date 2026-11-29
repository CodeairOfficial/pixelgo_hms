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
    <div class="row gy-4">
        <div class="col-lg-12">
            <div class="card b-radius--10 mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">@lang('From')</label>
                            <input type="date" name="from" value="{{ $from }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">@lang('To')</label>
                            <input type="date" name="to" value="{{ $to }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">@lang($currentLabel['singular'])</label>
                            <select name="hotel_id" class="form-control">
                                <option value="">@lang('All') {{ $currentLabel['plural'] }}</option>
                                @foreach($hotels as $h)
                                    <option value="{{ $h->id }}" @selected($hotelId == $h->id)>{{ $h->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn--primary w-100" type="submit"><i class="las la-filter"></i> @lang('Filter')</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row gy-4">
                <div class="col-xxl-2 col-sm-6">
                    <x-widget overlay_icon="0" color="primary" icon="las la-list" style="2" icon_style="solid" title="@lang('Bookings')" value="{{ $kpis['bookings'] }}" />
                </div>
                <div class="col-xxl-2 col-sm-6">
                    <x-widget overlay_icon="0" color="dark" icon="las la-money-bill" style="2" icon_style="solid" title="@lang('Booking Revenue')" value="{{ showAmount($kpis['booking_revenue']) }}" />
                </div>
                <div class="col-xxl-2 col-sm-6">
                    <x-widget overlay_icon="0" color="success" icon="las la-wallet" style="2" icon_style="solid" title="@lang('Booking Paid')" value="{{ showAmount($kpis['booking_paid']) }}" />
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <x-widget overlay_icon="0" color="warning" icon="las la-utensils" style="2" icon_style="solid" title="@lang('Restaurant Revenue')" value="{{ showAmount($kpis['restaurant_revenue']) }}" />
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <x-widget overlay_icon="0" color="info" icon="las la-chart-line" style="2" icon_style="solid" title="@lang('Combined Revenue')" value="{{ showAmount($kpis['combined_revenue']) }}" />
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>{{ $currentLabel['singular'] }}</th>
                                    <th>@lang('Bookings')</th>
                                    <th>@lang('Booking Revenue')</th>
                                    <th>@lang('Booking Paid')</th>
                                    <th>@lang('Restaurant Revenue')</th>
                                    <th>@lang('Combined Revenue')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($hotelMetrics as $row)
                                    <tr>
                                        <td>{{ $row['hotel']->name }}</td>
                                        <td>{{ $row['bookings'] }}</td>
                                        <td>{{ showAmount($row['booking_revenue']) }}</td>
                                        <td>{{ showAmount($row['booking_paid']) }}</td>
                                        <td>{{ showAmount($row['restaurant_revenue']) }}</td>
                                        <td>{{ showAmount($row['combined_revenue']) }}</td>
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
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.report.aggregated.hotels', request()->all()) }}" class="btn btn--dark"><i class="las la-balance-scale"></i> Compare {{ $currentLabel['plural'] }}</a>
@endpush
