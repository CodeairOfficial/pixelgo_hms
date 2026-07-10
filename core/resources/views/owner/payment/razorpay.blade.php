@extends('owner.layouts.app')

@section('panel')
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">@lang('Razorpay Payment')</h5>
                    <p>Pay {{ showAmount($deposit->amount) }} {{ gs('cur_text') }}</p>
                </div>
                <div class="card-body">
                    <button type="button" class="btn btn--primary" onclick="initiatePayment()">Pay Now</button>
                    <a href="{{ route('owner.deposit.index') }}" class="btn btn--secondary">Back to Deposit</a>
                    @if(app()->environment('local') && env('RAZORPAY_TEST_MODE', false))
                        <button type="button" class="btn btn--info ms-2" onclick="simulateSuccess()">Simulate Success</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        function initiatePayment() {
            var options = {
                key: "{{ trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY'))) }}",
                amount: {{ $deposit->amount * 100 }}, // In paise
                currency: "{{ $deposit->method_currency }}",
                order_id: "{{ $deposit->btc_wallet }}", // Razorpay order ID
                name: "{{ gs('site_name') ?? config('app.name', 'PixelGo') }}",
                description: "Subscription Payment for {{ $deposit->pay_for_month }} months",
                handler: function (response) {
                    // Send response to backend for verification
                    fetch("{{ $verifyUrl ?? route('owner.deposit.razorpay.verify') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_signature: response.razorpay_signature
                        })
                    })
                    .then(res => res.json())
                    .then(result => {
                        if (result.status === 'success') {
                            window.location.href = "{{ $successUrl ?? route('owner.deposit.index') }}";
                        } else {
                            alert('Payment failed: ' + (result.message || 'Verification rejected'));
                            window.location.href = "{{ $successUrl ?? route('owner.deposit.index') }}";
                        }
                    })
                    .catch(error => {
                        alert('Error: ' + error);
                        window.location.href = "{{ $successUrl ?? route('owner.deposit.index') }}";
                    });
                },
                prefill: {
                    name: "{{ authOwner()->fullname ?? authOwner()->name ?? '' }}",
                    email: "{{ authOwner()->email ?? '' }}",
                },
                theme: {
                    color: '#00d4a8'
                }
            };
            var rzp = new Razorpay(options);
            rzp.open();
        }
        @if(app()->environment('local') && env('RAZORPAY_TEST_MODE', false))
        function simulateSuccess() {
            fetch("{{ $verifyUrl ?? route('owner.deposit.razorpay.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    razorpay_order_id: "{{ $deposit->btc_wallet }}",
                    razorpay_payment_id: "test_payment_id",
                    razorpay_signature: "test_signature"
                })
            })
            .then(res => res.json())
            .then(result => {
                if (result.status === 'success') {
                    window.location.href = "{{ $successUrl }}";
                } else {
                    alert('Payment failed: ' + (result.message || 'unknown'));
                }
            })
            .catch(error => {
                alert('Error: ' + error);
            });
        }
        @endif
    </script>
@endpush
