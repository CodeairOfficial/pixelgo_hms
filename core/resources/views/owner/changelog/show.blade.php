@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">
                            @lang('Changelog Details') - {{ $changelog->formatted_version }}
                        </h5>
                        <small class="text-muted">
                            @lang('Released on') {{ showDateTime($changelog->release_date, 'F d, Y') }}
                        </small>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge {{ $changelog->type_badge_class }}">
                            {{ ucfirst($changelog->type) }}
                        </span>
                        @if($changelog->criticality === 'critical')
                            <span class="badge badge--danger">@lang('Critical')</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <!-- Title and Summary -->
                    <div class="mb-4">
                        <h4 class="text-primary">{{ $changelog->title }}</h4>
                        @if($changelog->summary)
                            <p class="lead text-muted">{{ $changelog->summary }}</p>
                        @endif
                    </div>

                    <!-- Detailed Content -->
                    @if($changelog->content)
                        <div class="mb-4">
                            <div class="modern-card">
                                <div class="modern-card-header">@lang('Detailed Information')</div>
                                <div class="modern-card-body">
                                    <div class="changelog-content">
                                        {!! $changelog->content !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Added Section - 100% Width -->
                    @if($changelog->features_added)
                        @php
                            $decodedAdded = json_decode($changelog->features_added);
                            $isLegacyAdded = is_array($decodedAdded);
                            $contentAdded = $isLegacyAdded ? $decodedAdded : ($decodedAdded && is_string($decodedAdded) ? $decodedAdded : $changelog->features_added);
                        @endphp
                        <div class="row mb-3">
                            <div class="col-12">
                                    <div class="feature-section h-100">
                                        <h6 class="text-success border-bottom pb-2 mb-3">
                                            <i class="las la-plus-circle"></i> @lang('Added / New Features')
                                        </h6>
                                        <div class="changelog-content">
                                            @if($isLegacyAdded)
                                                <ul class="list-group list-group-flush">
                                                    @foreach($contentAdded as $feature)
                                                        <li class="list-group-item bg-transparent"><i class="las la-check text-success me-2"></i> {{ $feature }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                {!! $contentAdded !!}
                                            @endif
                                        </div>
                                    </div>
                            </div>
                        </div>
                    @endif

                    <!-- Fixed & Improved - 50/50 -->
                    @if($changelog->features_fixed || $changelog->features_improved)
                        <div class="row">
                            @if($changelog->features_fixed)
                                @php
                                    $decodedFixed = json_decode($changelog->features_fixed);
                                    $isLegacyFixed = is_array($decodedFixed);
                                    $contentFixed = $isLegacyFixed ? $decodedFixed : ($decodedFixed && is_string($decodedFixed) ? $decodedFixed : $changelog->features_fixed);
                                @endphp
                                <div class="col-md-6 mb-3">
                                    <div class="feature-section h-100">
                                        <h6 class="text-warning border-bottom pb-2 mb-3">
                                            <i class="las la-tools"></i> @lang('Issues Fixed')
                                        </h6>
                                        <div class="changelog-content">
                                            @if($isLegacyFixed)
                                                <ul class="list-group list-group-flush">
                                                    @foreach($contentFixed as $feature)
                                                        <li class="list-group-item bg-transparent"><i class="las la-check text-warning me-2"></i> {{ $feature }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                {!! $contentFixed !!}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($changelog->features_improved)
                                @php
                                    $decodedImproved = json_decode($changelog->features_improved);
                                    $isLegacyImproved = is_array($decodedImproved);
                                    $contentImproved = $isLegacyImproved ? $decodedImproved : ($decodedImproved && is_string($decodedImproved) ? $decodedImproved : $changelog->features_improved);
                                @endphp
                                <div class="col-md-6 mb-3">
                                    <div class="feature-section h-100">
                                        <h6 class="text-info border-bottom pb-2 mb-3">
                                            <i class="las la-arrow-up"></i> @lang('Improvements')
                                        </h6>
                                        <div class="changelog-content">
                                            @if($isLegacyImproved)
                                                <ul class="list-group list-group-flush">
                                                    @foreach($contentImproved as $feature)
                                                        <li class="list-group-item bg-transparent"><i class="las la-check text-info me-2"></i> {{ $feature }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                {!! $contentImproved !!}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Technical Details -->
                    @if($changelog->technical_details)
                        <div class="mb-4">
                            <h6 class="text-dark">
                                <i class="las la-cogs"></i> @lang('Technical Details')
                            </h6>
                            <div class="changelog-content">
                                {!! $changelog->technical_details !!}
                            </div>
                        </div>
                    @endif

                    <!-- Business Impact -->
                    @if($changelog->business_impact)
                        <div class="mb-4">
                            <h6 class="text-primary">
                                <i class="las la-chart-line"></i> @lang('Business Impact')
                            </h6>
                            <div class="changelog-content">
                                {!! $changelog->business_impact !!}
                            </div>
                        </div>
                    @endif

                    <!-- Release Information -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">@lang('Release Information')</h6>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>@lang('Version'):</span>
                                        <strong>{{ $changelog->formatted_version }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>@lang('Type'):</span>
                                        <span class="badge {{ $changelog->type_badge_class }}">
                                            {{ ucfirst($changelog->type) }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>@lang('Release Date'):</span>
                                        <span>{{ showDateTime($changelog->release_date, 'M d, Y') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>@lang('Criticality'):</span>
                                        <span class="badge {{ $changelog->criticality === 'critical' ? 'badge--danger' : 'badge--info' }}">
                                            {{ ucfirst($changelog->criticality) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">@lang('Your Activity')</h6>
                                    @php
                                        $userView = $changelog->changelog_views()
                                            ->where('user_id', auth()->guard('owner')->id())
                                            ->where('user_type', 'owner')
                                            ->first();
                                    @endphp
                                    
                                    @if($userView)
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>@lang('First Viewed'):</span>
                                            <span>{{ showDateTime($userView->first_viewed_at, 'M d, Y H:i') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>@lang('Last Viewed'):</span>
                                            <span>{{ showDateTime($userView->last_viewed_at, 'M d, Y H:i') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>@lang('Status'):</span>
                                            <span class="badge badge--success">@lang('Viewed')</span>
                                        </div>
                                    @else
                                        <div class="text-center py-3">
                                            <i class="las la-eye-slash text-muted" style="font-size: 2rem;"></i>
                                            <p class="text-muted mb-0">@lang('First time viewing this changelog')</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('owner.changelog.index') }}" class="btn btn--dark">
                            <i class="las la-arrow-left"></i> @lang('Back to Changelogs')
                        </a>
                        
                        <div class="d-flex gap-2">
                            @if($previousChangelog)
                                <a href="{{ route('owner.changelog.show', ['version' => $previousChangelog->version]) }}" 
                                   class="btn btn--secondary">
                                    <i class="las la-chevron-left"></i> @lang('Previous')
                                </a>
                            @endif
                            
                            @if($nextChangelog)
                                <a href="{{ route('owner.changelog.show', ['version' => $nextChangelog->version]) }}" 
                                   class="btn btn--secondary">
                                    @lang('Next') <i class="las la-chevron-right"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style>
    .modern-card { background: #fff; border: 1px solid rgba(0,0,0,0.06); border-radius: 12px; box-shadow: 0 8px 24px rgba(2,6,23,0.08); overflow: hidden; }
    .modern-card-header { padding: 12px 16px; font-weight: 600; border-bottom: 1px solid rgba(0,0,0,0.06); }
    .modern-card-body { padding: 16px; }
    .changelog-content {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 0.375rem;
        border-left: 4px solid #007bff;
    }
    
    .list-group-item {
        background: transparent !important;
    }
    
    .card.bg-light {
        border: 1px solid #e9ecef;
    }

    .changelog-content p:last-child {
        margin-bottom: 0;
    }
</style>
@endpush

@push('script')
<script>
    'use strict';

    $(document).ready(function() {
        $.ajax({
            url: '{{ route("owner.changelog.mark-viewed") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                changelog_id: {{ $changelog->id }},
                full_view: true
            },
            success: function(response) {
                console.log('Changelog marked as viewed');
            }
        });
    });
</script>
@endpush
