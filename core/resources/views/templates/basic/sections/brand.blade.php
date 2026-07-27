@php
    $brandContent = getContent('brand.content', true);
    $brandElements = getContent('brand.element', orderById: true);
@endphp

@if($brandElements->count() > 0)
<section class="section-premium-sm" id="brand">
    <div class="container">
        <p class="text-center text-muted-premium mb-4 reveal" style="font-size:0.85rem; text-transform:uppercase; letter-spacing:0.1em; font-weight:600;">
            {{ __(@$brandContent->data_values->heading) }}
        </p>
    </div>
    <div class="marquee-container reveal">
        <div class="marquee-track" style="animation-duration:55s;">
            @for($i = 0; $i < 3; $i++)
                @foreach ($brandElements as $brandElement)
                    <div class="brand-logo-item">
                        <img src="{{ getImage('assets/images/frontend/brand/' . @$brandElement->data_values->image, '150x40') }}" alt="brand">
                    </div>
                @endforeach
            @endfor
        </div>
    </div>
</section>
@endif