@extends('templates.basic.layouts.frontend')
@section('content')
<section class="pg-hero">
    <h1>Support <span class="accent">tickets</span></h1>
    <p class="lede">Track your open tickets and replies from our team in one place.</p>
    <div class="cta-row">
        <a href="{{ route('ticket.open') }}" class="btn">Open ticket</a>
    </div>
</section>

<section class="sec">
    <div class="wrap">
        @if($supports->count() > 0)
        <div class="m-card" style="padding:0;overflow-x:auto">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Ticket no.</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supports as $support)
                    <tr>
                        <td><b>#{{ $support->ticket }}</b></td>
                        <td>{{ $support->subject }}</td>
                        <td>
                            @if($support->status == 0)
                                <span class="m-tag">Open</span>
                            @elseif($support->status == 1)
                                <span class="m-tag">Answered</span>
                            @elseif($support->status == 2)
                                <span class="m-tag">Customer reply</span>
                            @else
                                <span class="m-tag">Closed</span>
                            @endif
                        </td>
                        <td>{{ showDateTime($support->created_at, 'd M, Y') }}</td>
                        <td><a href="{{ route('ticket.view', $support->ticket) }}" class="link-arrow">View</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($supports->hasPages())
        <div style="margin-top:40px;display:flex;justify-content:center">
            {{ paginateLinks($supports) }}
        </div>
        @endif
        @else
        <div class="empty">
            <h2>No tickets yet</h2>
            <p>You have not opened a support ticket. Tell us what you need help with and our team will reply.</p>
            <p style="margin-top:16px"><a href="{{ route('ticket.open') }}" class="btn">Open ticket</a></p>
        </div>
        @endif
    </div>
</section>
@endsection
