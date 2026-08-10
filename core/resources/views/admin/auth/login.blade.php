@extends('admin.layouts.master')
@section('content')
<div class="premium-auth-layout" style="background: linear-gradient(135deg, #0f172a 0%, #020617 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
    <!-- Glowing Orbs -->
    <div class="position-absolute" style="top: -10%; right: -10%; width: 50vh; height: 50vh; background: radial-gradient(circle, rgba(16,185,129,0.15), transparent); border-radius: 50%; filter: blur(80px);"></div>
    <div class="position-absolute" style="bottom: -10%; left: -10%; width: 50vh; height: 50vh; background: radial-gradient(circle, rgba(59,130,246,0.15), transparent); border-radius: 50%; filter: blur(80px);"></div>

    <div class="container position-relative z-index-2">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">
                <!-- Glass Card -->
                <div style="background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 24px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.5);">
                    
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-2 text-white" style="letter-spacing: -0.5px;">@lang('Super Admin')</h3>
                        <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.95rem;">@lang('Access global settings & management.')</p>
                    </div>

                    <form action="{{ route('admin.login') }}" method="POST" class="verify-gcaptcha cmn-form">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">@lang('Username')</label>
                            <input type="text" class="form-control" name="username" value="{{ old('username') }}" required style="background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">@lang('Password')</label>
                                <a href="{{ route('admin.password.reset') }}" style="color: #3b82f6; font-size: 0.85rem; text-decoration: none;">@lang('Recovery?')</a>
                            </div>
                            <input type="password" class="form-control" name="password" required style="background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                        </div>
                        
                        <div class="mb-4">
                            <x-captcha />
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="form-check">
                                <input class="form-check-input" name="remember" type="checkbox" id="remember" style="background-color: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.2);">
                                <label class="form-check-label" for="remember" style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">@lang('Remember Me')</label>
                            </div>
                        </div>

                        <button type="submit" class="w-100 border-0 text-white fw-bold" style="background: linear-gradient(135deg, #2563eb, #10b981); padding: 14px; border-radius: 12px; font-size: 1.05rem; transition: transform 0.3s ease; box-shadow: 0 10px 20px rgba(37,99,235,0.2);">
                            @lang('Secure Login')
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(59,130,246,0.3) !important;
        border-color: #3b82f6 !important;
    }
    button[type="submit"]:hover {
        transform: translateY(-2px);
    }
</style>
@endpush
