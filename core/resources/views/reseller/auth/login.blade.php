@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Reseller Portal</h1>
        <p class="auth-sub">Manage referrals, commissions, and payouts.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('reseller.login') }}" method="POST" class="cmn-form disableSubmission">
            @csrf
            <div class="field">
                <label for="username">Username</label>
                <input type="text" class="input @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" required>
                @error('username')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" class="input @error('password') is-invalid @enderror" id="password" name="password" required>
                @error('password')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label class="check" for="remember" style="margin-bottom:0;">
                    <input class="form-check-input" name="remember" type="checkbox" id="remember"> Keep me signed in
                </label>
            </div>
            <button type="submit" class="btn btn-block">Sign In</button>
        </form>

        <div class="auth-links">
            <a href="{{ route('reseller.register') }}">Join as Partner</a>
        </div>
    </div>
</div>
@endsection
