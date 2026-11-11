@extends('templates.basic.layouts.frontend')
@section('content')
<section class="pg-hero">
    <p><a href="{{ route('ticket.index') }}" class="back-link">Back to my tickets</a></p>
    <h1>[Ticket #{{ $myTicket->ticket }}] {{ $myTicket->subject }}</h1>
    <p class="lede">
        @if($myTicket->status == 0)
            <span class="m-tag">Open</span>
        @elseif($myTicket->status == 1)
            <span class="m-tag">Answered</span>
        @elseif($myTicket->status == 2)
            <span class="m-tag">Customer reply</span>
        @else
            <span class="m-tag">Closed</span>
        @endif
        &nbsp;Opened {{ showDateTime($myTicket->created_at, 'd M, Y') }} &middot; Last reply {{ showDateTime($myTicket->last_reply, 'd M, Y H:i') }}
    </p>
    @if($myTicket->status != 3)
    <div class="cta-row">
        <form action="{{ route('ticket.close', $myTicket->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-ghost">Close ticket</button>
        </form>
    </div>
    @endif
</section>

<section class="sec">
    <div class="wrap">
        <div style="max-width:820px;margin:0 auto">
            <div class="m-card" style="margin-bottom:24px">
                <h2>Reply</h2>
                <p>Your reply reopens the ticket for our team.</p>
                <form action="{{ route('ticket.reply', $myTicket->id) }}" method="POST" enctype="multipart/form-data" style="margin-top:20px">
                    @csrf
                    <div class="field">
                        <label for="reply-message">Message <span class="req">*</span></label>
                        <textarea id="reply-message" name="message" rows="5" class="textarea @error('message') is-invalid @enderror" required placeholder="Write your reply here...">{{ old('message') }}</textarea>
                        @error('message')<div class="field-err">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="reply-attachments">Attachments</label>
                        <input id="reply-attachments" type="file" name="attachments[]" class="input" multiple>
                        <div class="field-hint">Max 5 files. Allowed: jpg, jpeg, png, pdf, doc, docx.</div>
                        @error('attachments')<div class="field-err">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn">Send reply</button>
                </form>
            </div>

            <h2>Conversation</h2>
            @forelse($messages as $message)
            <div class="m-card" style="margin-top:16px">
                <p><strong>{{ $message->admin_id ? (@$message->admin->name ?? 'Support team') : $myTicket->name }}</strong> &middot; {{ showDateTime($message->created_at, 'd M, Y H:i') }}</p>
                <p style="margin-top:8px">{{ $message->message }}</p>
                @if($message->attachments && $message->attachments->count() > 0)
                <p style="margin-top:12px">
                    @foreach($message->attachments as $k => $attachment)
                        <a href="{{ route('ticket.download', encrypt($attachment->id)) }}">Attachment {{ ++$k }}</a>@if(!$loop->last) &middot; @endif
                    @endforeach
                </p>
                @endif
            </div>
            @empty
            <div class="empty">
                <p>No messages in this ticket yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
