@extends('owner.layouts.master')
@section('content')
<div style="min-height: 100vh; width: 100vw; display: flex; flex-wrap: wrap; background: #080c19; color: #ffffff; font-family: 'Onest', sans-serif; overflow-x: hidden;">
    
    <!-- LEFT SIDE: Full-Width Hospitality Hero & Feature Badges -->
    <div style="flex: 1 1 50%; min-width: 320px; position: relative; display: flex; flex-direction: column; justify-content: space-between; padding: 3rem; background: url('https://pixelgo.live/assets/images/frontend/gallery/natural_hotel_exterior_1786213500976.png') center/cover no-repeat;">
        <!-- Dark Gradient Overlay -->
        <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(8,12,25,0.7) 0%, rgba(8,12,25,0.92) 100%);"></div>

        <!-- Top Header Logo -->
        <div style="position: relative; z-index: 2;">
            <a href="{{ route('home') }}" style="display: inline-block;">
                <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo HMS" style="height: 38px; width: auto; display: block;" />
            </a>
        </div>

        <!-- Hero Content & Floating Badges -->
        <div style="position: relative; z-index: 2; margin-top: auto; margin-bottom: 2rem;">
            <span style="display: inline-block; background: rgba(76,111,255,0.25); color: #809cff; padding: 0.4rem 1.2rem; border-radius: 50px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem; border: 1px solid rgba(76,111,255,0.4);">
                ACCOUNT RECOVERY PORTAL
            </span>
            <h1 style="font-size: clamp(2rem, 3.5vw, 3rem); font-weight: 700; line-height: 1.25; margin-bottom: 1rem; color: #ffffff;">
                Recover Your Vendor <span style="color: #4C6FFF;">Account Credentials</span>
            </h1>
            <p style="color: #94a3b8; font-size: 1.05rem; max-width: 520px; line-height: 1.6; margin-bottom: 2rem;">
                Enter your registered owner email address to receive an instant password recovery link.
            </p>

            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                <span style="background: rgba(255,255,255,0.08); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.15); padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; color: #e2e8f0; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <span>🔒</span> Encrypted Password Reset
                </span>
                <span style="background: rgba(255,255,255,0.08); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.15); padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; color: #e2e8f0; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <span>✉️</span> Instant Email Delivery
                </span>
            </div>
        </div>

        <div style="position: relative; z-index: 2; font-size: 0.85rem; color: #64748b;">
            &copy; {{ date('Y') }} PixelGo HMS. All rights reserved.
        </div>
    </div>

    <!-- RIGHT SIDE: Password Recovery Form -->
    <div style="flex: 1 1 50%; min-width: 320px; display: flex; align-items: center; justify-content: center; padding: 3rem 2rem; background: #080c19; position: relative;">
        <div style="width: 100%; max-width: 440px; background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 1.75rem; padding: 2.5rem; backdrop-filter: blur(20px); box-shadow: 0 25px 60px rgba(0,0,0,0.5);">
            
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 54px; height: 54px; background: rgba(76,111,255,0.15); border: 1px solid rgba(76,111,255,0.3); border-radius: 1rem; display: inline-flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #4C6FFF; margin-bottom: 1rem;">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h2 style="font-size: 1.75rem; font-weight: 700; color: #ffffff; margin-bottom: 0.5rem;">Forgot Password?</h2>
                <p style="color: #94a3b8; font-size: 0.95rem;">We'll send password reset instructions to your inbox.</p>
            </div>

            <form action="{{ route('owner.password.reset') }}" method="POST" class="verify-gcaptcha cmn-form">
                @csrf
                
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #cbd5e1; margin-bottom: 0.5rem;">Registered Email Address</label>
                    <div style="position: relative;">
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="owner@hotel.com" style="width: 100%; background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 0.85rem; padding: 0.85rem 1rem 0.85rem 2.75rem; color: #ffffff; font-size: 0.95rem; font-family: inherit;" />
                        <span style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #64748b;"><i class="fa-solid fa-envelope"></i></span>
                    </div>
                </div>
                
                <div style="margin-bottom: 1.25rem;">
                    <x-captcha />
                </div>

                <button type="submit" style="width: 100%; background: #4C6FFF; color: #ffffff; border: none; padding: 0.9rem; border-radius: 50px; font-size: 1rem; font-weight: 700; font-family: inherit; cursor: pointer; box-shadow: 0 10px 25px rgba(76,111,255,0.4); transition: transform 0.2s ease;">
                    Send Reset Link &rarr;
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.08);">
                <p style="color: #94a3b8; font-size: 0.9rem; margin: 0;">
                    Remember your password? 
                    <a href="{{ route('owner.login') }}" style="color: #4C6FFF; font-weight: 700; text-decoration: none;">Sign In Here &rarr;</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
