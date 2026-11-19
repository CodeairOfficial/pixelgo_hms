@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap" style="min-height: calc(100vh - 120px); display: flex; align-items: center; justify-content: center; padding: 60px 16px; background: #f8fafc;">
    <div class="auth-card" style="width: 100%; max-width: 520px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 36px 32px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);">
        
        <div style="text-align: center; margin-bottom: 24px;">
            <div class="astryx-pill mb-3" style="display: inline-flex; align-items: center; background: #fff7ed; border: 1px solid #ffedd5; border-radius: 999px; padding: 4px 12px; margin-bottom: 14px;">
                <span class="pill-badge" style="background:#ea580c;color:#fff;font-size:10px;font-weight:700;padding:2px 8px;border-radius:999px;">PARTNER NETWORK</span>
                <span class="pill-text" style="font-size:11.5px;font-weight:600;color:#9a3412;margin-left:6px;">Up to 30% Recurring SaaS Commission</span>
            </div>
            <h1 style="font-size: 1.65rem; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Join as a Certified Reseller</h1>
            <p class="auth-sub" style="font-size: 0.88rem; color: #64748b; margin: 0 0 12px;">Refer hotels, restaurants, bars, and resorts across India and earn recurring monthly payouts.</p>
            <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; font-size: 11.5px; color: #475569; font-weight: 600;">
                <span><i class="las la-check-circle" style="color:#16a34a;"></i> Instant Setup</span>
                <span><i class="las la-wallet" style="color:#0284c7;"></i> Monthly UPI / NEFT Payouts</span>
                <span><i class="las la-headset" style="color:#7c3aed;"></i> Dedicated Partner Desk</span>
            </div>
        </div>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}" style="padding: 10px 14px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 16px; font-weight: 600;">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('reseller.register') }}" method="POST" class="cmn-form">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div class="field">
                    <label for="firstname" style="font-size: 0.82rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 4px;">First Name</label>
                    <input type="text" class="input @error('firstname') is-invalid @enderror" id="firstname" name="firstname" value="{{ old('firstname') }}" required placeholder="e.g. Rahul" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                    @error('firstname')
                        <div class="field-err" style="color: #ef4444; font-size: 0.76rem; margin-top: 3px;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="field">
                    <label for="lastname" style="font-size: 0.82rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 4px;">Last Name</label>
                    <input type="text" class="input @error('lastname') is-invalid @enderror" id="lastname" name="lastname" value="{{ old('lastname') }}" required placeholder="e.g. Verma" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                    @error('lastname')
                        <div class="field-err" style="color: #ef4444; font-size: 0.76rem; margin-top: 3px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div class="field">
                    <label for="username" style="font-size: 0.82rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 4px;">Partner Handle (Username)</label>
                    <input type="text" class="input @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" required placeholder="rahul_hospitality" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                    @error('username')
                        <div class="field-err" style="color: #ef4444; font-size: 0.76rem; margin-top: 3px;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="field">
                    <label for="mobile" style="font-size: 0.82rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 4px;">Mobile / WhatsApp</label>
                    <input type="text" class="input @error('mobile') is-invalid @enderror" id="mobile" name="mobile" value="{{ old('mobile') }}" required placeholder="+91 98765 43210" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                    @error('mobile')
                        <div class="field-err" style="color: #ef4444; font-size: 0.76rem; margin-top: 3px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="field" style="margin-bottom: 14px;">
                <label for="email" style="font-size: 0.82rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 4px;">Email Address</label>
                <input type="email" class="input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="rahul@agency.com" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                @error('email')
                    <div class="field-err" style="color: #ef4444; font-size: 0.76rem; margin-top: 3px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px;">
                <div class="field">
                    <label for="password" style="font-size: 0.82rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 4px;">Password</label>
                    <input type="password" class="input @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Choose a password" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                    @error('password')
                        <div class="field-err" style="color: #ef4444; font-size: 0.76rem; margin-top: 3px;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="field">
                    <label for="password_confirmation" style="font-size: 0.82rem; font-weight: 700; color: #1e293b; display: block; margin-bottom: 4px;">Confirm Password</label>
                    <input type="password" class="input" id="password_confirmation" name="password_confirmation" required placeholder="Repeat password" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
            </div>

            <button type="submit" class="btn btn-block" style="width: 100%; padding: 12px; font-size: 0.94rem; font-weight: 700; background: #0f172a; color: #ffffff; border: none; border-radius: 8px; cursor: pointer;">Register Reseller Account &rarr;</button>
        </form>

        <p class="auth-alt" style="margin-top: 20px; text-align: center; font-size: 0.84rem; color: #64748b;">
            Already have a partner account? <a href="{{ route('reseller.login') }}" style="font-weight: 700; color: #0284c7; text-decoration: none;">Login Now</a>
        </p>
    </div>
</div>
@endsection
