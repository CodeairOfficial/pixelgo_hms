@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Reset Password</h1>
        <p class="auth-sub">Enter your email address and we will send you a password reset link.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif
        @if(session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('reseller.password.email') }}">
            @csrf
            <div class="field">
                <label for="email">Email Address</label>
                <input id="email" type="email" class="input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                @error('email')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-block">Send Password Reset Link</button>
        </form>

        <p class="auth-alt"><a href="{{ route('reseller.login') }}">Back to Login</a></p>
    </div>
</div>
@endsection
