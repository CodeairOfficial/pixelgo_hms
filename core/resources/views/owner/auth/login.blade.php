@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap" style="min-height: calc(100vh - 120px); display: flex; align-items: center; justify-content: center; padding: 60px 16px; background: #f8fafc;">
    <div class="auth-card" style="width: 100%; max-width: 440px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 36px 32px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);">
        
        <div style="text-align: center; margin-bottom: 24px;">
            <div class="astryx-pill mb-3" style="display: inline-flex; align-items: center; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 999px; padding: 4px 12px; margin-bottom: 14px;">
                <span class="pill-badge" style="background:#0284c7;color:#fff;font-size:10px;font-weight:700;padding:2px 8px;border-radius:999px;">VENDOR GATEWAY</span>
                <span class="pill-text" style="font-size:11.5px;font-weight:600;color:#334155;margin-left:6px;">256-Bit SSL Encrypted</span>
            </div>
            <h1 style="font-size: 1.65rem; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Vendor Sign In</h1>
            <p class="auth-sub" style="font-size: 0.88rem; color: #64748b; margin: 0;">Access your hotel PMS, POS, and property dashboard.</p>
        </div>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}" style="padding: 10px 14px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 16px; font-weight: 600;">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('owner.login') }}" method="POST" class="verify-gcaptcha cmn-form">
            @csrf
            <div class="field" style="margin-bottom: 16px;">
                <label for="email" style="font-size: 0.82rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 6px;">Email Address</label>
                <input type="email" class="input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="owner@hotel.com" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                @error('email')
                    <div class="field-err" style="color: #ef4444; font-size: 0.78rem; margin-top: 4px; font-weight: 600;">{{ $message }}</div>
                @enderror
            </div>
            <div class="field" style="margin-bottom: 16px;">
                <label for="password" style="font-size: 0.82rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 6px;">Password</label>
                <input type="password" class="input @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Enter your password" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                @error('password')
                    <div class="field-err" style="color: #ef4444; font-size: 0.78rem; margin-top: 4px; font-weight: 600;">{{ $message }}</div>
                @enderror
            </div>
            <div class="field" style="margin-bottom: 14px;">
                <x-captcha />
            </div>
            <div class="field" style="margin-bottom: 20px;">
                <label class="check" for="remember" style="font-size: 0.82rem; color: #475569; display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="remember" id="remember"> Remember session on this device
                </label>
            </div>
            <button type="submit" class="btn btn-block" style="width: 100%; padding: 12px; font-size: 0.94rem; font-weight: 700; background: #0f172a; color: #ffffff; border: none; border-radius: 8px; cursor: pointer;">Sign In to Property</button>
        </form>

        <div class="auth-links" style="margin-top: 24px; text-align: center; border-top: 1px solid #f1f5f9; padding-top: 18px;">
            <span style="font-size: 0.84rem; color: #64748b;">New hotelier or restaurateur?</span>
            <a href="{{ route('vendor.request') }}" style="font-size: 0.84rem; font-weight: 700; color: #0284c7; text-decoration: none; margin-left: 4px;">Register Your Business &rarr;</a>
        </div>

        <div class="auth-trust-row" style="display: flex; justify-content: center; gap: 14px; margin-top: 20px; font-size: 11.5px; color: #94a3b8; font-weight: 600;">
            <span><i class="las la-shield-alt" style="color: #16a34a;"></i> ISO 27001</span>
            <span><i class="las la-lock" style="color: #0284c7;"></i> DPDP Act 2023</span>
            <span><i class="las la-server" style="color: #f97316;"></i> Sovereign Cloud</span>
        </div>
    </div>
</div>
@endsection
