@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body">
                    <p class="text-muted mb-4">@lang('Configure your own payment gateways to receive payments directly from your guests. If none are active, payments will be collected manually on-site.')</p>

                    <div class="accordion" id="gatewayAccordion">
                        
                        <!-- PayU -->
                        @include('owner.payment_gateways.partials.gateway_form', [
                            'title' => 'PayU',
                            'key' => 'payu',
                            'fields' => ['merchant_key' => 'Merchant Key', 'merchant_salt' => 'Merchant Salt']
                        ])

                        <!-- Cashfree -->
                        @include('owner.payment_gateways.partials.gateway_form', [
                            'title' => 'Cashfree',
                            'key' => 'cashfree',
                            'fields' => ['app_id' => 'App ID', 'secret_key' => 'Secret Key']
                        ])

                        <!-- PhonePe -->
                        @include('owner.payment_gateways.partials.gateway_form', [
                            'title' => 'PhonePe',
                            'key' => 'phonepe',
                            'fields' => ['merchant_id' => 'Merchant ID', 'salt_key' => 'Salt Key', 'salt_index' => 'Salt Index']
                        ])

                        <!-- Paytm -->
                        @include('owner.payment_gateways.partials.gateway_form', [
                            'title' => 'Paytm',
                            'key' => 'paytm',
                            'fields' => ['merchant_id' => 'Merchant ID', 'merchant_key' => 'Merchant Key', 'website' => 'Website', 'industry_type' => 'Industry Type']
                        ])

                        <!-- CCAvenue -->
                        @include('owner.payment_gateways.partials.gateway_form', [
                            'title' => 'CCAvenue',
                            'key' => 'ccavenue',
                            'fields' => ['merchant_id' => 'Merchant ID', 'access_code' => 'Access Code', 'working_key' => 'Working Key']
                        ])

                        <!-- GoKwik -->
                        @include('owner.payment_gateways.partials.gateway_form', [
                            'title' => 'GoKwik',
                            'key' => 'gokwik',
                            'fields' => ['app_id' => 'App ID', 'app_secret' => 'App Secret']
                        ])

                        <!-- UPI Intent / QR -->
                        @include('owner.payment_gateways.partials.gateway_form', [
                            'title' => 'UPI (Intent & QR)',
                            'key' => 'upi',
                            'fields' => ['upi_id' => 'UPI ID (VPA)', 'merchant_name' => 'Merchant Name']
                        ])

                        <!-- Direct Bank Transfer -->
                        @include('owner.payment_gateways.partials.gateway_form', [
                            'title' => 'Direct Bank Transfer',
                            'key' => 'bank_transfer',
                            'fields' => [
                                'account_name' => 'Account Name',
                                'account_number' => 'Account Number',
                                'ifsc_code' => 'IFSC Code',
                                'bank_name' => 'Bank Name',
                                'branch_name' => 'Branch Name'
                            ]
                        ])

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
