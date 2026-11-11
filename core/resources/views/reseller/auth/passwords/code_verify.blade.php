@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Verify Code</h1>
        <p class="auth-sub">Please check your email and enter the verification code sent to {{ $email ?? '' }}.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form method="POST" action="{{ route('reseller.password.verify.code') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? '' }}">
            <div class="field">
                <label for="code">Verification Code</label>
                <input id="code" type="text" class="input @error('code') is-invalid @enderror" name="code" value="{{ old('code') }}" required autocomplete="off" autofocus style="text-align:center;letter-spacing:.3em;font-size:1.25rem;" placeholder="123456">
                @error('code')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-block">Verify Code</button>
        </form>

        <div class="auth-links">
            <a href="{{ route('reseller.password.request') }}">Try to send again</a>
            <a href="{{ route('reseller.login') }}">Back to Login</a>
        </div>
    </div>
</div>
@endsection
