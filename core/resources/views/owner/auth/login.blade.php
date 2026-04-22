@extends('owner.layouts.master')
@section('content')
    <div class="premium-auth-layout" style="background: linear-gradient(135deg, #1e1e2d 0%, #0a0a0f 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
        <!-- Live Animated Mesh -->
        @include('partials.auth_mesh')

        <!-- Glowing Orbs -->
        <div class="position-absolute" style="top: -10%; left: -10%; width: 50vh; height: 50vh; background: radial-gradient(circle, rgba(99,102,241,0.2), transparent); border-radius: 50%; filter: blur(80px); z-index: 0;"></div>
        <div class="position-absolute" style="bottom: -10%; right: -10%; width: 50vh; height: 50vh; background: radial-gradient(circle, rgba(236,72,153,0.15), transparent); border-radius: 50%; filter: blur(80px); z-index: 0;"></div>

        <div class="container position-relative z-index-2">
            <div class="row justify-content-center">
                <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">
                    <!-- Glass Card -->
                    <div style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 24px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.4);">
                        
                        <div class="text-center mb-4">
                            <h3 class="fw-bold mb-2 text-white" style="letter-spacing: -0.5px;">@lang('Vendor Portal')</h3>
                            <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.95rem;">@lang('Sign in to manage your bookings and properties.')</p>
                        </div>

                        <form action="{{ route('owner.login') }}" method="POST" class="verify-gcaptcha cmn-form">
                            @csrf
                            
                            <div class="mb-4">
                                <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">@lang('Email Address')</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}" required style="background: rgba(0,0,0,0.2) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">@lang('Password')</label>
                                <input type="password" class="form-control" name="password" required style="background: rgba(0,0,0,0.2) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                            </div>
                            
                            <div class="mb-4">
                                <x-captcha />
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" name="remember" type="checkbox" id="remember" style="background-color: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.2);">
                                    <label class="form-check-label" for="remember" style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">@lang('Remember Me')</label>
                                </div>
                                <a href="{{ route('owner.password.reset') }}" style="color: #818cf8; font-size: 0.9rem; text-decoration: none;">@lang('Forgot Password?')</a>
                            </div>

                            <button type="submit" class="w-100 border-0 text-white fw-bold" style="background: linear-gradient(135deg, #6366f1, #a855f7); padding: 14px; border-radius: 12px; font-size: 1.05rem; transition: transform 0.3s ease; box-shadow: 0 10px 20px rgba(99,102,241,0.3);">
                                @lang('Sign In')
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">
                                @lang("Don't have an account?") 
                                <a href="{{ route('vendor.request') }}" style="color: #ec4899; text-decoration: none; font-weight: 600;">@lang('Partner With Us')</a>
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
        box-shadow: 0 0 0 3px rgba(99,102,241,0.2) !important;
        border-color: #6366f1 !important;
    }
    button[type="submit"]:hover {
        transform: translateY(-2px);
    }
</style>
@endpush
