@extends('reseller.layouts.master')
@section('content')
<div class="premium-auth-layout" style="background: linear-gradient(135deg, #1e1b4b 0%, #020617 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; padding: 40px 0;">
    <!-- Glowing Orbs -->
    <div class="position-absolute" style="top: -10%; left: -10%; width: 50vh; height: 50vh; background: radial-gradient(circle, rgba(139,92,246,0.15), transparent); border-radius: 50%; filter: blur(80px);"></div>
    <div class="position-absolute" style="bottom: -10%; right: -10%; width: 50vh; height: 50vh; background: radial-gradient(circle, rgba(236,72,153,0.15), transparent); border-radius: 50%; filter: blur(80px);"></div>

    <div class="container position-relative z-index-2">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12">
                <!-- Glass Card -->
                <div style="background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 24px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.5);">
                    
                    <div class="text-center mb-5">
                        <i class="las la-handshake mb-3" style="font-size: 3rem; color: #8b5cf6;"></i>
                        <h3 class="fw-bold mb-2 text-white" style="letter-spacing: -0.5px;">@lang('Join as a Reseller')</h3>
                        <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.95rem;">@lang('Empower businesses and earn premium commissions.')</p>
                    </div>

                    <form action="{{ route('reseller.register') }}" method="POST" class="cmn-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">@lang('First Name')</label>
                                <input type="text" class="form-control" name="firstname" value="{{ old('firstname') }}" required style="background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">@lang('Last Name')</label>
                                <input type="text" class="form-control" name="lastname" value="{{ old('lastname') }}" required style="background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">@lang('Username')</label>
                                <input type="text" class="form-control" name="username" value="{{ old('username') }}" required style="background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">@lang('Email')</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}" required style="background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">@lang('Mobile Number')</label>
                                <input type="text" class="form-control" name="mobile" value="{{ old('mobile') }}" required style="background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-6 mb-5">
                                <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">@lang('Password')</label>
                                <input type="password" class="form-control" name="password" required style="background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                            </div>
                            <div class="col-md-6 mb-5">
                                <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">@lang('Confirm Password')</label>
                                <input type="password" class="form-control" name="password_confirmation" required style="background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                            </div>
                        </div>
                        
                        <button type="submit" class="w-100 border-0 text-white fw-bold" style="background: linear-gradient(135deg, #8b5cf6, #ec4899); padding: 16px; border-radius: 12px; font-size: 1.1rem; transition: transform 0.3s ease; box-shadow: 0 10px 20px rgba(139,92,246,0.2);">
                            @lang('Create Reseller Account')
                        </button>
                    </form>
                    
                    <div class="text-center mt-4 pt-4 border-top border-secondary">
                        <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.95rem;">
                            @lang("Already have an account?") 
                            <a href="{{ route('reseller.login') }}" style="color: #6366f1; text-decoration: none; font-weight: 600;">@lang('Login Now')</a>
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
        box-shadow: 0 0 0 3px rgba(139,92,246,0.3) !important;
        border-color: #8b5cf6 !important;
    }
    button[type="submit"]:hover {
        transform: translateY(-2px);
    }
</style>
@endpush

