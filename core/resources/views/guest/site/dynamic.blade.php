@extends('guest.layout.master')
@section('title', ($vendor->hotel_name ?? 'Hotel') . ' — Guest Site')
@section('content')
<section class="container" style="padding:2rem 1.4rem 2rem;display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1.1fr);gap:2.2rem;align-items:center">
    <div>
        <div style="display:inline-flex;align-items:center;gap:.4rem;padding:.18rem .55rem;border-radius:999px;border:1px solid rgba(56,189,248,.5);background:rgba(15,23,42,.9);font-size:.7rem;color:#a5b4fc;margin-bottom:1rem">Welcome</div>
        <div style="font-size:2.25rem;line-height:1.12;font-weight:700;letter-spacing:-.03em;margin-bottom:.6rem">{{ $vendor->hotel_name ?? 'Our Hotel' }}</div>
        <div style="font-size:.95rem;color:#cbd5f5;max-width:28rem;margin-bottom:1rem">{{ $setting->description }}</div>
        <div style="display:flex;flex-wrap:wrap;gap:.4rem;margin-bottom:1rem">
            <div style="padding:.24rem .65rem;border-radius:999px;font-size:.72rem;background:rgba(15,23,42,.95);border:1px solid rgba(148,163,184,.5)">Daily / Hourly / Monthly</div>
            <div style="padding:.24rem .65rem;border-radius:999px;font-size:.72rem;background:rgba(15,23,42,.95);border:1px solid rgba(148,163,184,.5)">In-room Dining</div>
        </div>
        <div style="font-size:.82rem;color:#9ca3af">Check-in {{ showDateTime($setting->checkin_time,'H:i') }} · Check-out {{ showDateTime($setting->checkout_time,'H:i') }}</div>
    </div>
    <div class="hero-card" style="position:relative;border-radius:1.2rem;padding:1rem;background:radial-gradient(circle at top,rgba(15,23,42,.9),#020617);border:1px solid rgba(148,163,184,.35);box-shadow:0 20px 40px rgba(15,23,42,.95)">
        <div class="tabs" style="display:flex;border-bottom:1px solid rgba(148,163,184,.25)">
            <button class="tab-btn active" data-tab="booking-tab" style="flex:1;text-align:center;padding:.65rem .8rem;font-size:.85rem;font-weight:500;border:0;background:none;color:#f9fafb;border-bottom:2px solid #22c55e">Hotel Booking</button>
            <button class="tab-btn" data-tab="food-tab" style="flex:1;text-align:center;padding:.65rem .8rem;font-size:.85rem;font-weight:500;border:0;background:none;color:#9ca3af">Food Order</button>
        </div>
        <div class="tab-body" style="padding:.9rem .95rem 1rem;background:linear-gradient(155deg,rgba(15,23,42,.97),#020617)">
            <div id="booking-tab" class="tab-panel">
                <form action="{{ route('guest.booking.selection') }}" method="POST">
                    @csrf
                    <div class="field-row field-row-2" style="display:grid;gap:.6rem;grid-template-columns:repeat(2,1fr)">
                        <div>
                            <label class="hero-label">Check-in</label>
                            <input class="hero-input" type="date" name="checkin_date" required>
                        </div>
                        <div>
                            <label class="hero-label">Check-out</label>
                            <input class="hero-input" type="date" name="checkout_date" required>
                        </div>
                    </div>
                    <div class="field-row field-row-3" style="display:grid;gap:.6rem;grid-template-columns:repeat(3,1fr);margin-top:.6rem">
                        <div>
                            <label class="hero-label">Rooms</label>
                            <input class="hero-input" type="number" name="rooms" min="1" value="1">
                        </div>
                        <div>
                            <label class="hero-label">Booking Type</label>
                            <select class="hero-input" name="booking_type">
                                <option value="daily">Daily</option>
                                <option value="hourly">Hourly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                        <div>
                            <label class="hero-label">Guests</label>
                            <input class="hero-input" type="number" name="total_adult" min="1" value="1">
                        </div>
                    </div>
                    <button class="btn-full" type="submit" style="width:100%;border-radius:.75rem;padding:.7rem .9rem;font-size:.9rem;font-weight:600;border:0;margin-top:.7rem;background:linear-gradient(135deg,#0ea5e9,#22c55e);color:white">Search Rooms</button>
                </form>
            </div>
            <div id="food-tab" class="tab-panel" style="display:none">
                <div style="display:flex;gap:.4rem;align-items:center;margin-bottom:.6rem">
                    <input id="booking_number_input" type="text" placeholder="Booking number" class="hero-input" style="flex:1">
                    <button id="verify_booking_btn" class="btn" style="border-radius:.6rem;border:1px solid rgba(148,163,184,.55);background:rgba(15,23,42,.9);color:#e5e7eb;padding:.4rem .8rem">Verify</button>
                </div>
                <div id="booking_status" style="font-size:.8rem;color:#9ca3af;margin-bottom:.6rem"></div>
                <div class="food-warning">Food ordering is available only for guests with an active booking.</div>
                <div class="chip-row">
                    @foreach($categories as $category)
                        <button class="chip" data-category-id="{{ $category->id }}">{{ $category->name }}</button>
                    @endforeach
                </div>
                <div class="food-grid" id="food-grid">
                    @foreach($items as $i)
                        <div class="food-card" style="padding:.6rem">
                            <div style="font-weight:600;font-size:.9rem">{{ $i->name }}</div>
                            <div style="color:#9ca3af;font-size:.8rem">₹ {{ number_format($i->price,2) }}</div>
                            <div style="display:flex;gap:.4rem;margin-top:.4rem">
                                <input type="number" min="1" value="1" class="qty" data-id="{{ $i->id }}" style="width:64px">
                                <button class="btn-add" data-id="{{ $i->id }}" style="border-radius:.6rem;border:1px solid rgba(148,163,184,.55);background:rgba(15,23,42,.9);color:#e5e7eb;padding:.3rem .6rem">Add</button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div style="margin-top:.6rem;display:flex;gap:.5rem">
                    <a href="{{ route('guest.restaurant.cart') }}" class="btn" style="border-radius:.6rem;border:1px solid rgba(148,163,184,.55);background:rgba(15,23,42,.9);color:#e5e7eb;padding:.4rem .8rem">Go to Cart</a>
                    <a href="{{ route('guest.restaurant.orders') }}" class="btn" style="border-radius:.6rem;border:1px solid rgba(148,163,184,.55);background:rgba(15,23,42,.9);color:#e5e7eb;padding:.4rem .8rem">My Orders</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section" id="features" style="max-width:1120px;margin:0 auto;padding:1rem 1.4rem 2rem">
    <div class="section-header" style="text-align:center;margin-bottom:1.2rem">
        <div style="font-size:.72rem;color:#38bdf8;text-transform:uppercase;letter-spacing:.16em;margin-bottom:.35rem">Features</div>
        <div style="font-size:1.3rem;font-weight:600;margin-bottom:.25rem">Why Stay at {{ $vendor->hotel_name }}</div>
        <div style="font-size:.86rem;color:#9ca3af;max-width:36rem;margin:0 auto">Smart booking and dining powered by PixelGO HMS.</div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem">
        <div style="background:radial-gradient(circle at top,rgba(15,23,42,.9),#020617);border-radius:1rem;border:1px solid rgba(148,163,184,.35);padding:.9rem .95rem;font-size:.82rem;box-shadow:0 16px 32px rgba(15,23,42,.95)">Smart Booking</div>
        <div style="background:radial-gradient(circle at top,rgba(15,23,42,.9),#020617);border-radius:1rem;border:1px solid rgba(148,163,184,.35);padding:.9rem .95rem;font-size:.82rem;box-shadow:0 16px 32px rgba(15,23,42,.95)">In-Room Dining</div>
        <div style="background:radial-gradient(circle at top,rgba(15,23,42,.9),#020617);border-radius:1rem;border:1px solid rgba(148,163,184,.35);padding:.9rem .95rem;font-size:.82rem;box-shadow:0 16px 32px rgba(15,23,42,.95)">Secure Check-in</div>
    </div>
</section>
@push('scripts')
<script>
    document.querySelectorAll('.tab-btn').forEach(btn=>{
        btn.addEventListener('click',()=>{
            document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p=>p.style.display='none');
            btn.classList.add('active');
            document.getElementById(btn.dataset.tab).style.display='block';
        });
    });
    document.querySelectorAll('.btn-add').forEach(btn=>{
        btn.addEventListener('click',async()=>{
            const id = btn.dataset.id;
            const qty = parseInt(document.querySelector('.qty[data-id="'+id+'"]').value||'1');
            const res = await fetch('{{ route('guest.restaurant.cart.add') }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:JSON.stringify({item_id:id,qty:qty,booking_number:window.activeBookingNumber||''})});
            const j = await res.json();
            if(j.success){ alert('Added to cart'); }
            else if(j.error){ alert(j.error); }
        });
    });
    document.getElementById('verify_booking_btn').addEventListener('click', async()=>{
        const bn = document.getElementById('booking_number_input').value.trim();
        const res = await fetch('{{ route('guest.restaurant.booking.context') }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:JSON.stringify({booking_number:bn})});
        const j = await res.json();
        if(j.success){
            window.activeBookingNumber = bn;
            document.getElementById('booking_status').textContent = 'Active booking verified';
        } else {
            document.getElementById('booking_status').textContent = j.error||'Unable to verify booking';
        }
    });
</script>
@endpush
@endsection
