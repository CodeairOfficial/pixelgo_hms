@php
    $policyPages = getContent('policy_pages.element', false, null, true);
    $socialElements = getContent('social_icon.element', orderById: true);
@endphp

@include($activeTemplate . 'sections.cta')

<footer class="premium-footer">
    <div class="container">
        <div class="row gy-4 align-items-center">
            <!-- Logo -->
            <div class="col-lg-3 col-md-4 text-center text-md-start">
                <a href="{{ route('home') }}">
                    <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" style="height: 36px;">
                </a>
            </div>

            <!-- Policy Links -->
            <div class="col-lg-6 col-md-4">
                <ul class="footer-links d-flex flex-wrap justify-content-center gap-3 gap-lg-4 list-unstyled mb-0">
                    @foreach ($policyPages as $policy)
                        <li>
                            <a href="{{ route('policy.pages', $policy->slug) }}">
                                {{ __($policy->data_values->title) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Social Icons -->
            <div class="col-lg-3 col-md-4">
                <div class="d-flex justify-content-center justify-content-md-end gap-2">
                    @foreach ($socialElements as $socialElement)
                        <a class="social-link-premium" href="{{ @$socialElement->data_values->url }}" target="_blank" rel="noopener">
                            @php echo $socialElement->data_values->social_icon @endphp
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Divider & Copyright -->
        <hr style="border-color: var(--border-color); margin: 32px 0 20px;">
        <p class="text-center mb-0" style="font-size: 0.85rem; color: var(--text-muted);">
            @lang('Copyright') &copy; {{ date('Y') }} {{ __(gs()->site_name) }}. @lang('All Rights Reserved.')
            @lang('Developed by') <a href="https://www.codeair.in" class="text-accent">CodeAir</a>
        </p>
    </div>
</footer>
