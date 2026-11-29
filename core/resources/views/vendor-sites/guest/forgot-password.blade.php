@extends('vendor-sites.layout.app')

@section('content')
{{-- S11 forgot password, Mistral v4. --}}
<section style="background:#fbfbf8; min-height:80vh; padding:48px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div style="background:#fff; border:1px solid #e7e5e4; border-radius:16px; padding:32px; box-shadow:0 8px 30px rgba(24,24,27,.06);">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-2" style="color:#18181b;">Forgot Password</h3>
                        <p class="mb-0" style="color:#52525b; font-size:.95rem;">Enter your registered email and we will send you a reset link.</p>
                    </div>

                    @if(session('status') === 'sent')
                        <div class="alert text-center" style="background:#f0fdf4; border:1px solid #16a34a; color:#14532d;">
                            <strong>Reset link sent.</strong><br>
                            If an account exists for that email, a password reset link is on its way. Please check your inbox (and spam folder).
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('vendor.guest.login') }}" style="color:#ff8204; text-decoration:none; font-weight:700;">&larr; Back to Login</a>
                        </div>
                    @else
                        <form method="POST" action="{{ route('vendor.guest.password.email') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label" style="color:#18181b; font-weight:600;">Registered Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" style="padding:12px 14px; border-radius:10px;">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-lg fw-bold border-0" style="background:#ff8204; color:#fff; border-radius:10px; padding:12px;">Send Reset Link</button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <a href="{{ route('vendor.guest.login') }}" style="color:#ff8204; text-decoration:none; font-weight:700;">&larr; Back to Login</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
