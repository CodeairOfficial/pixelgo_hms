@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <section class="section ptb-80">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="row" id="menu"></div>
                </div>
            </div>
        </div>
    </section>
    <script>
        async function loadMenu(){
            const res = await fetch('/restaurant/menu/data');
            const json = await res.json();
            const byCat = {};
            json.items.forEach(i => { (byCat[i.category_id] = byCat[i.category_id] || []).push(i); });
            const wrap = document.getElementById('menu');
            wrap.innerHTML = '';
            json.categories.forEach(c => {
                const col = document.createElement('div'); col.className = 'col-md-12 mb-3';
                const h = document.createElement('h4'); h.textContent = c.name; col.appendChild(h);
                const row = document.createElement('div'); row.className = 'row g-3';
                (byCat[c.id] || []).forEach(i => {
                    const cardCol = document.createElement('div'); cardCol.className = 'col-md-3';
                    const card = document.createElement('div'); card.className = 'card';
                    const body = document.createElement('div'); body.className = 'card-body';
                    const name = document.createElement('div'); name.textContent = i.name;
                    const price = document.createElement('div'); price.textContent = '₹ ' + i.price;
                    const qty = document.createElement('input'); qty.type = 'number'; qty.min = '1'; qty.value = '1'; qty.className = 'form-control';
                    const btn = document.createElement('button'); btn.className = 'btn btn--base mt-2'; btn.textContent = 'Add to Cart';
                    btn.onclick = async () => {
                        const r = await fetch('/restaurant/cart/add', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }, body: JSON.stringify({ item_id: i.id, qty: parseInt(qty.value || '1') }) });
                        const j = await r.json();
                        if (j.success) window.location.href = '/restaurant/cart';
                    };
                    body.appendChild(name); body.appendChild(price); body.appendChild(qty); body.appendChild(btn);
                    card.appendChild(body); cardCol.appendChild(card); row.appendChild(cardCol);
                });
                col.appendChild(row); wrap.appendChild(col);
            });
        }
        loadMenu();
    </script>
@endsection
