@extends('admin.layouts.app')

@section('panel')
<div class="row gy-4">
    <div class="col-xl-4 col-lg-5">
        <div class="card b-radius--10 overflow-hidden box--shadow1">
            <div class="card-body p-4">
                <h5 class="mb-3">Lead Information</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Name</span>
                        <span>{{ $request->name }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Phone / WhatsApp</span>
                        <span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $request->phone) }}">{{ $request->phone }}</a></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Property</span>
                        <span>{{ $request->property_name ?: 'Not given' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Property Type</span>
                        <span>{{ $request->property_type ?: '—' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">City</span>
                        <span>{{ $request->city ?: '—' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Biggest Pain</span>
                        <span>{{ $request->biggest_pain ?: '—' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Status</span>
                        <span>@php echo $request->statusBadge; @endphp</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Requested On</span>
                        <span>{{ showDateTime($request->created_at) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">IP Address</span>
                        <span>{{ $request->ip_address ?: 'N/A' }}</span>
                    </li>
                    @if($request->replied_at)
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                        <span class="fw-bold">Replied On</span>
                        <span>{{ showDateTime($request->replied_at) }}</span>
                    </li>
                    @endif
                </ul>

                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('admin.demo.requests.index') }}" class="btn btn--secondary" style="width:44px;height:44px;padding:0;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;" title="Back to list" aria-label="Back to list"><i class="las la-arrow-left" style="font-size:20px;"></i></a>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $request->phone) }}" class="btn btn--primary" style="width:44px;height:44px;padding:0;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;" title="Call" aria-label="Call"><i class="las la-phone" style="font-size:20px;"></i></a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $request->phone) }}" target="_blank" class="btn btn--success" style="width:44px;height:44px;padding:0;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;" title="WhatsApp" aria-label="WhatsApp"><i class="lab la-whatsapp" style="font-size:20px;"></i></a>
                    <button type="button" class="btn btn--danger confirmationBtn" style="width:44px;height:44px;padding:0;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;"
                            data-action="{{ route('admin.demo.requests.delete', $request->id) }}"
                            data-question="Are you sure to delete this demo request?"
                            data-bs-toggle="tooltip" title="Delete" aria-label="Delete">
                        <i class="las la-trash" style="font-size:20px;"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-8 col-lg-7">
        <div class="card b-radius--10 mb-4 box--shadow1">
            <div class="card-header bg--primary text--white d-flex justify-content-between align-items-center">
                <h5 class="card-title text-white mb-0">{{ $request->property_name ?: $request->name }} — {{ $request->property_type ?: 'Demo Request' }}</h5>
                <span class="badge bg--white text--primary">Demo #{{ $request->id }}</span>
            </div>
            <div class="card-body p-4" style="background: #fdfdfd; border-bottom: 1px solid #eee;">
                <h6 class="text--muted mb-2">What hurts most today:</h6>
                <div class="p-3 bg--light border b-radius--5" style="white-space: pre-line; font-size: 1rem; line-height: 1.6; color: #333;">
                    {{ $request->biggest_pain ?: 'Not specified' }}
                </div>
                <p class="text--muted mt-3 mb-0">
                    {{ $request->name }} runs {{ $request->property_name ?: 'a property' }}{{ $request->city ? ' in ' . $request->city : '' }} and asked for a demo.
                </p>
            </div>

            @if($request->admin_notes)
            <div class="card-body p-4 bg--warning-light border-bottom">
                <h6 class="text--warning mb-1"><i class="las la-clipboard-list"></i> Admin Internal Notes / Previous Action:</h6>
                <p class="mb-0 text--dark" style="white-space: pre-line;">{{ $request->admin_notes }}</p>
            </div>
            @endif

            <div class="card-body p-4">
                <h5 class="mb-3"><i class="las la-reply text--primary"></i> Follow-up (Call / WhatsApp)</h5>
                <p class="text--muted">This lead gave a phone number, not an email. Reach them on the number above, then record what was said here — saving marks the request as Replied.</p>
                <form action="{{ route('admin.demo.requests.reply', $request->id) }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="fw-bold">Follow-up Summary <span class="text-danger">*</span></label>
                        <textarea name="reply_message" class="form-control" rows="6" placeholder="e.g. Called on 10 Nov — demo scheduled for 12 Nov, 11 AM. Sent WhatsApp with the demo link..." required></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">Internal Notes (Optional)</label>
                        <textarea name="admin_notes" class="form-control" rows="2" placeholder="Record internal notes for other admins...">{{ $request->admin_notes }}</textarea>
                    </div>
                    <button type="submit" class="btn btn--primary w-100"><i class="las la-paper-plane"></i> Save Follow-up & Mark as Replied</button>
                </form>
            </div>
        </div>
    </div>
</div>

<x-confirmation-modal />
@endsection
