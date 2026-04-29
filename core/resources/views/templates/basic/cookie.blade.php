@extends($activeTemplate . 'layouts.marketing')

@section('content')
    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="s-label">Legal</div>
            <h1 class="hero-title">{{ $pageTitle ?? 'Cookie Policy' }}</h1>
            <p class="s-desc">This page explains how cookies are used to improve security, performance, and user experience.</p>
        </div>
    </section>

    <section class="section-wrap">
        <div class="card">
            <div class="card-title">Cookie Policy</div>
            <div class="card-desc" style="margin-top:16px; color: var(--text-2); line-height: 1.85; font-size: 1rem;">
                @php echo $cookie->data_values->description; @endphp
            </div>
        </div>
    </section>
@endsection
