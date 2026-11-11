@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Vendor Sign In</h1>
        <p class="auth-sub">Access your hotel PMS, POS, and property dashboard.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('owner.login') }}" method="POST" class="verify-gcaptcha cmn-form">
            @csrf
            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" class="input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="owner@hotel.com">
                @error('email')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" class="input @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Enter your password">
                @error('password')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <x-captcha />
            </div>
            <div class="field">
                <label class="check" for="remember" style="margin-bottom:0;">
                    <input type="checkbox" name="remember" id="remember"> Remember session on this device
                </label>
            </div>
            <button type="submit" class="btn btn-block">Sign In to Portal</button>
        </form>

        <div class="auth-links">
            <a href="{{ route('vendor.request') }}">Register Your Business</a>
        </div>
    </div>
</div>
@endsection
