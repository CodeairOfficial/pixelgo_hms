@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <section class="section ptb-80">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body" id="summary"></div>
                    </div>
                    <div class="mt-3">
                        <a href="/booking/payment" class="btn btn--base">Continue to Payment</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        async function load() {
            const res = await fetch('/booking/checkout/data');
            const json = await res.json();
            const box = document.getElementById('summary');
            if (!json.success) { box.innerHTML = '<div class="alert alert--danger">No selection</div>'; return; }
            const d = json.data;
            const rows = [
                ['Type', d.booking_type],
                ['Room Type', d.room_type_name],
                ['Rooms', d.rooms],
                ['Check-in', d.checkin_date || ''],
                ['Check-out', d.checkout_date || ''],
                ['Check-in Time', d.checkin_time || ''],
                ['Check-out Time', d.checkout_time || ''],
                ['Months', d.duration_months || ''],
                ['Price', d.price]
            ];
            const table = document.createElement('table');
            table.className = 'table';
            rows.forEach(r => {
                const tr = document.createElement('tr');
                const th = document.createElement('th');
                th.textContent = r[0];
                const td = document.createElement('td');
                td.textContent = r[1];
                tr.appendChild(th);
                tr.appendChild(td);
                table.appendChild(tr);
            });
            box.innerHTML = '';
            box.appendChild(table);
        }
        load();
    </script>
@endsection
