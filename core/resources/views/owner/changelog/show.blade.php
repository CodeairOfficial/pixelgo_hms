@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">
                            @lang('Changelog') - {{ $changelog->formatted_version }}
                        </h5>
                        <small class="text-muted">
                            @lang('Released on') {{ showDateTime($changelog->release_date, 'F d, Y') }}
                        </small>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        @php
                            $typeClass = 'badge--primary';
                            if($changelog->type == 'major') $typeClass = 'badge--danger';
                            elseif($changelog->type == 'minor') $typeClass = 'badge--success';
                            elseif($changelog->type == 'patch') $typeClass = 'badge--info';
                        @endphp
                        <span class="badge {{ $typeClass }}">{{ ucfirst($changelog->type) }}</span>
                        @if($changelog->criticality === 'critical')
                            <span class="badge badge--danger">@lang('Critical')</span>
                        @endif
                    </div>
                </div>
                <div class="card-body modern-changelog">

                    {{-- Summary --}}
                    @if($changelog->summary)
                        <p class="cl-summary">{{ $changelog->summary }}</p>
                    @endif

                    {{-- Detailed Content --}}
                    @if($changelog->content)
                        <div class="cl-section mb-4">
                            <h6 class="cl-section-title"><i class="las la-file-alt"></i> @lang('Detailed Information')</h6>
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

                    {{-- Release Info & Activity --}}
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <div class="cl-section mb-4">
                                <h6 class="cl-section-title"><i class="las la-info-circle"></i> @lang('Release Information')</h6>
                                <div class="cl-info-row"><span>@lang('Version'):</span> <strong>{{ $changelog->formatted_version }}</strong></div>
                                <div class="cl-info-row"><span>@lang('Type'):</span> <span class="badge {{ $typeClass }}">{{ ucfirst($changelog->type) }}</span></div>
                                <div class="cl-info-row"><span>@lang('Release Date'):</span> <span>{{ showDateTime($changelog->release_date, 'M d, Y') }}</span></div>
                                <div class="cl-info-row"><span>@lang('Criticality'):</span> <span class="badge {{ $changelog->criticality === 'critical' ? 'badge--danger' : 'badge--info' }}">{{ ucfirst($changelog->criticality) }}</span></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="cl-section mb-4">
                                <h6 class="cl-section-title"><i class="las la-eye"></i> @lang('Your Activity')</h6>
                                @php
                                    $userView = $changelog->changelog_views()
                                        ->where('user_id', auth()->guard('owner')->id())
                                        ->where('user_type', 'owner')
                                        ->first();
                                @endphp
                                @if($userView)
                                    <div class="cl-info-row"><span>@lang('First Viewed'):</span> <span>{{ showDateTime($userView->first_viewed_at, 'M d, Y H:i') }}</span></div>
                                    <div class="cl-info-row"><span>@lang('Last Viewed'):</span> <span>{{ showDateTime($userView->last_viewed_at, 'M d, Y H:i') }}</span></div>
                                    <div class="cl-info-row"><span>@lang('Status'):</span> <span class="badge badge--success">@lang('Viewed')</span></div>
                                @else
                                    <div class="text-center py-3">
                                        <i class="las la-eye-slash" style="font-size: 2rem; color: #999;"></i>
                                        <p style="color: #999;">@lang('First time viewing this changelog')</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Navigation --}}
                    <div class="d-flex justify-content-between mt-2">
                        <a href="{{ route('owner.changelog.index') }}" class="btn btn--dark">
                            <i class="las la-arrow-left"></i> @lang('Back to Changelogs')
                        </a>
                        <div class="d-flex gap-2">
                            @if($previousChangelog)
                                <a href="{{ route('owner.changelog.show', ['version' => $previousChangelog->version]) }}" class="btn btn--secondary">
                                    <i class="las la-chevron-left"></i> @lang('Previous')
                                </a>
                            @endif
                            @if($nextChangelog)
                                <a href="{{ route('owner.changelog.show', ['version' => $nextChangelog->version]) }}" class="btn btn--secondary">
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
    .modern-changelog {
        background: #f5f7fb;
        color: #333 !important;
    }
    .cl-summary {
        color: #555 !important;
        font-size: 15px;
        margin-bottom: 16px;
    }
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
    .cl-rich-content ul { list-style-type: disc; }
    .cl-rich-content ul ul { list-style-type: circle; }
    .cl-rich-content ul ul ul { list-style-type: square; }
    .cl-rich-content ol { list-style-type: decimal; }
    .cl-rich-content li {
        margin-bottom: 4px;
        padding-left: 4px;
    }
    .cl-rich-content p { margin-bottom: 8px; }

    .cl-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border-bottom: 1px solid #f0f0f0;
        color: #333 !important;
    }
    .cl-info-row span { color: #333 !important; }
    .cl-info-row:last-child { border-bottom: none; }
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
