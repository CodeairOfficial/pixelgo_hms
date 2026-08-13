@extends('owner.layouts.app')

@section('panel')
@php
    $owner = authOwner();
    $expSections = \App\Models\VendorWebsiteSection::where('owner_id', $owner->id)->where('section_key', 'experiences')->get();
@endphp
<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--primary text-white d-flex justify-content-between align-items-center">
                <h5 class="text-white mb-0"><i class="las la-compass me-2"></i> @lang('Immersive Royal Experiences Setup Manager')</h5>
                <a href="{{ route('owner.website.sections') }}" class="btn btn-sm btn-light"><i class="la la-cog"></i> @lang('Manage Sections')</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Experience Badge')</th>
                                <th>@lang('Experience Title')</th>
                                <th>@lang('Subtitle / Highlights')</th>
                                <th>@lang('Status')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expSections as $exp)
                                <tr>
                                    <td><span class="badge bg--warning">{{ $exp->badge_text ?? 'EXPERIENCE' }}</span></td>
                                    <td><strong>{{ $exp->title }}</strong></td>
                                    <td>{{ Str::limit($exp->subtitle, 60) }}</td>
                                    <td>
                                        @if($exp->is_active)
                                            <span class="badge bg--success">@lang('Active')</span>
                                        @else
                                            <span class="badge bg--danger">@lang('Inactive')</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">@lang('No royal experiences section configured in database.')</td>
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
