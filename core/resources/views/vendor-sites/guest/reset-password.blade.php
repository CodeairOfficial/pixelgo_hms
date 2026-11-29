@extends('vendor-sites.layout.app')

@section('content')
{{-- S11 reset password, Mistral v4. --}}
<section style="background:#fbfbf8; min-height:80vh; padding:48px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div style="background:#fff; border:1px solid #e7e5e4; border-radius:16px; padding:32px; box-shadow:0 8px 30px rgba(24,24,27,.06);">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-2" style="color:#18181b;">Reset Password</h3>
                        <p class="mb-0" style="color:#52525b; font-size:.95rem;">Choose a new password for your account.</p>
                    </div>

                    <form method="POST" action="{{ route('vendor.guest.password.update', ['token' => $token]) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label" style="color:#18181b; font-weight:600;">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" style="padding:12px 14px; border-radius:10px;">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label" style="color:#18181b; font-weight:600;">New Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password" style="padding:12px 14px; border-radius:10px;">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-lg fw-bold border-0" style="background:#ff8204; color:#fff; border-radius:10px; padding:12px;">Reset Password</button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('vendor.guest.login') }}" style="color:#ff8204; text-decoration:none; font-weight:700;">&larr; Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
