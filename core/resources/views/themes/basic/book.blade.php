@extends('theme::layout')

@section('content')
<div class="container py-5">
    <h1>Booking</h1>
    @if(isset($room_id))
        <p>Booking Room ID: {{ $room_id }}</p>
    @endif
    <div class="alert alert-info">
        Booking Engine integration coming soon.
    </div>
</div>
@endsection
