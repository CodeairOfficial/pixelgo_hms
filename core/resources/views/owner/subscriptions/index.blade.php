@extends('owner.layouts.app')
@section('panel')
    <div class="row mb-4">
        <div class="col-lg-12">
            <h4 class="mb-3">@lang('My Subscriptions')</h4>
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Plan Name')</th>
                                <th>@lang('Modes')</th>
                                <th>@lang('Outlets')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Expires At')</th>
                                <th>@lang('Status')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($subscriptions as $subscription)
                            <tr>
                                <td><span class="fw-bold">{{@$subscription->businessPlan->name ?? 'N/A'}}</span></td>
                                <td>
                                    @if(is_array($subscription->modes))
                                        @foreach($subscription->modes as $mode)
                                            <span class="badge badge--info">{{ ucfirst($mode) }}</span>
                                        @endforeach
                                    @else
                                        {{ ucfirst($subscription->mode) }}
                                    @endif
                                </td>
                                <td>{{ $subscription->outlets }}</td>
                                <td>{{ showAmount($subscription->price) }} {{ gs('cur_text') }}</td>
                                <td>{{ $subscription->expires_at ? showDateTime($subscription->expires_at, 'Y-m-d') : 'Lifetime' }}</td>
                                <td>
                                    @if($subscription->isActive())
                                        <span class="badge badge--success">@lang('Active')</span>
                                    @else
                                        <span class="badge badge--danger">@lang('Expired')</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h4 class="mb-3">@lang('Available Add-on Plans')</h4>
            <div class="row">
                @foreach($availablePlans as $plan)
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white text-center">
                            <h5 class="text-white mb-0">{{ $plan->name }}</h5>
                            <div class="mt-2">
                                @if(is_array($plan->modes))
                                    @foreach($plan->modes as $mode)
                                        <span class="badge badge--light text-primary">{{ ucfirst($mode) }}</span>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h3 class="card-title pricing-card-title">{{ showAmount($plan->base_price) }} {{ gs('cur_text') }} <small class="text-muted">/ {{ $plan->billing_cycle == 'yearly' ? 'yr' : 'mo' }}</small></h3>
                            <p class="text-muted">Base price includes 1 outlet.</p>
                            <p>Additional outlets: {{ showAmount($plan->additional_outlet_price) }} {{ gs('cur_text') }} / each</p>
                            <ul class="list-unstyled mt-3 mb-4 text-start">
                                @if(is_array($plan->features))
                                    @foreach($plan->features as $feature)
                                        <li><i class="la la-check text-success"></i> {{ $feature }}</li>
                                    @endforeach
                                @endif
                            </ul>
                            <button type="button" class="btn btn-lg w-100 btn-outline-primary purchaseBtn" 
                                data-id="{{ $plan->id }}" 
                                data-name="{{ $plan->name }}" 
                                data-base_price="{{ getAmount($plan->base_price) }}" 
                                data-additional_price="{{ getAmount($plan->additional_outlet_price) }}">
                                Purchase
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Purchase Modal -->
    <div class="modal fade" id="purchaseModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">@lang('Purchase Plan')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('owner.subscriptions.purchase') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan_id" id="plan_id">
                    <div class="modal-body">
                        <h6 id="plan_name" class="mb-3"></h6>
                        <div class="form-group">
                            <label>@lang('Number of Outlets')</label>
                            <input type="number" name="outlets" id="outlets" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="mt-3">
                            <p>Base Price: <span id="base_price_display"></span> {{ gs('cur_text') }}</p>
                            <p>Additional Outlets: <span id="additional_price_display"></span> {{ gs('cur_text') }}</p>
                            <hr>
                            <h5>Total Price: <span id="total_price_display"></span> {{ gs('cur_text') }}</h5>
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <label class="form-label font-weight-bold mb-2">@lang('Select Payment Method')</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check custom--radio">
                                    <input class="form-check-input" type="radio" name="payment_method" id="pay_razorpay" value="razorpay" checked>
                                    <label class="form-check-label font-weight-bold cursor-pointer" for="pay_razorpay">
                                        <i class="las la-credit-card text--primary"></i> @lang('Razorpay (Online)')
                                    </label>
                                </div>
                                <div class="form-check custom--radio ms-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="pay_wallet" value="wallet">
                                    <label class="form-check-label font-weight-bold cursor-pointer" for="pay_wallet">
                                        <i class="las la-wallet text--success"></i> @lang('Wallet Balance') ({{ showAmount(authOwner()->balance) }} {{ gs('cur_text') }})
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Pay Now')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('script')
<script>
    (function ($) {
        "use strict";
        
        let currentBasePrice = 0;
        let currentAdditionalPrice = 0;

        $('.purchaseBtn').on('click', function () {
            var modal = $('#purchaseModal');
            var data = $(this).data();
            
            $('#plan_id').val(data.id);
            $('#plan_name').text(data.name);
            
            currentBasePrice = parseFloat(data.base_price);
            currentAdditionalPrice = parseFloat(data.additional_price);
            
            $('#outlets').val(1);
            calculateTotal();
            
            modal.modal('show');
        });

        $('#outlets').on('input', function() {
            calculateTotal();
        });

        function calculateTotal() {
            let outlets = parseInt($('#outlets').val()) || 1;
            if (outlets < 1) outlets = 1;
            
            let total = currentBasePrice + (currentAdditionalPrice * (outlets - 1));
            let additionalCost = currentAdditionalPrice * (outlets - 1);
            
            $('#base_price_display').text(currentBasePrice.toFixed(2));
            $('#additional_price_display').text(additionalCost.toFixed(2));
            $('#total_price_display').text(total.toFixed(2));
        }
    })(jQuery);
</script>
@endpush
