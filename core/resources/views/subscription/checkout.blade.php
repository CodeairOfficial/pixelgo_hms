<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="color-scheme" content="light dark">
    <title>Subscription Payment</title>
    <style>
        :root { color-scheme: light dark; }
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        body {
            margin: 0; padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(160deg, #0F1226 0%, #1A1F3B 100%);
            color: #fff; min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 18px;
            padding: 28px;
            max-width: 420px; width: calc(100% - 32px);
            box-shadow: 0 12px 48px rgba(0,0,0,0.4);
        }
        h1 { margin: 0 0 6px; font-size: 22px; letter-spacing: 0.3px; }
        .sub { color: rgba(255,255,255,0.65); font-size: 13px; margin-bottom: 22px; }
        .row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.08); font-size: 14px; }
        .row:last-child { border-bottom: none; }
        .row strong { font-weight: 600; }
        .total { font-size: 18px; font-weight: 700; color: #60E1A1; }
        button {
            display: block; width: 100%; margin-top: 22px;
            padding: 16px; border-radius: 12px; border: none;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: #fff; font-size: 16px; font-weight: 700;
            cursor: pointer;
        }
        button:disabled { opacity: 0.55; cursor: progress; }
        .status { margin-top: 16px; padding: 12px; border-radius: 10px; font-size: 14px; display: none; }
        .status.success { background: rgba(96,225,161,0.15); color: #6FE8B0; display: block; }
        .status.error { background: rgba(239,68,68,0.18); color: #FBA8A8; display: block; }
        .footnote { margin-top: 18px; font-size: 11px; color: rgba(255,255,255,0.4); text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <h1>{{ $plan->name }}</h1>
        <div class="sub">Confirm your subscription purchase</div>

        <div class="row"><span>Base price</span><strong>₹{{ number_format($plan->base_price, 2) }}</strong></div>
        <div class="row"><span>Outlets</span><strong>{{ $pending['outlets'] }}</strong></div>
        @if($pending['outlets'] > 1)
            <div class="row">
                <span>Additional outlet ({{ $pending['outlets'] - 1 }} × ₹{{ number_format($plan->additional_outlet_price, 2) }})</span>
                <strong>₹{{ number_format($plan->additional_outlet_price * ($pending['outlets'] - 1), 2) }}</strong>
            </div>
        @endif
        <div class="row"><span>Billing</span><strong>{{ ucfirst($plan->billing_cycle ?? 'monthly') }}</strong></div>
        <div class="row"><span>Total</span><span class="total">₹{{ number_format($pending['amount'], 2) }}</span></div>

        <button id="payBtn">Pay with Razorpay</button>

        <div id="status" class="status"></div>

        <div class="footnote">Powered by Razorpay • Secure checkout</div>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        (function() {
            var token = @json($token);
            var verifyUrl = @json(route('subscription.checkout.verify', ['token' => $token]));
            var btn = document.getElementById('payBtn');
            var statusEl = document.getElementById('status');

            function setStatus(kind, msg) {
                statusEl.className = 'status ' + kind;
                statusEl.textContent = msg;
            }

            function startCheckout() {
                btn.disabled = true;
                var options = {
                    key: @json($key),
                    amount: {{ (int) round($pending['amount'] * 100) }},
                    currency: 'INR',
                    order_id: @json($pending['razorpay_order_id']),
                    name: @json($plan->name),
                    description: 'Subscription for ' + @json((string) $pending['outlets']) + ' outlet(s)',
                    prefill: {
                        name: @json(trim(($owner->firstname ?? '') . ' ' . ($owner->lastname ?? ''))),
                        email: @json($owner->email),
                        contact: @json($owner->mobile ?? '')
                    },
                    theme: { color: '#6366F1' },
                    modal: {
                        ondismiss: function() { btn.disabled = false; }
                    },
                    handler: function(response) {
                        setStatus('success', 'Payment received. Activating subscription…');
                        fetch(verifyUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                razorpay_payment_id:  response.razorpay_payment_id,
                                razorpay_order_id:    response.razorpay_order_id,
                                razorpay_signature:   response.razorpay_signature
                            })
                        }).then(function(r) {
                            return r.json().then(function(j) { return { ok: r.ok, body: j }; });
                        }).then(function(res) {
                            if (res.ok && res.body && res.body.status === 'success') {
                                setStatus('success', 'Subscription activated successfully! Redirecting...');
                                btn.textContent = 'Return to Dashboard';
                                btn.onclick = function() {
                                    if (window.opener) {
                                        window.close();
                                    } else {
                                        window.location.href = "/owner/subscriptions";
                                    }
                                };
                                btn.disabled = false;
                                setTimeout(function() {
                                    if (window.opener) {
                                        window.close();
                                    } else {
                                        window.location.href = "/owner/subscriptions";
                                    }
                                }, 1500);
                            } else {
                                setStatus('error', (res.body && res.body.message) || 'Verification failed.');
                                btn.disabled = false;
                            }
                        }).catch(function(e) {
                            setStatus('error', 'Network error: ' + e);
                            btn.disabled = false;
                        });
                    }
                };
                var rzp = new Razorpay(options);
                rzp.on('payment.failed', function(resp) {
                    setStatus('error', 'Payment failed: ' + (resp.error && resp.error.description ? resp.error.description : 'unknown'));
                    btn.disabled = false;
                });
                rzp.open();
            }

            btn.addEventListener('click', startCheckout);
        })();
    </script>
</body>
</html>
