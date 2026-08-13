@extends('vendor-sites.layout.app')

@section('content')
<section class="sec-block" style="background:#07090e; padding-top:40px;">
    <div style="max-width:1200px; margin:0 auto;">
        <span class="sec-tag">CURATED PALACE MOMENTS</span>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:3.5rem; color:#fff; margin-bottom:30px;">
            Immersive Royal Experiences
        </h1>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap:32px;">
            @forelse($experiences as $exp)
                <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:32px;">
                    <span style="font-size:0.75rem; color:var(--accent-gold-bright); text-transform:uppercase; letter-spacing:0.15em; font-weight:700;">{{ $exp->badge_text ?? 'EXPERIENCE' }}</span>
                    <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.8rem; color:#fff; margin:10px 0;">{{ $exp->title }}</h3>
                    <p style="color:var(--text-muted); font-size:0.92rem;">{{ $exp->subtitle }}</p>
                </div>
            @empty
                <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:32px; grid-column:span 2;">
                    <p style="color:var(--text-muted); text-align:center; margin:0;">No royal experiences configured in database.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
