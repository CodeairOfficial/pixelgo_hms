@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <div class="section-premium ptb-100 position-relative">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 120px; z-index: 10;">
                        <div class="glass-card p-4">
                            <h5 class="fw-bold mb-4">@lang('Legal Directory')</h5>
                            <ul class="list-unstyled mb-0">
                                @php
                                    $policyPages = App\Models\Frontend::where('data_keys', 'policy_pages.element')->get();
                                @endphp
                                @foreach ($policyPages as $item)
                                    <li class="mb-3">
                                        <a href="{{ route('policy.pages', [slug($item->data_values->title)]) }}" 
                                           class="d-flex align-items-center gap-3 text-dark text-decoration-none transition-all {{ request()->url() == route('policy.pages', [slug($item->data_values->title)]) ? 'text-primary fw-bold' : 'opacity-75' }}">
                                            <div class="dot bg-{{ request()->url() == route('policy.pages', [slug($item->data_values->title)]) ? 'primary' : 'secondary' }}" style="width: 8px; height: 8px; border-radius: 50%;"></div>
                                            {{ __($item->data_values->title) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        
                        <div class="glass-card p-4 mt-4 bg-primary-gradient text-white border-0 shadow-lg">
                            <h6 class="text-white fw-bold">@lang('Need assistance?')</h6>
                            <p class="text-white-50 small mb-3">@lang('Our legal team is here to clarify any questions regarding our terms.')</p>
                            <a href="{{ route('contact') }}" class="btn btn-light btn-sm w-100 pill fw-bold">@lang('Contact Support')</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="glass-card p-4 p-lg-5" data-aos="fade-up">
                        <div class="policy-header mb-5">
                            <h2 class="display-6 fw-bold mb-3">{{ __($pageTitle) }}</h2>
                            <div class="d-flex align-items-center gap-3 text-muted small">
                                <span><i class="las la-clock me-1"></i> @lang('Reading time'): 5 min</span>
                                <span><i class="las la-calendar me-1"></i> @lang('Last updated'): Jan 2026</span>
                            </div>
                        </div>

                        <div class="policy-content lead text-muted" style="line-height: 1.8;">
                            @php
                                echo $policy->data_values->details;
                            @endphp
                        </div>
                    </div>

                    <div class="mt-5 text-center" data-aos="fade-up">
                         <p class="text-muted small">@lang('By using our services, you agree to these policies.')</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style>
    .policy-content h2, .policy-content h3, .policy-content h4 {
        color: #2b3452;
        font-weight: 700;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    .policy-content p {
        margin-bottom: 1.5rem;
    }
    .policy-content ul {
        padding-left: 1.25rem;
        margin-bottom: 1.5rem;
    }
    .policy-content li {
        margin-bottom: 0.5rem;
    }
</style>
@endpush
