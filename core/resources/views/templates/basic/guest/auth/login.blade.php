@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Guest Login</h1>
        <p class="auth-sub">Sign in with your email and password to view your bookings.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form method="POST" action="{{ route('guest.login') }}" class="cmn-form">
            @csrf
            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" class="input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com" autocomplete="email" autofocus>
                @error('email')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" class="input @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Enter your password" autocomplete="current-password">
                @error('password')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label class="check" for="remember" style="margin-bottom:0;">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
                </label>
            </div>
            <button type="submit" class="btn btn-block">Sign In</button>
        </form>
    </div>
</div>
@endsection
