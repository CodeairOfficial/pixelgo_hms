@extends($activeTemplate . 'guest.layouts.master')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body">
                    <form action="{{ route('guest.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <div class="image-upload">
                                        <div class="thumb">
                                            <div class="avatar-preview">
                                                <div class="profilePicPreview" style="background-image: url({{ getImage(getFilePath('userProfile') . '/' . $guest->image, getFileSize('userProfile')) }})">
                                                    <button type="button" class="remove-image"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            <div class="avatar-edit">
                                                <input type="file" class="profilePicUpload" name="image" id="profilePicUpload1" accept=".png, .jpg, .jpeg">
                                                <label for="profilePicUpload1" class="bg--success">@lang('Upload Image')</label>
                                                <small class="mt-2 text-facebook">@lang('Supported files'): <b>@lang('jpeg'), @lang('jpg'), @lang('png')</b>. @lang('Image will be resized into') {{ getFileSize('userProfile') }}@lang('px'). </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">@lang('Name')</label>
                                        <input type="text" name="name" class="form-control" value="{{ $guest->name }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">@lang('Mobile')</label>
                                        <input type="text" name="mobile" class="form-control" value="{{ $guest->mobile }}" required>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">@lang('Address')</label>
                                        <input type="text" name="address" class="form-control" value="{{ $guest->address }}">
                                    </div>
                                </div>
                                <div class="form-group text-end">
                                    <button type="submit" class="btn btn--primary btn-lg">@lang('Update Profile')</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
