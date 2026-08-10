@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-header">
                    <button type="button" class="btn btn--primary float-end addBtn">
                        <i class="las la-plus"></i> @lang('Add New')
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Guest')</th>
                                <th>@lang('Rating')</th>
                                <th>@lang('Review')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($testimonials as $testimonial)
                            <tr>
                                <td data-label="@lang('Guest')">
                                    <span class="fw-bold">{{ __($testimonial->guest_name) }}</span>
                                    <br>
                                    <small>{{ $testimonial->guest_email }}</small>
                                </td>
                                <td data-label="@lang('Rating')">
                                    @for($i = 0; $i < $testimonial->rating; $i++)
                                        <i class="las la-star text--warning"></i>
                                    @endfor
                                </td>
                                <td data-label="@lang('Review')">
                                    <strong>{{ __($testimonial->title) }}</strong>
                                    <br>
                                    {{ Str::limit($testimonial->review_text, 50) }}
                                </td>
                                <td data-label="@lang('Status')">
                                    @if($testimonial->is_approved)
                                        <span class="badge badge--success">@lang('Approved')</span>
                                    @else
                                        <span class="badge badge--warning">@lang('Pending')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <button class="btn btn-sm btn--primary editBtn" 
                                        data-id="{{ $testimonial->id }}"
                                        data-guest_name="{{ $testimonial->guest_name }}"
                                        data-guest_email="{{ $testimonial->guest_email }}"
                                        data-title="{{ $testimonial->title }}"
                                        data-rating="{{ $testimonial->rating }}"
                                        data-review_text="{{ $testimonial->review_text }}"
                                        data-is_approved="{{ $testimonial->is_approved }}">
                                        <i class="la la-pen"></i> @lang('Edit')
                                    </button>
                                    <button class="btn btn-sm btn--{{ $testimonial->is_approved ? 'warning' : 'success' }} approveBtn" data-id="{{ $testimonial->id }}">
                                        @if($testimonial->is_approved)
                                            <i class="las la-ban"></i> @lang('Unapprove')
                                        @else
                                            <i class="las la-check"></i> @lang('Approve')
                                        @endif
                                    </button>
                                    <button class="btn btn-sm btn--danger deleteBtn" data-id="{{ $testimonial->id }}">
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
                @if($testimonials->hasPages())
                    <div class="card-footer py-4">
                        {{ $testimonials->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Add/Edit Modal --}}
    <div id="saveModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add Testimonial')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('owner.website.testimonials.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Guest Name')</label>
                            <input type="text" name="guest_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Guest Email')</label>
                            <input type="email" name="guest_email" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('Review Title')</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Rating')</label>
                            <select name="rating" class="form-control" required>
                                <option value="1">1 @lang('Star')</option>
                                <option value="2">2 @lang('Stars')</option>
                                <option value="3">3 @lang('Stars')</option>
                                <option value="4">4 @lang('Stars')</option>
                                <option value="5">5 @lang('Stars')</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>@lang('Review Text')</label>
                            <textarea name="review_text" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-check-label">
                                <input type="checkbox" name="is_approved" value="1"> @lang('Approve immediately')
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--primary">@lang('Save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Approve Modal --}}
    <div id="approveModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Status Confirmation')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>@lang('Are you sure to change status of this testimonial?')</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('No')</button>
                        <button type="submit" class="btn btn--primary">@lang('Yes')</button>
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
                    <h5 class="modal-title">@lang('Delete Testimonial')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>@lang('Are you sure to delete this testimonial?')</p>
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

@push('script')
    <script>
        (function ($) {
            "use strict";
            
            $('.addBtn').on('click', function () {
                var modal = $('#saveModal');
                modal.find('.modal-title').text('@lang("Add Testimonial")');
                modal.find('form').attr('action', '{{ route("owner.website.testimonials.store") }}');
                modal.find('input[name=guest_name]').val('');
                modal.find('input[name=guest_email]').val('');
                modal.find('input[name=title]').val('');
                modal.find('select[name=rating]').val(5);
                modal.find('textarea[name=review_text]').val('');
                modal.find('input[name=is_approved]').prop('checked', false);
                modal.modal('show');
            });

            $('.editBtn').on('click', function () {
                var modal = $('#saveModal');
                var data = $(this).data();
                var url = '{{ route("owner.website.testimonials.update", ":id") }}';
                url = url.replace(':id', data.id);
                
                modal.find('.modal-title').text('@lang("Edit Testimonial")');
                modal.find('form').attr('action', url);
                modal.find('input[name=guest_name]').val(data.guest_name);
                modal.find('input[name=guest_email]').val(data.guest_email);
                modal.find('input[name=title]').val(data.title);
                modal.find('select[name=rating]').val(data.rating);
                modal.find('textarea[name=review_text]').val(data.review_text);
                if(data.is_approved) {
                    modal.find('input[name=is_approved]').prop('checked', true);
                } else {
                    modal.find('input[name=is_approved]').prop('checked', false);
                }
                modal.modal('show');
            });

            $('.approveBtn').on('click', function () {
                var modal = $('#approveModal');
                var url = '{{ route("owner.website.testimonials.approve", ":id") }}';
                url = url.replace(':id', $(this).data('id'));
                modal.find('form').attr('action', url);
                modal.modal('show');
            });

            $('.deleteBtn').on('click', function () {
                var modal = $('#deleteModal');
                var url = '{{ route("owner.website.testimonials.delete", ":id") }}';
                url = url.replace(':id', $(this).data('id'));
                modal.find('form').attr('action', url);
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
