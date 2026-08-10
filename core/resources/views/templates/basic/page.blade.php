@extends('theme::layouts.frontend')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                @if($page->featured_image)
                <div class="mb-4 text-center">
                    <img src="{{ asset('storage/' . $page->featured_image) }}" alt="{{ $page->title }}" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
                @endif

                <h1 class="fw-bold mb-4">{{ $page->title }}</h1>

                <div class="page-content">
                    {!! $page->content !!}
                </div>

                @if($page->created_at)
                <hr class="my-4">
                <p class="text-muted small">
                    <i class="las la-calendar"></i> Published {{ $page->created_at->format('F j, Y') }}
                </p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
