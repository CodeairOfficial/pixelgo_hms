@extends('vendor-sites.layout.app')

@section('content')
<div class="premium-auth-layout" style="background: radial-gradient(circle at 20% 10%, rgba(201,168,76,0.14), transparent 55%), radial-gradient(circle at 85% 25%, rgba(122,96,48,0.16), transparent 60%), linear-gradient(180deg, #080A0E 0%, #0F1118 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; padding: 40px 0;">
    @include('partials.auth_mesh')
    <div class="position-absolute floating-orb" style="top: -10%; left: -10%; width: 52vh; height: 52vh; background: radial-gradient(circle, rgba(201,168,76,0.18), transparent); border-radius: 50%; filter: blur(90px); z-index: 0;"></div>
    <div class="position-absolute floating-orb-2" style="bottom: -10%; right: -10%; width: 52vh; height: 52vh; background: radial-gradient(circle, rgba(122,96,48,0.20), transparent); border-radius: 50%; filter: blur(90px); z-index: 0;"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div style="background: rgba(17, 21, 32, 0.78); backdrop-filter: blur(22px); border: 1px solid rgba(201,168,76,0.14); border-radius: 24px; padding: 40px; box-shadow: 0 32px 80px rgba(0,0,0,0.6);">
                    <div class="text-center mb-4">
                        <div class="mb-3" style="font-size:2.2rem; line-height:1;">🧾</div>
                        <h3 class="fw-bold mb-2 text-white" style="letter-spacing:-0.5px;">Create account</h3>
                        <p class="mb-0" style="color: rgba(237,232,223,0.7); font-size: 0.95rem;">Register to access your vendor site dashboard.</p>
                    </div>

                    <form method="POST" action="{{ route('vendor.guest.register.post') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="firstname" class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">First Name</label>
                                <input type="text" class="form-control @error('firstname') is-invalid @enderror" id="firstname" name="firstname" value="{{ old('firstname') }}" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px;">
                                @error('firstname')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="lastname" class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">Last Name</label>
                                <input type="text" class="form-control @error('lastname') is-invalid @enderror" id="lastname" name="lastname" value="{{ old('lastname') }}" style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px;">
                                @error('lastname')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px;">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">Phone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px;">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px;">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px;">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-lg fw-bold border-0" style="background: linear-gradient(135deg, #C9A84C, #9A6C1A); color:#0A0800; border-radius: 12px; padding: 14px; box-shadow: 0 10px 28px rgba(201,168,76,0.28);">
                                Register
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0" style="color: rgba(237,232,223,0.7); font-size: 0.95rem;">
                            Already have an account?
                            <a href="{{ route('vendor.guest.login') }}" style="color:#C9A84C; text-decoration:none; font-weight:700;">Login</a>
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
