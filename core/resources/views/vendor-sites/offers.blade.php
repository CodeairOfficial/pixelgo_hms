@extends('vendor-sites.layout.app')

@section('content')
<section class="sec-block" style="background:#07090e; padding-top:40px;">
    <div style="max-width:1200px; margin:0 auto;">
        <span class="sec-tag">{{ $offerSection?->badge_text ?? 'CURATED PRIVILEGES' }}</span>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:3.5rem; color:#fff; margin-bottom:30px;">
            {{ $offerSection?->title ?? 'Exclusive Offers & Royal Experiences' }}
        </h1>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap:32px;">
            @forelse($coupons as $coupon)
                <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:28px;">
                    <span style="font-size:0.75rem; color:var(--accent-gold-bright); text-transform:uppercase; letter-spacing:0.15em; font-weight:700;">PROMO CODE: {{ $coupon->code }}</span>
                    <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.8rem; color:#fff; margin:10px 0;">{{ $coupon->name ?? ($coupon->discount_amount . '% Privilege Off') }}</h3>
                    <p style="color:var(--text-muted); font-size:0.92rem; margin-bottom:20px;">{{ $coupon->description ?? 'Special discount privilege applied at checkout.' }}</p>
                    <a href="{{ url('booking/kyc?promo=' . $coupon->code) }}" class="btn-gold-luxury" style="padding:10px 20px; font-size:0.78rem;">CLAIM OFFER</a>
                </div>
            @empty
                <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:32px; grid-column:span 2;">
                    <p style="color:var(--text-muted); text-align:center; margin:0;">No active promo offers configured for this outlet.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
