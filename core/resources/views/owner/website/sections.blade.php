@extends('owner.layouts.app')

@section('panel')
<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--primary text-white d-flex justify-content-between align-items-center">
                <h5 class="text-white mb-0"><i class="las la-puzzle-piece me-2"></i> @lang('Zero-Hardcode Landing Page Sections Customizer')</h5>
                <span class="badge bg-light text-dark">@lang('100% Dynamic Engine')</span>
            </div>
            <div class="card-body">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Section Name')</th>
                                <th>@lang('Badge Text')</th>
                                <th>@lang('Title')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sections as $section)
                                <tr>
                                    <td>
                                        <strong class="text--primary">{{ strtoupper($section->section_key) }} SECTION</strong>
                                    </td>
                                    <td>{{ $section->badge_text ?? 'N/A' }}</td>
                                    <td>{{ Str::limit($section->title, 40) }}</td>
                                    <td>
                                        @if($section->is_active)
                                            <span class="badge badge--success">@lang('Active')</span>
                                        @else
                                            <span class="badge badge--danger">@lang('Disabled')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#editSectionModal{{ $section->id }}">
                                            <i class="la la-pen"></i> @lang('Edit Section')
                                        </button>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editSectionModal{{ $section->id }}" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg--primary text-white">
                                                <h5 class="modal-title text-white">@lang('Edit') {{ strtoupper($section->section_key) }} @lang('Section')</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('owner.website.sections.update', $section->id) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="form-group mb-3">
                                                        <label class="fw-bold">@lang('Badge Text')</label>
                                                        <input type="text" name="badge_text" class="form-control" value="{{ $section->badge_text }}">
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label class="fw-bold">@lang('Section Title')</label>
                                                        <input type="text" name="title" class="form-control" value="{{ $section->title }}" required>
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label class="fw-bold">@lang('Subtitle / Description')</label>
                                                        <textarea name="subtitle" class="form-control" rows="3">{{ $section->subtitle }}</textarea>
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label class="fw-bold">@lang('Primary Image')</label>
                                                        <input type="file" name="primary_image" class="form-control">
                                                    </div>
                                                    <div class="form-check form-switch mb-3">
                                                        <input class="form-check-input" type="checkbox" name="is_active" id="active{{ $section->id }}" {{ $section->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-bold" for="active{{ $section->id }}">@lang('Enable this section on Website')</label>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                                                    <button type="submit" class="btn btn--primary">@lang('Save Changes')</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">@lang('No sections configured yet.')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
