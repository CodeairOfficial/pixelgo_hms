@extends('templates.basic.layouts.frontend')
@section('content')
<section class="pg-hero">
    <h1>Open a <span class="accent">ticket</span></h1>
    <p class="lede">Describe the issue and our support team will get back to you.</p>
</section>

<section class="sec">
    <div class="wrap">
        <div class="m-card" style="max-width:720px;margin:0 auto">
            <form action="{{ route('ticket.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="field">
                    <label for="ticket-subject">Subject <span class="req">*</span></label>
                    <input id="ticket-subject" type="text" name="subject" class="input @error('subject') is-invalid @enderror" required value="{{ old('subject') }}" placeholder="e.g. Room folio not updating after checkout">
                    @error('subject')<div class="field-err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="ticket-priority">Priority <span class="req">*</span></label>
                    <select id="ticket-priority" name="priority" class="select @error('priority') is-invalid @enderror" required>
                        <option value="3" @selected(old('priority') == 3)>High</option>
                        <option value="2" @selected(old('priority', 2) == 2)>Medium</option>
                        <option value="1" @selected(old('priority') == 1)>Low</option>
                    </select>
                    @error('priority')<div class="field-err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="ticket-message">Message <span class="req">*</span></label>
                    <textarea id="ticket-message" name="message" rows="5" class="textarea @error('message') is-invalid @enderror" required placeholder="Describe the issue in detail...">{{ old('message') }}</textarea>
                    @error('message')<div class="field-err">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="ticket-attachments">Attachments</label>
                    <input id="ticket-attachments" type="file" name="attachments[]" class="input" multiple>
                    <div class="field-hint">Max 5 files. Allowed: jpg, jpeg, png, pdf, doc, docx.</div>
                    @error('attachments')<div class="field-err">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-block">Submit ticket</button>
            </form>
            <p style="margin-top:16px;text-align:center"><a href="{{ route('ticket.index') }}" class="back-link">Back to my tickets</a></p>
        </div>
    </div>
</section>
@endsection
