@extends('reseller.layouts.master')
@section('content')
    <div class="login-main position-relative overflow-hidden" style="background: radial-gradient(circle at 70% 30%, rgba(102, 126, 234, 0.1) 0%, #f8faff 100%);">
        
        <!-- Background Blurs -->
        <div class="position-absolute top-0 start-0 translate-middle blur-circles opacity-50"></div>
        <div class="position-absolute bottom-0 end-0 translate-middle blur-circles opacity-50" style="background: radial-gradient(circle, rgba(118, 75, 162, 0.1) 0%, transparent 70%);"></div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row justify-content-center">
                <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8 col-sm-11">
                    <div class="glass-card p-0 overflow-hidden shadow-lg border-0" data-aos="zoom-in">
                        <div class="login-wrapper__top p-5 text-center" style="background: var(--premium-gradient)">
                            <a href="{{ route('home') }}" class="d-inline-block mb-4">
                                <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png') }}" alt="logo" style="max-height: 50px; filter: brightness(0) invert(1);">
                            </a>
                            <h3 class="title text-white fw-bold mb-2">@lang('Reseller Portal')</h3>
                            <p class="text-white-50 mb-0">@lang('Manage your influence and earnings')</p>
                        </div>
                        
                        <div class="login-wrapper__body p-5 bg-white">
                            <form action="{{ route('reseller.login') }}" method="POST" class="disableSubmission">
                                @csrf
                                <div class="form-floating mb-4 glass-card border">
                                    <input type="text" class="form-control border-0 bg-transparent" name="username" id="userInput" placeholder="@lang('Username')" value="{{ old('username') }}" required>
                                    <label for="userInput">@lang('Username')</label>
                                </div>
                                
                                <div class="form-floating mb-4 glass-card border">
                                    <input type="password" class="form-control border-0 bg-transparent" name="password" id="passInput" placeholder="@lang('Password')" required>
                                    <label for="passInput">@lang('Password')</label>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                                    <div class="form-check form-switch custom--switch">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                        <label class="form-check-label text-muted small" for="remember">@lang('Keep me signed in')</label>
                                    </div>
                                    <a href="{{ route('reseller.password.request') }}" class="text-primary small fw-semibold">@lang('Forgot Password?')</a>
                                </div>

                                <button type="submit" class="btn btn--base pill w-100 py-3 fw-bold shadow-sm" style="background: var(--premium-gradient)">
                                    @lang('SIGN IN') <i class="las la-sign-in-alt ms-2"></i>
                                </button>
                            </form>

                            <div class="text-center mt-5">
                                <p class="mb-0 text-muted small">@lang("Don't have an account?") 
                                    <a href="{{ route('reseller.register') }}" class="text-primary fw-bold ms-1">@lang('Join as Partner')</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4" data-aos="fade-up" data-aos-delay="400">
                        <a href="{{ route('home') }}" class="text-muted small">
                            <i class="las la-long-arrow-alt-left me-1"></i> @lang('Back to Homepage')
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style>
    .login-main {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 80px 0;
    }
    
    .form-floating > .form-control:focus, .form-floating > .form-control:not(:placeholder-shown) {
        padding-top: 1.625rem;
        padding-bottom: 0.625rem;
    }

    .form-floating > label {
        padding: 1rem 1.25rem;
    }

    .custom--switch .form-check-input {
        width: 2.5em;
        height: 1.25em;
    }
    
    .custom--switch .form-check-input:checked {
        background-color: var(--base-color);
        border-color: var(--base-color);
    }

    .blur-circles {
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
        border-radius: 50%;
        filter: blur(60px);
    }
</style>
@endpush
