@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Slug')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($templates as $template)
                            <tr>
                                <td data-label="@lang('Name')">
                                    <span class="fw-bold">{{ __($template->name) }}</span>
                                </td>
                                <td data-label="@lang('Slug')">
                                    {{ $template->slug }}
                                </td>
                                <td data-label="@lang('Status')">
                                    @if($template->is_active)
                                    <span class="badge badge--success">@lang('Active')</span>
                                    @else
                                    <span class="badge badge--warning">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <button class="btn btn-sm btn-outline--primary editBtn" 
                                        data-id="{{ $template->id }}" 
                                        data-name="{{ $template->name }}" 
                                        data-slug="{{ $template->slug }}">
                                        <i class="la la-pencil"></i> @lang('Edit')
                                    </button>

                                    @if($template->is_active)
                                    <button class="btn btn-sm btn-outline--danger deactivateBtn" data-id="{{ $template->id }}">
                                        <i class="la la-eye-slash"></i> @lang('Disable')
                                    </button>
                                    @else
                                    <button class="btn btn-sm btn-outline--success activateBtn" data-id="{{ $template->id }}">
                                        <i class="la la-eye"></i> @lang('Enable')
                                    </button>
                                    @endif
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
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add New Theme')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.templates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Theme Name')</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Slug')</label>
                        <input type="text" name="slug" class="form-control" required>
                        <small class="text-muted">@lang('This will be the folder name. e.g. luxury')</small>
                    </div>
                    <div class="form-group">
                        <label>@lang('Theme File (.zip)')</label>
                        <input type="file" name="theme_file" class="form-control" required accept=".zip">
                        <small class="text-muted">@lang('Upload a zip file containing the theme views (blade files)')</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary">@lang('Upload & Save')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Edit Theme')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Theme Name')</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Slug')</label>
                        <input type="text" name="slug" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary">@lang('Update')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Activation Modals --}}
<div id="activateModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Confirmation')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to enable this theme?')</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary">@lang('Enable')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="deactivateModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Confirmation')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to disable this theme?')</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--danger">@lang('Disable')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<button class="btn btn-sm btn--primary addBtn"><i class="las la-plus"></i> @lang('Add New')</button>
@endpush

@push('script')
<script>
    (function($){
        "use strict";
        $('.addBtn').on('click', function() {
            var modal = $('#addModal');
            modal.modal('show');
        });

        $('.editBtn').on('click', function() {
            var modal = $('#editModal');
            var id = $(this).data('id');
            var name = $(this).data('name');
            var slug = $(this).data('slug');
            
            modal.find('input[name=name]').val(name);
            modal.find('input[name=slug]').val(slug);
            modal.find('form').attr('action', '{{ route("admin.templates.update", "") }}/' + id);
            modal.modal('show');
        });

        $('.activateBtn').on('click', function() {
            var modal = $('#activateModal');
            modal.find('form').attr('action', '{{ route("admin.templates.activate", "") }}/' + $(this).data('id'));
            modal.modal('show');
        });

        $('.deactivateBtn').on('click', function() {
            var modal = $('#deactivateModal');
            modal.find('form').attr('action', '{{ route("admin.templates.deactivate", "") }}/' + $(this).data('id'));
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
