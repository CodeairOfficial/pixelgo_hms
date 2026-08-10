@extends('owner.layouts.app')
@section('panel')
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h5 class="mb-0 font-weight-bold text-dark">@lang('Manual Wallet Top-up & Payment Gateways')</h5>
        </div>
        <div class="col-md-6 text-md-end text-start mt-2 mt-md-0">
            <a href="{{ route('owner.subscriptions.index') }}" class="btn btn-sm btn--primary d-inline-flex align-items-center gap-1 shadow-sm px-3 py-2 b-radius--5">
                <i class="las la-arrow-left fs-5"></i> @lang('Back to Subscriptions & OS Calculator')
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card bl--5-primary mb-3">
                <div class="card-body">
                    <form action="{{ route('owner.update.auto.payment.status') }}" class="autoPaymentForm" method="POST">
                        @csrf
                        <div class="d-flex flex-wrap flex-sm-nowrap gap-2 justify-content-between align-items-center">
                            <div>
                                <p class="fw-bold mb-0">@lang('Auto Payment')</p>
                                <p class="mb-0">
                                    <small>@lang('If auto-payment is enabled, your monthly payment is handled automatically by the system.')</small>
                                </p>
                            </div>
                            <div class="form-group">
                                <input @if (authOwner()->auto_payment) checked @endif data-bs-toggle="toggle" data-height="35" data-off="@lang('Off')" data-offstyle="-danger" data-on="@lang('On')" data-onstyle="-success" data-size="large" data-width="100%" name="auto_payment" type="checkbox">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <form action="{{ route('owner.deposit.insert') }}" method="post">
                @csrf
                <input name="currency" type="hidden">
                <input type="hidden" name="plan_id" id="plan_id">
                
                @if(isset($plans) && $plans->count() > 0)
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">@lang('Select Subscription Plan')</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach($plans as $plan)
                            <div class="col-md-4">
                                <label class="plan-card w-100 cursor-pointer">
                                    <input type="radio" name="plan_selection" value="{{ $plan->id }}" class="d-none plan-radio" data-price="{{ $plan->price }}" data-name="{{ $plan->name }}">
                                    <div class="card border @if(authOwner()->plan_id == $plan->id) border-success shadow-sm @endif h-100 transition-base position-relative">
                                        <div class="card-body text-center">
                                            @if(authOwner()->plan_id == $plan->id)
                                                <div class="mb-3">
                                                    <span class="badge badge--success py-2 px-3">@lang('Current Plan')</span>
                                                </div>
                                            @endif
                                            <h5>{{ __($plan->name) }}</h5>
                                            <h3 class="my-3">{{ showAmount($plan->price) }}</h3>
                                            <p class="text-muted">@lang('Valid for') {{ $plan->duration_days }} @lang('days')</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                            
                            <div class="col-md-4">
                                <label class="plan-card w-100 cursor-pointer">
                                    <input type="radio" name="plan_selection" value="" class="d-none plan-radio" checked>
                                    <div class="card border h-100 transition-base">
                                        <div class="card-body text-center d-flex flex-column justify-content-center">
                                            <h5>@lang('Custom Payment')</h5>
                                            <p class="text-muted mt-2">@lang('Pay for specific months based on current billing')</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">@lang('Subscription Payment')</h5>
                        <div class="float-end">
                            <button type="button" class="btn btn--info btn-sm addFeaturesBtn">@lang('Add Features')</button>
                        </div>
                        <p class="mb-0">
                            <small class="">@lang('You can pay for maximum') <span class="fw-bold">{{ gs()->maximum_payment_month }} @lang('months').</span>
                                <i class="text--warning">@lang('Your subscription expired on') {{ showDateTime(authOwner()->expire_at, 'd M,Y') }}.</i>
                            </small>
                        </p>
                    </div>
                    <div class="card-body">
                        @if ($pendingPayment)
                            <div class="alert alert-info p-3">
                                <p>@lang('You have a pending payment of') {{ showAmount($pendingPayment->amount) }} @lang('for') {{ $pendingPayment->pay_for_month }} @lang('months. Please wait for super admin response. You can see your payment history by click') <a href="{{ route('owner.payment.history') }}">@lang('here...')</a></p>
                            </div>
                        @endif

                        <div class="d-flex justify-content-center flex-wrap gap-2 my-3">
                            @php
                                $counter = floor(gs()->maximum_payment_month / 4);
                            @endphp

                            @for ($i = 1; $i <= $counter; $i++)
                                @php
                                    $months = $i * 4;
                                    $title = 'Pay For ' . $months . ' Months';
                                @endphp

                                <div class="paying_month" data-pay_for="{{ $months }}">
                                    <span class="title">{{ __($title) }}</span>
                                </div>
                            @endfor
                        </div>

                        <div class="form-group">
                            <label>@lang('Pay For')</label>
                            <div class="input-group">
                                <input type="number" min="1" max="{{ gs()->maximum_payment_month }}" class="form-control" name="pay_for_value" required>
                                <select class="form-select" name="pay_for_period" style="max-width: 120px;">
                                    <option value="months" selected>@lang('Months')</option>
                                    <option value="years">@lang('Years')</option>
                                </select>
                            </div>
                            <input type="hidden" name="pay_for_month" id="pay_for_month_hidden">
                        </div>

                        <div class="form-group select2-parent position-relative">
                            <label>@lang('Payment Via')</label>
                            <select class="form-control select2-gateway" name="gateway" required>
                                <option data-title="@lang('Select One')" value="">@lang('Select One')</option>

                                <option value="-1" data-charge="{{ showAmount(0) }}" data-title="@lang('Wallet Balance') ({{ showAmount(authOwner()->balance) }})">@lang('Wallet Balance')</option>

                                <option value="razorpay" data-charge="{{ showAmount(0) }}" data-title="@lang('Online')" >@lang('Online')</option>

                                @foreach ($gatewayCurrency as $data)
                                    <option data-gateway="{{ $data }}" data-title="{{ __($data->name) }}" data-img_url="{{ getImage(getFilePath('gateway') . '/' . $data->method->image) }}" data-min_amount="{{ showAmount($data->min_amount, currencyFormat: false) }}" data-max_amount="{{ showAmount($data->max_amount, currencyFormat: false) }}" data-charge="{{ showAmount($data->fixed_charge) }} + {{ getAmount($data->percent_charge) }}%" value="{{ $data->method_code }}" @selected(old('gateway') == $data->method_code)>
                                        {{ __($data->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>@lang('Per Month Bill')</span>
                                <span class="fw-bold">{{ showAmount(gs()->bill_per_month) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>@lang('Charge')</span>
                                <span class="fw-bold"><span class="charge">0</span> {{ __(gs()->cur_text) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>@lang('Payable')</span>
                                <span class="fw-bold"><span class="payable">0</span>{{ __(gs()->cur_text) }}</span>
                            </li>
                            <li class="list-group-item justify-content-between d-none rate-element">

                            </li>
                            <li class="list-group-item justify-content-between d-none in-site-cur">
                                <span>@lang('In') <span class="base-currency"></span></span>
                                <span class="finalAmount fw-bold">0</span>
                            </li>
                            <li class="list-group-item justify-content-center crypto_currency d-none">
                                <span>@lang('Conversion with') <span class="method_currency"></span> @lang('and final value will Show on next step')</span>
                            </li>
                        </ul>
                        <button class="btn btn--primary h-45 w-100 mt-3" type="submit">@lang('Pay Now')</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.payment.history') }}" class="btn btn-sm btn--primary"><i class="las la-list"></i>@lang('View History')</a>
@endpush

@push('script')
    <script>
        "use strict";

        (function($) {
            
            var planPrice = 0;

            function formatState(state) {
                let element = $(state.element);
                if (!element.data('img_url')) {
                    return $(`<span class="gateway-option">
                            <span class="title">${element.data('title')}</span>
                        </span>`);
                }

                return $(`<span class="gateway-option"><img src="${element.data('img_url')}">
                        <span class="title_wrapper">
                            <span class="title">${element.data('title')} (${element.data('min_amount')} - ${element.data('max_amount')})</span>
                            <span class="charge">@lang('Charge'): ${element.data('charge')}</span>
                        </span>
                    </span>`);
            };

            $('.select2-gateway').select2({
                dropdownParent: $('.select2-parent'),
                templateResult: formatState
            });
            
            $('.plan-radio').on('change', function() {
                // Reset styles
                $('.plan-card .card').removeClass('border-primary');
                // Re-apply border-success to current plan if it exists and is not selected (optional logic, but let's keep it simple)
                // Actually, let's just use border-primary for selection which overrides or co-exists.
                
                var selectedPlan = $('input[name=plan_selection]:checked');
                var planId = selectedPlan.val();
                
                // Add border to selected
                if (planId) {
                    selectedPlan.closest('.plan-card').find('.card').addClass('border-primary');
                }

                $('#plan_id').val(planId);
                
                if (planId) {
                    planPrice = parseFloat(selectedPlan.data('price'));
                    // Hide custom payment inputs
                    $('.paying_month').parent().addClass('d-none');
                    $('.form-group:has([name=pay_for_value])').addClass('d-none');
                    
                    // Remove required from hidden inputs
                    $('[name=pay_for_value]').removeAttr('required');
                    
                    // Reset custom payment values
                    $('[name=pay_for_value]').val('');
                    $('#pay_for_month_hidden').val('');
                    $('.paying_month').removeClass('selected');
                } else {
                    planPrice = 0;
                    // Show custom payment inputs
                    $('.paying_month').parent().removeClass('d-none');
                    $('.form-group:has([name=pay_for_value])').removeClass('d-none');
                    
                    // Add required back
                    $('[name=pay_for_value]').attr('required', true);
                }
                
                calculate();
            });

            $('.paying_month').on('click', function() {
                $('.paying_month').not($(this)).removeClass('selected');
                if ($(this).hasClass('selected')) {
                    $('[name=pay_for_value]').val('').trigger("change");
                } else {
                    let month = $(this).data('pay_for');
                    $('[name=pay_for_value]').val(month).trigger("change");
                    $('[name=pay_for_period]').val('months').trigger("change");
                }

                $(this).toggleClass('selected');
            })

            // Handle period change and value change
            function updatePayForMonth() {
                var value = Number($('[name=pay_for_value]').val());
                var period = $('[name=pay_for_period]').val();
                var months = period === 'years' ? value * 12 : value;
                
                $('#pay_for_month_hidden').val(months);
                
                var maxPaymentMonth = @json(gs()->maximum_payment_month);
                if (months > maxPaymentMonth) {
                    notify('error', `@lang('You can pay for maximum ${maxPaymentMonth} months')`);
                    $('[name=pay_for_value]').val('');
                    $('#pay_for_month_hidden').val('');
                    return;
                }
                calculate();
            }

            $('[name=pay_for_value]').on('change', updatePayForMonth);
            $('[name=pay_for_period]').on('change', updatePayForMonth);

            $('select[name=gateway]').change(function() {
                if (!$('select[name=gateway]').val()) {
                    $('.preview-details').addClass('d-none');
                    return false;
                }
                calculate();
            });

            function calculate() {
                var selectedGateway = $('select[name=gateway] option:selected').val();
                
                var amount = 0;
                if (planPrice > 0) {
                    amount = planPrice;
                } else {
                    var payFor = $('#pay_for_month_hidden').val() * 1;
                    var billPerMonth = @json(gs()->bill_per_month);
                    amount = payFor * billPerMonth;
                }

                if (!amount) {
                    amount = 0;
                }
                
                if (amount <= 0) {
                    $('.preview-details').addClass('d-none');
                    // Reset texts
                    $('.charge').text('0');
                    $('.payable').text('0');
                    $('.finalAmount').text('0');
                } else {
                    $('.preview-details').removeClass('d-none');
                }

                // If no gateway selected, just show the amount with 0 charge
                if (!selectedGateway) {
                    $('.charge').text('0.00');
                    $('.payable').text(amount.toFixed(2));
                    $('.list-group').removeClass('d-none');
                    $('.rate-element').addClass('d-none');
                    $('.in-site-cur').addClass('d-none');
                    $('.crypto_currency').addClass('d-none');
                    return;
                }

                if (selectedGateway == -1) {
                    $('.list-group').removeClass('d-none');
                    $('input[name=currency]').val("{{ gs()->cur_text }}");
                    
                    $('.charge').text('0.00');
                    $('.payable').text(amount.toFixed(2));
                    $('.finalAmount').text(amount.toFixed(2));
                    
                    $('.rate-element').addClass('d-none');
                    $('.in-site-cur').addClass('d-none');
                    $('.crypto_currency').addClass('d-none');
                    return;
                } else if (selectedGateway == 'razorpay') {
                    $('.list-group').removeClass('d-none');
                    $('.crypto_currency').addClass('d-none');
                    $('.rate-element').addClass('d-none');
                    $('.in-site-cur').addClass('d-none');
                    
                    $('.charge').text('0.00');
                    $('.payable').text(amount.toFixed(2));
                    $('input[name=currency]').val("{{ gs()->cur_text }}");
                    return;
                } else {
                    $('.list-group').removeClass('d-none');
                }

                var resource = $('select[name=gateway] option:selected').data('gateway');
                if (!resource) return;

                var fixed_charge = parseFloat(resource.fixed_charge);
                var percent_charge = parseFloat(resource.percent_charge);
                var rate = parseFloat(resource.rate)
                if (resource.method.crypto == 1) {
                    var toFixedDigit = 8;
                    $('.crypto_currency').removeClass('d-none');
                } else {
                    var toFixedDigit = 2;
                    $('.crypto_currency').addClass('d-none');
                }

                var charge = parseFloat(fixed_charge + (amount * percent_charge / 100)).toFixed(2);
                $('.charge').text(charge);
                var payable = parseFloat((parseFloat(amount) + parseFloat(charge))).toFixed(2);
                $('.payable').text(payable);
                
                var finalAmount = (parseFloat((parseFloat(amount) + parseFloat(charge))) * rate).toFixed(toFixedDigit);
                $('.finalAmount').text(finalAmount);
                if (resource.currency != '{{ gs()->cur_text }}') {
                    var rateElement = `<span class="fw-bold">@lang('Conversion Rate')</span> <span><span  class="fw-bold">1 {{ __(gs()->cur_text) }} = <span class="rate">${rate}</span>  <span class="method_currency">${resource.currency}</span></span></span>`;
                    $('.rate-element').html(rateElement)
                    $('.rate-element').removeClass('d-none');
                    $('.in-site-cur').removeClass('d-none');
                    $('.rate-element').addClass('d-flex');
                    $('.in-site-cur').addClass('d-flex');
                } else {
                    $('.rate-element').html('')
                    $('.rate-element').addClass('d-none');
                    $('.in-site-cur').addClass('d-none');
                    $('.rate-element').removeClass('d-flex');
                    $('.in-site-cur').removeClass('d-flex');
                }
                $('.method_currency').text(resource.currency);
                $('input[name=currency]').val(resource.currency);
            }

            $('[name=auto_payment]').on('change', function() {
                $('.autoPaymentForm').submit();
            })
        })(jQuery);
    </script>
@endpush

<div id="featuresPurchaseModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add Features')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.features.checkout') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Select')</th>
                                    <th>@lang('Feature')</th>
                                    <th>@lang('Price')</th>
                                    <th>@lang('Quantity')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $enabledFeatures = \App\Models\Feature::where('enabled', true)->orderBy('name')->get(); @endphp
                                @foreach($enabledFeatures as $feature)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="feature-check" name="features[{{ $feature->id }}][selected]" value="1" data-price="{{ getAmount($feature->price_amount) }}">
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ $feature->name }}</span>
                                    </td>
                                    <td>
                                        <span>{{ showAmount($feature->price_amount) }}</span>
                                    </td>
                                    <td style="max-width: 140px;">
                                        @if($feature->code === 'add_hotel')
                                            <input type="number" class="form-control feature-qty" name="features[{{ $feature->id }}][quantity]" value="1" min="1">
                                            <small class="text-muted d-block mt-1">@lang('Per Hotel')</small>
                                        @else
                                            <input type="hidden" class="feature-qty" name="features[{{ $feature->id }}][quantity]" value="1">
                                            <span>1</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="fw-bold">@lang('Total')</span>
                        </div>
                        <div>
                            <span class="fw-bold">
                                <span class="features-total">0.00</span> {{ __(gs()->cur_text) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary">@lang('Proceed to Pay')</button>
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                </div>
            </form>
        </div>
    </div>
 </div>

@push('script')
<script>
    (function($){
        "use strict";
        function calcTotal(){
            var total = 0;
            $('#featuresPurchaseModal .feature-check').each(function(){
                if($(this).is(':checked')){
                    var price = parseFloat($(this).data('price')) || 0;
                    var qty = parseInt($(this).closest('tr').find('.feature-qty').val()) || 1;
                    total += price * qty;
                }
            });
            $('#featuresPurchaseModal .features-total').text(total.toFixed(2));
        }
        $(document).on('change', '#featuresPurchaseModal .feature-check', calcTotal);
        $(document).on('change', '#featuresPurchaseModal .feature-qty', calcTotal);
        $('.addFeaturesBtn').on('click', function(){
            $('#featuresPurchaseModal').modal('show');
            calcTotal();
        });
    })(jQuery);
</script>
@endpush

@push('style')
    <style>
        .paying_month {
            border: 1px solid #ebebeb;
            padding: 20px 30px;
            border-radius: 10px;
            cursor: pointer;
            background: #ebebeb75;
        }

        .paying_month.selected {
            background-color: #4634ff;
        }

        .paying_month.selected .title {
            color: #fff;
        }

        .gateway-option {
            display: flex;
            justify-content: start;
            align-items: center;
        }

        .gateway-option img {
            height: 40px;
        }

        .gateway-option .title_wrapper {
            margin-left: 10px;
            display: flex;
            flex-direction: column;
        }

        .gateway-option .title {
            font-weight: 600;
            font-size: 13px;
        }

        .gateway-option .charge {
            font-size: 12px;
        }
    </style>
@endpush
