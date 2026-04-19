@php
    $contactUs = getContent('contact_us.content', true);
@endphp
@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <section class="section-premium">
        <div class="container">
            <!-- Info Cards -->
            <div class="row gy-4 justify-content-center mb-5">
                <div class="col-md-4 reveal">
                    <div class="glass-card-solid p-4 text-center h-100 hover-lift">
                        <div class="icon-box-gradient mx-auto mb-4">
                            <i class="las la-map-marker-alt"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Our Address')</h5>
                        <p class="text-muted-premium mb-0" style="font-size:0.9rem;">{{ __(@$contactUs->data_values->address) }}</p>
                    </div>
                </div>
                <div class="col-md-4 reveal" style="transition-delay:0.1s;">
                    <div class="glass-card-solid p-4 text-center h-100 hover-lift">
                        <div class="icon-box-gradient mx-auto mb-4" style="background:linear-gradient(135deg,#4facfe,#00f2fe);">
                            <i class="las la-phone"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Phone Number')</h5>
                        <p class="mb-0">
                            <a href="tel:{{ @$contactUs->data_values->phone }}" class="fw-semibold" style="color:var(--text-primary);">{{ @$contactUs->data_values->phone }}</a>
                        </p>
                    </div>
                </div>
                <div class="col-md-4 reveal" style="transition-delay:0.2s;">
                    <div class="glass-card-solid p-4 text-center h-100 hover-lift">
                        <div class="icon-box-gradient mx-auto mb-4" style="background:linear-gradient(135deg,#667eea,#764ba2);">
                            <i class="las la-envelope"></i>
                        </div>
                        <h5 class="fw-bold mb-3">@lang('Email Address')</h5>
                        <p class="mb-0">
                            <a href="mailto:{{ @$contactUs->data_values->email }}" class="fw-semibold" style="color:var(--text-primary);">{{ @$contactUs->data_values->email }}</a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="row justify-content-center mt-5">
                <div class="col-lg-10">
                    <div class="glass-card-solid p-0 overflow-hidden reveal">
                        <div class="row g-0">
                            <!-- Image Panel -->
                            <div class="col-lg-5 d-none d-lg-block position-relative" style="min-height:500px;">
                                <div class="w-100 h-100" style="background: url('{{ frontendImage('contact_us', @$contactUs->data_values->image, '620x500') }}') center/cover;"></div>
                                <div class="position-absolute bottom-0 start-0 p-4 w-100" style="background:linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                                    <h5 class="fw-bold text-white mb-1">@lang('Expert Support')</h5>
                                    <p class="mb-0 text-white-50" style="font-size:0.85rem;">@lang('Our team is ready to help you digitize your business operations.')</p>
                                </div>
                            </div>

                            <!-- Form Panel -->
                            <div class="col-lg-7 p-4 p-lg-5">
                                <h3 class="fw-bold mb-2">{{ __(@$contactUs->data_values->form_title) }}</h3>
                                <p class="text-muted-premium mb-4">{{ __(@$contactUs->data_values->form_subtitle) }}</p>

                                <form method="post" class="verify-gcaptcha disableSubmission">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="form-floating form-floating-premium">
                                                <input name="name" type="text" class="form-control" id="nameInput" placeholder="@lang('Name')" required>
                                                <label for="nameInput">@lang('Full Name')</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="form-floating form-floating-premium">
                                                <input name="email" type="email" class="form-control" id="emailInput" placeholder="email" required>
                                                <label for="emailInput">@lang('Email Address')</label>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <div class="form-floating form-floating-premium">
                                                <input name="subject" type="text" class="form-control" id="subjectInput" placeholder="subject" required>
                                                <label for="subjectInput">@lang('Subject')</label>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <div class="form-floating form-floating-premium">
                                                <textarea name="message" class="form-control" placeholder="message" id="messageInput" style="height:140px;" required></textarea>
                                                <label for="messageInput">@lang('Your Message')</label>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <x-captcha />
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="glow-btn w-100 justify-content-center">
                                                <span>@lang('Send Message') <i class="las la-paper-plane ms-2"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
