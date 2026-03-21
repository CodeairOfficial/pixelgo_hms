@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('owner.dashboard') }}">@lang('Dashboard')</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('owner.kyc.index') }}">@lang('KYC Management')</a>
                        </li>
                        <li class="breadcrumb-item active">{{ $guest->name }}</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2 align-items-center">
                @if($guest->kyc_status == 'Complete')
                    <span class="badge badge--success px-3 py-2">
                        <i class="las la-check-circle"></i> @lang('KYC Complete')
                    </span>
                @else
                    <span class="badge badge--warning px-3 py-2">
                        <i class="las la-exclamation-triangle"></i> @lang('KYC Incomplete')
                    </span>
                @endif
                <a href="{{ route('owner.kyc.index') }}" class="btn btn--primary">
                    <i class="las la-arrow-left"></i> @lang('Back to KYC List')
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex align-items-center">
                    <div class="avatar-wrapper me-3">
                        <div class="avatar avatar-lg bg-primary text-white">
                            <i class="las la-user"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="mb-1">{{ $guest->name }}</h5>
                        <p class="text-muted mb-0">
                            <i class="las la-envelope me-1"></i>{{ $guest->email }}
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row gy-4">
                    <!-- Personal Information -->
                    <div class="col-lg-6">
                        <div class="info-section">
                            <div class="section-header">
                                <h6 class="section-title">
                                    <i class="las la-user text-primary"></i> @lang('Personal Information')
                                </h6>
                            </div>
                            <div class="section-content">
                                <div class="info-item">
                                    <label class="info-label">@lang('Full Name')</label>
                                    <div class="info-value">{{ $guest->name }}</div>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">@lang('Email Address')</label>
                                    <div class="info-value">
                                        <i class="las la-envelope text-muted me-2"></i>{{ $guest->email }}
                                    </div>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">@lang('Phone Number')</label>
                                    <div class="info-value">
                                        <i class="las la-phone text-muted me-2"></i>{{ $guest->mobile }}
                                    </div>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">@lang('Address')</label>
                                    <div class="info-value">
                                        <i class="las la-map-marker text-muted me-2"></i>{{ $guest->address ?: 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- ID Proof Information -->
                    <div class="col-lg-6">
                        <div class="info-section">
                            <div class="section-header">
                                <h6 class="section-title">
                                    <i class="las la-id-card text-info"></i> @lang('ID Proof Information')
                                </h6>
                            </div>
                            <div class="section-content">
                                @if($guest->id_proof_type)
                                    <div class="info-item">
                                        <label class="info-label">@lang('ID Proof Type')</label>
                                        <div class="info-value">
                                            <span class="badge badge--primary">{{ $guest->id_proof_type_display }}</span>
                                        </div>
                                    </div>
                                    @if($guest->id_proof_number)
                                        <div class="info-item">
                                            <label class="info-label">@lang('ID Proof Number')</label>
                                            <div class="info-value">
                                                <code class="bg-light px-2 py-1 rounded">{{ $guest->id_proof_number }}</code>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="info-item">
                                        <label class="info-label">@lang('Submission Date')</label>
                                        <div class="info-value">
                                            <i class="las la-calendar text-muted me-2"></i>{{ $guest->created_at->format('d M, Y h:i A') }}
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="las la-exclamation-triangle la-3x text-warning"></i>
                                        <h6 class="text-muted mt-2">@lang('No ID Proof Information')</h6>
                                        <p class="text-muted small">@lang('Guest has not provided ID proof details')</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- ID Proof Images -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="info-section">
                            <div class="section-header">
                                <h6 class="section-title">
                                    <i class="las la-images text-success"></i> @lang('ID Proof Documents')
                                </h6>
                            </div>
                            <div class="section-content">
                                <div class="row gy-4">
                                    <!-- Front Image -->
                                    <div class="col-lg-6">
                                        <div class="id-proof-frame">
                                            <div class="id-proof-header">
                                                <h6 class="mb-0">
                                                    <i class="las la-id-card text-primary"></i> @lang('Front Side')
                                                </h6>
                                                @if($guest->id_proof_front_image)
                                                    <a href="{{ route('owner.kyc.download', [$guest->id, 'front']) }}" 
                                                       class="btn btn-sm btn--primary">
                                                        <i class="las la-download"></i> @lang('Download')
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="id-proof-image">
                                                @if($guest->id_proof_front_image)
                                                    <img src="{{ $guest->id_proof_front_image_url }}" 
                                                         alt="ID Proof Front" 
                                                         class="img-fluid rounded shadow-sm"
                                                         data-bs-toggle="modal" 
                                                         data-bs-target="#frontImageModal"
                                                         style="cursor: pointer;">
                                                    <div class="image-overlay">
                                                        <i class="las la-search-plus"></i>
                                                        <span>@lang('Click to enlarge')</span>
                                                    </div>
                                                @else
                                                    <div class="image-placeholder">
                                                        <i class="las la-image la-4x text-muted"></i>
                                                        <h6 class="text-muted mt-3">@lang('No Photo ID Provided')</h6>
                                                        <p class="text-muted small mb-0">@lang('Front side image not uploaded')</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Back Image -->
                                    <div class="col-lg-6">
                                        <div class="id-proof-frame">
                                            <div class="id-proof-header">
                                                <h6 class="mb-0">
                                                    <i class="las la-id-card text-primary"></i> @lang('Back Side')
                                                </h6>
                                                @if($guest->id_proof_back_image)
                                                    <a href="{{ route('owner.kyc.download', [$guest->id, 'back']) }}" 
                                                       class="btn btn-sm btn--primary">
                                                        <i class="las la-download"></i> @lang('Download')
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="id-proof-image">
                                                @if($guest->id_proof_back_image)
                                                    <img src="{{ $guest->id_proof_back_image_url }}" 
                                                         alt="ID Proof Back" 
                                                         class="img-fluid rounded shadow-sm"
                                                         data-bs-toggle="modal" 
                                                         data-bs-target="#backImageModal"
                                                         style="cursor: pointer;">
                                                    <div class="image-overlay">
                                                        <i class="las la-search-plus"></i>
                                                        <span>@lang('Click to enlarge')</span>
                                                    </div>
                                                @else
                                                    <div class="image-placeholder">
                                                        <i class="las la-image la-4x text-muted"></i>
                                                        <h6 class="text-muted mt-3">@lang('No Photo ID Provided')</h6>
                                                        <p class="text-muted small mb-0">@lang('Back side image not uploaded')</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Booking History -->
                @if($guest->bookings->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="las la-history text-warning"></i> @lang('Booking History') 
                                        <span class="badge badge--primary ms-2">{{ $guest->bookings->count() }}</span>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>@lang('Booking Number')</th>
                                                    <th>@lang('Check In')</th>
                                                    <th>@lang('Check Out')</th>
                                                    <th>@lang('Guests')</th>
                                                    <th>@lang('Date')</th>
                                                    <th>@lang('Status')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($guest->bookings->take(5) as $booking)
                                                    <tr>
                                                        <td>
                                                            <span class="fw-bold">#{{ $booking->booking_number }}</span>
                                                        </td>
                                                        <td>{{ showDateTime($booking->check_in, 'd M, Y') }}</td>
                                                        <td>{{ showDateTime($booking->check_out, 'd M, Y') }}</td>
                                                        <td>
                                                            <span class="badge badge--info">
                                                                {{ $booking->total_adult + $booking->total_child }} @lang('Guests')
                                                            </span>
                                                        </td>
                                                        <td>{{ $booking->created_at->format('d M, Y') }}</td>
                                                        <td>
                                                            @if($booking->status == 1)
                                                                <span class="badge badge--success">@lang('Active')</span>
                                                            @else
                                                                <span class="badge badge--secondary">@lang('Completed')</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @if($guest->bookings->count() > 5)
                                        <div class="text-center mt-3">
                                            <small class="text-muted">@lang('Showing latest 5 bookings out of') {{ $guest->bookings->count() }}</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Front Image Modal -->
@if($guest->id_proof_front_image)
    <div class="modal fade" id="frontImageModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('ID Proof - Front Side')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ $guest->id_proof_front_image_url }}" 
                         alt="ID Proof Front" 
                         class="img-fluid rounded">
                </div>
                <div class="modal-footer">
                    <a href="{{ route('owner.kyc.download', [$guest->id, 'front']) }}" 
                       class="btn btn--primary">
                        <i class="las la-download"></i> @lang('Download')
                    </a>
                    <button type="button" class="btn btn--secondary" data-bs-dismiss="modal">
                        @lang('Close')
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Back Image Modal -->
@if($guest->id_proof_back_image)
    <div class="modal fade" id="backImageModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('ID Proof - Back Side')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ $guest->id_proof_back_image_url }}" 
                         alt="ID Proof Back" 
                         class="img-fluid rounded">
                </div>
                <div class="modal-footer">
                    <a href="{{ route('owner.kyc.download', [$guest->id, 'back']) }}" 
                       class="btn btn--primary">
                        <i class="las la-download"></i> @lang('Download')
                    </a>
                    <button type="button" class="btn btn--secondary" data-bs-dismiss="modal">
                        @lang('Close')
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('style')
    <style>
        /* Page Header Styles */
        .page-header {
            background: #1e3a8a;
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 15px 15px;
        }
        
        .breadcrumb-nav {
            background: rgba(255, 255, 255, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .breadcrumb-nav a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .breadcrumb-nav a:hover {
            color: white;
        }
        
        .breadcrumb-separator {
            margin: 0 0.5rem;
            color: rgba(255, 255, 255, 0.6);
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 600;
            margin: 0;
        }
        
        /* Status Badge Styles */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-badge--complete {
            background: #10b981;
            color: white;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
        }
        
        .status-badge--incomplete {
            background: #f59e0b;
            color: white;
            box-shadow: 0 2px 8px rgba(245, 158, 11, 0.2);
        }
        
        .status-badge i {
            margin-right: 0.5rem;
            font-size: 1rem;
        }
        
        /* Back Button Styles */
        .back-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .back-btn i {
            margin-right: 0.5rem;
            font-size: 1.1rem;
        }
        
        /* Guest Info Card Styles */
        .guest-info-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .guest-header {
            background: #f8fafc;
            padding: 2rem;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .guest-avatar {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            background: #1e3a8a;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 2rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
        }
        
        .guest-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .guest-email {
            color: #64748b;
            font-size: 1rem;
        }
        
        /* Info Section Styles */
        .info-section {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 2rem;
            min-height: 300px; /* Ensure consistent height */
            display: flex;
            flex-direction: column;
        }
        
        .section-header {
            background: #f8fafc;
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 0.75rem;
            font-size: 1.5rem;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1e3a8a;
            color: white;
            border-radius: 6px;
        }
        
        .section-content {
            padding: 2rem;
            flex: 1; /* Allow content to expand and fill available space */
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #475569;
            display: flex;
            align-items: center;
        }
        
        .info-label i {
            margin-right: 0.5rem;
            color: #64748b;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            border-radius: 4px;
        }
        
        .info-value {
            color: #1e293b;
            font-weight: 500;
        }
        
        /* Badge Styles */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge--primary {
            background: #1e3a8a;
            color: white;
            box-shadow: 0 2px 8px rgba(30, 58, 138, 0.2);
        }
        
        /* ID Proof Frame Styles */
        .id-proof-frame {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        
        .id-proof-frame:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        
        .id-proof-header {
            background: #1e3a8a;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .id-proof-header h6 {
            color: white;
            margin: 0;
        }
        
        .id-proof-image {
            position: relative;
            padding: 20px;
            background: #f8fafc;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .id-proof-image img {
            max-height: 280px;
            width: auto;
            border: 3px solid #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        
        .id-proof-image img:hover {
            transform: scale(1.02);
        }
        
        .image-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
            text-align: center;
        }
        
        .id-proof-image:hover .image-overlay {
            opacity: 1;
        }
        
        .image-overlay i {
            font-size: 24px;
            display: block;
            margin-bottom: 5px;
        }
        
        .image-overlay span {
            font-size: 12px;
            white-space: nowrap;
        }
        
        /* Image Placeholder Styles */
        .image-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 200px;
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 2rem;
        }
        
        .image-placeholder i {
            color: #94a3b8;
            margin-bottom: 1rem;
        }
        
        .image-placeholder h6 {
            color: #64748b;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .image-placeholder p {
            color: #94a3b8;
            font-size: 0.875rem;
        }
        
        .card {
            border-radius: 12px;
            overflow: hidden;
        }
        
        .card-header.bg-light {
            background: #f8fafc !important;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .form-control-plaintext {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px 12px;
            margin: 0;
        }
        
        .table th {
            background: #f8fafc;
            border-top: none;
            font-weight: 600;
            color: #475569;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(30,58,138,0.05);
        }
        
        /* ID Proof Number Code Styling */
        code.bg-light {
            background: #f8fafc !important;
            color: #1e293b !important;
            border: 1px solid #e2e8f0;
            font-weight: 500;
        }
        
        /* Additional Icon Styles for Square Icons */
        .text-primary i,
        .text-info i,
        .text-success i,
        .text-warning i,
        .text-muted i {
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .text-primary i {
            background: rgba(30, 58, 138, 0.1);
            color: #1e3a8a;
        }
        
        .text-info i {
            background: rgba(6, 182, 212, 0.1);
            color: #0891b2;
        }
        
        .text-success i {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
        }
        
        .text-warning i {
            background: rgba(245, 158, 11, 0.1);
            color: #d97706;
        }
        
        .text-muted i {
            background: rgba(148, 163, 184, 0.1);
            color: #64748b;
        }
        
        /* Large icon styles */
        .la-3x {
            width: 48px !important;
            height: 48px !important;
            font-size: 32px !important;
            border-radius: 8px !important;
        }
        
        .la-4x {
            width: 64px !important;
            height: 64px !important;
            font-size: 48px !important;
            border-radius: 12px !important;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem 0;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .guest-header {
                padding: 1.5rem;
            }
            
            .section-content {
                padding: 1.5rem;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .id-proof-image {
                padding: 1.5rem;
                min-height: 200px;
            }
        }
    </style>
@endpush