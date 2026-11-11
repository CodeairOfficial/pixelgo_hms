@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Reset Password</h1>
        <p class="auth-sub">Enter your registered email to receive a recovery code.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('owner.password.reset') }}" method="POST" class="cmn-form">
            @csrf
            <div class="field">
                <label for="email">Registered Email</label>
                <input type="email" class="input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="owner@hotel.com">
                @error('email')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-block">Send Reset Code</button>
        </form>

        <p class="auth-alt"><a href="{{ route('owner.login') }}">Back to Vendor Sign In</a></p>
    </div>
</div>
@endsection
