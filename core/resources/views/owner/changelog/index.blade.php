@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">@lang('Application Changes History')</h5>
                    <div class="d-flex gap-2">
                        <select class="form-control form-control-sm" id="typeFilter" style="width: auto;">
                            <option value="">@lang('All Types')</option>
                            <option value="major">@lang('Major')</option>
                            <option value="minor">@lang('Minor')</option>
                            <option value="patch">@lang('Patch')</option>
                            <option value="security">@lang('Security')</option>
                        </select>
                        <button class="btn btn--primary btn-sm" id="markAllViewed">
                            <i class="las la-check-double"></i> @lang('Mark All as Viewed')
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Version')</th>
                                    <th>@lang('Title')</th>
                                    <th>@lang('Type')</th>
                                    <th>@lang('Release Date')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody id="changelogTableBody">
                                @forelse($changelogs as $changelog)
                                    <tr class="changelog-row" data-type="{{ $changelog->type }}" 
                                        data-viewed="{{ $changelog->hasBeenViewedBy(auth()->guard('owner')->id(), 'owner') ? 'true' : 'false' }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if(!$changelog->hasBeenViewedBy(auth()->guard('owner')->id(), 'owner'))
                                                    <span class="badge badge--warning me-2">@lang('New')</span>
                                                @endif
                                                <span class="fw-bold">{{ $changelog->formatted_version }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ $changelog->title }}</span>
                                            @if($changelog->summary)
                                                <br>
                                                <small class="text-muted">{{ Str::limit($changelog->summary, 60) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $changelog->type_badge_class }}">
                                                {{ ucfirst($changelog->type) }}
                                            </span>
                                            @if($changelog->criticality === 'critical')
                                                <br>
                                                <span class="badge badge--danger">@lang('Critical')</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ showDateTime($changelog->release_date, 'M d, Y') }}
                                            <br>
                                            <small class="text-muted">{{ $changelog->release_date->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            @if($changelog->hasBeenViewedBy(auth()->guard('owner')->id(), 'owner'))
                                                <span class="badge badge--success">@lang('Viewed')</span>
                                            @else
                                                <span class="badge badge--warning">@lang('Unread')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('owner.changelog.show', ['version' => $changelog->version]) }}" 
                                               class="btn btn--primary btn-sm">
                                                <i class="las la-eye"></i> @lang('View Details')
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="las la-clipboard-list text-muted" style="font-size: 3rem;"></i>
                                                <h5 class="text-muted mt-2">@lang('No changelogs available')</h5>
                                                <p class="text-muted">@lang('Check back later for updates and new features.')</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($changelogs->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($changelogs) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mt-4">
        <div class="col-lg-3 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--primary">
                <div class="widget-two__icon">
                    <i class="las la-clipboard-list"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $stats['total'] }}</h3>
                    <p class="text-white">@lang('Total Updates')</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--warning">
                <div class="widget-two__icon">
                    <i class="las la-exclamation-circle"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $stats['unread'] }}</h3>
                    <p class="text-white">@lang('Unread Updates')</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--danger">
                <div class="widget-two__icon">
                    <i class="las la-shield-alt"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $stats['critical'] }}</h3>
                    <p class="text-white">@lang('Critical Updates')</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--success">
                <div class="widget-two__icon">
                    <i class="las la-calendar"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $stats['this_month'] }}</h3>
                    <p class="text-white">@lang('This Month')</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    'use strict';

    $(document).ready(function() {
        // Type filter functionality
        $('#typeFilter').on('change', function() {
            const selectedType = $(this).val();
            
            $('.changelog-row').each(function() {
                const rowType = $(this).data('type');
                
                if (selectedType === '' || rowType === selectedType) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Mark all as viewed
        $('#markAllViewed').on('click', function() {
            const btn = $(this);
            const originalText = btn.html();
            
            btn.html('<i class="las la-spinner la-spin"></i> @lang("Processing...")').prop('disabled', true);
            
            $.ajax({
                url: '{{ route("owner.changelog.mark-viewed") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    mark_all: true
                },
                success: function(response) {
                    if (response.success) {
                        // Update UI to show all as viewed
                        $('.changelog-row').each(function() {
                            $(this).data('viewed', 'true');
                            $(this).find('.badge--warning:contains("New")').remove();
                            $(this).find('.badge--warning:contains("Unread")').removeClass('badge--warning').addClass('badge--success').text('@lang("Viewed")');
                        });
                        
                        notify('success', '@lang("All changelogs marked as viewed")');
                        
                        // Update stats
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    }
                },
                error: function() {
                    notify('error', '@lang("Something went wrong")');
                },
                complete: function() {
                    btn.html(originalText).prop('disabled', false);
                }
            });
        });
    });
</script>
@endpush