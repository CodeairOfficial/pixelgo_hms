@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">
                                @lang('Changelog Details') - {{ $changelog->formatted_version }}
                            </h5>
                            <small class="text-muted">@lang('Created by') {{ $changelog->creator->name ?? 'System' }} 
                                @lang('on') {{ showDateTime($changelog->created_at, 'M d, Y') }}</small>
                        </div>
                        <div>
                            <a href="{{ route('admin.changelog.edit', ['version' => $changelog->version]) }}" class="btn btn--success btn-sm me-2">
                                <i class="las la-edit"></i> @lang('Edit')
                            </a>
                            <a href="{{ route('admin.changelog.index') }}" class="btn btn--dark btn-sm">
                                <i class="las la-arrow-left"></i> @lang('Back to List')
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body modern-changelog">
                    <!-- Header Information -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <p class="text-muted mb-3">{{ $changelog->summary }}</p>
                        </div>
                        <div class="col-md-4">
                            <div class="changelog-meta">
                                <div class="mb-2">
                                    <strong>@lang('Version'):</strong> 
                                    <span class="badge badge--primary">{{ $changelog->formatted_version }}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>@lang('Type'):</strong> 
                                    @php
                                        $typeClass = 'badge--primary';
                                        if($changelog->type == 'major') $typeClass = 'badge--danger';
                                        elseif($changelog->type == 'minor') $typeClass = 'badge--success';
                                        elseif($changelog->type == 'patch') $typeClass = 'badge--info';
                                    @endphp
                                    <span class="badge {{ $typeClass }}">{{ ucfirst($changelog->type) }}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>@lang('Status'):</strong> 
                                    @if($changelog->status == 'published')
                                        <span class="badge badge--success">@lang('Published')</span>
                                    @elseif($changelog->status == 'draft')
                                        <span class="badge badge--warning">@lang('Draft')</span>
                                    @else
                                        <span class="badge badge--dark">@lang('Archived')</span>
                                    @endif
                                </div>
                                <div class="mb-2">
                                    <strong>@lang('Release Date'):</strong> 
                                    {{ showDateTime($changelog->release_date, 'M d, Y') }}
                                </div>
                                <div class="mb-2">
                                    <strong>@lang('Criticality'):</strong> 
                                    <span class="badge badge--{{ $changelog->is_critical ? 'danger' : 'success' }}">
                                        {{ ucfirst($changelog->criticality) }}
                                    </span>
                                </div>
                                @if($changelog->show_popup)
                                    <div class="mb-2">
                                        <span class="badge badge--info">
                                            <i class="las la-bell"></i> @lang('Popup Enabled')
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    @if($changelog->content)
                        <div class="mb-4">
                            <div class="modern-card">
                                <div class="modern-card-header">@lang('Detailed Description')</div>
                                <div class="modern-card-body">
                                    <div class="changelog-content">
                                        {!! $changelog->content !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Features & Changes -->
                    @if($changelog->features_added || $changelog->features_fixed || $changelog->features_improved)
                        <div class="mb-4">
                            <div class="modern-card">
                                <div class="modern-card-header">@lang('Features & Changes')</div>
                                <div class="modern-card-body">
                                    
                                    <!-- Added Section - 100% Width -->
                                    @if($changelog->features_added)
                                        @php
                                            $contentAdded = $changelog->features_added;
                                            $isLegacyAdded = is_array($contentAdded);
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
                                                    $contentFixed = $changelog->features_fixed;
                                                    $isLegacyFixed = is_array($contentFixed);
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
                                                    $contentImproved = $changelog->features_improved;
                                                    $isLegacyImproved = is_array($contentImproved);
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
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Technical Details -->
                    @if($changelog->technical_details || $changelog->impact_details)
                        <div class="mb-4">
                            <div class="modern-card">
                                <div class="modern-card-header">@lang('Technical & Business Information')</div>
                                <div class="modern-card-body">
                                    <div class="row">
                                        @if($changelog->technical_details)
                                            <div class="col-md-6 mb-3">
                                                <div class="feature-section h-100">
                                                    <h6 class="text-primary border-bottom pb-2 mb-3">
                                                        <i class="las la-code"></i> @lang('Technical Details')
                                                    </h6>
                                                    <div class="technical-details changelog-content">
                                                        @if(is_array($changelog->technical_details))
                                                            <ul class="list-group list-group-flush">
                                                                @foreach($changelog->technical_details as $detail)
                                                                    <li class="list-group-item bg-transparent"><i class="las la-cog text-primary me-2"></i> {{ $detail }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            {!! $changelog->technical_details !!}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if($changelog->impact_details)
                                            <div class="col-md-6 mb-3">
                                                <div class="feature-section h-100">
                                                    <h6 class="text-success border-bottom pb-2 mb-3">
                                                        <i class="las la-chart-line"></i> @lang('Business Impact')
                                                    </h6>
                                                    <div class="impact-details changelog-content">
                                                        @if(is_array($changelog->impact_details))
                                                            <ul class="list-group list-group-flush">
                                                                @foreach($changelog->impact_details as $detail)
                                                                    <li class="list-group-item bg-transparent"><i class="las la-chart-line text-success me-2"></i> {{ $detail }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            {!! $changelog->impact_details !!}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- View Statistics -->
                    <div class="mb-4">
                        <div class="modern-card">
                            <div class="modern-card-header">@lang('View Statistics')</div>
                            <div class="modern-card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="stat-card text-center p-3 border rounded">
                                    <h4 class="text-primary">{{ $changelog->changelog_views_count ?? 0 }}</h4>
                                    <small class="text-muted">@lang('Total Views')</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card text-center p-3 border rounded">
                                    <h4 class="text-success">{{ $changelog->admin_views_count ?? 0 }}</h4>
                                    <small class="text-muted">@lang('Admin Views')</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card text-center p-3 border rounded">
                                    <h4 class="text-info">{{ $changelog->owner_views_count ?? 0 }}</h4>
                                    <small class="text-muted">@lang('Owner Views')</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card text-center p-3 border rounded">
                                    <h4 class="text-warning">{{ $changelog->popup_views_count ?? 0 }}</h4>
                                    <small class="text-muted">@lang('Popup Views')</small>
                                </div>
                            </div>
                        </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style>
    .modern-changelog { background: #f5f7fb; }
    .changelog-meta .mb-2 {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .modern-card { background: #fff; border: 1px solid rgba(0,0,0,0.06); border-radius: 12px; box-shadow: 0 8px 24px rgba(2,6,23,0.08); overflow: hidden; }
    .modern-card-header { padding: 12px 16px; font-weight: 600; border-bottom: 1px solid rgba(0,0,0,0.06); }
    .modern-card-body { padding: 16px; }
    .feature-section {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 15px;
    }
    
    .stat-card {
        transition: transform 0.2s;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .changelog-content {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #007bff;
        color: #333;
    }
</style>
@endpush
