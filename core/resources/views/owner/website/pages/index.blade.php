@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Title')</th>
                                <th>@lang('Slug')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Show in Menu')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($pages as $page)
                            <tr>
                                <td data-label="@lang('Title')">
                                    <span class="fw-bold">{{ __($page->title) }}</span>
                                </td>
                                <td data-label="@lang('Slug')">
                                    {{ $page->slug }}
                                </td>
                                <td data-label="@lang('Status')">
                                    @if($page->is_published)
                                        <span class="badge badge--success">@lang('Published')</span>
                                    @else
                                        <span class="badge badge--warning">@lang('Draft')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Show in Menu')">
                                    @if($page->display_in_menu)
                                        <span class="badge badge--success">@lang('Yes')</span>
                                    @else
                                        <span class="badge badge--dark">@lang('No')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <a href="{{ route('owner.website.pages.edit', $page->id) }}" class="btn btn-sm btn--primary">
                                        <i class="la la-pen"></i> @lang('Edit')
                                    </a>
                                    <form action="{{ route('owner.website.pages.publish', $page->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @if($page->is_published)
                                            <button type="submit" class="btn btn-sm btn--warning">
                                                <i class="la la-eye-slash"></i> @lang('Unpublish')
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn--success">
                                                <i class="la la-eye"></i> @lang('Publish')
                                            </button>
                                        @endif
                                    </form>
                                    <button class="btn btn-sm btn--danger deleteBtn" data-id="{{ $page->id }}" data-title="{{ $page->title }}">
                                        <i class="la la-trash"></i> @lang('Delete')
                                    </button>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- No pagination footer: pagesIndex returns a plain
                     collection, not a paginator — $pages->hasPages()
                     500d this page (Collection::hasPages does not exist). --}}
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Delete Page')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>@lang('Are you sure to delete') <span class="fw-bold page-title"></span> @lang('page?')</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('No')</button>
                        <button type="submit" class="btn btn--danger">@lang('Yes')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.website.pages.create') }}" class="btn btn-sm btn--primary">
        <i class="las la-plus"></i> @lang('Add New Page')
    </a>
    <a href="{{ route('owner.website.dashboard') }}" class="btn btn-sm btn--dark">
        <i class="la la-arrow-left"></i> @lang('Back')
    </a>
@endpush

@push('script')
    <script>
        (function ($) {
            "use strict";
            $('.deleteBtn').on('click', function () {
                var modal = $('#deleteModal');
                var url = '{{ route("owner.website.pages.delete", ":id") }}';
                url = url.replace(':id', $(this).data('id'));
                modal.find('form').attr('action', url);
                modal.find('.page-title').text($(this).data('title'));
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
