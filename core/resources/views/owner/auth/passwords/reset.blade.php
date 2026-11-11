@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Recover Account</h1>
        <p class="auth-sub">Set a new password for your vendor account.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('owner.password.change') }}" class="login-form" method="POST">
            @csrf
            <input name="email" type="hidden" value="{{ $email }}">
            <input name="token" type="hidden" value="{{ $token }}">
            <div class="field">
                <label for="password">New Password</label>
                <input class="input @error('password') is-invalid @enderror" id="password" name="password" required type="password">
                @error('password')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Re-type New Password</label>
                <input class="input" id="password_confirmation" name="password_confirmation" required type="password">
            </div>
            <button class="btn btn-block" type="submit">Submit</button>
        </form>

        <p class="auth-alt"><a href="{{ route('owner.login') }}">Login Here</a></p>
    </div>
</div>
@endsection
