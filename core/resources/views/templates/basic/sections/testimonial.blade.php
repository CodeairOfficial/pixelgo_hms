@php
    $testimonialContent = getContent('testimonial.content', true);
    $testimonialElements = getContent('testimonial.element', orderById: true);
    $half = ceil($testimonialElements->count() / 2);
    $chunks = $testimonialElements->chunk($half);
@endphp

<section class="section-premium" id="testimonial">
    <div class="container">
        <div class="section-heading-center reveal">
            <div class="badge-glow mb-3">
                <i class="las la-comments"></i> @lang('Testimonials')
            </div>
            <h2>{{ __(@$testimonialContent->data_values->heading) }}</h2>
            <p>{{ __(@$testimonialContent->data_values->sub_heading) }}</p>
        </div>
    </div>

    <!-- Row 1: Left to Right -->
    @if(isset($chunks[0]) && $chunks[0]->count() > 0)
        <div class="marquee-container mb-4 reveal">
            <div class="marquee-track">
                @for($i = 0; $i < 2; $i++)
                    @foreach ($chunks[0] as $item)
                        <div class="testimonial-card-premium glass-card-static">
                            <div class="stars mb-2">
                                @php $rating = @$item->data_values->rating; @endphp
                                @for ($s = 0; $s < 5; $s++)
                                    <i class="{{ $s < $rating ? 'fas' : 'far' }} fa-star"></i>
                                @endfor
                            </div>
                            <p class="review-text">{{ __(@$item->data_values->review) }}</p>
                            <div class="d-flex align-items-center gap-3 mt-auto">
                                <img src="{{ getImage('assets/images/frontend/testimonial/' . @$item->data_values->photo, '55x55') }}"
                                     alt="{{ __(@$item->data_values->name) }}"
                                     class="author-avatar">
                                <div>
                                    <div class="author-name">{{ __(@$item->data_values->name) }}</div>
                                    <div class="author-role">{{ __(@$item->data_values->designation) }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>
    @endif

    <!-- Row 2: Right to Left -->
    @if(isset($chunks[1]) && $chunks[1]->count() > 0)
        <div class="marquee-container reveal">
            <div class="marquee-track marquee-track-reverse">
                @for($i = 0; $i < 2; $i++)
                    @foreach ($chunks[1] as $item)
                        <div class="testimonial-card-premium glass-card-static">
                            <div class="stars mb-2">
                                @php $rating = @$item->data_values->rating; @endphp
                                @for ($s = 0; $s < 5; $s++)
                                    <i class="{{ $s < $rating ? 'fas' : 'far' }} fa-star"></i>
                                @endfor
                            </div>
                            <p class="review-text">{{ __(@$item->data_values->review) }}</p>
                            <div class="d-flex align-items-center gap-3 mt-auto">
                                <img src="{{ getImage('assets/images/frontend/testimonial/' . @$item->data_values->photo, '55x55') }}"
                                     alt="{{ __(@$item->data_values->name) }}"
                                     class="author-avatar">
                                <div>
                                    <div class="author-name">{{ __(@$item->data_values->name) }}</div>
                                    <div class="author-role">{{ __(@$item->data_values->designation) }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>
    @endif
</section>
