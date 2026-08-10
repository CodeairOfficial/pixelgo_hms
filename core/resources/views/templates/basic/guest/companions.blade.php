@extends($activeTemplate . 'guest.layouts.master')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('S.N.')</th>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Mobile')</th>
                                    <th>@lang('Relation')</th>
                                    <th>@lang('ID Type')</th>
                                    <th>@lang('ID Number')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($companions as $companion)
                                    <tr>
                                        <td>{{ $companions->firstItem() + $loop->index }}</td>
                                        <td>{{ __($companion->name) }}</td>
                                        <td>{{ $companion->mobile }}</td>
                                        <td>{{ __($companion->relation) }}</td>
                                        <td>{{ __($companion->id_proof_type) }}</td>
                                        <td>{{ $companion->id_proof_number }}</td>
                                        <td>
                                            <button class="btn btn-sm btn--primary editBtn" data-id="{{ $companion->id }}" data-name="{{ $companion->name }}" data-mobile="{{ $companion->mobile }}" data-relation="{{ $companion->relation }}" data-id_type="{{ $companion->id_proof_type }}" data-id_number="{{ $companion->id_proof_number }}">
                                                <i class="la la-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn--danger deleteBtn" data-id="{{ $companion->id }}">
                                                <i class="la la-trash"></i>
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
                @if ($companions->hasPages())
                    <div class="card-footer py-4">
                        {{ $companions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Add/Edit Modal --}}
    <div id="companionModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add Companion')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('guest.companions.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Name')</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Mobile')</label>
                            <input type="text" name="mobile" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('Relation')</label>
                            <input type="text" name="relation" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('ID Proof Type')</label>
                            <input type="text" name="id_proof_type" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('ID Proof Number')</label>
                            <input type="text" name="id_proof_number" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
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
                        <p>@lang('Are you sure to delete this companion?')</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('No')</button>
                        <button type="submit" class="btn btn--primary">@lang('Yes')</button>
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
        (function($) {
            "use strict";
            $('.addBtn').on('click', function() {
                var modal = $('#companionModal');
                modal.find('.modal-title').text("@lang('Add Companion')");
                modal.find('form').attr('action', "{{ route('guest.companions.store') }}");
                modal.find('input[name=name]').val('');
                modal.find('input[name=mobile]').val('');
                modal.find('input[name=relation]').val('');
                modal.find('input[name=id_proof_type]').val('');
                modal.find('input[name=id_proof_number]').val('');
                modal.modal('show');
            });

            $('.editBtn').on('click', function() {
                var modal = $('#companionModal');
                modal.find('.modal-title').text("@lang('Update Companion')");
                var action = "{{ route('guest.companions.update', ':id') }}";
                modal.find('form').attr('action', action.replace(':id', $(this).data('id')));
                modal.find('input[name=name]').val($(this).data('name'));
                modal.find('input[name=mobile]').val($(this).data('mobile'));
                modal.find('input[name=relation]').val($(this).data('relation'));
                modal.find('input[name=id_proof_type]').val($(this).data('id_type'));
                modal.find('input[name=id_proof_number]').val($(this).data('id_number'));
                modal.modal('show');
            });

            $('.deleteBtn').on('click', function() {
                var modal = $('#deleteModal');
                var action = "{{ route('guest.companions.delete', ':id') }}";
                modal.find('form').attr('action', action.replace(':id', $(this).data('id')));
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
