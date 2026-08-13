@extends('vendor-sites.layout.app')

@section('content')
<section class="sec-block" style="background:#07090e; padding-top:40px;">
    <div style="max-width:900px; margin:0 auto;">
        <span class="sec-tag">STATUTORY & INFORMATION</span>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:3.2rem; color:#fff; margin-bottom:20px;">
            {{ $pageTitle ?? 'Hotel Policies & Contact Information' }}
        </h1>

        <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:14px; padding:40px; color:var(--text-muted); font-size:1.02rem; line-height:1.8;">
            {!! $pageContent ?? 'Welcome to The Taj Mahal Palace. We are dedicated to maintaining the highest standards of hospitality, security, and statutory compliance.' !!}
        </div>
    </div>
</section>
@endsection
