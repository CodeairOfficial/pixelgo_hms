@extends('guest.layout.master')
@section('title','Guest Login')
@section('content')
<div class="premium-auth-layout" style="background: linear-gradient(135deg, #020617 0%, #172554 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
    <!-- Live Animated Mesh -->
    @include('partials.auth_mesh')
    
    <!-- Glowing Orbs -->
    <div class="position-absolute" style="top: -10%; right: -10%; width: 50vh; height: 50vh; background: radial-gradient(circle, rgba(14,165,233,0.15), transparent); border-radius: 50%; filter: blur(80px); z-index: 0;"></div>
    <div class="position-absolute" style="bottom: -10%; left: -10%; width: 50vh; height: 50vh; background: radial-gradient(circle, rgba(34,197,94,0.15), transparent); border-radius: 50%; filter: blur(80px); z-index: 0;"></div>

    <div class="container position-relative z-index-2">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">
                <!-- Glass Card -->
                <div style="background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 24px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.5);">
                    
                    <div class="text-center mb-4">
                        <i class="las la-door-open mb-3" style="font-size: 3rem; color: #0ea5e9;"></i>
                        <h3 class="fw-bold mb-2 text-white" style="letter-spacing: -0.5px;">@lang('Guest Access')</h3>
                        <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.95rem;">@lang('Enter your booking number to view details.')</p>
                    </div>

                    <form method="POST" action="{{ route('guest.login') }}" class="cmn-form">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label" style="color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">@lang('Booking Number')</label>
                            <input type="text" class="form-control" name="booking_number" value="{{ old('booking_number') }}" required placeholder="e.g. BKG-12345" style="background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; padding: 14px 20px; border-radius: 12px; transition: all 0.3s ease;">
                            @error('booking_number')
                                <div class="mt-2 text-danger" style="font-size: 0.8rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="w-100 border-0 text-white fw-bold" style="background: linear-gradient(135deg, #0ea5e9, #22c55e); padding: 14px; border-radius: 12px; font-size: 1.05rem; transition: transform 0.3s ease; box-shadow: 0 10px 20px rgba(14,165,233,0.2);">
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
        box-shadow: 0 0 0 3px rgba(14,165,233,0.3) !important;
        border-color: #0ea5e9 !important;
    }
    button[type="submit"]:hover {
        transform: translateY(-2px);
    }
</style>
@endpush
