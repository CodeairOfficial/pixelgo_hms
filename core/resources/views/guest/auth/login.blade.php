@extends('guest.layout.master')
@section('title','Guest Login')
@section('content')
<div class="premium-auth-layout" style="background: radial-gradient(circle at 20% 10%, rgba(201,168,76,0.14), transparent 55%), radial-gradient(circle at 85% 25%, rgba(122,96,48,0.16), transparent 60%), linear-gradient(180deg, #080A0E 0%, #0F1118 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
    <!-- Live Animated Mesh -->
    @include('partials.auth_mesh')
    
    <!-- Glowing Orbs -->
    <div class="position-absolute floating-orb" style="top: -10%; right: -10%; width: 52vh; height: 52vh; background: radial-gradient(circle, rgba(201,168,76,0.18), transparent); border-radius: 50%; filter: blur(90px); z-index: 0;"></div>
    <div class="position-absolute floating-orb-2" style="bottom: -10%; left: -10%; width: 52vh; height: 52vh; background: radial-gradient(circle, rgba(122,96,48,0.20), transparent); border-radius: 50%; filter: blur(90px); z-index: 0;"></div>

    <div class="container position-relative z-index-2">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">
                <!-- Glass Card -->
                <div style="background: rgba(17, 21, 32, 0.78); backdrop-filter: blur(22px); border: 1px solid rgba(201,168,76,0.14); border-radius: 24px; padding: 40px; box-shadow: 0 32px 80px rgba(0,0,0,0.6);">
                    
                    <div class="text-center mb-4">
                        <div class="mb-3" style="font-size:2.2rem; line-height:1;">🔑</div>
                        <h3 class="fw-bold mb-2 text-white" style="letter-spacing: -0.5px;">@lang('Guest Access')</h3>
                        <p class="mb-0" style="color: rgba(237,232,223,0.7); font-size: 0.95rem;">@lang('Enter your booking number to view details.')</p>
                    </div>

                    <form method="POST" action="{{ route('guest.login') }}" class="cmn-form">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label" style="color: rgba(237,232,223,0.72); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em;">@lang('Booking Number')</label>
                            <input type="text" class="form-control" name="booking_number" value="{{ old('booking_number') }}" required placeholder="e.g. BKG-12345" style="background: rgba(22,27,36,0.65) !important; border: 1px solid rgba(201,168,76,0.14) !important; color: rgba(237,232,223,0.92) !important; padding: 14px 16px; border-radius: 14px; transition: all 0.3s ease;">
                            @error('booking_number')
                                <div class="mt-2 text-danger" style="font-size: 0.8rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="w-100 border-0 fw-bold" style="background: linear-gradient(135deg, #C9A84C, #9A6C1A); color:#0A0800; padding: 14px; border-radius: 12px; font-size: 1.05rem; transition: transform 0.3s ease; box-shadow: 0 10px 28px rgba(201,168,76,0.28);">
                            @lang('View Booking')
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(201,168,76,0.18) !important;
        border-color: rgba(201,168,76,0.55) !important;
    }
    button[type="submit"]:hover {
        transform: translateY(-2px);
    }
    .floating-orb { animation: floaty 10s ease-in-out infinite; }
    .floating-orb-2 { animation: floaty2 12s ease-in-out infinite; }
    @keyframes floaty { 0%,100% { transform: translate(0,0); } 50% { transform: translate(18px, 10px); } }
    @keyframes floaty2 { 0%,100% { transform: translate(0,0); } 50% { transform: translate(-16px, -12px); } }
</style>
@endpush
