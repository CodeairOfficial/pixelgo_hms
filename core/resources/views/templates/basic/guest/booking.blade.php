@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <section class="section ptb-80">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="bookingForm">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Booking Type</label>
                                        <select class="form-select" name="booking_type" id="booking_type">
                                            <option value="daily">Daily</option>
                                            <option value="hourly">Hourly</option>
                                            <option value="monthly">Monthly</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Check-in Date</label>
                                        <input type="date" class="form-control" name="checkin_date" id="checkin_date" />
                                    </div>
                                    <div class="col-md-4" id="checkout_date_wrap">
                                        <label class="form-label">Check-out Date</label>
                                        <input type="date" class="form-control" name="checkout_date" id="checkout_date" />
                                    </div>
                                    <div class="col-md-4 d-none" id="checkin_time_wrap">
                                        <label class="form-label">Check-in Time</label>
                                        <input type="time" class="form-control" name="checkin_time" id="checkin_time" />
                                    </div>
                                    <div class="col-md-4 d-none" id="checkout_time_wrap">
                                        <label class="form-label">Check-out Time</label>
                                        <input type="time" class="form-control" name="checkout_time" id="checkout_time" />
                                    </div>
                                    <div class="col-md-4 d-none" id="duration_months_wrap">
                                        <label class="form-label">Duration (months)</label>
                                        <input type="number" min="1" class="form-control" name="duration_months" id="duration_months" />
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Rooms</label>
                                        <input type="number" min="1" value="1" class="form-control" name="rooms" id="rooms" />
                                    </div>
                                    <div class="col-md-12">
                                        <button type="button" id="checkAvailability" class="btn btn--base">Check Availability</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="mt-4" id="results"></div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const typeEl = document.getElementById('booking_type');
        const ciDate = document.getElementById('checkin_date');
        const coDate = document.getElementById('checkout_date');
        const ciTimeWrap = document.getElementById('checkin_time_wrap');
        const coTimeWrap = document.getElementById('checkout_time_wrap');
        const monthsWrap = document.getElementById('duration_months_wrap');
        const coDateWrap = document.getElementById('checkout_date_wrap');
        function toggleFields() {
            const t = typeEl.value;
            ciTimeWrap.classList.toggle('d-none', t !== 'hourly');
            coTimeWrap.classList.toggle('d-none', t !== 'hourly');
            monthsWrap.classList.toggle('d-none', t !== 'monthly');
            coDateWrap.classList.toggle('d-none', t === 'monthly');
        }
        typeEl.addEventListener('change', toggleFields);
        toggleFields();
        document.getElementById('checkAvailability').addEventListener('click', async () => {
            const params = new URLSearchParams();
            params.set('booking_type', typeEl.value);
            params.set('checkin_date', ciDate.value);
            if (typeEl.value === 'daily') params.set('checkout_date', coDate.value);
            if (typeEl.value === 'hourly') {
                params.set('checkout_date', coDate.value);
                const cit = document.getElementById('checkin_time').value;
                const cot = document.getElementById('checkout_time').value;
                params.set('checkin_time', cit);
                params.set('checkout_time', cot);
            }
            if (typeEl.value === 'monthly') params.set('duration_months', document.getElementById('duration_months').value);
            const res = await fetch('/booking/availability?' + params.toString());
            const json = await res.json();
            const box = document.getElementById('results');
            if (!json.success) { box.innerHTML = '<div class="alert alert--danger">Unavailable</div>'; return; }
            const list = document.createElement('div');
            list.className = 'row g-3';
            json.room_types.forEach(rt => {
                const col = document.createElement('div');
                col.className = 'col-md-4';
                const card = document.createElement('div');
                card.className = 'card';
                const body = document.createElement('div');
                body.className = 'card-body';
                const h = document.createElement('h5');
                h.textContent = rt.name;
                const p = document.createElement('div');
                p.textContent = 'Available: ' + rt.available_rooms + ' • Price: ' + rt.price;
                const btn = document.createElement('button');
                btn.className = 'btn btn--base mt-2';
                btn.textContent = 'Select';
                btn.onclick = async () => {
                    const payload = {
                        booking_type: typeEl.value,
                        room_type_id: rt.id,
                        rooms: document.getElementById('rooms').value,
                        checkin_date: ciDate.value,
                    };
                    if (typeEl.value === 'daily') payload.checkout_date = coDate.value;
                    if (typeEl.value === 'hourly') {
                        payload.checkout_date = coDate.value;
                        payload.checkin_time = document.getElementById('checkin_time').value;
                        payload.checkout_time = document.getElementById('checkout_time').value;
                    }
                    if (typeEl.value === 'monthly') payload.duration_months = document.getElementById('duration_months').value;
                    const token = document.querySelector('#bookingForm input[name=_token]').value;
                    const r = await fetch('/booking/selection', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token }, body: JSON.stringify(payload) });
                    const j = await r.json();
                    // Anonymous guests get 401 + login_url (no anonymous
                    // booking): send them to log in, the selection is
                    // stashed in session and resumes after login.
                    if (j.login_url) { window.location.href = j.login_url; return; }
                    if (j.success) window.location.href = '/booking/checkout';
                };
                body.appendChild(h);
                body.appendChild(p);
                body.appendChild(btn);
                card.appendChild(body);
                col.appendChild(card);
                list.appendChild(col);
            });
            box.innerHTML = '';
            box.appendChild(list);
        });
    </script>
@endsection
