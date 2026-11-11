@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Join as a Reseller</h1>
        <p class="auth-sub">Refer vendors and earn recurring commissions as they grow.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('reseller.register') }}" method="POST" class="cmn-form">
            @csrf
            <div class="field">
                <label for="firstname">First Name</label>
                <input type="text" class="input @error('firstname') is-invalid @enderror" id="firstname" name="firstname" value="{{ old('firstname') }}" required>
                @error('firstname')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="lastname">Last Name</label>
                <input type="text" class="input @error('lastname') is-invalid @enderror" id="lastname" name="lastname" value="{{ old('lastname') }}" required>
                @error('lastname')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="username">Username</label>
                <input type="text" class="input @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" required>
                @error('username')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" class="input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="mobile">Mobile Number</label>
                <input type="text" class="input @error('mobile') is-invalid @enderror" id="mobile" name="mobile" value="{{ old('mobile') }}" required>
                @error('mobile')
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
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" class="input" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-block">Create Reseller Account</button>
        </form>

        <p class="auth-alt">Already have an account? <a href="{{ route('reseller.login') }}">Login Now</a></p>
    </div>
</div>
@endsection
