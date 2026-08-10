@extends('theme::layout')

@section('content')
<div class="container py-5">
    <h1>About Us</h1>
    <p>{{ $vendorWebsite->seo_description ?? 'Welcome to our hotel.' }}</p>
    <div class="mt-4">
        {!! $currentHotel->description !!}
    </div>
</div>
@endsection
