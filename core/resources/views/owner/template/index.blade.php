@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">@lang('Templates')</h5>
                <div class="row">
                    @forelse($templates as $tpl)
                        <div class="col-md-3 mb-3">
                            <div class="card h-100">
                                @if($tpl->thumbnail_url)
                                <img src="{{ $tpl->thumbnail_url }}" class="card-img-top" alt="{{ $tpl->name }}">
                                @endif
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0">{{ $tpl->name }}</h6>
                                            <small class="text-muted">{{ $tpl->category }}</small>
                                        </div>
                                        @if($appliedId == $tpl->id)
                                            <span class="badge badge--success">@lang('Applied')</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer d-flex justify-content-between">
                                    <a class="btn btn--dark btn-sm" href="{{ route('owner.theme.preview', $tpl->id) }}">@lang('Preview')</a>
                                    <form method="POST" action="{{ route('owner.theme.apply', $tpl->id) }}">
                                        @csrf
                                        <button class="btn btn--primary btn-sm" type="submit">@lang('Apply')</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert--info">@lang('No templates available')</div>
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="card-footer py-4">
                {{ paginateLinks($templates) }}
            </div>
        </div>
    </div>
</div>
@endsection

