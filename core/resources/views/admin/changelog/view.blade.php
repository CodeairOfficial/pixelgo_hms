@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">@lang('Version History')</h5>
                        <div>
                            <a href="{{ route('admin.changelog.statistics') }}" class="btn btn--info btn-sm me-2">
                                <i class="las la-chart-bar"></i> @lang('Statistics')
                            </a>
                            <a href="{{ route('admin.changelog.create') }}" class="btn btn--primary btn-sm">
                                <i class="las la-plus"></i> @lang('Add New Changelog')
                            </a>
                        </div>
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
                                    <th>@lang('Status')</th>
                                    <th>@lang('Popup')</th>
                                    <th>@lang('Release Date')</th>
                                    <th>@lang('Views')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($changelogs as $changelog)
                                    <tr data-version="{{ $changelog->version }}">
                                        <td>
                                            <span class="fw-bold text-primary">{{ $changelog->formatted_version }}</span>
                                            @if($changelog->is_critical)
                                                <span class="badge badge--danger ms-1">@lang('Critical')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ $changelog->title }}</span>
                                            <br>
                                            <small class="text-muted">{{ Str::limit($changelog->summary, 50) }}</small>
                                        </td>
                                        <td>
                                            <span class="badge {{ $changelog->type_badge_class }}">
                                                {{ ucfirst($changelog->type) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($changelog->status == 'published')
                                                <span class="badge badge--success">@lang('Published')</span>
                                            @elseif($changelog->status == 'draft')
                                                <span class="badge badge--warning">@lang('Draft')</span>
                                            @else
                                                <span class="badge badge--dark">@lang('Archived')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="badge badge--{{ $changelog->show_popup ? 'info' : 'dark' }} border-0 togglePopup" 
                                                    data-id="{{ $changelog->id }}" 
                                                    data-status="{{ $changelog->show_popup ? '1' : '0' }}">
                                                @if($changelog->show_popup)
                                                    <i class="las la-bell text-white"></i> @lang('Enabled')
                                                @else
                                                    <i class="las la-bell-slash text-white"></i> @lang('Disabled')
                                                @endif
                                            </button>
                                        </td>
                                        <td>
                                            {{ showDateTime($changelog->release_date, 'M d, Y') }}
                                            <br>
                                            <small class="text-muted">{{ diffForHumans($changelog->release_date) }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-bold text--primary" title="@lang('Total Views')">{{ $changelog->changelog_views_count ?? 0 }}</span>
                                            <br>
                                            <small class="text-muted" title="@lang('Admin / Vendor Views')">
                                                {{ $changelog->admin_views_count ?? 0 }} / {{ $changelog->owner_views_count ?? 0 }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="button-group">
                                                <a href="{{ route('admin.changelog.show', ['version' => $changelog->version]) }}" 
                                                    data-id="{{ $changelog->id }}" class="btn btn--primary btn-sm btn-view" title="@lang('View')">
                                                    <i class="las la-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.changelog.edit', ['version' => $changelog->version]) }}" 
                                                   data-id="{{ $changelog->id }}" class="btn btn--success btn-sm btn-edit" title="@lang('Edit')">
                                                    <i class="las la-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn--danger btn-sm deleteBtn" 
                                                        data-id="{{ $changelog->id }}" title="@lang('Delete')">
                                                    <i class="las la-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <div class="py-4">
                                                <i class="las la-clipboard-list text-muted" style="font-size: 3rem;"></i>
                                                <p class="text-muted mt-2">@lang('No changelogs found')</p>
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

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">@lang('Delete Changelog')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>@lang('Are you sure you want to delete this changelog? This action cannot be undone.')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Cancel')</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn--danger">@lang('Delete')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    'use strict';
    
    $('.deleteBtn').on('click', function() {
        const changelogId = $(this).data('id');
        const deleteUrl = `{{ route('admin.changelog.destroy', ['id' => '__ID__']) }}`.replace('__ID__', changelogId);
        $('#deleteForm').attr('action', deleteUrl);
        $('#deleteModal').modal('show');
    });

    $('.togglePopup').on('click', function() {
        const btn = $(this);
        const id = btn.data('id');
        const url = `{{ route('admin.changelog.toggle-popup', ['id' => '__ID__']) }}`.replace('__ID__', id);
        const originalContent = btn.html();

        btn.prop('disabled', true);
        btn.html('<i class="las la-spinner la-spin"></i>');
        
        $.ajax({
            url: url,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    if (response.status) {
                        btn.removeClass('badge--dark').addClass('badge--info');
                        btn.html('<i class="las la-bell text-white"></i> @lang("Enabled")');
                        btn.data('status', '1');
                    } else {
                        btn.removeClass('badge--info').addClass('badge--dark');
                        btn.html('<i class="las la-bell-slash text-white"></i> @lang("Disabled")');
                        btn.data('status', '0');
                    }
                    if (typeof notify !== 'undefined') {
                        notify('success', response.message);
                    } else {
                        iziToast.success({message: response.message, position: "topRight"});
                    }
                } else {
                    btn.html(originalContent);
                    if (typeof notify !== 'undefined') {
                        notify('error', response.message);
                    } else {
                        iziToast.error({message: response.message, position: "topRight"});
                    }
                }
            },
            error: function() {
                btn.html(originalContent);
                if (typeof notify !== 'undefined') {
                    notify('error', 'Something went wrong');
                } else {
                    iziToast.error({message: 'Something went wrong', position: "topRight"});
                }
            },
            complete: function() {
                btn.prop('disabled', false);
            }
        });
    });
</script>
@endpush