@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Set New Password</h1>
        <p class="auth-sub">Create a strong new password for your admin account.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('admin.password.change') }}" method="POST" class="cmn-form">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="field">
                <label for="newAdminPassword">New Password</label>
                <input type="password" class="input @error('password') is-invalid @enderror" id="newAdminPassword" name="password" placeholder="Enter new password" required>
                @error('password')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="confirmAdminPassword">Confirm New Password</label>
                <input type="password" class="input" id="confirmAdminPassword" name="password_confirmation" placeholder="Re-type new password" required>
            </div>
            <button type="submit" class="btn btn-block">Update Password</button>
        </form>

        <p class="auth-alt"><a href="{{ route('admin.login') }}">Back to Admin Login</a></p>
    </div>
</div>
@endsection
