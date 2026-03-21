<div class="row gy-4">
    @forelse($guests as $guest)
        @php
            $lastBooking = $guest->bookings->first();
        @endphp
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card kyc-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">{{ $guest->name }}</h6>
                    @if($guest->kyc_status == 'Complete')
                        <span class="badge badge--success">
                            <i class="las la-check-circle"></i> @lang('Complete')
                        </span>
                    @else
                        <span class="badge badge--warning">
                            <i class="las la-exclamation-circle"></i> @lang('Incomplete')
                        </span>
                    @endif
                </div>
                
                <div class="card-body">
                    <!-- Contact Information -->
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">@lang('Contact Information')</h6>
                        <div class="small">
                            <div class="d-flex align-items-center mb-1">
                                <i class="las la-envelope text-muted me-2"></i>
                                <span>{{ $guest->email }}</span>
                            </div>
                            <div class="d-flex align-items-center mb-1">
                                <i class="las la-phone text-muted me-2"></i>
                                <span>{{ $guest->mobile }}</span>
                            </div>
                            <div class="d-flex align-items-start">
                                <i class="las la-map-marker text-muted me-2 mt-1"></i>
                                <span>{{ Str::limit($guest->address, 50) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- ID Proof Information -->
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">@lang('ID Proof Information')</h6>
                        @if($guest->id_proof_type)
                            <div class="small">
                                <div class="mb-2">
                                    <strong>@lang('Type'):</strong> {{ $guest->id_proof_type_display }}<br>
                                    @if($guest->id_proof_number)
                                        <strong>@lang('Number'):</strong> {{ $guest->id_proof_number }}
                                    @endif
                                </div>
                                
                                @if($guest->id_proof_front_image || $guest->id_proof_back_image)
                                    <div class="d-flex gap-2 mb-2">
                                        @if($guest->id_proof_front_image)
                                            <div class="text-center">
                                                <img src="{{ $guest->id_proof_front_image_url }}" 
                                                     class="img-thumbnail" 
                                                     style="width: 60px; height: 40px; object-fit: cover;">
                                                <small class="d-block text-muted">@lang('Front')</small>
                                            </div>
                                        @endif
                                        @if($guest->id_proof_back_image)
                                            <div class="text-center">
                                                <img src="{{ $guest->id_proof_back_image_url }}" 
                                                     class="img-thumbnail" 
                                                     style="width: 60px; height: 40px; object-fit: cover;">
                                                <small class="d-block text-muted">@lang('Back')</small>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @else
                            <small class="text-muted">@lang('No ID proof provided')</small>
                        @endif
                    </div>
                    
                    <!-- Booking Information -->
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">@lang('Booking Information')</h6>
                        @if($lastBooking)
                            <div class="small">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>@lang('Last Booking'):</span>
                                    <span>#{{ $lastBooking->booking_number }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>@lang('Date'):</span>
                                    <span>{{ $lastBooking->created_at->format('d M, Y') }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>@lang('Total Bookings'):</span>
                                    <span class="badge badge--primary">{{ $guest->bookings->count() }}</span>
                                </div>
                            </div>
                        @else
                            <small class="text-muted">@lang('No bookings found')</small>
                        @endif
                    </div>
                </div>
                
                <div class="card-footer">
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('owner.kyc.show', $guest->id) }}" 
                           class="btn btn-sm btn--primary flex-fill">
                            <i class="las la-eye"></i> @lang('View KYC')
                        </a>
                        
                        @if($guest->id_proof_front_image || $guest->id_proof_back_image)
                            <div class="dropdown">
                                <button class="btn btn-sm btn--secondary dropdown-toggle" 
                                        type="button" 
                                        data-bs-toggle="dropdown">
                                    <i class="las la-download"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    @if($guest->id_proof_front_image)
                                        <li>
                                            <a class="dropdown-item" 
                                               href="{{ route('owner.kyc.download', [$guest->id, 'front']) }}">
                                                <i class="las la-image"></i> @lang('Download Front')
                                            </a>
                                        </li>
                                    @endif
                                    @if($guest->id_proof_back_image)
                                        <li>
                                            <a class="dropdown-item" 
                                               href="{{ route('owner.kyc.download', [$guest->id, 'back']) }}">
                                                <i class="las la-image"></i> @lang('Download Back')
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="las la-search la-4x text-muted"></i>
                    <h5 class="text-muted mt-3">@lang('No KYC records found')</h5>
                    <p class="text-muted">@lang('Try adjusting your search criteria or filters')</p>
                </div>
            </div>
        </div>
    @endforelse
</div>