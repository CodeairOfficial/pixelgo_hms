@extends('templates.basic.layouts.frontend')
@section('content')
<section class="pg-hero">
    <h1>Feature <span class="accent">Requests</span></h1>
    <p class="lede">Ask for a feature. Watch its status. See what shipped.</p>
</section>
<section class="sec">
    <div class="wrap">
        <div class="prose">
            @if(session('success'))
                <p><strong>{{ session('success') }}</strong></p>
            @endif
            <h2>File a request</h2>
            <form method="POST" action="{{ route('public.feature_request_file') }}">
                @csrf
                <p><label>Title<br><input type="text" name="title" required maxlength="255" style="width:100%"></label></p>
                <p><label>What should it do?<br><textarea name="description" rows="3" style="width:100%"></textarea></label></p>
                <p><label>Hotel name<br><input type="text" name="hotel_name" maxlength="255" style="width:100%"></label></p>
                <p><label>Your name<br><input type="text" name="contact_name" maxlength="255" style="width:100%"></label></p>
                <p><label>Your email<br><input type="email" name="contact_email" maxlength="255" style="width:100%"></label></p>
                <p><button type="submit">File request</button></p>
            </form>
            <h2>What shipped</h2>
            @if($shipped->isEmpty())
                <p>Nothing shipped from this board yet.</p>
            @else
                <ul>
                    @foreach($shipped as $item)
                        <li><strong>{{ $item->title }}</strong> &mdash; shipped {{ $item->shipped_at?->format('Y-m-d') }}</li>
                    @endforeach
                </ul>
            @endif
            <h2>All requests</h2>
            <ul>
                @foreach($requests as $item)
                    <li><strong>{{ $item->title }}</strong> &mdash; {{ $item->status }} &middot; {{ $item->votes }} votes
                        @if($item->description)<br>{{ $item->description }}@endif
                    </li>
                @endforeach
            </ul>
            {{ $requests->links() }}
        </div>
    </div>
</section>
@endsection
