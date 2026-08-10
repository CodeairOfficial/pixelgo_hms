<div class="table-responsive">
    <table class="table table--light style--two">
        <thead>
            <tr>
                <th>@lang('Guest Info')</th>
                <th>@lang('Contact Details')</th>
                <th>@lang('ID Proof')</th>
                <th>@lang('KYC Status')</th>
                <th>@lang('Last Booking')</th>
                <th>@lang('Actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guests as $guest)
                @php
                    $lastBooking = $guest->bookings->first();
                @endphp
                <tr>
                    <td>
                        <div class="user">
                            <div class="thumb">
                                <div class="avatar-preview">
                                    <div class="profilePicPreview" style="background-image: url('{{ asset('assets/images/default.png') }}')"></div>
                                </div>
                            </div>
                            <span class="name">
                                <strong>{{ $guest->name }}</strong>
                                <br>
                                <small class="text-muted">ID: #{{ $guest->id }}</small>
                            </span>
                        </div>
                    </td>
                    
                    <td>
                        <div>
                            <strong>@lang('Email'):</strong> {{ $guest->email }}<br>
                            <strong>@lang('Mobile'):</strong> {{ $guest->mobile }}<br>
                            <strong>@lang('Address'):</strong> 
                            <span class="text-muted">{{ Str::limit($guest->address, 30) }}</span>
                        </div>
                    </td>
                    
                    <td>
                        @if($guest->id_proof_type)
                            <div class="d-flex align-items-center gap-2">
                                <div>
                                    <strong>{{ $guest->id_proof_type_display }}</strong><br>
                                    <small class="text-muted">{{ $guest->id_proof_number }}</small>
                                </div>
                                @if($guest->id_proof_front_image || $guest->id_proof_back_image)
                                    <div class="d-flex gap-1">
                                        @if($guest->id_proof_front_image)
                                            <img src="{{ $guest->id_proof_front_image_url }}" 
                                                 class="id-proof-preview" 
                                                 title="@lang('Front Side')" 
                                                 data-bs-toggle="tooltip">
                                        @endif
                                        @if($guest->id_proof_back_image)
                                            <img src="{{ $guest->id_proof_back_image_url }}" 
                                                 class="id-proof-preview" 
                                                 title="@lang('Back Side')" 
                                                 data-bs-toggle="tooltip">
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @else
                            <span class="text-muted">@lang('Not Provided')</span>
                        @endif
                    </td>
                    
                    <td>
                        @if($guest->kyc_status == 'Complete')
                            <span class="badge badge--success">
                                <i class="las la-check-circle"></i> @lang('Complete')
                            </span>
                        @else
                            <span class="badge badge--warning">
                                <i class="las la-exclamation-circle"></i> @lang('Incomplete')
                            </span>
                        @endif
                    </td>
                    
                    <td>
                        @if($lastBooking)
                            <div>
                                <strong>#{{ $lastBooking->booking_number }}</strong><br>
                                <small class="text-muted">{{ $lastBooking->created_at->format('d M, Y') }}</small><br>
                                <small class="text-muted">{{ $guest->bookings->count() }} @lang('total bookings')</small>
                            </div>
                        @else
                            <span class="text-muted">@lang('No bookings')</span>
                        @endif
                    </td>
                    
                    <td>
                        <div class="button--group">
                            <a href="{{ route('owner.kyc.show', $guest->id) }}" 
                               class="btn btn-sm btn--primary" 
                               data-bs-toggle="tooltip" 
                               title="@lang('View KYC Details')">
                                <i class="las la-eye"></i>
                            </a>
                            
                            @if($guest->id_proof_front_image)
                                <a href="{{ route('owner.kyc.download', [$guest->id, 'front']) }}" 
                                   class="btn btn-sm btn--info" 
                                   data-bs-toggle="tooltip" 
                                   title="@lang('Download Front Image')">
                                    <i class="las la-download"></i>
                                </a>
                            @endif
                            
                            @if($guest->id_proof_back_image)
                                <a href="{{ route('owner.kyc.download', [$guest->id, 'back']) }}" 
                                   class="btn btn-sm btn--secondary" 
                                   data-bs-toggle="tooltip" 
                                   title="@lang('Download Back Image')">
                                    <i class="las la-download"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        <div class="empty-state py-4">
                            <i class="las la-search la-4x text-muted"></i>
                            <h5 class="text-muted">@lang('No KYC records found')</h5>
                            <p class="text-muted">@lang('Try adjusting your search criteria or filters')</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>