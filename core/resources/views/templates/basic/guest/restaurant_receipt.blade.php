@extends($activeTemplate . 'layouts.frontend')

@section('content')
<div class="container pt-4 pb-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">Restaurant Order Receipt</h5>
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <div>Order ID: {{ $order->id }}</div>
                            <div>Status: <span id="orderStatus">{{ ucfirst(str_replace('_',' ', $order->status)) }}</span></div>
                        </div>
                        <div class="text-end">
                            <div>Subtotal: {{ $general->cur_sym }}{{ showAmount($order->subtotal) }}</div>
                            <div class="fw-bold">Grand Total: {{ $general->cur_sym }}<span id="orderTotal">{{ showAmount($order->grand_total) }}</span></div>
                            <div>Paid: {{ $general->cur_sym }}<span id="orderPaid">{{ showAmount($order->paid_amount) }}</span></div>
                            <div class="text--danger">Due: {{ $general->cur_sym }}<span id="orderDue">{{ showAmount(max(0, $order->grand_total - $order->paid_amount)) }}</span></div>
                        </div>
                    </div>
                    <h6 class="mb-2">Items</h6>
                    <div class="table-responsive mb-3">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->items as $line)
                                    <tr>
                                        <td>{{ optional($line->item)->name ?: ('#' . $line->item_id) }}</td>
                                        <td>{{ $line->qty }}</td>
                                        <td>{{ $general->cur_sym }}{{ showAmount($line->price) }}</td>
                                        <td>{{ $general->cur_sym }}{{ showAmount($line->total) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-muted text-center">No items</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <h6 class="mb-2">Payments</h6>
                    <div class="table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Reference</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->payments as $p)
                                    <tr>
                                        <td>{{ strtoupper($p->method) }}</td>
                                        <td>{{ $general->cur_sym }}{{ showAmount($p->amount) }}</td>
                                        <td>{{ $p->reference ?: '-' }}</td>
                                        <td>{{ showDateTime($p->created_at) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-muted text-center">No payments</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 d-flex justify-content-between">
                        <a href="{{ route('guest.restaurant.orders') }}" class="btn btn--dark">Back to Orders</a>
                        <div>
                            <button type="button" class="btn btn--secondary me-2" onclick="reorder()">Reorder</button>
                            <button type="button" class="btn btn--base me-2" id="emailReceiptBtn">Email Me My Receipt</button>
                            <button type="button" class="btn btn--base" onclick="window.print()">Print Receipt</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    async function refreshSummary(){
        try{
            const res = await fetch('/restaurant/order/summary/{{ $order->id }}');
            const j = await res.json();
            if (j && j.success && j.order){
                const fmt = s => (s || '').toString().replace('_',' ').replace(/^./, t=>t.toUpperCase());
                document.getElementById('orderStatus').textContent = fmt(j.order.status);
                document.getElementById('orderTotal').textContent = Number(j.order.grand_total).toFixed(2);
                document.getElementById('orderPaid').textContent = Number(j.order.paid_amount).toFixed(2);
                document.getElementById('orderDue').textContent = Number(j.order.due).toFixed(2);
            }
        }catch(e){ /* ignore */ }
    }
    setInterval(refreshSummary, 5000);
    refreshSummary();
    async function reorder(){
        try{
            const res = await fetch('/restaurant/order/{{ $order->id }}/reorder', { method:'POST', headers: { 'X-Requested-With':'XMLHttpRequest' } });
            const j = await res.json();
            if (j && j.success){ window.location.href = j.redirect_url || '/restaurant/menu'; }
        }catch(e){ /* ignore */ }
    }
    document.getElementById('emailReceiptBtn').addEventListener('click', async function(){
        const email = prompt('Enter your email to receive the receipt');
        if (!email) return;
        try{
            const res = await fetch('/restaurant/identity/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ email: email })
            });
            const j = await res.json();
            if (j && j.success){ alert('Receipt email sent'); } else { alert('Unable to send email'); }
        }catch(e){ alert('Unable to send email'); }
    });
</script>
@endsection
