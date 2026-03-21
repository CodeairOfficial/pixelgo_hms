@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                @if($tpl)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="mb-0">{{ $tpl->name }}</h5>
                        <small class="text-muted">{{ $tpl->category }}</small>
                    </div>
                    @if($appliedId == $tpl->id)
                        <span class="badge badge--success">@lang('Applied')</span>
                    @endif
                </div>
                @if($tpl->thumbnail_url)
                    <img src="{{ $tpl->thumbnail_url }}" class="img-fluid mb-3" alt="{{ $tpl->name }}">
                @endif
                @if($tpl->preview_url)
                    <div class="ratio ratio-16x9">
                        <iframe src="{{ $tpl->preview_url }}" title="{{ $tpl->name }}" style="border:1px solid #e9ecef"></iframe>
                    </div>
                @endif
                <div class="mt-3 d-flex justify-content-end">
                    <form method="POST" action="{{ route('owner.theme.apply', $tpl->id) }}">
                        @csrf
                        <button class="btn btn--primary">@lang('Apply Template')</button>
                    </form>
                </div>
                @else
                <div class="alert alert--danger">@lang('Template not found')</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

