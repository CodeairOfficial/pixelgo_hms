@extends('guest.layout.master')
@section('title','Guest Login')
@section('content')
<section class="container" style="padding:2rem 1.4rem">
    <div style="max-width:520px;margin:0 auto;border:1px solid rgba(148,163,184,.35);border-radius:1rem;padding:1rem;background:rgba(2,6,23,.8)">
        <h2 style="margin:0 0 .6rem 0">Login</h2>
        <form method="POST" action="{{ route('guest.login') }}">
            @csrf
            <div style="margin-bottom:.6rem">
                <label style="display:block;font-size:.85rem;margin-bottom:.25rem">Booking Number</label>
                <input type="text" name="booking_number" class="hero-input" required>
                @error('booking_number')<div style="color:#ef4444;font-size:.8rem;margin-top:.25rem">{{ $message }}</div>@enderror
            </div>
            <button type="submit" style="border:0;border-radius:.6rem;background:linear-gradient(135deg,#0ea5e9,#22c55e);color:white;padding:.6rem .9rem">Login</button>
        </form>
    </div>
 </section>
@endsection

