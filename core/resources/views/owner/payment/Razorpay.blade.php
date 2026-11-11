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
                    <button type="button" class="btn btn--primary" id="payNowBtn" onclick="initiatePayment()">
                        <i class="las la-credit-card me-1"></i> Pay Now
                    </button>
                    <a href="{{ route('owner.subscriptions.index') }}" class="btn btn--secondary ms-2">Back</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        function initiatePayment() {
            var btn = document.getElementById('payNowBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="las la-spinner la-spin me-1"></i> Creating Order...';

            // Step 1: Create Razorpay order via AJAX
            fetch("{{ route('owner.deposit.razorpay.create-order') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    trx: "{{ $deposit->trx }}"
                })
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    alert('Failed to create order: ' + (data.message || 'Unknown error'));
                    btn.disabled = false;
                    btn.innerHTML = '<i class="las la-credit-card me-1"></i> Pay Now';
                    return;
                }

                // Step 2: Open Razorpay checkout with the order
                var options = {
                    key: data.key,
                    amount: data.amount * 100,
                    currency: data.currency || "INR",
                    order_id: data.order_id,
                    name: "{{ gs('site_name') ?? config('app.name', 'PixelGo') }}",
                    description: "Wallet Top-up / Subscription Payment",
                    handler: function (response) {
                        // Step 3: Verify payment on backend
                        btn.innerHTML = '<i class="las la-spinner la-spin me-1"></i> Verifying...';

                        fetch("{{ route('owner.deposit.razorpay.callback') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_signature: response.razorpay_signature,
                                trx: "{{ $deposit->trx }}"
                            })
                        })
                        .then(res => {
                            // The callback returns a redirect, so follow it
                            if (res.redirected) {
                                window.location.href = res.url;
                            } else {
                                window.location.href = "{{ $successUrl ?? route('owner.subscriptions.index') }}";
                            }
                        })
                        .catch(error => {
                            alert('Verification error: ' + error);
                            window.location.href = "{{ route('owner.subscriptions.index') }}";
                        });
                    },
                    prefill: {
                        name: "{{ authOwner()->fullname ?? authOwner()->name ?? '' }}",
                        email: "{{ authOwner()->email ?? '' }}",
                    },
                    theme: {
                        color: '#00d4a8'
                    },
                    modal: {
                        ondismiss: function() {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="las la-credit-card me-1"></i> Pay Now';
                        }
                    }
                };
                var rzp = new Razorpay(options);
                rzp.open();
                btn.disabled = false;
                btn.innerHTML = '<i class="las la-credit-card me-1"></i> Pay Now';
            })
            .catch(error => {
                alert('Error creating order: ' + error);
                btn.disabled = false;
                btn.innerHTML = '<i class="las la-credit-card me-1"></i> Pay Now';
            });
        }
    </script>
@endpush
