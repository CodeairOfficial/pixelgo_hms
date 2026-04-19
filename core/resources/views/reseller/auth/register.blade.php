@extends('reseller.layouts.master')
@section('content')
    <div class="login-main" style="background: radial-gradient(circle at top right, #667eea, #764ba2);">
        <div class="container custom-container">
            <div class="row justify-content-center">
                <div class="col-xxl-7 col-xl-8 col-lg-10 col-md-11 col-sm-12">
                    <div class="glass-card p-4 p-lg-5 animate-on-scroll">
                        <div class="text-center mb-5">
                            <h2 class="text-dark fw-bold mb-2">@lang('Join as a Reseller')</h2>
                            <p class="text-muted">@lang('Empower businesses and earn premium commissions')</p>
                        </div>
                        
                        <form action="{{ route('reseller.register') }}" method="POST" class="cmn-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-transparent border-0 border-bottom rounded-0 px-0" id="firstname" name="firstname" value="{{ old('firstname') }}" placeholder="John" required>
                                        <label for="firstname" class="px-0">@lang('First Name')</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-transparent border-0 border-bottom rounded-0 px-0" id="lastname" name="lastname" value="{{ old('lastname') }}" placeholder="Doe" required>
                                        <label for="lastname" class="px-0">@lang('Last Name')</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-transparent border-0 border-bottom rounded-0 px-0" id="username" name="username" value="{{ old('username') }}" placeholder="username" required>
                                        <label for="username" class="px-0">@lang('Username')</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="email" class="form-control bg-transparent border-0 border-bottom rounded-0 px-0" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                                        <label for="email" class="px-0">@lang('Email')</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-transparent border-0 border-bottom rounded-0 px-0" id="mobile" name="mobile" value="{{ old('mobile') }}" placeholder="1234567890" required>
                                        <label for="mobile" class="px-0">@lang('Mobile Number')</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="password" class="form-control bg-transparent border-0 border-bottom rounded-0 px-0" id="password" name="password" placeholder="Password" required>
                                        <label for="password" class="px-0">@lang('Password')</label>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-4">
                                    <div class="form-floating">
                                        <input type="password" class="form-control bg-transparent border-0 border-bottom rounded-0 px-0" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
                                        <label for="password_confirmation" class="px-0">@lang('Confirm Password')</label>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 mt-3 shadow-lg transform-hover">
                                @lang('Create Account')
                            </button>
                        </form>
                        
                        <div class="text-center mt-4 pt-3 border-top">
                            <p class="text-muted">@lang("Already part of the network?") <a href="{{ route('reseller.login') }}" class="text-primary fw-bold text-decoration-none">@lang('Login Now')</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<link rel="stylesheet" href="{{ asset('assets/templates/basic/css/premium-ui.css') }}">
<style>
    .login-main {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 80px 0;
    }
    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label {
        color: #764ba2;
        opacity: 0.8;
        transform: scale(0.85) translateY(-1.2rem) translateX(0rem);
    }
    .form-control:focus {
        box-shadow: none;
        border-color: #764ba2 !important;
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    .transform-hover {
        transition: transform 0.3s ease;
    }
    .transform-hover:hover {
        transform: translateY(-3px);
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border-radius: 30px;
    }
</style>
@endpush

