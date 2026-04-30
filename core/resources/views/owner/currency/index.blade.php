@extends('owner.layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{ $pageTitle }}</h4>
                <div class="card-actions">
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#updateRatesModal">
                        <i class="fas fa-sync-alt"></i> Update Exchange Rates
                    </button>
                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#convertCurrencyModal">
                        <i class="fas fa-exchange-alt"></i> Convert Currency
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Currency Configuration Section -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Currency Configuration</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('owner.currency.update-configuration') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="base_currency">Base Currency</label>
                                                <select name="base_currency" id="base_currency" class="form-control" required>
                                                    @foreach($currencyDetails as $code => $detail)
                                                        <option value="{{ $code }}" {{ $config->base_currency == $code ? 'selected' : '' }}>
                                                            {{ $code }} - {{ $detail['name'] }} ({{ $detail['symbol'] }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exchange_rate_provider">Exchange Rate Provider</label>
                                                <select name="exchange_rate_provider" id="exchange_rate_provider" class="form-control" required>
                                                    @foreach($providers as $key => $name)
                                                        <option value="{{ $key }}" {{ $config->exchange_rate_provider == $key ? 'selected' : '' }}>
                                                            {{ $name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="auto_update_frequency">Auto Update Frequency</label>
                                                <select name="auto_update_frequency" id="auto_update_frequency" class="form-control" required>
                                                    <option value="daily" {{ $config->auto_update_frequency == 'daily' ? 'selected' : '' }}>Daily</option>
                                                    <option value="weekly" {{ $config->auto_update_frequency == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                                    <option value="monthly" {{ $config->auto_update_frequency == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                                    <option value="manual" {{ $config->auto_update_frequency == 'manual' ? 'selected' : '' }}>Manual Only</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Supported Currencies</label>
                                                <div class="row">
                                                    @foreach($currencyDetails as $code => $detail)
                                                        <div class="col-md-3 mb-2">
                                                            <div class="form-check">
                                                                <input type="checkbox" 
                                                                       name="supported_currencies[]" 
                                                                       value="{{ $code }}" 
                                                                       id="currency_{{ $code }}"
                                                                       class="form-check-input"
                                                                       {{ in_array($code, $config->supported_currencies ?? []) ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="currency_{{ $code }}">
                                                                    {{ $code }} - {{ $detail['name'] }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Save Configuration
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Exchange Rates Section -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">Current Exchange Rates</h5>
                                <small>Base Currency: {{ $config->base_currency }}</small>
                            </div>
                            <div class="card-body">
                                @if($rates->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Currency</th>
                                                    <th>Rate (1 {{ $config->base_currency }} =)</th>
                                                    <th>Last Updated</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($rates as $rate)
                                                    <tr>
                                                        <td>
                                                            <strong>{{ $rate->currency }}</strong><br>
                                                            <small class="text-muted">{{ $currencyDetails[$rate->currency]['name'] ?? 'Unknown' }}</small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-primary">{{ number_format($rate->rate, 4) }}</span>
                                                        </td>
                                                        <td>
                                                            {{ $rate->updated_at->format('Y-m-d H:i') }}
                                                        </td>
                                                        <td>
                                                            @if($rate->is_active)
                                                                <span class="badge bg-success">Active</span>
                                                            @else
                                                                <span class="badge bg-danger">Inactive</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-outline-primary edit-rate-btn" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#editRateModal"
                                                                    data-currency="{{ $rate->currency }}"
                                                                    data-rate="{{ $rate->rate }}">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i> No exchange rates found. Please update exchange rates.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Section -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-info">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">Conversion Statistics (Last 30 Days)</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card bg-primary text-white">
                                            <div class="card-body text-center">
                                                <h6 class="card-title">Total Conversions</h6>
                                                <h2 class="mb-0">{{ $statistics['total_conversions'] ?? 0 }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-success text-white">
                                            <div class="card-body text-center">
                                                <h6 class="card-title">Total Amount</h6>
                                                <h2 class="mb-0">{{ number_format($statistics['total_amount'] ?? 0, 2) }}</h2>
                                                <small>{{ $config->base_currency }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-warning text-white">
                                            <div class="card-body text-center">
                                                <h6 class="card-title">Most Used Pair</h6>
                                                <h5 class="mb-0">{{ $statistics['most_used_pair'] ?? 'N/A' }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-danger text-white">
                                            <div class="card-body text-center">
                                                <h6 class="card-title">Average Amount</h6>
                                                <h2 class="mb-0">{{ number_format($statistics['average_amount'] ?? 0, 2) }}</h2>
                                                <small>{{ $config->base_currency }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Rates Modal -->
<div class="modal fade" id="updateRatesModal" tabindex="-1" aria-labelledby="updateRatesModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateRatesModalLabel">Update Exchange Rates</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('owner.currency.update-rates') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> This will fetch the latest exchange rates from {{ $providers[$config->exchange_rate_provider] ?? 'selected provider' }}.
                    </div>
                    <div class="form-group">
                        <label for="provider">Provider</label>
                        <select name="provider" id="provider" class="form-control">
                            @foreach($providers as $key => $name)
                                <option value="{{ $key }}" {{ $config->exchange_rate_provider == $key ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mt-3">
                        <label for="api_key">API Key (if required)</label>
                        <input type="text" name="api_key" id="api_key" class="form-control" 
                               placeholder="Enter API key for selected provider">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sync-alt"></i> Update Rates
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Convert Currency Modal -->
<div class="modal fade" id="convertCurrencyModal" tabindex="-1" aria-labelledby="convertCurrencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="convertCurrencyModalLabel">Convert Currency</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('owner.currency.convert') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="amount">Amount</label>
                                <input type="number" name="amount" id="amount" class="form-control" 
                                       step="0.01" min="0.01" required placeholder="Enter amount">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="from_currency">From</label>
                                <select name="from_currency" id="from_currency" class="form-control" required>
                                    @foreach($config->supported_currencies as $currency)
                                        <option value="{{ $currency }}" {{ $currency == $config->base_currency ? 'selected' : '' }}>
                                            {{ $currency }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1 text-center mt-4">
                            <div class="form-group">
                                <button type="button" class="btn btn-outline-secondary" id="swapCurrencies">
                                    <i class="fas fa-exchange-alt"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="to_currency">To</label>
                                <select name="to_currency" id="to_currency" class="form-control" required>
                                    @foreach($config->supported_currencies as $currency)
                                        @if($currency != $config->base_currency)
                                            <option value="{{ $currency }}">
                                                {{ $currency }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="alert alert-info" id="conversionResult" style="display: none;">
                                <div id="resultContent"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-info" id="previewConversion">
                        <i class="fas fa-calculator"></i> Preview
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-exchange-alt"></i> Convert
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Rate Modal -->
<div class="modal fade" id="editRateModal" tabindex="-1" aria-labelledby="editRateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editRateModalLabel">Edit Exchange Rate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('owner.currency.update-rate') }}" method="POST">
                @csrf
                <input type="hidden" name="currency" id="editCurrency">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editRate">Exchange Rate</label>
                        <div class="input-group">
                            <span class="input-group-text">1 {{ $config->base_currency }} =</span>
                            <input type="number" name="rate" id="editRate" class="form-control" 
                                   step="0.0001" min="0.0001" required>
                            <span class="input-group-text" id="editCurrencySymbol"></span>
                        </div>
                        <small class="text-muted">Enter the exchange rate for this currency</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Rate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    // Edit rate button click
    $('.edit-rate-btn').click(function() {
        var currency = $(this).data('currency');
        var rate = $(this).data('rate');
        
        $('#editCurrency').val(currency);
        $('#editRate').val(rate);
        $('#editCurrencySymbol').text(currency);
        $('#editRateModalLabel').text('Edit ' + currency + ' Exchange Rate');
    });

    // Swap currencies
    $('#swapCurrencies').click(function() {
        var from = $('#from_currency').val();
        var to = $('#to_currency').val();
        
        $('#from_currency').val(to);
        $('#to_currency').val(from);
    });

    // Preview conversion
    $('#previewConversion').click(function() {
        var amount = $('#amount').val();
        var from = $('#from_currency').val();
        var to = $('#to_currency').val();
        
        if (!amount || amount <= 0) {
            alert('Please enter a valid amount');
            return;
        }
        
        // AJAX request for preview
        $.ajax({
            url: '{{ route("owner.currency.convert") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                amount: amount,
                from_currency: from,
                to_currency: to,
                preview: true
            },
            success: function(response) {
                if (response.success) {
                    $('#resultContent').html(`
                        <strong>${amount} ${from} = ${response.converted_amount} ${to}</strong><br>
                        <small>Exchange Rate: 1 ${from} = ${response.rate} ${to}</small>
                    `);
                    $('#conversionResult').show();
                } else {
                    $('#resultContent').html(`
                        <div class="alert alert-danger">${response.message}</div>
                    `);
                    $('#conversionResult').show();
                }
            },
            error: function() {
                $('#resultContent').html(`
                    <div class="alert alert-danger">Error calculating conversion</div>
                `);
                $('#conversionResult').show();
            }
        });
    });

    // Auto-hide conversion result when inputs change
    $('#amount, #from_currency, #to_currency').change(function() {
        $('#conversionResult').hide();
    });
});
</script>
@endpush