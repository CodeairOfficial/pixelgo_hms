@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Verify Security Code</h1>
        <p class="auth-sub">Enter the 6-digit code sent to your admin email{{ isset($email) && $email ? ' (' . $email . ')' : '' }}.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('admin.password.verify.code') }}" method="POST" class="verify-gcaptcha cmn-form">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? '' }}">
            <div class="field">
                <label for="code">Verification Code</label>
                <input type="text" class="input @error('code') is-invalid @enderror" id="code" name="code" placeholder="123456" maxlength="6" autocomplete="off" required style="text-align:center;letter-spacing:.3em;font-size:1.25rem;">
                @error('code')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-block">Verify Code</button>
        </form>

        <div class="auth-links">
            <a href="{{ route('admin.password.reset') }}">Resend Code</a>
            <a href="{{ route('admin.login') }}">Back to Login</a>
        </div>
    </div>
</div>
@endsection
