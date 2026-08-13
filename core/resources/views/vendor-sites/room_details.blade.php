@extends('vendor-sites.layout.app')

@section('content')
@php
    $currencySymbol = match($settings?->currency_code ?? 'INR') {
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        default => '₹',
    };
@endphp

<section class="sec-block" style="background:#07090e; padding-top:40px;">
    <div style="max-width:1200px; margin:0 auto;">
        <span class="sec-tag">ROYAL ACCOMMODATION DETAILS</span>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:3.5rem; color:#fff; margin-bottom:20px;">
            {{ $roomType->name }}
        </h1>
        
        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:40px; margin-top:30px;">
            <div>
                @if($roomType->image)
                    <img src="{{ asset('storage/' . $roomType->image) }}" style="width:100%; height:480px; object-fit:cover; border-radius:12px; border:1px solid var(--border-gold); margin-bottom:30px;">
                @endif
                
                <h3 style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:1.4rem; margin-bottom:16px;">Suite Overview & Description</h3>
                <p style="color:var(--text-muted); font-size:1.05rem; line-height:1.8; margin-bottom:30px;">
                    {{ $roomType->description }}
                </p>

                @if(!empty($roomType->amenities))
                    <h3 style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:1.4rem; margin-bottom:16px;">Amenities & Exclusive Features</h3>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:40px;">
                        @foreach($roomType->amenities as $amenity)
                            <div style="background:#10141e; padding:16px; border-radius:8px; border:1px solid var(--border-gold);"><i class="fa-solid fa-check me-2" style="color:var(--accent-gold-bright);"></i> {{ $amenity }}</div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Booking Card -->
            <div>
                <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:32px; position:sticky; top:120px;">
                    <span style="font-size:0.8rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.15em;">SUITE TARIFF</span>
                    <h2 style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:2.2rem; margin:10px 0;">
                        {{ $currencySymbol }} {{ number_format($roomType->rate ?? 0) }} <span style="font-size:0.85rem; color:var(--text-muted);">/ night</span>
                    </h2>
                    <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:24px;">Excludes 18% GST (HSN 996311) & Service Charge</p>

                    <a href="{{ url('booking/kyc?room_type_id=' . $roomType->id) }}" class="btn-gold-luxury w-100 text-center" style="display:block; text-decoration:none; padding:16px 0;">PROCEED TO PRE-KYC BOOKING</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
