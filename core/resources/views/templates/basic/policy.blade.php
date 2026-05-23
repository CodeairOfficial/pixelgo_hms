@extends($activeTemplate . 'layouts.marketing')

@section('content')
    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="s-label">Legal</div>
            <h1 class="hero-title">{{ $pageTitle ?? 'Policy' }}</h1>
            <p class="s-desc">Please read carefully. These policies define how the platform is used and how data is handled.</p>
        </div>
    </section>

    @php
        $rawPolicyPages = getContent('policy_pages.element', orderById: true);
        $policyPages = collect($rawPolicyPages)->unique(function ($item) { return @$item->data_values->title; });
    @endphp

    <section class="section-wrap">
        <div class="grid-2" style="align-items:start;">
            <div class="card">
                <div class="card-title">Legal Directory</div>
                <div class="card-desc" style="margin-top:14px;">
                    <div style="display:grid; gap:10px;">
                        @foreach ($policyPages as $item)
                            @php $active = request()->url() == route('policy.pages', $item->slug); @endphp
                            <a href="{{ route('policy.pages', $item->slug) }}"
                               style="text-decoration:none; color:{{ $active ? 'var(--gold)' : 'var(--text-2)' }}; border:1px solid {{ $active ? 'var(--gold-dim)' : 'var(--border)' }}; padding:10px 12px; border-radius:12px; background:{{ $active ? 'rgba(201,168,76,0.06)' : 'transparent' }};">
                                {{ __(@$item->data_values->title) }}
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="cta-row" style="margin-top:18px;">
                    <a class="btn-outline" href="{{ route('contact') }}">Contact</a>
                </div>
            </div>

            <div class="card">
                <div class="card-title">{{ $pageTitle ?? 'Policy' }}</div>
                <div class="card-desc" style="margin-top:10px; color:var(--text-3);">
                    Last updated: {{ \Carbon\Carbon::parse(@$policy->updated_at)->format('M d, Y') }}
                </div>
                <div class="card-desc" style="margin-top:16px; color: var(--text-2); line-height: 1.9; font-size: 1rem;">
                    @php echo @$policy->data_values->details; @endphp
                </div>
            </div>
        </div>
    </section>
@endsection
