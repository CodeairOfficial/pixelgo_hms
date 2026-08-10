@php
    $content = getContent('cta.content', true);
@endphp

<section class="section-premium" id="cta-section">
    <div class="container">
        <div class="cta-premium text-center reveal">
            <h2 class="display-5 fw-bold mb-3" style="color:#fff;">
                {{ __(@$content->data_values->heading) }}
            </h2>
            <p class="mb-4 mx-auto" style="max-width:560px; color:rgba(255,255,255,0.8); font-size:1.05rem;">
                {{ __(@$content->data_values->subheading) }}
            </p>
            <form action="{{ route('vendor.request') }}" method="GET" class="d-flex justify-content-center">
                <div class="cta-input-group">
                    <input type="email" name="email" placeholder="@lang('Enter your Email')" value="{{ request()->email }}" required>
                    <button type="submit">@lang('Register')</button>
                </div>
            </form>
        </div>
    </div>
</section>
