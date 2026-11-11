@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Reset Password</h1>
        <p class="auth-sub">Set a new password for your reseller account.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form method="POST" action="{{ route('reseller.password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="field">
                <label for="email">Email Address</label>
                <input id="email" type="email" class="input @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                @error('email')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="password">New Password</label>
                <input id="password" type="password" class="input @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                @error('password')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="password-confirm">Confirm Password</label>
                <input id="password-confirm" type="password" class="input" name="password_confirmation" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-block">Reset Password</button>
        </form>

        <p class="auth-alt"><a href="{{ route('reseller.login') }}">Back to Login</a></p>
    </div>
</div>
@endsection
