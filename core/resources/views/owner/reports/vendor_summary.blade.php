@extends('owner.layouts.app')

@section('panel')
<div class="row mb-3">
    <div class="col-12">
        <form method="GET" class="d-flex gap-2 flex-wrap align-items-end">
            <div>
                <label class="form-label small mb-1">@lang('From')</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm">
            </div>
            <div>
                <label class="form-label small mb-1">@lang('To')</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm">
            </div>
            <div>
                <button type="submit" class="btn btn--primary btn-sm">@lang('Apply')</button>
                <a href="{{ route('owner.report.aggregated.vendor') }}" class="btn btn-outline-secondary btn-sm">@lang('Reset')</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @php
        $cards = [
            ['label' => 'Bookings',            'value' => number_format($kpis['bookings']),                            'color' => 'primary'],
            ['label' => 'Booking Revenue',     'value' => showAmount($kpis['bookingRevenue']),                         'color' => 'success'],
            ['label' => 'Booking Paid',        'value' => showAmount($kpis['bookingPaid']),                            'color' => 'info'],
            ['label' => 'Booking Due',         'value' => showAmount($kpis['bookingDue']),                             'color' => 'warning'],
            ['label' => 'Restaurant Revenue',  'value' => showAmount($kpis['restaurantRevenue']),                      'color' => 'success'],
            ['label' => 'Combined Revenue',    'value' => showAmount($kpis['combinedRevenue']),                        'color' => 'dark'],
            ['label' => 'Loyalty Earned',      'value' => number_format($kpis['loyaltyEarned']) . ' pts',              'color' => 'primary'],
            ['label' => 'Loyalty Redeemed',    'value' => number_format($kpis['loyaltyRedeemed']) . ' pts',            'color' => 'secondary'],
            ['label' => 'Pending Redemptions', 'value' => number_format($kpis['pendingRedemptions']),                  'color' => 'danger'],
        ];
    @endphp
    @foreach($cards as $c)
    <div class="col-md-3 col-sm-6">
        <div class="card b-radius--10 border-start border-4 border-{{ $c['color'] }}">
            <div class="card-body py-3">
                <div class="text-muted small">{{ $c['label'] }}</div>
                <div class="h4 mb-0">{{ $c['value'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card b-radius--10">
            <div class="card-header">
                <h5 class="card-title">@lang('Per-Outlet Breakdown')</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--sm">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Outlet')</th>
                                <th>@lang('Module')</th>
                                <th>@lang('Bookings')</th>
                                <th>@lang('Booking Revenue')</th>
                                <th>@lang('Booking Paid')</th>
                                <th>@lang('Restaurant Revenue')</th>
                                <th>@lang('Combined Revenue')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($outletMetrics as $row)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $row['outlet']->name }}</span>
                                    @if($row['outlet']->is_default)
                                        <span class="badge badge--primary ms-1">@lang('Default')</span>
                                    @endif
                                </td>
                                <td><span class="badge bg--info">{{ ucfirst($row['outlet']->module) }}</span></td>
                                <td>{{ number_format($row['bookings']) }}</td>
                                <td>{{ showAmount($row['booking_revenue']) }}</td>
                                <td>{{ showAmount($row['booking_paid']) }}</td>
                                <td>{{ showAmount($row['restaurant_revenue']) }}</td>
                                <td class="fw-bold">{{ showAmount($row['combined_revenue']) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="100%" class="text-muted text-center">@lang('No outlets configured.')</td></tr>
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
<a href="{{ route('owner.report.aggregated.overview') }}" class="btn btn-sm btn-outline--primary">
    <i class="las la-chart-bar"></i> @lang('Single-Outlet Overview')
</a>
<a href="{{ route('owner.report.aggregated.hotels') }}" class="btn btn-sm btn-outline--info">
    <i class="las la-hotel"></i> @lang('Hotel Comparison')
</a>
@endpush
