@extends('vendor-sites.layout.app')

@section('content')
{{-- S10 register, Mistral v4: single Full Name field, no password confirmation. --}}
<section style="background:#fbfbf8; min-height:80vh; padding:48px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div style="background:#fff; border:1px solid #e7e5e4; border-radius:16px; padding:32px; box-shadow:0 8px 30px rgba(24,24,27,.06);">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-2" style="color:#18181b;">Create account</h3>
                        <p class="mb-0" style="color:#52525b; font-size:.95rem;">Register to book rooms, tables and halls.</p>
                    </div>

                    @if(session('guest_pending_selection'))
                        <div class="alert mb-4 text-center" style="background:#fff7ed; border:1px solid #ff8204; color:#7c2d12;">Create your account to continue your booking — your room and dates are saved.</div>
                    @endif

                    <form method="POST" action="{{ route('vendor.guest.register.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label" style="color:#18181b; font-weight:600;">Full Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autocomplete="name" style="padding:12px 14px; border-radius:10px;">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label" style="color:#18181b; font-weight:600;">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" style="padding:12px 14px; border-radius:10px;">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label" style="color:#18181b; font-weight:600;">Phone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" style="padding:12px 14px; border-radius:10px;">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label" style="color:#18181b; font-weight:600;">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password" style="padding:12px 14px; border-radius:10px;">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-lg fw-bold border-0" style="background:#ff8204; color:#fff; border-radius:10px; padding:12px;">Register</button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0" style="color:#52525b;">
                            Already have an account?
                            <a href="{{ route('vendor.guest.login') }}" style="color:#ff8204; text-decoration:none; font-weight:700;">Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
