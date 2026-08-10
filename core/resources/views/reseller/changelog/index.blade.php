@extends('reseller.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Version')</th>
                                <th>@lang('Update Title')</th>
                                <th>@lang('Release Date')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($changelogs as $changelog)
                                <tr>
                                    <td>
                                        <span class="fw-bold text--primary">{{ $changelog->formatted_version }}</span>
                                        @if($changelog->is_critical)
                                            <span class="badge badge--danger ms-1">@lang('Critical')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ $changelog->title }}</span>
                                        <br>
                                        <small class="text-muted">{{ Str::limit(strip_tags($changelog->summary), 60) }}</small>
                                    </td>
                                    <td>
                                        {{ showDateTime($changelog->release_date, 'M d, Y') }}
                                        <br>
                                        <small class="text-muted">{{ diffForHumans($changelog->release_date) }}</small>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline--primary viewBtn" 
                                                data-version="{{ $changelog->formatted_version }}"
                                                data-title="{{ $changelog->title }}"
                                                data-content="{{ $changelog->content }}"
                                                data-added="{{ $changelog->features_added }}"
                                                data-fixed="{{ $changelog->features_fixed }}"
                                                data-improved="{{ $changelog->features_improved }}">
                                            <i class="la la-desktop"></i> @lang('Details')
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
                @if ($changelogs->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($changelogs) }}
                </div>
                @endif
            </div><!-- card end -->
        </div>
    </div>

    {{-- DETAILS MODAL --}}
    <div id="detailsModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Changelog Details') - <span class="version-text"></span></h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <h4 class="title-text mb-3"></h4>
                    <div class="content-body"></div>
                    
                    <div class="added-section mt-4 d-none">
                        <h6 class="text--success fw-bold"><i class="las la-plus-circle"></i> @lang('New Features')</h6>
                        <div class="added-content"></div>
                    </div>
                    
                    <div class="fixed-section mt-3 d-none">
                        <h6 class="text--danger fw-bold"><i class="las la-bug"></i> @lang('Bug Fixes')</h6>
                        <div class="fixed-content"></div>
                    </div>
                    
                    <div class="improved-section mt-3 d-none">
                        <h6 class="text--primary fw-bold"><i class="las la-bolt"></i> @lang('Improvements')</h6>
                        <div class="improved-content"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    (function($){
        "use strict";
        $('.viewBtn').on('click', function() {
            var modal = $('#detailsModal');
            var btn = $(this);
            
            modal.find('.version-text').text(btn.data('version'));
            modal.find('.title-text').text(btn.data('title'));
            modal.find('.content-body').html(btn.data('content'));
            
            if(btn.data('added')){
                modal.find('.added-content').html(btn.data('added'));
                modal.find('.added-section').removeClass('d-none');
            }else{
                modal.find('.added-section').addClass('d-none');
            }
            
            if(btn.data('fixed')){
                modal.find('.fixed-content').html(btn.data('fixed'));
                modal.find('.fixed-section').removeClass('d-none');
            }else{
                modal.find('.fixed-section').addClass('d-none');
            }
            
            if(btn.data('improved')){
                modal.find('.improved-content').html(btn.data('improved'));
                modal.find('.improved-section').removeClass('d-none');
            }else{
                modal.find('.improved-section').addClass('d-none');
            }
            
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
