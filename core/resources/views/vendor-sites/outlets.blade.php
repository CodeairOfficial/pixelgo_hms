@extends('vendor-sites.layout.app')

@section('content')
<section class="sec-block" style="background:#07090e; padding-top:40px;">
    <div style="max-width:1200px; margin:0 auto;">
        <span class="sec-tag">SISTER OUTLETS & DINING</span>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:3.5rem; color:#fff; margin-bottom:30px;">
            Fine Dining Outlets & Lounges
        </h1>

        {{-- Search: filters the outlet list by branch name, city or address. --}}
        <form action="{{ route('vendor.outlets') }}" method="GET" style="display:flex; gap:10px; margin-bottom:28px; flex-wrap:wrap;">
            <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search outlets by name, city or area..."
                style="flex:1; min-width:220px; background:#10141e; border:1px solid var(--border-gold); color:#fff; padding:12px 16px; border-radius:6px; font-size:0.95rem;">
            <button type="submit" style="background:linear-gradient(135deg, #c5a059 0%, #96722d 100%); color:#fff; border:none; padding:12px 24px; border-radius:6px; font-weight:700; cursor:pointer;">Search</button>
            @if(!empty($search))
                <a href="{{ route('vendor.outlets') }}" style="align-self:center; color:var(--accent-gold-bright); font-size:0.9rem;">Clear</a>
            @endif
        </form>

        @php
            // The controller passes the selected outlet as a raw id from ?outlet=.
            $selectedOutletId = $selectedOutlet ? (int) $selectedOutlet : null;
            $selectedOutletModel = $selectedOutletId ? $outlets->firstWhere('id', $selectedOutletId) : null;
        @endphp
        @if($selectedOutletModel)
            <p style="color:var(--accent-gold-bright); font-size:0.95rem; margin-bottom:20px;">
                Selected: <strong>{{ $selectedOutletModel->name }}</strong>
                @if($selectedOutletModel->city) &middot; {{ $selectedOutletModel->city }}@endif
            </p>
        @endif

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap:32px;">
            @forelse($outlets as $outlet)
                @php
                    $isSelected = $selectedOutletId && $selectedOutletId == $outlet->id;
                    $cardUrl = route('vendor.outlets', array_filter(['q' => $search ?? null, 'outlet' => $outlet->id]));
                @endphp
                <a href="{{ $cardUrl }}" style="text-decoration:none; display:block; background:#10141e; border:2px solid {{ $isSelected ? '#c5a059' : 'var(--border-gold)' }}; border-radius:12px; padding:28px; {{ $isSelected ? 'box-shadow:0 0 0 2px rgba(197,160,89,.35);' : '' }}">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
                        <span style="font-size:0.75rem; color:var(--accent-gold-bright); text-transform:uppercase; letter-spacing:0.15em; font-weight:700;">{{ strtoupper($outlet->module ?? 'OUTLET') }}</span>
                        @if($isSelected)
                            <span style="font-size:0.72rem; font-weight:700; color:#0a0f1a; background:#c5a059; padding:4px 10px; border-radius:20px;">SELECTED</span>
                        @endif
                    </div>
                    <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.8rem; color:#fff; margin:10px 0 4px;">{{ $outlet->name }}</h3>
                    <p style="color:var(--accent-gold-bright); font-size:0.85rem; margin:0 0 12px;">{{ $outlet->business_name }}</p>
                    <p style="color:var(--text-muted); font-size:0.92rem; margin-bottom:8px;">
                        @if($outlet->city)<i class="fa-solid fa-location-dot"></i> {{ $outlet->city }}@endif
                        @if($outlet->address) &middot; {{ $outlet->address }}@endif
                    </p>
                    <p style="color:var(--text-muted); font-size:0.92rem; margin-bottom:0;">Phone: {{ $outlet->phone ?? 'Concierge Desk' }}</p>
                    <span style="display:inline-block; margin-top:18px; font-size:0.88rem; font-weight:700; color:{{ $isSelected ? '#c5a059' : '#fff' }};">
                        {{ $isSelected ? 'Selected outlet' : 'Select this outlet' }} &rarr;
                    </span>
                </a>
            @empty
                <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:32px; grid-column:span 2;">
                    <p style="color:var(--text-muted); text-align:center; margin:0;">No outlets match your search. Try a different name or city.</p>
                </div>
            @endforelse
        </div>

        <div style="text-align:center; margin-top:40px;">
            <a href="{{ $selectedOutletId ? route('vendor.home', ['outlet' => $selectedOutletId]) : route('vendor.home') }}"
               style="display:inline-block; background:linear-gradient(135deg, #c5a059 0%, #96722d 100%); color:#fff; text-decoration:none; padding:14px 36px; border-radius:6px; font-weight:700; font-size:1rem;">
                Continue to Homepage
            </a>
            @if(!$selectedOutletId)
                <p style="color:var(--text-muted); font-size:0.88rem; margin-top:12px;">Pick an outlet above first, or continue to the main homepage.</p>
            @endif
        </div>
    </div>
</section>
@endsection
