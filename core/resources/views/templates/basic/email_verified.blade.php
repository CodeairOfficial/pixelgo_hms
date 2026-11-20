@extends($activeTemplate . 'layouts.frontend')
@section('content')
<section class="ptb-80" style="min-height: 70vh; display: flex; align-items: center; background: #faf9f6;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm p-4 p-md-5 text-center" style="border-radius: 16px; background: #ffffff;">
                    @if($status == 'success' || $status == 'already_verified')
                        <div class="mb-4 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; border-radius: 50%; background: rgba(34, 197, 94, 0.12); color: #16a34a; margin: 0 auto;">
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <h2 class="fw-bold mb-2" style="color: #1e293b; font-size: 26px;">
                            {{ $status == 'success' ? 'Email Verified Successfully!' : 'Email Already Verified' }}
                        </h2>
                        <p class="text-muted mb-4" style="font-size: 15px; line-height: 1.6;">
                            {{ $message }}
                        </p>
                        @if(isset($user))
                            <div class="p-3 mb-4 text-start" style="background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                                <div class="small text-muted mb-1">Account Details:</div>
                                <div class="fw-semibold text-dark">{{ $user->fullname ?? ($user->firstname . ' ' . $user->lastname) }}</div>
                                <div class="small text-secondary">{{ $user->email }}</div>
                            </div>
                        @endif
                        <div class="d-grid gap-2">
                            <a href="{{ route('home') }}" class="btn btn-primary btn-lg" style="border-radius: 10px; font-weight: 600; font-size: 16px;">
                                Continue to PixelGo
                            </a>
                            <p class="small text-muted mt-2 mb-0">
                                Using the PixelGo Guest Mobile App? You can now return to the app to continue your stay.
                            </p>
                        </div>
                    @else
                        <div class="mb-4 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; border-radius: 50%; background: rgba(239, 68, 68, 0.12); color: #dc2626; margin: 0 auto;">
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                        </div>
                        <h2 class="fw-bold mb-2" style="color: #1e293b; font-size: 26px;">
                            Verification Link Invalid
                        </h2>
                        <p class="text-muted mb-4" style="font-size: 15px; line-height: 1.6;">
                            {{ $message }}
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('home') }}" class="btn btn-secondary btn-lg" style="border-radius: 10px; font-weight: 600; font-size: 16px;">
                                Back to Homepage
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
