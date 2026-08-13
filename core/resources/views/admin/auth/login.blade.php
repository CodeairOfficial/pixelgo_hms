@extends('admin.layouts.master')
@section('content')
<div class="admin-auth-page" style="background: radial-gradient(circle at 50% 20%, rgba(76, 111, 255, 0.18), transparent 70%), #080c19 !important; min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; padding: 2rem 1rem; font-family: 'Onest', sans-serif;">
    <!-- Background Ambient Glows -->
    <div style="position: absolute; top: -10%; right: -10%; width: 50vw; height: 50vw; max-width: 500px; max-height: 500px; background: radial-gradient(circle, rgba(76, 111, 255, 0.15), transparent 70%); border-radius: 50%; pointer-events: none; filter: blur(60px);"></div>
    <div style="position: absolute; bottom: -10%; left: -10%; width: 50vw; height: 50vw; max-width: 500px; max-height: 500px; background: radial-gradient(circle, rgba(76, 111, 255, 0.1), transparent 70%); border-radius: 50%; pointer-events: none; filter: blur(60px);"></div>

    <div class="container" style="max-width: 440px; position: relative; z-index: 2;">
        <!-- Brand Logo Header -->
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" style="display: inline-block; margin-bottom: 1rem;">
                <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo HMS" style="height: 44px; width: auto; display: block;">
            </a>
            <h2 style="color: #ffffff; font-weight: 700; font-size: 1.65rem; margin-bottom: 0.35rem; letter-spacing: -0.02em;">Super Admin Portal</h2>
            <p style="color: rgba(255, 255, 255, 0.65); font-size: 0.92rem; margin: 0;">Access global platform control &amp; management</p>
        </div>

        <!-- Glassmorphism Card -->
        <div style="background: rgba(255, 255, 255, 0.04) !important; backdrop-filter: blur(20px) !important; -webkit-backdrop-filter: blur(20px) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 1.5rem !important; padding: 2.25rem 2rem !important; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6) !important;">
            
            <form action="{{ route('admin.login') }}" method="POST" class="verify-gcaptcha cmn-form">
                @csrf
                
                <!-- Username Field -->
                <div class="mb-3.5" style="margin-bottom: 1.25rem;">
                    <label class="form-label" style="color: rgba(255, 255, 255, 0.85); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 0.5rem;">Username</label>
                    <div style="position: relative;">
                        <input type="text" class="form-control" name="username" value="{{ old('username') }}" placeholder="Enter admin username" required style="background: rgba(0, 0, 0, 0.35) !important; border: 1px solid rgba(255, 255, 255, 0.14) !important; color: #ffffff !important; padding: 12px 16px 12px 42px; border-radius: 12px; font-size: 0.95rem; width: 100%; transition: border-color 0.2s ease, box-shadow 0.2s ease;">
                        <i class="fa-solid fa-user-shield" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #4C6FFF; font-size: 1rem; pointer-events: none;"></i>
                    </div>
                </div>
                
                <!-- Password Field -->
                <div class="mb-3.5" style="margin-bottom: 1.25rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <label class="form-label" style="color: rgba(255, 255, 255, 0.85); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Password</label>
                        <a href="{{ route('admin.password.reset') }}" style="color: #4C6FFF; font-size: 0.83rem; text-decoration: none; font-weight: 500; transition: color 0.2s ease;">Forgot Password?</a>
                    </div>
                    <div style="position: relative;">
                        <input type="password" class="form-control" name="password" id="adminPassword" placeholder="Enter password" required style="background: rgba(0, 0, 0, 0.35) !important; border: 1px solid rgba(255, 255, 255, 0.14) !important; color: #ffffff !important; padding: 12px 42px 12px 42px; border-radius: 12px; font-size: 0.95rem; width: 100%; transition: border-color 0.2s ease, box-shadow 0.2s ease;">
                        <i class="fa-solid fa-lock" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #4C6FFF; font-size: 1rem; pointer-events: none;"></i>
                        <button type="button" onclick="toggleAdminPassword()" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: rgba(255,255,255,0.5); cursor: pointer; padding: 4px;">
                            <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Captcha Component -->
                <div class="mb-3.5" style="margin-bottom: 1.25rem;">
                    <x-captcha />
                </div>

                <!-- Remember Me Checkbox -->
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; color: rgba(255, 255, 255, 0.75); font-size: 0.88rem; cursor: pointer; margin: 0;">
                        <input name="remember" type="checkbox" id="remember" style="accent-color: #4C6FFF; width: 16px; height: 16px; border-radius: 4px; cursor: pointer;">
                        <span>Keep me logged in</span>
                    </label>
                </div>

                <!-- Submit CTA Button -->
                <button type="submit" class="admin-submit-btn" style="width: 100%; background: linear-gradient(135deg, #4C6FFF 0%, #3b5bdb 100%) !important; color: #ffffff !important; font-weight: 700; padding: 14px; border-radius: 12px; border: none; font-size: 1rem; cursor: pointer; box-shadow: 0 8px 25px rgba(76, 111, 255, 0.4); transition: transform 0.2s ease, box-shadow 0.2s ease; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                    <span style="color: #ffffff !important;">Secure Admin Login</span>
                    <i class="fa-solid fa-arrow-right" style="color: #ffffff !important;"></i>
                </button>
            </form>

            <div class="text-center mt-4" style="border-top: 1px solid rgba(255, 255, 255, 0.08); padding-top: 1.25rem; margin-top: 1.25rem;">
                <a href="{{ route('home') }}" style="color: rgba(255, 255, 255, 0.65); text-decoration: none; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.4rem; transition: color 0.2s ease;">
                    <i class="fa-solid fa-house" style="color: #4C6FFF;"></i>
                    <span>Back to PixelGo Home</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
function toggleAdminPassword() {
    const passInput = document.getElementById('adminPassword');
    const icon = document.getElementById('togglePasswordIcon');
    if (passInput.type === 'password') {
        passInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endpush

@push('style')
<style>
    .form-control:focus {
        border-color: #4C6FFF !important;
        box-shadow: 0 0 0 3px rgba(76, 111, 255, 0.3) !important;
        outline: none !important;
    }
    .admin-auth-page button[type="submit"],
    .admin-auth-page .admin-submit-btn,
    .admin-auth-page .admin-submit-btn span,
    .admin-auth-page .admin-submit-btn i {
        color: #ffffff !important;
    }
    .admin-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(76, 111, 255, 0.5) !important;
    }
</style>
@endpush
