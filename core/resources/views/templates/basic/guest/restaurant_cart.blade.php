@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <section class="section ptb-80">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body" id="cartBox"></div>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn--base" id="placeOrder">Place Order</button>
                        <a class="btn btn--dark" href="/restaurant/menu">Back to Menu</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        async function loadCart(){
            const res = await fetch('/restaurant/cart/data');
            const j = await res.json();
            const box = document.getElementById('cartBox');
            if (!j.success || !j.cart || j.cart.length === 0){ box.innerHTML = '<div class="alert alert--warning">Cart is empty</div>'; return; }
            const table = document.createElement('table'); table.className = 'table';
            const head = document.createElement('tr'); ['Item','Qty','Price','Total',''].forEach(h=>{ const th=document.createElement('th'); th.textContent=h; head.appendChild(th); });
            table.appendChild(head);
            j.cart.forEach(line=>{
                const tr = document.createElement('tr');
                const td1 = document.createElement('td'); td1.textContent = line.name;
                const td2 = document.createElement('td'); td2.textContent = line.qty;
                const td3 = document.createElement('td'); td3.textContent = line.price;
                const td4 = document.createElement('td'); td4.textContent = (line.price * line.qty).toFixed(2);
                const td5 = document.createElement('td');
                const rm = document.createElement('button'); rm.className='btn btn--danger btn-sm'; rm.textContent='Remove'; rm.onclick = async ()=>{
                    const r = await fetch('/restaurant/cart/remove', { method: 'POST', headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }, body: JSON.stringify({ item_id: line.id })});
                    const jr = await r.json(); if (jr.success) loadCart();
                };
                td5.appendChild(rm);
                [td1,td2,td3,td4,td5].forEach(td=>tr.appendChild(td));
                table.appendChild(tr);
            });
            const tr = document.createElement('tr'); const th=document.createElement('th'); th.textContent='Grand Total'; th.colSpan=3; const td=document.createElement('td'); td.textContent=j.total; tr.appendChild(th); tr.appendChild(td); table.appendChild(tr);
            box.innerHTML=''; box.appendChild(table);
        }
        loadCart();

        document.getElementById('placeOrder').addEventListener('click', async ()=>{
            const r = await fetch('/restaurant/order', { method:'POST', headers:{ 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') } });
            const j = await r.json();
            if (j.success) {
                sessionStorage.setItem('restaurant_order_id', j.order_id);
                window.location.href = '/restaurant/payment';
            } else {
                alert(j.error || 'Failed to place order');
            }
        });
    </script>
@endsection
