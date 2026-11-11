@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Recover Admin Password</h1>
        <p class="auth-sub">Enter your registered admin email to receive a reset code.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('admin.password.reset') }}" method="POST" class="verify-gcaptcha cmn-form">
            @csrf
            <div class="field">
                <label for="email">Registered Admin Email</label>
                <input type="email" class="input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="admin@pixelgo.com" required>
                @error('email')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <x-captcha />
            </div>
            <button type="submit" class="btn btn-block">Send Reset Code</button>
        </form>

        <p class="auth-alt"><a href="{{ route('admin.login') }}">Back to Admin Login</a></p>
    </div>
</div>
@endsection
