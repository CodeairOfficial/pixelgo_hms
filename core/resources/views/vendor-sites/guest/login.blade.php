@extends('vendor-sites.layout.app')

@section('content')
<div class="premium-auth-layout" style="background: radial-gradient(circle at 20% 10%, rgba(201,168,76,0.14), transparent 55%), radial-gradient(circle at 85% 25%, rgba(122,96,48,0.16), transparent 60%), linear-gradient(180deg, #080A0E 0%, #0F1118 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; padding: 40px 0;">
    @include('partials.auth_mesh')
    <div class="position-absolute floating-orb" style="top: -10%; left: -10%; width: 52vh; height: 52vh; background: radial-gradient(circle, rgba(201,168,76,0.18), transparent); border-radius: 50%; filter: blur(90px); z-index: 0;"></div>
    <div class="position-absolute floating-orb-2" style="bottom: -10%; right: -10%; width: 52vh; height: 52vh; background: radial-gradient(circle, rgba(122,96,48,0.20), transparent); border-radius: 50%; filter: blur(90px); z-index: 0;"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div style="background: rgba(17, 21, 32, 0.78); backdrop-filter: blur(22px); border: 1px solid rgba(201,168,76,0.14); border-radius: 24px; padding: 40px; box-shadow: 0 32px 80px rgba(0,0,0,0.6);">
                    <div class="text-center mb-4">
                        <div class="mb-3" style="font-size:2.2rem; line-height:1;">👤</div>
                        <h3 class="fw-bold mb-2 text-white" style="letter-spacing:-0.5px;">Welcome back</h3>
                        <p class="mb-0" style="color: rgba(237,232,223,0.7); font-size: 0.95rem;">Sign in to your vendor site account.</p>
                    </div>

                    @if(session('guest_pending_selection'))
                        <div class="mb-4 text-center" style="color:#C9A84C; font-size: 0.95rem;">Log in to continue your booking, your room and dates are saved.</div>
                    @endif

                    <form method="POST" action="{{ route('vendor.guest.login.post') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px;">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px;">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-lg fw-bold border-0" style="background: linear-gradient(135deg, #C9A84C, #9A6C1A); color:#0A0800; border-radius: 12px; padding: 14px; box-shadow: 0 10px 28px rgba(201,168,76,0.28);">
                                Login
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0" style="color: rgba(237,232,223,0.7); font-size: 0.95rem;">
                            Don't have an account?
                            <a href="{{ route('vendor.guest.register') }}" style="color:#C9A84C; text-decoration:none; font-weight:700;">Register</a>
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
    .floating-orb { animation: floaty 10s ease-in-out infinite; }
    .floating-orb-2 { animation: floaty2 12s ease-in-out infinite; }
    @keyframes floaty { 0%,100% { transform: translate(0,0); } 50% { transform: translate(18px, 10px); } }
    @keyframes floaty2 { 0%,100% { transform: translate(0,0); } 50% { transform: translate(-16px, -12px); } }
</style>
@endpush
