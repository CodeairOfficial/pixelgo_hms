@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <section class="section ptb-80">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">My Restaurant Orders</h5>
                            <div class="mb-3">
                                <div class="row g-2">
                                    <div class="col-md-3"><input type="text" class="form-control" id="id_name" placeholder="Your Name"></div>
                                    <div class="col-md-3"><input type="email" class="form-control" id="id_email" placeholder="Email"></div>
                                    <div class="col-md-3"><input type="text" class="form-control" id="id_mobile" placeholder="Mobile"></div>
                                    <div class="col-md-3 d-flex gap-2">
                                        <button type="button" class="btn btn--base" id="saveIdentity">Save Identity</button>
                                        <button type="button" class="btn btn--dark" id="findByEmail">Find by Email</button>
                                    </div>
                                </div>
                            </div>
                            <div id="ordersWrap">Loading...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        async function loadOrders(){
            const res = await fetch('/restaurant/orders/data');
            const j = await res.json();
            const wrap = document.getElementById('ordersWrap');
            if (!j.success) { wrap.textContent = j.error || 'Failed'; return; }
            if (!j.orders || j.orders.length === 0) { wrap.textContent = 'No orders yet'; return; }
            const table = document.createElement('table'); table.className = 'table table--light style--two';
            const thead = document.createElement('thead'); thead.innerHTML = '<tr><th>ID</th><th>Status</th><th>Total</th><th>Paid</th><th>Date</th><th>Actions</th></tr>'; table.appendChild(thead);
            const tbody = document.createElement('tbody');
            j.orders.forEach(o => {
                const tr = document.createElement('tr');
                const tdId = document.createElement('td'); tdId.textContent = o.id; tr.appendChild(tdId);
                const tdSt = document.createElement('td'); tdSt.textContent = o.status; tr.appendChild(tdSt);
                const tdTot = document.createElement('td'); tdTot.textContent = o.grand_total; tr.appendChild(tdTot);
                const tdPaid = document.createElement('td'); tdPaid.textContent = o.paid_amount; tr.appendChild(tdPaid);
                const tdDt = document.createElement('td'); tdDt.textContent = (o.created_at || '').replace('T',' ').substring(0,19); tr.appendChild(tdDt);
                const tdAct = document.createElement('td');
                const a = document.createElement('a'); a.className='btn btn--dark btn-sm me-2'; a.href='/restaurant/order/receipt/'+o.id; a.textContent='Receipt'; tdAct.appendChild(a);
                const b = document.createElement('button'); b.className='btn btn--secondary btn-sm'; b.textContent='Reorder'; b.onclick = async ()=>{ const r=await fetch('/restaurant/order/'+o.id+'/reorder',{method:'POST'}); const j=await r.json(); if(j&&j.success){ window.location.href=j.redirect_url || '/restaurant/menu'; } }; tdAct.appendChild(b);
                tr.appendChild(tdAct);
                tbody.appendChild(tr);
            });
            table.appendChild(tbody);
            wrap.innerHTML = ''; wrap.appendChild(table);
        }
        loadOrders();
        document.getElementById('saveIdentity').addEventListener('click', async ()=>{
            const payload = { name: document.getElementById('id_name').value, email: document.getElementById('id_email').value, mobile: document.getElementById('id_mobile').value };
            const r = await fetch('/restaurant/identity/save', { method:'POST', headers:{ 'Content-Type':'application/json' }, body: JSON.stringify(payload) });
            const j = await r.json();
            if (j && j.success){ alert('Saved'); loadOrders(); } else { alert(j.error || 'Failed'); }
        });
        document.getElementById('findByEmail').addEventListener('click', async ()=>{
            const email = document.getElementById('id_email').value; if (!email) { alert('Enter email'); return; }
            const res = await fetch('/restaurant/orders/by-identity?email=' + encodeURIComponent(email));
            const j = await res.json();
            const wrap = document.getElementById('ordersWrap');
            if (!j.success) { wrap.textContent = j.error || 'Failed'; return; }
            if (!j.orders || j.orders.length === 0) { wrap.textContent = 'No orders found for email'; return; }
            const table = document.createElement('table'); table.className = 'table table--light style--two';
            const thead = document.createElement('thead'); thead.innerHTML = '<tr><th>ID</th><th>Status</th><th>Total</th><th>Paid</th><th>Date</th><th>Actions</th></tr>'; table.appendChild(thead);
            const tbody = document.createElement('tbody');
            j.orders.forEach(o => {
                const tr = document.createElement('tr');
                const tdId = document.createElement('td'); tdId.textContent = o.id; tr.appendChild(tdId);
                const tdSt = document.createElement('td'); tdSt.textContent = o.status; tr.appendChild(tdSt);
                const tdTot = document.createElement('td'); tdTot.textContent = o.grand_total; tr.appendChild(tdTot);
                const tdPaid = document.createElement('td'); tdPaid.textContent = o.paid_amount; tr.appendChild(tdPaid);
                const tdDt = document.createElement('td'); tdDt.textContent = (o.created_at || '').replace('T',' ').substring(0,19); tr.appendChild(tdDt);
                const tdAct = document.createElement('td');
                const a = document.createElement('a'); a.className='btn btn--dark btn-sm me-2'; a.href='/restaurant/order/receipt/'+o.id; a.textContent='Receipt'; tdAct.appendChild(a);
                const b = document.createElement('button'); b.className='btn btn--secondary btn-sm'; b.textContent='Reorder'; b.onclick = async ()=>{ const r=await fetch('/restaurant/order/'+o.id+'/reorder',{method:'POST'}); const j=await r.json(); if(j&&j.success){ window.location.href=j.redirect_url || '/restaurant/menu'; } }; tdAct.appendChild(b);
                tr.appendChild(tdAct);
                tbody.appendChild(tr);
            });
            table.appendChild(tbody);
            wrap.innerHTML = ''; wrap.appendChild(table);
        });
    </script>
@endsection
