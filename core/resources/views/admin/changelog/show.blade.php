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

                    {{-- Inline meta badges row --}}
                    <div class="cl-meta-row mb-4">
                        <p class="cl-summary">{{ $changelog->summary }}</p>
                        <div class="cl-badges">
                            @php
                                $typeClass = 'badge--primary';
                                if($changelog->type == 'major') $typeClass = 'badge--danger';
                                elseif($changelog->type == 'minor') $typeClass = 'badge--success';
                                elseif($changelog->type == 'patch') $typeClass = 'badge--info';
                            @endphp
                            <span class="badge {{ $typeClass }}">{{ ucfirst($changelog->type) }}</span>
                            @if($changelog->status == 'published')
                                <span class="badge badge--success">@lang('Published')</span>
                            @elseif($changelog->status == 'draft')
                                <span class="badge badge--warning">@lang('Draft')</span>
                            @else
                                <span class="badge badge--dark">@lang('Archived')</span>
                            @endif
                            <span class="badge badge--{{ $changelog->is_critical ? 'danger' : 'success' }}">{{ ucfirst($changelog->criticality) }}</span>
                            @if($changelog->show_popup)
                                <span class="badge badge--info"><i class="las la-bell"></i> @lang('Popup')</span>
                            @endif
                            <span class="cl-date"><i class="las la-calendar"></i> {{ showDateTime($changelog->release_date, 'M d, Y') }}</span>
                        </div>
                    </div>

                    {{-- Detailed Description --}}
                    @if($changelog->content)
                        <div class="cl-section mb-4">
                            <h6 class="cl-section-title"><i class="las la-file-alt"></i> @lang('Detailed Description')</h6>
                            <div class="cl-rich-content">
                                {!! $changelog->content !!}
                            </div>
                        </div>
                    @endif

                    {{-- Features Added --}}
                    @if($changelog->features_added)
                        <div class="cl-section mb-4">
                            <h6 class="cl-section-title text-success"><i class="las la-plus-circle"></i> @lang('Added / New Features')</h6>
                            <div class="cl-rich-content">
                                @if(is_array($changelog->features_added))
                                    <ul>
                                        @foreach($changelog->features_added as $feature)
                                            <li>{!! $feature !!}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    {!! $changelog->features_added !!}
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Fixed & Improved side-by-side --}}
                    @if($changelog->features_fixed || $changelog->features_improved)
                        <div class="row">
                            @if($changelog->features_fixed)
                                <div class="col-md-6">
                                    <div class="cl-section mb-4">
                                        <h6 class="cl-section-title text-warning"><i class="las la-tools"></i> @lang('Issues Fixed')</h6>
                                        <div class="cl-rich-content">
                                            @if(is_array($changelog->features_fixed))
                                                <ul>
                                                    @foreach($changelog->features_fixed as $feature)
                                                        <li>{!! $feature !!}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                {!! $changelog->features_fixed !!}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if($changelog->features_improved)
                                <div class="col-md-6">
                                    <div class="cl-section mb-4">
                                        <h6 class="cl-section-title text-info"><i class="las la-arrow-up"></i> @lang('Improvements')</h6>
                                        <div class="cl-rich-content">
                                            @if(is_array($changelog->features_improved))
                                                <ul>
                                                    @foreach($changelog->features_improved as $feature)
                                                        <li>{!! $feature !!}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                {!! $changelog->features_improved !!}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Technical & Business Impact side-by-side --}}
                    @if($changelog->technical_details || $changelog->impact_details)
                        <div class="row">
                            @if($changelog->technical_details)
                                <div class="col-md-6">
                                    <div class="cl-section mb-4">
                                        <h6 class="cl-section-title text-primary"><i class="las la-code"></i> @lang('Technical Details')</h6>
                                        <div class="cl-rich-content">
                                            @if(is_array($changelog->technical_details))
                                                <ul>
                                                    @foreach($changelog->technical_details as $detail)
                                                        <li>{!! $detail !!}</li>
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
                                <div class="col-md-6">
                                    <div class="cl-section mb-4">
                                        <h6 class="cl-section-title text-success"><i class="las la-chart-line"></i> @lang('Business Impact')</h6>
                                        <div class="cl-rich-content">
                                            @if(is_array($changelog->impact_details))
                                                <ul>
                                                    @foreach($changelog->impact_details as $detail)
                                                        <li>{!! $detail !!}</li>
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
                    @endif

                    {{-- View Statistics --}}
                    <div class="cl-section">
                        <h6 class="cl-section-title"><i class="las la-chart-bar"></i> @lang('View Statistics')</h6>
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
@endsection

@push('style')
<style>
    .modern-changelog {
        background: #f5f7fb;
        color: #333 !important;
    }

    /* Meta badges row */
    .cl-meta-row {
        color: #333 !important;
    }
    .cl-summary {
        color: #555 !important;
        font-size: 15px;
        margin-bottom: 10px;
    }
    .cl-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .cl-date {
        color: #666 !important;
        font-size: 13px;
    }

    /* Section blocks */
    .cl-section {
        background: #fff;
        border: 1px solid rgba(0,0,0,0.06);
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .cl-section-title {
        font-weight: 600;
        font-size: 15px;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        color: #333 !important;
    }
    .cl-section-title.text-success { color: #198754 !important; }
    .cl-section-title.text-warning { color: #ffc107 !important; }
    .cl-section-title.text-info { color: #0dcaf0 !important; }
    .cl-section-title.text-primary { color: #0d6efd !important; }

    /* Rich content — no blue border, no tinted bg. Just clean text with proper bullets. */
    .cl-rich-content {
        color: #333 !important;
        font-size: 14px;
        line-height: 1.7;
    }
    .cl-rich-content * {
        color: #333 !important;
    }
    .cl-rich-content ul,
    .cl-rich-content ol {
        padding-left: 22px;
        margin-bottom: 8px;
    }
    .cl-rich-content ul {
        list-style-type: disc;
    }
    .cl-rich-content ul ul {
        list-style-type: circle;
    }
    .cl-rich-content ul ul ul {
        list-style-type: square;
    }
    .cl-rich-content ol {
        list-style-type: decimal;
    }
    .cl-rich-content li {
        margin-bottom: 4px;
        padding-left: 4px;
    }
    .cl-rich-content p {
        margin-bottom: 8px;
    }

    /* Stat cards */
    .stat-card {
        background: #fff;
        transition: transform 0.2s;
        color: #333 !important;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .stat-card small {
        color: #6c757d !important;
    }
</style>
@endpush
