@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            @forelse($sliders as $slider)
            <div class="card b-radius--10 mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title m-0">{{ __($slider->name) }}</h5>
                    <div>
                        <button class="btn btn-sm btn--primary addSlideBtn" data-id="{{ $slider->id }}" data-bs-toggle="modal" data-bs-target="#addSlideModal">
                            <i class="las la-plus"></i> @lang('Add Slide')
                        </button>
                        <button class="btn btn-sm btn--info editSliderBtn" 
                            data-id="{{ $slider->id }}" 
                            data-name="{{ $slider->name }}"
                            data-title="{{ $slider->title }}"
                            data-subtitle="{{ $slider->subtitle }}"
                            data-description="{{ $slider->description }}"
                            data-slider_type="{{ $slider->slider_type }}"
                            data-effect="{{ $slider->effect }}"
                            data-transition_time="{{ $slider->transition_time }}"
                            data-is_active="{{ $slider->is_active }}">
                            <i class="las la-pen"></i> @lang('Edit')
                        </button>
                        <button class="btn btn-sm btn--danger deleteSliderBtn" data-id="{{ $slider->id }}">
                            <i class="las la-trash"></i> @lang('Delete')
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($slider->images as $image)
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card">
                                <div class="card-body p-2">
                                    <img src="{{ getImage('storage/'.$image->image) }}" class="w-100" alt="Slide Image">
                                    <div class="mt-2 text-center">
                                        <button class="btn btn-sm btn--info editSlideBtn"
                                            data-id="{{ $image->id }}"
                                            data-title="{{ $image->title }}"
                                            data-description="{{ $image->description }}"
                                            data-cta_button_text="{{ $image->cta_button_text }}"
                                            data-cta_button_url="{{ $image->cta_button_url }}"
                                            data-position="{{ $image->position }}"
                                            data-image="{{ getImage('storage/'.$image->image) }}"
                                        >
                                            <i class="las la-pen"></i> @lang('Edit')
                                        </button>
                                        <button class="btn btn-sm btn--danger deleteSlideBtn" data-id="{{ $image->id }}">
                                            <i class="las la-trash"></i> @lang('Remove')
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-4">
                            <p class="text-muted">@lang('No slides added yet.')</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
            @empty
            <div class="card b-radius--10">
                <div class="card-body text-center py-5">
                    <h4 class="text-muted">@lang('No sliders found.')</h4>
                    <p>@lang('Click "Add New Slider" to create one.')</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Create Slider Modal --}}
    <div id="createSliderModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add New Slider')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('owner.website.sliders.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Name')</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Title')</label>
                            <input type="text" name="title" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('Subtitle')</label>
                            <input type="text" name="subtitle" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('Description')</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label>@lang('Slider Type')</label>
                            <select name="slider_type" class="form-control" required>
                                <option value="banner">@lang('Banner Slider')</option>
                                <option value="hero">@lang('Hero Slider')</option>
                                <option value="testimonial">@lang('Testimonial Slider')</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>@lang('Effect')</label>
                            <select name="effect" class="form-control">
                                <option value="slide">@lang('Slide')</option>
                                <option value="fade">@lang('Fade')</option>
                                <option value="cube">@lang('Cube')</option>
                                <option value="coverflow">@lang('Coverflow')</option>
                                <option value="flip">@lang('Flip')</option>
                                <option value="parallax">@lang('Parallax')</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>@lang('Transition Time (ms)')</label>
                            <input type="number" name="transition_time" class="form-control" value="5000">
                        </div>
                        <div class="form-group">
                            <label>@lang('Status')</label>
                            <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Active')" data-off="@lang('Inactive')" name="is_active" checked>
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

    {{-- Edit Slider Modal --}}
    <div id="editSliderModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Edit Slider')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Name')</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Title')</label>
                            <input type="text" name="title" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('Subtitle')</label>
                            <input type="text" name="subtitle" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('Description')</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label>@lang('Slider Type')</label>
                            <select name="slider_type" class="form-control" required>
                                <option value="banner">@lang('Banner Slider')</option>
                                <option value="hero">@lang('Hero Slider')</option>
                                <option value="testimonial">@lang('Testimonial Slider')</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>@lang('Effect')</label>
                            <select name="effect" class="form-control">
                                <option value="slide">@lang('Slide')</option>
                                <option value="fade">@lang('Fade')</option>
                                <option value="cube">@lang('Cube')</option>
                                <option value="coverflow">@lang('Coverflow')</option>
                                <option value="flip">@lang('Flip')</option>
                                <option value="parallax">@lang('Parallax')</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>@lang('Transition Time (ms)')</label>
                            <input type="number" name="transition_time" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>@lang('Status')</label>
                            <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Active')" data-off="@lang('Inactive')" name="is_active">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--primary">@lang('Update')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Slider Modal --}}
    <div id="deleteSliderModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Delete Slider')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>@lang('Are you sure to delete this slider and all its images?')</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('No')</button>
                        <button type="submit" class="btn btn--danger">@lang('Yes')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Add Slide Modal --}}
    <div id="addSlideModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add New Slide')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('owner.website.sliders.image.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="website_slider_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Image')</label>
                                    <x-image-uploader class="w-100" name="image" />
                                </div>
                                <div class="form-group">
                                    <label>@lang('Video')</label>
                                    <input type="file" name="video" class="form-control" accept="video/*">
                                    <small class="text-muted">@lang('Supported: mp4, mov, ogg, qt. Max: 20MB')</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Title')</label>
                                    <input type="text" name="title" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>@lang('Description')</label>
                                    <textarea name="description" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>@lang('CTA Button Text')</label>
                                    <input type="text" name="cta_button_text" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>@lang('CTA Button URL')</label>
                                    <input type="text" name="cta_button_url" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>@lang('Position')</label>
                                    <input type="number" name="position" class="form-control" value="0">
                                </div>
                            </div>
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

    {{-- Edit Slide Modal --}}
    <div id="editSlideModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Edit Slide')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Image')</label>
                                    <x-image-uploader class="w-100" name="image" />
                                    <small class="text-muted">@lang('Leave empty to keep current image')</small>
                                </div>
                                <div class="form-group">
                                    <label>@lang('Video')</label>
                                    <input type="file" name="video" class="form-control" accept="video/*">
                                    <small class="text-muted">@lang('Leave empty to keep current. Supported: mp4, mov, ogg, qt. Max: 20MB')</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Title')</label>
                                    <input type="text" name="title" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>@lang('Description')</label>
                                    <textarea name="description" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>@lang('CTA Button Text')</label>
                                    <input type="text" name="cta_button_text" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>@lang('CTA Button URL')</label>
                                    <input type="text" name="cta_button_url" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>@lang('Position')</label>
                                    <input type="number" name="position" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--primary">@lang('Update')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Slide Modal --}}
    <div id="deleteSlideModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Delete Slide')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>@lang('Are you sure to delete this slide?')</p>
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
    <button class="btn btn-sm btn--primary" data-bs-toggle="modal" data-bs-target="#createSliderModal">
        <i class="las la-plus"></i> @lang('Add New Slider')
    </button>
@endpush

@push('style-lib')
    <link href="{{ asset('assets/global/css/image-uploader.min.css') }}" rel="stylesheet">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/global/js/image-uploader.min.js') }}"></script>
@endpush

@push('script')
    <script>
        (function ($) {
            "use strict";
            
            // Slider Edit/Delete
            $('.editSliderBtn').on('click', function () {
                var modal = $('#editSliderModal');
                var url = '{{ route("owner.website.sliders.update", ":id") }}';
                url = url.replace(':id', $(this).data('id'));
                modal.find('form').attr('action', url);
                modal.find('input[name=name]').val($(this).data('name'));
                modal.find('input[name=title]').val($(this).data('title'));
                modal.find('input[name=subtitle]').val($(this).data('subtitle'));
                modal.find('textarea[name=description]').val($(this).data('description'));
                modal.find('select[name=slider_type]').val($(this).data('slider_type'));
                modal.find('select[name=effect]').val($(this).data('effect'));
                modal.find('input[name=transition_time]').val($(this).data('transition_time'));
                
                if($(this).data('is_active') == 1){
                    modal.find('input[name=is_active]').bootstrapToggle('on');
                }else{
                    modal.find('input[name=is_active]').bootstrapToggle('off');
                }
                
                modal.modal('show');
            });

            $('.deleteSliderBtn').on('click', function () {
                var modal = $('#deleteSliderModal');
                var url = '{{ route("owner.website.sliders.delete", ":id") }}';
                url = url.replace(':id', $(this).data('id'));
                modal.find('form').attr('action', url);
                modal.modal('show');
            });

            // Slide Add/Edit/Delete
            $('.addSlideBtn').on('click', function () {
                var modal = $('#addSlideModal');
                modal.find('input[name=website_slider_id]').val($(this).data('id'));
            });

            $('.editSlideBtn').on('click', function () {
                var modal = $('#editSlideModal');
                var url = '{{ route("owner.website.sliders.image.update", ":id") }}';
                url = url.replace(':id', $(this).data('id'));
                modal.find('form').attr('action', url);
                modal.find('input[name=title]').val($(this).data('title'));
                modal.find('textarea[name=description]').val($(this).data('description'));
                modal.find('input[name=cta_button_text]').val($(this).data('cta_button_text'));
                modal.find('input[name=cta_button_url]').val($(this).data('cta_button_url'));
                modal.find('input[name=position]').val($(this).data('position'));
                modal.modal('show');
            });

            $('.deleteSlideBtn').on('click', function () {
                var modal = $('#deleteSlideModal');
                var url = '{{ route("owner.website.sliders.image.delete", ":id") }}';
                url = url.replace(':id', $(this).data('id'));
                modal.find('form').attr('action', url);
                modal.modal('show');
            });

        })(jQuery);
    </script>
@endpush
