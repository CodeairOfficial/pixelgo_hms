@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Super Admin Portal</h1>
        <p class="auth-sub">Access global platform control and management.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('admin.login') }}" method="POST" class="verify-gcaptcha cmn-form">
            @csrf
            <div class="field">
                <label for="username">Username</label>
                <input type="text" class="input @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="Enter admin username" required>
                @error('username')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <label for="adminPassword">Password</label>
                <div style="position:relative;">
                    <input type="password" class="input @error('password') is-invalid @enderror" id="adminPassword" name="password" placeholder="Enter password" required style="padding-right:64px;">
                    <button type="button" onclick="toggleAdminPassword()" id="togglePasswordBtn" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer;font-size:.85rem;font-weight:600;">Show</button>
                </div>
                @error('password')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field">
                <x-captcha />
            </div>
            <div class="field">
                <label class="check" style="margin-bottom:0;">
                    <input name="remember" type="checkbox" id="remember"> Keep me logged in
                </label>
            </div>
            <button type="submit" class="btn btn-block">Secure Admin Login</button>
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
function toggleAdminPassword() {
    var passInput = document.getElementById('adminPassword');
    var btn = document.getElementById('togglePasswordBtn');
    if (passInput.type === 'password') {
        passInput.type = 'text';
        btn.textContent = 'Hide';
    } else {
        passInput.type = 'password';
        btn.textContent = 'Show';
    }
}
</script>
@endpush
