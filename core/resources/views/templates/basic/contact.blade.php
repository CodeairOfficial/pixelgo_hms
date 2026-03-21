@php
    $contactUs = getContent('contact_us.content', true);
@endphp
@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <div class="account-inner ptb-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <section class="text-center page-title-section pb-60">
                        <h2 class="text-center">{{ __(@$contactUs->data_values->heading) }}</h2>
                        <p class="mb-0">{{ __(@$contactUs->data_values->subheading) }}</p>
                    </section>
                </div>
            </div>
            <div class="row gy-4 justify-content-center">
                <div class="col-md-4">
                    <div class="contact-item">
                        <div class="contact-item__icon"><i class="las la-map-marker-alt"></i></div>
                        <div class="contact-item__content">
                            <h4 class="contact-item__title">@lang('Our Address')</h4>
                            <p class="contact-item__desc"> {{ __(@$contactUs->data_values->address) }} </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-item">
                        <div class="contact-item__icon"><i class="las la-phone"></i></div>
                        <div class="contact-item__content">
                            <h4 class="contact-item__title">@lang('Phone Number')</h4>
                            <p class="contact-item__number"><a href="tel:{{ @$contactUs->data_values->phone }}">{{ @$contactUs->data_values->phone }}</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-item">
                        <div class="contact-item__icon"><i class="las la-envelope"></i></div>
                        <div class="contact-item__content">
                            <h4 class="contact-item__title">@lang('Email Address')</h4>
                            <p class="contact-item__desc"><a href="mailto:{{ @$contactUs->data_values->email }}">{{ @$contactUs->data_values->email }}</a>
                            </p>

                        </div>
                    </div>
                </div>
            </div>

            <div class="row gy-4 align-items-center mt-5">
                <div class="account-inner d-flex gap-4">
                    <div class="account-thumb d-none d-lg-block">
                        <img class="fit-image" src="{{ frontendImage('contact_us', @$contactUs->data_values->image, '620x500') }}" alt="img">
                    </div>

                    <div class="account-form">
                        <div class="account-form__content mb-4">
                            <h3 class="account-form__title mb-2"> {{ __(@$contactUs->data_values->form_title) }} </h3>
                            <p class="account-form__desc"> {{ __(@$contactUs->data_values->form_subtitle) }} </p>
                        </div>

                        <form method="post" class="verify-gcaptcha contact-form disableSubmission">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="name">@lang('Name')</label>
                                        <input name="name" type="text" class="form--control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="email">@lang('Email')</label>
                                        <input name="email" type="email" id="email" class="form--control" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label" for="subject">@lang('Subject')</label>
                                        <input name="subject" type="text" class="form--control" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label" for="message">@lang('Message')</label>
                                        <textarea name="message" rows="5" class="form--control" required></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <x-captcha />
                                </div>
                                <div class="col-12">
                                    <div class="form-group mb-0">
                                        <button type="submit" class="btn btn--base">@lang('Submit')</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
