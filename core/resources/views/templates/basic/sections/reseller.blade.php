@php
    $resellerContent = getContent('reseller.content', true);
@endphp

<section class="section-premium" id="reseller">
    <div class="container">
        <div class="row align-items-center gy-5">
            <!-- Content -->
            <div class="col-lg-6">
                <div class="pe-lg-5">
                    <div class="badge-glow mb-4 reveal">
                        <i class="las la-handshake"></i> @lang('Partnership Program')
                    </div>

                    <h2 class="fw-bold mb-4 reveal" s-break="-3" s-class="gradient-text">
                        {{ __(@$resellerContent->data_values->heading ?? 'Empower Hotels & Earn Commissions as our Partner') }}
                    </h2>

                    <p class="text-muted-premium mb-5 reveal" style="font-size:1.05rem; line-height:1.7;">
                        {{ __(@$resellerContent->data_values->subheading ?? 'Join our exclusive network of influencers and resellers. Help us bring digital transformation to hotels worldwide and earn attractive lifetime commissions on every referral.') }}
                    </p>

                    <!-- Feature Cards -->
                    <div class="glass-card-solid p-4 mb-3 reveal" style="border-left:4px solid var(--accent-1);">
                        <div class="d-flex gap-4 align-items-center">
                            <div class="icon-box-gradient" style="width:52px;height:52px;border-radius:12px;">
                                <i class="las la-wallet"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" style="font-size:1rem;">@lang('Lifetime Earnings')</h5>
                                <p class="text-muted-premium mb-0" style="font-size:0.88rem;">
                                    @lang('Earn a continuous percentage of the subscription fees for every hotel you bring on board.')
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="glass-card-solid p-4 mb-4 reveal" style="border-left:4px solid var(--accent-2);">
                        <div class="d-flex gap-4 align-items-center">
                            <div class="icon-box-gradient" style="width:52px;height:52px;border-radius:12px; background:linear-gradient(135deg, #4facfe, #00f2fe);">
                                <i class="las la-chart-bar"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" style="font-size:1rem;">@lang('Real-time Tracking')</h5>
                                <p class="text-muted-premium mb-0" style="font-size:0.88rem;">
                                    @lang('Monitor your referrals, subscription status, and commission payouts in real-time.')
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3 reveal">
                        <a class="glow-btn" href="{{ @$resellerContent->data_values->button_url_1 ?? route('reseller.register') }}">
                            <span>{{ __(@$resellerContent->data_values->button_name_1 ?? 'Partner With Us') }}</span>
                        </a>
                        <a class="glow-btn-outline" href="{{ @$resellerContent->data_values->button_url_2 ?? route('reseller.login') }}">
                            {{ __(@$resellerContent->data_values->button_name_2 ?? 'Reseller Portal') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Visual -->
            <div class="col-lg-6">
                <div class="position-relative text-center reveal">
                    @php
                        $dbImage = @$resellerContent->data_values->image;
                        // Use default referral image if no image path is set in the core content database at all.
                        $imagePath = $dbImage && $dbImage != '' ? frontendImage('reseller', $dbImage, '600x600') : getImage('assets/images/frontend/other/referral.jpg');
                    @endphp
                    <img src="{{ $imagePath }}" onerror="this.src='{{ asset('assets/images/frontend/other/referral.jpg') }}';" alt="@lang('Partner')" class="img-fluid animate-float" style="max-width:85%; border-radius:var(--radius-xl); filter: drop-shadow(0 20px 40px rgba(0,0,0,0.08));">

                    <!-- Commission Card -->
                    <div class="glass-card-static p-3 position-absolute animate-pulse-glow" style="bottom:15%; right:5%; width:160px; border-radius:var(--radius-lg);">
                        <div class="text-center">
                            <h3 class="gradient-text fw-bold mb-0">20%</h3>
                            <span class="text-muted-premium" style="font-size:0.8rem;">@lang('Commission Rate')</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
