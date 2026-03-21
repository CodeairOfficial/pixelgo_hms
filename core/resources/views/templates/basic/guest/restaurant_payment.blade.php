@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <section class="section ptb-80">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div id="payInfo" class="mb-3">Loading...</div>
                            <form id="rpayForm">@csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Order ID</label>
                                        <input type="number" class="form-control" id="order_id" />
                                    </div>
                                    <div class="col-md-6">
                                        <button type="button" id="payNow" class="btn btn--base mt-4">Pay Now</button>
                                        <a href="/restaurant/menu" class="btn btn--dark mt-4">Back</a>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Booking Number</label>
                                        <input type="text" class="form-control" id="booking_number" placeholder="If charging to room" />
                                    </div>
                                    <div class="col-md-6">
                                        <button type="button" id="chargeRoom" class="btn btn--primary mt-4">Charge to Room</button>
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
        async function init(){
            const oid = sessionStorage.getItem('restaurant_order_id');
            if (oid) document.getElementById('order_id').value = oid;
            document.getElementById('payInfo').textContent = oid ? ('Order #' + oid) : 'Enter order ID';
        }
        init();

        async function startPay(){
            const token = document.querySelector('#rpayForm input[name=_token]').value;
            const orderId = document.getElementById('order_id').value;
            const r = await fetch('/restaurant/payment/initiate', { method:'POST', headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN': token }, body: JSON.stringify({ order_id: orderId }) });
            const j = await r.json(); if (!j.success) { alert(j.error || 'Failed'); return; }
            const cRes = await fetch(j.redirect_url, { headers: { 'Accept': 'application/json' } });
            const cJson = await cRes.json(); if (!cJson.success) { alert(cJson.error || 'Failed'); return; }
            const options = {
                key: cJson.razorpay_key,
                amount: Math.round(cJson.amount * 100),
                currency: cJson.currency,
                order_id: cJson.rzp_order_id,
                name: 'Restaurant Order',
                handler: async function (response) {
                    const vRes = await fetch('/restaurant/payment/verify', {
                        method: 'POST', headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({
                            order_id: orderId,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_signature: response.razorpay_signature
                        })
                    });
                    const vJson = await vRes.json();
                    if (vJson.success) { alert('Payment successful'); window.location.href = '/restaurant/order/receipt/' + orderId; }
                    else { alert(vJson.error || 'Verification failed'); }
                }
            };
            const rz = new Razorpay(options); rz.open();
        }
        document.getElementById('payNow').addEventListener('click', startPay);

        async function chargeToRoom(){
            const token = document.querySelector('#rpayForm input[name=_token]').value;
            const orderId = document.getElementById('order_id').value;
            const bookingNumber = document.getElementById('booking_number').value;
            const r = await fetch('/restaurant/payment/charge-room', { method:'POST', headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN': token }, body: JSON.stringify({ order_id: orderId, booking_number: bookingNumber }) });
            const j = await r.json();
            if (j.success) { alert('Charged to room'); window.location.href = '/restaurant/order/receipt/' + orderId; }
            else { alert(j.error || 'Failed'); }
        }
        document.getElementById('chargeRoom').addEventListener('click', chargeToRoom);
    </script>
@endsection
