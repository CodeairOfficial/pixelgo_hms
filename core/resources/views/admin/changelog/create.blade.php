@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">@lang('Create New Changelog')</h5>
                        <a href="{{ route('admin.changelog.index') }}" class="btn btn--dark btn-sm">
                            <i class="las la-arrow-left"></i> @lang('Back to List')
                        </a>
                    </div>
                </div>
                <form action="{{ route('admin.changelog.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="version" class="form-label">@lang('Version') <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="version" name="version" 
                                           value="{{ old('version') }}" placeholder="e.g., 2.6.3" required>
                                    <small class="text-muted">@lang('Version number in semantic versioning format')</small>
                                </div>

                                <div class="form-group">
                                    <label for="title" class="form-label">@lang('Title') <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="{{ old('title') }}" placeholder="@lang('Brief title for this release')" required>
                                </div>

                                <div class="form-group">
                                    <label for="summary" class="form-label">@lang('Summary') <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="summary" name="summary" rows="3" 
                                              placeholder="@lang('Brief summary of changes')" required>{{ old('summary') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="content" class="form-label">@lang('Detailed Content') <span class="text-danger">*</span></label>
                                    <textarea class="form-control tinymce-editor" id="content" name="content" rows="10" 
                                              placeholder="@lang('Detailed Content')" required>{{ old('content') }}</textarea>
                                </div>
                            </div>

                            <!-- Settings -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="type" class="form-label">@lang('Type') <span class="text-danger">*</span></label>
                                    <select class="form-control" id="type" name="type" required>
                                        <option value="">@lang('Select Type')</option>
                                        <option value="major" {{ old('type') == 'major' ? 'selected' : '' }}>@lang('Major Release')</option>
                                        <option value="minor" {{ old('type') == 'minor' ? 'selected' : '' }}>@lang('Minor Release')</option>
                                        <option value="patch" {{ old('type') == 'patch' ? 'selected' : '' }}>@lang('Patch/Hotfix')</option>
                                        <option value="hotfix" {{ old('type') == 'hotfix' ? 'selected' : '' }}>@lang('Hotfix')</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="status" class="form-label">@lang('Status') <span class="text-danger">*</span></label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>@lang('Draft')</option>
                                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>@lang('Published')</option>
                                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>@lang('Archived')</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="release_date" class="form-label">@lang('Release Date') <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="release_date" name="release_date" 
                                           value="{{ old('release_date', date('Y-m-d')) }}" required>
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_critical" name="is_critical" value="1" 
                                               {{ old('is_critical') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_critical">
                                            @lang('Critical Update')
                                        </label>
                                        <small class="form-text text-muted d-block">@lang('Mark this as a critical update requiring immediate attention')</small>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="show_popup" name="show_popup" value="1" 
                                               {{ old('show_popup') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="show_popup">
                                            @lang('Show in Popup')
                                        </label>
                                        <small class="form-text text-muted d-block">@lang('Display this changelog in popup notifications')</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                            <!-- Features Section -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2">@lang('Features & Changes')</h6>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="features_added" class="form-label">@lang('Features Added')</label>
                                    <textarea class="form-control tinymce-editor" id="features_added" name="features_added" rows="4" 
                                              placeholder="@lang('Content will be rich text')">{{ old('features_added') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="features_fixed" class="form-label">@lang('Issues Fixed')</label>
                                    <textarea class="form-control tinymce-editor" id="features_fixed" name="features_fixed" rows="4" 
                                              placeholder="@lang('Content will be rich text')">{{ old('features_fixed') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="features_improved" class="form-label">@lang('Improvements')</label>
                                    <textarea class="form-control tinymce-editor" id="features_improved" name="features_improved" rows="4" 
                                              placeholder="@lang('Content will be rich text')">{{ old('features_improved') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Technical Details -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2">@lang('Technical Details')</h6>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="technical_details" class="form-label">@lang('Technical Changes')</label>
                                    <textarea class="form-control tinymce-editor" id="technical_details" name="technical_details" rows="4" 
                                              placeholder="@lang('Content will be rich text')">{{ old('technical_details') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="impact_details" class="form-label">@lang('Business Impact')</label>
                                    <textarea class="form-control tinymce-editor" id="impact_details" name="impact_details" rows="4" 
                                              placeholder="@lang('Content will be rich text')">{{ old('impact_details') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.changelog.index') }}" class="btn btn--dark">
                                @lang('Cancel')
                            </a>
                            <div>
                                <button type="submit" name="action" value="draft" class="btn btn--warning me-2">
                                    @lang('Save as Draft')
                                </button>
                                <button type="submit" name="action" value="publish" class="btn btn--primary">
                                    @lang('Save & Publish')
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script-lib')
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>
@endpush

@push('script')
<script>
    'use strict';
    
    tinymce.init({
        selector: '.tinymce-editor',
        height: 300,
        menubar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount', 'codesample'
        ],
        toolbar: 'undo redo | blocks | ' +
            'bold italic forecolor backcolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'table hr codesample | removeformat | code | link | help',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }',
        branding: false,
        promotion: false
    });

    $('button[name="action"]').on('click', function() {
        const action = $(this).val();
        if (action === 'publish') {
            $('#status').val('published');
        } else if (action === 'draft') {
            $('#status').val('draft');
        }
    });
</script>
@endpush
