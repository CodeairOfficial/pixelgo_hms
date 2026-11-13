@extends('owner.layouts.app')

@section('panel')
<div class="row gy-4 mb-4">
    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--primary box--shadow2"><div class="card-body text-white">
            <span class="text--small">@lang('Total Images')</span>
            <h2 class="text-white">{{ $counts['total'] ?? 0 }}</h2>
        </div></div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--info box--shadow2"><div class="card-body text-white">
            <span class="text--small">@lang('Hero Images')</span>
            <h2 class="text-white">{{ $counts['hero'] ?? 0 }}</h2>
        </div></div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--success box--shadow2"><div class="card-body text-white">
            <span class="text--small">@lang('Gallery (Slider) Images')</span>
            <h2 class="text-white">{{ $counts['gallery'] ?? 0 }}</h2>
        </div></div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--dark box--shadow2"><div class="card-body text-white">
            <span class="text--small">@lang('Current Hero')</span>
            @if($heroSection?->primary_image)
                <p class="mb-0 small text-truncate">{{ $heroSection->primary_image }}</p>
            @else
                <p class="mb-0 small">@lang('No hero image set')</p>
            @endif
        </div></div>
    </div>
</div>

<div class="row gy-4">
    <div class="col-lg-4">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--primary text-white">
                <h5 class="text-white mb-0"><i class="las la-upload me-2"></i> @lang('Upload Images')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.website.media.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Image')</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Title (optional)')</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    <button type="submit" class="btn btn--primary w-100">@lang('Upload')</button>
                </form>
                <p class="text-muted small mt-3 mb-0">@lang('Uploads are stored in the "Media Library" slider, so they also appear on the Sliders page.')</p>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="text-white mb-0"><i class="las la-images me-2"></i> @lang('Library')</h5>
                    <div>
                        <a href="{{ route('owner.website.media', ['filter' => 'all']) }}" class="btn btn-sm {{ ($filter ?? 'all') === 'all' ? 'btn-light' : 'btn-outline-light' }}">@lang('All')</a>
                        <a href="{{ route('owner.website.media', ['filter' => 'hero']) }}" class="btn btn-sm {{ ($filter ?? '') === 'hero' ? 'btn-light' : 'btn-outline-light' }}">@lang('Hero')</a>
                        <a href="{{ route('owner.website.media', ['filter' => 'gallery']) }}" class="btn btn-sm {{ ($filter ?? '') === 'gallery' ? 'btn-light' : 'btn-outline-light' }}">@lang('Gallery')</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($filtered as $image)
                            <div class="col-md-4 col-sm-6 mb-3">
                                <div class="card h-100">
                                    <img src="{{ $image['url'] }}" class="card-img-top" alt="{{ $image['label'] }}" style="height:140px; object-fit:cover;">
                                    <div class="card-body p-2">
                                        <span class="badge badge--primary">{{ $image['source'] }}</span>
                                        <small class="text-muted d-block text-truncate" title="{{ $image['label'] }}">{{ $image['label'] }}</small>
                                        <form action="{{ route('owner.website.media.use-hero') }}" method="POST" class="mt-2">
                                            @csrf
                                            <input type="hidden" name="path" value="{{ $image['path'] }}">
                                            <button type="submit" class="btn btn-sm btn--primary w-100">@lang('Use as Hero')</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4">
                                <p class="text-muted mb-0">@lang('No images yet. Upload one, or add a slider / section image first.')</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.website.dashboard') }}" class="btn btn-sm btn--dark">
        <i class="la la-arrow-left"></i> @lang('Back')
    </a>
@endpush
