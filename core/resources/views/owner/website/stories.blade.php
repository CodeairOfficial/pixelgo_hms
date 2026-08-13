@extends('owner.layouts.app')

@section('panel')
@php
    $owner = authOwner();
    $stories = \App\Models\VendorWebsiteSection::where('owner_id', $owner->id)->where('section_key', 'legacy')->get();
@endphp
<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--primary text-white d-flex justify-content-between align-items-center">
                <h5 class="text-white mb-0"><i class="las la-book-open me-2"></i> @lang('Heritage & Chronicles Setup Manager')</h5>
                <a href="{{ route('owner.website.sections') }}" class="btn btn-sm btn-light"><i class="la la-cog"></i> @lang('Manage Sections')</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Chronicle Badge')</th>
                                <th>@lang('Story Title')</th>
                                <th>@lang('Body Summary')</th>
                                <th>@lang('Status')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stories as $story)
                                <tr>
                                    <td><span class="badge bg--info">{{ $story->badge_text ?? 'HERITAGE' }}</span></td>
                                    <td><strong>{{ $story->title }}</strong></td>
                                    <td>{{ Str::limit($story->subtitle, 60) }}</td>
                                    <td>
                                        @if($story->is_active)
                                            <span class="badge bg--success">@lang('Active')</span>
                                        @else
                                            <span class="badge bg--danger">@lang('Inactive')</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">@lang('No heritage stories configured in database.')</td>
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
