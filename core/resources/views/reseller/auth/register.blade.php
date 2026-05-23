@extends('reseller.layouts.master')
@section('content')
<div class="premium-auth-layout" style="background: radial-gradient(circle at 20% 10%, rgba(201,168,76,0.14), transparent 55%), radial-gradient(circle at 85% 25%, rgba(122,96,48,0.16), transparent 60%), linear-gradient(180deg, #080A0E 0%, #0F1118 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; padding: 40px 0;">
    @include('partials.auth_mesh')
    <!-- Glowing Orbs -->
    <div class="position-absolute floating-orb" style="top: -10%; left: -10%; width: 52vh; height: 52vh; background: radial-gradient(circle, rgba(201,168,76,0.18), transparent); border-radius: 50%; filter: blur(90px);"></div>
    <div class="position-absolute floating-orb-2" style="bottom: -10%; right: -10%; width: 52vh; height: 52vh; background: radial-gradient(circle, rgba(122,96,48,0.20), transparent); border-radius: 50%; filter: blur(90px);"></div>

    <div class="container position-relative z-index-2">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12">
                <!-- Glass Card -->
                <div style="background: rgba(17, 21, 32, 0.78); backdrop-filter: blur(22px); border: 1px solid rgba(201,168,76,0.14); border-radius: 24px; padding: 40px; box-shadow: 0 32px 80px rgba(0,0,0,0.6);">
                    
                    <div class="text-center mb-5">
                        <div class="mb-3" style="font-size:2.2rem; line-height:1;">🤝</div>
                        <h3 class="fw-bold mb-2 text-white" style="letter-spacing: -0.5px;">@lang('Join as a Reseller')</h3>
                        <p class="mb-0" style="color: rgba(237,232,223,0.7); font-size: 0.95rem;">@lang('Refer vendors and earn recurring commissions as they grow.')</p>
                    </div>

                    <form action="{{ route('reseller.register') }}" method="POST" class="cmn-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">@lang('First Name')</label>
                                <input type="text" class="form-control" name="firstname" value="{{ old('firstname') }}" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">@lang('Last Name')</label>
                                <input type="text" class="form-control" name="lastname" value="{{ old('lastname') }}" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">@lang('Username')</label>
                                <input type="text" class="form-control" name="username" value="{{ old('username') }}" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">@lang('Email')</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">@lang('Mobile Number')</label>
                                <input type="text" class="form-control" name="mobile" value="{{ old('mobile') }}" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-6 mb-5">
                                <label class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">@lang('Password')</label>
                                <input type="password" class="form-control" name="password" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-6 mb-5">
                                <label class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">@lang('Confirm Password')</label>
                                <input type="password" class="form-control" name="password_confirmation" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px; transition: all 0.3s ease;">
                            </div>
                        </div>
                        
                        <button type="submit" class="w-100 border-0 fw-bold" style="background: linear-gradient(135deg, #C9A84C, #9A6C1A); color:#0A0800; padding: 16px; border-radius: 12px; font-size: 1.1rem; transition: transform 0.3s ease; box-shadow: 0 10px 28px rgba(201,168,76,0.28);">
                            @lang('Create Reseller Account')
                        </button>
                    </form>
                    
                    <div class="text-center mt-4 pt-4 border-top border-secondary">
                        <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.95rem;">
                            @lang("Already have an account?") 
                            <a href="{{ route('reseller.login') }}" style="color: #C9A84C; text-decoration: none; font-weight: 700;">@lang('Login Now')</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(201,168,76,0.18) !important;
        border-color: rgba(201,168,76,0.55) !important;
    }
    button[type="submit"]:hover {
        transform: translateY(-2px);
    }
    .floating-orb { animation: floaty 10s ease-in-out infinite; }
    .floating-orb-2 { animation: floaty2 12s ease-in-out infinite; }
    @keyframes floaty { 0%,100% { transform: translate(0,0); } 50% { transform: translate(18px, 10px); } }
    @keyframes floaty2 { 0%,100% { transform: translate(0,0); } 50% { transform: translate(-16px, -12px); } }
</style>
@endpush
