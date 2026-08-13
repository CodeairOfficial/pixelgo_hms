@extends('owner.layouts.master')
@section('content')
<div style="min-height: 100vh; width: 100%; max-width: 100%; display: flex; flex-wrap: wrap; background: #080c19; color: #ffffff; font-family: 'Onest', sans-serif; overflow-x: hidden;">
    
    <!-- LEFT SIDE: Hospitality Hero & Feature Badges -->
    <div style="flex: 1 1 50%; min-width: 320px; position: relative; display: flex; flex-direction: column; justify-content: space-between; padding: 3rem; background: url('https://pixelgo.live/assets/images/frontend/gallery/natural_hotel_exterior_1786213500976.png') center/cover no-repeat;">
        <!-- Dark Gradient Overlay -->
        <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(8,12,25,0.75) 0%, rgba(8,12,25,0.95) 100%);"></div>

        <!-- Top Header Logo -->
        <div style="position: relative; z-index: 2;">
            <a href="{{ route('home') }}" style="display: inline-block;">
                <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo HMS" style="height: 38px; width: auto; display: block;" />
            </a>
        </div>

        <!-- Hero Content & Badges -->
        <div style="position: relative; z-index: 2; margin-top: auto; margin-bottom: 2rem;">
            <span style="display: inline-block; background: rgba(76,111,255,0.25); color: #a5b8ff; padding: 0.4rem 1.2rem; border-radius: 50px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem; border: 1px solid rgba(76,111,255,0.4);">
                SECURITY PORTAL
            </span>
            <h1 style="font-size: clamp(2rem, 3.5vw, 3rem); font-weight: 700; line-height: 1.25; margin-bottom: 1rem; color: #ffffff;">
                Account Recovery &amp; <span style="color: #4C6FFF;">Password Reset</span>
            </h1>
            <p style="color: #cbd5e1; font-size: 1.05rem; max-width: 520px; line-height: 1.6; margin-bottom: 2rem;">
                Securely recover access to your hotel management system workspace and active staff credentials.
            </p>
        </div>

        <!-- Footer Copyright -->
        <div style="position: relative; z-index: 2; font-size: 0.85rem; color: #94a3b8;">
            &copy; {{ date('Y') }} PixelGo HMS. All rights reserved.
        </div>
    </div>

    <!-- RIGHT SIDE: Split Password Form -->
    <div style="flex: 1 1 50%; min-width: 320px; display: flex; align-items: center; justify-content: center; padding: 3rem 2rem; background: #080c19; position: relative;">
        <div style="width: 100%; max-width: 440px; background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 1.75rem; padding: 2.5rem; backdrop-filter: blur(20px); box-shadow: 0 25px 60px rgba(0,0,0,0.6);">
            
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 56px; height: 56px; background: rgba(76,111,255,0.2); border: 1px solid rgba(76,111,255,0.4); border-radius: 1.25rem; display: inline-flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #4C6FFF; margin-bottom: 1rem;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h2 style="font-size: 1.75rem; font-weight: 700; color: #ffffff; margin-bottom: 0.5rem;">Reset Password</h2>
                <p style="color: #cbd5e1; font-size: 0.95rem;">Enter your registered email to receive a recovery code.</p>
            </div>

            <form action="{{ route('owner.password.reset') }}" method="POST" class="cmn-form">
                @csrf
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #f1f5f9; margin-bottom: 0.5rem;">Registered Email</label>
                    <div style="position: relative;">
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="owner@hotel.com" style="width: 100%; background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 0.85rem; padding: 0.85rem 1rem 0.85rem 2.75rem; color: #ffffff; font-size: 0.95rem; font-family: inherit; outline: none;" />
                        <span style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8;"><i class="fa-solid fa-envelope"></i></span>
                    </div>
                </div>

                <button type="submit" style="width: 100%; background: #4C6FFF; color: #ffffff; border: none; padding: 0.9rem; border-radius: 50px; font-size: 1rem; font-weight: 700; font-family: inherit; cursor: pointer; box-shadow: 0 10px 25px rgba(76,111,255,0.4); transition: transform 0.2s ease;">
                    Send Reset Code &rarr;
                </button>
            </form>

            <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1);">
                <a href="{{ route('owner.login') }}" style="color: #6085ff; font-weight: 700; text-decoration: none;">&larr; Back to Vendor Sign In</a>
            </div>
        </div>
    </div>
</div>
@endsection
