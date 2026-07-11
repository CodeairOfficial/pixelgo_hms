@extends('admin.layouts.app')

@section('panel')
<div class="row gy-4">
    <div class="col-xl-4 col-lg-5">
        <div class="card b-radius--10 overflow-hidden box--shadow1">
            <div class="card-body p-4">
                <h5 class="mb-3">Guest Information</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Name</span>
                        <span>{{ $submission->name }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Email</span>
                        <span><a href="mailto:{{ $submission->email }}">{{ $submission->email }}</a></span>
                    </li>
                    @if($submission->phone)
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Phone</span>
                        <span>{{ $submission->phone }}</span>
                    </li>
                    @endif
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Status</span>
                        <span>@php echo $submission->statusBadge; @endphp</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Submitted On</span>
                        <span>{{ showDateTime($submission->created_at) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">IP Address</span>
                        <span>{{ $submission->ip_address ?: 'N/A' }}</span>
                    </li>
                    @if($submission->replied_at)
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Replied On</span>
                        <span>{{ showDateTime($submission->replied_at) }}</span>
                    </li>
                    @endif
                </ul>

                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('admin.contact.submissions.index') }}" class="btn btn--secondary w-100"><i class="las la-arrow-left"></i> Back to List</a>
                    <button type="button" class="btn btn--danger confirmationBtn"
                            data-action="{{ route('admin.contact.submissions.delete', $submission->id) }}"
                            data-question="Are you sure to delete this contact submission?"
                            data-bs-toggle="tooltip" title="Delete">
                        <i class="las la-trash"></i> Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-8 col-lg-7">
        <div class="card b-radius--10 mb-4 box--shadow1">
            <div class="card-header bg--primary text--white d-flex justify-content-between align-items-center">
                <h5 class="card-title text-white mb-0">{{ $submission->subject ?: 'General Inquiry' }}</h5>
                <span class="badge bg--white text--primary">Inquiry #{{ $submission->id }}</span>
            </div>
            <div class="card-body p-4" style="background: #fdfdfd; border-bottom: 1px solid #eee;">
                <h6 class="text--muted mb-2">Message Content:</h6>
                <div class="p-3 bg--light border b-radius--5" style="white-space: pre-line; font-size: 1rem; line-height: 1.6; color: #333;">
                    {{ $submission->message }}
                </div>
            </div>

            @if($submission->admin_notes)
            <div class="card-body p-4 bg--warning-light border-bottom">
                <h6 class="text--warning mb-1"><i class="las la-clipboard-list"></i> Admin Internal Notes / Previous Action:</h6>
                <p class="mb-0 text--dark" style="white-space: pre-line;">{{ $submission->admin_notes }}</p>
            </div>
            @endif

            <div class="card-body p-4">
                <h5 class="mb-3"><i class="las la-reply text--primary"></i> Reply to Guest (Sent from hello@pixelgo.live)</h5>
                <form action="{{ route('admin.contact.submissions.reply', $submission->id) }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="fw-bold">Email Message <span class="text-danger">*</span></label>
                        <textarea name="reply_message" class="form-control" rows="6" placeholder="Write your response here. It will be emailed directly to {{ $submission->email }}..." required></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">Internal Notes (Optional)</label>
                        <textarea name="admin_notes" class="form-control" rows="2" placeholder="Record internal notes for other admins (not sent to guest)...">{{ $submission->admin_notes }}</textarea>
                    </div>
                    <button type="submit" class="btn btn--primary w-100"><i class="las la-paper-plane"></i> Send Reply & Mark as Replied</button>
                </form>
            </div>
        </div>
    </div>
</div>

<x-confirmation-modal />
@endsection
