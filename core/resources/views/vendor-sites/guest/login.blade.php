@extends('vendor-sites.layout.app')

@section('content')
{{-- S9 login, Mistral v4: light bg #fbfbf8, ink #18181b, orange #ff8204. --}}
<section style="background:#fbfbf8; min-height:80vh; padding:48px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div style="background:#fff; border:1px solid #e7e5e4; border-radius:16px; padding:32px; box-shadow:0 8px 30px rgba(24,24,27,.06);">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-2" style="color:#18181b;">Welcome back</h3>
                        <p class="mb-0" style="color:#52525b; font-size:.95rem;">Sign in to your account to continue your booking.</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('guest_pending_selection'))
                        <div class="alert mb-4 text-center" style="background:#fff7ed; border:1px solid #ff8204; color:#7c2d12;">Log in to continue your booking — your room and dates are saved.</div>
                    @endif

                    <form method="POST" action="{{ route('vendor.guest.login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="login" class="form-label" style="color:#18181b; font-weight:600;">Email / Mobile</label>
                            <input type="text" class="form-control @error('login') is-invalid @enderror" id="login" name="login" value="{{ old('login') }}" required autofocus autocomplete="username" style="padding:12px 14px; border-radius:10px;">
                            @error('login')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label" style="color:#18181b; font-weight:600;">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password" style="padding:12px 14px; border-radius:10px;">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember" style="color:#52525b;">Remember Me</label>
                            </div>
                            <a href="{{ route('vendor.guest.password.request') }}" style="color:#ff8204; text-decoration:none; font-weight:600;">Forgot Password?</a>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-lg fw-bold border-0" style="background:#ff8204; color:#fff; border-radius:10px; padding:12px;">Login</button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0" style="color:#52525b;">
                            Don&rsquo;t have an account?
                            <a href="{{ route('vendor.guest.register') }}" style="color:#ff8204; text-decoration:none; font-weight:700;">Create Account</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
