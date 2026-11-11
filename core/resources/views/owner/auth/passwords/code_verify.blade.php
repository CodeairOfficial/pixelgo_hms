@extends('Template::layouts.frontend')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1>Verify Code</h1>
        <p class="auth-sub">Please check your email and enter the verification code you got in your email{{ isset($email) && $email ? ' (' . $email . ')' : '' }}.</p>

        @if(session('notify'))
            @foreach(session('notify') as $notification)
                <div class="alert alert-{{ $notification[0] === 'error' ? 'error' : ($notification[0] === 'success' ? 'success' : 'info') }}">{{ $notification[1] }}</div>
            @endforeach
        @endif

        <form action="{{ route('owner.password.verify.code') }}" method="POST" class="login-form w-100" id="ownerCodeForm">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? '' }}">
            <div class="field">
                <label for="code">Verification Code</label>
                <input type="text" class="input @error('code') is-invalid @enderror" id="code" name="code" maxlength="6" autocomplete="off" required style="text-align:center;letter-spacing:.3em;font-size:1.25rem;" placeholder="123456">
                @error('code')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-block" id="ownerCodeSubmit">Submit</button>
        </form>

        <div class="auth-links">
            <a href="{{ route('owner.password.reset') }}">Try to send again</a>
            <a href="{{ route('owner.login') }}">Back to Login</a>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
(function () {
    'use strict';
    var input = document.getElementById('code');
    var form = document.getElementById('ownerCodeForm');
    var submit = document.getElementById('ownerCodeSubmit');
    if (!input || !form) return;
    input.addEventListener('input', function () {
        if (input.value.length > 6) {
            input.value = input.value.substring(0, 6);
        }
        if (input.value.length >= 6) {
            submit.disabled = true;
            form.submit();
        }
    });
})();
</script>
@endpush
