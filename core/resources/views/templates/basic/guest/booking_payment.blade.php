@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <section class="section ptb-80">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div id="paymentInfo"></div>
                            <form id="payForm" class="mt-3">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Booking</label>
                                        {{-- Group 10 (W34): the booking id
                                        comes from checkoutData (the
                                        pending booking created at
                                        selection time). It is never typed
                                        by hand — the old input let a guest
                                        pay against any booking id. --}}
                                        <input type="hidden" id="booking_id" />
                                        <input type="text" class="form-control" id="booking_ref" readonly placeholder="No booking selected" />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Gateway</label>
                                        <select class="form-select" id="gateway">
                                            <option value="razorpay">Razorpay</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Currency</label>
                                        <input type="text" class="form-control" id="currency" value="INR" />
                                    </div>
                                    <div class="col-md-12">
                                        <button type="button" id="startPay" class="btn btn--base">Pay Now</button>
                                        <a href="/" class="btn btn--dark">Back</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        async function load() {
            const res = await fetch('/booking/checkout/data');
            const json = await res.json();
            const box = document.getElementById('paymentInfo');
            if (!json.success) { box.innerHTML = '<div class="alert alert--danger">No selection</div>'; return; }
            const d = json.data;
            document.getElementById('booking_id').value = d.booking_id || '';
            document.getElementById('booking_ref').value = d.booking_number ? ('#' + d.booking_number) : 'No booking selected';
            box.innerHTML = 'Payable: ' + d.price + (d.tax_charge ? ' (incl. GST ' + d.tax_charge + ')' : '');
        }
        load();

        async function initiatePayment() {
            const token = document.querySelector('#payForm input[name=_token]').value;
            const payload = {
                booking_id: document.getElementById('booking_id').value,
                gateway: document.getElementById('gateway').value,
                currency: document.getElementById('currency').value
            };
            const r = await fetch('/booking/payment/public/initiate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify(payload)
            });
            const j = await r.json();
            if (!j.success) { alert(j.error || 'Failed to initiate'); return; }
            const confirmUrl = j.redirect_url;
            const cRes = await fetch(confirmUrl, { headers: { 'Accept': 'application/json' } });
            const cJson = await cRes.json();
            if (!cJson.success) { alert(cJson.error || 'Failed to confirm'); return; }

            const options = {
                key: cJson.razorpay_key,
                amount: Math.round(cJson.amount * 100),
                currency: cJson.currency,
                name: cJson.business_name,
                order_id: cJson.order_id,
                prefill: {
                    name: cJson.user_name || '',
                    email: cJson.user_email || '',
                    contact: cJson.user_mobile || ''
                },
                handler: async function (response) {
                    const vRes = await fetch('/booking/payment/public/verify', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature
                        })
                    });
                    const vJson = await vRes.json();
                    if (vJson.success) {
                        // Group 10 (W34): when the payment went through
                        // but no room was free at activation, the booking
                        // stays pending (paid) — the verify response says
                        // so; surface it instead of a bare "successful".
                        alert(vJson.message || 'Payment successful');
                        window.location.href = '/guest/dashboard';
                    } else {
                        alert(vJson.error || 'Payment verification failed');
                    }
                }
            };
            const rz = new Razorpay(options);
            rz.open();
        }
        document.getElementById('startPay').addEventListener('click', initiatePayment);
    </script>
@endsection
