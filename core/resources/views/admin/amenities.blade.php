@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Title')</th>
                                    <th>@lang('Image')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($amenities as $item)
                                    <tr>
                                        <td><span class="me-2">{{ $amenities->firstItem() + $loop->index }}.</span> {{ $item->title }}</td>
                                        <td>
                                            <img alt="" src="{{ $item->image_url }}">
                                        </td>
                                        <td> @php echo $item->statusBadge @endphp </td>

                                        <td>
                                            <div class="button--group">
                                                <button class="btn btn-sm btn-outline--primary cuModalBtn editBtn" data-has_status="1" data-modal_title="@lang('Update Amenity')" data-resource="{{ $item }}" type="button">
                                                    <i class="la la-pencil"></i>@lang('Edit')
                                                </button>

                                                @if ($item->status == Status::DISABLE)
                                                    <button class="btn btn-sm btn-outline--success me-1 confirmationBtn" data-action="{{ route('admin.hotel.amenity.status', $item->id) }}" data-question="@lang('Are you sure to enable this amenities?')" type="button">
                                                        <i class="la la-eye"></i> @lang('Enable')
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--danger confirmationBtn" data-action="{{ route('admin.hotel.amenity.status', $item->id) }}" data-question="@lang('Are you sure to disable this amenities?')" type="button">
                                                        <i class="la la-eye-slash"></i> @lang('Disable')
                                                    </button>
                                                @endif
                                            </div>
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
                @if ($amenities->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($amenities) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Add METHOD MODAL --}}
    <div class="modal fade" id="cuModal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> @lang('Add Amenity')</h5>
                    <button aria-label="Close" class="close" data-bs-dismiss="modal" type="button">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.hotel.amenity.save') }}" enctype="multipart/form-data" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label> @lang('Title')</label>
                            <input class="form-control" name="title" required type="text" value="{{ old('title') }}">
                        </div>
                        
                        <div class="form-group">
                            <label class="fw-bold">@lang('Business Modes')</label>
                            <div class="d-flex flex-wrap gap-3 mt-2">
                                @php $modes = ['hotel', 'restaurant', 'bar', 'banquet', 'resort']; @endphp
                                @foreach($modes as $mode)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="business_modes[]" id="mode_{{ $mode }}" value="{{ $mode }}">
                                    <label class="form-check-label" for="mode_{{ $mode }}">{{ ucfirst($mode) }}</label>
                                </div>
                                @endforeach
                            </div>
                            <small class="text-muted d-block mt-1">@lang('Select which business models this amenity applies to.')</small>
                        </div>

                        <div class="form-group">
                            <label> @lang('Image')</label>
                            <div class="input-group">
                                <input accept=".jpg,.png,.jpeg" class="form-control image-input" name="image" type="file">
                                <span class="input-group-text imagePreview"></span>
                            </div>
                            <span class="text--small">@lang('Supported Files: .jpg, .png, .jpeg'). @lang('Image will be resized into:') {{ getFileSize('amenity') }} @lang('px')</span>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <x-confirmation-modal />
@endsection
@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary addBtn cuModalBtn" data-modal_title="@lang('Add New Amenity')" type="button">
        <i class="las la-plus"></i>@lang('Add New ')
    </button>
@endpush
@push('script')
    <script>
        (function($) {
            "use strict";

            $('#cuModal').on('shown.bs.modal', function(e) {
                $(document).off('focusin.modal');
            });

            $('#cuModal').on('hidden.bs.modal', function(e) {
                $(this).find('.imagePreview').html("");
            });

            $('.addBtn').on('click', function() {
                $('#cuModal').find("[for=image]").addClass('required');
                $('#cuModal').find('[name=image]').attr('required', true);
                $('#cuModal').find('input[name="business_modes[]"]').prop('checked', false);
                $('#cuModal').find('#mode_hotel').prop('checked', true); // default
            });

            $('.editBtn').on('click', function() {
                let resource = $(this).data('resource');
                $('#cuModal').find("[for=image]").removeClass('required');
                $('#cuModal').find('[name=image]').attr('required', false);
                $('#cuModal').find('.imagePreview').html(`<img src="${resource.image_url}" alt=""/>`);
                
                $('#cuModal').find('input[name="business_modes[]"]').prop('checked', false);
                if(resource.business_modes && Array.isArray(resource.business_modes)) {
                    resource.business_modes.forEach(function(mode) {
                        $('#cuModal').find('#mode_' + mode).prop('checked', true);
                    });
                }
            });

            $('.image-input').on('change', function(e) {
                var reader = new FileReader();
                console.log(e.target.result);
                reader.onload = function(e) {
                    $('#cuModal').find('.imagePreview').html(`<img src="${e.target.result}" alt=""/>`);
                }
                reader.readAsDataURL(this.files[0]);
            });
        })(jQuery);
    </script>
@endpush

@push('style')
    <style>
        .imagePreview {
            height: 45px;
            width: 45px;
        }
    </style>
@endpush
