@extends('owner.layouts.app')
@section('panel')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card" id="printArea">
                <div class="card-header bg-transparent border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <img src="{{ siteLogo() }}" alt="logo" class="logo-max-width">
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h4 class="fw-bold">{{ gs('site_name') }}</h4>
                            <p>{{ gs('site_address') }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold">@lang('Billed To'):</h6>
                            <p>
                                {{ $deposit->owner->firstname }} {{ $deposit->owner->lastname }}<br>
                                {{ $deposit->owner->email }}<br>
                                {{ $deposit->owner->mobile }}
                            </p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h6 class="fw-bold">@lang('Payment Details'):</h6>
                            <p>
                                <strong>@lang('TRX ID'):</strong> {{ $deposit->trx }}<br>
                                <strong>@lang('Date'):</strong> {{ showDateTime($deposit->created_at) }}<br>
                                <strong>@lang('Gateway'):</strong> {{ __($deposit->gateway?->name ?? 'N/A') }}
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg--light">
                                <tr>
                                    <th>@lang('Description')</th>
                                    <th class="text-end">@lang('Amount')</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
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
                                            @lang('Subscription Plan'): {{ $planName }}
                                        @else
                                            @lang('Subscription Fee for') {{ $deposit->pay_for_month }} @lang('Months')
                                        @endif
                                    </td>
                                    <td class="text-end">{{ showAmount($deposit->amount) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-end"><strong>@lang('Charge')</strong></td>
                                    <td class="text-end">{{ showAmount($deposit->charge) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-end"><strong>@lang('Total')</strong></td>
                                    <td class="text-end"><strong>{{ showAmount($deposit->final_amount / $deposit->rate) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center">
                    <p class="mb-0">@lang('Thank you for your business!')</p>
                </div>
            </div>
            <div class="text-end mt-3">
                <button type="button" class="btn btn--primary" onclick="printDiv('printArea')">
                    <i class="las la-print"></i> @lang('Print')
                </button>
            </div>
        </div>
    </div>

    @push('script')
    <script>
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
            location.reload();
        }
    </script>
    @endpush
    
    @push('style')
    <style>
        .logo-max-width {
            max-width: 150px;
        }
        @media print {
            .btn { display: none; }
            .card { border: none !important; }
            .card-header { border-bottom: 1px solid #ddd !important; }
        }
    </style>
    @endpush
@endsection
