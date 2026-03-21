@extends('guest.layout.master')
@section('title','Guest Dashboard')
@section('content')
<div class="layout" style="display:grid;grid-template-columns:280px 1fr;gap:1rem;padding:1.4rem">
    <aside class="sidebar" style="border:1px solid rgba(148,163,184,.35);border-radius:1rem;padding:1rem;background:rgba(2,6,23,.8)">
        <div class="brand-block" style="display:flex;gap:.6rem;align-items:center;margin-bottom:1rem">
            <div class="brand-logo" style="width:36px;height:36px;border-radius:999px;background:linear-gradient(135deg,#0ea5e9,#22c55e);display:flex;align-items:center;justify-content:center;font-weight:700;color:#020617">H</div>
            <div>
                <div class="brand-main">{{ @$vendor->hotel_name ?? 'Hotel' }}</div>
                <div class="brand-sub" style="color:#9ca3af">Guest Portal · PixelGO HMS</div>
            </div>
        </div>
        <div>
            <div class="nav-section-title" style="font-size:.78rem;color:#9ca3af;margin-bottom:.4rem">Overview</div>
            <ul class="nav-list" style="list-style:none;padding:0;margin:0;display:grid;gap:.25rem">
                <li><a class="nav-link" href="{{ route('guest.dashboard') }}" style="display:flex;gap:.5rem;align-items:center;padding:.4rem .6rem;border-radius:.6rem;border:1px solid rgba(148,163,184,.35);color:#e5e7eb">🏠 Dashboard</a></li>
                <li><a class="nav-link" href="{{ route('guest.restaurant.orders') }}" style="display:flex;gap:.5rem;align-items:center;padding:.4rem .6rem;border-radius:.6rem;border:1px solid rgba(148,163,184,.35);color:#e5e7eb">🍽 My Orders</a></li>
                <li><a class="nav-link" href="{{ route('guest.booking') }}" style="display:flex;gap:.5rem;align-items:center;padding:.4rem .6rem;border-radius:.6rem;border:1px solid rgba(148,163,184,.35);color:#e5e7eb">🛏 New Booking</a></li>
            </ul>
        </div>
    </aside>
    <main class="main" style="border:1px solid rgba(148,163,184,.35);border-radius:1rem;padding:1rem;background:rgba(2,6,23,.8)">
        <div class="main-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.6rem">
            <div>
                <h1 class="main-title" style="margin:0">Welcome Back</h1>
                <p class="main-sub" style="color:#9ca3af;margin:.25rem 0 0 0">Current booking status and recent activity</p>
            </div>
            <div class="header-actions" style="display:flex;gap:.5rem">
                <a class="btn btn-primary" href="{{ route('guest.booking') }}" style="border-radius:.6rem;border:1px solid rgba(148,163,184,.55);background:rgba(15,23,42,.9);color:#e5e7eb;padding:.4rem .8rem">New Booking</a>
                <a class="btn btn-ghost-primary" href="{{ route('guest.restaurant.orders') }}" style="border-radius:.6rem;border:1px solid rgba(148,163,184,.55);background:rgba(15,23,42,.9);color:#e5e7eb;padding:.4rem .8rem">View Orders</a>
            </div>
        </div>
        <div class="grid" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.8rem">
            <div class="card" style="border:1px solid rgba(148,163,184,.35);border-radius:.8rem;padding:.8rem">
                <div style="font-weight:600;margin-bottom:.25rem">Booking</div>
                <div style="font-size:.86rem;color:#9ca3af">Active booking number: {{ session('guest_active_booking_number') }}</div>
            </div>
            <div class="card" style="border:1px solid rgba(148,163,184,.35);border-radius:.8rem;padding:.8rem">
                <div style="font-weight:600;margin-bottom:.25rem">Restaurant</div>
                <div style="font-size:.86rem;color:#9ca3af">View and manage your orders</div>
            </div>
        </div>
    </main>
</div>
@endsection

