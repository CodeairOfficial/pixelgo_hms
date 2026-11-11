{{--
    Owner currency conversion history (CurrencyController::conversionHistory).

    Variables: $pageTitle, $conversions (paginated CurrencyConversionLog
    with owner/booking/transaction relations), $currencies (supported
    currency codes for the filter). Same master layout and card language
    as owner/currency/index.blade.php.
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
                <!-- Filters -->
                <form method="GET" action="{{ route('owner.currency.history') }}" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">@lang('From Currency')</label>
                        <select name="from_currency" class="form-control">
                            <option value="">@lang('All')</option>
                            @foreach($currencies as $code)
                                <option value="{{ $code }}" {{ request('from_currency') == $code ? 'selected' : '' }}>{{ $code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">@lang('To Currency')</label>
                        <select name="to_currency" class="form-control">
                            <option value="">@lang('All')</option>
                            @foreach($currencies as $code)
                                <option value="{{ $code }}" {{ request('to_currency') == $code ? 'selected' : '' }}>{{ $code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">@lang('Date From')</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">@lang('Date To')</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">@lang('Filter')</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Date')</th>
                                <th>@lang('Pair')</th>
                                <th>@lang('From Amount')</th>
                                <th>@lang('To Amount')</th>
                                <th>@lang('Surcharge')</th>
                                <th>@lang('Type')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($conversions as $conversion)
                                <tr>
                                    <td>{{ $conversion->created_at->format('M d, Y H:i') }}</td>
                                    <td><span class="fw-bold">{{ $conversion->from_currency }} &rarr; {{ $conversion->to_currency }}</span></td>
                                    <td>{{ showAmount($conversion->from_amount) }} {{ $conversion->from_currency }}</td>
                                    <td>{{ showAmount($conversion->to_amount) }} {{ $conversion->to_currency }}</td>
                                    <td>{{ showAmount($conversion->surcharge_amount ?? 0) }}</td>
                                    <td>{{ ucfirst($conversion->conversion_type ?? '-') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">@lang('No conversions found')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($conversions->hasPages())
                    <div class="mt-3">{{ $conversions->appends(request()->query())->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
