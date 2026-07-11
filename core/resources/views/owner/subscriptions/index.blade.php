@extends('owner.layouts.app')
@section('panel')
    <div class="card b-radius--10 shadow-sm border-0 mb-4 bg-white p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h4 class="font-weight-bold text-dark mb-1">@lang('Enterprise Billing & Software Hub')</h4>
                <p class="text-muted small mb-0">@lang('All-in-one control center for operating modules, active branch limits, invoices, and wallet top-ups.')</p>
            </div>
            <ul class="nav nav-pills custom--pills gap-2" id="subBillingTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active px-4 py-2 font-weight-bold d-flex align-items-center gap-2 shadow-sm" id="pills-modules-tab" data-bs-toggle="pill" data-bs-target="#pills-modules" type="button" role="tab">
                        <i class="las la-layer-group fs-5"></i> @lang('Operating Modules & OS Calculator')
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 font-weight-bold d-flex align-items-center gap-2 shadow-sm" id="pills-history-tab" data-bs-toggle="pill" data-bs-target="#pills-history" type="button" role="tab">
                        <i class="las la-file-invoice-dollar fs-5"></i> @lang('Invoices & Payment Logs')
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2 font-weight-bold d-flex align-items-center gap-2 shadow-sm" id="pills-wallet-tab" data-bs-toggle="pill" data-bs-target="#pills-wallet" type="button" role="tab">
                        <i class="las la-wallet fs-5"></i> @lang('Wallet Top-Up & Auto-Pay')
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content" id="subBillingTabsContent">
        <div class="tab-pane fade show active" id="pills-modules" role="tabpanel" aria-labelledby="pills-modules-tab">

    <div class="row mb-5">
        <div class="col-lg-12">
            <div class="card b-radius--10 shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Plan Name')</th>
                                <th>@lang('Operating Modes')</th>
                                <th>@lang('Active Outlets')</th>
                                <th>@lang('Amount Paid')</th>
                                <th>@lang('Expires At')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Actions')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($subscriptions as $subscription)
                            @php
                                $plan = $subscription->businessPlan ?: \App\Models\BusinessPlan::find($subscription->business_plan_id);
                                $planName = @$plan->name ?: (@$subscription->plan_name ?: 'Hotel Pro');
                                $planModes = @$plan->modes;
                                if (!$planModes && @$subscription->modes) {
                                    $planModes = $subscription->modes;
                                }
                                if (!$planModes && @$subscription->mode && $subscription->mode !== '') {
                                    $planModes = [$subscription->mode];
                                }
                                if (!$planModes || (is_array($planModes) && count($planModes) === 0)) {
                                    $planModes = ['hotel'];
                                }
                                if (is_string($planModes)) {
                                    $planModes = json_decode($planModes, true) ?? ['hotel'];
                                }
                                $basePrice = @$plan->base_price ?: 0;
                                $outletPrice = @$plan->additional_outlet_price ?: 0;
                                $billingCycle = @$plan->billing_cycle ?: 'yearly';
                            @endphp
                            <tr>
                                <td><span class="fw-bold text--primary">{{ $planName }}</span></td>
                                <td>
                                    @foreach($planModes as $mode)
                                        <span class="mode-badge">{{ ucfirst($mode) }}</span>
                                    @endforeach
                                </td>
                                <td><span class="fw-bold">{{ $subscription->outlets }} @lang('Outlet(s)')</span></td>
                                <td><span class="fw-bold">{{ showAmount($subscription->price) }} {{ gs('cur_text') }}</span></td>
                                <td>{{ $subscription->expires_at ? showDateTime($subscription->expires_at, 'Y-m-d') : 'Lifetime' }}</td>
                                <td>
                                    @if($subscription->status == 2)
                                        <span class="badge badge--warning px-3 py-1">@lang('Suspended')</span>
                                    @elseif($subscription->isActive())
                                        <span class="badge badge--success px-3 py-1">@lang('Active')</span>
                                    @else
                                        <span class="badge badge--danger px-3 py-1">@lang('Expired')</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="btn btn-sm btn--primary extendPlanBtn d-flex align-items-center gap-1 shadow-sm"
                                                data-id="{{ $subscription->id }}"
                                                data-name="{{ $planName }}"
                                                data-outlets="{{ $subscription->outlets }}"
                                                data-base="{{ $basePrice }}"
                                                data-outlet-price="{{ $outletPrice }}"
                                                data-cycle="{{ ucfirst($billingCycle) }}"
                                                data-expires="{{ $subscription->expires_at ? showDateTime($subscription->expires_at, 'Y-m-d') : 'Lifetime' }}">
                                            <i class="las la-sync-alt"></i> @lang('Extend / Add Outlets')
                                        </button>
                                        @if($subscription->status == 1)
                                            <form action="{{ route('owner.subscriptions.suspend', $subscription->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to pause/suspend this plan? Associated outlets will be temporarily deactivated.');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn--warning d-flex align-items-center gap-1 shadow-sm" title="@lang('Pause / Suspend Plan')">
                                                    <i class="las la-pause-circle"></i> @lang('Suspend')
                                                </button>
                                            </form>
                                        @elseif($subscription->status == 2)
                                            <form action="{{ route('owner.subscriptions.suspend', $subscription->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to resume and reactivate this plan?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn--success d-flex align-items-center gap-1 shadow-sm" title="@lang('Resume Plan')">
                                                    <i class="las la-play-circle"></i> @lang('Resume')
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center py-4" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ClickUp-Style High-Fidelity Modular Subscription & Outlet Cost Calculator -->
    <!-- ClickUp-Style High-Fidelity Modular Subscription & Outlet Cost Calculator -->
    <div class="row justify-content-center mb-5" id="calc-section">
        <div class="col-lg-12">
            <div class="text-center mb-4">
                <h2 class="calc-main-title font-weight-bold text-dark mb-2">@lang('Cut Costs & Scale with PixelGo Modular OS')</h2>
                <p class="text-muted lead mb-0">@lang('Interactive app grid & dynamic cost calculator. Add or remove modules and scale outlets across your brand to see instant real-time savings.')</p>
            </div>

            <div class="calc-outer-card p-3 shadow-lg">
                <div class="calc-inner-grid d-flex flex-column flex-lg-row gap-4 position-relative">
                    
                    <!-- Left Panel: Interactive App/Module Selection Grid -->
                    <div class="calc-left-panel flex-grow-1 bg-white p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                                <h4 class="font-weight-bold text-dark mb-0">@lang('Which operating modules do you need?')</h4>
                                <span class="badge bg-light text-primary border px-3 py-2">@lang('Click cards to select/deselect')</span>
                            </div>

                            <div class="calc-apps-grid mb-4">
                                @foreach($availablePlans->unique('name') as $plan)
                                    @php
                                        $modes = is_array($plan->modes) ? $plan->modes : (json_decode($plan->modes, true) ?? ['hotel']);
                                        $primaryMode = $modes[0] ?? 'hotel';
                                        $iconClass = 'las la-hotel';
                                        $iconColor = '#34A853';
                                        if($primaryMode == 'restaurant') { $iconClass = 'las la-utensils'; $iconColor = '#FF7A59'; }
                                        elseif($primaryMode == 'bar') { $iconClass = 'las la-glass-martini-alt'; $iconColor = '#7B2CBF'; }
                                        elseif($primaryMode == 'banquet') { $iconClass = 'las la-crown'; $iconColor = '#00A1E0'; }
                                        elseif($primaryMode == 'resort') { $iconClass = 'las la-umbrella-beach'; $iconColor = '#10A37F'; }
                                        elseif(count($modes) > 3) { $iconClass = 'las la-rocket'; $iconColor = '#F65F5C'; }
                                    @endphp
                                    <div class="calc-app-card position-relative p-3 rounded-3 border transition-all cursor-pointer d-flex flex-column align-items-center text-center justify-content-center"
                                         id="plan-card-{{ $plan->id }}"
                                         data-id="{{ $plan->id }}"
                                         data-name="{{ $plan->name }}"
                                         data-base="{{ $plan->base_price }}"
                                         data-additional="{{ $plan->additional_outlet_price }}"
                                         data-cycle="{{ $plan->billing_cycle }}">
                                         
                                         <!-- Active Checkmark Badge -->
                                         <div class="calc-checkmark shadow-sm position-absolute rounded-circle d-none align-items-center justify-content-center">
                                             <i class="las la-check text-white font-weight-bold"></i>
                                         </div>

                                         <div class="calc-icon-wrapper mb-2" style="color: {{ $iconColor }};">
                                             <i class="{{ $iconClass }} display-6"></i>
                                         </div>
                                         <h6 class="font-weight-bold text-dark mb-1 calc-app-name">{{ $plan->name }}</h6>
                                         <span class="calc-app-price text-muted small fw-bold">{{ showAmount($plan->base_price) }} {{ gs('cur_text') }}/{{ $plan->billing_cycle == 'yearly' ? 'yr' : 'mo' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- User Count / Outlets Stepper Bar -->
                        <div class="calc-outlets-section pt-4 border-top">
                            <label class="d-block font-weight-bold text-dark mb-3">
                                <i class="las la-store-alt text-primary me-1 display-6 align-middle"></i>
                                @lang('How many outlets / branches operate under your brand?')
                            </label>
                            <div class="d-flex align-items-center gap-3">
                                <button type="button" id="btnMinusOutlet" class="btn btn-light border calc-stepper-btn rounded-3 text-dark fw-bold shadow-sm d-flex align-items-center justify-content-center">
                                    <i class="las la-minus"></i>
                                </button>
                                <div class="position-relative">
                                    <input type="number" id="calcOutletsInput" value="1" min="1" max="500" class="form-control calc-outlets-input text-center fw-bold rounded-3 shadow-sm border-2 text-dark">
                                </div>
                                <button type="button" id="btnPlusOutlet" class="btn btn-light border calc-stepper-btn rounded-3 text-dark fw-bold shadow-sm d-flex align-items-center justify-content-center">
                                    <i class="las la-plus"></i>
                                </button>
                                <span class="text-muted ms-2 d-none d-sm-inline">@lang('Real-time price scaling per branch')</span>
                            </div>
                        </div>
                    </div>

                    <!-- Center Floating Chevrons Divider -->
                    <div class="calc-divider-badge shadow-lg position-absolute rounded-circle d-none d-lg-flex align-items-center justify-content-center">
                        <i class="las la-angle-double-right text-white display-6"></i>
                    </div>

                    <!-- Right Panel: Dynamic Savings & Cost Calculation -->
                    <div class="calc-right-panel flex-grow-1 bg-white p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <!-- Extension / Modification Banner Box (Integrated directly into modular layout) -->
                            <div id="calc-extension-controls" class="mb-4 p-4 rounded-4 border shadow-sm" style="display: none; background: linear-gradient(to right, #eff6ff, #f8fafc); border-color: #3b82f6 !important;">
                                <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
                                    <div>
                                        <span class="badge bg--primary px-3 py-1 mb-2 rounded-pill fw-bold" style="letter-spacing: 0.5px;">@lang('MODIFYING SUBSCRIPTION')</span>
                                        <h4 class="font-weight-bold text-dark mb-1 d-flex align-items-center gap-2">
                                            <i class="las la-sync-alt text--primary display-6"></i> <span id="calc-ext-plan-title">Plan Name</span>
                                        </h4>
                                        <small class="text-muted fw-bold d-block mt-1" id="calc-ext-meta"></small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1 rounded-pill px-3 shadow-sm" id="btnCancelExtension" title="@lang('Switch back to New Purchase Mode')">
                                        <i class="las la-times"></i> @lang('Exit & Switch to New Plan')
                                    </button>
                                </div>

                                <label class="form-label font-weight-bold text-dark mb-2 text-uppercase small">@lang('Select Modification Action')</label>
                                <div class="d-flex flex-column gap-2 mb-3">
                                    <div class="form-check custom--radio p-3 border rounded-3 bg-white d-flex align-items-center shadow-sm cursor-pointer">
                                        <input class="form-check-input calc-ext-radio" type="radio" name="cext_action_type" id="cext_duration" value="duration" checked>
                                        <label class="form-check-label font-weight-bold cursor-pointer ms-2 w-100" for="cext_duration">
                                            @lang('Extend Expiry Date / Renew Plan') <span class="text-muted small d-block">@lang('Adds 1 full cycle (+1 year or +1 month)')</span>
                                        </label>
                                    </div>
                                    <div class="form-check custom--radio p-3 border rounded-3 bg-white d-flex align-items-center shadow-sm cursor-pointer">
                                        <input class="form-check-input calc-ext-radio" type="radio" name="cext_action_type" id="cext_outlets" value="outlets">
                                        <label class="form-check-label font-weight-bold cursor-pointer ms-2 w-100" for="cext_outlets">
                                            @lang('Add Extra Outlets Only') <span class="text-muted small d-block">@lang('Expand branch limits without changing expiry')</span>
                                        </label>
                                    </div>
                                    <div class="form-check custom--radio p-3 border rounded-3 bg-white d-flex align-items-center shadow-sm cursor-pointer">
                                        <input class="form-check-input calc-ext-radio" type="radio" name="cext_action_type" id="cext_both" value="both">
                                        <label class="form-check-label font-weight-bold cursor-pointer ms-2 w-100" for="cext_both">
                                            @lang('Both (Renew & Add Extra Outlets)') <span class="text-muted small d-block">@lang('Extend expiry and increase your branch limits')</span>
                                        </label>
                                    </div>
                                </div>

                                <div id="cext_outlets_wrapper" class="p-3 bg-white rounded-3 border shadow-sm" style="display: none;">
                                    <label class="form-label font-weight-bold text-dark mb-2">@lang('Number of Extra Outlets to Add')</label>
                                    <input type="number" id="cext_extra_outlets" class="form-control text-center fw-bold text-dark py-2 border-2" value="1" min="1" max="500">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-baseline mb-3 border-bottom pb-3" id="calc-normal-header">
                                <h4 class="font-weight-bold text-dark mb-0">@lang('Modules to activate')</h4>
                                <span class="text-muted small fw-bold">@lang('for') <span id="calc-outlets-display" class="text-primary font-weight-bold px-2 py-1 bg-light rounded border">1</span> @lang('outlet(s)')</span>
                            </div>

                            <!-- Selected Plans Breakdown List -->
                            <div id="selected-plans-list" class="mb-4 space-y-3">
                                <!-- Populated dynamically by JS -->
                            </div>

                            <div class="border-top pt-3 mt-3">
                                <div class="d-flex justify-content-between align-items-center text-muted mb-2" id="calc-standalone-row">
                                    <span>@lang('Standalone Legacy Vendor Cost')</span>
                                    <span id="calc-standalone-cost" class="text-decoration-line-through">₹0.00 / yr</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center font-weight-bold text-dark h5 mb-0">
                                    <span>@lang('NET PIXELGO TOTAL')</span>
                                    <span id="calc-total-display" class="text-primary fw-bold">₹0.00 / mo</span>
                                </div>
                            </div>
                        </div>

                        <!-- Savings Highlight & Direct Action Checkout -->
                        <div class="calc-checkout-box mt-4 pt-4 border-top">
                            <div class="mb-4" id="calc-savings-box">
                                <h3 id="calc-savings-banner" class="calc-savings-gradient font-weight-bold mb-2">
                                    Save ₹0 / year
                                </h3>
                                <p id="calc-savings-text" class="text-muted small mb-0 leading-relaxed">
                                    @lang('Consolidating your hospitality stack into PixelGo saves your brand thousands every year compared to fragmented single-module software.')
                                </p>
                            </div>

                            <!-- Payment Method Selector -->
                            <form action="{{ route('owner.subscriptions.purchase') }}" method="POST" id="calcPurchaseForm">
                                @csrf
                                <input type="hidden" name="plan_id" id="calc_plan_id" value="">
                                <input type="hidden" name="outlets" id="calc_outlets" value="1">
                                <input type="hidden" name="action_type" id="calc_action_type" value="duration" disabled>
                                <input type="hidden" name="extra_outlets" id="calc_extra_outlets" value="0" disabled>
                                
                                <div class="calc-payment-box mb-4 p-3 rounded-3 border">
                                    <label class="d-block font-weight-bold mb-2 small text-uppercase calc-payment-label">@lang('Select Payment Method')</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check custom--radio me-3 d-flex align-items-center">
                                            <input class="form-check-input" type="radio" name="payment_method" id="calc_pay_razorpay" value="razorpay" checked>
                                            <label class="form-check-label font-weight-bold cursor-pointer ms-2 calc-radio-label" for="calc_pay_razorpay">
                                                <i class="las la-credit-card text--primary display-6 me-1 align-middle"></i> @lang('Razorpay (Online / UPI)')
                                            </label>
                                        </div>
                                        <div class="form-check custom--radio d-flex align-items-center">
                                            <input class="form-check-input" type="radio" name="payment_method" id="calc_pay_wallet" value="wallet">
                                            <label class="form-check-label font-weight-bold cursor-pointer ms-2 calc-radio-label" for="calc_pay_wallet">
                                                <i class="las la-wallet text--success display-6 me-1 align-middle"></i> @lang('Wallet Balance') ({{ showAmount(authOwner()?->balance ?? 0) }} {{ gs('cur_text') }})
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" id="calcPurchaseBtn" style="color: #ffffff !important;" class="btn calc-submit-btn w-100 py-3 rounded-3 text-white font-weight-bold shadow-lg d-flex align-items-center justify-content-center gap-2">
                                    <span style="color: #ffffff !important;" id="calcPurchaseBtnText">@lang('Activate Selected Plans Now')</span>
                                    <i class="las la-arrow-right display-6" style="color: #ffffff !important;"></i>
                                </button>
                            </form>

                            <div class="mt-3 text-center">
                                <a href="javascript:void(0)" class="text-primary small fw-bold text-decoration-none" data-bs-toggle="modal" data-bs-target="#customQuoteModal">
                                    <i class="las la-file-invoice me-1"></i> @lang('Need an enterprise custom quote for 10+ outlets?')
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Legacy Purchase Modal (for backup compatibility) -->
    <div class="modal fade" id="purchaseModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg--primary">
                    <h5 class="modal-title text-white" id="modalTitle">@lang('Confirm Modular Activation')</h5>
                    <button type="button" class="close text-white" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('owner.subscriptions.purchase') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan_id" id="plan_id">
                    <div class="modal-body p-4">
                        <h5 id="plan_name" class="font-weight-bold text-dark mb-3"></h5>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark">@lang('Number of Outlets / Branches')</label>
                            <input type="number" name="outlets" id="outlets" class="form-control text-center fw-bold text-dark" value="1" min="1" required>
                        </div>
                        <div class="calc-payment-box p-3 rounded mb-3 border">
                            <div class="d-flex justify-content-between mb-1 text-dark">
                                <span>@lang('Base Plan Fee'):</span>
                                <span class="fw-bold"><span id="base_price_display">0</span> {{ gs('cur_text') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 text-dark">
                                <span>@lang('Additional Outlets Fee'):</span>
                                <span class="fw-bold"><span id="additional_price_display">0</span> {{ gs('cur_text') }}</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between text-primary h5 mb-0">
                                <span class="font-weight-bold">@lang('Total Amount Payable'):</span>
                                <span class="fw-bold"><span id="total_price_display">0</span> {{ gs('cur_text') }}</span>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label font-weight-bold mb-2 text-dark">@lang('Payment Method')</label>
                            <div class="calc-payment-box p-3 rounded border">
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check custom--radio d-flex align-items-center">
                                        <input class="form-check-input" type="radio" name="payment_method" id="pay_razorpay" value="razorpay" checked>
                                        <label class="form-check-label font-weight-bold cursor-pointer ms-2 calc-radio-label" for="pay_razorpay">
                                            <i class="las la-credit-card text--primary display-6 me-1 align-middle"></i> @lang('Razorpay (Online)')
                                        </label>
                                    </div>
                                    <div class="form-check custom--radio ms-3 d-flex align-items-center">
                                        <input class="form-check-input" type="radio" name="payment_method" id="pay_wallet" value="wallet">
                                        <label class="form-check-label font-weight-bold cursor-pointer ms-2 calc-radio-label" for="pay_wallet">
                                            <i class="las la-wallet text--success display-6 me-1 align-middle"></i> @lang('Wallet Balance')
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="submit" class="btn btn--primary w-100 py-2">@lang('Confirm & Pay Now')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Custom Quote Modal -->
    <div class="modal fade" id="customQuoteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #f1f5f9 !important; border-bottom: 1px solid #cbd5e1 !important;">
                    <h5 class="modal-title" style="color: #0f172a !important; font-weight: 800 !important;">@lang('Enterprise Multi-Outlet Quote')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" style="color: #0f172a !important; opacity: 1 !important; font-size: 1.5rem !important;">
                        <i class="las la-times" style="color: #0f172a !important;"></i>
                    </button>
                </div>
                @php
                    $contactConfig = getContent('contact_us.content', true) ?? getContent('contact.content', true);
                    $cfgEmail = @$contactConfig->data_values->email ?: 'hello@pixelo.live';
                    $cfgPhone = @$contactConfig->data_values->contact_number ?: (@$contactConfig->data_values->phone ?: '+91-9584215603');
                @endphp
                <div class="modal-body p-4 text-center">
                    <i class="las la-handshake display-1 text-primary mb-3"></i>
                    <h4 class="text-dark font-weight-bold">@lang('Managing 10 or more outlets across India?')</h4>
                    <p class="text-muted">@lang('Our enterprise solutions engineering team provides custom SLAs, dedicated account managers, and volume-discounted pricing brackets tailored directly for multi-property chains.')</p>
                    <div class="calc-payment-box p-3 rounded text-start mb-3 border">
                        <p class="mb-1 text-dark"><i class="las la-envelope text-primary me-2"></i> <strong>@lang('Email'):</strong> <a href="mailto:{{ $cfgEmail }}" class="text-dark fw-bold text-decoration-none">{{ $cfgEmail }}</a></p>
                        <p class="mb-0 text-dark"><i class="las la-phone text-success me-2"></i> <strong>@lang('Priority Desk'):</strong> <a href="tel:{{ $cfgPhone }}" class="text-dark fw-bold text-decoration-none">{{ $cfgPhone }}</a></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark w-100" data-bs-dismiss="modal">@lang('Close')</button>
                </div>
            </div>
        </div>
    </div>
    </div> <!-- /#pills-modules -->

    <div class="tab-pane fade" id="pills-history" role="tabpanel" aria-labelledby="pills-history-tab">
        <div class="card b-radius--10 shadow-sm border-0 mb-4">
            <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 font-weight-bold text-dark"><i class="las la-file-invoice-dollar text-primary me-2"></i>@lang('Subscription Invoices & Payment Logs')</h5>
                <span class="badge badge--info py-2 px-3">@lang('Complete Audit Trail')</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Gateway | Transaction')</th>
                                <th>@lang('Initiated At')</th>
                                <th>@lang('Pay For')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Conversion')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Details')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deposits as $deposit)
                                <tr>
                                    <td>
                                        <span class="fw-bold"> <span class="text-primary">{{ __($deposit->gateway?->name) }}</span> </span>
                                        <br>
                                        <small> {{ $deposit->trx }} </small>
                                    </td>
                                    <td>
                                        {{ showDateTime($deposit->created_at) }}
                                    </td>
                                    <td>
                                        @php
                                            $details = $deposit->detail;
                                            $planId = $details->plan_id ?? null;
                                            $planName = null;
                                            if($planId){
                                                $plan = \App\Models\Plan::find($planId);
                                                $planName = $plan ? $plan->name : null;
                                            }
                                        @endphp
                                        
                                        @if($planName)
                                            <span class="fw-bold text-primary">{{ $planName }}</span>
                                        @else
                                            <span class="fw-bold">{{ $deposit->pay_for_month }} {{ Str::plural('month', $deposit->pay_for_month) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ showAmount($deposit->amount) }} + <span class="text-danger" data-bs-toggle="tooltip" title="@lang('Charge')">{{ showAmount($deposit->charge) }} </span>
                                        <br>
                                        <strong data-bs-toggle="tooltip" title="@lang('Amount with charge')">
                                            {{ showAmount($deposit->amount + $deposit->charge) }}
                                        </strong>
                                    </td>
                                    <td>
                                        1 {{ __(gs()->cur_text) }} = {{ showAmount($deposit->rate, currencyFormat:false) }} {{ __($deposit->method_currency) }}
                                        <br>
                                        <strong>{{ showAmount($deposit->final_amount, currencyFormat:false) }} {{ __($deposit->method_currency) }}</strong>
                                    </td>
                                    <td>
                                        @php echo $deposit->statusBadge @endphp
                                    </td>
                                    @php
                                        $details = $deposit->detail != null ? json_encode($deposit->detail) : null;
                                    @endphp
                                    <td>
                                        <button @if ($deposit->method_code >= 1000) data-info="{{ $details }}" @endif @if ($deposit->status == Status::PAYMENT_REJECT) data-admin_feedback="{{ $deposit->admin_feedback }}" @endif class="btn btn-sm btn-outline--primary @if ($deposit->method_code >= 1000) detailBtn @else disabled @endif" title="@lang('Detail')"
                                            type="button"><i class="la la-desktop"></i>@lang('Detail')</button>
                                    </td>
                                    <td>
                                        <a href="{{ route('owner.payment.print', $deposit->id) }}" class="btn btn-sm btn-outline--info" target="_blank" title="@lang('Print Receipt')">
                                            <i class="las la-print"></i> @lang('Print')
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center" colspan="100%">@lang('No subscription payment invoices found')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($deposits->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($deposits) }}
                </div>
            @endif
        </div>
    </div> <!-- /#pills-history -->

    <div class="tab-pane fade" id="pills-wallet" role="tabpanel" aria-labelledby="pills-wallet-tab">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="card b-radius--10 shadow-sm border-0 mb-4">
                    <div class="card-header bg-white p-3 border-bottom">
                        <h5 class="mb-0 font-weight-bold text-dark"><i class="las la-sync text-success me-2"></i>@lang('Auto-Payment Configuration')</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('owner.update.auto.payment.status') }}" class="autoPaymentForm" method="POST">
                            @csrf
                            <div class="d-flex flex-wrap flex-sm-nowrap gap-3 justify-content-between align-items-center">
                                <div>
                                    <p class="fw-bold mb-1 text-dark fs-6">@lang('Automatic Renewal Billing')</p>
                                    <p class="mb-0 text-muted small">
                                        @lang('If auto-payment is enabled, your monthly subscription renewal fee is handled automatically from your available wallet balance.')
                                    </p>
                                </div>
                                <div class="form-group mb-0">
                                    <input @if (authOwner()->auto_payment) checked @endif data-bs-toggle="toggle" data-height="35" data-off="@lang('Off')" data-offstyle="-danger" data-on="@lang('On')" data-onstyle="-success" data-size="large" data-width="100%" name="auto_payment" type="checkbox" onchange="this.form.submit()">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card b-radius--10 shadow-sm border-0 mb-4">
                    <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 font-weight-bold text-dark"><i class="las la-wallet text-primary me-2"></i>@lang('Manual Wallet Top-Up & Payment Gateways')</h5>
                        <span class="badge badge--success py-2 px-3">@lang('Advance Top-Up')</span>
                    </div>
                    <div class="card-body p-4">
                        @if ($pendingPayment)
                            <div class="alert alert-info p-3 mb-4 b-radius--5">
                                <i class="las la-info-circle fs-5 me-1"></i>
                                @lang('You have a pending manual payment of') <strong>{{ showAmount($pendingPayment->amount) }}</strong> @lang('for') {{ $pendingPayment->pay_for_month }} @lang('months. Please wait for super admin verification.')
                            </div>
                        @endif

                        <form action="{{ route('owner.deposit.insert') }}" method="post">
                            @csrf
                            <input name="currency" type="hidden">
                            <input type="hidden" name="plan_id" id="plan_id" value="{{ authOwner()->plan_id ?? '' }}">
                            <input type="hidden" name="pay_for_month" id="pay_for_month" value="1">

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label font-weight-bold text-dark">@lang('Select Payment Gateway')</label>
                                        <select class="form-select form--control" name="gateway" required id="gatewaySelect">
                                            <option value="">@lang('Select One')</option>
                                            <option value="razorpay" 
                                                data-currency="{{ gs()->cur_text }}"
                                                data-max_amount="1000000"
                                                data-min_amount="1"
                                                data-percent_charge="0"
                                                data-fixed_charge="0">
                                                @lang('Online (Razorpay / Cards / UPI)')
                                            </option>
                                            <option value="-1" 
                                                data-currency="{{ gs()->cur_text }}"
                                                data-max_amount="{{ showAmount(authOwner()?->balance ?? 0, currencyFormat:false) }}"
                                                data-min_amount="1"
                                                data-percent_charge="0"
                                                data-fixed_charge="0">
                                                @lang('Wallet Balance') ({{ showAmount(authOwner()?->balance ?? 0) }} {{ gs('cur_text') }})
                                            </option>
                                            @foreach ($gatewayCurrency as $data)
                                                <option data-currency="{{ $data->currency }}"
                                                    data-max_amount="{{ showAmount($data->max_amount, currencyFormat:false) }}"
                                                    data-min_amount="{{ showAmount($data->min_amount, currencyFormat:false) }}"
                                                    data-percent_charge="{{ showAmount($data->percent_charge, currencyFormat:false) }}"
                                                    data-fixed_charge="{{ showAmount($data->fixed_charge, currencyFormat:false) }}"
                                                    value="{{ $data->method_code }}">
                                                    {{ __($data->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label font-weight-bold text-dark">@lang('Deposit Amount') ({{ __(gs()->cur_text) }})</label>
                                        <div class="input-group">
                                            <input type="number" step="any" name="amount" class="form-control form--control" placeholder="0.00" required id="depositAmount">
                                            <span class="input-group-text bg--primary text-white">{{ __(gs()->cur_text) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="deposit-summary-box p-3 rounded border bg-light my-3 d-none" id="depositSummary">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">@lang('Limit'):</span>
                                    <span class="fw-bold" id="limitText">0 - 0</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">@lang('Processing Charge'):</span>
                                    <span class="fw-bold text-danger" id="chargeText">0</span>
                                </div>
                                <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                    <span class="text-dark fw-bold">@lang('Payable Total'):</span>
                                    <span class="text-primary fw-bold fs-5" id="payableText">0</span>
                                </div>
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn--primary px-5 py-2 b-radius--5 font-weight-bold shadow-sm">
                                    <i class="las la-check-circle fs-5 me-1"></i> @lang('Proceed to Payment')
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- /#pills-wallet -->
    </div> <!-- /#subBillingTabsContent -->

    {{-- APPROVE MODAL FOR HISTORY --}}
    <div class="modal fade" id="detailModal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Details')</h5>
                    <span aria-label="Close" class="close" data-bs-dismiss="modal" type="button">
                        <i class="las la-times"></i>
                    </span>
                </div>
                <div class="modal-body">
                    <ul class="list-group list-group-flush userData mb-2 p-0">
                    </ul>
                    <div class="feedback"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn--dark btn-sm" data-bs-dismiss="modal" type="button">@lang('Close')</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style>
    .mode-badge {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.12), rgba(99, 102, 241, 0.12)) !important;
        border: 1px solid rgba(99, 102, 241, 0.35) !important;
        color: #2563eb !important;
        font-weight: 700 !important;
        font-size: 0.82rem !important;
        padding: 5px 12px !important;
        border-radius: 20px !important;
        display: inline-block !important;
        margin-right: 6px !important;
        margin-bottom: 4px !important;
    }
    /* ClickUp-Style Cost Calculator Custom Styles */
    .calc-main-title {
        font-size: 2.3rem;
        letter-spacing: -0.5px;
    }
    .calc-outer-card {
        background: linear-gradient(135deg, #3b82f6, #6366f1, #9333ea);
        border-radius: 28px;
    }
    .calc-inner-grid {
        background: transparent;
    }
    .calc-left-panel, .calc-right-panel {
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        min-height: 520px;
    }
    .calc-apps-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 15px;
    }
    .calc-app-card {
        background: #ffffff;
        border-color: #e2e8f0 !important;
        min-height: 125px;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        user-select: none;
    }
    .calc-app-card:hover {
        border-color: #cbd5e1 !important;
        background: #f8fafc;
        transform: translateY(-2px);
    }
    .calc-app-card.is-selected {
        border: 2px solid #9333ea !important;
        background: #fdf4ff !important;
        box-shadow: 0 8px 16px rgba(147, 51, 234, 0.12);
        transform: scale(1.03);
    }
    .calc-checkmark {
        top: -8px;
        right: -8px;
        width: 24px;
        height: 24px;
        background: #9333ea;
        border: 2px solid #ffffff;
        z-index: 10;
    }
    .calc-app-card.is-selected .calc-checkmark {
        display: flex !important;
    }
    .calc-stepper-btn {
        width: 48px;
        height: 48px;
        font-size: 1.3rem;
        border-color: #cbd5e1 !important;
    }
    .calc-stepper-btn:hover {
        background: #e2e8f0 !important;
    }
    .calc-outlets-input {
        width: 100px;
        height: 48px;
        font-size: 1.3rem;
        border-color: #cbd5e1 !important;
    }
    .calc-outlets-input:focus {
        border-color: #9333ea !important;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
    }
    .calc-divider-badge {
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 54px;
        height: 54px;
        background: linear-gradient(135deg, #9333ea, #3b82f6);
        border: 4px solid #ffffff;
        z-index: 25;
    }
    .calc-savings-gradient {
        font-size: 2.2rem;
        background: linear-gradient(90deg, #2563eb, #9333ea);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        line-height: 1.2;
    }
    .calc-submit-btn,
    .calc-submit-btn span,
    .calc-submit-btn i,
    .calc-submit-btn:hover,
    .calc-submit-btn:focus,
    .calc-submit-btn:active {
        background: linear-gradient(135deg, #2563eb, #6366f1, #9333ea) !important;
        border: none !important;
        color: #ffffff !important;
        font-size: 1.15rem;
        font-weight: 800 !important;
        transition: all 0.2s ease;
    }
    .calc-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 20px rgba(147, 51, 234, 0.3) !important;
        color: #ffffff !important;
    }
    .selected-plan-item {
        background: #f8fafc;
        border-left: 4px solid #9333ea;
        padding: 10px 14px;
        border-radius: 8px;
        transition: background 0.15s;
    }
    .selected-plan-item:hover {
        background: #f1f5f9;
    }

    /* Override and Fix White-on-White Text / Radio Label Colors Absolutely */
    .calc-outer-card .calc-payment-box,
    .calc-payment-box {
        background-color: #f1f5f9 !important;
        border-color: #cbd5e1 !important;
    }
    .calc-outer-card .calc-payment-label,
    .calc-payment-label {
        color: #0f172a !important;
    }
    .calc-outer-card .calc-radio-label,
    .calc-outer-card .custom--radio label,
    .calc-outer-card .form-check-label,
    .calc-radio-label,
    .custom--radio label,
    .form-check-label {
        color: #1e293b !important;
        font-weight: 700 !important;
    }
    .custom--radio input[type="radio"]:checked + label,
    .calc-outer-card .custom--radio input[type="radio"]:checked + label {
        color: #0f172a !important;
        font-weight: 800 !important;
    }
    .custom--radio input[type="radio"] + label::before {
        border-color: #64748b !important;
    }
    .custom--radio input[type="radio"]:checked + label::before {
        border-color: #2563eb !important;
    }
    .custom--radio input[type="radio"]:checked + label::after {
        background-color: #2563eb !important;
    }
    @media (max-width: 991px) {
        .calc-divider-badge { display: none !important; }
        .calc-left-panel, .calc-right-panel { min-height: auto; }
    }
</style>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        // Store unique available plans in memory
        const allPlans = [
            @foreach($availablePlans->unique('name') as $p)
            {
                id: {{ $p->id }},
                name: @json($p->name),
                base_price: parseFloat({{ $p->base_price }}),
                additional_price: parseFloat({{ $p->additional_outlet_price }}),
                billing_cycle: @json($p->billing_cycle)
            },
            @endforeach
        ];

        // Default selected plans on load: pick first 2 if available to show immediate live savings
        let selectedPlanIds = [];
        if (allPlans.length >= 2) {
            selectedPlanIds.push(allPlans[0].id, allPlans[1].id);
        } else if (allPlans.length === 1) {
            selectedPlanIds.push(allPlans[0].id);
        }

        let userOutlets = 1;

        // Modification / Extension state variables
        let isExtensionMode = false;
        let activeSubscriptionId = null;
        let extPlanName = '';
        let extBasePrice = 0;
        let extOutletPrice = 0;
        let extCurrentOutlets = 1;
        let extCycle = 'yearly';
        let extExpires = '';

        // Click handler for interactive module grid cards
        $('.calc-app-card').on('click', function () {
            if (isExtensionMode) {
                cancelExtensionMode();
            }
            const planId = $(this).data('id');
            if (selectedPlanIds.includes(planId)) {
                selectedPlanIds = selectedPlanIds.filter(id => id !== planId);
            } else {
                selectedPlanIds.push(planId);
            }
            updateCalculatorUI();
        });

        // Outlet Stepper Buttons
        $('#btnMinusOutlet').on('click', function () {
            if (isExtensionMode) return;
            if (userOutlets > 1) {
                userOutlets--;
                $('#calcOutletsInput').val(userOutlets);
                updateCalculatorUI();
            }
        });

        $('#btnPlusOutlet').on('click', function () {
            if (isExtensionMode) return;
            if (userOutlets < 500) {
                userOutlets++;
                $('#calcOutletsInput').val(userOutlets);
                updateCalculatorUI();
            }
        });

        $('#calcOutletsInput').on('input change', function () {
            if (isExtensionMode) return;
            let val = parseInt($(this).val()) || 1;
            if (val < 1) val = 1;
            if (val > 500) val = 500;
            userOutlets = val;
            updateCalculatorUI();
        });

        // Extend / Add Outlets button in top active subscription table
        $(document).on('click', '.extendPlanBtn', function (e) {
            e.preventDefault();
            let $btn = $(this);
            isExtensionMode = true;
            activeSubscriptionId = $btn.data('id') || $btn.attr('data-id');
            extPlanName = String($btn.data('name') || $btn.attr('data-name') || 'Subscription');
            extBasePrice = parseFloat($btn.data('base') || $btn.attr('data-base')) || 0;
            extOutletPrice = parseFloat($btn.data('outlet-price') || $btn.data('outletPrice') || $btn.attr('data-outlet-price')) || 0;
            extCurrentOutlets = parseInt($btn.data('outlets') || $btn.attr('data-outlets')) || 1;
            extCycle = String($btn.data('cycle') || $btn.attr('data-cycle') || 'Yearly');
            extExpires = String($btn.data('expires') || $btn.attr('data-expires') || 'Lifetime');

            // 1. Immediately animate scroll to the calculator section so user instantly sees action
            let targetOffset = $('#calc-section').offset();
            if (targetOffset) {
                $('html, body').stop().animate({
                    scrollTop: targetOffset.top - 20
                }, 400);
            }

            // 2. Populate extension controls
            $('#calc-ext-plan-title').text(extPlanName);
            $('#calc-ext-meta').text('Current Expiry: ' + extExpires + ' | Active Outlets: ' + extCurrentOutlets + ' | Cycle: ' + extCycle);
            
            $('#calc-extension-controls').hide().slideDown(250);
            $('#calc-normal-header').hide();
            $('#calc-standalone-row').hide();
            $('#calc-savings-box').hide();

            $('#cext_duration').prop('checked', true);
            $('#cext_outlets_wrapper').hide();
            $('#cext_extra_outlets').val(1);

            // 3. Safely highlight matching plan card in left grid
            selectedPlanIds = [];
            try {
                const searchName = extPlanName.toLowerCase();
                const matchingPlan = allPlans.find(p => String(p.name || '').toLowerCase() === searchName) || 
                                     allPlans.find(p => searchName.includes(String(p.name || '').toLowerCase()) || String(p.name || '').toLowerCase().includes(searchName));
                if (matchingPlan) {
                    selectedPlanIds.push(matchingPlan.id);
                }
            } catch (err) {
                console.error("Plan match error:", err);
            }

            $('#calcPurchaseForm').attr('action', `{{ route('owner.subscriptions.extend', '') }}/${activeSubscriptionId}`);
            $('#calcPurchaseBtnText').text('Confirm & Modify Plan (' + extPlanName + ')');
            $('#calc_action_type').prop('disabled', false).val('duration');
            $('#calc_extra_outlets').prop('disabled', false).val(0);

            try {
                updateCalculatorUI();
            } catch (err) {
                console.error("UI update error:", err);
            }
        });

        $(document).on('change', '.calc-ext-radio', function () {
            let val = $('input[name="cext_action_type"]:checked').val();
            if (val === 'outlets' || val === 'both') {
                $('#cext_outlets_wrapper').slideDown(150);
            } else {
                $('#cext_outlets_wrapper').slideUp(150);
            }
            updateCalculatorUI();
        });

        $(document).on('input', '#cext_extra_outlets', function () {
            updateCalculatorUI();
        });

        $('#btnCancelExtension').on('click', function () {
            cancelExtensionMode();
        });

        function cancelExtensionMode() {
            isExtensionMode = false;
            activeSubscriptionId = null;
            $('#calc-extension-controls').slideUp(200);
            $('#calc-normal-header').show();
            $('#calc-standalone-row').show();
            $('#calc-savings-box').show();
            $('#calcPurchaseForm').attr('action', `{{ route('owner.subscriptions.purchase') }}`);
            $('#calcPurchaseBtnText').text('Activate Selected Plans Now');
            $('#calc_action_type').prop('disabled', true);
            $('#calc_extra_outlets').prop('disabled', true);

            // Reset selected plans to default first 2
            selectedPlanIds = [];
            if (allPlans.length >= 2) {
                selectedPlanIds.push(allPlans[0].id, allPlans[1].id);
            } else if (allPlans.length === 1) {
                selectedPlanIds.push(allPlans[0].id);
            }
            updateCalculatorUI();
        }

        // Main Calculation and UI Synchronizer
        function updateCalculatorUI() {
            // 1. Update Card Visual Selection Status
            $('.calc-app-card').each(function () {
                const pId = $(this).data('id');
                if (selectedPlanIds.includes(pId)) {
                    $(this).addClass('is-selected');
                } else {
                    $(this).removeClass('is-selected');
                }
            });

            if (isExtensionMode) {
                let action = $('input[name="cext_action_type"]:checked').val() || 'duration';
                let extra = parseInt($('#cext_extra_outlets').val()) || 0;
                if (extra < 1 && (action === 'outlets' || action === 'both')) extra = 1;

                let total = 0;
                let cycleFee = extBasePrice + (extOutletPrice * Math.max(0, extCurrentOutlets - 1));

                let summaryText = '';
                let icon = 'las la-sync-alt text-primary';
                if (action === 'duration') {
                    total = cycleFee;
                    summaryText = 'Extend Expiry Date / Renew Plan (+1 cycle)';
                } else if (action === 'outlets') {
                    total = extOutletPrice * extra;
                    summaryText = 'Add ' + extra + ' Extra Outlet(s) to Plan';
                    icon = 'las la-plus-circle text-success';
                } else if (action === 'both') {
                    total = cycleFee + (extOutletPrice * extra);
                    summaryText = 'Renew Expiry & Add ' + extra + ' Extra Outlet(s)';
                }

                let listHtml = `
                    <div class="selected-plan-item d-flex justify-content-between align-items-center mb-2 p-3 bg-light rounded-3 border shadow-sm">
                        <div class="d-flex align-items-center">
                            <i class="${icon} me-2 h4 mb-0"></i>
                            <span class="font-weight-bold text-dark small">${summaryText}</span>
                        </div>
                        <div class="text-end">
                            <span class="font-weight-bold text-dark small">₹${total.toFixed(2)}</span>
                            <small class="text-muted d-block">/payable now</small>
                        </div>
                    </div>`;

                $('#selected-plans-list').html(listHtml);
                $('#calc-total-display').text(`₹${total.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`);
                
                $('#calc_action_type').val(action);
                $('#calc_extra_outlets').val(extra);
                $('#calcPurchaseBtn').prop('disabled', false).removeClass('opacity-50');
                return;
            }

            // 2. Compute Costs for New Purchase Mode
            let totalMonthlyCost = 0;
            let totalStandaloneCost = 0;
            let listHtml = '';

            if (selectedPlanIds.length === 0) {
                listHtml = `<div class="text-muted fst-italic py-4 text-center border rounded bg-light">
                    <i class="las la-mouse-pointer display-6 d-block mb-1 text-secondary"></i>
                    @lang('Click operating modules from the left grid to calculate real-time savings...')
                </div>`;
            } else {
                selectedPlanIds.forEach(id => {
                    const plan = allPlans.find(p => p.id === id);
                    if (!plan) return;

                    // Calculation: base_price includes 1st outlet, additional_price for (outlets - 1)
                    let itemTotal = plan.base_price + (plan.additional_price * (userOutlets - 1));
                    totalMonthlyCost += itemTotal;

                    // Standalone legacy comparison value (~65% higher than PixelGo integrated price)
                    let legacyCost = itemTotal * 1.65;
                    totalStandaloneCost += legacyCost;

                    listHtml += `
                    <div class="selected-plan-item d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center">
                            <i class="las la-check-circle text-primary me-2 h5 mb-0"></i>
                            <span class="font-weight-bold text-dark small">${plan.name}</span>
                        </div>
                        <div class="text-end">
                            <span class="font-weight-bold text-dark small">₹${itemTotal.toFixed(2)}</span>
                            <small class="text-muted">/${plan.billing_cycle === 'yearly' ? 'yr' : 'mo'}</small>
                        </div>
                    </div>`;
                });
            }

            $('#selected-plans-list').html(listHtml);
            $('#calc-outlets-display').text(userOutlets);

            // Total and Standalone display
            let billingPeriodLabel = 'mo';
            if (selectedPlanIds.length > 0) {
                const firstSelected = allPlans.find(p => p.id === selectedPlanIds[0]);
                if (firstSelected && firstSelected.billing_cycle === 'yearly') {
                    billingPeriodLabel = 'yr';
                }
            }

            $('#calc-total-display').text(`₹${totalMonthlyCost.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})} / ${billingPeriodLabel}`);
            
            // Calculate Annual Savings (if monthly, * 12)
            let annualMultiplier = billingPeriodLabel === 'yr' ? 1 : 12;
            let annualSavings = Math.max(0, (totalStandaloneCost - totalMonthlyCost) * annualMultiplier);
            let annualStandalone = totalStandaloneCost * annualMultiplier;

            $('#calc-standalone-cost').text(`₹${annualStandalone.toLocaleString('en-IN', {maximumFractionDigits: 0})} / yr`);
            $('#calc-savings-banner').text(`Save ₹${annualSavings.toLocaleString('en-IN', {maximumFractionDigits: 0})} / year`);
            
            $('#calc-savings-text').html(`Consolidating your stack into PixelGo for <strong>${userOutlets} outlet(s)</strong> saves your brand approximately <strong>₹${annualSavings.toLocaleString('en-IN', {maximumFractionDigits: 0})} per year</strong> compared to fragmented legacy software.`);

            // 3. Update Form Hidden Inputs for Checkout Submission
            if (selectedPlanIds.length > 0) {
                if (selectedPlanIds.length === 1) {
                    $('#calc_plan_id').val(selectedPlanIds[0]);
                } else {
                    const allInOne = allPlans.find(p => p.name.toLowerCase().includes('all-in-one') || p.name.toLowerCase().includes('enterprise'));
                    if (allInOne) {
                        $('#calc_plan_id').val(allInOne.id);
                    } else {
                        $('#calc_plan_id').val(selectedPlanIds[0]);
                    }
                }
                $('#calcPurchaseBtn').prop('disabled', false).removeClass('opacity-50');
            } else {
                $('#calc_plan_id').val('');
                $('#calcPurchaseBtn').prop('disabled', true).addClass('opacity-50');
            }
            $('#calc_outlets').val(userOutlets);
        }

        // Run UI sync immediately on load
        $(document).ready(function () {
            updateCalculatorUI();
        });

        // Legacy purchase modal trigger for fallback compatibility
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
            calculateModalTotal();
            
            modal.modal('show');
        });

        $('#outlets').on('input', function() {
            calculateModalTotal();
        });

        function calculateModalTotal() {
            let outlets = parseInt($('#outlets').val()) || 1;
            if (outlets < 1) outlets = 1;
            
            let total = currentBasePrice + (currentAdditionalPrice * (outlets - 1));
            let additionalCost = currentAdditionalPrice * (outlets - 1);
            
            $('#base_price_display').text(currentBasePrice.toFixed(2));
            $('#additional_price_display').text(additionalCost.toFixed(2));
            $('#total_price_display').text(total.toFixed(2));
        }

        // History Detail Modal Handler
        $('.detailBtn').on('click', function() {
            var modal = $('#detailModal');
            var userData = $(this).data('info');
            var html = '';
            if (userData && Array.isArray(userData)) {
                userData.forEach(element => {
                    if (element.type != 'file') {
                        html += `
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>${element.name}</span>
                            <span>${element.value}</span>
                        </li>`;
                    }
                });
            }
            modal.find('.userData').html(html);

            if ($(this).data('admin_feedback') != undefined) {
                var ownerFeedback = `
                    <div class="my-3">
                        <strong>@lang('Admin Feedback')</strong>
                        <p>${$(this).data('admin_feedback')}</p>
                    </div>
                `;
            } else {
                var ownerFeedback = '';
            }
            modal.find('.feedback').html(ownerFeedback);
            modal.modal('show');
        });

        // Manual Gateway Deposit Calculation
        $('#depositAmount, #gatewaySelect').on('input change', function() {
            let amount = parseFloat($('#depositAmount').val()) || 0;
            let gateway = $('#gatewaySelect option:selected');
            let currency = gateway.data('currency') || "{{ gs()->cur_text }}";
            
            $('input[name=currency]').val(currency);

            if (!gateway.val() || amount <= 0) {
                $('#depositSummary').addClass('d-none');
                return;
            }

            $('#depositSummary').removeClass('d-none');
            let min = parseFloat(gateway.data('min_amount')) || 0;
            let max = parseFloat(gateway.data('max_amount')) || 0;
            let fixed_charge = parseFloat(gateway.data('fixed_charge')) || 0;
            let percent_charge = parseFloat(gateway.data('percent_charge')) || 0;

            let charge = fixed_charge + (amount * percent_charge / 100);
            let payable = amount + charge;

            $('#limitText').text(`${min.toFixed(2)} - ${max.toFixed(2)} {{ __(gs()->cur_text) }}`);
            $('#chargeText').text(`${charge.toFixed(2)} {{ __(gs()->cur_text) }}`);
            $('#payableText').text(`${payable.toFixed(2)} {{ __(gs()->cur_text) }}`);
        });

        // Deep link tab activation
        if (window.location.hash) {
            let tabBtn = document.querySelector(`button[data-bs-target="${window.location.hash}"]`);
            if (tabBtn) {
                let tab = new bootstrap.Tab(tabBtn);
                tab.show();
            }
        }

    })(jQuery);
</script>
@endpush
