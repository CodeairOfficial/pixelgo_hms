{{--
    Owner currency statistics (CurrencyController::statistics).

    Variables: $pageTitle, $config (CurrencyConfiguration), $rates
    (active CurrencyExchangeRate rows), $dailyStats / $monthlyStats
    (aggregate rows: count, total_from, total_to, total_surcharge),
    $topPairs (top 10 currency pairs with count/total_from).
    Same master layout and card language as owner/currency/index.blade.php.
--}}
@extends('owner.layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{ $pageTitle }}</h4>
                <div class="card-actions">
                    <a href="{{ route('owner.currency.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to Currency
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Summary cards -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">@lang('Today')</h5>
                            </div>
                            <div class="card-body">
                                <p class="mb-1"><strong>@lang('Conversions'):</strong> {{ $dailyStats->count ?? 0 }}</p>
                                <p class="mb-1"><strong>@lang('Total Converted'):</strong> {{ showAmount($dailyStats->total_from ?? 0) }}</p>
                                <p class="mb-1"><strong>@lang('Total Received'):</strong> {{ showAmount($dailyStats->total_to ?? 0) }}</p>
                                <p class="mb-0"><strong>@lang('Total Surcharge'):</strong> {{ showAmount($dailyStats->total_surcharge ?? 0) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">@lang('This Month')</h5>
                            </div>
                            <div class="card-body">
                                <p class="mb-1"><strong>@lang('Conversions'):</strong> {{ $monthlyStats->count ?? 0 }}</p>
                                <p class="mb-1"><strong>@lang('Total Converted'):</strong> {{ showAmount($monthlyStats->total_from ?? 0) }}</p>
                                <p class="mb-1"><strong>@lang('Total Received'):</strong> {{ showAmount($monthlyStats->total_to ?? 0) }}</p>
                                <p class="mb-0"><strong>@lang('Total Surcharge'):</strong> {{ showAmount($monthlyStats->total_surcharge ?? 0) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top pairs -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">@lang('Top Currency Pairs')</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table--light style--two mb-0">
                                        <thead>
                                            <tr>
                                                <th>@lang('Pair')</th>
                                                <th>@lang('Conversions')</th>
                                                <th>@lang('Total From')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($topPairs as $pair)
                                                <tr>
                                                    <td><span class="fw-bold">{{ $pair->pair }}</span></td>
                                                    <td>{{ $pair->count }}</td>
                                                    <td>{{ showAmount($pair->total_from) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted">@lang('No conversion data yet')</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active exchange rates -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">@lang('Active Exchange Rates')</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table--light style--two mb-0">
                                        <thead>
                                            <tr>
                                                <th>@lang('From')</th>
                                                <th>@lang('To')</th>
                                                <th>@lang('Rate')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($rates as $rate)
                                                <tr>
                                                    <td>{{ $rate->from_currency }}</td>
                                                    <td>{{ $rate->to_currency }}</td>
                                                    <td>{{ $rate->rate }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted">@lang('No active rates')</td>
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
    </div>
</div>
@endsection
