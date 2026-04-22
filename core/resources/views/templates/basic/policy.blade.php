@extends($activeTemplate . 'layouts.frontend')
@section('content')

@php
    $bannerContent = getContent('banner.content', true);
@endphp



<div class="section-premium ptb-100 position-relative pb-5">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-4">
                <div class="sticky-top reveal" style="top: 120px; z-index: 10;">
                    <div class="glass-card-solid p-4 mb-4">
                        <h5 class="fw-bold mb-4 gradient-text">@lang('Legal Directory')</h5>
                        <ul class="list-unstyled mb-0">
                            @php
                                $rawPolicyPages = getContent('policy_pages.element', orderById: true);
                                $policyPages = collect($rawPolicyPages)->unique(function ($item) {
                                    return @$item->data_values->title;
                                });
                            @endphp
                            @foreach ($policyPages as $item)
                                @php
                                    $isActive = request()->url() == route('policy.pages', [slug(@$item->data_values->title)]);
                                @endphp
                                <li class="mb-3">
                                    <a href="{{ route('policy.pages', [slug(@$item->data_values->title)]) }}" 
                                       class="d-flex align-items-center gap-3 text-decoration-none transition-all"
                                       style="color: {{ $isActive ? 'var(--accent-1)' : 'var(--text-muted)' }}; font-weight: {{ $isActive ? '700' : '400' }};">
                                        <div class="dot" style="width: 8px; height: 8px; border-radius: 50%; background: {{ $isActive ? 'var(--accent-1)' : 'rgba(255,255,255,0.1)' }}; box-shadow: {{ $isActive ? '0 0 10px var(--accent-1)' : 'none' }};"></div>
                                        {{ __(@$item->data_values->title) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    
                    <div class="glass-card-static p-4 text-center reveal">
                        <div class="icon-box-gradient mx-auto mb-3" style="width:50px; height:50px;">
                            <i class="las la-headset" style="font-size:1.5rem;"></i>
                        </div>
                        <h6 class="fw-bold text-white mb-2">@lang('Need assistance?')</h6>
                        <p class="text-muted-premium small mb-4" style="line-height:1.6;">@lang('Our legal team is here to clarify any questions regarding our terms.')</p>
                        <a href="{{ route('contact') }}" class="glow-btn btn-sm w-100">
                            <span>@lang('Contact Support')</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="glass-card-static p-4 p-lg-5 reveal">
                    <div class="policy-header mb-5 border-bottom pb-4" style="border-color: var(--border-color) !important;">
                        <div class="d-flex align-items-center gap-4 text-muted-premium small">
                            <span><i class="las la-clock me-1 text-accent"></i> @lang('Reading time'): 5 min</span>
                            <span><i class="las la-calendar me-1 text-accent"></i> @lang('Last updated'): {{ \Carbon\Carbon::parse(@$policy->updated_at)->format('M d, Y') }}</span>
                        </div>
                    </div>

                    <div class="policy-content lead text-muted-premium" style="line-height: 1.8; font-size:1.05rem;">
                        @php
                            echo @$policy->data_values->details;
                        @endphp
                    </div>
                </div>

                <div class="mt-5 text-center reveal">
                     <p class="text-muted-premium small">@lang('By using our services, you agree to these policies.')</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    .policy-content h2, .policy-content h3, .policy-content h4, .policy-content h5 {
        color: var(--text-color);
        font-weight: 700;
        margin-top: 2.5rem;
        margin-bottom: 1.25rem;
    }
    .policy-content h1 {
        display: none; /* Hide main H1 if any, as we show it in hero */
    }
    .policy-content p {
        margin-bottom: 1.5rem;
        color: var(--text-muted);
    }
    .policy-content ul {
        padding-left: 1.25rem;
        margin-bottom: 1.5rem;
        color: var(--text-muted);
    }
    .policy-content li {
        margin-bottom: 0.5rem;
    }
</style>
@endpush
