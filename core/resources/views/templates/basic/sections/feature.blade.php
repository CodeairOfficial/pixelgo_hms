@php
    $content = getContent('feature.content', true);
    $elements = getContent('feature.element', orderById: true)->take(5);
@endphp

<section class="section-premium" id="feature">
    <div class="container">
        <div class="section-heading-center reveal">
            <div class="badge-glow mb-3">
                <i class="las la-th-large"></i> @lang('Features')
            </div>
            <h2 class="display-5 fw-bold" style="max-width: 800px; margin: 0 auto;">{{ __(@$content->data_values->heading) }}</h2>
        </div>

        <div class="bento-grid">
            @foreach ($elements as $key => $item)
                <div class="bento-item glass-card-solid p-4 reveal" style="transition-delay:{{ $key * 0.1 }}s;">
                    @if(@$item->data_values->image)
                        <div class="overflow-hidden" style="border-radius:var(--radius-md);">
                            <img src="{{ getImage('assets/images/frontend/feature/' . @$item->data_values->image, '725x360') }}"
                                 alt="{{ __(@$item->data_values->title) }}"
                                 class="feature-img">
                        </div>
                    @endif
                    <h4 class="fw-bold mb-2 mt-3">{{ __(@$item->data_values->title) }}</h4>
                    <div class="text-muted-premium" style="font-size:0.92rem; line-height:1.7;">
                        @php echo @$item->data_values->features @endphp
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>