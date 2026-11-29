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
                        <div class="col-md-4">
                            <label class="form-label">@lang('From')</label>
                            <input type="date" name="from" value="{{ $from }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">@lang('To')</label>
                            <input type="date" name="to" value="{{ $to }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn--primary w-100" type="submit"><i class="las la-filter"></i> @lang('Filter')</button>
                        </div>
                    </form>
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
                                    <th>@lang('Rooms')</th>
                                    <th>@lang('Days')</th>
                                    <th>@lang('Bookings')</th>
                                    <th>@lang('Booking Paid')</th>
                                    <th>@lang('Restaurant Revenue')</th>
                                    <th>@lang('Combined Revenue')</th>
                                    <th>@lang('Occupancy %')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rows as $row)
                                    <tr>
                                        <td>{{ $row['hotel']->name }}</td>
                                        <td>{{ $row['rooms'] }}</td>
                                        <td>{{ $row['days'] }}</td>
                                        <td>{{ $row['bookings'] }}</td>
                                        <td>{{ showAmount($row['booking_paid']) }}</td>
                                        <td>{{ showAmount($row['restaurant_revenue']) }}</td>
                                        <td>{{ showAmount($row['combined_revenue']) }}</td>
                                        <td>
                                            @if(!is_null($row['occupancy']))
                                                {{ $row['occupancy'] }}%
                                            @else
                                                —
                                            @endif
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
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.report.aggregated.overview', request()->all()) }}" class="btn btn--dark"><i class="las la-chart-pie"></i> @lang('Aggregated Overview')</a>
@endpush
